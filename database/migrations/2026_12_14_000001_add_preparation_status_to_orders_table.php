<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $statuses = ['pending', 'confirmed', 'processing', 'preparation', 'shipped', 'delivered', 'cancelled'];

    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        $list = "'".implode("','", $this->statuses)."'";

        DB::statement("ALTER TABLE orders MODIFY status ENUM({$list}) NOT NULL DEFAULT 'pending'");
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::table('orders')->where('status', 'preparation')->update(['status' => 'processing']);

        $statuses = array_values(array_diff($this->statuses, ['preparation']));
        $list = "'".implode("','", $statuses)."'";

        DB::statement("ALTER TABLE orders MODIFY status ENUM({$list}) NOT NULL DEFAULT 'pending'");
    }
};
