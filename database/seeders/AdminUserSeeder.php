<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'james@mrbhms.com'], // Checks if this email already exists
            [
                'first_name' => 'KUITCHOUO',
                'last_name' => 'JAMES',
                'email' => 'james@mrbhms.com',
                'password' => Hash::make('password'),
                'role' => 'admin', // This matches your 'in:admin,doctor...' validation
                'gender' => 'male',
                'email_verified_at' => now(),
            ]
        );
    }
}