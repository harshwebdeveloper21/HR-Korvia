<?php

namespace App\Controllers\Api;

use App\Models\B2bCompanyModel;
use App\Models\B2bEmployeeModel;
use App\Models\BranchModel;
use App\Models\DepartmentModel;
use App\Models\DesignationModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class B2bEmployeeController extends ResourceController
{
    private AuthService $authService;
    private B2bCompanyModel $companyModel;
    private B2bEmployeeModel $employeeModel;

    private const ROLE_LABELS = [
        'admin'              => 'Super Admin',
        'hr'                 => 'HR',
        'branch_admin'       => 'Branch Admin / Manager',
        'department_manager' => 'Department Manager',
        'employee'           => 'Employee / Staff',
    ];

    public function __construct()
    {
        $this->authService   = new AuthService(service('request'));
        $this->companyModel  = new B2bCompanyModel();
        $this->employeeModel = new B2bEmployeeModel();
        B2bCompanyModel::ensureTablesExist();
        helper(['b2b_permission_helper', 'salary_permission_helper']);
    }

    private function getAuthorizedPageUser(string $requiredPermission = 'any')
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, redirect()->to('/login')->with('error', 'Please login to continue.')];
        }

        $role = strtolower((string) ($user->role ?? ''));
        if ($requiredPermission === 'admin_only') {
            if ($role !== 'admin') {
                return [null, redirect()->to('/dashboard')->with('error', 'Only Super Admin can manage B2B permissions.')];
            }
            return [$user, null];
        }

        $allowed = ($requiredPermission === 'any')
            ? b2b_has_any_access($user)
            : b2b_can($requiredPermission, $user);

        if (!$allowed) {
            return [null, redirect()->to('/dashboard')->with('error', 'You do not have permission to access the B2B Employee module.')];
        }

        return [$user, null];
    }

    private function getAuthorizedApiUser(string $requiredPermission = 'b2b.view')
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized: Token missing or invalid.')];
        }

        $role = strtolower((string) ($user->role ?? ''));
        if ($requiredPermission === 'admin_only') {
            if ($role !== 'admin') {
                return [null, $this->failForbidden('Forbidden: Only Super Admin can manage B2B permissions.')];
            }
            return [$user, null];
        }

        if ($requiredPermission === 'any') {
            $ok = b2b_has_any_access($user);
        } else {
            $ok = b2b_can($requiredPermission, $user);
        }

        if (!$ok) {
            return [null, $this->failForbidden('Forbidden: You do not have permission for this B2B action.')];
        }

        return [$user, null];
    }

    private function getInputPayload(): array
    {
        $contentType = strtolower((string) $this->request->getHeaderLine('Content-Type'));
        if (str_contains($contentType, 'application/json')) {
            $json = $this->request->getJSON(true);
            if (is_array($json)) {
                return $json;
            }
        }
        $post = $this->request->getPost();
        if (!empty($post)) {
            return $post;
        }
        $raw = $this->request->getRawInput();
        return is_array($raw) ? $raw : [];
    }

    private function sanitizeSalaryRow(array $row, ?object $user): array
    {
        $canViewSalary = can_view_salary(null, $user);
        $row['can_view_salary'] = $canViewSalary;
        if (!$canViewSalary) {
            $row['salary']           = '******';
            $row['basic_salary']     = '******';
            $row['hra']              = '******';
            $row['other_allowances'] = '******';
        }
        return $row;
    }

    /**
     * Resolve staff visibility scope:
     * - Admin, HR, or b2b.manage holders: see all (filterable by department)
     * - Department Manager (non-admin/hr): scoped to own department
     * - B2B Staff: view-only on own b2b_employees row
     */
    private function resolveStaffScope(?object $user): array
    {
        $role = strtolower(trim((string) ($user->role ?? 'employee')));
        $uid  = (int) ($user->sub ?? $user->id ?? 0);

        if (in_array($role, ['admin', 'hr'], true) || b2b_can('b2b.manage', $user)) {
            return ['mode' => 'all', 'employee_id' => 0, 'department_id' => 0, 'is_admin_hr' => true];
        }

        if ($role === 'department_manager') {
            $db     = \Config\Database::connect();
            $uRow   = $db->table('users')->select('department_id')->where('id', $uid)->get()->getRowArray();
            $uiRow  = $db->table('user_info')->select('department_id')->where('user_id', $uid)->get()->getRowArray();
            $linked = b2b_get_linked_employee($user);
            $deptId = (int) ($linked['department_id'] ?? $uiRow['department_id'] ?? $uRow['department_id'] ?? 0);
            if ($deptId > 0) {
                return ['mode' => 'department', 'employee_id' => 0, 'department_id' => $deptId, 'is_admin_hr' => false];
            }
        }

        $linked = b2b_get_linked_employee($user);
        if ($linked && !empty($linked['id'])) {
            return ['mode' => 'self', 'employee_id' => (int) $linked['id'], 'department_id' => (int) ($linked['department_id'] ?? 0), 'is_admin_hr' => false];
        }

        return ['mode' => 'none', 'employee_id' => 0, 'department_id' => 0, 'is_admin_hr' => false];
    }

    // =========================================================================
    // PAGE VIEWS
    // =========================================================================

    /**
     * GET /b2b/dashboard
     */
    public function dashboard()
    {
        [$user, $redirect] = $this->getAuthorizedPageUser('any');
        if ($redirect) {
            return $redirect;
        }

        $branchId   = (int) ($this->request->getGet('branch_id') ?? 0);
        $employeeId = (int) ($this->request->getGet('employee_id') ?? 0);
        $month      = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $month)) {
            $month = date('Y-m');
        }

        $scope = $this->resolveStaffScope($user);
        $onlyEmpId  = $scope['mode'] === 'self' ? (int) $scope['employee_id'] : ($scope['mode'] === 'none' ? -1 : null);
        $onlyDeptId = $scope['mode'] === 'department' ? (int) $scope['department_id'] : null;

        if ($onlyEmpId === -1) {
            $summary = $this->employeeModel->getRichDashboardData(0, -1, $month, -1, null);
        } else {
            $summary = $this->employeeModel->getRichDashboardData($branchId, $employeeId, $month, $onlyEmpId, $onlyDeptId);
        }
        $summary = $this->sanitizeDashboardSalaries($summary, $user);

        // Last 12 months + next 1 month selector
        $monthOptions = [];
        for ($i = -11; $i <= 1; $i++) {
            $ts = strtotime(date('Y-m-01') . " {$i} months");
            $monthOptions[] = [
                'value' => date('Y-m', $ts),
                'label' => date('F Y', $ts),
            ];
        }
        $monthOptions = array_reverse($monthOptions);

        return view('b2b/dashboard', [
            'dash'           => $summary,
            'selectedBranch' => $branchId,
            'selectedEmpId'  => (int) ($summary['selected_employee']['id'] ?? 0),
            'selectedMonth'  => $summary['month'],
            'monthOptions'   => $monthOptions,
            'canManageEmp'   => b2b_can('b2b.manage', $user),
            'canManageComp'  => b2b_can('b2b.companies', $user),
            'canViewSalary'  => can_view_salary(null, $user),
            'role'           => strtolower((string) ($user->role ?? 'employee')),
            'isAdmin'        => strtolower((string) ($user->role ?? '')) === 'admin',
        ]);
    }

    private function sanitizeDashboardSalaries(array $summary, ?object $user): array
    {
        $canViewSalary = can_view_salary(null, $user);
        if (!empty($summary['selected_employee']) && is_array($summary['selected_employee'])) {
            $summary['selected_employee'] = $this->sanitizeSalaryRow($summary['selected_employee'], $user);
        }
        foreach ($summary['employees_dropdown'] ?? [] as $idx => $emp) {
            $summary['employees_dropdown'][$idx] = $this->sanitizeSalaryRow($emp, $user);
        }
        foreach ($summary['recent_employees'] ?? [] as $idx => $emp) {
            $summary['recent_employees'][$idx] = $this->sanitizeSalaryRow($emp, $user);
        }
        if (!$canViewSalary) {
            $summary['stats']['branch_payroll_total']  = '******';
            $summary['stats']['overall_payroll_total'] = '******';
            $summary['stats']['avg_salary']            = '******';
            foreach ($summary['branch_breakdown'] ?? [] as $idx => $br) {
                $summary['branch_breakdown'][$idx]['payroll_total'] = '******';
            }
        }
        return $summary;
    }

    /**
     * GET /b2b/companies
     */
    public function companiesPage()
    {
        [$user, $redirect] = $this->getAuthorizedPageUser('any');
        if ($redirect) {
            return $redirect;
        }
        if (!b2b_can('b2b.view', $user) && !b2b_can('b2b.companies', $user)) {
            return redirect()->to('/dashboard')->with('error', 'You do not have permission to view B2B Companies.');
        }

        return view('b2b/companies', [
            'canManageComp' => b2b_can('b2b.companies', $user),
            'canManageEmp'  => b2b_can('b2b.manage', $user),
            'canViewSalary' => can_view_salary(null, $user),
        ]);
    }

    /**
     * GET /b2b/employees
     */
    public function employeesPage()
    {
        [$user, $redirect] = $this->getAuthorizedPageUser('any');
        if ($redirect) {
            return $redirect;
        }
        if (!b2b_can('b2b.view', $user) && !b2b_can('b2b.manage', $user)) {
            return redirect()->to('/dashboard')->with('error', 'You do not have permission to view B2B Employees.');
        }

        $scope        = $this->resolveStaffScope($user);
        $isSelfView   = ($scope['mode'] === 'self' || $scope['mode'] === 'none');
        $branches     = (new BranchModel())->where('deleted_at IS NULL')->where('status', 'active')->orderBy('name', 'ASC')->findAll();
        $companies    = $this->companyModel->where('deleted_at IS NULL')->orderBy('company_name', 'ASC')->findAll();
        $departments  = (new DepartmentModel())->orderBy('department_name', 'ASC')->findAll();
        $designations = (new DesignationModel())->orderBy('designation_name', 'ASC')->findAll();

        $preselectBranch  = (int) ($this->request->getGet('branch_id') ?? 0);
        $preselectCompany = (int) ($this->request->getGet('company_id') ?? 0);

        return view('b2b/employees', [
            'branches'         => $branches,
            'companies'        => $companies,
            'departments'      => $departments,
            'designations'     => $designations,
            'preselectBranch'  => $preselectBranch,
            'preselectCompany' => $preselectCompany,
            'canManageEmp'     => b2b_can('b2b.manage', $user),
            'canManageComp'    => b2b_can('b2b.companies', $user),
            'canViewSalary'    => can_view_salary(null, $user),
            'isAdminOrHr'      => !empty($scope['is_admin_hr']),
            'isSelfViewOnly'   => $isSelfView,
        ]);
    }

    /**
     * GET /b2b/employees/view/(:num)
     */
    public function profilePage($id = null)
    {
        [$user, $redirect] = $this->getAuthorizedPageUser('any');
        if ($redirect) {
            return $redirect;
        }
        if (!b2b_can('b2b.view', $user) && !b2b_can('b2b.manage', $user)) {
            return redirect()->to('/dashboard')->with('error', 'You do not have permission to view B2B Employee profiles.');
        }

        $emp = $this->employeeModel->getEmployeeProfile((int) $id);
        if (!$emp) {
            return redirect()->to('/b2b/employees')->with('error', 'B2B Employee not found.');
        }

        $scope = $this->resolveStaffScope($user);
        if ($scope['mode'] === 'none' || ($scope['mode'] === 'self' && (int) $emp['id'] !== (int) $scope['employee_id'])) {
            return redirect()->to('/b2b/employees')->with('error', 'You can only view your own B2B profile.');
        }
        if ($scope['mode'] === 'department' && (int) ($emp['department_id'] ?? 0) !== (int) $scope['department_id']) {
            return redirect()->to('/b2b/employees')->with('error', 'You can only view staff in your own department.');
        }

        $canViewSalary = can_view_salary(null, $user);
        $emp = $this->sanitizeSalaryRow($emp, $user);
        $branches  = (new BranchModel())->where('deleted_at IS NULL')->where('status', 'active')->orderBy('name', 'ASC')->findAll();
        $companies = $this->companyModel->getActiveCompanies();

        return view('b2b/employee_profile', [
            'employee'      => $emp,
            'branches'      => $branches,
            'companies'     => $companies,
            'canManageEmp'  => b2b_can('b2b.manage', $user),
            'canViewSalary' => $canViewSalary,
        ]);
    }

    /**
     * GET /b2b/permissions (Admin only)
     */
    public function permissionsPage()
    {
        [$user, $redirect] = $this->getAuthorizedPageUser('admin_only');
        if ($redirect) {
            return $redirect;
        }

        $db   = \Config\Database::connect();
        $keys = b2b_permission_keys();

        $roleRows = $db->table('role_permissions')
            ->whereIn('permission_key', array_keys($keys))
            ->get()
            ->getResultArray();
        $roleMatrix = [];
        foreach ($roleRows as $r) {
            $roleMatrix[$r['role']][$r['permission_key']] = (int) $r['is_allowed'];
        }

        $roles = [];
        foreach (self::ROLE_LABELS as $roleKey => $label) {
            $perms = [];
            foreach ($keys as $permKey => $desc) {
                $defaultVal = b2b_role_default_allowed($roleKey, $permKey) ? 1 : 0;
                $perms[$permKey] = ($roleKey === 'admin') ? 1 : ($roleMatrix[$roleKey][$permKey] ?? $defaultVal);
            }
            $roles[] = [
                'role'   => $roleKey,
                'label'  => $label,
                'locked' => $roleKey === 'admin',
                'perms'  => $perms,
            ];
        }

        $users = $db->table('users u')
            ->select('u.id, u.username, u.email, u.role, ui.firstname, ui.lastname, ui.employee_id AS emp_code, b.name AS branch_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->where('u.is_deleted', 0)
            ->whereIn('LOWER(u.role)', ['hr', 'branch_admin', 'department_manager', 'employee'])
            ->orderBy('u.role', 'ASC')
            ->orderBy('ui.firstname', 'ASC')
            ->orderBy('u.username', 'ASC')
            ->get()
            ->getResultArray();

        $userPermRows = $db->table('user_permissions')
            ->whereIn('permission_key', array_keys($keys))
            ->get()
            ->getResultArray();
        $userMatrix = [];
        foreach ($userPermRows as $up) {
            $userMatrix[(int) $up['user_id']][$up['permission_key']] = $up['access_mode'];
        }

        return view('b2b/permissions', [
            'permKeys'   => $keys,
            'roles'      => $roles,
            'roleMatrix' => $roleMatrix,
            'users'      => $users,
            'userMatrix' => $userMatrix,
            'roleLabels' => self::ROLE_LABELS,
        ]);
    }

    // =========================================================================
    // DASHBOARD API
    // =========================================================================

    /**
     * GET api/b2b/dashboard
     */
    public function dashboardData()
    {
        [$user, $err] = $this->getAuthorizedApiUser('any');
        if ($err) {
            return $err;
        }

        $branchId   = (int) ($this->request->getGet('branch_id') ?? 0);
        $employeeId = (int) ($this->request->getGet('employee_id') ?? 0);
        $month      = trim((string) ($this->request->getGet('month') ?? date('Y-m')));

        $scope = $this->resolveStaffScope($user);
        $onlyEmpId  = $scope['mode'] === 'self' ? (int) $scope['employee_id'] : ($scope['mode'] === 'none' ? -1 : null);
        $onlyDeptId = $scope['mode'] === 'department' ? (int) $scope['department_id'] : null;

        if ($onlyEmpId === -1) {
            $summary = $this->employeeModel->getRichDashboardData(0, -1, $month, -1, null);
        } else {
            $summary = $this->employeeModel->getRichDashboardData($branchId, $employeeId, $month, $onlyEmpId, $onlyDeptId);
        }
        $summary = $this->sanitizeDashboardSalaries($summary, $user);
        $summary['can_view_salary'] = can_view_salary(null, $user);

        return $this->respond([
            'status' => true,
            'data'   => $summary,
        ]);
    }

    // =========================================================================
    // B2B COMPANIES API
    // =========================================================================

    /**
     * GET api/b2b/companies
     */
    public function companiesList()
    {
        [$user, $err] = $this->getAuthorizedApiUser('any');
        if ($err) {
            return $err;
        }
        if (!b2b_can('b2b.view', $user) && !b2b_can('b2b.companies', $user)) {
            return $this->failForbidden('Forbidden: You do not have permission to view B2B companies.');
        }

        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $status = trim((string) ($this->request->getGet('status') ?? ''));

        $companies = $this->companyModel->getCompaniesWithCounts($search, $status);

        return $this->respond([
            'status' => true,
            'data'   => $companies,
        ]);
    }

    /**
     * GET api/b2b/companies/(:num)
     */
    public function showCompany($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('any');
        if ($err) {
            return $err;
        }
        if (!b2b_can('b2b.view', $user) && !b2b_can('b2b.companies', $user)) {
            return $this->failForbidden('Forbidden: Access denied.');
        }

        $company = $this->companyModel->where('deleted_at IS NULL')->find((int) $id);
        if (!$company) {
            return $this->failNotFound('B2B Company not found.');
        }

        $employees = $this->employeeModel->getEmployeesList(['company_id' => (int) $id]);
        foreach ($employees as $idx => $emp) {
            $employees[$idx] = $this->sanitizeSalaryRow($emp, $user);
        }

        return $this->respond([
            'status'    => true,
            'company'   => $company,
            'employees' => $employees,
        ]);
    }

    /**
     * POST api/b2b/companies
     */
    public function storeCompany()
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.companies');
        if ($err) {
            return $err;
        }

        $input       = $this->getInputPayload();
        $companyName = trim((string) ($input['company_name'] ?? ''));
        $companyCode = trim((string) ($input['company_code'] ?? ''));
        $email       = trim((string) ($input['email'] ?? ''));
        $status      = strtolower(trim((string) ($input['status'] ?? 'active')));

        $errors = [];
        if ($companyName === '' || mb_strlen($companyName) < 2) {
            $errors['company_name'] = 'Company name is required (min 2 characters).';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        if ($companyName !== '') {
            $dupName = $this->companyModel
                ->where('LOWER(company_name)', strtolower($companyName))
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupName) {
                $errors['company_name'] = 'A B2B company with this name already exists.';
            }
        }

        if ($companyCode === '') {
            $companyCode = $this->companyModel->generateNextCompanyCode();
        } else {
            $dupCode = $this->companyModel
                ->where('LOWER(company_code)', strtolower($companyCode))
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupCode) {
                $errors['company_code'] = 'This company code is already in use.';
            }
        }

        if (!empty($errors)) {
            return $this->failValidationErrors($errors);
        }

        $id = $this->companyModel->insert([
            'company_code'   => $companyCode,
            'company_name'   => $companyName,
            'contact_person' => trim((string) ($input['contact_person'] ?? '')) ?: null,
            'email'          => $email ?: null,
            'phone'          => trim((string) ($input['phone'] ?? '')) ?: null,
            'industry'       => trim((string) ($input['industry'] ?? '')) ?: null,
            'gst_number'     => trim((string) ($input['gst_number'] ?? '')) ?: null,
            'city'           => trim((string) ($input['city'] ?? '')) ?: null,
            'state'          => trim((string) ($input['state'] ?? '')) ?: null,
            'address'        => trim((string) ($input['address'] ?? '')) ?: null,
            'website'        => trim((string) ($input['website'] ?? '')) ?: null,
            'notes'          => trim((string) ($input['notes'] ?? '')) ?: null,
            'status'         => $status,
            'created_by'     => (int) ($user->sub ?? 0),
        ], true);

        return $this->respondCreated([
            'status'  => true,
            'message' => 'B2B Company created successfully.',
            'id'      => $id,
        ]);
    }

    /**
     * PUT/POST api/b2b/companies/(:num)
     */
    public function updateCompany($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.companies');
        if ($err) {
            return $err;
        }

        $companyId = (int) $id;
        $existing  = $this->companyModel->where('deleted_at IS NULL')->find($companyId);
        if (!$existing) {
            return $this->failNotFound('B2B Company not found.');
        }

        $input       = $this->getInputPayload();
        $companyName = trim((string) ($input['company_name'] ?? ''));
        $companyCode = trim((string) ($input['company_code'] ?? $existing['company_code']));
        $email       = trim((string) ($input['email'] ?? ''));
        $status      = strtolower(trim((string) ($input['status'] ?? $existing['status'])));

        $errors = [];
        if ($companyName === '' || mb_strlen($companyName) < 2) {
            $errors['company_name'] = 'Company name is required (min 2 characters).';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = $existing['status'];
        }

        if ($companyName !== '') {
            $dupName = $this->companyModel
                ->where('LOWER(company_name)', strtolower($companyName))
                ->where('id !=', $companyId)
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupName) {
                $errors['company_name'] = 'Another B2B company with this name already exists.';
            }
        }

        if ($companyCode !== '') {
            $dupCode = $this->companyModel
                ->where('LOWER(company_code)', strtolower($companyCode))
                ->where('id !=', $companyId)
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupCode) {
                $errors['company_code'] = 'Another B2B company already uses this code.';
            }
        }

        if (!empty($errors)) {
            return $this->failValidationErrors($errors);
        }

        $this->companyModel->update($companyId, [
            'company_code'   => $companyCode ?: $existing['company_code'],
            'company_name'   => $companyName,
            'contact_person' => trim((string) ($input['contact_person'] ?? '')) ?: null,
            'email'          => $email ?: null,
            'phone'          => trim((string) ($input['phone'] ?? '')) ?: null,
            'industry'       => trim((string) ($input['industry'] ?? '')) ?: null,
            'gst_number'     => trim((string) ($input['gst_number'] ?? '')) ?: null,
            'city'           => trim((string) ($input['city'] ?? '')) ?: null,
            'state'          => trim((string) ($input['state'] ?? '')) ?: null,
            'address'        => trim((string) ($input['address'] ?? '')) ?: null,
            'website'        => trim((string) ($input['website'] ?? '')) ?: null,
            'notes'          => trim((string) ($input['notes'] ?? '')) ?: null,
            'status'         => $status,
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'B2B Company updated successfully.',
        ]);
    }

    /**
     * DELETE api/b2b/companies/(:num)
     */
    public function deleteCompany($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.companies');
        if ($err) {
            return $err;
        }

        $companyId = (int) $id;
        $existing  = $this->companyModel->where('deleted_at IS NULL')->find($companyId);
        if (!$existing) {
            return $this->failNotFound('B2B Company not found.');
        }

        if ($this->companyModel->hasEmployees($companyId)) {
            return $this->respond([
                'status'  => false,
                'message' => 'Cannot delete this B2B company while employees are assigned to it. Reassign or remove its employees first.',
            ], 422);
        }

        $this->companyModel->delete($companyId);

        return $this->respond([
            'status'  => true,
            'message' => 'B2B Company deleted successfully.',
        ]);
    }

    // =========================================================================
    // B2B EMPLOYEES API
    // =========================================================================

    /**
     * GET api/b2b/employees/next-code
     */
    public function nextEmployeeCode()
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.manage');
        if ($err) {
            return $err;
        }

        return $this->respond([
            'status' => true,
            'code'   => $this->employeeModel->generateNextEmployeeCode(),
        ]);
    }

    /**
     * GET api/b2b/employees
     */
    public function employeesList()
    {
        [$user, $err] = $this->getAuthorizedApiUser('any');
        if ($err) {
            return $err;
        }
        if (!b2b_can('b2b.view', $user) && !b2b_can('b2b.manage', $user)) {
            return $this->failForbidden('Forbidden: You do not have permission to view B2B employees.');
        }

        $scope   = $this->resolveStaffScope($user);
        $filters = [
            'search'         => trim((string) ($this->request->getGet('search') ?? '')),
            'branch_id'      => (int) ($this->request->getGet('branch_id') ?? 0),
            'company_id'     => (int) ($this->request->getGet('company_id') ?? 0),
            'department_id'  => (int) ($this->request->getGet('department_id') ?? 0),
            'designation_id' => (int) ($this->request->getGet('designation_id') ?? 0),
            'status'         => trim((string) ($this->request->getGet('status') ?? '')),
        ];

        if ($scope['mode'] === 'none') {
            return $this->respond(['status' => true, 'data' => []]);
        }
        if ($scope['mode'] === 'self') {
            $filters['only_employee_id'] = (int) $scope['employee_id'];
        } elseif ($scope['mode'] === 'department') {
            $filters['department_id'] = (int) $scope['department_id'];
        }

        $rows = $this->employeeModel->getEmployeesList($filters);
        foreach ($rows as $idx => $emp) {
            $rows[$idx] = $this->sanitizeSalaryRow($emp, $user);
        }

        return $this->respond([
            'status' => true,
            'data'   => $rows,
        ]);
    }

    /**
     * GET api/b2b/employees/(:num)
     */
    public function showEmployee($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('any');
        if ($err) {
            return $err;
        }
        if (!b2b_can('b2b.view', $user) && !b2b_can('b2b.manage', $user)) {
            return $this->failForbidden('Forbidden: Access denied.');
        }

        $emp = $this->employeeModel->getEmployeeProfile((int) $id);
        if (!$emp) {
            return $this->failNotFound('B2B Employee not found.');
        }

        $scope = $this->resolveStaffScope($user);
        if ($scope['mode'] === 'none' || ($scope['mode'] === 'self' && (int) $emp['id'] !== (int) $scope['employee_id'])) {
            return $this->failForbidden('Forbidden: You can only view your own B2B profile.');
        }
        if ($scope['mode'] === 'department' && (int) ($emp['department_id'] ?? 0) !== (int) $scope['department_id']) {
            return $this->failForbidden('Forbidden: Access restricted to your department.');
        }

        return $this->respond([
            'status' => true,
            'data'   => $this->sanitizeSalaryRow($emp, $user),
        ]);
    }

    /**
     * POST api/b2b/employees
     */
    public function storeEmployee()
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.manage');
        if ($err) {
            return $err;
        }

        $input         = $this->getInputPayload();
        $branchId      = (int) ($input['branch_id'] ?? 0);
        $companyId     = !empty($input['b2b_company_id']) ? (int) $input['b2b_company_id'] : null;
        $empCode       = trim((string) ($input['employee_code'] ?? ''));
        $firstName     = trim((string) ($input['first_name'] ?? ''));
        $lastName      = trim((string) ($input['last_name'] ?? ''));
        $email         = trim((string) ($input['email'] ?? ''));
        $mobile        = trim((string) ($input['mobile'] ?? ''));
        $departmentId  = !empty($input['department_id']) ? (int) $input['department_id'] : null;
        $designationId = !empty($input['designation_id']) ? (int) $input['designation_id'] : null;
        $joiningDate   = trim((string) ($input['joining_date'] ?? ''));
        $status        = strtolower(trim((string) ($input['status'] ?? 'active')));

        $errors = [];
        $branchModel = new BranchModel();
        if ($branchId <= 0 || !$branchModel->where('deleted_at IS NULL')->find($branchId)) {
            $errors['branch_id'] = 'Please select a valid B2B branch.';
        }
        if ($companyId !== null && !$this->companyModel->where('deleted_at IS NULL')->find($companyId)) {
            $companyId = null;
        }
        if ($firstName === '') {
            $errors['first_name'] = 'First name is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } else {
            $dupEmail = $this->employeeModel
                ->where('LOWER(email)', strtolower($email))
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupEmail) {
                $errors['email'] = 'Another B2B employee with this email already exists.';
            }
        }
        if ($mobile === '' || strlen(preg_replace('/\D+/', '', $mobile)) < 7) {
            $errors['mobile'] = 'Valid mobile number is required (at least 7 digits).';
        }
        if ($joiningDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $joiningDate)) {
            $errors['joining_date'] = 'Joining date must be in YYYY-MM-DD format.';
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        if ($empCode === '') {
            $empCode = $this->employeeModel->generateNextEmployeeCode();
        } else {
            $dupCode = $this->employeeModel
                ->where('LOWER(employee_code)', strtolower($empCode))
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupCode) {
                $errors['employee_code'] = 'This Employee ID is already assigned.';
            }
        }

        if (!empty($errors)) {
            return $this->failValidationErrors($errors);
        }

        $canViewSalary = can_view_salary(null, $user);
        $basicSalary   = $canViewSalary ? max(0.0, (float) ($input['basic_salary'] ?? 0)) : 0.0;
        $hra           = $canViewSalary ? max(0.0, (float) ($input['hra'] ?? 0)) : 0.0;
        $otherAllow    = $canViewSalary ? max(0.0, (float) ($input['other_allowances'] ?? 0)) : 0.0;
        $salary        = $canViewSalary ? max(0.0, (float) ($input['salary'] ?? 0)) : 0.0;

        $componentSum = round($basicSalary + $hra + $otherAllow, 2);
        if ($componentSum > 0 && $salary <= 0) {
            $salary = $componentSum;
        } elseif ($salary > 0 && $componentSum <= 0) {
            $basicSalary = $salary;
        }

        $portalPass = trim((string) ($input['portal_password'] ?? ''));
        $linkedUid  = $this->resolveOrCreatePortalUserId($email, trim($firstName . ' ' . $lastName), $branchId, $departmentId, $portalPass);

        $newId = $this->employeeModel->insert([
            'employee_code'    => $empCode,
            'b2b_company_id'   => $companyId,
            'branch_id'        => $branchId,
            'user_id'          => $linkedUid,
            'first_name'       => $firstName,
            'last_name'        => $lastName ?: null,
            'email'            => $email,
            'mobile'           => $mobile,
            'designation_id'   => $designationId,
            'department_id'    => $departmentId,
            'joining_date'     => $joiningDate ?: null,
            'salary'           => round($salary, 2),
            'basic_salary'     => round($basicSalary, 2),
            'hra'              => round($hra, 2),
            'other_allowances' => round($otherAllow, 2),
            'salary_notes'     => trim((string) ($input['salary_notes'] ?? '')) ?: null,
            'work_location'    => trim((string) ($input['work_location'] ?? '')) ?: null,
            'gender'           => trim((string) ($input['gender'] ?? '')) ?: null,
            'address'          => trim((string) ($input['address'] ?? '')) ?: null,
            'status'           => $status,
            'status_reason'    => trim((string) ($input['status_reason'] ?? '')) ?: null,
            'created_by'       => (int) ($user->sub ?? 0),
            'updated_by'       => (int) ($user->sub ?? 0),
        ], true);

        return $this->respondCreated([
            'status'  => true,
            'message' => 'B2B Employee created successfully.',
            'id'      => $newId,
        ]);
    }

    /**
     * PUT/POST api/b2b/employees/(:num)
     */
    public function updateEmployee($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.manage');
        if ($err) {
            return $err;
        }

        $empId    = (int) $id;
        $existing = $this->employeeModel->where('deleted_at IS NULL')->find($empId);
        if (!$existing) {
            return $this->failNotFound('B2B Employee not found.');
        }

        $input         = $this->getInputPayload();
        $branchId      = (int) ($input['branch_id'] ?? $existing['branch_id'] ?? 0);
        $companyId     = array_key_exists('b2b_company_id', $input)
            ? (!empty($input['b2b_company_id']) ? (int) $input['b2b_company_id'] : null)
            : $existing['b2b_company_id'];
        $empCode       = trim((string) ($input['employee_code'] ?? $existing['employee_code']));
        $firstName     = trim((string) ($input['first_name'] ?? ''));
        $lastName      = trim((string) ($input['last_name'] ?? ''));
        $email         = trim((string) ($input['email'] ?? ''));
        $mobile        = trim((string) ($input['mobile'] ?? ''));
        $departmentId  = array_key_exists('department_id', $input)
            ? (!empty($input['department_id']) ? (int) $input['department_id'] : null)
            : $existing['department_id'];
        $designationId = array_key_exists('designation_id', $input)
            ? (!empty($input['designation_id']) ? (int) $input['designation_id'] : null)
            : $existing['designation_id'];
        $joiningDate   = trim((string) ($input['joining_date'] ?? ''));
        $status        = strtolower(trim((string) ($input['status'] ?? $existing['status'])));

        $errors = [];
        $branchModel = new BranchModel();
        if ($branchId <= 0 || !$branchModel->where('deleted_at IS NULL')->find($branchId)) {
            $errors['branch_id'] = 'Please select a valid B2B branch.';
        }
        if ($firstName === '') {
            $errors['first_name'] = 'First name is required.';
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        } else {
            $dupEmail = $this->employeeModel
                ->where('LOWER(email)', strtolower($email))
                ->where('id !=', $empId)
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupEmail) {
                $errors['email'] = 'Another B2B employee with this email already exists.';
            }
        }
        if ($mobile === '' || strlen(preg_replace('/\D+/', '', $mobile)) < 7) {
            $errors['mobile'] = 'Valid mobile number is required (at least 7 digits).';
        }
        if ($joiningDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $joiningDate)) {
            $errors['joining_date'] = 'Joining date must be in YYYY-MM-DD format.';
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = $existing['status'];
        }
        if ($empCode === '') {
            $errors['employee_code'] = 'Employee ID is required.';
        } else {
            $dupCode = $this->employeeModel
                ->where('LOWER(employee_code)', strtolower($empCode))
                ->where('id !=', $empId)
                ->where('deleted_at IS NULL')
                ->first();
            if ($dupCode) {
                $errors['employee_code'] = 'Another B2B employee already has this Employee ID.';
            }
        }

        if (!empty($errors)) {
            return $this->failValidationErrors($errors);
        }

        $portalPass = trim((string) ($input['portal_password'] ?? ''));
        $linkedUid  = !empty($existing['user_id']) ? (int) $existing['user_id'] : null;
        if ($linkedUid === null || $portalPass !== '') {
            $resolvedUid = $this->resolveOrCreatePortalUserId($email, trim($firstName . ' ' . $lastName), $branchId, $departmentId, $portalPass, $linkedUid);
            if ($resolvedUid !== null) {
                $linkedUid = $resolvedUid;
            }
        }

        $updateData = [
            'employee_code'  => $empCode,
            'b2b_company_id' => $companyId,
            'branch_id'      => $branchId,
            'user_id'        => $linkedUid,
            'first_name'     => $firstName,
            'last_name'      => $lastName ?: null,
            'email'          => $email,
            'mobile'         => $mobile,
            'designation_id' => $designationId,
            'department_id'  => $departmentId,
            'joining_date'   => $joiningDate ?: null,
            'work_location'  => trim((string) ($input['work_location'] ?? '')) ?: null,
            'gender'         => trim((string) ($input['gender'] ?? '')) ?: null,
            'address'        => trim((string) ($input['address'] ?? '')) ?: null,
            'status'         => $status,
            'status_reason'  => trim((string) ($input['status_reason'] ?? '')) ?: null,
            'updated_by'     => (int) ($user->sub ?? 0),
        ];

        // Preserve salary fields if acting user lacks salary.view permission
        if (can_view_salary(null, $user)) {
            $basicSalary = max(0.0, (float) ($input['basic_salary'] ?? $existing['basic_salary']));
            $hra         = max(0.0, (float) ($input['hra'] ?? $existing['hra']));
            $otherAllow  = max(0.0, (float) ($input['other_allowances'] ?? $existing['other_allowances']));
            $salary      = max(0.0, (float) ($input['salary'] ?? $existing['salary']));

            $componentSum = round($basicSalary + $hra + $otherAllow, 2);
            if ($componentSum > 0 && isset($input['basic_salary']) && (!isset($input['salary']) || (float) $input['salary'] <= 0)) {
                $salary = $componentSum;
            }

            $updateData['salary']           = round($salary, 2);
            $updateData['basic_salary']     = round($basicSalary, 2);
            $updateData['hra']              = round($hra, 2);
            $updateData['other_allowances'] = round($otherAllow, 2);
            $updateData['salary_notes']     = trim((string) ($input['salary_notes'] ?? '')) ?: null;
        }

        $this->employeeModel->update($empId, $updateData);

        return $this->respond([
            'status'  => true,
            'message' => 'B2B Employee updated successfully.',
        ]);
    }

    /**
     * POST api/b2b/employees/(:num)/toggle-status
     */
    public function toggleEmployeeStatus($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.manage');
        if ($err) {
            return $err;
        }

        $empId    = (int) $id;
        $existing = $this->employeeModel->where('deleted_at IS NULL')->find($empId);
        if (!$existing) {
            return $this->failNotFound('B2B Employee not found.');
        }

        $input     = $this->getInputPayload();
        $newStatus = strtolower(trim((string) ($input['status'] ?? '')));
        if (!in_array($newStatus, ['active', 'inactive'], true)) {
            $newStatus = ($existing['status'] === 'active') ? 'inactive' : 'active';
        }
        $reason = trim((string) ($input['status_reason'] ?? ''));

        $this->employeeModel->update($empId, [
            'status'        => $newStatus,
            'status_reason' => $newStatus === 'inactive' ? ($reason ?: 'Deactivated by ' . ($user->role ?? 'Admin')) : null,
            'updated_by'    => (int) ($user->sub ?? 0),
        ]);

        return $this->respond([
            'status'     => true,
            'message'    => 'Employee status updated to ' . ucfirst($newStatus) . '.',
            'new_status' => $newStatus,
        ]);
    }

    /**
     * POST api/b2b/employees/(:num)/assign-branch
     */
    public function assignBranch($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.manage');
        if ($err) {
            return $err;
        }

        $empId    = (int) $id;
        $existing = $this->employeeModel->where('deleted_at IS NULL')->find($empId);
        if (!$existing) {
            return $this->failNotFound('B2B Employee not found.');
        }

        $input    = $this->getInputPayload();
        $branchId = (int) ($input['branch_id'] ?? 0);
        $branch   = (new BranchModel())->where('deleted_at IS NULL')->find($branchId);
        if (!$branch) {
            return $this->failValidationErrors(['branch_id' => 'Please select a valid B2B branch.']);
        }

        $this->employeeModel->update($empId, [
            'branch_id'  => $branchId,
            'updated_by' => (int) ($user->sub ?? 0),
        ]);

        return $this->respond([
            'status'      => true,
            'message'     => 'Employee assigned to ' . $branch['name'] . '.',
            'branch_name' => $branch['name'],
        ]);
    }

    /**
     * POST api/b2b/employees/(:num)/assign-company
     */
    public function assignCompany($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.manage');
        if ($err) {
            return $err;
        }

        $empId    = (int) $id;
        $existing = $this->employeeModel->where('deleted_at IS NULL')->find($empId);
        if (!$existing) {
            return $this->failNotFound('B2B Employee not found.');
        }

        $input     = $this->getInputPayload();
        $companyId = (int) ($input['b2b_company_id'] ?? 0);
        $company   = $this->companyModel->where('deleted_at IS NULL')->find($companyId);
        if (!$company) {
            return $this->failValidationErrors(['b2b_company_id' => 'Please select a valid B2B company.']);
        }

        $this->employeeModel->update($empId, [
            'b2b_company_id' => $companyId,
            'updated_by'     => (int) ($user->sub ?? 0),
        ]);

        return $this->respond([
            'status'       => true,
            'message'      => 'Employee assigned to ' . $company['company_name'] . '.',
            'company_name' => $company['company_name'],
        ]);
    }

    /**
     * DELETE api/b2b/employees/(:num)
     */
    public function deleteEmployee($id = null)
    {
        [$user, $err] = $this->getAuthorizedApiUser('b2b.manage');
        if ($err) {
            return $err;
        }

        $empId    = (int) $id;
        $existing = $this->employeeModel->where('deleted_at IS NULL')->find($empId);
        if (!$existing) {
            return $this->failNotFound('B2B Employee not found.');
        }

        $this->employeeModel->delete($empId);

        return $this->respond([
            'status'  => true,
            'message' => 'B2B Employee removed successfully.',
        ]);
    }

    // =========================================================================
    // ROLE & USER PERMISSIONS API (Super Admin Only — reuses role_permissions / user_permissions)
    // =========================================================================

    /**
     * POST api/b2b/permissions/role
     */
    public function updateRolePermission()
    {
        [$admin, $err] = $this->getAuthorizedApiUser('admin_only');
        if ($err) {
            return $err;
        }

        $input     = $this->getInputPayload();
        $role      = strtolower(trim((string) ($input['role'] ?? '')));
        $permKey   = trim((string) ($input['permission_key'] ?? ''));
        $isAllowed = (int) ($input['is_allowed'] ?? 0) === 1 ? 1 : 0;

        if ($role === 'admin') {
            return $this->failValidationErrors(['role' => 'Super Admin always has full B2B access.']);
        }
        if (!array_key_exists($role, self::ROLE_LABELS)) {
            return $this->failValidationErrors(['role' => 'Invalid role selected.']);
        }
        if (!array_key_exists($permKey, b2b_permission_keys())) {
            return $this->failValidationErrors(['permission_key' => 'Invalid permission key.']);
        }

        $db       = \Config\Database::connect();
        $builder  = $db->table('role_permissions');
        $now      = date('Y-m-d H:i:s');
        $existing = $builder->where('role', $role)->where('permission_key', $permKey)->get()->getRowArray();

        if ($existing) {
            $builder->where('id', $existing['id'])->update([
                'is_allowed' => $isAllowed,
                'updated_by' => (int) ($admin->sub ?? 0),
                'updated_at' => $now,
            ]);
        } else {
            $builder->insert([
                'role'           => $role,
                'permission_key' => $permKey,
                'is_allowed'     => $isAllowed,
                'updated_by'     => (int) ($admin->sub ?? 0),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }

        return $this->respond([
            'status'  => true,
            'message' => 'Role permission updated successfully.',
        ]);
    }

    /**
     * POST api/b2b/permissions/user
     */
    public function updateUserPermission()
    {
        [$admin, $err] = $this->getAuthorizedApiUser('admin_only');
        if ($err) {
            return $err;
        }

        $input      = $this->getInputPayload();
        $userId     = (int) ($input['user_id'] ?? 0);
        $permKey    = trim((string) ($input['permission_key'] ?? ''));
        $accessMode = strtolower(trim((string) ($input['access_mode'] ?? 'default')));

        if ($userId <= 0 || !in_array($accessMode, ['allow', 'deny', 'default'], true)) {
            return $this->failValidationErrors(['access_mode' => 'Invalid user or access mode.']);
        }
        if (!array_key_exists($permKey, b2b_permission_keys())) {
            return $this->failValidationErrors(['permission_key' => 'Invalid permission key.']);
        }

        $db       = \Config\Database::connect();
        $builder  = $db->table('user_permissions');
        $now      = date('Y-m-d H:i:s');
        $existing = $builder->where('user_id', $userId)->where('permission_key', $permKey)->get()->getRowArray();

        if ($accessMode === 'default') {
            if ($existing) {
                $builder->where('id', $existing['id'])->delete();
            }
        } elseif ($existing) {
            $builder->where('id', $existing['id'])->update([
                'access_mode' => $accessMode,
                'updated_by'  => (int) ($admin->sub ?? 0),
                'updated_at'  => $now,
            ]);
        } else {
            $builder->insert([
                'user_id'        => $userId,
                'permission_key' => $permKey,
                'access_mode'    => $accessMode,
                'updated_by'     => (int) ($admin->sub ?? 0),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }

        return $this->respond([
            'status'  => true,
            'message' => 'User permission override saved.',
        ]);
    }

    /**
     * Link existing portal user by email/id, or create an employee login if portal_password is supplied.
     */
    private function resolveOrCreatePortalUserId(string $email, string $fullName, int $branchId, ?int $departmentId, string $password = '', ?int $currentUserId = null): ?int
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        if ($currentUserId !== null && $currentUserId > 0) {
            if ($password !== '') {
                $db->table('users')->where('id', $currentUserId)->update([
                    'password'   => password_hash($password, PASSWORD_DEFAULT),
                    'updated_at' => $now,
                ]);
            }
            return $currentUserId;
        }

        $existingUser = $db->table('users')
            ->where('LOWER(email)', strtolower($email))
            ->where('is_deleted', 0)
            ->get()
            ->getRowArray();

        if ($existingUser) {
            $uid = (int) $existingUser['id'];
            if ($password !== '') {
                $db->table('users')->where('id', $uid)->update([
                    'password'   => password_hash($password, PASSWORD_DEFAULT),
                    'updated_at' => $now,
                ]);
            }
            return $uid;
        }

        if ($password === '') {
            return null;
        }

        $db->table('users')->insert([
            'username'      => $fullName ?: $email,
            'email'         => $email,
            'password'      => password_hash($password, PASSWORD_DEFAULT),
            'role'          => 'employee',
            'branch_id'     => $branchId > 0 ? $branchId : null,
            'department_id' => $departmentId,
            'is_deleted'    => 0,
            'created_at'    => $now,
            'updated_at'    => $now,
        ]);

        return (int) $db->insertID() ?: null;
    }
}
