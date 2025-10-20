<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Buat User Admin
        User::create([
            'name' => 'Admin RuangRapat',
            'email' => 'admin@example.com', // Ganti dengan email admin Anda
            'password' => Hash::make('password123'), // Ganti 'password' dengan password yang kuat
            'role' => 'admin',
        ]);

        // Buat User Biasa
        User::create([
            'name' => 'User Biasa',
            'email' => 'user@example.com', // Ganti dengan email user Anda
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}