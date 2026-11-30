<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

/*
|----------------------------------------------------------------------
| Public – Store Front
|----------------------------------------------------------------------
*/
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/produk/{slug}', [ShopController::class, 'show'])->name('product.show');

/*
|----------------------------------------------------------------------
| Auth
|----------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/daftar', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/daftar', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|----------------------------------------------------------------------
| Cart & Checkout (guest + auth)
|----------------------------------------------------------------------
*/
Route::get('/keranjang', [CartController::class, 'index'])->name('cart');
Route::post('/keranjang/{id}/tambah', [CartController::class, 'add'])->name('cart.add');
Route::delete('/keranjang/{key}/hapus', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/keranjang/kosongkan', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/checkout', [CartController::class, 'checkoutForm'])->name('checkout');
Route::post('/checkout', [CartController::class, 'placeOrder'])->name('checkout.submit');
Route::get('/pesanan/{orderNumber}/sukses', [CartController::class, 'orderSuccess'])->name('order.success');
Route::get('/pesanan-saya', [CartController::class, 'myOrders'])->name('orders.my');

/*
|----------------------------------------------------------------------
| Admin (auth + admin middleware)
|----------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', CategoryController::class)->except('show');
    Route::resource('products', AdminProductController::class);
    Route::resource('orders', AdminOrderController::class)->only(['index', 'show']);
    Route::patch('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
});
