<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeaveGroupsTables extends Migration
{
    public function up()
    {
        // 1. leave_groups
        if (!$this->db->tableExists('leave_groups')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'description' => [
                    'type' => 'TEXT',
                    'null' => true,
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
            $this->forge->addUniqueKey('name');
            $this->forge->createTable('leave_groups', true);
        }

        // 2. leave_group_items
        if (!$this->db->tableExists('leave_group_items')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'leave_group_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'leave_type_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'total_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0,
                ],
                'carry_forward' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'max_carry_forward_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0,
                ],
                'allocation_type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['yearly', 'monthly'],
                    'default'    => 'yearly',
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
            $this->forge->addKey('leave_group_id');
            $this->forge->addKey('leave_type_id');
            $this->forge->addUniqueKey(['leave_group_id', 'leave_type_id']);
            $this->forge->createTable('leave_group_items', true);
        }

        // 3. leave_group_employees
        if (!$this->db->tableExists('leave_group_employees')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'leave_group_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'branch_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'department_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'effective_from' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'assigned_by' => [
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
            $this->forge->addKey('leave_group_id');
            $this->forge->addKey('employee_id');
            $this->forge->addUniqueKey(['leave_group_id', 'employee_id']);
            $this->forge->createTable('leave_group_employees', true);
        }

        // 4. employee_leave_balances
        if (!$this->db->tableExists('employee_leave_balances')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'leave_type_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'leave_group_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'year' => [
                    'type'       => 'SMALLINT',
                    'constraint' => 4,
                    'unsigned'   => true,
                ],
                'allocated_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0,
                ],
                'carry_forward_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0,
                ],
                'used_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0,
                ],
                'remaining_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 0,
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
            $this->forge->addKey('employee_id');
            $this->forge->addKey('leave_group_id');
            $this->forge->addUniqueKey(['employee_id', 'leave_type_id', 'year']);
            $this->forge->createTable('employee_leave_balances', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('employee_leave_balances', true);
        $this->forge->dropTable('leave_group_employees', true);
        $this->forge->dropTable('leave_group_items', true);
        $this->forge->dropTable('leave_groups', true);
    }
}
