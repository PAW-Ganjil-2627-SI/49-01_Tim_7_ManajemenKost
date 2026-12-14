<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HousekeeperController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PenghuniController;
use App\Models\Housekeeper;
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

// Area Admin & Housekeeper
Route::middleware(['auth', 'role:admin,housekeeper'])->group(function () {
    Route::get('/dashboard', function () {
        $totalPenghuni = Penghuni::count();
        $totalKamar = class_exists(\App\Models\Kamar::class) ? \App\Models\Kamar::count() : 0;
        $totalHousekeeper = Housekeeper::count();
        $totalInventaris = class_exists(\App\Models\Inventaris::class) ? \App\Models\Inventaris::count() : 0;

        return view('dashboard.admin', compact('totalPenghuni', 'totalKamar', 'totalHousekeeper', 'totalInventaris'));
    })->name('dashboard');

    Route::resource('penghuni', PenghuniController::class);
    Route::resource('kamar', KamarController::class);
    Route::resource('housekeeper', HousekeeperController::class);
    Route::resource('inventaris', InventarisController::class);
});

// Area Pengguna Biasa (Hasil Register / Akun Pengguna)
Route::middleware(['auth', 'role:pengguna'])->group(function () {
    Route::get('/beranda-pengguna', function () {
        $housekeepers = class_exists(\App\Models\Housekeeper::class)
            ? \App\Models\Housekeeper::where('status', 'aktif')->get()
            : collect();

        $inventaris = class_exists(\App\Models\Inventaris::class)
            ? \App\Models\Inventaris::all()
            : collect();

        $totalKamar = class_exists(\App\Models\Kamar::class)
            ? \App\Models\Kamar::count()
            : 0;

        return view('dashboard.pengguna', compact('housekeepers', 'inventaris', 'totalKamar'));
    })->name('pengguna.dashboard');
});

Route::get('/api/kamars', function () {
    return \App\Models\Kamar::all();
});