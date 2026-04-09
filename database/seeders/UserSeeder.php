<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@system.com',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ])->assignRole('super_admin');

        // Admin Users
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@default.com',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ])->assignRole('admin');

        User::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah@default.com',
            'password' => bcrypt('password123'),
            'status' => 'active',
        ])->assignRole('admin');

        // Regular Users
        $users = [
            ['name' => 'Test User', 'email' => 'user@default.com'],
            ['name' => 'John Smith', 'email' => 'john@default.com'],
            ['name' => 'Emily Davis', 'email' => 'emily@default.com'],
            ['name' => 'Michael Brown', 'email' => 'michael@default.com'],
            ['name' => 'Jessica Wilson', 'email' => 'jessica@default.com'],
            ['name' => 'David Martinez', 'email' => 'david@default.com'],
            ['name' => 'Amanda Taylor', 'email' => 'amanda@default.com'],
            ['name' => 'Robert Anderson', 'email' => 'robert@default.com'],
        ];

        foreach ($users as $userData) {
            User::create([
                'name' => $userData['name'],
                'email' => $userData['email'],
                'password' => bcrypt('password123'),
                'status' => 'active',
            ])->assignRole('user');
    }
}
}
