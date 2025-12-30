<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    */
    'name' => env('APP_NAME', 'HybridPHP'),

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    */
    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Application Debug Mode
    |--------------------------------------------------------------------------
    */
    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    */
    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Application Timezone
    |--------------------------------------------------------------------------
    */
    'timezone' => 'UTC',

    /*
    |--------------------------------------------------------------------------
    | Application Locale
    |--------------------------------------------------------------------------
    */
    'locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    */
    'key' => env('APP_KEY'),

    /*
    |--------------------------------------------------------------------------
    | HTTP Server Configuration
    |--------------------------------------------------------------------------
    */
    'server' => [
        'host' => env('HTTP_HOST', '0.0.0.0'),
        'port' => (int) env('HTTP_PORT', 8080),
        'workers' => (int) env('HTTP_WORKERS', 4),
    ],

    /*
    |--------------------------------------------------------------------------
    | Service Providers
    |--------------------------------------------------------------------------
    */
    'providers' => [
        // Core providers
        HybridPHP\Core\Providers\ConfigServiceProvider::class,
        HybridPHP\Core\Providers\DatabaseServiceProvider::class,
        HybridPHP\Core\Providers\CacheServiceProvider::class,
        HybridPHP\Core\Providers\LoggingServiceProvider::class,
        HybridPHP\Core\Providers\AuthServiceProvider::class,
        
        // Application providers
        // App\Providers\AppServiceProvider::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Global Middleware
    |--------------------------------------------------------------------------
    */
    'middleware' => [
        HybridPHP\Core\Middleware\CorsMiddleware::class,
        HybridPHP\Core\Middleware\LoggingMiddleware::class,
        HybridPHP\Core\Middleware\SecurityHeadersMiddleware::class,
    ],
];
