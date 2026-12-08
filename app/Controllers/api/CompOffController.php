<?php

namespace App\Controllers\Api;

use App\Models\EmployeeCompOffModel;
use App\Models\EmployeeLeaveModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class CompOffController extends ResourceController
{
    public const MAX_LEAVE_BALANCE_DAYS = 180.0;

    private EmployeeCompOffModel $compOffModel;
    private AuthService $authService;

    public function __construct()
    {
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

    /**
     * GET /comp-off
     */
    public function index()
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $employees = $db->table('users u')
            ->select('u.id, ui.firstname, ui.lastname, ui.employee_id as emp_code, d.department_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'inner')
            ->join('department d', 'd.id = ui.department_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->orderBy('ui.employee_id', 'ASC')
            ->get()
            ->getResultArray();

        return view('leave/comp_off', [
            'employees'      => $employees,
            'maxLeaveCap'    => self::MAX_LEAVE_BALANCE_DAYS,
        ]);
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

        $db = \Config\Database::connect();
        $builder = $db->table('employee_comp_offs co')
            ->select('co.*, ui.firstname, ui.lastname, ui.employee_id as emp_code, el.paid_leave, el.casual_leave')
            ->join('user_info ui', 'ui.user_id = co.employee_id', 'left')
            ->join('employee_leaves el', 'el.employee_id = co.employee_id', 'left')
            ->orderBy('co.month_year', 'DESC')
            ->orderBy('ui.employee_id', 'ASC');

        if ($month !== '') {
            $builder->where('co.month_year', $month);
        }
        if ($role === 'employee') {
            $builder->where('co.employee_id', (int) $user->sub);
        }

        $rows = $builder->get()->getResultArray();
        foreach ($rows as &$row) {
            $totalLeaveBal = (float) ($row['paid_leave'] ?? 0) + (float) ($row['casual_leave'] ?? 0);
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
     */
    public function save()
    {
        [$user, $error] = $this->checkManageApiAccess();
        if ($error) {
            return $error;
        }

        $employeeId = (int) ($this->request->getPost('employee_id') ?? 0);
        $monthYear  = trim((string) ($this->request->getPost('month_year') ?? date('Y-m')));
        $earnedDays = max((float) ($this->request->getPost('earned_days') ?? 0), 0.0);
        $usedDays   = max((float) ($this->request->getPost('used_days') ?? 0), 0.0);
        $remarks    = trim((string) ($this->request->getPost('remarks') ?? ''));

        if ($employeeId <= 0) {
            return $this->failValidationErrors(['employee_id' => 'Employee is required.']);
        }
        if (!preg_match('/^\d{4}-\d{2}$/', $monthYear)) {
            return $this->failValidationErrors(['month_year' => 'Valid month (YYYY-MM) is required.']);
        }
        if ($usedDays > $earnedDays) {
            return $this->failValidationErrors(['used_days' => 'Used Comp-Off days cannot exceed earned days.']);
        }

        $remainingDays = round(max($earnedDays - $usedDays, 0.0), 2);

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $existing = $this->compOffModel->getForEmployeeMonth($employeeId, $monthYear);
            $payload = [
                'employee_id'    => $employeeId,
                'month_year'     => $monthYear,
                'earned_days'    => $earnedDays,
                'used_days'      => $usedDays,
                'remaining_days' => $remainingDays,
                'remarks'        => $remarks,
                'created_by'     => (int) ($user->sub ?? 0),
            ];

            if ($existing) {
                $this->compOffModel->update((int) $existing['id'], $payload);
                $recordId = (int) $existing['id'];
            } else {
                $recordId = (int) $this->compOffModel->insert($payload);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to save Comp-Off balance.');
            }
            $db->transCommit();

            return $this->respond([
                'status'  => true,
                'message' => 'Monthly Comp-Off balance saved successfully.',
                'data'    => $this->compOffModel->find($recordId),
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

        return $this->respond([
            'status'  => true,
            'message' => 'Comp-Off record deleted.',
        ]);
    }
}
