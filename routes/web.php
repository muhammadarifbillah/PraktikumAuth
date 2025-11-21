<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MultiAuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Login gabungan untuk admin / seller / buyer
Route::get('/login', [MultiAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [MultiAuthController::class, 'login']);
Route::post('/logout', [MultiAuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin/login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');


Route::middleware(['admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('dashboard');
    })->name('admin.dashboard');

    Route::put('/products/update', [ProductController::class, 'adminUpdate'])->name('admin.products.update');
    Route::delete('/products/delete', [ProductController::class, 'adminDelete'])->name('admin.products.delete');
});

Route::middleware(['seller'])->group(function () {
    Route::post('/products', [ProductController::class, 'sellerStore'])->name('seller.products.store');
    Route::put('/seller/products/update', [ProductController::class, 'sellerUpdate'])->name('seller.products.update');

    Route::get('/seller/dashboard', function () {
        return view('dashboard');
    })->name('seller.dashboard');
});

Route::middleware(['buyer'])->group(function () {
    Route::get('/products', [ProductController::class, 'buyerIndex'])->name('buyer.products.index');
    Route::post('/cart', [CartController::class, 'add'])->name('buyer.cart.add');
    Route::get('/cart', [CartController::class, 'index'])->name('buyer.cart.index');

    Route::get('/buyer/dashboard', function () {
        return view('dashboard');
    })->name('buyer.dashboard');
});
