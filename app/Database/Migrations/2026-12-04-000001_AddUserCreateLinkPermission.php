<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserCreateLinkPermission extends Migration
{
    public function up()
    {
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
    }

    public function down()
    {
        $permission = $this->db->table('api_permissions')
            ->where('code', 'user.create.link')
            ->get()
            ->getRowArray();

        if ($permission) {
            $this->db->table('role_permissions')
                ->where('permission_id', $permission['id'])
                ->delete();
            $this->db->table('api_permissions')
                ->where('id', $permission['id'])
                ->delete();
        }
    }
}
