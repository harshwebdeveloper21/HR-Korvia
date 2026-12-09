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
        'status',
    ];

    public function getActiveGroups(): array
    {
        $builder = $this->where('is_active', 1);
        if ($this->db->fieldExists('status', $this->table)) {
            $builder->groupStart()
                ->where('status', 'active')
                ->orWhere('status IS NULL', null, false)
            ->groupEnd();
        }
        return $builder->orderBy('id', 'ASC')->findAll();
    }
}
