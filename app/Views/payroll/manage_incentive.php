<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<?php $currentYear = (int) date('Y'); ?>
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 12px !important;
        padding-right: 34px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 0.85rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: 14px 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    .incentive-header-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 1rem;
    }
    .incentive-badge-amt {
        background-color: #eaf5ef;
        color: #0f4a33;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 6px;
        display: inline-block;
    }
    .incentive-type-badge {
        background-color: #eef2f7;
        color: #2c3e50;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
    }
    .btn-incentive-secondary {
        height: 36px !important;
        min-height: 36px !important;
        padding: 6px 14px !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        border-radius: 4px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        line-height: 1.2 !important;
    }
    .pos-kpi-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 14px 16px;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        display: flex;
        align-items: center;
        gap: 12px;
        height: 100%;
    }
    .pos-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: #ecfdf5;
        color: #0b3d2e;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .pos-kpi-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.35px;
    }
    .pos-kpi-value {
        font-size: 1.2rem;
        font-weight: 700;
        color: #0b3d2e;
        margin-top: 2px;
        line-height: 1.2;
    }
    .pos-range-pills {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 6px;
    }
    .pos-range-pill {
        font-size: 12px;
        padding: 5px 12px;
        border-radius: 20px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .pos-range-pill.active,
    .pos-range-pill:hover {
        background: #0b3d2e;
        color: #ffffff;
        border-color: #0b3d2e;
    }
    .nav-tabs .nav-link.pos-tab-link {
        color: #475569;
        font-weight: 600;
        font-size: 13.5px;
        border-radius: 8px 8px 0 0;
    }
    .nav-tabs .nav-link.pos-tab-link.active {
        color: #0b3d2e;
        border-color: #cbd5e1 #cbd5e1 #ffffff;
        border-top: 2px solid #0b3d2e;
        background: #ffffff;
    }
    #incentiveTable thead th,
    #posStaffSummaryTable thead th,
    #posProductTable thead th,
    #posModalProductsTable thead th {
        background-color: #0b3d2e !important;
        color: #ffffff !important;
        font-size: 11.5px;
        font-weight: 600;
        letter-spacing: 0.3px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 12px 10px !important;
    }
    #posStaffSummaryTable tbody td,
    #posProductTable tbody td {
        padding: 10px !important;
        font-size: 13px;
        vertical-align: middle;
    }
    .pos-action-group {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-wrap: nowrap;
    }
    .pos-act-btn {
        position: relative;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 32px !important;
        height: 32px !important;
        min-width: 32px !important;
        min-height: 32px !important;
        padding: 0 !important;
        border-radius: 6px !important;
        font-size: 17px !important;
        line-height: 1 !important;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .pos-act-btn[data-tooltip]:hover::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: calc(100% + 6px);
        left: 50%;
        transform: translateX(-50%);
        background: #0f172a;
        color: #ffffff;
        font-size: 11px;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 4px;
        white-space: nowrap;
        pointer-events: none;
        z-index: 1090;
        box-shadow: 0 4px 10px rgba(15, 23, 42, 0.2);
    }
    .pos-act-btn-outline {
        background: #ffffff !important;
        color: #0b3d2e !important;
        border: 1px solid #cbd5e1 !important;
    }
    .pos-act-btn-outline:hover {
        background: #f0fdf4 !important;
        border-color: #0b3d2e !important;
        color: #0b3d2e !important;
    }
    .pos-act-btn-primary {
        background: #0b3d2e !important;
        color: #ffffff !important;
        border: 1px solid #0b3d2e !important;
    }
    .pos-act-btn-primary:hover {
        background: #06281e !important;
        color: #ffffff !important;
    }
    .pos-top-product-text {
        max-width: 240px;
        display: block;
        white-space: normal !important;
        overflow-wrap: anywhere !important;
        word-break: break-word !important;
        line-height: 1.35;
    }
    #posProductTable tbody td.pos-product-name-cell,
    #posModalProductsTable tbody td:nth-child(2) {
        min-width: 180px;
        max-width: 250px;
        white-space: normal !important;
        word-wrap: break-word !important;
        overflow-wrap: anywhere !important;
        word-break: break-word !important;
        line-height: 1.35;
    }
    #posProductTable tbody td {
        white-space: normal !important;
    }
    @media (max-width: 767.98px) {
        .hr-compact-mobile-page {
            row-gap: 12px !important;
        }
        .hr-compact-mobile-page > .grid-margin {
            margin-bottom: 12px !important;
        }
        .incentive-header-bar {
            flex-direction: column;
            align-items: stretch !important;
            gap: 10px;
        }
        .incentive-header-actions {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px !important;
            width: 100%;
        }
        .incentive-header-actions > *:last-child:nth-child(odd) {
            grid-column: span 2;
        }
        .incentive-header-actions .btn {
            width: 100%;
            justify-content: center;
            font-size: 12.5px !important;
            padding: 8px 10px !important;
        }
        .pos-kpi-card {
            padding: 10px 12px;
            gap: 10px;
        }
        .pos-kpi-icon {
            width: 36px;
            height: 36px;
            font-size: 17px;
        }
        .pos-kpi-label {
            font-size: 10px;
        }
        .pos-kpi-value {
            font-size: 1rem;
        }
        .pos-range-pills {
            overflow-x: auto;
            flex-wrap: nowrap;
            padding-bottom: 4px;
            -webkit-overflow-scrolling: touch;
        }
        .pos-range-pill {
            flex: 0 0 auto;
            white-space: nowrap;
        }
        .pos-tabs-nav {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        .pos-tabs-nav .nav-link.pos-tab-link {
            white-space: nowrap;
            font-size: 12.5px;
            padding: 8px 12px;
        }
        .pos-top-product-text {
            max-width: 165px;
        }
        #incentiveTable,
        #posStaffSummaryTable,
        #posProductTable,
        #posModalProductsTable {
            border-collapse: collapse !important;
        }
        #posStaffSummaryTable tbody td,
        #posProductTable tbody td {
            padding: 8px !important;
            font-size: 12px;
        }
        .pos-act-btn {
            padding: 5px 8px !important;
            font-size: 11.5px !important;
        }
    }
    .mi-mobile-expand-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid var(--hr-primary-text, #0b3d2e);
        background: #ffffff;
        color: var(--hr-primary-text, #0b3d2e);
        font-weight: 700;
        font-size: 16px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
    }
    .mi-mobile-expand-btn.expanded {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
    }
    .mi-emp-code-pill {
        display: inline-block;
        background: #38bdf8;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 4px;
        line-height: 1.2;
    }
    table.dataTable tbody tr.child,
    table.dataTable tbody tr.child > td.child {
        background: #f8fafc !important;
        padding: 8px 6px !important;
    }
    .mi-child-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        padding: 10px 12px !important;
        font-size: 12.5px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
    }
    .mi-child-card .mi-child-btn {
        height: 34px !important;
        padding: 0 14px !important;
        border-radius: 6px !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px;
        text-decoration: none !important;
    }
    .mi-child-card .mi-child-btn-edit {
        background: #ffffff !important;
        color: #0b3d2e !important;
        border: 1px solid #0b3d2e !important;
    }
    .mi-child-card .mi-child-btn-del {
        background: #dc2626 !important;
        color: #ffffff !important;
        border: 1px solid #dc2626 !important;
    }
</style>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="incentive-header-bar">
                    <h4 class="card-title mb-0" style="font-weight: 500 !important; color: #334155 !important;">Manage Incentive</h4>
                    <div class="d-flex flex-wrap gap-2 incentive-header-actions">
                        <a href="#posSalesCard" class="btn btn-light border btn-incentive-secondary">
                            <i class="mdi mdi-chart-line me-1"></i> Staff Sales (API)
                        </a>
                        <button type="button" id="exportIncentivesBtn" class="btn hr-btnbg">
                            <i class="mdi mdi-file-excel me-1"></i> Export
                        </button>
                        <button type="button" id="btnOpenAddIncentiveModal" class="btn hr-btnbg">
                            <i class="mdi mdi-plus-circle-outline me-1"></i> Add Incentive
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row g-2 g-md-3 mb-4">
                    <div class="col-6 col-md-3">
                        <label for="filter_department" class="form-label" style="font-weight:400 !important; color:#334155 !important;">Department</label>
                        <select id="filter_department" class="form-select">
                            <option value="all">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= (int) $dept['id'] ?>"><?= esc($dept['department_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="filter_employee" class="form-label" style="font-weight:400 !important; color:#334155 !important;">Employee</label>
                        <select id="filter_employee" class="form-select">
                            <option value="all">All Employees</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="filter_year" class="form-label" style="font-weight:400 !important; color:#334155 !important;">Year</label>
                        <select id="filter_year" class="form-select">
                            <option value="all">All Years</option>
                            <?php for ($y = $currentYear - 2; $y <= $currentYear + 2; $y++): ?>
                                <option value="<?= $y ?>"><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="filter_month" class="form-label" style="font-weight:400 !important; color:#334155 !important;">Month</label>
                        <select id="filter_month" class="form-select">
                            <option value="all">All Months</option>
                            <?php for ($m = 1; $m <= 12; $m++): ?>
                                <option value="<?= $m ?>"><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-2 d-flex align-items-end">
                        <button type="button" id="resetFiltersBtn" class="btn btn-light border btn-incentive-secondary w-100">
                            <i class="mdi mdi-refresh me-1"></i> Reset
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table id="incentiveTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th class="d-none d-md-table-cell">Department</th>
                                <th class="d-none d-md-table-cell">Month/Year</th>
                                <th class="d-none d-md-table-cell">Type</th>
                                <th class="d-none d-md-table-cell">Percentage</th>
                                <th class="d-none d-md-table-cell">Base Salary</th>
                                <th class="d-none d-md-table-cell">Incentive Amount</th>
                                <th class="d-none d-md-table-cell text-center">Actions</th>
                                <th class="d-md-none text-end" style="width: 72px;">Details</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff Product Sales (POS API) -->
    <?php
        $posDefaultFrom = date('Y-m-01');
        $posDefaultTo   = date('Y-m-d');
    ?>
    <div class="col-12 grid-margin" id="posSalesCard">
        <div class="card">
            <div class="card-body">
                <div class="incentive-header-bar">
                    <div>
                        <h4 class="card-title mb-1" style="font-weight: 500 !important; color: #334155 !important;">Staff Product Sales Report (POS Live API)</h4>
                        <small class="text-muted" id="posSalesRangeSubtitle">Employee total sales, units sold, bills &amp; product breakdown</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 incentive-header-actions">
                        <button type="button" id="exportPosSalesBtn" class="btn btn-light border btn-incentive-secondary">
                            <i class="mdi mdi-download me-1"></i> Export CSV
                        </button>
                        <button type="button" id="btnFetchPosSales" class="btn hr-btnbg">
                            <i class="mdi mdi-sync me-1"></i> Fetch Sales Data
                        </button>
                    </div>
                </div>

                <!-- Quick Range Presets -->
                <div class="pos-range-pills mb-3">
                    <span class="text-muted small fw-semibold me-1 flex-shrink-0">Range:</span>
                    <button type="button" class="pos-range-pill" data-range="today">Today</button>
                    <button type="button" class="pos-range-pill active" data-range="this_month">This Month</button>
                    <button type="button" class="pos-range-pill" data-range="last_month">Last Month</button>
                    <button type="button" class="pos-range-pill" data-range="last_3_months">Last 3 Months</button>
                </div>

                <!-- API Filters -->
                <div class="row g-2 g-md-3 mb-4">
                    <div class="col-6 col-md-2">
                        <label for="pos_from_date" class="form-label fw-semibold">From Date</label>
                        <input type="date" id="pos_from_date" class="form-control" value="<?= esc($posDefaultFrom) ?>">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="pos_to_date" class="form-label fw-semibold">To Date</label>
                        <input type="date" id="pos_to_date" class="form-control" value="<?= esc($posDefaultTo) ?>">
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="pos_branch_id" class="form-label fw-semibold">POS Branch</label>
                        <select id="pos_branch_id" class="form-select">
                            <option value="1" selected>Branch 1 (Main)</option>
                            <option value="2">Branch 2</option>
                            <option value="3">Branch 3</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="pos_staff_filter" class="form-label fw-semibold">Sales Employee</label>
                        <select id="pos_staff_filter" class="form-select">
                            <option value="all">All Sales Staff</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3">
                        <label for="pos_search_input" class="form-label fw-semibold">Search Product / SKU / Staff</label>
                        <input type="text" id="pos_search_input" class="form-control" placeholder="Search product, SKU, category, staff...">
                    </div>
                </div>

                <!-- Summary KPI Cards -->
                <div class="row g-2 g-md-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="pos-kpi-card">
                            <div class="pos-kpi-icon"><i class="mdi mdi-receipt-text-outline"></i></div>
                            <div>
                                <div class="pos-kpi-label">Total Orders</div>
                                <div class="pos-kpi-value" id="kpi_total_orders">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="pos-kpi-card">
                            <div class="pos-kpi-icon"><i class="mdi mdi-package-variant-closed"></i></div>
                            <div>
                                <div class="pos-kpi-label">Total Units</div>
                                <div class="pos-kpi-value" id="kpi_total_units">0</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="pos-kpi-card">
                            <div class="pos-kpi-icon"><i class="mdi mdi-currency-inr"></i></div>
                            <div>
                                <div class="pos-kpi-label">Total Sales</div>
                                <div class="pos-kpi-value" id="kpi_total_amount">₹0.00</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="pos-kpi-card">
                            <div class="pos-kpi-icon"><i class="mdi mdi-account-group-outline"></i></div>
                            <div>
                                <div class="pos-kpi-label">Sales Staff</div>
                                <div class="pos-kpi-value" id="kpi_staff_count">0</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="posSalesAlert" class="alert alert-warning d-none mb-3"></div>

                <!-- Tabs: Employee Total Sales vs Product-Wise Sales -->
                <ul class="nav nav-tabs pos-tabs-nav mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link pos-tab-link active" id="tabStaffSummaryBtn" data-bs-toggle="tab"
                            data-bs-target="#tabPosStaffSummary" type="button" role="tab">
                            <i class="mdi mdi-account-cash-outline me-1"></i> Employee Total Sales
                            <span class="badge bg-secondary ms-1" id="badgeStaffSummaryCount">0</span>
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link pos-tab-link" id="tabProductDetailsBtn" data-bs-toggle="tab"
                            data-bs-target="#tabPosProductDetails" type="button" role="tab">
                            <i class="mdi mdi-package-variant-closed me-1"></i> Product-Wise Sales
                            <span class="badge bg-secondary ms-1" id="badgeProductDetailsCount">0</span>
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- Tab 1: Employee Total Sales -->
                    <div class="tab-pane fade show active" id="tabPosStaffSummary" role="tabpanel">
                        <div class="table-responsive">
                            <table id="posStaffSummaryTable" data-no-action-menu="1" class="table table-hover align-middle w-100">
                                <thead>
                                    <tr>
                                        <th class="d-none d-md-table-cell">#</th>
                                        <th>Employee (POS / HR Match)</th>
                                        <th class="d-none d-md-table-cell">Products Sold &amp; Top Product</th>
                                        <th class="d-none d-md-table-cell text-end">Bills</th>
                                        <th class="d-none d-md-table-cell text-end">Units Sold</th>
                                        <th class="d-none d-md-table-cell text-end">Total Sale Amount</th>
                                        <th class="d-none d-md-table-cell text-center">Actions</th>
                                        <th class="d-md-none text-end" style="width: 72px;">Details</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Product-Wise Sales -->
                    <div class="tab-pane fade" id="tabPosProductDetails" role="tabpanel">
                        <div class="table-responsive">
                            <table id="posProductTable" data-no-action-menu="1" class="table table-hover align-middle w-100">
                                <thead>
                                    <tr>
                                        <th class="d-none d-md-table-cell">Rank</th>
                                        <th>Employee (Staff)</th>
                                        <th class="d-none d-md-table-cell">Product Name</th>
                                        <th class="d-none d-md-table-cell">Category</th>
                                        <th class="d-none d-md-table-cell">SKU</th>
                                        <th class="d-none d-md-table-cell text-end">Qty Sold</th>
                                        <th class="d-none d-md-table-cell text-end">Bills / Lines</th>
                                        <th class="d-none d-md-table-cell text-end">Sale Amount</th>
                                        <th class="d-md-none text-end" style="width: 72px;">Details</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Employee Sold Products Breakdown Modal -->
<div class="modal fade" id="posStaffProductsModal" tabindex="-1" aria-labelledby="posStaffProductsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-fullscreen-sm-down">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background: #0b3d2e; color: #ffffff;">
                <h5 class="modal-title mb-0" id="posStaffProductsModalLabel">
                    <i class="mdi mdi-package-variant me-1"></i> Employee Product Sales Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 p-2 rounded" style="background:#f3f6f4;">
                    <div>
                        <strong id="modalPosStaffTitle">-</strong>
                        <span class="text-muted small ms-2" id="modalPosStaffMeta"></span>
                    </div>
                    <div class="fw-bold" style="color:#0b3d2e;">
                        Total Sale: <span id="modalPosStaffTotalAmount">₹0.00</span>
                        <span class="ms-2 text-dark">| Units: <span id="modalPosStaffTotalQty">0</span></span>
                    </div>
                </div>
                <div class="table-responsive">
                    <table id="posModalProductsTable" class="table table-sm table-bordered align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Product Name</th>
                                <th>Category</th>
                                <th>SKU</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Bills</th>
                                <th class="text-end">Lines</th>
                                <th class="text-end">Total Amount</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn hr-btnbg btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Incentive Modal -->
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 12px !important;
        padding-right: 34px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 0.85rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: 14px 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    #incentiveModal .modal-dialog {
        max-width: 780px !important;
        width: calc(100% - 20px) !important;
        margin: 1rem auto !important;
    }
    #incentiveModal .modal-content,
    #incentiveModal .modal-header,
    #incentiveModal .modal-body,
    #incentiveModal .modal-footer {
        background-color: #ffffff !important;
    }
    #incentiveModal .form-label {
        font-weight: 400 !important;
        color: #334155 !important;
        font-size: 13px;
    }
    #incentiveModalForm {
        display: flex;
        flex-direction: column;
        max-height: calc(100dvh - 2rem);
        min-height: 0;
        overflow: hidden;
    }
    #incentiveModal .modal-header,
    #incentiveModal .modal-footer {
        flex: 0 0 auto;
    }
    #incentiveModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    .inc-modal-readonly {
        background-color: #f3f6f4 !important;
        font-weight: 600;
        color: #0f4a33;
    }
    .inc-modal-highlight {
        background-color: #eaf5ef !important;
        border-color: #0f4a33;
        font-weight: 700;
        color: #0f4a33;
    }
    .inc-modal-err {
        color: #dc3545;
        font-size: 11.5px;
        margin-top: 3px;
    }
    #btnSaveIncentiveModal {
        background: var(--hr-primary-text, #0b3d2e) !important;
        border: 1px solid var(--hr-primary-text, #0b3d2e) !important;
        color: #ffffff !important;
    }
    #btnSaveIncentiveModal:hover {
        background: #082e23 !important;
        border-color: #082e23 !important;
        color: #ffffff !important;
    }
    .mi-mobile-expand-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid var(--hr-primary-text, #0b3d2e);
        background: #ffffff;
        color: var(--hr-primary-text, #0b3d2e);
        font-weight: 700;
        font-size: 16px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
    }
    .mi-mobile-expand-btn.expanded {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
    }
    .mi-emp-code-pill {
        display: inline-block;
        background: #38bdf8;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 4px;
        line-height: 1.2;
    }
    table.dataTable tbody tr.child,
    table.dataTable tbody tr.child > td.child {
        background: #f8fafc !important;
        padding: 8px 6px !important;
    }
    .mi-child-card {
        background: #ffffff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px !important;
        padding: 10px 12px !important;
        font-size: 12.5px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.04);
    }
    .mi-child-card .mi-child-btn {
        height: 34px !important;
        padding: 0 14px !important;
        border-radius: 6px !important;
        font-size: 12.5px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px;
        text-decoration: none !important;
    }
    .mi-child-card .mi-child-btn-edit {
        background: #ffffff !important;
        color: #0b3d2e !important;
        border: 1px solid #0b3d2e !important;
    }
    .mi-child-card .mi-child-btn-del {
        background: #dc2626 !important;
        color: #ffffff !important;
        border: 1px solid #dc2626 !important;
    }
</style>
<?php $incTypesList = $incentiveTypes ?? ['Sales Target', 'Performance Bonus', 'Attendance Bonus', 'Festival Bonus', 'Other']; ?>
<div class="modal fade" id="incentiveModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="incentiveModalForm" novalidate>
                <div class="modal-header">
                    <h5 class="modal-title fw-bold mb-0" id="incentiveModalTitle">Add Incentive</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="inc_modal_id" value="">
                    <div id="incModalAlert" class="alert alert-danger py-2 px-3 d-none" style="font-size: 13px;"></div>

                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="inc_branch_id" class="form-label mb-1">Branch</label>
                            <select class="form-select form-select-sm" id="inc_branch_id" style="height: 38px;">
                                <option value="all">All Branches</option>
                                <?php foreach (($branches ?? []) as $br): ?>
                                    <option value="<?= (int) $br['id'] ?>"><?= esc($br['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="inc_department_id" class="form-label mb-1">Department</label>
                            <select class="form-select form-select-sm" id="inc_department_id" style="height: 38px;">
                                <option value="all">All Departments</option>
                                <?php foreach ($departments as $dept): ?>
                                    <option value="<?= (int) $dept['id'] ?>" data-branch="<?= (int) ($dept['branch_id'] ?? 0) ?>"><?= esc($dept['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="inc_employee_id" class="form-label mb-1">Employee <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" id="inc_employee_id" style="height: 38px;" required>
                                <option value="">Select Employee</option>
                            </select>
                            <div class="inc-modal-err" id="err_inc_employee_id"></div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="inc_type" class="form-label mb-1">Incentive Type <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" id="inc_type" style="height: 38px;" required>
                                <option value="">Select Incentive Type</option>
                                <?php foreach ($incTypesList as $t): ?>
                                    <option value="<?= esc($t) ?>"><?= esc($t) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="inc-modal-err" id="err_inc_incentive_type"></div>
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="inc_month" class="form-label mb-1">Month <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" id="inc_month" style="height: 38px;" required>
                                <?php for ($m = 1; $m <= 12; $m++): ?>
                                    <option value="<?= $m ?>" <?= ((int) date('n') === $m) ? 'selected' : '' ?>><?= date('F', mktime(0, 0, 0, $m, 1)) ?></option>
                                <?php endfor; ?>
                            </select>
                            <div class="inc-modal-err" id="err_inc_month"></div>
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="inc_year" class="form-label mb-1">Year <span class="text-danger">*</span></label>
                            <select class="form-select form-select-sm" id="inc_year" style="height: 38px;" required>
                                <?php for ($y = $currentYear - 2; $y <= $currentYear + 2; $y++): ?>
                                    <option value="<?= $y ?>" <?= ($currentYear === $y) ? 'selected' : '' ?>><?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                            <div class="inc-modal-err" id="err_inc_year"></div>
                        </div>

                        <!-- Fetch Sales Amount from POS Live API -->
                        <div class="col-12" id="incPosFetchBar">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 px-3 py-2 rounded-2" style="background: #f1f5f9; border: 1px solid #cbd5e1;">
                                <div class="d-flex flex-wrap align-items-center gap-2">
                                    <span style="font-size: 12px; color: #334155;">
                                        <i class="mdi mdi-store-outline me-1"></i>POS Live API:
                                    </span>
                                    <select id="inc_pos_branch_id" class="form-select form-select-sm" style="width: auto; min-width: 145px; height: 32px;">
                                        <option value="1" selected>Branch 1 (Main)</option>
                                        <option value="2">Branch 2</option>
                                        <option value="3">Branch 3</option>
                                    </select>
                                    <button type="button" id="btnFetchModalPosSales" class="btn btn-sm hr-btnbg text-nowrap" style="height: 32px; padding: 0 12px;">
                                        <i class="mdi mdi-sync me-1"></i> Fetch Sales Amount
                                    </button>
                                </div>
                                <small id="incPosFetchStatus" class="text-muted" style="font-size: 11.5px;"></small>
                            </div>
                        </div>

                        <!-- Branch / Department Sales Target Auto-Calculation Panel -->
                        <div class="col-12 d-none" id="incSalesCalcBox">
                            <div class="p-3 rounded-2" style="background: #f8fafc; border: 1px solid #cbd5e1;">
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <div style="font-size: 12.5px; color: #0f172a;">
                                        <i class="mdi mdi-calculator-variant-outline me-1" style="color: var(--hr-primary-text, #0b3d2e);"></i>
                                        <span id="incPolicyNameText">Policy Auto-Calculation</span>
                                    </div>
                                    <span class="badge rounded-pill" id="incPolicySlabBadge" style="background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12); color: var(--hr-primary-text, #0b3d2e); font-size: 11px;"></span>
                                </div>
                                <div class="row g-2 align-items-start">
                                    <div class="col-6 col-md-3">
                                        <label class="form-label mb-1" style="font-size: 11.5px;">Target (&#8377;)</label>
                                        <input type="text" class="form-control form-control-sm inc-modal-readonly" id="inc_policy_target_display" value="0.00" readonly style="height: 34px;">
                                        <input type="hidden" id="inc_policy_target" value="0">
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label for="inc_sales_amount" class="form-label mb-1" style="font-size: 11.5px;">Actual Sales Amount (&#8377;)</label>
                                        <input type="number" step="0.01" min="0" class="form-control form-control-sm" id="inc_sales_amount" placeholder="e.g. 1400000" style="height: 34px;">
                                        <div class="inc-modal-err" id="err_inc_sales_amount"></div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label mb-1" style="font-size: 11.5px;">Achievement %</label>
                                        <input type="text" class="form-control form-control-sm bg-white" id="inc_achievement_pct_display" value="0.00%" readonly style="height: 34px;">
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <label class="form-label mb-1" style="font-size: 11.5px;">Calculated Incentive (&#8377;)</label>
                                        <input type="text" class="form-control form-control-sm inc-modal-highlight" id="inc_policy_amt_display" value="0.00" readonly style="height: 34px;">
                                    </div>
                                </div>

                                <!-- Fetched Individual Target Slabs Table -->
                                <div class="mt-2 d-none" id="incPolicySlabsWrap">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <small class="text-muted" style="font-size: 11px;">Policy Slabs (matched row highlighted)</small>
                                    </div>
                                    <div class="table-responsive" style="max-height: 210px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 6px;">
                                        <table class="table table-sm table-bordered mb-0" style="font-size: 11.5px; background: #fff;">
                                            <thead style="position: sticky; top: 0; background: var(--hr-primary-text, #0b3d2e); color: #fff;">
                                                <tr>
                                                    <th style="padding: 5px 8px;">Achievement</th>
                                                    <th style="padding: 5px 8px;">Actual Net Sales</th>
                                                    <th style="padding: 5px 8px;">Incentive Amount</th>
                                                    <th style="padding: 5px 8px; text-align: right;">% / Fixed</th>
                                                </tr>
                                            </thead>
                                            <tbody id="incPolicySlabsBody"></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="inc_percentage" class="form-label mb-1">Percentage (%) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-sm">
                                <input type="number" class="form-control" id="inc_percentage" min="0.01" max="100" step="0.01" placeholder="e.g. 5" style="height: 38px;" required>
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="inc-modal-err" id="err_inc_percentage"></div>
                        </div>

                        <div class="col-6 col-md-4">
                            <label for="inc_base_salary_display" class="form-label mb-1">Base Salary</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" class="form-control inc-modal-readonly" id="inc_base_salary_display" value="0.00" readonly style="height: 38px;">
                                <input type="hidden" id="inc_base_salary" value="0.00">
                            </div>
                        </div>

                        <div class="col-12 col-md-4">
                            <label for="inc_amount_display" class="form-label mb-1">Incentive Amount</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="text" class="form-control inc-modal-highlight" id="inc_amount_display" value="0.00" readonly style="height: 38px;">
                                <input type="hidden" id="inc_amount" value="0.00">
                            </div>
                            <small class="text-muted" style="font-size: 11px;" id="incAmtHint">(Base Salary &times; %) / 100</small>
                        </div>

                        <div class="col-12">
                            <label for="inc_remarks" class="form-label mb-1">Remarks (Optional)</label>
                            <textarea class="form-control form-control-sm" id="inc_remarks" rows="2" placeholder="Optional notes or reason..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm px-4" id="btnSaveIncentiveModal">
                        <i class="mdi mdi-content-save-outline me-1"></i> Save Incentive
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const token = localStorage.getItem('token') || '';
    let incentiveDataTable = null;

    function formatINR(num) {
        return '₹' + Number(num || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escapeHtml(text) {
        return $('<div>').text(text ?? '').html();
    }

    function loadEmployeesFilter(deptId) {
        $.ajax({
            url: '<?= base_url("api/incentives/employees") ?>',
            type: 'GET',
            data: { department_id: deptId || 'all' },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                const $emp = $('#filter_employee');
                const currentVal = $emp.val();
                $emp.empty().append('<option value="all">All Employees</option>');
                if (res.status && Array.isArray(res.employees)) {
                    res.employees.forEach(function (emp) {
                        $emp.append(`<option value="${emp.id}">${escapeHtml(emp.name)} (${escapeHtml(emp.emp_code)})</option>`);
                    });
                }
                if (currentVal && $emp.find(`option[value="${currentVal}"]`).length) {
                    $emp.val(currentVal);
                }
            }
        });
    }

    function loadIncentives() {
        const params = {
            department_id: $('#filter_department').val(),
            employee_id: $('#filter_employee').val(),
            year: $('#filter_year').val(),
            month: $('#filter_month').val()
        };

        $.ajax({
            url: '<?= base_url("api/incentives/list") ?>',
            type: 'GET',
            data: params,
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (incentiveDataTable) {
                    incentiveDataTable.destroy();
                }

                const $tbody = $('#incentiveTable tbody');
                $tbody.empty();

                const rows = (res.status && Array.isArray(res.data)) ? res.data : [];
                window._incentiveRowsMap = {};
                rows.forEach(function (item) {
                    window._incentiveRowsMap[item.id] = item;
                    const tr = `
                        <tr data-id="${item.id}">
                            <td>
                                <div class="fw-semibold text-dark">${escapeHtml(item.employee_name)}</div>
                                <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
                                    <span class="mi-emp-code-pill">${escapeHtml(item.emp_code)}</span>
                                    <span class="d-md-none text-muted small">${escapeHtml(item.department_name)}</span>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">${escapeHtml(item.department_name)}</td>
                            <td class="d-none d-md-table-cell">${escapeHtml(item.month_year_label)}</td>
                            <td class="d-none d-md-table-cell"><span class="incentive-type-badge">${escapeHtml(item.incentive_type)}</span></td>
                            <td class="d-none d-md-table-cell">${Number(item.percentage).toFixed(2)}%</td>
                            <td class="d-none d-md-table-cell">${formatINR(item.base_salary)}</td>
                            <td class="d-none d-md-table-cell"><span class="incentive-badge-amt">${formatINR(item.incentive_amount)}</span></td>
                            <td class="d-none d-md-table-cell text-center text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1 btn-edit-incentive-modal" data-id="${item.id}" title="Edit">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-incentive" data-id="${item.id}" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </button>
                            </td>
                            <td class="d-md-none text-end">
                                <button type="button" class="mi-mobile-expand-btn js-mi-mobile-expand" data-id="${item.id}" aria-label="Show Details">+</button>
                            </td>
                        </tr>
                    `;
                    $tbody.append(tr);
                });

                incentiveDataTable = $('#incentiveTable').DataTable({
                    pageLength: 10,
                    ordering: false,
                    responsive: false,
                    language: {
                        emptyTable: 'No incentive records found.'
                    }
                });
            }
        });
    }

    loadEmployeesFilter('all');
    loadIncentives();

    $(document).on('click', '.js-pos-staff-expand', function () {
        if (!posStaffSummaryTable) return;
        const $btn = $(this);
        const row = posStaffSummaryTable.row($btn.closest('tr'));
        const entry = (window._posStaffMap || {})[$btn.data('staff-id')];
        if (row.child.isShown()) {
            row.child.hide();
            $btn.removeClass('expanded').text('+');
        } else if (entry && entry.st) {
            const st = entry.st;
            let incBtn = '';
            if (st.matched_employee_id) {
                const remarks = `POS Sales (${entry.fromDate} to ${entry.toDate}): ₹${Number(st.total_amount).toLocaleString('en-IN')} (${st.total_qty} units, ${st.total_bills} bills)`;
                const qs = $.param({
                    department_id: st.matched_department_id || 'all',
                    employee_id: st.matched_employee_id,
                    incentive_type: 'Sales Target',
                    month: entry.targetMonth,
                    year: entry.targetYear,
                    remarks: remarks
                });
                incBtn = `<a href="/addIncentive?${qs}" class="btn btn-sm hr-btnbg mi-child-btn js-open-pos-incentive" data-qs="${escapeHtml(qs)}"><i class="mdi mdi-plus-circle-outline"></i>Incentive</a>`;
            }
            const html = `
                <div class="mi-child-card">
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Rank</span><span class="fw-semibold text-dark">#${entry.rank}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Products Sold</span><span class="fw-semibold text-dark">${st.product_count} Product(s)</span></div>
                    <div class="py-1 border-bottom"><div class="text-muted">Top Product</div><div class="fw-semibold text-dark text-wrap">${escapeHtml(st.top_product_name || '-')}</div></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Bills</span><span class="fw-semibold text-dark">${Number(st.total_bills || 0).toLocaleString('en-IN')}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Units Sold</span><span class="fw-semibold text-dark">${Number(st.total_qty || 0).toLocaleString('en-IN')}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Total Sale</span><span class="incentive-badge-amt">${formatINR(st.total_amount)}</span></div>
                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <button type="button" class="btn btn-sm mi-child-btn mi-child-btn-edit btn-view-staff-products" data-staff-id="${st.staff_id}"><i class="mdi mdi-eye-outline"></i>Products</button>
                        ${incBtn}
                    </div>
                </div>
            `;
            row.child(html).show();
            $btn.addClass('expanded').text('−');
        }
    });

    $(document).on('click', '.js-pos-prod-expand', function () {
        if (!posProductTable) return;
        const $btn = $(this);
        const row = posProductTable.row($btn.closest('tr'));
        const item = (window._posProdRows || [])[$btn.data('idx')];
        if (row.child.isShown()) {
            row.child.hide();
            $btn.removeClass('expanded').text('+');
        } else if (item) {
            const html = `
                <div class="mi-child-card">
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Rank</span><span class="fw-semibold text-dark">#${item.rank || '-'}</span></div>
                    <div class="py-1 border-bottom"><div class="text-muted">Product Name</div><div class="fw-semibold text-dark text-wrap">${escapeHtml(item.product_name)}</div></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Category</span><span class="incentive-type-badge">${escapeHtml(item.category_name)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">SKU</span><code>${escapeHtml(item.sku)}</code></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Qty Sold</span><span class="fw-semibold text-dark">${Number(item.total_qty || 0).toLocaleString('en-IN')}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Bills / Lines</span><span class="fw-semibold text-dark">${item.bill_count} / ${item.line_count}</span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Sale Amount</span><span class="incentive-badge-amt">${formatINR(item.total_amount)}</span></div>
                </div>
            `;
            row.child(html).show();
            $btn.addClass('expanded').text('−');
        }
    });

    $(document).on('click', '.js-mi-mobile-expand', function () {
        if (!incentiveDataTable) return;
        const $btn = $(this);
        const $tr = $btn.closest('tr');
        const row = incentiveDataTable.row($tr);
        const id = $btn.data('id');
        const item = (window._incentiveRowsMap || {})[id];

        if (row.child.isShown()) {
            row.child.hide();
            $btn.removeClass('expanded').text('+');
        } else if (item) {
            const detailHtml = `
                <div class="mi-child-card">
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Department</span><span class="fw-semibold text-dark">${escapeHtml(item.department_name)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Month / Year</span><span class="fw-semibold text-dark">${escapeHtml(item.month_year_label)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Type</span><span class="incentive-type-badge">${escapeHtml(item.incentive_type)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Percentage</span><span class="fw-semibold text-dark">${Number(item.percentage).toFixed(2)}%</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Base Salary</span><span class="fw-semibold text-dark">${formatINR(item.base_salary)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Incentive Amount</span><span class="incentive-badge-amt">${formatINR(item.incentive_amount)}</span></div>
                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <button type="button" class="btn btn-sm mi-child-btn mi-child-btn-edit btn-edit-incentive-modal" data-id="${item.id}">
                            <i class="mdi mdi-pencil"></i>Edit
                        </button>
                        <button type="button" class="btn btn-sm mi-child-btn mi-child-btn-del btn-delete-incentive" data-id="${item.id}">
                            <i class="mdi mdi-delete"></i>Delete
                        </button>
                    </div>
                </div>
            `;
            row.child(detailHtml).show();
            $btn.addClass('expanded').text('−');
        }
    });

    $('#filter_department').on('change', function () {
        loadEmployeesFilter($(this).val());
        $('#filter_employee').val('all');
        loadIncentives();
    });

    $('#filter_employee, #filter_year, #filter_month').on('change', function () {
        loadIncentives();
    });

    $('#resetFiltersBtn').on('click', function () {
        $('#filter_department').val('all');
        loadEmployeesFilter('all');
        $('#filter_employee').val('all');
        $('#filter_year').val('all');
        $('#filter_month').val('all');
        loadIncentives();
    });

    $('#exportIncentivesBtn').on('click', function () {
        const query = $.param({
            department_id: $('#filter_department').val(),
            employee_id: $('#filter_employee').val(),
            year: $('#filter_year').val(),
            month: $('#filter_month').val()
        });
        window.location.href = `<?= base_url("api/incentives/export") ?>?${query}`;
    });

    $(document).on('click', '.btn-delete-incentive', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete Incentive?',
            text: 'Are you sure you want to delete this incentive record?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'btn btn-danger me-2',
                cancelButton: 'btn btn-light border'
            }
        }).then(function (result) {
            if (!result.isConfirmed) return;

            $.ajax({
                url: `<?= base_url("api/incentives/delete") ?>/${id}`,
                type: 'DELETE',
                headers: token ? { 'Authorization': 'Bearer ' + token } : {},
                success: function (res) {
                    if (res.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Deleted',
                            text: res.message || 'Incentive deleted successfully.',
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 2500
                        });
                        loadIncentives();
                    }
                },
                error: function (xhr) {
                    const resp = xhr.responseJSON || {};
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: resp.message || 'Failed to delete incentive.'
                    });
                }
            });
        });
    });

    // =========================================================================
    // Staff Product Sales (POS API) Section
    // =========================================================================
    let posStaffSummaryTable = null;
    let posProductTable = null;
    let posCachedStaffSummary = [];
    let posCachedProductRows = [];

    function formatDateYmd(dateObj) {
        const y = dateObj.getFullYear();
        const m = String(dateObj.getMonth() + 1).padStart(2, '0');
        const d = String(dateObj.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function applyPosQuickRange(rangeKey) {
        const today = new Date();
        let fromDate = new Date(today.getFullYear(), today.getMonth(), 1);
        let toDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());

        if (rangeKey === 'today') {
            fromDate = new Date(today.getFullYear(), today.getMonth(), today.getDate());
        } else if (rangeKey === 'last_month') {
            fromDate = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            toDate = new Date(today.getFullYear(), today.getMonth(), 0);
        } else if (rangeKey === 'last_3_months') {
            fromDate = new Date(today.getFullYear(), today.getMonth() - 2, 1);
        }

        $('#pos_from_date').val(formatDateYmd(fromDate));
        $('#pos_to_date').val(formatDateYmd(toDate));
    }

    function populatePosStaffDropdown(staffSummary) {
        const $sel = $('#pos_staff_filter');
        const prev = $sel.val();
        $sel.empty().append('<option value="all">All Sales Staff</option>');
        (staffSummary || []).forEach(function (st) {
            const label = st.matched_employee_name
                ? `${st.staff_name} -> ${st.matched_employee_name}`
                : st.staff_name;
            $sel.append(`<option value="${st.staff_id}">${escapeHtml(label)}</option>`);
        });
        if (prev && $sel.find(`option[value="${prev}"]`).length) {
            $sel.val(prev);
        }
    }

    function renderPosSalesTables() {
        const staffFilter = $('#pos_staff_filter').val() || 'all';
        const query = ($('#pos_search_input').val() || '').toLowerCase().trim();

        const filteredProducts = posCachedProductRows.filter(function (row) {
            if (staffFilter !== 'all' && String(row.staff_id) !== String(staffFilter)) {
                return false;
            }
            if (query) {
                const hay = [
                    row.product_name,
                    row.category_name,
                    row.sku,
                    row.staff_name,
                    row.matched_employee_name || '',
                    row.matched_emp_code || ''
                ].join(' ').toLowerCase();
                if (!hay.includes(query)) {
                    return false;
                }
            }
            return true;
        });

        const filteredStaff = posCachedStaffSummary.filter(function (st) {
            if (staffFilter !== 'all' && String(st.staff_id) !== String(staffFilter)) {
                return false;
            }
            if (query) {
                const staffHay = [
                    st.staff_name,
                    st.matched_employee_name || '',
                    st.matched_emp_code || '',
                    st.top_product_name || ''
                ].join(' ').toLowerCase();
                const anyProdMatch = (st.products || []).some(function (p) {
                    return [p.product_name, p.category_name, p.sku].join(' ').toLowerCase().includes(query);
                });
                if (!staffHay.includes(query) && !anyProdMatch) {
                    return false;
                }
            }
            return true;
        });

        $('#badgeStaffSummaryCount').text(filteredStaff.length);
        $('#badgeProductDetailsCount').text(filteredProducts.length);

        if (posStaffSummaryTable) {
            posStaffSummaryTable.destroy();
        }
        const $staffTbody = $('#posStaffSummaryTable tbody');
        $staffTbody.empty();

        const toDateVal = $('#pos_to_date').val() || formatDateYmd(new Date());
        const toParts = toDateVal.split('-');
        const targetYear = parseInt(toParts[0], 10) || new Date().getFullYear();
        const targetMonth = parseInt(toParts[1], 10) || (new Date().getMonth() + 1);
        const fromDateVal = $('#pos_from_date').val() || toDateVal;

        window._posStaffMap = {};
        filteredStaff.forEach(function (st, idx) {
            const rankNum = st.rank || (idx + 1);
            window._posStaffMap[st.staff_id] = { st: st, rank: rankNum, fromDate: fromDateVal, toDate: toDateVal, targetYear: targetYear, targetMonth: targetMonth };

            const matchBadge = st.matched_employee_id
                ? `<div class="small text-success fw-semibold mt-1 text-capitalize"><i class="mdi mdi-account-check me-1"></i>HR: ${escapeHtml(st.matched_employee_name)} (${escapeHtml(st.matched_emp_code || '')})</div>`
                : `<div class="small text-muted mt-1">POS ID #${st.staff_id}</div>`;

            let incentiveBtnHtml = '';
            if (st.matched_employee_id) {
                const remarks = `POS Sales (${fromDateVal} to ${toDateVal}): ₹${Number(st.total_amount).toLocaleString('en-IN')} (${st.total_qty} units, ${st.total_bills} bills)`;
                const qs = $.param({
                    department_id: st.matched_department_id || 'all',
                    employee_id: st.matched_employee_id,
                    incentive_type: 'Sales Target',
                    month: targetMonth,
                    year: targetYear,
                    remarks: remarks
                });
                incentiveBtnHtml = `
                    <a href="/addIncentive?${qs}" class="pos-act-btn pos-act-btn-primary js-open-pos-incentive" data-qs="${escapeHtml(qs)}" title="Incentive" aria-label="Incentive" data-tooltip="Incentive">
                        <i class="mdi mdi-plus-circle-outline"></i>
                    </a>
                `;
            }

            $staffTbody.append(`
                <tr>
                    <td class="d-none d-md-table-cell fw-bold">${rankNum}</td>
                    <td>
                        <div class="fw-bold text-dark">${escapeHtml(st.staff_name)}</div>
                        ${matchBadge}
                    </td>
                    <td class="d-none d-md-table-cell">
                        <div class="fw-semibold text-dark">${st.product_count} Product(s)</div>
                        <small class="text-muted pos-top-product-text" title="${escapeHtml(st.top_product_name)}">
                            Top: ${escapeHtml(st.top_product_name || '-')}
                        </small>
                    </td>
                    <td class="d-none d-md-table-cell text-end">${Number(st.total_bills || 0).toLocaleString('en-IN')}</td>
                    <td class="d-none d-md-table-cell text-end fw-semibold">${Number(st.total_qty || 0).toLocaleString('en-IN')}</td>
                    <td class="d-none d-md-table-cell text-end"><span class="incentive-badge-amt">${formatINR(st.total_amount)}</span></td>
                    <td class="d-none d-md-table-cell text-center" data-no-action-menu="1">
                        <div class="pos-action-group">
                            <button type="button" class="pos-act-btn pos-act-btn-outline btn-view-staff-products"
                                data-staff-id="${st.staff_id}" title="Products" aria-label="Products" data-tooltip="Products">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                            ${incentiveBtnHtml}
                        </div>
                    </td>
                    <td class="d-md-none text-end" data-no-action-menu="1">
                        <button type="button" class="mi-mobile-expand-btn js-pos-staff-expand" data-staff-id="${st.staff_id}" aria-label="Show Details">+</button>
                    </td>
                </tr>
            `);
        });

        posStaffSummaryTable = $('#posStaffSummaryTable').DataTable({
            pageLength: 10,
            ordering: false,
            searching: false,
            responsive: false,
            language: { emptyTable: 'No employee sales data for the selected period.' }
        });

        if (posProductTable) {
            posProductTable.destroy();
        }
        const $prodTbody = $('#posProductTable tbody');
        $prodTbody.empty();

        window._posProdRows = filteredProducts;
        filteredProducts.forEach(function (row, idx) {
            const matchSub = row.matched_employee_name
                ? `<br><small class="text-success text-capitalize">${escapeHtml(row.matched_employee_name)}</small>`
                : '';
            $prodTbody.append(`
                <tr>
                    <td class="d-none d-md-table-cell fw-bold">#${row.rank || '-'}</td>
                    <td>
                        <span class="fw-semibold text-dark">${escapeHtml(row.staff_name)}</span>
                        ${matchSub}
                        <div class="d-md-none small text-muted text-truncate" style="max-width: 210px;">${escapeHtml(row.product_name)}</div>
                    </td>
                    <td class="d-none d-md-table-cell fw-semibold text-dark pos-product-name-cell">${escapeHtml(row.product_name)}</td>
                    <td class="d-none d-md-table-cell"><span class="incentive-type-badge">${escapeHtml(row.category_name)}</span></td>
                    <td class="d-none d-md-table-cell"><code>${escapeHtml(row.sku)}</code></td>
                    <td class="d-none d-md-table-cell text-end fw-bold">${Number(row.total_qty || 0).toLocaleString('en-IN')}</td>
                    <td class="d-none d-md-table-cell text-end">${row.bill_count} / ${row.line_count}</td>
                    <td class="d-none d-md-table-cell text-end"><span class="incentive-badge-amt">${formatINR(row.total_amount)}</span></td>
                    <td class="d-md-none text-end" data-no-action-menu="1">
                        <button type="button" class="mi-mobile-expand-btn js-pos-prod-expand" data-idx="${idx}" aria-label="Show Details">+</button>
                    </td>
                </tr>
            `);
        });

        posProductTable = $('#posProductTable').DataTable({
            pageLength: 10,
            ordering: false,
            searching: false,
            responsive: false,
            language: { emptyTable: 'No product sales records found for the selected period.' }
        });
    }

    function loadPosStaffProductSales() {
        const fromDate = $('#pos_from_date').val();
        const toDate = $('#pos_to_date').val();
        const branchId = $('#pos_branch_id').val() || '1';

        if (!fromDate || !toDate) {
            Swal.fire({ icon: 'warning', title: 'Select Dates', text: 'Please select From Date and To Date.' });
            return;
        }
        if (fromDate > toDate) {
            Swal.fire({ icon: 'warning', title: 'Invalid Date Range', text: 'From Date cannot be after To Date.' });
            return;
        }

        const $btn = $('#btnFetchPosSales');
        $btn.prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-1"></i> Fetching...');
        $('#posSalesAlert').addClass('d-none').text('');

        $.ajax({
            url: '<?= base_url("api/incentives/staff-product-sales") ?>',
            type: 'GET',
            data: {
                from_date: fromDate,
                to_date: toDate,
                branch_id: branchId
            },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                $btn.prop('disabled', false).html('<i class="mdi mdi-sync me-1"></i> Fetch Sales Data');
                if (!res || !res.status) {
                    $('#posSalesAlert').removeClass('d-none').text((res && res.message) || 'Failed to load POS sales data.');
                    return;
                }

                const summary = res.summary || {};
                $('#kpi_total_orders').text(Number(summary.total_orders || 0).toLocaleString('en-IN'));
                $('#kpi_total_units').text(Number(summary.total_units_sold || 0).toLocaleString('en-IN'));
                $('#kpi_total_amount').text(formatINR(summary.total_amount || 0));
                $('#kpi_staff_count').text(Number(summary.staff_count || 0).toLocaleString('en-IN'));
                $('#posSalesRangeSubtitle').text(`Showing POS Branch #${branchId} sales from ${fromDate} to ${toDate}`);

                posCachedStaffSummary = Array.isArray(res.staff_summary) ? res.staff_summary : [];
                posCachedProductRows = Array.isArray(res.product_rows) ? res.product_rows : [];

                populatePosStaffDropdown(posCachedStaffSummary);
                renderPosSalesTables();

                if (posCachedProductRows.length === 0) {
                    $('#posSalesAlert').removeClass('d-none').html(
                        `No sales found on POS Branch #${escapeHtml(branchId)} between <strong>${escapeHtml(fromDate)}</strong> and <strong>${escapeHtml(toDate)}</strong>. Try switching quick range (e.g., <strong>This Month</strong> or <strong>Last Month</strong>).`
                    );
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html('<i class="mdi mdi-sync me-1"></i> Fetch Sales Data');
                const resp = xhr.responseJSON || {};
                $('#posSalesAlert').removeClass('d-none').text(resp.message || 'Unable to fetch staff product sales from POS API.');
            }
        });
    }

    $('.pos-range-pill').on('click', function () {
        $('.pos-range-pill').removeClass('active');
        $(this).addClass('active');
        applyPosQuickRange($(this).data('range'));
        loadPosStaffProductSales();
    });

    $('#pos_from_date, #pos_to_date').on('change', function () {
        $('.pos-range-pill').removeClass('active');
    });

    $('#btnFetchPosSales, #pos_branch_id').on('click change', function (e) {
        if ($(this).is('#btnFetchPosSales') && e.type !== 'click') return;
        if ($(this).is('#pos_branch_id') && e.type !== 'change') return;
        loadPosStaffProductSales();
    });

    $('#pos_staff_filter').on('change', renderPosSalesTables);
    $('#pos_search_input').on('input', renderPosSalesTables);

    $(document).on('click', '.btn-view-staff-products', function () {
        const sid = String($(this).data('staff-id'));
        const staffObj = posCachedStaffSummary.find(s => String(s.staff_id) === sid);
        if (!staffObj) return;

        $('#modalPosStaffTitle').text(staffObj.staff_name + (staffObj.matched_employee_name ? ` (HR: ${staffObj.matched_employee_name})` : ''));
        $('#modalPosStaffMeta').text(`POS ID #${staffObj.staff_id} • ${staffObj.product_count} products • ${staffObj.total_bills} bills`);
        $('#modalPosStaffTotalAmount').text(formatINR(staffObj.total_amount));
        $('#modalPosStaffTotalQty').text(Number(staffObj.total_qty || 0).toLocaleString('en-IN'));

        const $tbody = $('#posModalProductsTable tbody');
        $tbody.empty();
        (staffObj.products || []).forEach(function (p) {
            $tbody.append(`
                <tr>
                    <td>#${p.rank || '-'}</td>
                    <td class="fw-semibold">${escapeHtml(p.product_name)}</td>
                    <td>${escapeHtml(p.category_name)}</td>
                    <td><code>${escapeHtml(p.sku)}</code></td>
                    <td class="text-end">${Number(p.total_qty || 0).toLocaleString('en-IN')}</td>
                    <td class="text-end">${p.bill_count}</td>
                    <td class="text-end">${p.line_count}</td>
                    <td class="text-end fw-bold">${formatINR(p.total_amount)}</td>
                </tr>
            `);
        });

        const modalEl = document.getElementById('posStaffProductsModal');
        if (modalEl && modalEl.parentNode !== document.body) {
            document.body.appendChild(modalEl);
        }
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    });

    $('#exportPosSalesBtn').on('click', function () {
        if (!posCachedProductRows.length) {
            Swal.fire({ icon: 'info', title: 'No Data', text: 'No POS product sales records available to export.' });
            return;
        }
        const headers = ['Rank', 'Staff ID', 'POS Staff Name', 'HR Employee', 'Product Name', 'Category', 'SKU', 'Total Qty', 'Bills', 'Lines', 'Total Amount (INR)'];
        const csvEscape = v => '"' + String(v ?? '').replace(/"/g, '""') + '"';
        const lines = [headers.map(csvEscape).join(',')];
        posCachedProductRows.forEach(function (r) {
            lines.push([
                r.rank,
                r.staff_id,
                r.staff_name,
                r.matched_employee_name || '',
                r.product_name,
                r.category_name,
                r.sku,
                r.total_qty,
                r.bill_count,
                r.line_count,
                Number(r.total_amount || 0).toFixed(2)
            ].map(csvEscape).join(','));
        });
        const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `POS_Staff_Product_Sales_${$('#pos_from_date').val()}_to_${$('#pos_to_date').val()}.csv`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    });

    // Adjust DataTables column widths when switching Bootstrap tabs
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function () {
        if (posStaffSummaryTable) posStaffSummaryTable.columns.adjust();
        if (posProductTable) posProductTable.columns.adjust();
    });

    loadPosStaffProductSales();
    // --- Add / Edit Incentive Modal Logic ---
    const incModalEl = document.getElementById('incentiveModal');
    const incModal = incModalEl && window.bootstrap ? new bootstrap.Modal(incModalEl) : null;

    function fmtPlainINR(n) {
        return Number(n || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function recalcIncModal() {
        const base = parseFloat($('#inc_base_salary').val()) || 0;
        const pct = parseFloat($('#inc_percentage').val()) || 0;
        const amt = (base * pct) / 100;
        $('#inc_base_salary_display').val(fmtPlainINR(base));
        $('#inc_amount').val(amt.toFixed(2));
        $('#inc_amount_display').val(fmtPlainINR(amt));
    }

    function clearIncModalErrors() {
        $('#incModalAlert').addClass('d-none').text('');
        $('#incentiveModalForm .inc-modal-err').text('');
        $('#incentiveModalForm .is-invalid').removeClass('is-invalid');
    }

    let activeIncPolicy = null;
    let activeIncSlabs = [];
    const allIncModalDepts = <?= json_encode(array_map(static fn ($d) => ['id' => (int) $d['id'], 'name' => (string) $d['department_name'], 'branch_id' => !empty($d['branch_id']) ? (int) $d['branch_id'] : 0], $departments), JSON_UNESCAPED_UNICODE) ?>;

    function filterIncModalDepartments(branchId, selectedDeptId) {
        const bid = (branchId && branchId !== 'all') ? parseInt(branchId, 10) : 0;
        let list = bid > 0 ? allIncModalDepts.filter(d => d.branch_id === bid || d.branch_id === 0) : allIncModalDepts;
        if (!list.length) list = allIncModalDepts;
        const $sel = $('#inc_department_id').empty().append('<option value="all">All Departments</option>');
        list.forEach(d => {
            const sel = (selectedDeptId && String(selectedDeptId) === String(d.id)) ? 'selected' : '';
            $sel.append(`<option value="${d.id}" data-branch="${d.branch_id}" ${sel}>${escapeHtml(d.name)}</option>`);
        });
    }

    function fmtCompactLakhs(n) {
        if (n >= 100000) {
            const t = Math.floor((n / 100000) * 100 + 1e-6) / 100;
            return '₹' + ((Math.abs(t - Math.round(t)) < 0.005) ? Math.round(t) : t.toFixed(2).replace(/0$/, '')) + 'L';
        }
        return formatINR(n);
    }

    function renderIncPolicySlabsTable(matchedSlabId) {
        const target = parseFloat($('#inc_policy_target').val()) || 0;
        const $wrap = $('#incPolicySlabsWrap');
        const $body = $('#incPolicySlabsBody');
        if (!activeIncSlabs.length || target <= 0) {
            $wrap.addClass('d-none');
            $body.empty();
            return;
        }
        const rowsHtml = activeIncSlabs.map(s => {
            const mn = parseFloat(s.min_achievement_pct || 0);
            const mx = (s.max_achievement_pct !== null && s.max_achievement_pct !== '') ? parseFloat(s.max_achievement_pct) : null;
            const mnS = Math.round(target * (mn / 100) * 100) / 100;
            const mxS = mx !== null ? Math.round(target * (mx / 100) * 100) / 100 : null;
            const salesRange = (mn === 0 && mxS !== null)
                ? `Below ${formatINR(target * (Math.ceil(mx) / 100))}`
                : (mxS !== null ? `${fmtCompactLakhs(mnS)}–${fmtCompactLakhs(mxS)}` : `${fmtCompactLakhs(mnS)} & Above`);
            const pType = s.payout_type || 'percent';
            const pVal = parseFloat(s.payout_value || 0);
            let incRange = '';
            if (pType === 'percent') {
                if (pVal === 0) {
                    incRange = '₹0';
                } else {
                    const mnI = Math.floor(mnS * (pVal / 100) + 1e-6);
                    const mxI = mxS !== null ? Math.floor(mxS * (pVal / 100) + 1e-6) : null;
                    incRange = `${formatINR(mnI)}${mxI !== null ? '–' + formatINR(mxI) : ' & Above'}`;
                }
            } else {
                incRange = formatINR(pVal);
            }
            const isMatched = (matchedSlabId !== null && String(s.id) === String(matchedSlabId));
            const tdBg = isMatched ? 'background:#dcfce7 !important; font-weight:700; color:#14532d;' : '';
            const rateTxt = pType === 'percent' ? (pVal.toFixed(2) + '%') : formatINR(pVal);
            return `<tr>
                <td style="padding:5px 8px; ${tdBg}">${escapeHtml(s.slab_label || (mx === null ? mn + '% & Above' : mn + '%–' + mx + '%'))}</td>
                <td style="padding:5px 8px; ${tdBg}">${salesRange}</td>
                <td style="padding:5px 8px; ${tdBg}">${incRange}</td>
                <td style="padding:5px 8px; text-align:right; white-space:nowrap; ${tdBg}">${rateTxt}</td>
            </tr>`;
        }).join('');
        $body.html(rowsHtml);
        $wrap.removeClass('d-none');
    }

    function getMaxPolicyAchPct() {
        if (!activeIncSlabs.length) return 300;
        const last = activeIncSlabs[activeIncSlabs.length - 1];
        const mx = (last.max_achievement_pct !== null && last.max_achievement_pct !== '') ? parseFloat(last.max_achievement_pct) : null;
        if (mx !== null && mx > 0) return mx;
        const mn = parseFloat(last.min_achievement_pct || 300);
        return Math.max(300, mn);
    }

    function calcIncentiveFromSales() {
        const target = parseFloat($('#inc_policy_target').val()) || 0;
        const salesRaw = $('#inc_sales_amount').val();
        let sales = parseFloat(salesRaw) || 0;
        const $salesEl = $('#inc_sales_amount');
        const $salesErr = $('#err_inc_sales_amount');
        const $saveBtn = $('#btnSaveIncentiveModal');

        $salesEl.removeClass('is-invalid');
        $salesErr.text('');
        $saveBtn.prop('disabled', false);

        if (!activeIncPolicy || target <= 0 || salesRaw === '' || sales <= 0) {
            $('#inc_achievement_pct_display').val('0.00%');
            $('#inc_policy_amt_display').val('0.00');
            $('#incPolicySlabBadge').text(activeIncPolicy ? 'Enter Sales Amount' : '');
            if (activeIncPolicy && target > 0) renderIncPolicySlabsTable(null);
            return;
        }

        // Prevent entering above last slab / 300% of Target (e.g. 301% is blocked and clamped to 300%)
        const maxPct = getMaxPolicyAchPct();
        const maxAllowedSales = Math.round(target * (maxPct / 100) * 100) / 100;
        $salesEl.attr('max', maxAllowedSales);
        if (sales > maxAllowedSales) {
            sales = maxAllowedSales;
            $salesEl.val(maxAllowedSales);
            $salesErr.text(`Max ${maxPct}% (${formatINR(maxAllowedSales)}) allowed. Above ${maxPct}% cannot be entered.`);
        }

        const achPct = (sales / target) * 100;
        $('#inc_achievement_pct_display').val(achPct.toFixed(2) + '%');

        // Match slab
        let matched = null;
        for (const s of activeIncSlabs) {
            const mn = parseFloat(s.min_achievement_pct || 0);
            const mx = (s.max_achievement_pct !== null && s.max_achievement_pct !== '') ? parseFloat(s.max_achievement_pct) : null;
            if (achPct >= mn && (mx === null || achPct <= mx + 0.009)) {
                matched = s;
                break;
            }
        }
        if (!matched && activeIncSlabs.length) {
            const last = activeIncSlabs[activeIncSlabs.length - 1];
            if (achPct >= parseFloat(last.min_achievement_pct || 0)) matched = last;
        }

        renderIncPolicySlabsTable(matched ? matched.id : null);

        let incAmt = 0;
        let slabLabel = 'Below min threshold';
        let appliedPct = 0;
        if (matched) {
            const pType = matched.payout_type || 'percent';
            const pVal = parseFloat(matched.payout_value || 0);
            incAmt = pType === 'percent' ? (sales * (pVal / 100)) : pVal;
            appliedPct = pType === 'percent' ? pVal : (sales > 0 ? Math.min(100, (pVal / sales) * 100) : 0);
            slabLabel = `${matched.slab_label || (matched.min_achievement_pct + '%')} (${pType === 'percent' ? pVal.toFixed(2) + '%' : fmtPlainINR(pVal)})`;
        }

        incAmt = Math.round(incAmt * 100) / 100;
        $('#incPolicySlabBadge').text(slabLabel);
        $('#inc_policy_amt_display').val(fmtPlainINR(incAmt));

        // Validation when below minimum achievement % (0 incentive)
        const minAch = parseFloat(activeIncPolicy.min_achievement_pct || 0);
        if (minAch > 0 && achPct < minAch) {
            $salesErr.text(`Below minimum achievement (${minAch}%) — incentive is ₹0.`);
        }

        // Show the actual matched slab percentage (e.g. 1.00% for 300% & Above)
        $('#inc_percentage').val(appliedPct > 0 ? appliedPct.toFixed(2) : '0.00');
        $('#inc_amount').val(incAmt.toFixed(2));
        $('#inc_amount_display').val(fmtPlainINR(incAmt));
        $('#incAmtHint').text(`Auto-calculated: ${appliedPct.toFixed(2)}% of Actual Sales`);
    }

    function fetchIncPolicyCalc() {
        const branchId = $('#inc_branch_id').val() || 'all';
        const deptId = $('#inc_department_id').val() || 'all';
        const $box = $('#incSalesCalcBox');

        if (branchId === 'all' && deptId === 'all') {
            activeIncPolicy = null;
            activeIncSlabs = [];
            $box.addClass('d-none');
            $('#incAmtHint').text('(Base Salary × %) / 100');
            return;
        }

        $.ajax({
            url: '<?= base_url("api/incentives/policy-calc") ?>',
            type: 'GET',
            data: { branch_id: branchId, department_id: deptId },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (!res || !res.status || !res.policy) {
                    activeIncPolicy = null;
                    activeIncSlabs = [];
                    $box.addClass('d-none');
                    return;
                }
                activeIncPolicy = res.policy;
                activeIncSlabs = Array.isArray(res.slabs) ? res.slabs : [];
                const effTarget = parseFloat(res.effective_target || 0) || 0;
                $('#incPolicyNameText').text(res.policy.policy_name || 'Policy Auto-Calculation');
                $('#inc_policy_target').val(effTarget);
                $('#inc_policy_target_display').val(fmtPlainINR(effTarget));
                $box.removeClass('d-none');
                if (($('#inc_sales_amount').val() || '').trim() !== '') {
                    calcIncentiveFromSales();
                }
            }
        });
    }

    function loadIncModalEmployees(deptId, selectedEmpId, callback) {
        $.ajax({
            url: '<?= base_url("api/incentives/employees") ?>',
            type: 'GET',
            data: { branch_id: $('#inc_branch_id').val() || 'all', department_id: deptId || 'all' },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                const $emp = $('#inc_employee_id').empty().append('<option value="">Select Employee</option>');
                if (res && res.status && Array.isArray(res.employees)) {
                    res.employees.forEach(function (emp) {
                        const sel = (selectedEmpId && Number(selectedEmpId) === Number(emp.id)) ? 'selected' : '';
                        $emp.append(`<option value="${emp.id}" data-dept="${emp.department_id || ''}" ${sel}>${escapeHtml(emp.name)} (${escapeHtml(emp.emp_code)})</option>`);
                    });
                }
                if (typeof callback === 'function') callback();
            }
        });
    }

    function fetchIncModalBaseSalary(preserveAmount) {
        const empId = $('#inc_employee_id').val();
        if (!empId) {
            $('#inc_base_salary').val('0.00');
            if (!preserveAmount) recalcIncModal();
            else $('#inc_base_salary_display').val('0.00');
            return;
        }
        $.ajax({
            url: '<?= base_url("api/incentives/base-salary") ?>',
            type: 'GET',
            data: { employee_id: empId, month: $('#inc_month').val(), year: $('#inc_year').val() },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (res && res.status) {
                    const b = parseFloat(res.base_salary) || 0;
                    $('#inc_base_salary').val(b.toFixed(2));
                    if (preserveAmount) {
                        $('#inc_base_salary_display').val(fmtPlainINR(b));
                    } else {
                        recalcIncModal();
                    }
                }
            }
        });
    }

    function openIncentiveModal(mode, data) {
        clearIncModalErrors();
        const isEdit = (mode === 'edit' && data && data.id);
        $('#incentiveModalTitle').text(isEdit ? 'Edit Incentive' : 'Add Incentive');
        $('#btnSaveIncentiveModal').html(`<i class="mdi mdi-content-save-outline me-1"></i> ${isEdit ? 'Update Incentive' : 'Save Incentive'}`);
        $('#inc_modal_id').val(isEdit ? data.id : '');

        const deptVal = (data && data.department_id) ? String(data.department_id) : 'all';
        const branchVal = (data && data.branch_id) ? String(data.branch_id) : 'all';
        const empVal = (data && data.employee_id) ? Number(data.employee_id) : 0;
        const monVal = (data && data.month) ? Number(data.month) : <?= (int) date('n') ?>;
        const yrVal = (data && data.year) ? Number(data.year) : <?= (int) date('Y') ?>;
        const typeVal = (data && data.incentive_type) ? data.incentive_type : '';
        const pctVal = (data && data.percentage !== undefined && data.percentage !== null) ? Number(data.percentage).toFixed(2) : '';
        const baseVal = (data && data.base_salary !== undefined) ? (parseFloat(data.base_salary) || 0).toFixed(2) : '0.00';
        const remarksVal = (data && data.remarks) ? data.remarks : '';

        $('#inc_branch_id').val(branchVal);
        filterIncModalDepartments(branchVal, deptVal);
        $('#inc_sales_amount').val('');
        $('#inc_achievement_pct_display').val('0.00%');
        $('#inc_policy_amt_display').val('0.00');
        $('#incSalesCalcBox').addClass('d-none');
        $('#incAmtHint').text('(Base Salary × %) / 100');
        $('#inc_month').val(monVal);
        $('#inc_year').val(yrVal);
        $('#inc_type').val(typeVal);
        $('#inc_percentage').val(pctVal);
        $('#inc_base_salary').val(baseVal);
        $('#inc_remarks').val(remarksVal);
        if (isEdit && data.incentive_amount !== undefined && data.incentive_amount !== null) {
            const savedAmt = parseFloat(data.incentive_amount) || 0;
            $('#inc_base_salary_display').val(fmtPlainINR(parseFloat(baseVal) || 0));
            $('#inc_amount').val(savedAmt.toFixed(2));
            $('#inc_amount_display').val(fmtPlainINR(savedAmt));
        } else {
            recalcIncModal();
        }

        loadIncModalEmployees(deptVal, empVal, function () {
            if (empVal && (!isEdit || parseFloat(baseVal) <= 0)) {
                fetchIncModalBaseSalary(isEdit);
            }
        });
        if (branchVal !== 'all' || deptVal !== 'all') {
            fetchIncPolicyCalc();
        }

        if (incModal) incModal.show();
    }

    $('#btnOpenAddIncentiveModal').on('click', function () {
        openIncentiveModal('add', null);
    });

    $(document).on('click', '.btn-edit-incentive-modal', function () {
        const item = (window._incentiveRowsMap || {})[$(this).data('id')];
        if (!item) return;
        openIncentiveModal('edit', item);
    });

    $(document).on('click', '.js-open-pos-incentive', function (e) {
        e.preventDefault();
        const qs = new URLSearchParams($(this).attr('data-qs') || '');
        openIncentiveModal('add', {
            department_id: qs.get('department_id') || 'all',
            employee_id: Number(qs.get('employee_id') || 0),
            month: Number(qs.get('month') || <?= (int) date('n') ?>),
            year: Number(qs.get('year') || <?= (int) date('Y') ?>),
            incentive_type: qs.get('incentive_type') || '',
            remarks: qs.get('remarks') || ''
        });
    });

    $('#inc_branch_id').on('change', function () {
        const bid = $(this).val();
        filterIncModalDepartments(bid, 'all');
        $('#inc_base_salary').val('0.00');
        recalcIncModal();
        loadIncModalEmployees('all', 0);
        fetchIncPolicyCalc();
    });

    $('#inc_department_id').on('change', function () {
        $('#inc_base_salary').val('0.00');
        recalcIncModal();
        loadIncModalEmployees($(this).val(), 0);
        fetchIncPolicyCalc();
    });
    $('#inc_sales_amount').on('input change', calcIncentiveFromSales);
    $('#inc_employee_id, #inc_month, #inc_year').on('change', function () {
        $('#incPosFetchStatus').text('').removeClass('text-success text-danger text-warning');
        const hasSales = ($('#inc_sales_amount').val() || '').trim() !== '';
        fetchIncModalBaseSalary(hasSales);
    });

    $('#btnFetchModalPosSales').on('click', function () {
        const empId = $('#inc_employee_id').val();
        const empText = ($('#inc_employee_id option:selected').text() || '').replace(/\s*\([^)]*\)\s*$/, '').trim();
        const mon = parseInt($('#inc_month').val(), 10);
        const yr = parseInt($('#inc_year').val(), 10);
        const posBranchId = $('#inc_pos_branch_id').val() || '1';
        const $status = $('#incPosFetchStatus');

        if (!empId) {
            $status.removeClass('text-success text-warning').addClass('text-danger').text('Please select an Employee first.');
            return;
        }
        if (!mon || !yr) {
            $status.removeClass('text-success text-warning').addClass('text-danger').text('Please select Month and Year first.');
            return;
        }

        const mm = String(mon).padStart(2, '0');
        const lastDay = new Date(yr, mon, 0).getDate();
        const fromDate = `${yr}-${mm}-01`;
        const toDate = `${yr}-${mm}-${String(lastDay).padStart(2, '0')}`;

        const $btn = $(this).prop('disabled', true).html('<i class="mdi mdi-loading mdi-spin me-1"></i> Fetching...');
        $status.removeClass('text-success text-danger text-warning').text('Fetching from POS Live API...');

        $.ajax({
            url: '<?= base_url("api/incentives/staff-product-sales") ?>',
            type: 'GET',
            data: { from_date: fromDate, to_date: toDate, branch_id: posBranchId },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                $btn.prop('disabled', false).html('<i class="mdi mdi-sync me-1"></i> Fetch Sales Amount');
                if (!res || !res.status || !Array.isArray(res.staff_summary)) {
                    $status.removeClass('text-success').addClass('text-danger').text((res && res.message) || 'Unable to fetch POS sales data.');
                    return;
                }

                const norm = (s) => String(s || '').toLowerCase().replace(/\s+/g, ' ').trim();
                const empNorm = norm(empText);

                let match = res.staff_summary.find(st => Number(st.matched_employee_id) === Number(empId));
                if (!match && empNorm) {
                    match = res.staff_summary.find(st => {
                        const sName = norm(st.staff_name);
                        const mName = norm(st.matched_employee_name);
                        return sName === empNorm || mName === empNorm || sName.includes(empNorm) || empNorm.includes(sName);
                    });
                }

                if (!match) {
                    $status.removeClass('text-success text-danger').addClass('text-warning')
                        .text(`No POS sales found for ${empText || 'employee'} (${fromDate} to ${toDate}, Branch #${posBranchId}).`);
                    return;
                }

                const totalSales = Number(match.total_amount || 0);
                $('#inc_sales_amount').val(totalSales.toFixed(2)).trigger('input');
                $status.removeClass('text-danger text-warning').addClass('text-success')
                    .text(`Fetched ${formatINR(totalSales)} for ${match.staff_name} (${match.total_bills || 0} bills, ${match.total_qty || 0} units).`);
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html('<i class="mdi mdi-sync me-1"></i> Fetch Sales Amount');
                const resp = xhr.responseJSON || {};
                $status.removeClass('text-success text-warning').addClass('text-danger')
                    .text(resp.message || 'POS Live API request failed.');
            }
        });
    });
    $('#inc_percentage').on('input change', function () {
        $('#incAmtHint').text('(Base Salary × %) / 100');
        recalcIncModal();
    });

    $('#incentiveModalForm').on('submit', function (e) {
        e.preventDefault();
        clearIncModalErrors();

        let valid = true;
        const empId = $('#inc_employee_id').val();
        const incType = $('#inc_type').val();
        const mon = $('#inc_month').val();
        const yr = $('#inc_year').val();
        const pctRaw = $('#inc_percentage').val();
        const pct = parseFloat(pctRaw);

        if (!empId) { $('#inc_employee_id').addClass('is-invalid'); $('#err_inc_employee_id').text('Please select an employee.'); valid = false; }
        if (!incType) { $('#inc_type').addClass('is-invalid'); $('#err_inc_incentive_type').text('Please select an incentive type.'); valid = false; }
        if (!mon) { $('#inc_month').addClass('is-invalid'); $('#err_inc_month').text('Month is required.'); valid = false; }
        if (!yr) { $('#inc_year').addClass('is-invalid'); $('#err_inc_year').text('Year is required.'); valid = false; }
        if (pctRaw === '' || isNaN(pct) || pct <= 0 || pct > 100) {
            $('#inc_percentage').addClass('is-invalid');
            $('#err_inc_percentage').text('Percentage must be between 0.01 and 100.');
            valid = false;
        }
        if (!valid) return;

        const id = $('#inc_modal_id').val();
        const selDept = $('#inc_employee_id option:selected').data('dept');
        const payload = {
            branch_id: $('#inc_branch_id').val() !== 'all' ? $('#inc_branch_id').val() : '',
            department_id: $('#inc_department_id').val() !== 'all' ? $('#inc_department_id').val() : (selDept || ''),
            employee_id: empId,
            month: mon,
            year: yr,
            incentive_type: incType,
            percentage: pctRaw,
            sales_amount: $('#inc_sales_amount').val() || '',
            incentive_amount: $('#inc_amount').val() || '',
            remarks: $('#inc_remarks').val()
        };

        const url = id
            ? `<?= base_url("api/incentives/update") ?>/${id}`
            : '<?= base_url("api/incentives/create") ?>';

        const $btn = $('#btnSaveIncentiveModal').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');
        $.ajax({
            url: url,
            type: 'POST',
            data: payload,
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (res && res.status) {
                    if (incModal) incModal.hide();
                    Swal.fire({ icon: 'success', title: 'Success', text: res.message || 'Incentive saved successfully.', timer: 1500, showConfirmButton: false });
                    loadIncentives();
                } else {
                    $('#incModalAlert').removeClass('d-none').text((res && res.message) || 'Failed to save incentive.');
                }
            },
            error: function (xhr) {
                const resp = xhr.responseJSON || {};
                $('#incModalAlert').removeClass('d-none').text(resp.message || 'Validation failed. Please check your inputs.');
                if (resp.errors && typeof resp.errors === 'object') {
                    Object.keys(resp.errors).forEach(function (k) {
                        const $err = $('#err_inc_' + k);
                        if ($err.length) $err.text(resp.errors[k]);
                    });
                }
            },
            complete: function () {
                $btn.prop('disabled', false).html(`<i class="mdi mdi-content-save-outline me-1"></i> ${id ? 'Update Incentive' : 'Save Incentive'}`);
            }
        });
    });
    $(document).on('click', '.js-mi-mob-toggle', function () {
        const $btn = $(this);
        const tblType = $btn.data('table');
        const $tr = $btn.closest('tr');
        const dt = tblType === 'incentive' ? incentiveDataTable : (tblType === 'staff' ? posStaffSummaryTable : posProductTable);
        if (!dt) return;

        const row = dt.row($tr);
        if (row.child.isShown()) {
            row.child.hide();
            $tr.removeClass('shown');
            $btn.removeClass('is-open').attr('aria-expanded', 'false').text('+');
            return;
        }

        let html = '';
        if (tblType === 'incentive') {
            const item = (window._incentiveRowsMap || {})[$btn.data('id')];
            if (!item) return;
            html = `
                <div class="ip-mobile-detail-box">
                    <div class="ip-mobile-detail-row"><span>Department</span><span>${escapeHtml(item.department_name)}</span></div>
                    <div class="ip-mobile-detail-row"><span>Month / Year</span><span>${escapeHtml(item.month_year_label)}</span></div>
                    <div class="ip-mobile-detail-row"><span>Type</span><span>${escapeHtml(item.incentive_type)}</span></div>
                    <div class="ip-mobile-detail-row"><span>Percentage</span><span>${Number(item.percentage).toFixed(2)}%</span></div>
                    <div class="ip-mobile-detail-row"><span>Base Salary</span><span>${formatINR(item.base_salary)}</span></div>
                    <div class="ip-mobile-detail-row"><span>Incentive Amount</span><span class="text-success">${formatINR(item.incentive_amount)}</span></div>
                    <div class="ip-mob-actions-grid">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit-incentive-modal" data-id="${item.id}"><i class="mdi mdi-pencil me-1"></i>Edit</button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-delete-incentive" data-id="${item.id}"><i class="mdi mdi-delete me-1"></i>Delete</button>
                    </div>
                </div>
            `;
        } else if (tblType === 'staff') {
            const st = (window._posFilteredStaffMap || {})[$btn.data('id')];
            if (!st) return;
            const addBtn = st.matched_employee_id
                ? `<button type="button" class="btn btn-sm hr-btnbg js-mob-open-pos-inc" data-staff-id="${st.staff_id}"><i class="mdi mdi-plus-circle-outline me-1"></i>Incentive</button>`
                : '';
            html = `
                <div class="ip-mobile-detail-box">
                    <div class="ip-mobile-detail-row"><span>Rank</span><span>#${st.rank || '-'}</span></div>
                    <div class="ip-mobile-detail-row"><span>Products Sold</span><span>${st.product_count} Product(s)</span></div>
                    <div class="ip-mobile-detail-row"><span>Top Product</span><span>${escapeHtml(st.top_product_name || '-')}</span></div>
                    <div class="ip-mobile-detail-row"><span>Bills</span><span>${Number(st.total_bills || 0).toLocaleString('en-IN')}</span></div>
                    <div class="ip-mobile-detail-row"><span>Units Sold</span><span>${Number(st.total_qty || 0).toLocaleString('en-IN')}</span></div>
                    <div class="ip-mobile-detail-row"><span>Total Sale</span><span class="text-success">${formatINR(st.total_amount)}</span></div>
                    <div class="ip-mob-actions-grid">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-view-staff-products" data-staff-id="${st.staff_id}"><i class="mdi mdi-eye-outline me-1"></i>Products</button>
                        ${addBtn}
                    </div>
                </div>
            `;
        } else {
            const r = (window._posFilteredProductsList || [])[Number($btn.data('idx'))];
            if (!r) return;
            html = `
                <div class="ip-mobile-detail-box">
                    <div class="ip-mobile-detail-row"><span>Rank</span><span>#${r.rank || '-'}</span></div>
                    <div class="ip-mobile-detail-row"><span>Employee</span><span>${escapeHtml(r.staff_name)}</span></div>
                    <div class="ip-mobile-detail-row"><span>Category</span><span>${escapeHtml(r.category_name)}</span></div>
                    <div class="ip-mobile-detail-row"><span>SKU</span><span>${escapeHtml(r.sku)}</span></div>
                    <div class="ip-mobile-detail-row"><span>Qty Sold</span><span>${Number(r.total_qty || 0).toLocaleString('en-IN')}</span></div>
                    <div class="ip-mobile-detail-row"><span>Bills / Lines</span><span>${r.bill_count} / ${r.line_count}</span></div>
                    <div class="ip-mobile-detail-row"><span>Sale Amount</span><span class="text-success">${formatINR(r.total_amount)}</span></div>
                </div>
            `;
        }

        row.child(html, 'child').show();
        $tr.addClass('shown');
        $btn.addClass('is-open').attr('aria-expanded', 'true').html('&minus;');
    });

    $(document).on('click', '.js-mob-open-pos-inc', function () {
        const sid = $(this).data('staff-id');
        $(`#posStaffSummaryTable .js-open-pos-incentive`).filter(function () {
            return $(this).closest('tr').find(`.btn-view-staff-products[data-staff-id="${sid}"]`).length > 0;
        }).first().trigger('click');
    });
    if (window.jQuery && $.fn.select2) {
        $('#filter_department, #filter_employee, #filter_year, #filter_month, #pos_branch_id, #pos_staff_filter, #inc_branch_id, #inc_department_id, #inc_employee_id, #inc_type, #inc_month, #inc_year, #inc_pos_branch_id').each(function () {
            var $modal = $(this).closest('.modal');
            $(this).select2({
                width: '100%',
                dropdownParent: $modal.length ? $modal : $(document.body),
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
});
</script>
<?= $this->endSection() ?>
