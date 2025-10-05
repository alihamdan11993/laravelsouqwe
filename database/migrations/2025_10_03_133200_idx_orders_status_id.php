<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        try {
            // SQLite يقدر يمشي عكسيًا على الفهرس، فوجود (status, id) يكفي لـ ORDER BY id DESC
            DB::statement('CREATE INDEX IF NOT EXISTS "orders_status_id_index" ON "orders"(status, id)');
        } catch (\Throwable $e) {}
    }
    public function down(): void {
        try {
            DB::statement('DROP INDEX IF EXISTS "orders_status_id_index"');
        } catch (\Throwable $e) {}
    }
};
