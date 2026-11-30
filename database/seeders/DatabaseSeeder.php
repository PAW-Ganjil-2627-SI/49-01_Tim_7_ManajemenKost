<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin Utama (bisa akses Dashboard Admin -> Penghuni & Kamar)
        User::updateOrCreate(
            ['email' => 'admin@kos.com'],
            [
                'name' => 'Admin Kos',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Akun Admin/Staff Desta (jika Desta pakai akun terpisah untuk testing)
        User::updateOrCreate(
            ['email' => 'desta@kos.com'],
            [
                'name' => 'Admin Desta',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Akun Admin/Staff Wira (jika Wira pakai akun terpisah untuk testing)
        User::updateOrCreate(
            ['email' => 'wira@kos.com'],
            [
                'name' => 'Admin Wira',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        // Akun Housekeeper / Staff Penghuni
        User::updateOrCreate(
            ['email' => 'housekeeper@kos.com'],
            [
                'name' => 'Housekeeper Dendi',
                'password' => Hash::make('password123'),
                'role' => 'housekeeper',
            ]
        );

        // Akun Pengguna Biasa / Penghuni
        User::updateOrCreate(
            ['email' => 'pengguna@kos.com'],
            [
                'name' => 'Pengguna Kos',
                'password' => Hash::make('password123'),
                'role' => 'pengguna',
            ]
        );
    }
}