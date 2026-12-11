<?php

namespace App\Models;

use CodeIgniter\Model;

class PayrollModel extends Model
{
    protected $table = 'payroll';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'leave_type', 'remaining_paid_leaves', 'month_year', 'total_leaves', 'total_half_day', 'total_paid_leaves', 'used_paid_leaves', 'used_sick_leaves', 'remaining_sick_leaves', 'salary_amount', 'acc_number', 'bank_name', 'ifsc_code', 'acc_in_name',
        'branch_name', 'branch_code', 'tax_deduction', 'salary_deduction', 'bonuses', 'incentive_amount', 'net_salary', 'payment_date', 'payment_status', 'created_by', 'worked_hours', 'overtime_pay', 'total_overtime_hours', 'adjustment_amount', 'adjustment_remark',
        'salary_group_id', 'salary_type', 'formula_mode', 'esic_mode', 'payable_days', 'basic_salary', 'hra', 'statutory_bonus', 'other_allowance', 'pf_employee', 'pf_employer', 'esic_employee', 'esic_employer', 'pt_amount', 'total_employee_deductions', 'total_employer_contributions', 'company_ctc', 'annual_company_ctc', 'comp_off_used'
    ];
    protected $useTimestamps = true;

    /**
     * Defensive column sync fallback for environments where migration 2026-12-08-000001 has not been applied yet.
     */
    public static function ensureStatutoryColumns(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('payroll')) {
                return;
            }
            $defs = [
                'salary_group_id'              => 'INT(11) UNSIGNED NULL',
                'salary_type'                  => "VARCHAR(50) NOT NULL DEFAULT 'monthly_per_day'",
                'formula_mode'                 => "VARCHAR(40) NOT NULL DEFAULT 'korvia_statutory'",
                'esic_mode'                    => "VARCHAR(30) NOT NULL DEFAULT 'basic_21000'",
                'payable_days'                 => 'DECIMAL(8,2) NOT NULL DEFAULT 0.00',
                'basic_salary'                 => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'hra'                          => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'statutory_bonus'              => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'other_allowance'              => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'pf_employee'                  => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'pf_employer'                  => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'esic_employee'                => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'esic_employer'                => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'pt_amount'                    => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'total_employee_deductions'    => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'total_employer_contributions' => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'company_ctc'                  => 'DECIMAL(12,2) NOT NULL DEFAULT 0.00',
                'annual_company_ctc'           => 'DECIMAL(14,2) NOT NULL DEFAULT 0.00',
                'comp_off_used'                => 'DECIMAL(8,2) NOT NULL DEFAULT 0.00',
            ];
            foreach ($defs as $col => $sqlDef) {
                if (!$db->fieldExists($col, 'payroll')) {
                    $db->query("ALTER TABLE `payroll` ADD COLUMN `{$col}` {$sqlDef}");
                }
            }
        } catch (\Throwable $e) {
            log_message('error', 'PayrollModel::ensureStatutoryColumns error: ' . $e->getMessage());
        }
    }

    public function getPayrollReport($departmentId = null, $employeeId = null, $startDate = null, $endDate = null, $year = null, $month = null)
    {
        $query = $this->select('user_info.firstname, user_info.lastname, department.department_name, payroll.salary_amount, payroll.net_salary, payroll.bonuses, payroll.tax_deduction, payroll.salary_deduction, payroll.pf_employee, payroll.pt_amount, payroll.basic_salary, payroll.hra, payroll.statutory_bonus, payroll.salary_type, payroll.payment_date, payroll.month_year')
        ->join('user_info', 'user_info.user_id = payroll.user_id', 'left')
        ->join('department', 'department.id = user_info.department_id', 'left')
        ->where("(LOWER(user_info.status) NOT IN ('inactive', 'resigned') OR user_info.status IS NULL)")
        ->where("(user_info.last_working_day IS NULL OR user_info.last_working_day >= CURDATE())");

        if (!empty($departmentId) && $departmentId !== 'null' && $departmentId !== 'undefined') {
            $query->where('department.id', (int)$departmentId);
        }

        if (!empty($employeeId) && $employeeId !== 'null' && $employeeId !== 'undefined') {
            $query->where('user_info.user_id', (int)$employeeId);
        }

        if (!empty($startDate)) {
            $query->where('payroll.payment_date >=', $startDate);
        }

        if (!empty($endDate)) {
            $query->where('payroll.payment_date <=', $endDate);
        }

        if (!empty($year)) {
            $query->groupStart()
                  ->where('YEAR(payroll.payment_date)', (int)$year)
                  ->orLike('payroll.month_year', (string)$year, 'after')
                  ->groupEnd();
        }

        if (!empty($month)) {
            $mPadded = sprintf('%02d', (int)$month);
            $query->groupStart()
                  ->where('MONTH(payroll.payment_date)', (int)$month)
                  ->orLike('payroll.month_year', '-' . $mPadded, 'before')
                  ->groupEnd();
        }

        return $query->orderBy('payroll.payment_date', 'DESC')->get()->getResultArray();
    }
}
