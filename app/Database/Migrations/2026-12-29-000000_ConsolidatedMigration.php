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
 * 
 * The up() method drops all existing tables first (if any) before creating,
 * making it safe to re-run even when tables already exist from previous migrations.
 * @see https://codeigniter.com/user_guide/database/migrations.html
 */
class ConsolidatedMigration extends Migration
{
    public function up()
    {
        // Drop all tables in dependency order if they exist
        // This makes the migration idempotent - safe to re-run
        $this->dropTablesIfExist();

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
        $this->forge->createTable('api_keys');
        // Add foreign key after table creation using ALTER TABLE
        $this->db->query(
            'ALTER TABLE `api_keys`'
            . ' ADD CONSTRAINT `api_keys_application_id_foreign`'
            . " FOREIGN KEY (`application_id`)"
            . " REFERENCES `applications` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );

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
        $this->forge->createTable('api_key_permissions');
        // Add foreign keys after table creation using ALTER TABLE
        $this->db->query(
            'ALTER TABLE `api_key_permissions`'
            . ' ADD CONSTRAINT `api_key_permissions_api_key_id_foreign`'
            . " FOREIGN KEY (`api_key_id`)"
            . " REFERENCES `api_keys` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );
        $this->db->query(
            'ALTER TABLE `api_key_permissions`'
            . ' ADD CONSTRAINT `api_key_permissions_permission_id_foreign`'
            . " FOREIGN KEY (`permission_id`)"
            . " REFERENCES `api_permissions` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );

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
        // Add foreign keys after table creation using ALTER TABLE
        $this->db->query(
            'ALTER TABLE `auth_tokens`'
            . ' ADD CONSTRAINT `auth_tokens_user_id_foreign`'
            . " FOREIGN KEY (`user_id`)"
            . " REFERENCES `users` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );
        $this->db->query(
            'ALTER TABLE `auth_tokens`'
            . ' ADD CONSTRAINT `auth_tokens_application_id_foreign`'
            . " FOREIGN KEY (`application_id`)"
            . " REFERENCES `applications` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );
        $this->db->query(
            'ALTER TABLE `auth_tokens`'
            . ' ADD CONSTRAINT `auth_tokens_api_key_id_foreign`'
            . " FOREIGN KEY (`api_key_id`)"
            . " REFERENCES `api_keys` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );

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
        // Add foreign keys after table creation using ALTER TABLE
        $this->db->query(
            'ALTER TABLE `audit_logs`'
            . ' ADD CONSTRAINT `audit_logs_user_id_foreign`'
            . " FOREIGN KEY (`user_id`)"
            . " REFERENCES `users` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );
        $this->db->query(
            'ALTER TABLE `audit_logs`'
            . ' ADD CONSTRAINT `audit_logs_application_id_foreign`'
            . " FOREIGN KEY (`application_id`)"
            . " REFERENCES `applications` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );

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
        $this->forge->createTable('role_permissions');
        // Add foreign keys after table creation using ALTER TABLE
        $this->db->query(
            'ALTER TABLE `role_permissions`'
            . ' ADD CONSTRAINT `role_permissions_role_id_foreign`'
            . " FOREIGN KEY (`role_id`)"
            . " REFERENCES `roles` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );
        $this->db->query(
            'ALTER TABLE `role_permissions`'
            . ' ADD CONSTRAINT `role_permissions_permission_id_foreign`'
            . " FOREIGN KEY (`permission_id`)"
            . " REFERENCES `api_permissions` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );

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
        // Add foreign keys using ALTER TABLE for consistency
        $this->db->query(
            'ALTER TABLE `user_roles`'
            . ' ADD CONSTRAINT `user_roles_user_id_foreign`'
            . " FOREIGN KEY (`user_id`)"
            . " REFERENCES `users` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );
        $this->db->query(
            'ALTER TABLE `user_roles`'
            . ' ADD CONSTRAINT `user_roles_role_id_foreign`'
            . " FOREIGN KEY (`role_id`)"
            . " REFERENCES `roles` (`id`)"
            . ' ON DELETE CASCADE ON UPDATE CASCADE'
        );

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

        // 15. Add unique constraint and foreign keys on user_roles
        $this->db->query(
            'ALTER TABLE `user_roles`'
            . ' ADD UNIQUE KEY `user_id_role_id_unique` (`user_id`, `role_id`)'
        );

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
        // Add foreign key after table creation
        $this->db->query(
            'ALTER TABLE `user_registration_links`'
            . ' ADD CONSTRAINT `user_registration_links_user_id_foreign`'
            . " FOREIGN KEY (`user_id`)"
            . " REFERENCES `users` (`id`)"
            . ' ON DELETE SET NULL'
        );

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
        $this->forge->createTable('user_roles');
        $this->forge->dropTable('user_roles', true);

        $this->forge->dropTable('user_credentials', true);
        $this->forge->dropTable('applications', true);
        $this->forge->dropTable('system_settings', true);
        $this->forge->dropTable('users', true);
    }

    /**
     * Drop all tables that this migration manages, if they exist.
     * Does nothing if tables don't exist (idempotent).
     */
    private function dropTablesIfExist(): void
    {
        $tables = [
            'user_registration_links',
            'api_key_permissions',
            'api_keys',
            'role_permissions',
            'api_permissions',
            'auth_tokens',
            'audit_logs',
            'roles',
            'user_roles',
            'user_credentials',
            'applications',
            'system_settings',
            'users',
        ];

        foreach ($tables as $table) {
            // Check if table exists using SHOW TABLES
            $result = $this->db->query("SHOW TABLES LIKE '{$table}'")->getResultArray();
            if (count($result) > 0) {
                $this->forge->dropTable($table, true);
            }
        }
    }
}