<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('order_item_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('product_batch_id')
                ->nullable()
                ->constrained('product_batches')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->unsignedInteger('quantity');

            $table->timestamps();

            $table->index('order_item_id');
            $table->index('product_batch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_batches');
    }
};
