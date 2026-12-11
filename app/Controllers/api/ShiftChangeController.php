<?php

namespace App\Controllers\Api;

use App\Models\BranchModel;
use App\Models\EmployeeShiftModel;
use App\Models\ShiftChangeRequestModel;
use App\Models\ShiftModel;
use App\Services\AuthService;
use App\Services\HierarchyService;
use CodeIgniter\RESTful\ResourceController;

class ShiftChangeController extends ResourceController
{
    private AuthService $authService;
    private ShiftChangeRequestModel $requestModel;
    private EmployeeShiftModel $employeeShiftModel;
    private HierarchyService $hierarchyService;

    public function __construct()
    {
        $this->authService        = new AuthService(service('request'));
        $this->requestModel       = new ShiftChangeRequestModel();
        $this->employeeShiftModel = new EmployeeShiftModel();
        $this->hierarchyService   = new HierarchyService();
    }

    /**
     * Resolve authenticated caller details with canonical role, branch, and department.
     */
    private function resolveActorContext(): ?array
    {
        $user = $this->authService->check();
        if (!$user) {
            return null;
        }

        $userId = (int) ($user->sub ?? 0);
        $role   = strtolower(trim((string) ($user->role ?? 'employee')));
        if ($role === 'candidate') {
            return null;
        }

        $db = \Config\Database::connect();
        $uRow = $db->table('users u')
            ->select('u.id, u.username, u.branch_id, u.department_id, ui.department_id AS ui_department_id')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.id', $userId)
            ->get()
            ->getRowArray();

        $ownBranchId = (int) ($uRow['branch_id'] ?? 0);
        $ownDeptId   = (int) ($uRow['department_id'] ?: ($uRow['ui_department_id'] ?? 0));

        $headerBranchId = $this->authService->getBranchId();
        if (in_array($role, ['admin', 'hr'], true)) {
            $scopedBranchId = $headerBranchId ? (int) $headerBranchId : null;
            $scopedDeptId   = null;
        } elseif ($role === 'branch_admin') {
            $scopedBranchId = $ownBranchId > 0 ? $ownBranchId : ($headerBranchId ? (int) $headerBranchId : null);
            $scopedDeptId   = null;
        } elseif ($role === 'department_manager') {
            $scopedBranchId = $ownBranchId > 0 ? $ownBranchId : null;
            $scopedDeptId   = $ownDeptId > 0 ? $ownDeptId : null;
        } else {
            $scopedBranchId = $ownBranchId > 0 ? $ownBranchId : null;
            $scopedDeptId   = $ownDeptId > 0 ? $ownDeptId : null;
        }

        return [
            'user'            => $user,
            'user_id'         => $userId,
            'role'            => $role,
            'own_branch_id'   => $ownBranchId > 0 ? $ownBranchId : null,
            'own_dept_id'     => $ownDeptId > 0 ? $ownDeptId : null,
            'scoped_branch_id'=> $scopedBranchId,
            'scoped_dept_id'  => $scopedDeptId,
            'is_approver'     => in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true),
            'can_direct_change' => in_array($role, ['admin', 'hr', 'branch_admin'], true),
        ];
    }

    private function istToday(): string
    {
        return (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
    }

    /**
     * Load active shifts belonging to a branch, formatted for UI/API dropdowns.
     */
    private function getActiveShiftsForBranch(?int $branchId): array
    {
        ShiftModel::ensureTablesExist();
        if (empty($branchId)) {
            return [];
        }

        $db = \Config\Database::connect();
        $rows = $db->table('shifts')
            ->select('id, branch_id, shift_name, start_time, end_time, grace_minutes, is_night_shift')
            ->where('branch_id', (int) $branchId)
            ->where('status', 'active')
            ->where('deleted_at IS NULL')
            ->orderBy('start_time', 'ASC')
            ->orderBy('shift_name', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $r['id'] = (int) $r['id'];
            $r['time_label'] = ShiftModel::formatTime12($r['start_time']) . ' - ' . ShiftModel::formatTime12($r['end_time']);
        }
        unset($r);

        return $rows;
    }

    /**
     * Load active employees selectable for Admin/HR/Branch Admin Direct Shift Change.
     */
    private function getDirectChangeEmployees(array $ctx, ?int $branchId = null): array
    {
        if (empty($ctx['can_direct_change'])) {
            return [];
        }

        $today = $this->istToday();
        $db = \Config\Database::connect();
        $builder = $db->table('users u')
            ->select("u.id, u.branch_id, ui.employee_id AS emp_code,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username) AS full_name,
                b.name AS branch_name, d.department_name", false)
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)");

        if ($ctx['role'] === 'branch_admin' && !empty($ctx['scoped_branch_id'])) {
            $builder->where('u.branch_id', (int) $ctx['scoped_branch_id']);
        } elseif ($branchId !== null && $branchId > 0) {
            $builder->where('u.branch_id', $branchId);
        }

        $employees = $builder->orderBy('full_name', 'ASC')->get()->getResultArray();
        if (empty($employees)) {
            return [];
        }

        // Batch load current shifts (including any active temporary override on today's IST date)
        $empIds = array_map(static fn($e) => (int) $e['id'], $employees);
        $shiftMap = [];
        try {
            $esRows = $db->table('employee_shifts es')
                ->select('es.employee_id, es.shift_id, es.effective_to, s.shift_name, s.start_time, s.end_time')
                ->join('shifts s', 's.id = es.shift_id AND s.deleted_at IS NULL', 'inner')
                ->whereIn('es.employee_id', $empIds)
                ->where('es.effective_from <=', $today)
                ->groupStart()
                    ->where('es.effective_to IS NULL')
                    ->orWhere('es.effective_to >=', $today)
                ->groupEnd()
                ->orderBy('CASE WHEN es.effective_to IS NOT NULL THEN 0 ELSE 1 END', 'ASC', false)
                ->orderBy('es.effective_from', 'DESC')
                ->orderBy('es.id', 'DESC')
                ->get()
                ->getResultArray();

            foreach ($esRows as $sr) {
                $eid = (int) ($sr['employee_id'] ?? 0);
                if ($eid > 0 && !isset($shiftMap[$eid])) {
                    $shiftMap[$eid] = $sr;
                }
            }
        } catch (\Throwable $e) {
            $shiftMap = [];
        }

        foreach ($employees as &$emp) {
            $eid = (int) $emp['id'];
            $cur = $shiftMap[$eid] ?? null;
            $emp['current_shift_id'] = $cur ? (int) $cur['shift_id'] : 0;
            $emp['current_shift_name'] = $cur ? (string) $cur['shift_name'] : '';
            $emp['current_shift_time'] = ($cur && !empty($cur['start_time']) && !empty($cur['end_time']))
                ? (ShiftModel::formatTime12($cur['start_time']) . ' - ' . ShiftModel::formatTime12($cur['end_time']))
                : '';
        }
        unset($emp);

        return $employees;
    }

    /**
     * GET /shift-change
     */
    public function index()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return redirect()->to('/login');
        }

        ShiftChangeRequestModel::ensureTableExists();
        $db = \Config\Database::connect();

        $branches = [];
        if (in_array($ctx['role'], ['admin', 'hr'], true)) {
            try {
                $branches = (new BranchModel())
                    ->select('id, name AS branch_name')
                    ->where('deleted_at IS NULL')
                    ->orderBy('name', 'ASC')
                    ->findAll();
            } catch (\Throwable $e) {
                $branches = [];
            }
        }

        $branchParam = $this->request->getGet('branch_id');
        if (in_array($ctx['role'], ['admin', 'hr'], true)) {
            if ($branchParam !== null) {
                $filterBranchId = ($branchParam === '') ? null : ((int) $branchParam ?: null);
            } else {
                $filterBranchId = $ctx['scoped_branch_id'];
            }
        } else {
            $filterBranchId = $ctx['scoped_branch_id'];
        }

        $statusParam = trim((string) ($this->request->getGet('status') ?? 'all'));
        $allowedStatuses = ['all', 'pending', 'approved', 'rejected', 'cancelled'];
        if (!in_array(strtolower($statusParam), $allowedStatuses, true)) {
            $statusParam = 'all';
        }

        $requests = $this->requestModel->getRequestsForScope([
            'role'          => $ctx['role'],
            'user_id'       => $ctx['user_id'],
            'branch_id'     => $filterBranchId,
            'department_id' => $ctx['scoped_dept_id'],
            'status'        => $statusParam,
        ]);

        // Summary counts computed from all scoped statuses regardless of active status filter tab
        $allForStats = $this->requestModel->getRequestsForScope([
            'role'          => $ctx['role'],
            'user_id'       => $ctx['user_id'],
            'branch_id'     => $filterBranchId,
            'department_id' => $ctx['scoped_dept_id'],
            'status'        => 'all',
        ]);
        $stats = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => count($allForStats)];
        foreach ($allForStats as $row) {
            $st = strtolower((string) ($row['status'] ?? 'pending'));
            if (isset($stats[$st])) {
                $stats[$st]++;
            }
        }

        $today = $this->istToday();
        $myCurrentShift = $this->employeeShiftModel->getCurrentShiftForEmployee($ctx['user_id'], $today);
        $myBranchShifts = $this->getActiveShiftsForBranch($ctx['own_branch_id']);
        $directEmployees = $this->getDirectChangeEmployees($ctx, $filterBranchId);

        // Preload active shifts grouped by branch_id (and full list with branch names for Admin/HR)
        $shiftsByBranch = [];
        $allActiveShiftsList = [];
        if ($ctx['can_direct_change']) {
            $shiftBuilder = $db->table('shifts s')
                ->select("s.id, s.branch_id, s.shift_name, s.start_time, s.end_time, COALESCE(b.name, 'Branch') AS branch_name", false)
                ->join('branches b', 'b.id = s.branch_id', 'left')
                ->where('s.status', 'active')
                ->where('s.deleted_at IS NULL');

            if ($ctx['role'] === 'branch_admin' && !empty($ctx['scoped_branch_id'])) {
                $shiftBuilder->where('s.branch_id', (int) $ctx['scoped_branch_id']);
            }

            $allActiveShifts = $shiftBuilder
                ->orderBy('b.name', 'ASC')
                ->orderBy('s.start_time', 'ASC')
                ->orderBy('s.shift_name', 'ASC')
                ->get()
                ->getResultArray();

            foreach ($allActiveShifts as $s) {
                $bid = (int) $s['branch_id'];
                $item = [
                    'id'          => (int) $s['id'],
                    'branch_id'   => $bid,
                    'branch_name' => (string) ($s['branch_name'] ?? 'Branch'),
                    'shift_name'  => (string) $s['shift_name'],
                    'time_label'  => ShiftModel::formatTime12($s['start_time']) . ' - ' . ShiftModel::formatTime12($s['end_time']),
                ];
                $shiftsByBranch[$bid][] = $item;
                $allActiveShiftsList[]  = $item;
            }
        }

        return view('shifts/shift_change', [
            'ctx'             => $ctx,
            'today'           => $today,
            'branches'        => $branches,
            'filterBranchId'  => $filterBranchId,
            'statusFilter'    => strtolower($statusParam),
            'requests'        => $requests,
            'stats'           => $stats,
            'myCurrentShift'  => $myCurrentShift,
            'myBranchShifts'  => $myBranchShifts,
            'directEmployees' => $directEmployees,
            'shiftsByBranch'  => $shiftsByBranch,
            'allActiveShifts' => $allActiveShiftsList,
        ]);
    }

    /**
     * POST /shift-change/request
     */
    public function submit()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->jsonError('Unauthorized access.', 401);
        }

        return $this->handleCreateRequest($ctx);
    }

    /**
     * POST /shift-change/action (approve, reject, or cancel)
     */
    public function action()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->jsonError('Unauthorized access.', 401);
        }

        $payload   = $this->extractPayload();
        $requestId = (int) ($payload['request_id'] ?? 0);
        $action    = strtolower(trim((string) ($payload['action'] ?? '')));
        $remark    = trim((string) ($payload['remark'] ?? ''));

        return $this->handleRequestAction($ctx, $requestId, $action, $remark);
    }

    /**
     * POST /shift-change/direct
     */
    public function directChange()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->jsonError('Unauthorized access.', 401);
        }
        if (!$ctx['can_direct_change']) {
            return $this->jsonError('Only Admin, HR, or Branch Admin can perform direct shift changes.', 403);
        }

        ShiftChangeRequestModel::ensureTableExists();
        $payload          = $this->extractPayload();
        $employeeId       = (int) ($payload['employee_id'] ?? 0);
        $requestedShiftId = (int) ($payload['requested_shift_id'] ?? 0);
        $changeType       = strtolower(trim((string) ($payload['change_type'] ?? 'permanent')));
        $effectiveFrom    = trim((string) ($payload['effective_from'] ?? $this->istToday()));
        $effectiveTo      = trim((string) ($payload['effective_to'] ?? ''));
        $reason           = trim((string) ($payload['reason'] ?? 'Direct shift update by HR/Admin'));

        if (!in_array($changeType, ['permanent', 'temporary'], true)) {
            $changeType = 'permanent';
        }
        if ($employeeId <= 0 || $requestedShiftId <= 0) {
            return $this->jsonError('Please select both an employee and a target shift.', 422);
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom)) {
            return $this->jsonError('Invalid Effective From date.', 422);
        }
        if ($changeType === 'temporary') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveTo) || $effectiveTo < $effectiveFrom) {
                return $this->jsonError('Please select a valid Effective To date on or after Effective From.', 422);
            }
        } else {
            $effectiveTo = null;
        }

        $db = \Config\Database::connect();
        $emp = $db->table('users u')
            ->select('u.id, u.branch_id, COALESCE(NULLIF(u.department_id, 0), ui.department_id) AS dept_id', false)
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.id', $employeeId)
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->get()
            ->getRowArray();

        if (!$emp) {
            return $this->jsonError('Selected employee was not found.', 404);
        }

        $restrictedBranchId = ($ctx['role'] === 'branch_admin') ? $ctx['scoped_branch_id'] : null;
        $allowCrossBranch   = in_array($ctx['role'], ['admin', 'hr'], true);
        if ($restrictedBranchId !== null && (int) ($emp['branch_id'] ?? 0) !== $restrictedBranchId) {
            return $this->jsonError('You can only change shifts for employees in your branch.', 403);
        }

        $currentShift = $this->employeeShiftModel->getCurrentShiftForEmployee($employeeId, $effectiveFrom);
        $currentShiftId = !empty($currentShift['shift_id']) ? (int) $currentShift['shift_id'] : null;

        if ($currentShiftId === $requestedShiftId) {
            return $this->jsonError('Employee is already assigned to the selected shift.', 422);
        }

        if ($changeType === 'temporary') {
            $applyResult = $this->employeeShiftModel->assignTemporaryShiftForEmployee(
                $employeeId,
                $requestedShiftId,
                $effectiveFrom,
                (string) $effectiveTo,
                $ctx['user_id'],
                $restrictedBranchId,
                $allowCrossBranch
            );
        } else {
            $applyResult = $this->employeeShiftModel->assignShiftToEmployees(
                [$employeeId],
                $requestedShiftId,
                $effectiveFrom,
                $ctx['user_id'],
                $restrictedBranchId,
                $allowCrossBranch
            );
        }

        if (empty($applyResult['status'])) {
            return $this->jsonError($applyResult['message'] ?? 'Failed to apply shift change.', (int) ($applyResult['code'] ?? 422));
        }

        $now = date('Y-m-d H:i:s');
        $this->requestModel->insert([
            'user_id'                 => $employeeId,
            'branch_id'               => !empty($emp['branch_id']) ? (int) $emp['branch_id'] : null,
            'department_id'           => !empty($emp['dept_id']) ? (int) $emp['dept_id'] : null,
            'current_shift_id'        => $currentShiftId,
            'requested_shift_id'      => $requestedShiftId,
            'change_type'             => $changeType,
            'effective_from'          => $effectiveFrom,
            'effective_to'            => $effectiveTo,
            'reason'                  => $reason !== '' ? $reason : 'Direct shift change by HR/Admin',
            'status'                  => 'Approved',
            'is_direct_admin_change'  => 1,
            'action_by'               => $ctx['user_id'],
            'action_remark'           => 'Applied directly',
            'action_at'               => $now,
        ]);

        $shiftName = (string) ($applyResult['shift']['shift_name'] ?? 'New Shift');
        $this->hierarchyService->dispatchShiftChangeDecisionNotification(
            $ctx['user_id'],
            $employeeId,
            'direct',
            $shiftName,
            $effectiveFrom,
            $effectiveTo,
            $reason !== '' ? $reason : ''
        );

        return $this->jsonSuccess($applyResult['message']);
    }

    /**
     * POST /shift-change/update — Edit an existing shift change record (and re-sync assignment if Approved).
     */
    public function updateRecord()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->jsonError('Unauthorized access.', 401);
        }

        ShiftChangeRequestModel::ensureTableExists();
        $payload          = $this->extractPayload();
        $requestId        = (int) ($payload['request_id'] ?? 0);
        $requestedShiftId = (int) ($payload['requested_shift_id'] ?? 0);
        $changeType       = strtolower(trim((string) ($payload['change_type'] ?? 'permanent')));
        $effectiveFrom    = trim((string) ($payload['effective_from'] ?? ''));
        $effectiveTo      = trim((string) ($payload['effective_to'] ?? ''));
        $reason           = trim((string) ($payload['reason'] ?? ''));

        if ($requestId <= 0 || $requestedShiftId <= 0) {
            return $this->jsonError('Invalid record or shift selection.', 422);
        }

        $req = $this->requestModel->find($requestId);
        if (!$req) {
            return $this->jsonError('Shift change record not found.', 404);
        }

        $permError = $this->authorizeModifyRequest($ctx, $req);
        if ($permError !== null) {
            return $permError;
        }

        if (!in_array($changeType, ['permanent', 'temporary'], true)) {
            $changeType = 'permanent';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom)) {
            return $this->jsonError('Invalid Effective From date.', 422);
        }
        if ($changeType === 'temporary') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveTo) || $effectiveTo < $effectiveFrom) {
                return $this->jsonError('Please select a valid Effective To date on or after Effective From.', 422);
            }
        } else {
            $effectiveTo = null;
        }

        $employeeId = (int) $req['user_id'];
        $db = \Config\Database::connect();
        $emp = $db->table('users u')
            ->select('u.id, u.branch_id')
            ->where('u.id', $employeeId)
            ->where('u.is_deleted', 0)
            ->get()
            ->getRowArray();
        if (!$emp) {
            return $this->jsonError('Employee associated with this record was not found.', 404);
        }

        $targetShift = $db->table('shifts')
            ->where('id', $requestedShiftId)
            ->where('deleted_at IS NULL')
            ->where('status', 'active')
            ->get()
            ->getRowArray();
        if (!$targetShift) {
            return $this->jsonError('Selected shift is inactive or does not exist.', 404);
        }

        $restrictedBranchId = ($ctx['role'] === 'branch_admin') ? $ctx['scoped_branch_id'] : null;
        $allowCrossBranch   = in_array($ctx['role'], ['admin', 'hr'], true);
        if (!$allowCrossBranch && (int) ($emp['branch_id'] ?? 0) !== (int) $targetShift['branch_id']) {
            return $this->jsonError('Selected shift must belong to the employee\'s branch.', 422);
        }
        if ($restrictedBranchId !== null && (int) $targetShift['branch_id'] !== $restrictedBranchId) {
            return $this->jsonError('You can only assign shifts belonging to your branch.', 403);
        }

        $isApproved = strtolower((string) ($req['status'] ?? '')) === 'approved';
        if ($isApproved) {
            $this->employeeShiftModel->revertShiftChangeAssignment(
                $employeeId,
                (int) $req['requested_shift_id'],
                (string) ($req['change_type'] ?? 'permanent'),
                (string) $req['effective_from'],
                !empty($req['effective_to']) ? (string) $req['effective_to'] : null
            );

            if ($changeType === 'temporary') {
                $applyRes = $this->employeeShiftModel->assignTemporaryShiftForEmployee(
                    $employeeId,
                    $requestedShiftId,
                    $effectiveFrom,
                    (string) $effectiveTo,
                    $ctx['user_id'],
                    $restrictedBranchId,
                    $allowCrossBranch
                );
            } else {
                $applyRes = $this->employeeShiftModel->assignShiftToEmployees(
                    [$employeeId],
                    $requestedShiftId,
                    $effectiveFrom,
                    $ctx['user_id'],
                    $restrictedBranchId,
                    $allowCrossBranch
                );
            }

            if (empty($applyRes['status'])) {
                return $this->jsonError($applyRes['message'] ?? 'Failed to update shift assignment.', (int) ($applyRes['code'] ?? 422));
            }
        }

        $updateData = [
            'requested_shift_id' => $requestedShiftId,
            'change_type'        => $changeType,
            'effective_from'     => $effectiveFrom,
            'effective_to'       => $effectiveTo,
            'reason'             => $reason !== '' ? $reason : ($req['reason'] ?? ''),
        ];
        if ($isApproved) {
            $updateData['action_by'] = $ctx['user_id'];
            $updateData['action_at'] = date('Y-m-d H:i:s');
        }

        $this->requestModel->update($requestId, $updateData);

        return $this->jsonSuccess('Shift change record updated successfully.');
    }

    /**
     * POST /shift-change/delete — Delete a shift change record (and revert employee_shifts if Approved).
     */
    public function deleteRecord()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->jsonError('Unauthorized access.', 401);
        }

        ShiftChangeRequestModel::ensureTableExists();
        $payload   = $this->extractPayload();
        $requestId = (int) ($payload['request_id'] ?? 0);

        if ($requestId <= 0) {
            return $this->jsonError('Invalid shift change record ID.', 422);
        }

        $req = $this->requestModel->find($requestId);
        if (!$req) {
            return $this->jsonError('Shift change record not found.', 404);
        }

        $permError = $this->authorizeModifyRequest($ctx, $req);
        if ($permError !== null) {
            return $permError;
        }

        if (strtolower((string) ($req['status'] ?? '')) === 'approved') {
            $this->employeeShiftModel->revertShiftChangeAssignment(
                (int) $req['user_id'],
                (int) $req['requested_shift_id'],
                (string) ($req['change_type'] ?? 'permanent'),
                (string) $req['effective_from'],
                !empty($req['effective_to']) ? (string) $req['effective_to'] : null
            );
        }

        $this->requestModel->delete($requestId);

        return $this->jsonSuccess('Shift change record deleted successfully.');
    }

    private function authorizeModifyRequest(array $ctx, array $req)
    {
        $role   = $ctx['role'] ?? 'employee';
        $userId = (int) ($ctx['user_id'] ?? 0);

        if (in_array($role, ['admin', 'hr'], true)) {
            return null;
        }
        if ($role === 'branch_admin') {
            if ((int) ($req['branch_id'] ?? 0) !== (int) ($ctx['scoped_branch_id'] ?? 0)) {
                return $this->jsonError('Access denied for shift change records outside your branch.', 403);
            }
            return null;
        }
        if ((int) ($req['user_id'] ?? 0) === $userId && strtolower((string) ($req['status'] ?? '')) === 'pending') {
            return null;
        }

        return $this->jsonError('You do not have permission to edit or delete this record.', 403);
    }

    /**
     * GET /shift-change/count
     */
    public function pendingCount()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->response->setJSON(['count' => 0]);
        }

        $count = $this->requestModel->getScopedPendingCount(
            $ctx['role'],
            $ctx['user_id'],
            $ctx['scoped_branch_id'],
            $ctx['scoped_dept_id']
        );

        return $this->response->setJSON(['count' => $count]);
    }

    /**
     * API: GET /api/shift-change-requests
     */
    public function apiList()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized access.');
        }

        $statusParam = trim((string) ($this->request->getGet('status') ?? 'all'));
        $onlyMine    = filter_var($this->request->getGet('only_mine'), FILTER_VALIDATE_BOOLEAN);

        $rows = $this->requestModel->getRequestsForScope([
            'role'          => $ctx['role'],
            'user_id'       => $ctx['user_id'],
            'branch_id'     => $ctx['scoped_branch_id'],
            'department_id' => $ctx['scoped_dept_id'],
            'status'        => $statusParam,
            'only_mine'     => $onlyMine,
        ]);

        $currentShift = $this->employeeShiftModel->getCurrentShiftForEmployee($ctx['user_id'], $this->istToday());
        $branchShifts = $this->getActiveShiftsForBranch($ctx['own_branch_id']);

        return $this->respond([
            'status'        => true,
            'current_shift' => $currentShift,
            'branch_shifts' => $branchShifts,
            'requests'      => $rows,
        ]);
    }

    /**
     * API: POST /api/shift-change-requests
     */
    public function apiCreate()
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized access.');
        }

        return $this->handleCreateRequest($ctx);
    }

    /**
     * API: POST /api/shift-change-requests/(:num)/action
     */
    public function apiAction($id = null)
    {
        $ctx = $this->resolveActorContext();
        if (!$ctx) {
            return $this->failUnauthorized('Unauthorized access.');
        }

        $payload = $this->extractPayload();
        $action  = strtolower(trim((string) ($payload['action'] ?? '')));
        $remark  = trim((string) ($payload['remark'] ?? ''));

        return $this->handleRequestAction($ctx, (int) $id, $action, $remark);
    }

    private function handleCreateRequest(array $ctx)
    {
        ShiftChangeRequestModel::ensureTableExists();
        $payload          = $this->extractPayload();
        $requestedShiftId = (int) ($payload['requested_shift_id'] ?? 0);
        $changeType       = strtolower(trim((string) ($payload['change_type'] ?? 'permanent')));
        $effectiveFrom    = trim((string) ($payload['effective_from'] ?? ''));
        $effectiveTo      = trim((string) ($payload['effective_to'] ?? ''));
        $reason           = trim((string) ($payload['reason'] ?? ''));

        if ($ctx['role'] === 'admin') {
            return $this->jsonError('Admin accounts should use Direct Shift Change instead of submitting an employee request.', 422);
        }
        if (empty($ctx['own_branch_id'])) {
            return $this->jsonError('No branch is assigned to your profile. Please contact HR.', 422);
        }
        if (!in_array($changeType, ['permanent', 'temporary'], true)) {
            $changeType = 'permanent';
        }
        if ($requestedShiftId <= 0) {
            return $this->jsonError('Please select a new shift.', 422);
        }

        $today = $this->istToday();
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom) || $effectiveFrom < $today) {
            return $this->jsonError('Effective From date must be today or a future date.', 422);
        }
        if ($changeType === 'temporary') {
            if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveTo) || $effectiveTo < $effectiveFrom) {
                return $this->jsonError('Please select a valid Effective To date on or after Effective From.', 422);
            }
        } else {
            $effectiveTo = null;
        }
        if (mb_strlen($reason) < 3) {
            return $this->jsonError('Please enter a brief reason for your shift change request.', 422);
        }
        if ($this->requestModel->hasPendingRequest($ctx['user_id'])) {
            return $this->jsonError('You already have a pending shift change request. Please wait for review or cancel it first.', 422);
        }

        $db = \Config\Database::connect();
        $targetShift = $db->table('shifts')
            ->where('id', $requestedShiftId)
            ->where('deleted_at IS NULL')
            ->where('status', 'active')
            ->get()
            ->getRowArray();

        if (!$targetShift) {
            return $this->jsonError('Selected shift is inactive or does not exist.', 404);
        }
        if ((int) $targetShift['branch_id'] !== (int) $ctx['own_branch_id']) {
            return $this->jsonError('You can only request active shifts within your assigned branch.', 422);
        }

        $currentShift   = $this->employeeShiftModel->getCurrentShiftForEmployee($ctx['user_id'], $today);
        $currentShiftId = !empty($currentShift['shift_id']) ? (int) $currentShift['shift_id'] : null;

        if ($changeType === 'permanent' && $currentShiftId === $requestedShiftId) {
            return $this->jsonError('Selected shift is already your current active shift.', 422);
        }

        $reqId = $this->requestModel->insert([
            'user_id'                => $ctx['user_id'],
            'branch_id'              => $ctx['own_branch_id'],
            'department_id'          => $ctx['own_dept_id'],
            'current_shift_id'       => $currentShiftId,
            'requested_shift_id'     => $requestedShiftId,
            'change_type'            => $changeType,
            'effective_from'         => $effectiveFrom,
            'effective_to'           => $effectiveTo,
            'reason'                 => $reason,
            'status'                 => 'Pending',
            'is_direct_admin_change' => 0,
        ], true);

        if (!$reqId) {
            return $this->jsonError('Could not save shift change request.', 500);
        }

        $this->hierarchyService->dispatchShiftChangeRequestNotification(
            (int) $reqId,
            $ctx['user_id'],
            (string) $targetShift['shift_name'],
            $changeType,
            $effectiveFrom,
            $effectiveTo
        );

        return $this->jsonSuccess('Shift change request submitted for review.');
    }

    private function handleRequestAction(array $ctx, int $requestId, string $action, string $remark)
    {
        ShiftChangeRequestModel::ensureTableExists();
        if ($requestId <= 0 || !in_array($action, ['approve', 'reject', 'cancel'], true)) {
            return $this->jsonError('Invalid request or action.', 422);
        }

        $req = $this->requestModel->find($requestId);
        if (!$req) {
            return $this->jsonError('Shift change request not found.', 404);
        }
        if (strtolower((string) $req['status']) !== 'pending') {
            return $this->jsonError('Only pending shift change requests can be modified.', 422);
        }

        $targetUserId = (int) $req['user_id'];
        if ($action === 'cancel') {
            if ($targetUserId !== $ctx['user_id'] && !in_array($ctx['role'], ['admin', 'hr'], true)) {
                return $this->jsonError('You can only cancel your own pending request.', 403);
            }
            $this->requestModel->update($requestId, [
                'status'        => 'Cancelled',
                'action_by'     => $ctx['user_id'],
                'action_remark' => $remark !== '' ? $remark : 'Cancelled by requester',
                'action_at'     => date('Y-m-d H:i:s'),
            ]);
            return $this->jsonSuccess('Shift change request cancelled.');
        }

        // Approve / Reject permission & scope guards
        if (!$ctx['is_approver']) {
            return $this->jsonError('You are not authorized to approve or reject requests.', 403);
        }
        if ($targetUserId === $ctx['user_id'] && !in_array($ctx['role'], ['admin', 'hr'], true)) {
            return $this->jsonError('You cannot approve or reject your own shift change request.', 403);
        }
        if ($ctx['role'] === 'branch_admin' && (int) ($req['branch_id'] ?? 0) !== (int) $ctx['scoped_branch_id']) {
            return $this->jsonError('Access denied for requests outside your branch.', 403);
        }
        if ($ctx['role'] === 'department_manager') {
            $sameDept = (int) ($req['department_id'] ?? 0) === (int) $ctx['scoped_dept_id'];
            $sameBranch = empty($ctx['scoped_branch_id']) || (int) ($req['branch_id'] ?? 0) === (int) $ctx['scoped_branch_id'];
            if (!$sameDept || !$sameBranch) {
                return $this->jsonError('Access denied for requests outside your department.', 403);
            }
        }

        $db    = \Config\Database::connect();
        $shift = $db->table('shifts')->select('id, shift_name')->where('id', (int) $req['requested_shift_id'])->get()->getRowArray();
        $shiftName = (string) ($shift['shift_name'] ?? 'Requested Shift');
        $now = date('Y-m-d H:i:s');

        if ($action === 'approve') {
            $restrictedBranchId = ($ctx['role'] === 'branch_admin') ? $ctx['scoped_branch_id'] : null;
            $allowCrossBranch   = in_array($ctx['role'], ['admin', 'hr'], true);
            if ($req['change_type'] === 'temporary' && !empty($req['effective_to'])) {
                $applyRes = $this->employeeShiftModel->assignTemporaryShiftForEmployee(
                    $targetUserId,
                    (int) $req['requested_shift_id'],
                    (string) $req['effective_from'],
                    (string) $req['effective_to'],
                    $ctx['user_id'],
                    $restrictedBranchId,
                    $allowCrossBranch
                );
            } else {
                $applyRes = $this->employeeShiftModel->assignShiftToEmployees(
                    [$targetUserId],
                    (int) $req['requested_shift_id'],
                    (string) $req['effective_from'],
                    $ctx['user_id'],
                    $restrictedBranchId,
                    $allowCrossBranch
                );
            }

            if (empty($applyRes['status'])) {
                return $this->jsonError($applyRes['message'] ?? 'Failed to update employee shift assignment.', (int) ($applyRes['code'] ?? 422));
            }

            $this->requestModel->update($requestId, [
                'status'        => 'Approved',
                'action_by'     => $ctx['user_id'],
                'action_remark' => $remark !== '' ? $remark : 'Approved',
                'action_at'     => $now,
            ]);

            $this->hierarchyService->dispatchShiftChangeDecisionNotification(
                $ctx['user_id'],
                $targetUserId,
                'approved',
                $shiftName,
                (string) $req['effective_from'],
                $req['effective_to'] ?: null,
                $remark
            );

            return $this->jsonSuccess('Shift change request approved and employee shift updated.');
        }

        // Reject
        $this->requestModel->update($requestId, [
            'status'        => 'Rejected',
            'action_by'     => $ctx['user_id'],
            'action_remark' => $remark !== '' ? $remark : 'Rejected',
            'action_at'     => $now,
        ]);

        $this->hierarchyService->dispatchShiftChangeDecisionNotification(
            $ctx['user_id'],
            $targetUserId,
            'rejected',
            $shiftName,
            (string) $req['effective_from'],
            $req['effective_to'] ?: null,
            $remark
        );

        return $this->jsonSuccess('Shift change request rejected.');
    }

    private function extractPayload(): array
    {
        $post = $this->request->getPost();
        if (is_array($post) && !empty($post)) {
            return $post;
        }

        $contentType = strtolower((string) $this->request->getHeaderLine('Content-Type'));
        $rawBody     = trim((string) $this->request->getBody());
        if ($rawBody !== '' && (str_contains($contentType, 'application/json') || str_starts_with($rawBody, '{') || str_starts_with($rawBody, '['))) {
            try {
                $json = $this->request->getJSON(true);
                if (is_array($json)) {
                    return $json;
                }
            } catch (\Throwable $e) {
                return [];
            }
        }

        return [];
    }

    private function jsonSuccess(string $message, array $extra = [])
    {
        return $this->response->setJSON(array_merge([
            'status'    => 'success',
            'message'   => $message,
            'csrf_hash' => csrf_hash(),
        ], $extra));
    }

    private function jsonError(string $message, int $code = 400)
    {
        return $this->response->setJSON([
            'status'    => 'error',
            'message'   => $message,
            'csrf_hash' => csrf_hash(),
        ])->setStatusCode($code);
    }
}
