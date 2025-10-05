<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // مستودعات
        Schema::create('warehouses', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('code')->unique();
            $t->timestamps();
        });

        // أرصدة المخزون
        Schema::create('stocks', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('product_variant_id');
            $t->unsignedBigInteger('warehouse_id');
            $t->integer('qty')->default(0);
            $t->timestamps();

            $t->unique(['product_variant_id','warehouse_id']);
            $t->foreign('product_variant_id')
              ->references('id')->on('product_variants')
              ->cascadeOnDelete();
            $t->foreign('warehouse_id')
              ->references('id')->on('warehouses')
              ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
        Schema::dropIfExists('warehouses');
    }
};
