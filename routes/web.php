<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// Halaman uji komponen UI: hanya tersedia di environment local
if (app()->isLocal()) {
    Route::view('/uji-komponen', 'dev.komponen');
}
