<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@foodorder.com',
            'phone' => '1234567890',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create regular users
        $users = [
            ['name' => 'John Doe', 'email' => 'john@example.com', 'phone' => '5551234567'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com', 'phone' => '5552345678'],
            ['name' => 'Robert Johnson', 'email' => 'robert@example.com', 'phone' => '5553456789'],
            ['name' => 'Sarah Williams', 'email' => 'sarah@example.com', 'phone' => '5554567890'],
            ['name' => 'Michael Brown', 'email' => 'michael@example.com', 'phone' => '5555678901'],
        ];

        foreach ($users as $user) {
            \App\Models\User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'phone' => $user['phone'],
                'password' => bcrypt('password123'),
                'role' => 'user',
                'email_verified_at' => now(),
            ]);
        }

        // Create restaurant owners
        $restaurants = [
            ['name' => 'Pizza Palace', 'email' => 'pizzapalace@example.com'],
            ['name' => 'Burger Barn', 'email' => 'burgerbarn@example.com'],
            ['name' => 'Sushi Symphony', 'email' => 'sushisymphony@example.com'],
            ['name' => 'Taco Fiesta', 'email' => 'tacofiesta@example.com'],
        ];

        foreach ($restaurants as $index => $restaurant) {
            \App\Models\User::create([
                'name' => $restaurant['name'] . ' Owner',
                'email' => $restaurant['email'],
                'phone' => '555000' . str_pad($index + 1, 4, '0', STR_PAD_LEFT),
                'password' => bcrypt('password123'),
                'role' => 'restaurant',
                'email_verified_at' => now(),
            ]);
        }
    }
}
