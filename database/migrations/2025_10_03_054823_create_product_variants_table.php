<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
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

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
