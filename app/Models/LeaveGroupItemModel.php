<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveGroupItemModel extends Model
{
    protected $table         = 'leave_group_items';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'leave_group_id',
        'leave_type_id',
        'total_days',
        'carry_forward',
        'max_carry_forward_days',
        'allocation_type',
    ];

    public function getItemsWithType(int $groupId): array
    {
        return $this->db->table('leave_group_items lgi')
            ->select('lgi.*, lt.leave_type')
            ->join('leave_type lt', 'lt.id = lgi.leave_type_id', 'left')
            ->where('lgi.leave_group_id', $groupId)
            ->orderBy('lt.leave_type', 'ASC')
            ->get()
            ->getResultArray();
    }
}
