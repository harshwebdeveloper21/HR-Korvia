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
        return $this->response->setStatusCode(403)->setBody('Access denied. You do not have permission to view salary structures.');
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
        return [null, $this->failForbidden('Forbidden: You do not have permission to view or manage Salary Structure.')];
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

        $assumptions      = $this->getFormulaAssumptions();
        $formulaRules     = $this->getFormulaRulesArray($assumptions);
        $defaultBreakdown = self::calculateBreakdown(27562.0, 'korvia_statutory', 'basic_all', true, true, null, null, $formulaRules);
        $salaryGroups     = (new \App\Models\SalaryGroupModel())->getActiveGroups();

        return view('payroll/salary_structure', [
            'employees'        => $employees,
            'defaultBreakdown' => $defaultBreakdown,
            'salaryGroups'     => $salaryGroups,
            'assumptions'      => $assumptions,
            'formulaRules'     => $formulaRules,
        ]);
    }

    /**
     * Ensure salary_formula_assumptions table exists and seed default 7 items if empty.
     */
    private function ensureFormulaTable(): \CodeIgniter\Database\BaseConnection
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('salary_formula_assumptions')) {
            $db->query("CREATE TABLE IF NOT EXISTS `salary_formula_assumptions` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `rule_key` VARCHAR(60) DEFAULT NULL,
                `title` VARCHAR(120) NOT NULL DEFAULT '',
                `primary_pct` DECIMAL(8,2) DEFAULT NULL,
                `secondary_pct` DECIMAL(8,2) DEFAULT NULL,
                `primary_amount` DECIMAL(12,2) DEFAULT NULL,
                `secondary_amount` DECIMAL(12,2) DEFAULT NULL,
                `description` TEXT NOT NULL,
                `sort_order` INT(11) NOT NULL DEFAULT 1,
                `created_at` DATETIME DEFAULT NULL,
                `updated_at` DATETIME DEFAULT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
        } else {
            $addCols = [
                'rule_key'         => "ALTER TABLE `salary_formula_assumptions` ADD COLUMN `rule_key` VARCHAR(60) DEFAULT NULL AFTER `id`",
                'primary_pct'      => "ALTER TABLE `salary_formula_assumptions` ADD COLUMN `primary_pct` DECIMAL(8,2) DEFAULT NULL AFTER `title`",
                'secondary_pct'    => "ALTER TABLE `salary_formula_assumptions` ADD COLUMN `secondary_pct` DECIMAL(8,2) DEFAULT NULL AFTER `primary_pct`",
                'primary_amount'   => "ALTER TABLE `salary_formula_assumptions` ADD COLUMN `primary_amount` DECIMAL(12,2) DEFAULT NULL AFTER `secondary_pct`",
                'secondary_amount' => "ALTER TABLE `salary_formula_assumptions` ADD COLUMN `secondary_amount` DECIMAL(12,2) DEFAULT NULL AFTER `primary_amount`",
            ];
            foreach ($addCols as $col => $sql) {
                if (!$db->fieldExists($col, 'salary_formula_assumptions')) {
                    $db->query($sql);
                }
            }
        }

        $count = $db->table('salary_formula_assumptions')->countAllResults();
        if ($count === 0) {
            $now = date('Y-m-d H:i:s');
            $defaults = [
                ['rule_key' => 'basic_salary', 'title' => 'Basic Salary', 'primary_pct' => 50.00, 'secondary_pct' => null, 'primary_amount' => 15000.00, 'secondary_amount' => null, 'description' => 'MAX(50% of Gross, ₹15,000).', 'sort_order' => 1],
                ['rule_key' => 'earnings_bonus', 'title' => 'Earnings', 'primary_pct' => 8.33, 'secondary_pct' => 40.00, 'primary_amount' => null, 'secondary_amount' => null, 'description' => 'Korvia Statutory uses 8.33% Statutory Bonus on PF wage + balancing HRA; Standard mode uses 40% HRA + 10% Statutory Bonus + balancing Other Allowance.', 'sort_order' => 2],
                ['rule_key' => 'pf', 'title' => 'PF', 'primary_pct' => 12.00, 'secondary_pct' => 13.00, 'primary_amount' => null, 'secondary_amount' => null, 'description' => 'Employee 12% & Employer 13% calculated on Basic Salary (no fixed cap).', 'sort_order' => 3],
                ['rule_key' => 'esic', 'title' => 'ESIC', 'primary_pct' => 0.75, 'secondary_pct' => 3.25, 'primary_amount' => 21000.00, 'secondary_amount' => null, 'description' => 'Employee 0.75% & Employer 3.25% (rounded up to next ₹1) calculated on Basic Salary (or ≤ ₹21,000 limit when selected).', 'sort_order' => 4],
                ['rule_key' => 'professional_tax', 'title' => 'Professional Tax', 'primary_pct' => null, 'secondary_pct' => null, 'primary_amount' => 200.00, 'secondary_amount' => 12000.00, 'description' => 'Gujarat PT default ₹200/month when Gross ≥ ₹12,000.', 'sort_order' => 5],
                ['rule_key' => 'net_salary', 'title' => 'NET Salary', 'primary_pct' => null, 'secondary_pct' => null, 'primary_amount' => null, 'secondary_amount' => null, 'description' => 'Gross Salary minus (Employee PF + Employee ESIC + Professional Tax).', 'sort_order' => 6],
                ['rule_key' => 'company_ctc', 'title' => 'Company CTC', 'primary_pct' => null, 'secondary_pct' => null, 'primary_amount' => null, 'secondary_amount' => null, 'description' => 'Gross Salary + Employer PF + Employer ESIC.', 'sort_order' => 7],
            ];
            foreach ($defaults as $d) {
                $d['created_at'] = $now;
                $d['updated_at'] = $now;
                $db->table('salary_formula_assumptions')->insert($d);
            }
        } else {
            // Backfill rule_key & numeric values for existing seeded rows if missing
            $backfillMap = [
                'basic salary'     => ['rule_key' => 'basic_salary', 'primary_pct' => 50.00, 'secondary_pct' => null, 'primary_amount' => 15000.00, 'secondary_amount' => null],
                'earnings'         => ['rule_key' => 'earnings_bonus', 'primary_pct' => 8.33, 'secondary_pct' => 40.00, 'primary_amount' => null, 'secondary_amount' => null],
                'pf'               => ['rule_key' => 'pf', 'primary_pct' => 12.00, 'secondary_pct' => 13.00, 'primary_amount' => null, 'secondary_amount' => null],
                'esic'             => ['rule_key' => 'esic', 'primary_pct' => 0.75, 'secondary_pct' => 3.25, 'primary_amount' => 21000.00, 'secondary_amount' => null],
                'professional tax' => ['rule_key' => 'professional_tax', 'primary_pct' => null, 'secondary_pct' => null, 'primary_amount' => 200.00, 'secondary_amount' => 12000.00],
                'net salary'       => ['rule_key' => 'net_salary', 'primary_pct' => null, 'secondary_pct' => null, 'primary_amount' => null, 'secondary_amount' => null],
                'company ctc'      => ['rule_key' => 'company_ctc', 'primary_pct' => null, 'secondary_pct' => null, 'primary_amount' => null, 'secondary_amount' => null],
            ];
            $existingRows = $db->table('salary_formula_assumptions')->where("(rule_key IS NULL OR rule_key = '')")->get()->getResultArray();
            foreach ($existingRows as $er) {
                $key = strtolower(trim((string) ($er['title'] ?? '')));
                if (isset($backfillMap[$key])) {
                    $db->table('salary_formula_assumptions')->where('id', (int) $er['id'])->update($backfillMap[$key]);
                }
            }
        }
        return $db;
    }

    public static function getActiveAssumptionsList(): array
    {
        try {
            $db = \Config\Database::connect();
            if (!$db->tableExists('salary_formula_assumptions')) {
                return [];
            }
            return $db->table('salary_formula_assumptions')
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    public static function getActiveFormulaRules(): array
    {
        return self::getFormulaRulesArray(self::getActiveAssumptionsList());
    }

    private static function getFormulaRulesArray(array $assumptions): array
    {
        $rules = [
            'basic_pct'          => 50.0,
            'basic_min_amount'   => 15000.0,
            'bonus_pct'          => 8.33,
            'std_hra_pct'        => 40.0,
            'pf_emp_pct'         => 12.0,
            'pf_er_pct'          => 13.0,
            'esic_emp_pct'       => 0.75,
            'esic_er_pct'        => 3.25,
            'esic_limit_amount'  => 21000.0,
            'pt_amount'          => 200.0,
            'pt_gross_threshold' => 12000.0,
        ];
        foreach ($assumptions as $a) {
            $rk = (string) ($a['rule_key'] ?? '');
            if ($rk === 'basic_salary') {
                if ($a['primary_pct'] !== null && $a['primary_pct'] !== '') $rules['basic_pct'] = (float) $a['primary_pct'];
                if ($a['primary_amount'] !== null && $a['primary_amount'] !== '') $rules['basic_min_amount'] = (float) $a['primary_amount'];
            } elseif ($rk === 'earnings_bonus') {
                if ($a['primary_pct'] !== null && $a['primary_pct'] !== '') $rules['bonus_pct'] = (float) $a['primary_pct'];
                if ($a['secondary_pct'] !== null && $a['secondary_pct'] !== '') $rules['std_hra_pct'] = (float) $a['secondary_pct'];
            } elseif ($rk === 'pf') {
                if ($a['primary_pct'] !== null && $a['primary_pct'] !== '') $rules['pf_emp_pct'] = (float) $a['primary_pct'];
                if ($a['secondary_pct'] !== null && $a['secondary_pct'] !== '') $rules['pf_er_pct'] = (float) $a['secondary_pct'];
            } elseif ($rk === 'esic') {
                if ($a['primary_pct'] !== null && $a['primary_pct'] !== '') $rules['esic_emp_pct'] = (float) $a['primary_pct'];
                if ($a['secondary_pct'] !== null && $a['secondary_pct'] !== '') $rules['esic_er_pct'] = (float) $a['secondary_pct'];
                if ($a['primary_amount'] !== null && $a['primary_amount'] !== '') $rules['esic_limit_amount'] = (float) $a['primary_amount'];
            } elseif ($rk === 'professional_tax') {
                if ($a['primary_amount'] !== null && $a['primary_amount'] !== '') $rules['pt_amount'] = (float) $a['primary_amount'];
                if ($a['secondary_amount'] !== null && $a['secondary_amount'] !== '') $rules['pt_gross_threshold'] = (float) $a['secondary_amount'];
            }
        }
        return $rules;
    }

    private function getFormulaAssumptions(): array
    {
        try {
            $db = $this->ensureFormulaTable();
            return $db->table('salary_formula_assumptions')
                ->orderBy('sort_order', 'ASC')
                ->orderBy('id', 'ASC')
                ->get()
                ->getResultArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * POST /api/salary-structure/formula/save
     */
    public function saveFormula()
    {
        [, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $input = $this->request->getJSON(true);
        if (!is_array($input)) {
            $input = $this->request->getPost();
        }

        $id              = (int) ($input['id'] ?? 0);
        $ruleKey         = trim((string) ($input['rule_key'] ?? ''));
        $title           = trim((string) ($input['title'] ?? ''));
        $description     = trim((string) ($input['description'] ?? ''));
        $sortOrder       = (int) ($input['sort_order'] ?? 0);
        $primaryPct      = ($input['primary_pct'] ?? null) !== '' && ($input['primary_pct'] ?? null) !== null ? round((float) $input['primary_pct'], 2) : null;
        $secondaryPct    = ($input['secondary_pct'] ?? null) !== '' && ($input['secondary_pct'] ?? null) !== null ? round((float) $input['secondary_pct'], 2) : null;
        $primaryAmount   = ($input['primary_amount'] ?? null) !== '' && ($input['primary_amount'] ?? null) !== null ? round((float) $input['primary_amount'], 2) : null;
        $secondaryAmount = ($input['secondary_amount'] ?? null) !== '' && ($input['secondary_amount'] ?? null) !== null ? round((float) $input['secondary_amount'], 2) : null;

        if ($title === '') {
            return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'Formula title is required.']);
        }
        if ($description === '') {
            return $this->response->setStatusCode(422)->setJSON(['status' => false, 'message' => 'Formula description is required.']);
        }

        $db  = $this->ensureFormulaTable();
        $now = date('Y-m-d H:i:s');
        if ($sortOrder <= 0) {
            $sortOrder = (int) $db->table('salary_formula_assumptions')->countAllResults() + 1;
        }

        $data = [
            'rule_key'         => $ruleKey !== '' ? $ruleKey : 'custom',
            'title'            => $title,
            'primary_pct'      => $primaryPct,
            'secondary_pct'    => $secondaryPct,
            'primary_amount'   => $primaryAmount,
            'secondary_amount' => $secondaryAmount,
            'description'      => $description,
            'sort_order'       => $sortOrder,
            'updated_at'       => $now,
        ];

        if ($id > 0) {
            $db->table('salary_formula_assumptions')->where('id', $id)->update($data);
        } else {
            $data['created_at'] = $now;
            $db->table('salary_formula_assumptions')->insert($data);
        }

        $assumptions = $this->getFormulaAssumptions();
        $rules       = $this->getFormulaRulesArray($assumptions);

        return $this->respond([
            'status'      => true,
            'message'     => $id > 0 ? 'Formula updated successfully.' : 'Formula added successfully.',
            'assumptions' => $assumptions,
            'rules'       => $rules,
            'breakdown'   => self::calculateBreakdown(27562.0, 'korvia_statutory', 'basic_all', true, true, null, null, $rules),
        ]);
    }

    /**
     * DELETE /api/salary-structure/formula/delete/(:num)
     */
    public function deleteFormula($id = null)
    {
        [, $error] = $this->checkApiAccess();
        if ($error) {
            return $error;
        }

        $db = $this->ensureFormulaTable();
        $db->table('salary_formula_assumptions')->where('id', (int) $id)->delete();

        $assumptions = $this->getFormulaAssumptions();
        $rules       = $this->getFormulaRulesArray($assumptions);

        return $this->respond([
            'status'      => true,
            'message'     => 'Formula removed.',
            'assumptions' => $assumptions,
            'rules'       => $rules,
            'breakdown'   => self::calculateBreakdown(27562.0, 'korvia_statutory', 'basic_all', true, true, null, null, $rules),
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
        ?float $overrideBasic = null,
        ?array $rules = null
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

        if ($rules === null) {
            $rules = self::getActiveFormulaRules();
        }

        $basicPct     = (float) ($rules['basic_pct'] ?? 50.0) / 100.0;
        $basicMinAmt  = (float) ($rules['basic_min_amount'] ?? 15000.0);
        $bonusPct     = (float) ($rules['bonus_pct'] ?? 8.33) / 100.0;
        $stdHraPct    = (float) ($rules['std_hra_pct'] ?? 40.0) / 100.0;
        $pfEmpRate    = (float) ($rules['pf_emp_pct'] ?? 12.0) / 100.0;
        $pfErRate     = (float) ($rules['pf_er_pct'] ?? 13.0) / 100.0;
        $esicEmpRate  = (float) ($rules['esic_emp_pct'] ?? 0.75) / 100.0;
        $esicErRate   = (float) ($rules['esic_er_pct'] ?? 3.25) / 100.0;
        $esicLimitAmt = (float) ($rules['esic_limit_amount'] ?? 21000.0);
        $ptAmt        = (float) ($rules['pt_amount'] ?? 200.0);
        $ptThreshold  = (float) ($rules['pt_gross_threshold'] ?? 12000.0);

        // 1. Basic = custom override (clamped to [0, Gross]) OR MAX(Basic% of Gross, Basic Min), capped at Gross
        if ($overrideBasic !== null && $overrideBasic >= 0.0) {
            $basic = $gross > 0 ? (float) round(min($gross, max($overrideBasic, 0.0)), 0) : 0.0;
        } else {
            $basic = $gross > 0 ? (float) round(min($gross, max($gross * $basicPct, $basicMinAmt)), 0) : 0.0;
        }

        // 2. Earnings breakdown (rounded to whole rupees)
        if ($formulaMode === 'standard_40_10') {
            $hra            = (float) round($basic * $stdHraPct, 0);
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
            // Korvia Statutory: Basic = MinAmt (or Basic%), Statutory Bonus = Bonus% of PF wage, HRA balances Gross
            $bonusWage      = min($basic, $basicMinAmt);
            $statutoryBonus = (float) round($bonusWage * $bonusPct, 0);
            if ($basic + $statutoryBonus > $gross) {
                $statutoryBonus = (float) round(max($gross - $basic, 0.0), 0);
            }
            $hra            = (float) round(max($gross - $basic - $statutoryBonus, 0.0), 0);
            $otherAllowance = 0.0;
        }

        // 3. PF (Employee % & Employer % on Basic Salary, no fixed cap)
        $pfWage     = $pfEnabled ? $basic : 0.0;
        $pfEmployee = $pfEnabled ? (float) round($pfWage * $pfEmpRate, 0) : 0.0;
        $pfEmployer = $pfEnabled ? (float) round($pfWage * $pfErRate, 0) : 0.0;

        // 4. ESIC (Employee % & Employer %, rounded up to next rupee per ESIC rules)
        $esicEmployee = 0.0;
        $esicEmployer = 0.0;
        if ($esicEnabled && $gross > 0) {
            if ($esicMode === 'gross_21000') {
                if ($gross <= $esicLimitAmt) {
                    $esicEmployee = (float) ceil($gross * $esicEmpRate);
                    $esicEmployer = (float) ceil($gross * $esicErRate);
                }
            } elseif ($esicMode === 'basic_21000') {
                if ($basic <= $esicLimitAmt) {
                    $esicEmployee = (float) ceil($basic * $esicEmpRate);
                    $esicEmployer = (float) ceil($basic * $esicErRate);
                }
            } else {
                // basic_all (default): Always calculate ESIC on Basic Salary
                $esicEmployee = (float) ceil($basic * $esicEmpRate);
                $esicEmployer = (float) ceil($basic * $esicErRate);
            }
        }

        // 5. Professional Tax
        $professionalTax = $customPt !== null
            ? max(round($customPt, 2), 0.0)
            : ($gross >= $ptThreshold ? $ptAmt : 0.0);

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
