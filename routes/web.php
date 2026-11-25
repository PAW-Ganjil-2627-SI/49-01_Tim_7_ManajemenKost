<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenghuniController;
use App\Models\Penghuni;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Admin & Housekeeper (Dendi & Desta)
Route::middleware(['auth', 'role:admin,housekeeper'])->group(function () {
    Route::get('/dashboard', function () {
        $totalPenghuni = Penghuni::count();
        $totalKamar = class_exists(\App\Models\Kamar::class) ? \App\Models\Kamar::count() : 0;

        return view('dashboard.admin', compact('totalPenghuni', 'totalKamar'));
    })->name('dashboard');

    Route::resource('penghuni', PenghuniController::class);

    // Jika KamarController dari Desta sudah digabung, aktifkan baris ini:
    // Route::resource('kamar', \App\Http\Controllers\KamarController::class);
});

// Area Pengguna Biasa (Hasil Register / Akun Pengguna)
Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::get('/beranda-pengguna', function () {
        return view('dashboard.pengguna');
    })->name('pengguna.dashboard');
});