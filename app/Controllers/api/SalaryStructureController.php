<?php

namespace App\Controllers\Api;

use App\Models\EmployeeSalaryStructureModel;
use App\Models\UserInfoModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class SalaryStructureController extends ResourceController
{
    private EmployeeSalaryStructureModel $structureModel;
    private AuthService $authService;

    public function __construct()
    {
        EmployeeSalaryStructureModel::ensureSchemaColumns();
        $this->structureModel = new EmployeeSalaryStructureModel();
        $this->authService    = new AuthService(service('request'));
    }

    private function checkPageAccess()
    {
        $role = strtolower((string) (session()->get('role') ?? ''));
        if (!in_array($role, ['admin', 'hr'], true) || !can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Access denied. You do not have permission to view salary structures.');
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
            return [null, $this->failForbidden('Forbidden: You do not have permission to view or manage Salary Structure.')];
        }
        return [$user, null];
    }

    /**
     * Render Salary Structure (PF & ESIC) Calculator & Assignment page: GET /salaryStructure
     */
    public function index()
    {
        if ($redirect = $this->checkPageAccess()) {
            return $redirect;
        }

        $db = \Config\Database::connect();
        $employees = $db->table('users u')
            ->select('u.id, u.username, ui.firstname, ui.lastname, ui.employee_id as emp_code, ui.salary, d.department_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'inner')
            ->join('department d', 'd.id = ui.department_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->orderBy('ui.employee_id', 'ASC')
            ->orderBy('ui.firstname', 'ASC')
            ->get()
            ->getResultArray();

        $defaultBreakdown = self::calculateBreakdown(27562.0, 'korvia_statutory', 'basic_all', true, true, null);
        $salaryGroups     = (new \App\Models\SalaryGroupModel())->getActiveGroups();

        return view('payroll/salary_structure', [
            'employees'        => $employees,
            'defaultBreakdown' => $defaultBreakdown,
            'salaryGroups'     => $salaryGroups,
        ]);
    }

    /**
     * Calculate Indian statutory PF, ESIC, PT, Net Salary, and CTC breakdown.
     */
    public static function calculateBreakdown(
        float $grossSalary,
        string $formulaMode = 'korvia_statutory',
        string $esicMode = 'basic_all',
        bool $pfEnabled = true,
        bool $esicEnabled = true,
        ?float $customPt = null,
        ?float $overrideBasic = null
    ): array {
        if (!function_exists('roundSalary') && is_file(APPPATH . 'Helpers/payroll_helper.php')) {
            require_once APPPATH . 'Helpers/payroll_helper.php';
        }
        $gross = max(round($grossSalary, 2), 0.0);

        // Configurable rules mode (Section 7): Basic, HRA = Basic - Bonus, Bonus 8%, PF 0.75%/0.25%
        if ($formulaMode === 'configurable_rules') {
            $comp              = calculateSalaryComponents($gross);
            $basic             = $comp['basic_salary'];
            $hra               = $comp['hra'];
            $statutoryBonus    = $comp['bonus'];
            $otherAllowance    = 0.0;
            $pfEmployee        = $pfEnabled ? $comp['pf_employee'] : 0.0;
            $pfEmployer        = $pfEnabled ? $comp['pf_company'] : 0.0;
            $esicEmployee      = 0.0;
            $esicEmployer      = 0.0;
            $settings          = getPayrollSettings();
            $professionalTax   = $customPt !== null ? max(round($customPt, 2), 0.0) : (float) $settings['pt_amount'];
            $totalEmployeeDeductions    = round($pfEmployee + $esicEmployee + $professionalTax, 2);
            $netSalaryRaw               = round(max($gross - $totalEmployeeDeductions, 0.0), 2);
            $netSalary                  = function_exists('roundSalary')
            ? (float) roundSalary($netSalaryRaw)
            : (float) ceil(round($netSalaryRaw, 2));
            $totalEmployerContributions = round($pfEmployer + $esicEmployer, 2);
            $companyCtc                 = round($gross + $totalEmployerContributions, 2);
            $annualCompanyCtc           = round($companyCtc * 12, 2);

            return [
                'formula_mode'                 => $formulaMode,
                'esic_mode'                    => $esicMode,
                'gross_salary'                 => $gross,
                'basic_salary'                 => $basic,
                'hra'                          => $hra,
                'hra_negative_warning'         => $comp['hra_negative_warning'],
                'statutory_bonus'              => $statutoryBonus,
                'other_allowance'              => $otherAllowance,
                'pf_enabled'                   => $pfEnabled ? 1 : 0,
                'pf_employee'                  => $pfEmployee,
                'pf_employer'                  => $pfEmployer,
                'esic_enabled'                 => 0,
                'esic_employee'                => 0.0,
                'esic_employer'                => 0.0,
                'professional_tax'             => $professionalTax,
                'total_employee_deductions'    => $totalEmployeeDeductions,
                'total_employer_contributions' => $totalEmployerContributions,
                'net_salary_raw'               => $netSalaryRaw,
                'net_salary'                   => $netSalary,
                'company_ctc'                  => $companyCtc,
                'annual_company_ctc'           => $annualCompanyCtc,
            ];
        }

        // 1. Basic = custom override (clamped to [0, Gross]) OR MAX(50% of Gross, 15,000), capped at Gross if Gross < 15,000
        if ($overrideBasic !== null && $overrideBasic >= 0.0) {
            $basic = $gross > 0 ? (float) round(min($gross, max($overrideBasic, 0.0)), 0) : 0.0;
        } else {
            $basic = $gross > 0 ? (float) round(min($gross, max($gross * 0.50, 15000.0)), 0) : 0.0;
        }

        // 2. Earnings breakdown (rounded to whole rupees)
        if ($formulaMode === 'standard_40_10') {
            $hra            = (float) round($basic * 0.40, 0);
            $statutoryBonus = (float) round($basic * 0.10, 0);
            $used           = $basic + $hra + $statutoryBonus;
            if ($used > $gross && $gross > 0) {
                $remaining      = max($gross - $basic, 0.0);
                $ratio          = $hra + $statutoryBonus > 0 ? ($remaining / ($hra + $statutoryBonus)) : 0.0;
                $hra            = (float) round($hra * $ratio, 0);
                $statutoryBonus = (float) round(max($remaining - $hra, 0.0), 0);
                $otherAllowance = 0.0;
            } else {
                $otherAllowance = (float) round(max($gross - $used, 0.0), 0);
            }
        } else {
            // Korvia Statutory: Basic = 15,000 (or 50%), Statutory Bonus = 8.33% of PF wage, HRA balances Gross
            $bonusWage      = min($basic, 15000.0);
            $statutoryBonus = (float) round($bonusWage * 0.0833, 0);
            if ($basic + $statutoryBonus > $gross) {
                $statutoryBonus = (float) round(max($gross - $basic, 0.0), 0);
            }
            $hra            = (float) round(max($gross - $basic - $statutoryBonus, 0.0), 0);
            $otherAllowance = 0.0;
        }

        // 3. PF (12% Employee, 13% Employer on Basic Salary, no fixed ₹15,000 cap)
        $pfWage     = $pfEnabled ? $basic : 0.0;
        $pfEmployee = $pfEnabled ? (float) round($pfWage * 0.12, 0) : 0.0;
        $pfEmployer = $pfEnabled ? (float) round($pfWage * 0.13, 0) : 0.0;

        // 4. ESIC (Employee 0.75%, Employer 3.25%, rounded up to next rupee per ESIC rules)
        $esicEmployee = 0.0;
        $esicEmployer = 0.0;
        if ($esicEnabled && $gross > 0) {
            if ($esicMode === 'gross_21000') {
                if ($gross <= 21000.0) {
                    $esicEmployee = (float) ceil($gross * 0.0075);
                    $esicEmployer = (float) ceil($gross * 0.0325);
                }
            } elseif ($esicMode === 'basic_21000') {
                if ($basic <= 21000.0) {
                    $esicEmployee = (float) ceil($basic * 0.0075);
                    $esicEmployer = (float) ceil($basic * 0.0325);
                }
            } else {
                // basic_all (default): Always calculate ESIC on Basic Salary with no ₹21,000 ceiling
                $esicEmployee = (float) ceil($basic * 0.0075);
                $esicEmployer = (float) ceil($basic * 0.0325);
            }
        }

        // 5. Professional Tax (Gujarat PT default: 200/month when Gross >= 12,000)
        $professionalTax = $customPt !== null
            ? max(round($customPt, 2), 0.0)
            : ($gross >= 12000.0 ? 200.0 : 0.0);

        // 6. Totals & CTC (round payable Net Salary up to next whole rupee)
        $totalEmployeeDeductions    = round($pfEmployee + $esicEmployee + $professionalTax, 2);
        $netSalaryRaw               = round(max($gross - $totalEmployeeDeductions, 0.0), 2);
        $netSalary                  = function_exists('roundSalary')
            ? (float) roundSalary($netSalaryRaw)
            : (float) ceil(round($netSalaryRaw, 2));
        $totalEmployerContributions = round($pfEmployer + $esicEmployer, 2);
        $companyCtc                 = round($gross + $totalEmployerContributions, 2);
        $annualCompanyCtc           = round($companyCtc * 12, 2);

        return [
            'formula_mode'                 => $formulaMode,
            'esic_mode'                    => $esicMode,
            'gross_salary'                 => $gross,
            'basic_salary'                 => $basic,
            'hra'                          => $hra,
            'statutory_bonus'              => $statutoryBonus,
            'other_allowance'              => $otherAllowance,
            'pf_enabled'                   => $pfEnabled ? 1 : 0,
            'pf_employee'                  => $pfEmployee,
            'pf_employer'                  => $pfEmployer,
            'esic_enabled'                 => $esicEnabled ? 1 : 0,
            'esic_employee'                => $esicEmployee,
            'esic_employer'                => $esicEmployer,
            'professional_tax'             => $professionalTax,
            'total_employee_deductions'    => $totalEmployeeDeductions,
            'net_salary'                   => $netSalary,
            'total_employer_contributions' => $totalEmployerContributions,
            'company_ctc'                  => $companyCtc,
            'annual_company_ctc'           => $annualCompanyCtc,
        ];
    }

    /**
     * POST /api/salary-structure/calculate
     */
    public function calculate()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $gross         = (float) ($this->request->getPost('gross_salary') ?? 0);
        $formulaMode   = (string) ($this->request->getPost('formula_mode') ?: 'korvia_statutory');
        $esicMode      = (string) ($this->request->getPost('esic_mode') ?: 'basic_all');
        $pfEnabled     = filter_var($this->request->getPost('pf_enabled') ?? true, FILTER_VALIDATE_BOOLEAN);
        $esicEnabled   = filter_var($this->request->getPost('esic_enabled') ?? true, FILTER_VALIDATE_BOOLEAN);
        $ptRaw         = $this->request->getPost('professional_tax');
        $customPt      = ($ptRaw !== null && $ptRaw !== '') ? (float) $ptRaw : null;
        $basicRaw      = $this->request->getPost('basic_salary');
        $overrideBasic = ($basicRaw !== null && $basicRaw !== '') ? (float) $basicRaw : null;
        $salaryGroupId = (int) ($this->request->getPost('salary_group_id') ?? 0);

        if ($salaryGroupId > 0) {
            $group = (new \App\Models\SalaryGroupModel())->find($salaryGroupId);
            if ($group) {
                $pfEnabled   = (bool) $group['pf_enabled'];
                $esicEnabled = (bool) $group['esic_enabled'];
                $customPt    = $group['pt_enabled'] ? (float) $group['pt_amount'] : 0.0;
            }
        }

        $breakdown                    = self::calculateBreakdown($gross, $formulaMode, $esicMode, $pfEnabled, $esicEnabled, $customPt, $overrideBasic);
        $breakdown['salary_group_id'] = $salaryGroupId > 0 ? $salaryGroupId : null;

        return $this->respond([
            'status' => true,
            'data'   => $breakdown,
        ]);
    }

    /**
     * GET /api/salary-structure/employee/(:num)
     */
    public function getEmployeeStructure($employeeId = null)
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $employeeId = (int) $employeeId;
        $saved      = $this->structureModel->where('employee_id', $employeeId)->first();
        if ($saved) {
            return $this->respond([
                'status'    => true,
                'is_saved'  => true,
                'structure' => $saved,
            ]);
        }

        $userInfo = (new UserInfoModel())->where('user_id', $employeeId)->first();
        $gross    = (float) ($userInfo['salary'] ?? 0);

        return $this->respond([
            'status'    => true,
            'is_saved'  => false,
            'structure' => self::calculateBreakdown($gross),
        ]);
    }

    /**
     * POST /api/salary-structure/save
     */
    public function save()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $employeeId = (int) ($this->request->getPost('employee_id') ?? 0);
        $gross      = (float) ($this->request->getPost('gross_salary') ?? 0);

        if ($employeeId <= 0) {
            return $this->failValidationErrors(['employee_id' => 'Please select an employee to save the salary structure.']);
        }
        if ($gross <= 0) {
            return $this->failValidationErrors(['gross_salary' => 'Gross salary must be greater than 0.']);
        }

        $formulaMode   = (string) ($this->request->getPost('formula_mode') ?: 'korvia_statutory');
        $esicMode      = (string) ($this->request->getPost('esic_mode') ?: 'basic_all');
        $pfEnabled     = filter_var($this->request->getPost('pf_enabled') ?? true, FILTER_VALIDATE_BOOLEAN);
        $esicEnabled   = filter_var($this->request->getPost('esic_enabled') ?? true, FILTER_VALIDATE_BOOLEAN);
        $ptRaw         = $this->request->getPost('professional_tax');
        $customPt      = ($ptRaw !== null && $ptRaw !== '') ? (float) $ptRaw : null;
        $syncUserSal   = filter_var($this->request->getPost('sync_user_salary') ?? true, FILTER_VALIDATE_BOOLEAN);
        $salaryGroupId = (int) ($this->request->getPost('salary_group_id') ?? 0);
        $salaryType    = (string) ($this->request->getPost('salary_type') ?: 'fixed_monthly');
        $dailyRate     = (float) ($this->request->getPost('daily_rate') ?? 0);

        if ($salaryGroupId > 0) {
            $group = (new \App\Models\SalaryGroupModel())->find($salaryGroupId);
            if ($group) {
                $pfEnabled   = (bool) $group['pf_enabled'];
                $esicEnabled = (bool) $group['esic_enabled'];
                $customPt    = $group['pt_enabled'] ? (float) $group['pt_amount'] : 0.0;
            }
        }

        $data                    = self::calculateBreakdown($gross, $formulaMode, $esicMode, $pfEnabled, $esicEnabled, $customPt);
        $data['employee_id']     = $employeeId;
        $data['salary_group_id'] = $salaryGroupId > 0 ? $salaryGroupId : null;
        $data['salary_type']     = $salaryType;
        $data['daily_rate']      = $dailyRate;
        $data['created_by']      = (int) ($user->sub ?? 0);

        $existing = $this->structureModel->where('employee_id', $employeeId)->first();
        if ($existing) {
            $this->structureModel->update($existing['id'], $data);
        } else {
            $this->structureModel->insert($data);
        }

        if ($syncUserSal) {
            (new UserInfoModel())->where('user_id', $employeeId)->set(['salary' => $data['gross_salary']])->update();
        }

        return $this->respond([
            'status'  => true,
            'message' => 'Salary structure saved successfully.',
            'data'    => $this->structureModel->where('employee_id', $employeeId)->first(),
        ]);
    }

    /**
     * GET /api/salary-structure/list
     */
    public function list()
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $db   = \Config\Database::connect();
        $rows = $db->table('employee_salary_structures ess')
            ->select('ess.*, ui.firstname, ui.lastname, ui.employee_id as emp_code, d.department_name, sg.group_name, sg.group_code')
            ->join('user_info ui', 'ui.user_id = ess.employee_id', 'left')
            ->join('department d', 'd.id = ui.department_id', 'left')
            ->join('salary_groups sg', 'sg.id = ess.salary_group_id', 'left')
            ->orderBy('ui.employee_id', 'ASC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => $rows,
        ]);
    }

    /**
     * DELETE /api/salary-structure/delete/(:num)
     */
    public function delete($id = null)
    {
        [$user, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $record = $this->structureModel->find((int) $id);
        if (!$record) {
            return $this->failNotFound('Salary structure record not found.');
        }

        $this->structureModel->delete((int) $id);

        return $this->respond([
            'status'  => true,
            'message' => 'Salary structure deleted successfully.',
        ]);
    }

    /**
     * GET /api/salary-structure/export?gross_salary=...&formula_mode=...&esic_mode=...
     */
    public function exportExcel()
    {
        $sessionRole = strtolower((string) (session()->get('role') ?? ''));
        if (!in_array($sessionRole, ['admin', 'hr'], true)) {
            [$user, $error] = $this->checkApiAccess();
            if ($error) {
                return $error;
            }
        }
        if (!can_view_salary()) {
            return $this->response->setStatusCode(403)->setBody('Forbidden: You do not have permission to export salary structure.');
        }

        $gross       = (float) ($this->request->getGet('gross_salary') ?? 27562);
        $formulaMode = (string) ($this->request->getGet('formula_mode') ?: 'korvia_statutory');
        $esicMode    = (string) ($this->request->getGet('esic_mode') ?: 'basic_all');
        $pfEnabled   = filter_var($this->request->getGet('pf_enabled') ?? true, FILTER_VALIDATE_BOOLEAN);
        $esicEnabled = filter_var($this->request->getGet('esic_enabled') ?? true, FILTER_VALIDATE_BOOLEAN);
        $ptRaw       = $this->request->getGet('professional_tax');
        $customPt    = ($ptRaw !== null && $ptRaw !== '') ? (float) $ptRaw : null;

        $b = self::calculateBreakdown($gross, $formulaMode, $esicMode, $pfEnabled, $esicEnabled, $customPt);

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Salary Breakdown');

        $sheet->setCellValue('A1', 'KORVIA SMART - VERTICAL SALARY CALCULATOR');
        $sheet->mergeCells('A1:D1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(13)->getColor()->setRGB('FFFFFF');
        $sheet->getStyle('A1:D1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('0F4A33');

        $sheet->setCellValue('A3', 'Gross Salary (Input)');
        $sheet->setCellValue('B3', $b['gross_salary']);
        $sheet->getStyle('A3:B3')->getFont()->setBold(true);

        $sheet->setCellValue('A5', 'EARNINGS');
        $sheet->setCellValue('B5', 'AMOUNT (INR)');
        $sheet->setCellValue('C5', 'DEDUCTIONS / EMPLOYER COST');
        $sheet->setCellValue('D5', 'AMOUNT (INR)');
        $sheet->getStyle('A5:D5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0F4A33']],
        ]);

        $rows = [
            ['Basic Salary', $b['basic_salary'], 'Employee PF', $b['pf_employee']],
            ['HRA', $b['hra'], 'Employee ESIC', $b['esic_employee']],
            ['Statutory Bonus', $b['statutory_bonus'], 'Professional Tax', $b['professional_tax']],
            ['Other Allowance', $b['other_allowance'], 'Total Employee Deductions', $b['total_employee_deductions']],
            ['Gross Salary', $b['gross_salary'], 'NET Salary', $b['net_salary']],
            ['', '', '', ''],
            ['', '', 'Employer PF', $b['pf_employer']],
            ['', '', 'Employer ESIC', $b['esic_employer']],
            ['', '', 'Total Employer Contributions', $b['total_employer_contributions']],
            ['', '', 'Company CTC', $b['company_ctc']],
            ['', '', 'Annual Company CTC', $b['annual_company_ctc']],
        ];

        $r = 6;
        foreach ($rows as $row) {
            $sheet->setCellValue("A{$r}", $row[0]);
            $sheet->setCellValue("B{$r}", $row[1]);
            $sheet->setCellValue("C{$r}", $row[2]);
            $sheet->setCellValue("D{$r}", $row[3]);
            if (is_numeric($row[1])) {
                $sheet->getStyle("B{$r}")->getNumberFormat()->setFormatCode('#,##0.00');
            }
            if (is_numeric($row[3])) {
                $sheet->getStyle("D{$r}")->getNumberFormat()->setFormatCode('#,##0.00');
            }
            $r++;
        }

        $sheet->getStyle('A5:D16')->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'D9D9D9']]],
        ]);
        foreach (range('A', 'D') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer   = new Xlsx($spreadsheet);
        $filename = 'Korvia_Salary_Structure_' . date('Y_m_d_His') . '.xlsx';

        ob_start();
        $writer->save('php://output');
        $output = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($output);
    }
}
