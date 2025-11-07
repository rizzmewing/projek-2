<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;

// Halaman publik (user biasa bisa lihat produk tanpa login)
Route::get('/', [ProductController::class, 'publicIndex'])->name('home');
Route::get('/products', [ProductController::class, 'publicIndex'])->name('products.public.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

// Auth routes dari Breeze
require __DIR__.'/auth.php';

// Semua route yang butuh login
Route::middleware(['auth'])->group(function() {

    // Admin CRUD Produk (kecuali show)
    Route::resource('products', ProductController::class)->except(['show']);

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout & Orders
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
