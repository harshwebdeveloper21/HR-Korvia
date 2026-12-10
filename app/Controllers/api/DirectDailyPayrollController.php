<?php

namespace App\Controllers\Api;

use App\Models\BranchModel;
use App\Models\DirectDailyPayrollModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class DirectDailyPayrollController extends ResourceController
{
    private DirectDailyPayrollModel $directPayrollModel;
    private AuthService $authService;

    public function __construct()
    {
        if (!function_exists('roundSalary') && is_file(APPPATH . 'Helpers/payroll_helper.php')) {
            require_once APPPATH . 'Helpers/payroll_helper.php';
        }
        $this->directPayrollModel = new DirectDailyPayrollModel();
        $this->authService        = new AuthService(service('request'));
    }

    private function checkPageAccess()
    {
        $role = strtolower((string) (session()->get('role') ?? ''));
        if (!in_array($role, ['admin', 'hr'], true) || !can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Access denied. You do not have permission to manage Direct Daily Payroll.');
        }
        return null;
    }

    private function checkApiAccess()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized: Token missing or invalid')];
        }
        if (!in_array(strtolower((string) ($user->role ?? '')), ['admin', 'hr'], true) || !can_view_salary(null, $user)) {
            return [null, $this->failForbidden('Forbidden: You do not have permission to manage Direct Daily Payroll.')];
        }
        return [$user, null];
    }

    /**
     * GET /direct-payroll
     */
    public function index()
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        $branches = (new BranchModel())->where('status', 'active')->findAll();

        return view('payroll/direct_daily_payroll', [
            'branches' => $branches,
        ]);
    }

    /**
     * GET /api/direct-payroll/list
     */
    public function list()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $month = trim((string) ($this->request->getGet('month') ?? ''));
        $db    = \Config\Database::connect();
        $builder = $db->table('direct_daily_payrolls ddp')
            ->select('ddp.*, b.name as branch_name')
            ->join('branches b', 'b.id = ddp.branch_id', 'left')
            ->orderBy('ddp.payment_date', 'DESC')
            ->orderBy('ddp.id', 'DESC');

        if ($month !== '') {
            $builder->where('ddp.month_year', $month);
        }

        $rows = $builder->get()->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => $rows,
        ]);
    }

    /**
     * POST /api/direct-payroll/save
     */
    public function save()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $personName    = trim((string) ($this->request->getPost('person_name') ?? ''));
        $paymentDate   = trim((string) ($this->request->getPost('payment_date') ?? ''));
        $dailyRate     = (float) ($this->request->getPost('daily_rate') ?? 0);
        $payableDays   = (float) ($this->request->getPost('payable_days') ?? 0);
        $paymentStatus = trim((string) ($this->request->getPost('payment_status') ?: 'Paid'));
        $remarks       = trim((string) ($this->request->getPost('remarks') ?? ''));
        $branchId      = (int) ($this->request->getPost('branch_id') ?? 0);

        if ($personName === '') {
            return $this->failValidationErrors(['person_name' => 'Person name is required.']);
        }
        if ($paymentDate === '' || !strtotime($paymentDate)) {
            return $this->failValidationErrors(['payment_date' => 'Valid payment date is required.']);
        }
        if ($dailyRate <= 0) {
            return $this->failValidationErrors(['daily_rate' => 'Daily rate must be greater than 0.']);
        }
        if ($payableDays <= 0) {
            return $this->failValidationErrors(['payable_days' => 'Payable days must be greater than 0.']);
        }

        if (!function_exists('roundSalary') && is_file(APPPATH . 'Helpers/payroll_helper.php')) {
            require_once APPPATH . 'Helpers/payroll_helper.php';
        }
        $calculatedAmount = round($dailyRate * $payableDays, 2);
        $roundedTotal     = (float) roundSalary($calculatedAmount);
        $monthYear        = date('Y-m', strtotime($paymentDate));

        $db = \Config\Database::connect();
        $db->transBegin();
        try {
            $id = (int) ($this->request->getPost('id') ?? 0);
            $payload = [
                'person_name'       => $personName,
                'payment_date'      => $paymentDate,
                'month_year'        => $monthYear,
                'daily_rate'        => $dailyRate,
                'payable_days'      => $payableDays,
                'calculated_amount' => $calculatedAmount,
                'total_amount'      => $roundedTotal,
                'payment_status'    => $paymentStatus,
                'remarks'           => $remarks,
                'branch_id'         => $branchId > 0 ? $branchId : null,
                'created_by'        => (int) ($user->sub ?? 0),
            ];

            if ($id > 0) {
                $this->directPayrollModel->update($id, $payload);
            } else {
                $id = (int) $this->directPayrollModel->insert($payload);
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Failed to save direct daily payroll.');
            }
            $db->transCommit();

            return $this->respond([
                'status'  => true,
                'message' => 'Direct Daily Payroll saved successfully.',
                'data'    => $this->directPayrollModel->find($id),
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->failServerError($e->getMessage());
        }
    }

    /**
     * DELETE /api/direct-payroll/delete/(:num)
     */
    public function delete($id = null)
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $record = $this->directPayrollModel->find((int) $id);
        if (!$record) {
            return $this->failNotFound('Direct daily payroll record not found.');
        }

        $this->directPayrollModel->delete((int) $id);

        return $this->respond([
            'status'  => true,
            'message' => 'Direct daily payroll record deleted.',
        ]);
    }
}
