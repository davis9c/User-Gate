<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserRegistration extends Migration
{
    public function up()
    {
        // User dibuat admin tanpa data. Data diisi sendiri lewat link
        // pendaftaran, jadi kolom identitas harus boleh NULL.
        $this->forge->modifyColumn('users', [
            'full_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
                'null'       => true,
            ],
            'username' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
            ],
            'email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
        ]);

        $this->forge->addColumn('users', [
            'registration_token' => [
                'type'       => 'CHAR',
                'constraint' => 64,
                'null'       => true,
            ],
        ]);

        $this->forge->addUniqueKey('registration_token', 'users_registration_token');
        $this->forge->processIndexes('users');
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'registration_token');

        // Akan gagal kalau sudah ada user kosong (datanya NULL).
        $this->forge->modifyColumn('users', [
            'full_name' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => false],
            'username'  => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => false],
            'email'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
        ]);
    }
}
