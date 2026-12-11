<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveGroupEmployeeModel extends Model
{
    protected $table         = 'leave_group_employees';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'leave_group_id',
        'employee_id',
        'branch_id',
        'department_id',
        'effective_from',
        'assigned_by',
    ];

    public function getActiveGroupForEmployee(int $employeeId): ?array
    {
        $rows = $this->getActiveGroupsForEmployee($employeeId);
        return $rows[0] ?? null;
    }

    public function getActiveGroupsForEmployee(int $employeeId): array
    {
        return $this->db->table('leave_group_employees lge')
            ->select('lge.*, lg.name AS group_name, lg.status AS group_status')
            ->join('leave_groups lg', 'lg.id = lge.leave_group_id', 'inner')
            ->where('lge.employee_id', $employeeId)
            ->where('lg.status', 'active')
            ->orderBy('lge.id', 'ASC')
            ->get()
            ->getResultArray();
    }
}
