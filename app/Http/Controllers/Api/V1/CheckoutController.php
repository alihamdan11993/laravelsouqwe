<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;

class CheckoutController extends Controller
{
    public function pay($cartId)
    {
        $cart = Cart::with('items.variant')->findOrFail($cartId);
        if ($cart->items->isEmpty()) {
            return response()->json(['message'=>'Cart is empty'], 422);
        }

        // هنا لاحقاً نضيف KNET/Stripe, الآن ننشئ طلب تجريبي (COD)
        $order = Order::create([
            'increment_id' => now()->format('YmdHis').rand(100,999),
            'status' => 'pending',
            'currency' => $cart->currency,
            'billing_address' => ['name'=>'Guest'],
            'shipping_address' => ['name'=>'Guest'],
            'totals' => $cart->totals ?? ['grand_total'=>0],
        ]);

        foreach ($cart->items as $ci){
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $ci->product_variant_id,
                'qty' => $ci->qty,
                'price' => $ci->price,
                'meta' => $ci->meta,
            ]);
        }

        return response()->json(['order'=>$order->load('items')], 201);
    }
}
