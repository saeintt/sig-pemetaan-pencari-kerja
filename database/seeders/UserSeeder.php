<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@brebes.go.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'pengguna@gmail.com'],
            [
                'name' => 'Pengguna',
                'password' => Hash::make('pengguna123'),
                'role' => 'user',
            ]
        );

        $this->command->info('✅ Akun berhasil dibuat!');
    }
}