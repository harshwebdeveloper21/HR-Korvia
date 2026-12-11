<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<?php $b = $defaultBreakdown; ?>
<style>
    .ss-section-header {
        background-color: #0f4a33;
        color: #ffffff;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 0.3px;
    }
    .ss-highlight-row {
        background-color: #eaf5ef !important;
        font-weight: 700;
        color: #0f4a33;
    }
    .ss-ctc-row {
        background-color: #0f4a33 !important;
        color: #ffffff !important;
        font-weight: 700;
    }
    .ss-ctc-row td {
        color: #ffffff !important;
        background-color: #0f4a33 !important;
    }
    .ss-amount {
        text-align: right;
        font-variant-numeric: tabular-nums;
        font-weight: 600;
    }
    .ss-formula-box {
        background-color: #f8faf9;
        border: 1px solid #dce8e1;
        border-radius: 8px;
        padding: 14px 18px;
        font-size: 13px;
    }
    .ss-formula-box li {
        margin-bottom: 4px;
        color: #3a4252;
    }
</style>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="card-title mb-1">Korvia Smart – Salary Structure (PF &amp; ESIC)</h4>
                        <small class="text-muted">Indian Statutory PF, ESIC, Professional Tax &amp; Company CTC Calculator</small>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <button type="button" id="manageGroupsBtn" class="btn btn-sm btn-outline-dark text-nowrap" data-bs-toggle="modal" data-bs-target="#salaryGroupModal">
                            <i class="mdi mdi-account-group-outline me-1"></i> Manage Salary Groups
                        </button>
                        <button type="button" id="exportStructureBtn" class="btn btn-sm hr-btnbg text-nowrap">
                            <i class="mdi mdi-file-excel me-1"></i> Export
                        </button>
                        <button type="button" id="saveStructureBtn" class="btn btn-sm hr-btnbg text-nowrap">
                            <i class="mdi mdi-content-save me-1"></i> Save to Employee
                        </button>
                    </div>
                </div>

                <!-- Cascading Filter: Salary Group -> Branch -> Department -->
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label for="cascade_salary_group" class="form-label fw-semibold">Salary Group <span class="text-danger">*</span></label>
                        <select id="cascade_salary_group" class="form-select" required>
                            <option value="">-- Select --</option>
                        </select>
                        <div class="invalid-feedback">Salary Group is required.</div>
                    </div>
                    <div class="col-md-4">
                        <label for="cascade_branch" class="form-label fw-semibold">Branch <span class="text-danger">*</span></label>
                        <select id="cascade_branch" class="form-select" required>
                            <option value="">-- Select --</option>
                        </select>
                        <div class="invalid-feedback">Branch is required.</div>
                    </div>
                    <div class="col-md-4">
                        <label for="cascade_department" class="form-label fw-semibold">Department <span class="text-danger">*</span></label>
                        <select id="cascade_department" class="form-select" disabled required>
                            <option value="">-- Select --</option>
                        </select>
                        <div class="invalid-feedback">Department is required.</div>
                    </div>
                </div>

                <!-- Controls -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6 col-lg-3">
                        <label for="ss_employee_id" class="form-label fw-semibold">Employee (Optional)</label>
                        <select id="ss_employee_id" class="form-select">
                            <option value="">-- Calculator Only --</option>
                            <?php foreach ($employees as $emp): ?>
                                <?php
                                $fullName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? '')) ?: ($emp['username'] ?? '');
                                $empCode  = !empty($emp['emp_code']) ? $emp['emp_code'] : ('K-' . str_pad((string) $emp['id'], 4, '0', STR_PAD_LEFT));
                                ?>
                                <option value="<?= (int) $emp['id'] ?>" data-salary="<?= esc($emp['salary'] ?? 0) ?>">
                                    <?= esc($empCode . ' - ' . $fullName) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="ss_salary_type" class="form-label fw-semibold">Salary Type</label>
                        <select id="ss_salary_type" class="form-select">
                            <option value="fixed_monthly" selected>Fixed Monthly Salary</option>
                            <option value="monthly_per_day">Monthly Salary per Day (Attendance)</option>
                            <option value="fixed_daily">Fixed Daily Salary (Attendance)</option>
                            <option value="fixed_hourly">Fixed Hourly Salary (Attendance)</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="ss_daily_rate" class="form-label fw-semibold">Daily Rate (for Daily Type)</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" id="ss_daily_rate" class="form-control" min="0" step="0.01" value="0.00">
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="ss_gross_salary" class="form-label fw-semibold">Gross Salary (Input) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" id="ss_gross_salary" class="form-control fw-bold" min="0" step="0.01"
                                   value="<?= esc(number_format((float) $b['gross_salary'], 2, '.', '')) ?>">
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="ss_formula_mode" class="form-label fw-semibold">Earnings Formula</label>
                        <select id="ss_formula_mode" class="form-select">
                            <option value="korvia_statutory" selected>Korvia Statutory (8.33% Bonus + HRA)</option>
                            <option value="standard_40_10">Standard (40% HRA + 10% Bonus + Other)</option>
                        </select>
                    </div>

                    <div class="col-md-6 col-lg-3">
                        <label for="ss_esic_mode" class="form-label fw-semibold">ESIC Wage Basis</label>
                        <select id="ss_esic_mode" class="form-select">
                            <option value="basic_all" selected>Basic Salary (No ₹21,000 Cap)</option>
                            <option value="basic_21000">Basic/PF Wage &le; ₹21,000 (Korvia)</option>
                            <option value="gross_21000">Gross Salary &le; ₹21,000 (Standard)</option>
                        </select>
                    </div>

                    <div class="col-md-4 col-lg-3">
                        <label for="ss_pt" class="form-label fw-semibold">Professional Tax (₹/Month)</label>
                        <div class="input-group">
                            <span class="input-group-text">₹</span>
                            <input type="number" id="ss_pt" class="form-control" min="0" step="1"
                                   value="<?= esc(number_format((float) $b['professional_tax'], 2, '.', '')) ?>">
                        </div>
                    </div>

                    <div class="col-12 mt-2 d-flex justify-content-start flex-wrap gap-5" style="padding-left: 3.0rem;">
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="ss_pf_enabled" checked>
                            <label class="form-check-label fw-semibold" for="ss_pf_enabled">Enable PF (12% Emp / 13% Er, Max ₹15,000)</label>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="ss_esic_enabled" checked>
                            <label class="form-check-label fw-semibold" for="ss_esic_enabled">Enable ESIC (0.75% Emp / 3.25% Er)</label>
                        </div>
                        <div class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" id="ss_sync_salary" checked>
                            <label class="form-check-label fw-semibold" for="ss_sync_salary">Sync Gross to Employee Profile</label>
                        </div>
                    </div>
                </div>

                <!-- Breakdown Table -->
                <div class="row g-4 mb-4">
                    <div class="col-lg-6">
                        <div class="table-responsive border rounded">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="ss-section-header">
                                        <th>EARNINGS</th>
                                        <th class="text-end">AMOUNT (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Basic Salary</td>
                                        <td class="ss-amount" id="out_basic">₹<?= number_format($b['basic_salary'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>HRA</td>
                                        <td class="ss-amount" id="out_hra">₹<?= number_format($b['hra'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Statutory Bonus</td>
                                        <td class="ss-amount" id="out_bonus">₹<?= number_format($b['statutory_bonus'], 2) ?></td>
                                    </tr>
                                    <tr id="row_other_allowance" style="<?= ($b['other_allowance'] ?? 0) > 0 ? '' : 'display:none;' ?>">
                                        <td>Other Allowance</td>
                                        <td class="ss-amount" id="out_other">₹<?= number_format($b['other_allowance'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-highlight-row">
                                        <td>Gross Salary</td>
                                        <td class="ss-amount" id="out_gross">₹<?= number_format($b['gross_salary'], 2) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="table-responsive border rounded">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="ss-section-header">
                                        <th>DEDUCTIONS / EMPLOYER COST</th>
                                        <th class="text-end">AMOUNT (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Employee PF (12%)</td>
                                        <td class="ss-amount" id="out_pf_emp">₹<?= number_format($b['pf_employee'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Employee ESIC (0.75%)</td>
                                        <td class="ss-amount" id="out_esic_emp">₹<?= number_format($b['esic_employee'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Professional Tax</td>
                                        <td class="ss-amount" id="out_pt">₹<?= number_format($b['professional_tax'], 2) ?></td>
                                    </tr>
                                    <tr class="table-light fw-semibold">
                                        <td>Total Employee Deductions</td>
                                        <td class="ss-amount text-danger" id="out_total_ded">₹<?= number_format($b['total_employee_deductions'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-highlight-row">
                                        <td>NET Salary (In-Hand)</td>
                                        <td class="ss-amount" id="out_net">₹<?= number_format($b['net_salary'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Employer PF (13%)</td>
                                        <td class="ss-amount" id="out_pf_er">₹<?= number_format($b['pf_employer'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Employer ESIC (3.25%)</td>
                                        <td class="ss-amount" id="out_esic_er">₹<?= number_format($b['esic_employer'], 2) ?></td>
                                    </tr>
                                    <tr class="table-light fw-semibold">
                                        <td>Total Employer Contributions</td>
                                        <td class="ss-amount" id="out_total_er">₹<?= number_format($b['total_employer_contributions'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-ctc-row">
                                        <td>Company CTC (Monthly)</td>
                                        <td class="ss-amount" id="out_ctc">₹<?= number_format($b['company_ctc'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-highlight-row">
                                        <td>Annual Company CTC</td>
                                        <td class="ss-amount" id="out_annual_ctc">₹<?= number_format($b['annual_company_ctc'], 2) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Formula & Assumptions -->
                <div class="ss-formula-box mb-4">
                    <h6 class="fw-bold mb-2 text-dark"><i class="mdi mdi-information-outline me-1"></i> Formula &amp; Statutory Assumptions</h6>
                    <ol class="mb-0 ps-3">
                        <li><strong>Basic Salary:</strong> <code>MAX(50% of Gross, ₹15,000)</code>.</li>
                        <li><strong>Earnings:</strong> Korvia Statutory uses 8.33% Statutory Bonus on PF wage + balancing HRA; Standard mode uses 40% HRA + 10% Statutory Bonus + balancing Other Allowance.</li>
                        <li><strong>PF:</strong> Employee 12% (max ₹1,800) &amp; Employer 13% (max ₹1,950) on PF wages capped at ₹15,000.</li>
                        <li><strong>ESIC:</strong> Employee 0.75% &amp; Employer 3.25% (rounded up to next ₹1) calculated on Basic Salary (or &le; ₹21,000 limit when selected).</li>
                        <li><strong>Professional Tax:</strong> Gujarat PT default ₹200/month when Gross &ge; ₹12,000.</li>
                        <li><strong>NET Salary:</strong> Gross Salary minus (Employee PF + Employee ESIC + Professional Tax).</li>
                        <li><strong>Company CTC:</strong> Gross Salary + Employer PF + Employer ESIC.</li>
                    </ol>
                </div>

                <!-- Saved Employee Salary Structures -->
                <h5 class="mb-3 fw-semibold">Saved Employee Salary Structures</h5>
                <div class="table-responsive">
                    <table id="savedStructuresTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Gross</th>
                                <th>Basic</th>
                                <th>Emp PF</th>
                                <th>Emp ESIC</th>
                                <th>PT</th>
                                <th>Net Salary</th>
                                <th>Company CTC</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const token = localStorage.getItem('token') || '';
    let savedTable = null;
    let ptManuallyEdited = false;

    function formatINR(num) {
        return '₹' + Number(num || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escapeHtml(text) {
        return $('<div>').text(text ?? '').html();
    }

    function computeAndRender() {
        const gross = Math.max(parseFloat($('#ss_gross_salary').val()) || 0, 0);
        const formulaMode = $('#ss_formula_mode').val();
        const esicMode = $('#ss_esic_mode').val();
        const pfEnabled = $('#ss_pf_enabled').is(':checked');
        const esicEnabled = $('#ss_esic_enabled').is(':checked');

        if (!ptManuallyEdited) {
            $('#ss_pt').val((gross >= 12000 ? 200 : 0).toFixed(2));
        }
        const pt = Math.max(parseFloat($('#ss_pt').val()) || 0, 0);

        const basic = gross > 0 ? Math.round(Math.min(gross, Math.max(gross * 0.5, 15000))) : 0;

        let hra = 0;
        let bonus = 0;
        let other = 0;

        if (formulaMode === 'standard_40_10') {
            hra = Math.round(basic * 0.40);
            bonus = Math.round(basic * 0.10);
            const used = basic + hra + bonus;
            if (used > gross && gross > 0) {
                const rem = Math.max(gross - basic, 0);
                const ratio = (hra + bonus) > 0 ? (rem / (hra + bonus)) : 0;
                hra = Math.round(hra * ratio);
                bonus = Math.round(Math.max(rem - hra, 0));
            } else {
                other = Math.round(Math.max(gross - used, 0));
            }
        } else {
            const bonusWage = Math.min(basic, 15000);
            bonus = Math.round(bonusWage * 0.0833);
            if (basic + bonus > gross) {
                bonus = Math.round(Math.max(gross - basic, 0));
            }
            hra = Math.round(Math.max(gross - basic - bonus, 0));
        }

        const pfWage = pfEnabled ? Math.min(basic, 15000) : 0;
        const pfEmp = pfEnabled ? Math.round(pfWage * 0.12) : 0;
        const pfEr = pfEnabled ? Math.round(pfWage * 0.13) : 0;

        let esicEmp = 0;
        let esicEr = 0;
        if (esicEnabled && gross > 0) {
            if (esicMode === 'gross_21000') {
                if (gross <= 21000) {
                    esicEmp = Math.ceil(gross * 0.0075);
                    esicEr = Math.ceil(gross * 0.0325);
                }
            } else if (esicMode === 'basic_21000') {
                if (basic <= 21000) {
                    esicEmp = Math.ceil(basic * 0.0075);
                    esicEr = Math.ceil(basic * 0.0325);
                }
            } else {
                esicEmp = Math.ceil(basic * 0.0075);
                esicEr = Math.ceil(basic * 0.0325);
            }
        }

        const totalDed = +(pfEmp + esicEmp + pt).toFixed(2);
        const net = +Math.max(gross - totalDed, 0).toFixed(2);
        const totalEr = +(pfEr + esicEr).toFixed(2);
        const ctc = +(gross + totalEr).toFixed(2);
        const annualCtc = +(ctc * 12).toFixed(2);

        $('#out_basic').text(formatINR(basic));
        $('#out_hra').text(formatINR(hra));
        $('#out_bonus').text(formatINR(bonus));
        $('#out_other').text(formatINR(other));
        $('#row_other_allowance').toggle(other > 0);
        $('#out_gross').text(formatINR(gross));

        $('#out_pf_emp').text(formatINR(pfEmp));
        $('#out_esic_emp').text(formatINR(esicEmp));
        $('#out_pt').text(formatINR(pt));
        $('#out_total_ded').text(formatINR(totalDed));
        $('#out_net').text(formatINR(net));

        $('#out_pf_er').text(formatINR(pfEr));
        $('#out_esic_er').text(formatINR(esicEr));
        $('#out_total_er').text(formatINR(totalEr));
        $('#out_ctc').text(formatINR(ctc));
        $('#out_annual_ctc').text(formatINR(annualCtc));
    }

    function loadSavedStructures() {
        $.ajax({
            url: '<?= base_url("api/salary-structure/list") ?>',
            type: 'GET',
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (savedTable) savedTable.destroy();
                const $tbody = $('#savedStructuresTable tbody');
                $tbody.empty();

                const rows = (res.status && Array.isArray(res.data)) ? res.data : [];
                rows.forEach(function (item) {
                    const name = `${item.firstname || ''} ${item.lastname || ''}`.trim() || 'N/A';
                    const code = item.emp_code || ('K-' + String(item.employee_id).padStart(4, '0'));
                    $tbody.append(`
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">${escapeHtml(name)}</div>
                                <small class="text-muted">${escapeHtml(code)}</small>
                            </td>
                            <td>${escapeHtml(item.department_name || 'N/A')}</td>
                            <td>${formatINR(item.gross_salary)}</td>
                            <td>${formatINR(item.basic_salary)}</td>
                            <td>${formatINR(item.pf_employee)}</td>
                            <td>${formatINR(item.esic_employee)}</td>
                            <td>${formatINR(item.professional_tax)}</td>
                            <td class="fw-bold text-success">${formatINR(item.net_salary)}</td>
                            <td class="fw-bold">${formatINR(item.company_ctc)}</td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1 btn-load-structure" data-emp-id="${item.employee_id}" title="Load into Calculator">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-structure" data-id="${item.id}" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                });

                savedTable = $('#savedStructuresTable').DataTable({
                    pageLength: 10,
                    ordering: false,
                    responsive: true,
                    language: { emptyTable: 'No saved salary structures yet.' }
                });
            }
        });
    }

    function loadEmployeeStructure(empId) {
        if (!empId) return;
        $.ajax({
            url: `<?= base_url("api/salary-structure/employee") ?>/${empId}`,
            type: 'GET',
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (!res.status || !res.structure) return;
                const s = res.structure;
                ptManuallyEdited = !!res.is_saved;
                $('#ss_gross_salary').val(Number(s.gross_salary || 0).toFixed(2));
                $('#ss_formula_mode').val(s.formula_mode || 'korvia_statutory');
                $('#ss_esic_mode').val(s.esic_mode || 'basic_all');
                $('#ss_pf_enabled').prop('checked', Number(s.pf_enabled ?? 1) === 1);
                $('#ss_esic_enabled').prop('checked', Number(s.esic_enabled ?? 1) === 1);
                $('#ss_pt').val(Number(s.professional_tax || 0).toFixed(2));
                computeAndRender();
            }
        });
    }

    $('#ss_employee_id').on('change', function () {
        ptManuallyEdited = false;
        const empId = $(this).val();
        if (empId) {
            loadEmployeeStructure(empId);
        }
    });

    $('#ss_gross_salary').on('input change', function () {
        ptManuallyEdited = false;
        computeAndRender();
    });

    $('#cascade_salary_group').on('change', function () {
        const $opt = $(this).find('option:selected');
        if ($(this).val()) {
            $('#ss_pf_enabled').prop('checked', String($opt.data('pf')) === '1');
            if (String($opt.data('pt')) === '1') {
                ptManuallyEdited = true;
                $('#ss_pt').val(parseFloat($opt.data('pt-amount') || 200).toFixed(2));
            } else {
                ptManuallyEdited = true;
                $('#ss_pt').val('0.00');
            }
        } else {
            ptManuallyEdited = false;
        }
        computeAndRender();
    });

    $('#ss_formula_mode, #ss_esic_mode, #ss_pf_enabled, #ss_esic_enabled').on('change', function () {
        computeAndRender();
    });

    $('#ss_pt').on('input change', function () {
        ptManuallyEdited = true;
        computeAndRender();
    });

    $('#saveStructureBtn').on('click', function () {
        const empId = $('#ss_employee_id').val();
        const gross = parseFloat($('#ss_gross_salary').val()) || 0;
        if (!empId) {
            Swal.fire({ icon: 'warning', title: 'Select Employee', text: 'Please select an employee to save the salary structure.' });
            return;
        }
        if (gross <= 0) {
            Swal.fire({ icon: 'warning', title: 'Invalid Gross Salary', text: 'Gross salary must be greater than 0.' });
            return;
        }

        const $btn = $(this);
        $btn.prop('disabled', true);

        $.ajax({
            url: '<?= base_url("api/salary-structure/save") ?>',
            type: 'POST',
            data: {
                employee_id: empId,
                salary_group_id: $('#cascade_salary_group').val(),
                salary_type: $('#ss_salary_type').val(),
                daily_rate: $('#ss_daily_rate').val(),
                gross_salary: gross,
                formula_mode: $('#ss_formula_mode').val(),
                esic_mode: $('#ss_esic_mode').val(),
                pf_enabled: $('#ss_pf_enabled').is(':checked') ? 1 : 0,
                esic_enabled: $('#ss_esic_enabled').is(':checked') ? 1 : 0,
                professional_tax: $('#ss_pt').val(),
                sync_user_salary: $('#ss_sync_salary').is(':checked') ? 1 : 0
            },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                $btn.prop('disabled', false);
                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved',
                        text: res.message || 'Salary structure saved.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn hr-btnbg' }
                    });
                    loadSavedStructures();
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false);
                const resp = xhr.responseJSON || {};
                Swal.fire({ icon: 'error', title: 'Error', text: resp.message || 'Failed to save salary structure.' });
            }
        });
    });

    $('#exportStructureBtn').on('click', function () {
        const q = $.param({
            gross_salary: $('#ss_gross_salary').val(),
            formula_mode: $('#ss_formula_mode').val(),
            esic_mode: $('#ss_esic_mode').val(),
            pf_enabled: $('#ss_pf_enabled').is(':checked') ? 1 : 0,
            esic_enabled: $('#ss_esic_enabled').is(':checked') ? 1 : 0,
            professional_tax: $('#ss_pt').val()
        });
        window.location.href = `<?= base_url("api/salary-structure/export") ?>?${q}`;
    });

    $(document).on('click', '.btn-load-structure', function () {
        const empId = $(this).data('emp-id');
        $('#ss_employee_id').val(empId).trigger('change');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    $(document).on('click', '.btn-delete-structure', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete Salary Structure?',
            text: 'Are you sure you want to remove this saved salary structure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $.ajax({
                url: `<?= base_url("api/salary-structure/delete") ?>/${id}`,
                type: 'DELETE',
                headers: token ? { 'Authorization': 'Bearer ' + token } : {},
                success: function (res) {
                    if (res.status) {
                        loadSavedStructures();
                    }
                }
            });
        });
    });

    // Cascading Dropdowns: Salary Group -> Branch -> Department -> Employee
    function reloadSalaryGroupDropdown() {
        const $sg = $('#cascade_salary_group');
        $sg.html('<option value="">Loading...</option>').prop('disabled', true);
        $.getJSON('<?= base_url('salary-groups') ?>', function (res) {
            const list = (res && res.data) ? res.data : [];
            if (!list.length) {
                $sg.html('<option value="">No data found</option>').prop('disabled', false);
                return;
            }
            let html = '<option value="">-- Select --</option>';
            list.forEach(g => {
                html += `<option value="${g.id}" data-pf="${g.pf_applicable ? 1 : 0}" data-pt="${g.pt_applicable ? 1 : 0}" data-pt-amount="${g.pt_amount || 0}">${escapeHtml(g.name)}</option>`;
            });
            $sg.html(html).prop('disabled', false);
        }).fail(() => $sg.html('<option value="">No data found</option>').prop('disabled', false));
    }

    (function initCascadingDropdowns() {
        const $sg   = $('#cascade_salary_group');
        const $br   = $('#cascade_branch');
        const $dept = $('#cascade_department');
        const $emp  = $('#ss_employee_id');

        function setLoading($el, text = 'Loading...') {
            $el.html(`<option value="">${text}</option>`).prop('disabled', true);
        }

        function loadBranches() {
            setLoading($br);
            $.getJSON('<?= base_url('api/branches/list-all') ?>', function (res) {
                const list = (res && res.data) ? res.data : [];
                if (!list.length) {
                    $br.html('<option value="">No data found</option>').prop('disabled', false);
                    return;
                }
                let html = '<option value="">-- Select --</option>';
                list.forEach(b => {
                    html += `<option value="${b.id}">${escapeHtml(b.name || b.branch_name)}</option>`;
                });
                $br.html(html).prop('disabled', false);
            }).fail(() => $br.html('<option value="">No data found</option>').prop('disabled', false));
        }

        function loadDepartments(branchId) {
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
                    html += `<option value="${d.id}">${escapeHtml(d.department_name)}</option>`;
                });
                $dept.html(html).prop('disabled', false);
            }).fail(() => $dept.html('<option value="">No data found</option>').prop('disabled', false));
        }

        function loadFilteredEmployees() {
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
                let html = '<option value="">-- Select --</option>';
                list.forEach(e => {
                    const name = ((e.firstname || '') + ' ' + (e.lastname || '')).trim() || e.username;
                    html += `<option value="${e.id}">${e.employee_id ? escapeHtml(e.employee_id) + ' - ' : ''}${escapeHtml(name)}</option>`;
                });
                $emp.html(html).prop('disabled', false);
            }).fail(() => $emp.html('<option value="">No data found</option>').prop('disabled', false));
        }

        $sg.on('change', function () {
            $dept.html('<option value="">-- Select --</option>').prop('disabled', !$br.val());
            if ($br.val()) loadDepartments($br.val());
        });
        $br.on('change', function () {
            loadDepartments($(this).val());
        });
        $dept.on('change', loadFilteredEmployees);

        reloadSalaryGroupDropdown();
        loadBranches();
    })();

    // Dynamic Salary Group CRUD Modal
    function loadAllSalaryGroupsTable() {
        const $tbody = $('#salaryGroupTableBody');
        $tbody.html('<tr><td colspan="5" class="text-center text-muted">Loading...</td></tr>');
        $.getJSON('<?= base_url('salary-groups/all') ?>', function (res) {
            const list = (res && res.data) ? res.data : [];
            if (!list.length) {
                $tbody.html('<tr><td colspan="5" class="text-center text-muted">No data found</td></tr>');
                return;
            }
            let rows = '';
            list.forEach(g => {
                const isActive = (g.status ? g.status === 'active' : Number(g.is_active) === 1);
                rows += `<tr>
                    <td class="fw-semibold">${escapeHtml(g.group_name)}</td>
                    <td>${Number(g.pf_enabled) === 1 ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                    <td>${Number(g.pt_enabled) === 1 ? '<span class="badge bg-success">Yes (₹' + parseFloat(g.pt_amount || 200).toFixed(0) + ')</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                    <td>${isActive ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'}</td>
                    <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit-sg"
                            data-id="${g.id}" data-name="${escapeHtml(g.group_name)}"
                            data-pf="${g.pf_enabled}" data-pt="${g.pt_enabled}"
                            data-pt-amount="${g.pt_amount || 200}" data-status="${isActive ? 'active' : 'inactive'}">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-del-sg" data-id="${g.id}">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </td>
                </tr>`;
            });
            $tbody.html(rows);
        });
    }

    $('#salaryGroupModal').on('show.bs.modal', loadAllSalaryGroupsTable);

    $('#saveSalaryGroupBtn').on('click', function () {
        const id   = $('#sg_edit_id').val();
        const name = $('#sg_name').val().trim();
        if (!name) {
            Swal.fire('Validation', 'Group name is required.', 'warning');
            return;
        }
        const payload = {
            name: name,
            pf_applicable: $('#sg_pf_applicable').is(':checked'),
            pt_applicable: $('#sg_pt_applicable').is(':checked'),
            pt_amount: parseFloat($('#sg_pt_amount').val()) || 200,
            status: $('#sg_status').val()
        };
        $.ajax({
            url: id ? `<?= base_url('salary-groups') ?>/${id}` : '<?= base_url('salary-groups') ?>',
            type: id ? 'PUT' : 'POST',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function () {
                $('#sg_edit_id').val('');
                $('#sg_name').val('');
                loadAllSalaryGroupsTable();
                reloadSalaryGroupDropdown();
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.messages) ? Object.values(xhr.responseJSON.messages).join(' ') : 'Failed to save salary group.';
                Swal.fire('Error', msg, 'error');
            }
        });
    });

    $(document).on('click', '.btn-edit-sg', function () {
        $('#sg_edit_id').val($(this).data('id'));
        $('#sg_name').val($(this).data('name'));
        $('#sg_pf_applicable').prop('checked', Number($(this).data('pf')) === 1);
        $('#sg_pt_applicable').prop('checked', Number($(this).data('pt')) === 1);
        $('#sg_pt_amount').val($(this).data('pt-amount'));
        $('#sg_status').val($(this).data('status'));
    });

    $(document).on('click', '.btn-del-sg', function () {
        const id = $(this).data('id');
        $.ajax({
            url: `<?= base_url('salary-groups') ?>/${id}`,
            type: 'DELETE',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            success: function (res) {
                Swal.fire('Done', res.message || 'Updated.', 'success');
                loadAllSalaryGroupsTable();
                reloadSalaryGroupDropdown();
            }
        });
    });

    computeAndRender();
    loadSavedStructures();
});
</script>

<!-- Manage Salary Groups Modal -->
<div class="modal fade" id="salaryGroupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Salary Groups</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="sg_edit_id" value="">
                <div class="row g-2 mb-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Group Name <span class="text-danger">*</span></label>
                        <input type="text" id="sg_name" class="form-control" placeholder="e.g. With PF & PT">
                    </div>
                    <div class="col-md-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sg_pf_applicable" checked>
                            <label class="form-check-label" for="sg_pf_applicable">PF</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sg_pt_applicable" checked>
                            <label class="form-check-label" for="sg_pt_applicable">PT</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">PT (₹)</label>
                        <input type="number" id="sg_pt_amount" class="form-control" value="200">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select id="sg_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="saveSalaryGroupBtn" class="btn hr-btnbg w-100">Save</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>PF Applicable</th>
                                <th>PT Applicable</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="salaryGroupTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
