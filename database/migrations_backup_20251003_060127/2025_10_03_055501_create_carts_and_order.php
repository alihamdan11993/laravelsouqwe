<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // سلال
        Schema::create('carts', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->unsignedBigInteger('customer_id')->nullable(); // users (اختياري لاحقاً)
            $t->string('currency', 3)->default('USD');
            $t->json('totals')->nullable(); // subtotal, discount, shipping, tax, grand_total
            $t->timestamps();
        });

        // عناصر السلة
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->uuid('cart_id');
            $t->unsignedBigInteger('product_variant_id');
            $t->integer('qty');
            $t->decimal('price', 12, 2);
            $t->json('meta')->nullable();
            $t->timestamps();

            $t->foreign('cart_id')->references('id')->on('carts')->cascadeOnDelete();
            $t->foreign('product_variant_id')->references('id')->on('product_variants')->cascadeOnDelete();
        });

        // طلبات
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('increment_id')->unique();
            $t->unsignedBigInteger('customer_id')->nullable();
            $t->string('status')->default('pending'); // pending, paid, shipped...
            $t->string('currency', 3)->default('USD');
            $t->json('billing_address');
            $t->json('shipping_address')->nullable();
            $t->json('totals');
            $t->timestamps();
        });

        // عناصر الطلب
        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('order_id');
            $t->unsignedBigInteger('product_variant_id');
            $t->integer('qty');
            $t->decimal('price', 12, 2);
            $t->json('meta')->nullable();
            $t->timestamps();

            $t->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
            $t->foreign('product_variant_id')->references('id')->on('product_variants')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
