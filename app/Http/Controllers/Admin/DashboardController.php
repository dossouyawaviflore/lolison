<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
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
        $lowStockProducts = Product::where('stock', '<=', 5)->where('manage_stock', true)->take(5)->get();
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'totalProducts',
            'totalCategories',
            'totalOrders',
            'totalUsers',
            'latestOrders',
            'lowStockProducts',
            'recentUsers'
        ));
    }
}
