<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {

            $table->id();

            // Catégorie
            $table->foreignId('category_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Informations générales
            $table->string('name', 200);
            $table->string('slug')->unique();
            $table->string('sku')->unique();

            $table->string('brand')->nullable();

            $table->string('short_description', 255)->nullable();

            $table->longText('description')->nullable();

            // Prix
            $table->decimal('price', 12, 2);

            // Promotion
            $table->decimal('sale_price', 12, 2)->nullable();
            $table->timestamp('sale_starts_at')->nullable();
            $table->timestamp('sale_ends_at')->nullable();

            // Stock
            $table->boolean('manage_stock')->default(true);
            $table->unsignedInteger('stock')->default(0);

            // Poids
            $table->decimal('weight', 8, 2)->nullable();

            // Statistiques
            $table->unsignedInteger('views')->default(0);

            // Produit mis en avant
            $table->boolean('featured')->default(false);

            // Produit actif
            $table->boolean('status')->default(true);

            $table->timestamps();

            // Index
            $table->index('category_id');
            $table->index('featured');
            $table->index('status');
            $table->index('price');
            $table->index('views');
            $table->index('sale_starts_at');
            $table->index('sale_ends_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
