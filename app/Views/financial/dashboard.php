<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">

<style>
    .fd-page {
        font-family: "Manrope", "Poppins", sans-serif;
        color: #1e293b;
        overflow-x: clip;
    }
    .fd-card {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
    }
    .fd-filter-card .select2-container {
        width: 100% !important;
    }
    .fd-filter-card .select2-container--default .select2-selection--single {
        height: 40px !important;
        border-radius: 8px !important;
        border-color: #d8e0e8 !important;
        display: flex;
        align-items: center;
    }
    .fd-filter-card .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 12px !important;
        padding-right: 38px !important;
    }
    .fd-filter-card .select2-container--default .select2-selection--single .select2-selection__arrow {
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
    .fd-filter-card .select2-container--default .select2-selection--single .select2-selection__arrow b {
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
        border-color: #0b3d2e;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted {
        background-color: #0b3d2e !important;
        color: #ffffff !important;
    }
    .fd-header-card {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 14px;
        padding: 14px 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
        margin-bottom: 14px;
    }
    .fd-tabs-bar {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 999px;
    }
    .fd-tab-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 12.5px;
        font-weight: 600;
        padding: 7px 16px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .fd-tab-btn:hover { color: #1e293b; }
    .fd-tab-btn.active {
        background: #ffffff;
        color: var(--hr-primary-text, #0b5d46) !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    @media (max-width: 767.98px) {
        .fd-header-card {
            padding: 10px 12px;
            border-radius: 12px;
            gap: 10px !important;
        }
        .fd-tabs-bar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            width: 100%;
            border-radius: 12px;
            gap: 4px;
            padding: 4px;
        }
        .fd-tab-btn {
            padding: 8px 6px;
            font-size: 11.5px;
            border-radius: 9px;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }
    @media (max-width: 991.98px) {
        .fd-page {
            padding: 0 0 74px 0 !important;
        }
        .fd-header-card {
            margin-bottom: 10px !important;
        }
        .fd-filter-card {
            padding: 10px 12px !important;
            margin-bottom: 10px !important;
        }
        .fd-page > .row,
        .fd-page .row.g-3 {
            --bs-gutter-x: 0.65rem;
            --bs-gutter-y: 0.65rem;
        }
        .fd-page > .row.mb-3 {
            margin-bottom: 0.65rem !important;
        }
        .fd-page .fd-card.p-3 {
            padding: 12px !important;
        }
        .fd-kpi-card {
            padding: 10px 12px 0;
        }
        .fd-kpi-bar {
            margin: 6px -12px 0;
        }
    }
    .fd-pill-live {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
    }
    .fd-pill-live .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16a34a;
        display: inline-block;
    }
    .fd-filter-card {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 12px;
        padding: 10px 14px;
        box-shadow: 0 1px 6px rgba(15, 23, 42, 0.03);
        margin-bottom: 14px;
    }
    .fd-select {
        border-radius: 9px;
        border: 1px solid #dbe2ea;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        height: 38px;
    }
    .fd-select:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
    }
    .fd-kicker {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.45px;
        color: #64748b;
        text-transform: uppercase;
    }
    .fd-badge {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
        white-space: nowrap;
    }
    .fd-badge-mint { background: #dcfce7; color: #047857; }
    .fd-badge-amber { background: #fef3c7; color: #b45309; }
    .fd-badge-sky { background: #dbeafe; color: #1d4ed8; }
    .fd-badge-teal { background: #ccfbf1; color: #0f766e; }
    .fd-badge-slate { background: #f1f5f9; color: #475569; }
    .fd-kpi-card {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 12px;
        padding: 12px 14px 0;
        overflow: hidden;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 1px 6px rgba(15, 23, 42, 0.025);
    }
    a.fd-kpi-card {
        text-decoration: none !important;
        color: inherit !important;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }
    a.fd-kpi-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
        color: inherit !important;
    }
    a.fd-kpi-card:focus-visible {
        outline: 2px solid #0d9488;
        outline-offset: 2px;
    }
    .fd-row-link {
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: inherit;
        text-decoration: none;
        padding: 2px 5px;
        margin: 0 -5px;
        border-radius: 6px;
        transition: background-color 0.15s ease;
    }
    .fd-row-link:hover {
        background-color: #f1f5f9;
        color: #0f172a;
        text-decoration: none;
    }
    .fd-clickable {
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }
    .fd-clickable:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 14px rgba(15, 23, 42, 0.08);
    }
    .fd-kpi-amt {
        font-size: 19px;
        font-weight: 800;
        color: #0f172a;
        margin: 6px 0 8px;
        line-height: 1.15;
    }
    .fd-kpi-bar {
        height: 4px;
        margin: 8px -14px 0;
        background: #e2e8f0;
    }
    .fd-kpi-bar > div { height: 100%; }

    .fd-seg-wrap {
        background: #f1f5f9;
        border-radius: 9px;
        padding: 3px;
        display: flex;
        gap: 4px;
        margin-bottom: 12px;
    }
    .fd-seg-btn {
        border: none;
        background: transparent;
        border-radius: 7px;
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        padding: 5px 14px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .fd-seg-btn.active {
        background: #ffffff;
        color: #0f172a;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.08);
    }
    .fd-gold-card {
        background: linear-gradient(135deg, #d8b53a 0%, #9b7d1a 100%);
        color: #111827;
        border-radius: 12px;
        padding: 14px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 175px;
    }
    .fd-gold-banner {
        background: linear-gradient(135deg, #d8b53a 0%, #9b7d1a 100%);
        color: #111827;
        border-radius: 11px;
        padding: 12px 14px;
    }
    .fd-unit-tile {
        background: #f8fafc;
        border: 1px solid #e9eff5;
        border-radius: 10px;
        padding: 9px 11px;
        height: 100%;
    }
    .fd-donut-wrap {
        position: relative;
        width: 170px;
        height: 170px;
        margin: 0 auto;
    }
    .fd-donut-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        pointer-events: none;
        text-align: center;
    }
    .fd-ring-sm-wrap {
        position: relative;
        width: 82px;
        height: 82px;
        flex-shrink: 0;
    }
    .fd-ring-sm-svg {
        width: 82px;
        height: 82px;
        transform: rotate(-90deg);
    }
    .fd-ring-sm-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }
    .fd-empty-box {
        min-height: 140px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #94a3b8;
        font-size: 12px;
        gap: 6px;
    }
    .fd-empty-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #eef2f6;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }
    .fd-stack-bar {
        display: flex;
        height: 10px;
        border-radius: 999px;
        overflow: hidden;
        background: #e2e8f0;
    }
</style>

<div class="container-fluid py-2 fd-page">

    <!-- Top Header + Tabs -->
    <div class="fd-header-card d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h4 class="mb-0 fw-bold" style="font-size:18px;">Financial Dashboard</h4>
                <span class="fd-pill-live"><span class="dot"></span> Live System</span>
            </div>
            <div class="text-muted mt-1" style="font-size:12px;">
                <i class="mdi mdi-calendar-blank-outline me-1"></i>
                <span id="fdHeaderPeriod"><?= esc(date('F Y')) ?></span> &bull; Branch &amp; Dept Financial Audit
            </div>
        </div>

        <div class="fd-tabs-bar" role="tablist">
            <button type="button" class="fd-tab-btn" onclick="window.location.href='/dashboard'">Main Overview</button>
            <button type="button" class="fd-tab-btn active">Financial Dashboard</button>
            <button type="button" class="fd-tab-btn" onclick="window.location.href='/attendance-dashboard'">Attendance Dashboard</button>
            <button type="button" class="fd-tab-btn" onclick="window.location.href='/employee-dashboard'">Employee Dashboard</button>
            <?php
                if (!function_exists('b2b_has_any_access') && is_file(APPPATH . 'Helpers/b2b_permission_helper.php')) {
                    helper('b2b_permission');
                }
                if (strtolower((string) ($role ?? session()->get('role') ?? '')) === 'admin' || (function_exists('b2b_has_any_access') && b2b_has_any_access())):
            ?>
                <button type="button" class="fd-tab-btn" onclick="window.location.href='<?= base_url('/b2b/dashboard') ?>'">B2B Employee Dashboard</button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="fd-filter-card">
        <div class="row g-2 align-items-center">
            <div class="col-lg-3 col-md-4">
                <select id="fdBranchFilter" class="form-select fd-select" <?= $branchLocked ? 'disabled' : '' ?>>
                    <?php if (!$branchLocked): ?>
                        <option value="0">All Branches</option>
                    <?php endif; ?>
                    <?php foreach ($branches as $br): ?>
                        <option value="<?= (int) $br['id'] ?>" <?= ((int) $br['id'] === (int) $selectedBranch) ? 'selected' : '' ?>>
                            <?= esc($br['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-4">
                <select id="fdDeptFilter" class="form-select fd-select">
                    <option value="0">All Departments</option>
                    <?php foreach ($departments as $dp): ?>
                        <option value="<?= (int) $dp['id'] ?>" data-branch="<?= (int) ($dp['branch_id'] ?? 0) ?>">
                            <?= esc($dp['department_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3 col-md-4">
                <select id="fdYearFilter" class="form-select fd-select">
                    <?php foreach ($yearOptions as $yo): ?>
                        <option value="<?= esc($yo['value']) ?>" <?= ($yo['value'] === $defaultYear) ? 'selected' : '' ?>>
                            <?= esc($yo['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-lg-3 text-lg-end" style="font-size:12px;">
                <span class="text-muted">Branches Reporting:</span>
                <strong class="text-success ms-1" id="fdActiveBranchCount">0 Active Branches</strong>
            </div>
        </div>
    </div>

    <!-- Row 1: 6 KPI Cards + Outflow Distribution Overview -->
    <div class="row g-3 mb-3">
        <!-- Left 6 KPIs -->
        <div class="col-xl-7">
            <div class="row g-3 h-100">
                <div class="col-md-6">
                    <a href="<?= base_url('payrollview') ?>" class="fd-kpi-card" id="kpiSalCard" title="Open Manage Payroll">
                        <div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fd-kicker">SALARY EXPENSES</span>
                                <span class="fd-badge fd-badge-mint" id="kpiSalPct">0.0% of Outflow</span>
                            </div>
                            <div class="fd-kpi-amt" id="kpiSalAmt">&#8377; 0.00</div>
                            <div class="d-flex justify-content-between text-muted" style="font-size:11px;">
                                <span>Net Payroll Run</span>
                                <strong class="text-dark" id="kpiSalSub">0% Disbursed</strong>
                            </div>
                        </div>
                        <div class="fd-kpi-bar"><div id="kpiSalBar" style="width:100%;background:#06b6d4;"></div></div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="<?= base_url('expenses') ?>?year=<?= urlencode((string) $defaultYear) ?>" class="fd-kpi-card" id="kpiExpCard" title="Open Manage Expenses">
                        <div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fd-kicker">EMPLOYEE EXPENSES</span>
                                <span class="fd-badge fd-badge-amber" id="kpiExpPct">0.0% of Outflow</span>
                            </div>
                            <div class="fd-kpi-amt" style="color:#d97706;" id="kpiExpAmt">&#8377; 0.00</div>
                            <div class="d-flex justify-content-between text-muted" style="font-size:11px;">
                                <span>Claims &amp; Reimbursements</span>
                                <strong class="text-dark" id="kpiExpSub">No Claims</strong>
                            </div>
                        </div>
                        <div class="fd-kpi-bar"><div id="kpiExpBar" style="width:100%;background:#f59e0b;"></div></div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="<?= base_url('payrollview') ?>" class="fd-kpi-card" id="kpiAdvCard" title="Open Manage Payroll Ledger">
                        <div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fd-kicker">ADVANCE SALARY</span>
                                <span class="fd-badge fd-badge-sky" id="kpiAdvBadge">No Balance</span>
                            </div>
                            <div class="fd-kpi-amt" id="kpiAdvAmt">&#8377; 0.00</div>
                            <div class="d-flex justify-content-between text-muted" style="font-size:11px;">
                                <span>Deduction Status</span>
                                <strong class="text-dark" id="kpiAdvSub">Zero Payroll Offset</strong>
                            </div>
                        </div>
                        <div class="fd-kpi-bar"><div style="width:100%;background:#f97316;"></div></div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="<?= base_url('payrollview') ?>" class="fd-kpi-card" id="kpiLoanCard" title="Open Manage Payroll Ledger">
                        <div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fd-kicker">LOAN EXPENSES</span>
                                <span class="fd-badge fd-badge-mint" id="kpiLoanPct">0.0% Outflow</span>
                            </div>
                            <div class="fd-kpi-amt" id="kpiLoanAmt">&#8377; 0.00</div>
                            <div class="d-flex justify-content-between text-muted" style="font-size:11px;">
                                <span>Loan Disbursed</span>
                                <strong class="text-dark" id="kpiLoanSub">No Disbursements</strong>
                            </div>
                        </div>
                        <div class="fd-kpi-bar"><div style="width:100%;background:#10b981;"></div></div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="<?= base_url('payrollview') ?>" class="fd-kpi-card" id="kpiAdvRetCard" title="Open Manage Payroll Ledger">
                        <div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fd-kicker">ADVANCE SALARY RETURN</span>
                                <span class="fd-badge fd-badge-teal">Recovery</span>
                            </div>
                            <div class="fd-kpi-amt text-success" id="kpiAdvRetAmt">&#8377; 0.00</div>
                            <div class="d-flex justify-content-between text-muted" style="font-size:11px;">
                                <span>Audit Status</span>
                                <strong class="text-dark" id="kpiAdvRetSub">0% Collected</strong>
                            </div>
                        </div>
                        <div class="fd-kpi-bar"><div style="width:100%;background:#14b8a6;"></div></div>
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="<?= base_url('payrollview') ?>" class="fd-kpi-card" id="kpiLoanRetCard" title="Open Manage Payroll Ledger">
                        <div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fd-kicker">LOAN RETURN</span>
                                <span class="fd-badge fd-badge-teal">Recovery</span>
                            </div>
                            <div class="fd-kpi-amt text-success" id="kpiLoanRetAmt">&#8377; 0.00</div>
                            <div class="d-flex justify-content-between text-muted" style="font-size:11px;">
                                <span>Monthly EMI Inflow</span>
                                <strong class="text-dark" id="kpiLoanRetSub">0% Collected</strong>
                            </div>
                        </div>
                        <div class="fd-kpi-bar"><div style="width:100%;background:#14b8a6;"></div></div>
                    </a>
                </div>
            </div>
        </div>

        <!-- Right Big Outflow Donut Card -->
        <div class="col-xl-5">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fd-kicker"><span class="text-primary me-1">&#9679;</span>OUTFLOW DISTRIBUTION OVERVIEW</span>
                        <span class="fd-badge fd-badge-mint" id="distOutflowPill">&#8377; 0.00 Outflow</span>
                    </div>
                    <h5 class="fw-bold mb-3" style="font-size:15.5px;" id="distTitle">Total Expenses ( FY 2026 )</h5>

                    <div class="row g-3 align-items-center my-1">
                        <div class="col-sm-5">
                            <div class="fd-donut-wrap">
                                <canvas id="fdOutflowDonut"></canvas>
                                <div class="fd-donut-center">
                                    <div class="fd-kicker" style="font-size:9px;">OUTFLOW</div>
                                    <div class="fw-bold" id="distCenterTotal" style="font-size:15px;">&#8377; 0</div>
                                    <div class="text-primary fw-semibold" style="font-size:10px;">Disbursed</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-7">
                            <div class="text-muted" style="font-size:11.5px;">Total Net Outflow</div>
                            <div class="fw-bold mb-2" style="font-size:21px;" id="distNetOutflow">&#8377; 0.00</div>
                            <div class="d-flex flex-column gap-1" style="font-size:11.5px;">
                                <a href="<?= base_url('payrollview') ?>" class="fd-row-link"><span><span class="me-1" style="color:#06b6d4;">&#9679;</span>Salary Expenses</span><strong id="distLegSal">&#8377; 0.00 (0%)</strong></a>
                                <a href="<?= base_url('expenses') ?>?year=<?= urlencode((string) $defaultYear) ?>" class="fd-row-link" id="distExpLink"><span><span class="me-1" style="color:#f59e0b;">&#9679;</span>Employee Expenses</span><strong id="distLegExp">&#8377; 0.00 (0%)</strong></a>
                                <a href="<?= base_url('payrollview') ?>" class="fd-row-link"><span><span class="me-1" style="color:#3b82f6;">&#9679;</span>Advance Salary</span><strong id="distLegAdv">&#8377; 0.00 (0%)</strong></a>
                                <a href="<?= base_url('payrollview') ?>" class="fd-row-link"><span><span class="me-1" style="color:#8b5cf6;">&#9679;</span>Loan Expenses</span><strong id="distLegLoan">&#8377; 0.00 (0%)</strong></a>
                                <a href="<?= base_url('payrollview') ?>" class="fd-row-link"><span><span class="me-1" style="color:#10b981;">&#9679;</span>Advance Salary Return</span><strong class="text-success" id="distLegAdvRet">&#8377; 0.00</strong></a>
                                <a href="<?= base_url('payrollview') ?>" class="fd-row-link"><span><span class="me-1" style="color:#14b8a6;">&#9679;</span>Loan Return</span><strong class="text-success" id="distLegLoanRet">- &#8377; 0.00</strong></a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 mt-3 border-top" style="font-size:11.5px;">
                    <span class="text-muted">Gross Disbursement: <strong class="text-dark" id="distGrossFoot">&#8377; 0.00</strong></span>
                    <span class="text-muted">Net Adjusted Outflow: <strong class="text-dark" id="distNetFoot">&#8377; 0.00</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 2: Salary Expenses (Branch/Dept) + Yearly Salary Trend -->
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold mb-0" id="salPanelTitle">Salary Expenses ( FY 2026 )</h6>
                                <span class="fd-badge fd-badge-amber">BY BRANCH / DEPT</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">Payroll distribution proportional by organization unit</div>
                        </div>
                        <div class="text-end">
                            <div class="fd-kicker" style="font-size:9px;">TOTAL PAYROLL OUTFLOW</div>
                            <div class="fw-bold" style="font-size:15px;" id="salPanelTotal">&#8377; 0.00</div>
                        </div>
                    </div>

                    <div class="fd-seg-wrap mt-2">
                        <button type="button" class="fd-seg-btn active" data-sal-mode="branch">Branch</button>
                        <button type="button" class="fd-seg-btn" data-sal-mode="dept">Department</button>
                    </div>

                    <div id="salUnitBody"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-3 border-top" style="font-size:11px;">
                    <span class="text-muted" id="salPanelFootLeft">Reporting payroll across 0 active unit(s)</span>
                    <div class="d-flex align-items-center gap-2">
                        <strong id="salPanelFootRight">Selected: Branch</strong>
                        <a href="<?= base_url('payrollview') ?>" class="text-success fw-bold text-decoration-none">View Ledger &rsaquo;</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold mb-0" id="yrPanelTitle">Yearly Salary ( 2026 )</h6>
                                <span class="fd-badge fd-badge-mint">ACTUALS + FORECAST</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">12-month payroll trajectory &amp; projected run-rate</div>
                        </div>
                        <div class="text-end">
                            <div class="fd-kicker" style="font-size:9px;">TOTAL ANNUAL PAYROLL</div>
                            <div class="fw-bold" style="font-size:15px;" id="yrPanelTotal">&#8377; 0.00</div>
                        </div>
                    </div>

                    <div style="height:220px;" class="mt-2"><canvas id="fdYearlySalaryChart"></canvas></div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                    <div class="d-flex align-items-center gap-3">
                        <span><span class="me-1" style="color:#06b6d4;">&#9679;</span>Monthly Actuals</span>
                        <span class="text-muted">-- Forecast Trend</span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <strong id="yrPanelAvg">Monthly Avg: &#8377; 0.00</strong>
                        <a href="<?= base_url('salaryReport') ?>" class="text-success fw-bold text-decoration-none">View Report &rsaquo;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Employee Expenses by Category + Employee Expenses by Branch/Dept -->
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold mb-0" id="catPanelTitle">Employee Expenses by Category ( FY 2026 )</h6>
                                <span class="fd-badge fd-badge-amber">PROPORTIONAL SPLIT</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">Claimed reimbursement volume across expense categories</div>
                        </div>
                        <div class="text-end">
                            <div class="fd-kicker" style="font-size:9px;">TOTAL CLAIMS</div>
                            <div class="fw-bold" style="font-size:15px;color:#d97706;" id="catPanelTotal">&#8377; 0.00</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:11px;">
                        <span class="text-muted">Consolidated Category Allocation</span>
                        <strong id="catAllocCount">100% — 0 Categories</strong>
                    </div>
                    <div class="fd-stack-bar mb-3" id="catStackBar"></div>

                    <div id="catCardsBody"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-3 border-top" style="font-size:11px;">
                    <span class="text-muted text-truncate" style="max-width:58%;" id="catFootLeft">Categories: None</span>
                    <div class="d-flex align-items-center gap-2">
                        <strong id="catFootRight">0 Total Claims</strong>
                        <a href="<?= base_url('expenses') ?>?year=<?= urlencode((string) $defaultYear) ?>" class="text-success fw-bold text-decoration-none" id="catExpViewLink">View Expenses &rsaquo;</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold mb-0" id="expPanelTitle">Employee Expenses ( FY 2026 )</h6>
                                <span class="fd-badge fd-badge-sky">CLAIMS</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">Employee expenses broken down by branch or department</div>
                        </div>
                        <div class="text-end">
                            <div class="fd-kicker" style="font-size:9px;">TOTAL APPROVED CLAIMS</div>
                            <div class="fw-bold" style="font-size:15px;color:#d97706;" id="expPanelTotal">&#8377; 0.00</div>
                        </div>
                    </div>

                    <div class="fd-seg-wrap mt-2">
                        <button type="button" class="fd-seg-btn active" data-exp-mode="branch">Branch</button>
                        <button type="button" class="fd-seg-btn" data-exp-mode="dept">Department</button>
                    </div>

                    <div id="expUnitBody"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-3 border-top" style="font-size:11px;">
                    <span class="text-muted text-truncate" style="max-width:58%;" id="expPanelFootLeft">Summary: None</span>
                    <div class="d-flex align-items-center gap-2">
                        <strong id="expPanelFootRight">0 Reporting Units</strong>
                        <a href="<?= base_url('expenses') ?>?year=<?= urlencode((string) $defaultYear) ?>" class="text-success fw-bold text-decoration-none" id="expUnitViewLink">View Expenses &rsaquo;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 4: Advance Salary + Advance Salary Return -->
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold mb-0" id="advPanelTitle">Advance Salary ( FY 2026 )</h6>
                                <span class="fd-badge fd-badge-mint">ACTIVE</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">Staff salary advances by branch or department for payroll recovery</div>
                        </div>
                        <div class="text-end">
                            <div class="fd-kicker" style="font-size:9px;">TOTAL ADVANCE</div>
                            <div class="fw-bold" style="font-size:15px;" id="advPanelTotal">&#8377; 0.00</div>
                        </div>
                    </div>

                    <div class="fd-seg-wrap mt-2">
                        <button type="button" class="fd-seg-btn active" data-adv-mode="branch">Branch</button>
                        <button type="button" class="fd-seg-btn" data-adv-mode="dept">Department</button>
                    </div>

                    <div id="advUnitBody">
                        <div class="fd-empty-box">
                            <div class="fd-empty-icon"><i class="mdi mdi-clock-outline"></i></div>
                            <span>No records in this period</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                    <span class="text-muted">0 Branches Receiving Advances</span>
                    <a href="<?= base_url('payrollview') ?>" class="text-success fw-bold text-decoration-none">View Ledger &rsaquo;</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold mb-0" id="advRetPanelTitle">Advance Salary Return ( FY 2026 )</h6>
                                <span class="fd-badge fd-badge-teal">RECOVERED</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">Advance salary recoveries by branch or department</div>
                        </div>
                        <div class="text-end">
                            <div class="fd-kicker" style="font-size:9px;">TOTAL RETURN</div>
                            <div class="fw-bold text-success" style="font-size:15px;" id="advRetPanelTotal">&#8377; 0.00</div>
                        </div>
                    </div>

                    <div class="fd-seg-wrap mt-2">
                        <button type="button" class="fd-seg-btn active" data-advret-mode="branch">Branch</button>
                        <button type="button" class="fd-seg-btn" data-advret-mode="dept">Department</button>
                    </div>

                    <div id="advRetUnitBody">
                        <div class="fd-empty-box">
                            <div class="fd-empty-icon"><i class="mdi mdi-clock-outline"></i></div>
                            <span>No records in this period</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                    <span class="text-muted">0 Branches Settled Returns</span>
                    <a href="<?= base_url('payrollview') ?>" class="text-success fw-bold text-decoration-none">View Ledger &rsaquo;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 5: Loan Expenses + Loan Portfolio & Return Tracking -->
    <div class="row g-3 mb-2">
        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <h6 class="fw-bold mb-0" id="loanPanelTitle">Loan Expenses ( FY 2026 )</h6>
                                <span class="fd-badge fd-badge-mint">ACTIVE</span>
                            </div>
                            <div class="text-muted" style="font-size:11px;">Employee loan disbursements by branch or department</div>
                        </div>
                        <div class="text-end">
                            <div class="fd-kicker" style="font-size:9px;">DISBURSED</div>
                            <div class="fw-bold" style="font-size:15px;" id="loanPanelTotal">&#8377; 0.00</div>
                        </div>
                    </div>

                    <div class="fd-seg-wrap mt-2">
                        <button type="button" class="fd-seg-btn active" data-loan-mode="branch">Branch</button>
                        <button type="button" class="fd-seg-btn" data-loan-mode="dept">Department</button>
                    </div>

                    <div id="loanUnitBody">
                        <div class="fd-empty-box">
                            <div class="fd-empty-icon"><i class="mdi mdi-clock-outline"></i></div>
                            <span>No records in this period</span>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                    <span class="text-muted">0 Branches Receiving Loans</span>
                    <a href="<?= base_url('payrollview') ?>" class="text-success fw-bold text-decoration-none">View Ledger &rsaquo;</a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="fd-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                        <h6 class="fw-bold mb-0" id="loanTrackTitle">Loan Portfolio &amp; Return Tracking ( FY 2026 )</h6>
                        <span class="fd-badge fd-badge-amber">PORTFOLIO</span>
                    </div>
                    <div class="text-muted mb-3" style="font-size:11px;">Disbursement vs recovery velocity and outstanding EMI balance</div>

                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="fd-ring-sm-wrap">
                            <svg class="fd-ring-sm-svg" viewBox="0 0 80 80">
                                <circle cx="40" cy="40" r="32" fill="none" stroke="#e2e8f0" stroke-width="7"></circle>
                                <circle id="loanTrackRing" cx="40" cy="40" r="32" fill="none" stroke="#16a34a" stroke-width="7" stroke-linecap="round" stroke-dasharray="201.06" stroke-dashoffset="0"></circle>
                            </svg>
                            <div class="fd-ring-sm-center">
                                <strong style="font-size:13px;" id="loanTrackPct">100%</strong>
                                <span class="text-muted" style="font-size:9px;">Collected</span>
                            </div>
                        </div>
                        <div>
                            <div class="fd-kicker" style="font-size:9.5px;">LOAN RECOVERY HEALTH</div>
                            <div class="fw-bold" style="font-size:13.5px;">Repayment Cycle</div>
                            <div class="text-success fw-semibold" style="font-size:11.5px;">Period recovery active</div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between" style="font-size:11.5px;">
                            <span class="text-muted">Disbursement Volume</span>
                            <strong id="loanTrackDisbursed">&#8377; 0.00</strong>
                        </div>
                        <div class="progress mt-1" style="height:5px;"><div class="progress-bar bg-secondary" id="loanTrackDisbBar" style="width:0%;"></div></div>
                    </div>

                    <div class="mb-2">
                        <div class="d-flex justify-content-between" style="font-size:11.5px;">
                            <span class="text-muted">Recovery / Repayments Collected</span>
                            <strong class="text-success" id="loanTrackRecovered">&#8377; 0.00</strong>
                        </div>
                        <div class="progress mt-1" style="height:5px;"><div class="progress-bar bg-success" id="loanTrackRecBar" style="width:0%;"></div></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11.5px;">
                    <span class="text-muted">Outstanding Balance: <strong class="text-dark" id="loanTrackOut">&#8377; 0.00</strong></span>
                    <a href="<?= base_url('payrollview') ?>" class="text-success fw-bold text-decoration-none" style="font-size:11px;">View Ledger &rsaquo;</a>
                </div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};

    let donutChart = null;
    let yearlyChart = null;
    let currentData = null;
    let salMode = 'branch';
    let expMode = 'branch';

    const palette = ['#06b6d4', '#f59e0b', '#8b5cf6', '#ec4899', '#10b981', '#3b82f6'];

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function fmtInr(v, decimals = 2) {
        const n = Number(v || 0);
        return '₹ ' + n.toLocaleString('en-IN', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
    }

    function fmtCompactInr(v) {
        const n = Number(v || 0);
        if (n >= 10000000) return '₹ ' + (n / 10000000).toFixed(2) + 'Cr';
        if (n >= 100000) return '₹ ' + (n / 100000).toFixed(2) + 'L';
        if (n >= 1000) return '₹ ' + (n / 1000).toFixed(1) + 'K';
        return '₹ ' + n.toFixed(0);
    }

    function setText(id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    }

    function renderSalaryBreakdown() {
        const container = document.getElementById('salUnitBody');
        if (!currentData) return;
        const sb = currentData.salary_breakdown;
        const list = salMode === 'branch' ? sb.by_branch : sb.by_dept;
        setText('salPanelFootLeft', `Reporting payroll across ${list.length} active unit(s)`);
        setText('salPanelFootRight', `Selected: ${salMode === 'branch' ? 'Branch' : 'Department'}`);

        if (!list.length) {
            container.innerHTML = `<div class="fd-empty-box"><div class="fd-empty-icon"><i class="mdi mdi-cash-remove"></i></div><span>No payroll runs recorded in this period</span></div>`;
            return;
        }

        const top = list[0];
        const rest = list.slice(1, 7);
        const topSub = salMode === 'branch' && top.staff_count ? `${top.staff_count} employee(s) &bull; Payroll share` : 'Highest payroll share';

        const restHtml = rest.length
            ? `<div class="row g-2">${rest.map(u => `
                <div class="col-sm-6">
                    <div class="fd-unit-tile fd-clickable" onclick="window.location.href='/payrollview'">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-truncate" style="font-size:12px;max-width:110px;" title="${esc(u.name)}">${esc(u.name)}</span>
                            <span class="fd-badge fd-badge-sky">${u.pct}%</span>
                        </div>
                        <div class="fw-bold" style="font-size:13.5px;">${fmtInr(u.amount, 0)}</div>
                    </div>
                </div>`).join('')}</div>`
            : `<div class="fd-unit-tile d-flex align-items-center justify-content-center text-muted" style="font-size:11.5px;">Single unit active in selection</div>`;

        container.innerHTML = `
            <div class="row g-2 align-items-stretch">
                <div class="col-md-5">
                    <div class="fd-gold-card h-100 fd-clickable" onclick="window.location.href='/payrollview'">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge bg-dark bg-opacity-25 text-white" style="font-size:9.5px;">TOP CONTRIBUTOR</span>
                                <strong style="font-size:13px;">${top.pct}%</strong>
                            </div>
                            <div class="fw-bold" style="font-size:17px;line-height:1.2;">${esc(top.name)}</div>
                            <div style="font-size:11px;opacity:.85;" class="mt-1">${topSub}</div>
                        </div>
                        <div class="d-flex justify-content-between align-items-baseline pt-2 border-top border-dark border-opacity-10 mt-3">
                            <span style="font-size:10.5px;">Disbursed Total</span>
                            <strong style="font-size:16px;">${fmtInr(top.amount, 0)}</strong>
                        </div>
                    </div>
                </div>
                <div class="col-md-7">${restHtml}</div>
            </div>`;
    }

    function renderExpenseCategories() {
        const container = document.getElementById('catCardsBody');
        const stackBar = document.getElementById('catStackBar');
        if (!currentData) return;
        const ec = currentData.expense_categories;
        const items = ec.items || [];

        setText('catAllocCount', `100% — ${items.length} Categor${items.length === 1 ? 'y' : 'ies'}`);
        setText('catFootLeft', items.length ? 'Categories: ' + items.map(i => i.name).join(', ') : 'Categories: None');
        setText('catFootRight', `${ec.total_claims || 0} Total Claims`);

        if (!items.length) {
            stackBar.innerHTML = '';
            container.innerHTML = `<div class="fd-empty-box"><div class="fd-empty-icon"><i class="mdi mdi-receipt"></i></div><span>No category expenses recorded in this period</span></div>`;
            return;
        }

        stackBar.innerHTML = items.map((it, idx) =>
            `<div style="width:${Math.max(it.pct, 2)}%;background:${palette[idx % palette.length]};" title="${esc(it.name)}: ${it.pct}%"></div>`
        ).join('');

        const selectedYear = encodeURIComponent(currentData.year || document.getElementById('fdYearFilter').value || '');
        const expUrl = `/expenses?year=${selectedYear}`;
        const top = items[0];
        const rest = items.slice(1, 7);
        const restHtml = rest.length
            ? `<div class="row g-2 mt-2">${rest.map(c => `
                <div class="col-sm-4 col-6">
                    <div class="fd-unit-tile fd-clickable" onclick="window.location.href='${expUrl}'">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="fw-semibold text-truncate" style="font-size:11.5px;max-width:90px;" title="${esc(c.name)}">${esc(c.name)}</span>
                            <span class="text-muted" style="font-size:10.5px;">${c.pct}%</span>
                        </div>
                        <div class="fw-bold" style="font-size:13px;">${fmtInr(c.amount, 2)}</div>
                    </div>
                </div>`).join('')}</div>`
            : '';

        container.innerHTML = `
            <div class="fd-gold-banner fd-clickable d-flex justify-content-between align-items-center gap-2" onclick="window.location.href='${expUrl}'">
                <div>
                    <div class="d-flex align-items-center gap-2">
                        <strong style="font-size:14px;">${esc(top.name)}</strong>
                        <span class="badge bg-dark bg-opacity-25 text-white" style="font-size:9.5px;">TOP EXPENSE</span>
                    </div>
                    <div style="font-size:11px;opacity:.85;">${top.pct}% share across claims</div>
                </div>
                <strong style="font-size:16px;">${fmtInr(top.amount, 2)}</strong>
            </div>
            ${restHtml}`;
    }

    function renderExpenseBreakdown() {
        const container = document.getElementById('expUnitBody');
        if (!currentData) return;
        const eb = currentData.expense_breakdown;
        const list = expMode === 'branch' ? eb.by_branch : eb.by_dept;

        setText('expPanelFootLeft', list.length ? 'Summary: ' + list.map(i => i.name).join(', ') : 'Summary: None');
        setText('expPanelFootRight', `${list.length} Reporting Units`);

        if (!list.length) {
            container.innerHTML = `<div class="fd-empty-box"><div class="fd-empty-icon"><i class="mdi mdi-file-document-outline"></i></div><span>No employee expense claims in this period</span></div>`;
            return;
        }

        container.innerHTML = list.slice(0, 6).map((u, idx) => {
            const color = palette[idx % palette.length];
            return `
                <div class="mb-2">
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:12px;">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle text-white fw-bold" style="width:20px;height:20px;font-size:10px;background:${color};">${idx + 1}</span>
                            <strong>${esc(u.name)}</strong>
                            <span class="text-muted" style="font-size:11px;">${u.pct}% Share</span>
                        </div>
                        <strong>${fmtInr(u.amount, 0)}</strong>
                    </div>
                    <div class="progress" style="height:6px;background:#f1f5f9;">
                        <div class="progress-bar" style="width:${Math.max(u.pct, 2)}%;background:${color};border-radius:999px;"></div>
                    </div>
                </div>`;
        }).join('');
    }

    function renderCharts(d) {
        const dist = d.distribution;
        const donutCtx = document.getElementById('fdOutflowDonut');
        const hasValues = dist.gross_outflow > 0;
        if (donutChart) donutChart.destroy();
        donutChart = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Salary Expenses', 'Employee Expenses', 'Advance Salary', 'Loan Expenses'],
                datasets: [{
                    data: hasValues
                        ? [dist.salary_amount, dist.expense_amount, dist.advance_amount, dist.loan_amount]
                        : [1, 0, 0, 0],
                    backgroundColor: hasValues
                        ? ['#06b6d4', '#f59e0b', '#3b82f6', '#8b5cf6']
                        : ['#e2e8f0', '#e2e8f0', '#e2e8f0', '#e2e8f0'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '72%',
                plugins: { legend: { display: false }, tooltip: { enabled: hasValues } }
            }
        });

        const ys = d.yearly_salary;
        const yrCtx = document.getElementById('fdYearlySalaryChart');
        if (yearlyChart) yearlyChart.destroy();
        yearlyChart = new Chart(yrCtx, {
            type: 'line',
            data: {
                labels: ys.labels,
                datasets: [
                    {
                        label: 'Monthly Actuals',
                        data: ys.actuals,
                        borderColor: '#06b6d4',
                        backgroundColor: 'rgba(6, 182, 212, 0.14)',
                        fill: true,
                        tension: 0.35,
                        pointRadius: 3.5,
                        pointBackgroundColor: '#06b6d4'
                    },
                    {
                        label: 'Forecast Trend',
                        data: ys.forecast,
                        borderColor: '#f59e0b',
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.35,
                        pointRadius: 0
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { callback: v => fmtCompactInr(v), font: { size: 10 } }
                    },
                    x: { ticks: { font: { size: 10 } } }
                }
            }
        });
    }

    async function loadDashboard() {
        const params = new URLSearchParams({
            branch_id: document.getElementById('fdBranchFilter').value,
            department_id: document.getElementById('fdDeptFilter').value,
            year: document.getElementById('fdYearFilter').value
        });
        const apiUrl = '/api/financial-dashboard/data?' + params.toString();

        let json = null;
        try {
            let res = await fetch(apiUrl, { headers: authHeaders, credentials: 'same-origin' });
            let ctype = (res.headers.get('content-type') || '').toLowerCase();
            if ((!res.ok || !ctype.includes('application/json')) && token) {
                res = await fetch(apiUrl, { credentials: 'same-origin' });
                ctype = (res.headers.get('content-type') || '').toLowerCase();
            }
            if (res.ok && ctype.includes('application/json')) {
                json = await res.json();
            }
        } catch (err) {
            console.error('Financial dashboard fetch error:', err);
        }
        if (!json || !json.status || !json.data) return;

        const d = json.data;
        currentData = d;
        const yl = d.year_label;
        const expYearUrl = '<?= base_url('expenses') ?>?year=' + encodeURIComponent(d.year || '');
        ['kpiExpCard', 'distExpLink', 'catExpViewLink', 'expUnitViewLink'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.setAttribute('href', expYearUrl);
        });

        setText('fdHeaderPeriod', d.month_label);
        setText('fdActiveBranchCount', `${d.active_branches} Active Branch${d.active_branches === 1 ? '' : 'es'}`);

        // KPIs
        const k = d.kpis;
        setText('kpiSalPct', `${k.salary_expenses.pct}% of Outflow`);
        setText('kpiSalAmt', fmtInr(k.salary_expenses.amount));
        setText('kpiSalSub', k.salary_expenses.status_sub);

        setText('kpiExpPct', `${k.employee_expenses.pct}% of Outflow`);
        setText('kpiExpAmt', fmtInr(k.employee_expenses.amount));
        setText('kpiExpSub', k.employee_expenses.status_sub);

        setText('kpiAdvBadge', k.advance_salary.badge);
        setText('kpiAdvAmt', fmtInr(k.advance_salary.amount));
        setText('kpiAdvSub', k.advance_salary.status_sub);

        setText('kpiLoanPct', `${k.loan_expenses.pct}% Outflow`);
        setText('kpiLoanAmt', fmtInr(k.loan_expenses.amount));
        setText('kpiLoanSub', k.loan_expenses.status_sub);

        setText('kpiAdvRetAmt', fmtInr(k.advance_return.amount));
        setText('kpiAdvRetSub', `${k.advance_return.collected_pct}% Collected`);

        setText('kpiLoanRetAmt', fmtInr(k.loan_return.amount));
        setText('kpiLoanRetSub', `${k.loan_return.collected_pct}% Collected`);

        // Distribution
        const dist = d.distribution;
        setText('distTitle', `Total Expenses ( ${yl} )`);
        setText('distOutflowPill', `${fmtInr(dist.gross_outflow)} Outflow`);
        setText('distCenterTotal', fmtCompactInr(dist.gross_outflow));
        setText('distNetOutflow', fmtInr(dist.net_outflow));
        setText('distLegSal', `${fmtInr(dist.salary_amount)} (${dist.salary_pct}%)`);
        setText('distLegExp', `${fmtInr(dist.expense_amount)} (${dist.expense_pct}%)`);
        setText('distLegAdv', `${fmtInr(dist.advance_amount)} (${dist.advance_pct}%)`);
        setText('distLegLoan', `${fmtInr(dist.loan_amount)} (${dist.loan_pct}%)`);
        setText('distLegAdvRet', fmtInr(dist.advance_return));
        setText('distLegLoanRet', '- ' + fmtInr(dist.loan_return));
        setText('distGrossFoot', fmtInr(dist.gross_outflow));
        setText('distNetFoot', fmtInr(dist.net_outflow));

        // Titles & Totals
        setText('salPanelTitle', `Salary Expenses ( ${yl} )`);
        setText('salPanelTotal', fmtInr(d.salary_breakdown.total));
        setText('yrPanelTitle', `Yearly Salary ( ${d.year} )`);
        setText('yrPanelTotal', fmtInr(d.yearly_salary.total));
        setText('yrPanelAvg', `Monthly Avg: ${fmtInr(d.yearly_salary.monthly_avg)}`);
        setText('catPanelTitle', `Employee Expenses by Category ( ${yl} )`);
        setText('catPanelTotal', fmtInr(d.expense_categories.total));
        setText('expPanelTitle', `Employee Expenses ( ${yl} )`);
        setText('expPanelTotal', fmtInr(d.expense_breakdown.total));
        setText('advPanelTitle', `Advance Salary ( ${yl} )`);
        setText('advPanelTotal', fmtInr(d.advance_salary_panel.total));
        setText('advRetPanelTitle', `Advance Salary Return ( ${yl} )`);
        setText('advRetPanelTotal', fmtInr(d.advance_return_panel.total));
        setText('loanPanelTitle', `Loan Expenses ( ${yl} )`);
        setText('loanPanelTotal', fmtInr(d.loan_panel.disbursed));
        setText('loanTrackTitle', `Loan Portfolio & Return Tracking ( ${yl} )`);

        // Loan portfolio tracking
        const lp = d.loan_panel;
        const rPct = Math.max(0, Math.min(100, Number(lp.recovery_pct ?? 100)));
        const circ = 201.06;
        document.getElementById('loanTrackRing').style.strokeDashoffset = circ - (circ * rPct / 100);
        setText('loanTrackPct', `${rPct}%`);
        setText('loanTrackDisbursed', fmtInr(lp.disbursed));
        setText('loanTrackRecovered', fmtInr(lp.recovered));
        setText('loanTrackOut', fmtInr(lp.outstanding));
        document.getElementById('loanTrackDisbBar').style.width = lp.disbursed > 0 ? '100%' : '0%';
        document.getElementById('loanTrackRecBar').style.width = lp.disbursed > 0 ? `${rPct}%` : '0%';

        renderSalaryBreakdown();
        renderExpenseCategories();
        renderExpenseBreakdown();
        renderCharts(d);
    }

    if (typeof window.enhanceKorviaSelect === 'function') {
        window.enhanceKorviaSelect('.fd-filter-card select');
    }

    // Filter department options when branch changes
    function syncFdDeptFilter() {
        const bId = parseInt(document.getElementById('fdBranchFilter').value || '0', 10);
        const deptSel = document.getElementById('fdDeptFilter');
        Array.from(deptSel.options).forEach(opt => {
            if (opt.value === '0') {
                opt.hidden = false;
                return;
            }
            const ob = parseInt(opt.dataset.branch || '0', 10);
            opt.hidden = (bId > 0 && ob > 0 && ob !== bId);
        });
        if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) {
            deptSel.value = '0';
        }
        if (typeof deptSel._korviaRefreshSelect === 'function') {
            deptSel._korviaRefreshSelect();
        }
    }

    document.getElementById('fdBranchFilter').addEventListener('change', function () {
        syncFdDeptFilter();
        loadDashboard();
    });
    syncFdDeptFilter();
    document.getElementById('fdDeptFilter').addEventListener('change', loadDashboard);
    document.getElementById('fdYearFilter').addEventListener('change', loadDashboard);

    document.querySelectorAll('[data-sal-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            salMode = btn.dataset.salMode;
            document.querySelectorAll('[data-sal-mode]').forEach(b => b.classList.toggle('active', b === btn));
            renderSalaryBreakdown();
        });
    });

    document.querySelectorAll('[data-exp-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            expMode = btn.dataset.expMode;
            document.querySelectorAll('[data-exp-mode]').forEach(b => b.classList.toggle('active', b === btn));
            renderExpenseBreakdown();
        });
    });

    document.querySelectorAll('[data-adv-mode], [data-advret-mode], [data-loan-mode]').forEach(btn => {
        btn.addEventListener('click', () => {
            const groupAttr = ['advMode', 'advretMode', 'loanMode'].find(k => k in btn.dataset);
            if (!groupAttr) return;
            const attrName = groupAttr === 'advMode' ? 'data-adv-mode' : (groupAttr === 'advretMode' ? 'data-advret-mode' : 'data-loan-mode');
            document.querySelectorAll(`[${attrName}]`).forEach(b => b.classList.toggle('active', b === btn));
        });
    });

    loadDashboard();
})();
</script>
<script src="<?= base_url('assets/vendors/select2/select2.min.js') ?>"></script>
<script>
    if (window.jQuery && $.fn.select2) {
        $('#fdBranchFilter').select2({
            width: '100%',
            language: {
                noResults: function () {
                    return 'No branches found';
                }
            }
        }).on('select2:select select2:clear', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#fdDeptFilter').select2({
            width: '100%',
            language: {
                noResults: function () {
                    return 'No departments found';
                }
            }
        }).on('select2:select select2:clear', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#fdYearFilter').select2({
            width: '100%',
            language: {
                noResults: function () {
                    return 'No financial years found';
                }
            }
        }).on('select2:select select2:clear', function () {
            this.dispatchEvent(new Event('change'));
        });
    }
</script>

<?= $this->endSection() ?>
