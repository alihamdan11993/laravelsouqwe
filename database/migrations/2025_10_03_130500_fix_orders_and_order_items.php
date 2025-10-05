<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (!Schema::hasTable('orders')) {
            Schema::create('orders', function (Blueprint $t) {
                $t->id();
                $t->string('increment_id')->index();    // معرّف الطلب (نصّ)
                $t->string('status')->default('pending');
                $t->string('currency', 3)->default('USD');
                $t->json('billing_address')->nullable();
                $t->json('shipping_address')->nullable();
                $t->json('totals')->nullable();
                $t->timestamps();
            });
        } else {
            Schema::table('orders', function (Blueprint $t) {
                if (!Schema::hasColumn('orders', 'increment_id'))     $t->string('increment_id')->nullable()->index();
                if (!Schema::hasColumn('orders', 'status'))           $t->string('status')->default('pending');
                if (!Schema::hasColumn('orders', 'currency'))         $t->string('currency', 3)->default('USD');
                if (!Schema::hasColumn('orders', 'billing_address'))  $t->json('billing_address')->nullable();
                if (!Schema::hasColumn('orders', 'shipping_address')) $t->json('shipping_address')->nullable();
                if (!Schema::hasColumn('orders', 'totals'))           $t->json('totals')->nullable();
            });
        }

        if (!Schema::hasTable('order_items')) {
            Schema::create('order_items', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('order_id');
                $t->unsignedBigInteger('product_variant_id');
                $t->unsignedInteger('qty')->default(1);
                $t->unsignedDecimal('price', 10, 2)->default(0);
                $t->timestamps();
                // مفاتيح خارجية (اختياري مع SQLite):
                // $t->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
                // $t->foreign('product_variant_id')->references('id')->on('product_variants');
            });
        }
    }

    public function down(): void {
        if (Schema::hasTable('order_items')) {
            Schema::drop('order_items');
        }
        // ما نلمس orders نزولاً لتجنّب حذف بيانات قديمة
    }
};
