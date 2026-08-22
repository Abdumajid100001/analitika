<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Администратор',
                'password' => Hash::make('admin-0001'),
                'role' => 'admin',
                'registration_status' => 'approved',
                'approved_at' => now(),
                'email_verified_at' => now(),
            ]
        );
    }
}
