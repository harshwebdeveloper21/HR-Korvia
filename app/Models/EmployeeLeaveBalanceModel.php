<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeLeaveBalanceModel extends Model
{
    protected $table         = 'employee_leave_balances';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'employee_id',
        'leave_type_id',
        'leave_group_id',
        'year',
        'allocated_days',
        'carry_forward_days',
        'used_days',
        'remaining_days',
    ];

    /**
     * Generate or update leave balances for an employee based on their assigned Leave Group.
     * Preserves already-used approved leave days from the `leaves` table.
     */
    public function syncForEmployeeGroup(int $employeeId, int $groupId, ?int $year = null): void
    {
        $year = $year ?: (int) date('Y');
        $currentMonth = (int) date('n');

        $items = $this->db->table('leave_group_items lgi')
            ->select('lgi.*, lt.leave_type')
            ->join('leave_type lt', 'lt.id = lgi.leave_type_id', 'left')
            ->where('lgi.leave_group_id', $groupId)
            ->get()
            ->getResultArray();

        $paidTotal = 0.0;
        $casualTotal = 0.0;

        foreach ($items as $item) {
            $ltId = (int) $item['leave_type_id'];
            $totalDays = (float) ($item['total_days'] ?? 0);
            $allocType = strtolower((string) ($item['allocation_type'] ?? 'yearly'));

            if ($allocType === 'monthly') {
                // Pro-rata monthly credit up to current month (or full year if past year)
                $monthsElapsed = ($year < (int) date('Y')) ? 12 : $currentMonth;
                $allocated = min($totalDays, round(($totalDays / 12) * $monthsElapsed, 2));
            } else {
                $allocated = $totalDays;
            }

            $usedRow = $this->db->table('leaves')
                ->select('COALESCE(SUM(CAST(no_of_day AS DECIMAL(10,2))), 0) AS used_days')
                ->where('user_id', $employeeId)
                ->where('leave_id', $ltId)
                ->where('LOWER(status)', 'approved')
                ->where('YEAR(start_date)', $year)
                ->get()
                ->getRowArray();
            $used = (float) ($usedRow['used_days'] ?? 0);

            $existing = $this->where([
                'employee_id'   => $employeeId,
                'leave_type_id' => $ltId,
                'year'          => $year,
            ])->first();

            $carryForward = (float) ($existing['carry_forward_days'] ?? 0);
            $remaining = max(0.0, round($allocated + $carryForward - $used, 2));

            $payload = [
                'employee_id'        => $employeeId,
                'leave_type_id'      => $ltId,
                'leave_group_id'     => $groupId,
                'year'               => $year,
                'allocated_days'     => $allocated,
                'carry_forward_days' => $carryForward,
                'used_days'          => $used,
                'remaining_days'     => $remaining,
            ];

            if ($existing) {
                $this->update((int) $existing['id'], $payload);
            } else {
                $this->insert($payload);
            }

            $ltName = strtolower(trim((string) ($item['leave_type'] ?? '')));
            if (str_contains($ltName, 'paid')) {
                $paidTotal += $remaining;
            } elseif (str_contains($ltName, 'casual') || str_contains($ltName, 'sick')) {
                $casualTotal += $remaining;
            }
        }

        // Keep legacy `employee_leaves` table in sync
        try {
            $legacyModel = new EmployeeLeaveModel();
            $legacyRow = $legacyModel->where('employee_id', $employeeId)->first();
            $legacyData = [
                'employee_id'  => $employeeId,
                'paid_leave'   => $paidTotal,
                'casual_leave' => $casualTotal,
            ];
            if (!empty($legacyRow['id'])) {
                $legacyData['id'] = $legacyRow['id'];
            }
            $legacyModel->save($legacyData);
        } catch (\Throwable $e) {
            log_message('warning', 'Legacy employee_leaves sync skipped: ' . $e->getMessage());
        }
    }

    /**
     * Get the employee's active leave groups' leave types with remaining balances.
     * Returns ['has_group' => bool, 'group' => ?array, 'groups' => array, 'items' => array].
     */
    public function getEmployeeGroupLeaveTypes(int $employeeId, ?int $year = null): array
    {
        $year = $year ?: (int) date('Y');
        $groupEmps = (new LeaveGroupEmployeeModel())->getActiveGroupsForEmployee($employeeId);

        $compOffModel = new EmployeeCompOffModel();
        $compSummary  = $compOffModel->getYearSummaryForEmployee($employeeId, $year);
        $hasCompOff   = ($compSummary['earned'] > 0 || $compSummary['remaining'] > 0);

        if (empty($groupEmps) && !$hasCompOff) {
            return [
                'has_group' => false,
                'group'     => null,
                'groups'    => [],
                'items'     => [],
            ];
        }

        $mergedByType = [];
        $currentMonth = (int) date('n');

        if (!empty($groupEmps)) {
            $groupIds = array_values(array_unique(array_map(fn($g) => (int) $g['leave_group_id'], $groupEmps)));
            $items = $this->db->table('leave_group_items lgi')
                ->select('lgi.*, lt.leave_type')
                ->join('leave_type lt', 'lt.id = lgi.leave_type_id', 'inner')
                ->whereIn('lgi.leave_group_id', $groupIds)
                ->orderBy('lt.leave_type', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($items as $item) {
                $ltId = (int) $item['leave_type_id'];
                $totalDays = (float) ($item['total_days'] ?? 0);
                $allocType = strtolower((string) ($item['allocation_type'] ?? 'yearly'));
                $allocatedForItem = ($allocType === 'monthly')
                    ? min($totalDays, round(($totalDays / 12) * $currentMonth, 2))
                    : $totalDays;

                if (!isset($mergedByType[$ltId])) {
                    $mergedByType[$ltId] = [
                        'leave_type_id'          => $ltId,
                        'id'                     => $ltId,
                        'leave_type'             => $item['leave_type'],
                        'short_name'             => '',
                        'total_days'             => $totalDays,
                        'allocated_days'         => $allocatedForItem,
                        'allocation_type'        => $item['allocation_type'],
                        'carry_forward'          => (int) $item['carry_forward'],
                        'max_carry_forward_days' => (float) $item['max_carry_forward_days'],
                    ];
                } else {
                    $mergedByType[$ltId]['total_days'] += $totalDays;
                    $mergedByType[$ltId]['allocated_days'] += $allocatedForItem;
                }
            }
        }

        $result = [];
        $includedCompOffLt = false;
        $compLtId = $hasCompOff ? $compOffModel->ensureCompOffLeaveTypeId() : 0;

        foreach ($mergedByType as $ltId => $entry) {
            $balRow = $this->where([
                'employee_id'   => $employeeId,
                'leave_type_id' => $ltId,
                'year'          => $year,
            ])->first();

            $allocated = $balRow ? max((float) $balRow['allocated_days'], (float) $entry['allocated_days']) : (float) $entry['allocated_days'];
            $carryFwd  = $balRow ? (float) $balRow['carry_forward_days'] : 0.0;

            $usedRow = $this->db->table('leaves')
                ->select('COALESCE(SUM(CAST(no_of_day AS DECIMAL(10,2))), 0) AS used_days')
                ->where('user_id', $employeeId)
                ->where('leave_id', $ltId)
                ->where('LOWER(status)', 'approved')
                ->where('YEAR(start_date)', $year)
                ->get()
                ->getRowArray();
            $used = (float) ($usedRow['used_days'] ?? 0);

            if ($hasCompOff && $ltId === $compLtId) {
                $includedCompOffLt = true;
                $allocated += $compSummary['earned'];
                $used = max($used, $compSummary['used']);
            }
            $remaining = max(0.0, round($allocated + $carryFwd - $used, 2));

            $result[] = [
                'leave_type_id'          => $ltId,
                'id'                     => $ltId,
                'leave_type'             => $entry['leave_type'],
                'short_name'             => $entry['short_name'],
                'total_days'             => (float) $entry['total_days'],
                'allocated_days'         => $allocated,
                'carry_forward_days'     => $carryFwd,
                'used_days'              => $used,
                'remaining_days'         => $remaining,
                'allocation_type'        => $entry['allocation_type'],
                'carry_forward'          => $entry['carry_forward'],
                'max_carry_forward_days' => $entry['max_carry_forward_days'],
                'allow_half_day'         => 1,
                'attachment_required'    => 0,
                'apply_on_holiday'       => 0,
                'allow_negative_balance' => false,
            ];
        }

        if ($hasCompOff && !$includedCompOffLt && $compLtId > 0) {
            $ltRow = $this->db->table('leave_type')->select('leave_type')->where('id', $compLtId)->get()->getRowArray();
            $result[] = [
                'leave_type_id'          => $compLtId,
                'id'                     => $compLtId,
                'leave_type'             => $ltRow['leave_type'] ?? 'Comp-Off Leave',
                'short_name'             => 'CO',
                'total_days'             => $compSummary['earned'],
                'allocated_days'         => $compSummary['earned'],
                'carry_forward_days'     => 0.0,
                'used_days'              => $compSummary['used'],
                'remaining_days'         => $compSummary['remaining'],
                'allocation_type'        => 'monthly',
                'carry_forward'          => 0,
                'max_carry_forward_days' => 0.0,
                'allow_half_day'         => 1,
                'attachment_required'    => 0,
                'apply_on_holiday'       => 0,
                'allow_negative_balance' => false,
            ];
        }

        $groupsList = array_map(fn($g) => [
            'id'             => (int) $g['leave_group_id'],
            'name'           => $g['group_name'],
            'effective_from' => $g['effective_from'],
        ], $groupEmps);

        return [
            'has_group' => !empty($result),
            'group'     => $groupsList[0] ?? ['id' => 0, 'name' => 'Comp-Off Policy', 'effective_from' => date('Y-m-d')],
            'groups'    => $groupsList,
            'items'     => $result,
        ];
    }
}
