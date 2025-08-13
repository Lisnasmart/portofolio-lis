<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KemampuanController;
use App\Http\Controllers\ProjekController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::resource('projek', ProjekController::class);
});


// Halaman depan (public)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Dashboard (hanya untuk user login & terverifikasi)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Route untuk profile user
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Semua route yang butuh login
Route::middleware(['auth'])->group(function () {
    // Informasi
    Route::resource('informasi', InformasiController::class);

    // Kemampuan
    Route::resource('kemampuan', KemampuanController::class);

    // Projek
    Route::resource('projek', ProjekController::class);
});

require __DIR__ . '/auth.php';
