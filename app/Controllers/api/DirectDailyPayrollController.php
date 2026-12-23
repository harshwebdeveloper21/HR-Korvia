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
        $user = $this->authService->check();
        if (!$user && function_exists('salary_resolve_acting_user')) {
            $user = salary_resolve_acting_user();
        }
        if (!$user) {
            return redirect()->to('/login');
        }
        $role = strtolower(trim((string) ($user->role ?? session()->get('role') ?? '')));
        if ($role === 'admin' || $role === 'super_admin' || can_view_salary(null, $user)) {
            return null;
        }
        return $this->response->setStatusCode(403)->setBody('Access denied. You do not have permission to manage Direct Daily Payroll.');
    }

    private function checkApiAccess()
    {
        $user = $this->authService->check();
        if (!$user && function_exists('salary_resolve_acting_user')) {
            $user = salary_resolve_acting_user();
        }
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized: Token missing or invalid')];
        }
        $role = strtolower(trim((string) ($user->role ?? '')));
        if ($role === 'admin' || $role === 'super_admin' || can_view_salary(null, $user)) {
            return [$user, null];
        }
        return [null, $this->failForbidden('Forbidden: You do not have permission to manage Direct Daily Payroll.')];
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
        $dailyRateRaw  = trim((string) ($this->request->getPost('daily_rate') ?? ''));
        $payableDaysRaw = trim((string) ($this->request->getPost('payable_days') ?? ''));
        $dailyRate     = is_numeric($dailyRateRaw) ? (float) $dailyRateRaw : 0.0;
        $payableDays   = is_numeric($payableDaysRaw) ? (float) $payableDaysRaw : 0.0;
        $paymentStatus = trim((string) ($this->request->getPost('payment_status') ?: 'Paid'));
        $remarks       = trim((string) ($this->request->getPost('remarks') ?? ''));
        $branchId      = (int) ($this->request->getPost('branch_id') ?? 0);

        $errors = [];
        if ($personName === '') {
            $errors['person_name'] = 'Person Name is required.';
        } elseif (mb_strlen($personName) < 2) {
            $errors['person_name'] = 'Person Name must be at least 2 characters.';
        }
        if ($paymentDate === '' || !strtotime($paymentDate)) {
            $errors['payment_date'] = 'Valid Payment Date is required.';
        }
        if ($dailyRateRaw === '' || !is_numeric($dailyRateRaw) || $dailyRate <= 0) {
            $errors['daily_rate'] = 'Daily Rate must be greater than 0.';
        }
        if ($payableDaysRaw === '' || !is_numeric($payableDaysRaw) || $payableDays < 0.5) {
            $errors['payable_days'] = 'Payable Days must be at least 0.5.';
        }
        if (!in_array($paymentStatus, ['Paid', 'Pending'], true)) {
            $errors['payment_status'] = 'Invalid Payment Status.';
        }

        if (!empty($errors)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => false,
                'message' => 'Please fix the highlighted errors.',
                'errors'  => $errors,
            ]);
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
