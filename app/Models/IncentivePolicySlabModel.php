<?php

namespace App\Models;

use CodeIgniter\Model;

class IncentivePolicySlabModel extends Model
{
    protected $table         = 'incentive_policy_slabs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'policy_id',
        'slab_label',
        'min_achievement_pct',
        'max_achievement_pct',
        'payout_type',
        'payout_value',
        'sort_order',
    ];

    public function getByPolicy(int $policyId): array
    {
        return $this->where('policy_id', $policyId)
            ->orderBy('min_achievement_pct', 'ASC')
            ->orderBy('sort_order', 'ASC')
            ->findAll();
    }
}
