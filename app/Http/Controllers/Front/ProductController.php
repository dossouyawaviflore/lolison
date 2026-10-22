<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    public function catalog()
    {
        $products = Product::active()
            ->with(['category', 'primaryImage'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('front.pages.catalog', compact('products', 'categories'));
    }

    public function category(Category $category)
    {
        $products = Product::active()
            ->where('category_id', $category->id)
            ->with(['category', 'primaryImage'])
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('front.pages.catalog', compact('products', 'categories', 'category'));
    }

    public function show(Product $product)
    {
        if (!$product->status) {
            abort(404);
        }

        $product->increment('views');
        $product->load(['category', 'images']);

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['primaryImage'])
            ->take(4)
            ->get();

        return view('front.pages.product', compact('product', 'relatedProducts'));
    }

    public function search()
    {
        $query = request('q');
        $products = Product::active()
            ->with(['category', 'primaryImage'])
            ->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%")
                  ->orWhere('short_description', 'like', "%{$query}%")
                  ->orWhere('brand', 'like', "%{$query}%")
                  ->orWhere('sku', 'like', "%{$query}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('front.pages.catalog', compact('products', 'categories', 'query'));
    }
}
