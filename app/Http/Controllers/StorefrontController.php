<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class StorefrontController extends Controller
{
    public function index()
    {
        $categories   = Category::where('is_active', 1)->take(8)->get();
        $featured     = Product::where('status', 'featured')->take(8)->get();
        $newArrivals  = Product::latest()->take(8)->get();
        $brands       = Brand::where('is_active', 1)->take(10)->get();

        return view('storefront.index', compact('categories', 'featured', 'newArrivals', 'brands'));
    }
}
