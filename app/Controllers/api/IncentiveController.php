<?php

namespace App\Controllers\Api;

use App\Models\DepartmentModel;
use App\Models\EmployeeIncentiveModel;
use App\Models\PayrollModel;
use App\Models\UserInfoModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class IncentiveController extends ResourceController
{
    private EmployeeIncentiveModel $incentiveModel;
    private AuthService $authService;

    private const POS_SALES_API_URL = 'https://koravia.fableadtech.com/api/reports/staff-product-sales';

    private const ALLOWED_TYPES = [
        'Performance',
        'Sales Target',
        'Festival',
        'Attendance',
        'Other',
    ];

    public function __construct()
    {
        $this->incentiveModel = new EmployeeIncentiveModel();
        $this->authService    = new AuthService(service('request'));
    }

    /**
     * Ensure current web session user has payroll access (admin or hr).
     */
    private function checkPageAccess()
    {
        $role = strtolower((string) (session()->get('role') ?? ''));
        if (!in_array($role, ['admin', 'hr'], true) || !can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Access denied. You do not have permission to view salary or incentives.');
        }
        return null;
    }

    /**
     * Ensure current API user (JWT or session) has payroll access (admin or hr) and salary.view permission.
     */
    private function checkApiAccess()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized: Token missing or invalid')];
        }
        if (!in_array(strtolower((string) ($user->role ?? '')), ['admin', 'hr'], true) || !can_view_salary(null, $user)) {
            return [null, $this->failForbidden('Forbidden: You do not have permission to view or manage salary/incentives.')];
        }
        return [$user, null];
    }

    /**
     * Render Add Incentive page: GET /addIncentive
     */
    public function addPage()
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        $departmentModel = new DepartmentModel();
        $departments     = $departmentModel->orderBy('department_name', 'ASC')->findAll();

        $prefillMonth = (int) $this->request->getGet('month');
        $prefillYear  = (int) $this->request->getGet('year');
        $prefillType  = trim((string) $this->request->getGet('incentive_type'));

        $prefill = [
            'department_id'  => $this->request->getGet('department_id') ?: 'all',
            'employee_id'    => (int) ($this->request->getGet('employee_id') ?: 0),
            'month'          => ($prefillMonth >= 1 && $prefillMonth <= 12) ? $prefillMonth : (int) date('n'),
            'year'           => ($prefillYear >= 2000 && $prefillYear <= 2100) ? $prefillYear : (int) date('Y'),
            'incentive_type' => in_array($prefillType, self::ALLOWED_TYPES, true) ? $prefillType : '',
            'remarks'        => trim((string) ($this->request->getGet('remarks') ?? '')),
        ];

        return view('payroll/add_incentive', [
            'departments'    => $departments,
            'incentiveTypes' => self::ALLOWED_TYPES,
            'incentive'      => null,
            'prefill'        => $prefill,
        ]);
    }

    /**
     * Render Edit Incentive page: GET /editIncentive/(:num)
     */
    public function editPage($id = null)
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        $incentive = $this->incentiveModel->find((int) $id);
        if (!$incentive) {
            return redirect()->to('/manageIncentive')->with('error', 'Incentive record not found.');
        }

        $departmentModel = new DepartmentModel();
        $departments     = $departmentModel->orderBy('department_name', 'ASC')->findAll();

        return view('payroll/add_incentive', [
            'departments'    => $departments,
            'incentiveTypes' => self::ALLOWED_TYPES,
            'incentive'      => $incentive,
        ]);
    }

    /**
     * Render Manage Incentive list page: GET /manageIncentive
     */
    public function managePage()
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        $departmentModel = new DepartmentModel();
        $departments     = $departmentModel->orderBy('department_name', 'ASC')->findAll();
        $branches        = (new \App\Models\BranchModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll();

        return view('payroll/manage_incentive', [
            'departments'    => $departments,
            'branches'       => $branches,
            'incentiveTypes' => self::ALLOWED_TYPES,
        ]);
    }

    /**
     * Resolve effective base salary for an employee from their payroll record first,
     * falling back to salary_increment_history / user_info.salary if no payroll record exists yet.
     */
    private function resolveBaseSalary(int $employeeId, int $month, int $year): float
    {
        $monthYear = sprintf('%04d-%02d', $year, $month);

        $payrollModel = new PayrollModel();
        $payrollForMonth = $payrollModel
            ->where('user_id', $employeeId)
            ->where('month_year', $monthYear)
            ->orderBy('id', 'DESC')
            ->first();

        if ($payrollForMonth && (float) ($payrollForMonth['salary_amount'] ?? 0) > 0) {
            return round((float) $payrollForMonth['salary_amount'], 2);
        }

        $latestPayroll = $payrollModel
            ->where('user_id', $employeeId)
            ->orderBy('month_year', 'DESC')
            ->orderBy('id', 'DESC')
            ->first();

        if ($latestPayroll && (float) ($latestPayroll['salary_amount'] ?? 0) > 0) {
            return round((float) $latestPayroll['salary_amount'], 2);
        }

        // Fallback to user_info + increment history if employee has no payroll record yet
        $userInfoModel = new UserInfoModel();
        $userInfo      = $userInfoModel->where('user_id', $employeeId)->first();
        $effective     = (float) ($userInfo['salary'] ?? 0);

        $payrollMonthEnd = date('Y-m-t', strtotime($monthYear . '-01'));
        $db              = \Config\Database::connect();
        $increments      = $db->table('salary_increment_history')
            ->where('employee_id', $employeeId)
            ->orderBy('effective_from_date', 'DESC')
            ->get()
            ->getResultArray();

        if (!empty($increments)) {
            $found = null;
            $matchedLatest = false;
            foreach ($increments as $idx => $inc) {
                if (($inc['effective_from_date'] ?? '') <= $payrollMonthEnd) {
                    $found = (float) $inc['new_salary'];
                    $matchedLatest = ($idx === 0);
                    break;
                }
            }
            if ($found !== null) {
                if (!($matchedLatest && $effective > 0 && abs($effective - $found) > 0.001)) {
                    $effective = $found;
                }
            } else {
                $oldest    = end($increments);
                $effective = (float) ($oldest['previous_salary'] ?? $effective);
            }
        }

        return round($effective, 2);
    }

    /**
     * GET /api/incentives/employees?department_id=...
     * Returns active employees filtered by department (excluding super admin).
     */
    public function getEmployees()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $departmentId = $this->request->getGet('department_id');
        $branchId     = $this->request->getGet('branch_id');

        $db      = \Config\Database::connect();
        $builder = $db->table('users')
            ->select('users.id, users.role, users.branch_id, user_info.firstname, user_info.lastname, user_info.employee_id as emp_code, user_info.department_id, department.department_name')
            ->join('user_info', 'user_info.user_id = users.id', 'inner')
            ->join('department', 'department.id = user_info.department_id', 'left')
            ->where('users.is_deleted', 0)
            ->where('users.role !=', 'admin')
            ->where("(LOWER(user_info.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR user_info.status IS NULL)");

        if (!empty($branchId) && $branchId !== 'all' && ctype_digit((string) $branchId)) {
            $builder->where('users.branch_id', (int) $branchId);
        }
        if (!empty($departmentId) && $departmentId !== 'all') {
            $builder->where('user_info.department_id', (int) $departmentId);
        }

        $rows = $builder->orderBy('user_info.firstname', 'ASC')->get()->getResultArray();

        $employees = array_map(static function ($row) {
            $fullName = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? ''));
            $empCode  = !empty($row['emp_code']) ? $row['emp_code'] : ('K-' . str_pad((string) $row['id'], 4, '0', STR_PAD_LEFT));
            return [
                'id'              => (int) $row['id'],
                'name'            => $fullName,
                'emp_code'        => $empCode,
                'department_id'   => $row['department_id'] ? (int) $row['department_id'] : null,
                'department_name' => $row['department_name'] ?? 'N/A',
            ];
        }, $rows);

        return $this->respond([
            'status'    => true,
            'employees' => $employees,
        ]);
    }

    /**
     * GET /api/incentives/policy-calc?branch_id=...&department_id=...
     * Returns matching active incentive policy, department individual target, and slabs.
     */
    public function getPolicyCalculation()
    {
        [, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $branchRaw = $this->request->getGet('branch_id');
        $deptRaw   = $this->request->getGet('department_id');
        $branchId  = ($branchRaw !== null && $branchRaw !== '' && $branchRaw !== 'all' && ctype_digit((string) $branchRaw)) ? (int) $branchRaw : null;
        $deptId    = ($deptRaw !== null && $deptRaw !== '' && $deptRaw !== 'all' && ctype_digit((string) $deptRaw)) ? (int) $deptRaw : null;

        $db = \Config\Database::connect();
        if (!$db->tableExists('incentive_policies')) {
            return $this->respond(['status' => true, 'policy' => null, 'slabs' => []]);
        }

        $policy = null;
        if ($branchId !== null) {
            $policy = $db->table('incentive_policies')
                ->where('branch_id', $branchId)
                ->where('is_active', 1)
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
        }
        if (!$policy) {
            $policy = $db->table('incentive_policies')
                ->where('is_active', 1)
                ->orderBy('branch_id IS NULL', 'DESC', false)
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
        }

        if (!$policy) {
            return $this->respond(['status' => true, 'policy' => null, 'slabs' => []]);
        }

        $policyId = (int) $policy['id'];
        $deptTarget = null;
        if ($deptId !== null && $db->tableExists('incentive_policy_departments')) {
            $deptTarget = $db->table('incentive_policy_departments')
                ->where('policy_id', $policyId)
                ->where('department_id', $deptId)
                ->get()
                ->getRowArray();
        }

        $slabs = [];
        if ($db->tableExists('incentive_policy_slabs')) {
            $slabs = $db->table('incentive_policy_slabs')
                ->where('policy_id', $policyId)
                ->orderBy('min_achievement_pct', 'ASC')
                ->orderBy('sort_order', 'ASC')
                ->get()
                ->getResultArray();
        }

        $effectiveTarget = ($deptTarget && (float) ($deptTarget['individual_target'] ?? 0) > 0)
            ? (float) $deptTarget['individual_target']
            : (float) ($policy['monthly_target_amount'] ?? 0);

        return $this->respond([
            'status'           => true,
            'policy'           => [
                'id'                    => $policyId,
                'policy_name'           => (string) ($policy['policy_name'] ?? ''),
                'branch_id'             => $policy['branch_id'] !== null ? (int) $policy['branch_id'] : null,
                'monthly_target_amount' => (float) ($policy['monthly_target_amount'] ?? 0),
                'max_cap_percent'       => $policy['max_cap_percent'] !== null ? (float) $policy['max_cap_percent'] : null,
                'min_achievement_pct'   => (float) ($policy['min_achievement_pct'] ?? 0),
            ],
            'department_target' => $deptTarget,
            'effective_target'  => round($effectiveTarget, 2),
            'slabs'             => $slabs,
        ]);
    }

    /**
     * GET /api/incentives/base-salary?employee_id=...&month=...&year=...
     */
    public function getBaseSalary()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $employeeId = (int) $this->request->getGet('employee_id');
        $month      = (int) ($this->request->getGet('month') ?: date('n'));
        $year       = (int) ($this->request->getGet('year') ?: date('Y'));

        if ($employeeId <= 0) {
            return $this->failValidationErrors(['employee_id' => 'Valid employee ID is required.']);
        }

        $baseSalary = $this->resolveBaseSalary($employeeId, $month, $year);

        return $this->respond([
            'status'      => true,
            'base_salary' => $baseSalary,
        ]);
    }

    /**
     * Validate and compute incentive payload for create/update.
     */
    private function validateAndPreparePayload(array $input, ?int $excludeId = null): array
    {
        $employeeId    = (int) ($input['employee_id'] ?? 0);
        $month         = (int) ($input['month'] ?? 0);
        $year          = (int) ($input['year'] ?? 0);
        $incentiveType = trim((string) ($input['incentive_type'] ?? ''));
        $rawPercentage = $input['percentage'] ?? null;
        $remarks       = isset($input['remarks']) ? trim((string) $input['remarks']) : null;

        $errors = [];

        if ($employeeId <= 0) {
            $errors['employee_id'] = 'Employee is required.';
        }
        if ($month < 1 || $month > 12) {
            $errors['month'] = 'Valid Month is required.';
        }
        if ($year < 2000 || $year > 2100) {
            $errors['year'] = 'Valid Year is required.';
        }
        if (empty($incentiveType) || !in_array($incentiveType, self::ALLOWED_TYPES, true)) {
            $errors['incentive_type'] = 'Valid Incentive Type is required.';
        }
        if ($rawPercentage === null || $rawPercentage === '' || !is_numeric($rawPercentage)) {
            $errors['percentage'] = 'Incentive Percentage is required.';
        } else {
            $pct = round((float) $rawPercentage, 2);
            if ($pct <= 0 || $pct > 100) {
                $errors['percentage'] = 'Incentive Percentage must be greater than 0 and no more than 100.';
            }
        }

        if (!empty($errors)) {
            return [null, $errors];
        }

        // Verify employee exists
        $userInfoModel = new UserInfoModel();
        $userInfo      = $userInfoModel->where('user_id', $employeeId)->first();
        if (!$userInfo) {
            return [null, ['employee_id' => 'Selected employee does not exist.']];
        }

        // Prevent duplicate incentive of same type for same employee in same month/year
        $dupBuilder = $this->incentiveModel
            ->where('employee_id', $employeeId)
            ->where('month', $month)
            ->where('year', $year)
            ->where('incentive_type', $incentiveType);

        if ($excludeId !== null) {
            $dupBuilder->where('id !=', $excludeId);
        }

        if ($dupBuilder->first()) {
            $monthName = date('F', mktime(0, 0, 0, $month, 1));
            return [null, [
                'duplicate' => "A '{$incentiveType}' incentive already exists for this employee in {$monthName} {$year}.",
            ]];
        }

        $departmentId    = !empty($input['department_id']) ? (int) $input['department_id'] : (!empty($userInfo['department_id']) ? (int) $userInfo['department_id'] : null);
        $percentage      = round((float) $rawPercentage, 2);
        $baseSalary      = $this->resolveBaseSalary($employeeId, $month, $year);
        $salesAmount     = isset($input['sales_amount']) && is_numeric($input['sales_amount']) ? (float) $input['sales_amount'] : 0.0;
        $submittedAmt    = isset($input['incentive_amount']) && is_numeric($input['incentive_amount']) ? (float) $input['incentive_amount'] : -1.0;

        if ($salesAmount > 0) {
            $policyTarget = 0.0;
            $db = \Config\Database::connect();
            if ($db->tableExists('incentive_policies')) {
                $polQuery = $db->table('incentive_policies')->where('is_active', 1);
                if (!empty($input['branch_id']) && ctype_digit((string) $input['branch_id'])) {
                    $polQuery->where('branch_id', (int) $input['branch_id']);
                }
                $pol = $polQuery->orderBy('id', 'DESC')->get()->getRowArray();
                if ($pol) {
                    $policyTarget = (float) ($pol['monthly_target_amount'] ?? 0);
                    if ($departmentId && $db->tableExists('incentive_policy_departments')) {
                        $dt = $db->table('incentive_policy_departments')
                            ->where('policy_id', (int) $pol['id'])
                            ->where('department_id', $departmentId)
                            ->get()
                            ->getRowArray();
                        if ($dt && (float) ($dt['individual_target'] ?? 0) > 0) {
                            $policyTarget = (float) $dt['individual_target'];
                        }
                    }
                }
            }
            if ($policyTarget > 0 && $salesAmount > ($policyTarget * 3)) {
                return [null, [
                    'sales_amount' => 'Actual Sales Amount exceeds 300% of Target (₹' . number_format($policyTarget * 3, 0) . '). Cannot enter above 300%.',
                ]];
            }
        }

        if (($salesAmount > 0 || $excludeId !== null) && $submittedAmt >= 0) {
            $incentiveAmount = round($submittedAmt, 2);
        } else {
            $incentiveAmount = round(($baseSalary * $percentage) / 100, 2);
        }

        return [[
            'employee_id'      => $employeeId,
            'department_id'    => $departmentId,
            'incentive_type'   => $incentiveType,
            'percentage'       => $percentage,
            'base_salary'      => $baseSalary,
            'incentive_amount' => $incentiveAmount,
            'month'            => $month,
            'year'             => $year,
            'remarks'          => $remarks,
        ], null];
    }

    /**
     * POST /api/incentives/create
     */
    public function create()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $input = $this->request->getPost();
        if (empty($input)) {
            $json = $this->request->getJSON(true);
            if (is_array($json)) {
                $input = $json;
            }
        }

        [$payload, $errors] = $this->validateAndPreparePayload($input);
        if ($errors !== null) {
            $firstMsg = reset($errors);
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => false,
                'message' => $firstMsg,
                'errors'  => $errors,
            ]);
        }

        $payload['created_by'] = (int) ($user->sub ?? 0);

        $id = $this->incentiveModel->insert($payload);
        if (!$id) {
            return $this->failServerError('Failed to save incentive.');
        }

        return $this->respondCreated([
            'status'  => true,
            'message' => 'Incentive added successfully.',
            'data'    => $this->incentiveModel->find($id),
        ]);
    }

    /**
     * POST /api/incentives/update/(:num)
     */
    public function update($id = null)
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $id       = (int) $id;
        $existing = $this->incentiveModel->find($id);
        if (!$existing) {
            return $this->failNotFound('Incentive record not found.');
        }

        $input = $this->request->getPost();
        if (empty($input)) {
            $json = $this->request->getJSON(true);
            if (is_array($json)) {
                $input = $json;
            }
        }

        [$payload, $errors] = $this->validateAndPreparePayload($input, $id);
        if ($errors !== null) {
            $firstMsg = reset($errors);
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => false,
                'message' => $firstMsg,
                'errors'  => $errors,
            ]);
        }

        if (!$this->incentiveModel->update($id, $payload)) {
            return $this->failServerError('Failed to update incentive.');
        }

        return $this->respond([
            'status'  => true,
            'message' => 'Incentive updated successfully.',
            'data'    => $this->incentiveModel->find($id),
        ]);
    }

    /**
     * DELETE /api/incentives/delete/(:num)
     */
    public function delete($id = null)
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $id       = (int) $id;
        $existing = $this->incentiveModel->find($id);
        if (!$existing) {
            return $this->failNotFound('Incentive record not found.');
        }

        $this->incentiveModel->delete($id);

        return $this->respond([
            'status'  => true,
            'message' => 'Incentive deleted successfully.',
        ]);
    }

    /**
     * Build filtered query for list and export.
     */
    private function buildFilteredListQuery()
    {
        $departmentId = $this->request->getGet('department_id');
        $employeeId   = $this->request->getGet('employee_id');
        $year         = $this->request->getGet('year');
        $month        = $this->request->getGet('month');

        $db      = \Config\Database::connect();
        $builder = $db->table('employee_incentives ei')
            ->select('ei.*, users.branch_id, user_info.firstname, user_info.lastname, user_info.employee_id as emp_code, department.department_name')
            ->join('users', 'users.id = ei.employee_id', 'left')
            ->join('user_info', 'user_info.user_id = ei.employee_id', 'left')
            ->join('department', 'department.id = ei.department_id', 'left');

        if (!empty($departmentId) && $departmentId !== 'all') {
            $builder->where('ei.department_id', (int) $departmentId);
        }
        if (!empty($employeeId) && $employeeId !== 'all') {
            $builder->where('ei.employee_id', (int) $employeeId);
        }
        if (!empty($year) && $year !== 'all') {
            $builder->where('ei.year', (int) $year);
        }
        if (!empty($month) && $month !== 'all') {
            $builder->where('ei.month', (int) $month);
        }

        return $builder->orderBy('ei.year', 'DESC')
            ->orderBy('ei.month', 'DESC')
            ->orderBy('ei.id', 'DESC');
    }

    /**
     * GET /api/incentives/list
     */
    public function list()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $rows = $this->buildFilteredListQuery()->get()->getResultArray();

        $data = array_map(static function ($row) {
            $fullName  = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? ''));
            $empCode   = !empty($row['emp_code']) ? $row['emp_code'] : ('K-' . str_pad((string) $row['employee_id'], 4, '0', STR_PAD_LEFT));
            $monthNum  = (int) $row['month'];
            $monthName = date('F', mktime(0, 0, 0, $monthNum, 1));

            return [
                'id'               => (int) $row['id'],
                'employee_id'      => (int) $row['employee_id'],
                'emp_code'         => $empCode,
                'employee_name'    => $fullName ?: 'N/A',
                'branch_id'        => !empty($row['branch_id']) ? (int) $row['branch_id'] : null,
                'department_id'    => $row['department_id'] ? (int) $row['department_id'] : null,
                'department_name'  => $row['department_name'] ?? 'N/A',
                'incentive_type'   => $row['incentive_type'],
                'percentage'       => (float) $row['percentage'],
                'base_salary'      => (float) $row['base_salary'],
                'incentive_amount' => (float) $row['incentive_amount'],
                'month'            => $monthNum,
                'year'             => (int) $row['year'],
                'month_year_label' => $monthName . ' ' . $row['year'],
                'remarks'          => $row['remarks'] ?? '',
            ];
        }, $rows);

        return $this->respond([
            'status' => true,
            'data'   => $data,
        ]);
    }

    /**
     * GET /api/incentives/export
     */
    public function exportExcel()
    {
        // Support both JWT token and active web session for direct download links
        $sessionRole = strtolower((string) (session()->get('role') ?? ''));
        if (!in_array($sessionRole, ['admin', 'hr'], true)) {
            [$user, $error] = $this->checkApiAccess();
            if ($error) {
                return $error;
            }
        }
        if (!can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden: You do not have permission to export incentives.');
        }

        $rows = $this->buildFilteredListQuery()->get()->getResultArray();

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Employee Incentives');

        $headers = [
            'A1' => 'S.No',
            'B1' => 'Emp ID',
            'C1' => 'Employee Name',
            'D1' => 'Department',
            'E1' => 'Month/Year',
            'F1' => 'Incentive Type',
            'G1' => 'Percentage (%)',
            'H1' => 'Base Salary (INR)',
            'I1' => 'Incentive Amount (INR)',
            'J1' => 'Remarks',
        ];

        foreach ($headers as $cell => $text) {
            $sheet->setCellValue($cell, $text);
        }

        $sheet->getStyle('A1:J1')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F4A33']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(26);

        $rowNum = 2;
        $sno    = 1;
        foreach ($rows as $row) {
            $fullName  = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? ''));
            $empCode   = !empty($row['emp_code']) ? $row['emp_code'] : ('K-' . str_pad((string) $row['employee_id'], 4, '0', STR_PAD_LEFT));
            $monthName = date('F', mktime(0, 0, 0, (int) $row['month'], 1));

            $sheet->setCellValue('A' . $rowNum, $sno++);
            $sheet->setCellValue('B' . $rowNum, $empCode);
            $sheet->setCellValue('C' . $rowNum, $fullName ?: 'N/A');
            $sheet->setCellValue('D' . $rowNum, $row['department_name'] ?? 'N/A');
            $sheet->setCellValue('E' . $rowNum, $monthName . ' ' . $row['year']);
            $sheet->setCellValue('F' . $rowNum, $row['incentive_type']);
            $sheet->setCellValue('G' . $rowNum, (float) $row['percentage']);
            $sheet->setCellValue('H' . $rowNum, (float) $row['base_salary']);
            $sheet->setCellValue('I' . $rowNum, (float) $row['incentive_amount']);
            $sheet->setCellValue('J' . $rowNum, $row['remarks'] ?? '');

            $sheet->getStyle("G{$rowNum}:I{$rowNum}")->getNumberFormat()->setFormatCode('#,##0.00');
            $rowNum++;
        }

        if ($rowNum > 2) {
            $sheet->getStyle('A1:J' . ($rowNum - 1))->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'D9D9D9'],
                    ],
                ],
            ]);
        }

        foreach (range('A', 'J') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer   = new Xlsx($spreadsheet);
        $filename = 'Employee_Incentives_' . date('Y_m_d_His') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $excelOutput = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($excelOutput);
    }

    /**
     * GET /api/incentives/staff-product-sales?from_date=...&to_date=...&branch_id=...
     * Proxies external Korvia POS staff-product-sales report, enriches with HR employee matches,
     * and returns both per-employee totals and product-level sales details.
     */
    public function fetchStaffProductSales()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $today    = date('Y-m-d');
        $fromDate = trim((string) ($this->request->getGet('from_date') ?: date('Y-m-01')));
        $toDate   = trim((string) ($this->request->getGet('to_date') ?: $today));
        $branchId = (int) ($this->request->getGet('branch_id') ?: 1);
        $staffId  = trim((string) ($this->request->getGet('staff_id') ?? ''));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fromDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $toDate)) {
            return $this->failValidationErrors(['date' => 'Valid from_date and to_date (YYYY-MM-DD) are required.']);
        }
        if ($fromDate > $toDate) {
            return $this->failValidationErrors(['date' => 'From Date cannot be after To Date.']);
        }
        if ($branchId <= 0) {
            $branchId = 1;
        }

        $queryParams = [
            'from_date' => $fromDate,
            'to_date'   => $toDate,
            'branch_id' => $branchId,
        ];
        if ($staffId !== '' && ctype_digit($staffId)) {
            $queryParams['staff_id'] = (int) $staffId;
        }

        $apiUrl = self::POS_SALES_API_URL . '?' . http_build_query($queryParams);
        $ch     = curl_init($apiUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 20,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_HTTPHEADER     => ['Accept: application/json'],
            CURLOPT_SSL_VERIFYPEER => true,
        ]);

        $rawResponse = curl_exec($ch);
        $curlErr     = curl_error($ch);
        $httpCode    = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($rawResponse === false || $curlErr !== '') {
            return $this->response->setStatusCode(502)->setJSON([
                'status'  => false,
                'message' => 'Unable to connect to Sales API: ' . ($curlErr ?: 'Unknown error'),
            ]);
        }

        $decoded = json_decode($rawResponse, true);
        if ($httpCode >= 400 || !is_array($decoded) || empty($decoded['status'])) {
            return $this->response->setStatusCode(502)->setJSON([
                'status'  => false,
                'message' => $decoded['message'] ?? "Sales API returned HTTP {$httpCode}.",
            ]);
        }

        $rawRows    = is_array($decoded['data'] ?? null) ? $decoded['data'] : [];
        $hrMatchers = $this->buildHrEmployeeMatchers();

        $staffSummaryMap = [];
        $productRows     = [];

        foreach ($rawRows as $row) {
            $posStaffId   = (int) ($row['staff_id'] ?? 0);
            $posStaffName = trim((string) ($row['staff_name'] ?? 'Unknown'));
            $matchedHr    = $this->matchHrEmployeeByPosName($posStaffName, $hrMatchers);

            $qty        = (int) ($row['total_qty'] ?? 0);
            $amount     = round((float) ($row['total_amount'] ?? 0), 2);
            $billCount  = (int) ($row['bill_count'] ?? 0);
            $lineCount  = (int) ($row['line_count'] ?? 0);
            $rank       = (int) ($row['rank'] ?? 0);
            $prodName   = trim((string) ($row['product_name'] ?? 'N/A'));
            $catName    = trim((string) ($row['category_name'] ?? ''));
            $sku        = trim((string) ($row['sku'] ?? ''));
            $productId  = (int) ($row['product_id'] ?? 0);

            $productEntry = [
                'rank'                    => $rank,
                'product_id'              => $productId,
                'product_name'            => $prodName,
                'category_name'           => $catName !== '' ? $catName : '-',
                'sku'                     => $sku !== '' ? $sku : '-',
                'staff_id'                => $posStaffId,
                'staff_name'              => $posStaffName,
                'total_qty'               => $qty,
                'total_amount'            => $amount,
                'bill_count'              => $billCount,
                'line_count'              => $lineCount,
                'matched_employee_id'     => $matchedHr['id'] ?? null,
                'matched_employee_name'   => $matchedHr['name'] ?? null,
                'matched_emp_code'        => $matchedHr['emp_code'] ?? null,
                'matched_department_id'   => $matchedHr['department_id'] ?? null,
                'matched_department_name' => $matchedHr['department_name'] ?? null,
            ];
            $productRows[] = $productEntry;

            $staffKey = $posStaffId > 0 ? (string) $posStaffId : strtolower($posStaffName);
            if (!isset($staffSummaryMap[$staffKey])) {
                $staffSummaryMap[$staffKey] = [
                    'staff_id'                => $posStaffId,
                    'staff_name'              => $posStaffName,
                    'matched_employee_id'     => $matchedHr['id'] ?? null,
                    'matched_employee_name'   => $matchedHr['name'] ?? null,
                    'matched_emp_code'        => $matchedHr['emp_code'] ?? null,
                    'matched_department_id'   => $matchedHr['department_id'] ?? null,
                    'matched_department_name' => $matchedHr['department_name'] ?? null,
                    'product_count'           => 0,
                    'total_qty'               => 0,
                    'total_bills'             => 0,
                    'total_lines'             => 0,
                    'total_amount'            => 0.0,
                    'top_product_name'        => '',
                    'top_product_amount'      => -1.0,
                    'products'                => [],
                ];
            }

            $staffSummaryMap[$staffKey]['product_count']++;
            $staffSummaryMap[$staffKey]['total_qty']    += $qty;
            $staffSummaryMap[$staffKey]['total_bills']  += $billCount;
            $staffSummaryMap[$staffKey]['total_lines']  += $lineCount;
            $staffSummaryMap[$staffKey]['total_amount']  = round($staffSummaryMap[$staffKey]['total_amount'] + $amount, 2);
            if ($amount > $staffSummaryMap[$staffKey]['top_product_amount']) {
                $staffSummaryMap[$staffKey]['top_product_amount'] = $amount;
                $staffSummaryMap[$staffKey]['top_product_name']   = $prodName;
            }
            $staffSummaryMap[$staffKey]['products'][] = $productEntry;
        }

        $staffSummary = array_values($staffSummaryMap);
        usort($staffSummary, static function ($a, $b) {
            return $b['total_amount'] <=> $a['total_amount'];
        });
        foreach ($staffSummary as $idx => &$st) {
            $st['rank'] = $idx + 1;
            unset($st['top_product_amount']);
        }
        unset($st);

        return $this->respond([
            'status'        => true,
            'api_url'       => $apiUrl,
            'filters'       => $decoded['filters'] ?? $queryParams,
            'summary'       => $decoded['summary'] ?? [
                'total_orders'     => 0,
                'total_units_sold' => 0,
                'total_amount'     => 0,
                'staff_count'      => count($staffSummary),
            ],
            'staff_summary' => $staffSummary,
            'product_rows'  => $productRows,
        ]);
    }

    /**
     * Build lookup maps of active HR employees by normalized full name, first name, and last name.
     */
    private function buildHrEmployeeMatchers(): array
    {
        $db   = \Config\Database::connect();
        $rows = $db->table('users')
            ->select('users.id, user_info.firstname, user_info.lastname, user_info.employee_id as emp_code, user_info.department_id, department.department_name')
            ->join('user_info', 'user_info.user_id = users.id', 'inner')
            ->join('department', 'department.id = user_info.department_id', 'left')
            ->where('users.is_deleted', 0)
            ->where('users.role !=', 'admin')
            ->get()
            ->getResultArray();

        $byFull  = [];
        $byFirst = [];
        $byLast  = [];

        foreach ($rows as $row) {
            $first    = trim((string) ($row['firstname'] ?? ''));
            $last     = trim((string) ($row['lastname'] ?? ''));
            $fullName = trim($first . ' ' . $last);
            $empCode  = !empty($row['emp_code']) ? $row['emp_code'] : ('K-' . str_pad((string) $row['id'], 4, '0', STR_PAD_LEFT));

            $entry = [
                'id'              => (int) $row['id'],
                'name'            => $fullName,
                'emp_code'        => $empCode,
                'department_id'   => !empty($row['department_id']) ? (int) $row['department_id'] : null,
                'department_name' => $row['department_name'] ?? 'N/A',
            ];

            $fullKey  = strtolower(preg_replace('/\s+/', ' ', $fullName));
            $firstKey = strtolower($first);
            $lastKey  = strtolower($last);

            if ($fullKey !== '') {
                $byFull[$fullKey][] = $entry;
            }
            if ($firstKey !== '') {
                $byFirst[$firstKey][] = $entry;
            }
            if ($lastKey !== '') {
                $byLast[$lastKey][] = $entry;
            }
        }

        return [
            'byFull'  => $byFull,
            'byFirst' => $byFirst,
            'byLast'  => $byLast,
        ];
    }

    /**
     * Match a POS staff_name against HR employees safely.
     */
    private function matchHrEmployeeByPosName(string $posStaffName, array $matchers): ?array
    {
        $key = strtolower(trim((string) preg_replace('/\s+/', ' ', $posStaffName)));
        if ($key === '') {
            return null;
        }

        foreach (['byFull', 'byFirst', 'byLast'] as $bucket) {
            if (!empty($matchers[$bucket][$key]) && count($matchers[$bucket][$key]) === 1) {
                return $matchers[$bucket][$key][0];
            }
        }

        return null;
    }
}
