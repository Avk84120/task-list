<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a specific user
        User::factory()->create([
            'name' => 'User',
            'email' => 'User@example.com',
            'password' => Hash::make('password'), // Automatically hashes the password
        ]);

        // Alternatively, create multiple random users
        User::factory(10)->create();
    }
}