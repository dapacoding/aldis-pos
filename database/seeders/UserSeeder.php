<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::updateOrCreate(
            ['email' => 'admin@aldispos.com'],
            [
                'name' => 'Administrator',
                'password' => 'Admin12345',
                'role' => 'admin',
            ]
        );

        // Membuat akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@aldispos.com'],
            [
                'name' => 'Kasir Aldi',
                'password' => 'Kasir12345',
                'role' => 'kasir',
            ]
        );
    }
}
