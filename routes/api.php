<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\CartController;
use App\Http\Controllers\Api\V1\CheckoutController;

Route::prefix('v1')->group(function () {
    Route::get('ping', function () {
        return response()->json(['pong' => true]);
    });

    // Catalog
    Route::get('catalog/products', [ProductController::class, 'index']);
    Route::get('catalog/products/{id}', [ProductController::class, 'show']);

    // Cart & Checkout
    Route::post('cart', [CartController::class, 'create']);
    Route::post('cart/{id}/items', [CartController::class, 'addItem']);
    Route::post('checkout/{id}/pay', [CheckoutController::class, 'pay']);
});