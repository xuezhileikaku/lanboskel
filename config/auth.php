<?php

declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Authentication Guard
    |--------------------------------------------------------------------------
    */
    'default' => env('AUTH_GUARD', 'jwt'),

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */
    'guards' => [
        'jwt' => [
            'driver' => 'jwt',
            'provider' => 'users',
            'secret' => env('JWT_SECRET'),
            'ttl' => (int) env('JWT_TTL', 3600),
            'refresh_ttl' => (int) env('JWT_REFRESH_TTL', 86400),
        ],

        'session' => [
            'driver' => 'session',
            'provider' => 'users',
            'lifetime' => (int) env('SESSION_LIFETIME', 7200),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */
    'providers' => [
        'users' => [
            'driver' => 'database',
            'model' => App\Models\User::class,
            'table' => 'users',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Configuration
    |--------------------------------------------------------------------------
    */
    'passwords' => [
        'min_length' => 8,
        'require_uppercase' => true,
        'require_lowercase' => true,
        'require_numbers' => true,
        'require_symbols' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Multi-Factor Authentication
    |--------------------------------------------------------------------------
    */
    'mfa' => [
        'enabled' => (bool) env('MFA_ENABLED', false),
        'methods' => [
            'totp' => ['enabled' => true],
            'email' => ['enabled' => true],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | RBAC Configuration
    |--------------------------------------------------------------------------
    */
    'rbac' => [
        'enabled' => true,
        'cache_permissions' => true,
        'cache_ttl' => 3600,
    ],
];
