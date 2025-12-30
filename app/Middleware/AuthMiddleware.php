<?php

declare(strict_types=1);

namespace App\Middleware;

use HybridPHP\Core\Middleware\AbstractMiddleware;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Server\RequestHandlerInterface;
use HybridPHP\Core\Http\Response;
use function HybridPHP\Core\Auth\auth;

/**
 * Authentication Middleware
 * 
 * Verifies that the user is authenticated before allowing access.
 */
class AuthMiddleware extends AbstractMiddleware
{
    /**
     * Paths that don't require authentication
     */
    protected array $excludedPaths = [
        '/health',
        '/api/v1/auth/login',
        '/api/v1/auth/register',
    ];

    /**
     * Process the request
     */
    public function process(
        ServerRequestInterface $request,
        RequestHandlerInterface $handler
    ): ResponseInterface {
        $path = $request->getUri()->getPath();

        // Skip authentication for excluded paths
        if ($this->isExcluded($path)) {
            return $handler->handle($request);
        }

        // Get authorization header
        $authHeader = $request->getHeaderLine('Authorization');

        if (empty($authHeader)) {
            return $this->unauthorized('Authorization header required');
        }

        // Extract token
        if (!preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            return $this->unauthorized('Invalid authorization format');
        }

        $token = $matches[1];

        try {
            // Validate token
            $user = auth()->guard('jwt')->validateToken($token)->await();

            if (!$user) {
                return $this->unauthorized('Invalid token');
            }

            // Add user to request attributes
            $request = $request->withAttribute('user', $user);
            $request = $request->withAttribute('user_id', $user->id);

            return $handler->handle($request);
        } catch (\Exception $e) {
            return $this->unauthorized('Authentication failed: ' . $e->getMessage());
        }
    }

    /**
     * Check if path is excluded from authentication
     */
    protected function isExcluded(string $path): bool
    {
        foreach ($this->excludedPaths as $excluded) {
            if ($path === $excluded || str_starts_with($path, $excluded)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Return unauthorized response
     */
    protected function unauthorized(string $message): ResponseInterface
    {
        return Response::json([
            'error' => 'Unauthorized',
            'message' => $message,
        ], 401);
    }
}
