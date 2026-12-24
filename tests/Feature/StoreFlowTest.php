<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_renders(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_contact_form_stores_message_and_notifies_admin(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Awa Test',
            'email' => 'awa@example.com',
            'message' => 'Bonjour, je souhaite plus d\'informations.',
        ]);

        $response->assertRedirect(route('home').'#contact');

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'awa@example.com',
        ]);
        $this->assertDatabaseHas('admin_notifications', [
            'type' => 'contact',
        ]);
    }

    public function test_cart_add_and_checkout_creates_order(): void
    {
        Setting::create(['site_name' => "LOLI'SON GLOBAL", 'shipping_fee' => 1000]);
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'manage_stock' => false,
            'stock' => 0,
            'price' => 5000,
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)->postJson('/panier/ajouter', [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertOk()->assertJson(['success' => true, 'cart_count' => 2]);

        $response = $this->post('/commander/traiter', [
            'customer_name' => 'Awa Test',
            'customer_email' => 'awa@example.com',
            'customer_phone' => '90000000',
            'customer_address' => 'Rue 1',
            'city' => 'Lomé',
            'country' => 'Togo',
            'payment_method' => 'cash',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseCount('orders', 1);

        $order = Order::first();
        $this->assertSame('Awa Test', $order->customer_name);
        $this->assertEquals(11000, (float) $order->total);
    }

    public function test_catalog_and_search_respond(): void
    {
        Product::factory()->create();

        $this->get('/boutique')->assertOk();
        $this->get('/recherche?q=test')->assertOk();
    }

    public function test_guest_cannot_access_cart_or_add_products(): void
    {
        $product = Product::factory()->create();

        $this->get('/panier')->assertRedirect(route('login'));

        $this->postJson('/panier/ajouter', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(401);
    }

    public function test_customer_with_incomplete_profile_must_complete_it_before_adding_to_cart(): void
    {
        $user = User::factory()->create(['address' => null, 'city' => null]);
        $product = Product::factory()->create();

        $this->actingAs($user)->postJson('/panier/ajouter', [
            'product_id' => $product->id,
            'quantity' => 1,
        ])->assertStatus(422)
            ->assertJson([
                'success' => false,
                'redirect' => route('profile.edit'),
            ]);

        $this->assertDatabaseCount('carts', 0);
    }
}
