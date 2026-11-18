<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenghuniController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});


// Rute yang WAJIB LOGIN (Dikunci oleh Middleware)
Route::middleware('auth')->group(function () {
    // Rute tabel kos milikmu dipindah ke SINI
    Route::resource('penghuni', PenghuniController::class);
});


// Rute untuk Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');

// Rute untuk Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

// Rute untuk Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');