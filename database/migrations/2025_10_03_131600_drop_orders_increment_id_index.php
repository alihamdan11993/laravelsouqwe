<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $t) {
                // يسقط الفهرس العادي إن وُجد (نُبقي على الـ unique)
                try { $t->dropIndex('orders_increment_id_index'); } catch (\Throwable $e) {}
            });
        }
    }

    public function down(): void {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders','increment_id')) {
            Schema::table('orders', function (Blueprint $t) {
                // إعادة الفهرس العادي عند الرجوع
                $t->index('increment_id', 'orders_increment_id_index');
            });
        }
    }
};
