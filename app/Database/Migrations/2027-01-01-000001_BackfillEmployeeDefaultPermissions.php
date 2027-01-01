<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BackfillEmployeeDefaultPermissions extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('user_module_permissions')) {
            return;
        }

        $defaults = (new \Config\Permissions())->roleDefaults('employee');
        $employees = $this->db->table('users')
            ->select('id')
            ->where('role', 'employee')
            ->where('is_deleted', 0)
            ->get()
            ->getResultArray();

        $now = date('Y-m-d H:i:s');
        foreach ($employees as $emp) {
            $uid = (int) $emp['id'];
            foreach ($defaults as $modKey => $acts) {
                $hasView   = !empty($acts['can_view']);
                $hasInsert = !empty($acts['can_insert']);
                $hasEdit   = !empty($acts['can_edit']);
                if (!$hasView && !$hasInsert && !$hasEdit) {
                    continue; // Only enforce the 16 enabled default modules
                }

                $existing = $this->db->table('user_module_permissions')
                    ->where('user_id', $uid)
                    ->where('module_key', $modKey)
                    ->get()
                    ->getRowArray();

                if ($existing) {
                    $update = ['updated_at' => $now];
                    if ($hasView) {
                        $update['can_view'] = 1;
                    }
                    if ($hasInsert) {
                        $update['can_insert'] = 1;
                    }
                    if ($hasEdit) {
                        $update['can_edit'] = 1;
                    }
                    $this->db->table('user_module_permissions')
                        ->where('id', $existing['id'])
                        ->update($update);
                } else {
                    $this->db->table('user_module_permissions')->insert([
                        'user_id'     => $uid,
                        'module_key'  => $modKey,
                        'can_view'    => $hasView ? 1 : 0,
                        'can_insert'  => $hasInsert ? 1 : 0,
                        'can_edit'    => $hasEdit ? 1 : 0,
                        'can_delete'  => 0,
                        'can_approve' => 0,
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        // Reversible no-op to avoid stripping custom employee permissions on rollback.
    }
}
