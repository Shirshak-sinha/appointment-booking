<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin',
            'email' => 'admin@appointease.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        // Create a sample Customer
        User::create([
            'name' => 'John Doe',
            'email' => 'customer@example.com',
            'password' => 'password',
            'role' => 'customer',
        ]);
    }
}
