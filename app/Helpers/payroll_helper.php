<?php

/**
 * Shared Payroll Helper functions and constants.
 */

if (!defined('DIRECT_DAILY_PAYROLL_LABEL')) {
    define('DIRECT_DAILY_PAYROLL_LABEL', 'Direct Daily Payroll');
}

if (!defined('REMAINING_LEAVE_BALANCE_LABEL')) {
    define('REMAINING_LEAVE_BALANCE_LABEL', 'Remaining Leave Balance');
}

if (!defined('DEFAULT_TOTAL_LEAVE_BALANCE')) {
    define('DEFAULT_TOTAL_LEAVE_BALANCE', 180.0);
}

if (!function_exists('roundSalary')) {
    /**
     * Always round final salary/payroll amount UP to the next whole number (ceiling).
     *
     * Normalizes to 2 decimal places using integer paise/cents arithmetic first
     * to avoid floating-point representation errors (e.g. 1050.0000000001 -> 1050,
     * 0.1 + 0.2 -> 1).
     *
     * @param float|int|string $amount
     * @return int
     */
    function roundSalary($amount): int
    {
        $numeric = (float) $amount;
        if ($numeric <= 0.0) {
            return 0;
        }

        // Convert to integer paise/cents (2 decimal places) to eliminate float noise
        $paise = (int) round($numeric * 100);
        if ($paise <= 0) {
            return 0;
        }

        // Integer ceiling division by 100: (paise + 99) / 100
        return intdiv($paise + 99, 100);
    }
}

if (!defined('DEFAULT_LEAVE_EXPIRY_DAYS')) {
    define('DEFAULT_LEAVE_EXPIRY_DAYS', 180);
}

if (!function_exists('calculateRemainingLeaveBalance')) {
    /**
     * Calculate an employee's remaining leave balance.
     * - Deducts ALL leaves taken (paid + unpaid).
     * - Expires (returns 0) if no leave is taken within 180 days (no carry-forward).
     *
     * @param float|int|null $allocatedLeaves
     * @param float|int|null $allLeavesUsed
     * @param int            $daysSinceLastActivity
     * @param int            $expiryDays
     * @return float
     */
    function calculateRemainingLeaveBalance(
        $allocatedLeaves = 0,
        $allLeavesUsed = 0,
        int $daysSinceLastActivity = 0,
        int $expiryDays = DEFAULT_LEAVE_EXPIRY_DAYS
    ): float {
        $allocated = max(0.0, (float) ($allocatedLeaves ?? 0));
        $used      = max(0.0, (float) ($allLeavesUsed ?? 0));

        if ($used <= 0.0 && $daysSinceLastActivity > $expiryDays) {
            return 0.0;
        }

        return max(0.0, round($allocated - $used, 2));
    }
}

if (!function_exists('getPayrollSettings')) {
    /**
     * Load configurable payroll settings from Config\PayrollSettings,
     * optionally overlaid with runtime overrides.
     *
     * @param array $overrides
     * @return array
     */
    function getPayrollSettings(array $overrides = []): array
    {
        $cfg = class_exists(\Config\PayrollSettings::class)
            ? new \Config\PayrollSettings()
            : null;

        $defaults = [
            'total_leave_balance'  => $cfg->totalLeaveBalance ?? DEFAULT_TOTAL_LEAVE_BALANCE,
            'basic_salary_rule'    => $cfg->basicSalaryRule ?? 'min_15000_or_50_pct',
            'basic_salary_percent' => $cfg->basicSalaryPercent ?? 50.0,
            'basic_salary_min'     => $cfg->basicSalaryMin ?? 15000.0,
            'bonus_percent'        => $cfg->bonusPercent ?? 8.0,
            'bonus_base'           => $cfg->bonusBase ?? 'gross',
            'hra_rule'             => $cfg->hraRule ?? 'minus',
            'pf_total_percent'     => $cfg->pfTotalPercent ?? 12.0,
            'pf_wage_cap'          => $cfg->pfWageCap ?? 15000.0,
            'pf_employee_share'    => $cfg->pfEmployeeShare ?? 0.75,
            'pf_company_share'     => $cfg->pfCompanyShare ?? 0.25,
            'pt_amount'            => $cfg->ptAmount ?? 200.0,
            'salary_groups'        => $cfg->salaryGroups ?? [
                'GROUP_A' => ['label' => 'Group A (PF + PT)', 'pf_enabled' => true, 'pt_enabled' => true],
                'GROUP_B' => ['label' => 'Group B (PF Only)', 'pf_enabled' => true, 'pt_enabled' => false],
            ],
        ];

        return array_merge($defaults, $overrides);
    }
}

if (!function_exists('calculateSalaryComponents')) {
    /**
     * Calculate Section 7 salary components (Basic, Bonus, HRA, PF Employee, PF Company)
     * keeping intermediate values at 2 decimal places without ceiling rounding.
     *
     * @param float $salary
     * @param array $overrides
     * @return array
     */
    function calculateSalaryComponents(float $salary, array $overrides = []): array
    {
        $settings = getPayrollSettings($overrides);
        $gross    = max(round($salary, 2), 0.0);

        if ($gross <= 0.0) {
            return [
                'salary'               => 0.0,
                'basic_salary'         => 0.0,
                'bonus'                => 0.0,
                'hra'                  => 0.0,
                'hra_negative_warning' => false,
                'pf_employee'          => 0.0,
                'pf_company'           => 0.0,
            ];
        }

        $pct  = (float) $settings['basic_salary_percent'];
        $min  = (float) $settings['basic_salary_min'];
        $rule = (string) $settings['basic_salary_rule'];
        $pctAmount = round($gross * ($pct / 100.0), 2);

        switch ($rule) {
            case 'fixed_15000':
                $basic = round($min, 2);
                break;
            case 'lower':
                $basic = round(min($pctAmount, $min), 2);
                break;
            case 'percent_only':
                $basic = $pctAmount;
                break;
            case 'higher':
            case 'min_15000_or_50_pct':
            default:
                $basic = round(max($pctAmount, $min), 2);
                break;
        }

        $bonusBaseValue = ($settings['bonus_base'] === 'gross') ? $gross : $basic;
        $bonus          = round($bonusBaseValue * ((float) $settings['bonus_percent'] / 100.0), 2);

        $hraRaw = ($settings['hra_rule'] === 'plus')
            ? round($basic + $bonus, 2)
            : round($basic - $bonus, 2);
        $hraNegativeWarning = $hraRaw < 0.0;
        $hra                = $hraNegativeWarning ? 0.0 : $hraRaw;

        $pfWage     = min($basic, (float) $settings['pf_wage_cap']);
        $pfTotal    = round($pfWage * ((float) $settings['pf_total_percent'] / 100.0), 2);
        $pfEmployee = round($pfTotal * (float) $settings['pf_employee_share'], 2);
        $pfCompany  = round($pfTotal * (float) $settings['pf_company_share'], 2);

        return [
            'salary'               => $gross,
            'basic_salary'         => $basic,
            'bonus'                => $bonus,
            'hra'                  => $hra,
            'hra_negative_warning' => $hraNegativeWarning,
            'pf_employee'          => $pfEmployee,
            'pf_company'           => $pfCompany,
        ];
    }
}

if (!function_exists('calculateGroupPayroll')) {
    /**
     * Calculate payroll with Section 8 Salary Group rules (Group A: PF + PT, Group B: PF only)
     * and apply roundSalary() once on the final net payable.
     * Direct payroll ($salaryGroup === null or '') applies no PF or PT.
     *
     * @param float       $salary
     * @param string|null $salaryGroup  'GROUP_A' | 'GROUP_B' | null
     * @param float       $otherDeductions
     * @param array       $overrides
     * @return array
     */
    function calculateGroupPayroll(
        float $salary,
        ?string $salaryGroup,
        float $otherDeductions = 0.0,
        array $overrides = []
    ): array {
        $settings = getPayrollSettings($overrides);
        $gross    = max(round($salary, 2), 0.0);
        $otherDed = max(round($otherDeductions, 2), 0.0);

        $normalizedGroup = $salaryGroup !== null ? strtoupper(trim($salaryGroup)) : '';
        if ($normalizedGroup === '') {
            $netRaw = max(round($gross - $otherDed, 2), 0.0);
            return [
                'salary_group'         => null,
                'basic_salary'         => 0.0,
                'bonus'                => 0.0,
                'hra'                  => 0.0,
                'hra_negative_warning' => false,
                'pf_employee'          => 0.0,
                'pf_company'           => 0.0,
                'pt_amount'            => 0.0,
                'other_deductions'     => $otherDed,
                'net_payable_raw'      => $netRaw,
                'net_payable'          => roundSalary($netRaw),
            ];
        }

        $components = calculateSalaryComponents($gross, $overrides);
        $groups     = $settings['salary_groups'];
        $groupCfg   = $groups[$normalizedGroup] ?? ['pf_enabled' => true, 'pt_enabled' => false];

        $pfEmployee = !empty($groupCfg['pf_enabled']) ? $components['pf_employee'] : 0.0;
        $pfCompany  = !empty($groupCfg['pf_enabled']) ? $components['pf_company'] : 0.0;
        $ptAmount   = !empty($groupCfg['pt_enabled']) ? round((float) $settings['pt_amount'], 2) : 0.0;

        // Company PF contribution is an employer cost — NOT deducted from employee net pay
        $netRaw = max(round($gross - $pfEmployee - $ptAmount - $otherDed, 2), 0.0);

        return [
            'salary_group'         => $normalizedGroup,
            'basic_salary'         => $components['basic_salary'],
            'bonus'                => $components['bonus'],
            'hra'                  => $components['hra'],
            'hra_negative_warning' => $components['hra_negative_warning'],
            'pf_employee'          => $pfEmployee,
            'pf_company'           => $pfCompany,
            'pt_amount'            => $ptAmount,
            'other_deductions'     => $otherDed,
            'net_payable_raw'      => $netRaw,
            'net_payable'          => roundSalary($netRaw),
        ];
    }
}
