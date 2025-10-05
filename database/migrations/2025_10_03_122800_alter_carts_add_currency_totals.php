<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('carts', function (Blueprint $t) {
            if (!Schema::hasColumn('carts', 'currency')) {
                $t->string('currency', 3)->default('USD')->after('id');
            }
            if (!Schema::hasColumn('carts', 'totals')) {
                $t->json('totals')->nullable()->after('currency');
            }
        });
    }

    public function down(): void {
        Schema::table('carts', function (Blueprint $t) {
            if (Schema::hasColumn('carts', 'totals'))   $t->dropColumn('totals');
            if (Schema::hasColumn('carts', 'currency')) $t->dropColumn('currency');
        });
    }
};
