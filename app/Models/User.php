<?php

declare(strict_types=1);

namespace App\Models;

use HybridPHP\Core\Database\ORM\ActiveRecord;

/**
 * User Model
 * 
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 */
class User extends ActiveRecord
{
    /**
     * Table name
     */
    protected string $table = 'users';

    /**
     * Fillable attributes
     */
    protected array $fillable = [
        'name',
        'email',
        'password',
        'status',
    ];

    /**
     * Hidden attributes (excluded from JSON)
     */
    protected array $hidden = [
        'password',
    ];

    /**
     * Validation rules
     */
    public function rules(): array
    {
        return [
            [['name', 'email'], 'required'],
            [['email'], 'email'],
            [['email'], 'unique'],
            [['name'], 'string', ['min' => 2, 'max' => 100]],
        ];
    }

    /**
     * Attribute labels
     */
    public function attributeLabels(): array
    {
        return [
            'name' => 'Name',
            'email' => 'Email Address',
            'password' => 'Password',
            'status' => 'Status',
        ];
    }

    /**
     * Password mutator - automatically hash password
     */
    public function setPasswordAttribute(string $value): void
    {
        $this->attributes['password'] = password_hash($value, PASSWORD_DEFAULT);
    }

    /**
     * Verify password
     */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->password);
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->status === 1;
    }
}
