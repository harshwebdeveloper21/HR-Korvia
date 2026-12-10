<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeSalaryStructureModel extends Model
{
    protected $table            = 'employee_salary_structures';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'employee_id',
        'salary_group_id',
        'salary_type',
        'formula_mode',
        'esic_mode',
        'gross_salary',
        'daily_rate',
        'basic_salary',
        'hra',
        'statutory_bonus',
        'other_allowance',
        'pf_enabled',
        'pf_employee',
        'pf_employer',
        'esic_enabled',
        'esic_employee',
        'esic_employer',
        'professional_tax',
        'total_employee_deductions',
        'net_salary',
        'total_employer_contributions',
        'company_ctc',
        'annual_company_ctc',
        'created_by',
    ];

    /**
     * Defensive column sync fallback for environments where migration 2026-12-08-000001 has not been applied yet.
     */
    public static function ensureSchemaColumns(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('employee_salary_structures')) {
                return;
            }
            if (!$db->fieldExists('salary_group_id', 'employee_salary_structures')) {
                $db->query("ALTER TABLE `employee_salary_structures` ADD COLUMN `salary_group_id` INT(11) UNSIGNED NULL AFTER `employee_id`");
            }
            if (!$db->fieldExists('salary_type', 'employee_salary_structures')) {
                $db->query("ALTER TABLE `employee_salary_structures` ADD COLUMN `salary_type` VARCHAR(50) NOT NULL DEFAULT 'fixed_monthly' AFTER `salary_group_id`");
            }
            if (!$db->fieldExists('daily_rate', 'employee_salary_structures')) {
                $db->query("ALTER TABLE `employee_salary_structures` ADD COLUMN `daily_rate` DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER `gross_salary`");
            }
        } catch (\Throwable $e) {
            log_message('error', 'EmployeeSalaryStructureModel::ensureSchemaColumns error: ' . $e->getMessage());
        }
    }
}
