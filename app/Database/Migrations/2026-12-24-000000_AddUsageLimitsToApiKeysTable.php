<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUsageLimitsToApiKeysTable extends Migration
{
    public function up()
    {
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
        $this->forge->dropColumn('api_keys', [
            'usage_count',
            'usage_limit',
            'rate_limit_per_minute',
            'rate_window_started_at',
            'rate_window_count',
        ]);
    }
}
