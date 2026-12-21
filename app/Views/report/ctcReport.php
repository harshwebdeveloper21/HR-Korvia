<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php $ctcPrimaryColor = function_exists('getPrimaryColor') ? getPrimaryColor() : '#0b3d2e'; ?>
<link rel="stylesheet" href="<?= base_url(env('ImagePath') . 'assets/vendors/select2/select2.min.css'); ?>">
<style>
    .ctc-filter-card .select2-container {
        width: 100% !important;
    }
    .ctc-filter-card .select2-container--default .select2-selection--single {
        height: 36px !important;
        min-height: 36px !important;
        border: 1px solid #ced4da !important;
        border-radius: 6px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 28px 0 10px !important;
    }
    .ctc-filter-card .select2-container--default.select2-container--open .select2-selection--single,
    .ctc-filter-card .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: <?= esc($ctcPrimaryColor) ?> !important;
    }
    .ctc-filter-card .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 13px !important;
        line-height: 34px !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }
    .ctc-filter-card .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 34px !important;
        right: 6px !important;
        top: 1px !important;
    }
    .ctc-select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12) !important;
        z-index: 1060 !important;
    }
    .ctc-select2-dropdown .select2-search--dropdown {
        padding: 8px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .ctc-select2-dropdown .select2-search--dropdown .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 4px !important;
        padding: 5px 10px !important;
        font-size: 13px !important;
        outline: none !important;
    }
    .ctc-select2-dropdown .select2-search--dropdown .select2-search__field:focus {
        border-color: <?= esc($ctcPrimaryColor) ?> !important;
    }
    .ctc-select2-dropdown .select2-results__option {
        padding: 6px 10px !important;
        font-size: 13px !important;
    }
    .ctc-select2-dropdown .select2-results__option--highlighted[aria-selected],
    .ctc-select2-dropdown .select2-results__option--highlighted {
        background-color: <?= esc($ctcPrimaryColor) ?> !important;
        color: #ffffff !important;
    }
    .ctc-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        height: 100%;
    }
    .ctc-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }
    .ctc-stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.15;
    }
    .ctc-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.1);
        color: var(--hr-primary-text, #0b3d2e);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .ctc-btn-secondary {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        height: 36px !important;
        padding: 0 13px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px;
        white-space: nowrap;
        text-decoration: none !important;
    }
    .ctc-btn-secondary:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    .ctc-emp-link {
        color: var(--hr-primary-text, #0b3d2e);
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .ctc-emp-link:hover {
        text-decoration: underline;
    }
    #ctcReportTable thead th {
        white-space: nowrap;
        font-size: 11.5px;
    }
    #ctcReportTable tbody td,
    #ctcReportTable tfoot td {
        white-space: nowrap;
        font-size: 12.5px;
    }
    #ctcReportTable tfoot td {
        background: #e2e8f0;
        color: #0f172a;
        font-weight: 700;
    }
    #ctcBreakupModal .modal-dialog {
        max-width: 680px !important;
        width: calc(100% - 24px) !important;
        margin: 1.25rem auto !important;
    }
    #ctcBreakupModal .modal-content,
    #ctcBreakupModal .modal-header,
    #ctcBreakupModal .modal-body,
    #ctcBreakupModal .modal-footer {
        background-color: #ffffff !important;
    }
    .ctc-breakup-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        height: 100%;
    }
</style>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Total Employees</div>
                <div class="ctc-stat-value" id="ctcStatEmployees">0</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-account-group-outline"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Total Monthly CTC</div>
                <div class="ctc-stat-value" id="ctcStatMonthly">&#8377;0.00</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-calendar-month-outline"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Total Annual CTC</div>
                <div class="ctc-stat-value" id="ctcStatAnnual">&#8377;0.00</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-cash-multiple"></i></div>
        </div>
    </div>
    <div class="col-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Average Annual CTC</div>
                <div class="ctc-stat-value" id="ctcStatAvg">&#8377;0.00</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-chart-line"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
                    <div>
                        <h4 class="card-title mb-0">CTC Report (Cost to Company)</h4>
                    </div>
                    <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                        <button type="button" class="btn hr-btnbg btn-sm" id="btnCtcExportExcel" style="height: 36px;">
                            <i class="mdi mdi-file-excel me-1"></i> Export Excel
                        </button>
                        <button type="button" class="btn ctc-btn-secondary" id="btnCtcExportPdf">
                            <i class="mdi mdi-file-pdf-box text-danger"></i> Export PDF
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="p-3 rounded-2 mb-3 ctc-filter-card" style="background: #ffffff; border: 1px solid #e2e8f0;">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-sm-6 col-lg-2">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Branch</label>
                            <select id="ctc_branch_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $br): ?>
                                    <option value="<?= (int) $br['id'] ?>" <?= (string) $activeBranch === (string) $br['id'] ? 'selected' : '' ?>>
                                        <?= esc($br['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Department</label>
                            <select id="ctc_department_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int) $d['id'] ?>"><?= esc($d['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Designation</label>
                            <select id="ctc_designation_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Designations</option>
                                <?php foreach ($designations as $des): ?>
                                    <option value="<?= (int) $des['id'] ?>"><?= esc($des['designation_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Employee</label>
                            <select id="ctc_employee_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Employees</option>
                                <?php foreach ($employees as $emp): ?>
                                    <?php
                                        $empName = trim(((string) ($emp['firstname'] ?? '')) . ' ' . ((string) ($emp['lastname'] ?? '')));
                                        if ($empName === '') $empName = (string) ($emp['username'] ?? '');
                                        $empLabel = (!empty($emp['employee_id']) ? $emp['employee_id'] . ' - ' : '') . $empName;
                                    ?>
                                    <option value="<?= (int) $emp['id'] ?>"><?= esc($empLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-lg-1">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Status</label>
                            <select id="ctc_status" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-6 col-lg-2 d-flex gap-2">
                            <button type="button" class="btn hr-btnbg btn-sm flex-fill" id="btnCtcApply" style="height: 36px;">Filter</button>
                            <button type="button" class="btn ctc-btn-secondary flex-fill" id="btnCtcReset">Reset</button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="ctcReportTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Department</th>
                                <th>Designation</th>
                                <th class="text-end">Basic</th>
                                <th class="text-end" title="Statutory Bonus (part of Gross)">Bonus</th>
                                <th class="text-end">HRA</th>
                                <th class="text-end">Gross</th>
                                <th class="text-end" title="Deducted from Gross (not added to CTC)">Emp. PF</th>
                                <th class="text-end" title="Deducted from Gross (not added to CTC)">Emp. ESI</th>
                                <th class="text-end">Employer PF</th>
                                <th class="text-end">Employer ESI</th>
                                <th class="text-end">Gratuity</th>
                                <th class="text-end">Other Benefits</th>
                                <th class="text-end">Monthly CTC</th>
                                <th class="text-end">Annual CTC</th>
                            </tr>
                        </thead>
                        <tbody id="ctcReportBody"></tbody>
                        <tfoot id="ctcReportFoot">
                            <tr>
                                <td colspan="3">TOTAL (0 Employees)</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                                <td class="text-end">&#8377;0.00</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Employee Full CTC Breakup Modal -->
<div class="modal fade" id="ctcBreakupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="ctcBreakupTitle">Employee CTC Breakup</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="ctcBreakupBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url(env('ImagePath') . 'assets/vendors/select2/select2.min.js'); ?>"></script>
<script>
$(function () {
    if ($.fn.select2) {
        const filterSelects = [
            { selector: '#ctc_branch_id', placeholder: 'All Branches' },
            { selector: '#ctc_department_id', placeholder: 'All Departments' },
            { selector: '#ctc_designation_id', placeholder: 'All Designations' },
            { selector: '#ctc_employee_id', placeholder: 'All Employees' },
            { selector: '#ctc_status', placeholder: 'All' }
        ];
        filterSelects.forEach(function (cfg) {
            const $el = $(cfg.selector);
            if (!$el.length) return;
            $el.select2({
                placeholder: cfg.placeholder,
                width: '100%',
                minimumResultsForSearch: 0,
                dropdownCssClass: 'ctc-select2-dropdown'
            }).on('select2:open', function () {
                setTimeout(function () {
                    const searchField = document.querySelector('.select2-container--open .select2-search__field');
                    if (searchField) {
                        searchField.placeholder = 'Search...';
                        searchField.focus();
                    }
                }, 0);
            });
        });
    }
    let ctcDataTable = null;
    let ctcRowsCache = [];
    const breakupModalEl = document.getElementById('ctcBreakupModal');
    const breakupModal = breakupModalEl && window.bootstrap ? new bootstrap.Modal(breakupModalEl) : null;

    function fmtINR(val) {
        return '₹' + Number(val || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escHtml(v) {
        return $('<div>').text(v == null ? '' : String(v)).html();
    }

    function getFilterParams() {
        return {
            branch_id: $('#ctc_branch_id').val() || '',
            department_id: $('#ctc_department_id').val() || '',
            designation_id: $('#ctc_designation_id').val() || '',
            employee_id: $('#ctc_employee_id').val() || '',
            status: $('#ctc_status').val() || ''
        };
    }

    function updateSummaryAndTotals(summary, totals) {
        $('#ctcStatEmployees').text(Number(summary.total_employees || 0).toLocaleString('en-IN'));
        $('#ctcStatMonthly').text(fmtINR(summary.total_monthly_ctc));
        $('#ctcStatAnnual').text(fmtINR(summary.total_annual_ctc));
        $('#ctcStatAvg').text(fmtINR(summary.avg_annual_ctc));

        $('#ctcReportFoot').html(`
            <tr>
                <td colspan="3">TOTAL (${Number(summary.total_employees || 0).toLocaleString('en-IN')} Employees)</td>
                <td class="text-end">${fmtINR(totals.basic_salary)}</td>
                <td class="text-end">${fmtINR(totals.statutory_bonus)}</td>
                <td class="text-end">${fmtINR(totals.hra)}</td>
                <td class="text-end">${fmtINR(totals.gross_salary)}</td>
                <td class="text-end">${fmtINR(totals.pf_employee)}</td>
                <td class="text-end">${fmtINR(totals.esic_employee)}</td>
                <td class="text-end">${fmtINR(totals.pf_employer)}</td>
                <td class="text-end">${fmtINR(totals.esic_employer)}</td>
                <td class="text-end">${fmtINR(totals.gratuity)}</td>
                <td class="text-end">${fmtINR(totals.other_benefits)}</td>
                <td class="text-end">${fmtINR(totals.monthly_ctc)}</td>
                <td class="text-end">${fmtINR(totals.annual_ctc)}</td>
            </tr>
        `);
    }

    function loadCtcReport() {
        const params = getFilterParams();
        $.getJSON('<?= base_url('ctc-report/data') ?>', params, function (res) {
            if (!res || res.status !== 'success') return;
            ctcRowsCache = res.rows || [];

            if (ctcDataTable) {
                ctcDataTable.destroy();
                ctcDataTable = null;
            }

            const $tbody = $('#ctcReportBody').empty();
            ctcRowsCache.forEach(function (r, idx) {
                $tbody.append(`
                    <tr>
                        <td>
                            <a href="javascript:void(0)" class="ctc-emp-link js-open-breakup" data-idx="${idx}">${escHtml(r.name)}</a>
                            <div class="text-muted" style="font-size: 11px;">${escHtml(r.employee_code)} &bull; ${escHtml(r.branch_name)}</div>
                        </td>
                        <td>${escHtml(r.department_name)}</td>
                        <td>${escHtml(r.designation_name)}</td>
                        <td class="text-end" data-order="${r.basic_salary}">${fmtINR(r.basic_salary)}</td>
                        <td class="text-end" data-order="${r.statutory_bonus}">${fmtINR(r.statutory_bonus)}</td>
                        <td class="text-end" data-order="${r.hra}">${fmtINR(r.hra)}</td>
                        <td class="text-end fw-semibold" data-order="${r.gross_salary}">${fmtINR(r.gross_salary)}</td>
                        <td class="text-end text-muted" data-order="${r.pf_employee}">${fmtINR(r.pf_employee)}</td>
                        <td class="text-end text-muted" data-order="${r.esic_employee}">${fmtINR(r.esic_employee)}</td>
                        <td class="text-end" data-order="${r.pf_employer}">${fmtINR(r.pf_employer)}</td>
                        <td class="text-end" data-order="${r.esic_employer}">${fmtINR(r.esic_employer)}</td>
                        <td class="text-end" data-order="${r.gratuity}">${fmtINR(r.gratuity)}</td>
                        <td class="text-end" data-order="${r.other_benefits}">${fmtINR(r.other_benefits)}</td>
                        <td class="text-end fw-bold text-dark" data-order="${r.monthly_ctc}">${fmtINR(r.monthly_ctc)}</td>
                        <td class="text-end fw-bold text-success" data-order="${r.annual_ctc}">${fmtINR(r.annual_ctc)}</td>
                    </tr>
                `);
            });

            updateSummaryAndTotals(res.summary || {}, res.totals || {});

            if ($.fn.DataTable) {
                ctcDataTable = $('#ctcReportTable').DataTable({
                    pageLength: 10,
                    order: [[0, 'asc']],
                    language: { search: '', searchPlaceholder: 'Search employee, code, branch...' }
                });
            }
        });
    }

    $(document).on('click', '.js-open-breakup', function () {
        const r = ctcRowsCache[Number($(this).data('idx'))];
        if (!r) return;

        $('#ctcBreakupTitle').text(r.name + ' (' + r.employee_code + ')');
        $('#ctcBreakupBody').html(`
            <div class="row g-2 mb-3">
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Branch</div><div class="fw-semibold">${escHtml(r.branch_name)}</div></div></div>
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Department</div><div class="fw-semibold">${escHtml(r.department_name)}</div></div></div>
                <div class="col-12 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Designation</div><div class="fw-semibold">${escHtml(r.designation_name)}</div></div></div>
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Joining Date</div><div class="fw-semibold">${escHtml(r.joining_date)}</div></div></div>
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Status</div><div class="fw-semibold">${escHtml(r.status_label)}</div></div></div>
                <div class="col-12 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Data Source</div><div class="fw-semibold">${escHtml(r.source)}${r.source_period && r.source_period !== '-' ? ' (' + escHtml(r.source_period) + ')' : ''}</div></div></div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>CTC Component</th><th class="text-end">Monthly</th><th class="text-end">Annual</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Basic Salary</td><td class="text-end">${fmtINR(r.basic_salary)}</td><td class="text-end">${fmtINR(r.basic_salary * 12)}</td></tr>
                        <tr><td>HRA</td><td class="text-end">${fmtINR(r.hra)}</td><td class="text-end">${fmtINR(r.hra * 12)}</td></tr>
                        <tr><td>Statutory Bonus (part of Gross)</td><td class="text-end">${fmtINR(r.statutory_bonus)}</td><td class="text-end">${fmtINR(r.statutory_bonus * 12)}</td></tr>
                        <tr><td>Other Allowances</td><td class="text-end">${fmtINR(r.other_allowance)}</td><td class="text-end">${fmtINR(r.other_allowance * 12)}</td></tr>
                        <tr class="fw-bold" style="background:#f8fafc;"><td>Gross Salary</td><td class="text-end">${fmtINR(r.gross_salary)}</td><td class="text-end">${fmtINR(r.gross_salary * 12)}</td></tr>
                        <tr><td>Employer PF</td><td class="text-end">${fmtINR(r.pf_employer)}</td><td class="text-end">${fmtINR(r.pf_employer * 12)}</td></tr>
                        <tr><td>Employer ESI</td><td class="text-end">${fmtINR(r.esic_employer)}</td><td class="text-end">${fmtINR(r.esic_employer * 12)}</td></tr>
                        <tr><td>Gratuity <small class="text-muted">(Not configured in DB)</small></td><td class="text-end">${fmtINR(r.gratuity)}</td><td class="text-end">${fmtINR(r.gratuity * 12)}</td></tr>
                        <tr><td>Other Benefits / Insurance <small class="text-muted">(Not configured in DB)</small></td><td class="text-end">${fmtINR(r.other_benefits)}</td><td class="text-end">${fmtINR(r.other_benefits * 12)}</td></tr>
                        <tr><td>Yearly Benefits <small class="text-muted">(Counted once, not in DB)</small></td><td class="text-end">—</td><td class="text-end">${fmtINR(r.yearly_benefits)}</td></tr>
                        <tr class="fw-bold" style="background:#ecfdf5;"><td>Total Cost to Company (CTC)</td><td class="text-end">${fmtINR(r.monthly_ctc)}</td><td class="text-end text-success">${fmtINR(r.annual_ctc)}</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="text-muted mt-2" style="font-size:11.5px;">Note: Employee deductions (Employee PF, Employee ESI, PT, Tax) are excluded from CTC.</div>
        `);
        if (breakupModal) breakupModal.show();
    });

    function buildExportUrl(baseUrl) {
        const params = new URLSearchParams(getFilterParams());
        if (ctcDataTable) {
            const q = ctcDataTable.search();
            if (q) params.set('search', q);
        }
        return baseUrl + '?' + params.toString();
    }

    $('#btnCtcApply').on('click', loadCtcReport);
    $('#ctc_branch_id, #ctc_department_id, #ctc_designation_id, #ctc_employee_id, #ctc_status').on('change', loadCtcReport);

    $('#btnCtcReset').on('click', function () {
        $('#ctc_branch_id').val('').trigger('change.select2');
        $('#ctc_department_id').val('').trigger('change.select2');
        $('#ctc_designation_id').val('').trigger('change.select2');
        $('#ctc_employee_id').val('').trigger('change.select2');
        $('#ctc_status').val('').trigger('change.select2');
        loadCtcReport();
    });

    $('#btnCtcExportExcel').on('click', function () {
        window.location.href = buildExportUrl('<?= base_url('ctc-report/export-excel') ?>');
    });

    $('#btnCtcExportPdf').on('click', function () {
        window.location.href = buildExportUrl('<?= base_url('ctc-report/export-pdf') ?>');
    });

    loadCtcReport();
});
</script>
<?= $this->endSection() ?>
