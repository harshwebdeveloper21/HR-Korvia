<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShiftManagementTables extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('shifts')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'branch_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'shift_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'start_time' => [
                    'type' => 'TIME',
                ],
                'end_time' => [
                    'type' => 'TIME',
                ],
                'lunch_start_time' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'lunch_end_time' => [
                    'type' => 'TIME',
                    'null' => true,
                ],
                'grace_minutes' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
                ],
                'working_days' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'is_night_shift' => [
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
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['branch_id', 'status']);
            $this->forge->addKey('deleted_at');
            $this->forge->addForeignKey('branch_id', 'branches', 'id', 'CASCADE', 'RESTRICT', 'fk_shifts_branch');
            $this->forge->createTable('shifts', true, ['ENGINE' => 'InnoDB']);
        }

        if (!$this->db->tableExists('employee_shifts')) {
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
                'shift_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'effective_from' => [
                    'type' => 'DATE',
                ],
                'effective_to' => [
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
            $this->forge->addKey(['employee_id', 'effective_to']);
            $this->forge->addKey('shift_id');
            $this->forge->addForeignKey('employee_id', 'users', 'id', 'CASCADE', 'CASCADE', 'fk_emp_shifts_employee');
            $this->forge->addForeignKey('shift_id', 'shifts', 'id', 'CASCADE', 'RESTRICT', 'fk_emp_shifts_shift');
            $this->forge->createTable('employee_shifts', true, ['ENGINE' => 'InnoDB']);
        }

        if ($this->db->tableExists('attendance')) {
            $cols = [];
            if (!$this->db->fieldExists('shift_id', 'attendance')) {
                $cols['shift_id'] = [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'branch_id',
                ];
            }
            if (!$this->db->fieldExists('is_early_leave', 'attendance')) {
                $cols['is_early_leave'] = [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'after'      => 'late_minutes',
                ];
            }
            if (!$this->db->fieldExists('early_leave_minutes', 'attendance')) {
                $cols['early_leave_minutes'] = [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'after'      => 'is_early_leave',
                ];
            }
            if (!empty($cols)) {
                $this->forge->addColumn('attendance', $cols);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('attendance')) {
            foreach (['early_leave_minutes', 'is_early_leave', 'shift_id'] as $col) {
                if ($this->db->fieldExists($col, 'attendance')) {
                    $this->forge->dropColumn('attendance', $col);
                }
            }
        }
        if ($this->db->tableExists('employee_shifts')) {
            $this->forge->dropTable('employee_shifts', true);
        }
        if ($this->db->tableExists('shifts')) {
            $this->forge->dropTable('shifts', true);
        }
    }
}
