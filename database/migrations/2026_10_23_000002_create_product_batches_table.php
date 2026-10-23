<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_batches', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->string('batch_number');
            $table->date('received_at')->nullable();
            $table->date('expiration_date')->nullable();

            $table->unsignedInteger('quantity_initial')->default(0);
            $table->unsignedInteger('quantity_remaining')->default(0);

            $table->decimal('purchase_cost', 12, 2)->nullable();
            $table->string('supplier')->nullable();

            $table->boolean('is_legacy')->default(false);

            $table->timestamps();

            $table->unique(['product_id', 'batch_number']);
            $table->index('expiration_date');
            $table->index(['product_id', 'expiration_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_batches');
    }
};
