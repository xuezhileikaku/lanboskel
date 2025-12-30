<?php

declare(strict_types=1);

/**
 * Web Routes
 * 
 * Define your web application routes here.
 */

use HybridPHP\Core\Routing\RouterFacade as Router;
use App\Controllers\HomeController;

// Home page
Router::get('/', [HomeController::class, 'index']);

// Health check
Router::get('/health', [HomeController::class, 'health']);
