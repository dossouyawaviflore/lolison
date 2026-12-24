<?php

namespace Tests\Feature\Stock;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminStockAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_stock_management(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.stocks.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_stocks_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Product::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.stocks.index'))
            ->assertOk();
    }

    public function test_admin_can_view_batches_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Product::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.batches.index'))
            ->assertOk();
    }

    public function test_admin_can_update_a_batch(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create(['manage_stock' => true]);
        $batch = $product->batches()->create([
            'batch_number' => 'B1',
            'received_at' => now()->toDateString(),
            'expiration_date' => now()->addDays(30)->toDateString(),
            'quantity_initial' => 5,
            'quantity_remaining' => 5,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.batches.edit', $batch))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.batches.update', $batch), [
                'batch_number' => 'B2',
                'received_at' => now()->toDateString(),
                'expiration_date' => now()->addDays(60)->toDateString(),
                'purchase_cost' => 1250,
                'supplier' => 'Fournisseur Test',
            ])
            ->assertRedirect(route('admin.batches.show', $batch));

        $this->assertDatabaseHas('product_batches', [
            'id' => $batch->id,
            'batch_number' => 'B2',
            'supplier' => 'Fournisseur Test',
        ]);
    }

    public function test_admin_can_set_order_status_to_preparation(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $order = Order::factory()->create(['status' => 'confirmed']);

        $response = $this->actingAs($admin)
            ->post(route('admin.orders.status', $order), ['status' => 'preparation']);

        $response->assertRedirect(route('admin.orders.show', $order));
        $response->assertSessionMissing('error');

        $this->assertSame('preparation', $order->fresh()->status);
    }
}
