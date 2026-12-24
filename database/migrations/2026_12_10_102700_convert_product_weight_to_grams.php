<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('products')
            ->whereNotNull('weight')
            ->orderBy('id')
            ->chunkById(100, function ($products) {
                foreach ($products as $product) {
                    DB::table('products')->where('id', $product->id)->update([
                        'weight' => round(((float) $product->weight) * 1000, 2),
                    ]);
                }
            });
    }

    public function down(): void
    {
        DB::table('products')
            ->whereNotNull('weight')
            ->orderBy('id')
            ->chunkById(100, function ($products) {
                foreach ($products as $product) {
                    DB::table('products')->where('id', $product->id)->update([
                        'weight' => round(((float) $product->weight) / 1000, 2),
                    ]);
                }
            });
    }
};
