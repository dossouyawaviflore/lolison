<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $users = User::where('role', 'customer')->get();
        $products = Product::all();

        for ($i = 1; $i <= 10; $i++) {
            $user = $users->random();
            $itemsCount = rand(1, 4);
            $subtotal = 0;
            $items = [];

            for ($j = 0; $j < $itemsCount; $j++) {
                $product = $products->random();
                $quantity = rand(1, 3);
                $price = (float) $product->current_price;
                $total = $price * $quantity;
                $subtotal += $total;
                $items[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $total,
                ];
            }

            $shipping = 2000;
            $total = $subtotal + $shipping;
            $status = $statuses[array_rand($statuses)];
            $daysAgo = rand(1, 30);

            $order = Order::create([
                'user_id' => $user->id,
                'order_number' => 'CMD-' . str_pad(1000 + $i, 4, '0', STR_PAD_LEFT),
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone ?? '+22890000000',
                'customer_address' => 'Adresse du client ' . $i,
                'city' => 'Lomé',
                'country' => 'Togo',
                'subtotal' => $subtotal,
                'shipping' => $shipping,
                'discount' => 0,
                'total' => $total,
                'status' => $status,
                'notes' => $i % 3 === 0 ? 'Livraison en soirée de préférence.' : null,
                'created_at' => Carbon::now()->subDays($daysAgo),
                'updated_at' => Carbon::now()->subDays($daysAgo),
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            $paymentStatus = $status === 'delivered' ? 'paid' : ($status === 'cancelled' ? 'failed' : 'pending');
            Payment::create([
                'order_id' => $order->id,
                'method' => collect(['cash', 'tmoney', 'flooz', 'card'])->random(),
                'reference' => 'PAY-' . strtoupper(Str::random(8)),
                'amount' => $total,
                'status' => $paymentStatus,
                'paid_at' => $paymentStatus === 'paid' ? Carbon::now()->subDays($daysAgo) : null,
            ]);
        }
    }
}
