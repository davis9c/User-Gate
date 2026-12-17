<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPasswordResetToken extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'password_reset_token' => [
                'type'       => 'CHAR',
                'constraint' => 64,
                'null'       => true,
            ],
            'password_reset_expires_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addUniqueKey('password_reset_token', 'users_password_reset_token');
        $this->forge->processIndexes('users');
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['password_reset_token', 'password_reset_expires_at']);
    }
}
