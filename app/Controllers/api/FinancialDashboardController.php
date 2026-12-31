<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class FinancialDashboardController extends ResourceController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
        helper(['company', 'salary_permission']);
    }

    private function getAuthorizedUser()
    {
        $user = $this->authService->check();
        if (!$user) {
            return null;
        }
        $role = strtolower((string) ($user->role ?? ''));
        if (!in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin'], true)) {
            return false;
        }
        if (!in_array($role, ['admin', 'global_hr'], true) && !can_view_salary(null, $user)) {
            return false;
        }
        return $user;
    }

    /**
     * GET /financial-dashboard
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

        $db   = \Config\Database::connect();
        $role = strtolower((string) ($user->role ?? ''));

        $branchesQuery = $db->table('branches')
            ->select('id, name')
            ->where('status', 'active')
            ->where('deleted_at IS NULL');

        $forcedBranchId = 0;
        if ($role === 'branch_admin') {
            $forcedBranchId = (int) ($this->authService->getBranchId() ?? 0);
            if ($forcedBranchId > 0) {
                $branchesQuery->where('id', $forcedBranchId);
            }
        }
        $branches = $branchesQuery->orderBy('name', 'ASC')->get()->getResultArray();

        $deptQuery = $db->table('department')->select('id, department_name, branch_id');
        if ($forcedBranchId > 0) {
            $deptQuery->groupStart()
                ->where('branch_id', $forcedBranchId)
                ->orWhere('branch_id IS NULL')
            ->groupEnd();
        }
        $departments = $deptQuery->orderBy('department_name', 'ASC')->get()->getResultArray();

        $activeBranch = $forcedBranchId > 0
            ? $forcedBranchId
            : (int) (session()->get('admin_active_branch') ?? 0);

        $curYear = (int) date('Y');
        $yearOptions = [];
        for ($y = $curYear + 1; $y >= $curYear - 3; $y--) {
            $yearOptions[] = [
                'value' => (string) $y,
                'label' => 'Financial Year ' . $y,
            ];
        }

        return view('financial/dashboard', [
            'branches'       => $branches,
            'departments'    => $departments,
            'selectedBranch' => $activeBranch,
            'yearOptions'    => $yearOptions,
            'defaultYear'    => (string) $curYear,
            'role'           => $role,
            'branchLocked'   => ($forcedBranchId > 0),
        ]);
    }

    /**
     * GET /api/financial-dashboard/data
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
        $year         = (int) ($this->request->getGet('year') ?? date('Y'));
        if ($year < 2020 || $year > 2050) {
            $year = (int) date('Y');
        }

        if ($role === 'branch_admin') {
            $bId = (int) ($this->authService->getBranchId() ?? 0);
            if ($bId > 0) {
                $branchId = $bId;
            }
        }

        $startDate = sprintf('%04d-01-01', $year);
        $endDate   = sprintf('%04d-12-31', $year);

        // Active branch count
        $activeBranchBuilder = $db->table('branches')
            ->where('status', 'active')
            ->where('deleted_at IS NULL');
        if ($branchId > 0) {
            $activeBranchBuilder->where('id', $branchId);
        }
        $activeBranchCount = (int) $activeBranchBuilder->countAllResults();

        // 1. Monthly Payroll records for selected year
        $payrollRows = [];
        if ($db->tableExists('payroll')) {
            try {
                $payrollBuilder = $db->table('payroll p')
                    ->select('p.id, p.user_id, p.month_year, p.salary_amount, p.net_salary, p.salary_deduction, p.payment_status,
                              u.branch_id, COALESCE(u.department_id, ui.department_id) AS dept_id,
                              COALESCE(b.name, "Unassigned Branch") AS branch_name,
                              COALESCE(d.department_name, "Unassigned Dept") AS dept_name')
                    ->join('users u', 'u.id = p.user_id', 'left')
                    ->join('user_info ui', 'ui.user_id = u.id', 'left')
                    ->join('branches b', 'b.id = u.branch_id', 'left')
                    ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
                    ->like('p.month_year', $year . '-', 'after');

                if ($branchId > 0) {
                    $payrollBuilder->where('u.branch_id', $branchId);
                }
                if ($departmentId > 0) {
                    $payrollBuilder->where('COALESCE(u.department_id, ui.department_id)', $departmentId);
                }
                $payrollRows = $payrollBuilder->get()->getResultArray();
            } catch (\Throwable $e) {
                $payrollRows = [];
            }
        }

        $monthlySalary     = array_fill(1, 12, 0.0);
        $salaryByBranch    = [];
        $salaryByDept      = [];
        $salaryEmployees   = [];
        $totalSalaryExp    = 0.0;
        $paidSalaryExp     = 0.0;
        $payrollDedTotal   = 0.0;

        foreach ($payrollRows as $pr) {
            $amt = (float) ($pr['net_salary'] ?? $pr['salary_amount'] ?? 0);
            if ($amt <= 0 && !empty($pr['salary_amount'])) {
                $amt = (float) $pr['salary_amount'];
            }
            $totalSalaryExp  += $amt;
            $payrollDedTotal += (float) ($pr['salary_deduction'] ?? 0);
            if (strtolower((string) ($pr['payment_status'] ?? '')) === 'paid') {
                $paidSalaryExp += $amt;
            }

            $parts = explode('-', (string) ($pr['month_year'] ?? ''));
            $mIdx  = (int) ($parts[1] ?? 0);
            if ($mIdx >= 1 && $mIdx <= 12) {
                $monthlySalary[$mIdx] += $amt;
            }

            $bName = $pr['branch_name'] ?: 'Unassigned Branch';
            $dName = $pr['dept_name'] ?: 'Unassigned Dept';
            $uid   = (int) ($pr['user_id'] ?? 0);

            if (!isset($salaryByBranch[$bName])) {
                $salaryByBranch[$bName] = ['name' => $bName, 'amount' => 0.0, 'users' => []];
            }
            $salaryByBranch[$bName]['amount'] += $amt;
            if ($uid > 0) {
                $salaryByBranch[$bName]['users'][$uid] = true;
            }

            if (!isset($salaryByDept[$dName])) {
                $salaryByDept[$dName] = ['name' => $dName, 'amount' => 0.0, 'users' => []];
            }
            $salaryByDept[$dName]['amount'] += $amt;
            if ($uid > 0) {
                $salaryByDept[$dName]['users'][$uid] = true;
            }

            if ($uid > 0) {
                $salaryEmployees[$uid] = true;
            }
        }

        // Include Direct Daily Payrolls when not filtering to a specific department
        if ($departmentId === 0 && $db->tableExists('direct_daily_payrolls')) {
            $ddpBuilder = $db->table('direct_daily_payrolls ddp')
                ->select('ddp.total_amount, ddp.month_year, ddp.payment_date, ddp.payment_status, ddp.branch_id, COALESCE(b.name, "Direct Daily Staff") AS branch_name')
                ->join('branches b', 'b.id = ddp.branch_id', 'left')
                ->groupStart()
                    ->like('ddp.month_year', $year . '-', 'after')
                    ->orGroupStart()
                        ->where('ddp.payment_date >=', $startDate)
                        ->where('ddp.payment_date <=', $endDate)
                    ->groupEnd()
                ->groupEnd();
            if ($branchId > 0) {
                $ddpBuilder->where('ddp.branch_id', $branchId);
            }
            $ddpRows = $ddpBuilder->get()->getResultArray();
            foreach ($ddpRows as $dr) {
                $amt = (float) ($dr['total_amount'] ?? 0);
                $totalSalaryExp += $amt;
                if (strtolower((string) ($dr['payment_status'] ?? '')) === 'paid') {
                    $paidSalaryExp += $amt;
                }
                $mIdx = 0;
                if (!empty($dr['month_year']) && str_contains((string) $dr['month_year'], '-')) {
                    $mIdx = (int) explode('-', (string) $dr['month_year'])[1];
                } elseif (!empty($dr['payment_date'])) {
                    $mIdx = (int) date('n', strtotime((string) $dr['payment_date']));
                }
                if ($mIdx >= 1 && $mIdx <= 12) {
                    $monthlySalary[$mIdx] += $amt;
                }
                $bName = $dr['branch_name'] ?: 'Direct Daily Staff';
                if (!isset($salaryByBranch[$bName])) {
                    $salaryByBranch[$bName] = ['name' => $bName, 'amount' => 0.0, 'users' => []];
                }
                $salaryByBranch[$bName]['amount'] += $amt;

                $dName = 'Direct Daily Payroll';
                if (!isset($salaryByDept[$dName])) {
                    $salaryByDept[$dName] = ['name' => $dName, 'amount' => 0.0, 'users' => []];
                }
                $salaryByDept[$dName]['amount'] += $amt;
            }
        }

        // 2. Employee Expenses for selected year
        $expRows = [];
        if ($db->tableExists('expenses')) {
            try {
                $expBuilder = $db->table('expenses e')
                    ->select('e.id, e.title, e.amount, e.status, e.expense_date, COALESCE(ec.name, "Uncategorized") AS category_name,
                              COALESCE(b.name, "Unassigned Branch") AS branch_name,
                              COALESCE(d.department_name, "Unassigned Dept") AS dept_name')
                    ->join('expense_categories ec', 'ec.id = e.category_id', 'left')
                    ->join('users u', 'u.id = COALESCE(NULLIF(e.paid_by, 0), e.created_by)', 'left')
                    ->join('user_info ui', 'ui.user_id = u.id', 'left')
                    ->join('branches b', 'b.id = u.branch_id', 'left')
                    ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
                    ->where('e.expense_date >=', $startDate)
                    ->where('e.expense_date <=', $endDate)
                    ->where('LOWER(e.status) !=', 'rejected');

                if ($branchId > 0) {
                    $expBuilder->where('u.branch_id', $branchId);
                }
                if ($departmentId > 0) {
                    $expBuilder->where('COALESCE(u.department_id, ui.department_id)', $departmentId);
                }
                $expRows = $expBuilder->get()->getResultArray();
            } catch (\Throwable $e) {
                $expRows = [];
            }
        }

        $totalEmpExp   = 0.0;
        $paidEmpExp    = 0.0;
        $expByCategory = [];
        $expByBranch   = [];
        $expByDept     = [];

        foreach ($expRows as $er) {
            $amt = (float) ($er['amount'] ?? 0);
            $totalEmpExp += $amt;
            if (strtolower((string) ($er['status'] ?? '')) === 'approved') {
                $paidEmpExp += $amt;
            }

            $cName = $er['category_name'] ?: 'General';
            $bName = $er['branch_name'] ?: 'Unassigned Branch';
            $dName = $er['dept_name'] ?: 'Unassigned Dept';

            if (!isset($expByCategory[$cName])) {
                $expByCategory[$cName] = ['name' => $cName, 'amount' => 0.0, 'count' => 0];
            }
            $expByCategory[$cName]['amount'] += $amt;
            $expByCategory[$cName]['count']++;

            if (!isset($expByBranch[$bName])) {
                $expByBranch[$bName] = ['name' => $bName, 'amount' => 0.0, 'count' => 0];
            }
            $expByBranch[$bName]['amount'] += $amt;
            $expByBranch[$bName]['count']++;

            if (!isset($expByDept[$dName])) {
                $expByDept[$dName] = ['name' => $dName, 'amount' => 0.0, 'count' => 0];
            }
            $expByDept[$dName]['amount'] += $amt;
            $expByDept[$dName]['count']++;
        }

        // 3. Advance Salary / Loans (safe optional lookup; defaults cleanly to 0 if tables absent)
        $advSalaryTotal   = 0.0;
        $advSalaryReturn  = 0.0;
        $loanDisbursed    = 0.0;
        $loanReturn       = 0.0;

        // 4. Outflow Totals & Shares
        $grossOutflow = $totalSalaryExp + $totalEmpExp + $advSalaryTotal + $loanDisbursed;
        $totalRecoveries = $advSalaryReturn + $loanReturn;
        $netOutflow   = max(0.0, $grossOutflow - $totalRecoveries);

        $pct = fn(float $part, float $whole): float => $whole > 0 ? round(($part / $whole) * 100, 1) : 0.0;

        // Format ranked breakdowns
        $salaryBranchList = $this->formatUnitBreakdown($salaryByBranch, $totalSalaryExp, true);
        $salaryDeptList   = $this->formatUnitBreakdown($salaryByDept, $totalSalaryExp, true);
        $expBranchList    = $this->formatUnitBreakdown($expByBranch, $totalEmpExp, false);
        $expDeptList      = $this->formatUnitBreakdown($expByDept, $totalEmpExp, false);
        $expCatList       = $this->formatUnitBreakdown($expByCategory, $totalEmpExp, false);

        // 12-month salary series + simple linear/average forecast for remaining empty months
        $monthLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $actualSeries = [];
        $nonZeroMonths = [];
        for ($m = 1; $m <= 12; $m++) {
            $val = round($monthlySalary[$m], 2);
            $actualSeries[] = $val;
            if ($val > 0) {
                $nonZeroMonths[] = $val;
            }
        }
        $monthlyAvg = count($nonZeroMonths) > 0 ? round(array_sum($nonZeroMonths) / count($nonZeroMonths), 2) : 0.0;
        $forecastSeries = [];
        for ($m = 0; $m < 12; $m++) {
            $forecastSeries[] = $actualSeries[$m] > 0 ? $actualSeries[$m] : $monthlyAvg;
        }

        $salaryPaidPct = $totalSalaryExp > 0 ? round(($paidSalaryExp / $totalSalaryExp) * 100, 0) : 0;
        $expPaidPct    = $totalEmpExp > 0 ? round(($paidEmpExp / $totalEmpExp) * 100, 0) : 0;

        return $this->respond([
            'status' => true,
            'data'   => [
                'year'            => $year,
                'year_label'      => 'FY ' . $year,
                'month_label'     => date('F Y'),
                'active_branches' => $activeBranchCount,
                'kpis' => [
                    'salary_expenses' => [
                        'amount'     => round($totalSalaryExp, 2),
                        'pct'        => $pct($totalSalaryExp, $grossOutflow),
                        'paid_pct'   => $salaryPaidPct,
                        'status_sub' => $totalSalaryExp > 0 ? "{$salaryPaidPct}% Disbursed" : 'No Payroll Run',
                    ],
                    'employee_expenses' => [
                        'amount'     => round($totalEmpExp, 2),
                        'pct'        => $pct($totalEmpExp, $grossOutflow),
                        'paid_pct'   => $expPaidPct,
                        'status_sub' => $totalEmpExp > 0 ? "{$expPaidPct}% Approved" : 'No Claims',
                    ],
                    'advance_salary' => [
                        'amount'     => round($advSalaryTotal, 2),
                        'pct'        => $pct($advSalaryTotal, $grossOutflow),
                        'badge'      => $advSalaryTotal > 0 ? 'Active' : 'No Balance',
                        'status_sub' => $payrollDedTotal > 0 ? 'Payroll Offset Active' : 'Zero Payroll Offset',
                    ],
                    'loan_expenses' => [
                        'amount'     => round($loanDisbursed, 2),
                        'pct'        => $pct($loanDisbursed, $grossOutflow),
                        'status_sub' => $loanDisbursed > 0 ? 'Active Loans' : 'No Disbursements',
                    ],
                    'advance_return' => [
                        'amount'     => round($advSalaryReturn, 2),
                        'collected_pct' => $advSalaryTotal > 0 ? round(($advSalaryReturn / $advSalaryTotal) * 100, 1) : 0.0,
                    ],
                    'loan_return' => [
                        'amount'     => round($loanReturn, 2),
                        'collected_pct' => $loanDisbursed > 0 ? round(($loanReturn / $loanDisbursed) * 100, 1) : 0.0,
                    ],
                ],
                'distribution' => [
                    'gross_outflow'   => round($grossOutflow, 2),
                    'net_outflow'     => round($netOutflow, 2),
                    'salary_amount'   => round($totalSalaryExp, 2),
                    'salary_pct'      => $pct($totalSalaryExp, $grossOutflow),
                    'expense_amount'  => round($totalEmpExp, 2),
                    'expense_pct'     => $pct($totalEmpExp, $grossOutflow),
                    'advance_amount'  => round($advSalaryTotal, 2),
                    'advance_pct'     => $pct($advSalaryTotal, $grossOutflow),
                    'loan_amount'     => round($loanDisbursed, 2),
                    'loan_pct'        => $pct($loanDisbursed, $grossOutflow),
                    'advance_return'  => round($advSalaryReturn, 2),
                    'loan_return'     => round($loanReturn, 2),
                ],
                'salary_breakdown' => [
                    'total'      => round($totalSalaryExp, 2),
                    'by_branch'  => $salaryBranchList,
                    'by_dept'    => $salaryDeptList,
                    'staff_count'=> count($salaryEmployees),
                ],
                'yearly_salary' => [
                    'labels'      => $monthLabels,
                    'actuals'     => $actualSeries,
                    'forecast'    => $forecastSeries,
                    'total'       => round($totalSalaryExp, 2),
                    'monthly_avg' => $monthlyAvg,
                ],
                'expense_categories' => [
                    'total'       => round($totalEmpExp, 2),
                    'total_claims'=> count($expRows),
                    'items'       => $expCatList,
                ],
                'expense_breakdown' => [
                    'total'     => round($totalEmpExp, 2),
                    'by_branch' => $expBranchList,
                    'by_dept'   => $expDeptList,
                ],
                'advance_salary_panel' => [
                    'total'     => round($advSalaryTotal, 2),
                    'by_branch' => [],
                    'by_dept'   => [],
                ],
                'advance_return_panel' => [
                    'total'     => round($advSalaryReturn, 2),
                    'by_branch' => [],
                    'by_dept'   => [],
                ],
                'loan_panel' => [
                    'disbursed'   => round($loanDisbursed, 2),
                    'recovered'   => round($loanReturn, 2),
                    'outstanding' => round(max(0.0, $loanDisbursed - $loanReturn), 2),
                    'recovery_pct'=> $loanDisbursed > 0 ? round(($loanReturn / $loanDisbursed) * 100, 1) : 100.0,
                    'by_branch'   => [],
                    'by_dept'     => [],
                ],
            ],
        ]);
    }

    private function formatUnitBreakdown(array $map, float $total, bool $includeUsers): array
    {
        $list = [];
        foreach ($map as $row) {
            $amt = round((float) ($row['amount'] ?? 0), 2);
            $item = [
                'name'   => $row['name'],
                'amount' => $amt,
                'pct'    => $total > 0 ? round(($amt / $total) * 100, 1) : 0.0,
            ];
            if ($includeUsers) {
                $item['staff_count'] = count($row['users'] ?? []);
            } else {
                $item['count'] = (int) ($row['count'] ?? 0);
            }
            $list[] = $item;
        }
        usort($list, fn($a, $b) => $b['amount'] <=> $a['amount']);
        return $list;
    }
}
