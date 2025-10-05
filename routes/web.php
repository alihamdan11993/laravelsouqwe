<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\App;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('lang/{lang}', function ($lang) {
    if (in_array($lang, ['ar', 'en'])) {
        session(['locale' => $lang]);
        App::setLocale($lang);
    }
    return redirect()->back();
});

Route::get('/', [StorefrontController::class, 'index'])->name('storefront.index');



// ✅ عرض الفاتورة في المتصفح
Route::get('/admin/orders/{id}/invoice', [InvoiceController::class, 'show'])
    ->name('orders.invoice.show');

// ✅ تنزيل الفاتورة كـ PDF
Route::get('/admin/orders/{id}/invoice/download', [InvoiceController::class, 'download'])
    ->name('orders.invoice.download');

// ✅ صفحة تسجيل الدخول (مطلوبة من Laravel عند تسجيل الخروج)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
