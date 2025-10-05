<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // فهرسة مفاتيح الربط في order_items
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $t) {
                if (Schema::hasColumn('order_items', 'order_id')) {
                    $t->index('order_id', 'order_items_order_id_index');
                }
                if (Schema::hasColumn('order_items', 'product_variant_id')) {
                    $t->index('product_variant_id', 'order_items_product_variant_id_index');
                }
            });
        }

        // جعل increment_id فريدًا في orders
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'increment_id')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->unique('increment_id', 'orders_increment_id_unique');
            });
        }
    }

    public function down(): void {
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $t) {
                // إسقاط الفهارس بالاسم الذي عرّفناه
                $t->dropIndex('order_items_order_id_index');
                $t->dropIndex('order_items_product_variant_id_index');
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->dropUnique('orders_increment_id_unique');
            });
        }
    }
};

