<?php

declare(strict_types=1);

namespace App\Controllers\Api;

use Amp\Future;
use HybridPHP\Core\Http\Request;
use HybridPHP\Core\Http\Response;
use function Amp\async;

/**
 * User API Controller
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
                    'per_page' => 15,
                ],
            ]);
        });
    }

    /**
     * Show a single user
     */
    public function show(Request $request, string $id): Future
    {
        return async(function () use ($id) {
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
            
            // TODO: Implement user creation
            return Response::json([
                'data' => $data,
                'message' => 'User created successfully',
            ], 201);
        });
    }

    /**
     * Update a user
     */
    public function update(Request $request, string $id): Future
    {
        return async(function () use ($request, $id) {
            $data = $request->getParsedBody();
            
            // TODO: Implement user update
            return Response::json([
                'data' => array_merge(['id' => $id], $data),
                'message' => 'User updated successfully',
            ]);
        });
    }

    /**
     * Delete a user
     */
    public function destroy(Request $request, string $id): Future
    {
        return async(function () use ($id) {
            // TODO: Implement user deletion
            return Response::json([
                'message' => 'User deleted successfully',
            ]);
        });
    }
}
