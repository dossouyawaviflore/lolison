<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['batches', 'category'])
            ->where('manage_stock', true)
            ->orderBy('name');

        if ($request->filled('status')) {
            $all = $query->get();
            $ids = match ($request->status) {
                'low' => $all->filter(fn ($p) => $p->is_low_stock && ! $p->is_out_of_stock)->pluck('id'),
                'out' => $all->filter(fn ($p) => $p->is_out_of_stock)->pluck('id'),
                'ok' => $all->filter(fn ($p) => ! $p->is_low_stock && ! $p->is_out_of_stock)->pluck('id'),
                default => $all->pluck('id'),
            };
            $query = Product::whereIn('id', $ids)->with(['batches', 'category'])->orderBy('name');
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('sku', 'like', '%' . $search . '%')
                    ->orWhereHas('batches', function ($b) use ($search) {
                        $b->where('batch_number', 'like', '%' . $search . '%');
                    });
            });
        }

        $products = $query->paginate(20)->withQueryString();

        return view('admin.stocks.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load(['batches.movements.user', 'stockMovements.user', 'category']);
        return view('admin.stocks.show', compact('product'));
    }

    public function adjust(Request $request, StockService $stockService, Product $product)
    {
        $data = $request->validate([
            'product_batch_id' => ['required', 'exists:product_batches,id'],
            'delta' => ['required', 'integer'],
            'reason' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $batch = ProductBatch::findOrFail($data['product_batch_id']);

        try {
            $stockService->adjustStock($product, $batch, (int) $data['delta'], $data['reason']);
            return redirect()->route('admin.stocks.show', $product)->with('success', 'Correction de stock effectuée avec succès.');
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function movements(Request $request)
    {
        $query = StockMovement::with(['product', 'batch', 'order', 'user'])->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('reason', 'like', '%' . $search . '%')
                    ->orWhere('note', 'like', '%' . $search . '%')
                    ->orWhereHas('product', function ($p) use ($search) {
                        $p->where('name', 'like', '%' . $search . '%')->orWhere('sku', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('batch', function ($b) use ($search) {
                        $b->where('batch_number', 'like', '%' . $search . '%');
                    });
            });
        }

        $movements = $query->paginate(30)->withQueryString();
        $products = Product::orderBy('name')->get();

        return view('admin.stocks.movements', compact('movements', 'products'));
    }
}
