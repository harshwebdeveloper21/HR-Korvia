<?php

namespace App\Traits;

use App\Models\AttendanceModel;
use DateTime;

trait CompanyRuleTrait
{
    /**
     * Check if a given date is a working day based on company rules
     */
    protected function isWorkingDay(DateTime $date, array $rules): bool
    {
        $dayOfWeek = (int) $date->format('w'); // 0=Sunday, 6=Saturday
        $day = (int) $date->format('j'); // Day of month (1-31)

        if ($dayOfWeek === 0 && ($rules['sunday_off'] ?? 0) == 1) {
            return false;
        }

        if ($dayOfWeek === 6 && ($rules['saturday_off_enabled'] ?? 0) == 1) {

            if (($rules['saturday_off_type'] ?? '') === 'all') {
                return false;
            }

            if (in_array($rules['saturday_off_type'], ['alternate-even', 'alternate-odd'])) {

                $weekNumber = ceil($day / 7);

                if (
                    ($rules['saturday_off_type'] === 'alternate-even' && $weekNumber % 2 === 0) ||
                    ($rules['saturday_off_type'] === 'alternate-odd' && $weekNumber % 2 !== 0)
                ) {
                    return false;
                }
            }

            if (($rules['saturday_off_type'] ?? '') === 'custom') {

                $pattern = array_filter(
                    array_map('intval', explode(',', $rules['saturday_off_pattern'] ?? ''))
                );

                $weekNumber = (int) ceil($day / 7);

                if (in_array($weekNumber, $pattern, true)) {
                    return false;
                }
            }

        }

        return true;
    }

    /**
     * Count approved leave days in a month (working days only).
     * Sundays and holidays are excluded so they "count as present".
     * Attendance overrides leave: if employee has present or half-day on a date, that day is NOT counted as leave.
     *
     * Sandwich Leave Rule:
     *   - If an approved leave falls on Friday (day 5), the following Saturday & Sunday are
     *     automatically included in the leave count (Friday leave = 3 days: Fri + Sat + Sun).
     *   - If an approved leave falls on Monday (day 1), the preceding Saturday & Sunday are
     *     automatically included (Monday leave = 3 days: Sat + Sun + Mon).
     *   - When both Friday AND Monday are on leave the Sat/Sun are counted only once (5 days total).
     *   - The rule does NOT apply to half-day leaves.
     *   - The rule does NOT apply if the employee has a check-in record on the Friday/Monday
     *     (meaning they came to the office or were out for official work that day).
     *   - Weekend days that are public holidays or marked present/half-day are NOT added.
     *
     * @param array $holidayDates Optional list of holiday dates (Y-m-d) for this month
     */
    protected function countMonthlyLeaves(
        int $userId,
        string $month, // YYYY-MM
        array $rules,
        $leaveModel,
        array $holidayDates = []
    ): float {
        $startOfMonth = new DateTime($month . '-01');
        $endOfMonth = new DateTime(date('Y-m-t', strtotime($month . '-01')));
        $holidaySet = array_flip($holidayDates);

        $attendanceModel = new AttendanceModel();

        // Fetch present/half-day/worked attendance records so we can skip those dates from leave/absent count
        $presentOrHalfDay = $attendanceModel
            ->where('user_id', $userId)
            ->whereIn('status', ['present', 'half-day', 'half_day', 'half day', 'late', 'working', 'on_duty', 'wfh', 'week_off', 'holiday'])
            ->where('date >=', $startOfMonth->format('Y-m-d'))
            ->where('date <=', $endOfMonth->format('Y-m-d'))
            ->findAll();
        $presentOrHalfDayDates = [];
        foreach ($presentOrHalfDay as $pRow) {
            $presentOrHalfDayDates[substr((string) ($pRow['date'] ?? ''), 0, 10)] = true;
        }

        // Fetch ALL attendance rows for the month so we can check check_in_time on any given day.
        // An employee who has a check_in_time is physically present (even if marked absent/on-leave
        // for administrative reasons like off-site/field work). The sandwich rule must NOT apply
        // for such days — their leave is only 1 day, not 3.
        $allAttendance = $attendanceModel
            ->where('user_id', $userId)
            ->where('date >=', $startOfMonth->format('Y-m-d'))
            ->where('date <=', $endOfMonth->format('Y-m-d'))
            ->findAll();
        $checkedInDates = []; // date => true if employee has any check_in_time that day
        foreach ($allAttendance as $att) {
            $attDate = substr($att['date'], 0, 10);
            if (!empty($att['check_in_time'])) {
                $checkedInDates[$attDate] = true;
            }
        }

        $leaves = $leaveModel
            ->where('user_id', $userId)
            ->whereIn('status', ['approved', 'Approved'])
            ->where('start_date <=', $endOfMonth->format('Y-m-d'))
            ->where('end_date >=', $startOfMonth->format('Y-m-d'))
            ->findAll();

        $total = 0.0;
        $countedDates = [];

        foreach ($leaves as $leave) {

            $start = new DateTime($leave['start_date']);
            $end = new DateTime($leave['end_date']);

            if ($start < $startOfMonth)
                $start = clone $startOfMonth;
            if ($end > $endOfMonth)
                $end = clone $endOfMonth;

            $isHalfDay = isset($leave['leave_duration']) && $leave['leave_duration'] === 'half_day';

            $current = clone $start;
            while ($current <= $end) {

                $dateStr = $current->format('Y-m-d');
                $dow = (int) $current->format('w'); // 0=Sun, 1=Mon ... 5=Fri, 6=Sat

                if (!isset($holidaySet[$dateStr])) {
                    // Only count as a leave day if the employee has NO present/half-day record
                    if (!isset($presentOrHalfDayDates[$dateStr]) && !isset($countedDates[$dateStr])) {
                        $total += $isHalfDay ? 0.5 : 1;
                        $countedDates[$dateStr] = true;

                        // ── Sandwich Leave Rule ──────────────────────────────────────────────
                        // Apply only when:
                        //   1. It is a full-day leave (not half-day)
                        //   2. The employee did NOT check in on this Friday/Monday.
                        //      If they have a check_in_time, they came to office (or were
                        //      on official outside duty) — treat as 1 leave day only.
                        $employeeCheckedInToday = isset($checkedInDates[$dateStr]);

                        if (!$isHalfDay && !$employeeCheckedInToday) {
                            // Friday leave -> also count following Saturday (+1) and Sunday (+2)
                            if ($dow === 5) {
                                $sat = (clone $current)->modify('+1 day');
                                $sun = (clone $current)->modify('+2 days');

                                foreach ([$sat, $sun] as $weekend) {
                                    $wStr = $weekend->format('Y-m-d');
                                    if (
                                        !isset($presentOrHalfDayDates[$wStr]) &&
                                        !isset($countedDates[$wStr])
                                    ) {
                                        $total += 1;
                                        $countedDates[$wStr] = true;
                                    }
                                }
                            }
                            // Monday leave -> also count preceding Sunday (-1) and Saturday (-2)
                            if ($dow === 1) {
                                $sun = (clone $current)->modify('-1 day');
                                $sat = (clone $current)->modify('-2 days');

                                foreach ([$sat, $sun] as $weekend) {
                                    $wStr = $weekend->format('Y-m-d');
                                    if (
                                        !isset($presentOrHalfDayDates[$wStr]) &&
                                        !isset($countedDates[$wStr])
                                    ) {
                                        $total += 1;
                                        $countedDates[$wStr] = true;
                                    }
                                }
                            }
                        }
                        // ────────────────────────────────────────────────────────────────────
                    }
                }

                $current->modify('+1 day');
            }
        }

        $absences = $attendanceModel
            ->where('user_id', $userId)
            ->where('status', 'absent')
            ->where('date >=', $startOfMonth->format('Y-m-d'))
            ->where('date <=', $endOfMonth->format('Y-m-d'))
            ->findAll();

        foreach ($absences as $absence) {
            $dateStr = substr((string) $absence['date'], 0, 10);
            if ($this->isWorkingDay(new DateTime($dateStr), $rules) && !isset($holidaySet[$dateStr])) {
                if (!isset($presentOrHalfDayDates[$dateStr]) && !isset($checkedInDates[$dateStr]) && !isset($countedDates[$dateStr])) {
                    $total += 1;
                    $countedDates[$dateStr] = true;
                }
            }
        }

        // ── Employee Profile (Joining Date & Status) ───────────────────────────
        $userInfoModel = new \App\Models\UserInfoModel();
        $userInfo = $userInfoModel->where('user_id', $userId)->first();
        $userStatus = strtolower(trim($userInfo['status'] ?? 'active'));
        $isInactive = in_array($userStatus, ['inactive', 'resigned', 'fired', 'removed']);
        $joiningDate = !empty($userInfo['joining_date']) ? substr(trim((string) $userInfo['joining_date']), 0, 10) : null;
        if ($joiningDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $joiningDate)) {
            $joiningDate = null;
        }

        // ── Unmarked Working-Day Absences (elapsed working days up to Today) ─
        // Counts working days in the month up to today (IST) where the employee
        // has no check-in/present record and no approved leave (matches Attendance view).
        $todayIst = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
        $startOfMonthStr = $startOfMonth->format('Y-m-d');
        $endOfMonthStr   = $endOfMonth->format('Y-m-d');
        $effectiveStartStr = ($joiningDate && $joiningDate > $startOfMonthStr) ? $joiningDate : $startOfMonthStr;
        $todayMonth = substr($todayIst, 0, 7);
        if ($month < $todayMonth) {
            $absentCutoffStr = $endOfMonthStr;
        } elseif ($month === $todayMonth) {
            $absentCutoffStr = min($endOfMonthStr, $todayIst);
        } else {
            $absentCutoffStr = '';
        }

        if ($absentCutoffStr !== '' && $effectiveStartStr <= $absentCutoffStr) {
            $cursor = new DateTime($effectiveStartStr);
            $limit  = new DateTime($absentCutoffStr);
            while ($cursor <= $limit) {
                $dStr = $cursor->format('Y-m-d');
                if (
                    $this->isWorkingDay($cursor, $rules) &&
                    !isset($holidaySet[$dStr]) &&
                    !isset($presentOrHalfDayDates[$dStr]) &&
                    !isset($checkedInDates[$dStr]) &&
                    !isset($countedDates[$dStr])
                ) {
                    $total += 1;
                    $countedDates[$dStr] = true;
                }
                $cursor->modify('+1 day');
            }
        }

        // ── Inactive / Resigned Employee Handling ────────────────────────────
        // If employee is inactive/resigned, any days in the month after their
        // last active day (last working day or latest attendance punch in this month)
        // are treated as absent/leave so they are correctly deducted in payroll.
        if ($isInactive) {
            $lastWorkingDay = !empty($userInfo['last_working_day']) ? trim($userInfo['last_working_day']) : null;

            // Find the latest attendance punch date in this month (if any)
            $latestPunch = $attendanceModel
                ->where('user_id', $userId)
                ->where('date >=', $startOfMonthStr)
                ->where('date <=', $endOfMonthStr)
                ->where("(status NOT IN ('absent', 'leave') OR (check_in_time IS NOT NULL AND check_in_time != '' AND check_in_time != '00:00:00'))")
                ->orderBy('date', 'DESC')
                ->first();
            $latestPunchDate = !empty($latestPunch['date']) ? substr($latestPunch['date'], 0, 10) : null;

            // Determine the last day the employee was active in this month
            $inactiveAfterDate = null;
            if (!empty($lastWorkingDay) && $lastWorkingDay >= $startOfMonthStr && $lastWorkingDay <= $endOfMonthStr) {
                $inactiveAfterDate = $lastWorkingDay;
                if (!empty($latestPunchDate) && $latestPunchDate > $inactiveAfterDate) {
                    $inactiveAfterDate = $latestPunchDate;
                }
            } elseif (!empty($latestPunchDate)) {
                $inactiveAfterDate = $latestPunchDate;
            }

            if ($inactiveAfterDate && $inactiveAfterDate < $endOfMonthStr) {
                $currInactive = (new DateTime($inactiveAfterDate))->modify('+1 day');
                while ($currInactive <= $endOfMonth) {
                    $dStr = $currInactive->format('Y-m-d');
                    if (!isset($presentOrHalfDayDates[$dStr]) && !isset($countedDates[$dStr])) {
                        $total += 1;
                        $countedDates[$dStr] = true;
                    }
                    $currInactive->modify('+1 day');
                }
            }
        }

        return (float) $total;
    }

    /**
     * Calculate tax amount for a given salary based on company rules.
     * Respects enable_tax flag, taxable salary threshold (salary >= salary_above_tax),
     * and tax_type (fixed or percentage).
     */
    public function calculateTaxForSalary(float $salary, ?array $rules): float
    {
        if (empty($rules) || (int) ($rules['enable_tax'] ?? 0) !== 1) {
            return 0.0;
        }

        $threshold = (float) ($rules['salary_above_tax'] ?? 0);
        if ($salary < $threshold) {
            return 0.0;
        }

        $taxType = strtolower(trim($rules['tax_type'] ?? 'fixed'));
        $taxVal = (float) ($rules['tax'] ?? 0);

        if ($taxType === 'percentage') {
            return round(($salary * $taxVal) / 100, 2);
        }

        return round($taxVal, 2);
    }
}

