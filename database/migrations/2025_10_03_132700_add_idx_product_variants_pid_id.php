<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        try { DB::statement('CREATE INDEX IF NOT EXISTS "product_variants_product_id_id_index" ON "product_variants" ("product_id","id")'); } catch (\Throwable $e) {}
    }
    public function down(): void {
        try { DB::statement('DROP INDEX IF EXISTS "product_variants_product_id_id_index"'); } catch (\Throwable $e) {}
    }
};
