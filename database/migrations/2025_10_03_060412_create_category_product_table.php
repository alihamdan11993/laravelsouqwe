<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('category_product')) {
            Schema::create('category_product', function (Blueprint $t) {
                $t->unsignedBigInteger('category_id');
                $t->unsignedBigInteger('product_id');
                $t->primary(['category_id','product_id']);
                $t->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
                $t->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('category_product');
    }
};
