<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;
use App\Models\DepartmentModel;
use App\Models\PayrollModel;

class PayrollReportController extends Controller
{
    public function create()
    {
        if (!can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden: You do not have permission to view payroll reports.');
        }

        $departmentModel = new DepartmentModel();
        $departments = $departmentModel->findAll();

        $userModel = new \App\Models\UserModel();
        // Fetch employees with role 'employee'
        $employees = $userModel->whereIn('role', ['hr', 'employee'])->findAll();

        return view('report/payrollReport',['departments'=>$departments,'employees'=>$employees]);
    }
public function fetchPayrollReport()
    {
        if (!can_view_salary()) {
            return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden: You do not have permission to view salary reports.']);
        }

        if ($this->request->isAJAX()) {
            $departmentId = $this->request->getVar('department_id');
            $employeeId   = $this->request->getVar('employee_id');
            $startDate    = $this->request->getVar('start_date');
            $endDate      = $this->request->getVar('end_date');
            $year         = $this->request->getVar('year');
            $month        = $this->request->getVar('month');

            $payrollModel = new PayrollModel();
            $reportData = $payrollModel->getPayrollReport($departmentId, $employeeId, $startDate, $endDate, $year, $month);

            // Include Direct Daily Payroll entries when not filtering by a specific department/employee
            if (empty($departmentId) && empty($employeeId)) {
                $directQuery = (new \App\Models\DirectDailyPayrollModel())
                    ->select("person_name as firstname, '' as lastname, 'Direct Daily Payroll' as department_name, calculated_amount as salary_amount, total_amount as net_salary, 0 as bonuses, 0 as tax_deduction, 0 as salary_deduction, 0 as pf_employee, 0 as pt_amount, 0 as basic_salary, 0 as hra, 0 as statutory_bonus, 'direct_daily' as salary_type, payment_date, month_year");
                if (!empty($startDate)) {
                    $directQuery->where('payment_date >=', $startDate);
                }
                if (!empty($endDate)) {
                    $directQuery->where('payment_date <=', $endDate);
                }
                if (!empty($year)) {
                    $directQuery->like('month_year', (string)$year, 'after');
                }
                if (!empty($month)) {
                    $directQuery->like('month_year', '-' . sprintf('%02d', (int)$month), 'before');
                }
                $directRows = $directQuery->orderBy('payment_date', 'DESC')->findAll();
                $reportData = array_merge($reportData, $directRows);
            }

            return $this->response->setJSON([
                'tableData' => $reportData,
                'csrfHash'  => csrf_hash()
            ]);
        }
    }

  
    }

