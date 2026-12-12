<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeCompOffModel extends Model
{
    protected $table            = 'employee_comp_offs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;

    protected $allowedFields = [
        'employee_id',
        'month_year',
        'earned_days',
        'used_days',
        'remaining_days',
        'remarks',
        'created_by',
    ];

    public function getForEmployeeMonth(int $employeeId, string $monthYear): ?array
    {
        return $this->where('employee_id', $employeeId)
            ->where('month_year', $monthYear)
            ->first();
    }

    /**
     * Find or create the "Comp-Off Leave" row in `leave_type`.
     */
    public function ensureCompOffLeaveTypeId(?int $createdBy = null): int
    {
        $db = \Config\Database::connect();
        $row = $db->table('leave_type')
            ->groupStart()
                ->like('LOWER(leave_type)', 'comp-off')
                ->orLike('LOWER(leave_type)', 'comp off')
                ->orLike('LOWER(leave_type)', 'compoff')
                ->orLike('LOWER(leave_type)', 'compensatory')
            ->groupEnd()
            ->orderBy('id', 'ASC')
            ->get()
            ->getRowArray();

        if ($row) {
            return (int) $row['id'];
        }

        $db->table('leave_type')->insert([
            'leave_type'       => 'Comp-Off Leave',
            'number_of_leaves' => 0,
            'created_by'       => $createdBy ?: 1,
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return (int) $db->insertID();
    }

    /**
     * Get aggregated Comp-Off earned/used/remaining for an employee in a given year.
     */
    public function getYearSummaryForEmployee(int $employeeId, int $year): array
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('employee_comp_offs')) {
            return ['earned' => 0.0, 'used' => 0.0, 'remaining' => 0.0];
        }

        $row = $db->table('employee_comp_offs')
            ->select('COALESCE(SUM(earned_days), 0) AS earned, COALESCE(SUM(used_days), 0) AS used, COALESCE(SUM(remaining_days), 0) AS remaining')
            ->where('employee_id', $employeeId)
            ->like('month_year', $year . '-', 'after')
            ->get()
            ->getRowArray();

        $earned = (float) ($row['earned'] ?? 0);
        $used   = (float) ($row['used'] ?? 0);
        $rem    = max(0.0, round($earned - $used, 2));

        return [
            'earned'    => round($earned, 2),
            'used'      => round($used, 2),
            'remaining' => $rem,
        ];
    }

    /**
     * Sync an employee's Comp-Off balance for a year into `employee_leave_balances`.
     */
    public function syncCompOffToLeaveBalance(int $employeeId, int $year, ?int $createdBy = null): void
    {
        try {
            LeaveGroupModel::ensureTablesExist();
            $ltId = $this->ensureCompOffLeaveTypeId($createdBy);
            $summary = $this->getYearSummaryForEmployee($employeeId, $year);

            $balModel = new EmployeeLeaveBalanceModel();
            $existing = $balModel->where([
                'employee_id'   => $employeeId,
                'leave_type_id' => $ltId,
                'year'          => $year,
            ])->first();

            $payload = [
                'employee_id'        => $employeeId,
                'leave_type_id'      => $ltId,
                'leave_group_id'     => $existing['leave_group_id'] ?? null,
                'year'               => $year,
                'allocated_days'     => $summary['earned'],
                'carry_forward_days' => (float) ($existing['carry_forward_days'] ?? 0),
                'used_days'          => $summary['used'],
                'remaining_days'     => $summary['remaining'],
            ];

            if ($existing) {
                $balModel->update((int) $existing['id'], $payload);
            } else {
                $balModel->insert($payload);
            }
        } catch (\Throwable $e) {
            log_message('warning', 'syncCompOffToLeaveBalance skipped: ' . $e->getMessage());
        }
    }

    /**
     * Adjust Comp-Off used_days/remaining_days when a Comp-Off Leave is approved or unapproved.
     */
    public function adjustUsedDays(int $employeeId, string $monthYear, float $deltaDays): void
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('employee_comp_offs') || $deltaDays == 0.0) {
            return;
        }

        $year = (int) substr($monthYear, 0, 4);
        $rows = $this->where('employee_id', $employeeId)
            ->like('month_year', $year . '-', 'after')
            ->orderBy("CASE WHEN month_year = '{$monthYear}' THEN 0 ELSE 1 END", 'ASC', false)
            ->orderBy('month_year', 'DESC')
            ->findAll();

        if (empty($rows)) {
            return;
        }

        $remainingDelta = $deltaDays;
        foreach ($rows as $row) {
            $earned = (float) ($row['earned_days'] ?? 0);
            $used   = (float) ($row['used_days'] ?? 0);

            if ($remainingDelta > 0) {
                $avail = max(0.0, $earned - $used);
                $take = min($avail, $remainingDelta);
                if ($take > 0) {
                    $newUsed = round($used + $take, 2);
                    $this->update((int) $row['id'], [
                        'used_days'      => $newUsed,
                        'remaining_days' => round(max(0.0, $earned - $newUsed), 2),
                    ]);
                    $remainingDelta = round($remainingDelta - $take, 2);
                }
            } else {
                $giveBack = min($used, abs($remainingDelta));
                if ($giveBack > 0) {
                    $newUsed = round(max(0.0, $used - $giveBack), 2);
                    $this->update((int) $row['id'], [
                        'used_days'      => $newUsed,
                        'remaining_days' => round(max(0.0, $earned - $newUsed), 2),
                    ]);
                    $remainingDelta = round($remainingDelta + $giveBack, 2);
                }
            }

            if (abs($remainingDelta) < 0.01) {
                break;
            }
        }

        $this->syncCompOffToLeaveBalance($employeeId, $year);
    }
}
