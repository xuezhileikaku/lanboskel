<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Cache Store
    |--------------------------------------------------------------------------
    */
    'default' => env('CACHE_DRIVER', 'redis'),

    /*
    |--------------------------------------------------------------------------
    | Cache Stores
    |--------------------------------------------------------------------------
    */
    'stores' => [
        'memory' => [
            'driver' => 'memory',
            'max_size' => 100 * 1024 * 1024, // 100MB
        ],

        'redis' => [
            'driver' => 'redis',
            'host' => env('REDIS_HOST', '127.0.0.1'),
            'port' => (int) env('REDIS_PORT', 6379),
            'password' => env('REDIS_PASSWORD'),
            'database' => (int) env('REDIS_DATABASE', 0),
        ],

        'file' => [
            'driver' => 'file',
            'path' => storage_path('cache'),
        ],

        'multilevel' => [
            'driver' => 'multilevel',
            'l1' => 'memory',
            'l2' => 'redis',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Key Prefix
    |--------------------------------------------------------------------------
    */
    'prefix' => env('CACHE_PREFIX', 'hybridphp_'),
];
