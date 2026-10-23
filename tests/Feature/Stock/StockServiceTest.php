<?php

namespace Tests\Feature\Stock;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockServiceTest extends TestCase
{
    use RefreshDatabase;

    protected StockService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(StockService::class);
    }

    private function makeProduct(array $attributes = []): Product
    {
        return Product::factory()->create($attributes);
    }

    public function test_fefo_deducts_earliest_expiration_batch_first(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true, 'manage_stock' => true]);

        $late = $product->batches()->create([
            'batch_number' => 'LATE',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(60)->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);

        $early = $product->batches()->create([
            'batch_number' => 'EARLY',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(5)->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);

        $order = Order::factory()->create();
        $item = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 12,
            'price' => 1000,
            'total' => 12000,
        ]);

        $this->service->deductByFefo($product, $order, $item);

        $this->assertSame(0, $early->fresh()->quantity_remaining);
        $this->assertSame(8, $late->fresh()->quantity_remaining);
        $this->assertSame(12, $item->batches()->sum('quantity'));
    }

    public function test_deduct_for_order_is_idempotent(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true, 'manage_stock' => true]);
        $product->batches()->create([
            'batch_number' => 'B1',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(30)->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);
        $this->service->syncGlobalStock($product);

        $order = Order::factory()->create();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 3,
            'price' => 1000,
            'total' => 3000,
        ]);

        $first = $this->service->deductForOrder($order);
        $second = $this->service->deductForOrder($order->fresh());

        $this->assertTrue($first);
        $this->assertFalse($second);
        $this->assertSame(7, $product->fresh()->batches()->sum('quantity_remaining'));
    }

    public function test_deduct_refuses_expired_batch_stock(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true, 'manage_stock' => true]);
        $product->batches()->create([
            'batch_number' => 'EXPIRED',
            'received_at' => now()->subDays(40)->toDateString(),
            'expiration_date' => now()->subDays(2)->toDateString(),
            'quantity_initial' => 5,
            'quantity_remaining' => 5,
        ]);

        $order = Order::factory()->create();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 1,
            'price' => 1000,
            'total' => 1000,
        ]);

        $this->expectException(\Exception::class);
        $this->service->deductForOrder($order);
    }

    public function test_deduct_refuses_when_stock_insufficient(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true, 'manage_stock' => true]);
        $product->batches()->create([
            'batch_number' => 'SMALL',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(30)->toDateString(),
            'quantity_initial' => 2,
            'quantity_remaining' => 2,
        ]);

        $order = Order::factory()->create();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 5,
            'price' => 1000,
            'total' => 5000,
        ]);

        $this->expectException(\Exception::class);
        $this->service->deductForOrder($order);
    }

    public function test_release_for_order_restores_batch_quantities(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true, 'manage_stock' => true]);
        $product->batches()->create([
            'batch_number' => 'B1',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(30)->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);

        $order = Order::factory()->create();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 4,
            'price' => 1000,
            'total' => 4000,
        ]);

        $this->service->deductForOrder($order);
        $this->assertSame(6, $product->fresh()->batches()->sum('quantity_remaining'));

        $this->service->releaseForOrder($order->fresh());
        $this->assertSame(10, $product->fresh()->batches()->sum('quantity_remaining'));
        $this->assertNull($order->fresh()->stock_deducted_at);
    }

    public function test_add_stock_creates_batch_and_movement(): void
    {
        $product = $this->makeProduct(['stock' => 0]);

        $batch = $this->service->addStock($product, 20, [
            'batch_number' => 'NEW-1',
            'expiration_date' => now()->addDays(45)->toDateString(),
        ], 'Reception fournisseur');

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'batch_number' => 'NEW-1',
            'quantity_remaining' => 20,
        ]);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'in',
            'quantity' => 20,
            'quantity_after' => 20,
        ]);
        $this->assertSame(20, $product->fresh()->stock);
    }

    public function test_adjust_stock_requires_reason(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true]);
        $batch = $product->batches()->create([
            'batch_number' => 'B1',
            'received_at' => now()->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);

        $this->expectException(\InvalidArgumentException::class);
        $this->service->adjustStock($product, $batch, -2, '');
    }

    public function test_adjust_stock_records_adjustment_movement(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true]);
        $batch = $product->batches()->create([
            'batch_number' => 'B1',
            'received_at' => now()->toDateString(),
            'quantity_initial' => 10,
            'quantity_remaining' => 10,
        ]);

        $this->service->adjustStock($product, $batch, -3, 'Casse en entrepot');

        $this->assertSame(7, $batch->fresh()->quantity_remaining);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'product_batch_id' => $batch->id,
            'type' => 'adjustment',
            'quantity' => -3,
            'quantity_before' => 10,
            'quantity_after' => 7,
        ]);
    }

    public function test_available_stock_excludes_expired_batches(): void
    {
        $product = $this->makeProduct(['stock_managed_by_batches' => true, 'manage_stock' => true]);
        $product->batches()->create([
            'batch_number' => 'VALID',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(30)->toDateString(),
            'quantity_initial' => 6,
            'quantity_remaining' => 6,
        ]);
        $product->batches()->create([
            'batch_number' => 'EXPIRED',
            'received_at' => now()->subDays(40)->toDateString(),
            'expiration_date' => now()->subDays(3)->toDateString(),
            'quantity_initial' => 9,
            'quantity_remaining' => 9,
        ]);

        $this->assertSame(6, $this->service->getAvailableStock($product->fresh()));
    }
}
