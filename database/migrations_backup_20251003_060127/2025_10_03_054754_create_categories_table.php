<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->json('name');                    // {"ar":"..","en":".."}
            $t->json('slug');                    // {"ar":"..","en":".."}
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->unsignedInteger('position')->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index('parent_id');
        });

        Schema::create('category_product', function (Blueprint $t) {
            $t->unsignedBigInteger('category_id');
            $t->unsignedBigInteger('product_id');
            $t->primary(['category_id','product_id']);
            $t->foreign('category_id')->references('id')->on('categories')->cascadeOnDelete();
            $t->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });
    }
    public function down(): void {
        Schema::dropIfExists('category_product');
        Schema::dropIfExists('categories');
    }
};
