<?php

declare(strict_types=1);

use HybridPHP\Core\Database\Migration\AbstractMigration;

/**
 * Create users table migration
 */
class CreateUsersTable extends AbstractMigration
{
    /**
     * Run the migration
     */
    public function up($database)
    {
        return $this->createTable('users', [
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'length' => 100,
                'null' => false,
            ],
            'email' => [
                'type' => 'VARCHAR',
                'length' => 255,
                'null' => false,
            ],
            'password' => [
                'type' => 'VARCHAR',
                'length' => 255,
                'null' => false,
            ],
            'status' => [
                'type' => 'TINYINT',
                'default' => 1,
            ],
            'created_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
            ],
            'updated_at' => [
                'type' => 'TIMESTAMP',
                'default' => 'CURRENT_TIMESTAMP',
                'on_update' => 'CURRENT_TIMESTAMP',
            ],
        ], [
            'primary_key' => 'id',
            'unique' => ['email'],
            'index' => ['status'],
        ]);
    }

    /**
     * Reverse the migration
     */
    public function down($database)
    {
        return $this->dropTable('users');
    }
}
