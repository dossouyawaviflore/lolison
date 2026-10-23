<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $products = DB::table('products')->orderBy('id')->get();

        foreach ($products as $product) {
            if ((int) $product->stock <= 0) {
                continue;
            }

            $batchId = DB::table('product_batches')->insertGetId([
                'product_id' => $product->id,
                'batch_number' => 'LEGACY-' . $product->sku . '-' . $product->id,
                'received_at' => $product->created_at ? date('Y-m-d', strtotime($product->created_at)) : null,
                'expiration_date' => null,
                'quantity_initial' => (int) $product->stock,
                'quantity_remaining' => (int) $product->stock,
                'purchase_cost' => null,
                'supplier' => null,
                'is_legacy' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('stock_movements')->insert([
                'product_id' => $product->id,
                'product_batch_id' => $batchId,
                'order_id' => null,
                'user_id' => null,
                'type' => 'in',
                'quantity' => (int) $product->stock,
                'quantity_before' => 0,
                'quantity_after' => (int) $product->stock,
                'reason' => 'Stock initial (migration)',
                'note' => 'Lot cree automatiquement lors de la migration vers la gestion par lots.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        DB::table('stock_movements')->where('reason', 'Stock initial (migration)')->delete();
        DB::table('product_batches')->where('is_legacy', true)->delete();
    }
};
