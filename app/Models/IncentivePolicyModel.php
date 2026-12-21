<?php

namespace App\Models;

use CodeIgniter\Model;

class IncentivePolicyModel extends Model
{
    protected $table         = 'incentive_policies';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'policy_code',
        'policy_name',
        'branch_id',
        'department_id',
        'role_key',
        'target_basis',
        'monthly_target_amount',
        'payout_mode',
        'max_cap_percent',
        'min_achievement_pct',
        'min_gross_margin_pct',
        'min_google_reviews',
        'exclude_gst',
        'notes',
        'is_active',
        'created_by',
        'updated_by',
    ];

    /**
     * Fetch all policies with branch & department names and slab counts.
     */
    public function getPoliciesWithRelations(array $filters = []): array
    {
        $builder = $this->db->table('incentive_policies p')
            ->select('p.*, b.name AS branch_name, d.department_name,
                (SELECT COUNT(*) FROM incentive_policy_slabs s WHERE s.policy_id = p.id) AS slab_count')
            ->join('branches b', 'b.id = p.branch_id', 'left')
            ->join('department d', 'd.id = p.department_id', 'left');

        if (!empty($filters['branch_id'])) {
            $builder->where('p.branch_id', (int) $filters['branch_id']);
        }
        if (!empty($filters['role_key'])) {
            $builder->where('p.role_key', (string) $filters['role_key']);
        }
        if (isset($filters['is_active']) && $filters['is_active'] !== '') {
            $builder->where('p.is_active', (int) $filters['is_active']);
        }

        return $builder->orderBy('p.is_active', 'DESC')
            ->orderBy('p.role_key', 'ASC')
            ->orderBy('p.policy_name', 'ASC')
            ->get()
            ->getResultArray();
    }
}
