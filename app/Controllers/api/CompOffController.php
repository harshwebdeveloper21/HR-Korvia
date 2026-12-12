<?php

namespace App\Controllers\Api;

use App\Models\EmployeeCompOffModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class CompOffController extends ResourceController
{
    public const MAX_LEAVE_BALANCE_DAYS = 180.0;

    private EmployeeCompOffModel $compOffModel;
    private AuthService $authService;

    public function __construct()
    {
        EmployeeCompOffModel::ensureTableSchema();
        $this->compOffModel = new EmployeeCompOffModel();
        $this->authService  = new AuthService(service('request'));
    }

    private function checkPageAccess()
    {
        $role = strtolower((string) (session()->get('role') ?? ''));
        if (!in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager', 'employee'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }
        return null;
    }

    private function checkManageApiAccess()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized: Token missing or invalid')];
        }
        if (!in_array(strtolower((string) ($user->role ?? '')), ['admin', 'hr', 'branch_admin', 'department_manager'], true)) {
            return [null, $this->failForbidden('Forbidden: Only authorized managers/HR/Admin can manage Comp-Off.')];
        }
        return [$user, null];
    }

    private function resolveScopeBranchId(string $role): int
    {
        if ($role === 'branch_admin') {
            return (int) ($this->authService->getBranchId() ?? 0);
        }
        if (in_array($role, ['admin', 'hr'], true)) {
            return (int) (session()->get('admin_active_branch') ?? 0);
        }
        return 0;
    }

    /**
     * Gather shared employee, branch, and department filter data for Comp-Off views.
     */
    private function buildFormViewData(): array
    {
        $db = \Config\Database::connect();
        $role = strtolower((string) (session()->get('role') ?? 'employee'));
        $user = $this->authService->check();
        $userId = (int) ($user->sub ?? session()->get('user_id') ?? 0);
        $branchId = $this->resolveScopeBranchId($role);

        $forcedBranchId = ($role === 'branch_admin') ? (int) ($this->authService->getBranchId() ?? 0) : 0;
        $branchesQuery = $db->table('branches')
            ->select('id, name')
            ->where('status', 'active')
            ->where('deleted_at IS NULL');
        if ($forcedBranchId > 0) {
            $branchesQuery->where('id', $forcedBranchId);
        }
        $branches = $branchesQuery->orderBy('name', 'ASC')->get()->getResultArray();

        $deptQuery = $db->table('department')->select('id, department_name, branch_id');
        if ($branchId > 0) {
            $deptQuery->groupStart()->where('branch_id', $branchId)->orWhere('branch_id IS NULL')->groupEnd();
        }
        $departments = $deptQuery->orderBy('department_name', 'ASC')->get()->getResultArray();

        $empQuery = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) AS department_id,
                      COALESCE(ui.firstname, u.username) AS firstname, ui.lastname, ui.employee_id AS emp_code,
                      d.department_name, b.name AS branch_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->orderBy('ui.firstname', 'ASC');

        if ($role === 'employee') {
            $empQuery->where('u.id', $userId);
        } elseif ($forcedBranchId > 0) {
            $empQuery->where('u.branch_id', $forcedBranchId);
        } elseif ($role === 'department_manager') {
            $mgr = $db->table('users u2')
                ->select('COALESCE(u2.department_id, ui2.department_id) AS dept_id')
                ->join('user_info ui2', 'ui2.user_id = u2.id', 'left')
                ->where('u2.id', $userId)
                ->get()
                ->getRowArray();
            if (!empty($mgr['dept_id'])) {
                $empQuery->where('COALESCE(u.department_id, ui.department_id)', (int) $mgr['dept_id']);
            }
        }

        $employees = $empQuery->get()->getResultArray();

        return [
            'employees'      => $employees,
            'branches'       => $branches,
            'departments'    => $departments,
            'selectedBranch' => $branchId,
            'branchLocked'   => ($forcedBranchId > 0),
            'maxLeaveCap'    => self::MAX_LEAVE_BALANCE_DAYS,
            'role'           => $role,
        ];
    }

    /**
     * GET /comp-off
     */
    public function index()
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        return view('leave/comp_off', $this->buildFormViewData());
    }

    /**
     * GET /comp-off/add — Dedicated Add Comp-Off Leave form page.
     */
    public function add()
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        $data = $this->buildFormViewData();
        if (!in_array($data['role'], ['admin', 'hr', 'branch_admin', 'department_manager'], true)) {
            return redirect()->to('/comp-off')->with('error', 'Access denied.');
        }

        return view('leave/add_comp_off', $data);
    }

    /**
     * GET /api/comp-off/list?month=YYYY-MM
     */
    public function list()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized: Token missing or invalid');
        }

        $month = trim((string) ($this->request->getGet('month') ?? date('Y-m')));
        $role  = strtolower((string) ($user->role ?? ''));
        $userId = (int) ($user->sub ?? 0);
        $branchId = $this->resolveScopeBranchId($role);

        $db = \Config\Database::connect();
        $builder = $db->table('employee_comp_offs co')
            ->select('co.*, COALESCE(ui.firstname, u.username) AS firstname, ui.lastname, ui.employee_id as emp_code,
                      d.department_name, el.paid_leave, el.casual_leave')
            ->join('users u', 'u.id = co.employee_id', 'inner')
            ->join('user_info ui', 'ui.user_id = co.employee_id', 'left')
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->join('employee_leaves el', 'el.employee_id = co.employee_id', 'left')
            ->where('u.is_deleted', 0)
            ->orderBy('co.month_year', 'DESC')
            ->orderBy('ui.firstname', 'ASC');

        if ($month !== '') {
            $builder->where('co.month_year', $month);
        }
        if ($role === 'employee') {
            $builder->where('co.employee_id', $userId);
        } elseif ($branchId > 0) {
            $builder->where('u.branch_id', $branchId);
        } elseif ($role === 'department_manager') {
            $mgr = $db->table('users u2')
                ->select('COALESCE(u2.department_id, ui2.department_id) AS dept_id')
                ->join('user_info ui2', 'ui2.user_id = u2.id', 'left')
                ->where('u2.id', $userId)
                ->get()
                ->getRowArray();
            if (!empty($mgr['dept_id'])) {
                $builder->where('COALESCE(u.department_id, ui.department_id)', (int) $mgr['dept_id']);
            }
        }

        $rows = $builder->get()->getResultArray();
        $yearNum = preg_match('/^(\d{4})/', $month, $m) ? (int) $m[1] : (int) date('Y');
        $hasGroupBalTable = $db->tableExists('employee_leave_balances');

        foreach ($rows as &$row) {
            $empId = (int) $row['employee_id'];
            $totalLeaveBal = (float) ($row['paid_leave'] ?? 0) + (float) ($row['casual_leave'] ?? 0);

            if ($hasGroupBalTable) {
                $balSum = $db->table('employee_leave_balances')
                    ->select('COALESCE(SUM(remaining_days), 0) AS rem')
                    ->where('employee_id', $empId)
                    ->where('year', $yearNum)
                    ->get()
                    ->getRowArray();
                $grpRem = (float) ($balSum['rem'] ?? 0);
                if ($grpRem > 0) {
                    $totalLeaveBal = $grpRem;
                } else {
                    $totalLeaveBal += (float) ($row['remaining_days'] ?? 0);
                }
            } else {
                $totalLeaveBal += (float) ($row['remaining_days'] ?? 0);
            }

            $row['remaining_leave_balance'] = min(round($totalLeaveBal, 2), self::MAX_LEAVE_BALANCE_DAYS);
            $row['max_leave_cap']           = self::MAX_LEAVE_BALANCE_DAYS;
        }
        unset($row);

        return $this->respond([
            'status' => true,
            'data'   => $rows,
        ]);
    }

    /**
     * POST /api/comp-off/save
     * Supports single employee_id or multiple employee_ids[] + add_mode ('set' or 'add').
     */
    public function save()
    {
        [$user, $error] = $this->checkManageApiAccess();
        if ($error) {
            return $error;
        }

        $json = $this->request->getJSON(true) ?: [];
        $post = $this->request->getPost() ?: [];
        $input = !empty($json) ? $json : $post;

        $rawEmpIds = $input['employee_ids'] ?? [];
        if (is_string($rawEmpIds)) {
            $rawEmpIds = explode(',', $rawEmpIds);
        }
        if (!is_array($rawEmpIds)) {
            $rawEmpIds = [];
        }
        $singleEmpId = (int) ($input['employee_id'] ?? 0);
        if ($singleEmpId > 0 && empty($rawEmpIds)) {
            $rawEmpIds = [$singleEmpId];
        }
        $employeeIds = array_values(array_unique(array_filter(array_map('intval', $rawEmpIds), fn($v) => $v > 0)));

        $monthYear  = trim((string) ($input['month_year'] ?? date('Y-m')));
        $earnedDays = max((float) ($input['earned_days'] ?? 0), 0.0);
        $usedDays   = max((float) ($input['used_days'] ?? 0), 0.0);
        $remarks    = trim((string) ($input['remarks'] ?? ''));
        $addMode    = strtolower(trim((string) ($input['add_mode'] ?? 'set')));

        if (empty($employeeIds)) {
            return $this->failValidationErrors(['employee_id' => 'Please select at least one employee.']);
        }
        if (!preg_match('/^\d{4}-\d{2}$/', $monthYear)) {
            return $this->failValidationErrors(['month_year' => 'Valid month (YYYY-MM) is required.']);
        }
        if ($addMode === 'set' && $usedDays > $earnedDays) {
            return $this->failValidationErrors(['used_days' => 'Used Comp-Off days cannot exceed earned days.']);
        }

        $yearNum = (int) substr($monthYear, 0, 4);
        $db = \Config\Database::connect();
        $db->transBegin();
        $savedCount = 0;

        try {
            foreach ($employeeIds as $empId) {
                $existing = $this->compOffModel->getForEmployeeMonth($empId, $monthYear);

                if ($addMode === 'add' && $existing) {
                    $newEarned = round((float) $existing['earned_days'] + $earnedDays, 2);
                    $newUsed   = round((float) $existing['used_days'] + $usedDays, 2);
                    if ($newUsed > $newEarned) {
                        $newUsed = $newEarned;
                    }
                } else {
                    $newEarned = round($earnedDays, 2);
                    $newUsed   = round($usedDays, 2);
                }

                $remainingDays = round(max($newEarned - $newUsed, 0.0), 2);
                $payload = [
                    'employee_id'    => $empId,
                    'month_year'     => $monthYear,
                    'earned_days'    => $newEarned,
                    'used_days'      => $newUsed,
                    'remaining_days' => $remainingDays,
                    'remarks'        => $remarks !== '' ? $remarks : ($existing['remarks'] ?? ''),
                    'created_by'     => (int) ($user->sub ?? 0),
                ];

                if ($existing) {
                    $this->compOffModel->update((int) $existing['id'], $payload);
                } else {
                    $this->compOffModel->insert($payload);
                }

                // Sync to staff Comp-Off Leave balance
                $this->compOffModel->syncCompOffToLeaveBalance($empId, $yearNum, (int) ($user->sub ?? 0));
                $savedCount++;
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to save Comp-Off balance.');
            }
            $db->transCommit();

            return $this->respond([
                'status'  => true,
                'message' => "Monthly Comp-Off leave credited to {$savedCount} staff member(s).",
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->failServerError($e->getMessage());
        }
    }

    /**
     * DELETE /api/comp-off/delete/(:num)
     */
    public function delete($id = null)
    {
        [$user, $error] = $this->checkManageApiAccess();
        if ($error) {
            return $error;
        }

        $record = $this->compOffModel->find((int) $id);
        if (!$record) {
            return $this->failNotFound('Comp-Off record not found.');
        }

        $this->compOffModel->delete((int) $id);
        $yearNum = (int) substr((string) ($record['month_year'] ?? date('Y-m')), 0, 4);
        $this->compOffModel->syncCompOffToLeaveBalance((int) $record['employee_id'], $yearNum);

        return $this->respond([
            'status'  => true,
            'message' => 'Comp-Off record deleted and leave balance updated.',
        ]);
    }
}
