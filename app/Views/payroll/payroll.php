<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
    .is-invalid {
        border-color: #dc3545;
    }

    .invalid-feedback {
        color: #dc3545;
        font-size: 0.875em;
    }

    @media (max-width: 767px) {
        .attendenceall {
            padding: 6px !important;
            margin-bottom: 5px !important;
        }

        .iconfontsize {
            font-size: 11px !important;
        }

        .cart-sm-title {
            font-size: 12px !important;
            margin-bottom: 5px !important;
        }

        .dataTables_length {
            margin-left: 1rem !important;
            margin-bottom: .5rem !important;
            font-size: 12px !important;
            float: left !important;
        }

        .dataTables_filter {
            font-size: 12px !important;
            float: left !important;
        }

        .interviewsmbtn {
            font-size: 12px !important;
            padding: 8px !important;
            margin-top: 10px !important;
        }
    }

    /* Salary deduction info icon - match input-group addon style */
    .input-group-append .btn-deduction-info-single,
    .input-group .btn-deduction-info-single {
        background-color: #f8f9fa;
        border: 1px solid #ced4da;
        border-left: 0;
        color: #E66136;
        padding: 0.375rem 0.65rem;
        border-radius: 0 0.25rem 0.25rem 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .input-group .btn-deduction-info-single:hover {
        background-color: #e9ecef;
        color: #d35400;
        border-color: #ced4da;
    }

    .input-group .btn-deduction-info-single i {
        font-size: 1.1rem;
    }

    /* Single border between input and button */
    #salary_deduction {
        border-right: 0;
    }
    .payroll-form-4col .input-group {
        flex-wrap: nowrap;
        align-items: stretch;
    }
    .payroll-form-4col .input-group > .select2-container {
        flex: 1 1 auto !important;
        width: 1% !important;
        min-width: 0;
    }
    .payroll-form-4col .select2-container--default .select2-selection--single {
        height: 100% !important;
        min-height: 38px;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .payroll-form-4col .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        font-size: 13px;
        padding-left: 12px !important;
        padding-right: 48px !important;
    }
    .payroll-form-4col .select2-container--default .select2-selection--single .select2-selection__clear {
        position: absolute;
        right: 28px;
        top: 50%;
        transform: translateY(-50%);
        margin-right: 0 !important;
        font-size: 16px;
        line-height: 1;
        color: #6c757d;
        z-index: 2;
    }
    .payroll-form-4col .form-select {
        background-position: right 1rem center !important;
        padding-right: 2.5rem !important;
    }
    .payroll-form-4col .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 1rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 14px 10px;
    }
    .payroll-form-4col .select2-container--default .select2-selection--single .select2-selection__arrow b {
        display: none !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 6px 10px;
        font-size: 13px;
        outline: none;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: var(--hr-primary-text, #0b3d2e);
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted {
        background-color: var(--hr-primary-text, #0b3d2e) !important;
        color: #ffffff !important;
    }
    #btnFormulaDetails {
        border: 1px solid var(--hr-primary-text, #0b3d2e);
        color: var(--hr-primary-text, #0b3d2e);
        background: #ffffff;
        height: 36px;
        padding: 0 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.875rem;
        line-height: 1;
        transition: background-color 0.15s ease, color 0.15s ease;
    }
    #btnFormulaDetails:hover,
    #btnFormulaDetails:focus {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
    }
    .payroll-assumptions-list {
        list-style: none;
        margin: 0;
        padding: 0;
        display: grid;
        gap: 10px;
    }
    .payroll-assumptions-list li {
        background: #f8faf9;
        border: 1px solid #e2e8f0;
        border-left: 3px solid var(--hr-primary-text, #0b3d2e);
        border-radius: 6px;
        padding: 9px 12px;
        font-size: 13px;
        color: #1e293b;
        line-height: 1.45;
    }
</style>

<div class="row">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h4 class="card-title mb-0">Add Payroll</h4>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" id="btnFormulaDetails" class="btn attendenceall">
                            <i class="mdi mdi-calculator-variant-outline me-1"></i> Formula Details
                        </button>
                        <a href="/payrollview" class="btn hr-btnbg attendenceall">
                            All Employee
                        </a>
                    </div>
                </div>

                <form class="form-sample payroll-form-4col" method="POST" id="payrollForm" novalidate>
                    <input type="hidden" name="id" id="id" value="">
                    <input type="hidden" id="enable_payroll" name="enable_payroll">
                    <input type="hidden" id="payroll_type" name="payroll_type">
                    <input type="hidden" id="working_hours_per_day" name="working_hours_per_day">
                    <input type="hidden" id="worked_hours" name="worked_hours">
                    <input type="hidden" id="overtime_pay" name="overtime_pay">
                    <input type="hidden" id="total_overtime_hours" name="total_overtime_hours">
                    <input type="hidden" id="half_day_hours" name="half_day_hours">
                    <input type="hidden" id="sunday_off" name="sunday_off">
                    <input type="hidden" id="sunday_pay_type" name="sunday_pay_type">
                    <input type="hidden" id="saturday_off_enabled" name="saturday_off_enabled">
                    <input type="hidden" id="saturday_off_type" name="saturday_off_type">
                    <input type="hidden" id="saturday_off_pattern" name="saturday_off_pattern">
                    <input type="hidden" id="saturday_pay_type" name="saturday_pay_type">
                    <input type="hidden" id="enable_tax" name="enable_tax">
                    <input type="hidden" id="tax_type" name="tax_type">
                    <input type="hidden" id="salary_group_id_hidden" name="salary_group_id" value="">
                    <input type="hidden" id="salary_type_hidden" name="salary_type" value="">
                    <input type="hidden" id="payable_days_hidden" name="payable_days" value="0">
                    <input type="hidden" id="pt_amount_hidden" name="pt_amount" value="0">
                    <input type="hidden" id="comp_off_used_hidden" name="comp_off_used" value="0">
                    <input type="hidden" id="company_ctc_display" name="company_ctc" value="0.00">
                    <input type="hidden" id="annual_company_ctc_display" name="annual_company_ctc" value="0.00">
                    <!-- Row 1: Salary Group, Branch, Department, Employee Name (4 fields) -->
                    <div class="row g-3">
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label for="payroll_cascade_sg" class="form-label">Salary Group <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-account-group fs-5"></i></span>
                                </div>
                                <select id="payroll_cascade_sg" class="form-select" required>
                                    <option value="">-- Select --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label for="payroll_cascade_branch" class="form-label">Branch <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-office-building fs-5"></i></span>
                                </div>
                                <select id="payroll_cascade_branch" class="form-select" required>
                                    <option value="">-- Select --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label for="payroll_cascade_dept" class="form-label">Department <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-domain fs-5"></i></span>
                                </div>
                                <select id="payroll_cascade_dept" class="form-select" disabled required>
                                    <option value="">-- Select --</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Employee Name <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-account fs-5"></i></span>
                                </div>
                                <select class="form-select" name="user_id" id="user_id">
                                    <option value="" disabled selected>Select Employee</option>
                                    <?php foreach ($employees as $employee): ?>
                                        <?php
                                            $empCode = !empty($employee["emp_code"])
                                                ? $employee["emp_code"]
                                                : ("K-" . str_pad((string) $employee["id"], 4, "0", STR_PAD_LEFT));
                                        ?>
                                        <option value="<?= $employee["id"] ?>"><?= esc($empCode . " - " . $employee["username"], "html") ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3 mt-2">Salary &amp; Attendance Inputs</h5>
                    <!-- Row 2: Salary Amount, Month & Year, Earnings Formula, ESIC Wage Basis (4 fields) -->
                    <div class="row g-3">
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Gross Salary Amount <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="number" step="0.01" class="form-control" name="salary_amount" id="salary_amount"
                                    placeholder="Salary Amount" value="0" />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Month &amp; Year <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-calendar-month fs-5"></i></span>
                                </div>
                                <input type="month" class="form-control" name="month_year" id="month_year" />
                            </div>
                        </div>

                        <?php
                            $fr = $formulaRules ?? [];
                            $fmtRulePct = static function ($v): string {
                                return rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.') . '%';
                            };
                            $fmtRuleAmt = static function ($v): string {
                                return '₹' . number_format((float) $v, 0, '.', ',');
                            };
                        ?>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label for="formula_mode" class="form-label">Earnings Formula</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-calculator-variant-outline fs-5"></i></span>
                                </div>
                                <select class="form-select" name="formula_mode" id="formula_mode">
                                    <option value="korvia_statutory" selected>Korvia Statutory (<?= $fmtRulePct($fr['bonus_pct'] ?? 8.33) ?> Bonus + HRA)</option>
                                    <option value="standard_40_10">Standard (<?= $fmtRulePct($fr['std_hra_pct'] ?? 40) ?> HRA + 10% Bonus + Other)</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label for="esic_mode" class="form-label">ESIC Wage Basis</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-shield-check-outline fs-5"></i></span>
                                </div>
                                <select class="form-select" name="esic_mode" id="esic_mode">
                                    <option value="basic_all" selected>Basic Salary (All Salaries &ndash; No <?= $fmtRuleAmt($fr['esic_limit_amount'] ?? 21000) ?> Cap)</option>
                                    <option value="basic_21000">Basic/PF Wage &le; <?= $fmtRuleAmt($fr['esic_limit_amount'] ?? 21000) ?></option>
                                    <option value="gross_21000">Gross Salary &le; <?= $fmtRuleAmt($fr['esic_limit_amount'] ?? 21000) ?></option>
                                </select>
                            </div>
                        </div>

                        <!-- Row 3: Total Leaves, Half-Day Leaves, Remaining Balance, Working Days (4 fields) -->
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Total Leaves Taken</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-airplane fs-5"></i></span>
                                </div>
                                <input type="number" step="0.5" min="0" class="form-control" id="total_leaves"
                                    name="total_leaves" value="0" />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Half-Day Leaves Taken</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-airplane fs-5"></i></span>
                                </div>
                                <input type="number" step="0.5" min="0" class="form-control" id="total_halfday_leaves"
                                    name="total_halfday_leaves" value="0" />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 form-group" id="remaining_leave_balance_group">
                            <label class="form-label"><?= esc(defined('REMAINING_LEAVE_BALANCE_LABEL') ? REMAINING_LEAVE_BALANCE_LABEL : 'Remaining Leave Balance') ?></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-calendar-check fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" id="remaining_leave_balance_display"
                                    value="0 days" readonly />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Working Days</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-calendar-week fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" id="working_days_display" value="0" readonly />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 form-group" id="paid_leave_section" style="display: none;">
                            <label class="form-label">Did you take any paid leave?</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-check-circle fs-5"></i></span>
                                </div>
                                <select class="form-select" id="include_paid_leave">
                                    <option value="" disabled selected>Select Option</option>
                                    <option value="yes">Yes</option>
                                    <option value="no">No</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Paid Leave Section -->
                    <div id="paidLeaveSection" style="display:none;" class="mt-3">
                        <h5 class="mb-3">Paid Leave Details</h5>
                        <div class="row g-3">
                            <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                                <label class="form-label">Leave Type</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="mdi mdi-tag-multiple fs-5"></i></span>
                                    </div>
                                    <select class="form-select" id="leave_type" name="leave_type">
                                        <option value="" disabled selected>Select Leave Type</option>
                                        <?php foreach ($leaveTypes as $type): ?>
                                            <option value="<?= $type["id"] ?>"><?= esc($type["leave_type"]) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                                <label class="form-label">Total Paid Leaves</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="mdi mdi-airplane fs-5"></i></span>
                                    </div>
                                    <input type="number" id="total_paid_leaves" name="total_paid_leaves"
                                        class="form-control" value="0" readonly>
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                                <label class="form-label">Remaining Paid Leaves</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="mdi mdi-calendar-clock fs-5"></i></span>
                                    </div>
                                    <input type="text" class="form-control" id="remaining_paid_leaves"
                                        name="remaining_paid_leaves" readonly />
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                                <label class="form-label">Used Paid Leaves</label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text"><i class="mdi mdi-check-circle fs-5"></i></span>
                                    </div>
                                    <input type="number" class="form-control" id="used_paid_leaves"
                                        name="used_paid_leaves" value="0" />
                                </div>
                                <div class="form-group mb-0 d-none" id="halfDayInfo">
                                    <label class="badge form-label fw-bold p-0 py-0 text-success">Use 0.5, 1.5 etc. for Half-Day</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Salary Breakdown & Statutory Assumptions Section (4 fields per row) -->
                    <h5 class="mb-2 mt-3">Salary Breakdown &amp; Statutory CTC</h5>
                    <div class="row g-3">
                        <!-- Row 1: Earnings Breakdown (4 fields) -->
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Basic Salary <small class="text-muted">(Editable)</small></label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="number" step="0.01" min="0" class="form-control" name="basic_salary" id="basic_salary_display" value="0.00" />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">HRA</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" name="hra" id="hra_display" value="0.00" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Statutory Bonus</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" name="statutory_bonus" id="bonus_display" value="0.00" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Other Allowance</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" name="other_allowance" id="other_allowance_display" value="0.00" readonly />
                            </div>
                        </div>

                        <!-- Row 2: Employee Statutory Deductions (4 fields) -->
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Employee PF (<?= $fmtRulePct($fr['pf_emp_pct'] ?? 12) ?>)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" name="pf_employee" id="pf_employee_display" value="0.00" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Employee ESIC (<?= $fmtRulePct($fr['esic_emp_pct'] ?? 0.75) ?>)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" name="esic_employee" id="esic_employee_display" value="0.00" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Professional Tax (PT)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="number" step="0.01" class="form-control" name="tax_deduction" id="tax_deduction"
                                    value="0.00" />
                                <input type="hidden" id="salary_above_tax" name="salary_above_tax">
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Total Employee Deductions</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control text-danger fw-bold" name="total_employee_deductions" id="total_employee_deductions_display" value="0.00" readonly />
                            </div>
                        </div>

                        <!-- Row 3: Employer Contributions & Unpaid Leaves (4 fields) -->
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Employer PF (<?= $fmtRulePct($fr['pf_er_pct'] ?? 13) ?>)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" name="pf_employer" id="pf_company_display" value="0.00" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Employer ESIC (<?= $fmtRulePct($fr['esic_er_pct'] ?? 3.25) ?>)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" name="esic_employer" id="esic_employer_display" value="0.00" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Total Employer Contributions</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control fw-semibold" name="total_employer_contributions" id="total_employer_contributions_display" value="0.00" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Unpaid Leaves</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-calendar-remove-outline fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" id="unpaid_leaves_display" value="0" readonly />
                            </div>
                        </div>

                        <!-- Row 4: Salary Deduction, Incentive, Payroll Type, NET Salary (4 fields) -->
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Salary Deduction (Leaves)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="number" class="form-control" name="salary_deduction" id="salary_deduction"
                                    value="0" readonly />
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-deduction-info-single"
                                        title="Why is this amount deducted?" id="btn_deduction_info"
                                        aria-label="View deduction details">
                                        <i class="mdi mdi-information-outline"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Incentive</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="number" class="form-control bg-light" name="incentive_amount" id="incentive_amount" value="0" readonly />
                            </div>
                        </div>

                        <div class="col-xl-3 col-lg-3 col-md-6 form-group" id="payrollTypeInfo">
                            <label class="form-label" id="payrollTypeLabel">Payroll Type</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-information fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" id="payrollTypeValue" value="Monthly" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label fw-bold">NET Salary (In-Hand)</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="number" class="form-control fw-bold" name="net_salary" id="net_salary" value="0" />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Payment Date</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-calendar fs-5"></i></span>
                                </div>
                                <input type="date" class="form-control" name="payment_date" id="payment_date" />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group">
                            <label class="form-label">Payment Status</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-check-circle fs-5"></i></span>
                                </div>
                                <select class="form-select" name="payment_status" id="payment_status">
                                    <option value="" disabled>Select Payment Status</option>
                                    <option value="Paid" selected>Paid</option>
                                    <option value="Pending">Pending</option>
                                </select>
                            </div>
                        </div>

                        <!-- Conditional Hourly/Daily Fields -->
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group" id="workedHoursInfo" style="display:none;">
                            <label class="form-label">Worked Hours</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-clock-outline fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" id="worked_hours_display" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group" id="perHourRateInfo" style="display:none;">
                            <label class="form-label">Per Hour Rate</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-currency-inr fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" id="per_hour_rate_display" readonly />
                            </div>
                        </div>
                        <div class="col-xl-3 col-lg-3 col-md-6 form-group" id="presentDaysInfo" style="display:none;">
                            <label class="form-label">Present Days</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text"><i class="mdi mdi-calendar-check fs-5"></i></span>
                                </div>
                                <input type="text" class="form-control" id="present_days_display" readonly />
                            </div>
                        </div>
                        <!-- Overtime Information (Not used) -->
                        <div class="col-md-6 form-group overtime-info" style="display: none !important;"></div>
                        <div class="col-md-6 form-group overtime-info" style="display: none !important;"></div>
                    </div>

                    <div class="text-end mt-3">
                        <button type="submit" class="btn hr-btnbg interviewsmbtn">Submit</button>
                    </div>
                </form>
                <div id="responseMessage"></div>
            </div>
        </div>
    </div>
</div>

<!-- Formula & Statutory Assumptions Modal -->
<div class="modal fade" id="formulaAssumptionsModal" tabindex="-1"
    aria-labelledby="formulaAssumptionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 640px;">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background: var(--hr-primary-text, #0b3d2e); color: #ffffff;">
                <h5 class="modal-title mb-0" id="formulaAssumptionsModalLabel">
                    <i class="mdi mdi-calculator-variant-outline me-1"></i> Formula &amp; Statutory Assumptions
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <ul class="payroll-assumptions-list">
                    <?php if (!empty($formulaAssumptions)): ?>
                        <?php foreach ($formulaAssumptions as $fa): ?>
                            <li><strong><?= esc($fa['title']) ?>:</strong> <?= esc($fa['description']) ?></li>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <li><strong>Basic Salary:</strong> MAX(50% of Gross, ₹15,000) (capped at Gross if below ₹15,000).</li>
                        <li><strong>Earnings:</strong> Korvia Statutory uses 8.33% Statutory Bonus on PF wage + balancing HRA; Standard uses 40% HRA + 10% Statutory Bonus + balancing Other Allowance.</li>
                        <li><strong>PF:</strong> Employee 12% &amp; Employer 13% calculated on Basic Salary (no fixed cap).</li>
                        <li><strong>ESIC:</strong> Employee 0.75% &amp; Employer 3.25% (rounded up to next ₹1) calculated on Basic Salary (or &le; ₹21,000 limit when selected).</li>
                        <li><strong>Professional Tax (PT):</strong> Gujarat PT default ₹200/month when Gross &ge; ₹12,000.</li>
                        <li><strong>NET Salary (In-Hand):</strong> Gross Salary &minus; (Employee PF + Employee ESIC + Professional Tax + Leave Deduction) + Incentive.</li>
                        <li><strong>Company CTC:</strong> Gross Salary + Employer PF + Employer ESIC.</li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn hr-btnbg btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Deduction breakdown modal (same as group salary-details) -->
<div class="modal fade" id="deductionBreakdownModalSingle" tabindex="-1"
    aria-labelledby="deductionBreakdownModalSingleLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:#E66136;color:white;">
                <h5 class="modal-title" id="deductionBreakdownModalSingleLabel">
                    <i class="mdi mdi-information-outline me-1"></i> Why was this amount deducted?
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                    aria-label="Close"></button>
            </div>
            <div class="modal-body" id="deductionBreakdownBodySingle">
                <div class="text-center py-4" id="deductionBreakdownLoadingSingle">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 mb-0">Loading details...</p>
                </div>
                <div id="deductionBreakdownContentSingle" style="display:none;"></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const payroll_type = new Date();
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const currentMonth = `${year}-${month}`;

    document.getElementById('month_year').value = currentMonth;
    document.getElementById('month_year').setAttribute('max', currentMonth);

    $(document).ready(function () {
        function getDaysInCurrentMonth() {
            const monthYear = $('#month_year').val();
            if (!monthYear) return 30;

            const [year, month] = monthYear.split('-');
            return new Date(year, month, 0).getDate();
        }

        function togglePaidLeaveSection() {
            const leaves = parseFloat($('#total_leaves').val()) || 0;
            const halfDays = parseFloat($('#total_halfday_leaves').val()) || 0;
            
            if (leaves > 0 || halfDays > 0) {
                $('#paid_leave_section').slideDown();
            } else {
                $('#paid_leave_section').slideUp();
                $('#include_paid_leave').val('');
                $('#paidLeaveSection').slideUp();
            }
        }

        let isBasicManuallyEdited = false;

        $('#salary_amount').on('input', function() {
            isBasicManuallyEdited = false;
        });

        $('#used_paid_leaves, #total_leaves, #total_halfday_leaves').on('input', function() {
            calculateNetSalary();
            if (this.id === 'total_leaves' || this.id === 'total_halfday_leaves') {
                togglePaidLeaveSection();
            }
        });
        $('#salary_amount').on('input', function() {
            calculateNetSalary();
        });
        $('#formula_mode').on('change', function() {
            isBasicManuallyEdited = false;
            calculateNetSalary();
        });
        $('#esic_mode').on('change', function() {
            calculateNetSalary();
        });
        $('#basic_salary_display').on('input', function() {
            isBasicManuallyEdited = true;
            const grossSalary = parseFloat($('#salary_amount').val()) || 0;
            applyClientStatutoryPreview(grossSalary);
            recomputeNetFromInputs();
        });
        $('#basic_salary_display').on('blur', function() {
            const grossSalary = Math.max(parseFloat($('#salary_amount').val()) || 0, 0);
            const rawBasic = parseFloat($(this).val());
            const clamped = isNaN(rawBasic) ? 0 : Math.min(Math.max(rawBasic, 0), grossSalary > 0 ? grossSalary : Math.max(rawBasic, 0));
            $(this).val(Math.round(clamped).toFixed(2));
            if (isBasicManuallyEdited) {
                applyClientStatutoryPreview(grossSalary);
                recomputeNetFromInputs();
            }
        });
        $('#tax_deduction, #bonuses').on('input', function() {
            recomputeNetFromInputs();
        });

        $('#include_paid_leave').on('change', function () {
            if ($(this).val() === 'yes') {
                $('#paidLeaveSection').slideDown();
            } else {
                $('#paidLeaveSection').slideUp();
                $('#total_paid_leaves, #used_paid_leaves, #remaining_paid_leaves').val('0');
                calculateNetSalary();
            }
        });

        $('#leave_type').on('change', function () {
            const leaveId = $(this).val();
            const userId = $('#user_id').val();
            const monthYear = $('#month_year').val();

            if (!leaveId || !userId || !monthYear) return;

            $.ajax({
                url: '<?= base_url("api/payroll/get-leave-details") ?>',
                type: 'POST',
                data: {
                    leave_id: leaveId,
                    user_id: userId,
                    month_year: monthYear
                },
                success: function (response) {
                    const allowHalfDay = response.allow_half_day || false;
                    const usedPaidLeavesInput = $('#used_paid_leaves');

                    if (allowHalfDay) {
                        $("#halfDayInfo").removeClass("d-none");
                        usedPaidLeavesInput.attr('step', '0.5');
                        usedPaidLeavesInput.attr('min', '0');
                    } else {
                        $("#halfDayInfo").addClass("d-none");
                        usedPaidLeavesInput.attr('step', '1');
                        usedPaidLeavesInput.attr('min', '0');
                    }

                    usedPaidLeavesInput.attr('data-allow-half-day', allowHalfDay);

                    $('#total_paid_leaves').val(response.total_leaves);

                    const monthlyLeaves = parseFloat($('#total_leaves').val()) || 0;
                    const remainingAvailable = response.remaining_leaves;

                    // Suggest using as many paid leaves as possible to cover monthly leaves taken
                    const suggestedUsed = isEditMode ? (response.used_leaves || 0) : Math.min(monthlyLeaves, remainingAvailable);

                    $('#used_paid_leaves').val(suggestedUsed);

                    // Update remaining leaves display: Initial Remaining - what we are using now
                    const finalRemaining = remainingAvailable - suggestedUsed;
                    $('#remaining_paid_leaves').val(finalRemaining.toFixed(allowHalfDay ? 1 : 0));
                    $('#remaining_paid_leaves').attr('data-ogvalue', remainingAvailable);
                    const totalTaken = (parseFloat($('#total_leaves').val()) || 0) + ((parseFloat($('#total_halfday_leaves').val()) || 0) * 0.5);
                    const empRemaining = Math.max(0, (parseFloat(remainingAvailable) || 0) - totalTaken);
                    $('#remaining_leave_balance_display').val(empRemaining + ' days');

                    calculateNetSalary();
                },
                error: function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Failed to fetch leave details',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'hr-btnbg' }
                    });
                }
            });
        });

        $('#used_paid_leaves').on('input', function () {
            const allowHalfDay = $(this).attr('data-allow-half-day') === 'true';
            const ogValue = parseFloat($('#remaining_paid_leaves').attr('data-ogvalue')) || 0;
            let currentValue = parseFloat(this.value) || 0;

            // If half day is not allowed, ensure only integer values
            if (!allowHalfDay) {
                currentValue = Math.floor(currentValue);
                if (this.value !== currentValue.toString() && this.value !== "") {
                    this.value = currentValue;
                }
            }

            if (currentValue > ogValue) {
                // If user enters more than available, cap it
                currentValue = ogValue;
                this.value = ogValue;
            }

            const remaining = ogValue - currentValue;
            $('#remaining_paid_leaves').val(remaining.toFixed(allowHalfDay ? 1 : 0));
        });

        const token = localStorage.getItem('token');
        let isEditMode = false;
        let payrollId = null;
        let isLoadingEditData = false; // Flag to prevent recalculation during initial load

        $('#payrollForm').on('submit', function (e) {
            e.preventDefault();

            $('.invalid-feedback').remove();
            $('.is-invalid').removeClass('is-invalid');

            let url = isEditMode
                ? `<?= base_url("api/payroll/update/") ?>${payrollId}`
                : `<?= base_url("api/payroll/create") ?>`;

            let formData = new FormData(this);
            const csrfName = $('meta[name="csrf-token"]').attr('data-name');
            const csrfHash = $('meta[name="csrf-token"]').attr('content');
            formData.append(csrfName, csrfHash);

            $('#loader').show();

            $.ajax({
                url: url,
                type: 'POST',
                headers: { 'Authorization': `Bearer ${token}` },
                data: formData,
                processData: false,
                contentType: false,
                success: function (response) {
                    $('#loader').hide();
                    if ($('#salary_amount').val() !== '') { $('#salary_amount').attr('placeholder', 'Salary Amount'); }

                    if (response.status === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success!',
                            text: response.message,
                            timer: 2000,
                            showConfirmButton: false,
                            buttonsStyling: false,
                            customClass: { confirmButton: 'hr-btnbg' }
                        }).then(() => {
                            window.location.href = '/payrollview';
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: response.message,
                            buttonsStyling: false,
                            customClass: { confirmButton: 'hr-btnbg' }
                        });
                    }
                },
                error: function (xhr) {
                    $('#loader').hide();
                    if ($('#salary_amount').val() !== '') { $('#salary_amount').attr('placeholder', 'Salary Amount'); }

                    let message = xhr.responseJSON?.message || 'An error occurred';

                    if (typeof message === 'object') {
                        if (typeof displayValidationErrors === 'function') displayValidationErrors(message);
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: message,
                            buttonsStyling: false,
                            customClass: { confirmButton: 'hr-btnbg' }
                        });
                    }
                }
            });
        });

        const params = new URLSearchParams(window.location.search);
        let Id = params.get('id');

        if (!Id) {
            const pathParts = window.location.pathname.split('/');
            const tempId = pathParts[pathParts.length - 1];
            if (!isNaN(tempId) && !isNaN(parseFloat(tempId))) {
                Id = tempId;
            }
        }

        if (Id) {
            payrollId = Id;
            isEditMode = true;
            isLoadingEditData = true; // Set flag to prevent recalculation
            $('.card-title').text('Edit Payroll');

            // Fetch existing payroll data
            $.ajax({
                url: `<?= base_url("api/payroll/") ?>${Id}`,
                type: 'GET',
                headers: { 'Authorization': `Bearer ${token}` },
                success: function (responseData) {
                    if (responseData.status === 'success' && responseData.data.length > 0) {
                        const payroll = responseData.data[0];

                        // Store original payroll data to prevent overwriting
                        const originalPayroll = { ...payroll };

                        // Populate basic form fields
                        $('#id').val(payroll.id || '');
                        $('#user_id').val(payroll.user_id || '');
                        $('#salary_amount').val(payroll.salary_amount || '');
                        $('#month_year').val(payroll.month_year || '');
                        $('#total_leaves').val(payroll.total_leaves || 0);
                        $('#total_halfday_leaves').val(payroll.total_half_day || 0);
                        $('#tax_deduction').val(payroll.tax_deduction || 0);
                        $('#salary_deduction').val(payroll.salary_deduction || 0);
                        $('#bonuses').val(payroll.bonuses || 0);
                        $('#incentive_amount').val(Math.round(parseFloat(payroll.incentive_amount) || 0));
                        $('#basic_salary_display').val((parseFloat(payroll.basic_salary) || 0).toFixed(2));
                        $('#hra_display').val((parseFloat(payroll.hra) || 0).toFixed(2));
                        $('#bonus_display').val((parseFloat(payroll.statutory_bonus) || 0).toFixed(2));
                        $('#other_allowance_display').val((parseFloat(payroll.other_allowance) || 0).toFixed(2));
                        $('#pf_employee_display').val((parseFloat(payroll.pf_employee) || 0).toFixed(2));
                        $('#esic_employee_display').val((parseFloat(payroll.esic_employee) || 0).toFixed(2));
                        $('#pf_company_display').val((parseFloat(payroll.pf_employer) || 0).toFixed(2));
                        $('#esic_employer_display').val((parseFloat(payroll.esic_employer) || 0).toFixed(2));
                        $('#total_employee_deductions_display').val((parseFloat(payroll.total_employee_deductions) || 0).toFixed(2));
                        $('#total_employer_contributions_display').val((parseFloat(payroll.total_employer_contributions) || 0).toFixed(2));
                        $('#company_ctc_display').val((parseFloat(payroll.company_ctc) || 0).toFixed(2));
                        $('#annual_company_ctc_display').val((parseFloat(payroll.annual_company_ctc) || 0).toFixed(2));
                        if (payroll.formula_mode) $('#formula_mode').val(payroll.formula_mode);
                        if (payroll.esic_mode) $('#esic_mode').val(payroll.esic_mode);
                        $('#pt_amount_hidden').val(parseFloat(payroll.pt_amount) || 0);
                        $('#salary_group_id_hidden').val(payroll.salary_group_id || '');
                        $('#salary_type_hidden').val(payroll.salary_type || '');
                        $('#payable_days_hidden').val(payroll.payable_days || 0);
                        $('#comp_off_used_hidden').val(payroll.comp_off_used || 0);
                        $('#net_salary').val(payroll.net_salary || 0);
                        $('#payment_date').val(payroll.payment_date || '');
                        $('#payment_status').val(payroll.payment_status || 'Paid');

                        // Populate hidden fields if they exist
                        if (payroll.leave_type) {
                            $('#leave_type').val(payroll.leave_type);
                            // Fetch leave type details to set step attribute without overwriting values
                            if ($('#user_id').val() && $('#month_year').val()) {
                                $.ajax({
                                    url: '<?= base_url(
                                        "api/payroll/get-leave-details",
                                    ) ?>',
                                    type: 'POST',
                                    data: {
                                        leave_id: payroll.leave_type,
                                        user_id: $('#user_id').val(),
                                        month_year: $('#month_year').val()
                                    },
                                    success: function (response) {
                                        // Set step attribute based on allow_half_day
                                        const allowHalfDay = response.allow_half_day || false;
                                        const usedPaidLeavesInput = $('#used_paid_leaves');

                                        if (allowHalfDay) {
                                            usedPaidLeavesInput.attr('step', '0.5');
                                            usedPaidLeavesInput.attr('min', '0');
                                        } else {
                                            usedPaidLeavesInput.attr('step', '1');
                                            usedPaidLeavesInput.attr('min', '0');
                                        }

                                        // Store allow_half_day in a data attribute for validation
                                        usedPaidLeavesInput.attr('data-allow-half-day', allowHalfDay);

                                        // Don't overwrite existing values, just update step
                                    }
                                });
                            }
                        }
                        if (payroll.used_paid_leaves) {
                            $('#used_paid_leaves').val(payroll.used_paid_leaves);
                        }
                        if (payroll.total_paid_leaves) {
                            $('#total_paid_leaves').val(payroll.total_paid_leaves);
                        }
                        if (payroll.remaining_paid_leaves !== null && payroll.remaining_paid_leaves !== undefined) {
                            $('#remaining_paid_leaves').val(payroll.remaining_paid_leaves);
                            $('#remaining_paid_leaves').attr('data-ogvalue', payroll.remaining_paid_leaves);
                        }
                        if (payroll.worked_hours) {
                            $('#worked_hours').val(payroll.worked_hours);
                        }
                        if (payroll.total_overtime_hours) {
                            $('#total_overtime_hours').val(payroll.total_overtime_hours);
                        }
                        if (payroll.overtime_pay) {
                            $('#overtime_pay').val(payroll.overtime_pay);
                        }

                        // Handle paid leave section
                        if (payroll.leave_type && payroll.used_paid_leaves > 0) {
                            $('#include_paid_leave').val('yes');
                            $('#paidLeaveSection').show();
                            $('#paid_leave_section').show();
                        } else if (payroll.total_leaves > 0) {
                            $('#paid_leave_section').show();
                        }

                        // Handle overtime display for existing records
                        if (payroll.overtime_pay && parseFloat(payroll.overtime_pay) > 0) {
                            $('#display_overtime_hours').val((payroll.total_overtime_hours || 0) + ' hours');
                            $('#display_overtime_pay').val('₹' + parseFloat(payroll.overtime_pay).toFixed(2));
                            $('.overtime-info').show();
                        } else {
                            $('.overtime-info').hide();
                        }

                        // Load company rules and employee data (without triggering full recalculation)
                        const userId = payroll.user_id;
                        if (userId) {
                            fetch(`<?= base_url(
                                "api/get-salary",
                            ) ?>?user_id=${userId}`)
                                .then(response => response.json())
                                .then(data => {
                                    // Store company rules in hidden fields (but don't overwrite saved salary)
                                    $('#payroll_type').val(data.company_rules.payroll_type ?? 'monthly');
                                    $('#enable_payroll').val(data.company_rules.enable_payroll ?? 1);
                                    $('#working_hours_per_day').val(data.company_rules.working_hours_per_day ?? 8);
                                    $('#half_day_hours').val(data.company_rules.half_day_hours ?? 4);
                                    $('#sunday_off').val(data.company_rules.sunday_off ?? 1);
                                    $('#sunday_pay_type').val(data.company_rules.sunday_pay_type ?? 'unpaid');
                                    $('#saturday_off_enabled').val(data.company_rules.saturday_off_enabled ?? 0);
                                    $('#saturday_off_type').val(data.company_rules.saturday_off_type ?? 'all');
                                    $('#saturday_off_pattern').val(data.company_rules.saturday_off_pattern ?? '');
                                    $('#saturday_pay_type').val(data.company_rules.saturday_pay_type ?? 'unpaid');
                                    $('#enable_tax').val(data.company_rules.enable_tax ?? 1);
                                    $('#tax_type').val(data.company_rules.tax_type ?? 'percentage');
                                    $('#salary_above_tax').val(data.salary_above_tax ?? 12000);

                                    // Update working days display based on month_year
                                    const monthYear = $('#month_year').val();
                                    if (monthYear) {
                                        const [year, month] = monthYear.split('-');
                                        $.ajax({
                                            url: '<?= base_url(
                                                "api/payroll/get-working-days",
                                            ) ?>',
                                            method: 'POST',
                                            data: { year: year, month: month },
                                            dataType: 'json',
                                            success: function (res) {
                                                $('#working_days_display').val(res.working_days || 0);

                                                // Update unpaid leaves display
                                                const totalLeaves = parseFloat($('#total_leaves').val()) || 0;
                                                const usedPaidLeaves = parseFloat($('#used_paid_leaves').val()) || 0;
                                                const unpaidLeaves = Math.max(totalLeaves - usedPaidLeaves, 0);
                                                $('#unpaid_leaves_display').val(unpaidLeaves);

                                                // Update payroll type specific displays
                                                const payrollType = data.company_rules.payroll_type ?? 'monthly';
                                                if (payrollType === 'hourly') {
                                                    $('#payrollTypeInfo').show();
                                                    $('#payrollTypeLabel').text('Payroll Type');
                                                    $('#payrollTypeValue').val('Hourly');
                                                    $('#workedHoursInfo').show();
                                                    $('#worked_hours_display').val(originalPayroll.worked_hours || 0);
                                                    const perHourRate = parseFloat(originalPayroll.salary_amount) / (parseFloat(res.working_days || 30) * parseFloat(data.company_rules.working_hours_per_day || 8));
                                                    $('#perHourRateInfo').show();
                                                    $('#per_hour_rate_display').val(perHourRate.toFixed(2));
                                                } else if (payrollType === 'daily') {
                                                    $('#payrollTypeInfo').show();
                                                    $('#payrollTypeLabel').text('Payroll Type');
                                                    $('#payrollTypeValue').val('Daily');
                                                    $('#workedHoursInfo').hide();
                                                    $('#perHourRateInfo').hide();
                                                } else {
                                                    $('#payrollTypeInfo').show();
                                                    $('#payrollTypeLabel').text('Payroll Type');
                                                    $('#payrollTypeValue').val('Monthly');
                                                    $('#workedHoursInfo').hide();
                                                    $('#perHourRateInfo').hide();
                                                }
                                            }
                                        });
                                    }
                                })
                                .catch(error => {
                                    console.error('Error fetching user data:', error);
                                });
                        }

                        // Mark initial load as complete
                        isLoadingEditData = false;
                    }
                },
                error: function () {
                    isLoadingEditData = false; // Reset flag on error
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: 'Failed to load payroll data',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'hr-btnbg' }
                    });
                }
            });
        }

        let payrollSyncSeq = 0;

        function round2(num) {
            return Math.round((num + Number.EPSILON) * 100) / 100;
        }

        function getSelectedGroupFlags() {
            const $sg = $('#payroll_cascade_sg');
            const val = $sg.val();
            if (!val) {
                // Default to Korvia Statutory when no explicit group is chosen
                return { hasGroup: false, pfEnabled: true, esicEnabled: true, ptEnabled: true, ptAmount: 200 };
            }
            const $opt = $sg.find('option:selected');
            return {
                hasGroup: true,
                pfEnabled: String($opt.attr('data-pf')) === '1',
                esicEnabled: String($opt.attr('data-esic')) === '1',
                ptEnabled: String($opt.attr('data-pt')) === '1',
                ptAmount: parseFloat($opt.attr('data-pt-amount')) || 200
            };
        }

        const SS_RULES = <?= json_encode($formulaRules ?? []) ?>;

        function computeStatutoryBreakdownClient(grossSalary, formulaMode, esicMode, opts) {
            const basicPct = (parseFloat(SS_RULES.basic_pct ?? 50) || 50) / 100;
            const basicMinAmt = parseFloat(SS_RULES.basic_min_amount ?? 15000) || 15000;
            const bonusPct = (parseFloat(SS_RULES.bonus_pct ?? 8.33) || 8.33) / 100;
            const stdHraPct = (parseFloat(SS_RULES.std_hra_pct ?? 40) || 40) / 100;
            const pfEmpRate = (parseFloat(SS_RULES.pf_emp_pct ?? 12) || 12) / 100;
            const pfErRate = (parseFloat(SS_RULES.pf_er_pct ?? 13) || 13) / 100;
            const esicEmpRate = (parseFloat(SS_RULES.esic_emp_pct ?? 0.75) || 0.75) / 100;
            const esicErRate = (parseFloat(SS_RULES.esic_er_pct ?? 3.25) || 3.25) / 100;
            const esicLimitAmt = parseFloat(SS_RULES.esic_limit_amount ?? 21000) || 21000;
            const ptDefaultAmt = parseFloat(SS_RULES.pt_amount ?? 200) || 200;
            const ptThreshold = parseFloat(SS_RULES.pt_gross_threshold ?? 12000) || 12000;

            const gross = Math.max(round2(parseFloat(grossSalary) || 0), 0);
            const pfEnabled = opts && opts.pfEnabled !== undefined ? !!opts.pfEnabled : true;
            const esicEnabled = opts && opts.esicEnabled !== undefined ? !!opts.esicEnabled : true;
            const ptEnabled = opts && opts.ptEnabled !== undefined ? !!opts.ptEnabled : true;
            const customPt = (opts && opts.ptAmount !== undefined && opts.ptAmount !== null && !isNaN(opts.ptAmount))
                ? parseFloat(opts.ptAmount)
                : ptDefaultAmt;

            const hasOverrideBasic = opts && opts.overrideBasic !== undefined && opts.overrideBasic !== null && !isNaN(opts.overrideBasic);
            const basic = gross > 0
                ? (hasOverrideBasic
                    ? Math.round(Math.min(gross, Math.max(parseFloat(opts.overrideBasic), 0)))
                    : Math.round(Math.min(gross, Math.max(gross * basicPct, basicMinAmt))))
                : 0;
            let hra = 0;
            let statutoryBonus = 0;
            let otherAllowance = 0;

            if (formulaMode === 'standard_40_10') {
                hra = Math.round(basic * stdHraPct);
                statutoryBonus = Math.round(basic * 0.10);
                const used = basic + hra + statutoryBonus;
                if (used > gross && gross > 0) {
                    const remaining = Math.max(gross - basic, 0);
                    const ratio = (hra + statutoryBonus) > 0 ? (remaining / (hra + statutoryBonus)) : 0;
                    hra = Math.round(hra * ratio);
                    statutoryBonus = Math.round(Math.max(remaining - hra, 0));
                    otherAllowance = 0;
                } else {
                    otherAllowance = Math.round(Math.max(gross - used, 0));
                }
            } else {
                const bonusWage = Math.min(basic, basicMinAmt);
                statutoryBonus = Math.round(bonusWage * bonusPct);
                if (basic + statutoryBonus > gross) {
                    statutoryBonus = Math.round(Math.max(gross - basic, 0));
                }
                hra = Math.round(Math.max(gross - basic - statutoryBonus, 0));
                otherAllowance = 0;
            }

            const pfWage = pfEnabled ? basic : 0;
            const pfEmployee = pfEnabled ? Math.round(pfWage * pfEmpRate) : 0;
            const pfEmployer = pfEnabled ? Math.round(pfWage * pfErRate) : 0;

            let esicEmployee = 0;
            let esicEmployer = 0;
            if (esicEnabled && gross > 0) {
                if (esicMode === 'gross_21000') {
                    if (gross <= esicLimitAmt) {
                        esicEmployee = Math.ceil(gross * esicEmpRate);
                        esicEmployer = Math.ceil(gross * esicErRate);
                    }
                } else if (esicMode === 'basic_21000') {
                    if (basic <= esicLimitAmt) {
                        esicEmployee = Math.ceil(basic * esicEmpRate);
                        esicEmployer = Math.ceil(basic * esicErRate);
                    }
                } else {
                    esicEmployee = Math.ceil(basic * esicEmpRate);
                    esicEmployer = Math.ceil(basic * esicErRate);
                }
            }

            const pt = (ptEnabled && gross >= ptThreshold) ? round2(Math.max(customPt, 0)) : 0;
            const totalEmpDed = round2(pfEmployee + esicEmployee + pt);
            const totalErContrib = round2(pfEmployer + esicEmployer);
            const companyCtc = round2(gross + totalErContrib);
            const annualCompanyCtc = round2(companyCtc * 12);

            return {
                gross_salary: gross,
                basic_salary: basic,
                hra: hra,
                statutory_bonus: statutoryBonus,
                other_allowance: otherAllowance,
                pf_employee: pfEmployee,
                esic_employee: esicEmployee,
                pt_amount: pt,
                total_employee_deductions: totalEmpDed,
                pf_employer: pfEmployer,
                esic_employer: esicEmployer,
                total_employer_contributions: totalErContrib,
                company_ctc: companyCtc,
                annual_company_ctc: annualCompanyCtc
            };
        }

        function resetBreakdownFields() {
            $('#basic_salary_display').val('0.00');
            $('#hra_display').val('0.00');
            $('#bonus_display').val('0.00');
            $('#other_allowance_display').val('0.00');
            $('#pf_employee_display').val('0.00');
            $('#esic_employee_display').val('0.00');
            $('#tax_deduction').val('0.00');
            $('#pt_amount_hidden').val('0.00');
            $('#total_employee_deductions_display').val('0.00');
            $('#pf_company_display').val('0.00');
            $('#esic_employer_display').val('0.00');
            $('#total_employer_contributions_display').val('0.00');
            $('#company_ctc_display').val('0.00');
            $('#annual_company_ctc_display').val('0.00');
            $('#salary_deduction').val('0.00');
            $('#net_salary').val(0);
        }

        function applyBreakdownToDom(b) {
            if (!$('#basic_salary_display').is(':focus')) {
                $('#basic_salary_display').val((parseFloat(b.basic_salary) || 0).toFixed(2));
            }
            $('#hra_display').val((parseFloat(b.hra) || 0).toFixed(2));
            $('#bonus_display').val((parseFloat(b.statutory_bonus) || 0).toFixed(2));
            $('#other_allowance_display').val((parseFloat(b.other_allowance) || 0).toFixed(2));
            $('#pf_employee_display').val((parseFloat(b.pf_employee) || 0).toFixed(2));
            $('#esic_employee_display').val((parseFloat(b.esic_employee) || 0).toFixed(2));
            $('#pf_company_display').val((parseFloat(b.pf_employer) || 0).toFixed(2));
            $('#esic_employer_display').val((parseFloat(b.esic_employer) || 0).toFixed(2));
            $('#total_employer_contributions_display').val((parseFloat(b.total_employer_contributions) || 0).toFixed(2));
            $('#company_ctc_display').val((parseFloat(b.company_ctc) || 0).toFixed(2));
            $('#annual_company_ctc_display').val((parseFloat(b.annual_company_ctc) || 0).toFixed(2));
            const ptVal = parseFloat(b.pt_amount ?? b.tax_deduction) || 0;
            $('#tax_deduction').val(ptVal.toFixed(2));
            $('#pt_amount_hidden').val(ptVal.toFixed(2));
            $('#total_employee_deductions_display').val((parseFloat(b.total_employee_deductions) || 0).toFixed(2));
        }

        function applyClientStatutoryPreview(grossSalary) {
            const formulaMode = $('#formula_mode').val() || 'korvia_statutory';
            const esicMode = $('#esic_mode').val() || 'basic_all';
            const flags = getSelectedGroupFlags();
            if (isBasicManuallyEdited) {
                const rawBasic = parseFloat($('#basic_salary_display').val());
                flags.overrideBasic = isNaN(rawBasic) ? 0 : rawBasic;
            }
            const b = computeStatutoryBreakdownClient(grossSalary, formulaMode, esicMode, flags);
            applyBreakdownToDom(b);
            return b;
        }

        function handleEmployeeOrMonthChange(triggerSource) {
            if (isLoadingEditData) return;

            const userId = $('#user_id').val();
            const monthYear = $('#month_year').val();
            if (!userId) return;

            const seq = ++payrollSyncSeq;
            const headers = token ? { 'Authorization': `Bearer ${token}` } : {};
            const salaryUrl = `<?= base_url("api/get-salary") ?>?user_id=${encodeURIComponent(userId)}&month_year=${encodeURIComponent(monthYear || '')}`;

            const salaryPromise = fetch(salaryUrl, { headers })
                .then(response => response.json())
                .then(data => {
                    if (seq !== payrollSyncSeq) return;

                    if (!isEditMode && data) {
                        const fetchedSalary = parseFloat(data.salary);
                        if (!isNaN(fetchedSalary) && fetchedSalary > 0) {
                            $('#salary_amount').val(data.salary);
                        } else if (triggerSource === 'user_id') {
                            $('#salary_amount').val(data.salary ?? '');
                        }
                        $('#incentive_amount').val(Math.round(parseFloat(data.incentive_amount) || 0));
                        const immediateGross = parseFloat($('#salary_amount').val()) || 0;
                        if (immediateGross > 0) {
                            const previewNow = applyClientStatutoryPreview(immediateGross);
                            simpleCalculateNetSalary(previewNow);
                        } else {
                            resetBreakdownFields();
                        }
                    }

                    if (data) {
                        const companyRules = data.company_rules || {};
                        $('#salary_above_tax').val(data.salary_above_tax ?? 12000);
                        $('#tax_deduction').data('original-tax', data.tax ?? 200);
                        $('#payroll_type').val(companyRules.payroll_type ?? 'monthly');
                        $('#enable_payroll').val(companyRules.enable_payroll ?? 1);
                        $('#working_hours_per_day').val(companyRules.working_hours_per_day ?? 8);
                        $('#half_day_hours').val(companyRules.half_day_hours ?? 4);
                        $('#sunday_off').val(companyRules.sunday_off ?? 1);
                        $('#sunday_pay_type').val(companyRules.sunday_pay_type ?? 'unpaid');
                        $('#saturday_off_enabled').val(companyRules.saturday_off_enabled ?? 0);
                        $('#saturday_off_type').val(companyRules.saturday_off_type ?? 'all');
                        $('#saturday_off_pattern').val(companyRules.saturday_off_pattern ?? '');
                        $('#saturday_pay_type').val(companyRules.saturday_pay_type ?? 'unpaid');
                        $('#enable_tax').val(companyRules.enable_tax ?? 1);
                        $('#tax_type').val(companyRules.tax_type ?? 'percentage');
                    }
                    if ($('#salary_amount').val() !== '') {
                        $('#salary_amount').attr('placeholder', 'Salary Amount');
                    }
                })
                .catch(error => {
                    console.error('Error fetching user data:', error);
                    if (triggerSource === 'user_id') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to load employee data',
                            buttonsStyling: false,
                            customClass: { confirmButton: 'hr-btnbg' }
                        });
                    }
                });

            if (!monthYear) {
                salaryPromise.then(() => {
                    $('#loader').hide();
                    if (!isEditMode) calculateNetSalary();
                });
                return;
            }

            const [year, month] = monthYear.split('-');

            const leavesPromise = $.ajax({
                url: '<?= base_url("api/payroll/get-monthly-leaves") ?>',
                method: 'POST',
                headers: headers,
                data: { user_id: userId, year: year, month: month },
                dataType: 'json'
            }).done(function (res) {
                if (seq !== payrollSyncSeq) return;
                $('#total_leaves').val(res.total_leaves || 0);
                $('#total_halfday_leaves').val(res.total_half_day_leaves || 0);
                togglePaidLeaveSection();
            }).fail(function () {
                if (seq !== payrollSyncSeq) return;
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to fetch leave data',
                    buttonsStyling: false,
                    customClass: { confirmButton: 'hr-btnbg' }
                });
            });

            const workingDaysPromise = $.ajax({
                url: '<?= base_url("api/payroll/get-working-days") ?>',
                method: 'POST',
                headers: headers,
                data: { user_id: userId, year: year, month: month },
                dataType: 'json'
            }).done(function (res) {
                if (seq !== payrollSyncSeq) return;
                $('#working_days_display').val(res.working_days || 0);
            }).fail(function () {
                console.error('Failed to fetch working days');
            });

            const extraTasks = [salaryPromise, leavesPromise, workingDaysPromise];
            if ($('#payroll_type').val() === 'hourly') {
                extraTasks.push($.ajax({
                    url: '<?= base_url("api/payroll/get-worked-hours") ?>',
                    method: 'POST',
                    headers: headers,
                    data: { user_id: userId, year: year, month: month },
                    dataType: 'json'
                }).done(function (res) {
                    if (seq !== payrollSyncSeq) return;
                    $('#worked_hours').val(res.total_worked_hours || 0);
                    $('#total_overtime_hours').val(res.total_overtime_hours || 0);
                    if (res.total_overtime_hours && parseFloat(res.total_overtime_hours) > 0) {
                        $('#display_overtime_hours').val(res.total_overtime_hours + ' hours');
                        $('.overtime-info').show();
                    } else {
                        $('.overtime-info').hide();
                    }
                }));
            }

            Promise.allSettled(extraTasks).then(() => {
                if (seq !== payrollSyncSeq) return;
                $('#loader').hide();
                if (!isEditMode) {
                    calculateNetSalary();
                }
            });
        }

        $('#user_id').on('change', function () {
            isBasicManuallyEdited = false;
            handleEmployeeOrMonthChange('user_id');
        });

        $('#month_year').on('change', function () {
            if ($('#user_id').val()) {
                handleEmployeeOrMonthChange('month_year');
            } else {
                const monthYear = $(this).val();
                if (monthYear) {
                    const [y, m] = monthYear.split('-');
                    $.ajax({
                        url: '<?= base_url("api/payroll/get-working-days") ?>',
                        method: 'POST',
                        data: { year: y, month: m },
                        dataType: 'json',
                        success: function (res) {
                            $('#working_days_display').val(res.working_days || 0);
                            calculateNetSalary();
                        }
                    });
                }
            }
        });

        function recomputeNetFromInputs() {
            const salaryAmount = parseFloat($('#salary_amount').val()) || 0;
            const overtimePay = parseFloat($('#overtime_pay').val()) || 0;
            const salaryDeduction = parseFloat($('#salary_deduction').val()) || 0;
            const rawTax = parseFloat($('#tax_deduction').val());
            const tax = isNaN(rawTax) ? 0 : Math.max(rawTax, 0);
            $('#pt_amount_hidden').val(tax.toFixed(2));
            const pfEmployee = parseFloat($('#pf_employee_display').val()) || 0;
            const esicEmployee = parseFloat($('#esic_employee_display').val()) || 0;
            const totalEmpDed = round2(pfEmployee + esicEmployee + tax);
            $('#total_employee_deductions_display').val(totalEmpDed.toFixed(2));
            const bonuses = parseFloat($('#bonuses').val()) || 0;
            const incentiveAmt = parseFloat($('#incentive_amount').val()) || 0;
            const netSalary = salaryAmount + overtimePay - salaryDeduction - tax - pfEmployee - esicEmployee + bonuses + incentiveAmt;
            const roundedNet = Math.ceil(Math.round(Math.max(netSalary, 0) * 100) / 100);
            $('#net_salary').val(roundedNet);
        }

        let calcReqSeq = 0;
        let calcPayrollXhr = null;
        let calcBreakdownXhr = null;

        function calculateNetSalary() {
            const mySeq = ++calcReqSeq;
            if (calcPayrollXhr && calcPayrollXhr.readyState !== 4) {
                calcPayrollXhr.abort();
            }
            if (calcBreakdownXhr && calcBreakdownXhr.readyState !== 4) {
                calcBreakdownXhr.abort();
            }

            const userId = $('#user_id').val();
            const monthYear = $('#month_year').val() || currentMonth;
            const baseSalary = parseFloat($('#salary_amount').val()) || 0;
            const bonuses = parseFloat($('#bonuses').val()) || 0;
            const payrollType = $('#payroll_type').val() || 'monthly';
            const usedPaidLeaves = parseFloat($('#used_paid_leaves').val()) || 0;

            if (baseSalary <= 0) {
                resetBreakdownFields();
                return;
            }

            // Show immediate accurate breakdown + Net Salary even before employee selection or API return
            const preview = applyClientStatutoryPreview(baseSalary);
            simpleCalculateNetSalary(preview);
            if (!userId || !monthYear) {
                return;
            }

            const [year, month] = monthYear.split('-');
            const reqHeaders = token ? { 'Authorization': `Bearer ${token}` } : {};

            calcPayrollXhr = $.ajax({
                url: '<?= base_url("api/payroll/calculate-payroll") ?>',
                method: 'POST',
                headers: reqHeaders,
                data: {
                    user_id: userId,
                    year: year,
                    month: month,
                    payroll_type: payrollType,
                    salary_amount: baseSalary,
                    salary_group_id: $('#payroll_cascade_sg').val() || '',
                    formula_mode: $('#formula_mode').val() || 'korvia_statutory',
                    esic_mode: $('#esic_mode').val() || 'basic_all',
                    basic_salary_override: isBasicManuallyEdited ? (parseFloat($('#basic_salary_display').val()) || 0) : '',
                    usedPaidLeaves: usedPaidLeaves,
                    total_leaves: parseFloat($('#total_leaves').val()) || 0,
                    total_halfday_leaves: parseFloat($('#total_halfday_leaves').val()) || 0
                },
                dataType: 'json',
                success: function (res) {
                    if (mySeq !== calcReqSeq) return;
                    if (!res || res.status !== 'success' || !res.data) {
                        simpleCalculateNetSalary();
                        return;
                    }

                    const data = res.data;
                    const calculatedTax = parseFloat(data.tax_deduction);
                    const finalTax = isNaN(calculatedTax) ? 0 : calculatedTax;

                    const incentiveAmt = Math.round(parseFloat(data.incentive_amount) || 0);
                    $('#incentive_amount').val(incentiveAmt);

                    const pfEmployee = parseFloat(data.pf_employee) || 0;
                    const pfEmployer = parseFloat(data.pf_employer) || 0;
                    const esicEmployee = parseFloat(data.esic_employee) || 0;
                    const esicEmployer = parseFloat(data.esic_employer) || 0;
                    const ptAmount = !isNaN(parseFloat(data.pt_amount)) ? parseFloat(data.pt_amount) : finalTax;
                    const otherAllow = parseFloat(data.other_allowance) || 0;
                    const totalEmpDed = (data.total_employee_deductions !== undefined && !isNaN(parseFloat(data.total_employee_deductions)))
                        ? parseFloat(data.total_employee_deductions)
                        : (pfEmployee + esicEmployee + finalTax);
                    const totalErContrib = (data.total_employer_contributions !== undefined && !isNaN(parseFloat(data.total_employer_contributions)))
                        ? parseFloat(data.total_employer_contributions)
                        : (pfEmployer + esicEmployer);
                    const companyCtc = (data.company_ctc !== undefined && !isNaN(parseFloat(data.company_ctc)))
                        ? parseFloat(data.company_ctc)
                        : (baseSalary + totalErContrib);
                    const annualCtc = (data.annual_company_ctc !== undefined && !isNaN(parseFloat(data.annual_company_ctc)))
                        ? parseFloat(data.annual_company_ctc)
                        : (companyCtc * 12);

                    $('#working_days_display').val(data.working_days || 0);
                    $('#unpaid_leaves_display').val(data.unpaid_leaves || 0);
                    applyBreakdownToDom({
                        basic_salary: data.basic_salary,
                        hra: data.hra,
                        statutory_bonus: data.statutory_bonus,
                        other_allowance: otherAllow,
                        pf_employee: pfEmployee,
                        esic_employee: esicEmployee,
                        pt_amount: finalTax,
                        total_employee_deductions: totalEmpDed,
                        pf_employer: pfEmployer,
                        esic_employer: esicEmployer,
                        total_employer_contributions: totalErContrib,
                        company_ctc: companyCtc,
                        annual_company_ctc: annualCtc
                    });
                    if (data.formula_mode && !$('#formula_mode').is(':focus')) {
                        $('#formula_mode').val(data.formula_mode);
                    }
                    if (data.esic_mode && !$('#esic_mode').is(':focus')) {
                        $('#esic_mode').val(data.esic_mode);
                    }
                    $('#pt_amount_hidden').val(ptAmount.toFixed(2));
                    $('#salary_group_id_hidden').val(data.salary_group_id || ($('#payroll_cascade_sg').val() || ''));
                    $('#salary_type_hidden').val(data.salary_type || '');
                    $('#payable_days_hidden').val(data.payable_days || 0);
                    $('#comp_off_used_hidden').val(data.comp_off_applied || 0);

                    const baseLeaveDeduction = Math.round(parseFloat(data.salary_deduction) || 0);
                    $('#salary_deduction').val(baseLeaveDeduction.toFixed(2));
                    const effectiveBaseImmediate = (parseFloat(data.base_salary) > 0 && data.salary_type === 'fixed_daily')
                        ? parseFloat(data.base_salary)
                        : baseSalary;
                    const immediateNet = Math.ceil(Math.round(Math.max(effectiveBaseImmediate - baseLeaveDeduction - finalTax - pfEmployee - esicEmployee + bonuses + incentiveAmt, 0) * 100) / 100);
                    $('#net_salary').val(immediateNet);

                    // Payroll type specific info (hourly/daily/monthly)
                    if (payrollType === 'hourly') {
                        $('#payrollTypeInfo').show();
                        $('#payrollTypeLabel').text('Payroll Type');
                        $('#payrollTypeValue').val('Hourly');
                        $('#workedHoursInfo').show();
                        $('#worked_hours_display').val(data.worked_hours || 0);
                        $('#perHourRateInfo').show();
                        $('#per_hour_rate_display').val(data.per_hour_salary || 0);
                        $('#presentDaysInfo').hide();
                    } else if (payrollType === 'daily') {
                        $('#payrollTypeInfo').show();
                        $('#payrollTypeLabel').text('Payroll Type');
                        $('#payrollTypeValue').val('Daily');
                        $('#presentDaysInfo').show();
                        $('#present_days_display').val(data.present_days || 0);
                        $('#workedHoursInfo').hide();
                        $('#perHourRateInfo').hide();
                    } else {
                        $('#payrollTypeInfo').show();
                        $('#payrollTypeLabel').text('Payroll Type');
                        $('#payrollTypeValue').val('Monthly');
                        $('#workedHoursInfo').hide();
                        $('#perHourRateInfo').hide();
                        $('#presentDaysInfo').hide();
                    }

                    // Overtime from backend calc (Disabled as per user request)
                    let overtimePay = 0;
                    $('#overtime_pay').val(0);
                    $('#total_overtime_hours').val(0);
                    $('.overtime-info').hide();

                    // SECOND CALL: use the same breakdown API that powers the popup
                    // so salary_deduction exactly equals the popup's total_deduction.
                    calcBreakdownXhr = $.ajax({
                        url: '<?= base_url("api/payroll/get-deduction-breakdown") ?>',
                        method: 'POST',
                        headers: reqHeaders,
                        data: {
                            user_id: userId,
                            month: monthYear,
                            salary_amount: parseFloat($('#salary_amount').val()) || 0,
                            total_leaves: parseFloat($('#total_leaves').val()) || 0,
                            total_halfday_leaves: parseFloat($('#total_halfday_leaves').val()) || 0
                        },
                        dataType: 'json',
                        success: function (breakdownRes) {
                            if (mySeq !== calcReqSeq) return;
                            if (breakdownRes.status !== 'success' || !breakdownRes.data || !breakdownRes.data.summary) {
                                return;
                            }
                            const sum = breakdownRes.data.summary;

                            const totalLeavesInput = parseFloat($('#total_leaves').val()) || 0;
                            const totalHalfDaysInput = parseFloat($('#total_halfday_leaves').val()) || 0;
                            const usedPaidLeavesForm = parseFloat($('#used_paid_leaves').val()) || 0;

                            const perDayFromSummary = parseFloat(sum.per_day_salary || 0) ||
                                (data.working_days > 0 ? (baseSalary / data.working_days) : 0);

                            const fullDaysCoveredByPaidLeave = Math.min(Math.floor(usedPaidLeavesForm), totalLeavesInput);
                            const halfDaysCoveredByPaidLeave = (usedPaidLeavesForm - fullDaysCoveredByPaidLeave) * 2;

                            const unpaidFullDays = Math.max(totalLeavesInput - fullDaysCoveredByPaidLeave, 0);
                            const unpaidHalfDays = Math.max(totalHalfDaysInput - halfDaysCoveredByPaidLeave, 0);

                            const halfDayDeduction = unpaidHalfDays * (perDayFromSummary / 2);
                            const fullDayDeduction = unpaidFullDays * perDayFromSummary;

                            let salaryDeduction = Math.round(fullDayDeduction + halfDayDeduction);
                            if (data.salary_type === 'fixed_monthly' || data.salary_type === 'fixed_daily') {
                                salaryDeduction = 0;
                            }

                            $('#unpaid_leaves_display').val(unpaidFullDays);
                            $('#salary_deduction').val(salaryDeduction.toFixed(2));

                            const rawTax = parseFloat($('#tax_deduction').val());
                            const tax = isNaN(rawTax) ? 0 : rawTax;
                            const curIncentive = parseFloat($('#incentive_amount').val()) || 0;
                            const curBonuses = parseFloat($('#bonuses').val()) || 0;
                            const effectiveBase = (parseFloat(data.base_salary) > 0 && data.salary_type === 'fixed_daily')
                                ? parseFloat(data.base_salary)
                                : baseSalary;
                            const netSalary = effectiveBase + overtimePay - salaryDeduction - tax - pfEmployee - esicEmployee + curBonuses + curIncentive;
                            const roundedNet = Math.ceil(Math.round(Math.max(netSalary, 0) * 100) / 100);
                            $('#net_salary').val(roundedNet);
                        },
                        error: function (xhr, statusText) {
                            if (statusText === 'abort' || mySeq !== calcReqSeq) return;
                            $('#net_salary').val(immediateNet);
                        }
                    });
                },
                error: function (xhr, statusText) {
                    if (statusText === 'abort' || mySeq !== calcReqSeq) return;
                    // Fallback to full client statutory calculation
                    simpleCalculateNetSalary();
                }
            });
        }

        /**
         * Client-side fallback calculation (uses exact statutory assumptions + working days when available)
         */
        function simpleCalculateNetSalary(existingBreakdown) {
            const salaryAmount = parseFloat($('#salary_amount').val()) || 0;
            if (salaryAmount <= 0) {
                resetBreakdownFields();
                return;
            }
            const breakdown = existingBreakdown || applyClientStatutoryPreview(salaryAmount);
            const bonuses = parseFloat($('#bonuses').val()) || 0;
            const incentiveAmt = parseFloat($('#incentive_amount').val()) || 0;
            const pfEmployee = breakdown.pf_employee || 0;
            const esicEmployee = breakdown.esic_employee || 0;
            const taxDeduction = breakdown.pt_amount || 0;
            const usedPaidLeaves = parseFloat($('#used_paid_leaves').val()) || 0;
            const allowedPaidLeaves = parseFloat($('#total_leaves').val()) || 0;
            const halfDays = parseFloat($('#total_halfday_leaves').val()) || 0;
            const payrollType = $('#payroll_type').val() || 'monthly';
            const workingDaysDisplay = parseInt($('#working_days_display').val(), 10);
            const daysInMonth = (workingDaysDisplay > 0) ? workingDaysDisplay : getDaysInCurrentMonth();
            const perDaySalary = salaryAmount / daysInMonth;
            const perHourSalary = perDaySalary / (parseFloat($('#working_hours_per_day').val()) || 8);

            const fullDaysCoveredByPaidLeave = Math.min(Math.floor(usedPaidLeaves), allowedPaidLeaves);
            const halfDaysCoveredByPaidLeave = (usedPaidLeaves - fullDaysCoveredByPaidLeave) * 2;
            const unpaidFullDays = Math.max(allowedPaidLeaves - fullDaysCoveredByPaidLeave, 0);
            const unpaidHalfDays = Math.max(halfDays - halfDaysCoveredByPaidLeave, 0);

            const halfDayDeduction = unpaidHalfDays * (perDaySalary / 2);
            const leaveDeduction = unpaidFullDays * perDaySalary;
            const totalDeduction = Math.round(leaveDeduction + halfDayDeduction);
            $('#salary_deduction').val(totalDeduction.toFixed(2));
            $('#unpaid_leaves_display').val(unpaidFullDays);
            $('#working_days_display').val(daysInMonth);

            const netSalary = salaryAmount - taxDeduction - totalDeduction - pfEmployee - esicEmployee + bonuses + incentiveAmt;
            $('.overtime-info').hide();
            if (payrollType === 'hourly') {
                $('#payrollTypeInfo').show();
                $('#payrollTypeLabel').text('Payroll Type');
                $('#payrollTypeValue').val('Hourly');
                $('#workedHoursInfo').show();
                $('#worked_hours_display').val($('#worked_hours').val() || 0);
                $('#perHourRateInfo').show();
                $('#per_hour_rate_display').val(perHourSalary.toFixed(2));
                $('#presentDaysInfo').hide();
            } else if (payrollType === 'daily') {
                $('#payrollTypeInfo').show();
                $('#payrollTypeLabel').text('Payroll Type');
                $('#payrollTypeValue').val('Daily');
                $('#presentDaysInfo').show();
                $('#present_days_display').val($('#total_present_days').val() || 0);
                $('#workedHoursInfo').hide();
                $('#perHourRateInfo').hide();
            } else {
                $('#payrollTypeInfo').show();
                $('#payrollTypeLabel').text('Payroll Type');
                $('#payrollTypeValue').val('Monthly');
                $('#workedHoursInfo').hide();
                $('#perHourRateInfo').hide();
                $('#presentDaysInfo').hide();
            }
            const roundedNet = Math.ceil(Math.round(Math.max(netSalary, 0) * 100) / 100);
            $('#net_salary').val(roundedNet);
        }

        $(document).on('click', '#btnFormulaDetails', function (e) {
            e.preventDefault();
            const modalEl = document.getElementById('formulaAssumptionsModal');
            if (!modalEl) return;
            if (modalEl.parentNode !== document.body) {
                document.body.appendChild(modalEl);
            }
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });

        // Deduction info modal (user-wise, same as group view) – works on mobile
        $(document).on('click', '.btn-deduction-info-single, #btn_deduction_info', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const userId = $('#user_id').val();
            const month = $('#month_year').val();
            const name = $('#user_id option:selected').text() || 'Employee';
            if (!userId || !month) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Select employee and month',
                    text: 'Please select an employee and month/year first.',
                    buttonsStyling: false,
                    customClass: { confirmButton: 'hr-btnbg' }
                });
                return;
            }
            const modal = document.getElementById('deductionBreakdownModalSingle');
            const loading = document.getElementById('deductionBreakdownLoadingSingle');
            const content = document.getElementById('deductionBreakdownContentSingle');
            document.getElementById('deductionBreakdownModalSingleLabel').innerHTML = '<i class="mdi mdi-information-outline me-1"></i> Why was this amount deducted? – ' + name;
            loading.style.display = 'block';
            content.style.display = 'none';
            content.innerHTML = '';
            if (modal && modal.parentNode !== document.body) {
                document.body.appendChild(modal);
            }
            const modalInstance = new bootstrap.Modal(modal);
            modalInstance.show();
            $.ajax({
                url: '<?= base_url("api/payroll/get-deduction-breakdown") ?>',
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-CSRF-TOKEN': '<?= csrf_hash() ?>'
                },
                data: {
                    user_id: userId,
                    month: month
                },
                dataType: 'json',
                success: function (res) {
                    loading.style.display = 'none';
                    if (res.status !== 'success' || !res.data) {
                        content.innerHTML = '<p class="text-danger">Could not load deduction details.</p>';
                        content.style.display = 'block';
                        return;
                    }
                    const d = res.data;
                    let html = '<p class="text-muted small mb-3">' + d.employee_name + ' – ' + d.month_label + '</p>';
                    if (d.leaves && (d.leaves.count > 0 || (d.leaves.dates && d.leaves.dates.length))) {
                        html += '<div class="breakdown-section" style="border-left:3px solid #E66136;padding-left:0.75rem;margin-bottom:1rem;"><strong class="text-danger">Leaves (' + (d.leaves.count || 0) + ' day(s))</strong>';
                        if (d.leaves.dates && d.leaves.dates.length) {
                            html += '<ul class="list-unstyled small mb-1" style="max-height:120px;overflow-y:auto;">';
                            d.leaves.dates.forEach(function (l) { html += '<li>' + (l.label || l.date) + (l.reason ? ' – ' + l.reason : '') + '</li>'; });
                            html += '</ul>';
                        }
                        html += '<span class="text-danger">Deduction: ₹' + (d.leaves.deduction_amount || 0).toFixed(2) + '</span></div>';
                    }
                    if (d.absent && d.absent.dates && d.absent.dates.length) {
                        html += '<div class="breakdown-section" style="border-left:3px solid #E66136;padding-left:0.75rem;margin-bottom:1rem;"><strong class="text-warning">Absent (' + d.absent.dates.length + ' day(s))</strong><ul class="list-unstyled small" style="max-height:120px;overflow-y:auto;">';
                        d.absent.dates.forEach(function (a) { html += '<li>' + (a.label || a.date) + '</li>'; });
                        html += '</ul></div>';
                    }
                    if (d.half_day && (d.half_day.count > 0 || (d.half_day.dates && d.half_day.dates.length))) {
                        html += '<div class="breakdown-section" style="border-left:3px solid #E66136;padding-left:0.75rem;margin-bottom:1rem;"><strong>Half-day (' + (d.half_day.count || 0) + ')</strong>';
                        if (d.half_day.dates && d.half_day.dates.length) {
                            html += '<ul class="list-unstyled small mb-1" style="max-height:120px;overflow-y:auto;">';
                            d.half_day.dates.forEach(function (h) {
                                var baseLabel = (h.label || h.date);
                                var worked = h.worked_text ? (' – Worked: ' + h.worked_text) : '';
                                var missing = h.missing_text ? (' – Deduct: ' + h.missing_text) : '';
                                html += '<li>' + baseLabel + worked + missing + '</li>';
                            });
                            html += '</ul>';
                        }
                        html += '<span class="text-danger">Deduction: ₹' + (d.half_day.deduction_amount || 0).toFixed(2) + '</span></div>';
                    }
                    if (d.late && d.late.list && d.late.list.length) {
                        html += '<div class="breakdown-section" style="border-left:3px solid #adb5bd;padding-left:0.75rem;margin-bottom:1rem;"><strong class="text-muted">Late Arrival (info only – not deducted)</strong><ul class="list-unstyled small" style="max-height:120px;overflow-y:auto;">';
                        d.late.list.forEach(function (l) { html += '<li class="text-muted">' + (l.label || l.date) + ' – ' + (l.late_text || l.late_minutes + ' min') + '</li>'; });
                        html += '</ul><span class="text-muted small">(No salary deduction for late arrivals)</span></div>';
                    }
                    if (d.overtime && d.overtime.list && d.overtime.list.length) {
                        html += '<div class="breakdown-section" style="border-left:3px solid #E66136;padding-left:0.75rem;margin-bottom:1rem;"><strong class="text-success">Overtime</strong><ul class="list-unstyled small" style="max-height:120px;overflow-y:auto;">';
                        d.overtime.list.forEach(function (o) { html += '<li>' + (o.label || o.date) + ' – ' + (o.overtime_text || o.overtime_hours + 'h') + '</li>'; });
                        html += '</ul><span class="text-success">Added to salary: ₹' + (d.overtime.pay_amount || 0).toFixed(2) + '</span></div>';
                    }
                    if (d.summary) {
                        html += '<hr><div class="fw-bold"><span>Total deduction (leaves + half-day):</span> <span class="text-danger">₹' + (d.summary.total_deduction || 0).toFixed(2) + '</span></div>';
                        if (d.summary.overtime_added > 0) html += '<div class="fw-bold"><span>Overtime added:</span> <span class="text-success">₹' + d.summary.overtime_added.toFixed(2) + '</span></div>';
                    }
                    if (!d.leaves?.count && !d.absent?.dates?.length && !d.half_day?.count && !d.overtime?.list?.length) {
                        html += '<p class="text-muted">No leaves, absent, or overtime in this month.</p>';
                    }
                    content.innerHTML = html;
                    content.style.display = 'block';
                },
                error: function () {
                    loading.style.display = 'none';
                    content.innerHTML = '<p class="text-danger">Failed to load details.</p>';
                    content.style.display = 'block';
                }
            });
        });

        // Cascading Dropdowns: Salary Group -> Branch -> Department -> Employee
        (function initPayrollCascade() {
            const $sg   = $('#payroll_cascade_sg');
            const $br   = $('#payroll_cascade_branch');
            const $dept = $('#payroll_cascade_dept');
            const $emp  = $('#user_id');

            function setLoading($el, text = 'Loading...') {
                $el.html(`<option value="">${text}</option>`).prop('disabled', true);
            }

            setLoading($sg);
            $.getJSON('<?= base_url('salary-groups') ?>', function (res) {
                const list = (res && res.data) ? res.data : [];
                if (!list.length) {
                    $sg.html('<option value="">No data found</option>').prop('disabled', false);
                    return;
                }
                let html = '<option value="">-- Select --</option>';
                list.forEach(g => {
                    html += `<option value="${g.id}" data-pf="${g.pf_applicable ? 1 : 0}" data-esic="${g.esic_applicable ? 1 : 0}" data-pt="${g.pt_applicable ? 1 : 0}" data-pt-amount="${g.pt_amount || 0}">${g.name}</option>`;
                });
                $sg.html(html).prop('disabled', false);
            }).fail(() => $sg.html('<option value="">No data found</option>').prop('disabled', false));

            setLoading($br);
            $.getJSON('<?= base_url('api/branches/list-all') ?>', function (res) {
                const list = (res && res.data) ? res.data : [];
                if (!list.length) {
                    $br.html('<option value="">No data found</option>').prop('disabled', false);
                    return;
                }
                let html = '<option value="">-- Select --</option>';
                list.forEach(b => {
                    html += `<option value="${b.id}">${b.name || b.branch_name}</option>`;
                });
                $br.html(html).prop('disabled', false);
            }).fail(() => $br.html('<option value="">No data found</option>').prop('disabled', false));

            function loadDepts(branchId) {
                $dept.html('<option value="">-- Select --</option>').prop('disabled', true);
                if (!branchId) return;
                setLoading($dept);
                $.getJSON(`<?= base_url('branches') ?>/${branchId}/departments`, function (res) {
                    const list = (res && res.data) ? res.data : [];
                    if (!list.length) {
                        $dept.html('<option value="">No data found</option>').prop('disabled', false);
                        return;
                    }
                    let html = '<option value="">-- Select --</option>';
                    list.forEach(d => {
                        html += `<option value="${d.id}">${d.department_name}</option>`;
                    });
                    $dept.html(html).prop('disabled', false);
                }).fail(() => $dept.html('<option value="">No data found</option>').prop('disabled', false));
            }

            function loadEmps() {
                const sgId   = $sg.val();
                const brId   = $br.val();
                const deptId = $dept.val();
                if (!sgId || !brId || !deptId) return;

                setLoading($emp);
                $.getJSON('<?= base_url('employees') ?>', {
                    salary_group_id: sgId,
                    branch_id: brId,
                    department_id: deptId
                }, function (res) {
                    const list = (res && res.data) ? res.data : [];
                    if (!list.length) {
                        $emp.html('<option value="">No data found</option>').prop('disabled', false);
                        return;
                    }
                    let html = '<option value="">Select Employee</option>';
                    list.forEach(e => {
                        const name = ((e.firstname || '') + ' ' + (e.lastname || '')).trim() || e.username;
                        html += `<option value="${e.id}">${e.employee_id ? e.employee_id + ' - ' : ''}${name}</option>`;
                    });
                    $emp.html(html).prop('disabled', false);
                    if ($.fn.select2) {
                        $emp.trigger('change.select2');
                    }
                }).fail(() => $emp.html('<option value="">No data found</option>').prop('disabled', false));
            }

            $sg.on('change', function () {
                const $opt = $(this).find('option:selected');
                $('#salary_group_id_hidden').val($(this).val() || '');
                if ($br.val() && $dept.val()) loadEmps();
                if (typeof calculateNetSalary === 'function') {
                    calculateNetSalary();
                }
            });
            $br.on('change', function () {
                loadDepts($(this).val());
            });
            $dept.on('change', loadEmps);
        })();

        if ($.fn.select2) {
            $('#payroll_cascade_branch').select2({
                placeholder: '-- Select --',
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function () {
                        return 'No branches found';
                    }
                }
            });
            $('#payroll_cascade_dept').select2({
                placeholder: '-- Select --',
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function () {
                        return 'No departments found';
                    }
                }
            });
            $('#user_id').select2({
                placeholder: 'Select Employee',
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function () {
                        return 'No employees found';
                    }
                }
            });
            $('.payroll-form-4col select:not(#payroll_cascade_branch):not(#payroll_cascade_dept):not(#user_id)').each(function () {
                $(this).select2({
                    width: '100%',
                    minimumResultsForSearch: 8,
                    language: { noResults: function () { return 'No results found'; } }
                }).on('select2:select', function () {
                    this.dispatchEvent(new Event('change'));
                });
            });
        }
    });
</script>
<script src="<?= base_url('assets/vendors/select2/select2.min.js') ?>"></script>
<?= $this->endSection() ?>