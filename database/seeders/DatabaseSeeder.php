<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        User::updateOrCreate(
            ['email' => 'admin@perpus.com'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@perpus.com',
                'role'     => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas@perpus.com'],
            [
                'name'     => 'Petugas Perpustakaan',
                'email'    => 'petugas@perpus.com',
                'role'     => 'petugas',
                'password' => Hash::make('petugas123'),
            ]
        );
    }
}
