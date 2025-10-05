<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('cart_items')) {
            Schema::table('cart_items', function (Blueprint $t) {
                if (Schema::hasColumn('cart_items','cart_id')) {
                    $t->index('cart_id', 'cart_items_cart_id_index');
                }
                if (Schema::hasColumn('cart_items','product_variant_id')) {
                    $t->index('product_variant_id', 'cart_items_product_variant_id_index');
                }
                // فريد مركّب لمنع صفين لنفس (cart_id, product_variant_id)
                if (Schema::hasColumn('cart_items','cart_id') && Schema::hasColumn('cart_items','product_variant_id')) {
                    $t->unique(['cart_id','product_variant_id'], 'cart_items_cart_variant_unique');
                }
            });
        }
    }

    public function down(): void {
        if (Schema::hasTable('cart_items')) {
            Schema::table('cart_items', function (Blueprint $t) {
                try { $t->dropUnique('cart_items_cart_variant_unique'); } catch (\Throwable $e) {}
                try { $t->dropIndex('cart_items_cart_id_index'); } catch (\Throwable $e) {}
                try { $t->dropIndex('cart_items_product_variant_id_index'); } catch (\Throwable $e) {}
            });
        }
    }
};
