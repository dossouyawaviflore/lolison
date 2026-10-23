<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalUsers = User::count();
        $latestOrders = Order::with('items.product')->latest()->take(5)->get();
        $lowStockProducts = Product::where('manage_stock', true)->get()->filter(fn ($p) => $p->is_low_stock && ! $p->is_out_of_stock)->take(5);
        $outOfStockProducts = Product::where('manage_stock', true)->get()->filter(fn ($p) => $p->is_out_of_stock)->take(5);
        $recentUsers = User::latest()->take(5)->get();
        $expiringBatches = ProductBatch::with('product')
            ->available()
            ->expiringSoon(30)
            ->orderBy('expiration_date')
            ->take(10)
            ->get();
        $expiredBatches = ProductBatch::with('product')
            ->available()
            ->expired()
            ->orderBy('expiration_date')
            ->take(10)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalUsers',
            'latestOrders',
            'lowStockProducts',
            'outOfStockProducts',
            'recentUsers',
            'expiringBatches',
            'expiredBatches'
        ));
    }
}
