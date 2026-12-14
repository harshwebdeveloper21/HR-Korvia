<?php

namespace App\Models;

use CodeIgniter\Model;

class B2bAttendanceModel extends Model
{
    protected $table         = 'b2b_attendance';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'employee_id',
        'branch_id',
        'date',
        'check_in_time',
        'check_in_lat',
        'check_in_lng',
        'check_in_address',
        'check_out_time',
        'check_out_lat',
        'check_out_lng',
        'check_out_address',
        'consent_given',
        'consent_at',
        'location_permission',
        'total_distance_km',
        'travel_minutes',
        'stop_minutes',
        'stop_count',
        'status',
        'created_at',
        'updated_at',
    ];

    /**
     * Find today's active checked-in record for a B2B employee.
     */
    public function getActiveAttendance(int $employeeId, ?string $date = null): ?array
    {
        B2bCompanyModel::ensureTablesExist();
        $date = $date ?: date('Y-m-d');
        $row = $this->where('employee_id', $employeeId)
            ->where('date', $date)
            ->where('status', 'checked_in')
            ->orderBy('id', 'DESC')
            ->first();
        return $row ?: null;
    }

    /**
     * Fetch date-wise attendance & route summaries for reports/export.
     */
    public function getDateWiseReport(?int $branchId = null, ?int $employeeId = null, ?string $fromDate = null, ?string $toDate = null): array
    {
        B2bCompanyModel::ensureTablesExist();

        $builder = $this->db->table('b2b_attendance a')
            ->select("a.*, e.employee_code, e.first_name, e.last_name, e.mobile, e.work_location,
                b.name AS branch_name, b.code AS branch_code,
                c.company_name,
                d.department_name, des.designation_name")
            ->join('b2b_employees e', 'e.id = a.employee_id AND e.deleted_at IS NULL', 'inner')
            ->join('branches b', 'b.id = COALESCE(a.branch_id, e.branch_id)', 'left')
            ->join('b2b_companies c', 'c.id = e.b2b_company_id AND c.deleted_at IS NULL', 'left')
            ->join('department d', 'd.id = e.department_id', 'left')
            ->join('designation des', 'des.id = e.designation_id', 'left');

        if ($branchId !== null && $branchId > 0) {
            $builder->where('COALESCE(a.branch_id, e.branch_id)', $branchId);
        }
        if ($employeeId !== null && $employeeId > 0) {
            $builder->where('a.employee_id', $employeeId);
        }
        if (!empty($fromDate)) {
            $builder->where('a.date >=', $fromDate);
        }
        if (!empty($toDate)) {
            $builder->where('a.date <=', $toDate);
        }

        return $builder->orderBy('a.date', 'DESC')
            ->orderBy('a.check_in_time', 'DESC')
            ->limit(250)
            ->get()
            ->getResultArray();
    }
}
