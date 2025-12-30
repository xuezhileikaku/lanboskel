<?php

declare(strict_types=1);

use HybridPHP\Core\Database\Seeder\AbstractSeeder;

/**
 * Database Seeder
 * 
 * Main seeder that calls other seeders.
 */
class DatabaseSeeder extends AbstractSeeder
{
    /**
     * Run the seeder
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
        ]);
    }
}
