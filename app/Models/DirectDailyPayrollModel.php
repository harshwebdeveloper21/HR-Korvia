<?php

namespace App\Models;

use CodeIgniter\Model;

class DirectDailyPayrollModel extends Model
{
    protected $table            = 'direct_daily_payrolls';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'person_name',
        'payment_date',
        'month_year',
        'daily_rate',
        'payable_days',
        'calculated_amount',
        'total_amount',
        'payment_status',
        'remarks',
        'branch_id',
        'created_by',
    ];
}
