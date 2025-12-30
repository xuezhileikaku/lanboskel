<?php

declare(strict_types=1);

/**
 * HybridPHP Application Bootstrap
 * 
 * This is the entry point for your HybridPHP application.
 * Run with: php bootstrap.php
 */

require_once __DIR__ . '/vendor/autoload.php';

use HybridPHP\Core\Application;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->safeLoad();

// Create and configure application
$app = new Application([
    'basePath' => __DIR__,
    'configPath' => __DIR__ . '/config',
    'storagePath' => __DIR__ . '/storage',
]);

// Register routes
require __DIR__ . '/routes/web.php';
require __DIR__ . '/routes/api.php';

// Run the application
$app->run();
