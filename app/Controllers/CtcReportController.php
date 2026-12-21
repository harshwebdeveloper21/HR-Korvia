<?php

namespace App\Controllers;

use App\Models\BranchModel;
use App\Models\DepartmentModel;
use App\Models\DesignationModel;
use App\Services\AuthService;
use Dompdf\Dompdf;
use Dompdf\Options;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class CtcReportController extends BaseController
{
    protected AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
    }

    /**
     * Authorize salary-view permission.
     */
    protected function authorize(bool $isJson = false)
    {
        $user = $this->authService->check();
        if (!$user) {
            return $isJson
                ? $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized'])
                : redirect()->to('/login');
        }
        $role = strtolower((string) ($user->role ?? session()->get('role') ?? ''));
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true) || !can_view_salary(null, $user)) {
            return $isJson
                ? $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden: You do not have permission to view salary/CTC data.'])
                : $this->response->setStatusCode(403)->setBody('Access denied. You do not have permission to view CTC Report.');
        }
        return null;
    }

    /**
     * GET /ctcReport
     */
    public function index()
    {
        if ($denied = $this->authorize(false)) {
            return $denied;
        }

        $activeBranch = (string) (session()->get('admin_active_branch') ?? '');
        $branches     = (new BranchModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll();
        $departments  = (new DepartmentModel())->orderBy('department_name', 'ASC')->findAll();
        $designations = (new DesignationModel())->orderBy('designation_name', 'ASC')->findAll();

        $db = \Config\Database::connect();
        $employees = $db->table('users u')
            ->select('u.id, u.username, ui.employee_id, ui.firstname, ui.lastname, u.branch_id, COALESCE(ui.department_id, u.department_id) AS department_id, ui.designation_id')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.is_deleted', 0)
            ->whereIn('u.role', ['hr', 'branch_admin', 'department_manager', 'employee'])
            ->orderBy('ui.firstname', 'ASC')
            ->orderBy('u.username', 'ASC')
            ->get()
            ->getResultArray();

        return view('report/ctcReport', [
            'branches'     => $branches,
            'departments'  => $departments,
            'designations' => $designations,
            'employees'    => $employees,
            'activeBranch' => $activeBranch,
        ]);
    }

    /**
     * GET /ctcReport/view/(:num)
     */
    public function view($userId = null)
    {
        if ($denied = $this->authorize(false)) {
            return $denied;
        }

        $uid = (int) $userId;
        if ($uid <= 0) {
            return redirect()->to('/ctcReport');
        }

        $result = $this->buildCtcReportData([
            'branch_id'      => '',
            'department_id'  => '',
            'designation_id' => '',
            'employee_id'    => (string) $uid,
            'status'         => '',
            'search'         => '',
        ]);

        $employee = $result['rows'][0] ?? null;
        if (!$employee) {
            return redirect()->to('/ctcReport')->with('error', 'Employee CTC record not found.');
        }

        return view('report/ctcReportView', [
            'employee' => $employee,
        ]);
    }

    /**
     * POST /ctc-report/update-salary/(:num)
     */
    public function updateSalary($userId = null)
    {
        if ($denied = $this->authorize(true)) {
            return $denied;
        }

        $employeeId = (int) $userId;
        if ($employeeId <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Invalid employee ID.',
            ]);
        }

        $db = \Config\Database::connect();
        $userRow = $db->table('users')
            ->select('id')
            ->where('id', $employeeId)
            ->where('is_deleted', 0)
            ->get()
            ->getRowArray();

        if (!$userRow) {
            return $this->response->setStatusCode(404)->setJSON([
                'status'  => 'error',
                'message' => 'Employee not found.',
            ]);
        }

        $salaryGroup = $this->request->getPost('salary_group_id');
        $salaryGroup = ($salaryGroup !== null && $salaryGroup !== '') ? (int) $salaryGroup : null;
        $gross       = max(0, (float) ($this->request->getPost('gross_salary') ?? 0));
        $basic       = max(0, (float) ($this->request->getPost('basic_salary') ?? 0));
        $hra         = max(0, (float) ($this->request->getPost('hra') ?? 0));
        $statBonus   = max(0, (float) ($this->request->getPost('statutory_bonus') ?? 0));
        $otherAllow  = max(0, (float) ($this->request->getPost('other_allowance') ?? 0));
        $pfEmp       = max(0, (float) ($this->request->getPost('pf_employee') ?? 0));
        $pfEr        = max(0, (float) ($this->request->getPost('pf_employer') ?? 0));
        $esicEmp     = max(0, (float) ($this->request->getPost('esic_employee') ?? 0));
        $esicEr      = max(0, (float) ($this->request->getPost('esic_employer') ?? 0));
        $pt          = max(0, (float) ($this->request->getPost('professional_tax') ?? 0));

        if ($gross <= 0 && ($basic + $hra + $statBonus + $otherAllow) > 0) {
            $gross = $basic + $hra + $statBonus + $otherAllow;
        }

        if ($gross > 0 && $basic > $gross + 0.01) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'Basic Salary cannot exceed Gross Salary.',
            ]);
        }

        if ($gross > 0 && ($basic + $hra + $statBonus + $otherAllow) > $gross + 0.01) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'Sum of Basic, HRA, Statutory Bonus, and Other Allowance cannot exceed Gross Salary.',
            ]);
        }

        $totEmpDed    = $pfEmp + $esicEmp + $pt;
        $totErContrib = $pfEr + $esicEr;
        $companyCtc   = $gross + $totErContrib;
        $annualCtc    = $companyCtc * 12;
        $netSalary    = max(0, $gross - $totEmpDed);

        try {
            $actor   = $this->authService->check();
            $actorId = (int) ($actor->sub ?? session()->get('user_id') ?? 0);

            if ($db->tableExists('employee_salary_structures')) {
                $essCols = array_flip($db->getFieldNames('employee_salary_structures'));
                $essData = array_intersect_key([
                    'employee_id'                  => $employeeId,
                    'salary_group_id'              => $salaryGroup,
                    'salary_type'                  => 'fixed_monthly',
                    'formula_mode'                 => 'korvia_statutory',
                    'esic_mode'                    => 'basic_all',
                    'gross_salary'                 => round($gross, 2),
                    'basic_salary'                 => round($basic, 2),
                    'hra'                          => round($hra, 2),
                    'statutory_bonus'              => round($statBonus, 2),
                    'other_allowance'              => round($otherAllow, 2),
                    'pf_enabled'                   => ($pfEmp > 0 || $pfEr > 0) ? 1 : 0,
                    'pf_employee'                  => round($pfEmp, 2),
                    'pf_employer'                  => round($pfEr, 2),
                    'esic_enabled'                 => ($esicEmp > 0 || $esicEr > 0) ? 1 : 0,
                    'esic_employee'                => round($esicEmp, 2),
                    'esic_employer'                => round($esicEr, 2),
                    'professional_tax'             => round($pt, 2),
                    'total_employee_deductions'    => round($totEmpDed, 2),
                    'net_salary'                   => round($netSalary, 2),
                    'total_employer_contributions' => round($totErContrib, 2),
                    'company_ctc'                  => round($companyCtc, 2),
                    'annual_company_ctc'           => round($annualCtc, 2),
                    'updated_at'                   => date('Y-m-d H:i:s'),
                ], $essCols);

                $existing = $db->table('employee_salary_structures')
                    ->where('employee_id', $employeeId)
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getRowArray();

                if ($existing) {
                    $db->table('employee_salary_structures')
                        ->where('id', (int) $existing['id'])
                        ->update($essData);
                } else {
                    if (isset($essCols['created_by'])) {
                        $essData['created_by'] = $actorId ?: null;
                    }
                    if (isset($essCols['created_at'])) {
                        $essData['created_at'] = date('Y-m-d H:i:s');
                    }
                    $db->table('employee_salary_structures')->insert($essData);
                }
            }

            if ($gross > 0 && $db->tableExists('user_info')) {
                $db->table('user_info')
                    ->where('user_id', $employeeId)
                    ->update(['salary' => round($gross, 2)]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Salary breakdown updated successfully.',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'CTC updateSalary failed for user ' . $employeeId . ': ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to save salary breakdown. Please try again.',
            ]);
        }
    }

    /**
     * GET /ctc-report/data
     */
    public function fetchData()
    {
        if ($denied = $this->authorize(true)) {
            return $denied;
        }

        $filters = $this->collectFilters();
        $result  = $this->buildCtcReportData($filters);

        return $this->response->setJSON([
            'status'  => 'success',
            'summary' => $result['summary'],
            'totals'  => $result['totals'],
            'rows'    => $result['rows'],
        ]);
    }

    /**
     * GET /ctc-report/export-excel
     */
    public function exportExcel()
    {
        if ($denied = $this->authorize(false)) {
            return $denied;
        }

        $filters = $this->collectFilters();
        $result  = $this->buildCtcReportData($filters);
        $rows    = $result['rows'];
        $totals  = $result['totals'];
        $summary = $result['summary'];

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('CTC Report');

        $sheet->setCellValue('A1', 'CTC Report (Cost to Company)');
        $sheet->mergeCells('A1:Q1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14)->getColor()->setARGB('FF0B3D2E');
        $sheet->setCellValue('A2', 'Generated: ' . date('d M Y, h:i A') . ' | Total Employees: ' . $summary['total_employees'] . ' | Total Monthly CTC: ₹' . $this->formatInrPlain($summary['total_monthly_ctc']) . ' | Total Annual CTC: ₹' . $this->formatInrPlain($summary['total_annual_ctc']));
        $sheet->mergeCells('A2:Q2');
        $sheet->getStyle('A2')->getFont()->setSize(10)->getColor()->setARGB('FF475569');

        $headers = [
            'Sr No', 'Employee Code', 'Name', 'Branch', 'Department', 'Designation',
            'Basic', 'Bonus', 'HRA', 'Gross',
            'Employee PF', 'Employee ESI',
            'Employer PF', 'Employer ESI', 'Gratuity', 'Other Benefits',
            'Monthly CTC', 'Annual CTC',
        ];
        $sheet->fromArray($headers, null, 'A4');

        $headerStyle = [
            'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF0B3D2E']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FFCBD5E1']]],
        ];
        $sheet->getStyle('A4:R4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(4)->setRowHeight(24);

        $r = 5;
        foreach ($rows as $idx => $row) {
            $sheet->fromArray([
                $idx + 1,
                $row['employee_code'],
                $row['name'],
                $row['branch_name'],
                $row['department_name'],
                $row['designation_name'],
                (float) $row['basic_salary'],
                (float) $row['statutory_bonus'],
                (float) $row['hra'],
                (float) $row['gross_salary'],
                (float) $row['pf_employee'],
                (float) $row['esic_employee'],
                (float) $row['pf_employer'],
                (float) $row['esic_employer'],
                (float) $row['gratuity'],
                (float) $row['other_benefits'],
                (float) $row['monthly_ctc'],
                (float) $row['annual_ctc'],
            ], null, 'A' . $r);
            $r++;
        }

        // Totals row
        $sheet->fromArray([
            '', '', 'TOTAL (' . count($rows) . ' Employees)', '', '', '',
            (float) $totals['basic_salary'],
            (float) $totals['statutory_bonus'],
            (float) $totals['hra'],
            (float) $totals['gross_salary'],
            (float) $totals['pf_employee'],
            (float) $totals['esic_employee'],
            (float) $totals['pf_employer'],
            (float) $totals['esic_employer'],
            (float) $totals['gratuity'],
            (float) $totals['other_benefits'],
            (float) $totals['monthly_ctc'],
            (float) $totals['annual_ctc'],
        ], null, 'A' . $r);
        $sheet->getStyle('A' . $r . ':R' . $r)->applyFromArray([
            'font'    => ['bold' => true, 'color' => ['argb' => 'FF0F172A']],
            'fill'    => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFE2E8F0']],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => 'FF94A3B8']]],
        ]);

        // Indian currency format on numeric columns G..R
        $sheet->getStyle('G5:R' . $r)->getNumberFormat()->setFormatCode('₹#,##,##0.00');
        $sheet->getStyle('G5:R' . $r)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

        foreach (range('A', 'R') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'CTC_Report_' . date('Ymd_His') . '.xlsx';
        $writer   = new Xlsx($spreadsheet);

        ob_start();
        $writer->save('php://output');
        $excelData = ob_get_clean();

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setHeader('Cache-Control', 'max-age=0')
            ->setBody($excelData);
    }

    /**
     * GET /ctc-report/export-pdf
     */
    public function exportPdf()
    {
        if ($denied = $this->authorize(false)) {
            return $denied;
        }

        $filters = $this->collectFilters();
        $result  = $this->buildCtcReportData($filters);

        $html = view('report/ctcReportPdf', [
            'rows'    => $result['rows'],
            'totals'  => $result['totals'],
            'summary' => $result['summary'],
            'filters' => $filters,
        ]);

        $options = new Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'CTC_Report_' . date('Ymd_His') . '.pdf';
        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    protected function collectFilters(): array
    {
        $branchParam = $this->request->getGet('branch_id');
        if ($branchParam === null) {
            $branchParam = (string) (session()->get('admin_active_branch') ?? '');
        }

        return [
            'branch_id'      => trim((string) $branchParam),
            'department_id'  => trim((string) ($this->request->getGet('department_id') ?? '')),
            'designation_id' => trim((string) ($this->request->getGet('designation_id') ?? '')),
            'employee_id'    => trim((string) ($this->request->getGet('employee_id') ?? '')),
            'status'         => strtolower(trim((string) ($this->request->getGet('status') ?? ''))),
            'search'         => trim((string) ($this->request->getGet('search') ?? '')),
        ];
    }

    /**
     * Build CTC rows strictly from DB values (no hardcoded PF/ESI/Gratuity rates).
     * Priority: employee_salary_structures -> latest payroll row -> user_info.salary.
     */
    protected function buildCtcReportData(array $filters): array
    {
        $db = \Config\Database::connect();

        $builder = $db->table('users u')
            ->select("
                u.id AS user_id,
                u.username,
                u.email,
                u.role,
                u.branch_id,
                COALESCE(ui.department_id, u.department_id) AS dept_id,
                ui.designation_id,
                ui.employee_id AS employee_code,
                ui.firstname,
                ui.lastname,
                ui.joining_date,
                ui.status AS emp_status,
                ui.salary AS base_salary,
                b.name AS branch_name,
                d.department_name,
                des.designation_name
            ")
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(ui.department_id, u.department_id)', 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->where('u.is_deleted', 0)
            ->whereIn('u.role', ['hr', 'branch_admin', 'department_manager', 'employee']);

        if ($filters['branch_id'] !== '') {
            $builder->where('u.branch_id', (int) $filters['branch_id']);
        }
        if ($filters['department_id'] !== '') {
            $builder->where('COALESCE(ui.department_id, u.department_id)', (int) $filters['department_id']);
        }
        if ($filters['designation_id'] !== '') {
            $builder->where('ui.designation_id', (int) $filters['designation_id']);
        }
        if ($filters['employee_id'] !== '') {
            $builder->where('u.id', (int) $filters['employee_id']);
        }
        if ($filters['status'] === 'active') {
            $builder->groupStart()
                ->where('LOWER(COALESCE(ui.status, "active"))', 'active')
                ->orWhere('ui.status', '')
                ->orWhere('ui.status IS NULL', null, false)
                ->groupEnd();
        } elseif ($filters['status'] === 'inactive') {
            $builder->where('LOWER(COALESCE(ui.status, "active")) !=', 'active')
                ->where('ui.status !=', '')
                ->where('ui.status IS NOT NULL', null, false);
        }

        $users = $builder->orderBy('ui.firstname', 'ASC')->orderBy('u.username', 'ASC')->get()->getResultArray();

        // Index latest employee_salary_structures by employee_id
        $structuresByEmp = [];
        if ($db->tableExists('employee_salary_structures')) {
            $structs = $db->table('employee_salary_structures')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();
            foreach ($structs as $st) {
                $eid = (int) ($st['employee_id'] ?? 0);
                if ($eid > 0 && !isset($structuresByEmp[$eid])) {
                    $structuresByEmp[$eid] = $st;
                }
            }
        }

        // Index latest payroll row by user_id
        $payrollsByEmp = [];
        if ($db->tableExists('payroll')) {
            $payrolls = $db->table('payroll')
                ->orderBy('month_year', 'DESC')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();
            foreach ($payrolls as $pr) {
                $uid = (int) ($pr['user_id'] ?? 0);
                if ($uid > 0 && !isset($payrollsByEmp[$uid])) {
                    $payrollsByEmp[$uid] = $pr;
                }
            }
        }

        $rows   = [];
        $totals = [
            'basic_salary'    => 0.0,
            'statutory_bonus' => 0.0,
            'hra'             => 0.0,
            'gross_salary'    => 0.0,
            'pf_employee'     => 0.0,
            'esic_employee'   => 0.0,
            'other_allowance' => 0.0,
            'pf_employer'     => 0.0,
            'esic_employer'   => 0.0,
            'gratuity'        => 0.0,
            'other_benefits'  => 0.0,
            'monthly_ctc'     => 0.0,
            'annual_ctc'      => 0.0,
        ];

        $searchNeedle = strtolower($filters['search']);

        foreach ($users as $u) {
            $uid  = (int) $u['user_id'];
            $name = trim(((string) ($u['firstname'] ?? '')) . ' ' . ((string) ($u['lastname'] ?? '')));
            if ($name === '') {
                $name = (string) ($u['username'] ?? ('Employee #' . $uid));
            }
            $empCode    = (string) ($u['employee_code'] ?: ('EMP-' . $uid));
            $branchName = (string) ($u['branch_name'] ?: '-');
            $deptName   = (string) ($u['department_name'] ?: '-');
            $desigName  = (string) ($u['designation_name'] ?: '-');
            $statusRaw  = strtolower(trim((string) ($u['emp_status'] ?? 'active')));
            $isActive   = ($statusRaw === '' || $statusRaw === 'active');

            if ($searchNeedle !== '') {
                $haystack = strtolower($empCode . ' ' . $name . ' ' . $branchName . ' ' . $deptName . ' ' . $desigName);
                if (strpos($haystack, $searchNeedle) === false) {
                    continue;
                }
            }

            $source          = 'Base Salary (user_info)';
            $sourcePeriod    = '-';
            $salaryGroupId   = null;
            $professionalTax = 0.0;
            $basic           = 0.0;
            $hra            = 0.0;
            $pfEmployee     = 0.0;
            $esicEmployee   = 0.0;
            $statutoryBonus = 0.0;
            $otherAllowance = 0.0;
            $gross          = 0.0;
            $pfEmployer     = 0.0;
            $esicEmployer   = 0.0;
            $gratuity       = 0.0; // Not stored in DB
            $otherBenefits  = 0.0; // Insurance / other benefits not stored in DB
            $yearlyBenefits = 0.0; // Counted once in annual CTC (not stored in DB)
            $monthlyCtc     = 0.0;
            $annualCtc      = 0.0;

            if (isset($structuresByEmp[$uid])) {
                $s               = $structuresByEmp[$uid];
                $source          = 'Salary Structure';
                $salaryGroupId   = !empty($s['salary_group_id']) ? (int) $s['salary_group_id'] : null;
                $professionalTax = (float) ($s['professional_tax'] ?? 0);
                $basic           = (float) ($s['basic_salary'] ?? 0);
                $hra            = (float) ($s['hra'] ?? 0);
                $pfEmployee     = (float) ($s['pf_employee'] ?? 0);
                $esicEmployee   = (float) ($s['esic_employee'] ?? 0);
                $statutoryBonus = (float) ($s['statutory_bonus'] ?? 0);
                $otherAllowance = (float) ($s['other_allowance'] ?? 0);
                $gross          = (float) ($s['gross_salary'] ?? 0);
                $pfEmployer     = (float) ($s['pf_employer'] ?? 0);
                $esicEmployer   = (float) ($s['esic_employer'] ?? 0);
                $monthlyCtc     = (float) ($s['company_ctc'] ?? 0);
                $annualCtc      = (float) ($s['annual_company_ctc'] ?? 0);
            } elseif (isset($payrollsByEmp[$uid])) {
                $p              = $payrollsByEmp[$uid];
                $source         = 'Latest Payroll';
                $sourcePeriod   = (string) ($p['month_year'] ?? '-');
                $basic          = (float) ($p['basic_salary'] ?? 0);
                $hra            = (float) ($p['hra'] ?? 0);
                $pfEmployee     = (float) ($p['pf_employee'] ?? 0);
                $esicEmployee   = (float) ($p['esic_employee'] ?? 0);
                $statutoryBonus = (float) ($p['statutory_bonus'] ?? 0);
                $otherAllowance = (float) ($p['other_allowance'] ?? 0);
                $gross          = (float) ($p['salary_amount'] ?? 0);
                $pfEmployer     = (float) ($p['pf_employer'] ?? 0);
                $esicEmployer   = (float) ($p['esic_employer'] ?? 0);
                $monthlyCtc     = (float) ($p['company_ctc'] ?? 0);
                $annualCtc      = (float) ($p['annual_company_ctc'] ?? 0);
            } else {
                $gross = (float) ($u['base_salary'] ?? 0);
            }

            // Never add employee deductions (PF/ESI/PT/Tax) on top of gross.
            if ($monthlyCtc <= 0) {
                $monthlyCtc = $gross + $pfEmployer + $esicEmployer + $gratuity + $otherBenefits;
            }
            if ($annualCtc <= 0) {
                $annualCtc = ($monthlyCtc * 12) + $yearlyBenefits;
            }

            $joiningFormatted = !empty($u['joining_date']) ? date('d M Y', strtotime($u['joining_date'])) : '-';

            $row = [
                'user_id'          => $uid,
                'employee_code'    => $empCode,
                'name'             => $name,
                'branch_name'      => $branchName,
                'department_name'  => $deptName,
                'designation_name' => $desigName,
                'joining_date'     => $joiningFormatted,
                'is_active'        => $isActive,
                'status_label'     => $isActive ? 'Active' : ucfirst($statusRaw),
                'source'           => $source,
                'source_period'    => $sourcePeriod,
                'salary_group_id'  => $salaryGroupId,
                'professional_tax' => round($professionalTax, 2),
                'basic_salary'     => round($basic, 2),
                'hra'              => round($hra, 2),
                'pf_employee'      => round($pfEmployee, 2),
                'esic_employee'    => round($esicEmployee, 2),
                'statutory_bonus'  => round($statutoryBonus, 2),
                'other_allowance'  => round($otherAllowance, 2),
                'gross_salary'     => round($gross, 2),
                'pf_employer'      => round($pfEmployer, 2),
                'esic_employer'    => round($esicEmployer, 2),
                'gratuity'         => round($gratuity, 2),
                'other_benefits'   => round($otherBenefits, 2),
                'yearly_benefits'  => round($yearlyBenefits, 2),
                'monthly_ctc'      => round($monthlyCtc, 2),
                'annual_ctc'       => round($annualCtc, 2),
            ];

            $rows[] = $row;

            foreach ($totals as $k => $v) {
                $totals[$k] += (float) $row[$k];
            }
        }

        foreach ($totals as $k => $v) {
            $totals[$k] = round($v, 2);
        }

        $totalEmployees = count($rows);
        $avgAnnualCtc   = $totalEmployees > 0 ? round($totals['annual_ctc'] / $totalEmployees, 2) : 0.0;

        return [
            'rows'    => $rows,
            'totals'  => $totals,
            'summary' => [
                'total_employees'   => $totalEmployees,
                'total_monthly_ctc' => $totals['monthly_ctc'],
                'total_annual_ctc'  => $totals['annual_ctc'],
                'avg_annual_ctc'    => $avgAnnualCtc,
            ],
        ];
    }

    protected function formatInrPlain(float $num): string
    {
        return number_format($num, 2);
    }
}
