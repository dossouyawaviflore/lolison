<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $slug = Str::slug($name) . '-' . fake()->unique()->numberBetween(1, 999999);
        $code = 'PRD-' . strtoupper(Str::random(8));

        return [
            'category_id' => Category::factory(),
            'name' => ucfirst($name),
            'slug' => $slug,
            'dci' => ucfirst($name),
            'composition' => fake()->optional()->sentence(),
            'code' => $code,
            'sku' => $code,
            'brand' => fake()->optional()->company(),
            'short_description' => fake()->sentence(),
            'description' => fake()->paragraph(),
            'price' => fake()->numberBetween(1000, 50000),
            'manage_stock' => true,
            'stock' => 0,
            'min_stock' => 5,
            'reserved_stock' => 0,
            'has_expiration' => false,
            'stock_managed_by_batches' => false,
            'weight' => fake()->optional()->numberBetween(50, 5000),
            'featured' => false,
            'status' => true,
        ];
    }
}
