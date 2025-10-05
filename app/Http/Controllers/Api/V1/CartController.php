<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function create(Request $r)
    {
        $cart = Cart::create([
            'id' => (string) Str::uuid(),
            'currency' => $r->string('currency', 'USD'),
            'totals' => ['subtotal'=>0,'discount'=>0,'shipping'=>0,'tax'=>0,'grand_total'=>0],
        ]);
        return response()->json(['cart_id'=>$cart->id, 'cart'=>$cart], 201);
    }

    public function addItem($id, Request $r)
    {
        $r->validate([
            'variant_id' => 'required|integer|exists:product_variants,id',
            'qty' => 'required|integer|min:1',
        ]);
        $cart = Cart::with('items')->findOrFail($id);
        $variant = ProductVariant::findOrFail($r->integer('variant_id'));

        $item = CartItem::updateOrCreate(
            ['cart_id'=>$cart->id, 'product_variant_id'=>$variant->id],
            ['qty'=>($r->integer('qty')), 'price'=>$variant->price, 'meta'=>['attributes'=>$variant->attributes]]
        );

        // recompute totals (بسيطة)
        $items = CartItem::where('cart_id', $cart->id)->get();
        $subtotal = $items->sum(fn($i)=> $i->qty * $i->price);
        $totals = ['subtotal'=>$subtotal,'discount'=>0,'shipping'=>0,'tax'=>0,'grand_total'=>$subtotal];
        $cart->update(['totals'=>$totals]);

        return response()->json(['cart'=>$cart->fresh('items')]);
    }
}
