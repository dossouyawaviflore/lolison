<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderTrackingController extends Controller
{
    public function myOrders()
    {
        $orders = Order::with(['items.product', 'payment', 'statusHistories'])
            ->where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('front.pages.my-orders', compact('orders'));
    }

    public function track($orderNumber)
    {
        $order = Order::with(['items.product', 'payment', 'statusHistories'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        if (auth()->check() && $order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }

        if (! auth()->check() && $order->user_id) {
            abort(403);
        }

        return view('front.pages.tracking', compact('order'));
    }
}
