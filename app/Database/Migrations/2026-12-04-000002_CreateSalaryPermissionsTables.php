<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSalaryPermissionsTables extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('role_permissions')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'role' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'permission_key' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'is_allowed' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'updated_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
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
            $this->forge->addUniqueKey(['role', 'permission_key']);
            $this->forge->createTable('role_permissions');
        }

        if (!$this->db->tableExists('user_permissions')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'permission_key' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'access_mode' => [
                    'type'       => 'ENUM',
                    'constraint' => ['allow', 'deny', 'default'],
                    'default'    => 'default',
                ],
                'updated_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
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
            $this->forge->addUniqueKey(['user_id', 'permission_key']);
            $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
            $this->forge->createTable('user_permissions');
        }
    }

    public function down()
    {
        $this->forge->dropTable('user_permissions', true);
        $this->forge->dropTable('role_permissions', true);
    }
}
