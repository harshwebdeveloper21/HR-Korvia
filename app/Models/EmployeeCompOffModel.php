<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeCompOffModel extends Model
{
    protected $table            = 'employee_comp_offs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'employee_id',
        'month_year',
        'earned_days',
        'used_days',
        'remaining_days',
        'remarks',
        'created_by',
    ];

    public function getForEmployeeMonth(int $employeeId, string $monthYear): ?array
    {
        return $this->where('employee_id', $employeeId)
            ->where('month_year', $monthYear)
            ->first();
    }
}
