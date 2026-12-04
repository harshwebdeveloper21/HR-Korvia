<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SalaryPermissionSeeder extends Seeder
{
    public function run()
    {
        $now   = date('Y-m-d H:i:s');
        $roles = [
            'admin'              => 1, // Super Admin always allowed
            'hr'                 => 0,
            'branch_admin'       => 0,
            'department_manager' => 0,
            'employee'           => 0,
        ];

        $builder = $this->db->table('role_permissions');
        foreach ($roles as $role => $allowed) {
            $exists = $builder
                ->where('role', $role)
                ->where('permission_key', 'salary.view')
                ->get()
                ->getRowArray();

            if (!$exists) {
                $builder->insert([
                    'role'           => $role,
                    'permission_key' => 'salary.view',
                    'is_allowed'     => $allowed,
                    'created_at'     => $now,
                    'updated_at'     => $now,
                ]);
            }
        }
    }
}
