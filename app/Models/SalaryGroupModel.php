<?php

namespace App\Models;

use CodeIgniter\Model;

class SalaryGroupModel extends Model
{
    protected $table            = 'salary_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'group_code',
        'group_name',
        'pf_enabled',
        'esic_enabled',
        'pt_enabled',
        'pt_amount',
        'description',
        'is_active',
    ];

    public function getActiveGroups(): array
    {
        return $this->where('is_active', 1)->orderBy('id', 'ASC')->findAll();
    }
}
