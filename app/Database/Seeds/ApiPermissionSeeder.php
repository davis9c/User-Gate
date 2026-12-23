<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ApiPermissionSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Read User',
                'code'        => 'user.read',
                'description' => 'Membaca data user dari UserGateway.',
            ],
            [
                'name'        => 'Create User',
                'code'        => 'user.create',
                'description' => 'Membuat user baru melalui UserGateway.',
            ],
            [
                'name'        => 'Create User via Link',
                'code'        => 'user.create.link',
                'description' => 'Membuat user melalui link unik registrasi.',
            ],
            [
                'name'        => 'Update User',
                'code'        => 'user.update',
                'description' => 'Mengubah data user melalui UserGateway.',
            ],
            [
                'name'        => 'Delete User',
                'code'        => 'user.delete',
                'description' => 'Menghapus user melalui UserGateway.',
            ],
            [
                'name'        => 'Assign User Role',
                'code'        => 'user.assign_role',
                'description' => 'Memberikan atau mencabut role (termasuk SUPER_ADMIN) ke user.',
            ],
            [
                'name'        => 'Read Application',
                'code'        => 'application.read',
                'description' => 'Melihat aplikasi yang terdaftar.',
            ],
            [
                'name'        => 'Create Application',
                'code'        => 'application.create',
                'description' => 'Membuat aplikasi baru.',
            ],
            [
                'name'        => 'Update Application',
                'code'        => 'application.update',
                'description' => 'Mengubah aplikasi yang terdaftar.',
            ],
            [
                'name'        => 'Read API Key',
                'code'        => 'api_key.read',
                'description' => 'Melihat API key.',
            ],
            [
                'name'        => 'Create API Key',
                'code'        => 'api_key.create',
                'description' => 'Membuat API key baru.',
            ],
            [
                'name'        => 'Update API Key',
                'code'        => 'api_key.update',
                'description' => 'Mengubah API key.',
            ],
            [
                'name'        => 'Read API Permission',
                'code'        => 'api_permission.read',
                'description' => 'Melihat permission API.',
            ],
            [
                'name'        => 'Update API Permission',
                'code'        => 'api_permission.update',
                'description' => 'Mengubah permission API.',
            ],
        ];

        foreach ($data as $permission) {
            $existing = $this->db->table('api_permissions')
                ->where('code', $permission['code'])
                ->get()
                ->getRowArray();

            if (!$existing) {
                $this->db->table('api_permissions')->insert($permission);
            }
        }

        $roleData = [
            'name'        => 'Super Administrator',
            'code'        => 'SUPER_ADMIN',
            'description' => 'Akses penuh ke UserGateway.',
            'status'      => 'ACTIVE',
        ];
        $role = $this->db->table('roles')
            ->where('code', $roleData['code'])
            ->get()
            ->getRowArray();

        if (!$role) {
            $this->db->table('roles')->insert($roleData);
            $role = $this->db->table('roles')->where('code', $roleData['code'])->get()->getRowArray();
        }

        $permissions = $this->db->table('api_permissions')->select('id')->get()->getResultArray();
        foreach ($permissions as $permission) {
            $assignment = [
                'role_id'       => $role['id'],
                'permission_id' => $permission['id'],
            ];

            if ($this->db->table('role_permissions')
                ->where('role_id', $assignment['role_id'])
                ->where('permission_id', $assignment['permission_id'])
                ->countAllResults() === 0
            ) {
                $this->db->table('role_permissions')->insert($assignment);
            }
        }

        // Otomatis berikan role SUPER_ADMIN ke user pertama selama belum ada yang memiliki role ini
        // Ini hanya dilakukan selama initial setup: jika belum ada user punya SUPER_ADMIN,
        // berikan ke user dengan id 1 agar bisa login dan mengelola aplikasi.
        // Jika user id 1 belum existir (database baru), assignment akan lewati
        // karena foreign key constraint, dan role SUPERAdmin siap digunakan
        // ketika user pertama dibuat melalui aplikasi atau di-setup awal.
        $hasSuperAdmin = $this->db->table('user_roles ur')
            ->join('roles r', 'r.id = ur.role_id')
            ->where('r.code', 'SUPER_ADMIN')
            ->countAllResults();

        if ($hasSuperAdmin === 0) {
            $userExists = $this->db->table('users')->where('id', 1)->get()->getRowArray();

            if ($userExists) {
                $this->db->table('user_roles')->insert([
                    'user_id' => 1,
                    'role_id' => $role['id'],
                ]);
            }
        }
    }
}
