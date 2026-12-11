<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeShiftModel extends Model
{
    protected $table            = 'employee_shifts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'employee_id',
        'shift_id',
        'effective_from',
        'effective_to',
        'assigned_by',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Get the employee's active / effective shift with formatted timings and lunch duration.
     * When $onDate is supplied, prefers the assignment covering that date; otherwise returns current (effective_to IS NULL).
     */
    public function getCurrentShiftForEmployee(int $employeeId, ?string $onDate = null): ?array
    {
        ShiftModel::ensureTablesExist();
        if ($employeeId <= 0) {
            return null;
        }

        $targetDate = ($onDate !== null && preg_match('/^\d{4}-\d{2}-\d{2}$/', $onDate))
            ? $onDate
            : (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d');

        $builder = $this->db->table('employee_shifts es')
            ->select('es.id AS assignment_id, es.employee_id, es.shift_id, es.effective_from, es.effective_to, es.assigned_by,
                s.branch_id, s.shift_name, s.start_time, s.end_time, s.lunch_start_time, s.lunch_end_time,
                s.grace_minutes, s.working_days, s.is_night_shift, s.status AS shift_status,
                b.name AS branch_name')
            ->join('shifts s', 's.id = es.shift_id AND s.deleted_at IS NULL', 'inner')
            ->join('branches b', 'b.id = s.branch_id', 'left')
            ->where('es.employee_id', $employeeId)
            ->where('es.effective_from <=', $targetDate)
            ->groupStart()
                ->where('es.effective_to IS NULL')
                ->orWhere('es.effective_to >=', $targetDate)
            ->groupEnd();

        // Prefer active temporary overrides (effective_to IS NOT NULL) during their window over open-ended assignments
        $row = $builder
            ->orderBy('CASE WHEN es.effective_to IS NOT NULL THEN 0 ELSE 1 END', 'ASC', false)
            ->orderBy('es.effective_from', 'DESC')
            ->orderBy('es.id', 'DESC')
            ->limit(1)
            ->get()
            ->getRowArray();

        if (!$row && $onDate === null) {
            $row = $this->db->table('employee_shifts es')
                ->select('es.id AS assignment_id, es.employee_id, es.shift_id, es.effective_from, es.effective_to, es.assigned_by,
                    s.branch_id, s.shift_name, s.start_time, s.end_time, s.lunch_start_time, s.lunch_end_time,
                    s.grace_minutes, s.working_days, s.is_night_shift, s.status AS shift_status,
                    b.name AS branch_name')
                ->join('shifts s', 's.id = es.shift_id AND s.deleted_at IS NULL', 'inner')
                ->join('branches b', 'b.id = s.branch_id', 'left')
                ->where('es.employee_id', $employeeId)
                ->where('es.effective_to IS NULL')
                ->orderBy('es.effective_from', 'DESC')
                ->orderBy('es.id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();
        }

        if (!$row) {
            return null;
        }

        return $this->formatShiftPayload($row);
    }

    /**
     * Get all shift assignments (current + historical) for an employee.
     */
    public function getShiftHistoryForEmployee(int $employeeId): array
    {
        ShiftModel::ensureTablesExist();
        if ($employeeId <= 0) {
            return [];
        }

        $rows = $this->db->table('employee_shifts es')
            ->select("es.*, s.shift_name, s.start_time, s.end_time, s.lunch_start_time, s.lunch_end_time,
                s.grace_minutes, s.working_days, s.is_night_shift, s.status AS shift_status,
                b.name AS branch_name,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(aui.firstname, ''), ' ', COALESCE(aui.lastname, ''))), ''), au.username, 'System') AS assigned_by_name", false)
            ->join('shifts s', 's.id = es.shift_id', 'left')
            ->join('branches b', 'b.id = s.branch_id', 'left')
            ->join('users au', 'au.id = es.assigned_by', 'left')
            ->join('user_info aui', 'aui.user_id = au.id', 'left')
            ->where('es.employee_id', $employeeId)
            ->orderBy('CASE WHEN es.effective_to IS NULL THEN 0 ELSE 1 END', 'ASC', false)
            ->orderBy('es.effective_from', 'DESC')
            ->orderBy('es.id', 'DESC')
            ->get()
            ->getResultArray();

        return array_map([$this, 'formatShiftPayload'], $rows);
    }

    /**
     * Bulk assign a shift to employees while preserving history and enforcing one active shift per employee.
     */
    public function assignShiftToEmployees(
        array $employeeIds,
        int $shiftId,
        string $effectiveFrom,
        ?int $assignedBy = null,
        ?int $restrictedBranchId = null,
        bool $allowCrossBranch = false
    ): array {
        ShiftModel::ensureTablesExist();

        $shift = $this->db->table('shifts')
            ->where('id', $shiftId)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRowArray();

        if (!$shift) {
            return ['status' => false, 'code' => 404, 'message' => 'Selected shift was not found.'];
        }
        if (strtolower((string) ($shift['status'] ?? '')) !== 'active') {
            return ['status' => false, 'code' => 422, 'message' => 'Cannot assign an inactive shift. Please activate it first.'];
        }
        if ($restrictedBranchId !== null && $restrictedBranchId > 0 && (int) $shift['branch_id'] !== $restrictedBranchId) {
            return ['status' => false, 'code' => 403, 'message' => 'You can only assign shifts belonging to your branch.'];
        }

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom)) {
            return ['status' => false, 'code' => 422, 'message' => 'Invalid effective from date.'];
        }

        $cleanIds = array_values(array_unique(array_filter(array_map('intval', $employeeIds), fn($id) => $id > 0)));
        if (empty($cleanIds)) {
            return ['status' => false, 'code' => 422, 'message' => 'Please select at least one employee.'];
        }

        $empRows = $this->db->table('users u')
            ->select('u.id, u.branch_id, ui.status AS emp_status')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->whereIn('u.id', $cleanIds)
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->get()
            ->getResultArray();

        if (empty($empRows)) {
            return ['status' => false, 'code' => 422, 'message' => 'No valid active employees found in selection.'];
        }

        $shiftBranchId = (int) $shift['branch_id'];
        $validEmpIds   = [];
        foreach ($empRows as $emp) {
            if (!$allowCrossBranch && (int) ($emp['branch_id'] ?? 0) !== $shiftBranchId) {
                return ['status' => false, 'code' => 422, 'message' => 'All selected employees must belong to the same branch as the selected shift.'];
            }
            $validEmpIds[] = (int) $emp['id'];
        }

        $prevEndDate = date('Y-m-d', strtotime($effectiveFrom . ' -1 day'));
        $now         = date('Y-m-d H:i:s');

        $this->db->transStart();
        $assignedCount = 0;

        foreach ($validEmpIds as $empId) {
            // Close any current active shift(s) so employee has strictly ONE active shift at a time
            $this->db->table('employee_shifts')
                ->where('employee_id', $empId)
                ->where('effective_to IS NULL')
                ->update([
                    'effective_to' => $prevEndDate,
                    'updated_at'   => $now,
                ]);

            $this->db->table('employee_shifts')->insert([
                'employee_id'    => $empId,
                'shift_id'       => $shiftId,
                'effective_from' => $effectiveFrom,
                'effective_to'   => null,
                'assigned_by'    => $assignedBy,
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
            $assignedCount++;
        }

        $this->db->transComplete();
        if ($this->db->transStatus() === false) {
            return ['status' => false, 'code' => 500, 'message' => 'Database error occurred while assigning shifts.'];
        }

        return [
            'status'         => true,
            'code'           => 200,
            'assigned_count' => $assignedCount,
            'shift'          => $shift,
            'message'        => "{$assignedCount} employee(s) assigned to {$shift['shift_name']} successfully.",
        ];
    }

    /**
     * Assign a temporary date-bounded shift override without removing the employee's baseline permanent shift.
     */
    public function assignTemporaryShiftForEmployee(
        int $employeeId,
        int $shiftId,
        string $effectiveFrom,
        string $effectiveTo,
        ?int $assignedBy = null,
        ?int $restrictedBranchId = null,
        bool $allowCrossBranch = false
    ): array {
        ShiftModel::ensureTablesExist();

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveTo) || $effectiveTo < $effectiveFrom) {
            return ['status' => false, 'code' => 422, 'message' => 'Effective To date must be on or after Effective From date.'];
        }

        $shift = $this->db->table('shifts')
            ->where('id', $shiftId)
            ->where('deleted_at IS NULL')
            ->get()
            ->getRowArray();

        if (!$shift) {
            return ['status' => false, 'code' => 404, 'message' => 'Selected shift was not found.'];
        }
        if (strtolower((string) ($shift['status'] ?? '')) !== 'active') {
            return ['status' => false, 'code' => 422, 'message' => 'Cannot assign an inactive shift.'];
        }
        if ($restrictedBranchId !== null && $restrictedBranchId > 0 && (int) $shift['branch_id'] !== $restrictedBranchId) {
            return ['status' => false, 'code' => 403, 'message' => 'You can only assign shifts belonging to your branch.'];
        }

        $emp = $this->db->table('users u')
            ->select('u.id, u.branch_id, ui.status AS emp_status')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.id', $employeeId)
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->get()
            ->getRowArray();

        if (!$emp) {
            return ['status' => false, 'code' => 404, 'message' => 'Employee not found.'];
        }
        if (!$allowCrossBranch && (int) ($emp['branch_id'] ?? 0) !== (int) $shift['branch_id']) {
            return ['status' => false, 'code' => 422, 'message' => 'Selected shift must belong to the employee\'s branch.'];
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        // Remove any prior temporary override overlapping the requested window
        $this->db->table('employee_shifts')
            ->where('employee_id', $employeeId)
            ->where('effective_to IS NOT NULL')
            ->where('effective_from <=', $effectiveTo)
            ->where('effective_to >=', $effectiveFrom)
            ->delete();

        $this->db->table('employee_shifts')->insert([
            'employee_id'    => $employeeId,
            'shift_id'       => $shiftId,
            'effective_from' => $effectiveFrom,
            'effective_to'   => $effectiveTo,
            'assigned_by'    => $assignedBy,
            'created_at'     => $now,
            'updated_at'     => $now,
        ]);

        $this->db->transComplete();
        if ($this->db->transStatus() === false) {
            return ['status' => false, 'code' => 500, 'message' => 'Database error while saving temporary shift assignment.'];
        }

        return [
            'status'  => true,
            'code'    => 200,
            'shift'   => $shift,
            'message' => "Temporary shift {$shift['shift_name']} applied from {$effectiveFrom} to {$effectiveTo}.",
        ];
    }

    /**
     * Revert an applied employee_shifts entry when an Approved shift change is edited or deleted.
     */
    public function revertShiftChangeAssignment(
        int $employeeId,
        int $shiftId,
        string $changeType,
        string $effectiveFrom,
        ?string $effectiveTo = null
    ): void {
        if ($employeeId <= 0 || $shiftId <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom)) {
            return;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->transStart();

        if ($changeType === 'temporary' && !empty($effectiveTo)) {
            $row = $this->db->table('employee_shifts')
                ->where('employee_id', $employeeId)
                ->where('shift_id', $shiftId)
                ->where('effective_from', $effectiveFrom)
                ->where('effective_to', $effectiveTo)
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($row) {
                $this->db->table('employee_shifts')->where('id', (int) $row['id'])->delete();
            }
        } else {
            $row = $this->db->table('employee_shifts')
                ->where('employee_id', $employeeId)
                ->where('shift_id', $shiftId)
                ->where('effective_from', $effectiveFrom)
                ->where('effective_to IS NULL')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()
                ->getRowArray();

            if ($row) {
                $this->db->table('employee_shifts')->where('id', (int) $row['id'])->delete();

                $prevEndDate = date('Y-m-d', strtotime($effectiveFrom . ' -1 day'));
                $prevRow = $this->db->table('employee_shifts')
                    ->where('employee_id', $employeeId)
                    ->where('effective_to', $prevEndDate)
                    ->where('id <', (int) $row['id'])
                    ->orderBy('id', 'DESC')
                    ->limit(1)
                    ->get()
                    ->getRowArray();

                if ($prevRow) {
                    $this->db->table('employee_shifts')
                        ->where('id', (int) $prevRow['id'])
                        ->update([
                            'effective_to' => null,
                            'updated_at'   => $now,
                        ]);
                }
            }
        }

        $this->db->transComplete();
    }

    private function formatShiftPayload(array $row): array
    {
        $metrics = ShiftModel::calculateShiftMetrics(
            $row['start_time'] ?? null,
            $row['end_time'] ?? null,
            $row['lunch_start_time'] ?? null,
            $row['lunch_end_time'] ?? null
        );

        $hasLunch = !empty($row['lunch_start_time']) && !empty($row['lunch_end_time']);
        $lunchSeconds = $metrics['lunch_minutes'] * 60;
        $lunchDurationTime = sprintf(
            '%02d:%02d:00',
            intdiv($metrics['lunch_minutes'], 60),
            $metrics['lunch_minutes'] % 60
        );

        return array_merge($row, [
            'shift_id'             => (int) ($row['shift_id'] ?? 0),
            'employee_id'          => (int) ($row['employee_id'] ?? 0),
            'grace_minutes'        => (int) ($row['grace_minutes'] ?? 0),
            'is_night_shift'       => (int) ($row['is_night_shift'] ?? ($metrics['is_night_shift'] ? 1 : 0)),
            'working_days_array'   => ShiftModel::decodeWorkingDays($row['working_days'] ?? []),
            'shift_time_formatted' => ShiftModel::formatTime12($row['start_time'] ?? null) . ' - ' . ShiftModel::formatTime12($row['end_time'] ?? null),
            'lunch_time_formatted' => $hasLunch ? (ShiftModel::formatTime12($row['lunch_start_time']) . ' - ' . ShiftModel::formatTime12($row['lunch_end_time'])) : 'No Lunch',
            'lunch_minutes'        => $metrics['lunch_minutes'],
            'lunch_seconds'        => $lunchSeconds,
            'lunch_duration_time'  => $hasLunch ? $lunchDurationTime : '00:00:00',
            'net_minutes'          => $metrics['net_minutes'],
            'total_hours_label'    => $metrics['total_formatted'],
            'lunch_duration_label' => $hasLunch ? $metrics['lunch_formatted'] : '-',
            'net_hours_label'      => $metrics['net_formatted'],
            'is_current'           => empty($row['effective_to']),
        ]);
    }
}
