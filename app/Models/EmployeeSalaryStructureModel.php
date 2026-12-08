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
}
