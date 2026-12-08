<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPayrollGroupsDirectAndCompOff extends Migration
{
    public function up()
    {
        // 1. Salary Groups table (Group A: PF + PT, Group B: PT only)
        if (!$this->db->tableExists('salary_groups')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'group_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'group_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'pf_enabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'esic_enabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'pt_enabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'pt_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'default'    => 200.00,
                ],
                'description' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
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
            $this->forge->addUniqueKey('group_code');
            $this->forge->createTable('salary_groups');

            $now = date('Y-m-d H:i:s');
            $this->db->table('salary_groups')->insertBatch([
                [
                    'group_code'   => 'group_a',
                    'group_name'   => 'Group A (PF + PT)',
                    'pf_enabled'   => 1,
                    'esic_enabled' => 1,
                    'pt_enabled'   => 1,
                    'pt_amount'    => 200.00,
                    'description'  => 'Deducts PF per statutory rules and PT ₹200.',
                    'is_active'    => 1,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
                [
                    'group_code'   => 'group_b',
                    'group_name'   => 'Group B (PT Only)',
                    'pf_enabled'   => 0,
                    'esic_enabled' => 0,
                    'pt_enabled'   => 1,
                    'pt_amount'    => 200.00,
                    'description'  => 'Deducts PT ₹200 only. No PF deduction.',
                    'is_active'    => 1,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ],
            ]);
        }

        // 2. Extend employee_salary_structures with salary_group_id, salary_type, daily_rate
        if ($this->db->tableExists('employee_salary_structures')) {
            $fieldsToAdd = [];
            if (!$this->db->fieldExists('salary_group_id', 'employee_salary_structures')) {
                $fieldsToAdd['salary_group_id'] = [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'employee_id',
                ];
            }
            if (!$this->db->fieldExists('salary_type', 'employee_salary_structures')) {
                $fieldsToAdd['salary_type'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'fixed_monthly',
                    'after'      => 'salary_group_id',
                ];
            }
            if (!$this->db->fieldExists('daily_rate', 'employee_salary_structures')) {
                $fieldsToAdd['daily_rate'] = [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                    'after'      => 'gross_salary',
                ];
            }
            if (!empty($fieldsToAdd)) {
                $this->forge->addColumn('employee_salary_structures', $fieldsToAdd);
            }
        }

        // 3. Extend payroll table with salary group, type, and statutory breakdown columns
        if ($this->db->tableExists('payroll')) {
            $payrollFields = [];
            $defs = [
                'salary_group_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'salary_type'     => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'monthly_per_day'],
                'payable_days'    => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
                'basic_salary'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                'hra'             => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                'statutory_bonus' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                'pf_employee'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                'pf_employer'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                'esic_employee'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                'pt_amount'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                'comp_off_used'   => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
            ];
            foreach ($defs as $col => $def) {
                if (!$this->db->fieldExists($col, 'payroll')) {
                    $payrollFields[$col] = $def;
                }
            }
            if (!empty($payrollFields)) {
                $this->forge->addColumn('payroll', $payrollFields);
            }
        }

        // 4. Direct Daily Payroll table (no employee_id required)
        if (!$this->db->tableExists('direct_daily_payrolls')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'person_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'payment_date' => [
                    'type' => 'DATE',
                ],
                'month_year' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 7,
                ],
                'daily_rate' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'payable_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '8,2',
                    'default'    => 1.00,
                ],
                'calculated_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'total_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'payment_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'Paid',
                ],
                'remarks' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'branch_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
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
            $this->forge->addKey('month_year');
            $this->forge->addKey('payment_date');
            $this->forge->createTable('direct_daily_payrolls');
        }

        // 5. Monthly Comp-Off tracking table
        if (!$this->db->tableExists('employee_comp_offs')) {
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
                'month_year' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 7,
                ],
                'earned_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '8,2',
                    'default'    => 0.00,
                ],
                'used_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '8,2',
                    'default'    => 0.00,
                ],
                'remaining_days' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '8,2',
                    'default'    => 0.00,
                ],
                'remarks' => [
                    'type' => 'VARCHAR',
                    'constraint' => 255,
                    'null' => true,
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
            $this->forge->addUniqueKey(['employee_id', 'month_year']);
            $this->forge->createTable('employee_comp_offs');
        }
    }

    public function down()
    {
        $this->forge->dropTable('employee_comp_offs', true);
        $this->forge->dropTable('direct_daily_payrolls', true);
        $this->forge->dropTable('salary_groups', true);
    }
}
