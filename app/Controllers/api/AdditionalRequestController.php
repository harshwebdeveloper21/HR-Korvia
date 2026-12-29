<?php

namespace App\Controllers\api;

use App\Controllers\BaseController;
use App\Services\AuthService;

class AdditionalRequestController extends BaseController
{
    protected $authService;

    public function __construct()
    {
        $this->authService = new AuthService(\Config\Services::request());
    }

    private function ensureTable(): void
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('additional_attendance_requests')) {
            $db->query("
                CREATE TABLE IF NOT EXISTS additional_attendance_requests (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    branch_id INT NULL,
                    request_date DATE NOT NULL,
                    request_type VARCHAR(50) NOT NULL,
                    requested_check_in_time TIME NULL,
                    requested_check_out_time TIME NULL,
                    work_location VARCHAR(255) NULL,
                    reason TEXT NOT NULL,
                    attachment VARCHAR(255) NULL,
                    status ENUM('Pending', 'Approved', 'Rejected') NOT NULL DEFAULT 'Pending',
                    admin_remarks TEXT NULL,
                    created_by INT NOT NULL,
                    approved_by INT NULL,
                    rejected_by INT NULL,
                    approved_at DATETIME NULL,
                    rejected_at DATETIME NULL,
                    created_at DATETIME NULL,
                    updated_at DATETIME NULL,
                    INDEX idx_user_date (user_id, request_date),
                    INDEX idx_branch_status (branch_id, status)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
        }
    }

    public function index()
    {
        if (!$this->authService->check()) {
            return redirect()->to('/login');
        }
        $this->ensureTable();

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        $userId = (int)($user->sub ?? 0);
        $isAdminView = in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true);

        $db = \Config\Database::connect();
        $userRow = $db->table('users u')
            ->select('u.id, u.username, u.branch_id, ui.firstname, ui.lastname, ui.employee_id AS emp_code, b.name AS branch_name, d.department_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(ui.department_id, u.department_id)', 'left')
            ->where('u.id', $userId)
            ->get()
            ->getRowArray();

        $userBranchId = (int)($userRow['branch_id'] ?? 0);
        $empName = trim(($userRow['firstname'] ?? '') . ' ' . ($userRow['lastname'] ?? ''));
        if ($empName === '') {
            $empName = $userRow['username'] ?? ('Employee #' . $userId);
        }
        $empCode   = $userRow['emp_code'] ?? ('EMP-' . $userId);
        $empBranch = $userRow['branch_name'] ?? '-';
        $empDept   = $userRow['department_name'] ?? '-';

        $branches = [];
        try {
            $branches = $db->table('branches')
                ->select('id, name AS branch_name')
                ->where('deleted_at IS NULL')
                ->orderBy('name', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
        }

        $filterBranchId = $this->request->getGet('branch_id');
        if (in_array($role, ['branch_admin', 'department_manager'], true) && $userBranchId > 0) {
            $filterBranchId = $userBranchId;
        } elseif ($filterBranchId === null || $filterBranchId === '') {
            $sessionBranch = $this->authService->getBranchId();
            $filterBranchId = $sessionBranch ? (int)$sessionBranch : '';
        } else {
            $filterBranchId = (int)$filterBranchId;
        }

        $employees = [];
        if ($isAdminView) {
            $empBuilder = $db->table('users u')
                ->select('u.id, u.username, ui.firstname, ui.lastname, ui.employee_id AS emp_code, b.name AS branch_name, d.department_name')
                ->join('user_info ui', 'ui.user_id = u.id', 'left')
                ->join('branches b', 'b.id = u.branch_id', 'left')
                ->join('department d', 'd.id = COALESCE(ui.department_id, u.department_id)', 'left')
                ->where('u.is_deleted', 0)
                ->whereIn('u.role', ['hr', 'branch_admin', 'department_manager', 'employee']);
            if (!empty($filterBranchId)) {
                $empBuilder->where('u.branch_id', (int)$filterBranchId);
            }
            $employees = $empBuilder->orderBy('ui.firstname', 'ASC')->orderBy('u.username', 'ASC')->get()->getResultArray();

            $sql = "SELECT r.*, u.username, ui.firstname, ui.lastname, ui.employee_id AS emp_code,
                           b.name AS branch_name, d.department_name
                    FROM additional_attendance_requests r
                    LEFT JOIN users u ON u.id = r.user_id
                    LEFT JOIN user_info ui ON ui.user_id = r.user_id
                    LEFT JOIN branches b ON b.id = r.branch_id
                    LEFT JOIN department d ON d.id = COALESCE(ui.department_id, u.department_id)
                    WHERE 1=1";
            $binds = [];
            if (!empty($filterBranchId)) {
                $sql .= " AND r.branch_id = ?";
                $binds[] = (int)$filterBranchId;
            }
            $sql .= " ORDER BY CASE WHEN r.status = 'Pending' THEN 0 ELSE 1 END, r.created_at DESC";
            $requests = $db->query($sql, $binds)->getResultArray();
        } else {
            $requests = $db->query("
                SELECT r.*
                FROM additional_attendance_requests r
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC
            ", [$userId])->getResultArray();
        }

        return view('attendance/additional_requests', [
            'role'           => $role,
            'isAdminView'    => $isAdminView,
            'empName'        => $empName,
            'empCode'        => $empCode,
            'empBranch'      => $empBranch,
            'empDept'        => $empDept,
            'branches'       => $branches,
            'filterBranchId' => $filterBranchId,
            'requests'       => $requests,
            'employees'      => $employees,
        ]);
    }

    public function submit()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }
        $this->ensureTable();

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        $loggedInUserId = (int)($user->sub ?? 0);
        $isAdminRole = in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true);

        if ($role === 'employee') {
            $userId = $loggedInUserId;
        } elseif ($isAdminRole) {
            $userId = (int)($this->request->getPost('employee_id') ?? 0);
            if ($userId <= 0) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Please select an employee.'])->setStatusCode(400);
            }
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.'])->setStatusCode(403);
        }

        $requestDate = trim((string)($this->request->getPost('request_date') ?? ''));
        $requestType = trim((string)($this->request->getPost('request_type') ?? ''));
        $inTime      = trim((string)($this->request->getPost('requested_check_in_time') ?? ''));
        $outTime     = trim((string)($this->request->getPost('requested_check_out_time') ?? ''));
        $location    = trim((string)($this->request->getPost('work_location') ?? ''));
        $reason      = trim((string)($this->request->getPost('reason') ?? ''));

        $allowedTypes = ['Missing Punch In', 'Missing Punch Out', 'Both Punch In and Punch Out'];
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestDate)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select a valid request date.'])->setStatusCode(400);
        }
        if (!in_array($requestType, $allowedTypes, true)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select a valid request type.'])->setStatusCode(400);
        }
        if ($reason === '') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Reason / Description is required.'])->setStatusCode(400);
        }

        $needIn  = in_array($requestType, ['Missing Punch In', 'Both Punch In and Punch Out'], true);
        $needOut = in_array($requestType, ['Missing Punch Out', 'Both Punch In and Punch Out'], true);

        if ($needIn && !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $inTime)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please enter a valid Punch In time.'])->setStatusCode(400);
        }
        if ($needOut && !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $outTime)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please enter a valid Punch Out time.'])->setStatusCode(400);
        }

        $normIn  = $needIn ? (strlen($inTime) === 5 ? $inTime . ':00' : $inTime) : null;
        $normOut = $needOut ? (strlen($outTime) === 5 ? $outTime . ':00' : $outTime) : null;

        if ($normIn !== null && $normOut !== null && strtotime($normOut) <= strtotime($normIn)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Punch Out time must be later than Punch In time.'])->setStatusCode(400);
        }

        $db = \Config\Database::connect();
        $uRow = $db->table('users')->select('branch_id')->where('id', $userId)->get()->getRowArray();
        if (!$uRow) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Selected employee not found.'])->setStatusCode(404);
        }
        if (in_array($role, ['branch_admin', 'department_manager'], true)) {
            $adminRow = $db->table('users')->select('branch_id')->where('id', $loggedInUserId)->get()->getRowArray();
            if (!empty($adminRow['branch_id']) && (int)$adminRow['branch_id'] !== (int)$uRow['branch_id']) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'You can only submit requests for employees in your branch.'])->setStatusCode(403);
            }
        }

        $dup = $db->table('additional_attendance_requests')
            ->where('user_id', $userId)
            ->where('request_date', $requestDate)
            ->where('request_type', $requestType)
            ->whereIn('status', ['Pending', 'Approved'])
            ->get()
            ->getRowArray();

        if ($dup) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'A Pending or Approved request already exists for this date and request type.'])->setStatusCode(409);
        }

        $attachmentPath = null;
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/additional_requests';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newName = $file->getRandomName();
            $file->move($uploadDir, $newName);
            $attachmentPath = 'uploads/additional_requests/' . $newName;
        }

        $uRow = $db->table('users')->select('branch_id')->where('id', $userId)->get()->getRowArray();

        $db->table('additional_attendance_requests')->insert([
            'user_id'                  => $userId,
            'branch_id'                => $uRow['branch_id'] ?? null,
            'request_date'             => $requestDate,
            'request_type'             => $requestType,
            'requested_check_in_time'  => $normIn,
            'requested_check_out_time' => $normOut,
            'work_location'            => $location !== '' ? $location : null,
            'reason'                   => $reason,
            'attachment'               => $attachmentPath,
            'status'                   => 'Pending',
            'created_by'               => $loggedInUserId,
            'created_at'               => date('Y-m-d H:i:s'),
            'updated_at'               => date('Y-m-d H:i:s'),
        ]);

        try {
            $empRow = $db->table('user_info')->select('firstname, lastname')->where('user_id', $userId)->get()->getRowArray();
            $empName = trim(($empRow['firstname'] ?? '') . ' ' . ($empRow['lastname'] ?? '')) ?: ('Employee #' . $userId);
            $admins = $db->table('users')->select('id')->where('is_deleted', 0)->whereIn('role', ['admin', 'hr'])->get()->getResultArray();
            $notifData = json_encode([
                'title'   => 'Additional Attendance Request',
                'message' => $empName . ' submitted ' . $requestType . ' for ' . date('d M Y', strtotime($requestDate)) . '.',
                'url'     => '/additional-requests',
            ]);
            foreach ($admins as $adm) {
                $db->table('notifications')->insert([
                    'sender_id'    => $userId,
                    'recipient_id' => (int)$adm['id'],
                    'data'         => $notifData,
                    'is_read'      => 0,
                    'created_at'   => date('Y-m-d H:i:s'),
                    'updated_at'   => date('Y-m-d H:i:s'),
                ]);
            }
        } catch (\Throwable $e) {
        }

        return $this->response->setJSON([
            'status'    => 'success',
            'message'   => 'Additional request submitted successfully.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function action()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }
        $this->ensureTable();

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        $adminId = (int)($user->sub ?? 0);

        if (!in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Permission denied.'])->setStatusCode(403);
        }

        $reqId   = (int)($this->request->getPost('request_id') ?? 0);
        $action  = strtolower(trim((string)($this->request->getPost('action') ?? '')));
        $remarks = trim((string)($this->request->getPost('admin_remarks') ?? ''));

        if ($reqId <= 0 || !in_array($action, ['approve', 'reject'], true)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request.'])->setStatusCode(400);
        }

        $db = \Config\Database::connect();
        $req = $db->table('additional_attendance_requests')->where('id', $reqId)->get()->getRowArray();
        if (!$req) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Request not found.'])->setStatusCode(404);
        }
        if ($req['status'] !== 'Pending') {
            return $this->response->setJSON(['status' => 'error', 'message' => 'This request has already been processed.'])->setStatusCode(400);
        }

        if (in_array($role, ['branch_admin', 'department_manager'], true)) {
            $adminRow = $db->table('users')->select('branch_id')->where('id', $adminId)->get()->getRowArray();
            if (!empty($adminRow['branch_id']) && (int)$adminRow['branch_id'] !== (int)$req['branch_id']) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'You can only manage requests for your branch.'])->setStatusCode(403);
            }
        }

        $now = date('Y-m-d H:i:s');

        if ($action === 'approve') {
            $existingAtt = $db->table('attendance')
                ->where('user_id', (int)$req['user_id'])
                ->where('date', $req['request_date'])
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();

            $attData = ['updated_at' => $now];
            if (!empty($req['requested_check_in_time'])) {
                $attData['check_in_time'] = $req['requested_check_in_time'];
            }
            if (!empty($req['requested_check_out_time'])) {
                $attData['check_out_time'] = $req['requested_check_out_time'];
            }

            if ($existingAtt) {
                $db->table('attendance')->where('id', (int)$existingAtt['id'])->update($attData);
            } else {
                $attData['user_id']    = (int)$req['user_id'];
                $attData['branch_id']  = $req['branch_id'];
                $attData['date']       = $req['request_date'];
                $attData['created_at'] = $now;
                $db->table('attendance')->insert($attData);
            }

            $db->table('additional_attendance_requests')->where('id', $reqId)->update([
                'status'        => 'Approved',
                'admin_remarks' => $remarks !== '' ? $remarks : null,
                'approved_by'   => $adminId,
                'approved_at'   => $now,
                'updated_at'    => $now,
            ]);

            return $this->response->setJSON([
                'status'    => 'success',
                'message'   => 'Request approved and attendance updated.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $db->table('additional_attendance_requests')->where('id', $reqId)->update([
            'status'        => 'Rejected',
            'admin_remarks' => $remarks !== '' ? $remarks : null,
            'rejected_by'   => $adminId,
            'rejected_at'   => $now,
            'updated_at'    => $now,
        ]);

        return $this->response->setJSON([
            'status'    => 'success',
            'message'   => 'Request rejected.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function pendingCount()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['count' => 0]);
        }
        $this->ensureTable();
        $db = \Config\Database::connect();
        $count = (int)($db->table('additional_attendance_requests')->where('status', 'Pending')->countAllResults() ?? 0);
        return $this->response->setJSON(['count' => $count]);
    }
}
