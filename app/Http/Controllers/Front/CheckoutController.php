<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    protected CartService $cart;

    public function __construct(CartService $cart)
    {
        $this->cart = $cart;
    }

    public function index()
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $cartItems = $this->cart->get();
        $subtotal = $this->cart->subtotal();
        $settings = Setting::first();
        $shipping = (float) ($settings->shipping_fee ?? 0);
        $total = $subtotal + $shipping;

        return view('front.pages.checkout', compact('cartItems', 'subtotal', 'shipping', 'total', 'settings'));
    }

    public function process(Request $request)
    {
        $settings = Setting::first();
        $shipping = (float) ($settings->shipping_fee ?? 0);

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:50'],
            'customer_address' => ['required', 'string', 'max:500'],
            'city' => ['required', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:cash,card,tmoney,flooz'],
        ]);

        if ($this->cart->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Votre panier est vide.');
        }

        $cartItems = $this->cart->get();
        $subtotal = $this->cart->subtotal();
        $total = $subtotal + $shipping;

        try {
            DB::beginTransaction();

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'CMD-' . strtoupper(Str::random(8)),
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'],
                'customer_address' => $data['customer_address'],
                'city' => $data['city'],
                'country' => $data['country'] ?? 'Togo',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'discount' => 0,
                'total' => $total,
                'status' => 'pending',
                'notes' => $data['notes'],
            ]);

            foreach ($cartItems as $item) {
                $product = Product::findOrFail($item['id']);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['quantity'] * $item['price'],
                ]);

                if ($product->manage_stock) {
                    $product->decrement('stock', $item['quantity']);
                }
            }

            Payment::create([
                'order_id' => $order->id,
                'method' => $data['payment_method'],
                'reference' => 'PAY-' . strtoupper(Str::random(10)),
                'amount' => $total,
                'status' => 'pending',
            ]);

            AdminNotification::create([
                'type' => 'new_order',
                'message' => "Nouvelle commande de {$data['customer_name']} — {$order->order_number}",
                'link' => route('admin.orders.show', $order),
                'read' => false,
            ]);

            DB::commit();

            $this->cart->clear();

            return redirect()->route('checkout.confirmation', $order)
                ->with('success', 'Votre commande a été enregistrée avec succès.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Une erreur est survenue lors du traitement de votre commande. Veuillez réessayer.');
        }
    }

    public function confirmation(Order $order)
    {
        $order->load(['items.product', 'payment']);
        return view('front.pages.confirmation', compact('order'));
    }
}
