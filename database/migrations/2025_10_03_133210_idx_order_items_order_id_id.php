<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        try {
            DB::statement('CREATE INDEX IF NOT EXISTS "order_items_order_id_id_index" ON "order_items"(order_id, id)');
        } catch (\Throwable $e) {}
    }
    public function down(): void {
        try {
            DB::statement('DROP INDEX IF EXISTS "order_items_order_id_id_index"');
        } catch (\Throwable $e) {}
    }
};
