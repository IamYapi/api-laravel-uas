<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ADMIN (login via phpMyAdmin / seeder)
        User::create([
            'name' => 'Admin Hotel',
            'email' => 'admin@hotel.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin', // pastikan kolom role ada
        ]);

        // USER DEMO
        User::create([
            'name' => 'User Demo',
            'email' => 'user@hotel.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}
