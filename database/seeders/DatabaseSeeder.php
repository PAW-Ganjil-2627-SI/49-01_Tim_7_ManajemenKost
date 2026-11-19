<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun Housekeeper / Staff (Modul Individu C)
        User::updateOrCreate(
            ['email' => 'housekeeper@kos.com'],
            [
                'name' => 'Dendi Housekeeper',
                'password' => Hash::make('password123'),
                // 'role' => 'housekeeper', // Uncomment kalau di tabel users ada kolom role
            ]
        );

        // Akun Admin (opsional untuk testing)
        User::updateOrCreate(
            ['email' => 'admin@kos.com'],
            [
                'name' => 'Admin Kos',
                'password' => Hash::make('password123'),
                // 'role' => 'admin', // Uncomment kalau di tabel users ada kolom role
            ]
        );
    }
}