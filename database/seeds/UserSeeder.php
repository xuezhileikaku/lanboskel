<?php

declare(strict_types=1);

use HybridPHP\Core\Database\Seeder\AbstractSeeder;
use App\Models\User;

/**
 * User Seeder
 */
class UserSeeder extends AbstractSeeder
{
    /**
     * Run the seeder
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'status' => 1,
        ])->await();

        // Create test user
        User::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => 'password123',
            'status' => 1,
        ])->await();

        $this->info('Created 2 users');
    }
}
