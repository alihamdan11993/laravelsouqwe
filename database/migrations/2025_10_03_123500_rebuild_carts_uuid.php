<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::enableForeignKeyConstraints();

        Schema::create('carts', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('currency', 3)->default('USD');
            $t->json('totals')->nullable();
            $t->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $t) {
            $t->bigIncrements('id');
            $t->uuid('cart_id');
            $t->unsignedBigInteger('product_variant_id');
            $t->unsignedInteger('qty')->default(1);
            $t->decimal('price', 10, 2)->default(0);
            $t->timestamps();

            $t->foreign('cart_id')->references('id')->on('carts')->cascadeOnDelete();
            $t->foreign('product_variant_id')->references('id')->on('product_variants')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
