<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .assign-toolbar-card {
        border: 1px solid #e6ecf2;
        border-radius: 12px;
        background: #f8fafc;
        padding: 14px 16px;
        margin-bottom: 16px;
    }
    .assign-toolbar-card .form-select,
    .assign-toolbar-card .form-control {
        height: 40px;
        font-size: 13.5px;
    }
    #assign-emp-table th,
    #assign-emp-table td {
        padding: 11px 10px !important;
        font-size: 0.84rem;
    }
</style>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h4 class="card-title mb-0">Assign Shift to Employees</h4>
                        <small class="text-muted">Select branch, shift, employees, and effective date to update staff schedules while keeping history</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="<?= base_url('shifts') ?>" class="btn btn-secondary btn-sm">
                            <i class="mdi mdi-arrow-left me-1"></i> Shifts List
                        </a>
                        <?php if (!empty($canManageShifts)): ?>
                            <a href="<?= base_url('shifts/create') ?>" class="btn hr-btnbg btn-sm">
                                <i class="mdi mdi-plus me-1"></i> Add Shift
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Filters & Assignment Controls -->
                <div class="assign-toolbar-card">
                    <div class="row g-3 align-items-end">
                        <div class="col-lg-3 col-md-6">
                            <label for="assignBranch" class="form-label fw-semibold small mb-1">1. Branch <span class="text-danger">*</span></label>
                            <select id="assignBranch" class="form-select" <?= !empty($isBranchAdmin) ? 'disabled' : '' ?>>
                                <?php if (empty($isBranchAdmin)): ?>
                                    <option value="">Select Branch</option>
                                <?php endif; ?>
                                <?php foreach ($branches as $br): ?>
                                    <option value="<?= (int) $br['id'] ?>" <?= ((int) $br['id'] === (int) ($defaultBranchId ?? 0)) ? 'selected' : '' ?>>
                                        <?= esc($br['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-3 col-md-6">
                            <label for="assignShift" class="form-label fw-semibold small mb-1">2. Select Shift <span class="text-danger">*</span></label>
                            <select id="assignShift" class="form-select">
                                <option value="">Select Shift</option>
                            </select>
                        </div>

                        <div class="col-lg-2 col-md-4">
                            <label for="assignDept" class="form-label fw-semibold small mb-1">3. Department (Optional)</label>
                            <select id="assignDept" class="form-select">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int) $d['id'] ?>" data-branch="<?= (int) ($d['branch_id'] ?? 0) ?>">
                                        <?= esc($d['department_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-lg-2 col-md-4">
                            <label for="assignEffectiveFrom" class="form-label fw-semibold small mb-1">4. Effective From <span class="text-danger">*</span></label>
                            <input type="date" id="assignEffectiveFrom" class="form-control" value="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-lg-2 col-md-4 d-grid">
                            <button type="button" id="btnAssignShift" class="btn hr-btnbg fw-semibold" style="height: 40px;">
                                <i class="mdi mdi-check-circle-outline me-1"></i> Assign Shift
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Selection Toolbar -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary-subtle text-primary px-3 py-2" id="selectedCountBadge">0 employee(s) selected</span>
                        <span class="text-muted small" id="shiftPreviewNote"></span>
                    </div>
                    <div style="min-width: 220px;">
                        <input type="text" id="assignEmpSearch" class="form-control form-control-sm" placeholder="Search Emp ID, name, or department...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped w-100 align-middle" id="assign-emp-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 42px;" class="text-center">
                                    <input type="checkbox" id="selectAllEmployees" class="form-check-input" title="Select All">
                                </th>
                                <th style="width: 110px;">Emp ID</th>
                                <th>Employee Name</th>
                                <th>Department</th>
                                <th>Current Shift</th>
                            </tr>
                        </thead>
                        <tbody id="assignEmpBody">
                            <tr><td colspan="5" class="text-center text-muted py-4">Select a branch to load employees.</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const defaultShiftId = <?= (int) ($defaultShiftId ?? 0) ?>;
    let allLoadedEmployees = [];
    let selectedSet = new Set();

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function apiHeaders(extra = {}) {
        const h = Object.assign({}, extra);
        if (token) h['Authorization'] = 'Bearer ' + token;
        return h;
    }

    function filterDepartmentDropdown(branchId) {
        const deptSel = document.getElementById('assignDept');
        const bInt = parseInt(branchId || '0', 10);
        Array.from(deptSel.options).forEach(opt => {
            if (!opt.value) {
                opt.hidden = false;
                return;
            }
            const optBranch = parseInt(opt.dataset.branch || '0', 10);
            opt.hidden = (bInt > 0 && optBranch > 0 && optBranch !== bInt);
        });
        if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) {
            deptSel.value = '';
        }
    }

    function updateSelectedBadge() {
        document.getElementById('selectedCountBadge').textContent = `${selectedSet.size} employee(s) selected`;
        const visibleChecks = Array.from(document.querySelectorAll('.js-emp-check'));
        const selectAll = document.getElementById('selectAllEmployees');
        if (!visibleChecks.length) {
            selectAll.checked = false;
            selectAll.indeterminate = false;
            return;
        }
        const checkedVisible = visibleChecks.filter(c => c.checked).length;
        selectAll.checked = checkedVisible === visibleChecks.length;
        selectAll.indeterminate = checkedVisible > 0 && checkedVisible < visibleChecks.length;
    }

    function renderEmployeesTable() {
        const term = (document.getElementById('assignEmpSearch').value || '').trim().toLowerCase();
        const filtered = allLoadedEmployees.filter(e => {
            if (!term) return true;
            return (e.emp_code || '').toLowerCase().includes(term)
                || (e.full_name || '').toLowerCase().includes(term)
                || (e.department_name || '').toLowerCase().includes(term)
                || (e.current_shift_name || '').toLowerCase().includes(term);
        });

        const tbody = document.getElementById('assignEmpBody');
        if (!filtered.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">No matching active employees found for this branch.</td></tr>';
            updateSelectedBadge();
            return;
        }

        tbody.innerHTML = filtered.map(e => {
            const isChecked = selectedSet.has(e.id) ? 'checked' : '';
            const shiftBadge = e.current_shift_name
                ? `<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">${esc(e.current_shift_name)}</span>
                   <small class="text-muted ms-1">${esc(e.current_shift_time || '')}</small>`
                : '<span class="badge bg-light text-muted border">Unassigned</span>';

            return `
                <tr>
                    <td class="text-center">
                        <input type="checkbox" class="form-check-input js-emp-check" value="${e.id}" ${isChecked}>
                    </td>
                    <td><span class="badge bg-light text-dark border">${esc(e.emp_code)}</span></td>
                    <td>
                        <div class="fw-semibold text-dark">${esc(e.full_name)}</div>
                        <small class="text-muted">${esc(e.designation_name || '-')}</small>
                    </td>
                    <td>${esc(e.department_name || '-')}</td>
                    <td>${shiftBadge}</td>
                </tr>
            `;
        }).join('');

        updateSelectedBadge();
    }

    async function loadBranchShiftsAndEmployees(keepShiftSelection = false) {
        const branchId = document.getElementById('assignBranch').value;
        const deptId = document.getElementById('assignDept').value;
        const shiftSel = document.getElementById('assignShift');
        const prevShift = keepShiftSelection ? shiftSel.value : (defaultShiftId > 0 ? String(defaultShiftId) : '');

        if (!branchId) {
            shiftSel.innerHTML = '<option value="">Select Shift</option>';
            allLoadedEmployees = [];
            selectedSet.clear();
            renderEmployeesTable();
            return;
        }

        filterDepartmentDropdown(branchId);

        // Load active shifts for selected branch
        try {
            const sRes = await fetch(`<?= base_url('api/shifts') ?>?branch_id=${encodeURIComponent(branchId)}&status=active`, {
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const sJson = await sRes.json();
            const shifts = sJson?.shifts || [];
            let opts = '<option value="">Select Shift</option>';
            shifts.forEach(s => {
                opts += `<option value="${s.id}" data-info="${esc(s.shift_time_formatted + ' | Net: ' + s.net_hours_label)}">${esc(s.shift_name)} (${esc(s.shift_time_formatted)})</option>`;
            });
            shiftSel.innerHTML = opts;
            if (prevShift && shifts.some(s => String(s.id) === String(prevShift))) {
                shiftSel.value = String(prevShift);
            }
            updateShiftNote();
        } catch (err) {
            shiftSel.innerHTML = '<option value="">Failed to load shifts</option>';
        }

        // Load employees for selected branch + optional department
        const empParams = new URLSearchParams({ branch_id: branchId });
        if (deptId) empParams.set('department_id', deptId);

        document.getElementById('assignEmpBody').innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4">Loading employees...</td></tr>';
        try {
            const eRes = await fetch('<?= base_url('api/shifts/assign-employees') ?>?' + empParams.toString(), {
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const eJson = await eRes.json();
            allLoadedEmployees = eJson?.employees || [];
            selectedSet.clear();
            renderEmployeesTable();
        } catch (err) {
            document.getElementById('assignEmpBody').innerHTML = '<tr><td colspan="5" class="text-center text-danger py-4">Failed to load employees.</td></tr>';
        }
    }

    function updateShiftNote() {
        const sel = document.getElementById('assignShift').selectedOptions[0];
        document.getElementById('shiftPreviewNote').textContent = (sel && sel.dataset.info) ? sel.dataset.info : '';
    }

    document.getElementById('assignBranch').addEventListener('change', () => {
        document.getElementById('assignDept').value = '';
        loadBranchShiftsAndEmployees(false);
    });

    document.getElementById('assignDept').addEventListener('change', () => loadBranchShiftsAndEmployees(true));
    document.getElementById('assignShift').addEventListener('change', updateShiftNote);
    document.getElementById('assignEmpSearch').addEventListener('input', renderEmployeesTable);

    document.getElementById('selectAllEmployees').addEventListener('change', function () {
        const checked = this.checked;
        document.querySelectorAll('.js-emp-check').forEach(cb => {
            cb.checked = checked;
            const id = parseInt(cb.value, 10);
            if (checked) selectedSet.add(id);
            else selectedSet.delete(id);
        });
        updateSelectedBadge();
    });

    $(document).on('change', '.js-emp-check', function () {
        const id = parseInt(this.value, 10);
        if (this.checked) selectedSet.add(id);
        else selectedSet.delete(id);
        updateSelectedBadge();
    });

    document.getElementById('btnAssignShift').addEventListener('click', async function () {
        const branchId = document.getElementById('assignBranch').value;
        const shiftId = parseInt(document.getElementById('assignShift').value || '0', 10);
        const effectiveFrom = document.getElementById('assignEffectiveFrom').value;
        const employeeIds = Array.from(selectedSet);

        if (!branchId) {
            Swal.fire('Validation', 'Please select a branch.', 'warning');
            return;
        }
        if (shiftId <= 0) {
            Swal.fire('Validation', 'Please select a shift to assign.', 'warning');
            return;
        }
        if (!employeeIds.length) {
            Swal.fire('Validation', 'Please select at least one employee.', 'warning');
            return;
        }
        if (!effectiveFrom) {
            Swal.fire('Validation', 'Please select an Effective From date.', 'warning');
            return;
        }

        const btn = this;
        btn.disabled = true;
        try {
            const res = await fetch('<?= base_url('api/shifts/assign') ?>', {
                method: 'POST',
                headers: apiHeaders({ 'Content-Type': 'application/json' }),
                credentials: 'same-origin',
                body: JSON.stringify({
                    shift_id: shiftId,
                    effective_from: effectiveFrom,
                    employee_ids: employeeIds
                })
            });
            const json = await res.json();
            if (!res.ok || !json.status) {
                throw new Error(json?.message || 'Shift assignment failed.');
            }

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: json.message || `${json.assigned_count} employee(s) assigned!`,
                showConfirmButton: false,
                timer: 3000
            });
            await loadBranchShiftsAndEmployees(true);
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        } finally {
            btn.disabled = false;
        }
    });

    loadBranchShiftsAndEmployees(false);
})();
</script>

<?= $this->endSection() ?>
