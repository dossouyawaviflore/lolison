<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('dci')->nullable()->after('slug');
            $table->text('composition')->nullable()->after('dci');
            $table->string('code')->nullable()->after('composition');
        });

        DB::table('products')->orderBy('id')->chunkById(100, function ($products) {
            foreach ($products as $product) {
                DB::table('products')->where('id', $product->id)->update([
                    'code' => $product->sku,
                    'dci' => $product->dci ?: $product->slug,
                ]);
            }
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unique('code');
            $table->index('dci');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropIndex(['dci']);
            $table->dropColumn(['dci', 'composition', 'code']);
        });
    }
};
