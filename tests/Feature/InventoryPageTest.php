<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventoryPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_inventory_journal_with_computed_columns(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create([
            'name' => 'Produit Inventaire',
            'price' => 10000,
            'manage_stock' => true,
            'stock_managed_by_batches' => true,
        ]);

        $batch = $product->batches()->create([
            'batch_number' => 'LOT-TEST-001',
            'received_at' => '2026-01-01',
            'expiration_date' => null,
            'quantity_initial' => 20,
            'quantity_remaining' => 15,
            'purchase_cost' => 4000,
        ]);

        StockMovement::create([
            'product_id' => $product->id,
            'product_batch_id' => $batch->id,
            'type' => StockMovement::TYPE_IN,
            'quantity' => 20,
            'quantity_before' => 0,
            'quantity_after' => 20,
            'reason' => 'Stock initial (migration)',
        ]);

        $order = Order::factory()->create([
            'order_number' => 'CMD-TEST-001',
        ]);
        $order->forceFill(['created_at' => '2026-02-01 10:00:00'])->save();

        $item = OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => 5,
            'price' => 10000,
            'total' => 50000,
        ]);

        $item->batches()->create([
            'product_batch_id' => $batch->id,
            'quantity' => 5,
        ]);

        StockMovement::create([
            'product_id' => $product->id,
            'product_batch_id' => $batch->id,
            'type' => StockMovement::TYPE_OUT,
            'quantity' => 5,
            'quantity_before' => 20,
            'quantity_after' => 15,
            'reason' => 'Sortie FEFO',
            'note' => 'Commande CMD-TEST-001',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.inventory.index'));

        $response->assertOk();
        $response->assertSee('Inventaire');
        $response->assertSee('Num fact');
        $response->assertSee('Désignation');
        $response->assertSee('Stock initial');
        $response->assertSee('Qté achetée');
        $response->assertSee('Stock de base');
        $response->assertSee("Coût d'achat Unitaire", false);
        $response->assertSee('Coût total Achat');
        $response->assertSee('Prix de vente unitaire');
        $response->assertSee('Qté vendue');
        $response->assertSee("Chiffre d'affaires", false);
        $response->assertSee('Marge réalisée');
        $response->assertSee('Stock final');
        $response->assertSee('Obs.');
        $response->assertSee('Produit Inventaire');
        $response->assertSee('LOT-TEST-001');
        $response->assertSee('CMD-TEST-001');
        $response->assertSee('80 000');
        $response->assertSee('50 000');
        $response->assertSee('30 000');
    }

    public function test_customer_cannot_view_inventory_journal(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('admin.inventory.index'))
            ->assertForbidden();
    }
}
