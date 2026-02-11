<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Ensure the test user exists without violating unique constraints
        \App\Models\User::firstOrCreate(
            ['email' => 'test@example.com'],
            ['name' => 'Test User', 'password' => bcrypt('password')]
        );

        // Create or update the admin user
        \App\Models\User::updateOrCreate(
            ['email' => 'admi@moscosmetics.co.tz'],
            ['name' => 'Admin', 'password' => bcrypt('password'), 'is_admin' => true]
        );

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class
        ]);
    }
}
