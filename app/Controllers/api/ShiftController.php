<?php

namespace App\Controllers\Api;

use App\Models\BranchModel;
use App\Models\DepartmentModel;
use App\Models\EmployeeShiftModel;
use App\Models\ShiftModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ShiftController extends ResourceController
{
    private AuthService $authService;
    private ShiftModel $shiftModel;
    private EmployeeShiftModel $employeeShiftModel;

    public function __construct()
    {
        $this->authService        = new AuthService(service('request'));
        $this->shiftModel         = new ShiftModel();
        $this->employeeShiftModel = new EmployeeShiftModel();
    }

    private function getAuthorizedContext(): array
    {
        $user = $this->authService->check();
        if (!$user) {
            return ['user' => null, 'role' => '', 'branch_id' => null];
        }
        $role = strtolower((string) ($user->role ?? 'employee'));
        $branchId = $this->authService->getBranchId();

        return [
            'user'      => $user,
            'role'      => $role,
            'branch_id' => $branchId ? (int) $branchId : null,
        ];
    }

    private function canManageDefinitions(string $role): bool
    {
        return in_array($role, ['admin', 'hr'], true);
    }

    private function canViewOrAssign(string $role): bool
    {
        return in_array($role, ['admin', 'hr', 'branch_admin'], true);
    }

    private function loadActiveBranches(?int $scopedBranchId = null): array
    {
        $branchModel = new BranchModel();
        $builder = $branchModel->where('status', 'active')->where('deleted_at IS NULL');
        if ($scopedBranchId !== null && $scopedBranchId > 0) {
            $builder->where('id', $scopedBranchId);
        }
        return $builder->orderBy('name', 'ASC')->findAll();
    }

    /**
     * Web Page: GET /shifts
     */
    public function index()
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return redirect()->to('/login');
        }
        if (!$this->canViewOrAssign($ctx['role'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        ShiftModel::ensureTablesExist();

        $isBranchAdmin  = ($ctx['role'] === 'branch_admin');
        $scopedBranchId = $isBranchAdmin ? (int) ($ctx['branch_id'] ?? 0) : null;
        if ($isBranchAdmin && $scopedBranchId <= 0) {
            return redirect()->to('/dashboard')->with('error', 'No branch is assigned to this account.');
        }

        $branches         = $this->loadActiveBranches($scopedBranchId);
        $selectedBranchId = $ctx['branch_id'] ?? 0;

        return view('shifts/index', [
            'branches'         => $branches,
            'selectedBranchId' => $selectedBranchId,
            'canManageShifts'  => $this->canManageDefinitions($ctx['role']),
            'isBranchAdmin'    => $isBranchAdmin,
            'role'             => $ctx['role'],
        ]);
    }

    /**
     * Web Page: GET /shifts/create
     */
    public function create()
    {
        return $this->renderShiftForm(null);
    }

    /**
     * Web Page: GET /shifts/edit/(:num)
     */
    public function edit($id = null)
    {
        return $this->renderShiftForm((int) $id);
    }

    private function renderShiftForm(?int $shiftId = null)
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return redirect()->to('/login');
        }
        if (!$this->canManageDefinitions($ctx['role'])) {
            return redirect()->to('/shifts')->with('error', 'Only Admin or HR can create or edit shifts.');
        }

        ShiftModel::ensureTablesExist();
        $branches = $this->loadActiveBranches(null);
        $shift = null;
        if ($shiftId !== null && $shiftId > 0) {
            $raw = $this->shiftModel->find($shiftId);
            if (!$raw) {
                return redirect()->to('/shifts')->with('error', 'Shift not found.');
            }
            $shift = ShiftModel::hydrateShiftRow($raw);
        }

        return view('shifts/form', [
            'branches'         => $branches,
            'shift'            => $shift,
            'selectedBranchId' => $shift ? (int) $shift['branch_id'] : (int) ($ctx['branch_id'] ?? 0),
        ]);
    }

    /**
     * Web Page: GET /shifts/assign
     */
    public function assignPage()
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return redirect()->to('/login');
        }
        if (!$this->canViewOrAssign($ctx['role'])) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        ShiftModel::ensureTablesExist();

        $isBranchAdmin  = ($ctx['role'] === 'branch_admin');
        $scopedBranchId = $isBranchAdmin ? (int) ($ctx['branch_id'] ?? 0) : null;
        if ($isBranchAdmin && $scopedBranchId <= 0) {
            return redirect()->to('/dashboard')->with('error', 'No branch is assigned to this account.');
        }

        $branches = $this->loadActiveBranches($scopedBranchId);
        $deptModel = new DepartmentModel();
        $deptBuilder = $deptModel->orderBy('department_name', 'ASC');
        if ($scopedBranchId !== null && $scopedBranchId > 0) {
            $deptBuilder->where('branch_id', $scopedBranchId);
        }
        $departments = $deptBuilder->findAll();

        $requestedBranchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $requestedShiftId  = (int) ($this->request->getGet('shift_id') ?? 0);
        if ($requestedShiftId > 0 && $requestedBranchId <= 0) {
            $reqShift = $this->shiftModel->find($requestedShiftId);
            if ($reqShift) {
                $requestedBranchId = (int) $reqShift['branch_id'];
            }
        }

        $defaultBranchId = $isBranchAdmin
            ? $scopedBranchId
            : ($requestedBranchId > 0 ? $requestedBranchId : ((int) ($ctx['branch_id'] ?? 0) ?: (int) ($branches[0]['id'] ?? 0)));

        return view('shifts/assign', [
            'branches'         => $branches,
            'departments'      => $departments,
            'defaultBranchId'  => $defaultBranchId,
            'defaultShiftId'   => $requestedShiftId,
            'isBranchAdmin'    => $isBranchAdmin,
            'canManageShifts'  => $this->canManageDefinitions($ctx['role']),
        ]);
    }

    /**
     * API: GET /api/shifts?branch_id=&status=
     */
    public function list()
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!in_array($ctx['role'], ['admin', 'hr', 'branch_admin', 'department_manager', 'employee'], true)) {
            return $this->failForbidden('Access denied.');
        }

        $branchIdParam = $this->request->getGet('branch_id');
        $statusParam   = trim((string) ($this->request->getGet('status') ?? ''));

        if ($ctx['role'] === 'branch_admin' || $ctx['role'] === 'department_manager' || $ctx['role'] === 'employee') {
            $userBranch = (int) ($ctx['user']->branch_id ?? 0);
            if ($userBranch <= 0) {
                $row = \Config\Database::connect()->table('users')->select('branch_id')->where('id', (int) $ctx['user']->sub)->get()->getRowArray();
                $userBranch = (int) ($row['branch_id'] ?? 0);
            }
            $branchId = $userBranch > 0 ? $userBranch : null;
            if ($ctx['role'] === 'branch_admin' && !$branchId) {
                return $this->failForbidden('No branch assigned to your account.');
            }
        } else {
            if ($branchIdParam !== null && $branchIdParam !== '') {
                $branchId = (int) $branchIdParam > 0 ? (int) $branchIdParam : null;
            } else {
                $branchId = $ctx['branch_id'];
            }
        }

        $shifts = $this->shiftModel->getShiftsWithDetails($branchId, $statusParam !== '' ? $statusParam : null);

        return $this->respond([
            'status' => true,
            'shifts' => $shifts,
            'data'   => $shifts,
        ]);
    }

    /**
     * API: GET /api/shifts/(:num)
     */
    public function show($id = null)
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canViewOrAssign($ctx['role'])) {
            return $this->failForbidden('Access denied.');
        }

        $shift = $this->shiftModel->getShiftDetails((int) $id);
        if (!$shift) {
            return $this->failNotFound('Shift not found.');
        }

        if ($ctx['role'] === 'branch_admin' && (int) $shift['branch_id'] !== (int) $ctx['branch_id']) {
            return $this->failForbidden('You can only view shifts in your branch.');
        }

        return $this->respond([
            'status' => true,
            'shift'  => $shift,
        ]);
    }

    /**
     * API: POST /api/shifts
     */
    public function store()
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canManageDefinitions($ctx['role'])) {
            return $this->failForbidden('Only Admin or HR can create shifts.');
        }

        $payload = $this->extractRequestPayload();
        $validated = $this->validateShiftPayload($payload, null);
        if (!$validated['valid']) {
            return $this->respond([
                'status'  => false,
                'message' => 'Please fix the validation errors.',
                'errors'  => $validated['errors'],
            ], 422);
        }

        $data = $validated['data'];
        $data['created_by'] = (int) $ctx['user']->sub;

        $insertId = $this->shiftModel->insert($data, true);
        if (!$insertId) {
            return $this->failServerError('Failed to create shift.');
        }

        return $this->respondCreated([
            'status'  => true,
            'message' => 'Shift created successfully.',
            'shift'   => $this->shiftModel->getShiftDetails((int) $insertId),
        ]);
    }

    /**
     * API: POST /api/shifts/update/(:num) or PUT /api/shifts/(:num)
     */
    public function update($id = null)
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canManageDefinitions($ctx['role'])) {
            return $this->failForbidden('Only Admin or HR can edit shifts.');
        }

        $shiftId = (int) $id;
        $existing = $this->shiftModel->find($shiftId);
        if (!$existing) {
            return $this->failNotFound('Shift not found.');
        }

        $payload = $this->extractRequestPayload();
        $validated = $this->validateShiftPayload($payload, $shiftId);
        if (!$validated['valid']) {
            return $this->respond([
                'status'  => false,
                'message' => 'Please fix the validation errors.',
                'errors'  => $validated['errors'],
            ], 422);
        }

        if (!$this->shiftModel->update($shiftId, $validated['data'])) {
            return $this->failServerError('Failed to update shift.');
        }

        return $this->respond([
            'status'  => true,
            'message' => 'Shift updated successfully.',
            'shift'   => $this->shiftModel->getShiftDetails($shiftId),
        ]);
    }

    /**
     * API: POST /api/shifts/(:num)/toggle-status
     */
    public function toggleStatus($id = null)
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canManageDefinitions($ctx['role'])) {
            return $this->failForbidden('Only Admin or HR can change shift status.');
        }

        $shiftId = (int) $id;
        $existing = $this->shiftModel->find($shiftId);
        if (!$existing) {
            return $this->failNotFound('Shift not found.');
        }

        $newStatus = strtolower((string) ($existing['status'] ?? 'active')) === 'active' ? 'inactive' : 'active';
        $this->shiftModel->update($shiftId, ['status' => $newStatus]);

        return $this->respond([
            'status'     => true,
            'message'    => 'Shift ' . ($newStatus === 'active' ? 'activated' : 'deactivated') . ' successfully.',
            'new_status' => $newStatus,
        ]);
    }

    /**
     * API: DELETE /api/shifts/(:num)
     */
    public function delete($id = null)
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canManageDefinitions($ctx['role'])) {
            return $this->failForbidden('Only Admin or HR can delete shifts.');
        }

        $shiftId = (int) $id;
        $existing = $this->shiftModel->find($shiftId);
        if (!$existing) {
            return $this->failNotFound('Shift not found.');
        }

        $assignedCount = $this->shiftModel->countActiveAssignedEmployees($shiftId);
        if ($assignedCount > 0) {
            return $this->respond([
                'status'  => false,
                'message' => "Cannot delete this shift because {$assignedCount} employee(s) are currently assigned to it. Please reassign them to another shift first.",
            ], 409);
        }

        $this->shiftModel->delete($shiftId);

        return $this->respond([
            'status'  => true,
            'message' => 'Shift deleted successfully.',
        ]);
    }

    /**
     * API: GET /api/shifts/export?branch_id=&status=&format=xlsx|csv
     */
    public function export()
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canViewOrAssign($ctx['role'])) {
            return $this->failForbidden('Access denied.');
        }

        $branchParam = $this->request->getGet('branch_id');
        $statusParam = trim((string) ($this->request->getGet('status') ?? ''));
        $format      = strtolower(trim((string) ($this->request->getGet('format') ?? 'xlsx')));

        if ($ctx['role'] === 'branch_admin') {
            $branchId = $ctx['branch_id'];
        } elseif ($branchParam !== null && $branchParam !== '') {
            $branchId = (int) $branchParam > 0 ? (int) $branchParam : null;
        } else {
            $branchId = $ctx['branch_id'];
        }

        $shifts = $this->shiftModel->getShiftsWithDetails($branchId, $statusParam !== '' ? $statusParam : null);

        $headers = [
            'S.No',
            'Shift Name',
            'Branch',
            'Shift Time',
            'Night Shift',
            'Lunch Time',
            'Total Hours',
            'Lunch Duration',
            'Net Hours',
            'Grace Minutes',
            'Working Days',
            'Assigned Employees',
            'Status',
        ];

        $rows = [];
        foreach ($shifts as $idx => $s) {
            $rows[] = [
                $idx + 1,
                $s['shift_name'],
                $s['branch_name'] ?: '-',
                $s['shift_time_formatted'],
                !empty($s['is_night_shift']) ? 'Yes' : 'No',
                $s['lunch_time_formatted'],
                $s['total_hours_label'],
                $s['lunch_duration_label'],
                $s['net_hours_label'],
                (int) $s['grace_minutes'] . ' min',
                $s['working_days_label'],
                (int) $s['assigned_count'],
                ucfirst((string) $s['status']),
            ];
        }

        $filenameBase = 'shifts_export_' . date('Y-m-d');
        if ($format === 'csv') {
            $fp = fopen('php://temp', 'r+');
            fputcsv($fp, $headers);
            foreach ($rows as $r) {
                fputcsv($fp, $r);
            }
            rewind($fp);
            $csvContent = stream_get_contents($fp);
            fclose($fp);

            return $this->response
                ->setContentType('text/csv')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $filenameBase . '.csv"')
                ->setBody($csvContent);
        }

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Shifts');
        $sheet->fromArray($headers, null, 'A1');
        if (!empty($rows)) {
            $sheet->fromArray($rows, null, 'A2');
        }
        foreach (range('A', 'M') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        ob_start();
        $writer->save('php://output');
        $xlsxData = ob_get_clean();

        return $this->response
            ->setContentType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filenameBase . '.xlsx"')
            ->setBody($xlsxData);
    }

    /**
     * API: GET /api/shifts/assign-employees?branch_id=&department_id=
     */
    public function assignEmployeesList()
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canViewOrAssign($ctx['role'])) {
            return $this->failForbidden('Access denied.');
        }

        ShiftModel::ensureTablesExist();

        $branchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $deptId   = (int) ($this->request->getGet('department_id') ?? 0);

        if ($ctx['role'] === 'branch_admin') {
            $branchId = (int) ($ctx['branch_id'] ?? 0);
            if ($branchId <= 0) {
                return $this->failForbidden('No branch assigned to your account.');
            }
        }

        if ($branchId <= 0) {
            return $this->respond([
                'status'    => true,
                'employees' => [],
            ]);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('users u')
            ->select("u.id, ui.employee_id AS emp_code, COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username) AS full_name,
                u.branch_id, COALESCE(NULLIF(u.department_id, 0), ui.department_id) AS dept_id,
                COALESCE(d.department_name, '-') AS department_name,
                COALESCE(des.designation_name, '-') AS designation_name,
                es.shift_id AS current_shift_id, es.effective_from AS current_shift_from,
                s.shift_name AS current_shift_name, s.start_time AS current_start_time, s.end_time AS current_end_time", false)
            ->join('user_info ui', 'ui.user_id = u.id', 'inner')
            ->join('department d', 'd.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)', 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->join('employee_shifts es', 'es.employee_id = u.id AND es.effective_to IS NULL', 'left')
            ->join('shifts s', 's.id = es.shift_id AND s.deleted_at IS NULL', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where('u.branch_id', $branchId)
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->where('(ui.last_working_day IS NULL OR ui.last_working_day >= CURDATE())');

        if ($deptId > 0) {
            $builder->where('COALESCE(NULLIF(u.department_id, 0), ui.department_id)', $deptId);
        }

        $rows = $builder->orderBy('full_name', 'ASC')->get()->getResultArray();

        foreach ($rows as &$r) {
            $r['id']       = (int) $r['id'];
            $r['emp_code'] = !empty($r['emp_code']) ? $r['emp_code'] : ('K-' . sprintf('%04d', $r['id']));
            $r['current_shift_time'] = (!empty($r['current_start_time']) && !empty($r['current_end_time']))
                ? (ShiftModel::formatTime12($r['current_start_time']) . ' - ' . ShiftModel::formatTime12($r['current_end_time']))
                : '';
        }
        unset($r);

        return $this->respond([
            'status'    => true,
            'employees' => $rows,
        ]);
    }

    /**
     * API: POST /api/shifts/assign
     */
    public function assign()
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }
        if (!$this->canViewOrAssign($ctx['role'])) {
            return $this->failForbidden('Access denied.');
        }

        $payload = $this->extractRequestPayload();
        $employeeIds = $payload['employee_ids'] ?? [];
        if (is_string($employeeIds)) {
            $decoded = json_decode($employeeIds, true);
            $employeeIds = is_array($decoded) ? $decoded : explode(',', $employeeIds);
        }
        $shiftId       = (int) ($payload['shift_id'] ?? 0);
        $effectiveFrom = trim((string) ($payload['effective_from'] ?? date('Y-m-d')));

        $errors = [];
        if ($shiftId <= 0) {
            $errors['shift_id'] = 'Please select a shift.';
        }
        if (empty($employeeIds) || !is_array($employeeIds)) {
            $errors['employee_ids'] = 'Please select at least one employee.';
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effectiveFrom)) {
            $errors['effective_from'] = 'Please select a valid effective from date.';
        }
        if (!empty($errors)) {
            return $this->respond([
                'status'  => false,
                'message' => reset($errors),
                'errors'  => $errors,
            ], 422);
        }

        $restrictedBranchId = ($ctx['role'] === 'branch_admin') ? (int) ($ctx['branch_id'] ?? 0) : null;
        if ($ctx['role'] === 'branch_admin' && $restrictedBranchId <= 0) {
            return $this->failForbidden('No branch is assigned to your account.');
        }

        $result = $this->employeeShiftModel->assignShiftToEmployees(
            $employeeIds,
            $shiftId,
            $effectiveFrom,
            (int) $ctx['user']->sub,
            $restrictedBranchId
        );

        if (!$result['status']) {
            return $this->respond([
                'status'  => false,
                'message' => $result['message'],
            ], (int) ($result['code'] ?? 422));
        }

        return $this->respond([
            'status'         => true,
            'message'        => $result['message'],
            'assigned_count' => $result['assigned_count'],
        ]);
    }

    /**
     * API: GET /api/employee/(:num)/current-shift
     */
    public function employeeCurrentShift($id = null)
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }

        $targetEmpId = (int) $id;
        if ($targetEmpId <= 0) {
            return $this->failValidationErrors('Invalid employee ID.');
        }

        if ($ctx['role'] === 'employee' && (int) $ctx['user']->sub !== $targetEmpId) {
            return $this->failForbidden('Access denied.');
        }

        $db = \Config\Database::connect();
        $targetUser = $db->table('users')->select('id, branch_id, department_id')->where('id', $targetEmpId)->where('is_deleted', 0)->get()->getRowArray();
        if (!$targetUser) {
            return $this->failNotFound('Employee not found.');
        }

        if ($ctx['role'] === 'branch_admin' && (int) ($targetUser['branch_id'] ?? 0) !== (int) $ctx['branch_id']) {
            return $this->failForbidden('Access denied for employee outside your branch.');
        }

        $shift = $this->employeeShiftModel->getCurrentShiftForEmployee($targetEmpId);

        return $this->respond([
            'status'      => true,
            'employee_id' => $targetEmpId,
            'has_shift'   => !empty($shift),
            'shift'       => $shift,
        ]);
    }

    /**
     * API: GET /api/employee/(:num)/shift-history
     */
    public function employeeShiftHistory($id = null)
    {
        $ctx = $this->getAuthorizedContext();
        if (!$ctx['user']) {
            return $this->failUnauthorized('Unauthorized access.');
        }

        $targetEmpId = (int) $id;
        if ($targetEmpId <= 0) {
            return $this->failValidationErrors('Invalid employee ID.');
        }

        if ($ctx['role'] === 'employee' && (int) $ctx['user']->sub !== $targetEmpId) {
            return $this->failForbidden('Access denied.');
        }

        $db = \Config\Database::connect();
        $targetUser = $db->table('users')->select('id, branch_id')->where('id', $targetEmpId)->where('is_deleted', 0)->get()->getRowArray();
        if (!$targetUser) {
            return $this->failNotFound('Employee not found.');
        }
        if ($ctx['role'] === 'branch_admin' && (int) ($targetUser['branch_id'] ?? 0) !== (int) $ctx['branch_id']) {
            return $this->failForbidden('Access denied for employee outside your branch.');
        }

        $current = $this->employeeShiftModel->getCurrentShiftForEmployee($targetEmpId);
        $history = $this->employeeShiftModel->getShiftHistoryForEmployee($targetEmpId);

        return $this->respond([
            'status'        => true,
            'employee_id'   => $targetEmpId,
            'current_shift' => $current,
            'history'       => $history,
        ]);
    }

    private function extractRequestPayload(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json) && !empty($json)) {
            return $json;
        }
        return $this->request->getPost() ?: [];
    }

    private function validateShiftPayload(array $payload, ?int $excludeShiftId = null): array
    {
        $errors = [];

        $branchId       = (int) ($payload['branch_id'] ?? 0);
        $shiftName      = trim((string) ($payload['shift_name'] ?? ''));
        $startTimeRaw   = trim((string) ($payload['start_time'] ?? ''));
        $endTimeRaw     = trim((string) ($payload['end_time'] ?? ''));
        $lunchStartRaw  = trim((string) ($payload['lunch_start_time'] ?? ''));
        $lunchEndRaw    = trim((string) ($payload['lunch_end_time'] ?? ''));
        $graceRaw       = $payload['grace_minutes'] ?? 0;
        $status         = strtolower(trim((string) ($payload['status'] ?? 'active')));
        $workingDaysRaw = $payload['working_days'] ?? [];

        if ($branchId <= 0) {
            $errors['branch_id'] = 'Please select a branch.';
        } else {
            $branchExists = (new BranchModel())->where('id', $branchId)->where('deleted_at IS NULL')->first();
            if (!$branchExists) {
                $errors['branch_id'] = 'Selected branch does not exist.';
            }
        }

        if ($shiftName === '') {
            $errors['shift_name'] = 'Shift name is required.';
        } elseif (mb_strlen($shiftName) > 150) {
            $errors['shift_name'] = 'Shift name must not exceed 150 characters.';
        } elseif ($branchId > 0 && $this->shiftModel->findDuplicateName($branchId, $shiftName, $excludeShiftId)) {
            $errors['shift_name'] = 'A shift with this name already exists in the selected branch.';
        }

        if ($startTimeRaw === '') {
            $errors['start_time'] = 'Shift start time is required.';
        }
        if ($endTimeRaw === '') {
            $errors['end_time'] = 'Shift end time is required.';
        }

        $metrics = ShiftModel::calculateShiftMetrics(
            $startTimeRaw !== '' ? $startTimeRaw : null,
            $endTimeRaw !== '' ? $endTimeRaw : null,
            $lunchStartRaw !== '' ? $lunchStartRaw : null,
            $lunchEndRaw !== '' ? $lunchEndRaw : null
        );
        if (!$metrics['valid']) {
            foreach ($metrics['errors'] as $field => $msg) {
                if (!isset($errors[$field])) {
                    $errors[$field] = $msg;
                }
            }
        }

        if (!is_numeric($graceRaw) || (int) $graceRaw < 0 || (int) $graceRaw > 240) {
            $errors['grace_minutes'] = 'Grace minutes must be a whole number between 0 and 240.';
        }

        $workingDays = ShiftModel::decodeWorkingDays($workingDaysRaw);
        if (empty($workingDays)) {
            $errors['working_days'] = 'Please select at least one working day.';
        }

        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        if (!empty($errors)) {
            return ['valid' => false, 'errors' => $errors];
        }

        return [
            'valid' => true,
            'data'  => [
                'branch_id'        => $branchId,
                'shift_name'       => $shiftName,
                'start_time'       => ShiftModel::normalizeTime($startTimeRaw),
                'end_time'         => ShiftModel::normalizeTime($endTimeRaw),
                'lunch_start_time' => $lunchStartRaw !== '' ? ShiftModel::normalizeTime($lunchStartRaw) : null,
                'lunch_end_time'   => $lunchEndRaw !== '' ? ShiftModel::normalizeTime($lunchEndRaw) : null,
                'grace_minutes'    => (int) $graceRaw,
                'working_days'     => json_encode($workingDays),
                'is_night_shift'   => $metrics['is_night_shift'] ? 1 : 0,
                'status'           => $status,
            ],
        ];
    }
}
