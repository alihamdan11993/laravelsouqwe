<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->uuid('cart_id');
            $t->unsignedBigInteger('product_variant_id');
            $t->unsignedInteger('qty')->default(1);
            $t->decimal('price', 10, 2)->default(0)->unsigned(); // ✅ تعديل هنا
            $t->timestamps();

            // إذا مفعل المفاتيح الأجنبية
            // $t->foreign('cart_id')->references('id')->on('carts')->onDelete('cascade');
            // $t->foreign('product_variant_id')->references('id')->on('product_variants');
        });
    }

    public function down(): void {
        Schema::dropIfExists('cart_items');
    }
};
