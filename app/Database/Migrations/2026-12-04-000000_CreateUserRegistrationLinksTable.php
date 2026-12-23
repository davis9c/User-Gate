<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUserRegistrationLinksTable extends Migration
{
    public function up()
    {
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
    }

    public function down()
    {
        $this->forge->dropTable('user_registration_links');
    }
}
