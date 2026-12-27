<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product:slug}', [ProductController::class, 'show'])->name('products.show');

// Autentikasi admin (dibatasi 5 percobaan per menit pada POST /admin/login).
Route::get('/admin/login', [AuthController::class, 'create'])->name('login');
Route::post('/admin/login', [AuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('login.store');

// Area admin terlindungi middleware auth + admin (role !== admin -> 403).
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
    Route::view('/', 'admin.dashboard')->name('admin.dashboard');
});

// Halaman uji komponen UI: hanya tersedia di environment local
if (app()->isLocal()) {
    Route::view('/uji-komponen', 'dev.komponen');
}
