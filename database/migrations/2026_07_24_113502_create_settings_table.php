<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {

            $table->id();

            $table->string('site_name');

            $table->string('logo')->nullable();

            $table->string('favicon')->nullable();

            $table->string('email')->nullable();

            $table->string('phone')->nullable();

            $table->string('whatsapp')->nullable();

            $table->string('facebook')->nullable();

            $table->string('instagram')->nullable();

            $table->string('linkedin')->nullable();

            $table->string('address')->nullable();

            $table->decimal('shipping_fee',12,2)->default(0);

            $table->string('currency')->default('FCFA');

            $table->boolean('maintenance')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
