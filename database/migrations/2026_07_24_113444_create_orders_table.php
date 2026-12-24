<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            // Client connecté (optionnel)
            $table->foreignId('user_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('order_number')->unique();

            $table->string('customer_name');

            $table->string('customer_email')->nullable();

            $table->string('customer_phone');

            $table->string('customer_address');

            $table->string('city');

            $table->string('country')->default('Togo');

            $table->decimal('subtotal', 12, 2);

            $table->decimal('shipping', 12, 2)->default(0);

            $table->decimal('discount', 12, 2)->default(0);

            $table->decimal('total', 12, 2);

            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'preparation',
                'shipped',
                'delivered',
                'cancelled',
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('status');
            $table->index('customer_phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
