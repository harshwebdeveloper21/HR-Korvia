<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateHolidayGroupsTables extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('holiday_groups')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'group_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'description' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'is_default' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['active', 'inactive'],
                    'default'    => 'active',
                ],
                'created_by' => [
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
            $this->forge->addUniqueKey('group_name');
            $this->forge->createTable('holiday_groups', true);
        }

        if (!$this->db->tableExists('holiday_group_items')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'holiday_group_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'holiday_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('holiday_group_id');
            $this->forge->addKey('holiday_id');
            $this->forge->createTable('holiday_group_items', true);
        }

        if (!$this->db->tableExists('holiday_group_assignments')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'holiday_group_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'target_type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['branch', 'employee'],
                    'default'    => 'branch',
                ],
                'target_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('holiday_group_id');
            $this->forge->addKey(['target_type', 'target_id']);
            $this->forge->createTable('holiday_group_assignments', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('holiday_group_assignments', true);
        $this->forge->dropTable('holiday_group_items', true);
        $this->forge->dropTable('holiday_groups', true);
    }
}
