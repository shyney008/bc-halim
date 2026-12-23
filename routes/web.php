<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LayananController;

Route::get('/', [HomeController::class, 'index'])->name('beranda');

Route::get('/cari', [HomeController::class, 'search'])->name('cari');

Route::get('/layanan/{slug}', [LayananController::class, 'show'])
    ->name('layanan.detail');