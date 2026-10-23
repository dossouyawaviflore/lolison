<?php

namespace Tests\Feature\Stock;

use App\Mail\OrderProcessingMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderStatusServiceTest extends TestCase
{
    use RefreshDatabase;

    protected OrderStatusService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(OrderStatusService::class);
    }

    public function test_transition_to_processing_deducts_stock_and_sends_mail(): void
    {
        Mail::fake();

        $product = Product::factory()->create([
            'stock_managed_by_batches' => true,
            'manage_stock' => true,
        ]);
        $product->batches()->create([
            'batch_number' => 'B1',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(30)->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);

        $order = Order::factory()->create(['status' => 'pending']);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'price' => 1000,
            'total' => 3000,
        ]);

        $this->service->updateStatus($order, 'processing');

        $this->assertSame('processing', $order->fresh()->status);
        $this->assertNotNull($order->fresh()->stock_deducted_at);
        $this->assertSame(7, $product->fresh()->batches()->sum('quantity_remaining'));
        Mail::assertSent(OrderProcessingMail::class);
    }

    public function test_invalid_transition_is_rejected(): void
    {
        $order = Order::factory()->create(['status' => 'delivered']);

        $this->expectException(\InvalidArgumentException::class);
        $this->service->updateStatus($order, 'pending');
    }

    public function test_history_is_recorded(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $order = Order::factory()->create(['status' => 'pending']);

        $this->service->updateStatus($order, 'confirmed', 'Validation manuelle');

        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'user_id' => $admin->id,
            'from_status' => 'pending',
            'to_status' => 'confirmed',
            'note' => 'Validation manuelle',
        ]);
        $this->assertSame(1, OrderStatusHistory::where('order_id', $order->id)->count());
    }

    public function test_cancellation_releases_deducted_stock(): void
    {
        $product = Product::factory()->create([
            'stock_managed_by_batches' => true,
            'manage_stock' => true,
        ]);
        $product->batches()->create([
            'batch_number' => 'B1',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(30)->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);

        $order = Order::factory()->create(['status' => 'pending']);
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 4,
            'price' => 1000,
            'total' => 4000,
        ]);

        $this->service->updateStatus($order, 'processing');
        $this->assertSame(6, $product->fresh()->batches()->sum('quantity_remaining'));

        $this->service->updateStatus($order->fresh(), 'cancelled');
        $this->assertSame(10, $product->fresh()->batches()->sum('quantity_remaining'));
    }
}
