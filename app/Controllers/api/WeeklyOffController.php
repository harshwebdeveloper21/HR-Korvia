<?php

namespace App\Controllers\api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\API\ResponseTrait;
use App\Services\AuthService;

class WeeklyOffController extends ResourceController
{
    use ResponseTrait;

    protected $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
    }

    private function ensureTable(): void
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('weekly_off_configs')) {
            $db->query("
                CREATE TABLE IF NOT EXISTS weekly_off_configs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    branch_id INT NOT NULL,
                    department_id INT NOT NULL,
                    user_id INT NOT NULL,
                    weekly_off_day VARCHAR(20) NOT NULL,
                    effective_from DATE NOT NULL,
                    effective_to DATE NULL,
                    status ENUM('Active', 'Inactive') NOT NULL DEFAULT 'Active',
                    created_by INT NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL,
                    INDEX idx_wo_user_dates (user_id, status, effective_from, effective_to),
                    INDEX idx_wo_branch_dept (branch_id, department_id)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }
    }

    /**
     * Resolve effective weekly off day for a user on a given date (YYYY-MM-DD).
     */
    public static function resolveForDate(int $userId, string $date, ?string $fallbackWeeklyOff = null): string
    {
        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('weekly_off_configs')) {
                $row = $db->table('weekly_off_configs')
                    ->select('weekly_off_day')
                    ->where('user_id', $userId)
                    ->where('status', 'Active')
                    ->where('effective_from <=', $date)
                    ->groupStart()
                        ->where('effective_to IS NULL')
                        ->orWhere('effective_to >=', $date)
                    ->groupEnd()
                    ->orderBy('effective_from', 'DESC')
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();

                if ($row && !empty($row['weekly_off_day'])) {
                    return strtolower(trim((string)$row['weekly_off_day']));
                }

                $hasAnyConfig = $db->table('weekly_off_configs')->where('user_id', $userId)->countAllResults() > 0;
                if ($hasAnyConfig) {
                    return 'none';
                }
            }
        } catch (\Throwable $e) {
        }

        return !empty($fallbackWeeklyOff) ? strtolower(trim($fallbackWeeklyOff)) : 'none';
    }

    private function syncUserInfoWeeklyOff(int $userId): void
    {
        $db = \Config\Database::connect();
        $today = date('Y-m-d');
        $row = $db->table('weekly_off_configs')
            ->select('weekly_off_day')
            ->where('user_id', $userId)
            ->where('status', 'Active')
            ->where('effective_from <=', $today)
            ->groupStart()
                ->where('effective_to IS NULL')
                ->orWhere('effective_to >=', $today)
            ->groupEnd()
            ->orderBy('effective_from', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        $val = ($row && !empty($row['weekly_off_day'])) ? strtolower(trim((string)$row['weekly_off_day'])) : null;
        $db->table('user_info')->where('user_id', $userId)->update(['weekly_off' => $val]);
    }

    public function index()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return redirect()->to('/login');
        }
        $this->ensureTable();

        $db = \Config\Database::connect();
        $userBranchId = $user->role === 'branch_admin' ? (int)$this->authService->getBranchId() : 0;

        $branchQuery = $db->table('branches')->select('id, name AS branch_name')->where('deleted_at IS NULL');
        if ($userBranchId > 0) {
            $branchQuery->where('id', $userBranchId);
        }
        $branches = $branchQuery->orderBy('name', 'ASC')->get()->getResultArray();

        return view('leave/weekly_off', [
            'role'         => $user->role,
            'userBranchId' => $userBranchId,
            'branches'     => $branches,
        ]);
    }

    public function getDepartments()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $branchId = (int)($this->request->getGet('branch_id') ?? 0);
        if ($user->role === 'branch_admin') {
            $branchId = (int)$this->authService->getBranchId();
        }

        $db = \Config\Database::connect();
        $builder = $db->table('department')->select('id, department_name, branch_id');
        if ($branchId > 0) {
            $builder->where('branch_id', $branchId);
        }
        $departments = $builder->orderBy('department_name', 'ASC')->get()->getResultArray();

        return $this->respond(['status' => 'success', 'data' => $departments]);
    }

    public function getEmployees()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $branchId = (int)($this->request->getGet('branch_id') ?? 0);
        $deptId   = (int)($this->request->getGet('department_id') ?? 0);
        if ($user->role === 'branch_admin') {
            $branchId = (int)$this->authService->getBranchId();
        }

        $db = \Config\Database::connect();
        $query = $db->table('users u')
            ->select('u.id, u.username, u.branch_id, b.name as branch_name,
                      ui.firstname, ui.lastname, ui.profile_image, ui.employee_id,
                      COALESCE(ui.department_id, u.department_id) as department_id,
                      COALESCE(ui.weekly_off, "none") as weekly_off')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->whereIn('u.role', ['employee', 'department_manager', 'branch_admin', 'hr'])
            ->where('u.is_deleted', 0);

        if ($branchId > 0) {
            $query->where('u.branch_id', $branchId);
        }
        if ($deptId > 0) {
            $query->where('COALESCE(ui.department_id, u.department_id) =', $deptId);
        }

        $employees = $query->orderBy('ui.firstname', 'ASC')->get()->getResultArray();
        $today = date('Y-m-d');
        foreach ($employees as &$emp) {
            $rawWo = ($emp['weekly_off'] ?? 'none') !== 'none' ? $emp['weekly_off'] : null;
            $resolved = null;
            if ($db->tableExists('weekly_off_configs')) {
                $cfg = $db->table('weekly_off_configs')
                    ->select('weekly_off_day')
                    ->where('user_id', (int)$emp['id'])
                    ->where('status', 'Active')
                    ->where('effective_from <=', $today)
                    ->groupStart()->where('effective_to IS NULL')->orWhere('effective_to >=', $today)->groupEnd()
                    ->orderBy('effective_from', 'DESC')->orderBy('id', 'DESC')
                    ->get()->getRowArray();
                if ($cfg && !empty($cfg['weekly_off_day'])) {
                    $resolved = ucfirst(strtolower($cfg['weekly_off_day']));
                }
            }
            if ($resolved === null && !empty($rawWo)) {
                $resolved = ucfirst(strtolower($rawWo));
            }
            $emp['current_weekly_off'] = $resolved ?: 'Not Assigned';
        }
        unset($emp);

        return $this->respond(['status' => 'success', 'data' => $employees]);
    }

    public function listConfigs()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        $this->ensureTable();

        $branchId = (int)($this->request->getGet('branch_id') ?? 0);
        $deptId   = (int)($this->request->getGet('department_id') ?? 0);
        $empId    = (int)($this->request->getGet('user_id') ?? 0);
        $day      = strtolower(trim((string)($this->request->getGet('weekly_off_day') ?? '')));

        if ($user->role === 'branch_admin') {
            $branchId = (int)$this->authService->getBranchId();
        }

        $db = \Config\Database::connect();
        $builder = $db->table('weekly_off_configs w')
            ->select('w.*, b.name AS branch_name, d.department_name, u.username, ui.firstname, ui.lastname, ui.employee_id AS emp_code')
            ->join('branches b', 'b.id = w.branch_id', 'left')
            ->join('department d', 'd.id = w.department_id', 'left')
            ->join('users u', 'u.id = w.user_id', 'left')
            ->join('user_info ui', 'ui.user_id = w.user_id', 'left');

        if ($branchId > 0) $builder->where('w.branch_id', $branchId);
        if ($deptId > 0) $builder->where('w.department_id', $deptId);
        if ($empId > 0) $builder->where('w.user_id', $empId);
        if ($day !== '') $builder->where('w.weekly_off_day', $day);

        $rows = $builder->orderBy('w.status', 'ASC')->orderBy('w.effective_from', 'DESC')->get()->getResultArray();

        return $this->respond(['status' => 'success', 'data' => $rows]);
    }

    public function saveConfig()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        $this->ensureTable();

        $id       = (int)($this->request->getPost('id') ?? 0);
        $branchId = (int)($this->request->getPost('branch_id') ?? 0);
        $deptId   = (int)($this->request->getPost('department_id') ?? 0);
        $rawIds   = $this->request->getPost('user_ids');
        $singleId = (int)($this->request->getPost('user_id') ?? 0);
        $userIds  = is_array($rawIds) ? array_values(array_unique(array_filter(array_map('intval', $rawIds)))) : [];
        if (empty($userIds) && $singleId > 0) {
            $userIds = [$singleId];
        }
        $day      = strtolower(trim((string)($this->request->getPost('weekly_off_day') ?? '')));
        $effFrom  = trim((string)($this->request->getPost('effective_from') ?? ''));
        $effTo    = trim((string)($this->request->getPost('effective_to') ?? ''));
        $status   = trim((string)($this->request->getPost('status') ?? 'Active'));

        if ($user->role === 'branch_admin') {
            $branchId = (int)$this->authService->getBranchId();
        }

        $validDays = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
        if ($branchId <= 0 || $deptId <= 0 || empty($userIds) || !in_array($day, $validDays, true) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $effFrom)) {
            return $this->respond(['status' => 'error', 'message' => 'Please fill all required fields and select at least one employee.'], 422);
        }
        if ($effTo !== '' && (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $effTo) || $effTo < $effFrom)) {
            return $this->respond(['status' => 'error', 'message' => 'Effective To date must be on or after Effective From date.'], 422);
        }
        if (!in_array($status, ['Active', 'Inactive'], true)) {
            $status = 'Active';
        }

        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $savedCount = 0;
        $skippedOverlap = 0;

        foreach ($userIds as $userId) {
            $empCheck = $db->table('users')->select('branch_id')->where('id', $userId)->get()->getRowArray();
            if (!$empCheck || ($user->role === 'branch_admin' && (int)$empCheck['branch_id'] !== $branchId)) {
                continue;
            }

            if ($status === 'Active') {
                $endCheck = $effTo !== '' ? $effTo : '9999-12-31';
                $overlapSql = "SELECT id FROM weekly_off_configs
                               WHERE user_id = ? AND status = 'Active' AND id != ?
                                 AND effective_from <= ?
                                 AND (effective_to IS NULL OR effective_to >= ?)";
                $overlap = $db->query($overlapSql, [$userId, $id, $endCheck, $effFrom])->getRowArray();
                if ($overlap) {
                    $skippedOverlap++;
                    continue;
                }
            }

            $payload = [
                'branch_id'      => $branchId,
                'department_id'  => $deptId,
                'user_id'        => $userId,
                'weekly_off_day' => $day,
                'effective_from' => $effFrom,
                'effective_to'   => $effTo !== '' ? $effTo : null,
                'status'         => $status,
                'updated_at'     => $now,
            ];

            if ($id > 0 && count($userIds) === 1) {
                $db->table('weekly_off_configs')->where('id', $id)->update($payload);
            } else {
                $payload['created_by'] = (int)($user->sub ?? 0);
                $payload['created_at'] = $now;
                $db->table('weekly_off_configs')->insert($payload);
            }

            $this->syncUserInfoWeeklyOff($userId);
            $savedCount++;
        }

        if ($savedCount === 0 && $skippedOverlap > 0) {
            return $this->respond(['status' => 'error', 'message' => 'Active Weekly Off configuration already overlaps with this date range for the selected employee(s).'], 409);
        }

        $msg = "Weekly Off saved for {$savedCount} employee(s).";
        if ($skippedOverlap > 0) {
            $msg .= " ({$skippedOverlap} skipped due to overlapping active dates.)";
        }
        return $this->respond(['status' => 'success', 'message' => $msg]);
    }

    public function toggleStatus()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        $this->ensureTable();

        $id = (int)($this->request->getPost('id') ?? 0);
        $db = \Config\Database::connect();
        $row = $db->table('weekly_off_configs')->where('id', $id)->get()->getRowArray();
        if (!$row) {
            return $this->respond(['status' => 'error', 'message' => 'Configuration not found.'], 404);
        }
        if ($user->role === 'branch_admin' && (int)$row['branch_id'] !== (int)$this->authService->getBranchId()) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $newStatus = $row['status'] === 'Active' ? 'Inactive' : 'Active';
        $db->table('weekly_off_configs')->where('id', $id)->update(['status' => $newStatus, 'updated_at' => date('Y-m-d H:i:s')]);
        $this->syncUserInfoWeeklyOff((int)$row['user_id']);

        return $this->respond(['status' => 'success', 'message' => 'Status updated to ' . $newStatus . '.']);
    }

    public function deleteConfig($id = 0)
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }
        $this->ensureTable();

        $id = (int)$id;
        $db = \Config\Database::connect();
        $row = $db->table('weekly_off_configs')->where('id', $id)->get()->getRowArray();
        if (!$row) {
            return $this->respond(['status' => 'error', 'message' => 'Configuration not found.'], 404);
        }
        if ($user->role === 'branch_admin' && (int)$row['branch_id'] !== (int)$this->authService->getBranchId()) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $db->table('weekly_off_configs')->where('id', $id)->delete();
        $this->syncUserInfoWeeklyOff((int)$row['user_id']);

        return $this->respond(['status' => 'success', 'message' => 'Configuration deleted.']);
    }

    public function assign()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 403);
        }

        $json = $this->request->getJSON(true);
        $employeeIds = $json['employee_ids'] ?? [];
        $weeklyOff   = $json['weekly_off']   ?? '';

        $validDays = ['sunday', 'monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'none'];
        if (!in_array(strtolower($weeklyOff), $validDays)) {
            return $this->respond(['status' => 'error', 'message' => 'Invalid day selected.'], 422);
        }
        if (empty($employeeIds)) {
            return $this->respond(['status' => 'error', 'message' => 'No employees selected.'], 422);
        }

        $db = \Config\Database::connect();
        $updated = 0;
        $allowedBranchId = $user->role === 'branch_admin' ? (int)$this->authService->getBranchId() : null;

        foreach ($employeeIds as $empId) {
            $empId = (int)$empId;
            if ($allowedBranchId) {
                $empUser = $db->table('users')->select('branch_id')->where('id', $empId)->get()->getRowArray();
                if (!$empUser || (int)($empUser['branch_id'] ?? 0) !== $allowedBranchId) {
                    continue;
                }
            }
            $existing = $db->table('user_info')->where('user_id', $empId)->get()->getRowArray();
            if ($existing) {
                $db->table('user_info')->where('user_id', $empId)->update(['weekly_off' => $weeklyOff === 'none' ? null : strtolower($weeklyOff)]);
                $updated++;
            }
        }

        return $this->respond(['status' => 'success', 'message' => "Weekly off updated for {$updated} employee(s)."]);
    }
}
