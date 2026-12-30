<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use Config\Permissions;

class CreateUserPermissions extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('user_module_permissions')) {
            $this->forge->addField([
                'id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'user_id'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'module_key'  => ['type' => 'VARCHAR', 'constraint' => 64],
                'can_view'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'can_insert'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'can_edit'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'can_delete'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'can_approve' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'created_at'  => ['type' => 'DATETIME', 'null' => true],
                'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['user_id', 'module_key'], 'uk_user_module');
            $this->forge->createTable('user_module_permissions', true);
        }

        // Seed existing non-admin users with their role defaults (safe to re-run)
        $config = config(Permissions::class);
        $users = $this->db->table('users')->select('id, role')->where('is_deleted', 0)->get()->getResultArray();
        $now = date('Y-m-d H:i:s');

        foreach ($users as $u) {
            $uid = (int)$u['id'];
            $role = strtolower((string)($u['role'] ?? 'employee'));
            if ($role === 'admin') {
                continue;
            }
            $defaults = $config->roleDefaults($role);
            foreach ($defaults as $modKey => $perms) {
                $exists = $this->db->table('user_module_permissions')
                    ->select('id')
                    ->where('user_id', $uid)
                    ->where('module_key', $modKey)
                    ->get()
                    ->getRowArray();
                if (!$exists) {
                    $this->db->table('user_module_permissions')->insert([
                        'user_id'     => $uid,
                        'module_key'  => $modKey,
                        'can_view'    => $perms['can_view'],
                        'can_insert'  => $perms['can_insert'],
                        'can_edit'    => $perms['can_edit'],
                        'can_delete'  => $perms['can_delete'],
                        'can_approve' => $perms['can_approve'],
                        'created_at'  => $now,
                        'updated_at'  => $now,
                    ]);
                }
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('user_module_permissions', true);
    }
}
