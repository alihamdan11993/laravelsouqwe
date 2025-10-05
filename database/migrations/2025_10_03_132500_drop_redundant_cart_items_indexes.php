<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        try { DB::statement('DROP INDEX IF EXISTS "cart_items_cart_id_index"'); } catch (\Throwable $e) {}
        try { DB::statement('DROP INDEX IF EXISTS "cart_items_product_variant_id_index"'); } catch (\Throwable $e) {}
    }
    public function down(): void {
        // رجوع اختياري، نعيد إنشاءهما إن لزم
        try { DB::statement('CREATE INDEX IF NOT EXISTS "cart_items_cart_id_index" ON "cart_items" ("cart_id")'); } catch (\Throwable $e) {}
        try { DB::statement('CREATE INDEX IF NOT EXISTS "cart_items_product_variant_id_index" ON "cart_items" ("product_variant_id")'); } catch (\Throwable $e) {}
    }
};
