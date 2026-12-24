<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 34px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 32px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 10px !important;
        padding-right: 32px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 0.75rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: 14px 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    .mla-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(15, 61, 46, 0.08);
    }
    .mla-kpi-card {
        border: 1px solid #e6ece9;
        border-radius: 12px;
        background: #ffffff;
        padding: 14px 16px;
        height: 100%;
    }
    .mla-kpi-label {
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .mla-kpi-val {
        font-size: 24px;
        font-weight: 800;
        color: var(--hr-primary-text, #0f3d2e);
        margin-top: 4px;
    }
    .mla-table thead th {
        background-color: var(--hr-primary, #0f3d2e) !important;
        color: var(--hr-on-primary, #ffffff) !important;
        font-weight: 600;
        font-size: 12.5px;
        white-space: nowrap;
        cursor: pointer;
        user-select: none;
        border-color: var(--hr-primary, #0f3d2e) !important;
    }
    .mla-table thead th.no-sort {
        cursor: default;
    }
    .mla-modal-header {
        background-color: var(--hr-primary, #0f3d2e);
        color: var(--hr-on-primary, #ffffff);
    }
    .mla-toolbar-btn {
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.08) !important;
        color: var(--hr-primary-text, #0f3d2e) !important;
        border: 1px solid rgba(var(--hr-primary-rgb, 15, 61, 46), 0.22) !important;
        border-radius: 9px !important;
        font-weight: 600 !important;
        font-size: 12.5px !important;
        padding: 6px 12px !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 5px;
        transition: all 0.15s ease;
    }
    .mla-toolbar-btn:hover,
    .mla-toolbar-btn.is-active {
        background: var(--hr-primary, #0f3d2e) !important;
        color: var(--hr-on-primary, #ffffff) !important;
        border-color: var(--hr-primary, #0f3d2e) !important;
    }
    .mla-filter-tabs {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
        padding: 4px;
        border-radius: 10px;
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.08);
    }
    .mla-filter-tab {
        border: 0 !important;
        background: transparent !important;
        color: var(--hr-primary-text, #0f3d2e) !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        padding: 5px 11px !important;
        border-radius: 7px !important;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .mla-filter-tab:hover {
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.12) !important;
    }
    .mla-filter-tab.active {
        background: var(--hr-primary, #0f3d2e) !important;
        color: var(--hr-on-primary, #ffffff) !important;
        box-shadow: 0 2px 6px rgba(var(--hr-primary-rgb, 15, 61, 46), 0.24);
    }
    #mlaPagination .page-item.active .page-link {
        background-color: var(--hr-primary, #0f3d2e) !important;
        border-color: var(--hr-primary, #0f3d2e) !important;
        color: var(--hr-on-primary, #ffffff) !important;
    }
    .mla-modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
    .swal2-container {
        z-index: 20000 !important;
    }
    #mlaEditModal {
        z-index: 1065;
    }
    #mlaViewModal .modal-dialog {
        max-width: 820px;
        width: 94%;
        margin: 1.5rem auto;
    }
    #mlaAddModal .modal-dialog,
    #mlaEditModal .modal-dialog {
        max-width: 520px;
        width: 94%;
        margin: 1.5rem auto;
    }
    .mla-icon-btn {
        width: 28px;
        height: 28px;
        padding: 0 !important;
        border-radius: 7px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .mla-stat-mini {
        background: #f8faf9;
        border: 1px solid #e3ebe7;
        border-radius: 10px;
        padding: 8px 12px;
        text-align: center;
    }
    .mla-stat-mini .val {
        font-size: 16px;
        font-weight: 800;
        color: #0f3d2e;
        line-height: 1.2;
    }
    .mla-stat-mini .lbl {
        font-size: 11px;
        color: #6b7280;
        font-weight: 600;
    }
    #mlaViewModal thead th {
        position: sticky;
        top: 0;
        z-index: 2;
        background-color: var(--hr-primary, #0f3d2e) !important;
        color: var(--hr-on-primary, #ffffff) !important;
    }
    @media print {
        .sidebar, .navbar, .mla-no-print, .mla-action-col {
            display: none !important;
        }
        .main-panel, .content-wrapper {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .mla-card {
            box-shadow: none !important;
        }
    }
</style>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin stretch-card">
        <div class="card mla-card">
            <div class="card-body">
                <!-- Header & Page Buttons -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h4 class="card-title mb-1">Monthly Employee Leave &amp; Absence</h4>
                        <p class="text-muted mb-0" style="font-size: 13px;">Track monthly attendance, paid/unpaid leave, absences, and pending approvals.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mla-no-print">
                        <button type="button" id="btnMlaSampleToggle" class="btn mla-toolbar-btn" title="Preview with 10 sample employees">
                            <i class="mdi mdi-database-eye"></i> Sample Data (10)
                        </button>
                        <button type="button" id="btnMlaExportExcel" class="btn mla-toolbar-btn">
                            <i class="mdi mdi-file-excel"></i> Export Excel
                        </button>
                        <button type="button" id="btnMlaExportPdf" class="btn mla-toolbar-btn">
                            <i class="mdi mdi-file-pdf-box"></i> Export PDF
                        </button>
                        <button type="button" id="btnMlaPrint" class="btn mla-toolbar-btn">
                            <i class="mdi mdi-printer"></i> Print
                        </button>
                        <button type="button" id="btnMlaOpenAdd" class="btn hr-btnbg btn-sm px-3" style="border-radius:9px;">
                            <i class="mdi mdi-plus me-1"></i> Add Leave
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="row g-2 mb-3 align-items-end mla-no-print">
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold mb-1">Month &amp; Year</label>
                        <input type="month" id="mlaMonth" class="form-control form-control-sm" value="<?= esc($defaultMonth ?? date('Y-m')) ?>">
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label small fw-semibold mb-1">Department</label>
                        <select id="mlaDepartment" class="form-select form-select-sm">
                            <option value="0">All Departments</option>
                            <?php foreach (($departments ?? []) as $d): ?>
                                <option value="<?= (int) $d['id'] ?>"><?= esc($d['department_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-semibold mb-1">Employee Name / ID</label>
                        <input type="text" id="mlaSearch" class="form-control form-control-sm" placeholder="Search name or Emp ID...">
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label small fw-semibold mb-1">Status</label>
                        <select id="mlaStatus" class="form-select form-select-sm">
                            <option value="all">All</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-6 col-md-2 d-flex gap-1">
                        <button type="button" id="btnMlaSearch" class="btn hr-btnbg btn-sm w-100">
                            <i class="mdi mdi-magnify"></i> Search
                        </button>
                        <button type="button" id="btnMlaReset" class="btn btn-light btn-sm border w-100">
                            Reset
                        </button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row g-2 mb-3">
                    <div class="col-6 col-lg-3">
                        <div class="mla-kpi-card">
                            <div class="mla-kpi-label">Total Employees</div>
                            <div class="mla-kpi-val" id="kpiTotalEmps">0</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="mla-kpi-card">
                            <div class="mla-kpi-label">Total Leave Days</div>
                            <div class="mla-kpi-val text-primary" id="kpiTotalLeaves">0</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="mla-kpi-card">
                            <div class="mla-kpi-label">Total Absent Days</div>
                            <div class="mla-kpi-val text-danger" id="kpiTotalAbsent">0</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="mla-kpi-card">
                            <div class="mla-kpi-label">Pending Requests</div>
                            <div class="mla-kpi-val text-warning" id="kpiPendingReq">0</div>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle mla-table mb-2" id="mlaTable">
                        <thead>
                            <tr>
                                <th data-sort="emp_code">Employee ID <i class="mdi mdi-swap-vertical"></i></th>
                                <th data-sort="employee_name">Employee Name <i class="mdi mdi-swap-vertical"></i></th>
                                <th data-sort="department_name">Department <i class="mdi mdi-swap-vertical"></i></th>
                                <th data-sort="present_days">Present Days <i class="mdi mdi-swap-vertical"></i></th>
                                <th data-sort="paid_leave">Paid Leave <i class="mdi mdi-swap-vertical"></i></th>
                                <th data-sort="unpaid_leave">Unpaid Leave <i class="mdi mdi-swap-vertical"></i></th>
                                <th data-sort="absent_days">Absent Days <i class="mdi mdi-swap-vertical"></i></th>
                                <th class="no-sort mla-action-col" style="width: 140px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="mlaTbody">
                            <tr><td colspan="8" class="text-center py-4 text-muted">Loading records...</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-2 mla-no-print">
                    <div class="d-flex align-items-center gap-2 small text-muted">
                        <span>Show</span>
                        <select id="mlaPageSize" class="form-select form-select-sm" style="width: 72px;">
                            <option value="10" selected>10</option>
                            <option value="25">25</option>
                            <option value="50">50</option>
                        </select>
                        <span id="mlaPageInfo">Showing 0 entries</span>
                    </div>
                    <nav>
                        <ul class="pagination pagination-sm mb-0" id="mlaPagination"></ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Details Modal -->
<div class="modal fade" id="mlaViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header mla-modal-header py-2 px-3">
                <h5 class="modal-title fs-6" id="mlaViewTitle">Employee Attendance &amp; Leave Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="mlaViewBody">
                <div class="text-center py-4 text-muted">Loading...</div>
            </div>
            <div class="modal-footer py-2 px-3">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add Leave Modal -->
<div class="modal fade" id="mlaAddModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header mla-modal-header py-2 px-3">
                <h5 class="modal-title fs-6">Add Leave</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="mlaAddForm">
                <div class="modal-body p-3 row g-2">
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Employee <span class="text-danger">*</span></label>
                        <select id="mlaAddEmp" class="form-select form-select-sm" required>
                            <option value="">Select Employee</option>
                            <?php foreach (($employees ?? []) as $e): ?>
                                <option value="<?= (int) $e['id'] ?>">
                                    <?= esc(trim(($e['emp_code'] ? $e['emp_code'] . ' - ' : '') . ($e['firstname'] ?? '') . ' ' . ($e['lastname'] ?? ''))) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Leave Type <span class="text-danger">*</span></label>
                        <select id="mlaAddType" class="form-select form-select-sm" required>
                            <option value="">Select Leave Type</option>
                            <?php foreach (($leaveTypes ?? []) as $lt): ?>
                                <option value="<?= (int) $lt['id'] ?>"><?= esc($lt['leave_type']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Status</label>
                        <select id="mlaAddStatus" class="form-select form-select-sm">
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">From Date <span class="text-danger">*</span></label>
                        <input type="date" id="mlaAddFrom" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">To Date <span class="text-danger">*</span></label>
                        <input type="date" id="mlaAddTo" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Reason <span class="text-danger">*</span></label>
                        <textarea id="mlaAddReason" class="form-control form-control-sm" rows="2" placeholder="Enter leave reason..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn hr-btnbg btn-sm" id="btnMlaAddSubmit">Save Leave</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Leave Modal -->
<div class="modal fade" id="mlaEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header mla-modal-header py-2 px-3">
                <h5 class="modal-title fs-6">Edit Leave Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="mlaEditForm">
                <input type="hidden" id="mlaEditId" value="">
                <div class="modal-body p-3 row g-2">
                    <div class="col-12">
                        <div class="small text-muted">Employee: <strong class="text-dark" id="mlaEditEmpLabel">-</strong></div>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Leave Type <span class="text-danger">*</span></label>
                        <select id="mlaEditType" class="form-select form-select-sm" required>
                            <?php foreach (($leaveTypes ?? []) as $lt): ?>
                                <option value="<?= (int) $lt['id'] ?>"><?= esc($lt['leave_type']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">Status <span class="text-danger">*</span></label>
                        <select id="mlaEditStatus" class="form-select form-select-sm" required>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="rejected">Rejected</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">From Date <span class="text-danger">*</span></label>
                        <input type="date" id="mlaEditFrom" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-1">To Date <span class="text-danger">*</span></label>
                        <input type="date" id="mlaEditTo" class="form-control form-control-sm" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold mb-1">Remarks</label>
                        <textarea id="mlaEditRemarks" class="form-control form-control-sm" rows="2" placeholder="Optional remarks (required if Rejected)"></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn hr-btnbg btn-sm" id="btnMlaEditSubmit">Update Leave</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const token = localStorage.getItem('token') || '';
    function headers(isJson = true) {
        const h = { 'X-Requested-With': 'XMLHttpRequest' };
        if (token) h['Authorization'] = 'Bearer ' + token;
        if (isJson) h['Content-Type'] = 'application/json';
        return h;
    }
    function esc(v) {
        return String(v ?? '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
    }
    function toast(icon, title) {
        Swal.fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer: 2500, timerProgressBar: true });
    }
    function showModal(id) {
        const el = document.getElementById(id);
        if (el && window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(el).show();
    }
    function hideModal(id) {
        const el = document.getElementById(id);
        if (el && window.bootstrap && bootstrap.Modal) bootstrap.Modal.getOrCreateInstance(el).hide();
    }

    // 10 Sample Employees Dataset (for Sample Data mode)
    let sampleMode = false;
    let sampleRows = [
        { leave_id: 101, employee_id: 1, emp_code: 'EMP-001', employee_name: 'Aarti Dudhrejiya', department_name: 'Sales', present_days: 20, paid_leave: 2, unpaid_leave: 0, absent_days: 1, leave_dates: '04 Dec - 05 Dec', status: 'approved', leave_type_id: 1, leave_type_name: 'Casual Leave', start_date: '2026-12-04', end_date: '2026-12-05', reason: 'Family function', remarks: 'Approved by HR' },
        { leave_id: 102, employee_id: 2, emp_code: 'EMP-002', employee_name: 'Rohan Rana', department_name: 'HR', present_days: 22, paid_leave: 1, unpaid_leave: 0, absent_days: 0, leave_dates: '09 Dec', status: 'pending', leave_type_id: 2, leave_type_name: 'Sick Leave', start_date: '2026-12-09', end_date: '2026-12-09', reason: 'Fever and rest', remarks: '' },
        { leave_id: 103, employee_id: 3, emp_code: 'EMP-003', employee_name: 'Baraiya Jaydip', department_name: 'Finance', present_days: 19, paid_leave: 2, unpaid_leave: 1, absent_days: 1, leave_dates: '10 Dec - 12 Dec', status: 'pending', leave_type_id: 1, leave_type_name: 'Paid Leave', start_date: '2026-12-10', end_date: '2026-12-12', reason: 'Personal travel', remarks: '' },
        { leave_id: 104, employee_id: 4, emp_code: 'EMP-004', employee_name: 'Gohel Sanket', department_name: 'IT', present_days: 23, paid_leave: 0, unpaid_leave: 0, absent_days: 0, leave_dates: '-', status: 'none', leave_type_id: null, leave_type_name: '-', start_date: null, end_date: null, reason: '', remarks: '' },
        { leave_id: 105, employee_id: 5, emp_code: 'EMP-005', employee_name: 'Hardik Gohel', department_name: 'Operations', present_days: 18, paid_leave: 0, unpaid_leave: 2, absent_days: 2, leave_dates: '02 Dec - 03 Dec', status: 'rejected', leave_type_id: 3, leave_type_name: 'Unpaid Leave', start_date: '2026-12-02', end_date: '2026-12-03', reason: 'Urgent work', remarks: 'Month-end closing' },
        { leave_id: 106, employee_id: 6, emp_code: 'EMP-006', employee_name: 'Avnish Bosmiya', department_name: 'Sales', present_days: 21, paid_leave: 1, unpaid_leave: 0, absent_days: 1, leave_dates: '07 Dec', status: 'approved', leave_type_id: 1, leave_type_name: 'Casual Leave', start_date: '2026-12-07', end_date: '2026-12-07', reason: 'Medical checkup', remarks: 'Approved' },
        { leave_id: 107, employee_id: 7, emp_code: 'EMP-007', employee_name: 'Krunal Patel', department_name: 'IT', present_days: 20, paid_leave: 2, unpaid_leave: 0, absent_days: 1, leave_dates: '14 Dec - 15 Dec', status: 'pending', leave_type_id: 2, leave_type_name: 'Sick Leave', start_date: '2026-12-14', end_date: '2026-12-15', reason: 'Dental appointment', remarks: '' },
        { leave_id: 108, employee_id: 8, emp_code: 'EMP-008', employee_name: 'Amit Shah', department_name: 'Management', present_days: 22, paid_leave: 1, unpaid_leave: 0, absent_days: 0, leave_dates: '08 Dec', status: 'approved', leave_type_id: 1, leave_type_name: 'Paid Leave', start_date: '2026-12-08', end_date: '2026-12-08', reason: 'Bank work', remarks: 'Approved' },
        { leave_id: 109, employee_id: 9, emp_code: 'EMP-009', employee_name: 'Suraj Gupta', department_name: 'Sales', present_days: 19, paid_leave: 1, unpaid_leave: 1, absent_days: 2, leave_dates: '11 Dec - 12 Dec', status: 'pending', leave_type_id: 1, leave_type_name: 'Casual Leave', start_date: '2026-12-11', end_date: '2026-12-12', reason: 'Outstation visit', remarks: '' },
        { leave_id: 110, employee_id: 10, emp_code: 'EMP-010', employee_name: 'Priya Sharma', department_name: 'Design', present_days: 21, paid_leave: 2, unpaid_leave: 0, absent_days: 0, leave_dates: '03 Dec - 04 Dec', status: 'approved', leave_type_id: 1, leave_type_name: 'Casual Leave', start_date: '2026-12-03', end_date: '2026-12-04', reason: 'Personal leave', remarks: 'Approved' }
    ];

    let allRows = [];
    let sortKey = 'employee_name';
    let sortDir = 'asc';
    let currentPage = 1;
    let pageSize = 10;

    async function loadData() {
        const month = document.getElementById('mlaMonth').value;
        const deptId = document.getElementById('mlaDepartment').value;
        const search = document.getElementById('mlaSearch').value.trim();
        const status = document.getElementById('mlaStatus').value;

        if (sampleMode) {
            renderSampleFiltered(search, status);
            return;
        }

        const tbody = document.getElementById('mlaTbody');
        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">Loading records...</td></tr>';

        const params = new URLSearchParams({ month, department_id: deptId, search, status });
        try {
            const res = await fetch('/api/monthly-leave-absence/data?' + params.toString(), {
                headers: headers(false),
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-danger">' + esc(json.message || 'Failed to load data.') + '</td></tr>';
                return;
            }
            const d = json.data;
            allRows = d.rows || [];
            document.getElementById('kpiTotalEmps').textContent = d.summary.total_employees ?? 0;
            document.getElementById('kpiTotalLeaves').textContent = d.summary.total_leave_days ?? 0;
            document.getElementById('kpiTotalAbsent').textContent = d.summary.total_absent_days ?? 0;
            document.getElementById('kpiPendingReq').textContent = d.summary.pending_requests ?? 0;
            currentPage = 1;
            renderTable();
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-danger">Network error loading data.</td></tr>';
        }
    }

    function renderSampleFiltered(search, status) {
        const q = search.toLowerCase();
        allRows = sampleRows.filter(r => {
            if (status !== 'all' && r.status !== status) return false;
            if (q && !(`${r.emp_code} ${r.employee_name} ${r.department_name}`.toLowerCase().includes(q))) return false;
            return true;
        });
        document.getElementById('kpiTotalEmps').textContent = 10;
        document.getElementById('kpiTotalLeaves').textContent = allRows.reduce((s, r) => s + (r.status !== 'rejected' ? (r.paid_leave + r.unpaid_leave) : 0), 0);
        document.getElementById('kpiTotalAbsent').textContent = allRows.reduce((s, r) => s + r.absent_days, 0);
        document.getElementById('kpiPendingReq').textContent = allRows.filter(r => r.status === 'pending').length;
        currentPage = 1;
        renderTable();
    }

    function statusBadge(st) {
        if (st === 'approved') return '<span class="badge bg-success-subtle text-success border border-success-subtle">Approved</span>';
        if (st === 'pending') return '<span class="badge bg-warning-subtle text-warning border border-warning-subtle">Pending</span>';
        if (st === 'rejected') return '<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Rejected</span>';
        return '<span class="badge bg-light text-muted border">No Leave</span>';
    }

    function renderTable() {
        const sorted = [...allRows].sort((a, b) => {
            const av = a[sortKey] ?? '';
            const bv = b[sortKey] ?? '';
            if (typeof av === 'number' && typeof bv === 'number') {
                return sortDir === 'asc' ? av - bv : bv - av;
            }
            return sortDir === 'asc'
                ? String(av).localeCompare(String(bv))
                : String(bv).localeCompare(String(av));
        });

        const total = sorted.length;
        const totalPages = Math.max(1, Math.ceil(total / pageSize));
        if (currentPage > totalPages) currentPage = totalPages;
        const startIdx = (currentPage - 1) * pageSize;
        const pageRows = sorted.slice(startIdx, startIdx + pageSize);

        const tbody = document.getElementById('mlaTbody');
        if (!pageRows.length) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No records found</td></tr>';
            document.getElementById('mlaPageInfo').textContent = 'Showing 0 entries';
            document.getElementById('mlaPagination').innerHTML = '';
            return;
        }

        tbody.innerHTML = pageRows.map((r, i) => {
            const hasLeave = !!r.leave_id;
            const isPending = r.status === 'pending';
            const actions = `
                <div class="d-flex flex-nowrap gap-1">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-mla-view" data-emp-id="${r.employee_id}" data-emp-name="${esc(r.employee_name)}" title="View Details">
                        <i class="mdi mdi-eye"></i>
                    </button>
                    ${hasLeave ? `
                        <button type="button" class="btn btn-sm btn-outline-primary btn-mla-edit" data-leave-id="${r.leave_id}" title="Edit">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        ${isPending ? `
                            <button type="button" class="btn btn-sm btn-outline-success btn-mla-approve" data-leave-id="${r.leave_id}" title="Approve">
                                <i class="mdi mdi-check"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-warning btn-mla-reject" data-leave-id="${r.leave_id}" title="Reject">
                                <i class="mdi mdi-close"></i>
                            </button>
                        ` : ''}
                        <button type="button" class="btn btn-sm btn-outline-danger btn-mla-delete" data-leave-id="${r.leave_id}" title="Delete">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    ` : ''}
                </div>
            `;
            return `
                <tr>
                    <td><span class="badge bg-light text-dark border">${esc(r.emp_code)}</span></td>
                    <td class="fw-semibold">${esc(r.employee_name)}</td>
                    <td>${esc(r.department_name)}</td>
                    <td>${r.present_days}</td>
                    <td>${r.paid_leave}</td>
                    <td>${r.unpaid_leave}</td>
                    <td><span class="${r.absent_days > 0 ? 'text-danger fw-semibold' : ''}">${r.absent_days}</span></td>
                    <td class="mla-action-col">${actions}</td>
                </tr>
            `;
        }).join('');

        document.getElementById('mlaPageInfo').textContent = `Showing ${startIdx + 1} to ${Math.min(startIdx + pageSize, total)} of ${total} entries`;
        renderPagination(totalPages);
    }

    function renderPagination(totalPages) {
        const ul = document.getElementById('mlaPagination');
        let html = `<li class="page-item ${currentPage <= 1 ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${currentPage - 1}">Prev</a></li>`;
        for (let p = 1; p <= totalPages; p++) {
            html += `<li class="page-item ${p === currentPage ? 'active' : ''}"><a class="page-link" href="#" data-page="${p}">${p}</a></li>`;
        }
        html += `<li class="page-item ${currentPage >= totalPages ? 'disabled' : ''}"><a class="page-link" href="#" data-page="${currentPage + 1}">Next</a></li>`;
        ul.innerHTML = html;
    }

    document.getElementById('mlaPagination').addEventListener('click', (e) => {
        const a = e.target.closest('a[data-page]');
        if (!a) return;
        e.preventDefault();
        const p = parseInt(a.dataset.page, 10);
        const maxP = Math.max(1, Math.ceil(allRows.length / pageSize));
        if (p >= 1 && p <= maxP) {
            currentPage = p;
            renderTable();
        }
    });

    document.querySelectorAll('#mlaTable thead th[data-sort]').forEach(th => {
        th.addEventListener('click', () => {
            const k = th.dataset.sort;
            if (sortKey === k) sortDir = (sortDir === 'asc' ? 'desc' : 'asc');
            else { sortKey = k; sortDir = 'asc'; }
            renderTable();
        });
    });

    document.getElementById('mlaPageSize').addEventListener('change', function () {
        pageSize = parseInt(this.value || '10', 10);
        currentPage = 1;
        renderTable();
    });

    document.getElementById('btnMlaSearch').addEventListener('click', loadData);
    document.getElementById('btnMlaReset').addEventListener('click', () => {
        document.getElementById('mlaMonth').value = '<?= esc($defaultMonth ?? date('Y-m')) ?>';
        document.getElementById('mlaDepartment').value = '0';
        document.getElementById('mlaSearch').value = '';
        document.getElementById('mlaStatus').value = 'all';
        if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
    });

    document.getElementById('btnMlaSampleToggle').addEventListener('click', function () {
        sampleMode = !sampleMode;
        this.classList.toggle('is-active', sampleMode);
        if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
    });

    let activeViewEmpId = null;
    let activeViewEmpName = '';
    let activeViewLeaves = [];

    async function openViewDetailsModal(empId, empName) {
        activeViewEmpId = empId;
        activeViewEmpName = empName;
        document.getElementById('mlaViewTitle').textContent = `Attendance & Leave Details — ${empName}`;
        document.getElementById('mlaViewBody').innerHTML = '<div class="text-center py-4 text-muted">Loading...</div>';
        showModal('mlaViewModal');

        if (sampleMode) {
            const row = sampleRows.find(r => String(r.employee_id) === String(empId));
            document.getElementById('mlaViewBody').innerHTML = `
                <div class="mb-2"><strong>Department:</strong> ${esc(row?.department_name)} | <strong>Leave Reason:</strong> ${esc(row?.reason || 'N/A')} | <strong>Remarks:</strong> ${esc(row?.remarks || '-')}</div>
                <p class="text-muted small mb-0">Sample mode preview: Present ${row?.present_days} days, Paid Leave ${row?.paid_leave}, Unpaid Leave ${row?.unpaid_leave}, Absent ${row?.absent_days}.</p>
            `;
            return;
        }

        const res = await fetch(`/api/monthly-leave-absence/details/${empId}?month=${encodeURIComponent(document.getElementById('mlaMonth').value)}`, {
            headers: headers(false),
            credentials: 'same-origin'
        });
        const json = await res.json();
        const d = json.data || {};
        activeViewLeaves = d.leaves || [];

        const empInfo = d.employee || {};
        const timeline = d.timeline || [];
        const cntPresent = timeline.filter(t => String(t.status || '').startsWith('Present')).length;
        const cntAbsent = timeline.filter(t => String(t.status || '') === 'Absent').length;
        const cntLeave = timeline.filter(t => String(t.status || '').startsWith('Leave')).length;
        const cntPending = activeViewLeaves.filter(l => String(l.status || '').toLowerCase() === 'pending').length;

        const leavesHtml = activeViewLeaves.length
            ? activeViewLeaves.map(l => {
                const st = String(l.status || 'pending').toLowerCase();
                const isPend = (st === 'pending');
                return `
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-2 mb-2 rounded border bg-white">
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="fw-bold text-dark small">${esc(l.leave_type_name || 'Leave')}</span>
                                <span class="badge bg-light text-dark border">${esc(l.start_date)} &rarr; ${esc(l.end_date)} (${l.no_of_day || 1}d)</span>
                                ${statusBadge(st)}
                            </div>
                            <div class="text-muted mt-1" style="font-size: 12px;">
                                Reason: ${esc(l.reason || '-')}
                                ${(l.remarks || l.rejection_reason) ? ` &bull; <span class="text-danger">Remarks: ${esc(l.remarks || l.rejection_reason)}</span>` : ''}
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-outline-primary mla-icon-btn btn-mla-edit" data-leave-id="${l.id}" data-from-view="1" title="Edit"><i class="mdi mdi-pencil"></i></button>
                            ${isPend ? `
                                <button type="button" class="btn btn-sm btn-outline-success mla-icon-btn btn-mla-approve" data-leave-id="${l.id}" title="Approve"><i class="mdi mdi-check"></i></button>
                                <button type="button" class="btn btn-sm btn-outline-warning mla-icon-btn btn-mla-reject" data-leave-id="${l.id}" title="Reject"><i class="mdi mdi-close"></i></button>
                            ` : ''}
                            <button type="button" class="btn btn-sm btn-outline-danger mla-icon-btn btn-mla-delete" data-leave-id="${l.id}" title="Delete"><i class="mdi mdi-trash-can-outline"></i></button>
                        </div>
                    </div>
                `;
            }).join('')
            : '<div class="p-3 text-center text-muted small border rounded bg-light mb-3">No leave requests this month.</div>';

        const renderTimelineRows = (filterMode = 'all') => {
            const list = timeline.filter(t => {
                const st = String(t.status || '');
                if (filterMode === 'absent') return st === 'Absent';
                if (filterMode === 'leave') return st.startsWith('Leave');
                if (filterMode === 'present') return st.startsWith('Present');
                return true;
            });
            if (!list.length) {
                return '<tr><td colspan="5" class="text-center py-3 text-muted small">No matching days found.</td></tr>';
            }
            return list.map(t => {
                const st = String(t.status || '');
                let pill = `<span class="badge bg-light text-muted border">${esc(st)}</span>`;
                if (st.startsWith('Present')) pill = `<span class="badge bg-success-subtle text-success border border-success-subtle">${esc(st)}</span>`;
                else if (st === 'Absent') pill = `<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Absent</span>`;
                else if (st.startsWith('Leave')) pill = `<span class="badge bg-primary-subtle text-primary border border-primary-subtle">${esc(st)}</span>`;
                return `<tr><td class="small fw-semibold">${esc(t.day_label)}</td><td class="small">${pill}</td><td class="small">${esc(t.check_in)}</td><td class="small">${esc(t.check_out)}</td><td class="small text-muted">${esc(t.reason || '-')}</td></tr>`;
            }).join('');
        };

        document.getElementById('mlaViewBody').innerHTML = `
            <div class="row g-2 mb-3">
                <div class="col-3"><div class="mla-stat-mini"><div class="val text-success">${cntPresent}</div><div class="lbl">Present</div></div></div>
                <div class="col-3"><div class="mla-stat-mini"><div class="val text-primary">${cntLeave}</div><div class="lbl">Leave Days</div></div></div>
                <div class="col-3"><div class="mla-stat-mini"><div class="val text-danger">${cntAbsent}</div><div class="lbl">Absent</div></div></div>
                <div class="col-3"><div class="mla-stat-mini"><div class="val text-warning">${cntPending}</div><div class="lbl">Pending</div></div></div>
            </div>
            <h6 class="fw-bold small mb-2 text-dark">Leave Requests &amp; Reasons (${activeViewLeaves.length})</h6>
            <div class="mb-3">${leavesHtml}</div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h6 class="fw-bold small mb-0 text-dark">Date-wise Attendance &amp; Absence</h6>
                <div class="mla-filter-tabs" role="group" id="mlaTimelineFilterGroup">
                    <button type="button" class="mla-filter-tab active" data-tfilter="all">All</button>
                    <button type="button" class="mla-filter-tab" data-tfilter="absent">Absent (${cntAbsent})</button>
                    <button type="button" class="mla-filter-tab" data-tfilter="leave">Leave (${cntLeave})</button>
                    <button type="button" class="mla-filter-tab" data-tfilter="present">Present (${cntPresent})</button>
                </div>
            </div>
            <div class="table-responsive border rounded" style="max-height: 260px;">
                <table class="table table-sm table-hover align-middle mb-0">
                    <thead><tr><th>Date</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Leave Reason</th></tr></thead>
                    <tbody id="mlaViewTimelineTbody">${renderTimelineRows('all')}</tbody>
                </table>
            </div>
        `;

        document.querySelectorAll('#mlaTimelineFilterGroup .mla-filter-tab').forEach(btn => {
            btn.addEventListener('click', function () {
                document.querySelectorAll('#mlaTimelineFilterGroup .mla-filter-tab').forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                document.getElementById('mlaViewTimelineTbody').innerHTML = renderTimelineRows(this.dataset.tfilter);
            });
        });
    }

    async function handleLeaveActionClick(e) {
        const viewBtn = e.target.closest('.btn-mla-view');
        const editBtn = e.target.closest('.btn-mla-edit');
        const appBtn  = e.target.closest('.btn-mla-approve');
        const rejBtn  = e.target.closest('.btn-mla-reject');
        const delBtn  = e.target.closest('.btn-mla-delete');

        if (viewBtn) {
            openViewDetailsModal(viewBtn.dataset.empId, viewBtn.dataset.empName);
        } else if (editBtn) {
            const lid = parseInt(editBtn.dataset.leaveId, 10);
            const fromView = editBtn.dataset.fromView === '1';
            const lvObj = fromView ? activeViewLeaves.find(r => parseInt(r.id || 0, 10) === lid) : allRows.find(r => parseInt(r.leave_id || 0, 10) === lid);
            if (!lvObj) return;
            document.getElementById('mlaEditId').value = lid;
            document.getElementById('mlaEditEmpLabel').textContent = fromView ? activeViewEmpName : lvObj.employee_name;
            document.getElementById('mlaEditType').value = (fromView ? lvObj.leave_id : lvObj.leave_type_id) || '';
            document.getElementById('mlaEditStatus').value = String(lvObj.status || 'pending').toLowerCase();
            document.getElementById('mlaEditFrom').value = String(lvObj.start_date || '').slice(0, 10);
            document.getElementById('mlaEditTo').value = String(lvObj.end_date || '').slice(0, 10);
            document.getElementById('mlaEditRemarks').value = lvObj.remarks || lvObj.rejection_reason || '';
            showModal('mlaEditModal');
        } else if (appBtn) {
            const lid = parseInt(appBtn.dataset.leaveId, 10);
            if (sampleMode) {
                const r = sampleRows.find(x => x.leave_id === lid);
                if (r) r.status = 'approved';
                toast('success', 'Leave request approved.');
                if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
                return;
            }
            const res = await fetch(`/api/monthly-leave-absence/approve/${lid}`, { method: 'POST', headers: headers(false), credentials: 'same-origin' });
            const json = await res.json();
            if (res.ok && json.status === 'success') {
                toast('success', json.message);
                if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
                if (document.getElementById('mlaViewModal').classList.contains('show') && activeViewEmpId) {
                    openViewDetailsModal(activeViewEmpId, activeViewEmpName);
                }
            } else toast('error', json.message || 'Failed to approve.');
        } else if (rejBtn) {
            const lid = parseInt(rejBtn.dataset.leaveId, 10);
            const ask = await Swal.fire({
                title: 'Reject Leave Request',
                input: 'textarea',
                inputLabel: 'Rejection Reason (Required)',
                inputPlaceholder: 'Enter reason for rejection...',
                showCancelButton: true,
                confirmButtonText: 'Reject',
                confirmButtonColor: '#dc3545',
                inputValidator: (v) => !v || !v.trim() ? 'Rejection reason is required!' : null
            });
            if (!ask.isConfirmed) return;
            if (sampleMode) {
                const r = sampleRows.find(x => x.leave_id === lid);
                if (r) { r.status = 'rejected'; r.remarks = ask.value.trim(); }
                toast('success', 'Leave request rejected.');
                if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
                return;
            }
            const res = await fetch(`/api/monthly-leave-absence/reject/${lid}`, {
                method: 'POST',
                headers: headers(true),
                credentials: 'same-origin',
                body: JSON.stringify({ reason: ask.value.trim() })
            });
            const json = await res.json();
            if (res.ok && json.status === 'success') {
                toast('success', json.message);
                if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
                if (document.getElementById('mlaViewModal').classList.contains('show') && activeViewEmpId) {
                    openViewDetailsModal(activeViewEmpId, activeViewEmpName);
                }
            } else toast('error', json.message || 'Failed to reject.');
        } else if (delBtn) {
            const lid = parseInt(delBtn.dataset.leaveId, 10);
            const ask = await Swal.fire({
                icon: 'warning',
                title: 'Delete Leave Record?',
                text: 'Are you sure you want to delete this leave record?',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                confirmButtonColor: '#dc3545',
            });
            if (!ask.isConfirmed) return;
            if (sampleMode) {
                sampleRows = sampleRows.filter(x => x.leave_id !== lid);
                toast('success', 'Leave record deleted.');
                if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
                return;
            }
            const res = await fetch(`/api/monthly-leave-absence/delete/${lid}`, { method: 'DELETE', headers: headers(false), credentials: 'same-origin' });
            const json = await res.json();
            if (res.ok && json.status === 'success') {
                toast('success', json.message);
                if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
                if (document.getElementById('mlaViewModal').classList.contains('show') && activeViewEmpId) {
                    openViewDetailsModal(activeViewEmpId, activeViewEmpName);
                }
            } else toast('error', json.message || 'Failed to delete.');
        }
    }

    document.getElementById('mlaTbody').addEventListener('click', handleLeaveActionClick);
    document.getElementById('mlaViewBody').addEventListener('click', handleLeaveActionClick);

    // Add Leave Submit
    document.getElementById('btnMlaOpenAdd').addEventListener('click', () => {
        document.getElementById('mlaAddForm').reset();
        showModal('mlaAddModal');
    });

    document.getElementById('mlaAddForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const fromDate = document.getElementById('mlaAddFrom').value;
        const toDate   = document.getElementById('mlaAddTo').value;
        if (toDate < fromDate) {
            toast('error', 'To date cannot be earlier than From date.');
            return;
        }
        const payload = {
            employee_id: document.getElementById('mlaAddEmp').value,
            leave_type_id: document.getElementById('mlaAddType').value,
            from_date: fromDate,
            to_date: toDate,
            status: document.getElementById('mlaAddStatus').value,
            reason: document.getElementById('mlaAddReason').value.trim(),
        };
        const res = await fetch('/api/monthly-leave-absence/store', {
            method: 'POST',
            headers: headers(true),
            credentials: 'same-origin',
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (res.ok && json.status === 'success') {
            toast('success', json.message);
            hideModal('mlaAddModal');
            if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
        } else {
            toast('error', json.message || 'Failed to add leave.');
        }
    });

    // Edit Leave Submit
    document.getElementById('mlaEditForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const lid = document.getElementById('mlaEditId').value;
        const fromDate = document.getElementById('mlaEditFrom').value;
        const toDate   = document.getElementById('mlaEditTo').value;
        const status   = document.getElementById('mlaEditStatus').value;
        const remarks  = document.getElementById('mlaEditRemarks').value.trim();

        if (toDate < fromDate) {
            toast('error', 'To date cannot be earlier than From date.');
            return;
        }
        if (status === 'rejected' && !remarks) {
            toast('error', 'Remarks are required when status is Rejected.');
            return;
        }
        const res = await fetch(`/api/monthly-leave-absence/update/${lid}`, {
            method: 'POST',
            headers: headers(true),
            credentials: 'same-origin',
            body: JSON.stringify({
                leave_type_id: document.getElementById('mlaEditType').value,
                from_date: fromDate,
                to_date: toDate,
                status: status,
                remarks: remarks
            })
        });
        const json = await res.json();
        if (res.ok && json.status === 'success') {
            toast('success', json.message);
            hideModal('mlaEditModal');
            if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
            if (document.getElementById('mlaViewModal').classList.contains('show') && activeViewEmpId) {
                openViewDetailsModal(activeViewEmpId, activeViewEmpName);
            }
        } else {
            toast('error', json.message || 'Failed to update leave.');
        }
    });

    // Export Excel / PDF / Print
    document.getElementById('btnMlaExportExcel').addEventListener('click', () => {
        const params = new URLSearchParams({
            month: document.getElementById('mlaMonth').value,
            department_id: document.getElementById('mlaDepartment').value,
            search: document.getElementById('mlaSearch').value.trim(),
            status: document.getElementById('mlaStatus').value,
        });
        window.location.href = '/api/monthly-leave-absence/export-excel?' + params.toString();
    });
    document.getElementById('btnMlaExportPdf').addEventListener('click', () => window.print());
    document.getElementById('btnMlaPrint').addEventListener('click', () => window.print());

    if (window.jQuery && $.fn.select2) {
        $('#mlaDepartment, #mlaStatus').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        $('#mlaAddEmp, #mlaAddType, #mlaAddStatus, #mlaEditType, #mlaEditStatus').each(function () {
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

    loadData();
});
</script>
<?= $this->endSection() ?>
