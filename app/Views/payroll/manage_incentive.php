<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<?php $currentYear = (int) date('Y'); ?>
<style>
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
</style>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="incentive-header-bar">
                    <h4 class="card-title mb-0">Manage Incentive</h4>
                    <div class="d-flex flex-wrap gap-2 incentive-header-actions">
                        <a href="#posSalesCard" class="btn btn-light border btn-incentive-secondary">
                            <i class="mdi mdi-chart-line me-1"></i> Staff Sales (API)
                        </a>
                        <button type="button" id="exportIncentivesBtn" class="btn hr-btnbg">
                            <i class="mdi mdi-file-excel me-1"></i> Export
                        </button>
                        <a href="/addIncentive" class="btn hr-btnbg">
                            <i class="mdi mdi-plus-circle-outline me-1"></i> Add Incentive
                        </a>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row g-2 g-md-3 mb-4">
                    <div class="col-6 col-md-3">
                        <label for="filter_department" class="form-label fw-semibold">Department</label>
                        <select id="filter_department" class="form-select">
                            <option value="all">All Departments</option>
                            <?php foreach ($departments as $dept): ?>
                                <option value="<?= (int) $dept['id'] ?>"><?= esc($dept['department_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-3">
                        <label for="filter_employee" class="form-label fw-semibold">Employee</label>
                        <select id="filter_employee" class="form-select">
                            <option value="all">All Employees</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="filter_year" class="form-label fw-semibold">Year</label>
                        <select id="filter_year" class="form-select">
                            <option value="all">All Years</option>
                            <?php for ($y = $currentYear - 2; $y <= $currentYear + 2; $y++): ?>
                                <option value="<?= $y ?>"><?= $y ?></option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-6 col-md-2">
                        <label for="filter_month" class="form-label fw-semibold">Month</label>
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
                                <th>Department</th>
                                <th>Month/Year</th>
                                <th>Type</th>
                                <th>Percentage</th>
                                <th>Base Salary</th>
                                <th>Incentive Amount</th>
                                <th class="text-center">Actions</th>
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
                        <h4 class="card-title mb-1">Staff Product Sales Report (POS Live API)</h4>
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
                                        <th>#</th>
                                        <th>Employee (POS / HR Match)</th>
                                        <th>Products Sold &amp; Top Product</th>
                                        <th class="text-end">Bills</th>
                                        <th class="text-end">Units Sold</th>
                                        <th class="text-end">Total Sale Amount</th>
                                        <th class="text-center">Actions</th>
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
                                        <th>Rank</th>
                                        <th>Employee (Staff)</th>
                                        <th>Product Name</th>
                                        <th>Category</th>
                                        <th>SKU</th>
                                        <th class="text-end">Qty Sold</th>
                                        <th class="text-end">Bills / Lines</th>
                                        <th class="text-end">Sale Amount</th>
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
                rows.forEach(function (item) {
                    const tr = `
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">${escapeHtml(item.employee_name)}</div>
                                <small class="text-muted">${escapeHtml(item.emp_code)}</small>
                            </td>
                            <td>${escapeHtml(item.department_name)}</td>
                            <td>${escapeHtml(item.month_year_label)}</td>
                            <td><span class="incentive-type-badge">${escapeHtml(item.incentive_type)}</span></td>
                            <td>${Number(item.percentage).toFixed(2)}%</td>
                            <td>${formatINR(item.base_salary)}</td>
                            <td><span class="incentive-badge-amt">${formatINR(item.incentive_amount)}</span></td>
                            <td class="text-center text-nowrap">
                                <a href="/editIncentive/${item.id}" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                                    <i class="mdi mdi-pencil"></i>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-incentive" data-id="${item.id}" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </button>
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

        filteredStaff.forEach(function (st, idx) {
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
                    <a href="/addIncentive?${qs}" class="pos-act-btn pos-act-btn-primary" title="Incentive" aria-label="Incentive" data-tooltip="Incentive">
                        <i class="mdi mdi-plus-circle-outline"></i>
                    </a>
                `;
            }

            $staffTbody.append(`
                <tr>
                    <td class="fw-bold">${st.rank || (idx + 1)}</td>
                    <td>
                        <div class="fw-bold text-dark">${escapeHtml(st.staff_name)}</div>
                        ${matchBadge}
                    </td>
                    <td>
                        <div class="fw-semibold text-dark">${st.product_count} Product(s)</div>
                        <small class="text-muted pos-top-product-text" title="${escapeHtml(st.top_product_name)}">
                            Top: ${escapeHtml(st.top_product_name || '-')}
                        </small>
                    </td>
                    <td class="text-end">${Number(st.total_bills || 0).toLocaleString('en-IN')}</td>
                    <td class="text-end fw-semibold">${Number(st.total_qty || 0).toLocaleString('en-IN')}</td>
                    <td class="text-end"><span class="incentive-badge-amt">${formatINR(st.total_amount)}</span></td>
                    <td class="text-center" data-no-action-menu="1">
                        <div class="pos-action-group">
                            <button type="button" class="pos-act-btn pos-act-btn-outline btn-view-staff-products"
                                data-staff-id="${st.staff_id}" title="Products" aria-label="Products" data-tooltip="Products">
                                <i class="mdi mdi-eye-outline"></i>
                            </button>
                            ${incentiveBtnHtml}
                        </div>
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

        filteredProducts.forEach(function (row) {
            const matchSub = row.matched_employee_name
                ? `<br><small class="text-success text-capitalize">${escapeHtml(row.matched_employee_name)}</small>`
                : '';
            $prodTbody.append(`
                <tr>
                    <td class="fw-bold">#${row.rank || '-'}</td>
                    <td>
                        <span class="fw-semibold text-dark">${escapeHtml(row.staff_name)}</span>
                        ${matchSub}
                    </td>
                    <td class="fw-semibold text-dark pos-product-name-cell">${escapeHtml(row.product_name)}</td>
                    <td><span class="incentive-type-badge">${escapeHtml(row.category_name)}</span></td>
                    <td><code>${escapeHtml(row.sku)}</code></td>
                    <td class="text-end fw-bold">${Number(row.total_qty || 0).toLocaleString('en-IN')}</td>
                    <td class="text-end">${row.bill_count} / ${row.line_count}</td>
                    <td class="text-end"><span class="incentive-badge-amt">${formatINR(row.total_amount)}</span></td>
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
});
</script>
<?= $this->endSection() ?>
