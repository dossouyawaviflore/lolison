<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;

class HomeController extends Controller
{
    public function index()
    {
        $settings = Setting::first();
        $banners = Banner::where('active', true)->orderBy('position')->get();
        $categories = Category::where('status', true)->orderBy('position')->take(8)->get();
        $featuredProducts = Product::active()->featured()->with(['category', 'primaryImage'])->take(8)->get();
        $latestProducts = Product::active()->with(['category', 'primaryImage'])->latest()->take(8)->get();
        $promotions = Product::active()
    ->whereNotNull('sale_price')
    ->whereNotNull('sale_starts_at')
    ->whereNotNull('sale_ends_at')
    ->where('sale_starts_at', '<=', now())
    ->where('sale_ends_at', '>=', now())
    ->with(['category', 'primaryImage'])
    ->take(4)
    ->get();
        return view('front.pages.home', compact(
            'settings', 'banners', 'categories', 'featuredProducts', 'latestProducts', 'promotions'
        ));
    }
}
