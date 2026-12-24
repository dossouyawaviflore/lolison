<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use App\Services\StockService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cart;
    protected StockService $stockService;

    public function __construct(CartService $cart, StockService $stockService)
    {
        $this->cart = $cart;
        $this->stockService = $stockService;
    }

    public function index()
    {
        $cartItems = $this->cart->get();
        $subtotal = $this->cart->subtotal();
        return view('front.pages.cart', compact('cartItems', 'subtotal'));
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);

        if ($product->manage_stock) {
            $requested = (int) $data['quantity'] + (int) optional($this->cart->get()->get($product->id))['quantity'];
            $available = $this->stockService->getAvailableStock($product);
            if ($available < $requested) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock insuffisant. Il ne reste que ' . $available . ' article(s) disponible(s).',
                ], 422);
            }
        }

        $this->cart->add($data['product_id'], $data['quantity']);

        return response()->json([
            'success' => true,
            'message' => 'Produit ajouté au panier.',
            'cart_count' => $this->cart->count(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $product = Product::active()->findOrFail($data['product_id']);
        if ($product->manage_stock) {
            $available = $this->stockService->getAvailableStock($product);
            if ($available < (int) $data['quantity']) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stock insuffisant. Il ne reste que ' . $available . ' article(s) disponible(s).',
                ], 422);
            }
        }

        $this->cart->update($data['product_id'], $data['quantity']);

        return response()->json([
            'success' => true,
            'message' => 'Panier mis à jour.',
            'cart_count' => $this->cart->count(),
            'subtotal' => number_format($this->cart->subtotal(), 0, ',', ' '),
        ]);
    }

    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
        ]);

        $this->cart->remove($data['product_id']);

        return response()->json([
            'success' => true,
            'message' => 'Produit retiré du panier.',
            'cart_count' => $this->cart->count(),
            'subtotal' => number_format($this->cart->subtotal(), 0, ',', ' '),
        ]);
    }

    public function clear()
    {
        $this->cart->clear();
        return redirect()->route('cart.index')->with('success', 'Panier vidé.');
    }

    public function count()
    {
        return response()->json([
            'count' => $this->cart->count(),
        ]);
    }
}
