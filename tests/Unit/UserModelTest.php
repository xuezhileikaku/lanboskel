<?php

declare(strict_types=1);

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use App\Models\User;

/**
 * User Model Test
 */
class UserModelTest extends TestCase
{
    /**
     * Test password is hashed when set
     */
    public function testPasswordIsHashedWhenSet(): void
    {
        $user = new User();
        $user->setPasswordAttribute('password123');
        
        $this->assertNotEquals('password123', $user->password);
        $this->assertTrue(password_verify('password123', $user->password));
    }

    /**
     * Test password verification
     */
    public function testPasswordVerification(): void
    {
        $user = new User();
        $user->setPasswordAttribute('password123');
        
        $this->assertTrue($user->verifyPassword('password123'));
        $this->assertFalse($user->verifyPassword('wrongpassword'));
    }

    /**
     * Test user is active check
     */
    public function testIsActiveCheck(): void
    {
        $user = new User(['status' => 1]);
        $this->assertTrue($user->isActive());
        
        $user = new User(['status' => 0]);
        $this->assertFalse($user->isActive());
    }
}
