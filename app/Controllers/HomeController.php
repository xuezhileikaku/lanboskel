<?php

declare(strict_types=1);

namespace App\Controllers;

use Amp\Future;
use HybridPHP\Core\Http\Request;
use HybridPHP\Core\Http\Response;
use function Amp\async;

/**
 * Home Controller
 */
class HomeController
{
    /**
     * Home page
     */
    public function index(Request $request): Future
    {
        return async(function () {
            return Response::json([
                'message' => 'Welcome to HybridPHP!',
                'version' => '0.5.0',
                'documentation' => 'https://docs.hybridphp.com',
            ]);
        });
    }

    /**
     * Health check endpoint
     */
    public function health(Request $request): Future
    {
        return async(function () {
            return Response::json([
                'status' => 'healthy',
                'timestamp' => date('c'),
            ]);
        });
    }
}
