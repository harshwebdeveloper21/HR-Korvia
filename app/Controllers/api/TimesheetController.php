<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class TimesheetController extends ResourceController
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
        if (!in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager', 'employee'], true)) {
            return false;
        }
        return $user;
    }

    /**
     * GET /timesheet | GET /employee-timesheet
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
        if ($selectedEmpId <= 0) {
            foreach ($employees as $emp) {
                if ((int) $emp['id'] === $userId) {
                    $selectedEmpId = $userId;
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

        \App\Models\LeaveGroupModel::ensureTablesExist();
        $groupInfo = ($selectedEmpId > 0)
            ? (new \App\Models\EmployeeLeaveBalanceModel())->getEmployeeGroupLeaveTypes($selectedEmpId)
            : ['has_group' => false, 'items' => []];
        $leaveTypes = [];
        if (!empty($groupInfo['has_group'])) {
            foreach ($groupInfo['items'] as $gItem) {
                $rem = (float) ($gItem['remaining_days'] ?? 0);
                $remText = rtrim(rtrim(number_format($rem, 2, '.', ''), '0'), '.');
                $leaveTypes[] = [
                    'id'         => (int) $gItem['leave_type_id'],
                    'leave_type' => $gItem['leave_type'] . ' (' . $remText . ' left)',
                ];
            }
        } else {
            $ltRows = $db->table('leave_type')->select('id, leave_type, number_of_leaves')->orderBy('leave_type', 'ASC')->get()->getResultArray();
            foreach ($ltRows as $ltRow) {
                $leaveTypes[] = [
                    'id'         => (int) $ltRow['id'],
                    'leave_type' => $ltRow['leave_type'],
                ];
            }
        }

        return view('employee/timesheet', [
            'employees'         => $employees,
            'selectedEmpId'     => $selectedEmpId,
            'defaultMonth'      => $month,
            'role'              => $role,
            'viewerUserId'      => $userId,
            'canSwitchEmployee' => ($role !== 'employee'),
            'leaveTypes'        => $leaveTypes,
        ]);
    }

    /**
     * GET /api/timesheet/data?employee_id=...&month=YYYY-MM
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

        $employees  = $this->getScopedEmployees($db, $user, $role, $userId);
        $allowedIds = array_map(static fn($e) => (int) $e['id'], $employees);

        $empId = (int) ($this->request->getGet('employee_id') ?? 0);
        if ($role === 'employee') {
            $empId = $userId;
        } elseif (!in_array($empId, $allowedIds, true)) {
            $empId = in_array($userId, $allowedIds, true) ? $userId : ($allowedIds[0] ?? 0);
        }

        $month = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        if ($empId <= 0) {
            return $this->respond(['status' => true, 'data' => $this->emptyPayload($month)]);
        }

        $emp = $db->table('users u')
            ->select('u.id, u.username, u.role, u.branch_id, ui.firstname, ui.lastname, ui.employee_id AS emp_code, ui.profile_image, ui.weekly_off, d.department_name, des.designation_name, b.name AS branch_name')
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

        $rules = $this->resolveRules($db, (int) ($emp['branch_id'] ?? 0));
        [$yearNum, $monthNum] = array_map('intval', explode('-', $month));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $monthNum, $yearNum);
        $startDate   = sprintf('%04d-%02d-01', $yearNum, $monthNum);
        $endDate     = sprintf('%04d-%02d-%02d', $yearNum, $monthNum, $daysInMonth);
        $today       = date('Y-m-d');

        $stdHoursDay = (float) ($rules['working_hours_per_day'] ?? 8.0);
        if ($stdHoursDay <= 0) {
            $stdHoursDay = 8.0;
        }
        $empWeeklyOff = !empty($emp['weekly_off'])
            ? strtolower(trim((string) $emp['weekly_off']))
            : (!empty($rules['sunday_off']) ? 'sunday' : 'none');

        // 1. Attendance records for selected month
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

        // 2. Leaves overlapping selected month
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
        $upcomingLeave       = null;
        foreach ($leaveRows as $lv) {
            $st      = strtolower(trim((string) ($lv['status'] ?? 'pending')));
            $lvStart = substr((string) $lv['start_date'], 0, 10);
            $lvEnd   = substr((string) $lv['end_date'], 0, 10);
            if ($st === 'approved') {
                $curTs = strtotime(max($startDate, $lvStart));
                $endTs = strtotime(min($endDate, $lvEnd));
                while ($curTs <= $endTs) {
                    $approvedLeaveByDate[date('Y-m-d', $curTs)] = $lv;
                    $curTs += 86400;
                }
                if ($lvEnd >= $today && $upcomingLeave === null) {
                    $daysCnt = max(1, (int) round((strtotime($lvEnd) - strtotime($lvStart)) / 86400) + 1);
                    $upcomingLeave = [
                        'start_date' => $lvStart,
                        'end_date'   => $lvEnd,
                        'label'      => date('d', strtotime($lvStart)) . ' – ' . date('d M', strtotime($lvEnd)),
                        'type'       => trim((string) ($lv['leave_type_name'] ?? 'Leave')),
                        'days'       => $daysCnt,
                        'status'     => 'Approved',
                    ];
                }
            }
        }

        // 3. Holidays in selected month + upcoming holidays
        $holidayRows = $db->table('holiday_calendar')
            ->where('holiday_date >=', $startDate)
            ->where('holiday_date <=', $endDate)
            ->orderBy('holiday_date', 'ASC')
            ->get()
            ->getResultArray();
        $holidayByDate = [];
        foreach ($holidayRows as $h) {
            $holidayByDate[substr((string) $h['holiday_date'], 0, 10)] = $h['title'] ?? 'Holiday';
        }

        $upcomingHolidaysRaw = $db->table('holiday_calendar')
            ->where('holiday_date >=', $today)
            ->orderBy('holiday_date', 'ASC')
            ->limit(4)
            ->get()
            ->getResultArray();
        $upcomingHolidays = array_map(static function ($h) {
            $ts = strtotime((string) $h['holiday_date']);
            return [
                'date'        => substr((string) $h['holiday_date'], 0, 10),
                'month_short' => strtoupper(date('M', $ts)),
                'day_num'     => date('j', $ts),
                'title'       => $h['title'] ?? 'Holiday',
                'weekday'     => date('l', $ts),
                'subtitle'    => date('l', $ts) . (!empty($h['description']) ? ' · ' . $h['description'] : ' · Public holiday'),
            ];
        }, $upcomingHolidaysRaw);

        // 4. Build calendar days (Monday-first grid)
        $presentCount    = 0;
        $absentCount     = 0;
        $leaveCount      = 0;
        $weekendCount    = 0;
        $workingDaysCnt  = 0;
        $workedHoursTotal = 0.0;
        $calendarDays    = [];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateStr = sprintf('%04d-%02d-%02d', $yearNum, $monthNum, $day);
            $ts      = strtotime($dateStr);
            $dow     = (int) date('N', $ts); // 1=Mon..7=Sun
            $isToday = ($dateStr === $today);
            $isFuture = ($dateStr > $today);

            $dayWeeklyOff = \App\Controllers\api\WeeklyOffController::resolveForDate((int)$empId, $dateStr, $empWeeklyOff === 'none' ? null : $empWeeklyOff);
            $isWeekend = $this->isWeekOff($dateStr, $dayWeeklyOff, $rules);
            $holidayTitle = $holidayByDate[$dateStr] ?? null;
            $dayAttRows = $attByDate[$dateStr] ?? [];
            $approvedLv = $approvedLeaveByDate[$dateStr] ?? null;

            $status      = 'upcoming';
            $statusLabel = 'Scheduled';
            $checkInFmt  = '—';
            $checkOutFmt = '—';
            $timeRange   = '';
            $hoursNum    = 0.0;

            if (!$isWeekend && !$holidayTitle) {
                $workingDaysCnt++;
            }

            if (!empty($dayAttRows)) {
                $firstRow = $dayAttRows[0];
                $lastRow  = end($dayAttRows);
                $rawStatus = strtolower(trim((string) ($firstRow['status'] ?? 'present')));

                $inTime  = $firstRow['check_in_time'] ?? null;
                $outTime = $lastRow['check_out_time'] ?? null;
                if (!empty($inTime)) {
                    $checkInFmt = date('H:i', strtotime($inTime));
                }
                if (!empty($outTime)) {
                    $checkOutFmt = date('H:i', strtotime($outTime));
                }
                if ($checkInFmt !== '—') {
                    $timeRange = $checkInFmt . ' - ' . ($checkOutFmt !== '—' ? $checkOutFmt : 'now');
                }

                // Compute worked hours for this day
                foreach ($dayAttRows as $ar) {
                    if (!empty($ar['work_hours']) && $ar['work_hours'] !== '00:00:00') {
                        $parts = array_map('intval', explode(':', (string) $ar['work_hours']));
                        $hoursNum += ($parts[0] ?? 0) + (($parts[1] ?? 0) / 60.0) + (($parts[2] ?? 0) / 3600.0);
                    } elseif (!empty($ar['check_in_time'])) {
                        $inTs  = strtotime($dateStr . ' ' . $ar['check_in_time']);
                        $outTs = !empty($ar['check_out_time'])
                            ? strtotime($dateStr . ' ' . $ar['check_out_time'])
                            : ($isToday ? time() : $inTs);
                        if ($outTs > $inTs) {
                            $lunchSec = (int) ($ar['lunch_duration_seconds'] ?? 0);
                            $hoursNum += max(0, ($outTs - $inTs - $lunchSec)) / 3600.0;
                        }
                    }
                }
                $hoursNum = round($hoursNum, 2);
                $workedHoursTotal += $hoursNum;

                if ($rawStatus === 'absent') {
                    $status      = 'absent';
                    $statusLabel = 'Absent';
                    $absentCount++;
                } elseif ($rawStatus === 'on_leave') {
                    $status      = 'leave';
                    $statusLabel = 'Leave';
                    $leaveCount++;
                } elseif ($rawStatus === 'half_day') {
                    $status      = 'present';
                    $statusLabel = 'Half Day';
                    $presentCount++;
                } else {
                    $status      = 'present';
                    $statusLabel = 'Present';
                    $presentCount++;
                }
            } elseif ($approvedLv) {
                $status      = 'leave';
                $statusLabel = trim((string) ($approvedLv['leave_type_name'] ?? 'Leave'));
                $leaveCount++;
            } elseif ($holidayTitle) {
                $status      = 'holiday';
                $statusLabel = $holidayTitle;
            } elseif ($isWeekend) {
                $status      = 'weekend';
                $statusLabel = 'Off';
                $weekendCount++;
            } elseif (!$isFuture) {
                $status      = 'absent';
                $statusLabel = 'Absent';
                $absentCount++;
            }

            $calendarDays[] = [
                'day'          => $day,
                'date'         => $dateStr,
                'dow'          => $dow,
                'weekday'      => date('D', $ts),
                'full_label'   => date('D, j M', $ts) . ($isToday ? ' · Today' : ''),
                'is_today'     => $isToday,
                'status'       => $status,
                'status_label' => $statusLabel,
                'check_in'     => $checkInFmt,
                'check_out'    => $checkOutFmt,
                'time_range'   => $timeRange,
                'hours'        => $hoursNum,
            ];
        }

        // 5. Weekly hours (Mon..Sun of current week)
        $weekStartTs = strtotime('monday this week');
        $weeklyHours = [];
        $weeklyTotal = 0.0;
        for ($i = 0; $i < 7; $i++) {
            $dStr = date('Y-m-d', $weekStartTs + ($i * 86400));
            $rows = $db->table('attendance')
                ->where('user_id', $empId)
                ->where('date', $dStr)
                ->get()
                ->getResultArray();
            $hVal = 0.0;
            foreach ($rows as $ar) {
                if (!empty($ar['work_hours']) && $ar['work_hours'] !== '00:00:00') {
                    $parts = array_map('intval', explode(':', (string) $ar['work_hours']));
                    $hVal += ($parts[0] ?? 0) + (($parts[1] ?? 0) / 60.0) + (($parts[2] ?? 0) / 3600.0);
                } elseif (!empty($ar['check_in_time'])) {
                    $inTs  = strtotime($dStr . ' ' . $ar['check_in_time']);
                    $outTs = !empty($ar['check_out_time'])
                        ? strtotime($dStr . ' ' . $ar['check_out_time'])
                        : ($dStr === $today ? time() : $inTs);
                    if ($outTs > $inTs) {
                        $lunchSec = (int) ($ar['lunch_duration_seconds'] ?? 0);
                        $hVal += max(0, ($outTs - $inTs - $lunchSec)) / 3600.0;
                    }
                }
            }
            $hVal = round($hVal, 2);
            $weeklyTotal += $hVal;
            $weeklyHours[] = [
                'day'      => date('D', $weekStartTs + ($i * 86400)),
                'date'     => $dStr,
                'hours'    => $hVal,
                'is_today' => ($dStr === $today),
            ];
        }
        $weeklyTarget = round($stdHoursDay * 5, 1);

        // 6. Today check-in state
        $todayRows = $db->table('attendance')
            ->where('user_id', $empId)
            ->where('date', $today)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();
        $todayStatus = [
            'is_checked_in'  => false,
            'is_checked_out' => false,
            'check_in_time'  => null,
            'check_out_time' => null,
            'working_label'  => 'Not checked in today',
        ];
        if (!empty($todayRows)) {
            $latest = $todayRows[0];
            $inT    = $latest['check_in_time'] ?? null;
            $outT   = $latest['check_out_time'] ?? null;
            if (!empty($inT)) {
                $todayStatus['check_in_time'] = date('H:i', strtotime($inT));
                $inTs = strtotime($today . ' ' . $inT);
                if (empty($outT)) {
                    $todayStatus['is_checked_in'] = true;
                    $secs = max(0, time() - $inTs - (int) ($latest['lunch_duration_seconds'] ?? 0));
                    $todayStatus['working_label'] = sprintf('Working for %dh %02dm', intdiv($secs, 3600), intdiv($secs % 3600, 60));
                } else {
                    $todayStatus['is_checked_out'] = true;
                    $todayStatus['check_out_time'] = date('H:i', strtotime($outT));
                    $secs = max(0, strtotime($today . ' ' . $outT) - $inTs - (int) ($latest['lunch_duration_seconds'] ?? 0));
                    $todayStatus['working_label'] = sprintf('Worked %dh %02dm today', intdiv($secs, 3600), intdiv($secs % 3600, 60));
                }
            }
        }

        // 7. Leave balance (from Leave Groups if assigned, else legacy employee_leaves)
        \App\Models\LeaveGroupModel::ensureTablesExist();
        $groupInfo = (new \App\Models\EmployeeLeaveBalanceModel())->getEmployeeGroupLeaveTypes($empId, $yearNum);
        $leaveItems = [];
        $totalLeft  = 0.0;

        if (!empty($groupInfo['has_group']) && !empty($groupInfo['items'])) {
            foreach ($groupInfo['items'] as $gItem) {
                $rem = (float) ($gItem['remaining_days'] ?? 0);
                $alloc = (float) ($gItem['allocated_days'] ?? 0) + (float) ($gItem['carry_forward_days'] ?? 0);
                $used = (float) ($gItem['used_days'] ?? 0);
                $totalLeft += $rem;
                $leaveItems[] = [
                    'leave_type_id'  => (int) $gItem['leave_type_id'],
                    'leave_type'     => $gItem['leave_type'],
                    'allocated_days' => $alloc,
                    'used_days'      => $used,
                    'remaining_days' => $rem,
                ];
            }
        } else {
            // Fallback to active Leave Types when no Leave Group is assigned yet
            $compOffModel = new \App\Models\EmployeeCompOffModel();
            $compSummary  = $compOffModel->getYearSummaryForEmployee($empId, $yearNum);
            $ltRows = $db->table('leave_type')->select('id, leave_type, number_of_leaves')->orderBy('leave_type', 'ASC')->get()->getResultArray();
            foreach ($ltRows as $ltRow) {
                $ltId = (int) $ltRow['id'];
                $ltNameLower = strtolower((string) ($ltRow['leave_type'] ?? ''));
                $isComp = (str_contains($ltNameLower, 'comp-off') || str_contains($ltNameLower, 'comp off') || str_contains($ltNameLower, 'compoff') || str_contains($ltNameLower, 'compensatory'));
                if ($isComp) {
                    $alloc = $compSummary['earned'];
                    $used  = $compSummary['used'];
                    $rem   = $compSummary['remaining'];
                } else {
                    $alloc = (float) ($ltRow['number_of_leaves'] ?? 0);
                    $usedRow = $db->table('leaves')
                        ->select('COALESCE(SUM(CAST(no_of_day AS DECIMAL(10,2))), 0) AS used_days')
                        ->where('user_id', $empId)
                        ->where('leave_id', $ltId)
                        ->where('LOWER(status)', 'approved')
                        ->where('YEAR(start_date)', $yearNum)
                        ->get()
                        ->getRowArray();
                    $used = (float) ($usedRow['used_days'] ?? 0);
                    $rem = max(0.0, round($alloc - $used, 2));
                }
                $totalLeft += $rem;
                $leaveItems[] = [
                    'leave_type_id'  => $ltId,
                    'leave_type'     => $ltRow['leave_type'],
                    'allocated_days' => $alloc,
                    'used_days'      => $used,
                    'remaining_days' => $rem,
                ];
            }
        }

        $lbRow = $db->table('employee_leaves')->where('employee_id', $empId)->get()->getRowArray();
        $paidLeft   = (float) ($lbRow['paid_leave'] ?? 0);
        $casualLeft = (float) ($lbRow['casual_leave'] ?? 0);
        if (empty($leaveItems)) {
            $totalLeft = $paidLeft + $casualLeft;
        }

        $compOffModel = new \App\Models\EmployeeCompOffModel();
        $compYear     = $compOffModel->getYearSummaryForEmployee($empId, $yearNum);
        $compMonthRow = $compOffModel->getForEmployeeMonth($empId, $month);
        $compOffLtId  = $compOffModel->ensureCompOffLeaveTypeId($userId);

        $usedYear   = $db->table('leaves')
            ->select('COALESCE(SUM(no_of_day), 0) AS total_used')
            ->where('user_id', $empId)
            ->where('status', 'approved')
            ->where('YEAR(start_date)', $yearNum)
            ->get()
            ->getRowArray();
        $totalUsedYear = (float) ($usedYear['total_used'] ?? 0);

        // 8. Tasks for employee
        $taskRows = $db->table('task')
            ->where('user_id', $empId)
            ->orderBy('id', 'DESC')
            ->limit(15)
            ->get()
            ->getResultArray();
        $tasksDone = 0;
        $tasks = [];
        foreach ($taskRows as $t) {
            $stRaw = strtolower(trim((string) ($t['task_status'] ?? 'pending')));
            $isDone = in_array($stRaw, ['completed', 'done'], true);
            if ($isDone) {
                $tasksDone++;
            }
            $tasks[] = [
                'id'        => (int) $t['id'],
                'title'     => $t['task_title'] ?? 'Untitled Task',
                'subtitle'  => !empty($t['due_date']) ? ('Due ' . date('d M', strtotime((string) $t['due_date']))) : ($emp['department_name'] ?? 'Task'),
                'status'    => ucfirst($stRaw ?: 'Pending'),
                'is_done'   => $isDone,
                'priority'  => $isDone ? 'Low' : ((!empty($t['due_date']) && $t['due_date'] <= $today) ? 'High' : 'Medium'),
            ];
        }

        $firstName = trim((string) ($emp['firstname'] ?? ''));
        $lastName  = trim((string) ($emp['lastname'] ?? ''));
        $fullName  = trim($firstName . ' ' . $lastName) ?: ($emp['username'] ?? 'Employee');
        $initials  = strtoupper(substr($firstName ?: $fullName, 0, 1) . substr($lastName ?: '', 0, 1));
        $monthName = date('F Y', strtotime($startDate));
        $monthShort = date('F', strtotime($startDate));

        $elapsedWorkingDays = 0;
        foreach ($calendarDays as $cd) {
            if ($cd['date'] <= $today && !in_array($cd['status'], ['weekend', 'holiday', 'upcoming'], true)) {
                $elapsedWorkingDays++;
            }
        }

        return $this->respond([
            'status' => true,
            'data'   => [
                'month'        => $month,
                'month_label'  => $monthName,
                'month_short'  => $monthShort,
                'today'        => $today,
                'today_label'  => date('l, j F Y'),
                'today_short'  => date('D, j M'),
                'first_day_dow'=> (int) date('N', strtotime($startDate)), // 1=Mon..7=Sun
                'employee'     => [
                    'id'          => $empId,
                    'name'        => $fullName,
                    'first_name'  => $firstName ?: $fullName,
                    'initials'    => $initials ?: 'E',
                    'designation' => $emp['designation_name'] ?: ucfirst(str_replace('_', ' ', (string) $emp['role'])),
                    'emp_code'    => $emp['emp_code'] ?: ('K-' . str_pad((string) $empId, 4, '0', STR_PAD_LEFT)),
                    'branch_name' => $emp['branch_name'] ?? '-',
                    'can_punch'   => ($empId === $userId && $role !== 'admin'),
                ],
                'today_status' => $todayStatus,
                'summary'      => [
                    'present'             => $presentCount,
                    'absent'              => $absentCount,
                    'leave'               => $leaveCount,
                    'weekend'             => $weekendCount,
                    'working_days_total'  => $workingDaysCnt,
                    'elapsed_working_days'=> max($elapsedWorkingDays, $presentCount),
                    'worked_hours'        => round($workedHoursTotal, 1),
                    'target_hours'        => round($workingDaysCnt * $stdHoursDay, 0),
                    'weekly_hours'        => round($weeklyTotal, 1),
                    'weekly_target'       => $weeklyTarget,
                    'std_hours_day'       => $stdHoursDay,
                    'tasks_total'         => count($tasks),
                    'tasks_done'          => $tasksDone,
                ],
                'calendar_days'     => $calendarDays,
                'weekly_hours'      => $weeklyHours,
                'leave_balance'     => [
                    'paid'       => $paidLeft,
                    'casual'     => $casualLeft,
                    'total_left' => round($totalLeft, 1),
                    'used_year'  => $totalUsedYear,
                    'upcoming'   => $upcomingLeave,
                    'items'      => $leaveItems,
                    'has_group'  => !empty($groupInfo['has_group']),
                    'comp_off'   => [
                        'leave_type_id'   => $compOffLtId,
                        'earned'          => $compYear['earned'],
                        'used'            => $compYear['used'],
                        'remaining'       => $compYear['remaining'],
                        'month_earned'    => (float) ($compMonthRow['earned_days'] ?? 0),
                        'month_used'      => (float) ($compMonthRow['used_days'] ?? 0),
                        'month_remaining' => (float) ($compMonthRow['remaining_days'] ?? 0),
                    ],
                ],
                'tasks'             => $tasks,
                'upcoming_holidays' => $upcomingHolidays,
            ],
        ]);
    }

    /**
     * POST /api/timesheet/toggle-task
     */
    public function toggleTask()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        $taskId = (int) ($this->request->getPost('task_id') ?? 0);
        if ($taskId <= 0) {
            return $this->failValidationErrors(['task_id' => 'Valid task ID required.']);
        }

        $db   = \Config\Database::connect();
        $task = $db->table('task')->where('id', $taskId)->get()->getRowArray();
        if (!$task) {
            return $this->failNotFound('Task not found.');
        }

        $role   = strtolower((string) ($user->role ?? 'employee'));
        $userId = (int) ($user->sub ?? 0);
        if ($role === 'employee' && (int) $task['user_id'] !== $userId) {
            return $this->failForbidden('Forbidden');
        }

        $curDone   = in_array(strtolower(trim((string) ($task['task_status'] ?? ''))), ['completed', 'done'], true);
        $newStatus = $curDone ? 'Pending' : 'Completed';
        $db->table('task')->where('id', $taskId)->update([
            'task_status' => $newStatus,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);

        return $this->respond([
            'status'      => true,
            'task_status' => $newStatus,
            'is_done'     => !$curDone,
        ]);
    }

    private function getScopedEmployees($db, $user, string $role, int $userId): array
    {
        $builder = $db->table('users u')
            ->select('u.id, ui.firstname, ui.lastname, ui.employee_id AS emp_code, u.username')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin');

        if ($role === 'employee') {
            $builder->where('u.id', $userId);
        } elseif ($role === 'branch_admin' && !empty($user->branch_id)) {
            $builder->where('u.branch_id', (int) $user->branch_id);
        } elseif ($role === 'department_manager') {
            $mgrInfo = $db->table('user_info')->where('user_id', $userId)->get()->getRowArray();
            $deptId  = (int) ($mgrInfo['department_id'] ?? 0);
            if ($deptId > 0) {
                $builder->groupStart()
                    ->where('ui.department_id', $deptId)
                    ->orWhere('u.id', $userId)
                    ->groupEnd();
            } else {
                $builder->where('u.id', $userId);
            }
        } elseif (in_array($role, ['admin', 'hr'], true)) {
            $activeBranch = session()->get('admin_active_branch');
            if (!empty($activeBranch)) {
                $builder->where('u.branch_id', (int) $activeBranch);
            }
        }

        $rows = $builder->orderBy('ui.firstname', 'ASC')->get()->getResultArray();
        return array_map(static function ($r) {
            $name = trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? '')) ?: ($r['username'] ?? ('Employee #' . $r['id']));
            $code = !empty($r['emp_code']) ? $r['emp_code'] : ('K-' . str_pad((string) $r['id'], 4, '0', STR_PAD_LEFT));
            return ['id' => (int) $r['id'], 'name' => $name, 'emp_code' => $code];
        }, $rows);
    }

    private function resolveRules($db, int $branchId): array
    {
        if ($branchId > 0 && $db->tableExists('branch_rules')) {
            $br = $db->table('branch_rules')->where('branch_id', $branchId)->get()->getRowArray();
            if ($br) {
                return $br;
            }
        }
        if ($db->tableExists('company_rules')) {
            $cr = $db->table('company_rules')->get()->getRowArray();
            if ($cr) {
                return $cr;
            }
        }
        return ['working_hours_per_day' => 8, 'sunday_off' => 1];
    }

    private function isWeekOff(string $dateStr, string $empWeeklyOff, array $rules): bool
    {
        $dayName = strtolower(date('l', strtotime($dateStr)));
        if ($empWeeklyOff !== '' && $empWeeklyOff !== 'none') {
            $parts = array_map('trim', explode(',', $empWeeklyOff));
            return in_array($dayName, $parts, true);
        }
        return false;
        if ($dayName === 'saturday' && !empty($rules['saturday_off_enabled'])) {
            $pattern = strtolower(trim((string) ($rules['saturday_off_pattern'] ?? 'all')));
            $weekOfMonth = (int) ceil((int) date('j', strtotime($dateStr)) / 7);
            if ($pattern === 'all') {
                return true;
            }
            if ($pattern === '2nd_4th' && in_array($weekOfMonth, [2, 4], true)) {
                return true;
            }
            if ($pattern === '1st_3rd' && in_array($weekOfMonth, [1, 3], true)) {
                return true;
            }
        }
        return false;
    }

    private function emptyPayload(string $month): array
    {
        return [
            'month' => $month, 'month_label' => $month, 'month_short' => '',
            'today' => date('Y-m-d'), 'today_label' => date('l, j F Y'), 'today_short' => date('D, j M'),
            'first_day_dow' => 1, 'employee' => [], 'today_status' => [],
            'summary' => ['present' => 0, 'absent' => 0, 'leave' => 0, 'weekend' => 0, 'working_days_total' => 0, 'elapsed_working_days' => 0, 'worked_hours' => 0, 'target_hours' => 176, 'weekly_hours' => 0, 'weekly_target' => 40, 'std_hours_day' => 8, 'tasks_total' => 0, 'tasks_done' => 0],
            'calendar_days' => [], 'weekly_hours' => [], 'leave_balance' => ['paid' => 0, 'casual' => 0, 'total_left' => 0, 'used_year' => 0, 'upcoming' => null],
            'tasks' => [], 'upcoming_holidays' => [],
        ];
    }
}
