<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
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
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
