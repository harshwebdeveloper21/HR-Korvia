<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSalaryGroupAndConfigurableSettings extends Migration
{
    public function up()
    {
        // 1. Add salary_group column to employees (backward compatible default: GROUP_A)
        if ($this->db->tableExists('employees') && !$this->db->fieldExists('salary_group', 'employees')) {
            $this->forge->addColumn('employees', [
                'salary_group' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'GROUP_A',
                    'null'       => false,
                ],
            ]);
        }

        // 2. Ensure salary_groups reflects Group A (PF + PT) and Group B (PF only, no PT)
        if ($this->db->tableExists('salary_groups')) {
            $this->db->table('salary_groups')
                ->where('group_code', 'group_b')
                ->update([
                    'group_name'  => 'Group B (PF Only)',
                    'pf_enabled'  => 1,
                    'pt_enabled'  => 0,
                    'pt_amount'   => 0.00,
                    'description' => 'Deducts PF only. No PT deduction.',
                ]);
        }

        // 3. Create configurable payroll_settings table
        if (!$this->db->tableExists('payroll_settings')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'setting_key' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'setting_value' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'description' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('setting_key');
            $this->forge->createTable('payroll_settings');

            $now = date('Y-m-d H:i:s');
            $this->db->table('payroll_settings')->insertBatch([
                ['setting_key' => 'total_leave_balance', 'setting_value' => '180', 'description' => 'Default total leave balance in days', 'updated_at' => $now],
                ['setting_key' => 'basic_salary_rule', 'setting_value' => 'min_15000_or_50_pct', 'description' => 'Basic salary rule: min_15000_or_50_pct, fixed_15000, higher, lower, percent_only', 'updated_at' => $now],
                ['setting_key' => 'basic_salary_percent', 'setting_value' => '50', 'description' => 'Basic salary percentage of gross', 'updated_at' => $now],
                ['setting_key' => 'basic_salary_min', 'setting_value' => '15000', 'description' => 'Minimum/fixed basic salary amount', 'updated_at' => $now],
                ['setting_key' => 'bonus_percent', 'setting_value' => '8', 'description' => 'Bonus percentage', 'updated_at' => $now],
                ['setting_key' => 'bonus_base', 'setting_value' => 'basic', 'description' => 'Bonus calculation base: basic or gross', 'updated_at' => $now],
                ['setting_key' => 'pf_employee_percent', 'setting_value' => '0.75', 'description' => 'Employee PF contribution percentage', 'updated_at' => $now],
                ['setting_key' => 'pf_company_percent', 'setting_value' => '0.25', 'description' => 'Company PF contribution percentage', 'updated_at' => $now],
                ['setting_key' => 'pf_base', 'setting_value' => 'basic', 'description' => 'PF calculation base: basic or gross', 'updated_at' => $now],
                ['setting_key' => 'pt_amount', 'setting_value' => '200', 'description' => 'Fixed Professional Tax amount per monthly payroll', 'updated_at' => $now],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('employees') && $this->db->fieldExists('salary_group', 'employees')) {
            $this->forge->dropColumn('employees', 'salary_group');
        }
        if ($this->db->tableExists('payroll_settings')) {
            $this->forge->dropTable('payroll_settings', true);
        }
    }
}
