<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'primaryImage'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('status', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(ProductRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['slug']);
        $data['featured'] = $request->boolean('featured');
        $data['status'] = $request->boolean('status');
        $data['manage_stock'] = $request->boolean('manage_stock', true);
        $data['has_expiration'] = $request->boolean('has_expiration');
        $data['min_stock'] = (int) $request->input('min_stock', 5);

        $product = Product::create($data);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image' => $path,
                    'is_primary' => $index === 0,
                    'position' => $index,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit créé avec succès.');
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images']);
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::where('status', true)->orderBy('name')->get();
        $product->load('images');
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['slug']);
        $data['featured'] = $request->boolean('featured');
        $data['status'] = $request->boolean('status');
        $data['manage_stock'] = $request->boolean('manage_stock', true);
        $data['has_expiration'] = $request->boolean('has_expiration');
        $data['min_stock'] = (int) $request->input('min_stock', 5);

        $product->update($data);

        if ($request->hasFile('images')) {
            $lastPosition = $product->images()->max('position') ?? -1;
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('products', 'public');
                $product->images()->create([
                    'image' => $path,
                    'is_primary' => false,
                    'position' => $lastPosition + $index + 1,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy(Product $product)
    {
        if ($product->orderItems()->count() > 0) {
            return redirect()->route('admin.products.index')
                ->with('error', 'Impossible de supprimer ce produit car il est lié à des commandes.');
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->image);
        }
        $product->images()->delete();
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', 'Produit supprimé avec succès.');
    }

    public function deleteImage(Product $product, $imageId)
    {
        $image = $product->images()->findOrFail($imageId);
        Storage::disk('public')->delete($image->image);
        $image->delete();

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Image supprimée avec succès.');
    }

    public function setPrimaryImage(Product $product, $imageId)
    {
        $product->images()->update(['is_primary' => false]);
        $image = $product->images()->findOrFail($imageId);
        $image->update(['is_primary' => true]);

        return redirect()->route('admin.products.edit', $product)
            ->with('success', 'Image principale mise à jour.');
    }
}
