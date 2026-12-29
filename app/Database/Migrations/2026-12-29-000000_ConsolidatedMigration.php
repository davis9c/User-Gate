<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Consolidated migration: all tables and modifications in a single file.
 * 
 * This combines all 18 original migration files into one, preserving
 * the table creation order and all up() logic. The down() method simply
 * drops all tables in reverse order for a clean rollback.
 *
 * Shortcut: All 18 individual migrations merged into 1 file for simpler
 * management. To upgrade: if future migrations need to be added, insert
 * their up() logic in chronological order within the up() method, and
 * add corresponding table drops in the down() method.
 * @see https://codeigniter.com/user_guide/database/migrations.html
 */
class ConsolidatedMigration extends Migration
{
    public function up()
    {
        // 1. Create users table
        $this->forge->addField([
            'id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'ACTIVE',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('username');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('users');

        // 2. Create system_settings table
        $this->forge->addField([
            'id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'auto_increment' => true,
            ],
            'key' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'value' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('key');
        $this->forge->createTable('system_settings');

        // 3. Create user_roles table (initial, before alignment)
        $this->forge->addField([
            'id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('user_id');
        $this->forge->addUniqueKey(['user_id', 'role']);
        $this->forge->createTable('user_roles');

        // 4. Create user_credentials table
        $this->forge->addField([
            'id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'password_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('user_id');
        $this->forge->createTable('user_credentials');

        // 5. Create applications table
        $this->forge->addField([
            'id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['ACTIVE', 'INACTIVE'],
                'default'    => 'ACTIVE',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('applications');

        // 6. Create api_permissions table
        $this->forge->addField([
            'id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('api_permissions');

        // 7. Create api_keys table
        $this->forge->addField([
            'id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'application_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'key_hash' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'key_prefix' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['ACTIVE', 'INACTIVE'],
                'default'    => 'ACTIVE',
            ],
            'last_used_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('application_id');
        $this->forge->addForeignKey(
            'application_id',
            'applications',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->forge->createTable('api_keys');

        // 8. Create api_key_permissions table
        $this->forge->addField([
            'api_key_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'permission_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
        ]);
        $this->forge->addKey(
            ['api_key_id', 'permission_id'],
            true
        );
        $this->forge->addForeignKey(
            'api_key_id',
            'api_keys',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->forge->addForeignKey(
            'permission_id',
            'api_permissions',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->forge->createTable('api_key_permissions');

        // 9. Create auth_tokens table
        $this->forge->addField([
            'id' => ['type' => 'CHAR', 'constraint' => 36],
            'user_id' => ['type' => 'CHAR', 'constraint' => 36],
            'application_id' => ['type' => 'CHAR', 'constraint' => 36],
            'api_key_id' => ['type' => 'CHAR', 'constraint' => 36],
            'access_token_hash' => ['type' => 'CHAR', 'constraint' => 64],
            'refresh_token_hash' => ['type' => 'CHAR', 'constraint' => 64],
            'access_expires_at' => ['type' => 'DATETIME'],
            'refresh_expires_at' => ['type' => 'DATETIME'],
            'revoked_at' => ['type' => 'DATETIME', 'null' => true],
            'last_used_at' => ['type' => 'DATETIME', 'null' => true],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'user_agent' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('access_token_hash');
        $this->forge->addUniqueKey('refresh_token_hash');
        $this->forge->addKey(['user_id', 'revoked_at']);
        $this->forge->addKey('application_id');
        $this->forge->createTable('auth_tokens');

        // 10. Create audit_logs table
        $this->forge->addField([
            'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'event' => ['type' => 'VARCHAR', 'constraint' => 80],
            'user_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'application_id' => ['type' => 'CHAR', 'constraint' => 36, 'null' => true],
            'ip_address' => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'metadata' => ['type' => 'TEXT', 'null' => true],
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['event', 'created_at']);
        $this->forge->addKey('user_id');
        $this->forge->createTable('audit_logs');

        // 11. Create roles table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'ACTIVE',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('code');
        $this->forge->createTable('roles');

        // 12. Create role_permissions table
        $this->forge->addField([
            'role_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'permission_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
        ]);
        $this->forge->addKey(['role_id', 'permission_id'], true);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('permission_id', 'api_permissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('role_permissions');

        // 13. Align user_roles: add role_id column, migrate data from role column,
        //     drop role column, add proper unique key and foreign keys
        $columns = $this->db->getFieldNames('user_roles');
        if (!in_array('role_id', $columns, true)) {
            $this->forge->addColumn('user_roles', [
                'role_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'user_id',
                ],
            ]);
        }

        // Migrate existing role data to role_id via join with roles table
        $legacyRoles = $this->db->table('user_roles')
            ->select('role')
            ->where('role IS NOT NULL', null, false)
            ->where('role !=', '')
            ->distinct()
            ->get()
            ->getResultArray();
        foreach ($legacyRoles as $legacyRole) {
            $code = $legacyRole['role'];
            if ($this->db->table('roles')->where('code', $code)->countAllResults() === 0) {
                $this->db->table('roles')->insert([
                    'name'   => ucwords(strtolower(str_replace('_', ' ', $code))),
                    'code'   => $code,
                    'status' => 'ACTIVE',
                ]);
            }
        }
        if (in_array('role', $columns, true)) {
            $this->db->query(
                'UPDATE user_roles ur JOIN roles r ON r.code = ur.role '
                . "SET ur.role_id = r.id WHERE ur.role IS NOT NULL AND ur.role <> ''"
            );

            $indexes = $this->db->query('SHOW INDEX FROM user_roles')->getResultArray();
            $indexColumns = [];
            foreach ($indexes as $index) {
                $indexColumns[$index['Key_name']][$index['Seq_in_index']] = $index['Column_name'];
            }
            foreach ($indexColumns as $name => $indexColumnsByPosition) {
                if (array_values($indexColumnsByPosition) === ['user_id', 'role']) {
                    $this->forge->dropKey('user_roles', $name);
                }
            }
        }
        $this->forge->dropColumn('user_roles', 'role');
        $this->forge->addUniqueKey(['user_id', 'role_id']);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');

        // 14. Add SUPER_ADMIN role if not exists, assign to orphaned user_roles
        $role = $this->db->table('roles')
            ->where('code', 'SUPER_ADMIN')
            ->get()
            ->getRowArray();

        if (!$role) {
            $this->db->table('roles')->insert([
                'name'        => 'Super Administrator',
                'code'        => 'SUPER_ADMIN',
                'description' => 'Akses penuh ke UserGateway.',
                'status'      => 'ACTIVE',
            ]);
            $role = $this->db->table('roles')->where('code', 'SUPER_ADMIN')->get()->getRowArray();
        }

        $this->db->table('user_roles')
            ->where('role_id IS NULL', null, false)
            ->set('role_id', $role['id'])
            ->update();

        // 15. Add unique constraint and foreign keys on user_roles (idempotent)
        if (! $this->hasIndex(['user_id', 'role_id'], true)) {
            $this->db->query(
                'ALTER TABLE `user_roles`'
                . ' ADD UNIQUE KEY `user_id_role_id_unique` (`user_id`, `role_id`)'
            );
        }

        foreach (['user_id' => 'users', 'role_id' => 'roles'] as $column => $table) {
            if (! $this->hasForeignKey($column)) {
                $this->db->query(
                    'ALTER TABLE `user_roles`'
                    . ' ADD CONSTRAINT `user_roles_' . $column . '_foreign`'
                    . " FOREIGN KEY (`{$column}`)"
                    . " REFERENCES `{$table}` (`id`)"
                    . ' ON DELETE CASCADE ON UPDATE CASCADE'
                );
            }
        }

        // 16. Create user_registration_links table
        $this->forge->addField([
            'id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
            ],
            'code' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'unique'     => true,
            ],
            // User yang sudah dibuat saat link dibuat (status INACTIVE).
            'user_id' => [
                'type'       => 'CHAR',
                'constraint' => 36,
                'null'       => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['ACTIVE', 'USED', 'EXPIRED'],
                'default'    => 'ACTIVE',
            ],
            'link_type' => [
                'type'       => 'ENUM',
                'constraint' => ['REGISTRATION', 'PASSWORD_RESET'],
                'default'    => 'REGISTRATION',
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null'   => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('user_registration_links');

        // 17. Add user.create.link permission and assign to SUPER_ADMIN role
        $permission = $this->db->table('api_permissions')
            ->where('code', 'user.create.link')
            ->get()
            ->getRowArray();

        if (! $permission) {
            $this->db->table('api_permissions')->insert([
                'name'        => 'Create User via Link',
                'code'        => 'user.create.link',
                'description' => 'Membuat user melalui link unik registrasi.',
            ]);

            $permission = $this->db->table('api_permissions')
                ->where('code', 'user.create.link')
                ->get()
                ->getRowArray();
        }

        // Permission baru harus langsung dimiliki SUPER_ADMIN yang sudah ada.
        $roles = $this->db->table('roles')
            ->where('code', 'SUPER_ADMIN')
            ->get()
            ->getResultArray();

        foreach ($roles as $role) {
            $exists = $this->db->table('role_permissions')
                ->where('role_id', $role['id'])
                ->where('permission_id', $permission['id'])
                ->countAllResults();

            if ($exists === 0) {
                $this->db->table('role_permissions')->insert([
                    'role_id'       => $role['id'],
                    'permission_id' => $permission['id'],
                ]);
            }
        }

        // 18. Add usage limits columns to api_keys table
        $this->forge->addColumn('api_keys', [
            'usage_count' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'usage_limit' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'rate_limit_per_minute' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'rate_window_started_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'rate_window_count' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 0,
            ],
        ]);
    }

    public function down()
    {
        // Drop columns from api_keys first
        $this->forge->dropColumn('api_keys', [
            'usage_count',
            'usage_limit',
            'rate_limit_per_minute',
            'rate_window_started_at',
            'rate_window_count',
        ]);

        // Drop tables in reverse order of creation
        $this->forge->dropTable('user_registration_links', true);
        $this->forge->dropTable('api_key_permissions', true);
        $this->forge->dropTable('api_keys', true);
        $this->forge->dropTable('role_permissions', true);
        $this->forge->dropTable('api_permissions', true);
        $this->forge->dropTable('auth_tokens', true);
        $this->forge->dropTable('audit_logs', true);
        $this->forge->dropTable('roles', true);

        // Drop user_roles with its modifications
        $this->forge->dropForeignKey('user_roles', 'user_roles_user_id_foreign');
        $this->forge->dropForeignKey('user_roles', 'user_roles_role_id_foreign');
        $this->forge->dropKey('user_roles', 'user_id_role_id_unique');
        $this->forge->dropColumn('user_roles', 'role_id');
        $this->forge->addColumn('user_roles', [
            'role' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'after'      => 'user_id',
            ],
        ]);
        $this->forge->addUniqueKey(['user_id', 'role']);
        $this->forge->createTable('user_roles'); // recreate to be able to drop
        $this->forge->dropTable('user_roles', true);

        $this->forge->dropTable('user_credentials', true);
        $this->forge->dropTable('applications', true);
        $this->forge->dropTable('system_settings', true);
        $this->forge->dropTable('users', true);
    }

    /**
     * Check if a unique index exists on the given columns.
     */
    private function hasIndex(array $columns, bool $unique = false): bool
    {
        $indexes = $this->db->query('SHOW INDEX FROM `user_roles`')->getResultArray();

        $grouped = [];

        foreach ($indexes as $index) {
            if ($unique && (int) $index['Non_unique'] === 1) {
                continue;
            }

            $grouped[$index['Key_name']][(int) $index['Seq_in_index']] = $index['Column_name'];
        }

        foreach ($grouped as $indexColumns) {
            if (array_values($indexColumns) === $columns) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if a foreign key exists on the given column.
     */
    private function hasForeignKey(string $column): bool
    {
        return $this->foreignKeyName($column) !== null;
    }

    /**
     * Drop foreign key if it exists.
     */
    private function dropForeignKeyIfExists(string $column): void
    {
        $name = $this->foreignKeyName($column);

        if ($name !== null) {
            $this->db->query('ALTER TABLE `user_roles` DROP FOREIGN KEY `' . $name . '`');
        }
    }

    /**
     * Get foreign key name for a column.
     */
    private function foreignKeyName(string $column): ?string
    {
        $row = $this->db->query(
            'SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE'
            . ' WHERE TABLE_SCHEMA = DATABASE()'
            . "   AND TABLE_NAME = 'user_roles'"
            . "   AND COLUMN_NAME = '{$column}'"
            . '   AND REFERENCES_TABLE_NAME IS NOT NULL'
            . ' LIMIT 1'
        )->getRowArray();

        return $row['CONSTRAINT_NAME'] ?? null;
    }
}