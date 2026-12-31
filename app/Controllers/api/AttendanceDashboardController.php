<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class AttendanceDashboardController extends ResourceController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
    }

    private function getAuthorizedUser()
    {
        $user = $this->authService->check();
        if (!$user) {
            return null;
        }
        $role = strtolower((string) ($user->role ?? ''));
        if (!in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager', 'employee'], true)) {
            return false;
        }
        return $user;
    }

    /**
     * GET /attendance-dashboard
     */
    public function index()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return redirect()->to('/login');
        }
        if ($user === false) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $role   = strtolower((string) ($user->role ?? ''));
        $userId = (int) ($user->sub ?? 0);

        $forcedBranchId = 0;
        if ($role === 'branch_admin') {
            $forcedBranchId = (int) ($this->authService->getBranchId() ?? $user->branch_id ?? 0);
        }
        $activeBranch = $forcedBranchId > 0
            ? $forcedBranchId
            : (in_array($role, ['admin', 'global_hr', 'hr'], true) ? (int) (session()->get('admin_active_branch') ?? 0) : 0);

        $db = \Config\Database::connect();
        $branchesQuery = $db->table('branches')
            ->select('id, name')
            ->where('status', 'active')
            ->where('deleted_at IS NULL');
        if ($forcedBranchId > 0) {
            $branchesQuery->where('id', $forcedBranchId);
        }
        $branches = $branchesQuery->orderBy('name', 'ASC')->get()->getResultArray();

        $deptQuery = $db->table('department')
            ->select('id, department_name, branch_id');
        if ($forcedBranchId > 0) {
            $deptQuery->groupStart()
                ->where('branch_id', $forcedBranchId)
                ->orWhere('branch_id IS NULL')
            ->groupEnd();
        }
        $departments = $deptQuery->orderBy('department_name', 'ASC')->get()->getResultArray();

        $empJoinType = ($role === 'employee') ? 'left' : 'inner';
        $empQuery = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) as department_id, COALESCE(ui.firstname, u.username) as firstname, ui.lastname, ui.employee_id as emp_code')
            ->join('user_info ui', 'ui.user_id = u.id', $empJoinType)
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->orderBy('firstname', 'ASC');

        if ($role === 'employee') {
            $empQuery->where('u.id', $userId);
        } elseif ($role === 'branch_admin' && $forcedBranchId > 0) {
            $empQuery->where('u.branch_id', $forcedBranchId);
        } elseif ($role === 'department_manager') {
            $mgr = $db->table('users')->select('department_id')->where('id', $userId)->get()->getRowArray();
            if (!empty($mgr['department_id'])) {
                $empQuery->where('COALESCE(u.department_id, ui.department_id)', (int) $mgr['department_id']);
            }
        }

        $employees = $empQuery->get()->getResultArray();

        return view('attendence/dashboard', [
            'branches'       => $branches,
            'departments'    => $departments,
            'employees'      => $employees,
            'selectedBranch' => $activeBranch,
            'branchLocked'   => ($forcedBranchId > 0),
            'defaultMonth'   => date('Y-m'),
            'role'           => $role,
            'currentUserId'  => $userId,
        ]);
    }

    /**
     * GET /api/attendance-dashboard/data
     */
    public function data()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $db           = \Config\Database::connect();
        $role         = strtolower((string) ($user->role ?? ''));
        $branchParam  = $this->request->getGet('branch_id');
        $branchId     = ($branchParam !== null)
            ? (int) $branchParam
            : (in_array($role, ['admin', 'global_hr', 'hr'], true) ? (int) (session()->get('admin_active_branch') ?? 0) : 0);
        $departmentId = (int) ($this->request->getGet('department_id') ?? 0);
        $employeeId   = (int) ($this->request->getGet('employee_id') ?? 0);
        $month        = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        $limit        = max(1, min(50, (int) ($this->request->getGet('limit') ?? 10)));

        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        if ($role === 'branch_admin' && !empty($user->branch_id)) {
            $branchId = (int) $user->branch_id;
        } elseif ($role === 'department_manager') {
            $mgr = $db->table('users')->select('branch_id, department_id')->where('id', (int) $user->sub)->get()->getRowArray();
            if (!empty($mgr['department_id'])) {
                $departmentId = (int) $mgr['department_id'];
            }
        } elseif ($role === 'employee') {
            $employeeId   = (int) ($user->sub ?? 0);
            $branchId     = 0;
            $departmentId = 0;
            if ($employeeId <= 0) {
                [$yNum, $mNum] = array_map('intval', explode('-', $month));
                return $this->respond([
                    'status' => true,
                    'data'   => $this->emptyPayload($month, cal_days_in_month(CAL_GREGORIAN, $mNum, $yNum)),
                ]);
            }
        }

        // 1. Active staff matching filters
        $staffJoinType = ($role === 'employee') ? 'left' : 'inner';
        $staffBuilder = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) as dept_id, COALESCE(ui.firstname, u.username) as firstname, ui.lastname, ui.employee_id as emp_code, ui.profile_image, ui.working_location, d.department_name, des.designation_name')
            ->join('user_info ui', 'ui.user_id = u.id', $staffJoinType)
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)");

        if ($branchId > 0) {
            $staffBuilder->where('u.branch_id', $branchId);
        }
        if ($departmentId > 0) {
            $staffBuilder->where('COALESCE(u.department_id, ui.department_id)', $departmentId);
        }
        if ($employeeId > 0) {
            $staffBuilder->where('u.id', $employeeId);
        }

        $staffList = $staffBuilder->get()->getResultArray();
        $staffMap  = [];
        foreach ($staffList as $s) {
            $staffMap[(int) $s['id']] = $s;
        }
        $staffIds   = array_keys($staffMap);
        $totalStaff = count($staffIds);

        [$yearNum, $monthNum] = array_map('intval', explode('-', $month));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNum, $yearNum);
        $startDate   = sprintf('%04d-%02d-01', $yearNum, $monthNum);
        $endDate     = sprintf('%04d-%02d-%02d', $yearNum, $monthNum, $daysInMonth);
        $today       = date('Y-m-d');
        $refDate     = ($month === date('Y-m')) ? $today : $endDate;

        if ($totalStaff === 0) {
            return $this->respond([
                'status' => true,
                'data'   => $this->emptyPayload($month, $daysInMonth),
            ]);
        }

        // 2. Fetch month attendance, leaves, holidays
        $attRows = $db->table('attendance')
            ->whereIn('user_id', $staffIds)
            ->where('date >=', $startDate)
            ->where('date <=', $endDate)
            ->get()
            ->getResultArray();

        $leaveRows = $db->table('leaves')
            ->whereIn('user_id', $staffIds)
            ->where('LOWER(status)', 'approved')
            ->where('start_date <=', $endDate)
            ->where('end_date >=', $startDate)
            ->get()
            ->getResultArray();

        $holidayRows = $db->table('holiday_calendar')
            ->where('holiday_date >=', $startDate)
            ->where('holiday_date <=', $endDate)
            ->get()
            ->getResultArray();
        $holidaySet = [];
        foreach ($holidayRows as $h) {
            $holidaySet[substr((string) $h['holiday_date'], 0, 10)] = true;
        }

        // Index attendance by user + date and by date
        $attByDateUser = [];
        $hourlyBuckets = array_fill(7, 13, 0); // 07:00 .. 19:00
        $empStats      = [];
        foreach ($staffIds as $uid) {
            $empStats[$uid] = [
                'present_days'      => 0,
                'late_days'         => 0,
                'missing_punch_out' => 0,
                'work_hours'        => 0.0,
                'overtime_hours'    => 0.0,
                'absent_days'       => 0,
            ];
        }

        $totalPresentEntries = 0;
        $totalLateEntries    = 0;
        $totalMissingOut     = 0;
        $totalWorkHours      = 0.0;
        $totalOvertimeHours  = 0.0;
        $mobileCount         = 0;
        $webCount            = 0;
        $onBreakToday        = 0;

        foreach ($attRows as $r) {
            $uid     = (int) $r['user_id'];
            $d       = substr((string) $r['date'], 0, 10);
            $status  = strtolower((string) ($r['status'] ?? ''));
            $attByDateUser[$d][$uid] = $r;

            $isPresentLike = in_array($status, ['present', 'half-day', 'working', 'late'], true) || !empty($r['check_in_time']);
            $isMissingOut  = !empty($r['check_in_time']) && empty($r['check_out_time']) && $d < $today;
            $hours         = $this->parseHours($r['work_hours'] ?? null);
            $ot            = $this->parseHours($r['overtime'] ?? null);

            if ($isPresentLike) {
                $totalPresentEntries++;
                $empStats[$uid]['present_days']++;
                $empStats[$uid]['work_hours']     += $hours;
                $empStats[$uid]['overtime_hours'] += $ot;
                $totalWorkHours     += $hours;
                $totalOvertimeHours += $ot;
            }
            if ((int) ($r['is_late'] ?? 0) === 1) {
                $totalLateEntries++;
                $empStats[$uid]['late_days']++;
            }
            if ($isMissingOut) {
                $totalMissingOut++;
                $empStats[$uid]['missing_punch_out']++;
            }

            if ($d === $refDate && !empty($r['check_in_time'])) {
                $hour = (int) substr((string) $r['check_in_time'], 0, 2);
                if ($hour >= 7 && $hour <= 19) {
                    $hourlyBuckets[$hour]++;
                }
                if (!empty($r['lunch_start_time']) && empty($r['lunch_end_time'])) {
                    $onBreakToday++;
                }
                $dev = strtolower((string) ($r['device_info'] ?? '') . ' ' . ($r['checkin_method'] ?? ''));
                if (str_contains($dev, 'mobile') || str_contains($dev, 'android') || str_contains($dev, 'iphone')) {
                    $mobileCount++;
                } else {
                    $webCount++;
                }
            }
        }

        // Index approved leaves by date & user
        $leaveByDateUser = [];
        foreach ($leaveRows as $lv) {
            $uid = (int) $lv['user_id'];
            $cur = strtotime(max($startDate, substr((string) $lv['start_date'], 0, 10)));
            $end = strtotime(min($endDate, substr((string) $lv['end_date'], 0, 10)));
            while ($cur <= $end) {
                $leaveByDateUser[date('Y-m-d', $cur)][$uid] = true;
                $cur += 86400;
            }
        }

        // Daily chart series (1..daysInMonth)
        $dailyLabels  = [];
        $dailyPresent = [];
        $dailyMissing = [];
        $dailyAbsent  = [];

        $limitDate = ($month === date('Y-m')) ? min($today, $endDate) : $endDate;
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $d = sprintf('%04d-%02d-%02d', $yearNum, $monthNum, $day);
            $dailyLabels[] = (string) $day;
            if ($d > $limitDate) {
                $dailyPresent[] = 0;
                $dailyMissing[] = 0;
                $dailyAbsent[]  = 0;
                continue;
            }

            $isSunday  = ((int) date('w', strtotime($d)) === 0);
            $isHoliday = isset($holidaySet[$d]);
            $pCount    = 0;
            $mCount    = 0;
            $aCount    = 0;

            foreach ($staffIds as $uid) {
                $row = $attByDateUser[$d][$uid] ?? null;
                if ($row && (!empty($row['check_in_time']) || in_array(strtolower((string) ($row['status'] ?? '')), ['present', 'half-day', 'working'], true))) {
                    if (!empty($row['check_in_time']) && empty($row['check_out_time']) && $d < $today) {
                        $mCount++;
                    } else {
                        $pCount++;
                    }
                } elseif (!$isSunday && !$isHoliday && empty($leaveByDateUser[$d][$uid])) {
                    $aCount++;
                    $empStats[$uid]['absent_days']++;
                }
            }

            $dailyPresent[] = $pCount;
            $dailyMissing[] = $mCount;
            $dailyAbsent[]  = $aCount;
        }

        // Reference day KPI counts (today or end of selected month)
        $refAtt       = $attByDateUser[$refDate] ?? [];
        $refLeaves    = $leaveByDateUser[$refDate] ?? [];
        $refIsSunday  = ((int) date('w', strtotime($refDate)) === 0);
        $refIsHoliday = isset($holidaySet[$refDate]);

        $presentRef = 0;
        $lateRef    = 0;
        foreach ($refAtt as $r) {
            $st = strtolower((string) ($r['status'] ?? ''));
            if (in_array($st, ['present', 'half-day', 'working', 'late'], true) || !empty($r['check_in_time'])) {
                $presentRef++;
            }
            if ((int) ($r['is_late'] ?? 0) === 1) {
                $lateRef++;
            }
        }
        $approvedLeaveRef = count($refLeaves);
        $weekOffRef       = $refIsSunday ? max($totalStaff - $presentRef, 0) : 0;
        $holidayRef       = ($refIsHoliday && !$refIsSunday) ? max($totalStaff - $presentRef, 0) : 0;
        $absentRef        = max($totalStaff - $presentRef - $approvedLeaveRef - $weekOffRef - $holidayRef, 0);

        // Work mode split
        $remoteCount = 0;
        foreach ($staffList as $s) {
            if (strtolower(trim((string) ($s['working_location'] ?? ''))) === 'remote') {
                $remoteCount++;
            }
        }
        $inOfficeCount = max($totalStaff - $remoteCount, 0);

        // Dept attendance matrix
        $deptAgg = [];
        foreach ($staffList as $s) {
            $uid      = (int) $s['id'];
            $deptName = $s['department_name'] ?: 'Unassigned';
            if (!isset($deptAgg[$deptName])) {
                $deptAgg[$deptName] = ['staff' => 0, 'present' => 0, 'absent' => 0];
            }
            $deptAgg[$deptName]['staff']++;
            $deptAgg[$deptName]['present'] += $empStats[$uid]['present_days'];
            $deptAgg[$deptName]['absent']  += $empStats[$uid]['absent_days'];
        }
        $deptMatrix = [];
        foreach ($deptAgg as $dName => $agg) {
            $denom = $agg['present'] + $agg['absent'];
            $pct   = $denom > 0 ? round(($agg['present'] / $denom) * 100, 1) : 0.0;
            $deptMatrix[] = ['department' => $dName, 'rate' => $pct, 'staff' => $agg['staff']];
        }
        usort($deptMatrix, fn($a, $b) => $b['rate'] <=> $a['rate']);
        $deptMatrix = array_slice($deptMatrix, 0, 5);

        // 4-month trend (selected month and 3 prior months)
        $trendLabels     = [];
        $trendAttendance = [];
        $trendLeaves     = [];
        for ($i = 3; $i >= 0; $i--) {
            $mTs     = strtotime($startDate . " -{$i} months");
            $mStr    = date('Y-m', $mTs);
            $mStart  = date('Y-m-01', $mTs);
            $mEnd    = date('Y-m-t', $mTs);
            $trendLabels[] = date('M Y', $mTs);

            $mPresent = $db->table('attendance')
                ->whereIn('user_id', $staffIds)
                ->where('date >=', $mStart)
                ->where('date <=', $mEnd)
                ->countAllResults();
            $mDays = (int) date('t', $mTs);
            $maxPossible = max($totalStaff * max($mDays - 4, 1), 1);
            $trendAttendance[] = min(100, round(($mPresent / $maxPossible) * 100, 1));

            $mLeaveCount = $db->table('leaves')
                ->whereIn('user_id', $staffIds)
                ->where('LOWER(status)', 'approved')
                ->where('start_date <=', $mEnd)
                ->where('end_date >=', $mStart)
                ->countAllResults();
            $trendLeaves[] = $mLeaveCount;
        }

        // Leaderboards
        $topHoursList   = [];
        $lateList       = [];
        $absentList     = [];
        $statutoryAlert = [];
        foreach ($empStats as $uid => $st) {
            $s    = $staffMap[$uid];
            $name = trim(($s['firstname'] ?? '') . ' ' . ($s['lastname'] ?? ''));
            $item = [
                'user_id'           => $uid,
                'name'              => $name ?: 'Employee',
                'designation'       => $s['designation_name'] ?: ($s['department_name'] ?: 'Staff'),
                'profile_image'     => $s['profile_image'] ?: null,
                'present_days'      => $st['present_days'],
                'late_days'         => $st['late_days'],
                'missing_punch_out' => $st['missing_punch_out'],
                'absent_days'       => $st['absent_days'],
                'work_hours'        => round($st['work_hours'], 1),
                'overtime_hours'    => round($st['overtime_hours'], 1),
            ];
            $topHoursList[] = $item;
            if ($st['late_days'] > 0) {
                $lateList[] = $item;
            }
            if ($st['absent_days'] > 0) {
                $absentList[] = $item;
            }
            if ($st['absent_days'] > 3) {
                $statutoryAlert[] = $item;
            }
        }

        usort($topHoursList, fn($a, $b) => $b['work_hours'] <=> $a['work_hours']);
        usort($lateList, fn($a, $b) => $b['late_days'] <=> $a['late_days']);
        usort($absentList, fn($a, $b) => $b['absent_days'] <=> $a['absent_days']);
        usort($statutoryAlert, fn($a, $b) => $b['absent_days'] <=> $a['absent_days']);

        $hourlyLabels = [];
        $hourlyValues = [];
        foreach ($hourlyBuckets as $hr => $cnt) {
            $hourlyLabels[] = sprintf('%02d:00', $hr);
            $hourlyValues[] = $cnt;
        }

        $onTimeRate = $totalPresentEntries > 0
            ? round((($totalPresentEntries - $totalLateEntries) / $totalPresentEntries) * 100, 1)
            : 100.0;

        return $this->respond([
            'status' => true,
            'data'   => [
                'month'      => $month,
                'monthLabel' => date('F Y', strtotime($startDate)),
                'kpis'       => [
                    'total_staff'        => $totalStaff,
                    'present_checked_in' => $presentRef,
                    'late_arrivals'      => $lateRef,
                    'absent_unlogged'    => $absentRef,
                    'approved_leave'     => $approvedLeaveRef,
                    'week_off'           => $weekOffRef,
                    'holiday'            => $holidayRef,
                    'missing_punch_out'  => $totalMissingOut,
                    'on_break'           => $onBreakToday,
                ],
                'daily_chart' => [
                    'labels'  => $dailyLabels,
                    'present' => $dailyPresent,
                    'missing' => $dailyMissing,
                    'absent'  => $dailyAbsent,
                ],
                'hourly_distribution' => [
                    'labels' => $hourlyLabels,
                    'values' => $hourlyValues,
                ],
                'workforce_split' => [
                    'total'          => $totalStaff,
                    'present'        => $presentRef,
                    'absent'         => $absentRef,
                    'approved_leave' => $approvedLeaveRef,
                    'week_off'       => $weekOffRef,
                    'holiday'        => $holidayRef,
                    'in_office'      => $inOfficeCount,
                    'remote'         => $remoteCount,
                    'web_checkins'   => $webCount,
                    'mobile_checkins'=> $mobileCount,
                ],
                'diagnostics' => [
                    'on_time_rate'         => $onTimeRate,
                    'on_time_count'        => max($totalPresentEntries - $totalLateEntries, 0),
                    'late_count'           => $totalLateEntries,
                    'total_work_hours'     => round($totalWorkHours, 1),
                    'total_overtime_hours' => round($totalOvertimeHours, 1),
                    'avg_work_hours'       => $totalPresentEntries > 0 ? round($totalWorkHours / $totalPresentEntries, 1) : 0.0,
                ],
                'dept_matrix'  => $deptMatrix,
                'trends'       => [
                    'labels'     => $trendLabels,
                    'attendance' => $trendAttendance,
                    'leaves'     => $trendLeaves,
                ],
                'leaderboards' => [
                    'top_hours'       => array_slice($topHoursList, 0, $limit),
                    'late_in'         => array_slice($lateList, 0, $limit),
                    'most_absent'     => array_slice($absentList, 0, $limit),
                    'statutory_alert' => $statutoryAlert,
                ],
            ],
        ]);
    }

    private function parseHours(?string $timeStr): float
    {
        if (empty($timeStr) || $timeStr === '00:00:00') {
            return 0.0;
        }
        if (is_numeric($timeStr)) {
            return (float) $timeStr;
        }
        $parts = array_map('intval', explode(':', $timeStr));
        return ($parts[0] ?? 0) + (($parts[1] ?? 0) / 60) + (($parts[2] ?? 0) / 3600);
    }

    private function emptyPayload(string $month, int $daysInMonth): array
    {
        return [
            'month'      => $month,
            'monthLabel' => date('F Y', strtotime($month . '-01')),
            'kpis'       => [
                'total_staff' => 0, 'present_checked_in' => 0, 'late_arrivals' => 0,
                'absent_unlogged' => 0, 'approved_leave' => 0, 'week_off' => 0,
                'holiday' => 0, 'missing_punch_out' => 0, 'on_break' => 0,
            ],
            'daily_chart'         => ['labels' => range(1, $daysInMonth), 'present' => array_fill(0, $daysInMonth, 0), 'missing' => array_fill(0, $daysInMonth, 0), 'absent' => array_fill(0, $daysInMonth, 0)],
            'hourly_distribution' => ['labels' => [], 'values' => []],
            'workforce_split'     => ['total' => 0, 'present' => 0, 'absent' => 0, 'approved_leave' => 0, 'week_off' => 0, 'holiday' => 0, 'in_office' => 0, 'remote' => 0, 'web_checkins' => 0, 'mobile_checkins' => 0],
            'diagnostics'         => ['on_time_rate' => 100, 'on_time_count' => 0, 'late_count' => 0, 'total_work_hours' => 0, 'total_overtime_hours' => 0, 'avg_work_hours' => 0],
            'dept_matrix'         => [],
            'trends'              => ['labels' => [], 'attendance' => [], 'leaves' => []],
            'leaderboards'        => ['top_hours' => [], 'late_in' => [], 'most_absent' => [], 'statutory_alert' => []],
        ];
    }
}
