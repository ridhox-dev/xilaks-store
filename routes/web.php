<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PresetController;
use App\Http\Controllers\SocialMediaController;
use App\Http\Controllers\AdminAuthController;
use Illuminate\Support\Facades\Route;

// ================================================
// ROUTE ADMIN (Login & Logout)
// ================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login']);
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
});

// ================================================
// ROUTE CUSTOMER (Public)
// ================================================

// HOME
Route::get('/', [HomeController::class, 'index'])->name('home');

// PRODUCT - Customer hanya bisa lihat
Route::get('/product', [ProductController::class, 'index'])->name('product');
Route::get('/product/{id}', [ProductController::class, 'show'])->name('detailproduct');
Route::get('/product/{id}/pembayaran', [ProductController::class, 'payment'])->name('pembayaran');

// PRESET - Customer hanya bisa lihat
Route::get('/preset', [PresetController::class, 'index'])->name('preset');
Route::get('/preset/{id}', [PresetController::class, 'show'])->name('detailpreset');
Route::get('/preset/{id}/pembayaran', [PresetController::class, 'payment'])->name('pembayaranpreset');

// SOSIAL MEDIA
Route::get('/sosial-media', [SocialMediaController::class, 'index'])->name('social');

// ================================================
// ROUTE ADMIN DASHBOARD
// ================================================
Route::get('/admin/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');

// ================================================
// CRUD PRODUCT (PAKAI - agar tidak bentrok)
// ================================================
Route::get('/tambah-produk', [ProductController::class, 'create'])->name('tambahproduct');
Route::post('/product/store', [ProductController::class, 'store'])->name('storeproduct');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('editproduct');
Route::put('/product/{id}', [ProductController::class, 'update'])->name('updateproduct');
Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('deleteproduct');

// ================================================
// CRUD PRESET (PAKAI - agar tidak bentrok)
// ================================================
Route::get('/tambah-preset', [PresetController::class, 'create'])->name('tambahpreset');
Route::post('/preset/store', [PresetController::class, 'store'])->name('storepreset');
Route::get('/preset/{id}/edit', [PresetController::class, 'edit'])->name('editpreset');
Route::put('/preset/{id}', [PresetController::class, 'update'])->name('updatepreset');
Route::delete('/preset/{id}', [PresetController::class, 'destroy'])->name('deletepreset');