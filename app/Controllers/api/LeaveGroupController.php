<?php

namespace App\Controllers\Api;

use App\Models\EmployeeLeaveBalanceModel;
use App\Models\LeaveGroupEmployeeModel;
use App\Models\LeaveGroupItemModel;
use App\Models\LeaveGroupModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class LeaveGroupController extends ResourceController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
        LeaveGroupModel::ensureTablesExist();
    }

    private function getAuthContext(): ?array
    {
        $user = $this->authService->check();
        if (!$user) {
            return null;
        }
        $role = strtolower((string) ($user->role ?? 'employee'));
        $userId = (int) ($user->sub ?? 0);
        return [
            'user'   => $user,
            'role'   => $role,
            'userId' => $userId,
        ];
    }

    /**
     * GET /leave-groups — Render Leave Groups management page.
     */
    public function index()
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return redirect()->to('/login');
        }
        $role = $ctx['role'];
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true)) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $db = \Config\Database::connect();
        $forcedBranchId = ($role === 'branch_admin') ? (int) ($this->authService->getBranchId() ?? 0) : 0;
        $activeBranch = $forcedBranchId > 0
            ? $forcedBranchId
            : (int) (session()->get('admin_active_branch') ?? 0);

        $branchesQuery = $db->table('branches')
            ->select('id, name')
            ->where('status', 'active')
            ->where('deleted_at IS NULL');
        if ($forcedBranchId > 0) {
            $branchesQuery->where('id', $forcedBranchId);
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

        $leaveTypes = $db->table('leave_type')
            ->select('id, leave_type, number_of_leaves')
            ->orderBy('leave_type', 'ASC')
            ->get()
            ->getResultArray();

        return view('leaves/leave_groups', [
            'role'           => $role,
            'canManageGroup' => in_array($role, ['admin', 'hr'], true),
            'branches'       => $branches,
            'departments'    => $departments,
            'leaveTypes'     => $leaveTypes,
            'selectedBranch' => $activeBranch,
            'branchLocked'   => ($forcedBranchId > 0),
        ]);
    }

    /**
     * GET /api/leave-groups — List all leave groups with items and employee counts.
     */
    public function list()
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr', 'branch_admin'], true)) {
            return $this->failForbidden('Access denied');
        }

        $db = \Config\Database::connect();
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $status = trim((string) ($this->request->getGet('status') ?? ''));

        $builder = $db->table('leave_groups lg')->select('lg.*');
        if ($search !== '') {
            $builder->groupStart()
                ->like('lg.name', $search)
                ->orLike('lg.description', $search)
            ->groupEnd();
        }
        if (in_array($status, ['active', 'inactive'], true)) {
            $builder->where('lg.status', $status);
        }
        $groups = $builder->orderBy('lg.id', 'DESC')->get()->getResultArray();

        $forcedBranchId = ($ctx['role'] === 'branch_admin') ? (int) ($this->authService->getBranchId() ?? 0) : 0;

        $itemModel = new LeaveGroupItemModel();
        foreach ($groups as &$g) {
            $gid = (int) $g['id'];
            $g['items'] = $itemModel->getItemsWithType($gid);

            $empCountBuilder = $db->table('leave_group_employees lge')
                ->join('users u', 'u.id = lge.employee_id', 'inner')
                ->where('lge.leave_group_id', $gid)
                ->where('u.is_deleted', 0);
            if ($forcedBranchId > 0) {
                $empCountBuilder->where('u.branch_id', $forcedBranchId);
            }
            $g['employee_count'] = (int) $empCountBuilder->countAllResults();
        }
        unset($g);

        return $this->respond([
            'status' => 'success',
            'data'   => $groups,
        ]);
    }

    /**
     * GET /api/leave-groups/(:num) — Get a single leave group with its items.
     */
    public function show($id = null)
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr', 'branch_admin'], true)) {
            return $this->failForbidden('Access denied');
        }

        $groupModel = new LeaveGroupModel();
        $group = $groupModel->find((int) $id);
        if (!$group) {
            return $this->failNotFound('Leave group not found.');
        }

        $group['items'] = (new LeaveGroupItemModel())->getItemsWithType((int) $id);
        $group['employee_count'] = (int) \Config\Database::connect()
            ->table('leave_group_employees lge')
            ->join('users u', 'u.id = lge.employee_id', 'inner')
            ->where('lge.leave_group_id', (int) $id)
            ->where('u.is_deleted', 0)
            ->countAllResults();

        return $this->respond([
            'status' => 'success',
            'data'   => $group,
        ]);
    }

    /**
     * Validate and normalize group payload + items.
     */
    private function validateGroupPayload(array $payload, ?int $excludeId = null): array
    {
        $name = trim((string) ($payload['name'] ?? ''));
        $description = trim((string) ($payload['description'] ?? ''));
        $status = strtolower(trim((string) ($payload['status'] ?? 'active')));
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }
        $items = $payload['items'] ?? [];

        if ($name === '') {
            return ['ok' => false, 'message' => 'Group Name is required.'];
        }

        $db = \Config\Database::connect();
        $dupBuilder = $db->table('leave_groups')->where('LOWER(name)', strtolower($name));
        if ($excludeId !== null && $excludeId > 0) {
            $dupBuilder->where('id !=', $excludeId);
        }
        if ($dupBuilder->countAllResults() > 0) {
            return ['ok' => false, 'message' => 'A Leave Group with this name already exists.'];
        }

        if (!is_array($items) || count($items) === 0) {
            return ['ok' => false, 'message' => 'Please add at least one Leave Type to the group.'];
        }

        $seenTypes = [];
        $cleanItems = [];
        foreach ($items as $idx => $item) {
            $ltId = (int) ($item['leave_type_id'] ?? 0);
            $totalDays = (float) ($item['total_days'] ?? 0);
            $allocType = strtolower(trim((string) ($item['allocation_type'] ?? 'yearly')));
            $carryFwd = !empty($item['carry_forward']) ? 1 : 0;
            $maxCarry = $carryFwd ? max(0.0, (float) ($item['max_carry_forward_days'] ?? 0)) : 0.0;

            if ($ltId <= 0) {
                return ['ok' => false, 'message' => 'Row ' . ($idx + 1) . ': Please select a Leave Type.'];
            }
            if (isset($seenTypes[$ltId])) {
                return ['ok' => false, 'message' => 'Same Leave Type cannot be added twice in one group.'];
            }
            $seenTypes[$ltId] = true;

            if ($totalDays <= 0) {
                return ['ok' => false, 'message' => 'Row ' . ($idx + 1) . ': Total Days must be greater than 0.'];
            }
            if (!in_array($allocType, ['yearly', 'monthly'], true)) {
                $allocType = 'yearly';
            }

            $cleanItems[] = [
                'leave_type_id'          => $ltId,
                'total_days'             => round($totalDays, 2),
                'allocation_type'        => $allocType,
                'carry_forward'          => $carryFwd,
                'max_carry_forward_days' => round($maxCarry, 2),
            ];
        }

        return [
            'ok'          => true,
            'name'        => $name,
            'description' => $description,
            'status'      => $status,
            'items'       => $cleanItems,
        ];
    }

    /**
     * POST /api/leave-groups — Create a new Leave Group.
     */
    public function create()
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr'], true)) {
            return $this->failForbidden('Only Admin or HR can create Leave Groups.');
        }

        $payload = $this->request->getJSON(true) ?: $this->request->getPost();
        $validated = $this->validateGroupPayload($payload);
        if (!$validated['ok']) {
            return $this->respond(['status' => 'error', 'message' => $validated['message']], 422);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $groupModel = new LeaveGroupModel();
            $groupId = $groupModel->insert([
                'name'        => $validated['name'],
                'description' => $validated['description'],
                'status'      => $validated['status'],
                'created_by'  => $ctx['userId'],
            ], true);

            $itemModel = new LeaveGroupItemModel();
            foreach ($validated['items'] as $row) {
                $row['leave_group_id'] = $groupId;
                $itemModel->insert($row);
            }

            $employeeIds = $payload['employee_ids'] ?? [];
            $assignedCount = 0;
            if (is_array($employeeIds) && !empty($employeeIds)) {
                $cleanEmpIds = array_values(array_unique(array_filter(array_map('intval', $employeeIds), fn($v) => $v > 0)));
                if (!empty($cleanEmpIds)) {
                    $effectiveFrom = trim((string) ($payload['effective_from'] ?? date('Y-m-d')));
                    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom)) {
                        $effectiveFrom = date('Y-m-d');
                    }
                    $empRows = $db->table('users u')
                        ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) AS department_id')
                        ->join('user_info ui', 'ui.user_id = u.id', 'left')
                        ->whereIn('u.id', $cleanEmpIds)
                        ->where('u.is_deleted', 0)
                        ->get()
                        ->getResultArray();

                    $lgeModel = new LeaveGroupEmployeeModel();
                    $balModel = new EmployeeLeaveBalanceModel();
                    foreach ($empRows as $emp) {
                        $empId = (int) $emp['id'];
                        $existing = $lgeModel->where([
                            'leave_group_id' => $groupId,
                            'employee_id'    => $empId,
                        ])->first();
                        $row = [
                            'leave_group_id' => $groupId,
                            'employee_id'    => $empId,
                            'branch_id'      => !empty($emp['branch_id']) ? (int) $emp['branch_id'] : null,
                            'department_id'  => !empty($emp['department_id']) ? (int) $emp['department_id'] : null,
                            'effective_from' => $effectiveFrom,
                            'assigned_by'    => $ctx['userId'],
                        ];
                        if ($existing) {
                            $lgeModel->update((int) $existing['id'], $row);
                        } else {
                            $lgeModel->insert($row);
                        }
                        $balModel->syncForEmployeeGroup($empId, $groupId);
                        $assignedCount++;
                    }
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to create Leave Group.');
            }
            $db->transCommit();

            $msg = 'Leave Group created successfully.';
            if ($assignedCount > 0) {
                $msg .= ' ' . $assignedCount . ' employee(s) assigned.';
            }

            return $this->respond([
                'status'  => 'success',
                'message' => $msg,
                'id'      => $groupId,
            ], 201);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->respond([
                'status'  => 'error',
                'message' => $e->getMessage() ?: 'Failed to create Leave Group.',
            ], 500);
        }
    }

    /**
     * PUT/POST /api/leave-groups/(:num) — Update a Leave Group and optionally sync assigned employees.
     */
    public function update($id = null)
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr'], true)) {
            return $this->failForbidden('Only Admin or HR can update Leave Groups.');
        }

        $groupId = (int) $id;
        $groupModel = new LeaveGroupModel();
        $existing = $groupModel->find($groupId);
        if (!$existing) {
            return $this->failNotFound('Leave Group not found.');
        }

        $payload = $this->request->getJSON(true) ?: $this->request->getPost();
        $validated = $this->validateGroupPayload($payload, $groupId);
        if (!$validated['ok']) {
            return $this->respond(['status' => 'error', 'message' => $validated['message']], 422);
        }

        $applyToAssigned = !empty($payload['apply_to_assigned']);

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $groupModel->update($groupId, [
                'name'        => $validated['name'],
                'description' => $validated['description'],
                'status'      => $validated['status'],
            ]);

            $itemModel = new LeaveGroupItemModel();
            $itemModel->where('leave_group_id', $groupId)->delete();
            foreach ($validated['items'] as $row) {
                $row['leave_group_id'] = $groupId;
                $itemModel->insert($row);
            }

            if ($applyToAssigned) {
                $assignedEmps = $db->table('leave_group_employees')
                    ->select('employee_id')
                    ->where('leave_group_id', $groupId)
                    ->get()
                    ->getResultArray();
                $balModel = new EmployeeLeaveBalanceModel();
                foreach ($assignedEmps as $ae) {
                    $balModel->syncForEmployeeGroup((int) $ae['employee_id'], $groupId);
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to update Leave Group.');
            }
            $db->transCommit();

            return $this->respond([
                'status'  => 'success',
                'message' => 'Leave Group updated successfully.',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->respond([
                'status'  => 'error',
                'message' => $e->getMessage() ?: 'Failed to update Leave Group.',
            ], 500);
        }
    }

    /**
     * DELETE /api/leave-groups/(:num) — Delete a Leave Group.
     */
    public function delete($id = null)
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr'], true)) {
            return $this->failForbidden('Only Admin or HR can delete Leave Groups.');
        }

        $groupId = (int) $id;
        $groupModel = new LeaveGroupModel();
        if (!$groupModel->find($groupId)) {
            return $this->failNotFound('Leave Group not found.');
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $db->table('leave_group_items')->where('leave_group_id', $groupId)->delete();
            $db->table('leave_group_employees')->where('leave_group_id', $groupId)->delete();
            $groupModel->delete($groupId);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to delete Leave Group.');
            }
            $db->transCommit();

            return $this->respond([
                'status'  => 'success',
                'message' => 'Leave Group deleted successfully.',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->respond([
                'status'  => 'error',
                'message' => 'Failed to delete Leave Group.',
            ], 500);
        }
    }

    /**
     * GET /api/leave-groups/(:num)/employees — List employees assigned to this group.
     */
    public function employees($id = null)
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr', 'branch_admin'], true)) {
            return $this->failForbidden('Access denied');
        }

        $groupId = (int) $id;
        $db = \Config\Database::connect();
        $forcedBranchId = ($ctx['role'] === 'branch_admin') ? (int) ($this->authService->getBranchId() ?? 0) : 0;

        $builder = $db->table('leave_group_employees lge')
            ->select('lge.id, lge.employee_id, lge.effective_from, lge.created_at,
                      COALESCE(ui.firstname, u.username) AS firstname, ui.lastname, ui.employee_id AS emp_code,
                      b.name AS branch_name, d.department_name')
            ->join('users u', 'u.id = lge.employee_id', 'inner')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->where('lge.leave_group_id', $groupId)
            ->where('u.is_deleted', 0);

        if ($forcedBranchId > 0) {
            $builder->where('u.branch_id', $forcedBranchId);
        }

        $rows = $builder->orderBy('ui.firstname', 'ASC')->get()->getResultArray();

        return $this->respond([
            'status' => 'success',
            'data'   => $rows,
        ]);
    }

    /**
     * GET /api/leave-groups/filter-employees?branch_ids=&department_ids=
     * Returns active employees filtered by multi-select branch_ids & department_ids, with current Leave Group.
     */
    public function filterEmployees()
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr', 'branch_admin'], true)) {
            return $this->failForbidden('Access denied');
        }

        $db = \Config\Database::connect();
        $branchParam = trim((string) ($this->request->getGet('branch_ids') ?? ''));
        $deptParam   = trim((string) ($this->request->getGet('department_ids') ?? ''));

        $branchIds = array_values(array_filter(array_map('intval', explode(',', $branchParam)), fn($v) => $v > 0));
        $deptIds   = array_values(array_filter(array_map('intval', explode(',', $deptParam)), fn($v) => $v > 0));

        $forcedBranchId = ($ctx['role'] === 'branch_admin') ? (int) ($this->authService->getBranchId() ?? 0) : 0;
        if ($forcedBranchId > 0) {
            $branchIds = [$forcedBranchId];
        } elseif (empty($branchIds)) {
            $activeBranch = (int) (session()->get('admin_active_branch') ?? 0);
            if ($activeBranch > 0) {
                $branchIds = [$activeBranch];
            }
        }

        $builder = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) AS department_id,
                      COALESCE(ui.firstname, u.username) AS firstname, ui.lastname, ui.employee_id AS emp_code,
                      b.name AS branch_name, d.department_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(u.department_id, ui.department_id)', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)");

        if (!empty($branchIds)) {
            $builder->whereIn('u.branch_id', $branchIds);
        }
        if (!empty($deptIds)) {
            $deptSqlList = implode(',', array_map('intval', $deptIds));
            $builder->where("COALESCE(u.department_id, ui.department_id) IN ({$deptSqlList})", null, false);
        }

        $rows = $builder->orderBy('ui.firstname', 'ASC')->get()->getResultArray();

        $empIds = array_map(fn($r) => (int) $r['id'], $rows);
        $groupsByEmp = [];
        if (!empty($empIds)) {
            $gRows = $db->table('leave_group_employees lge')
                ->select('lge.employee_id, lge.leave_group_id, lg.name AS group_name')
                ->join('leave_groups lg', 'lg.id = lge.leave_group_id', 'inner')
                ->whereIn('lge.employee_id', $empIds)
                ->orderBy('lg.name', 'ASC')
                ->get()
                ->getResultArray();
            foreach ($gRows as $gr) {
                $eid = (int) $gr['employee_id'];
                $groupsByEmp[$eid][] = [
                    'id'   => (int) $gr['leave_group_id'],
                    'name' => $gr['group_name'],
                ];
            }
        }

        foreach ($rows as &$r) {
            $eid = (int) $r['id'];
            $empGroups = $groupsByEmp[$eid] ?? [];
            $r['current_groups']     = $empGroups;
            $r['current_group_ids']  = array_map(fn($g) => $g['id'], $empGroups);
            $r['current_group_id']   = $empGroups[0]['id'] ?? null;
            $r['current_group_name'] = implode(', ', array_map(fn($g) => $g['name'], $empGroups));
        }
        unset($r);

        return $this->respond([
            'status' => 'success',
            'data'   => $rows,
        ]);
    }

    /**
     * POST /api/leave-groups/(:num)/assign — Bulk assign employees to a Leave Group and generate balances.
     */
    public function assign($id = null)
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr', 'branch_admin'], true)) {
            return $this->failForbidden('Access denied');
        }

        $groupId = (int) $id;
        $group = (new LeaveGroupModel())->find($groupId);
        if (!$group) {
            return $this->failNotFound('Leave Group not found.');
        }

        $payload = $this->request->getJSON(true) ?: $this->request->getPost();
        $employeeIds = $payload['employee_ids'] ?? [];
        if (!is_array($employeeIds)) {
            $employeeIds = [];
        }
        $employeeIds = array_values(array_unique(array_filter(array_map('intval', $employeeIds), fn($v) => $v > 0)));
        if (empty($employeeIds)) {
            return $this->respond(['status' => 'error', 'message' => 'Please select at least one employee.'], 422);
        }

        $effectiveFrom = trim((string) ($payload['effective_from'] ?? date('Y-m-d')));
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom)) {
            $effectiveFrom = date('Y-m-d');
        }

        $db = \Config\Database::connect();
        $forcedBranchId = ($ctx['role'] === 'branch_admin') ? (int) ($this->authService->getBranchId() ?? 0) : 0;

        $empRows = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(u.department_id, ui.department_id) AS department_id')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->whereIn('u.id', $employeeIds)
            ->where('u.is_deleted', 0)
            ->get()
            ->getResultArray();

        if ($forcedBranchId > 0) {
            $empRows = array_values(array_filter($empRows, fn($r) => (int) ($r['branch_id'] ?? 0) === $forcedBranchId));
        }

        if (empty($empRows)) {
            return $this->respond(['status' => 'error', 'message' => 'No eligible employees found in your branch scope.'], 422);
        }

        $db->transBegin();
        try {
            $lgeModel = new LeaveGroupEmployeeModel();
            $balModel = new EmployeeLeaveBalanceModel();
            $assignedCount = 0;

            foreach ($empRows as $emp) {
                $empId = (int) $emp['id'];
                $existing = $lgeModel->where([
                    'leave_group_id' => $groupId,
                    'employee_id'    => $empId,
                ])->first();
                $row = [
                    'leave_group_id' => $groupId,
                    'employee_id'    => $empId,
                    'branch_id'      => !empty($emp['branch_id']) ? (int) $emp['branch_id'] : null,
                    'department_id'  => !empty($emp['department_id']) ? (int) $emp['department_id'] : null,
                    'effective_from' => $effectiveFrom,
                    'assigned_by'    => $ctx['userId'],
                ];
                if ($existing) {
                    $lgeModel->update((int) $existing['id'], $row);
                } else {
                    $lgeModel->insert($row);
                }

                $balModel->syncForEmployeeGroup($empId, $groupId);
                $assignedCount++;
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to assign employees.');
            }
            $db->transCommit();

            return $this->respond([
                'status'         => 'success',
                'message'        => $assignedCount . ' employee(s) assigned and leave balances updated.',
                'assigned_count' => $assignedCount,
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->respond([
                'status'  => 'error',
                'message' => $e->getMessage() ?: 'Failed to assign employees.',
            ], 500);
        }
    }

    /**
     * DELETE /api/leave-groups/(:num)/employees/(:num) — Remove an employee from a Leave Group.
     */
    public function removeEmployee($groupId = null, $employeeId = null)
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }
        if (!in_array($ctx['role'], ['admin', 'hr', 'branch_admin'], true)) {
            return $this->failForbidden('Access denied');
        }

        $gId = (int) $groupId;
        $eId = (int) $employeeId;
        $db = \Config\Database::connect();

        if ($ctx['role'] === 'branch_admin') {
            $forcedBranchId = (int) ($this->authService->getBranchId() ?? 0);
            $uRow = $db->table('users')->select('branch_id')->where('id', $eId)->get()->getRowArray();
            if ($forcedBranchId > 0 && (int) ($uRow['branch_id'] ?? 0) !== $forcedBranchId) {
                return $this->failForbidden('You can only manage employees in your own branch.');
            }
        }

        $db->table('leave_group_employees')
            ->where('leave_group_id', $gId)
            ->where('employee_id', $eId)
            ->delete();

        return $this->respond([
            'status'  => 'success',
            'message' => 'Employee removed from Leave Group.',
        ]);
    }

    /**
     * GET /api/employee/leave-types (and /employee/leave-types)
     * Returns leave types + remaining balance from the employee's assigned group.
     */
    public function employeeLeaveTypes()
    {
        $ctx = $this->getAuthContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized');
        }

        $targetEmpId = (int) ($this->request->getGet('employee_id') ?? 0);
        if ($targetEmpId <= 0 || !in_array($ctx['role'], ['admin', 'hr'], true)) {
            $targetEmpId = $ctx['userId'];
        }

        $year = (int) ($this->request->getGet('year') ?? date('Y'));
        $data = (new EmployeeLeaveBalanceModel())->getEmployeeGroupLeaveTypes($targetEmpId, $year);
        $compOff = (new \App\Models\EmployeeCompOffModel())->getYearSummaryForEmployee($targetEmpId, $year);

        return $this->respond([
            'status'      => 'success',
            'has_group'   => $data['has_group'],
            'group'       => $data['group'],
            'leave_types' => $data['items'],
            'comp_off'    => $compOff,
            'message'     => $data['has_group'] ? '' : 'No leave policy assigned. Contact HR.',
        ]);
    }
}
