<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('123'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]
        );

        // Owner
        User::firstOrCreate(
            ['email' => 'owner@example.com'],
            [
                'name' => 'Owner Motor',
                'password' => Hash::make('123'),
                'role' => 'owner',
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]
        );

        // Penyewa
        User::firstOrCreate(
            ['email' => 'penyewa@example.com'],
            [
                'name' => 'Penyewa Santuy',
                'password' => Hash::make('123'),
                'role' => 'penyewa',
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]
        );
    }
}
