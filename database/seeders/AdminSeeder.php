<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // updateOrCreate: aman dijalankan berulang, tidak membuat admin ganda
        User::updateOrCreate(
            ['email' => 'admin@trustmarket.com'],
            [
                'name' => 'Administrator',
                'password' => 'Admin12345', // GANTI sebelum aplikasi dipakai sungguhan
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}
