<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->string('type')->default('simple'); // simple, configurable
            $t->json('name');
            $t->json('slug');
            $t->text('short_description')->nullable();
            $t->longText('description')->nullable();
            $t->unsignedBigInteger('brand_id')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('product_images', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('product_id');
            $t->string('path');       // storage paths
            $t->unsignedInteger('position')->default(0);
            $t->boolean('is_primary')->default(false);
            $t->timestamps();
            $t->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
        });

        Schema::create('product_variants', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('product_id');
            $t->string('sku')->unique();
            $t->decimal('price', 12, 2);
            $t->decimal('compare_at_price', 12, 2)->nullable();
            $t->decimal('cost', 12, 2)->nullable();
            $t->decimal('weight', 10, 3)->nullable();
            $t->json('attributes');   // {"color":"Black","size":"M"}
            $t->boolean('is_active')->default(true);
            $t->timestamps();

            $t->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $t->index('product_id');
        });
    }
    public function down(): void {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
    }
};
