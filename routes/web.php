<?php

use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LapanganController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// halaman yang bisa diakses siapa aja
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/pesan', [PublicController::class, 'pesan'])->name('pesan');
Route::post('/pesan', [PublicController::class, 'store'])->name('pesan.store');

// yang belum login baru bisa buka halaman login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// semua route admin cuma buat yang sudah login
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('lapangan', LapanganController::class)->except('show');
    Route::resource('booking', BookingController::class)->except('show');
});
