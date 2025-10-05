<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        try {
            DB::statement('CREATE INDEX IF NOT EXISTS "products_lower_name_index" ON "products"(lower(name))');
        } catch (\Throwable $e) {}
    }
    public function down(): void {
        try {
            DB::statement('DROP INDEX IF EXISTS "products_lower_name_index"');
        } catch (\Throwable $e) {}
    }
};
