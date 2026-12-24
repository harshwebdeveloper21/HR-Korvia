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
    .lg-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(15, 61, 46, 0.08);
    }
    .lg-table thead th {
        background-color: #0f3d2e !important;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 13px;
        white-space: nowrap;
        border-color: #0f3d2e !important;
    }
    .lg-chip {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 600;
        background: #eaf4ef;
        color: #0f3d2e;
        border: 1px solid #cde4d8;
        margin: 2px 4px 2px 0;
        white-space: nowrap;
    }
    .lg-chip-sub {
        font-weight: 500;
        opacity: 0.75;
        font-size: 10.5px;
    }
    .lg-modal-header {
        background-color: #0f3d2e;
        color: #ffffff;
    }
    .lg-modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
    .lg-multi-box {
        border: 1px solid #d9dee3;
        border-radius: 8px;
        max-height: 145px;
        overflow-y: auto;
        padding: 8px 10px;
        background: #fff;
    }
    .lg-multi-box label {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 13px;
        padding: 3px 0;
        cursor: pointer;
        margin-bottom: 0;
    }
    .lg-item-row td {
        vertical-align: middle;
    }
    .swal2-container {
        z-index: 20000 !important;
    }
    #leaveGroupModal .modal-dialog {
        max-width: 840px;
        margin: 1.25rem auto;
    }
    #assignEmployeesModal .modal-dialog {
        max-width: 880px;
        margin: 1.25rem auto;
    }
    #viewEmployeesModal .modal-dialog {
        max-width: 860px;
        width: 95%;
        margin: 1.5rem auto;
    }
    #viewEmployeesModal .lg-table thead th {
        position: sticky;
        top: 0;
        z-index: 2;
    }
    .lg-step-tabs {
        display: inline-flex;
        background: #f1f5f3;
        padding: 4px;
        border-radius: 10px;
        gap: 4px;
        margin-bottom: 14px;
    }
    .lg-step-tab {
        border: 0;
        background: transparent;
        color: #4b5563;
        font-size: 13px;
        font-weight: 600;
        padding: 6px 14px;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .lg-step-tab.active {
        background: #0f3d2e;
        color: #ffffff;
    }
    /* Crisp centered Carry Forward toggle switch */
    .lg-switch {
        position: relative;
        display: inline-block;
        width: 42px;
        height: 22px;
        margin: 0;
        vertical-align: middle;
        cursor: pointer;
    }
    .lg-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }
    .lg-switch-slider {
        position: absolute;
        inset: 0;
        background-color: #cbd5e1;
        border-radius: 999px;
        transition: background-color 0.2s ease;
    }
    .lg-switch-slider:before {
        content: "";
        position: absolute;
        height: 16px;
        width: 16px;
        left: 3px;
        top: 3px;
        background-color: #ffffff;
        border-radius: 50%;
        box-shadow: 0 1px 3px rgba(0,0,0,0.22);
        transition: transform 0.2s ease;
    }
    .lg-switch input:checked + .lg-switch-slider {
        background-color: #0f3d2e;
    }
    .lg-switch input:checked + .lg-switch-slider:before {
        transform: translateX(20px);
    }
    .lg-btn-remove {
        width: 32px;
        height: 32px;
        padding: 0 !important;
        border-radius: 8px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
    }
    .lg-emp-count-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 12px;
        border-radius: 999px;
        background: #eaf4ef;
        color: #0f3d2e;
        border: 1px solid #cde4d8;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .lg-emp-count-pill:hover {
        background: #0f3d2e;
        color: #ffffff;
        border-color: #0f3d2e;
    }
    @media (max-width: 767.98px) {
        .lg-header-actions {
            width: 100%;
            margin-top: 10px;
        }
        .lg-header-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin stretch-card">
        <div class="card lg-card">
            <div class="card-body">
                <div class="d-md-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="card-title mb-1">Leave Groups</h4>
                        <p class="text-muted mb-0" style="font-size: 13px;">Configure leave policy groups and assign them to employees by branch &amp; department.</p>
                    </div>
                    <?php if (!empty($canManageGroup)): ?>
                        <div class="lg-header-actions">
                            <button type="button" id="btnOpenCreateGroup" class="btn hr-btnbg text-nowrap">
                                <i class="mdi mdi-plus me-1"></i> Create Leave Group
                            </button>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Filters -->
                <div class="row g-2 mb-3 align-items-center">
                    <div class="col-md-5">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text bg-white"><i class="mdi mdi-magnify"></i></span>
                            <input type="text" id="lgSearchInput" class="form-control" placeholder="Search leave group by name or description...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <select id="lgStatusFilter" class="form-select form-select-sm">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <button type="button" id="btnRefreshGroups" class="btn btn-outline-secondary d-inline-flex align-items-center" style="padding: 8px 14px; font-size: 13px;">
                            <i class="mdi mdi-refresh me-1"></i> Refresh
                        </button>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle lg-table" id="leaveGroupsTable">
                        <thead>
                            <tr>
                                <th style="width: 55px;">No.</th>
                                <th>Group Name</th>
                                <th>Leave Types</th>
                                <th style="width: 120px;">Total Leaves</th>
                                <th style="width: 140px;">Total Employees</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 240px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="leaveGroupsTbody">
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Loading leave groups...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Create / Edit Leave Group Modal -->
<div class="modal fade" id="leaveGroupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header lg-modal-header py-2 px-3">
                <h5 class="modal-title fs-6" id="leaveGroupModalTitle">Create Leave Group</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <form id="leaveGroupForm">
                    <input type="hidden" id="lgEditId" value="">
                    <input type="hidden" id="lgEditEmpCount" value="0">

                    <div id="lgModalTabsBar" class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                        <div class="lg-step-tabs mb-0">
                            <button type="button" class="lg-step-tab active" id="lgTabPolicyBtn" data-lg-tab="policy">
                                1. Policy &amp; Leave Types
                            </button>
                            <button type="button" class="lg-step-tab" id="lgTabEmployeesBtn" data-lg-tab="employees">
                                2. Select Employees <span class="badge bg-light text-dark ms-1" id="lgCreateSelectedCount">0</span>
                            </button>
                        </div>
                    </div>

                    <div id="lgPanelPolicy">
                        <div class="row g-2 mb-3">
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small mb-1">Group Name <span class="text-danger">*</span></label>
                                <input type="text" id="lgName" class="form-control form-control-sm" placeholder="e.g. Staff Leave Policy" required>
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold small mb-1">Description</label>
                                <input type="text" id="lgDescription" class="form-control form-control-sm" placeholder="Optional policy description">
                            </div>
                            <div class="col-md-2">
                                <label class="form-label fw-semibold small mb-1">Status</label>
                                <select id="lgStatus" class="form-select form-select-sm">
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="mb-0 fw-bold text-dark small">Leave Types &amp; Quotas</h6>
                            <button type="button" id="btnAddGroupItemRow" class="btn btn-sm hr-btnbg py-1 px-2">
                                <i class="mdi mdi-plus me-1"></i> Add Leave Type
                            </button>
                        </div>

                        <div class="table-responsive border rounded">
                            <table class="table table-bordered table-sm align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 180px;">Leave Type <span class="text-danger">*</span></th>
                                        <th style="width: 100px;">Days <span class="text-danger">*</span></th>
                                        <th style="width: 120px;">Allocation</th>
                                        <th style="width: 105px;" class="text-center">Carry Fwd</th>
                                        <th style="width: 110px;">Max Carry</th>
                                        <th style="width: 55px;" class="text-center">Del</th>
                                    </tr>
                                </thead>
                                <tbody id="lgItemsTbody"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Multi-Select Employees During Create -->
                    <div id="lgCreateAssignSection" style="display: none;">
                        <div class="row g-2 mb-2">
                            <div class="col-md-3">
                                <select id="lgCreateBranchFilter" class="form-select form-select-sm" <?= !empty($branchLocked) ? 'disabled' : '' ?>>
                                    <?php if (empty($branchLocked)): ?>
                                        <option value="">All Branches</option>
                                    <?php endif; ?>
                                    <?php foreach (($branches ?? []) as $br): ?>
                                        <option value="<?= (int) $br['id'] ?>" <?= (!empty($selectedBranch) && (int) $selectedBranch === (int) $br['id']) ? 'selected' : '' ?>><?= esc($br['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <select id="lgCreateDeptFilter" class="form-select form-select-sm">
                                    <option value="">All Departments</option>
                                    <?php foreach (($departments ?? []) as $dp): ?>
                                        <option value="<?= (int) $dp['id'] ?>" data-branch="<?= (int) ($dp['branch_id'] ?? 0) ?>"><?= esc($dp['department_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" id="lgCreateEmpSearch" class="form-control form-control-sm" placeholder="Search name or code...">
                            </div>
                            <div class="col-md-3">
                                <input type="date" id="lgCreateEffectiveFrom" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>" title="Effective From">
                            </div>
                        </div>
                        <div class="table-responsive border rounded" style="max-height: 240px;">
                            <table class="table table-sm table-hover align-middle lg-table mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 38px;" class="text-center">
                                            <input type="checkbox" id="lgCreateSelectAll">
                                        </th>
                                        <th>Emp Code</th>
                                        <th>Name</th>
                                        <th>Branch</th>
                                        <th>Department</th>
                                        <th>Current Group</th>
                                    </tr>
                                </thead>
                                <tbody id="lgCreateEmpsTbody">
                                    <tr><td colspan="6" class="text-center py-3 text-muted">Loading employees...</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer py-2 px-3">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="btnSaveLeaveGroup" class="btn hr-btnbg btn-sm px-3">
                    <i class="mdi mdi-content-save me-1"></i> Save Leave Group
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Assign Employees Modal -->
<div class="modal fade" id="assignEmployeesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header lg-modal-header">
                <h5 class="modal-title" id="assignModalTitle">Assign Employees to Leave Group</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="assignGroupId" value="">
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Branches (Multi-select)</label>
                        <div class="lg-multi-box" id="assignBranchBox">
                            <?php if (empty($branchLocked)): ?>
                                <label class="fw-semibold border-bottom pb-1 mb-1">
                                    <input type="checkbox" id="assignBranchAll" <?= empty($selectedBranch) ? 'checked' : '' ?>> All Branches
                                </label>
                            <?php endif; ?>
                            <?php foreach (($branches ?? []) as $br): ?>
                                <label>
                                    <input type="checkbox" class="assign-branch-cb" value="<?= (int) $br['id'] ?>"
                                        <?= (!empty($selectedBranch) && (int) $selectedBranch === (int) $br['id']) ? 'checked' : '' ?>
                                        <?= !empty($branchLocked) ? 'disabled' : '' ?>>
                                    <?= esc($br['name']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Departments (Multi-select)</label>
                        <div class="lg-multi-box" id="assignDeptBox">
                            <label class="fw-semibold border-bottom pb-1 mb-1">
                                <input type="checkbox" id="assignDeptAll" checked> All Departments
                            </label>
                            <?php foreach (($departments ?? []) as $dp): ?>
                                <label class="assign-dept-item" data-branch="<?= (int) ($dp['branch_id'] ?? 0) ?>">
                                    <input type="checkbox" class="assign-dept-cb" value="<?= (int) $dp['id'] ?>">
                                    <?= esc($dp['department_name']) ?>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex flex-column justify-content-start">
                        <div>
                            <label class="form-label fw-semibold">Effective From <span class="text-danger">*</span></label>
                            <input type="date" id="assignEffectiveFrom" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="mt-2">
                            <button type="button" id="btnFilterAssignEmps" class="btn hr-btnbg w-100">
                                <i class="mdi mdi-account-search me-1"></i> Fetch Employees
                            </button>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small" id="assignEmpSummary">Select branches/departments and click Filter Employees.</span>
                    <input type="text" id="assignQuickSearch" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Quick filter by name or code...">
                </div>

                <div class="table-responsive" style="max-height: 340px;">
                    <table class="table table-sm table-hover align-middle lg-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 40px;" class="text-center">
                                    <input type="checkbox" id="assignSelectAll">
                                </th>
                                <th>Emp Code</th>
                                <th>Name</th>
                                <th>Branch</th>
                                <th>Department</th>
                                <th>Current Leave Group</th>
                            </tr>
                        </thead>
                        <tbody id="assignEmpsTbody">
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Loading employees...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" id="btnSubmitAssign" class="btn hr-btnbg">
                    <i class="mdi mdi-account-check me-1"></i> Assign Selected Employees
                </button>
            </div>
        </div>
    </div>
</div>

<!-- View Assigned Employees Modal -->
<div class="modal fade" id="viewEmployeesModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header lg-modal-header py-2 px-3">
                <h5 class="modal-title fs-6" id="viewEmpsModalTitle">Assigned Employees</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="viewEmpsGroupId" value="">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" id="viewEmpsCountBadge">0 Employees</span>
                    <input type="text" id="viewEmpsSearch" class="form-control form-control-sm" style="max-width: 250px;" placeholder="Search name, code, branch...">
                </div>
                <div class="table-responsive border rounded" style="max-height: 390px;">
                    <table class="table table-sm table-hover align-middle lg-table mb-0">
                        <thead>
                            <tr>
                                <th style="width: 95px;">Emp Code</th>
                                <th>Name</th>
                                <th>Branch</th>
                                <th>Department</th>
                                <th style="width: 115px;">Effective From</th>
                                <th style="width: 70px;" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="viewEmpsTbody">
                            <tr><td colspan="6" class="text-center py-3 text-muted">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer py-2 px-3">
                <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canManageGroup = <?= !empty($canManageGroup) ? 'true' : 'false' ?>;
    const leaveTypesCatalog = <?= json_encode($leaveTypes ?? []) ?>;
    const token = localStorage.getItem('token') || '';

    function apiHeaders(isJson = true) {
        const h = { 'X-Requested-With': 'XMLHttpRequest' };
        if (token) h['Authorization'] = 'Bearer ' + token;
        if (isJson) h['Content-Type'] = 'application/json';
        return h;
    }

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
    }

    function toast(icon, title) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: icon,
            title: title,
            showConfirmButton: false,
            timer: 2600,
            timerProgressBar: true
        });
    }

    function shortCode(item) {
        if (item.short_name && item.short_name.trim() !== '') return item.short_name.trim().toUpperCase();
        const words = String(item.leave_type || 'LT').trim().split(/\s+/);
        return words.map(w => w[0] || '').join('').toUpperCase().slice(0, 3);
    }

    let groupsCache = [];

    async function loadGroups() {
        const search = document.getElementById('lgSearchInput').value.trim();
        const status = document.getElementById('lgStatusFilter').value;
        const params = new URLSearchParams();
        if (search) params.set('search', search);
        if (status) params.set('status', status);

        const tbody = document.getElementById('leaveGroupsTbody');
        tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">Loading leave groups...</td></tr>';

        try {
            const res = await fetch('/api/leave-groups?' + params.toString(), {
                headers: apiHeaders(false),
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-danger">' + esc(json.message || 'Failed to load leave groups.') + '</td></tr>';
                return;
            }
            groupsCache = json.data || [];
            renderGroupsTable();
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-danger">Error loading leave groups.</td></tr>';
        }
    }

    function renderGroupsTable() {
        const tbody = document.getElementById('leaveGroupsTbody');
        if (!groupsCache.length) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">No Leave Groups found. Click "Create Leave Group" to add one.</td></tr>';
            return;
        }

        tbody.innerHTML = groupsCache.map((g, idx) => {
            const items = g.items || [];
            const chips = items.map(it => {
                const days = parseFloat(it.total_days || 0);
                const daysTxt = Number.isInteger(days) ? days : days.toFixed(1);
                const allocTxt = (it.allocation_type === 'monthly') ? '/mo' : '';
                return `<span class="lg-chip" title="${esc(it.leave_type)}: ${daysTxt} days (${esc(it.allocation_type)})">${esc(shortCode(it))} ${daysTxt}<span class="lg-chip-sub">${allocTxt}</span></span>`;
            }).join('');

            const totalLeaves = items.reduce((sum, it) => sum + (parseFloat(it.total_days || 0) || 0), 0);
            const totalLeavesTxt = Number.isInteger(totalLeaves) ? totalLeaves : totalLeaves.toFixed(1);

            const statusBadge = g.status === 'active'
                ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>'
                : '<span class="badge bg-secondary-subtle text-secondary border">Inactive</span>';

            return `
                <tr>
                    <td>${idx + 1}</td>
                    <td>
                        <div class="fw-semibold text-dark">${esc(g.name)}</div>
                        ${g.description ? `<div class="text-muted small">${esc(g.description)}</div>` : ''}
                    </td>
                    <td>${chips || '<span class="text-muted small">No leave types</span>'}</td>
                    <td>
                        <span class="badge bg-light text-dark border fw-semibold px-2 py-1">${totalLeavesTxt} ${totalLeaves === 1 ? 'Day' : 'Days'}</span>
                    </td>
                    <td>
                        <button type="button" class="lg-emp-count-pill btn-view-emps" data-id="${g.id}" data-name="${esc(g.name)}" title="View Assigned Employees">
                            <i class="mdi mdi-account-group"></i>
                            <span>${parseInt(g.employee_count || 0, 10)}</span>
                        </button>
                    </td>
                    <td>${statusBadge}</td>
                    <td>
                        <div class="d-flex flex-nowrap align-items-center gap-1">
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-view-emps" data-id="${g.id}" data-name="${esc(g.name)}" title="View Employees">
                                <i class="mdi mdi-eye"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-primary btn-assign-emps" data-id="${g.id}" data-name="${esc(g.name)}" title="Assign Employees">
                                <i class="mdi mdi-account-plus"></i> Assign Employees
                            </button>
                            ${canManageGroup ? `
                                <button type="button" class="btn btn-sm btn-outline-dark btn-edit-group" data-id="${g.id}" title="Edit Group">
                                    <i class="mdi mdi-pencil"></i> Edit
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-group" data-id="${g.id}" data-name="${esc(g.name)}" title="Delete Group">
                                    <i class="mdi mdi-delete"></i> Delete
                                </button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    }

    // Group Item Row Builder
    function buildItemRow(item = {}) {
        const tr = document.createElement('tr');
        tr.className = 'lg-item-row';

        const optionsHtml = '<option value="">Select Leave Type</option>' + leaveTypesCatalog.map(lt => {
            const sel = (parseInt(item.leave_type_id || 0, 10) === parseInt(lt.id, 10)) ? 'selected' : '';
            return `<option value="${lt.id}" ${sel}>${esc(lt.leave_type)}${lt.short_name ? ' (' + esc(lt.short_name) + ')' : ''}</option>`;
        }).join('');

        const carryChecked = parseInt(item.carry_forward || 0, 10) === 1 ? 'checked' : '';
        const maxCarryVal = item.max_carry_forward_days ?? 0;
        const allocType = item.allocation_type || 'yearly';

        tr.innerHTML = `
            <td>
                <select class="form-select form-select-sm lg-item-type">${optionsHtml}</select>
            </td>
            <td>
                <input type="number" step="0.5" min="0.5" class="form-control form-control-sm lg-item-days" value="${esc(item.total_days ?? '')}" placeholder="12">
            </td>
            <td>
                <select class="form-select form-select-sm lg-item-alloc">
                    <option value="yearly" ${allocType === 'yearly' ? 'selected' : ''}>Yearly</option>
                    <option value="monthly" ${allocType === 'monthly' ? 'selected' : ''}>Monthly</option>
                </select>
            </td>
            <td class="text-center">
                <label class="lg-switch" title="Allow Carry Forward">
                    <input class="lg-item-carry" type="checkbox" ${carryChecked}>
                    <span class="lg-switch-slider"></span>
                </label>
            </td>
            <td>
                <input type="number" step="0.5" min="0" class="form-control form-control-sm lg-item-maxcarry" value="${esc(maxCarryVal)}" ${carryChecked ? '' : 'disabled'}>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger lg-btn-remove btn-remove-item" title="Remove">
                    <i class="mdi mdi-trash-can-outline fs-6"></i>
                </button>
            </td>
        `;

        const carryCb = tr.querySelector('.lg-item-carry');
        const maxCarryInput = tr.querySelector('.lg-item-maxcarry');
        carryCb.addEventListener('change', () => {
            maxCarryInput.disabled = !carryCb.checked;
            if (!carryCb.checked) maxCarryInput.value = '0';
        });
        if (window.jQuery && $.fn.select2) {
            setTimeout(() => {
                const $modal = $(tr).closest('.modal');
                $(tr).find('.lg-item-type, .lg-item-alloc').each(function () {
                    $(this).select2({
                        width: '100%',
                        dropdownParent: $modal.length ? $modal : $(document.body),
                        minimumResultsForSearch: 8,
                        language: { noResults: function () { return 'No results found'; } }
                    }).on('select2:select', function () {
                        this.dispatchEvent(new Event('change'));
                    });
                });
            }, 0);
        }
        tr.querySelector('.btn-remove-item').addEventListener('click', () => {
            tr.remove();
        });

        document.getElementById('lgItemsTbody').appendChild(tr);
    }

    function showModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        } else if (window.jQuery) {
            window.jQuery(el).modal('show');
        }
    }

    function hideModal(id) {
        const el = document.getElementById(id);
        if (!el) return;
        if (window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        } else if (window.jQuery) {
            window.jQuery(el).modal('hide');
        }
    }

    let createEmployeesCache = [];
    const createSelectedEmpIds = new Set();

    function updateCreateSelectedBadge() {
        const el = document.getElementById('lgCreateSelectedCount');
        if (el) el.textContent = String(createSelectedEmpIds.size);
    }

    function switchLgModalTab(tab) {
        const policyPanel = document.getElementById('lgPanelPolicy');
        const empPanel = document.getElementById('lgCreateAssignSection');
        const tabPolicyBtn = document.getElementById('lgTabPolicyBtn');
        const tabEmpBtn = document.getElementById('lgTabEmployeesBtn');
        if (!policyPanel || !empPanel) return;

        if (tab === 'employees') {
            policyPanel.style.display = 'none';
            empPanel.style.display = 'block';
            tabPolicyBtn?.classList.remove('active');
            tabEmpBtn?.classList.add('active');
        } else {
            policyPanel.style.display = 'block';
            empPanel.style.display = 'none';
            tabPolicyBtn?.classList.add('active');
            tabEmpBtn?.classList.remove('active');
        }
    }

    document.getElementById('lgTabPolicyBtn')?.addEventListener('click', () => switchLgModalTab('policy'));
    document.getElementById('lgTabEmployeesBtn')?.addEventListener('click', () => switchLgModalTab('employees'));

    function syncCreateDeptByBranch() {
        const bId = parseInt(document.getElementById('lgCreateBranchFilter').value || '0', 10) || 0;
        const deptSel = document.getElementById('lgCreateDeptFilter');
        Array.from(deptSel.options).forEach(opt => {
            if (!opt.value) { opt.hidden = false; return; }
            const ob = parseInt(opt.dataset.branch || '0', 10) || 0;
            opt.hidden = (bId > 0 && ob > 0 && ob !== bId);
        });
        if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) {
            deptSel.value = '';
        }
    }

    async function loadCreateEmployees() {
        const tbody = document.getElementById('lgCreateEmpsTbody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">Loading employees...</td></tr>';
        try {
            const bVal = document.getElementById('lgCreateBranchFilter').value;
            const dVal = document.getElementById('lgCreateDeptFilter').value;
            const params = new URLSearchParams();
            if (bVal) params.set('branch_ids', bVal);
            if (dVal) params.set('department_ids', dVal);
            const res = await fetch('/api/leave-groups/filter-employees?' + params.toString(), {
                headers: apiHeaders(false),
                credentials: 'same-origin'
            });
            const json = await res.json();
            createEmployeesCache = json.data || [];
            renderCreateEmployeesTable();
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-danger">Failed to load employees.</td></tr>';
        }
    }

    function renderCreateEmployeesTable() {
        const q = document.getElementById('lgCreateEmpSearch').value.trim().toLowerCase();
        const filtered = createEmployeesCache.filter(e => {
            if (!q) return true;
            const txt = `${e.emp_code || ''} ${e.firstname || ''} ${e.lastname || ''} ${e.branch_name || ''} ${e.department_name || ''}`.toLowerCase();
            return txt.includes(q);
        });
        const tbody = document.getElementById('lgCreateEmpsTbody');
        if (!filtered.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">No matching active employees found.</td></tr>';
            document.getElementById('lgCreateSelectAll').checked = false;
            return;
        }
        tbody.innerHTML = filtered.map(e => {
            const eid = parseInt(e.id, 10);
            const checked = createSelectedEmpIds.has(eid) ? 'checked' : '';
            const curGid = parseInt(e.current_group_id || 0, 10);
            const curBadge = curGid > 0
                ? `<span class="badge bg-warning-subtle text-warning border border-warning-subtle">${esc(e.current_group_name)}</span>`
                : '<span class="badge bg-light text-muted border">None</span>';
            const fullName = `${e.firstname || ''} ${e.lastname || ''}`.trim();
            return `
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="lg-create-emp-cb" value="${eid}" data-has-other="${curGid > 0 ? '1' : '0'}" ${checked}>
                    </td>
                    <td>${esc(e.emp_code || '-')}</td>
                    <td class="fw-semibold">${esc(fullName)}</td>
                    <td>${esc(e.branch_name || '-')}</td>
                    <td>${esc(e.department_name || '-')}</td>
                    <td>${curBadge}</td>
                </tr>
            `;
        }).join('');
        const allVisibleChecked = filtered.every(e => createSelectedEmpIds.has(parseInt(e.id, 10)));
        document.getElementById('lgCreateSelectAll').checked = allVisibleChecked;
    }

    document.getElementById('lgCreateBranchFilter').addEventListener('change', () => {
        syncCreateDeptByBranch();
        loadCreateEmployees();
    });
    document.getElementById('lgCreateDeptFilter').addEventListener('change', loadCreateEmployees);
    document.getElementById('lgCreateEmpSearch').addEventListener('input', renderCreateEmployeesTable);
    document.getElementById('lgCreateEmpsTbody').addEventListener('change', (e) => {
        const cb = e.target.closest('.lg-create-emp-cb');
        if (!cb) return;
        const eid = parseInt(cb.value, 10);
        if (cb.checked) createSelectedEmpIds.add(eid);
        else createSelectedEmpIds.delete(eid);
        updateCreateSelectedBadge();
    });
    document.getElementById('lgCreateSelectAll').addEventListener('change', function () {
        document.querySelectorAll('.lg-create-emp-cb').forEach(cb => {
            cb.checked = this.checked;
            const eid = parseInt(cb.value, 10);
            if (this.checked) createSelectedEmpIds.add(eid);
            else createSelectedEmpIds.delete(eid);
        });
        updateCreateSelectedBadge();
    });

    const createBtn = document.getElementById('btnOpenCreateGroup');
    if (createBtn) {
        createBtn.addEventListener('click', () => {
            document.getElementById('leaveGroupModalTitle').textContent = 'Create Leave Group';
            document.getElementById('lgEditId').value = '';
            document.getElementById('lgEditEmpCount').value = '0';
            document.getElementById('lgName').value = '';
            document.getElementById('lgDescription').value = '';
            document.getElementById('lgStatus').value = 'active';
            document.getElementById('lgItemsTbody').innerHTML = '';
            buildItemRow();

            document.getElementById('lgModalTabsBar').style.display = 'flex';
            switchLgModalTab('policy');
            createSelectedEmpIds.clear();
            updateCreateSelectedBadge();
            document.getElementById('lgCreateEmpSearch').value = '';
            syncCreateDeptByBranch();
            loadCreateEmployees();

            showModal('leaveGroupModal');
        });
    }

    document.getElementById('btnAddGroupItemRow').addEventListener('click', () => buildItemRow());

    document.getElementById('btnSaveLeaveGroup').addEventListener('click', async () => {
        const editId = document.getElementById('lgEditId').value;
        const empCount = parseInt(document.getElementById('lgEditEmpCount').value || '0', 10);
        const name = document.getElementById('lgName').value.trim();
        const description = document.getElementById('lgDescription').value.trim();
        const status = document.getElementById('lgStatus').value;

        if (!name) {
            toast('warning', 'Group Name is required.');
            return;
        }

        const rows = Array.from(document.querySelectorAll('#lgItemsTbody tr'));
        if (!rows.length) {
            toast('warning', 'Please add at least one Leave Type.');
            return;
        }

        const items = [];
        const seen = new Set();
        for (let i = 0; i < rows.length; i++) {
            const r = rows[i];
            const ltId = parseInt(r.querySelector('.lg-item-type').value || '0', 10);
            const totalDays = parseFloat(r.querySelector('.lg-item-days').value || '0');
            const allocType = r.querySelector('.lg-item-alloc').value;
            const carryFwd = r.querySelector('.lg-item-carry').checked ? 1 : 0;
            const maxCarry = parseFloat(r.querySelector('.lg-item-maxcarry').value || '0');

            if (!ltId) {
                toast('warning', `Row ${i + 1}: Please select a Leave Type.`);
                return;
            }
            if (seen.has(ltId)) {
                toast('warning', 'Same Leave Type cannot be added twice in one group.');
                return;
            }
            seen.add(ltId);

            if (isNaN(totalDays) || totalDays <= 0) {
                toast('warning', `Row ${i + 1}: Total Days must be greater than 0.`);
                return;
            }
            items.push({
                leave_type_id: ltId,
                total_days: totalDays,
                allocation_type: allocType,
                carry_forward: carryFwd,
                max_carry_forward_days: carryFwd ? Math.max(0, maxCarry || 0) : 0,
            });
        }

        let applyToAssigned = false;
        if (editId && empCount > 0) {
            const ask = await Swal.fire({
                icon: 'question',
                title: 'Update Assigned Employees?',
                text: `This group has ${empCount} assigned employee(s). Apply quota changes to their leave balances too? (Already-used leaves are preserved.)`,
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: 'Yes, Apply Changes',
                denyButtonText: 'No, Save Group Only',
                confirmButtonColor: '#0f3d2e',
            });
            if (ask.isDismissed) return;
            applyToAssigned = ask.isConfirmed;
        }

        const selectedIds = !editId ? Array.from(createSelectedEmpIds) : [];

        const btn = document.getElementById('btnSaveLeaveGroup');
        btn.disabled = true;

        try {
            const url = editId ? `/api/leave-groups/${editId}` : '/api/leave-groups';
            const bodyPayload = { name, description, status, items, apply_to_assigned: applyToAssigned };
            if (!editId && selectedIds.length > 0) {
                bodyPayload.employee_ids = selectedIds;
                bodyPayload.effective_from = document.getElementById('lgCreateEffectiveFrom').value;
            }
            const res = await fetch(url, {
                method: editId ? 'PUT' : 'POST',
                headers: apiHeaders(true),
                credentials: 'same-origin',
                body: JSON.stringify(bodyPayload)
            });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                toast('error', json.message || 'Failed to save Leave Group.');
                return;
            }
            toast('success', json.message || 'Saved successfully.');
            hideModal('leaveGroupModal');
            if (window.jQuery && $.fn.select2) {
        $('#lgStatusFilter').select2({
            width: '100%',
            minimumResultsForSearch: 8
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#lgStatus, #lgCreateBranchFilter, #lgCreateDeptFilter').each(function () {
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

    loadGroups();
        } catch (err) {
            toast('error', 'Request failed while saving Leave Group.');
        } finally {
            btn.disabled = false;
        }
    });

    // Table Actions Delegation
    document.getElementById('leaveGroupsTbody').addEventListener('click', async (e) => {
        const editBtn = e.target.closest('.btn-edit-group');
        const delBtn = e.target.closest('.btn-delete-group');
        const assignBtn = e.target.closest('.btn-assign-emps');
        const viewBtn = e.target.closest('.btn-view-emps');

        if (editBtn) {
            const id = editBtn.dataset.id;
            const res = await fetch(`/api/leave-groups/${id}`, { headers: apiHeaders(false), credentials: 'same-origin' });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                toast('error', json.message || 'Failed to load group details.');
                return;
            }
            const g = json.data;
            document.getElementById('leaveGroupModalTitle').textContent = 'Edit Leave Group';
            document.getElementById('lgEditId').value = g.id;
            document.getElementById('lgEditEmpCount').value = g.employee_count || 0;
            document.getElementById('lgName').value = g.name || '';
            document.getElementById('lgDescription').value = g.description || '';
            document.getElementById('lgStatus').value = g.status || 'active';
            document.getElementById('lgModalTabsBar').style.display = 'none';
            switchLgModalTab('policy');
            const tbody = document.getElementById('lgItemsTbody');
            tbody.innerHTML = '';
            (g.items || []).forEach(it => buildItemRow(it));
            if (!(g.items || []).length) buildItemRow();
            showModal('leaveGroupModal');
        } else if (delBtn) {
            const id = delBtn.dataset.id;
            const name = delBtn.dataset.name;
            const confirm = await Swal.fire({
                icon: 'warning',
                title: 'Delete Leave Group?',
                text: `Delete "${name}"? Assigned employees will lose this group link (used leave history will remain intact).`,
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                confirmButtonColor: '#dc3545',
            });
            if (!confirm.isConfirmed) return;
            const res = await fetch(`/api/leave-groups/${id}`, { method: 'DELETE', headers: apiHeaders(false), credentials: 'same-origin' });
            const json = await res.json();
            if (res.ok && json.status === 'success') {
                toast('success', json.message || 'Leave Group deleted.');
                if (window.jQuery && $.fn.select2) {
        $('#lgStatusFilter').select2({
            width: '100%',
            minimumResultsForSearch: 8
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#lgStatus, #lgCreateBranchFilter, #lgCreateDeptFilter').each(function () {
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

    loadGroups();
            } else {
                toast('error', json.message || 'Failed to delete Leave Group.');
            }
        } else if (assignBtn) {
            const id = assignBtn.dataset.id;
            const name = assignBtn.dataset.name;
            document.getElementById('assignGroupId').value = id;
            document.getElementById('assignModalTitle').textContent = `Assign Employees — ${name}`;
            document.getElementById('assignQuickSearch').value = '';
            syncDeptOptionsByBranch();
            showModal('assignEmployeesModal');
            loadFilterEmployees();
        } else if (viewBtn) {
            const id = viewBtn.dataset.id;
            const name = viewBtn.dataset.name;
            document.getElementById('viewEmpsGroupId').value = id;
            document.getElementById('viewEmpsModalTitle').textContent = `Assigned Employees — ${name}`;
            showModal('viewEmployeesModal');
            loadGroupEmployees(id);
        }
    });

    // Assign Modal Branch/Dept Multi-select Logic
    const branchAllCb = document.getElementById('assignBranchAll');
    const deptAllCb = document.getElementById('assignDeptAll');

    function syncDeptOptionsByBranch() {
        const selectedBranches = Array.from(document.querySelectorAll('.assign-branch-cb:checked')).map(c => parseInt(c.value, 10));
        if (branchAllCb) {
            branchAllCb.checked = (selectedBranches.length === 0);
        }
        document.querySelectorAll('.assign-dept-item').forEach(lbl => {
            const bId = parseInt(lbl.dataset.branch || '0', 10);
            const show = (selectedBranches.length === 0 || bId === 0 || selectedBranches.includes(bId));
            lbl.style.display = show ? 'flex' : 'none';
            if (!show) {
                lbl.querySelector('.assign-dept-cb').checked = false;
            }
        });
    }

    if (branchAllCb) {
        branchAllCb.addEventListener('change', () => {
            if (branchAllCb.checked) {
                document.querySelectorAll('.assign-branch-cb').forEach(cb => cb.checked = false);
            }
            syncDeptOptionsByBranch();
            loadFilterEmployees();
        });
    }
    document.querySelectorAll('.assign-branch-cb').forEach(cb => {
        cb.addEventListener('change', () => {
            syncDeptOptionsByBranch();
            loadFilterEmployees();
        });
    });

    deptAllCb.addEventListener('change', () => {
        if (deptAllCb.checked) {
            document.querySelectorAll('.assign-dept-cb').forEach(cb => cb.checked = false);
        }
        loadFilterEmployees();
    });
    document.querySelectorAll('.assign-dept-cb').forEach(cb => {
        cb.addEventListener('change', () => {
            const anyChecked = document.querySelectorAll('.assign-dept-cb:checked').length > 0;
            deptAllCb.checked = !anyChecked;
            loadFilterEmployees();
        });
    });

    let assignEmployeesCache = [];

    async function loadFilterEmployees() {
        const branchIds = Array.from(document.querySelectorAll('.assign-branch-cb:checked')).map(c => c.value);
        const deptIds = Array.from(document.querySelectorAll('.assign-dept-cb:checked')).map(c => c.value);
        const params = new URLSearchParams();
        if (branchIds.length) params.set('branch_ids', branchIds.join(','));
        if (deptIds.length) params.set('department_ids', deptIds.join(','));

        const tbody = document.getElementById('assignEmpsTbody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">Loading employees...</td></tr>';
        document.getElementById('assignSelectAll').checked = false;

        try {
            const res = await fetch('/api/leave-groups/filter-employees?' + params.toString(), {
                headers: apiHeaders(false),
                credentials: 'same-origin'
            });
            const json = await res.json();
            assignEmployeesCache = json.data || [];
            renderAssignEmployeesTable();
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-danger">Failed to load employees.</td></tr>';
        }
    }

    function renderAssignEmployeesTable() {
        const q = document.getElementById('assignQuickSearch').value.trim().toLowerCase();
        const currentGroupId = parseInt(document.getElementById('assignGroupId').value || '0', 10);
        const filtered = assignEmployeesCache.filter(e => {
            if (!q) return true;
            const text = `${e.emp_code || ''} ${e.firstname || ''} ${e.lastname || ''} ${e.branch_name || ''} ${e.department_name || ''}`.toLowerCase();
            return text.includes(q);
        });

        document.getElementById('assignEmpSummary').textContent = `Showing ${filtered.length} active employee(s).`;
        const tbody = document.getElementById('assignEmpsTbody');
        if (!filtered.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">No matching active employees found.</td></tr>';
            return;
        }

        tbody.innerHTML = filtered.map(e => {
            const empGroups = Array.isArray(e.current_groups) ? e.current_groups : [];
            let groupBadge = '<span class="badge bg-light text-muted border">None</span>';
            if (empGroups.length > 0) {
                groupBadge = empGroups.map(g => {
                    if (parseInt(g.id, 10) === currentGroupId) {
                        return `<span class="badge bg-success-subtle text-success border border-success-subtle me-1 mb-1">${esc(g.name)} (Current)</span>`;
                    }
                    return `<span class="badge bg-info-subtle text-dark border border-info-subtle me-1 mb-1">${esc(g.name)}</span>`;
                }).join('');
            }
            const fullName = `${e.firstname || ''} ${e.lastname || ''}`.trim();
            return `
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="assign-emp-cb" value="${e.id}">
                    </td>
                    <td>${esc(e.emp_code || '-')}</td>
                    <td class="fw-semibold">${esc(fullName)}</td>
                    <td>${esc(e.branch_name || '-')}</td>
                    <td>${esc(e.department_name || '-')}</td>
                    <td>${groupBadge}</td>
                </tr>
            `;
        }).join('');
    }

    document.getElementById('btnFilterAssignEmps').addEventListener('click', loadFilterEmployees);
    document.getElementById('assignQuickSearch').addEventListener('input', renderAssignEmployeesTable);
    document.getElementById('assignSelectAll').addEventListener('change', function () {
        document.querySelectorAll('.assign-emp-cb').forEach(cb => cb.checked = this.checked);
    });

    document.getElementById('btnSubmitAssign').addEventListener('click', async () => {
        const groupId = document.getElementById('assignGroupId').value;
        const effectiveFrom = document.getElementById('assignEffectiveFrom').value;
        const checked = Array.from(document.querySelectorAll('.assign-emp-cb:checked'));
        if (!checked.length) {
            toast('warning', 'Please select at least one employee.');
            return;
        }

        const btn = document.getElementById('btnSubmitAssign');
        btn.disabled = true;
        try {
            const res = await fetch(`/api/leave-groups/${groupId}/assign`, {
                method: 'POST',
                headers: apiHeaders(true),
                credentials: 'same-origin',
                body: JSON.stringify({
                    employee_ids: checked.map(cb => parseInt(cb.value, 10)),
                    effective_from: effectiveFrom
                })
            });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                toast('error', json.message || 'Failed to assign employees.');
                return;
            }
            toast('success', json.message || 'Employees assigned successfully.');
            hideModal('assignEmployeesModal');
            if (window.jQuery && $.fn.select2) {
        $('#lgStatusFilter').select2({
            width: '100%',
            minimumResultsForSearch: 8
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#lgStatus, #lgCreateBranchFilter, #lgCreateDeptFilter').each(function () {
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

    loadGroups();
        } catch (err) {
            toast('error', 'Request failed while assigning employees.');
        } finally {
            btn.disabled = false;
        }
    });

    let viewEmpsCache = [];

    function renderGroupEmployeesTable() {
        const q = (document.getElementById('viewEmpsSearch')?.value || '').trim().toLowerCase();
        const filtered = viewEmpsCache.filter(r => {
            if (!q) return true;
            const txt = `${r.emp_code || ''} ${r.firstname || ''} ${r.lastname || ''} ${r.branch_name || ''} ${r.department_name || ''}`.toLowerCase();
            return txt.includes(q);
        });
        const badge = document.getElementById('viewEmpsCountBadge');
        if (badge) badge.textContent = filtered.length + (filtered.length === 1 ? ' Employee' : ' Employees');

        const tbody = document.getElementById('viewEmpsTbody');
        if (!filtered.length) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">No employees found.</td></tr>';
            return;
        }
        tbody.innerHTML = filtered.map(r => `
            <tr>
                <td><span class="badge bg-light text-dark border">${esc(r.emp_code || '-')}</span></td>
                <td class="fw-semibold">${esc((r.firstname || '') + ' ' + (r.lastname || ''))}</td>
                <td>${esc(r.branch_name || '-')}</td>
                <td>${esc(r.department_name || '-')}</td>
                <td>${esc(r.effective_from || '-')}</td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger lg-btn-remove btn-remove-emp" data-emp-id="${r.employee_id}" title="Remove from group">
                        <i class="mdi mdi-account-remove-outline fs-6"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    document.getElementById('viewEmpsSearch')?.addEventListener('input', renderGroupEmployeesTable);

    async function loadGroupEmployees(groupId) {
        const tbody = document.getElementById('viewEmpsTbody');
        const searchEl = document.getElementById('viewEmpsSearch');
        if (searchEl) searchEl.value = '';
        tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">Loading...</td></tr>';
        try {
            const res = await fetch(`/api/leave-groups/${groupId}/employees`, {
                headers: apiHeaders(false),
                credentials: 'same-origin'
            });
            const json = await res.json();
            viewEmpsCache = json.data || [];
            renderGroupEmployeesTable();
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-danger">Failed to load assigned employees.</td></tr>';
        }
    }

    document.getElementById('viewEmpsTbody').addEventListener('click', async (e) => {
        const btn = e.target.closest('.btn-remove-emp');
        if (!btn) return;
        const empId = btn.dataset.empId;
        const groupId = document.getElementById('viewEmpsGroupId').value;
        const ask = await Swal.fire({
            icon: 'warning',
            title: 'Remove Employee?',
            text: 'Remove this employee from the Leave Group?',
            showCancelButton: true,
            confirmButtonText: 'Remove',
            confirmButtonColor: '#dc3545',
        });
        if (!ask.isConfirmed) return;

        const res = await fetch(`/api/leave-groups/${groupId}/employees/${empId}`, {
            method: 'DELETE',
            headers: apiHeaders(false),
            credentials: 'same-origin'
        });
        const json = await res.json();
        if (res.ok && json.status === 'success') {
            toast('success', json.message || 'Employee removed.');
            loadGroupEmployees(groupId);
            if (window.jQuery && $.fn.select2) {
        $('#lgStatusFilter').select2({
            width: '100%',
            minimumResultsForSearch: 8
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#lgStatus, #lgCreateBranchFilter, #lgCreateDeptFilter').each(function () {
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

    loadGroups();
        } else {
            toast('error', json.message || 'Failed to remove employee.');
        }
    });

    document.getElementById('lgSearchInput').addEventListener('input', () => loadGroups());
    document.getElementById('lgStatusFilter').addEventListener('change', () => loadGroups());
    document.getElementById('btnRefreshGroups').addEventListener('click', () => loadGroups());

    if (window.jQuery && $.fn.select2) {
        $('#lgStatusFilter').select2({
            width: '100%',
            minimumResultsForSearch: 8
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#lgStatus, #lgCreateBranchFilter, #lgCreateDeptFilter').each(function () {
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

    loadGroups();
});
</script>
<?= $this->endSection() ?>
