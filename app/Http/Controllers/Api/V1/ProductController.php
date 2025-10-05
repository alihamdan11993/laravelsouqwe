<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET /api/v1/catalog/products
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $query = Product::query()->select(['id','name','slug']);

        if ($q !== '') {
            // prefix-scan بدون حساسية حالة باستخدام فهرس name COLLATE NOCASE
            $query->whereRaw('name >= ? COLLATE NOCASE', [$q])
                  ->whereRaw('name <  ? COLLATE NOCASE', [$q . "\xFF"])
                  ->orderByRaw('name COLLATE NOCASE');
        } else {
            $query->orderByDesc('id');
        }

        return $query->paginate(20);
    }

    // GET /api/v1/catalog/products/{id}
    public function show($id)
    {
        $product = Product::with([
            'variants' => function ($q) { $q->orderBy('id'); }
        ])->findOrFail($id);

        return response()->json($product);
    }
}
