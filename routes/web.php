<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\AdminKamarController;
use App\Http\Controllers\Admin\AdminReservasiController;
use App\Http\Controllers\Admin\AdminDashboardController; // ← ini wajib
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Middleware\IsAdmin;

// Halaman utama → langsung redirect ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard (user biasa atau admin akan diarahkan oleh controller)
// Dashboard user
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard')
    ->middleware(['auth', 'verified']);

// Daftar Reservasi user
Route::get('/reservasi', [ReservasiController::class, 'index'])
    ->name('reservasi.index')
    ->middleware('auth');

// Reservasi buat kamar
Route::get('reservasi/{kamarId}/create', [ReservasiController::class, 'create'])
    ->name('reservasi.create')
    ->middleware('auth');

Route::post('reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store')
    ->middleware('auth');



// CRUD Kamar (untuk user biasa)
Route::resource('kamar', KamarController::class)
    ->middleware('auth');

// Reservasi user biasa
Route::get('/reservasi', [ReservasiController::class, 'index'])
    ->name('reservasi.index')
    ->middleware('auth');

Route::get('reservasi/{kamarId}/create', [ReservasiController::class, 'create'])
    ->name('reservasi.create')
    ->middleware('auth');

Route::post('reservasi', [ReservasiController::class, 'store'])
    ->name('reservasi.store')
    ->middleware('auth');


// Batalkan reservasi
Route::delete('reservasi/{id}', [ReservasiController::class, 'destroy'])
    ->name('reservasi.destroy')
    ->middleware('auth');
Route::post('reservasi/{id}/batal', [ReservasiController::class, 'batal'])
    ->name('reservasi.batal')
    ->middleware('auth');

// User
Route::middleware('auth')->group(function() {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.update-password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Area khusus Admin (CRUD kamar & reservasi admin)
Route::prefix('admin')
    ->middleware(['auth', IsAdmin::class])
    ->as('admin.')
    ->group(function () {
        // Dashboard admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Profil admin
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.update-password');
        Route::delete('/profile', [AdminProfileController::class, 'destroy'])->name('profile.destroy');

        // CRUD Kamar & Reservasi admin
        Route::resource('kamar', AdminKamarController::class);
        Route::resource('reservasi', AdminReservasiController::class);
    });


// Route bawaan autentikasi (Laravel Breeze)
require __DIR__.'/auth.php';
