<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Halaman uji komponen UI: hanya tersedia di environment local
if (app()->isLocal()) {
    Route::view('/uji-komponen', 'dev.komponen');
}
