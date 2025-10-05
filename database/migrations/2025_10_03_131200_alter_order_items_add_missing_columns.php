<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('order_items')) {
            Schema::table('order_items', function (Blueprint $t) {
                if (!Schema::hasColumn('order_items', 'order_id')) {
                    $t->unsignedBigInteger('order_id')->nullable();
                }
                if (!Schema::hasColumn('order_items', 'product_variant_id')) {
                    $t->unsignedBigInteger('product_variant_id')->nullable();
                }
                if (!Schema::hasColumn('order_items', 'qty')) {
                    $t->unsignedInteger('qty')->default(1);
                }
                if (!Schema::hasColumn('order_items', 'price')) {
                    // نخزّن السعر بالسنتات كـ INTEGER (يتماشى مع البيانات الحالية 299)
                    $t->unsignedInteger('price')->default(0);
                    // لو تبي كسور عشرية بدل سنتات: استخدم
                    // $t->decimal('price', 10, 2)->default(0);
                }
                if (!Schema::hasColumn('order_items', 'created_at')) {
                    $t->timestamp('created_at')->nullable();
                }
                if (!Schema::hasColumn('order_items', 'updated_at')) {
                    $t->timestamp('updated_at')->nullable();
                }
            });
        } else {
            // احتياط: لو الجدول مش موجود، ننشئه كاملًا
            Schema::create('order_items', function (Blueprint $t) {
                $t->id();
                $t->unsignedBigInteger('order_id');
                $t->unsignedBigInteger('product_variant_id');
                $t->unsignedInteger('qty')->default(1);
                $t->unsignedInteger('price')->default(0);
                $t->timestamps();
            });
        }
    }

    public function down(): void {
        // متروك فارغًا لتجنّب فقد البيانات
    }
};
