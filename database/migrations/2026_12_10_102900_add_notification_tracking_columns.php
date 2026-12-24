<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->timestamp('low_stock_alert_sent_at')->nullable()->after('stock_managed_by_batches');
            $table->timestamp('expiration_alert_sent_at')->nullable()->after('low_stock_alert_sent_at');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('processing_notified_at')->nullable()->after('stock_deducted_at');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('processing_notified_at');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['low_stock_alert_sent_at', 'expiration_alert_sent_at']);
        });
    }
};
