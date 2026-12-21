<?php

namespace App\Models;

use CodeIgniter\Model;

class StoreMonthlyMetricModel extends Model
{
    protected $table         = 'store_monthly_metrics';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'branch_id',
        'department_id',
        'month',
        'year',
        'net_sales_amount',
        'gross_margin_pct',
        'google_reviews_count',
        'sop_verified',
        'remarks',
        'updated_by',
    ];
}
