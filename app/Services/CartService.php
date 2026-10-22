<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected string $sessionKey = 'cart';

    public function get(): Collection
    {
        return collect(Session::get($this->sessionKey, []));
    }

    public function add(int $productId, int $quantity = 1): void
    {
        $cart = $this->get();
        $product = Product::active()->findOrFail($productId);

        if ($cart->has($productId)) {
            $item = $cart->get($productId);
            $item['quantity'] += $quantity;
            $item['total'] = $item['quantity'] * $item['price'];
            $cart->put($productId, $item);
        } else {
            $cart->put($productId, [
                'id' => $product->id,
                'name' => $product->name,
                'slug' => $product->slug,
                'image' => $product->primaryImage?->image,
                'price' => (float) $product->current_price,
                'quantity' => $quantity,
                'total' => (float) $product->current_price * $quantity,
                'stock' => $product->stock,
            ]);
        }

        Session::put($this->sessionKey, $cart->toArray());
    }

    public function update(int $productId, int $quantity): void
    {
        $cart = $this->get();

        if ($cart->has($productId)) {
            $item = $cart->get($productId);
            $item['quantity'] = max(1, $quantity);
            $item['total'] = $item['quantity'] * $item['price'];
            $cart->put($productId, $item);
        }

        Session::put($this->sessionKey, $cart->toArray());
    }

    public function remove(int $productId): void
    {
        $cart = $this->get();
        $cart->forget($productId);
        Session::put($this->sessionKey, $cart->toArray());
    }

    public function clear(): void
    {
        Session::forget($this->sessionKey);
    }

    public function count(): int
    {
        return $this->get()->sum('quantity');
    }

    public function subtotal(): float
    {
        return $this->get()->sum('total');
    }

    public function isEmpty(): bool
    {
        return $this->get()->isEmpty();
    }

    public function hasItem(int $productId): bool
    {
        return $this->get()->has($productId);
    }
}
