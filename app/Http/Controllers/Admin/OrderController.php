<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use App\Services\StockService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items', 'payment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%'.$search.'%')
                    ->orWhere('customer_name', 'like', '%'.$search.'%')
                    ->orWhere('customer_email', 'like', '%'.$search.'%')
                    ->orWhere('customer_phone', 'like', '%'.$search.'%')
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', '%'.$search.'%')
                            ->orWhere('email', 'like', '%'.$search.'%');
                    });
            });
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product.batches', 'items.batches.batch', 'payment', 'statusHistories.user']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', OrderStatusService::STATUSES)],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            app(OrderStatusService::class)->updateStatus($order, $data['status'], $data['note'] ?? null);

            return redirect()->route('admin.orders.show', $order)
                ->with('success', 'Statut de la commande mis à jour avec succès.');
        } catch (\Throwable $e) {
            return redirect()->route('admin.orders.show', $order)
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Order $order)
    {
        try {
            app(StockService::class)->releaseForOrder($order);
        } catch (\Throwable $e) {
        }

        $order->items()->delete();
        $order->payment()->delete();
        $order->statusHistories()->delete();
        $order->stockMovements()->delete();
        $order->delete();

        return redirect()->route('admin.orders.index')
            ->with('success', 'Commande supprimée avec succès.');
    }
}
