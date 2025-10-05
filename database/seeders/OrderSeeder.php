<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Order;
use App\Models\OrderItem;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if (!$user) {
            $this->command->warn('⚠️ No users found, skipping OrderSeeder.');
            return;
        }

        $product = Product::firstOrCreate(
            ['slug' => 'test-product-order'],
            [
                'type' => 'simple',
                'name' => 'Order Test Product',
                'short_description' => 'Seeder short description',
                'description' => 'Seeder test product description',
                'is_active' => 1,
            ]
        );

        // حل مشكلة UNIQUE بالـ sku
        $variant = ProductVariant::updateOrCreate(
            ['sku' => 'ORDER-SKU-001'], // شرط uniqueness
            [
                'product_id' => $product->id,
                'price' => 150,
                'compare_at_price' => 180,
                'cost' => 120,
                'weight' => 1,
                'attributes' => json_encode([]),
                'is_active' => 1,
            ]
        );

        $order = Order::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'totals' => [
                'subtotal' => $variant->price,
                'shipping' => 10,
                'grand_total' => $variant->price + 10,
            ],
            'billing_address' => [
                'name' => $user->name,
                'email' => $user->email,
                'phone' => '123456789',
                'line1' => 'Test Address',
                'city' => 'Beirut',
                'country' => 'LB',
            ],
            'shipping_address' => [
                'name' => $user->name,
                'phone' => '123456789',
                'line1' => 'Test Address',
                'city' => 'Beirut',
                'country' => 'LB',
            ],
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_variant_id' => $variant->id,
            'qty' => 2,
            'price' => $variant->price,
        ]);

        $this->command->info('✅ Fake Order created successfully!');
    }
}
