<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class MonthlyLeaveAbsenceController extends ResourceController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
        $this->ensureLeavesExtraColumns();
    }

    private function ensureLeavesExtraColumns(): void
    {
        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('leaves')) {
                return;
            }
            $missing = [];
            if (!$db->fieldExists('remarks', 'leaves')) {
                $missing['remarks'] = ['type' => 'TEXT', 'null' => true];
            }
            if (!$db->fieldExists('rejection_reason', 'leaves')) {
                $missing['rejection_reason'] = ['type' => 'TEXT', 'null' => true];
            }
            if (!empty($missing)) {
                \Config\Database::forge()->addColumn('leaves', $missing);
            }
        } catch (\Throwable $e) {
            log_message('warning', 'MonthlyLeaveAbsence ensureLeavesExtraColumns: ' . $e->getMessage());
        }
    }

    private function getAuthContext(): ?array
    {
        $user = $this->authService->check();
        if (!$user) {
            return null;
        }
        $role = strtolower((string) ($user->role ?? 'employee'));
        if (!in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true)) {
            return ['forbidden' => true];
        }
        return [
            'user'   => $user,
            'role'   => $role,
            'userId' => (int) ($user->sub ?? 0),
        ];
    }

    /**
     * GET /monthly-leave-absence
     */
    public function index()
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return redirect()->to('/login');
        }
        if (!empty($ctx['forbidden'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $db = \Config\Database::connect();
        $role = $ctx['role'];
        $branchId = $this->resolveBranchScope($db, $role, $ctx['userId']);
        $deptId   = $this->resolveDeptScope($db, $role, $ctx['userId']);

        $deptQuery = $db->table('department')->select('id, department_name, branch_id');
        if ($branchId > 0) {
            $deptQuery->groupStart()->where('branch_id', $branchId)->orWhere('branch_id IS NULL')->groupEnd();
        }
        if ($deptId > 0) {
            $deptQuery->where('id', $deptId);
        }
        $departments = $deptQuery->orderBy('department_name', 'ASC')->get()->getResultArray();

        $empQuery = $db->table('users u')
            ->select('u.id, COALESCE(ui.firstname, u.username) AS firstname, ui.lastname, ui.employee_id AS emp_code')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->orderBy('firstname', 'ASC');
        if ($branchId > 0) {
            $empQuery->where('u.branch_id', $branchId);
        }
        if ($deptId > 0) {
            $empQuery->where("COALESCE(u.department_id, ui.department_id) = {$deptId}", null, false);
        }
        $employees = $empQuery->get()->getResultArray();

        $leaveTypes = $db->table('leave_type')
            ->select('id, leave_type, number_of_leaves')
            ->orderBy('leave_type', 'ASC')
            ->get()
            ->getResultArray();

        return view('leaves/monthly_leave_absence', [
            'departments'  => $departments,
            'employees'    => $employees,
            'leaveTypes'   => $leaveTypes,
            'defaultMonth' => date('Y-m'),
            'role'         => $role,
        ]);
    }

    private function resolveBranchScope($db, string $role, int $userId): int
    {
        if ($role === 'branch_admin') {
            return (int) ($this->authService->getBranchId() ?? 0);
        }
        if (in_array($role, ['admin', 'hr'], true)) {
            return (int) (session()->get('admin_active_branch') ?? 0);
        }
        $row = $db->table('users')->select('branch_id')->where('id', $userId)->get()->getRowArray();
        return (int) ($row['branch_id'] ?? 0);
    }

    private function resolveDeptScope($db, string $role, int $userId): int
    {
        if ($role !== 'department_manager') {
            return 0;
        }
        $row = $db->table('users u')
            ->select('COALESCE(u.department_id, ui.department_id) AS dept_id')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.id', $userId)
            ->get()
            ->getRowArray();
        return (int) ($row['dept_id'] ?? 0);
    }

    /**
     * Determine holiday dates (YYYY-MM-DD => title) for a given date range.
     */
    private function getHolidayMap($db, string $startDate, string $endDate): array
    {
        $map = [];
        try {
            $rows = $db->table('holiday_calendar')
                ->where('holiday_date >=', $startDate)
                ->where('holiday_date <=', $endDate)
                ->get()
                ->getResultArray();
            foreach ($rows as $r) {
                $d = substr((string) ($r['holiday_date'] ?? ''), 0, 10);
                if ($d !== '') {
                    $map[$d] = trim((string) ($r['holiday_name'] ?? $r['title'] ?? 'Holiday'));
                }
            }
        } catch (\Throwable $e) {
        }
        return $map;
    }

    /**
     * Check if a date is a weekend (Sunday, or Saturday when configured) or a holiday.
     */
    private function isNonWorkingDay(string $isoDate, array $holidayMap, bool $saturdayOff = false): bool
    {
        if (isset($holidayMap[$isoDate])) {
            return true;
        }
        $dow = (int) date('N', strtotime($isoDate)); // 6=Sat, 7=Sun
        if ($dow === 7) {
            return true;
        }
        if ($saturdayOff && $dow === 6) {
            return true;
        }
        return false;
    }

    /**
     * Count working days between two dates (inclusive) excluding weekends & holidays.
     */
    private function countWorkingLeaveDays(string $fromDate, string $toDate, array $holidayMap, bool $saturdayOff = false): float
    {
        if ($toDate < $fromDate) {
            return 0.0;
        }
        $count = 0;
        $cur = strtotime($fromDate);
        $end = strtotime($toDate);
        while ($cur <= $end) {
            $iso = date('Y-m-d', $cur);
            if (!$this->isNonWorkingDay($iso, $holidayMap, $saturdayOff)) {
                $count++;
            }
            $cur = strtotime('+1 day', $cur);
        }
        return (float) $count;
    }

    /**
     * Split a multi-month date range into monthly segments.
     */
    private function splitDateRangeByMonth(string $fromDate, string $toDate): array
    {
        $segments = [];
        $curStart = $fromDate;
        while ($curStart <= $toDate) {
            $monthEnd = date('Y-m-t', strtotime($curStart));
            $segEnd   = ($toDate < $monthEnd) ? $toDate : $monthEnd;
            $segments[] = [
                'start' => $curStart,
                'end'   => $segEnd,
            ];
            $curStart = date('Y-m-d', strtotime($segEnd . ' +1 day'));
        }
        return $segments;
    }

    /**
     * Build report rows & summary for GET /data and Excel export.
     */
    private function buildMonthlyReport(array $ctx): array
    {
        $db = \Config\Database::connect();
        $month = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }
        $departmentId = (int) ($this->request->getGet('department_id') ?? 0);
        $search       = strtolower(trim((string) ($this->request->getGet('search') ?? '')));
        $statusFilter = strtolower(trim((string) ($this->request->getGet('status') ?? 'all')));
        if (!in_array($statusFilter, ['all', 'pending', 'approved', 'rejected'], true)) {
            $statusFilter = 'all';
        }

        $branchId = $this->resolveBranchScope($db, $ctx['role'], $ctx['userId']);
        $forcedDept = $this->resolveDeptScope($db, $ctx['role'], $ctx['userId']);
        if ($forcedDept > 0) {
            $departmentId = $forcedDept;
        }

        [$yearNum, $monNum] = array_map('intval', explode('-', $month));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monNum, $yearNum);
        $monthStart  = sprintf('%04d-%02d-01', $yearNum, $monNum);
        $monthEnd    = sprintf('%04d-%02d-%02d', $yearNum, $monNum, $daysInMonth);
        $today       = date('Y-m-d');
        $elapsedEnd  = ($month === date('Y-m')) ? min($today, $monthEnd) : (($month < date('Y-m')) ? $monthEnd : '');

        $holidayMap = $this->getHolidayMap($db, $monthStart, $monthEnd);

        // Count elapsed working days in the month for Absent calculation
        $elapsedWorkingDays = 0;
        if ($elapsedEnd !== '') {
            $elapsedWorkingDays = (int) $this->countWorkingLeaveDays($monthStart, $elapsedEnd, $holidayMap, false);
        }

        // Fetch employees
        $empBuilder = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) AS dept_id,
                      COALESCE(ui.firstname, u.username) AS firstname, ui.lastname, ui.employee_id AS emp_code,
                      d.department_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)");

        if ($branchId > 0) {
            $empBuilder->where('u.branch_id', $branchId);
        }
        if ($departmentId > 0) {
            $empBuilder->where("COALESCE(u.department_id, ui.department_id) = {$departmentId}", null, false);
        }
        $employees = $empBuilder->orderBy('ui.firstname', 'ASC')->get()->getResultArray();

        if ($search !== '') {
            $employees = array_values(array_filter($employees, function ($e) use ($search) {
                $full = strtolower(trim(($e['emp_code'] ?? '') . ' ' . ($e['firstname'] ?? '') . ' ' . ($e['lastname'] ?? '')));
                return str_contains($full, $search);
            }));
        }

        $empIds = array_map(fn($e) => (int) $e['id'], $employees);
        $presentByEmp = [];
        $leavesByEmp  = [];

        if (!empty($empIds)) {
            $attRows = $db->table('attendance')
                ->select('user_id, date')
                ->whereIn('user_id', $empIds)
                ->where('date >=', $monthStart)
                ->where('date <=', $monthEnd)
                ->where("(check_in_time IS NOT NULL OR LOWER(status) IN ('present', 'half day', 'half_day'))")
                ->get()
                ->getResultArray();

            foreach ($attRows as $ar) {
                $uid = (int) $ar['user_id'];
                $d   = substr((string) $ar['date'], 0, 10);
                $presentByEmp[$uid][$d] = true;
            }

            $leaveRows = $db->table('leaves l')
                ->select('l.*, lt.leave_type AS leave_type_name')
                ->join('leave_type lt', 'lt.id = l.leave_id', 'left')
                ->whereIn('l.user_id', $empIds)
                ->where('l.start_date <=', $monthEnd)
                ->where('l.end_date >=', $monthStart)
                ->orderBy('l.start_date', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($leaveRows as $lr) {
                $leavesByEmp[(int) $lr['user_id']][] = $lr;
            }
        }

        $rows = [];
        $totalLeaveDays = 0.0;
        $totalAbsentDays = 0;
        $pendingRequests = 0;

        foreach ($employees as $emp) {
            $eid = (int) $emp['id'];
            $empName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
            $empCode = $emp['emp_code'] ?: ('EMP-' . str_pad((string) $eid, 3, '0', STR_PAD_LEFT));
            $deptName = $emp['department_name'] ?: 'Unassigned';
            $presentDays = count($presentByEmp[$eid] ?? []);

            $empLeaves = $leavesByEmp[$eid] ?? [];
            $approvedLeaveDays = 0.0;

            if (empty($empLeaves)) {
                $absentDays = max(0, $elapsedWorkingDays - $presentDays);
                if ($statusFilter === 'all') {
                    $totalAbsentDays += $absentDays;
                    $rows[] = [
                        'leave_id'        => null,
                        'employee_id'     => $eid,
                        'emp_code'        => $empCode,
                        'employee_name'   => $empName,
                        'department_name' => $deptName,
                        'present_days'    => $presentDays,
                        'paid_leave'      => 0.0,
                        'unpaid_leave'    => 0.0,
                        'absent_days'     => $absentDays,
                        'leave_dates'     => '-',
                        'status'          => 'none',
                        'leave_type_id'   => null,
                        'leave_type_name' => '-',
                        'start_date'      => null,
                        'end_date'        => null,
                        'reason'          => '',
                        'remarks'         => '',
                    ];
                }
                continue;
            }

            // Pre-compute total approved leave days for absent calculation
            foreach ($empLeaves as $lv) {
                if (strtolower((string) ($lv['status'] ?? '')) === 'approved') {
                    $clipStart = max($monthStart, substr((string) $lv['start_date'], 0, 10));
                    $clipEnd   = min($monthEnd, substr((string) $lv['end_date'], 0, 10));
                    $isHalf    = strtolower((string) ($lv['leave_duration'] ?? '')) === 'half_day';
                    $days = $isHalf ? 0.5 : $this->countWorkingLeaveDays($clipStart, $clipEnd, $holidayMap, false);
                    $approvedLeaveDays += $days;
                }
            }
            $empAbsentDays = max(0, (int) round($elapsedWorkingDays - $presentDays - $approvedLeaveDays));

            // Aggregate to ONE row per employee
            $matchingLeaves = [];
            $paidTotal = 0.0;
            $unpaidTotal = 0.0;
            $dateLabels = [];
            $empPendingCount = 0;
            $empApprovedCount = 0;
            $empRejectedCount = 0;
            $primaryLeave = null;

            foreach ($empLeaves as $lv) {
                $lvStatus = strtolower(trim((string) ($lv['status'] ?? 'pending')));
                if ($statusFilter !== 'all' && $lvStatus !== $statusFilter) {
                    continue;
                }
                $matchingLeaves[] = $lv;

                $clipStart = max($monthStart, substr((string) $lv['start_date'], 0, 10));
                $clipEnd   = min($monthEnd, substr((string) $lv['end_date'], 0, 10));
                $isHalf    = strtolower((string) ($lv['leave_duration'] ?? '')) === 'half_day';
                $daysInMon = $isHalf ? 0.5 : $this->countWorkingLeaveDays($clipStart, $clipEnd, $holidayMap, false);

                $ltName = strtolower(trim((string) ($lv['leave_type_name'] ?? '')));
                $isUnpaid = (str_contains($ltName, 'unpaid') || str_contains($ltName, 'lwp') || str_contains($ltName, 'loss of pay'));

                if ($lvStatus !== 'rejected') {
                    if ($isUnpaid) {
                        $unpaidTotal += $daysInMon;
                    } else {
                        $paidTotal += $daysInMon;
                    }
                    $totalLeaveDays += $daysInMon;
                }

                if ($lvStatus === 'pending') {
                    $pendingRequests++;
                    $empPendingCount++;
                    if ($primaryLeave === null) {
                        $primaryLeave = $lv;
                    }
                } elseif ($lvStatus === 'approved') {
                    $empApprovedCount++;
                } elseif ($lvStatus === 'rejected') {
                    $empRejectedCount++;
                }

                $dateStr = ($clipStart === $clipEnd)
                    ? date('d M', strtotime($clipStart))
                    : (date('d M', strtotime($clipStart)) . ' - ' . date('d M', strtotime($clipEnd)));
                $dateLabels[] = $dateStr;
            }

            if (empty($matchingLeaves)) {
                continue;
            }

            if ($primaryLeave === null) {
                $primaryLeave = $matchingLeaves[0];
            }

            $overallStatus = 'none';
            if ($empPendingCount > 0) {
                $overallStatus = 'pending';
            } elseif ($empApprovedCount > 0) {
                $overallStatus = 'approved';
            } elseif ($empRejectedCount > 0) {
                $overallStatus = 'rejected';
            }

            $totalAbsentDays += $empAbsentDays;
            $rows[] = [
                'leave_id'        => (int) $primaryLeave['id'],
                'leave_count'     => count($matchingLeaves),
                'pending_count'   => $empPendingCount,
                'employee_id'     => $eid,
                'emp_code'        => $empCode,
                'employee_name'   => $empName,
                'department_name' => $deptName,
                'present_days'    => $presentDays,
                'paid_leave'      => round($paidTotal, 1),
                'unpaid_leave'    => round($unpaidTotal, 1),
                'absent_days'     => $empAbsentDays,
                'leave_dates'     => implode(', ', $dateLabels),
                'status'          => $overallStatus,
                'leave_type_id'   => (int) ($primaryLeave['leave_id'] ?? 0),
                'leave_type_name' => $primaryLeave['leave_type_name'] ?? 'Leave',
                'start_date'      => substr((string) $primaryLeave['start_date'], 0, 10),
                'end_date'        => substr((string) $primaryLeave['end_date'], 0, 10),
                'reason'          => (string) ($primaryLeave['reason'] ?? ''),
                'remarks'         => (string) ($primaryLeave['remarks'] ?? $primaryLeave['rejection_reason'] ?? ''),
            ];
        }

        return [
            'month'      => $month,
            'monthLabel' => date('F Y', strtotime($monthStart)),
            'summary'    => [
                'total_employees'   => count($employees),
                'total_leave_days'  => round($totalLeaveDays, 1),
                'total_absent_days' => $totalAbsentDays,
                'pending_requests'  => $pendingRequests,
            ],
            'rows' => $rows,
        ];
    }

    /**
     * GET /api/monthly-leave-absence/data
     */
    public function data()
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!empty($ctx['forbidden'])) {
            return $this->failForbidden('Access denied');
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $this->buildMonthlyReport($ctx),
        ]);
    }

    /**
     * GET /api/monthly-leave-absence/details/(:num)?month=YYYY-MM
     */
    public function details($employeeId = null)
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!empty($ctx['forbidden'])) {
            return $this->failForbidden('Access denied');
        }

        $empId = (int) $employeeId;
        $month = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }
        [$y, $m] = array_map('intval', explode('-', $month));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $m, $y);
        $monthStart  = sprintf('%04d-%02d-01', $y, $m);
        $monthEnd    = sprintf('%04d-%02d-%02d', $y, $m, $daysInMonth);

        $db = \Config\Database::connect();
        $emp = $db->table('users u')
            ->select('u.id, COALESCE(ui.firstname, u.username) AS firstname, ui.lastname, ui.employee_id AS emp_code, d.department_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->where('u.id', $empId)
            ->get()
            ->getRowArray();

        $holidayMap = $this->getHolidayMap($db, $monthStart, $monthEnd);

        $attRows = $db->table('attendance')
            ->where('user_id', $empId)
            ->where('date >=', $monthStart)
            ->where('date <=', $monthEnd)
            ->get()
            ->getResultArray();
        $attMap = [];
        foreach ($attRows as $ar) {
            $attMap[substr((string) $ar['date'], 0, 10)] = $ar;
        }

        $leaveRows = $db->table('leaves l')
            ->select('l.*, lt.leave_type AS leave_type_name')
            ->join('leave_type lt', 'lt.id = l.leave_id', 'left')
            ->where('l.user_id', $empId)
            ->where('l.start_date <=', $monthEnd)
            ->where('l.end_date >=', $monthStart)
            ->orderBy('l.start_date', 'ASC')
            ->get()
            ->getResultArray();

        $timeline = [];
        $today = date('Y-m-d');
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $iso = sprintf('%04d-%02d-%02d', $y, $m, $day);
            $dow = (int) date('N', strtotime($iso));
            $att = $attMap[$iso] ?? null;

            $matchedLeave = null;
            foreach ($leaveRows as $lv) {
                $ls = substr((string) $lv['start_date'], 0, 10);
                $le = substr((string) $lv['end_date'], 0, 10);
                if ($iso >= $ls && $iso <= $le && strtolower((string) $lv['status']) !== 'rejected') {
                    $matchedLeave = $lv;
                    break;
                }
            }

            if (isset($holidayMap[$iso])) {
                $statusLabel = 'Holiday (' . $holidayMap[$iso] . ')';
            } elseif ($dow === 7) {
                $statusLabel = 'Weekend';
            } elseif ($att && (!empty($att['check_in_time']) || in_array(strtolower((string) ($att['status'] ?? '')), ['present', 'half day', 'half_day'], true))) {
                $statusLabel = 'Present';
            } elseif ($matchedLeave) {
                $statusLabel = 'Leave (' . ($matchedLeave['leave_type_name'] ?? 'Leave') . ' - ' . ucfirst((string) $matchedLeave['status']) . ')';
            } elseif ($iso <= $today) {
                $statusLabel = 'Absent';
            } else {
                $statusLabel = 'Upcoming';
            }

            $timeline[] = [
                'date'      => $iso,
                'day_label' => date('D, d M', strtotime($iso)),
                'status'    => $statusLabel,
                'check_in'  => $att['check_in_time'] ?? '-',
                'check_out' => $att['check_out_time'] ?? '-',
                'reason'    => $matchedLeave ? ($matchedLeave['reason'] ?? '') : '',
            ];
        }

        return $this->respond([
            'status' => 'success',
            'data'   => [
                'employee' => $emp,
                'month'    => $month,
                'leaves'   => $leaveRows,
                'timeline' => $timeline,
            ],
        ]);
    }

    /**
     * POST /api/monthly-leave-absence/store
     */
    public function store()
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!empty($ctx['forbidden'])) {
            return $this->failForbidden('Access denied');
        }

        $payload = $this->request->getJSON(true) ?: $this->request->getPost();
        $empId     = (int) ($payload['employee_id'] ?? 0);
        $leaveType = (int) ($payload['leave_type_id'] ?? 0);
        $fromDate  = trim((string) ($payload['from_date'] ?? ''));
        $toDate    = trim((string) ($payload['to_date'] ?? ''));
        $reason    = trim((string) ($payload['reason'] ?? ''));
        $status    = strtolower(trim((string) ($payload['status'] ?? 'pending')));
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = 'pending';
        }

        if ($empId <= 0 || $leaveType <= 0 || $fromDate === '' || $toDate === '' || $reason === '') {
            return $this->respond(['status' => 'error', 'message' => 'All required fields must be filled.'], 422);
        }
        if ($toDate < $fromDate) {
            return $this->respond(['status' => 'error', 'message' => 'To date cannot be earlier than From date.'], 422);
        }

        $db = \Config\Database::connect();
        // Rule: No overlapping leave for same employee
        $overlap = $db->table('leaves')
            ->where('user_id', $empId)
            ->where('start_date <=', $toDate)
            ->where('end_date >=', $fromDate)
            ->where('LOWER(status) !=', 'rejected')
            ->countAllResults();
        if ($overlap > 0) {
            return $this->respond(['status' => 'error', 'message' => 'Overlapping leave already exists for this employee in the selected date range.'], 422);
        }

        $holidayMap = $this->getHolidayMap($db, $fromDate, $toDate);
        $totalWorking = $this->countWorkingLeaveDays($fromDate, $toDate, $holidayMap, false);
        if ($totalWorking <= 0) {
            return $this->respond(['status' => 'error', 'message' => 'Selected dates fall only on weekends or holidays (0 leave days).'], 422);
        }

        // Rule: Split leave that crosses two months into each respective month
        $segments = $this->splitDateRangeByMonth($fromDate, $toDate);
        $inserted = 0;
        foreach ($segments as $seg) {
            $segDays = $this->countWorkingLeaveDays($seg['start'], $seg['end'], $holidayMap, false);
            if ($segDays <= 0) {
                continue;
            }
            $db->table('leaves')->insert([
                'user_id'    => $empId,
                'leave_id'   => $leaveType,
                'start_date' => $seg['start'],
                'end_date'   => $seg['end'],
                'no_of_day'  => $segDays,
                'reason'     => $reason,
                'status'     => $status,
                'created_by' => $ctx['userId'],
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $inserted++;
        }

        $msg = $inserted > 1
            ? "Leave added and split across {$inserted} month segments (excluding weekends/holidays)."
            : 'Leave added successfully (excluding weekends/holidays).';

        return $this->respond(['status' => 'success', 'message' => $msg], 201);
    }

    /**
     * POST /api/monthly-leave-absence/update/(:num)
     */
    public function update($id = null)
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!empty($ctx['forbidden'])) {
            return $this->failForbidden('Access denied');
        }

        $leaveId = (int) $id;
        $db = \Config\Database::connect();
        $existing = $db->table('leaves')->where('id', $leaveId)->get()->getRowArray();
        if (!$existing) {
            return $this->failNotFound('Leave record not found.');
        }

        $payload   = $this->request->getJSON(true) ?: $this->request->getPost();
        $leaveType = (int) ($payload['leave_type_id'] ?? $existing['leave_id']);
        $fromDate  = trim((string) ($payload['from_date'] ?? $existing['start_date']));
        $toDate    = trim((string) ($payload['to_date'] ?? $existing['end_date']));
        $status    = strtolower(trim((string) ($payload['status'] ?? $existing['status'])));
        $remarks   = trim((string) ($payload['remarks'] ?? ''));

        if ($toDate < $fromDate) {
            return $this->respond(['status' => 'error', 'message' => 'To date cannot be earlier than From date.'], 422);
        }
        if (!in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $status = 'pending';
        }
        if ($status === 'rejected' && $remarks === '') {
            return $this->respond(['status' => 'error', 'message' => 'Remarks / reason is required when status is Rejected.'], 422);
        }

        $empId = (int) $existing['user_id'];
        $overlap = $db->table('leaves')
            ->where('user_id', $empId)
            ->where('id !=', $leaveId)
            ->where('start_date <=', $toDate)
            ->where('end_date >=', $fromDate)
            ->where('LOWER(status) !=', 'rejected')
            ->countAllResults();
        if ($overlap > 0) {
            return $this->respond(['status' => 'error', 'message' => 'Overlapping leave exists for this employee.'], 422);
        }

        $holidayMap = $this->getHolidayMap($db, $fromDate, $toDate);
        $days = $this->countWorkingLeaveDays($fromDate, $toDate, $holidayMap, false);
        if ($days <= 0) {
            return $this->respond(['status' => 'error', 'message' => 'Selected dates fall only on weekends or holidays.'], 422);
        }

        $db->table('leaves')->where('id', $leaveId)->update([
            'leave_id'         => $leaveType,
            'start_date'       => $fromDate,
            'end_date'         => $toDate,
            'no_of_day'        => $days,
            'status'           => $status,
            'remarks'          => $remarks,
            'rejection_reason' => ($status === 'rejected') ? $remarks : ($existing['rejection_reason'] ?? null),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->respond(['status' => 'success', 'message' => 'Leave updated successfully.']);
    }

    /**
     * POST /api/monthly-leave-absence/approve/(:num)
     */
    public function approve($id = null)
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!empty($ctx['forbidden'])) {
            return $this->failForbidden('Access denied');
        }

        $db = \Config\Database::connect();
        $row = $db->table('leaves')->where('id', (int) $id)->get()->getRowArray();
        if (!$row) {
            return $this->failNotFound('Leave request not found.');
        }

        $db->table('leaves')->where('id', (int) $id)->update([
            'status'     => 'approved',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->respond(['status' => 'success', 'message' => 'Leave request approved.']);
    }

    /**
     * POST /api/monthly-leave-absence/reject/(:num)
     */
    public function reject($id = null)
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!empty($ctx['forbidden'])) {
            return $this->failForbidden('Access denied');
        }

        $payload = $this->request->getJSON(true) ?: $this->request->getPost();
        $reason  = trim((string) ($payload['reason'] ?? ''));
        if ($reason === '') {
            return $this->respond(['status' => 'error', 'message' => 'Rejection reason is required.'], 422);
        }

        $db = \Config\Database::connect();
        $row = $db->table('leaves')->where('id', (int) $id)->get()->getRowArray();
        if (!$row) {
            return $this->failNotFound('Leave request not found.');
        }

        $db->table('leaves')->where('id', (int) $id)->update([
            'status'           => 'rejected',
            'rejection_reason' => $reason,
            'remarks'          => $reason,
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->respond(['status' => 'success', 'message' => 'Leave request rejected.']);
    }

    /**
     * DELETE /api/monthly-leave-absence/delete/(:num)
     */
    public function delete($id = null)
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!empty($ctx['forbidden'])) {
            return $this->failForbidden('Access denied');
        }

        $db = \Config\Database::connect();
        $db->table('leaves')->where('id', (int) $id)->delete();

        return $this->respond(['status' => 'success', 'message' => 'Leave record deleted.']);
    }

    /**
     * GET /api/monthly-leave-absence/export-excel
     */
    public function exportExcel()
    {
        $ctx = $this->getAuthContext();
        if ($ctx === null) {
            return redirect()->to('/login');
        }
        if (!empty($ctx['forbidden'])) {
            return redirect()->to('/dashboard');
        }

        $report = $this->buildMonthlyReport($ctx);
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Monthly Leave & Absence');

        $headers = [
            'Sr. No.', 'Employee ID', 'Employee Name', 'Department',
            'Present Days', 'Paid Leave', 'Unpaid Leave', 'Absent Days',
            'Leave Dates', 'Status',
        ];
        $sheet->fromArray($headers, null, 'A1');
        $sheet->getStyle('A1:J1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F3D2E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        $rIdx = 2;
        foreach ($report['rows'] as $i => $r) {
            $sheet->fromArray([
                $i + 1,
                $r['emp_code'],
                $r['employee_name'],
                $r['department_name'],
                $r['present_days'],
                $r['paid_leave'],
                $r['unpaid_leave'],
                $r['absent_days'],
                $r['leave_dates'],
                $r['status'] === 'none' ? 'No Leave' : ucfirst($r['status']),
            ], null, 'A' . $rIdx);
            $rIdx++;
        }

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'monthly_leave_absence_' . $report['month'] . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment;filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($excelOutput);
    }
}
