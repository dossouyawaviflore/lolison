<?php

namespace Tests\Feature\Stock;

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
}
