<?php

declare(strict_types=1);

/**
 * API Routes
 * 
 * Define your API routes here.
 */

use HybridPHP\Core\Routing\RouterFacade as Router;
use App\Controllers\Api\UserController;

Router::group(['prefix' => 'api/v1', 'middleware' => ['api']], function () {
    // User routes
    Router::get('/users', [UserController::class, 'index']);
    Router::get('/users/{id}', [UserController::class, 'show']);
    Router::post('/users', [UserController::class, 'store']);
    Router::put('/users/{id}', [UserController::class, 'update']);
    Router::delete('/users/{id}', [UserController::class, 'destroy']);
});
