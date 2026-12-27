<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/produk', [ProductController::class, 'index'])->name('products.index');

// Halaman uji komponen UI: hanya tersedia di environment local
if (app()->isLocal()) {
    Route::view('/uji-komponen', 'dev.komponen');
}
