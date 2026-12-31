<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class EmployeeDashboardController extends ResourceController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
        helper('company');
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
     * GET /employee-dashboard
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

        $db     = \Config\Database::connect();
        $role   = strtolower((string) ($user->role ?? 'employee'));
        $userId = (int) ($user->sub ?? 0);

        $employees = $this->getScopedEmployees($db, $user, $role, $userId);

        $requestedEmpId = (int) ($this->request->getGet('employee_id') ?? 0);
        $selectedEmpId  = 0;
        if ($role === 'employee') {
            $selectedEmpId = $userId;
        } elseif ($requestedEmpId > 0) {
            foreach ($employees as $emp) {
                if ((int) $emp['id'] === $requestedEmpId) {
                    $selectedEmpId = $requestedEmpId;
                    break;
                }
            }
        }
        if ($selectedEmpId <= 0 && !empty($employees)) {
            $selectedEmpId = (int) $employees[0]['id'];
        }

        $month = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $monthOptions = [];
        for ($i = -18; $i <= 2; $i++) {
            $ts  = strtotime(date('Y-m-01') . " {$i} months");
            $val = date('Y-m', $ts);
            $monthOptions[] = [
                'value' => $val,
                'label' => date('F Y', $ts),
            ];
        }
        usort($monthOptions, fn($a, $b) => strcmp($b['value'], $a['value']));

        return view('employee/dashboard', [
            'employees'         => $employees,
            'selectedEmpId'     => $selectedEmpId,
            'defaultMonth'      => $month,
            'monthOptions'      => $monthOptions,
            'role'              => $role,
            'canSwitchEmployee' => ($role !== 'employee'),
        ]);
    }

    /**
     * GET /api/employee-dashboard/data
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

        $db     = \Config\Database::connect();
        $role   = strtolower((string) ($user->role ?? 'employee'));
        $userId = (int) ($user->sub ?? 0);

        $employees = $this->getScopedEmployees($db, $user, $role, $userId);
        $allowedIds = array_map(fn($e) => (int) $e['id'], $employees);

        $empId = (int) ($this->request->getGet('employee_id') ?? 0);
        if ($role === 'employee') {
            $empId = $userId;
        } elseif (!in_array($empId, $allowedIds, true)) {
            $empId = $allowedIds[0] ?? 0;
        }

        $month = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        if ($empId <= 0) {
            return $this->respond(['status' => true, 'data' => $this->emptyPayload($month)]);
        }

        $emp = $db->table('users u')
            ->select('u.id, u.username, u.email, u.role, u.branch_id, COALESCE(u.department_id, ui.department_id) AS dept_id,
                      ui.firstname, ui.lastname, ui.employee_id AS emp_code, ui.profile_image, ui.working_location, ui.weekly_off, ui.status AS emp_status, ui.joining_date,
                      d.department_name, d.manager_id AS dept_manager_id, des.designation_name,
                      b.name AS branch_name, b.code AS branch_code, b.latitude AS branch_lat, b.longitude AS branch_lng, b.radius AS branch_radius')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->where('u.id', $empId)
            ->where('u.is_deleted', 0)
            ->get()
            ->getRowArray();

        if (!$emp) {
            return $this->respond(['status' => true, 'data' => $this->emptyPayload($month)]);
        }

        $rules   = $this->resolveRules($db, (int) ($emp['branch_id'] ?? 0));
        $manager = $this->resolveReportingManager($db, $emp);

        [$yearNum, $monthNum] = array_map('intval', explode('-', $month));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNum, $yearNum);
        $startDate   = sprintf('%04d-%02d-01', $yearNum, $monthNum);
        $endDate     = sprintf('%04d-%02d-%02d', $yearNum, $monthNum, $daysInMonth);
        $today       = date('Y-m-d');

        // Shift definitions
        $shiftStartStr = $rules['start_time'] ?: '09:00:00';
        $shiftEndStr   = $rules['end_time'] ?: '18:00:00';
        $stdHoursDay   = (float) ($rules['working_hours_per_day'] ?: 8.0);
        if ($stdHoursDay <= 0) {
            $stdHoursDay = 8.0;
        }
        $stdMinutesDay = (int) round($stdHoursDay * 60);
        $halfDayHours  = (float) ($rules['half_day_hours'] ?: ($stdHoursDay / 2));
        $defaultBreakSec = $this->hmsToSeconds($rules['lunch_break'] ?? '00:30:00');
        $graceMinutes  = (int) ($rules['grace_minutes'] ?? $rules['grace_period'] ?? 10);
        $sandwichEnabled = !empty($rules['sandwich_leave']);

        $officeLat = is_numeric($rules['office_latitude'] ?? null) ? (float) $rules['office_latitude'] : (is_numeric($emp['branch_lat'] ?? null) ? (float) $emp['branch_lat'] : null);
        $officeLng = is_numeric($rules['office_longitude'] ?? null) ? (float) $rules['office_longitude'] : (is_numeric($emp['branch_lng'] ?? null) ? (float) $emp['branch_lng'] : null);
        $officeRadius = (int) ($rules['office_radius'] ?? $emp['branch_radius'] ?? 100);
        if ($officeRadius <= 0) {
            $officeRadius = 100;
        }

        $empWeeklyOff = !empty($emp['weekly_off'])
            ? strtolower(trim((string) $emp['weekly_off']))
            : 'none';

        // Fetch monthly records
        $attRows = $db->table('attendance')
            ->where('user_id', $empId)
            ->where('date >=', $startDate)
            ->where('date <=', $endDate)
            ->orderBy('date', 'ASC')
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $attByDate = [];
        foreach ($attRows as $r) {
            $d = substr((string) $r['date'], 0, 10);
            $attByDate[$d][] = $r;
        }

        $leaveRows = $db->table('leaves l')
            ->select('l.*, lt.leave_type AS leave_type_name')
            ->join('leave_type lt', 'lt.id = l.leave_id', 'left')
            ->where('l.user_id', $empId)
            ->where('l.start_date <=', $endDate)
            ->where('l.end_date >=', $startDate)
            ->orderBy('l.start_date', 'ASC')
            ->get()
            ->getResultArray();

        $approvedLeaveByDate = [];
        $pendingLeaveByDate  = [];
        $pendingLeaveReqCount = 0;
        $rejectedLeaveReqCount = 0;
        $approvedLeaveReqCount = 0;
        $takenLeaveDaysCycle = 0.0;
        $pendingLeaveDaysCycle = 0.0;
        $paidLeaveDaysCycle = 0.0;
        $unpaidLeaveDaysCycle = 0.0;
        $leaveBreakdownMap = [];

        foreach ($leaveRows as $lv) {
            $st = strtolower(trim((string) ($lv['status'] ?? 'pending')));
            $lName = trim((string) ($lv['leave_type_name'] ?? 'Leave'));
            $lvStart = substr((string) $lv['start_date'], 0, 10);
            $lvEnd   = substr((string) $lv['end_date'], 0, 10);
            $overlapStart = max($startDate, $lvStart);
            $overlapEnd   = min($endDate, $lvEnd);
            $overlapDays  = $this->countCalendarDays($overlapStart, $overlapEnd);

            if ($st === 'approved') {
                $approvedLeaveReqCount++;
                $takenLeaveDaysCycle += $overlapDays;
                $totalDeclared = max((int) ($lv['no_of_day'] ?? 0), 1);
                $paidRatio = $totalDeclared > 0 ? min(1.0, ((float) ($lv['paid_days'] ?? 0)) / $totalDeclared) : 0.0;
                $paidInCycle = round($overlapDays * $paidRatio, 2);
                $unpaidInCycle = round(max(0.0, $overlapDays - $paidInCycle), 2);
                $paidLeaveDaysCycle += $paidInCycle;
                $unpaidLeaveDaysCycle += $unpaidInCycle;

                if (!isset($leaveBreakdownMap[$lName])) {
                    $leaveBreakdownMap[$lName] = ['type' => $lName, 'days' => 0.0, 'count' => 0];
                }
                $leaveBreakdownMap[$lName]['days'] += $overlapDays;
                $leaveBreakdownMap[$lName]['count']++;

                $curTs = strtotime($overlapStart);
                $endTs = strtotime($overlapEnd);
                while ($curTs <= $endTs) {
                    $approvedLeaveByDate[date('Y-m-d', $curTs)] = $lv;
                    $curTs += 86400;
                }
            } elseif ($st === 'pending') {
                $pendingLeaveReqCount++;
                $pendingLeaveDaysCycle += $overlapDays;
                $curTs = strtotime($overlapStart);
                $endTs = strtotime($overlapEnd);
                while ($curTs <= $endTs) {
                    $pendingLeaveByDate[date('Y-m-d', $curTs)] = $lv;
                    $curTs += 86400;
                }
            } elseif ($st === 'rejected') {
                $rejectedLeaveReqCount++;
            }
        }

        $holidayRows = $db->table('holiday_calendar')
            ->where('holiday_date >=', $startDate)
            ->where('holiday_date <=', $endDate)
            ->orderBy('holiday_date', 'ASC')
            ->get()
            ->getResultArray();
        $holidayByDate = [];
        foreach ($holidayRows as $h) {
            $holidayByDate[substr((string) $h['holiday_date'], 0, 10)] = $h['title'] ?: 'Holiday';
        }

        // Comp-off balance for month
        $compOffRow = null;
        if ($db->tableExists('employee_comp_offs')) {
            try {
                $compOffRow = $db->table('employee_comp_offs')
                    ->where('employee_id', $empId)
                    ->where('month_year', $month)
                    ->get()
                    ->getRowArray();
            } catch (\Throwable $e) {
                $compOffRow = null;
            }
        }

        // Expenses for month
        $expenseRows = [];
        if ($db->tableExists('expenses')) {
            try {
                $expenseRows = $db->table('expenses e')
                    ->select('e.*, ec.name AS category_name')
                    ->join('expense_categories ec', 'ec.id = e.category_id', 'left')
                    ->groupStart()
                        ->where('e.created_by', $empId)
                        ->orWhere('e.paid_by', $empId)
                    ->groupEnd()
                    ->where('e.expense_date >=', $startDate)
                    ->where('e.expense_date <=', $endDate)
                    ->orderBy('e.expense_date', 'DESC')
                    ->get()
                    ->getResultArray();
            } catch (\Throwable $e) {
                $expenseRows = [];
            }
        }

        $totalClaimed = 0.0;
        $paidClaimed  = 0.0;
        $unpaidClaimed = 0.0;
        $missingInvoices = 0;
        $expenseItems = [];
        foreach ($expenseRows as $ex) {
            $amt = (float) ($ex['amount'] ?? 0);
            $st  = strtolower((string) ($ex['status'] ?? 'pending'));
            $totalClaimed += $amt;
            if ($st === 'approved') {
                $paidClaimed += $amt;
            } elseif ($st === 'pending') {
                $unpaidClaimed += $amt;
            }
            if (empty($ex['attachment'])) {
                $missingInvoices++;
            }
            $expenseItems[] = [
                'title'    => $ex['title'] ?: ($ex['category_name'] ?: 'Expense'),
                'category' => $ex['category_name'] ?: 'General',
                'date'     => $ex['expense_date'],
                'amount'   => round($amt, 2),
                'status'   => ucfirst($st),
            ];
        }

        // Payroll + Account + Complaints + Geofence Events
        $payrollRow = null;
        if ($db->tableExists('payroll')) {
            try {
                $payrollRow = $db->table('payroll')
                    ->where('user_id', $empId)
                    ->where('month_year', $month)
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();
            } catch (\Throwable $e) {
                $payrollRow = null;
            }
        }

        $accountRow = null;
        if ($db->tableExists('account_detail')) {
            try {
                $accountRow = $db->table('account_detail')
                    ->where('user_id', $empId)
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();
            } catch (\Throwable $e) {
                $accountRow = null;
            }
        }

        $openComplaints = 0;
        if ($db->tableExists('complaints')) {
            try {
                $openComplaints = (int) $db->table('complaints')
                    ->where('user_id', $empId)
                    ->where('LOWER(status) !=', 'resolved')
                    ->countAllResults();
            } catch (\Throwable $e) {
                $openComplaints = 0;
            }
        }

        $geofenceEvents = [];
        if ($db->tableExists('geofence_events')) {
            try {
                $geofenceEvents = $db->table('geofence_events')
                    ->where('employee_id', $empId)
                    ->where('event_time >=', $startDate . ' 00:00:00')
                    ->where('event_time <=', $endDate . ' 23:59:59')
                    ->get()
                    ->getResultArray();
            } catch (\Throwable $e) {
                $geofenceEvents = [];
            }
        }

        $geofenceExitCount = 0;
        foreach ($geofenceEvents as $ge) {
            if (strtoupper((string) ($ge['event_type'] ?? '')) === 'EXIT') {
                $geofenceExitCount++;
            }
        }

        // Pre-pass day classification for sandwich detection and metrics
        $workingDaysCount   = 0;
        $presentDaysCount   = 0.0;
        $absentDaysCount    = 0;
        $extraDaysCount     = 0;
        $wfhDaysCount       = 0;
        $weekOffDaysCount   = 0;
        $holidayDaysCount   = 0;
        $leaveDaysCount     = 0;
        $sandwichDaysCount  = 0;
        $shortHoursDaysCount = 0;
        $lateInDays         = 0;
        $lateInTotalMinutes = 0;
        $earlyOutDays       = 0;
        $earlyOutTotalMinutes = 0;
        $missingOutCount    = 0;
        $totalPunches       = 0;
        $inRangePunches     = 0;
        $outRangePunches    = 0;
        $geofencedPunches   = 0;
        $regularizedDays    = 0;
        $elapsedDays        = 0;
        $totalProductiveMin = 0;
        $totalOvertimeMin   = 0;
        $totalGrossMin      = 0;

        $calendarDays  = [];
        $timelineRows  = [];
        $chartLabels   = [];
        $chartProdHrs  = [];
        $chartBreakHrs = [];
        $chartStdHrs   = [];
        $chartOtHrs    = [];

        $shiftStartSec = $this->hmsToSeconds($shiftStartStr);
        $shiftEndSec   = $this->hmsToSeconds($shiftEndStr);
        $shiftSpanSec  = max(1, $shiftEndSec - $shiftStartSec);

        // First collect raw presence/absence flags so sandwich leave checks work cleanly
        $dayMeta = [];
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $d         = sprintf('%04d-%02d-%02d', $yearNum, $monthNum, $day);
            $dayName   = strtolower(date('l', strtotime($d)));
            $isSatOff  = $this->isSaturdayOff($d, $rules);
            $dayWeeklyOff = \App\Controllers\api\WeeklyOffController::resolveForDate((int)$empId, $d, $empWeeklyOff === 'none' ? null : $empWeeklyOff);
            $isWeekOff = ($dayWeeklyOff !== 'none' && $dayName === $dayWeeklyOff) || $isSatOff;
            $holiday   = $holidayByDate[$d] ?? null;
            $hasAtt    = !empty($attByDate[$d]);
            $appLeave  = $approvedLeaveByDate[$d] ?? null;
            $pendLeave = $pendingLeaveByDate[$d] ?? null;

            $isPresentDay = false;
            if ($hasAtt) {
                foreach ($attByDate[$d] as $ar) {
                    $st = strtolower(trim((string) ($ar['status'] ?? '')));
                    if (!empty($ar['check_in_time']) || in_array($st, ['present', 'half_day', 'half-day', 'working', 'late'], true)) {
                        $isPresentDay = true;
                        break;
                    }
                }
            }

            $dayMeta[$day] = [
                'date'        => $d,
                'weekday'     => date('D', strtotime($d)),
                'is_week_off' => $isWeekOff,
                'holiday'     => $holiday,
                'is_present'  => $isPresentDay,
                'app_leave'   => $appLeave,
                'pend_leave'  => $pendLeave,
                'is_future'   => ($d > $today),
            ];
        }

        // Day-by-day processing
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $meta      = $dayMeta[$day];
            $d         = $meta['date'];
            $isWeekOff = $meta['is_week_off'];
            $holiday   = $meta['holiday'];
            $isPresent = $meta['is_present'];
            $appLeave  = $meta['app_leave'];
            $pendLeave = $meta['pend_leave'];
            $isFuture  = $meta['is_future'];

            if ($isWeekOff) {
                $weekOffDaysCount++;
            }
            if ($holiday !== null) {
                $holidayDaysCount++;
            }
            if (!$isWeekOff && $holiday === null) {
                $workingDaysCount++;
            }
            if (!$isFuture) {
                $elapsedDays++;
            }

            // Sandwich detection: Week Off or Holiday between two non-present leave/absent days
            $isSandwich = false;
            if ($sandwichEnabled && ($isWeekOff || $holiday !== null) && !$isPresent && !$isFuture) {
                $prevBad = ($day > 1) && !$dayMeta[$day - 1]['is_present'] && !$dayMeta[$day - 1]['is_week_off'] && $dayMeta[$day - 1]['holiday'] === null && !$dayMeta[$day - 1]['is_future'];
                $nextBad = ($day < $daysInMonth) && !$dayMeta[$day + 1]['is_present'] && !$dayMeta[$day + 1]['is_week_off'] && $dayMeta[$day + 1]['holiday'] === null && !$dayMeta[$day + 1]['is_future'];
                if ($prevBad && $nextBad) {
                    $isSandwich = true;
                    $sandwichDaysCount++;
                }
            }

            $records         = $attByDate[$d] ?? [];
            $firstIn         = null;
            $lastOut         = null;
            $dayGrossSec     = 0;
            $dayBreakSec     = 0;
            $dayProdSec      = 0;
            $dayOtSec        = 0;
            $dayIsLate       = false;
            $dayLateMin      = 0;
            $dayIsEarlyOut   = false;
            $dayEarlyOutMin  = 0;
            $dayMissingOut   = false;
            $hasOpenPunch    = false;
            $dayMethodKey    = 'web';
            $dayMethodLabel  = 'Web Portal';
            $dayIsWfh        = false;
            $dayRawStatus    = '';

            if ($isPresent && !empty($records)) {
                $totalPunches++;
                foreach ($records as $rec) {
                    $st = strtolower(trim((string) ($rec['status'] ?? '')));
                    if ($st === 'present' || $st === 'working') {
                        $dayRawStatus = 'present';
                    } elseif (($st === 'half_day' || $st === 'half-day') && $dayRawStatus !== 'present') {
                        $dayRawStatus = 'half_day';
                    } elseif ($dayRawStatus === '') {
                        $dayRawStatus = $st;
                    }
                    if (!empty($rec['check_in_time'])) {
                        if ($firstIn === null || $rec['check_in_time'] < $firstIn) {
                            $firstIn = $rec['check_in_time'];
                        }
                        if (empty($rec['check_out_time'])) {
                            $hasOpenPunch = true;
                        }
                    }
                    if (!empty($rec['check_out_time'])) {
                        if ($lastOut === null || $rec['check_out_time'] > $lastOut) {
                            $lastOut = $rec['check_out_time'];
                        }
                    }

                    $ciSec = !empty($rec['check_in_time']) ? $this->hmsToSeconds($rec['check_in_time']) : null;
                    $coSec = !empty($rec['check_out_time']) ? $this->hmsToSeconds($rec['check_out_time']) : null;

                    if ($ciSec !== null && $coSec !== null && $coSec >= $ciSec) {
                        $rawSeg = $coSec - $ciSec;
                        $dayGrossSec += $rawSeg;
                        $storedWork = $this->hmsToSeconds($rec['work_hours'] ?? null);
                        if ($storedWork > 0 && $storedWork <= $rawSeg) {
                            $dayProdSec += $storedWork;
                        } else {
                            $segBreak = (!empty($rec['lunch_duration_seconds']) && (int) $rec['lunch_duration_seconds'] > 0)
                                ? (int) $rec['lunch_duration_seconds']
                                : ($rawSeg >= 18000 ? $defaultBreakSec : 0);
                            $dayProdSec += max(0, $rawSeg - $segBreak);
                        }
                    } elseif ($ciSec !== null && $coSec === null && $d === $today) {
                        $tz = new \DateTimeZone('Asia/Kolkata');
                        $ciDt = new \DateTime($d . ' ' . $rec['check_in_time'], $tz);
                        $nowDt = new \DateTime('now', $tz);
                        $activeSec = max(0, $nowDt->getTimestamp() - $ciDt->getTimestamp());
                        $dayGrossSec += $activeSec;
                        $dayProdSec += max(0, $activeSec - (int) ($rec['lunch_duration_seconds'] ?? 0));
                    }

                    if (!empty($rec['lunch_duration_seconds']) && (int) $rec['lunch_duration_seconds'] > 0) {
                        $dayBreakSec += (int) $rec['lunch_duration_seconds'];
                    } elseif (!empty($rec['meal_break']) && $dayGrossSec >= 18000) {
                        $dayBreakSec += $this->hmsToSeconds($rec['meal_break']);
                    }

                    $dayOtSec += $this->hmsToSeconds($rec['overtime'] ?? null);

                    if ((int) ($rec['is_late'] ?? 0) === 1 || (int) ($rec['late_minutes'] ?? 0) > 0) {
                        $dayIsLate = true;
                        $dayLateMin = max($dayLateMin, (int) ($rec['late_minutes'] ?? 0));
                    }

                    // Source detection
                    [$mKey, $mLabel] = $this->detectSource($rec);
                    $dayMethodKey = $mKey;
                    $dayMethodLabel = $mLabel;

                    // Geofence / WFH detection
                    $locInfo = strtolower((string) ($emp['working_location'] ?? '') . ' ' . ($rec['checkin_method'] ?? '') . ' ' . ($rec['location_address'] ?? ''));
                    if (str_contains($locInfo, 'remote') || str_contains($locInfo, 'wfh') || str_contains($locInfo, 'work from home')) {
                        $dayIsWfh = true;
                    }

                    $pLat = $rec['check_in_latitude'] ?? $rec['latitude'] ?? null;
                    $pLng = $rec['check_in_longitude'] ?? $rec['longitude'] ?? null;
                    if (is_numeric($pLat) && is_numeric($pLng) && $officeLat !== null && $officeLng !== null) {
                        $geofencedPunches++;
                        $dist = $this->haversineMeters((float) $pLat, (float) $pLng, $officeLat, $officeLng);
                        if ($dist <= $officeRadius) {
                            $inRangePunches++;
                        } else {
                            $outRangePunches++;
                        }
                    }
                }

                // Compute late minutes from shift start if not already stored
                if (!$dayIsLate && $firstIn !== null) {
                    $fiSec = $this->hmsToSeconds($firstIn);
                    if ($fiSec > ($shiftStartSec + ($graceMinutes * 60))) {
                        $dayIsLate = true;
                        $dayLateMin = (int) floor(($fiSec - $shiftStartSec) / 60);
                    }
                }
                if ($dayIsLate) {
                    $lateInDays++;
                    $lateInTotalMinutes += $dayLateMin;
                }

                // Missing punch out if past date and any session had no checkout
                if ($hasOpenPunch && $d < $today) {
                    $dayMissingOut = true;
                    $missingOutCount++;
                }

                // Early out check
                if ($lastOut !== null && !$isWeekOff && $holiday === null) {
                    $loSec = $this->hmsToSeconds($lastOut);
                    if ($loSec > 0 && $loSec < $shiftEndSec) {
                        $diffMin = (int) floor(($shiftEndSec - $loSec) / 60);
                        if ($diffMin >= 5) {
                            $dayIsEarlyOut = true;
                            $dayEarlyOutMin = $diffMin;
                            $earlyOutDays++;
                            $earlyOutTotalMinutes += $diffMin;
                        }
                    }
                }

                // Derive extra overtime if productive > stdMinutesDay and stored OT was 0
                if ($dayOtSec === 0 && $dayProdSec > ($stdMinutesDay * 60)) {
                    $dayOtSec = $dayProdSec - ($stdMinutesDay * 60);
                }

                // Derive short hours
                $dayShortSec = 0;
                if (!$isWeekOff && $holiday === null && $lastOut !== null && $dayProdSec > 0 && $dayProdSec < ($stdMinutesDay * 60)) {
                    $dayShortSec = ($stdMinutesDay * 60) - $dayProdSec;
                    if ($dayShortSec >= 900) { // >= 15 min shortfall
                        $shortHoursDaysCount++;
                    }
                }

                // Determine status bucket
                if ($holiday !== null) {
                    $calStatus = 'present_holiday';
                    $calLabel  = 'Present on Holiday';
                    $extraDaysCount++;
                    $presentDaysCount += 1.0;
                } elseif ($isWeekOff) {
                    $calStatus = 'present_wo';
                    $calLabel  = 'Present on WO';
                    $extraDaysCount++;
                    $presentDaysCount += 1.0;
                } elseif ($dayRawStatus === 'half_day' || $dayRawStatus === 'half-day') {
                    $calStatus = 'half_day';
                    $calLabel  = 'Present (Half Day)';
                    $presentDaysCount += 0.5;
                } elseif ($dayIsWfh) {
                    $calStatus = 'wfh';
                    $calLabel  = 'Work from home';
                    $wfhDaysCount++;
                    $presentDaysCount += 1.0;
                } else {
                    $calStatus = 'present';
                    $calLabel  = 'Present';
                    $presentDaysCount += 1.0;
                }

                if (!$dayMissingOut && !$isFuture) {
                    $regularizedDays++;
                }

                $totalProductiveMin += (int) round($dayProdSec / 60);
                $totalOvertimeMin   += (int) round($dayOtSec / 60);
                $totalGrossMin      += (int) round($dayGrossSec / 60);
            } else {
                $dayShortSec = 0;
                if ($isSandwich) {
                    $calStatus = 'sandwich';
                    $calLabel  = 'Sandwich';
                } elseif ($appLeave !== null) {
                    $calStatus = 'leave';
                    $calLabel  = 'Leave';
                    $leaveDaysCount++;
                    if (!$isFuture) {
                        $regularizedDays++;
                    }
                } elseif ($pendLeave !== null) {
                    $calStatus = 'pending';
                    $calLabel  = 'Pending';
                } elseif ($holiday !== null) {
                    $calStatus = 'holiday';
                    $calLabel  = 'Holiday';
                    if (!$isFuture) {
                        $regularizedDays++;
                    }
                } elseif ($isWeekOff) {
                    $calStatus = 'week_off';
                    $calLabel  = 'Week Off';
                    if (!$isFuture) {
                        $regularizedDays++;
                    }
                } elseif ($isFuture) {
                    $calStatus = 'future';
                    $calLabel  = 'Upcoming';
                } else {
                    $calStatus = 'absent';
                    $calLabel  = 'Absent';
                    $absentDaysCount++;
                }
            }

            $flags = [];
            if ($dayIsLate) $flags[] = 'late';
            if ($dayIsEarlyOut) $flags[] = 'early_out';
            if ($isWeekOff) $flags[] = 'week_off';
            if ($holiday !== null) $flags[] = 'holiday';
            if ($appLeave !== null) $flags[] = 'leave';
            if ($dayMissingOut) $flags[] = 'missing_out';
            if ($pendLeave !== null) $flags[] = 'pending';
            if ($isSandwich) $flags[] = 'sandwich';

            // Timeline geometry on 09:00 .. 21:00 axis (12 hours = 43200s)
            $axisStart = 9 * 3600;
            $axisEnd   = 21 * 3600;
            $axisSpan  = $axisEnd - $axisStart;
            $barStartPct = 0.0;
            $barWidthPct = 0.0;
            $stdPct      = 0.0;
            $otPct       = 0.0;

            if ($isPresent && $firstIn !== null) {
                $fiSec = $this->hmsToSeconds($firstIn);
                $loSec = $lastOut !== null ? $this->hmsToSeconds($lastOut) : min($axisEnd, $fiSec + $dayProdSec);
                $clampedStart = max($axisStart, min($axisEnd, $fiSec));
                $clampedEnd   = max($clampedStart + 900, min($axisEnd, $loSec));
                $barStartPct  = round((($clampedStart - $axisStart) / $axisSpan) * 100, 2);
                $barWidthPct  = round((($clampedEnd - $clampedStart) / $axisSpan) * 100, 2);

                if ($dayOtSec > 0 && $dayGrossSec > 0) {
                    $otRatio = min(0.45, $dayOtSec / max($dayGrossSec, 1));
                    $otPct   = round($otRatio * 100, 1);
                    $stdPct  = round(100 - $otPct, 1);
                } else {
                    $stdPct = 100.0;
                }
            }

            $otOrShortMin = 0;
            $otOrShortType = 'neutral';
            if ($dayOtSec > 0) {
                $otOrShortMin = (int) round($dayOtSec / 60);
                $otOrShortType = 'ot';
            } elseif ($dayShortSec > 0 && !$isWeekOff && $holiday === null && $isPresent) {
                $otOrShortMin = (int) round($dayShortSec / 60);
                $otOrShortType = 'short';
            }

            $calendarDays[] = [
                'day'          => $day,
                'date'         => $d,
                'weekday'      => $meta['weekday'],
                'status'       => $calStatus,
                'label'        => $calLabel,
                'check_in'     => $firstIn ? date('h:i A', strtotime($firstIn)) : null,
                'check_out'    => $lastOut ? date('h:i A', strtotime($lastOut)) : null,
                'work_hours'   => $this->formatMinutesShort((int) round($dayProdSec / 60)),
                'holiday_name' => $holiday,
                'leave_reason' => $appLeave['leave_type_name'] ?? ($pendLeave['leave_type_name'] ?? null),
            ];

            $timelineRows[] = [
                'day'            => $day,
                'day_padded'     => sprintf('%02d', $day),
                'date'           => $d,
                'weekday'        => $meta['weekday'],
                'status'         => $calStatus,
                'status_label'   => $calLabel,
                'is_present'     => $isPresent,
                'is_sandwich'    => $isSandwich,
                'is_week_off'    => $isWeekOff,
                'holiday_name'   => $holiday,
                'leave_name'     => $appLeave['leave_type_name'] ?? null,
                'check_in'       => $firstIn ? date('h:i A', strtotime($firstIn)) : null,
                'check_out'      => $lastOut ? date('h:i A', strtotime($lastOut)) : null,
                'bar_start_pct'  => $barStartPct,
                'bar_width_pct'  => $barWidthPct,
                'std_pct'        => $stdPct,
                'ot_pct'         => $otPct,
                'is_short'       => ($otOrShortType === 'short'),
                'is_missing_out' => $dayMissingOut,
                'source_key'     => $dayMethodKey,
                'source_label'   => $dayMethodLabel,
                'gross_fmt'      => $this->formatMinutesShort((int) round($dayGrossSec / 60)),
                'productive_fmt' => $this->formatMinutesShort((int) round($dayProdSec / 60)),
                'ot_short_fmt'   => $otOrShortType === 'ot'
                    ? '+' . $this->formatMinutesShort($otOrShortMin)
                    : ($otOrShortType === 'short' ? '-' . $this->formatMinutesShort($otOrShortMin) : '0M'),
                'ot_short_type'  => $otOrShortType,
                'flags'          => $flags,
            ];

            // Chart series
            $prodH  = round($dayProdSec / 3600, 2);
            $brkH   = round($dayBreakSec / 3600, 2);
            $otH    = round($dayOtSec / 3600, 2);
            $stdH   = round(max(0, min($stdHoursDay, ($dayProdSec / 3600) - $otH)), 2);

            $chartLabels[]   = (string) $day;
            $chartProdHrs[]  = $prodH;
            $chartBreakHrs[] = $brkH;
            $chartStdHrs[]   = $stdH;
            $chartOtHrs[]    = $otH;
        }

        // Aggregates & reconciliation
        $requiredMinutes = $workingDaysCount * $stdMinutesDay;
        $completionPct   = $requiredMinutes > 0 ? min(100, (int) round(($totalProductiveMin / $requiredMinutes) * 100)) : 0;
        $remainingMin    = max(0, $requiredMinutes - $totalProductiveMin);
        $paidLeaveMin    = (int) round($paidLeaveDaysCycle * $stdMinutesDay);
        $unpaidLeaveMin  = (int) round($unpaidLeaveDaysCycle * $stdMinutesDay);
        $adjustedDiffMin = ($totalProductiveMin + $paidLeaveMin) - $requiredMinutes;

        $elapsedWorkingDays = 0;
        foreach ($dayMeta as $dm) {
            if (!$dm['is_future'] && !$dm['is_week_off'] && $dm['holiday'] === null) {
                $elapsedWorkingDays++;
            }
        }
        $attendanceRate = $elapsedWorkingDays > 0
            ? round(min(100, ($presentDaysCount / $elapsedWorkingDays) * 100), 1)
            : 0.0;

        $regRate = $elapsedDays > 0 ? round(($regularizedDays / $elapsedDays) * 100, 1) : 100.0;
        $auditHealth = $regRate >= 90 ? 'Healthy' : ($regRate >= 70 ? 'Needs Review' : 'Action Required');

        $presentInt = max((int) round($presentDaysCount), 0);
        $lateRate = $presentInt > 0 ? round(($lateInDays / $presentInt) * 100, 1) : 0.0;
        $earlyOutRate = $presentInt > 0 ? round(($earlyOutDays / $presentInt) * 100, 1) : 0.0;
        $leaveRate = $workingDaysCount > 0 ? round(($leaveDaysCount / $workingDaysCount) * 100, 1) : 0.0;
        $missingRate = $totalPunches > 0 ? round(($missingOutCount / $totalPunches) * 100, 1) : 0.0;
        $closedPct = $totalPunches > 0 ? round((($totalPunches - $missingOutCount) / $totalPunches) * 100, 0) : 100;
        $avgDwellMin = $presentInt > 0 ? (int) round($totalProductiveMin / $presentInt) : 0;
        $avgLateMin  = $lateInDays > 0 ? ($lateInTotalMinutes / $lateInDays) : 0;
        $graceOk     = $avgLateMin <= $graceMinutes;

        // Live badge status
        $liveStatus = 'ACTIVE';
        if (in_array(strtolower((string) ($emp['emp_status'] ?? '')), ['inactive', 'resigned', 'fired', 'removed'], true)) {
            $liveStatus = 'INACTIVE';
        } elseif (!empty($attByDate[$today])) {
            $lastToday = end($attByDate[$today]);
            if (!empty($lastToday['check_in_time']) && empty($lastToday['check_out_time'])) {
                $liveStatus = 'ACTIVE SHIFT';
            } else {
                $liveStatus = 'SHIFT COMPLETED';
            }
        } elseif (isset($approvedLeaveByDate[$today])) {
            $liveStatus = 'ON LEAVE';
        }

        // Compliance & Payroll Deductions
        $dedCategories = [];
        $totalDeducted = 0.0;
        if ($payrollRow) {
            $dedMap = [
                'Salary Deduction'  => (float) ($payrollRow['salary_deduction'] ?? 0),
                'Tax Deduction'     => (float) ($payrollRow['tax_deduction'] ?? 0),
                'PF (Employee)'     => (float) ($payrollRow['pf_employee'] ?? 0),
                'ESIC (Employee)'   => (float) ($payrollRow['esic_employee'] ?? 0),
                'Professional Tax'  => (float) ($payrollRow['pt_amount'] ?? 0),
            ];
            foreach ($dedMap as $label => $val) {
                if ($val > 0) {
                    $totalDeducted += $val;
                    $dedCategories[] = ['label' => $label, 'amount' => round($val, 2)];
                }
            }
        }
        $payrollPaid = $payrollRow && strtolower((string) ($payrollRow['payment_status'] ?? '')) === 'paid';
        $paidDeducted = $payrollPaid ? $totalDeducted : 0.0;
        $unpaidDeducted = $payrollPaid ? 0.0 : $totalDeducted;
        $breaches = $lateInDays + $missingOutCount + $openComplaints;

        // Telematics / Geofence stats
        $strikeRate = $totalPunches > 0 && $geofencedPunches > 0
            ? round(($inRangePunches / $geofencedPunches) * 100, 1)
            : ($totalPunches > 0 ? 100.0 : 0.0);

        $fullName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? '')) ?: ($emp['username'] ?? 'Employee');

        return $this->respond([
            'status' => true,
            'data'   => [
                'month'       => $month,
                'month_label' => date('F Y', strtotime($startDate)),
                'month_short' => date('M Y', strtotime($startDate)),
                'shift_label' => date('h:i A', strtotime($shiftStartStr)) . ' – ' . date('h:i A', strtotime($shiftEndStr)),
                'profile'     => [
                    'id'              => (int) $emp['id'],
                    'name'            => $fullName,
                    'emp_code'        => $emp['emp_code'] ?: ('EMP-' . $emp['id']),
                    'designation'     => $emp['designation_name'] ?: ucfirst(str_replace('_', ' ', (string) ($emp['role'] ?? 'Staff'))),
                    'department'      => $emp['department_name'] ?: 'General',
                    'branch_name'     => $emp['branch_name'] ?: 'Head Office',
                    'deployment_mode' => $emp['working_location'] ?: ($emp['department_name'] ?: 'On-Site'),
                    'live_status'     => $liveStatus,
                    'avatar'          => getUserProfileImage($emp['profile_image'] ?? null),
                    'shift_start'     => date('h:i A', strtotime($shiftStartStr)),
                    'shift_end'       => date('h:i A', strtotime($shiftEndStr)),
                    'shift_badge'     => date('g A', strtotime($shiftStartStr)) . ' TO ' . date('g A', strtotime($shiftEndStr)),
                    'manager'         => $manager,
                ],
                'quota' => [
                    'completion_pct' => $completionPct,
                    'status_label'   => $completionPct >= 100 ? 'completed' : 'in progress',
                    'required_hours' => (int) round($requiredMinutes / 60),
                    'logged_hhmm'    => $this->formatMinutesColon($totalProductiveMin),
                ],
                'day_summary' => [
                    'working_days'    => $workingDaysCount,
                    'present_days'    => round($presentDaysCount, 1),
                    'absent_days'     => $absentDaysCount,
                    'extra_days'      => $extraDaysCount,
                    'wfh_days'        => $wfhDaysCount,
                    'attendance_rate' => $attendanceRate,
                ],
                'surplus' => [
                    'extra_fmt'              => $this->formatMinutesShort($totalOvertimeMin),
                    'remaining_fmt'          => $this->formatMinutesShort($remainingMin, true),
                    'adjusted_remaining_fmt' => ($adjustedDiffMin < 0 ? '-' : ($adjustedDiffMin > 0 ? '+' : '')) . $this->formatMinutesShort(abs($adjustedDiffMin), true),
                    'total_present_fmt'      => $this->formatMinutesShort($totalProductiveMin),
                    'unpaid_leave_hours'     => round($unpaidLeaveMin / 60, 1),
                    'paid_leave_hours'       => round($paidLeaveMin / 60, 1),
                ],
                'signals' => [
                    'audit_health'      => $auditHealth,
                    'reg_rate'          => $regRate,
                    'avg_dwell_hhmm'    => $this->formatMinutesColon($avgDwellMin),
                    'grace_ok'          => $graceOk,
                    'grace_minutes'     => $graceMinutes,
                    'late_in'           => ['days' => $lateInDays, 'rate' => $lateRate, 'minutes' => $lateInTotalMinutes, 'base' => $presentInt],
                    'early_out'         => ['days' => $earlyOutDays, 'rate' => $earlyOutRate, 'minutes' => $earlyOutTotalMinutes, 'base' => $presentInt],
                    'short_sandwich'    => ['days' => $sandwichDaysCount + $shortHoursDaysCount, 'sandwich' => $sandwichDaysCount, 'short' => $shortHoursDaysCount],
                    'week_offs'         => ['days' => $weekOffDaysCount],
                    'holidays'          => ['days' => $holidayDaysCount, 'titles' => array_values($holidayByDate)],
                    'leaves'            => ['days' => $leaveDaysCount, 'paid_days' => round($paidLeaveDaysCycle, 1), 'rate' => $leaveRate, 'hours' => round(($paidLeaveMin + $unpaidLeaveMin) / 60, 1), 'base' => $workingDaysCount],
                    'missing_punch_out' => ['count' => $missingOutCount, 'rate' => $missingRate, 'closed_pct' => $closedPct, 'total_punches' => $totalPunches],
                    'approval_queue'    => ['pending' => $pendingLeaveReqCount, 'rejected' => $rejectedLeaveReqCount],
                ],
                'calendar' => [
                    'days'          => $calendarDays,
                    'first_weekday' => (int) date('N', strtotime($startDate)), // 1 (Mon) .. 7 (Sun)
                    'total_days'    => $daysInMonth,
                    'week_off_days' => $weekOffDaysCount,
                    'present_days'  => round($presentDaysCount, 1),
                    'holiday_days'  => $holidayDaysCount,
                ],
                'timeline' => $timelineRows,
                'ledger'   => [
                    'leaves' => [
                        'taken_count'   => $approvedLeaveReqCount,
                        'taken_days'    => round($takenLeaveDaysCycle, 2),
                        'pending_count' => $pendingLeaveReqCount,
                        'pending_days'  => round($pendingLeaveDaysCycle, 2),
                        'breakdown'     => array_values($leaveBreakdownMap),
                        'comp_off'      => [
                            'earned'    => (float) ($compOffRow['earned_days'] ?? 0),
                            'used'      => (float) ($compOffRow['used_days'] ?? 0),
                            'remaining' => (float) ($compOffRow['remaining_days'] ?? 0),
                        ],
                    ],
                    'expenses' => [
                        'total_claimed'    => round($totalClaimed, 2),
                        'paid_amount'      => round($paidClaimed, 2),
                        'unpaid_amount'    => round($unpaidClaimed, 2),
                        'missing_invoices' => $missingInvoices,
                        'items'            => $expenseItems,
                    ],
                    'loans' => [
                        'sanctioned'      => 0.00,
                        'active_count'    => 0,
                        'monthly_emi'     => 0.00,
                        'on_time_pct'     => 0,
                        'tenure_text'     => 'EMI 0 of 0',
                        'outstanding_bal' => 0.00,
                        'principal_paid'  => 0.00,
                        'interest_rate'   => '0.0% (Company)',
                        'payroll_status'  => $payrollRow ? ucfirst((string) $payrollRow['payment_status']) : 'Autodeduct Clean',
                    ],
                    'advance' => [
                        'total_imprest'   => 0.00,
                        'recovered'       => 0.00,
                        'balance'         => 0.00,
                        'advance_salary'  => 0.00,
                        'advance_expense' => 0.00,
                        'salary_recovery' => 0.00,
                        'return_expense'  => 0.00,
                        'disbursed_via'   => $payrollRow['bank_name'] ?? ($accountRow['bank_name'] ?? '-'),
                    ],
                ],
                'telematics' => [
                    'strike_rate'       => $strikeRate,
                    'in_range_count'    => $inRangePunches,
                    'out_of_range'      => $outRangePunches,
                    'total_punches'     => $totalPunches,
                    'geofenced_punches' => $geofencedPunches,
                    'geofence_exits'    => $geofenceExitCount,
                    'orders_count'      => 0,
                    'orders_value'      => 0.00,
                    'territory'         => $emp['branch_name'] ?: 'No Territory Beat',
                    'total_km'          => 0.0,
                    'odo_delta'         => 0.0,
                ],
                'compliance' => [
                    'total_deducted'  => round($totalDeducted, 2),
                    'paid_deducted'   => round($paidDeducted, 2),
                    'unpaid_deducted' => round($unpaidDeducted, 2),
                    'breaches'        => $breaches,
                    'applied_count'   => count($dedCategories),
                    'categories'      => $dedCategories,
                    'active_flags'    => $openComplaints,
                    'month_short'     => date('M', strtotime($startDate)),
                ],
                'charts' => [
                    'labels'           => $chartLabels,
                    'productive_hours' => $chartProdHrs,
                    'break_hours'      => $chartBreakHrs,
                    'standard_hours'   => $chartStdHrs,
                    'overtime_hours'   => $chartOtHrs,
                ],
            ],
        ]);
    }

    private function getScopedEmployees($db, $user, string $role, int $userId): array
    {
        $builder = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) AS dept_id, ui.firstname, ui.lastname, ui.employee_id AS emp_code, des.designation_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'inner')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)");

        if ($role === 'employee') {
            $builder->where('u.id', $userId);
        } elseif ($role === 'department_manager') {
            $mgr = $db->table('users u2')
                ->select('COALESCE(u2.department_id, ui2.department_id) AS dept_id')
                ->join('user_info ui2', 'ui2.user_id = u2.id', 'left')
                ->where('u2.id', $userId)
                ->get()
                ->getRowArray();
            if (!empty($mgr['dept_id'])) {
                $builder->where('COALESCE(u.department_id, ui.department_id)', (int) $mgr['dept_id']);
            } else {
                $builder->where('u.id', $userId);
            }
        } elseif ($role === 'branch_admin') {
            $bId = $this->authService->getBranchId();
            if (!empty($bId)) {
                $builder->where('u.branch_id', (int) $bId);
            }
        } elseif (in_array($role, ['admin', 'global_hr', 'hr'], true)) {
            $activeBranch = session()->get('admin_active_branch');
            if (!empty($activeBranch)) {
                $builder->where('u.branch_id', (int) $activeBranch);
            }
        }

        return $builder->orderBy('ui.firstname', 'ASC')->get()->getResultArray();
    }

    private function resolveRules($db, int $branchId): array
    {
        if ($branchId > 0) {
            $br = $db->table('branch_rules')->where('branch_id', $branchId)->get()->getRowArray();
            if ($br) {
                return $br;
            }
        }
        $defaultBr = $db->table('branch_rules')->where('branch_id', 0)->get()->getRowArray();
        if ($defaultBr) {
            return $defaultBr;
        }
        return $db->table('company_rules')->orderBy('id', 'DESC')->get()->getRowArray() ?: [];
    }

    private function resolveReportingManager($db, array $emp): array
    {
        $empId = (int) ($emp['id'] ?? 0);
        $mgrId = (int) ($emp['dept_manager_id'] ?? 0);

        if ($mgrId > 0 && $mgrId !== $empId) {
            $row = $this->fetchManagerInfo($db, $mgrId);
            if ($row) {
                return $row;
            }
        }

        if (!empty($emp['branch_id'])) {
            $ba = $db->table('users')
                ->select('id')
                ->where('branch_id', (int) $emp['branch_id'])
                ->where('role', 'branch_admin')
                ->where('is_deleted', 0)
                ->where('id !=', $empId)
                ->get()
                ->getRowArray();
            if ($ba) {
                $row = $this->fetchManagerInfo($db, (int) $ba['id']);
                if ($row) {
                    return $row;
                }
            }
        }

        return [
            'name'        => 'Not Assigned',
            'designation' => 'Management',
            'initials'    => 'NA',
        ];
    }

    private function fetchManagerInfo($db, int $mgrId): ?array
    {
        $row = $db->table('users u')
            ->select('u.role, u.username, ui.firstname, ui.lastname, des.designation_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->where('u.id', $mgrId)
            ->where('u.is_deleted', 0)
            ->get()
            ->getRowArray();

        if (!$row) {
            return null;
        }
        $name = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? '')) ?: ($row['username'] ?? 'Manager');
        $parts = preg_split('/\s+/', trim($name));
        $initials = strtoupper(substr($parts[0] ?? 'M', 0, 1) . substr($parts[1] ?? ($parts[0][1] ?? ''), 0, 1));
        return [
            'name'        => $name,
            'designation' => $row['designation_name'] ?: ucwords(str_replace('_', ' ', (string) ($row['role'] ?? 'Manager'))),
            'initials'    => $initials ?: 'MG',
        ];
    }

    private function isSaturdayOff(string $date, array $rules): bool
    {
        if ((int) date('w', strtotime($date)) !== 6) {
            return false;
        }
        if (empty($rules['saturday_off_enabled'])) {
            return false;
        }
        $type = strtolower((string) ($rules['saturday_off_type'] ?? ''));
        if ($type === 'all') {
            return true;
        }
        $pattern = array_filter(array_map('intval', explode(',', (string) ($rules['saturday_off_pattern'] ?? ''))));
        if (empty($pattern)) {
            return false;
        }
        $dayOfMonth = (int) date('j', strtotime($date));
        $weekOfMonth = (int) ceil($dayOfMonth / 7);
        return in_array($weekOfMonth, $pattern, true);
    }

    private function detectSource(array $rec): array
    {
        $method = strtolower(trim((string) ($rec['checkin_method'] ?? '')));
        $dev    = strtolower(trim((string) ($rec['device_info'] ?? '')));
        $combo  = $method . ' ' . $dev;

        if (str_contains($combo, 'face')) {
            return ['face', 'FaceApp'];
        }
        if (str_contains($combo, 'biometric')) {
            return ['biometric', 'Biometric'];
        }
        if (str_contains($combo, 'bulk')) {
            return ['bulk', 'Bulk Upload'];
        }
        if (str_contains($combo, 'admin')) {
            return ['admin', 'Admin'];
        }
        if (str_contains($combo, 'mobile') || str_contains($combo, 'android') || str_contains($combo, 'iphone')) {
            return ['mobile', 'Mobile App'];
        }
        return ['web', 'Web Portal'];
    }

    private function haversineMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $r = 6371000.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * (sin($dLon / 2) ** 2);
        return $r * (2 * atan2(sqrt($a), sqrt(max(0.0, 1 - $a))));
    }

    private function hmsToSeconds(?string $timeStr): int
    {
        if (empty($timeStr) || $timeStr === '00:00:00') {
            return 0;
        }
        if (is_numeric($timeStr)) {
            return (int) round(((float) $timeStr) * 3600);
        }
        $parts = array_map('intval', explode(':', $timeStr));
        return (($parts[0] ?? 0) * 3600) + (($parts[1] ?? 0) * 60) + ($parts[2] ?? 0);
    }

    private function formatMinutesShort(int $minutes, bool $padZeroHours = false): string
    {
        if ($minutes <= 0) {
            return $padZeroHours ? '0H 00M' : '0M';
        }
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        if ($h > 0 || $padZeroHours) {
            return sprintf('%dH %02dM', $h, $m);
        }
        return $m . 'M';
    }

    private function formatMinutesColon(int $minutes): string
    {
        $minutes = max(0, $minutes);
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }

    private function countCalendarDays(string $startDate, string $endDate): int
    {
        $s = strtotime($startDate);
        $e = strtotime($endDate);
        if (!$s || !$e || $e < $s) {
            return 0;
        }
        return (int) floor(($e - $s) / 86400) + 1;
    }

    private function emptyPayload(string $month): array
    {
        $ts = strtotime($month . '-01') ?: time();
        $daysInMonth = (int) date('t', $ts);
        return [
            'month'       => $month,
            'month_label' => date('F Y', $ts),
            'month_short' => date('M Y', $ts),
            'shift_label' => '09:00 AM – 06:00 PM',
            'profile'     => [
                'id' => 0, 'name' => 'No Employee Selected', 'emp_code' => '-', 'designation' => '-',
                'department' => '-', 'branch_name' => '-', 'deployment_mode' => '-', 'live_status' => 'ACTIVE',
                'avatar' => getDefaultProfileImage(), 'shift_start' => '09:00 AM', 'shift_end' => '06:00 PM',
                'shift_badge' => '9 AM TO 6 PM', 'manager' => ['name' => 'Not Assigned', 'designation' => '-', 'initials' => 'NA'],
            ],
            'quota'       => ['completion_pct' => 0, 'status_label' => 'in progress', 'required_hours' => 0, 'logged_hhmm' => '00:00'],
            'day_summary' => ['working_days' => 0, 'present_days' => 0, 'absent_days' => 0, 'extra_days' => 0, 'wfh_days' => 0, 'attendance_rate' => 0],
            'surplus'     => ['extra_fmt' => '0M', 'remaining_fmt' => '0H 00M', 'adjusted_remaining_fmt' => '0H 00M', 'total_present_fmt' => '0M', 'unpaid_leave_hours' => 0, 'paid_leave_hours' => 0],
            'signals'     => [
                'audit_health' => 'Healthy', 'reg_rate' => 100, 'avg_dwell_hhmm' => '00:00', 'grace_ok' => true, 'grace_minutes' => 10,
                'late_in' => ['days' => 0, 'rate' => 0, 'minutes' => 0, 'base' => 0],
                'early_out' => ['days' => 0, 'rate' => 0, 'minutes' => 0, 'base' => 0],
                'short_sandwich' => ['days' => 0, 'sandwich' => 0, 'short' => 0],
                'week_offs' => ['days' => 0], 'holidays' => ['days' => 0, 'titles' => []],
                'leaves' => ['days' => 0, 'paid_days' => 0, 'rate' => 0, 'hours' => 0, 'base' => 0],
                'missing_punch_out' => ['count' => 0, 'rate' => 0, 'closed_pct' => 100, 'total_punches' => 0],
                'approval_queue' => ['pending' => 0, 'rejected' => 0],
            ],
            'calendar'    => ['days' => [], 'first_weekday' => 1, 'total_days' => $daysInMonth, 'week_off_days' => 0, 'present_days' => 0, 'holiday_days' => 0],
            'timeline'    => [],
            'ledger'      => [
                'leaves'   => ['taken_count' => 0, 'taken_days' => 0, 'pending_count' => 0, 'pending_days' => 0, 'breakdown' => [], 'comp_off' => ['earned' => 0, 'used' => 0, 'remaining' => 0]],
                'expenses' => ['total_claimed' => 0, 'paid_amount' => 0, 'unpaid_amount' => 0, 'missing_invoices' => 0, 'items' => []],
                'loans'    => ['sanctioned' => 0, 'active_count' => 0, 'monthly_emi' => 0, 'on_time_pct' => 0, 'tenure_text' => 'EMI 0 of 0', 'outstanding_bal' => 0, 'principal_paid' => 0, 'interest_rate' => '0.0% (Company)', 'payroll_status' => 'Autodeduct Clean'],
                'advance'  => ['total_imprest' => 0, 'recovered' => 0, 'balance' => 0, 'advance_salary' => 0, 'advance_expense' => 0, 'salary_recovery' => 0, 'return_expense' => 0, 'disbursed_via' => '-'],
            ],
            'telematics'  => ['strike_rate' => 0, 'in_range_count' => 0, 'out_of_range' => 0, 'total_punches' => 0, 'geofenced_punches' => 0, 'geofence_exits' => 0, 'orders_count' => 0, 'orders_value' => 0, 'territory' => 'No Territory Beat', 'total_km' => 0, 'odo_delta' => 0],
            'compliance'  => ['total_deducted' => 0, 'paid_deducted' => 0, 'unpaid_deducted' => 0, 'breaches' => 0, 'applied_count' => 0, 'categories' => [], 'active_flags' => 0, 'month_short' => date('M', $ts)],
            'charts'      => ['labels' => range(1, $daysInMonth), 'productive_hours' => array_fill(0, $daysInMonth, 0), 'break_hours' => array_fill(0, $daysInMonth, 0), 'standard_hours' => array_fill(0, $daysInMonth, 0), 'overtime_hours' => array_fill(0, $daysInMonth, 0)],
        ];
    }
}
