<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestUsersSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Test Seller',
                'email' => 'seller@example.com',
                'password' => '12345678',
                'role' => 'user',
            ],
            [
                'name' => 'Ayşe Yılmaz',
                'email' => 'ayse@test.com',
                'password' => '12345678',
                'role' => 'user',
            ],
            [
                'name' => 'Mehmet Kaya',
                'email' => 'mehmet@test.com',
                'password' => '12345678',
                'role' => 'user',
            ],
            [
                'name' => 'Zeynep Demir',
                'email' => 'zeynep@test.com',
                'password' => '12345678',
                'role' => 'user',
            ],
            [
                'name' => 'Can Özkan',
                'email' => 'can@test.com',
                'password' => '12345678',
                'role' => 'user',
            ],
            [
                'name' => 'Elif Arslan',
                'email' => 'elif@test.com',
                'password' => '12345678',
                'role' => 'user',
            ],
        ];

        foreach ($users as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make($data['password']),
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
