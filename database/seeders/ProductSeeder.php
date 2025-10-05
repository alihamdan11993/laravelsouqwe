<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\ProductVariant;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        // أنشئ المنتج
        $product = Product::create([
            'type' => 'simple',
            'name' => 'Test Product',
            'slug' => 'test-product',
            'short_description' => 'Short desc here',
            'description' => 'This is a sample product',
            'brand_id' => null,
            'is_active' => 1,
        ]);

        // أنشئ Variant مربوط بالمنتج
        ProductVariant::create([
            'product_id' => $product->id,
            'sku' => 'TEST-SKU-001',
            'price' => 100,
            'compare_at_price' => 120,
            'cost' => 80,
            'weight' => 0.5,
            'attributes' => json_encode([]),
            'is_active' => 1,
        ]);
    }
}
