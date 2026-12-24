<?php

namespace App\Services;

use App\Mail\OrderProcessingMail;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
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
        $product = Product::active()->with('primaryImage')->findOrFail($productId);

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
                'stock' => $product->available_stock,
            ]);
        }

        Session::put($this->sessionKey, $cart->toArray());
        $this->syncPersistentCart();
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
        $this->syncPersistentCart();
    }

    public function remove(int $productId): void
    {
        $cart = $this->get();
        $cart->forget($productId);
        Session::put($this->sessionKey, $cart->toArray());
        $this->syncPersistentCart();
    }

    public function clear(): void
    {
        Session::forget($this->sessionKey);
        $this->deletePersistentCart();
    }

    public function count(): int
    {
        return (int) $this->get()->sum('quantity');
    }

    public function subtotal(): float
    {
        return (float) $this->get()->sum('total');
    }

    public function isEmpty(): bool
    {
        return $this->get()->isEmpty();
    }

    public function hasItem(int $productId): bool
    {
        return $this->get()->has($productId);
    }

    public function syncPersistentCart(?string $customerEmail = null, ?string $customerName = null): void
    {
        $items = $this->get();
        $sessionId = Session::getId();
        $userId = Auth::id();

        if ($items->isEmpty()) {
            $this->deletePersistentCart();
            return;
        }

        $cart = Cart::query()->firstOrNew([
            'user_id' => $userId,
            'session_id' => $userId ? null : $sessionId,
        ]);

        if (! $userId) {
            $cart->session_id = $sessionId;
        }

        $cart->user_id = $userId;
        $cart->customer_email = $customerEmail ?: $cart->customer_email ?: Auth::user()?->email;
        $cart->customer_name = $customerName ?: $cart->customer_name ?: Auth::user()?->name;
        $cart->last_activity_at = now();
        if ($cart->reminder_sent_at && $cart->last_activity_at && $cart->reminder_sent_at->lt($cart->last_activity_at)) {
            $cart->reminder_sent_at = null;
        }
        $cart->save();

        $ids = [];
        foreach ($items as $item) {
            $ids[] = (int) $item['id'];
            $cart->items()->updateOrCreate(
                ['product_id' => (int) $item['id']],
                [
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => (float) $item['price'],
                ]
            );
        }

        $cart->items()->whereNotIn('product_id', $ids)->delete();
    }

    public function markRecovered(): void
    {
        $cart = $this->currentPersistentCart();
        if ($cart) {
            $cart->forceFill(['recovered_at' => now(), 'reminder_sent_at' => $cart->reminder_sent_at])->save();
        }
    }

    protected function deletePersistentCart(): void
    {
        $cart = $this->currentPersistentCart();
        if ($cart) {
            $cart->items()->delete();
            $cart->delete();
        }
    }

    protected function currentPersistentCart(): ?Cart
    {
        $userId = Auth::id();
        $sessionId = Session::getId();

        return Cart::query()
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when(! $userId, fn ($q) => $q->whereNull('user_id')->where('session_id', $sessionId))
            ->first();
    }
}
