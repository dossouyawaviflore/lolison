<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function catalog(Request $request)
    {
        $query = Product::active()->with(['category', 'primaryImage']);

        $this->applyFilters($query, $request);

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('front.pages.catalog', compact('products', 'categories'));
    }

    public function category(Request $request, Category $category)
    {
        $query = Product::active()
            ->where('category_id', $category->id)
            ->with(['category', 'primaryImage']);

        $this->applyFilters($query, $request);

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('front.pages.catalog', compact('products', 'categories', 'category'));
    }

    public function show(Product $product)
    {
        if (!$product->status) {
            abort(404);
        }

        $product->increment('views');
        $product->load(['category', 'images', 'barcodes']);

        $relatedProducts = Product::active()
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->with(['primaryImage'])
            ->take(4)
            ->get();

        return view('front.pages.product', compact('product', 'relatedProducts'));
    }

    public function search(Request $request)
    {
        $q = trim((string) $request->query('q', ''));
        $query = Product::active()->with(['category', 'primaryImage']);

        if ($q !== '') {
            $query->search($q);
        }

        $this->applyFilters($query, $request);

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::where('status', true)->orderBy('name')->get();

        return view('front.pages.catalog', [
            'products' => $products,
            'categories' => $categories,
            'query' => $q,
        ]);
    }

    protected function applyFilters($query, Request $request): void
    {
        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('availability')) {
            if ($request->input('availability') === 'in_stock') {
                $query->where(function ($q) {
                    $q->where('manage_stock', false)
                        ->orWhere('stock', '>', 0);
                });
            } elseif ($request->input('availability') === 'out_of_stock') {
                $query->where('manage_stock', true)->where('stock', '<=', 0);
            }
        }

        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            'name' => $query->orderBy('name', 'asc'),
            'popular' => $query->orderByDesc('views'),
            default => $query->orderByDesc('created_at'),
        };
    }
}
