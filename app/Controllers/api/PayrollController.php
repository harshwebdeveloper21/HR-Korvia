<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use Dompdf\Dompdf;
use App\Models\AccountDetailModel;
use App\Models\PayrollModel;
use App\Models\UserInfoModel;
use App\Models\LeaveTypeModel;
use App\Models\LeaveModel;
use App\Models\CompanyLogoModel;
use App\Models\DepartmentModel;
use App\Models\DesignationModel;
use App\Models\OnboardingModel;
use App\Models\CompanyRulesModel;
use App\Models\AttendanceModel;
use App\Models\HolidayCalendarModel;
use App\Services\AuthService;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeLeaveModel;
use App\Models\EmployeeIncentiveModel;
use App\Traits\CompanyRuleTrait;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PayrollController extends ResourceController
{
    use CompanyRuleTrait;

    private $payrollModel;
    private $authService;

    public function __construct()
    {
        if (!function_exists('roundSalary') && is_file(APPPATH . 'Helpers/payroll_helper.php')) {
            require_once APPPATH . 'Helpers/payroll_helper.php';
        }
        \App\Models\EmployeeSalaryStructureModel::ensureSchemaColumns();
        PayrollModel::ensureStatutoryColumns();
        $this->payrollModel = new PayrollModel();
        $this->authService = new AuthService(service("request"));
    }

    public function page()
    {
        if (!can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Access denied: You do not have permission to view or add payroll.');
        }

        $userModel = new \App\Models\UserModel();
        $role = session()->get("role");

        if ($role === "admin") {
            $allowedRoles = ["hr", "branch_admin", "department_manager", "employee"];
        } elseif ($role === "hr") {
            $allowedRoles = ["branch_admin", "department_manager", "employee"];
        } else {
            $allowedRoles = [];
        }

        $reviewers = [];
        if (!empty($allowedRoles)) {
            $reviewers = $userModel
                ->select("users.*, user_info.employee_id as emp_code")
                ->join("user_info", "user_info.user_id = users.id", "left")
                ->where("users.is_deleted", 0)
                ->whereIn("users.role", $allowedRoles)
                ->where("(LOWER(user_info.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR user_info.status IS NULL)")
                ->orderBy("user_info.employee_id", "ASC")
                ->orderBy("users.username", "ASC")
                ->findAll();
        }
        $leaveTypeModel = new LeaveTypeModel();

        $leaveTypes = $leaveTypeModel->findAll();

        if (!class_exists(\App\Controllers\Api\SalaryStructureController::class, false)) {
            $sscFile = APPPATH . 'Controllers/api/SalaryStructureController.php';
            if (is_file($sscFile)) {
                require_once $sscFile;
            }
        }
        $formulaRules       = \App\Controllers\Api\SalaryStructureController::getActiveFormulaRules();
        $formulaAssumptions = \App\Controllers\Api\SalaryStructureController::getActiveAssumptionsList();

        return view("payroll/payroll", [
            "employees"          => $reviewers,
            "leaveTypes"         => $leaveTypes,
            "formulaRules"       => $formulaRules,
            "formulaAssumptions" => $formulaAssumptions,
        ]);
    }

    public function display()
    {
        return view("payroll/view");
    }

    // GET: List payroll details for all users
    public function index()
    {
        $user = $this->authService->check();
        $payroll = $this->payrollModel->findAll();
        $salaryKeys = ['salary_amount', 'net_salary', 'tax_deduction', 'salary_deduction', 'overtime_pay', 'bonuses', 'incentive_amount', 'pf_employee', 'pf_employer', 'esic_employee', 'esic_employer', 'professional_tax', 'adjustment_amount'];
        foreach ($payroll as &$rec) {
            $rec = mask_salary_fields($rec, $salaryKeys, (int) ($rec['user_id'] ?? 0), $user);
        }
        unset($rec);
        return $this->response->setJSON([
            "status" => "success",
            "data" => $payroll,
        ]);
    }

    public function getSalary()
    {
        $userId = $this->request->getGet("user_id");
        if (!can_view_salary($userId ? (int) $userId : null)) {
            return $this->failForbidden("Forbidden: You do not have permission to view salary.");
        }
        $monthYear = $this->request->getGet("month_year"); // format: YYYY-MM

        $userModel = new UserInfoModel();
        $accountModel = new AccountDetailModel();
        $companyRulesModel = new CompanyRulesModel();

        $user = $userModel->where("user_id", $userId)->first();
        $account = $accountModel->where("user_id", $userId)->first();
        $company_rules = $this->resolveRulesForUser((int) $userId);

        // Determine which salary was active for the given month
        $effectiveSalary = (float)($user["salary"] ?? 0);

        if (!empty($monthYear)) {
            // Parse the payroll month: use the last day of the month as the cutoff
            $payrollMonthEnd = date('Y-m-t', strtotime($monthYear . '-01'));

            // Fetch increment history ordered by effective_from_date DESC
            $db = \Config\Database::connect();
            $incrementHistory = $db->table('salary_increment_history')
                ->where('employee_id', $userId)
                ->orderBy('effective_from_date', 'DESC')
                ->get()
                ->getResultArray();

            if (!empty($incrementHistory)) {
                // Find the most recent increment whose effective_from_date <= last day of payroll month
                $salaryForMonth = null;
                $matchedLatest = false;
                foreach ($incrementHistory as $idx => $record) {
                    if ($record['effective_from_date'] <= $payrollMonthEnd) {
                        $salaryForMonth = (float)$record['new_salary'];
                        $matchedLatest = ($idx === 0);
                        break;
                    }
                }

                if ($salaryForMonth !== null) {
                    // If the latest increment is active for this month, prefer user_info.salary
                    // when the employee's salary was edited directly after the increment.
                    if (!($matchedLatest && $effectiveSalary > 0 && abs($effectiveSalary - $salaryForMonth) > 0.001)) {
                        $effectiveSalary = $salaryForMonth;
                    }
                } else {
                    // All increments are after this payroll month — use the oldest previous_salary
                    $oldest = end($incrementHistory);
                    $effectiveSalary = (float)($oldest['previous_salary'] ?? $effectiveSalary);
                }
            }
        }

        $incentiveAmount = !empty($monthYear)
            ? $this->getEmployeeMonthlyIncentive((int) $userId, (string) $monthYear)
            : 0.0;

        return $this->response->setJSON([
            "salary"           => $effectiveSalary,
            "incentive_amount" => round($incentiveAmount, 0),
            "tax"              => $company_rules["tax"] ?? 0,
            "salary_above_tax" => $company_rules["salary_above_tax"] ?? 0,
            "acc_number"       => $account["acc_number"] ?? "",
            "bank_name"        => $account["bank_name"] ?? "",
            "ifsc_code"        => $account["ifsc_code"] ?? "",
            "acc_in_name"      => $account["acc_in_name"] ?? "",
            "branch_name"      => $account["branch_name"] ?? "",
            "branch_code"      => $account["branch_code"] ?? "",
            "company_rules"    => $company_rules,
        ]);
    }

    public function create()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        if (!in_array($user->role, ["admin", "hr"]) || !can_view_salary(null, $user)) {
            return $this->failForbidden(
                "Forbidden: You do not have access to this resource",
            );
        }

        $data = $this->request->getPost();

        $userId = $data["user_id"] ?? null;
        $paymentDate = $data["payment_date"] ?? null;

        if (!empty($data["month_year"]) && preg_match('/^\d{4}-\d{2}$/', (string) $data["month_year"])) {
            $monthYear = (string) $data["month_year"];
        } elseif (!empty($paymentDate) && strtotime($paymentDate)) {
            $monthYear = date("Y-m", strtotime($paymentDate));
        } else {
            $monthYear = date("Y-m");
        }
        $existingPayroll = $this->payrollModel
            ->where("user_id", $userId)
            ->where("month_year", $monthYear)
            ->first();

        if ($existingPayroll) {
            return $this->respond(
                [
                    "status" => "error",
                    "message" =>
                        "This Employee Payroll record already exists for this month.",
                ],
                400,
            );
        }
        $validationRules = [
            "user_id" => [
                "rules" => "required|integer",
                "errors" => [
                    "required" => "Employee field is required.",
                    "integer" => "Employee ID must be a valid number.",
                ],
            ],
            "salary_amount" => [
                "rules" => "required|decimal",
                "errors" => [
                    "required" => "Salary Amount field is required.",
                    "decimal" => "Salary Amount must be a valid decimal value.",
                ],
            ],
            "net_salary" => [
                "rules" => "required|decimal",
                "errors" => [
                    "required" => "Net Salary field is required.",
                    "decimal" => "Net Salary must be a valid decimal value.",
                ],
            ],
            "payment_date" => [
                "rules" => "permit_empty|valid_date",
                "errors" => [
                    "required" => "Payment Date field is required.",
                    "valid_date" =>
                        "Please enter a valid date format (YYYY-MM-DD).",
                ],
            ],
            "payment_status" => [
                "rules" => "permit_empty|string",
                "errors" => [
                    "required" => "Payment Status field is required.",
                    "string" => "Payment Status must be a valid string.",
                ],
            ],
            "month_year" => [
                "rules" => 'required|regex_match[/^\d{4}-(0[1-9]|1[0-2])$/]',
                "errors" => [
                    "required" => "Month & Year field is required.",
                    "regex_match" =>
                        "Month & Year must be in YYYY-MM format (e.g., 2025-04).",
                ],
            ],
        ];

        if (!$this->validate($validationRules)) {
            return $this->respond(
                [
                    "status" => "error",
                    "message" => $this->validator->getErrors(),
                ],
                400,
            );
        }
        $data["created_by"] = $user->sub;
        $data["total_half_day"] = $data["total_halfday_leaves"] ?? 0;

        $overrideGroupId     = !empty($data["salary_group_id"]) ? (int) $data["salary_group_id"] : null;
        $overrideSalaryType  = !empty($data["salary_type"]) ? (string) $data["salary_type"] : null;
        $overrideFormulaMode = !empty($data["formula_mode"]) ? (string) $data["formula_mode"] : null;
        $overrideEsicMode    = !empty($data["esic_mode"]) ? (string) $data["esic_mode"] : null;
        $statutory           = $this->resolveStatutoryForEmployee(
            (int) $data["user_id"],
            (float) ($data["salary_amount"] ?? 0),
            $overrideGroupId,
            $overrideSalaryType,
            $overrideFormulaMode,
            $overrideEsicMode
        );
        $data["salary_group_id"]              = $statutory["salary_group_id"];
        $data["salary_type"]                  = $statutory["salary_type"] ?: ($data["payroll_type"] ?? "monthly_per_day");
        $data["formula_mode"]                 = $statutory["formula_mode"];
        $data["esic_mode"]                    = $statutory["esic_mode"];
        $data["basic_salary"]                 = isset($data["basic_salary"]) && $data["basic_salary"] !== "" ? (float) $data["basic_salary"] : (float) ($statutory["basic_salary"] ?? 0);
        $data["hra"]                          = isset($data["hra"]) && $data["hra"] !== "" ? (float) $data["hra"] : (float) ($statutory["hra"] ?? 0);
        $data["statutory_bonus"]              = isset($data["statutory_bonus"]) && $data["statutory_bonus"] !== "" ? (float) $data["statutory_bonus"] : (float) ($statutory["statutory_bonus"] ?? 0);
        $data["other_allowance"]              = isset($data["other_allowance"]) && $data["other_allowance"] !== "" ? (float) $data["other_allowance"] : (float) ($statutory["other_allowance"] ?? 0);
        $data["pf_employee"]                  = isset($data["pf_employee"]) && $data["pf_employee"] !== "" ? (float) $data["pf_employee"] : (float) ($statutory["pf_employee"] ?? 0);
        $data["pf_employer"]                  = isset($data["pf_employer"]) && $data["pf_employer"] !== "" ? (float) $data["pf_employer"] : (float) ($statutory["pf_employer"] ?? 0);
        $data["esic_employee"]                = isset($data["esic_employee"]) && $data["esic_employee"] !== "" ? (float) $data["esic_employee"] : (float) ($statutory["esic_employee"] ?? 0);
        $data["esic_employer"]                = isset($data["esic_employer"]) && $data["esic_employer"] !== "" ? (float) $data["esic_employer"] : (float) ($statutory["esic_employer"] ?? 0);
        $data["pt_amount"]                    = isset($data["pt_amount"]) && $data["pt_amount"] !== "" ? (float) $data["pt_amount"] : (float) ($statutory["pt_amount"] ?? 0);
        $data["total_employee_deductions"]    = isset($data["total_employee_deductions"]) && $data["total_employee_deductions"] !== "" ? (float) $data["total_employee_deductions"] : (float) ($statutory["total_employee_deductions"] ?? 0);
        $data["total_employer_contributions"] = isset($data["total_employer_contributions"]) && $data["total_employer_contributions"] !== "" ? (float) $data["total_employer_contributions"] : (float) ($statutory["total_employer_contributions"] ?? 0);
        $data["company_ctc"]                  = isset($data["company_ctc"]) && $data["company_ctc"] !== "" ? (float) $data["company_ctc"] : (float) ($statutory["company_ctc"] ?? 0);
        $data["annual_company_ctc"]           = isset($data["annual_company_ctc"]) && $data["annual_company_ctc"] !== "" ? (float) $data["annual_company_ctc"] : (float) ($statutory["annual_company_ctc"] ?? 0);

        $monthlyIncentive = round($this->getEmployeeMonthlyIncentive((int) $data["user_id"], (string) $data["month_year"]), 0);
        if (!isset($data["incentive_amount"]) || $data["incentive_amount"] === "") {
            $data["incentive_amount"] = $monthlyIncentive;
            $data["net_salary"] = roundSalary((float) $data["net_salary"] + $monthlyIncentive);
        } else {
            $data["incentive_amount"] = round((float) $data["incentive_amount"], 0);
            $data["net_salary"] = roundSalary((float) $data["net_salary"]);
        }

        if ($this->payrollModel->insert($data)) {
            $payrollId = $this->payrollModel->insertID(); // ✅ Get the last inserted ID

            if ($payrollId) {
                // Notify Admin, HR, and the specific Employee
                $notificationModel = new \App\Models\NotificationModel();
                $userModel = new \App\Models\UserModel();
                $employee = $userModel->find($data["user_id"]);
                $sender = $userModel->find($user->sub);

                $recipients = $userModel
                    ->whereIn("role", ["admin", "hr"])
                    ->orWhere("id", $data["user_id"]) // Include employee
                    ->findAll();

                foreach ($recipients as $recipient) {
                    $notificationModel->insert([
                        "sender_id" => $user->sub,
                        "recipient_id" => $recipient["id"],
                        "data" => json_encode([
                            "type" => "payroll",
                            "username" => $sender["username"],
                            "employee" => $employee["username"],
                            "user_id" => $data["user_id"],
                            "message" =>
                                "Payroll processed for " .
                                $employee["username"] .
                                " on " .
                                date(
                                    "M d, Y",
                                    strtotime($data["payment_date"]),
                                ),
                        ]),
                        "is_read" => 0,
                    ]);
                }
            }

            return $this->respond(
                [
                    "status" => "success",
                    "message" => "Payroll record added successfully",
                    "data" => $this->payrollModel->find(
                        $this->payrollModel->insertID(),
                    ),
                ],
                201,
            );
        }

        return $this->respond(
            ["status" => "error", "message" => "Failed to add payroll record"],
            500,
        );
    }

    // Get All Payroll Records (Admin & HR Only)
    // public function getAll()
    // {
    //     $user = $this->authService->check();
    //     if (!$user) {
    //         return $this->failUnauthorized(
    //             "Unauthorized: Token missing or invalid",
    //         );
    //     }

    //     // Get month filter from query params
    //     $month = $this->request->getGet("month");

    //     $this->payrollModel
    //         ->select(
    //             "payroll.id, payroll.user_id as employee_id, payroll.salary_amount, payroll.month_year, payroll.net_salary, payroll.payment_date, payroll.created_at, user_info.profile_image, users.username",
    //         )
    //         ->join("users", "users.id = payroll.user_id")
    //         ->join("user_info", "user_info.user_id = payroll.user_id");

    //     // Apply month filter if provided
    //     if ($month) {
    //         $this->payrollModel->where("payroll.month_year", $month);
    //     }

    //     // Role-based filtering
    //     if ($user->role === "admin") {
    //         // Admin can see all records (no filter)
    //         $records = $this->payrollModel
    //             ->orderBy("created_at", "DESC")
    //             ->findAll();
    //     } elseif ($user->role === "hr") {
    //         // HR can only see employee records (exclude admin & HR)
    //         $records = $this->payrollModel
    //             ->where("users.role", "employee")
    //             ->orderBy("created_at", "DESC")
    //             ->findAll();
    //     } elseif ($user->role === "employee") {
    //         // Employee can only see their own records
    //         $records = $this->payrollModel
    //             ->where("payroll.user_id", $user->sub)
    //             ->orderBy("created_at", "DESC")
    //             ->findAll();
    //     } else {
    //         return $this->failForbidden("Forbidden: Unauthorized role");
    //     }

    //     return $this->respond(["status" => "success", "data" => $records]);
    // }

    public function getAll()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        // Get month filter from query params
        $month = $this->request->getGet("month");

        $this->payrollModel
            ->select(
                "payroll.id, payroll.user_id as employee_id, payroll.salary_amount, payroll.month_year, payroll.net_salary, payroll.payment_date, payroll.created_at, payroll.total_leaves, payroll.total_half_day, payroll.used_paid_leaves, payroll.used_sick_leaves, payroll.tax_deduction, payroll.salary_deduction, payroll.remaining_paid_leaves, payroll.remaining_sick_leaves, payroll.overtime_pay, payroll.total_overtime_hours, user_info.profile_image, users.username, employee_leaves.casual_leave",
            )
            ->join("users", "users.id = payroll.user_id", "left")
            ->join("user_info", "user_info.user_id = payroll.user_id", "left")
            ->join("employee_leaves", "employee_leaves.employee_id = payroll.user_id", "left");

        // Apply month filter if provided
        if ($month) {
            $this->payrollModel->where("payroll.month_year", $month);
        }

        // Role-based filtering
        if ($user->role === "admin") {
            // Admin can see all records (no filter)
            $records = $this->payrollModel
                ->orderBy("users.username", "ASC")
                ->findAll();
        } elseif ($user->role === "hr") {
            // HR can see employee records and their own records
            $records = $this->payrollModel
                ->groupStart()
                    ->where("users.role", "employee")
                    ->orWhere("payroll.user_id", $user->sub)
                ->groupEnd()
                ->orderBy("users.username", "ASC")
                ->findAll();
        } elseif ($user->role === "employee") {
            // Employee can only see their own records
            $records = $this->payrollModel
                ->where("payroll.user_id", $user->sub)
                ->orderBy("users.username", "ASC")
                ->findAll();
        } else {
            return $this->failForbidden("Forbidden: Unauthorized role");
        }

        $salaryKeys = ['salary_amount', 'net_salary', 'tax_deduction', 'salary_deduction', 'overtime_pay', 'bonuses', 'incentive_amount'];
        foreach ($records as &$rec) {
            $rec = mask_salary_fields($rec, $salaryKeys, (int) ($rec['employee_id'] ?? 0), $user);
        }
        unset($rec);

        return $this->respond(["status" => "success", "data" => $records]);
    }
    // Get Payroll Records for a Specific Employee (Employee-Specific Access)
    public function getByEmployee($employeeId = null)
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        // Employees can only view their own payroll records
        if ($user->role === "employee" && $user->sub !== $employeeId) {
            return $this->failForbidden(
                "Forbidden: You can only access your own performance records",
            );
        }

        $records = $this->payrollModel->where("id", $employeeId)->findAll();
        $salaryKeys = ['salary_amount', 'net_salary', 'tax_deduction', 'salary_deduction', 'overtime_pay', 'bonuses', 'incentive_amount'];
        foreach ($records as &$rec) {
            $rec = mask_salary_fields($rec, $salaryKeys, (int) ($rec['employee_id'] ?? 0), $user);
        }
        unset($rec);

        return $this->respond(["status" => "success", "data" => $records]);
    }

    // Update Payroll Record (Admin & HR Only)
    public function update($id = null)
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        if (!in_array($user->role, ["admin", "hr"]) || !can_view_salary(null, $user)) {
            return $this->failForbidden(
                "Forbidden: You do not have access to this resource",
            );
        }

        // Check if payroll record exists
        $existingPayroll = $this->payrollModel->find($id);
        if (!$existingPayroll) {
            return $this->respond(
                ["status" => "error", "message" => "Payroll record not found"],
                404,
            );
        }

        $data = $this->request->getPost();

        // Validation with custom error messages
        $validationRules = [
            "salary_amount" => [
                "rules" => "required|decimal",
                "errors" => [
                    "required" => "Salary Amount is required.",
                    "decimal" => "Salary Amount must be a valid decimal value.",
                ],
            ],
            "tax_deduction" => [
                // permit_empty so a 0 value (or missing field) passes cleanly
                "rules" => "permit_empty|decimal",
                "errors" => [
                    "decimal" => "Tax Deduction must be a valid decimal value.",
                ],
            ],
            // "bonuses" is intentionally omitted — the field is not rendered in the
            // Edit Payroll form, so requiring it always caused a 400 Bad Request.
            "net_salary" => [
                "rules" => "required|decimal",
                "errors" => [
                    "required" => "Net Salary is required.",
                    "decimal" => "Net Salary must be a valid decimal value.",
                ],
            ],
            "payment_date" => [
                "rules" => "permit_empty|valid_date",
                "errors" => [
                    "required" => "Payment Date is required.",
                    "valid_date" =>
                        "Please enter a valid date format (YYYY-MM-DD).",
                ],
            ],
            "payment_status" => [
                "rules" => "permit_empty|string",
                "errors" => [
                    "required" => "Payment Status is required.",
                    "string" => "Payment Status must be a valid string.",
                ],
            ],
            "month_year" => [
                "rules" => 'required|regex_match[/^\d{4}-(0[1-9]|1[0-2])$/]',
                "errors" => [
                    "required" => "Month & Year is required.",
                    "regex_match" =>
                        "Month & Year must be in YYYY-MM format (e.g., 2025-04).",
                ],
            ],
        ];

        if (!$this->validate($validationRules)) {
            return $this->respond(
                [
                    "status" => "error",
                    "message" => $this->validator->getErrors(),
                ],
                400,
            );
        }

        // Map total_halfday_leaves to total_half_day (consistent with create method)
        if (isset($data["total_halfday_leaves"])) {
            $data["total_half_day"] = $data["total_halfday_leaves"];
            unset($data["total_halfday_leaves"]);
        }

        if (isset($data["tax_deduction"]) && $data["tax_deduction"] !== "" && !isset($data["pt_amount"])) {
            $data["pt_amount"] = (float) $data["tax_deduction"];
        }

        // Remove fields that shouldn't be updated
        unset($data["id"]);
        unset($data["created_by"]);
        unset($data["created_at"]);

        // Update the record
        if ($this->payrollModel->update($id, $data)) {
            return $this->respond([
                "status" => "success",
                "message" => "Payroll record updated successfully",
                "data" => $this->payrollModel->find($id),
            ]);
        }

        return $this->respond(
            [
                "status" => "error",
                "message" => "Failed to update payroll record",
            ],
            500,
        );
    }

    // Delete Payroll Record (Admin Only)
    public function delete($id = null)
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        if (!in_array($user->role, ["admin", "hr"]) || !can_view_salary(null, $user)) {
            return $this->failForbidden(
                "Forbidden: Only Admin and HR can delete payroll records",
            );
        }

        if ($this->payrollModel->delete($id)) {
            return $this->respond([
                "status" => "success",
                "message" => "Payroll record deleted successfully",
            ]);
        }

        return $this->respond(
            [
                "status" => "error",
                "message" => "Failed to delete payroll record",
            ],
            500,
        );
    }

    public function profilePage()
    {
        return view("payroll/profile");
    }

    public function getProfile($id = null)
    {
        $user = $this->authService->check();
        $companyRulesModel = new CompanyRulesModel();
        $company_rules = $companyRulesModel->first() ?? [];

        $salary_above_tax = $company_rules["salary_above_tax"] ?? 0;
        $tax = $company_rules["tax"] ?? 0;
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        // Fetch payroll details along with user and designation info
        $record = $this->payrollModel
            ->select(
                "payroll.*,payroll.salary_amount, users.username as employee_name, user_info.profile_image, user_info.firstname, user_info.lastname, user_info.email, user_info.employee_id,leave_type.leave_type, designation.designation_name as designation, department.department_name as department",
            )
            ->join("users", "users.id = payroll.user_id", "left")
            ->join("leave_type", "leave_type.id = payroll.leave_type", "left")
            ->join("user_info", "user_info.user_id = users.id", "left")
            ->join("designation", "designation.id = user_info.designation_id", "left")
            ->join("department", "department.id = user_info.department_id", "left")
            ->where("payroll.id", $id)
            ->first();

        if (!$record) {
            return $this->failNotFound("Payroll record not found");
        }

        if (!can_view_salary((int) ($record['user_id'] ?? 0), $user)) {
            $record = mask_salary_fields($record, ['salary_amount', 'net_salary', 'tax_deduction', 'salary_deduction', 'overtime_pay', 'bonuses', 'incentive_amount', 'adjustment_amount'], (int) ($record['user_id'] ?? 0), $user);
        }

        $workingDays = 'N/A';
        $unpaidLeaves = 0;
        $monthYear = is_array($record) ? ($record['month_year'] ?? '') : ($record->month_year ?? '');
        
        // Calculate working days dynamically
        if (!empty($monthYear)) {
            $parts = explode('-', $monthYear);
            if (count($parts) === 2) {
                $year = (int)$parts[0];
                $monthNum = (int)$parts[1];
                
                $holidayModel = new \App\Models\HolidayCalendarModel();
                $holidayRows = $holidayModel
                    ->where("MONTH(holiday_date)", $monthNum)
                    ->where("YEAR(holiday_date)", $year)
                    ->findAll();
                $holidayDates = array_column($holidayRows, "holiday_date");
                
                $workingDaysData = $this->getWorkingDaysData($monthNum, $year, $company_rules, $holidayDates);
                $workingDays = $workingDaysData['working_days'] ?? 'N/A';
            }
        }

        // Calculate unpaid leaves dynamically
        $totalLeaves = (float)(is_array($record) ? ($record["total_leaves"] ?? 0) : ($record->total_leaves ?? 0));
        $usedPaidLeaves = (float)(is_array($record) ? ($record["used_paid_leaves"] ?? 0) : ($record->used_paid_leaves ?? 0));
        $usedSickLeaves = (float)(is_array($record) ? ($record["used_sick_leaves"] ?? 0) : ($record->used_sick_leaves ?? 0));
        $halfDaysCount = (float)(is_array($record) ? ($record["total_half_day"] ?? 0) : ($record->total_half_day ?? 0));
        $unpaidLeaves = max($totalLeaves + ($halfDaysCount * 0.5) - $usedPaidLeaves - $usedSickLeaves, 0);

        $userIdForProfile = (int) (is_array($record) ? ($record['user_id'] ?? 0) : ($record->user_id ?? 0));
        $salaryForProfile = (float) (is_array($record) ? ($record['salary_amount'] ?? 0) : ($record->salary_amount ?? 0));
        $statutoryProfile = $userIdForProfile > 0
            ? $this->resolveStatutoryForEmployee($userIdForProfile, $salaryForProfile)
            : [];
        $groupLabel = 'N/A';
        if (!empty($statutoryProfile['salary_group_id'])) {
            $grp = (new \App\Models\SalaryGroupModel())->find((int) $statutoryProfile['salary_group_id']);
            if ($grp) {
                $groupLabel = $grp['group_name'] ?? 'N/A';
            }
        }
        $remainingLeaveBal = $userIdForProfile > 0
            ? calculateRemainingLeaveBalance(DEFAULT_TOTAL_LEAVE_BALANCE, $totalLeaves)
            : 'N/A';

        if (is_array($record)) {
            $record['working_days']            = $workingDays;
            $record['unpaid_leaves']           = $unpaidLeaves;
            $record['basic_salary']            = $record['basic_salary'] ?? ($statutoryProfile['basic_salary'] ?? 0);
            $record['hra']                     = $record['hra'] ?? ($statutoryProfile['hra'] ?? 0);
            $record['statutory_bonus']         = $record['statutory_bonus'] ?? ($statutoryProfile['statutory_bonus'] ?? 0);
            $record['pf_employee']             = $record['pf_employee'] ?? ($statutoryProfile['pf_employee'] ?? 0);
            $record['pf_employer']             = $record['pf_employer'] ?? ($statutoryProfile['pf_employer'] ?? 0);
            $record['pt_amount']               = $record['pt_amount'] ?? ($statutoryProfile['pt_amount'] ?? 0);
            $record['salary_group_name']       = $groupLabel;
            $record['remaining_leave_balance'] = $remainingLeaveBal;
        } else {
            $record->working_days            = $workingDays;
            $record->unpaid_leaves           = $unpaidLeaves;
            $record->basic_salary            = $record->basic_salary ?? ($statutoryProfile['basic_salary'] ?? 0);
            $record->hra                     = $record->hra ?? ($statutoryProfile['hra'] ?? 0);
            $record->statutory_bonus         = $record->statutory_bonus ?? ($statutoryProfile['statutory_bonus'] ?? 0);
            $record->pf_employee             = $record->pf_employee ?? ($statutoryProfile['pf_employee'] ?? 0);
            $record->pf_employer             = $record->pf_employer ?? ($statutoryProfile['pf_employer'] ?? 0);
            $record->pt_amount               = $record->pt_amount ?? ($statutoryProfile['pt_amount'] ?? 0);
            $record->salary_group_name       = $groupLabel;
            $record->remaining_leave_balance = $remainingLeaveBal;
        }

        return $this->respond([
            "status" => "success",
            "data" => $record,
            "salary_above_tax" => $salary_above_tax,
            "tax" => $tax,
        ]);
    }

    public function getMonthLeaves()
    {
        $userId = $this->request->getPost("user_id");
        $month = (int) $this->request->getPost("month");
        $year = (int) $this->request->getPost("year");

        if (!$userId || $month < 1 || $month > 12 || $year < 2000) {
            return $this->response->setJSON([
                "status" => "error",
                "message" => "Invalid input data",
            ]);
        }

        $leaveModel = new LeaveModel();
        $attendanceModel = new AttendanceModel();

        $startOfMonth =
            "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01";
        $endOfMonth = date("Y-m-t", strtotime($startOfMonth));

        $companyRulesModel = new CompanyRulesModel();
        $leaveModel = new LeaveModel();

        $rules = $this->resolveRulesForUser((int) $userId);

        $holidayCalendarModel = new HolidayCalendarModel();
        $holidayRows = $holidayCalendarModel
            ->where("holiday_date >=", $startOfMonth)
            ->where("holiday_date <=", $endOfMonth)
            ->findAll();
        $holidayDates = array_column($holidayRows, "holiday_date");

        $totalLeaveDaysInMonth = $this->countMonthlyLeaves(
            $userId,
            "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT),
            $rules,
            $leaveModel,
            $holidayDates,
        );

        // Half-day leaves from attendance – exclude Saturdays that are company-wide
        // scheduled half-days (saturday_half_day_enabled). Those are not employee-specific
        // absences and must not inflate the deduction count.
        $satHalfDayDates = $this->getSaturdayHalfDayDates($month, $year, $rules);
        $halfDayRows = $attendanceModel
            ->where("user_id", $userId)
            ->whereIn("status", ["half-day", "half_day", "half day"])
            ->where("date >=", $startOfMonth)
            ->where("date <=", $endOfMonth)
            ->findAll();
        $halfDays = 0;
        foreach ($halfDayRows as $hdRow) {
            $dateKey = substr($hdRow["date"], 0, 10);
            if (!isset($satHalfDayDates[$dateKey]) && !$this->isWeekOffDay($dateKey, $rules)) {
                $halfDays++;
            }
        }
       
        return $this->response->setJSON([
            "status" => "success",
            "total_leaves" => $totalLeaveDaysInMonth,
            "total_half_day_leaves" => $halfDays,
        ]);
    }

    public function getWorkedHours()
    {
        $userId = $this->request->getPost("user_id");
        $month = (int) $this->request->getPost("month");
        $year = (int) $this->request->getPost("year");

        if (!$userId || $month < 1 || $month > 12 || $year < 2000) {
            return $this->response->setJSON([
                "status" => "error",
                "message" => "Invalid input data",
            ]);
        }

        $attendanceModel = new AttendanceModel();

        $startOfMonth =
            "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01";
        $endOfMonth = date("Y-m-t", strtotime($startOfMonth));

        // Convert TIME to seconds and sum
        $result = $attendanceModel
            ->select(
                "
                SUM(TIME_TO_SEC(work_hours)) AS work_seconds,
                SUM(TIME_TO_SEC(overtime)) AS overtime_seconds
            ",
            )
            ->where("user_id", $userId)
            ->where("date >=", $startOfMonth)
            ->where("date <=", $endOfMonth)
            ->first();

        $totalSeconds =
            ($result["work_seconds"] ?? 0) + ($result["overtime_seconds"] ?? 0);

        // Convert seconds → hours (decimal)
        $totalHours = round($totalSeconds / 3600, 2);
        $overtimeHours = round(($result["overtime_seconds"] ?? 0) / 3600, 2);

        return $this->response->setJSON([
            "status" => "success",
            "total_worked_hours" => $totalHours,
            "total_overtime_hours" => $overtimeHours,
            "total_worked_time" => gmdate("H:i:s", $totalSeconds),
        ]);
    }
    /**
     * Get working days for a month (same logic as group salary-details: holidays and Sundays excluded).
     */
    public function getWorkingDays()
    {
        $month = (int) $this->request->getPost("month");
        $year = (int) $this->request->getPost("year");
        $userIdRaw = $this->request->getPost("user_id");
        $userId = ($userIdRaw !== null && $userIdRaw !== '' && (int) $userIdRaw > 0) ? (int) $userIdRaw : null;

        if ($month < 1 || $month > 12 || $year < 2000) {
            return $this->response->setJSON([
                "status" => "error",
                "message" => "Invalid month/year",
            ]);
        }

        $companyRulesModel = new CompanyRulesModel();
        $holidayCalendarModel = new HolidayCalendarModel();
        $rules = $this->resolveRulesForUser($userId);

        $startOfMonth = sprintf("%04d-%02d-01", $year, $month);
        $endOfMonth = date("Y-m-t", strtotime($startOfMonth));
        $holidayRows = $holidayCalendarModel
            ->where("holiday_date >=", $startOfMonth)
            ->where("holiday_date <=", $endOfMonth)
            ->findAll();
        $holidayDates = array_column($holidayRows, "holiday_date");

        $workingDaysData = $this->getWorkingDaysData($month, $year, $rules, $holidayDates);
        $workingDays = $workingDaysData["working_days"];
        $daysInMonth = $workingDaysData["total_days"];
        $sundays = $workingDaysData["sundays"];
        $saturdays = $workingDaysData["saturdays"];

        return $this->response->setJSON([
            "status" => "success",
            "working_days" => max($workingDays, 1),
            "total_days" => $daysInMonth,
            "sundays" => $sundays,
            "saturdays" => $saturdays,
        ]);
    }

    public function calculatePayroll()
    {
        $userId = $this->request->getPost("user_id");
        $authUser = $this->authService->check();
        if (!$authUser || !can_view_salary((int) $userId, $authUser)) {
            return $this->failForbidden("Forbidden: You do not have permission to view salary details.");
        }
        $month = (int) $this->request->getPost("month");
        $year = (int) $this->request->getPost("year");
        $payrollType = $this->request->getPost("payroll_type");
        $baseSalary = (float) $this->request->getPost("salary_amount");
        $usedPaidLeaves =
            (float) ($this->request->getPost("usedPaidLeaves") ?? 0);

        $companyRulesModel = new CompanyRulesModel();
        $attendanceModel = new AttendanceModel();
        $leaveModel = new LeaveModel();
        $holidayCalendarModel = new HolidayCalendarModel();

        $rules = $this->resolveRulesForUser((int) $userId);

        $startOfMonth =
            "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01";
        $endOfMonth = date("Y-m-t", strtotime($startOfMonth));

        $holidayRows = $holidayCalendarModel
            ->where("holiday_date >=", $startOfMonth)
            ->where("holiday_date <=", $endOfMonth)
            ->findAll();
        $holidayDates = array_column($holidayRows, "holiday_date");

        $workingDaysData = $this->getWorkingDaysData($month, $year, $rules, $holidayDates);
        $workingDays = $workingDaysData["working_days"];

        $totalLeavesInput = $this->request->getPost("total_leaves");
        if ($totalLeavesInput !== null) {
            $totalLeaves = (float) $totalLeavesInput;
        } else {
            $totalLeaves = $this->countMonthlyLeaves(
                $userId,
                "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT),
                $rules,
                $leaveModel,
                $holidayDates,
            );
        }

        // Half-days – fetch rows so we can base deduction on missing hours (using gross worked time).
        $halfDayRows = $attendanceModel
            ->select("work_hours, date, status, check_in_time, check_out_time")
            ->where("user_id", $userId)
            ->whereIn("status", ["half-day", "half_day", "half day"])
            ->where("date >=", $startOfMonth)
            ->where("date <=", $endOfMonth)
            ->findAll();

        // Exclude Saturdays that are company-wide scheduled half-days; they are not
        // employee-specific absences and must not inflate the deduction count.
        // Also exclude any week-off days (Sundays and Week-off Saturdays).
        $satHalfDayDatesCalc = $this->getSaturdayHalfDayDates($month, $year, $rules);
        $halfDayRows = array_values(array_filter($halfDayRows, function ($r) use ($satHalfDayDatesCalc, $rules) {
            $dateKey = substr($r['date'], 0, 10);
            return !isset($satHalfDayDatesCalc[$dateKey]) && !$this->isWeekOffDay($dateKey, $rules);
        }));

        $fullDayHoursRule = isset($rules["working_hours_per_day"])
            ? (float) $rules["working_hours_per_day"]
            : 8.0;

        $halfDaysInput = $this->request->getPost("total_halfday_leaves");
        if ($halfDaysInput !== null) {
            $halfDays = (float) $halfDaysInput;
        } else {
            $halfDays = 0;
            foreach ($halfDayRows as $row) {
                // Use gross worked hours from check-in/out to decide if it is truly a half‑day.
                $displayWorkedSeconds = 0;
                if (!empty($row["check_in_time"]) && !empty($row["check_out_time"])) {
                    $inTs = strtotime($row["date"] . " " . $row["check_in_time"]);
                    $outTs = strtotime($row["date"] . " " . $row["check_out_time"]);
                    if ($outTs > $inTs) {
                        $displayWorkedSeconds = $outTs - $inTs;
                    }
                }
                $displayWorkedHours = $displayWorkedSeconds / 3600;

                // Count as half‑day only when gross worked hours are clearly below a full day
                if ($displayWorkedHours + 0.01 < $fullDayHoursRule) {
                    $halfDays++;
                }
            }
        }

        // Calculate how paid leave covers full days and half days
        // If usedPaidLeaves = 1.5, it means 1 full day + 1 half day (0.5)
        $fullDaysCoveredByPaidLeave = min(floor($usedPaidLeaves), $totalLeaves);
        $halfDaysCoveredByPaidLeave =
            ($usedPaidLeaves - $fullDaysCoveredByPaidLeave) * 2; // 0.5 = 1 half day

        // Unpaid leaves only (full days not covered by paid leave)
        $unpaidLeaves = max($totalLeaves - $fullDaysCoveredByPaidLeave, 0);

        // Unpaid half days (half days not covered by paid leave)
        $unpaidHalfDays = max($halfDays - $halfDaysCoveredByPaidLeave, 0);

        $deduction = 0;
        $workedHours = 0;
        $overtimeSeconds = 0;

        // Get overtime data for all payroll types
        $overtimeResult = $attendanceModel
            ->select("SUM(TIME_TO_SEC(overtime)) AS overtime_seconds")
            ->where("user_id", $userId)
            ->where("date >=", $startOfMonth)
            ->where("date <=", $endOfMonth)
            ->first();
        $overtimeSeconds = $overtimeResult["overtime_seconds"] ?? 0;

        // Late arrival is tracked for info purposes only – NOT deducted from salary
        $lateDeduction = 0;
        $totalLateMinutes = 0;
        if ($workingDays > 0 && ($rules["working_hours_per_day"] ?? 8) > 0) {
            $lateResult = $attendanceModel
                ->select("COALESCE(SUM(late_minutes), 0) AS total_late_minutes")
                ->where("user_id", $userId)
                ->where("date >=", $startOfMonth)
                ->where("date <=", $endOfMonth)
                ->where("status !=", "half-day")
                ->first();
            $totalLateMinutes = (int) ($lateResult["total_late_minutes"] ?? 0);
            // $lateDeduction intentionally remains 0 – late arrival does not affect salary
        }

        switch ($payrollType) {
            case "hourly":
                // Convert TIME → seconds
                $result = $attendanceModel
                    ->select(
                        "
                        SUM(TIME_TO_SEC(work_hours)) AS work_seconds,
                        SUM(TIME_TO_SEC(overtime)) AS overtime_seconds
                    ",
                    )
                    ->where("user_id", $userId)
                    ->where("date >=", $startOfMonth)
                    ->where("date <=", $endOfMonth)
                    ->first();

                $totalSeconds =
                    ($result["work_seconds"] ?? 0) +
                    ($result["overtime_seconds"] ?? 0);

                $workedHours = round($totalSeconds / 3600, 2);

                // Expected hours reduced by PAID leaves
                $expectedHours =
                    ($workingDays - $usedPaidLeaves) *
                    ($rules["working_hours_per_day"] ?? 8);

                $expectedHours = max($expectedHours, 0);

                $perHourRate =
                    $baseSalary /
                    ($workingDays * ($rules["working_hours_per_day"] ?? 8));

                $missingHours = max($expectedHours - $workedHours, 0);
                $deduction = $missingHours * $perHourRate; // late arrival excluded
                break;

            case "daily":
                $perDayRate = $baseSalary / $workingDays;
                $deduction = ($unpaidLeaves * $perDayRate) + ($unpaidHalfDays * ($perDayRate / 2)); // late arrival excluded
                break;

            case "monthly":
            default:
                $perDayRate = $baseSalary / $workingDays;

                // For monthly payroll, align with breakdown popup logic:
                // full-day deduction is based on *all* leave days in the month,
                // regardless of how many paid leaves are configured in the form.
                $fullDayDeduction = $totalLeaves * $perDayRate;

                // Half-day deduction based on missing hours across all half-day records,
                // mirroring the logic used in getDeductionBreakdown and salary-details grid.
                $halfDayMissingHoursTotal = 0.0;
                foreach ($halfDayRows as $row) {
                    $wh = $row["work_hours"] ?? null;
                    $workedHoursFloat = 0.0;
                    if (!empty($wh) && $wh !== "00:00:00") {
                        $parts = array_map("intval", explode(":", $wh));
                        $workedHoursFloat =
                            ($parts[0] ?? 0) +
                            ($parts[1] ?? 0) / 60 +
                            ($parts[2] ?? 0) / 3600;
                    }
                    // Treat entries with full-day or more hours as full present (no half-day deduction)
                    if ($workedHoursFloat + 0.01 >= $fullDayHoursRule) {
                        continue;
                    }
                    $requiredHours = ($rules["working_hours_per_day"] ?? 8);
                    $missingHours = max($requiredHours - $workedHoursFloat, 0);
                    $halfDayMissingHoursTotal += $missingHours;
                }

                $perHourRateForHalfDay =
                    $baseSalary /
                    ($workingDays * ($rules["working_hours_per_day"] ?? 8));
                $halfDayDeduction = $perHourRateForHalfDay > 0
                    ? round($halfDayMissingHoursTotal * $perHourRateForHalfDay, 2)
                    : 0;

                $deduction = $fullDayDeduction + $halfDayDeduction; // late arrival excluded
                break;
        }

        // Tax
        $taxDeduction = $this->calculateTaxForSalary((float) $baseSalary, $rules);

        // Overtime pay calculation
        $overtimePay = 0;
        if (($rules["enable_overtime"] ?? 0) == 1 && $overtimeSeconds > 0) {
            $overtimeHours = round($overtimeSeconds / 3600, 2);

            if ($overtimeHours > 0) {
                $hourlyRate =
                    $baseSalary /
                    ($workingDays * ($rules["working_hours_per_day"] ?? 8));

                if (
                    ($rules["overtime_rate_type"] ?? "multiplier") ===
                    "multiplier"
                ) {
                    $overtimeRate =
                        $hourlyRate * ($rules["overtime_multiplier"] ?? 1.5);
                } else {
                    $overtimeRate = $hourlyRate;
                }

                $overtimePay = $overtimeHours * $overtimeRate;
            }
        }

        $incentiveAmount = (new EmployeeIncentiveModel())->getMonthlyTotalForEmployee(
            (int) $userId,
            (int) $month,
            (int) $year
        );

        // Monthly Comp-Off integration: offset unpaid leaves with available monthly Comp-Off
        $monthStr          = sprintf('%04d-%02d', $year, $month);
        $compOffRow        = (new \App\Models\EmployeeCompOffModel())->getForEmployeeMonth((int) $userId, $monthStr);
        $compOffRemaining  = (float) ($compOffRow['remaining_days'] ?? 0);
        $compOffApplied    = min($compOffRemaining, max((float) $unpaidLeaves, 0.0));
        if ($compOffApplied > 0 && in_array($payrollType, ['monthly', 'monthly_per_day', 'fixed_daily', 'daily'], true)) {
            $perDayOffset = $workingDays > 0 ? ($baseSalary / $workingDays) : 0.0;
            $deduction    = max($deduction - ($compOffApplied * $perDayOffset), 0.0);
        }

        // Salary Group (Group A: PF + ESIC + PT, Group B: PT only) & Salary Type support
        $overrideGroupId     = $this->request->getPost('salary_group_id') ? (int) $this->request->getPost('salary_group_id') : null;
        $overrideSalaryType  = $this->request->getPost('salary_type') ? (string) $this->request->getPost('salary_type') : null;
        $overrideFormulaMode = $this->request->getPost('formula_mode') ? (string) $this->request->getPost('formula_mode') : null;
        $overrideEsicMode    = $this->request->getPost('esic_mode') ? (string) $this->request->getPost('esic_mode') : null;
        $basicOverrideRaw    = $this->request->getPost('basic_salary_override');
        $overrideBasic       = ($basicOverrideRaw !== null && $basicOverrideRaw !== '' && is_numeric($basicOverrideRaw))
            ? (float) $basicOverrideRaw
            : null;
        $payableDaysInput    = $this->request->getPost('payable_days');
        $statutory           = $this->resolveStatutoryForEmployee(
            (int) $userId,
            (float) $baseSalary,
            $overrideGroupId,
            $overrideSalaryType,
            $overrideFormulaMode,
            $overrideEsicMode,
            $overrideBasic
        );

        $effectiveType = $statutory['salary_type'] ?: ($payrollType ?: 'monthly_per_day');
        $presentDays   = max($workingDays - $totalLeaves - ($halfDays * 0.5), 0);
        $payableDays   = ($payableDaysInput !== null && $payableDaysInput !== '') ? (float) $payableDaysInput : $presentDays;

        if ($effectiveType === 'fixed_monthly') {
            $deduction = 0.0;
        } elseif ($effectiveType === 'fixed_daily') {
            $dailyRate  = $statutory['daily_rate'] > 0 ? $statutory['daily_rate'] : ($workingDays > 0 ? ($baseSalary / $workingDays) : 0.0);
            $baseSalary = round($dailyRate * $payableDays, 2);
            $deduction  = 0.0;
            // Recalculate statutory components against effective earned gross for fixed_daily
            $statutory  = $this->resolveStatutoryForEmployee(
                (int) $userId,
                (float) $baseSalary,
                $overrideGroupId,
                $effectiveType,
                $overrideFormulaMode,
                $overrideEsicMode
            );
        }

        $deduction    = (float) round($deduction, 0);
        $pfEmployee   = (float) ($statutory['pf_employee'] ?? 0);
        $pfEmployer   = (float) ($statutory['pf_employer'] ?? 0);
        $esicEmployee = (float) ($statutory['esic_employee'] ?? 0);
        $esicEmployer = (float) ($statutory['esic_employer'] ?? 0);
        $ptAmount     = (float) ($statutory['pt_amount'] ?? 0);
        $taxDeduction = $ptAmount;

        $netSalaryRaw = max(
            $baseSalary - $deduction - $taxDeduction - $pfEmployee - $esicEmployee + $incentiveAmount,
            0,
        );
        // Salary Rounding rule: always round up to next whole number via shared helper
        $netSalary = (float) roundSalary($netSalaryRaw);

        return $this->response->setJSON([
            "status" => "success",
            "data" => [
                "base_salary" => round($baseSalary, 2),
                "working_days" => $workingDays,
                "present_days" => $presentDays,
                "payable_days" => $payableDays,
                "total_leaves" => $totalLeaves,
                "paid_leaves_used" => $usedPaidLeaves,
                "unpaid_leaves" => $unpaidLeaves,
                "half_days" => $halfDays,
                "unpaid_half_days" => $unpaidHalfDays,
                "worked_hours" => $workedHours,
                "per_hour_salary" => round(
                    $baseSalary /
                    (max($workingDays, 1) * ($rules["working_hours_per_day"] ?? 8)),
                    2,
                ),
                "total_overtime_hours" => round($overtimeSeconds / 3600, 2),
                "overtime_pay" => round($overtimePay, 2),
                "late_deduction" => round($lateDeduction, 2),
                "salary_deduction" => round($deduction, 2),
                "tax_deduction" => round($taxDeduction, 2),
                "pf_employee" => round($pfEmployee, 2),
                "pf_employer" => round($pfEmployer, 2),
                "esic_employee" => round($esicEmployee, 2),
                "esic_employer" => round($esicEmployer, 2),
                "pt_amount" => round($ptAmount, 2),
                "basic_salary" => round((float) ($statutory['basic_salary'] ?? 0), 2),
                "hra" => round((float) ($statutory['hra'] ?? 0), 2),
                "statutory_bonus" => round((float) ($statutory['statutory_bonus'] ?? 0), 2),
                "other_allowance" => round((float) ($statutory['other_allowance'] ?? 0), 2),
                "total_employee_deductions" => round((float) ($statutory['total_employee_deductions'] ?? 0), 2),
                "total_employer_contributions" => round((float) ($statutory['total_employer_contributions'] ?? 0), 2),
                "company_ctc" => round((float) ($statutory['company_ctc'] ?? 0), 2),
                "annual_company_ctc" => round((float) ($statutory['annual_company_ctc'] ?? 0), 2),
                "formula_mode" => $statutory['formula_mode'],
                "esic_mode" => $statutory['esic_mode'],
                "salary_group_id" => $statutory['salary_group_id'],
                "salary_type" => $effectiveType,
                "comp_off_applied" => round($compOffApplied, 2),
                "incentive_amount" => round($incentiveAmount, 0),
                "net_salary_unrounded" => round($netSalaryRaw, 2),
                "net_salary" => $netSalary,
                "pattern" => $rules["saturday_off_pattern"],
            ],
        ]);
    }

    /**
     * Helper function to calculate working days.
     * Holiday and Sunday (when off) are excluded so they "count as present" for payroll.
     *
     * @param array $holidayDates List of holiday dates in Y-m-d format for this month (optional)
     */
    private function getWorkingDaysData($month, $year, $rules, $holidayDates = [])
    {
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $sundays = 0;
        $saturdays = 0;

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dayOfWeek = date("w", strtotime("$year-$month-$day"));
            if ($dayOfWeek == 0) {
                $sundays++;
            }
            if ($dayOfWeek == 6) {
                $saturdays++;
            }
        }

        $rules = $rules ?? [];
        $workingDays = $daysInMonth;
        if (($rules["include_holidays_in_working_days"] ?? 0) == 1) {
            // Holidays count as working days (paid)
        } else {
            if (($rules["sunday_off"] ?? 0) == 1) {
                $workingDays -= $sundays;
            }

            $satOffType = $rules["saturday_off_type"] ?? "";
            $satOffPattern = $rules["saturday_off_pattern"] ?? "";
            $satOffCount = empty($satOffPattern) ? 0 : count(explode(",", $satOffPattern));

            if (($rules["saturday_off_enabled"] ?? 0) == 1) {
                if ($satOffType == "all") {
                    $workingDays -= $saturdays;
                } elseif (in_array($satOffType, ["alternate-even", "alternate-odd", "custom"])) {
                    $workingDays -= $satOffCount;
                }
            }

            // Exclude holidays from working days so holiday counts as present (no deduction)
            foreach ($holidayDates as $hd) {
                $d = (int) date("w", strtotime($hd));
                if ($d === 0 && ($rules["sunday_off"] ?? 0) == 1) {
                    continue;
                }
                if ($d === 6 && $this->isSaturdayWeekOff(substr((string) $hd, 0, 10), $rules)) {
                    continue;
                }
                $workingDays--;
            }
        }
        $countHalfDays = 0;
        if (
            isset($rules["saturday_half_day_enabled"]) &&
            $rules['saturday_half_day_enabled'] == 1
        ) {
            $countHalfDays = count(explode(",", $rules['saturday_half_day_pattern']));
            // $workingDays -= $countHalfDays;
        }
        return [
            // "working_days" => max($workingDays, 1),
            "working_days" => max($workingDays, 1),
            "half_days" => $countHalfDays,
            "total_days" => $daysInMonth,
            "sundays" => $sundays,
            "saturdays" => $saturdays,
        ];
    }

    /**
     * Build a lookup (date string => true) of Saturday dates in the given month
     * that are company-wide scheduled half-days (saturday_half_day_enabled).
     *
     * The saturday_half_day_pattern is a comma-separated list of week numbers
     * within the month (1 = first Saturday, 2 = second Saturday, etc.).
     *
     * These dates should NOT be counted as employee-specific half-day absences
     * because they are a company rule, not an individual deduction.
     *
     * @param int   $month Month number (1–12)
     * @param int   $year  Four-digit year
     * @param array $rules Company rules array
     * @return array<string,true> Associative array keyed by 'Y-m-d' date strings
     */
    private function getSaturdayHalfDayDates(int $month, int $year, array $rules): array
    {
        if (empty($rules['saturday_half_day_enabled']) || $rules['saturday_half_day_enabled'] != 1) {
            return [];
        }

        $patternStr = $rules['saturday_half_day_pattern'] ?? '';
        if ($patternStr === '' || $patternStr === null) {
            return [];
        }

        // Parse the pattern: list of week numbers (1-based) for Saturdays
        $patternWeeks = array_filter(
            array_map('intval', explode(',', $patternStr)),
            fn($w) => $w > 0
        );

        if (empty($patternWeeks)) {
            return [];
        }

        // Enumerate all Saturdays in the month and map week-number → date
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $saturdayLookup = [];
        $satCount = 0;
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $day);
            $dow = (int) date('w', strtotime($dateStr)); // 6 = Saturday
            if ($dow === 6) {
                $satCount++;
                if (in_array($satCount, $patternWeeks, true)) {
                    $saturdayLookup[$dateStr] = true;
                }
            }
        }

        return $saturdayLookup;
    }

    /**
     * Determine whether a given Saturday date is a "Week Off" Saturday
     * according to company rules.  Week-Off Saturdays are those excluded
     * from working days (so attendance on them earns Extra Day credit).
     *
     * Rules checked:
     *  - saturday_off_type = 'all'         → every Saturday is week-off
     *  - saturday_off_type = 'alternate-*' → Saturdays matching off-pattern
     *  - saturday_off_type = 'custom'      → Saturdays matching off-pattern
     *
     * @param  string $dateStr  'Y-m-d' Saturday date
     * @param  array  $rules    Company rules row
     * @return bool
     */
    private function isSaturdayWeekOff(string $dateStr, array $rules): bool
    {
        $satOffEnabled = !empty($rules['saturday_off_enabled']) && $rules['saturday_off_enabled'] == 1;
        if (!$satOffEnabled) {
            return false;
        }

        $satOffType = $rules['saturday_off_type'] ?? 'all';
        if ($satOffType === 'all') {
            return true; // every Saturday is a week-off
        }

        // For alternate / custom types, resolve which week-number this Saturday is
        $patternStr = $rules['saturday_off_pattern'] ?? '';
        if ($patternStr === '' || $patternStr === null) {
            return false;
        }
        $offWeeks = array_filter(
            array_map('intval', explode(',', $patternStr)),
            fn($w) => $w > 0
        );
        if (empty($offWeeks)) {
            return false;
        }

        // Determine which Saturday-of-month this date is (1 = first Saturday, etc.)
        [$year, $month, $day] = array_map('intval', explode('-', $dateStr));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $satCount = 0;
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $ds = sprintf('%04d-%02d-%02d', $year, $month, $d);
            if ((int) date('w', strtotime($ds)) === 6) {
                $satCount++;
                if ($ds === $dateStr) {
                    return in_array($satCount, $offWeeks, true);
                }
            }
        }
        return false;
    }

    /**
     * Determine whether a given date is a "Week Off" day (Sunday or Week-Off Saturday)
     *
     * @param  string $dateStr  'Y-m-d' date
     * @param  array  $rules    Company rules row
     * @return bool
     */
    private function isWeekOffDay(string $dateStr, array $rules): bool
    {
        $dow = (int) date('w', strtotime($dateStr)); // 0=Sun, 6=Sat
        if ($dow === 0 && ($rules['sunday_off'] ?? 0) == 1) {
            return true;
        }
        if ($dow === 6 && $this->isSaturdayWeekOff($dateStr, $rules)) {
            return true;
        }
        return false;
    }

    public function getLeaveDetails()
    {
        $leaveId = $this->request->getPost("leave_id");
        $userId = $this->request->getPost("user_id");
        $monthYear = $this->request->getPost("month_year");

        $leaveTypeModel = new \App\Models\LeaveTypeModel();
        $attendanceModel = new AttendanceModel();
        // Get number_of_leaves for selected leave type
        $leaveType = $leaveTypeModel->find($leaveId);
        $totalLeaves = 0;

        if ($leaveId == 1 || $leaveId == 2) { // Paid or Casual
            $employeeLeaveModel = new EmployeeLeaveModel();
            $employeeBalance = $employeeLeaveModel->where('employee_id', $userId)->first();
            if ($employeeBalance) {
                $totalLeaves = ($leaveId == 1) ? $employeeBalance['paid_leave'] : $employeeBalance['casual_leave'];
            } else {
                $totalLeaves = $leaveType ? (int) $leaveType["number_of_leaves"] : 0;
            }
        } else {
            $totalLeaves = $leaveType ? (int) $leaveType["number_of_leaves"] : 0;
        }

        // employee_leaves stores the current master balance for paid/casual leave.
        $remaining = max((float) $totalLeaves, 0);
        // Fix: use proper start/end-of-month dates instead of bare YYYY-MM string
        $startOfMonthLD = $monthYear . '-01';
        $endOfMonthLD = date('Y-m-t', strtotime($startOfMonthLD));
        $companyRulesModelLD = new CompanyRulesModel();
        $rulesLD = $companyRulesModelLD->first();
        [$yearLD, $monthNumLD] = array_map('intval', explode('-', $monthYear));
        $satHalfDayDatesLD = $this->getSaturdayHalfDayDates($monthNumLD, $yearLD, $rulesLD);
        $halfDayRowsLD = $attendanceModel
            ->where("user_id", $userId)
            ->where("status", "half-day")
            ->where("date >=", $startOfMonthLD)
            ->where("date <=", $endOfMonthLD)
            ->findAll();
        $halfDays = 0;
        foreach ($halfDayRowsLD as $hdRowLD) {
            $dateKey = substr($hdRowLD['date'], 0, 10);
            if (!isset($satHalfDayDatesLD[$dateKey]) && !$this->isWeekOffDay($dateKey, $rulesLD)) {
                $halfDays++;
            }
        }

        // Get allow_half_day from leave type
        $allowHalfDay = $leaveType
            ? (bool) ($leaveType["allow_half_day"] ?? 0)
            : false;

        return $this->response->setJSON([
            "total_leaves" => $totalLeaves,
            "used_leaves" => 0,
            "remaining_leaves" => $remaining,
            "total_half_day_leaves" => $halfDays,
            "allow_half_day" => $allowHalfDay,
        ]);
    }

    public function getRemainingPaidLeaves($userId)
    {
        $employeeLeaveModel = new EmployeeLeaveModel();
        $leaveBalance = $employeeLeaveModel
            ->where("employee_id", $userId)
            ->first();

        return $this->respond([
            "status" => "success",
            "remaining_paid_leaves" => (float) ($leaveBalance["paid_leave"] ?? 0),
        ]);
    }

    public function downloadMultiple()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        // Check if user is admin or hr
        $role = session()->get("role");
        if (!in_array($role, ["admin", "hr"]) || !can_view_salary(null, $user)) {
            return $this->failForbidden(
                "Only admin and hr can download multiple slips",
            );
        }

        $input = $this->request->getJSON();
        $employeeIds = $input->employee_ids ?? [];
        $month = $input->month ?? null;

        if (empty($employeeIds) || !$month) {
            return $this->failValidationErrors(
                "Employee IDs and month are required",
            );
        }

        // Validate month format
        try {
            $date = new \DateTime($month . "-01");
        } catch (\Exception $e) {
            return $this->failValidationErrors("Invalid month format");
        }

        $payrollModel = new PayrollModel();
        $userInfoModel = new UserInfoModel();
        $companyModel = new CompanyLogoModel();
        $designationModel = new DesignationModel();
        $departmentModel = new DepartmentModel();
        $onboardingModel = new OnboardingModel();
        $attendanceModel = new AttendanceModel();
        $companyRulesModel = new CompanyRulesModel();

        $successCount = 0;
        $failedCount = 0;
        $slipsHtml = [];

        foreach ($employeeIds as $empId) {
            try {
                $payroll = $payrollModel
                    ->where("user_id", $empId)
                    ->where("month_year", $month)
                    ->first();

                if (!$payroll) {
                    $failedCount++;
                    continue;
                }

                // Get user info (employee details)
                $userInfo = $userInfoModel
                    ->where("user_id", $payroll["user_id"])
                    ->first();
                if (!$userInfo) {
                    $failedCount++;
                    continue;
                }

                // Get designation name
                $designation = !empty($userInfo["designation_id"])
                    ? $designationModel->find($userInfo["designation_id"])
                    : null;

                // Get department name
                $department = !empty($userInfo["department_id"])
                    ? $departmentModel->find($userInfo["department_id"])
                    : null;

                $onboarding = !empty($userInfo["job_id"])
                    ? $onboardingModel->where("job_id", $userInfo["job_id"])->first()
                    : null;

                // Get latest company info (logo, name, address)
                $company = $companyModel->orderBy("id", "DESC")->first();
                $companyLogoBase64 = "";
                $logoFile = !empty($company["pdf_logo"]) ? $company["pdf_logo"] : ($company["logo_img"] ?? "");
                $companyLogoPath = FCPATH . "upload/" . $logoFile;
                if (empty($logoFile) || !is_file($companyLogoPath)) {
                    $companyLogoPath = FCPATH . "public/assets/images/fab_logo.jpg";
                }
                if (is_file($companyLogoPath)) {
                    $type = pathinfo($companyLogoPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($companyLogoPath);
                    $companyLogoBase64 = "data:image/" . $type . ";base64," . base64_encode($data);
                }

                $db = \Config\Database::connect();
                $companyAddressRow = $db->table('company_address')->orderBy('id', 'DESC')->get()->getRowArray();
                if ($companyAddressRow && !empty($companyAddressRow['office_address'])) {
                    if ($company) {
                        $company['company_address'] = $companyAddressRow['office_address'];
                    }
                }

                // Calculate working days and leave details from payroll month_year
                $monthYear = $payroll["month_year"];
                [$year, $monthNum] = explode("-", $monthYear);

                $rules = $this->resolveRulesForUser((int) $payroll["user_id"]);

                // Get working days data
                $workingDaysData = $this->getWorkingDaysData(
                    (int) $monthNum,
                    (int) $year,
                    $rules,
                    [],
                );
                $workingDays = $workingDaysData["working_days"];

                // Get attendance data for the month
                $startOfMonth =
                    "$year-" . str_pad($monthNum, 2, "0", STR_PAD_LEFT) . "-01";
                $endOfMonth = date("Y-m-t", strtotime($startOfMonth));

                $attendanceData = $attendanceModel
                    ->where("user_id", $payroll["user_id"])
                    ->where("date >=", $startOfMonth)
                    ->where("date <=", $endOfMonth)
                    ->findAll();

                // Count present and absent days
                $presentDays = 0;
                $absentDays = 0;
                $halfDays = 0;

                foreach ($attendanceData as $record) {
                    if ($record["status"] === "present") {
                        $presentDays++;
                    } elseif ($record["status"] === "absent") {
                        $absentDays++;
                    } elseif ($record["status"] === "half-day") {
                        $halfDays++;
                    }
                }

                // Get leave details
                $totalLeaves = $payroll["total_leaves"] ?? 0;
                $usedPaidLeaves = $payroll["used_paid_leaves"] ?? 0;
                $usedSickLeaves = $payroll["used_sick_leaves"] ?? 0;
                $halfDaysCount = isset($payroll["total_half_day"]) ? $payroll["total_half_day"] : $halfDays;
                $unpaidLeaves = max($totalLeaves + ($halfDaysCount * 0.5) - $usedPaidLeaves - $usedSickLeaves, 0);

                // Calculate salary components
                $baseSalary = $payroll["salary_amount"] ?? 0;
                $overtimePay = $payroll["overtime_pay"] ?? 0;
                $bonuses = $payroll["bonuses"] ?? 0;
                $incentiveAmount = (float) ($payroll["incentive_amount"] ?? 0);
                if ($incentiveAmount <= 0 && !empty($payroll["month_year"])) {
                    $incentiveAmount = $this->getEmployeeMonthlyIncentive((int) $payroll["user_id"], (string) $payroll["month_year"]);
                }
                $taxDeduction = $payroll["tax_deduction"] ?? 0;
                $salaryDeduction = $payroll["salary_deduction"] ?? 0;
                $totalLeaves = $payroll["total_leaves"] ?? 0;
                $usedPaidLeaves = $payroll["used_paid_leaves"] ?? 0;

                // Calculate total earnings (base + overtime + bonuses + incentive)
                $totalEarnings = $baseSalary + $overtimePay + $bonuses + $incentiveAmount;

                // Calculate total deductions
                $totalDeductions = $salaryDeduction + $taxDeduction;

                // Build calculated data array
                $calculatedData = [
                    "working_days" => $workingDays,
                    "present_days" => $presentDays,
                    "absent_days" => $absentDays,
                    "total_leaves" => $totalLeaves,
                    "used_paid_leaves" => $usedPaidLeaves,
                    "unpaid_leaves" => $unpaidLeaves,
                    "half_days" => isset($payroll["total_half_day"]) ? $payroll["total_half_day"] : $halfDays,
                    "worked_hours" => $payroll["worked_hours"] ?? 0,
                    "total_overtime_hours" =>
                        $payroll["total_overtime_hours"] ?? 0,
                    "incentive_amount" => $incentiveAmount,
                    "total_earnings" => $totalEarnings,
                    "salary_deduction" => $salaryDeduction,
                    "total_deductions" => $totalDeductions,
                ];

                // Combine all data to pass to view
                $data = [
                    "payroll" => $payroll,
                    "user" => $userInfo,
                    "designation" => $designation,
                    "department" => $department,
                    "company" => $company,
                    "companyLogoBase64" => $companyLogoBase64,
                    "onboarding" => $onboarding,
                    "calculatedData" => $calculatedData,
                ];

                // Generate HTML for this slip
                $slipHtml = view("payroll/salary_slip", $data);
                $slipsHtml[] = $slipHtml;
                $successCount++;
            } catch (\Exception $e) {
                log_message(
                    "error",
                    "Failed to generate slip for employee " .
                    $empId .
                    ": " .
                    $e->getMessage(),
                );
                $failedCount++;
                continue;
            }
        }

        if ($successCount === 0 || empty($slipsHtml)) {
            return $this->fail("No salary slips could be generated");
        }

        try {
            // '<div style="page-break-after: always;"></div>',
            $combinedHtml = implode($slipsHtml);

            $dompdf = new \Dompdf\Dompdf([
                "isRemoteEnabled" => true,
                "isHtml5ParserEnabled" => true,
                "isFontSubsettingEnabled" => true,
            ]);

            $dompdf->loadHtml($combinedHtml);
            $dompdf->setPaper("A4", "portrait");
            $dompdf->render();

            $filename = "salary-slips-" . $month . ".pdf";

            return $this->response
                ->setContentType("application/pdf")
                ->setBody($dompdf->output())
                ->setHeader(
                    "Content-Disposition",
                    'attachment; filename="' . $filename . '"',
                );
        } catch (\Exception $e) {
            log_message("error", "PDF generation failed: " . $e->getMessage());
            return $this->fail("Failed to generate PDF: " . $e->getMessage());
        }
    }

    /**
     * Download multiple salary slips by payroll IDs
     * Used by the payroll view page
     */
    public function downloadMultipleByIds()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized("Unauthorized: Token missing or invalid");
        }

        $role = session()->get("role");
        if (!in_array($role, ["admin", "hr"]) || !can_view_salary(null, $user)) {
            return $this->failForbidden("Forbidden: You do not have permission to download multiple salary slips");
        }

        $input = $this->request->getJSON();
        $payrollIds = $input->payroll_ids ?? [];
        $month = $input->month ?? date("Y-m");

        if (empty($payrollIds)) {
            return $this->failValidationErrors("Payroll IDs are required");
        }

        $pdfOutput = $this->generateCombinedSlipPdf($payrollIds);

        if (!$pdfOutput) {
            return $this->fail("No salary slips could be generated");
        }

        $filename = "salary-slips-" . $month . ".pdf";

        return $this->response
            ->setContentType("application/pdf")
            ->setBody($pdfOutput)
            ->setHeader("Content-Disposition", 'attachment; filename="' . $filename . '"');
    }

    public function downloadSlip($id)
    {
        $payrollModel = new PayrollModel();
        $userInfoModel = new UserInfoModel();
        $companyModel = new CompanyLogoModel();
        $designationModel = new DesignationModel();
        $departmentModel = new DepartmentModel();
        $onboardingModel = new OnboardingModel();
        $attendanceModel = new AttendanceModel();
        $companyRulesModel = new CompanyRulesModel();

        $payroll = $payrollModel->find($id);

        if (!$payroll) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException(
                "Payroll record not found",
            );
        }

        if (!can_view_salary((int) ($payroll["user_id"] ?? 0))) {
            return $this->response->setStatusCode(403)->setBody("Forbidden: You do not have permission to download this payslip.");
        }

        // Get user info (employee details)
        $userInfo = $userInfoModel
            ->where("user_id", $payroll["user_id"])
            ->first();

        // Get designation name
        $designation = !empty($userInfo["designation_id"])
            ? $designationModel->find($userInfo["designation_id"])
            : null;

        // Get department name
        $department = !empty($userInfo["department_id"])
            ? $departmentModel->find($userInfo["department_id"])
            : null;
        $onboarding = !empty($userInfo["job_id"])
            ? $onboardingModel->where("job_id", $userInfo["job_id"])->first()
            : null;

        // Get latest company info (logo, name, address)
        $company = $companyModel->orderBy("id", "DESC")->first();
        $companyLogoBase64 = "";
        $logoFile = !empty($company["pdf_logo"]) ? $company["pdf_logo"] : ($company["logo_img"] ?? "");
        $companyLogoPath = FCPATH . "upload/" . $logoFile;
        if (empty($logoFile) || !is_file($companyLogoPath)) {
            $companyLogoPath = FCPATH . "public/assets/images/fab_logo.jpg";
        }
        if (is_file($companyLogoPath)) {
            $type = pathinfo($companyLogoPath, PATHINFO_EXTENSION);
            $data = file_get_contents($companyLogoPath);
            $companyLogoBase64 = "data:image/" . $type . ";base64," . base64_encode($data);
        }

        $db = \Config\Database::connect();
        if ($db->tableExists('company_address')) {
            $companyAddressRow = $db->table('company_address')->orderBy('id', 'DESC')->get()->getRowArray();
            if ($companyAddressRow && !empty($companyAddressRow['office_address'])) {
                if ($company) {
                    $company['company_address'] = $companyAddressRow['office_address'];
                }
            }
        }

        // Calculate working days and leave details from payroll month_year (same logic as group/single)
        $monthYear = $payroll["month_year"]; // Format: YYYY-MM
        [$year, $month] = explode("-", $monthYear);

        $rules = $this->resolveRulesForUser((int) $payroll["user_id"]);

        $holidayCalendarModel = new HolidayCalendarModel();
        $startOfMonth =
            "$year-" . str_pad($month, 2, "0", STR_PAD_LEFT) . "-01";
        $endOfMonth = date("Y-m-t", strtotime($startOfMonth));
        $holidayRows = $holidayCalendarModel
            ->where("holiday_date >=", $startOfMonth)
            ->where("holiday_date <=", $endOfMonth)
            ->findAll();
        $holidayDates = array_column($holidayRows, "holiday_date");

        // Get working days data (exclude holidays so slip matches group/single)
        $workingDaysData = $this->getWorkingDaysData(
            (int) $month,
            (int) $year,
            $rules,
            $holidayDates,
        );
        $workingDays = $workingDaysData["working_days"];

        // Get attendance data for the month
        $attendanceData = $attendanceModel
            ->where("user_id", $payroll["user_id"])
            ->where("date >=", $startOfMonth)
            ->where("date <=", $endOfMonth)
            ->findAll();

        // Count present and absent days
        $presentDays = 0;
        $absentDays = 0;
        $halfDays = 0;

        foreach ($attendanceData as $record) {
            if ($record["status"] === "present") {
                $presentDays++;
            } elseif ($record["status"] === "absent") {
                $absentDays++;
            } elseif ($record["status"] === "half-day") {
                $halfDays++;
            }
        }

        // Get leave details
        $totalLeaves = $payroll["total_leaves"] ?? 0;
        $usedPaidLeaves = $payroll["used_paid_leaves"] ?? 0;
        $usedSickLeaves = $payroll["used_sick_leaves"] ?? 0;
        $halfDaysCount = isset($payroll["total_half_day"]) ? $payroll["total_half_day"] : $halfDays;
        $unpaidLeaves = max($totalLeaves + ($halfDaysCount * 0.5) - $usedPaidLeaves - $usedSickLeaves, 0);

        // Calculate salary components
        $baseSalary = $payroll["salary_amount"] ?? 0;
        $overtimePay = $payroll["overtime_pay"] ?? 0;
        $bonuses = $payroll["bonuses"] ?? 0;
        $incentiveAmount = (float) ($payroll["incentive_amount"] ?? 0);
        if ($incentiveAmount <= 0 && !empty($payroll["month_year"])) {
            $incentiveAmount = $this->getEmployeeMonthlyIncentive((int) $payroll["user_id"], (string) $payroll["month_year"]);
        }
        $taxDeduction = $payroll["tax_deduction"] ?? 0;
        $salaryDeduction = $payroll["salary_deduction"] ?? 0;

        // Calculate total earnings (base + overtime + bonuses + incentive)
        $totalEarnings = $baseSalary + $overtimePay + $bonuses + $incentiveAmount;

        // Calculate total deductions
        $totalDeductions = $salaryDeduction + $taxDeduction;

        // Build calculated data array
        $calculatedData = [
            "working_days" => $workingDays,
            "present_days" => $presentDays,
            "absent_days" => $absentDays,
            "total_leaves" => $totalLeaves,
            "used_paid_leaves" => $usedPaidLeaves,
            "unpaid_leaves" => $unpaidLeaves,
            "half_days" => isset($payroll["total_half_day"]) ? $payroll["total_half_day"] : $halfDays,
            "worked_hours" => $payroll["worked_hours"] ?? 0,
            "total_overtime_hours" => $payroll["total_overtime_hours"] ?? 0,
            "incentive_amount" => $incentiveAmount,
            "total_earnings" => $totalEarnings,
            "salary_deduction" => $salaryDeduction,
            "total_deductions" => $totalDeductions,
        ];

        // Combine all data to pass to view
        $data = [
            "payroll" => $payroll,
            "user" => $userInfo,
            "designation" => $designation,
            "department" => $department,
            "company" => $company,
            "companyLogoBase64" => $companyLogoBase64,
            "onboarding" => $onboarding,
            "calculatedData" => $calculatedData,
        ];

        // Prepare the HTML for the PDF
        $html = view("payroll/salary_slip", $data);

        // Load DOMPDF
        $dompdf = new \Dompdf\Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper("A4", "portrait");
        $dompdf->render();
        $username = $userInfo
            ? preg_replace(
                "/\s+/",
                "_",
                strtolower($userInfo["firstname"] ?? "user"),
            )
            : "user";
        return $this->response
            ->setContentType("application/pdf")
            ->setBody($dompdf->output())
            ->setHeader(
                "Content-Disposition",
                'attachment; filename="salary-slip-' .
                $username .
                "-" .
                $id .
                '.pdf"',
            );
    }

    public function save()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized(
                "Unauthorized: Token missing or invalid",
            );
        }

        if (!in_array($user->role, ["admin", "hr"])) {
            return $this->failForbidden(
                "Forbidden: You do not have access to this resource",
            );
        }

        $accountModel = new \App\Models\AccountDetailModel();
        $data = $this->request->getPost();
        $data["created_by"] = $user->sub;

        $validation = \Config\Services::validation();

        $validationRules = [
            "users_id" => [
                "rules" => "required|integer",
                "errors" => [
                    "required" => "Employee is required.",
                    "integer" => "Invalid employee ID.",
                ],
            ],
            "acc_numbers" => [
                "rules" => "required|is_unique[account_detail.acc_number]",
                "errors" => [
                    "required" => "Account number is required.",
                    "is_unique" => "This account number already exists.",
                ],
            ],
            "bank_names" => [
                "rules" => "required",
                "errors" => ["required" => "Bank name is required."],
            ],
            "ifsc_codes" => [
                "rules" => "required",
                "errors" => ["required" => "IFSC code is required."],
            ],
            "acc_in_names" => [
                "rules" => "required",
                "errors" => ["required" => "Account holder name is required."],
            ],
            "branch_names" => [
                "rules" => "required",
                "errors" => ["required" => "Branch name is required."],
            ],
            "branch_codes" => [
                "rules" => "required",
                "errors" => ["required" => "Branch code is required."],
            ],
            "created_by" => [
                "rules" => "required",
                "errors" => ["required" => "Creator information is missing."],
            ],
        ];

        if (!$validation->setRules($validationRules)->run($data)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON(["errors" => $validation->getErrors()]);
        }
        $model = new \App\Models\AccountDetailModel();
        $data = [
            "user_id" => $this->request->getPost("users_id"),
            "acc_in_name" => $this->request->getPost("acc_in_names"),
            "acc_number" => $this->request->getPost("acc_numbers"),
            "bank_name" => $this->request->getPost("bank_names"),
            "ifsc_code" => $this->request->getPost("ifsc_codes"),
            "branch_name" => $this->request->getPost("branch_names"),
            "branch_code" => $this->request->getPost("branch_codes"),
            "created_by" => session()->get("user_id"),
        ];
        $model->save($data);

        // Fetch the latest inserted data to return back
        $account = $model->where("user_id", $data["user_id"])->first();

        return $this->response->setJSON([
            "status" => "success",
            "data" => $account,
        ]);
    }

    public function groupsalaryPage()
    {
        // Redirect to salary-details with current month if accessed directly
        $currentMonth = date("Y-m");
        return redirect()->to("/payroll/salary-details?month=" . $currentMonth);
    }
    

    public function salaryDetails()
    {
        if (!can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden: You do not have permission to view salary details.');
        }
        $month = $this->request->getGet("month"); // format: YYYY-MM
        if (!$month) {
            // Default to last month
            $lastMonth = new \DateTime("first day of last month");
            $month = $lastMonth->format("Y-m");
        }

        try {
            $date = new \DateTime($month . "-01");
            $daysInMonth = (int) $date->format("t");
            $startOfMonth = $date->format("Y-m-01");
            $endOfMonth = $date->format("Y-m-t");
            $year = (int) $date->format("Y");
            $monthNum = (int) $date->format("m");
        } catch (\Exception $e) {
            return redirect()
                ->to("/payroll")
                ->with("error", "Invalid month format.");
        }

        $userModel = new \App\Models\UserModel();
        $userInfoModel = new \App\Models\UserInfoModel();
        $leaveModel = new \App\Models\LeaveModel();
        $payrollModel = new \App\Models\PayrollModel();
        $companyRulesModel = new \App\Models\CompanyRulesModel();
        $attendanceModel = new \App\Models\AttendanceModel();
        $holidayCalendarModel = new HolidayCalendarModel();

        $rules = $this->resolveRulesForUser(null);

        $holidayRows = $holidayCalendarModel
            ->where("holiday_date >=", $startOfMonth)
            ->where("holiday_date <=", $endOfMonth)
            ->findAll();
        $holidayDates = array_column($holidayRows, "holiday_date");

        // Calculate working days (holidays and Sundays excluded = count as present)
        $workingDaysData = $this->getWorkingDaysData($monthNum, $year, $rules, $holidayDates);
        $workingDays = $workingDaysData["working_days"];
        $workingHoursPerDay = (float) ($rules["working_hours_per_day"] ?? 8);
        $workingHours = $workingDaysData["working_days"] * $workingHoursPerDay;
        $saturday_half_day_enabled = $rules['saturday_half_day_enabled'] ?? 0;
        $saturday_half_day_pattern = $rules['saturday_half_day_pattern'] ?? '';
        $half_day_hours = isset($rules['half_day_hours']) && $rules['half_day_hours'] !== '' && $rules['half_day_hours'] !== null
            ? (float) $rules['half_day_hours'] : 5;
        $halfDays = $workingDaysData['half_days'];
        $halfDayWorkHours = $half_day_hours * $halfDays;
        $totalWorkHours = $workingHours + $halfDayWorkHours;

        $authService = new \App\Services\AuthService($this->request);
        $branchId = $authService->getBranchId();
        $user = $authService->user();
        $authRole = $user->role ?? 'employee';

        $staffRoles = [];
        if ($authRole === 'branch_admin') {
            $staffRoles = ['employee', 'department_manager', 'branch_admin'];
        } elseif ($authRole === 'department_manager') {
            $staffRoles = ['employee'];
        } elseif (in_array($authRole, ['admin', 'hr'])) {
            $staffRoles = ['employee', 'hr', 'branch_admin', 'department_manager'];
        } else {
            $staffRoles = ['employee'];
        }

        $employeeBuilder = $userInfoModel
            ->select('user_info.*, users.username')
            ->join('users', 'users.id = user_info.user_id')
            ->where('users.is_deleted', 0)
            ->whereIn('users.role', $staffRoles);
            
        if (!empty($branchId)) {
            $employeeBuilder = $employeeBuilder->where('users.branch_id', $branchId);
        }

        $employees = $employeeBuilder->orderBy('users.username', 'ASC')->findAll();

        // Filter out Inactive/Resigned employees who have zero attendance in the selected month
        $inactiveUserIds = [];
        foreach ($employees as $emp) {
            $status = trim($emp['status'] ?? 'Active');
            if (in_array(strtolower($status), ['inactive', 'resigned'])) {
                $inactiveUserIds[] = $emp['user_id'];
            }
        }
        
        $activeInactiveUserIds = [];
        if (!empty($inactiveUserIds)) {
            $attCounts = $attendanceModel->select('user_id')
                ->whereIn('user_id', $inactiveUserIds)
                ->where('date >=', $startOfMonth)
                ->where('date <=', $endOfMonth)
                ->whereNotIn('status', ['absent', 'leave'])
                ->groupBy('user_id')
                ->findAll();
            $activeInactiveUserIds = array_column($attCounts, 'user_id');
        }

        $filteredEmployees = [];
        foreach ($employees as $emp) {
            $status = trim($emp['status'] ?? 'Active');
            if (in_array(strtolower($status), ['inactive', 'resigned'])) {
                if (!in_array($emp['user_id'], $activeInactiveUserIds)) {
                    continue; // Exclude inactive/resigned employee with zero attendance
                }
            }
            $filteredEmployees[] = $emp;
        }
        $employees = $filteredEmployees;

        $employeeLeaveModel = new \App\Models\EmployeeLeaveModel();
        foreach ($employees as &$emp) {
            // Get existing payroll if saved
            $payroll = $payrollModel
                ->where("user_id", $emp["user_id"])
                ->where("month_year", $month)
                ->first();
            $emp["is_saved"] = $payroll ? true : false;
            $emp["payroll_id"] = $payroll ? ($payroll["id"] ?? null) : null;
            $emp["days_in_month"] = $workingDays;
            $emp["hours_in_month"] = $totalWorkHours;

            // Determine the active salary for this month based on increment history
            $payrollMonthEnd = $endOfMonth; // calculated earlier as Y-m-t
            $db = \Config\Database::connect();
            $incrementHistory = $db->table('salary_increment_history')
                ->where('employee_id', $emp["user_id"])
                ->orderBy('effective_from_date', 'DESC')
                ->get()
                ->getResultArray();

            $effectiveSalary = (float)($emp["salary"] ?? 0);
            if (!empty($incrementHistory)) {
                $salaryForMonth = null;
                $matchedLatest = false;
                foreach ($incrementHistory as $idx => $record) {
                    if ($record['effective_from_date'] <= $payrollMonthEnd) {
                        $salaryForMonth = (float)$record['new_salary'];
                        $matchedLatest = ($idx === 0);
                        break;
                    }
                }
                if ($salaryForMonth !== null) {
                    if (!($matchedLatest && $effectiveSalary > 0 && abs($effectiveSalary - $salaryForMonth) > 0.001)) {
                        $effectiveSalary = $salaryForMonth;
                    }
                } else {
                    $oldest = end($incrementHistory);
                    $effectiveSalary = (float)($oldest['previous_salary'] ?? $effectiveSalary);
                }
            }
            $emp["salary"] = $effectiveSalary;

            // If a payroll record already exists for this month, use its saved salary_amount
            // (the value entered when payroll was created, e.g. ₹100,000) instead of the
            // employee profile salary from user_info (which may be a different/default value).
            if ($payroll && !empty($payroll["salary_amount"]) && (float) $payroll["salary_amount"] > 0) {
                $emp["salary"] = (float) $payroll["salary_amount"];
            }

            $perDayExact = $workingDays > 0 ? ((float) $emp["salary"] / $workingDays) : 0.0;
            $emp["per_day_exact"] = $perDayExact;
            $emp["per_day"] = round($perDayExact, 2);
            $emp["per_hour"] = ($workingDays > 0 && $workingHoursPerDay > 0)
                ? round((float) $emp["salary"] / ($workingDays * $workingHoursPerDay), 2)
                : 0.0;

            $overrideGroupId     = ($payroll && !empty($payroll['salary_group_id'])) ? (int) $payroll['salary_group_id'] : null;
            $overrideSalaryType  = ($payroll && !empty($payroll['salary_type'])) ? (string) $payroll['salary_type'] : null;
            $overrideFormulaMode = ($payroll && !empty($payroll['formula_mode']) && in_array($payroll['formula_mode'], ['korvia_statutory', 'standard_40_10'], true))
                ? (string) $payroll['formula_mode']
                : null;
            $overrideEsicMode    = ($payroll && !empty($payroll['esic_mode'])) ? (string) $payroll['esic_mode'] : null;

            $statutory = $this->resolveStatutoryForEmployee(
                (int) $emp["user_id"],
                (float) $emp["salary"],
                $overrideGroupId,
                $overrideSalaryType,
                $overrideFormulaMode,
                $overrideEsicMode
            );

            $emp["salary_group_id"]              = $statutory["salary_group_id"];
            $emp["salary_type"]                  = $statutory["salary_type"] ?: "monthly_per_day";
            $emp["formula_mode"]                 = $statutory["formula_mode"];
            $emp["esic_mode"]                    = $statutory["esic_mode"];
            $emp["basic_salary"]                 = (float) ($statutory["basic_salary"] ?? 0);
            $emp["hra"]                          = (float) ($statutory["hra"] ?? 0);
            $emp["statutory_bonus"]              = (float) ($statutory["statutory_bonus"] ?? 0);
            $emp["other_allowance"]              = (float) ($statutory["other_allowance"] ?? 0);
            $emp["pf_employee"]                  = (float) ($statutory["pf_employee"] ?? 0);
            $emp["pf_employer"]                  = (float) ($statutory["pf_employer"] ?? 0);
            $emp["esic_employee"]                = (float) ($statutory["esic_employee"] ?? 0);
            $emp["esic_employer"]                = (float) ($statutory["esic_employer"] ?? 0);
            $emp["pt_amount"]                    = (float) ($statutory["pt_amount"] ?? 0);
            $emp["total_employee_deductions"]    = (float) ($statutory["total_employee_deductions"] ?? 0);
            $emp["total_employer_contributions"] = (float) ($statutory["total_employer_contributions"] ?? 0);
            $emp["company_ctc"]                  = (float) ($statutory["company_ctc"] ?? 0);
            $emp["annual_company_ctc"]           = (float) ($statutory["annual_company_ctc"] ?? 0);

            $ruleTaxAmount = $emp["pt_amount"];
            $emp["tax_amount"] = $ruleTaxAmount;
            $emp["tax_deduction"] = $ruleTaxAmount;
            $emp["tax"] = $ruleTaxAmount > 0
                ? "₹" . (fmod($ruleTaxAmount, 1) !== 0.0 ? number_format($ruleTaxAmount, 2) : number_format($ruleTaxAmount, 0))
                : "₹0";

            // ── Extra Day (Sat/Sun attendance on week-off days) ──────────────────
            // Saturday week-off: partial work (<working_hours_per_day) = 0.5 extra;
            // full work (>=working_hours_per_day) = 1.0 extra.
            // Sunday is always 1.0 (always a day off).
            // Leave / Used-Leave columns are NEVER touched here.
            $holidayLookupForExt = array_flip($holidayDates);
            $fullDayHrsForExtra  = (float) ($rules['working_hours_per_day'] ?? 8.0);
            $weekendAttRows = $attendanceModel
                ->where('user_id', $emp['user_id'])
                ->where('date >=', $startOfMonth)
                ->where('date <=', $endOfMonth)
                ->whereNotIn('status', ['absent', 'leave'])
                ->findAll();
            $extraDayDetails = [];
            foreach ($weekendAttRows as $wRow) {
                $wDateStr = substr($wRow['date'], 0, 10);
                $wDow = (int) date('w', strtotime($wDateStr)); // 0=Sun, 6=Sat
                if ($wDow !== 0 && $wDow !== 6) continue;           // only Sat/Sun
                if (isset($holidayLookupForExt[$wDateStr])) continue; // skip holidays
                if (empty($wRow['check_in_time'])) continue;          // must have a punch

                // Compute gross worked hours from check-in/check-out timestamps
                $workedHrsForExtra = 0.0;
                if (!empty($wRow['check_in_time']) && !empty($wRow['check_out_time'])) {
                    $inTs  = strtotime($wDateStr . ' ' . $wRow['check_in_time']);
                    $outTs = strtotime($wDateStr . ' ' . $wRow['check_out_time']);
                    if ($outTs > $inTs) {
                        $workedHrsForExtra = ($outTs - $inTs) / 3600.0;
                    }
                } elseif (!empty($wRow['work_hours']) && $wRow['work_hours'] !== '00:00:00') {
                    // Fallback: use stored work_hours column
                    $parts = array_map('intval', explode(':', $wRow['work_hours']));
                    $workedHrsForExtra = ($parts[0] ?? 0) + ($parts[1] ?? 0) / 60.0 + ($parts[2] ?? 0) / 3600.0;
                }

                // Determine credit: Saturday week-off => 0.5 or 1.0; Sunday always 1.0
                if ($wDow === 6 && $this->isSaturdayWeekOff($wDateStr, $rules)) {
                    // Week-Off Saturday: credit based on hours worked
                    $extraCredit  = ($workedHrsForExtra + 0.01 >= $fullDayHrsForExtra) ? 1.0 : 0.5;
                    $isHalfExtra  = ($extraCredit < 1.0);
                } else {
                    // Sunday (or a non-week-off Saturday): always full extra
                    $extraCredit = 1.0;
                    $isHalfExtra = false;
                }

                $extraDayDetails[] = [
                    'date'           => $wDateStr,
                    'day_name'       => date('l', strtotime($wDateStr)),
                    'check_in_time'  => $wRow['check_in_time'],
                    'check_out_time' => $wRow['check_out_time'] ?? null,
                    'worked_hours'   => round($workedHrsForExtra, 2),
                    'extra_credit'   => $extraCredit,
                    'is_half_extra'  => $isHalfExtra,
                ];
            }
            // Deduplicate by date — keep the entry with the highest credit for the day
            $seenExtDates    = [];
            $uniqueExtDetails = [];
            foreach ($extraDayDetails as $ed) {
                $existing = array_search($ed['date'], array_column($uniqueExtDetails, 'date'));
                if ($existing === false) {
                    $seenExtDates[]    = $ed['date'];
                    $uniqueExtDetails[] = $ed;
                } else {
                    // Keep whichever has greater credit
                    if ($ed['extra_credit'] > $uniqueExtDetails[$existing]['extra_credit']) {
                        $uniqueExtDetails[$existing] = $ed;
                    }
                }
            }
            // Sum credits (float: 0.5 + 1.0 + 0.5 = 2.0, etc.)
            $totalExtraCredit = 0.0;
            foreach ($uniqueExtDetails as $ed) {
                $totalExtraCredit += $ed['extra_credit'];
            }
            $emp['extra_days']        = $totalExtraCredit;   // now a float, e.g. 0.5, 1.5
            $emp['extra_day_pay']     = round($totalExtraCredit * $emp['per_day'], 2);
            $emp['extra_day_details'] = $uniqueExtDetails;

            if ($payroll) {
                // ── Load payroll values ──────────────────────────────────────────────
                $emp["leaves"] = (float) ($payroll["total_leaves"] ?? 0);
                $emp["half_days"] = (float) ($payroll["total_half_day"] ?? 0);
                $emp["used_paid_leaves"] = (float) ($payroll["used_paid_leaves"] ?? 0);
                $emp["used_sick_leaves"] = (float) ($payroll["used_sick_leaves"] ?? 0);

                // If an inactive/resigned employee has 0 saved leaves, recalculate from attendance
                $empStatus = strtolower(trim($emp['status'] ?? 'active'));
                if ($emp["leaves"] == 0 && in_array($empStatus, ['inactive', 'resigned', 'fired', 'removed'])) {
                    $recalcLeaves = $this->countMonthlyLeaves(
                        $emp["user_id"],
                        sprintf("%04d-%02d", $year, $monthNum),
                        $rules,
                        $leaveModel,
                        $holidayDates,
                    );
                    if ($recalcLeaves > 0) {
                        $emp["leaves"] = $recalcLeaves;
                    }
                }

                // For the management page, ensure leave deductions match counts and round to whole rupee like Add Payroll.
                $suggestedBaseDed = ($emp["leaves"] * $perDayExact) + ($emp["half_days"] * ($perDayExact / 2));
                $paidLeaveCredit = ($emp["used_paid_leaves"] + $emp["used_sick_leaves"]) * $perDayExact;

                $storedDed = (float) ($payroll["salary_deduction"] ?? 0);
                if ($emp["salary_type"] === "fixed_monthly") {
                    $emp["salary_deduction"] = 0.0;
                } elseif ($storedDed == 0 && ($emp["leaves"] > 0 || $emp["half_days"] > 0)) {
                    $emp["salary_deduction"] = (float) round(max($suggestedBaseDed - $paidLeaveCredit, 0), 0);
                } else {
                    $emp["salary_deduction"] = (float) round($storedDed, 0);
                }

                // PT is governed by Salary Group / Gujarat PT guideline (Gross >= 12000)
                $emp["tax_deduction"] = $ruleTaxAmount;
                $emp["tax_amount"] = $ruleTaxAmount;
                $emp["tax"] = $ruleTaxAmount > 0
                    ? "₹" . (fmod($ruleTaxAmount, 1) !== 0.0 ? number_format($ruleTaxAmount, 2) : number_format($ruleTaxAmount, 0))
                    : "₹0";

                $emp["overtime_pay"] = round((float) ($payroll["overtime_pay"] ?? 0), 2);
                $emp["total_overtime_hours"] = (float) ($payroll["total_overtime_hours"] ?? 0);
                $emp["late_deduction"] = 0;

                // base_deduction is used by JS for re-computation.
                $emp["base_deduction"] = round($emp["salary_deduction"] + $paidLeaveCredit, 2);

                $savedSalary = (float) ($payroll["salary_amount"] ?? $emp["salary"]);
                $savedSalaryDed = (float) ($payroll["salary_deduction"] ?? 0);
                $savedTax = round((float) ($payroll["tax_deduction"] ?? ($payroll["pt_amount"] ?? 0)), 2);
                $savedPfEmp = (float) ($payroll["pf_employee"] ?? 0);
                $savedEsicEmp = (float) ($payroll["esic_employee"] ?? 0);
                $savedAdjustment = (float) ($payroll["adjustment_amount"] ?? 0);
                $emp["adjustment_amount"] = $savedAdjustment;
                $emp["adjustment_remark"] = $payroll["adjustment_remark"] ?? '';
                $savedOvertime = (float) ($payroll["overtime_pay"] ?? 0);
                $savedNetSalary = round((float) ($payroll["net_salary"] ?? 0), 2);

                $incSummary = $this->getEmployeeMonthlyIncentiveSummary((int) $emp["user_id"], sprintf("%04d-%02d", $year, $monthNum));
                $savedIncentive = (float) ($payroll["incentive_amount"] ?? 0);
                if ($savedIncentive <= 0) {
                    $savedIncentive = $incSummary['amount'];
                }
                $emp["incentive_amount"] = $savedIncentive;
                $emp["incentive_percentage"] = $incSummary['percentage'] > 0
                    ? $incSummary['percentage']
                    : (($emp["salary"] > 0 && $savedIncentive > 0) ? round(($savedIncentive / $emp["salary"]) * 100, 2) : 0.0);

                // Baseline net salary of the saved record at the time it was saved
                $savedBaseNetSalary = round(
                    $savedSalary
                    - $savedSalaryDed
                    - $savedTax
                    - $savedPfEmp
                    - $savedEsicEmp
                    + $savedOvertime
                    + $savedIncentive
                    + $savedAdjustment,
                    2
                );

                // Any genuine extra day pay saved in net salary would exceed savedBaseNetSalary
                $savedExtraDayPay = 0.0;
                if ($savedNetSalary > $savedBaseNetSalary && ($emp['extra_days'] ?? 0) > 0) {
                    $savedExtraDayPay = round($savedNetSalary - $savedBaseNetSalary, 2);
                }

                // Current base net salary matching Add Payroll rules
                $baseNetRaw = max(
                    $emp["salary"]
                    - $emp["salary_deduction"]
                    - $emp["pt_amount"]
                    - $emp["pf_employee"]
                    - $emp["esic_employee"]
                    + ($emp["overtime_pay"] ?? 0)
                    + $savedIncentive
                    + $savedAdjustment,
                    0.0
                );

                if ($savedExtraDayPay > 0) {
                    $emp["extra_day_pay"] = $savedExtraDayPay;
                    $emp["net_salary"] = (float) roundSalary($baseNetRaw + $savedExtraDayPay);
                } else {
                    $emp["net_salary"] = (float) roundSalary($baseNetRaw);
                    // Keep extra_day_pay as the default calculation (what they could add),
                    // but don't add it to net_salary until they click save in the modal.
                }
            } else {
                $totalLeaves = $this->countMonthlyLeaves(
                    $emp["user_id"],
                    sprintf("%04d-%02d", $year, $monthNum),
                    $rules,
                    $leaveModel,
                    $holidayDates,
                );
                $usedPaidLeaves = 0;

                $emp["leaves"] = $totalLeaves;
                $emp["used_paid_leaves"] = $usedPaidLeaves;
                $emp["used_sick_leaves"] = 0;

                $halfDayRows = $attendanceModel
                    ->select("work_hours, status, date, check_in_time, check_out_time")
                    ->where("user_id", $emp["user_id"])
                    ->whereIn("status", ["half-day", "half_day", "half day"])
                    ->where("date >=", $startOfMonth)
                    ->where("date <=", $endOfMonth)
                    ->findAll();
                // Exclude Saturdays that are company-wide scheduled half-days and week-off days
                $satHalfDayDatesForEmp = $this->getSaturdayHalfDayDates($monthNum, $year, $rules);
                $halfDayRows = array_filter($halfDayRows, function ($r) use ($satHalfDayDatesForEmp, $rules) {
                    $dateKey = substr($r['date'], 0, 10);
                    return !isset($satHalfDayDatesForEmp[$dateKey]) && !$this->isWeekOffDay($dateKey, $rules);
                });
                $halfDayRows = array_values($halfDayRows);
                $emp["half_days"] = count($halfDayRows);

                $fullDaysCoveredByPaidLeave = min(floor($usedPaidLeaves + $emp["used_sick_leaves"]), $totalLeaves);
                $halfDaysCoveredByPaidLeave = ($usedPaidLeaves + $emp["used_sick_leaves"] - $fullDaysCoveredByPaidLeave) * 2;
                $unpaidFullDays = max($totalLeaves - $fullDaysCoveredByPaidLeave, 0);
                $unpaidHalfDays = max($emp["half_days"] - $halfDaysCoveredByPaidLeave, 0);

                $fullDayDeduction = $unpaidFullDays * $perDayExact;

                // Half-day deduction based on missing hours (same logic as breakdown)
                $halfDayMissingHoursTotal = 0.0;
                foreach ($halfDayRows as $row) {
                    $displayWorkedSeconds = 0;
                    if (!empty($row["check_in_time"]) && !empty($row["check_out_time"])) {
                        $inTs = strtotime(substr($row["date"], 0, 10) . " " . $row["check_in_time"]);
                        $outTs = strtotime(substr($row["date"], 0, 10) . " " . $row["check_out_time"]);
                        if ($outTs > $inTs) {
                            $displayWorkedSeconds = $outTs - $inTs;
                        }
                    }

                    $displayWorkedHours = $displayWorkedSeconds / 3600;
                    $fullDayHoursRule = isset($rules["working_hours_per_day"])
                        ? (float) $rules["working_hours_per_day"]
                        : 8.0;
                    if ($displayWorkedHours + 0.01 >= $fullDayHoursRule) {
                        continue;
                    }

                    $requiredHours = $workingHoursPerDay > 0 ? $workingHoursPerDay : $fullDayHoursRule;
                    $missingHours = max($requiredHours - $displayWorkedHours, 0);
                    $halfDayMissingHoursTotal += $missingHours;
                }

                $perHourRateForHalfDay = $workingDays > 0 && $workingHoursPerDay > 0
                    ? $emp["salary"] / ($workingDays * $workingHoursPerDay)
                    : 0;
                $halfDayDeduction = $perHourRateForHalfDay > 0
                    ? round($halfDayMissingHoursTotal * $perHourRateForHalfDay, 2)
                    : 0;

                $leaveHalfDeduction = ($emp["salary_type"] === "fixed_monthly")
                    ? 0.0
                    : ($fullDayDeduction + $halfDayDeduction);

                // Late arrival is tracked for info only – NOT deducted from salary
                $lateDeduction = 0;
                $overtimePay = 0;
                $overtimeSeconds = 0;
                if ($workingDays > 0 && $workingHoursPerDay > 0) {
                    if (($rules["enable_overtime"] ?? 0) == 1) {
                        $otResult = $attendanceModel
                            ->select("SUM(TIME_TO_SEC(overtime)) AS overtime_seconds")
                            ->where("user_id", $emp["user_id"])
                            ->where("date >=", $startOfMonth)
                            ->where("date <=", $endOfMonth)
                            ->first();
                        $overtimeSeconds = (int) ($otResult["overtime_seconds"] ?? 0);
                        if ($overtimeSeconds > 0) {
                            $overtimeHours = round($overtimeSeconds / 3600, 2);
                            $hourlyRate = $emp["salary"] / ($workingDays * $workingHoursPerDay);
                            $multiplier = ($rules["overtime_rate_type"] ?? "multiplier") === "multiplier"
                                ? ($rules["overtime_multiplier"] ?? 1.5) : 1;
                            $overtimePay = round($overtimeHours * $hourlyRate * $multiplier, 2);
                        }
                    }
                }

                $emp["late_deduction"] = 0; // late arrival not deducted
                $baseFullDayDeduction = $totalLeaves * $perDayExact;
                $baseLeaveHalfDeduction = ($emp["salary_type"] === "fixed_monthly")
                    ? 0.0
                    : ($baseFullDayDeduction + $halfDayDeduction);
                $emp["base_deduction"] = round($baseLeaveHalfDeduction, 2);
                $emp["overtime_pay"] = $overtimePay;
                $emp["total_overtime_hours"] = round($overtimeSeconds / 3600, 2);
                $emp["salary_deduction"] = (float) round($leaveHalfDeduction, 0);
                $emp["tax_deduction"] = $emp["pt_amount"];
                $emp["adjustment_amount"] = 0.0;
                $emp["adjustment_remark"] = '';
                $incSummary = $this->getEmployeeMonthlyIncentiveSummary(
                    (int) $emp["user_id"],
                    sprintf("%04d-%02d", $year, $monthNum)
                );
                $emp["incentive_amount"] = $incSummary['amount'];
                $emp["incentive_percentage"] = $incSummary['percentage'];
                $netSalaryRaw = max(
                    $emp["salary"]
                    - $emp["salary_deduction"]
                    - $emp["pt_amount"]
                    - $emp["pf_employee"]
                    - $emp["esic_employee"]
                    + ($emp["overtime_pay"] ?? 0)
                    + $emp["incentive_amount"],
                    0.0
                );
                $emp["net_salary"] = (float) roundSalary($netSalaryRaw);
            }

            $leaveBalance = $employeeLeaveModel
                ->where('employee_id', $emp['user_id'])
                ->first();
            $currentPaidBalance = (float) ($leaveBalance['paid_leave'] ?? 0);
            $currentSickBalance = (float) ($leaveBalance['casual_leave'] ?? 0);

            // Use employee_leaves as the master balance, then rebuild the row's
            // editable opening balance by adding back the currently saved month's
            // used leaves (half-days do NOT consume paid leave quota).
            $emp['opening_paid_leaves'] = $currentPaidBalance
                + (float) ($payroll['used_paid_leaves'] ?? 0);
            $emp['opening_casual_leaves'] = $currentSickBalance
                + (float) ($payroll['used_sick_leaves'] ?? 0);

            // Remaining = opening minus only the used paid/sick leaves.
            // Half-days are NOT deducted from paid leave balance.
            $emp['remaining_paid_leaves'] = max(
                $emp['opening_paid_leaves'] - (float) ($emp['used_paid_leaves'] ?? 0),
                0,
            );
            $emp['remaining_casual_leaves'] = max(
                $emp['opening_casual_leaves'] - (float) ($emp['used_sick_leaves'] ?? 0),
                0,
            );

            // Calculate Total Adjustment (Additions - Deductions)
            $emp['total_adjustment'] = ($emp['overtime_pay'] ?? 0) + ($emp['adjustment_amount'] ?? 0) - ($emp['salary_deduction'] ?? 0) - ($emp['pt_amount'] ?? 0) - ($emp['pf_employee'] ?? 0) - ($emp['esic_employee'] ?? 0);
        }

        return view("payroll/salary-details", [
            "month" => $month,
            "employees" => $employees,
        ]);
    }

    public function saveAll()
    {
        $authUser = $this->authService->check();
        if (!$authUser || !can_view_salary(null, $authUser)) {
            return $this->failForbidden("Forbidden: You do not have permission to manage payroll salaries.");
        }
        $request = $this->request;

        $employeeIds = $request->getPost("employee_id");
        $salaries = $request->getPost("salary");
        $leaves = $request->getPost("leaves");
        $half_day = $request->getPost("half_day");
        $paid_leave = $request->getPost("paid_leave");
        $sick_leave = $request->getPost("sick_leave") ?? [];
        $deductions = $request->getPost("deduction");
        $netSalaries = $request->getPost("net_salary");
        $overtime_pay = $request->getPost("overtime_pay");
        $total_overtime_hours = $request->getPost("total_overtime_hours");
        $extra_day_pay = $request->getPost("extra_day_pay") ?? [];
        $month = $request->getPost("month");

        $payrollModel = new \App\Models\PayrollModel();
        $employeeLeaveModel = new EmployeeLeaveModel();
        $db = \Config\Database::connect();

        $db->transBegin();

        try {
            foreach ($employeeIds as $index => $empId) {
                $existing = $payrollModel
                    ->where("user_id", $empId)
                    ->where("month_year", $month)
                    ->first();

                $totalHalfDays = (float) ($half_day[$index] ?? 0);
                $usedPaidLeaves = (float) ($paid_leave[$index] ?? 0);
                $usedSickLeaves = (float) ($sick_leave[$index] ?? 0);
                $remainingLeaves = $this->syncEmployeeLeaveBalance(
                    $employeeLeaveModel,
                    (int) $empId,
                    (string) $month,
                    $usedPaidLeaves,
                    $usedSickLeaves,
                    $existing
                );

                $grossSalary = (float) ($salaries[$index] ?? 0);
                $overrideGroupId     = $existing && !empty($existing["salary_group_id"]) ? (int) $existing["salary_group_id"] : null;
                $overrideSalaryType  = $existing && !empty($existing["salary_type"]) ? (string) $existing["salary_type"] : null;
                $overrideFormulaMode = $existing && !empty($existing["formula_mode"]) && in_array($existing["formula_mode"], ["korvia_statutory", "standard_40_10"], true)
                    ? (string) $existing["formula_mode"]
                    : null;
                $overrideEsicMode    = $existing && !empty($existing["esic_mode"]) ? (string) $existing["esic_mode"] : null;

                $statutory = $this->resolveStatutoryForEmployee(
                    (int) $empId,
                    $grossSalary,
                    $overrideGroupId,
                    $overrideSalaryType,
                    $overrideFormulaMode,
                    $overrideEsicMode
                );

                $effectiveSalaryType = $statutory["salary_type"] ?: "monthly_per_day";
                $deductionAmt = ($effectiveSalaryType === "fixed_monthly")
                    ? 0.0
                    : (float) round((float) ($deductions[$index] ?? 0), 0);
                $pfEmployee   = (float) ($statutory["pf_employee"] ?? 0);
                $pfEmployer   = (float) ($statutory["pf_employer"] ?? 0);
                $esicEmployee = (float) ($statutory["esic_employee"] ?? 0);
                $esicEmployer = (float) ($statutory["esic_employer"] ?? 0);
                $ptAmount     = (float) ($statutory["pt_amount"] ?? 0);
                $incentiveAmt = $this->getEmployeeMonthlyIncentive((int) $empId, (string) $month);
                $overtimeAmt  = isset($overtime_pay[$index]) ? (float) $overtime_pay[$index] : 0.0;
                $extraDayAmt  = isset($extra_day_pay[$index]) ? (float) $extra_day_pay[$index] : 0.0;
                $existingAdj  = $existing ? (float) ($existing["adjustment_amount"] ?? 0) : 0.0;
                $existingRem  = $existing ? ($existing["adjustment_remark"] ?? null) : null;

                $computedNetRaw = max(
                    $grossSalary
                    - $deductionAmt
                    - $pfEmployee
                    - $esicEmployee
                    - $ptAmount
                    + $overtimeAmt
                    + $extraDayAmt
                    + $incentiveAmt
                    + $existingAdj,
                    0.0
                );
                $roundedNet = (float) roundSalary($computedNetRaw);

                $data = [
                    "user_id" => $empId,
                    "month_year" => $month,
                    "salary_amount" => $grossSalary,
                    "salary_group_id" => $statutory["salary_group_id"],
                    "salary_type" => $effectiveSalaryType,
                    "formula_mode" => $statutory["formula_mode"],
                    "esic_mode" => $statutory["esic_mode"],
                    "basic_salary" => (float) ($statutory["basic_salary"] ?? 0),
                    "hra" => (float) ($statutory["hra"] ?? 0),
                    "statutory_bonus" => (float) ($statutory["statutory_bonus"] ?? 0),
                    "other_allowance" => (float) ($statutory["other_allowance"] ?? 0),
                    "pf_employee" => $pfEmployee,
                    "pf_employer" => $pfEmployer,
                    "esic_employee" => $esicEmployee,
                    "esic_employer" => $esicEmployer,
                    "pt_amount" => $ptAmount,
                    "total_employee_deductions" => (float) ($statutory["total_employee_deductions"] ?? 0),
                    "total_employer_contributions" => (float) ($statutory["total_employer_contributions"] ?? 0),
                    "company_ctc" => (float) ($statutory["company_ctc"] ?? 0),
                    "annual_company_ctc" => (float) ($statutory["annual_company_ctc"] ?? 0),
                    "total_leaves" => $leaves[$index],
                    "total_half_day" => $half_day[$index],
                    "used_paid_leaves" => $usedPaidLeaves,
                    "used_sick_leaves" => $usedSickLeaves,
                    "remaining_paid_leaves" => $remainingLeaves["paid_leave"],
                    "remaining_sick_leaves" => $remainingLeaves["casual_leave"],
                    "salary_deduction" => $deductionAmt,
                    "tax_deduction" => $ptAmount,
                    "incentive_amount" => $incentiveAmt,
                    "net_salary" => $roundedNet,
                    "overtime_pay" => $overtimeAmt,
                    "total_overtime_hours" => isset($total_overtime_hours[$index]) ? (float) $total_overtime_hours[$index] : 0,
                    "adjustment_amount" => $existingAdj,
                    "adjustment_remark" => $existingRem,
                    "payment_date" => $existing ? $existing["payment_date"] : date("Y-m-d H:i:s"),
                    "payment_status" => $existing ? $existing["payment_status"] : "Paid",
                ];

                if ($existing) {
                    // Update existing record with latest calculated values from salary-details page
                    $data["id"] = $existing["id"];
                    $payrollModel->save($data);
                } else {
                    $data["created_at"] = date("Y-m-d H:i:s");
                    $payrollModel->insert($data);
                }

                if ($payrollModel->errors() || $employeeLeaveModel->errors()) {
                    throw new \RuntimeException("Failed to save payroll leave balances.");
                }
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException("Database transaction failed.");
            }
        } catch (\Throwable $e) {
            $db->transRollback();

            return $this->response->setStatusCode(500)->setJSON([
                "status" => "error",
                "message" => "Failed to save payroll data.",
            ]);
        }

        $db->transCommit();

        return $this->response->setJSON([
            "status" => "success",
            "message" => "Payroll data saved successfully for all employees.",
        ]);
    }

    /**
     * Get deduction breakdown for an employee in a month (for info modal).
     * Returns: leaves (dates), late (date + minutes), absent (dates), half-day (dates), overtime (date + hours), and amount breakdown.
     */
    public function getDeductionBreakdown()
    {
        $userId = $this->request->getPost("user_id") ?: $this->request->getGet("user_id");
        $month = $this->request->getPost("month") ?: $this->request->getGet("month");
        $authUser = $this->authService->check();
        if (!$authUser || !can_view_salary((int) $userId, $authUser)) {
            return $this->failForbidden("Forbidden: You do not have permission to view salary details.");
        }
        if (!$userId || !$month) {
            return $this->response->setJSON([
                "status" => "error",
                "message" => "user_id and month are required.",
            ])->setStatusCode(400);
        }
        $date = new \DateTime($month . "-01");
        $startOfMonth = $date->format("Y-m-01");
        $endOfMonth = $date->format("Y-m-t");

        $attendanceModel = new AttendanceModel();
        $leaveModel = new LeaveModel();
        $companyRulesModel = new CompanyRulesModel();
        $holidayCalendarModel = new HolidayCalendarModel();
        $rules = $this->resolveRulesForUser((int) $userId);
        $workingHoursPerDay = (float) ($rules["working_hours_per_day"] ?? 8);

        $holidayRows = $holidayCalendarModel
            ->where("holiday_date >=", $startOfMonth)
            ->where("holiday_date <=", $endOfMonth)
            ->findAll();
        $holidayDates = array_column($holidayRows, "holiday_date");

        $workingDaysData = $this->getWorkingDaysData(
            (int) $date->format("m"),
            (int) $date->format("Y"),
            $rules,
            $holidayDates,
        );
        $workingDays = $workingDaysData["working_days"];

        $manualSalary = $this->request->getPost("salary_amount") ?: $this->request->getGet("salary_amount");
        if ($manualSalary !== null && (float) $manualSalary > 0) {
            $salary = (float) $manualSalary;
        } else {
            $userInfo = (new UserInfoModel())->where("user_id", $userId)->first();
            $salary = $userInfo["salary"] ?? 0;
        }
        $perDay = $workingDays > 0 ? round($salary / $workingDays, 2) : 0;
        $perHour = ($workingDays > 0 && $workingHoursPerDay > 0) ? round($salary / ($workingDays * $workingHoursPerDay), 2) : 0;

        $attendance = $attendanceModel
            ->where("user_id", $userId)
            ->where("date >=", $startOfMonth)
            ->where("date <=", $endOfMonth)
            ->orderBy("date", "ASC")
            ->findAll();

        // Group statuses by date so that if a day has any present/half-day/etc record,
        // it is not treated as absent for payroll purposes.
        $statusesByDate = [];
        foreach ($attendance as $row) {
            $dateKey = substr($row["date"], 0, 10);
            $statusKey = strtolower($row["status"] ?? "");
            if (!isset($statusesByDate[$dateKey])) {
                $statusesByDate[$dateKey] = [];
            }
            if ($statusKey !== "") {
                $statusesByDate[$dateKey][] = $statusKey;
            }
        }

        // Build a quick lookup of dates that are covered by approved leave applications
        $leaveApplications = $leaveModel
            ->where("user_id", $userId)
            ->whereIn("status", ["approved", "Approved"])
            ->where("start_date <=", $endOfMonth)
            ->where("end_date >=", $startOfMonth)
            ->orderBy("start_date", "ASC")
            ->findAll();
        $leaveCoveredDates = [];
        foreach ($leaveApplications as $lv) {
            $start = max($lv["start_date"], $startOfMonth);
            $end = min($lv["end_date"], $endOfMonth);
            $current = strtotime($start);
            $endTs = strtotime($end);
            while ($current <= $endTs) {
                $leaveCoveredDates[date("Y-m-d", $current)] = true;
                $current = strtotime("+1 day", $current);
            }
        }

        $holidayLookup = array_flip($holidayDates);
        // Build lookup of Saturday dates that are company-wide scheduled half-days
        $satBreakdownDates = $this->getSaturdayHalfDayDates(
            (int) $date->format("m"),
            (int) $date->format("Y"),
            $rules
        );
        $absentDates = [];
        $halfDayDates = [];
        $lateList = [];
        $overtimeList = [];
        $halfDayMissingHoursTotal = 0.0;
        foreach ($attendance as $row) {
            $dateStr = $row["date"];
            $dateKey = substr($dateStr, 0, 10);
            $allStatusesForDate = $statusesByDate[$dateKey] ?? [];
            $hasNonAbsentStatusForDate = false;
            foreach ($allStatusesForDate as $st) {
                if ($st !== "absent" && $st !== "") {
                    $hasNonAbsentStatusForDate = true;
                    break;
                }
            }
            $dayOfWeek = (int) date("w", strtotime($dateStr)); // 0=Sun,6=Sat

            // Determine if this day is a non-working day (holiday/Sunday/Saturday-off).
            $isHoliday = isset($holidayLookup[$dateKey]);
            $isWeekOff = $this->isWeekOffDay($dateKey, $rules);
            $isNonWorking = $isHoliday || $isWeekOff;

            // Only treat a day as "absent" for payroll if:
            // - status is 'absent'
            // - it is a working day (not holiday/week off)
            // - it is NOT already covered by an approved leave
            if (
                strtolower((string) ($row["status"] ?? "")) === "absent" &&
                empty($row["check_in_time"]) &&
                !$isNonWorking &&
                empty($leaveCoveredDates[$dateKey]) &&
                !$hasNonAbsentStatusForDate
            ) {
                $absentDates[] = ["date" => $dateKey, "label" => date("d M Y", strtotime($dateKey))];
            }
            if (in_array(strtolower((string) ($row["status"] ?? "")), ["half-day", "half_day", "half day"], true)) {
                // Skip Saturdays that are company-wide scheduled half-days – those are
                // not employee-specific absences and should not appear in the deduction breakdown.
                if (isset($satBreakdownDates[$dateKey])) {
                    continue;
                }
                // Compute gross worked time from check-in/out (same as attendance history).
                $displayWorkedSeconds = 0;
                if (!empty($row["check_in_time"]) && !empty($row["check_out_time"])) {
                    $inTs = strtotime(substr($row["date"], 0, 10) . " " . $row["check_in_time"]);
                    $outTs = strtotime(substr($row["date"], 0, 10) . " " . $row["check_out_time"]);
                    if ($outTs > $inTs) {
                        $displayWorkedSeconds = $outTs - $inTs;
                    }
                }

                $displayWorkedHours = $displayWorkedSeconds / 3600;
                $fullDayHoursRule = isset($rules["working_hours_per_day"])
                    ? (float) $rules["working_hours_per_day"]
                    : 8.0;

                // If gross worked hours reach (or exceed) a full day, treat as full present (no half‑day here).
                if ($displayWorkedHours + 0.01 >= $fullDayHoursRule) {
                    continue;
                }

                // Calculate missing hours for this date based on gross worked time
                $requiredHours = $workingHoursPerDay > 0
                    ? $workingHoursPerDay
                    : (float) ($rules["working_hours_per_day"] ?? 8);
                $missingHours = max($requiredHours - $displayWorkedHours, 0);
                $halfDayMissingHoursTotal += $missingHours;

                $workedLabel = $displayWorkedSeconds > 0
                    ? sprintf(
                        "%dh %dm",
                        floor($displayWorkedHours),
                        round(($displayWorkedHours - floor($displayWorkedHours)) * 60)
                    )
                    : "0h 0m";
                $missingLabel = $missingHours > 0
                    ? sprintf("%.0fh %.0fm", floor($missingHours), round(($missingHours - floor($missingHours)) * 60))
                    : "0h 0m";

                $halfDayDates[] = [
                    "date" => $row["date"],
                    "label" => date("d M Y", strtotime($row["date"])),
                    "worked_text" => $workedLabel,
                    "missing_text" => $missingLabel,
                    "missing_hours" => $missingHours,
                ];
            }
            if ($row["status"] != "half-day" && $row["status"] != "half_day" && $row["status"] != "half day") {
                if (!empty($row["is_late"]) && (int) $row["late_minutes"] > 0) {
                    $mins = (int) $row["late_minutes"];
                    $lateList[] = [
                        "date" => $row["date"],
                        "label" => date("d M Y", strtotime($row["date"])),
                        "late_minutes" => $mins,
                        "late_text" => $mins >= 60 ? floor($mins / 60) . "h " . ($mins % 60) . "m" : $mins . " min",
                    ];
                }
            }
            if (!empty($row["overtime"]) && $row["overtime"] !== "00:00:00") {
                $parts = array_map("intval", explode(":", $row["overtime"]));
                $secs = ($parts[0] ?? 0) * 3600 + ($parts[1] ?? 0) * 60 + ($parts[2] ?? 0);
                $hours = round($secs / 3600, 2);
                $overtimeList[] = [
                    "date" => $row["date"],
                    "label" => date("d M Y", strtotime($row["date"])),
                    "overtime_hours" => $hours,
                    "overtime_text" => ($parts[0] ?? 0) . "h " . ($parts[1] ?? 0) . "m",
                ];
            }
        }

        $leaveList = [];
        foreach ($leaveApplications as $lv) {
            $start = $lv["start_date"];
            $end = $lv["end_date"];
            if ($start < $startOfMonth)
                $start = $startOfMonth;
            if ($end > $endOfMonth)
                $end = $endOfMonth;
            $leaveList[] = [
                "start_date" => $start,
                "end_date" => $end,
                "label" => date("d M", strtotime($start)) . " - " . date("d M Y", strtotime($end)),
                "reason" => $lv["reason"] ?? "",
            ];
        }

        // Include inactive period in leave breakdown for inactive/resigned employees
        $empUserInfo = (new UserInfoModel())->where("user_id", $userId)->first();
        $empUserStatus = strtolower(trim($empUserInfo["status"] ?? "active"));

        // Include unmarked working-day absences up to Today (IST) so breakdown matches countMonthlyLeaves()
        $existingAbsentSet = array_flip(array_column($absentDates, "date"));
        $attCheckInSet = [];
        foreach ($attendance as $attRow) {
            if (!empty($attRow["check_in_time"])) {
                $attCheckInSet[substr((string) $attRow["date"], 0, 10)] = true;
            }
        }
        $empJoin = !empty($empUserInfo["joining_date"]) ? substr(trim((string) $empUserInfo["joining_date"]), 0, 10) : null;
        if ($empJoin && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $empJoin)) {
            $empJoin = null;
        }
        $todayIst = (new \DateTimeImmutable("now", new \DateTimeZone("Asia/Kolkata")))->format("Y-m-d");
        $reqMonth = $date->format("Y-m");
        $todayMonth = substr($todayIst, 0, 7);
        $cutoffAbs = ($reqMonth < $todayMonth) ? $endOfMonth : (($reqMonth === $todayMonth) ? min($endOfMonth, $todayIst) : "");
        $startAbs  = ($empJoin && $empJoin > $startOfMonth) ? $empJoin : $startOfMonth;
        if ($cutoffAbs !== "" && $startAbs <= $cutoffAbs) {
            $curAbs = strtotime($startAbs);
            $endAbs = strtotime($cutoffAbs);
            while ($curAbs <= $endAbs) {
                $ds = date("Y-m-d", $curAbs);
                $stForDate = $statusesByDate[$ds] ?? [];
                $hasNonAbs = false;
                foreach ($stForDate as $sVal) {
                    if ($sVal !== "absent" && $sVal !== "") {
                        $hasNonAbs = true;
                        break;
                    }
                }
                if (
                    !$hasNonAbs &&
                    empty($attCheckInSet[$ds]) &&
                    empty($leaveCoveredDates[$ds]) &&
                    !isset($holidayLookup[$ds]) &&
                    !$this->isWeekOffDay($ds, $rules) &&
                    !isset($existingAbsentSet[$ds])
                ) {
                    $absentDates[] = ["date" => $ds, "label" => date("d M Y", $curAbs)];
                    $existingAbsentSet[$ds] = true;
                }
                $curAbs = strtotime("+1 day", $curAbs);
            }
        }
        if (in_array($empUserStatus, ["inactive", "resigned", "fired", "removed"])) {
            $lastWorkingDay = !empty($empUserInfo["last_working_day"]) ? trim($empUserInfo["last_working_day"]) : null;
            $latestPunch = $attendanceModel
                ->where("user_id", $userId)
                ->where("date >=", $startOfMonth)
                ->where("date <=", $endOfMonth)
                ->where("(status NOT IN ('absent', 'leave') OR (check_in_time IS NOT NULL AND check_in_time != '' AND check_in_time != '00:00:00'))")
                ->orderBy("date", "DESC")
                ->first();
            $latestPunchDate = !empty($latestPunch["date"]) ? substr($latestPunch["date"], 0, 10) : null;

            $inactiveAfterDate = null;
            if (!empty($lastWorkingDay) && $lastWorkingDay >= $startOfMonth && $lastWorkingDay <= $endOfMonth) {
                $inactiveAfterDate = $lastWorkingDay;
                if (!empty($latestPunchDate) && $latestPunchDate > $inactiveAfterDate) {
                    $inactiveAfterDate = $latestPunchDate;
                }
            } elseif (!empty($latestPunchDate)) {
                $inactiveAfterDate = $latestPunchDate;
            }

            if ($inactiveAfterDate && $inactiveAfterDate < $endOfMonth) {
                $inactiveStart = date("Y-m-d", strtotime($inactiveAfterDate . " +1 day"));
                $leaveList[] = [
                    "start_date" => $inactiveStart,
                    "end_date" => $endOfMonth,
                    "label" => date("d M", strtotime($inactiveStart)) . " - " . date("d M Y", strtotime($endOfMonth)),
                    "reason" => "Inactive after " . date("d M Y", strtotime($inactiveAfterDate)),
                ];
            }
        }

        $totalLeavesInput = $this->request->getPost("total_leaves") ?: $this->request->getGet("total_leaves");
        if ($totalLeavesInput !== null) {
            $totalLeaves = (float) $totalLeavesInput;
        } else {
            $totalLeaves = $this->countMonthlyLeaves($userId, $month, $rules, $leaveModel, $holidayDates);
        }

        $halfDaysInput = $this->request->getPost("total_halfday_leaves") ?: $this->request->getGet("total_halfday_leaves");
        if ($halfDaysInput !== null) {
            $halfDayCount = (float) $halfDaysInput;
            $halfDayMissingHoursTotal = $halfDayCount * ($workingHoursPerDay / 2);
        } else {
            $halfDayCount = count($halfDayDates);
        }

        $totalLateMinutes = array_sum(array_column($lateList, "late_minutes"));
        $lateDeduction = round(($totalLateMinutes / 60) * $perHour, 2);
        $leaveDeduction = $totalLeaves * $perDay;
        // Half-day deduction is proportional to total missing hours across all half-day dates
        $halfDayDeduction = $perHour > 0
            ? round($halfDayMissingHoursTotal * $perHour, 2)
            : 0;
        $totalOvertimeSeconds = 0;
        foreach ($attendance as $row) {
            if (!empty($row["overtime"]) && $row["overtime"] !== "00:00:00") {
                $parts = array_map("intval", explode(":", $row["overtime"]));
                $totalOvertimeSeconds += ($parts[0] ?? 0) * 3600 + ($parts[1] ?? 0) * 60 + ($parts[2] ?? 0);
            }
        }
        $overtimeHours = round($totalOvertimeSeconds / 3600, 2);
        $multiplier = ($rules["overtime_rate_type"] ?? "multiplier") === "multiplier" ? ($rules["overtime_multiplier"] ?? 1.5) : 1;
        $overtimePay = ($workingDays > 0 && $workingHoursPerDay > 0 && $overtimeHours > 0)
            ? round($overtimeHours * $perHour * $multiplier, 2) : 0;

        return $this->response->setJSON([
            "status" => "success",
            "data" => [
                "employee_name" => $userInfo["firstname"] ?? "Employee",
                "month_label" => $date->format("F Y"),
                "leaves" => ["dates" => $leaveList, "count" => $totalLeaves, "deduction_amount" => round($leaveDeduction, 2)],
                "absent" => ["dates" => $absentDates, "count" => count($absentDates)],
                "half_day" => [
                    "dates" => $halfDayDates,
                    "count" => $halfDayCount,
                    "deduction_amount" => round($halfDayDeduction, 2),
                    "total_missing_hours" => $halfDayMissingHoursTotal,
                ],
                "late" => ["list" => $lateList, "total_minutes" => $totalLateMinutes, "deduction_amount" => $lateDeduction],
                "overtime" => ["list" => $overtimeList, "total_hours" => $overtimeHours, "pay_amount" => $overtimePay],
                "summary" => [
                    "total_deduction" => round($leaveDeduction + $halfDayDeduction, 2), // late arrival excluded
                    "overtime_added" => $overtimePay,
                    "per_day_salary" => $perDay,
                    "per_hour_salary" => $perHour,
                ],
            ],
        ]);
    }

    /**
     * API: Return extra-day (Sat/Sun full-day) attendance details for a given
     * employee and month.  Used to power the info popup in salary-details.
     *
     * POST params: user_id, month (YYYY-MM)
     */
    public function getExtraDayDetails()
    {
        $userId = $this->request->getPost('user_id') ?: $this->request->getGet('user_id');
        $month  = $this->request->getPost('month')   ?: $this->request->getGet('month');
        $authUser = $this->authService->check();
        if (!$authUser || !can_view_salary((int) $userId, $authUser)) {
            return $this->failForbidden('Forbidden: You do not have permission to view salary details.');
        }

        if (!$userId || !$month) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'user_id and month are required.',
            ])->setStatusCode(400);
        }

        $date         = new \DateTime($month . '-01');
        $startOfMonth = $date->format('Y-m-01');
        $endOfMonth   = $date->format('Y-m-t');

        $attendanceModel      = new AttendanceModel();
        $companyRulesModel    = new CompanyRulesModel();
        $holidayCalendarModel = new HolidayCalendarModel();
        $userInfoModel        = new UserInfoModel();

        $rules = $this->resolveRulesForUser((int) $userId);

        // Build holiday lookup for this month
        $holidayRows  = $holidayCalendarModel
            ->where('holiday_date >=', $startOfMonth)
            ->where('holiday_date <=', $endOfMonth)
            ->findAll();
        $holidayLookup = array_flip(array_column($holidayRows, 'holiday_date'));

        // Working-days data (to compute per-day salary)
        $workingDaysData    = $this->getWorkingDaysData(
            (int) $date->format('m'),
            (int) $date->format('Y'),
            $rules,
            array_column($holidayRows, 'holiday_date')
        );
        $workingDays        = $workingDaysData['working_days'];
        $workingHoursPerDay = (float) ($rules['working_hours_per_day'] ?? 8);

        // Salary (use saved payroll salary_amount when available)
        $payrollModel = new PayrollModel();
        $savedPayroll = $payrollModel
            ->where('user_id', $userId)
            ->where('month_year', $month)
            ->first();
        if ($savedPayroll && !empty($savedPayroll['salary_amount']) && (float) $savedPayroll['salary_amount'] > 0) {
            $salary = (float) $savedPayroll['salary_amount'];
        } else {
            $userInfo = $userInfoModel->where('user_id', $userId)->first();
            $salary   = (float) ($userInfo['salary'] ?? 0);
        }
        $perDay = $workingDays > 0 ? round($salary / $workingDays, 2) : 0;

        // Fetch all weekend attendance (including half-day status for Saturday partial work)
        $attRows = $attendanceModel
            ->where('user_id', $userId)
            ->where('date >=', $startOfMonth)
            ->where('date <=', $endOfMonth)
            ->whereNotIn('status', ['absent', 'leave'])
            ->findAll();

        $fullDayHrsModal = (float) ($rules['working_hours_per_day'] ?? 8.0);
        $seenDates       = [];
        $details         = [];
        $totalExtraCredit = 0.0;

        foreach ($attRows as $row) {
            $dateStr = substr($row['date'], 0, 10);
            $dow     = (int) date('w', strtotime($dateStr)); // 0=Sun, 6=Sat
            if ($dow !== 0 && $dow !== 6) continue;
            if (isset($holidayLookup[$dateStr])) continue;
            if (empty($row['check_in_time'])) continue;

            // Compute gross worked hours
            $workedHrs = 0.0;
            if (!empty($row['check_in_time']) && !empty($row['check_out_time'])) {
                $inTs  = strtotime($dateStr . ' ' . $row['check_in_time']);
                $outTs = strtotime($dateStr . ' ' . $row['check_out_time']);
                if ($outTs > $inTs) {
                    $workedHrs = ($outTs - $inTs) / 3600.0;
                }
            } elseif (!empty($row['work_hours']) && $row['work_hours'] !== '00:00:00') {
                $parts = array_map('intval', explode(':', $row['work_hours']));
                $workedHrs = ($parts[0] ?? 0) + ($parts[1] ?? 0) / 60.0 + ($parts[2] ?? 0) / 3600.0;
            }

            // Determine credit
            if ($dow === 6 && $this->isSaturdayWeekOff($dateStr, $rules)) {
                $extraCredit = ($workedHrs + 0.01 >= $fullDayHrsModal) ? 1.0 : 0.5;
                $isHalfExtra = ($extraCredit < 1.0);
            } else {
                $extraCredit = 1.0;
                $isHalfExtra = false;
            }

            // Deduplicate — if already seen, keep higher credit entry
            if (in_array($dateStr, $seenDates, true)) {
                foreach ($details as &$existing) {
                    if ($existing['date'] === $dateStr && $extraCredit > $existing['extra_credit']) {
                        $existing['extra_credit']   = $extraCredit;
                        $existing['is_half_extra']  = $isHalfExtra;
                        $existing['worked_hours']   = round($workedHrs, 2);
                        $existing['check_in_time']  = $row['check_in_time'];
                        $existing['check_out_time'] = $row['check_out_time'] ?? null;
                    }
                }
                unset($existing);
                continue;
            }

            $seenDates[] = $dateStr;
            $details[]   = [
                'date'           => $dateStr,
                'day_name'       => date('l', strtotime($dateStr)),
                'formatted_date' => date('d M Y', strtotime($dateStr)),
                'check_in_time'  => $row['check_in_time'],
                'check_out_time' => $row['check_out_time'] ?? null,
                'worked_hours'   => round($workedHrs, 2),
                'extra_credit'   => $extraCredit,
                'is_half_extra'  => $isHalfExtra,
            ];
        }

        // Sum float credits
        foreach ($details as $d2) {
            $totalExtraCredit += $d2['extra_credit'];
        }

        $extraDays   = $totalExtraCredit;                  // float e.g. 0.5, 1.5
        $extraDayPay = round($totalExtraCredit * $perDay, 2);

        // Fetch employee name for display
        $userInfoForName = $userInfoModel->where('user_id', $userId)->first();

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'employee_name' => ($userInfoForName['firstname'] ?? '') . ' ' . ($userInfoForName['lastname'] ?? ''),
                'month_label'   => $date->format('F Y'),
                'extra_days'    => $extraDays,
                'extra_day_pay' => $extraDayPay,
                'per_day'       => $perDay,
                'details'       => $details,
            ],
        ]);
    }

    public function getPreviousAdjustment()
    {
        $userId = $this->request->getPost("user_id");
        $monthYear = $this->request->getPost("month"); // This is the current month being processed
        $authUser = $this->authService->check();
        if (!$authUser || !can_view_salary((int) $userId, $authUser)) {
            return $this->failForbidden("Forbidden: You do not have permission to view salary details.");
        }

        if (!$userId || !$monthYear) {
            return $this->response->setJSON([
                "status" => "error",
                "message" => "Missing parameters"
            ]);
        }

        // Calculate last month
        $lastMonth = date("Y-m", strtotime($monthYear . " -1 month"));

        $payrollModel = new PayrollModel();
        $previous = $payrollModel
            ->where("user_id", $userId)
            ->where("month_year", $lastMonth)
            ->first();

        return $this->response->setJSON([
            "status" => "success",
            "data" => [
                "amount" => $previous["adjustment_amount"] ?? 0,
                "remark" => $previous["adjustment_remark"] ?? "No adjustment recorded"
            ],
            "last_month_label" => date("F Y", strtotime($lastMonth))
        ]);
    }

    public function savedata()
    {
        $authUser = $this->authService->check();
        if (!$authUser || !can_view_salary(null, $authUser)) {
            return $this->failForbidden("Forbidden: You do not have permission to manage payroll salaries.");
        }
        $userId = $this->request->getPost("employee_id");
        $month = $this->request->getPost("month");
        $salary = $this->request->getPost("salary");

        $payrollModel = new PayrollModel();
        $employeeLeaveModel = new EmployeeLeaveModel();
        $companyRulesModel = new \App\Models\CompanyRulesModel();
        $rules = $this->resolveRulesForUser((int) $userId);
        $taxDeduction = $this->calculateTaxForSalary((float) $salary, $rules);

        $totalHalfDays = (float) ($this->request->getPost("half_day") ?? 0);
        $usedPaidLeaves = (float) ($this->request->getPost("paid_leave") ?? 0);
        $usedSickLeaves = (float) ($this->request->getPost("sick_leave") ?? 0);

        $existing = $payrollModel
            ->where("user_id", $userId)
            ->where("month_year", $month)
            ->first();

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $remainingLeaves = $this->syncEmployeeLeaveBalance(
                $employeeLeaveModel,
                (int) $userId,
                (string) $month,
                $usedPaidLeaves,
                $usedSickLeaves,
                $existing
            );

            $overrideGroupId     = $this->request->getPost("salary_group_id")
                ? (int) $this->request->getPost("salary_group_id")
                : ($existing && !empty($existing["salary_group_id"]) ? (int) $existing["salary_group_id"] : null);
            $overrideSalaryType  = $this->request->getPost("salary_type")
                ? (string) $this->request->getPost("salary_type")
                : ($existing && !empty($existing["salary_type"]) ? (string) $existing["salary_type"] : null);
            $overrideFormulaMode = $this->request->getPost("formula_mode")
                ? (string) $this->request->getPost("formula_mode")
                : ($existing && !empty($existing["formula_mode"]) && in_array($existing["formula_mode"], ["korvia_statutory", "standard_40_10"], true)
                    ? (string) $existing["formula_mode"]
                    : null);
            $overrideEsicMode    = $this->request->getPost("esic_mode")
                ? (string) $this->request->getPost("esic_mode")
                : ($existing && !empty($existing["esic_mode"]) ? (string) $existing["esic_mode"] : null);

            $statutory = $this->resolveStatutoryForEmployee(
                (int) $userId,
                (float) $salary,
                $overrideGroupId,
                $overrideSalaryType,
                $overrideFormulaMode,
                $overrideEsicMode
            );

            $effectiveSalaryType = $statutory["salary_type"] ?: "monthly_per_day";
            $deductionAmt = ($effectiveSalaryType === "fixed_monthly")
                ? 0.0
                : (float) round((float) ($this->request->getPost("deduction") ?? 0), 0);
            $pfEmployee   = (float) ($statutory["pf_employee"] ?? 0);
            $pfEmployer   = (float) ($statutory["pf_employer"] ?? 0);
            $esicEmployee = (float) ($statutory["esic_employee"] ?? 0);
            $esicEmployer = (float) ($statutory["esic_employer"] ?? 0);
            $ptAmount     = (float) ($statutory["pt_amount"] ?? 0);
            $incentiveAmt = $this->getEmployeeMonthlyIncentive((int) $userId, (string) $month);
            $overtimeAmt  = (float) ($this->request->getPost("overtime_pay") ?? 0);
            $extraDayAmt  = (float) ($this->request->getPost("extra_day_pay") ?? 0);
            $adjAmt       = (float) ($this->request->getPost("adjustment_amount") ?? 0);

            $computedNetRaw = max(
                (float) $salary
                - $deductionAmt
                - $pfEmployee
                - $esicEmployee
                - $ptAmount
                + $overtimeAmt
                + $extraDayAmt
                + $incentiveAmt
                + $adjAmt,
                0.0
            );
            $roundedNet = (float) roundSalary($computedNetRaw);

            $data = [
                "user_id" => $userId,
                "month_year" => $month,
                "salary_amount" => (float) $salary,
                "salary_group_id" => $statutory["salary_group_id"],
                "salary_type" => $effectiveSalaryType,
                "formula_mode" => $statutory["formula_mode"],
                "esic_mode" => $statutory["esic_mode"],
                "payable_days" => (float) ($this->request->getPost("payable_days") ?? 0),
                "basic_salary" => (float) ($statutory["basic_salary"] ?? 0),
                "hra" => (float) ($statutory["hra"] ?? 0),
                "statutory_bonus" => (float) ($statutory["statutory_bonus"] ?? 0),
                "other_allowance" => (float) ($statutory["other_allowance"] ?? 0),
                "pf_employee" => $pfEmployee,
                "pf_employer" => $pfEmployer,
                "esic_employee" => $esicEmployee,
                "esic_employer" => $esicEmployer,
                "pt_amount" => $ptAmount,
                "total_employee_deductions" => (float) ($statutory["total_employee_deductions"] ?? 0),
                "total_employer_contributions" => (float) ($statutory["total_employer_contributions"] ?? 0),
                "company_ctc" => (float) ($statutory["company_ctc"] ?? 0),
                "annual_company_ctc" => (float) ($statutory["annual_company_ctc"] ?? 0),
                "comp_off_used" => (float) ($this->request->getPost("comp_off_used") ?? 0),
                "total_leaves" => $this->request->getPost("leaves"),
                "total_half_day" => $this->request->getPost("half_day"),
                "used_paid_leaves" => $usedPaidLeaves,
                "used_sick_leaves" => $usedSickLeaves,
                "remaining_paid_leaves" => $remainingLeaves["paid_leave"],
                "remaining_sick_leaves" => $remainingLeaves["casual_leave"],
                "salary_deduction" => $deductionAmt,
                "tax_deduction" => $ptAmount,
                "incentive_amount" => $incentiveAmt,
                "net_salary" => $roundedNet,
                "overtime_pay" => $overtimeAmt,
                "total_overtime_hours" => (float) ($this->request->getPost("total_overtime_hours") ?? 0),
                "adjustment_amount" => $adjAmt,
                "adjustment_remark" => $this->request->getPost("adjustment_remark"),
                "payment_date" => $existing ? $existing["payment_date"] : date("Y-m-d H:i:s"),
                "payment_status" => $existing ? $existing["payment_status"] : "Paid",
            ];

            if ($existing) {
                $data["id"] = $existing["id"];
                $payrollModel->save($data);
            } else {
                $payrollModel->insert($data);
            }

            $payrollErrors = $payrollModel->errors();
            $leaveErrors   = $employeeLeaveModel->errors();
            if ($payrollErrors || $leaveErrors || $db->transStatus() === false) {
                $errMsg = '';
                if ($payrollErrors) {
                    $errMsg .= 'Payroll: ' . implode(', ', $payrollErrors) . ' ';
                }
                if ($leaveErrors) {
                    $errMsg .= 'Leave: ' . implode(', ', $leaveErrors) . ' ';
                }
                if ($db->transStatus() === false) {
                    $errMsg .= 'DB transaction failed. ';
                }
                throw new \RuntimeException(trim($errMsg) ?: "Failed to save salary data.");
            }
        } catch (\Throwable $e) {
            $db->transRollback();

            return $this->response->setStatusCode(500)->setJSON([
                "status"  => "error",
                "message" => $e->getMessage() ?: "Failed to save salary for the employee.",
            ]);
        }

        $db->transCommit();

        return $this->response->setStatusCode(200)->setJSON([
            "status" => "success",
            "message" => $existing
                ? "Salary updated for the employee."
                : "Salary saved for the employee.",
        ]);
    }

    private function syncEmployeeLeaveBalance(
        EmployeeLeaveModel $employeeLeaveModel,
        int $employeeId,
        string $monthYear,
        float $usedPaidLeaves,
        float $usedSickLeaves,
        ?array $existingPayroll = null
    ): array {
        $leaveBalance = $employeeLeaveModel
            ->where("employee_id", $employeeId)
            ->first();
        $currentPaidBalance = (float) ($leaveBalance["paid_leave"] ?? 0);
        $currentSickBalance = (float) ($leaveBalance["casual_leave"] ?? 0);
        $openingPaidLeave = $currentPaidBalance
            + (float) ($existingPayroll["used_paid_leaves"] ?? 0);
        $openingSickLeave = $currentSickBalance
            + (float) ($existingPayroll["used_sick_leaves"] ?? 0);
        $remainingPaidLeave = min(max(
            $openingPaidLeave - $usedPaidLeaves,
            0,
        ), 180.0);
        $remainingSickLeave = min(max(
            $openingSickLeave - $usedSickLeaves,
            0,
        ), 180.0);

        $leaveData = [
            "employee_id" => $employeeId,
            "paid_leave" => $remainingPaidLeave,
            "casual_leave" => $remainingSickLeave,
        ];

        if (!empty($leaveBalance["id"])) {
            $leaveData["id"] = $leaveBalance["id"];
        }

        $employeeLeaveModel->save($leaveData);

        return [
            "opening_paid_leave" => $openingPaidLeave,
            "opening_casual_leave" => $openingSickLeave,
            "paid_leave" => $remainingPaidLeave,
            "casual_leave" => $remainingSickLeave,
        ];
    }

    private function generateCombinedSlipPdf(array $payrollIds)
    {
        $payrollModel = new PayrollModel();
        $userInfoModel = new UserInfoModel();
        $companyModel = new CompanyLogoModel();
        $designationModel = new DesignationModel();
        $departmentModel = new DepartmentModel();
        $onboardingModel = new OnboardingModel();
        $attendanceModel = new AttendanceModel();
        $companyRulesModel = new CompanyRulesModel();

        $slipsHtml = [];

        foreach ($payrollIds as $payrollId) {
            try {
                $payroll = $payrollModel->find($payrollId);
                if (!$payroll)
                    continue;

                $userInfo = $userInfoModel->where("user_id", $payroll["user_id"])->first();
                if (!$userInfo)
                    continue;

                $designation = !empty($userInfo["designation_id"])
                    ? $designationModel->find($userInfo["designation_id"])
                    : null;
                $department = !empty($userInfo["department_id"])
                    ? $departmentModel->find($userInfo["department_id"])
                    : null;
                $onboarding = !empty($userInfo["job_id"])
                    ? $onboardingModel->where("job_id", $userInfo["job_id"])->first()
                    : null;
                $company = $companyModel->orderBy("id", "DESC")->first();

                $companyLogoBase64 = "";
                $logoFile = !empty($company["pdf_logo"]) ? $company["pdf_logo"] : ($company["logo_img"] ?? "");
                $companyLogoPath = FCPATH . "upload/" . $logoFile;
                if (empty($logoFile) || !is_file($companyLogoPath)) {
                    $companyLogoPath = FCPATH . "public/assets/images/fab_logo.jpg";
                }
                if (is_file($companyLogoPath)) {
                    $type = pathinfo($companyLogoPath, PATHINFO_EXTENSION);
                    $data = file_get_contents($companyLogoPath);
                    $companyLogoBase64 = "data:image/" . $type . ";base64," . base64_encode($data);
                }

                $db = \Config\Database::connect();
                if ($db->tableExists('company_address')) {
                    $companyAddressRow = $db->table('company_address')->orderBy('id', 'DESC')->get()->getRowArray();
                    if ($companyAddressRow && !empty($companyAddressRow['office_address'])) {
                        if ($company) {
                            $company['company_address'] = $companyAddressRow['office_address'];
                        }
                    }
                }

                $monthYear = $payroll["month_year"];
                [$year, $monthNum] = explode("-", $monthYear);
                $rules = $this->resolveRulesForUser((int) $payroll["user_id"]);

                $workingDaysData = $this->getWorkingDaysData((int) $monthNum, (int) $year, $rules, []);
                $workingDays = $workingDaysData["working_days"];

                $startOfMonth = "$year-" . str_pad($monthNum, 2, "0", STR_PAD_LEFT) . "-01";
                $endOfMonth = date("Y-m-t", strtotime($startOfMonth));
                $attendanceData = $attendanceModel->where("user_id", $payroll["user_id"])
                    ->where("date >=", $startOfMonth)->where("date <=", $endOfMonth)->findAll();

                $presentDays = 0;
                $absentDays = 0;
                $halfDays = 0;
                $unpaidLeaves = 0;
                foreach ($attendanceData as $att) {
                    $status = strtolower($att["status"]);
                    if ($status === "present")
                        $presentDays++;
                    elseif ($status === "absent")
                        $absentDays++;
                    elseif ($status === "half-day" || $status === "halfday")
                        $halfDays++;
                    elseif ($status === "unpaid leave")
                        $unpaidLeaves++;
                }

                $baseSalary = floatval($payroll["salary_amount"]);
                $incentiveAmount = (float) ($payroll["incentive_amount"] ?? 0);
                if ($incentiveAmount <= 0 && !empty($payroll["month_year"])) {
                    $incentiveAmount = $this->getEmployeeMonthlyIncentive((int) $payroll["user_id"], (string) $payroll["month_year"]);
                }
                $totalEarnings = $baseSalary + floatval($payroll["overtime_pay"] ?? 0) + floatval($payroll["bonuses"] ?? 0) + $incentiveAmount;
                $totalDeductions = floatval($payroll["salary_deduction"] ?? 0) + floatval($payroll["tax_deduction"] ?? 0);

                $calculatedData = [
                    "working_days" => $workingDays,
                    "present_days" => $presentDays,
                    "absent_days" => $absentDays,
                    "total_leaves" => $payroll["total_leaves"] ?? 0,
                    "used_paid_leaves" => $payroll["used_paid_leaves"] ?? 0,
                    "unpaid_leaves" => max((float)($payroll["total_leaves"] ?? 0) + ((float)(isset($payroll["total_half_day"]) ? $payroll["total_half_day"] : $halfDays) * 0.5) - (float)($payroll["used_paid_leaves"] ?? 0) - (float)($payroll["used_sick_leaves"] ?? 0), 0),
                    "half_days" => isset($payroll["total_half_day"]) ? $payroll["total_half_day"] : $halfDays,
                    "worked_hours" => $payroll["worked_hours"] ?? 0,
                    "total_overtime_hours" => $payroll["total_overtime_hours"] ?? 0,
                    "incentive_amount" => $incentiveAmount,
                    "total_earnings" => $totalEarnings,
                    "total_deductions" => $totalDeductions,
                    "salary_deduction" => $payroll["salary_deduction"] ?? 0,
                ];

                $slipData = [
                    "payroll" => $payroll,
                    "user" => $userInfo,
                    "designation" => $designation,
                    "department" => $department,
                    "company" => $company,
                    "companyLogoBase64" => $companyLogoBase64,
                    "onboarding" => $onboarding,
                    "calculatedData" => $calculatedData,
                ];

                $slipsHtml[] = view("payroll/salary_slip", $slipData);
            } catch (\Exception $e) {
                log_message("error", "Failed to generate slip: " . $e->getMessage());
            }
        }

        if (empty($slipsHtml))
            return null;

        try {
            $dompdf = new \Dompdf\Dompdf([
                "isRemoteEnabled" => true,
                "isHtml5ParserEnabled" => true,
                "isFontSubsettingEnabled" => true,
            ]);
            $dompdf->loadHtml(implode($slipsHtml));
            $dompdf->setPaper("A4", "portrait");
            $dompdf->render();
            return $dompdf->output();
        } catch (\Exception $e) {
            log_message("error", "PDF generation failed: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Resolve branch/company rules for a user (falls back to global branch_rules / company_rules).
     */
    private function resolveRulesForUser(?int $userId = null): array
    {
        $branchRulesModel = new \App\Models\BranchRulesModel();
        if ($userId !== null && $userId > 0) {
            $rules = $branchRulesModel->getRulesForUser($userId);
            if (!empty($rules)) {
                return $rules;
            }
        }

        $branchId = $this->authService ? $this->authService->getBranchId() : null;
        if ($branchId !== null) {
            $rules = $branchRulesModel->getRulesForBranch((int) $branchId);
            if (!empty($rules)) {
                return $rules;
            }
        }

        $firstBranchRule = $branchRulesModel->orderBy('id', 'ASC')->first();
        if (!empty($firstBranchRule)) {
            return $firstBranchRule;
        }

        $companyRulesModel = new CompanyRulesModel();
        return $companyRulesModel->first() ?? $branchRulesModel->getDefaultRules();
    }

    /**
     * Sum monthly incentive amount and percentage for an employee from employee_incentives.
     */
    private function getEmployeeMonthlyIncentiveSummary(int $userId, string $monthYear): array
    {
        if ($userId <= 0 || !preg_match('/^(\d{4})-(\d{1,2})$/', trim($monthYear), $m)) {
            return ['amount' => 0.0, 'percentage' => 0.0];
        }
        $items = (new EmployeeIncentiveModel())->getMonthlyItemsForEmployee($userId, (int) $m[2], (int) $m[1]);
        $amount = 0.0;
        $percentage = 0.0;
        foreach ($items as $item) {
            $amount += (float) ($item['incentive_amount'] ?? 0);
            $percentage += (float) ($item['percentage'] ?? 0);
        }
        return [
            'amount'     => round($amount, 2),
            'percentage' => round($percentage, 2),
        ];
    }

    /**
     * Sum monthly incentive amount for an employee from employee_incentives.
     */
    private function getEmployeeMonthlyIncentive(int $userId, string $monthYear): float
    {
        if ($userId <= 0 || !preg_match('/^(\d{4})-(\d{1,2})$/', trim($monthYear), $m)) {
            return 0.0;
        }
        return (new EmployeeIncentiveModel())->getMonthlyTotalForEmployee($userId, (int) $m[2], (int) $m[1]);
    }

    public function getEmployees()
    {
        $user = $this->authService->check();
        if (!$user || !in_array($user->role, ['admin', 'hr'])) {
            return $this->failUnauthorized('Unauthorized');
        }

        $branchId = $this->authService->getBranchId();

        $userInfoModel = new \App\Models\UserInfoModel();
        $builder = $userInfoModel->select('user_info.user_id, user_info.firstname, user_info.lastname')
            ->join('users', 'users.id = user_info.user_id')
            ->orderBy('user_info.firstname', 'ASC');

        if ($branchId !== null) {
            $builder->where('users.branch_id', $branchId);
        }

        $employees = $builder->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $employees
        ]);
    }

    public function downloadYearly()
    {
        $userAuth = $this->authService->check();
        if (!$userAuth || !in_array($userAuth->role, ['admin', 'hr'])) {
            return $this->failUnauthorized('Unauthorized');
        }

        $input = $this->request->getJSON();
        $userId = $input->user_id ?? null;
        if (!can_view_salary((int) $userId, $userAuth)) {
            return $this->failForbidden('Forbidden: You do not have permission to download salary slips.');
        }
        $year = $input->year ?? null;
        $startMonth = $input->start_month ?? '01';
        $endMonth = $input->end_month ?? '12';

        if (!$userId || !$year) {
            return $this->failValidationErrors('User ID and Year are required');
        }

        $startStr = "$year-" . str_pad($startMonth, 2, "0", STR_PAD_LEFT);
        $endStr = "$year-" . str_pad($endMonth, 2, "0", STR_PAD_LEFT);

        $payrollModel = new \App\Models\PayrollModel();
        $payrolls = $payrollModel->where('user_id', $userId)
            ->where('month_year >=', $startStr)
            ->where('month_year <=', $endStr)
            ->orderBy('month_year', 'ASC')
            ->findAll();

        if (empty($payrolls)) {
            return $this->failNotFound('No payroll records found for this range');
        }

        $payrollIds = array_column($payrolls, 'id');
        $filename = "salary-slips-$startStr-to-$endStr.pdf";

        $pdfOutput = $this->generateCombinedSlipPdf($payrollIds);

        if (!$pdfOutput) {
            return $this->fail("No salary slips could be generated");
        }

        return $this->response
            ->setContentType("application/pdf")
            ->setBody($pdfOutput)
            ->setHeader("Content-Disposition", 'attachment; filename="' . $filename . '"');
    }

    /**
     * Export Payroll records to styled Excel (.xlsx)
     */
    public function exportExcel()
    {
        $user = $this->authService->user();
        if (!$user) {
            return $this->response->setStatusCode(401)->setJSON(['message' => 'Unauthorized']);
        }

        $departmentId = $this->request->getGet('department_id');
        $month = $this->request->getGet('month');
        $year = $this->request->getGet('year');
        $status = $this->request->getGet('status');
        $search = $this->request->getGet('search');

        $builder = $this->payrollModel->builder();
        $builder->select('payroll.*, user_info.firstname, user_info.lastname, department.department_name, designation.designation_name')
            ->join('user_info', 'user_info.user_id = payroll.user_id', 'left')
            ->join('department', 'department.id = user_info.department_id', 'left')
            ->join('designation', 'designation.id = user_info.designation_id', 'left');

        if (!in_array($user->role, ['admin', 'hr'])) {
            $builder->where('payroll.user_id', $user->sub);
        }

        if (!empty($departmentId)) {
            $builder->where('department.id', (int)$departmentId);
        }
        if (!empty($month) && !empty($year)) {
            $my = sprintf('%04d-%02d', (int)$year, (int)$month);
            $builder->where('payroll.month_year', $my);
        } elseif (!empty($year)) {
            $builder->like('payroll.month_year', (string)$year, 'after');
        } elseif (!empty($month)) {
            $builder->like('payroll.month_year', sprintf('-%02d', (int)$month), 'before');
        }

        if (!empty($status)) {
            $builder->where('payroll.payment_status', $status);
        }

        if (!empty($search)) {
            $builder->groupStart()
                ->like('user_info.firstname', $search)
                ->orLike('user_info.lastname', $search)
                ->orLike('department.department_name', $search)
                ->orLike('payroll.month_year', $search)
                ->groupEnd();
        }

        $records = $builder->orderBy('payroll.month_year', 'DESC')
            ->orderBy('payroll.id', 'DESC')
            ->get()->getResultArray();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Payroll Report');

        $headers = [
            'A1' => 'S.No',
            'B1' => 'Employee Name',
            'C1' => 'Department',
            'D1' => 'Designation',
            'E1' => 'Month / Year',
            'F1' => 'Base Salary (₹)',
            'G1' => 'Total Leaves',
            'H1' => 'Half Days',
            'I1' => 'Overtime Hours',
            'J1' => 'Overtime Pay (₹)',
            'K1' => 'Bonuses (₹)',
            'L1' => 'Tax Deduction (₹)',
            'M1' => 'Salary Deduction (₹)',
            'N1' => 'Adjustment (₹)',
            'O1' => 'Adjustment Remark',
            'P1' => 'Net Salary (₹)',
            'Q1' => 'Payment Status',
            'R1' => 'Payment Date',
            'S1' => 'Bank Name',
            'T1' => 'Account Number',
            'U1' => 'IFSC Code'
        ];

        foreach ($headers as $cell => $title) {
            $sheet->setCellValue($cell, $title);
        }

        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'E66136']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER, 'wrapText' => true],
        ];
        $sheet->getStyle('A1:U1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $rowNum = 2;
        $sno = 1;
        foreach ($records as $item) {
            $canSeeRowSal = can_view_salary((int)($item['user_id'] ?? 0), $user);
            $fullName = trim(($item['firstname'] ?? '') . ' ' . ($item['lastname'] ?? '')) ?: 'N/A';
            $baseSalary = (float)($item['salary_amount'] ?? 0);
            $otPay = (float)($item['overtime_pay'] ?? 0);
            $bonuses = (float)($item['bonuses'] ?? 0);
            $taxDeduct = (float)($item['tax_deduction'] ?? 0);
            $salDeduct = (float)($item['salary_deduction'] ?? 0);
            $adjAmount = (float)($item['adjustment_amount'] ?? 0);
            $netSalary = (float)($item['net_salary'] ?? 0);

            $sheet->setCellValue('A' . $rowNum, $sno++);
            $sheet->setCellValue('B' . $rowNum, $fullName);
            $sheet->setCellValue('C' . $rowNum, $item['department_name'] ?? '-');
            $sheet->setCellValue('D' . $rowNum, $item['designation_name'] ?? '-');
            $sheet->setCellValue('E' . $rowNum, $item['month_year'] ?? '-');
            $sheet->setCellValue('F' . $rowNum, $canSeeRowSal ? $baseSalary : '******');
            $sheet->setCellValue('G' . $rowNum, $item['total_leaves'] ?? 0);
            $sheet->setCellValue('H' . $rowNum, $item['total_half_day'] ?? 0);
            $sheet->setCellValue('I' . $rowNum, $item['total_overtime_hours'] ?? 0);
            $sheet->setCellValue('J' . $rowNum, $canSeeRowSal ? $otPay : '******');
            $sheet->setCellValue('K' . $rowNum, $canSeeRowSal ? $bonuses : '******');
            $sheet->setCellValue('L' . $rowNum, $canSeeRowSal ? $taxDeduct : '******');
            $sheet->setCellValue('M' . $rowNum, $canSeeRowSal ? $salDeduct : '******');
            $sheet->setCellValue('N' . $rowNum, $canSeeRowSal ? $adjAmount : '******');
            $sheet->setCellValue('O' . $rowNum, $item['adjustment_remark'] ?? '-');
            $sheet->setCellValue('P' . $rowNum, $canSeeRowSal ? $netSalary : '******');
            $sheet->setCellValue('Q' . $rowNum, ucfirst($item['payment_status'] ?? 'Pending'));
            $sheet->setCellValue('R' . $rowNum, !empty($item['payment_date']) ? date('Y-m-d', strtotime($item['payment_date'])) : '-');
            $sheet->setCellValue('S' . $rowNum, $item['bank_name'] ?? '-');
            $sheet->setCellValueExplicit('T' . $rowNum, (string)($item['acc_number'] ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('U' . $rowNum, $item['ifsc_code'] ?? '-');

            // Format Currency columns
            if ($canSeeRowSal) {
                $sheet->getStyle('F' . $rowNum)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('J' . $rowNum)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('K' . $rowNum)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('L' . $rowNum)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('M' . $rowNum)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('N' . $rowNum)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('P' . $rowNum)->getNumberFormat()->setFormatCode('#,##0.00');
            }

            $rowNum++;
        }

        $lastRow = $rowNum > 2 ? $rowNum - 1 : 2;
        $borderStyle = [
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'E0E0E0']]],
        ];
        $sheet->getStyle('A1:U' . $lastRow)->applyFromArray($borderStyle);

        foreach (range('A', 'U') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        if (ob_get_length()) {
            ob_end_clean();
        }

        $filename = 'Payroll_Report_' . date('Y_m_d_His') . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');

        $writer = new Xlsx($spreadsheet);
        $writer->save('php://output');
        exit;
    }

    /**
     * Resolve employee's Salary Group (Group A / Group B), Salary Type, and statutory breakdown.
     */
    private function resolveStatutoryForEmployee(
        int $employeeId,
        float $grossSalary,
        ?int $overrideGroupId = null,
        ?string $overrideSalaryType = null,
        ?string $overrideFormulaMode = null,
        ?string $overrideEsicMode = null,
        ?float $overrideBasic = null
    ): array {
        $structure = (new \App\Models\EmployeeSalaryStructureModel())
            ->where('employee_id', $employeeId)
            ->first();

        $groupId    = $overrideGroupId ?: (!empty($structure['salary_group_id']) ? (int) $structure['salary_group_id'] : null);
        $salaryType = $overrideSalaryType ?: (!empty($structure['salary_type']) ? (string) $structure['salary_type'] : '');
        $dailyRate  = (float) ($structure['daily_rate'] ?? 0);

        $formulaMode = $overrideFormulaMode ?: (!empty($structure['formula_mode']) && in_array($structure['formula_mode'], ['korvia_statutory', 'standard_40_10'], true)
            ? (string) $structure['formula_mode']
            : 'korvia_statutory');
        $esicMode    = $overrideEsicMode ?: (!empty($structure['esic_mode']) ? (string) $structure['esic_mode'] : 'basic_all');

        if ($groupId) {
            $group       = (new \App\Models\SalaryGroupModel())->find($groupId);
            $pfEnabled   = $group ? (bool) $group['pf_enabled'] : true;
            $esicEnabled = $group ? (bool) $group['esic_enabled'] : true;
            if ($group) {
                $groupPt  = (float) ($group['pt_amount'] ?? 200.0);
                // Gujarat PT rule: default ₹200/month when Gross >= ₹12,000
                $customPt = $group['pt_enabled'] ? ($grossSalary >= 12000.0 ? $groupPt : 0.0) : 0.0;
            } else {
                $customPt = null;
            }
        } elseif ($structure) {
            $pfEnabled   = (bool) ($structure['pf_enabled'] ?? true);
            $esicEnabled = (bool) ($structure['esic_enabled'] ?? true);
            $customPt    = isset($structure['professional_tax']) ? (float) $structure['professional_tax'] : null;
        } else {
            // Default to Korvia Statutory guideline when no custom structure/group is set yet
            $pfEnabled   = true;
            $esicEnabled = true;
            $customPt    = null;
        }

        if (!class_exists(\App\Controllers\Api\SalaryStructureController::class, false)) {
            $sscFile = APPPATH . 'Controllers/api/SalaryStructureController.php';
            if (is_file($sscFile)) {
                require_once $sscFile;
            }
        }

        $breakdown = \App\Controllers\Api\SalaryStructureController::calculateBreakdown(
            $grossSalary,
            $formulaMode,
            $esicMode,
            $pfEnabled,
            $esicEnabled,
            $customPt,
            $overrideBasic
        );

        return [
            'salary_group_id'              => $groupId,
            'salary_type'                  => $salaryType,
            'daily_rate'                   => $dailyRate,
            'formula_mode'                 => $breakdown['formula_mode'],
            'esic_mode'                    => $breakdown['esic_mode'],
            'basic_salary'                 => $breakdown['basic_salary'],
            'hra'                          => $breakdown['hra'],
            'statutory_bonus'              => $breakdown['statutory_bonus'],
            'other_allowance'              => $breakdown['other_allowance'],
            'pf_employee'                  => $breakdown['pf_employee'],
            'pf_employer'                  => $breakdown['pf_employer'],
            'esic_employee'                => $breakdown['esic_employee'],
            'esic_employer'                => $breakdown['esic_employer'],
            'pt_amount'                    => $breakdown['professional_tax'],
            'total_employee_deductions'    => $breakdown['total_employee_deductions'],
            'total_employer_contributions' => $breakdown['total_employer_contributions'],
            'company_ctc'                  => $breakdown['company_ctc'],
            'annual_company_ctc'           => $breakdown['annual_company_ctc'],
        ];
    }
}
