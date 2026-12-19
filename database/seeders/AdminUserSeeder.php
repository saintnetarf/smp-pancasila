<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (empty($email) || empty($password)) {
            throw new \RuntimeException('ADMIN_EMAIL dan ADMIN_PASSWORD harus diisi di .env sebelum menjalankan seeder.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator',
                'role' => 'admin',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}
