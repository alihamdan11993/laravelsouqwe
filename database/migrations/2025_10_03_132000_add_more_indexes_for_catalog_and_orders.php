<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        $driver = DB::getDriverName();

        // product_variants
        if (Schema::hasTable('product_variants')) {
            if (Schema::hasColumn('product_variants','product_id')) {
                $this->createIndexIfNotExists('product_variants_product_id_index', 'product_variants', ['product_id'], false, $driver);
            }
            if (Schema::hasColumn('product_variants','sku')) {
                $this->createIndexIfNotExists('product_variants_sku_unique', 'product_variants', ['sku'], true, $driver);
            }
        }

        // products
        if (Schema::hasTable('products')) {
            if (Schema::hasColumn('products','name')) {
                $this->createIndexIfNotExists('products_name_index', 'products', ['name'], false, $driver);
            }
            if (Schema::hasColumn('products','slug')) {
                $this->createIndexIfNotExists('products_slug_unique', 'products', ['slug'], true, $driver);
            }
        }

        // orders
        if (Schema::hasTable('orders')) {
            if (Schema::hasColumn('orders','status')) {
                $this->createIndexIfNotExists('orders_status_index', 'orders', ['status'], false, $driver);
            }
            if (Schema::hasColumn('orders','created_at')) {
                $this->createIndexIfNotExists('orders_created_at_index', 'orders', ['created_at'], false, $driver);
            }
        }

        // carts
        if (Schema::hasTable('carts')) {
            if (Schema::hasColumn('carts','updated_at')) {
                $this->createIndexIfNotExists('carts_updated_at_index', 'carts', ['updated_at'], false, $driver);
            }
        }
    }

    public function down(): void {
        // إسقاط الفهارس عند الرجوع (SQLite يدعم DROP INDEX IF EXISTS)
        foreach ([
            'product_variants_product_id_index',
            'product_variants_sku_unique',
            'products_name_index',
            'products_slug_unique',
            'orders_status_index',
            'orders_created_at_index',
            'carts_updated_at_index',
        ] as $idx) {
            try { DB::statement("DROP INDEX IF EXISTS \"$idx\""); } catch (\Throwable $e) {}
        }
    }

    private function createIndexIfNotExists(string $name, string $table, array $cols, bool $unique, string $driver): void
    {
        // تحقّق سريع إن كان الفهرس موجودًا (SQLite)
        if ($driver === 'sqlite') {
            $exists = collect(DB::select("PRAGMA index_list(\"$table\")"))
                ->pluck('name')->contains($name);
            if ($exists) {
                return;
            }
            $colList = implode(',', array_map(fn($c)=> "\"$c\"", $cols));
            $type = $unique ? 'UNIQUE ' : '';
            DB::statement("CREATE {$type}INDEX IF NOT EXISTS \"$name\" ON \"$table\" ($colList)");
            return;
        }

        // لباقي السواقات نحاول عبر الـ Schema مع try/catch
        Schema::table($table, function (Blueprint $t) use ($name, $cols, $unique) {
            try {
                if ($unique) {
                    $t->unique($cols, $name);
                } else {
                    $t->index($cols, $name);
                }
            } catch (\Throwable $e) {
                // تجاهل لو موجود أصلًا
            }
        });
    }
};
