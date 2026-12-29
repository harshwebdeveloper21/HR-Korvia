<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 36px !important; border-radius: 6px !important; border-color: #ced4da !important; display: flex; align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important; font-size: 13px; color: #1e293b; padding-left: 10px !important; padding-right: 30px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important; transform: translateY(-50%); height: 16px !important; width: 16px !important; right: 0.75rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important; background-position: center !important; background-size: 14px 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    .wo-card { background:#fff; border-radius:14px; border:1px solid #eef2f6; box-shadow:0 2px 10px rgba(15,23,42,.04); padding:18px 20px; margin-bottom:16px; }
    .wo-btn { background:var(--hr-primary-text,#0b3d2e); color:#fff; border:none; border-radius:8px; padding:7px 14px; font-size:12.5px; font-weight:600; cursor:pointer; }
    .wo-btn:hover { opacity:.92; }
    .wo-table { width:100%; border-collapse:separate; border-spacing:0; }
    .wo-table thead th { background:var(--hr-primary-text,#0b3d2e); color:#fff; font-size:12px; font-weight:600; text-transform:uppercase; padding:10px 12px; white-space:nowrap; }
    .wo-table thead th:first-child { border-top-left-radius:8px; }
    .wo-table thead th:last-child { border-top-right-radius:8px; }
    .wo-table tbody td { padding:10px 12px; font-size:13px; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
    .wo-badge { font-size:11px; font-weight:600; padding:3px 9px; border-radius:6px; display:inline-block; }
    .wo-active { background:#dcfce7; color:#15803d; }
    .wo-inactive { background:#fee2e2; color:#b91c1c; }
</style>

<div class="container-fluid py-3">
    <div class="wo-card">
        <h4 class="fw-bold mb-3"><i class="mdi mdi-calendar-week me-2"></i>Weekly Off Management</h4>
        <form id="woConfigForm">
            <input type="hidden" id="woId" name="id" value="">
            <div class="row g-2">
                <div class="col-12 col-md-4">
                    <label for="woBranch" class="form-label fw-semibold small mb-1">Branch <span class="text-danger">*</span></label>
                    <select id="woBranch" name="branch_id" class="form-select" required>
                        <option value="">Select Branch</option>
                        <?php foreach ($branches as $b) : ?>
                            <option value="<?= (int)$b['id'] ?>" <?= ((int)$userBranchId === (int)$b['id']) ? 'selected' : '' ?>>
                                <?= esc($b['branch_name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label for="woDept" class="form-label fw-semibold small mb-1">Department <span class="text-danger">*</span></label>
                    <select id="woDept" name="department_id" class="form-select" required>
                        <option value="">Select Department</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label fw-semibold small mb-1">Employee <span class="text-danger">*</span></label>
                    <div class="dropdown" id="woEmpDropdown">
                        <button type="button" id="woEmpTrigger" class="form-select text-start d-flex align-items-center justify-content-between" style="height:36px;font-size:13px;" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <span id="woEmpTriggerText" class="text-truncate">Select Employee(s)</span>
                        </button>
                        <div class="dropdown-menu w-100 p-2 shadow-sm" style="max-height:290px;overflow-y:auto;border-radius:10px;">
                            <input type="text" id="woEmpSearch" class="form-control form-control-sm mb-2" placeholder="Search employee...">
                            <div class="d-flex justify-content-between align-items-center mb-2 px-1">
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none fw-semibold" id="woEmpSelectAll" style="color:var(--hr-primary-text,#0b3d2e);">Select All</button>
                                    <span class="text-muted">|</span>
                                    <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none text-muted" id="woEmpDeselectAll">Deselect All</button>
                                </div>
                                <span class="badge rounded-pill bg-light text-dark border" id="woEmpCountBadge" style="border-radius:999px !important;padding:3px 10px;">0 selected</span>
                            </div>
                            <div id="woEmpList" class="d-flex flex-column gap-1">
                                <div class="text-muted small px-2 py-2">Select Branch &amp; Department first</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-3">
                    <label for="woDay" class="form-label fw-semibold small mb-1">Weekly Off Day <span class="text-danger">*</span></label>
                    <select id="woDay" name="weekly_off_day" class="form-select" required>
                        <option value="monday">Monday</option>
                        <option value="tuesday">Tuesday</option>
                        <option value="wednesday">Wednesday</option>
                        <option value="thursday">Thursday</option>
                        <option value="friday">Friday</option>
                        <option value="saturday">Saturday</option>
                        <option value="sunday" selected>Sunday</option>
                    </select>
                </div>
                <div class="col-12 col-md-3">
                    <label for="woFrom" class="form-label fw-semibold small mb-1">Effective From <span class="text-danger">*</span></label>
                    <input type="date" id="woFrom" name="effective_from" class="form-control form-control-sm" style="height:36px;" value="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-12 col-md-3">
                    <label for="woTo" class="form-label fw-semibold small mb-1">Effective To (Optional)</label>
                    <input type="date" id="woTo" name="effective_to" class="form-control form-control-sm" style="height:36px;">
                </div>
                <div class="col-12 col-md-3">
                    <label for="woStatus" class="form-label fw-semibold small mb-1">Status</label>
                    <select id="woStatus" name="status" class="form-select">
                        <option value="Active" selected>Active</option>
                        <option value="Inactive">Inactive</option>
                    </select>
                </div>
                <div class="col-12 mt-2 d-flex gap-2">
                    <button type="submit" class="wo-btn" id="woSaveBtn"><i class="mdi mdi-content-save me-1"></i>Save Configuration</button>
                    <button type="button" class="btn btn-light btn-sm" id="woResetBtn">Reset</button>
                </div>
            </div>
        </form>
    </div>

    <div class="wo-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="fw-bold mb-0">Configured Weekly Offs</h5>
            <div class="d-flex flex-wrap gap-2">
                <div style="min-width:160px;">
                    <select id="woFilterBranch" class="form-select form-select-sm">
                        <option value="">All Branches</option>
                        <?php foreach ($branches as $b) : ?>
                            <option value="<?= (int)$b['id'] ?>"><?= esc($b['branch_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div style="min-width:150px;">
                    <select id="woFilterDay" class="form-select form-select-sm">
                        <option value="">All Days</option>
                        <option value="monday">Monday</option>
                        <option value="tuesday">Tuesday</option>
                        <option value="wednesday">Wednesday</option>
                        <option value="thursday">Thursday</option>
                        <option value="friday">Friday</option>
                        <option value="saturday">Saturday</option>
                        <option value="sunday">Sunday</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="wo-table">
                <thead>
                    <tr>
                        <th>Branch</th>
                        <th>Department</th>
                        <th>Employee Name</th>
                        <th>Emp ID</th>
                        <th>Weekly Off Day</th>
                        <th>Effective From</th>
                        <th>Effective To</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="woTableBody">
                    <tr><td colspan="9" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const csrfName = '<?= csrf_token() ?>';
    let csrfVal = '<?= csrf_hash() ?>';

    let deptEmployees = [];
    let selectedEmpIds = new Set();

    function updateEmpTriggerText() {
        const cnt = selectedEmpIds.size;
        document.getElementById('woEmpCountBadge').textContent = cnt + ' selected';
        document.getElementById('woEmpTriggerText').textContent = cnt > 0 ? (cnt + ' employee(s) selected') : 'Select Employee(s)';
    }

    function renderEmpCheckboxes(filter = '') {
        const listEl = document.getElementById('woEmpList');
        const q = filter.trim().toLowerCase();
        const filtered = deptEmployees.filter(e => {
            const name = ((e.firstname || '') + ' ' + (e.lastname || '') + ' ' + (e.username || '') + ' ' + (e.employee_id || '')).toLowerCase();
            return !q || name.includes(q);
        });
        if (!filtered.length) {
            listEl.innerHTML = '<div class="text-muted small px-2 py-2">No employees found.</div>';
            return;
        }
        listEl.innerHTML = filtered.map(e => {
            const name = ((e.firstname || '') + ' ' + (e.lastname || '')).trim() || e.username || ('Employee #' + e.id);
            const code = e.employee_id ? ` (${e.employee_id})` : '';
            const woLabel = e.current_weekly_off || 'Not Assigned';
            const checked = selectedEmpIds.has(String(e.id)) ? 'checked' : '';
            return `<label class="d-flex align-items-center justify-content-between px-2 py-1 rounded mb-0" style="cursor:pointer;font-size:12.5px;">
                <span class="d-flex align-items-center gap-2 text-truncate">
                    <input type="checkbox" class="form-check-input mt-0 wo-emp-cb" value="${e.id}" ${checked}>
                    <span class="text-truncate">${name}${code} — <span class="text-muted">${woLabel}</span></span>
                </span>
            </label>`;
        }).join('');
        listEl.querySelectorAll('.wo-emp-cb').forEach(cb => {
            cb.addEventListener('change', function () {
                if (this.checked) selectedEmpIds.add(this.value);
                else selectedEmpIds.delete(this.value);
                updateEmpTriggerText();
            });
        });
    }

    function loadDepartments(branchId, selectedDeptId = '') {
        const $dept = $('#woDept');
        $dept.html('<option value="">Select Department</option>');
        deptEmployees = [];
        selectedEmpIds.clear();
        updateEmpTriggerText();
        document.getElementById('woEmpList').innerHTML = '<div class="text-muted small px-2 py-2">Select Department first</div>';
        if (!branchId) return;
        fetch('<?= base_url('api/weekly-off/departments') ?>?branch_id=' + encodeURIComponent(branchId))
            .then(r => r.json())
            .then(res => {
                (res.data || []).forEach(d => {
                    $dept.append(`<option value="${d.id}">${d.department_name}</option>`);
                });
                if (selectedDeptId) $dept.val(String(selectedDeptId)).trigger('change.select2');
            });
    }

    function loadEmployees(branchId, deptId, selectedUserId = '') {
        deptEmployees = [];
        selectedEmpIds.clear();
        if (selectedUserId) selectedEmpIds.add(String(selectedUserId));
        updateEmpTriggerText();
        if (!branchId || !deptId) {
            document.getElementById('woEmpList').innerHTML = '<div class="text-muted small px-2 py-2">Select Branch &amp; Department first</div>';
            return;
        }
        fetch('<?= base_url('api/weekly-off/employees') ?>?branch_id=' + encodeURIComponent(branchId) + '&department_id=' + encodeURIComponent(deptId))
            .then(r => r.json())
            .then(res => {
                deptEmployees = res.data || [];
                if (!selectedUserId) {
                    deptEmployees.forEach(e => {
                        if (e.current_weekly_off && e.current_weekly_off !== 'Not Assigned') {
                            selectedEmpIds.add(String(e.id));
                        }
                    });
                    updateEmpTriggerText();
                }
                renderEmpCheckboxes(document.getElementById('woEmpSearch').value);
            });
    }

    function loadTable() {
        const b = document.getElementById('woFilterBranch').value;
        const d = document.getElementById('woFilterDay').value;
        fetch('<?= base_url('api/weekly-off/list') ?>?branch_id=' + encodeURIComponent(b) + '&weekly_off_day=' + encodeURIComponent(d))
            .then(r => r.json())
            .then(res => {
                const rows = res.data || [];
                const tbody = document.getElementById('woTableBody');
                if (!rows.length) {
                    tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-4">No configurations found.</td></tr>';
                    return;
                }
                tbody.innerHTML = rows.map(r => {
                    const name = ((r.firstname || '') + ' ' + (r.lastname || '')).trim() || r.username || ('Employee #' + r.user_id);
                    const stCls = r.status === 'Active' ? 'wo-active' : 'wo-inactive';
                    const dayCap = r.weekly_off_day ? r.weekly_off_day.charAt(0).toUpperCase() + r.weekly_off_day.slice(1) : '-';
                    return `<tr>
                        <td>${r.branch_name || '-'}</td>
                        <td>${r.department_name || '-'}</td>
                        <td class="fw-semibold text-dark">${name}</td>
                        <td>${r.emp_code || '-'}</td>
                        <td class="fw-semibold">${dayCap}</td>
                        <td>${r.effective_from || '-'}</td>
                        <td>${r.effective_to || 'Ongoing'}</td>
                        <td><span class="wo-badge ${stCls}">${r.status}</span></td>
                        <td class="text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-secondary me-1" onclick='editWo(${JSON.stringify(r)})' title="Edit"><i class="mdi mdi-pencil"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-warning me-1" onclick="toggleWo(${r.id})" title="Activate/Deactivate"><i class="mdi mdi-power"></i></button>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteWo(${r.id})" title="Delete"><i class="mdi mdi-delete"></i></button>
                        </td>
                    </tr>`;
                }).join('');
            });
    }

    window.editWo = function (r) {
        document.getElementById('woId').value = r.id;
        $('#woBranch').val(String(r.branch_id)).trigger('change.select2');
        loadDepartments(r.branch_id, r.department_id);
        loadEmployees(r.branch_id, r.department_id, r.user_id);
        $('#woDay').val(r.weekly_off_day).trigger('change.select2');
        document.getElementById('woFrom').value = r.effective_from || '';
        document.getElementById('woTo').value = r.effective_to || '';
        $('#woStatus').val(r.status).trigger('change.select2');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    window.toggleWo = function (id) {
        const fd = new FormData();
        fd.append(csrfName, csrfVal);
        fd.append('id', id);
        fetch('<?= base_url('api/weekly-off/toggle-status') ?>', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') loadTable();
                else Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Failed.' });
            });
    };

    window.deleteWo = function (id) {
        Swal.fire({ title: 'Delete Configuration?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Delete' })
            .then(res => {
                if (!res.isConfirmed) return;
                fetch('<?= base_url('api/weekly-off/delete') ?>/' + id, { method: 'DELETE' })
                    .then(r => r.json())
                    .then(d => {
                        if (d.status === 'success') loadTable();
                        else Swal.fire({ icon: 'error', title: 'Error', text: d.message || 'Failed.' });
                    });
            });
    };

    if (window.jQuery && $.fn.select2) {
        $('#woBranch, #woDept').select2({ width: '100%' });
        $('#woDay, #woStatus, #woFilterBranch, #woFilterDay').select2({ width: '100%', minimumResultsForSearch: Infinity });
    }

    document.getElementById('woEmpSearch').addEventListener('input', function () {
        renderEmpCheckboxes(this.value);
    });
    document.getElementById('woEmpSelectAll').addEventListener('click', function () {
        deptEmployees.forEach(e => selectedEmpIds.add(String(e.id)));
        updateEmpTriggerText();
        renderEmpCheckboxes(document.getElementById('woEmpSearch').value);
    });
    document.getElementById('woEmpDeselectAll').addEventListener('click', function () {
        selectedEmpIds.clear();
        updateEmpTriggerText();
        renderEmpCheckboxes(document.getElementById('woEmpSearch').value);
    });

    $('#woBranch').on('change', function () { loadDepartments(this.value); });
    $('#woDept').on('change', function () { loadEmployees($('#woBranch').val(), this.value); });
    $('#woFilterBranch, #woFilterDay').on('change', loadTable);

    document.getElementById('woResetBtn').addEventListener('click', function () {
        document.getElementById('woConfigForm').reset();
        document.getElementById('woId').value = '';
        selectedEmpIds.clear();
        updateEmpTriggerText();
        $('#woBranch, #woDept').val('').trigger('change.select2');
        $('#woDay').val('sunday').trigger('change.select2');
        $('#woStatus').val('Active').trigger('change.select2');
    });

    document.getElementById('woConfigForm').addEventListener('submit', function (e) {
        e.preventDefault();
        if (selectedEmpIds.size === 0) {
            Swal.fire({ icon: 'warning', title: 'Select Employees', text: 'Please select at least one employee.' });
            return;
        }
        const fd = new FormData(this);
        selectedEmpIds.forEach(id => fd.append('user_ids[]', id));
        fd.append(csrfName, csrfVal);
        fetch('<?= base_url('api/weekly-off/save') ?>', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Saved', text: res.message, timer: 1200, showConfirmButton: false });
                    const curBranch = $('#woBranch').val();
                    const curDept = $('#woDept').val();
                    document.getElementById('woId').value = '';
                    selectedEmpIds.clear();
                    updateEmpTriggerText();
                    if (curBranch && curDept) loadEmployees(curBranch, curDept);
                    loadTable();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Failed.' });
                }
            });
    });

    if ($('#woBranch').val()) loadDepartments($('#woBranch').val());
    loadTable();
});
</script>
<?= $this->endSection(); ?>
