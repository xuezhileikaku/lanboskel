<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use Amp\Future;
use HybridPHP\Core\Http\Request;
use HybridPHP\Core\Http\Response;
use function Amp\async;

/**
 * User API Controller
 * 
 * Example RESTful API controller for user management.
 */
class UserController
{
    /**
     * List all users
     */
    public function index(Request $request): Future
    {
        return async(function () {
            // TODO: Implement user listing
            return Response::json([
                'data' => [],
                'meta' => [
                    'total' => 0,
                    'page' => 1,
                    'per_page' => 20,
                ],
            ]);
        });
    }

    /**
     * Get a single user
     */
    public function show(Request $request, array $params): Future
    {
        return async(function () use ($params) {
            $id = $params['id'] ?? null;
            
            // TODO: Implement user retrieval
            return Response::json([
                'data' => [
                    'id' => $id,
                    'name' => 'Example User',
                    'email' => 'user@example.com',
                ],
            ]);
        });
    }

    /**
     * Create a new user
     */
    public function store(Request $request): Future
    {
        return async(function () use ($request) {
            $data = $request->getParsedBody();
            
            // TODO: Validate and create user
            return Response::json([
                'message' => 'User created successfully',
                'data' => $data,
            ], 201);
        });
    }

    /**
     * Update a user
     */
    public function update(Request $request, array $params): Future
    {
        return async(function () use ($request, $params) {
            $id = $params['id'] ?? null;
            $data = $request->getParsedBody();
            
            // TODO: Validate and update user
            return Response::json([
                'message' => 'User updated successfully',
                'data' => array_merge(['id' => $id], $data),
            ]);
        });
    }

    /**
     * Delete a user
     */
    public function destroy(Request $request, array $params): Future
    {
        return async(function () use ($params) {
            $id = $params['id'] ?? null;
            
            // TODO: Delete user
            return Response::json([
                'message' => 'User deleted successfully',
            ]);
        });
    }
}
