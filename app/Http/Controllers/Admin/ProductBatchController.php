<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductBatchController extends Controller
{
    public function index(Request $request)
    {
        $query = ProductBatch::with('product');

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('batch_number', 'like', '%'.$search.'%')
                    ->orWhereHas('product', function ($p) use ($search) {
                        $p->where('name', 'like', '%'.$search.'%')
                            ->orWhere('sku', 'like', '%'.$search.'%');
                    });
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'expired') {
                $query->expired()->available();
            } elseif ($request->status === 'expiring') {
                $query->expiringSoon(30)->available();
            } elseif ($request->status === 'ok') {
                $query->where(function ($q) {
                    $q->whereNull('expiration_date')
                        ->orWhereDate('expiration_date', '>', now()->addDays(30));
                })->available();
            } elseif ($request->status === 'empty') {
                $query->where('quantity_remaining', '<=', 0);
            }
        }

        $batches = $query->orderByRaw('CASE WHEN expiration_date IS NULL THEN 1 ELSE 0 END ASC')
            ->orderBy('expiration_date', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(20)
            ->withQueryString();

        $products = Product::orderBy('name')->get();

        return view('admin.batches.index', compact('batches', 'products'));
    }

    public function create()
    {
        $products = Product::where('manage_stock', true)->orderBy('name')->get();

        return view('admin.batches.create', compact('products'));
    }

    public function store(Request $request, StockService $stockService)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'batch_number' => ['required', 'string', 'max:255'],
            'received_at' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date'],
            'quantity' => ['required', 'integer', 'min:1'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        if ($product->has_expiration && empty($data['expiration_date'])) {
            return redirect()->back()->withInput()->with('error', 'Ce produit est soumis a une date de péremption. Veuillez renseigner la date d\'expiration du lot.');
        }

        $stockService->addStock($product, (int) $data['quantity'], [
            'batch_number' => $data['batch_number'],
            'received_at' => $data['received_at'],
            'expiration_date' => $data['expiration_date'],
            'purchase_cost' => $data['purchase_cost'],
            'supplier' => $data['supplier'],
        ], $data['reason'] ?? 'Reception de marchandises', $data['note'] ?? null);

        return redirect()->route('admin.batches.index')->with('success', 'Lot enregistré avec succès.');
    }

    public function show(ProductBatch $batch)
    {
        $batch->load(['product', 'movements.user', 'orderItemBatches.orderItem.order']);

        return view('admin.batches.show', compact('batch'));
    }

    public function edit(ProductBatch $batch)
    {
        $batch->load('product');

        return view('admin.batches.edit', compact('batch'));
    }

    public function update(Request $request, ProductBatch $batch)
    {
        $batch->load('product');

        $data = $request->validate([
            'batch_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('product_batches', 'batch_number')
                    ->where(fn ($q) => $q->where('product_id', $batch->product_id))
                    ->ignore($batch->id),
            ],
            'received_at' => ['nullable', 'date'],
            'expiration_date' => ['nullable', 'date'],
            'purchase_cost' => ['nullable', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:255'],
        ]);

        if ($batch->product->has_expiration && empty($data['expiration_date'])) {
            return redirect()->back()->withInput()->with('error', 'Ce produit est soumis a une date de péremption. Veuillez renseigner la date d\'expiration du lot.');
        }

        if (! empty($data['expiration_date']) && ! $batch->product->has_expiration) {
            $batch->product->forceFill(['has_expiration' => true])->save();
        }

        $batch->update([
            'batch_number' => $data['batch_number'],
            'received_at' => $data['received_at'] ?? null,
            'expiration_date' => $data['expiration_date'] ?? null,
            'purchase_cost' => $data['purchase_cost'] ?? null,
            'supplier' => $data['supplier'] ?? null,
        ]);

        return redirect()->route('admin.batches.show', $batch)->with('success', 'Lot mis à jour avec succès.');
    }

    public function destroy(ProductBatch $batch)
    {
        if ($batch->orderItemBatches()->exists()) {
            return redirect()->back()->with('error', 'Impossible de supprimer ce lot car il a été utilisé dans des commandes.');
        }

        if ((int) $batch->quantity_remaining > 0) {
            return redirect()->back()->with('error', 'Impossible de supprimer un lot avec du stock restant.');
        }

        $batch->movements()->delete();
        $batch->delete();

        return redirect()->route('admin.batches.index')->with('success', 'Lot supprimé avec succès.');
    }
}
