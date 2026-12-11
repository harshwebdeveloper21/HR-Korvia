<?php

namespace App\Controllers\Api;

use App\Models\AttendanceModel;
use App\Models\AttendanceRequestModel;
use App\Models\BranchModel;
use App\Models\EmployeeShiftModel;
use App\Models\NotificationModel;
use App\Models\ShiftModel;
use App\Models\UserInfoModel;
use App\Models\UserModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class AttendanceRequestController extends ResourceController
{
    private AttendanceRequestModel $requestModel;
    private AuthService $authService;

    private const REQUEST_TYPES = [
        'missed_punch'   => 'Missed Check-In / Full Attendance',
        'time_correction'=> 'Timing Correction',
        'half_day'       => 'Half-Day Attendance',
        'work_from_home' => 'Work From Home / On-Duty',
    ];

    public function __construct()
    {
        AttendanceRequestModel::ensureTableExists();
        $this->requestModel = new AttendanceRequestModel();
        $this->authService  = new AuthService(service('request'));
    }

    private function resolveAuthContext(): array
    {
        $user = $this->authService->check();
        $userId = (int) ($user->sub ?? session()->get('user_id') ?? 0);
        $role = strtolower((string) ($user->role ?? session()->get('role') ?? 'employee'));
        $branchId = $user ? ($user->branch_id ?? session()->get('branch_id')) : session()->get('branch_id');
        return [$userId, $role, $branchId ? (int) $branchId : null];
    }

    private function isApproverRole(string $role): bool
    {
        return in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true);
    }

    /**
     * GET /attendance-requests
     */
    public function index()
    {
        [$userId, $role, $userBranchId] = $this->resolveAuthContext();
        if ($userId <= 0) {
            return redirect()->to('/');
        }

        $isApprover = $this->isApproverRole($role);
        $db = \Config\Database::connect();

        $filterBranchId = $this->request->getGet('branch_id');
        if ($filterBranchId === null && in_array($role, ['admin', 'hr'], true)) {
            $activeBranch = session()->get('admin_active_branch');
            $filterBranchId = !empty($activeBranch) ? (string) $activeBranch : '';
        }
        $filterStatus = trim((string) ($this->request->getGet('status') ?? 'all'));
        $search = trim((string) ($this->request->getGet('search') ?? ''));

        $branches = (new BranchModel())->where('deleted_at', null)->orderBy('name', 'ASC')->findAll();

        $builder = $db->table('attendance_requests ar')
            ->select('ar.*, ui.firstname, ui.lastname, ui.employee_id as emp_code, ui.department_id, d.department_name, b.name as branch_name, u.username, rev.username as reviewer_name')
            ->join('users u', 'u.id = ar.user_id', 'left')
            ->join('user_info ui', 'ui.user_id = ar.user_id', 'left')
            ->join('department d', 'd.id = ui.department_id', 'left')
            ->join('branches b', 'b.id = COALESCE(ar.branch_id, u.branch_id)', 'left')
            ->join('users rev', 'rev.id = ar.reviewed_by', 'left');

        if (!$isApprover) {
            $builder->where('ar.user_id', $userId);
        } elseif ($role === 'branch_admin' && $userBranchId) {
            $builder->where('COALESCE(ar.branch_id, u.branch_id)', $userBranchId);
        } elseif ($role === 'department_manager') {
            $mgrInfo = (new UserInfoModel())->where('user_id', $userId)->first();
            $mgrDeptId = !empty($mgrInfo['department_id']) ? (int) $mgrInfo['department_id'] : 0;
            if ($mgrDeptId > 0) {
                $builder->groupStart()
                    ->where('ui.department_id', $mgrDeptId)
                    ->orWhere('ar.user_id', $userId)
                    ->groupEnd();
            } else {
                $builder->where('ar.user_id', $userId);
            }
        } elseif (in_array($role, ['admin', 'hr'], true) && !empty($filterBranchId)) {
            $builder->where('COALESCE(ar.branch_id, u.branch_id)', (int) $filterBranchId);
        }

        if ($filterStatus !== '' && strtolower($filterStatus) !== 'all') {
            $builder->where('LOWER(ar.status)', strtolower($filterStatus));
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like('ui.firstname', $search)
                ->orLike('ui.lastname', $search)
                ->orLike('ui.employee_id', $search)
                ->orLike('ar.reason', $search)
                ->groupEnd();
        }

        $requests = $builder
            ->orderBy("FIELD(ar.status, 'Pending', 'Approved', 'Rejected')", '', false)
            ->orderBy('ar.attendance_date', 'DESC')
            ->orderBy('ar.id', 'DESC')
            ->get()
            ->getResultArray();

        $counts = ['pending' => 0, 'approved' => 0, 'rejected' => 0, 'total' => count($requests)];
        foreach ($requests as $r) {
            $st = strtolower((string) ($r['status'] ?? 'pending'));
            if (isset($counts[$st])) {
                $counts[$st]++;
            }
        }

        // Also fetch employee's own requests when approver is HR/Manager so they can view/submit too
        $myRequests = [];
        if ($isApprover && $role !== 'admin') {
            $myRequests = $this->requestModel
                ->where('user_id', $userId)
                ->orderBy('attendance_date', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll();
        }

        return view('attendance/attendance_requests', [
            'role'           => $role,
            'userId'         => $userId,
            'isApprover'     => $isApprover,
            'requestTypes'   => self::REQUEST_TYPES,
            'requests'       => $requests,
            'myRequests'     => $myRequests,
            'counts'         => $counts,
            'branches'       => $branches,
            'filterBranchId' => (string) ($filterBranchId ?? ''),
            'filterStatus'   => $filterStatus,
            'search'         => $search,
        ]);
    }

    /**
     * POST /attendance-requests/submit
     */
    public function submit()
    {
        [$userId, $role, $userBranchId] = $this->resolveAuthContext();
        if ($userId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $attendanceDate    = trim((string) $this->request->getPost('attendance_date'));
        $requestType       = trim((string) ($this->request->getPost('request_type') ?: 'missed_punch'));
        $requestedCheckIn  = trim((string) $this->request->getPost('requested_check_in'));
        $requestedCheckOut = trim((string) ($this->request->getPost('requested_check_out') ?? ''));
        $reason            = trim((string) ($this->request->getPost('reason') ?? ''));

        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $attendanceDate)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Please select a valid Attendance Date.']);
        }
        if ($attendanceDate > date('Y-m-d')) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Attendance Date cannot be in the future.']);
        }
        if (!array_key_exists($requestType, self::REQUEST_TYPES)) {
            $requestType = 'missed_punch';
        }
        if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $requestedCheckIn)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Please enter a valid Check-In Time.']);
        }
        if ($requestedCheckOut !== '' && !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $requestedCheckOut)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Please enter a valid Check-Out Time.']);
        }
        if ($reason === '') {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Reason is required.']);
        }

        $inTimeNorm  = strlen($requestedCheckIn) === 5 ? ($requestedCheckIn . ':00') : $requestedCheckIn;
        $outTimeNorm = $requestedCheckOut !== '' ? (strlen($requestedCheckOut) === 5 ? ($requestedCheckOut . ':00') : $requestedCheckOut) : null;

        if ($outTimeNorm !== null && $outTimeNorm <= $inTimeNorm) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Check-Out Time must be after Check-In Time.']);
        }

        // Prevent duplicate pending request for same user and date
        $dup = $this->requestModel
            ->where('user_id', $userId)
            ->where('attendance_date', $attendanceDate)
            ->where('status', 'Pending')
            ->first();
        if ($dup) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'A pending attendance request already exists for ' . date('d M Y', strtotime($attendanceDate)) . '.',
            ]);
        }

        $userRow  = (new UserModel())->find($userId);
        $branchId = !empty($userRow['branch_id']) ? (int) $userRow['branch_id'] : $userBranchId;

        $insertId = $this->requestModel->insert([
            'user_id'             => $userId,
            'branch_id'           => $branchId,
            'request_type'        => $requestType,
            'attendance_date'     => $attendanceDate,
            'requested_check_in'  => $inTimeNorm,
            'requested_check_out' => $outTimeNorm,
            'reason'              => $reason,
            'status'              => 'Pending',
        ]);

        if (!$insertId) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Failed to submit attendance request.']);
        }

        $this->notifyApprovers($userId, $branchId, $attendanceDate, $requestType);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Attendance request submitted successfully.',
            'id'      => (int) $insertId,
        ]);
    }

    /**
     * POST /attendance-requests/action
     */
    public function action()
    {
        [$actorId, $role, $actorBranchId] = $this->resolveAuthContext();
        if ($actorId <= 0 || !$this->isApproverRole($role)) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden: Only Admin, HR, or Managers can review attendance requests.']);
        }

        $id          = (int) $this->request->getPost('id');
        $action      = strtolower(trim((string) $this->request->getPost('action')));
        $adminRemark = trim((string) ($this->request->getPost('admin_remark') ?? ''));
        $adjCheckIn  = trim((string) ($this->request->getPost('check_in_time') ?? ''));
        $adjCheckOut = trim((string) ($this->request->getPost('check_out_time') ?? ''));

        $reqRow = $this->requestModel->find($id);
        if (!$reqRow) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Attendance request not found.']);
        }
        if (strtolower((string) $reqRow['status']) !== 'pending') {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'This request has already been processed.']);
        }
        if (!in_array($action, ['approve', 'reject'], true)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Invalid action.']);
        }

        // Branch/Department scoping check
        $empUser = (new UserModel())->find((int) $reqRow['user_id']);
        $empBranchId = (int) ($reqRow['branch_id'] ?: ($empUser['branch_id'] ?? 0));
        if ($role === 'branch_admin' && $actorBranchId && $empBranchId !== $actorBranchId) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden: Employee belongs to a different branch.']);
        }
        if ($role === 'department_manager') {
            $mgrInfo = (new UserInfoModel())->where('user_id', $actorId)->first();
            $empInfo = (new UserInfoModel())->where('user_id', (int) $reqRow['user_id'])->first();
            if (!$mgrInfo || !$empInfo || (int) $mgrInfo['department_id'] !== (int) $empInfo['department_id']) {
                return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden: Employee belongs to a different department.']);
            }
        }

        $now = date('Y-m-d H:i:s');

        if ($action === 'reject') {
            $this->requestModel->update($id, [
                'status'       => 'Rejected',
                'admin_remark' => $adminRemark ?: 'Rejected',
                'reviewed_by'  => $actorId,
                'reviewed_at'  => $now,
            ]);
            $this->notifyEmployee($actorId, (int) $reqRow['user_id'], $reqRow['attendance_date'], 'Rejected', $adminRemark);

            return $this->response->setJSON(['status' => 'success', 'message' => 'Attendance request rejected.']);
        }

        // Approve and upsert attendance record
        $inTime  = ($adjCheckIn !== '' && preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $adjCheckIn))
            ? (strlen($adjCheckIn) === 5 ? $adjCheckIn . ':00' : $adjCheckIn)
            : $reqRow['requested_check_in'];
        $outTime = ($adjCheckOut !== '' && preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $adjCheckOut))
            ? (strlen($adjCheckOut) === 5 ? $adjCheckOut . ':00' : $adjCheckOut)
            : ($reqRow['requested_check_out'] ?: null);

        if ($outTime !== null && $outTime <= $inTime) {
            return $this->response->setStatusCode(422)->setJSON(['status' => 'error', 'message' => 'Check-Out Time must be after Check-In Time.']);
        }

        $workHours = null;
        if ($outTime !== null) {
            $diffSec = max(strtotime($reqRow['attendance_date'] . ' ' . $outTime) - strtotime($reqRow['attendance_date'] . ' ' . $inTime), 0);
            $workHours = gmdate('H:i:s', $diffSec);
        }

        // Resolve employee's active shift for attendance metadata
        $shiftId = null;
        $isLate = 0;
        $lateMinutes = 0;
        $isEarlyLeave = 0;
        $earlyLeaveMinutes = 0;
        try {
            $empShift = (new EmployeeShiftModel())->getShiftForDate((int) $reqRow['user_id'], $reqRow['attendance_date']);
            if ($empShift) {
                $shift = (new ShiftModel())->find((int) $empShift['shift_id']);
                if ($shift) {
                    $shiftId = (int) $shift['id'];
                    $grace = (int) ($shift['grace_minutes'] ?? 0);
                    $inTs = strtotime($reqRow['attendance_date'] . ' ' . $inTime);
                    $shiftStartTs = strtotime($reqRow['attendance_date'] . ' ' . $shift['start_time']);
                    if ($inTs > ($shiftStartTs + ($grace * 60))) {
                        $isLate = 1;
                        $lateMinutes = (int) floor(($inTs - $shiftStartTs) / 60);
                    }
                    if ($outTime !== null) {
                        $outTs = strtotime($reqRow['attendance_date'] . ' ' . $outTime);
                        $shiftEndTs = strtotime($reqRow['attendance_date'] . ' ' . $shift['end_time']);
                        if (!empty($shift['is_night_shift']) && $shiftEndTs <= $shiftStartTs) {
                            $shiftEndTs += 86400;
                        }
                        if ($outTs < $shiftEndTs) {
                            $isEarlyLeave = 1;
                            $earlyLeaveMinutes = (int) floor(($shiftEndTs - $outTs) / 60);
                        }
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'AttendanceRequestController shift lookup warning: ' . $e->getMessage());
        }

        $attStatus = ($reqRow['request_type'] === 'half_day') ? 'half_day' : 'present';
        $attendanceModel = new AttendanceModel();
        $existingAtt = $attendanceModel
            ->where('user_id', (int) $reqRow['user_id'])
            ->where('DATE(date)', $reqRow['attendance_date'])
            ->first();

        $attPayload = [
            'user_id'             => (int) $reqRow['user_id'],
            'branch_id'           => $empBranchId ?: null,
            'shift_id'            => $shiftId,
            'date'                => $reqRow['attendance_date'],
            'check_in_time'       => $inTime,
            'check_out_time'      => $outTime,
            'work_hours'          => $workHours,
            'status'              => $attStatus,
            'checkin_method'      => 'manual_request',
            'is_late'             => $isLate,
            'late_minutes'        => $lateMinutes,
            'is_early_leave'      => $isEarlyLeave,
            'early_leave_minutes' => $earlyLeaveMinutes,
        ];

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            if ($existingAtt) {
                $attendanceModel->update((int) $existingAtt['id'], $attPayload);
            } else {
                $attendanceModel->insert($attPayload);
            }

            $this->requestModel->update($id, [
                'requested_check_in'  => $inTime,
                'requested_check_out' => $outTime,
                'status'              => 'Approved',
                'admin_remark'        => $adminRemark ?: 'Approved',
                'reviewed_by'         => $actorId,
                'reviewed_at'         => $now,
            ]);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to approve attendance request.',
            ]);
        }

        $this->notifyEmployee($actorId, (int) $reqRow['user_id'], $reqRow['attendance_date'], 'Approved', $adminRemark);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Attendance request approved and attendance updated.',
        ]);
    }

    /**
     * DELETE /attendance-requests/delete/(:num)
     */
    public function delete($id = null)
    {
        [$actorId, $role, ] = $this->resolveAuthContext();
        if ($actorId <= 0) {
            return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized.']);
        }

        $id  = (int) $id;
        $row = $this->requestModel->find($id);
        if (!$row) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Request not found.']);
        }

        $canDelete = in_array($role, ['admin', 'hr'], true)
            || ((int) $row['user_id'] === $actorId && strtolower((string) $row['status']) === 'pending');

        if (!$canDelete) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden: Cannot delete this request.']);
        }

        $this->requestModel->delete($id);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Attendance request deleted.']);
    }

    /**
     * GET /attendance-requests/count
     */
    public function pendingCount()
    {
        [$userId, $role, $userBranchId] = $this->resolveAuthContext();
        if ($userId <= 0 || !$this->isApproverRole($role)) {
            return $this->response->setJSON(['count' => 0]);
        }

        $db = \Config\Database::connect();
        $builder = $db->table('attendance_requests ar')
            ->join('users u', 'u.id = ar.user_id', 'left')
            ->join('user_info ui', 'ui.user_id = ar.user_id', 'left')
            ->where('ar.status', 'Pending');

        if ($role === 'branch_admin' && $userBranchId) {
            $builder->where('COALESCE(ar.branch_id, u.branch_id)', $userBranchId);
        } elseif ($role === 'department_manager') {
            $mgrInfo = (new UserInfoModel())->where('user_id', $userId)->first();
            $mgrDeptId = !empty($mgrInfo['department_id']) ? (int) $mgrInfo['department_id'] : 0;
            if ($mgrDeptId > 0) {
                $builder->where('ui.department_id', $mgrDeptId);
            } else {
                return $this->response->setJSON(['count' => 0]);
            }
        } elseif (in_array($role, ['admin', 'hr'], true)) {
            $activeBranch = session()->get('admin_active_branch');
            if (!empty($activeBranch)) {
                $builder->where('COALESCE(ar.branch_id, u.branch_id)', (int) $activeBranch);
            }
        }

        $cnt = (int) $builder->countAllResults();
        return $this->response->setJSON(['count' => $cnt]);
    }

    private function notifyApprovers(int $senderId, ?int $branchId, string $date, string $requestType): void
    {
        try {
            $empInfo = (new UserInfoModel())->where('user_id', $senderId)->first();
            $empName = trim(($empInfo['firstname'] ?? '') . ' ' . ($empInfo['lastname'] ?? '')) ?: 'An employee';
            $typeLabel = self::REQUEST_TYPES[$requestType] ?? 'Attendance Request';

            $userModel = new UserModel();
            $recipients = $userModel
                ->where('is_deleted', 0)
                ->groupStart()
                    ->whereIn('role', ['admin', 'hr'])
                    ->orGroupStart()
                        ->where('role', 'branch_admin')
                        ->where('branch_id', $branchId)
                    ->groupEnd()
                ->groupEnd()
                ->findAll();

            $notifModel = new NotificationModel();
            foreach ($recipients as $rec) {
                if ((int) $rec['id'] === $senderId) {
                    continue;
                }
                $notifModel->insert([
                    'sender_id'    => $senderId,
                    'recipient_id' => (int) $rec['id'],
                    'data'         => json_encode([
                        'type'    => 'attendance_request',
                        'title'   => 'New Attendance Request',
                        'message' => "{$empName} submitted a {$typeLabel} for " . date('d M Y', strtotime($date)),
                        'url'     => '/attendance-requests',
                    ]),
                    'is_read'      => 0,
                ]);
            }
        } catch (\Throwable $e) {
            log_message('warning', 'AttendanceRequestController notifyApprovers warning: ' . $e->getMessage());
        }
    }

    private function notifyEmployee(int $actorId, int $employeeId, string $date, string $status, string $remark): void
    {
        try {
            $msg = "Your attendance request for " . date('d M Y', strtotime($date)) . " was {$status}.";
            if ($remark !== '') {
                $msg .= " Remark: {$remark}";
            }
            (new NotificationModel())->insert([
                'sender_id'    => $actorId,
                'recipient_id' => $employeeId,
                'data'         => json_encode([
                    'type'    => 'attendance_request_status',
                    'title'   => "Attendance Request {$status}",
                    'message' => $msg,
                    'url'     => '/attendance-requests',
                ]),
                'is_read'      => 0,
            ]);
        } catch (\Throwable $e) {
            log_message('warning', 'AttendanceRequestController notifyEmployee warning: ' . $e->getMessage());
        }
    }
}
