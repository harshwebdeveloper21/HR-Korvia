<?php

namespace App\Models;

use CodeIgniter\Model;

class B2bEmployeeModel extends Model
{
    protected $table          = 'b2b_employees';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    protected $allowedFields = [
        'employee_code',
        'b2b_company_id',
        'branch_id',
        'user_id',
        'first_name',
        'last_name',
        'email',
        'mobile',
        'designation_id',
        'department_id',
        'joining_date',
        'salary',
        'basic_salary',
        'hra',
        'other_allowances',
        'salary_notes',
        'work_location',
        'gender',
        'address',
        'status',
        'status_reason',
        'created_by',
        'updated_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Generate next sequential employee code (e.g. B2B-0001).
     */
    public function generateNextEmployeeCode(): string
    {
        B2bCompanyModel::ensureTablesExist();
        $rows = $this->db->table('b2b_employees')
            ->select('employee_code')
            ->get()
            ->getResultArray();
        $maxNum = 0;
        foreach ($rows as $r) {
            if (preg_match('/^B2B-(\d+)$/i', (string) ($r['employee_code'] ?? ''), $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        return 'B2B-' . str_pad((string) ($maxNum + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Rich live-DB payload for the B2B Employee Dashboard.
     */
    public function getRichDashboardData(int $branchId = 0, int $employeeId = 0, string $month = '', ?int $onlyEmployeeId = null, ?int $onlyDepartmentId = null): array
    {
        B2bCompanyModel::ensureTablesExist();

        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }
        $startDate   = $month . '-01';
        $daysInMonth = (int) date('t', strtotime($startDate));
        $endDate     = date('Y-m-t', strtotime($startDate));
        $firstDayDow = (int) date('N', strtotime($startDate)); // 1=Mon..7=Sun

        // All active portal branches
        $branches = $this->db->table('branches')
            ->select('id, name, code, city, phone, address, status')
            ->where('deleted_at IS NULL')
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        // Employees list for selected branch (or all branches), respecting optional self/dept scope
        $empFilter = [];
        if ($branchId > 0) {
            $empFilter['branch_id'] = $branchId;
        }
        if ($onlyEmployeeId !== null && $onlyEmployeeId !== 0) {
            $empFilter['only_employee_id'] = $onlyEmployeeId;
        }
        if ($onlyDepartmentId !== null && $onlyDepartmentId > 0) {
            $empFilter['department_id'] = $onlyDepartmentId;
        }
        $scopedEmployees = $this->getEmployeesList($empFilter);

        // Overall list for global stats & trend (still scoped for self/dept users)
        $overallFilter = [];
        if ($onlyEmployeeId !== null && $onlyEmployeeId !== 0) {
            $overallFilter['only_employee_id'] = $onlyEmployeeId;
        }
        if ($onlyDepartmentId !== null && $onlyDepartmentId > 0) {
            $overallFilter['department_id'] = $onlyDepartmentId;
        }
        $allEmployees = ($branchId > 0) ? $this->getEmployeesList($overallFilter) : $scopedEmployees;

        // Resolve selected employee
        $selectedEmp = null;
        if ($employeeId > 0) {
            foreach ($scopedEmployees as $e) {
                if ((int) $e['id'] === $employeeId) {
                    $selectedEmp = $e;
                    break;
                }
            }
        }
        if (!$selectedEmp && !empty($scopedEmployees)) {
            $selectedEmp = $scopedEmployees[0];
        }
        $selectedEmpFull = $selectedEmp ? $this->getEmployeeProfile((int) $selectedEmp['id']) : null;

        // Stats (scoped by branchId when selected, plus global totals)
        $totalScoped     = count($scopedEmployees);
        $activeScoped    = 0;
        $inactiveScoped  = 0;
        $joinedThisMonth = 0;
        $scopedPayroll   = 0.0;
        $deptSet         = [];
        $desigSet        = [];

        foreach ($scopedEmployees as $e) {
            $isAct = strtolower((string) ($e['status'] ?? 'active')) === 'active';
            if ($isAct) {
                $activeScoped++;
                $scopedPayroll += (float) ($e['salary'] ?? 0);
            } else {
                $inactiveScoped++;
            }
            $jDate = substr((string) ($e['joining_date'] ?? ''), 0, 7);
            $cDate = substr((string) ($e['created_at'] ?? ''), 0, 7);
            if ($jDate === $month || ($jDate === '' && $cDate === $month)) {
                $joinedThisMonth++;
            }
            if (!empty($e['department_id'])) {
                $deptSet[(int) $e['department_id']] = true;
            }
            if (!empty($e['designation_id'])) {
                $desigSet[(int) $e['designation_id']] = true;
            }
        }

        $overallPayroll = 0.0;
        $overallActive  = 0;
        foreach ($allEmployees as $e) {
            if (strtolower((string) ($e['status'] ?? 'active')) === 'active') {
                $overallActive++;
                $overallPayroll += (float) ($e['salary'] ?? 0);
            }
        }

        $avgSalary = $activeScoped > 0 ? round($scopedPayroll / $activeScoped, 2) : 0.0;
        $activePct = $totalScoped > 0 ? (int) round(($activeScoped / $totalScoped) * 100) : 0;

        // Branch breakdown (always across all active branches)
        $branchBreakdown = $this->db->table('branches b')
            ->select("b.id, b.name AS branch_name, b.code AS branch_code, b.city, b.status,
                COUNT(e.id) AS total_employees,
                SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) AS active_employees,
                SUM(CASE WHEN e.status = 'inactive' THEN 1 ELSE 0 END) AS inactive_employees,
                COALESCE(SUM(CASE WHEN e.status = 'active' THEN e.salary ELSE 0 END), 0) AS payroll_total")
            ->join('b2b_employees e', 'e.branch_id = b.id AND e.deleted_at IS NULL', 'left')
            ->where('b.deleted_at IS NULL')
            ->where('b.status', 'active')
            ->groupBy('b.id, b.name, b.code, b.city, b.status')
            ->orderBy('total_employees', 'DESC')
            ->orderBy('b.name', 'ASC')
            ->get()
            ->getResultArray();

        // Holidays in selected month & upcoming holidays
        $holidayMap = [];
        $upcomingHolidays = [];
        if ($this->db->tableExists('holiday_calendar')) {
            try {
                $hRows = $this->db->table('holiday_calendar')
                    ->select('title, holiday_date')
                    ->where('holiday_date >=', $startDate)
                    ->where('holiday_date <=', $endDate)
                    ->get()
                    ->getResultArray();
                foreach ($hRows as $h) {
                    $holidayMap[substr((string) $h['holiday_date'], 0, 10)] = $h['title'];
                }

                $upcomingHolidays = $this->db->table('holiday_calendar')
                    ->select('title, holiday_date, description')
                    ->where('holiday_date >=', date('Y-m-d'))
                    ->orderBy('holiday_date', 'ASC')
                    ->limit(5)
                    ->get()
                    ->getResultArray();
            } catch (\Throwable $e) {
                $holidayMap = [];
            }
        }

        // Build calendar days & day summary
        $calendarDays = [];
        $weekOffs     = 0;
        $holidaysCnt  = 0;
        $selectedJoin = substr((string) ($selectedEmpFull['joining_date'] ?? ''), 0, 10);

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr  = sprintf('%s-%02d', $month, $d);
            $dow      = (int) date('N', strtotime($dateStr)); // 1=Mon..7=Sun
            $isSunday = ($dow === 7);
            $holTitle = $holidayMap[$dateStr] ?? null;
            if ($isSunday) {
                $weekOffs++;
            } elseif ($holTitle !== null) {
                $holidaysCnt++;
            }
            $calendarDays[] = [
                'day'            => $d,
                'date'           => $dateStr,
                'dow'            => $dow,
                'is_sunday'      => $isSunday,
                'holiday_title'  => $holTitle,
                'is_joining_day' => ($selectedJoin !== '' && $selectedJoin === $dateStr),
            ];
        }
        $workingDays = max(0, $daysInMonth - $weekOffs - $holidaysCnt);

        // 6-month onboarding / headcount trend ending at $month
        $monthlyTrend = [];
        for ($offset = 5; $offset >= 0; $offset--) {
            $mTs     = strtotime($startDate . " -{$offset} months");
            $mKey    = date('Y-m', $mTs);
            $mEnd    = date('Y-m-t', $mTs);
            $mLabel  = date('M', $mTs);
            $cumCnt  = 0;
            $newJoin = 0;

            foreach ($scopedEmployees as $e) {
                $effDate = !empty($e['joining_date'])
                    ? substr((string) $e['joining_date'], 0, 10)
                    : substr((string) ($e['created_at'] ?? $mEnd), 0, 10);
                if ($effDate <= $mEnd && strtolower((string) ($e['status'] ?? 'active')) === 'active') {
                    $cumCnt++;
                }
                if (substr($effDate, 0, 7) === $mKey) {
                    $newJoin++;
                }
            }
            $monthlyTrend[] = [
                'month'     => $mKey,
                'label'     => $mLabel,
                'headcount' => $cumCnt,
                'joined'    => $newJoin,
            ];
        }

        // Profile completeness checklist for selected employee
        $compliance = [];
        if ($selectedEmpFull) {
            $compliance = [
                ['label' => 'Employee ID & Profile', 'done' => !empty($selectedEmpFull['employee_code']) && !empty($selectedEmpFull['first_name']), 'ok_text' => 'Verified', 'no_text' => 'Pending'],
                ['label' => 'Email & Mobile Contact', 'done' => !empty($selectedEmpFull['email']) && !empty($selectedEmpFull['mobile']), 'ok_text' => 'Verified', 'no_text' => 'Missing'],
                ['label' => 'B2B Branch Assigned', 'done' => !empty($selectedEmpFull['branch_id']), 'ok_text' => 'Assigned', 'no_text' => 'Pending'],
                ['label' => 'Department & Designation', 'done' => !empty($selectedEmpFull['department_id']) && !empty($selectedEmpFull['designation_id']), 'ok_text' => 'Configured', 'no_text' => 'Pending'],
                ['label' => 'Monthly Salary Setup', 'done' => ((float) ($selectedEmpFull['salary'] ?? 0) > 0), 'ok_text' => 'Configured', 'no_text' => 'Pending'],
            ];
        }

        return [
            'month'              => $month,
            'month_label'        => date('F Y', strtotime($startDate)),
            'days_in_month'      => $daysInMonth,
            'first_day_dow'      => $firstDayDow,
            'branches'           => $branches,
            'employees_dropdown' => $scopedEmployees,
            'selected_employee'  => $selectedEmpFull,
            'stats'              => [
                'total_employees'       => $totalScoped,
                'active_employees'      => $activeScoped,
                'inactive_employees'    => $inactiveScoped,
                'active_pct'            => $activePct,
                'total_branches'        => count($branches),
                'joined_this_month'     => $joinedThisMonth,
                'dept_count'            => count($deptSet),
                'desig_count'           => count($desigSet),
                'branch_payroll_total'  => round($scopedPayroll, 2),
                'overall_payroll_total' => round($overallPayroll, 2),
                'overall_active'        => $overallActive,
                'overall_total'         => count($allEmployees),
                'avg_salary'            => $avgSalary,
                'working_days'          => $workingDays,
                'week_offs'             => $weekOffs,
                'holidays_count'        => $holidaysCnt,
            ],
            'calendar_days'      => $calendarDays,
            'branch_breakdown'   => $branchBreakdown,
            'monthly_trend'      => $monthlyTrend,
            'compliance'         => $compliance,
            'recent_employees'   => array_slice($scopedEmployees, 0, 8),
            'upcoming_holidays'  => $upcomingHolidays,
        ];
    }

    /**
     * Fetch dashboard KPI counts, company breakdown, and recent B2B employees.
     */
    public function getDashboardSummary(int $recentLimit = 10): array
    {
        B2bCompanyModel::ensureTablesExist();

        $totalEmployees = (int) $this->db->table('b2b_employees')
            ->where('deleted_at IS NULL')
            ->countAllResults();

        $activeEmployees = (int) $this->db->table('b2b_employees')
            ->where('deleted_at IS NULL')
            ->where('status', 'active')
            ->countAllResults();

        $inactiveEmployees = (int) $this->db->table('b2b_employees')
            ->where('deleted_at IS NULL')
            ->where('status', 'inactive')
            ->countAllResults();

        $totalBranches = (int) $this->db->table('branches')
            ->where('deleted_at IS NULL')
            ->where('status', 'active')
            ->countAllResults();

        $branchBreakdown = $this->db->table('branches b')
            ->select("b.id, b.name AS branch_name, b.code AS branch_code, b.city, b.status,
                COUNT(e.id) AS total_employees,
                SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) AS active_employees,
                SUM(CASE WHEN e.status = 'inactive' THEN 1 ELSE 0 END) AS inactive_employees")
            ->join('b2b_employees e', 'e.branch_id = b.id AND e.deleted_at IS NULL', 'left')
            ->where('b.deleted_at IS NULL')
            ->where('b.status', 'active')
            ->groupBy('b.id, b.name, b.code, b.city, b.status')
            ->orderBy('total_employees', 'DESC')
            ->orderBy('b.name', 'ASC')
            ->get()
            ->getResultArray();

        $totalCompanies = (int) $this->db->table('b2b_companies')
            ->where('deleted_at IS NULL')
            ->countAllResults();

        $activeCompanies = (int) $this->db->table('b2b_companies')
            ->where('deleted_at IS NULL')
            ->where('status', 'active')
            ->countAllResults();

        $companyBreakdown = $this->db->table('b2b_companies c')
            ->select("c.id, c.company_code, c.company_name, c.industry, c.city, c.status,
                COUNT(e.id) AS total_employees,
                SUM(CASE WHEN e.status = 'active' THEN 1 ELSE 0 END) AS active_employees,
                SUM(CASE WHEN e.status = 'inactive' THEN 1 ELSE 0 END) AS inactive_employees")
            ->join('b2b_employees e', 'e.b2b_company_id = c.id AND e.deleted_at IS NULL', 'left')
            ->where('c.deleted_at IS NULL')
            ->groupBy('c.id, c.company_code, c.company_name, c.industry, c.city, c.status')
            ->orderBy('total_employees', 'DESC')
            ->orderBy('c.company_name', 'ASC')
            ->get()
            ->getResultArray();

        $recentEmployees = $this->getEmployeesList(['limit' => $recentLimit]);

        return [
            'stats' => [
                'total_employees'    => $totalEmployees,
                'active_employees'   => $activeEmployees,
                'inactive_employees' => $inactiveEmployees,
                'total_branches'     => $totalBranches,
                'total_companies'    => $totalCompanies,
                'active_companies'   => $activeCompanies,
            ],
            'branch_breakdown'  => $branchBreakdown,
            'company_breakdown' => $companyBreakdown,
            'recent_employees'  => $recentEmployees,
        ];
    }

    /**
     * Fetch joined B2B employee list with optional filters.
     */
    public function getEmployeesList(array $filters = []): array
    {
        B2bCompanyModel::ensureTablesExist();

        $builder = $this->db->table('b2b_employees e')
            ->select("e.*, c.company_name, c.company_code, c.status AS company_status,
                b.name AS branch_name, b.code AS branch_code, b.city AS branch_city,
                d.department_name, des.designation_name")
            ->join('b2b_companies c', 'c.id = e.b2b_company_id AND c.deleted_at IS NULL', 'left')
            ->join('branches b', 'b.id = e.branch_id AND b.deleted_at IS NULL', 'left')
            ->join('department d', 'd.id = e.department_id', 'left')
            ->join('designation des', 'des.id = e.designation_id', 'left')
            ->where('e.deleted_at IS NULL');

        if (!empty($filters['only_employee_id'])) {
            $builder->where('e.id', (int) $filters['only_employee_id']);
        }
        if (!empty($filters['branch_id'])) {
            $builder->where('e.branch_id', (int) $filters['branch_id']);
        }
        if (!empty($filters['company_id'])) {
            $builder->where('e.b2b_company_id', (int) $filters['company_id']);
        }
        if (!empty($filters['department_id'])) {
            $builder->where('e.department_id', (int) $filters['department_id']);
        }
        if (!empty($filters['designation_id'])) {
            $builder->where('e.designation_id', (int) $filters['designation_id']);
        }
        if (!empty($filters['status']) && in_array(strtolower((string) $filters['status']), ['active', 'inactive'], true)) {
            $builder->where('e.status', strtolower((string) $filters['status']));
        }
        if (!empty($filters['search'])) {
            $q = trim((string) $filters['search']);
            $builder->groupStart()
                ->like('e.employee_code', $q)
                ->orLike('e.first_name', $q)
                ->orLike('e.last_name', $q)
                ->orLike("CONCAT(e.first_name, ' ', COALESCE(e.last_name, ''))", $q)
                ->orLike('e.email', $q)
                ->orLike('e.mobile', $q)
                ->orLike('b.name', $q)
                ->orLike('b.code', $q)
                ->orLike('c.company_name', $q)
                ->orLike('d.department_name', $q)
                ->orLike('des.designation_name', $q)
                ->groupEnd();
        }

        $builder->orderBy('e.created_at', 'DESC')->orderBy('e.id', 'DESC');

        if (!empty($filters['limit']) && (int) $filters['limit'] > 0) {
            $builder->limit((int) $filters['limit']);
        }

        return $builder->get()->getResultArray();
    }

    /**
     * Resolve active B2B employee linked to an authenticated portal user (by user_id or email fallback).
     */
    public function findByAuthUser(object $authUser): ?array
    {
        B2bCompanyModel::ensureTablesExist();
        $userId = (int) ($authUser->sub ?? $authUser->id ?? 0);
        if ($userId <= 0) {
            return null;
        }

        $row = $this->where('user_id', $userId)
            ->where('deleted_at IS NULL')
            ->first();
        if ($row) {
            return $this->getEmployeeProfile((int) $row['id']);
        }

        $email = trim((string) ($authUser->email ?? ''));
        if ($email === '') {
            $uRow  = $this->db->table('users')->select('email')->where('id', $userId)->get()->getRowArray();
            $email = trim((string) ($uRow['email'] ?? ''));
        }
        if ($email !== '') {
            $row = $this->where('LOWER(email)', strtolower($email))
                ->where('deleted_at IS NULL')
                ->first();
            if ($row) {
                if (empty($row['user_id'])) {
                    $this->update((int) $row['id'], ['user_id' => $userId]);
                }
                return $this->getEmployeeProfile((int) $row['id']);
            }
        }

        return null;
    }

    /**
     * Fetch full joined profile of a single B2B employee.
     */
    public function getEmployeeProfile(int $id): ?array
    {
        B2bCompanyModel::ensureTablesExist();

        $row = $this->db->table('b2b_employees e')
            ->select("e.*,
                b.name AS branch_name, b.code AS branch_code, b.city AS branch_city,
                b.phone AS branch_phone, b.address AS branch_address,
                c.company_name, c.company_code, c.contact_person AS company_contact_person,
                c.email AS company_email, c.phone AS company_phone, c.city AS company_city,
                c.state AS company_state, c.industry AS company_industry, c.address AS company_address,
                d.department_name, des.designation_name")
            ->join('branches b', 'b.id = e.branch_id AND b.deleted_at IS NULL', 'left')
            ->join('b2b_companies c', 'c.id = e.b2b_company_id AND c.deleted_at IS NULL', 'left')
            ->join('department d', 'd.id = e.department_id', 'left')
            ->join('designation des', 'des.id = e.designation_id', 'left')
            ->where('e.id', $id)
            ->where('e.deleted_at IS NULL')
            ->get()
            ->getRowArray();

        return $row ?: null;
    }
}
