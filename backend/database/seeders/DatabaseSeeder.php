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
        // Akun Admin & Pemilik disediakan langsung oleh sistem (tidak melalui registrasi mandiri).
        User::firstOrCreate(
            ['email' => 'admin@alivar.com'],
            [
                'name' => 'Admin Alivar',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'pemilik@alivar.com'],
            [
                'name' => 'Pemilik Kost',
                'role' => 'pemilik',
                'password' => Hash::make('password'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'penyewa@alivar.com'],
            [
                'name' => 'Penyewa Kost',
                'role' => 'user',
                'password' => Hash::make('password'),
            ]
        );
    }
}
