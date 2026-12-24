<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Setting;
use App\Services\CartService;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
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
            $order = DB::transaction(function () use ($cartItems, $subtotal, $shipping, $total, $data) {
                foreach ($cartItems as $item) {
                    $product = Product::where('id', $item['id'])->lockForUpdate()->firstOrFail();

                    if ($product->manage_stock) {
                        if ($this->stockService->hasExpiredAvailableStock($product)) {
                            throw new \RuntimeException('Le produit "'.$product->name.'" ne peut pas être commandé car il dispose de lots expirés.');
                        }

                        $available = $this->stockService->getAvailableStock($product);
                        if ($available < $item['quantity']) {
                            throw new \RuntimeException('Stock insuffisant pour "'.$product->name.'". Il ne reste que '.$available.' article(s).');
                        }
                    }
                }

                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => 'CMD-'.strtoupper(Str::random(8)),
                    'customer_name' => $data['customer_name'],
                    'customer_email' => $data['customer_email'] ?? null,
                    'customer_phone' => $data['customer_phone'],
                    'customer_address' => $data['customer_address'],
                    'city' => $data['city'],
                    'country' => $data['country'] ?? 'Togo',
                    'subtotal' => $subtotal,
                    'shipping' => $shipping,
                    'discount' => 0,
                    'total' => $total,
                    'status' => 'pending',
                    'notes' => $data['notes'] ?? null,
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
                }

                Payment::create([
                    'order_id' => $order->id,
                    'method' => $data['payment_method'],
                    'reference' => 'PAY-'.strtoupper(Str::random(10)),
                    'amount' => $total,
                    'status' => 'pending',
                ]);

                OrderStatusHistory::create([
                    'order_id' => $order->id,
                    'user_id' => auth()->id(),
                    'from_status' => null,
                    'to_status' => 'pending',
                    'note' => 'Commande créée',
                ]);

                if ($user = auth()->user()) {
                    $user->fill([
                        'name' => $data['customer_name'],
                        'phone' => $data['customer_phone'],
                        'address' => $data['customer_address'],
                        'city' => $data['city'],
                        'country' => $data['country'] ?? $user->country ?? 'Togo',
                    ])->save();
                }

                // 1.1: déduction atomique à la création de commande.
                $this->stockService->deductForOrder($order);

                return $order;
            });

            $this->cart->markRecovered();
            $this->cart->clear();

            AdminNotification::create([
                'type' => 'order',
                'message' => 'Nouvelle commande '.$order->order_number.' reçue.',
                'link' => route('admin.orders.show', $order),
            ]);

            return redirect()->route('checkout.confirmation', $order)
                ->with('success', 'Votre commande a été enregistrée avec succès.');

        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            report($e);

            return redirect()->back()->withInput()->with('error', 'Une erreur est survenue lors du traitement de votre commande. Veuillez réessayer.');
        }
    }

    public function confirmation(Order $order)
    {
        abort_unless(
            $order->user_id === auth()->id() || auth()->user()?->isAdmin(),
            403
        );

        $order->load(['items.product', 'payment']);

        return view('front.pages.confirmation', compact('order'));
    }
}
