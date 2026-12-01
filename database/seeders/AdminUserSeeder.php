<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@bilettakas.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('9934'),
                'role' => 'admin',
                'email_verified_at' => now(),
                'iban' => null, // Admin doesn't strictly need this unless selling
            ]
        );
    }
}
