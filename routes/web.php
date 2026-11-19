<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PenghuniController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'processLogin'])->name('login.process');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'processRegister'])->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalPenghuni = \App\Models\Penghuni::count();
        // Jika model Kamar sudah ada di branch/tim, bisa diaktifkan:
        // $totalKamar = \App\Models\Kamar::count();
        $totalKamar = 0;

        return view('dashboard.admin', compact('totalPenghuni', 'totalKamar'));
    })->name('dashboard');

    Route::resource('penghuni', PenghuniController::class);

    // Jika rute kamar sudah ada dari tim/Desta, biarkan rute kamar tersebut tetap terpasang.
    // Contoh jika belum ada dan ingin pakai placeholder sementara:
    // Route::get('/kamar', fn () => 'Halaman Kamar')->name('kamar.index');
});