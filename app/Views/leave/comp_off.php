<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<style>
    .co-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(15, 61, 46, 0.08);
    }
    .co-table thead th {
        background-color: var(--hr-primary, #0f3d2e) !important;
        color: var(--hr-on-primary, #ffffff) !important;
        font-weight: 600;
        font-size: 12px;
        white-space: nowrap;
        padding: 9px 10px !important;
        border-color: var(--hr-primary, #0f3d2e) !important;
    }
    .co-table tbody td {
        padding: 8px 10px !important;
        font-size: 12.5px;
    }
    .co-modal-header {
        background-color: var(--hr-primary, #0f3d2e);
        color: var(--hr-on-primary, #ffffff);
    }
    .co-modal-header .btn-close {
        filter: invert(1) grayscale(100%) brightness(200%);
    }
    #compOffModal .modal-dialog {
        max-width: 900px;
        width: 94%;
        margin: 1.5rem auto;
    }
    .co-staff-box {
        border: 1px solid #d9dee3;
        border-radius: 10px;
        max-height: 195px;
        overflow-y: auto;
        padding: 6px 10px;
        background: #ffffff;
    }
    .co-staff-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 4px 4px;
        border-radius: 6px;
        font-size: 13px;
        cursor: pointer;
        margin-bottom: 0;
    }
    .co-staff-item:hover {
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.06);
    }
    .swal2-container {
        z-index: 20000 !important;
    }
</style>

<?php $curRole = strtolower((string) ($role ?? session()->get('role') ?? '')); ?>
<?php $canManageCompOff = in_array($curRole, ['admin', 'hr', 'branch_admin', 'department_manager'], true); ?>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin">
        <div class="card co-card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark">
                            <i class="mdi mdi-calendar-check me-2" style="color: var(--hr-primary-text, #0f3d2e);"></i>Monthly Comp-Off &amp; Leave Balance
                        </h4>
                        <p class="text-muted small mb-0">
                            Manage monthly Comp-Off Leave for staff (auto-synced to Leave Balance &amp; Apply Leave, max <?= (int) ($maxLeaveCap ?? 180) ?> days).
                        </p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <input type="month" id="coFilterMonth" class="form-control form-control-sm w-auto" value="<?= date('Y-m') ?>">
                        <?php if ($canManageCompOff): ?>
                            <button type="button" id="btnOpenCompOffModal" class="btn btn-sm hr-btnbg text-nowrap px-3">
                                <i class="mdi mdi-plus me-1"></i> Add Comp-Off Leave
                            </button>
                        <?php else: ?>
                            <a href="<?= base_url('timesheet') ?>" class="btn btn-sm hr-btnbg text-nowrap px-3">
                                <i class="mdi mdi-calendar-plus me-1"></i> Apply Leave
                            </a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle co-table mb-0">
                        <thead>
                            <tr>
                                <th>Emp Code</th>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Month</th>
                                <th>Earned</th>
                                <th>Used</th>
                                <th>Remaining</th>
                                <th>Leave Bal (Max 180)</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="coTableBody">
                            <tr><td colspan="10" class="text-center text-muted py-4">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if ($canManageCompOff): ?>
<!-- Add / Edit Comp-Off Leave Modal -->
<div class="modal fade" id="compOffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header co-modal-header py-2 px-3">
                <h5 class="modal-title fs-6" id="coModalTitle">
                    <i class="mdi mdi-calendar-plus me-1"></i> Add Comp-Off Leave
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="compOffForm">
                <?= csrf_field() ?>
                <div class="modal-body p-3">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label fw-semibold small mb-0">Select Staff <span class="text-danger">*</span></label>
                                <span class="badge bg-success-subtle text-success border border-success-subtle" id="coSelectedStaffBadge">0 selected</span>
                            </div>
                            <div class="row g-1 mb-1">
                                <div class="col-4">
                                    <select id="coBranchFilter" class="form-select form-select-sm" <?= !empty($branchLocked) ? 'disabled' : '' ?>>
                                        <?php if (empty($branchLocked)): ?>
                                            <option value="">All Branches</option>
                                        <?php endif; ?>
                                        <?php foreach (($branches ?? []) as $br): ?>
                                            <option value="<?= (int) $br['id'] ?>" <?= ((int) ($selectedBranch ?? 0) === (int) $br['id']) ? 'selected' : '' ?>>
                                                <?= esc($br['name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <select id="coDeptFilter" class="form-select form-select-sm">
                                        <option value="">All Departments</option>
                                        <?php foreach (($departments ?? []) as $d): ?>
                                            <option value="<?= (int) $d['id'] ?>" data-branch="<?= (int) ($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-4">
                                    <input type="text" id="coStaffSearch" class="form-control form-control-sm" placeholder="Search name or code...">
                                </div>
                            </div>
                            <div class="co-staff-box">
                                <label class="co-staff-item fw-semibold border-bottom pb-1 mb-1">
                                    <input type="checkbox" id="coSelectAllStaff">
                                    <span>Select All Staff</span>
                                </label>
                                <div id="coStaffList">
                                    <?php foreach (($employees ?? []) as $emp): ?>
                                        <?php
                                            $eCode = trim((string) ($emp['emp_code'] ?? ''));
                                            $eName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
                                            $dName = trim((string) ($emp['department_name'] ?? ''));
                                            $bName = trim((string) ($emp['branch_name'] ?? ''));
                                        ?>
                                        <label class="co-staff-item"
                                            data-branch="<?= (int) ($emp['branch_id'] ?? 0) ?>"
                                            data-dept="<?= (int) ($emp['department_id'] ?? 0) ?>"
                                            data-search="<?= esc(strtolower($eCode . ' ' . $eName . ' ' . $dName . ' ' . $bName)) ?>">
                                            <input type="checkbox" class="co-staff-cb" value="<?= (int) $emp['id'] ?>">
                                            <span class="badge bg-light text-dark border"><?= esc($eCode ?: ('#' . $emp['id'])) ?></span>
                                            <span class="fw-semibold text-dark"><?= esc($eName) ?></span>
                                            <span class="text-muted ms-auto" style="font-size:11px;"><?= esc(trim(($bName ? $bName . ' • ' : '') . $dName, ' •')) ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <div class="row g-2">
                                <div class="col-12">
                                    <label class="form-label fw-semibold small mb-1">Month <span class="text-danger">*</span></label>
                                    <input type="month" class="form-control form-control-sm" name="month_year" id="co_month_year" value="<?= date('Y-m') ?>" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small mb-1">Earned Days <span class="text-danger">*</span></label>
                                    <input type="number" step="0.5" min="0" class="form-control form-control-sm" name="earned_days" id="co_earned" value="1" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small mb-1">Used Days</label>
                                    <input type="number" step="0.5" min="0" class="form-control form-control-sm" name="used_days" id="co_used" value="0">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small mb-1">Credit Mode</label>
                                    <select class="form-select form-select-sm" name="add_mode" id="co_add_mode">
                                        <option value="add" selected>Add (+) to Existing</option>
                                        <option value="set">Set Exact Balance</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small mb-1">Remarks</label>
                                    <input type="text" class="form-control form-control-sm" name="remarks" id="co_remarks" placeholder="e.g. Worked on Sunday / Holiday duty">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 px-3">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" id="coSubmitBtn" class="btn hr-btnbg btn-sm px-3">
                        <i class="mdi mdi-content-save me-1"></i> Save Comp-Off Leave
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};

    function esc(v) {
        return String(v ?? '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
    }

    function toast(icon, title) {
        if (window.Swal) {
            Swal.fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer: 2500, timerProgressBar: true });
        }
    }

    function showCoModal() {
        const el = document.getElementById('compOffModal');
        if (el && window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).show();
        }
    }

    function hideCoModal() {
        const el = document.getElementById('compOffModal');
        if (el && window.bootstrap && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(el).hide();
        }
    }

    function updateSelectedStaffCount() {
        const checked = Array.from(document.querySelectorAll('.co-staff-cb:checked'));
        const badge = document.getElementById('coSelectedStaffBadge');
        if (!badge) return;
        if (checked.length === 0) {
            badge.textContent = '0 selected';
        } else if (checked.length === 1) {
            const nameEl = checked[0].closest('.co-staff-item')?.querySelector('.fw-semibold');
            badge.textContent = '1 selected: ' + (nameEl ? nameEl.textContent.trim() : '');
        } else {
            badge.textContent = checked.length + ' selected';
        }
    }

    function filterStaffChecklist() {
        const branchId = document.getElementById('coBranchFilter')?.value || '';
        const deptSel = document.getElementById('coDeptFilter');
        if (deptSel) {
            Array.from(deptSel.options).forEach(opt => {
                if (!opt.value) { opt.hidden = false; return; }
                const ob = opt.dataset.branch || '0';
                opt.hidden = (branchId !== '' && ob !== '0' && ob !== branchId);
            });
            if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) {
                deptSel.value = '';
            }
        }
        const deptId = deptSel?.value || '';
        const q = (document.getElementById('coStaffSearch')?.value || '').trim().toLowerCase();
        document.querySelectorAll('#coStaffList .co-staff-item').forEach(lbl => {
            const matchBranch = !branchId || lbl.dataset.branch === branchId;
            const matchDept = !deptId || lbl.dataset.dept === deptId;
            const matchQ = !q || (lbl.dataset.search || '').includes(q);
            const show = (matchBranch && matchDept && matchQ);
            lbl.style.display = show ? 'flex' : 'none';
            if (!show) {
                const cb = lbl.querySelector('.co-staff-cb');
                if (cb) cb.checked = false;
            }
        });
        const selAll = document.getElementById('coSelectAllStaff');
        if (selAll) selAll.checked = false;
        updateSelectedStaffCount();
    }

    function resetCompOffModalForm() {
        document.getElementById('compOffForm')?.reset();
        document.querySelectorAll('.co-staff-cb').forEach(cb => cb.checked = false);
        const selAll = document.getElementById('coSelectAllStaff');
        if (selAll) selAll.checked = false;
        const filterMonth = document.getElementById('coFilterMonth')?.value;
        if (filterMonth && document.getElementById('co_month_year')) {
            document.getElementById('co_month_year').value = filterMonth;
        }
        if (document.getElementById('co_add_mode')) {
            document.getElementById('co_add_mode').value = 'add';
        }
        filterStaffChecklist();
        updateSelectedStaffCount();
    }

    document.getElementById('btnOpenCompOffModal')?.addEventListener('click', () => {
        resetCompOffModalForm();
        const titleEl = document.getElementById('coModalTitle');
        if (titleEl) titleEl.innerHTML = '<i class="mdi mdi-calendar-plus me-1"></i> Add Comp-Off Leave';
        showCoModal();
    });

    document.getElementById('coBranchFilter')?.addEventListener('change', filterStaffChecklist);
    document.getElementById('coDeptFilter')?.addEventListener('change', filterStaffChecklist);
    document.getElementById('coStaffSearch')?.addEventListener('input', filterStaffChecklist);
    document.getElementById('coStaffList')?.addEventListener('change', updateSelectedStaffCount);
    document.getElementById('coSelectAllStaff')?.addEventListener('change', function () {
        document.querySelectorAll('#coStaffList .co-staff-item').forEach(lbl => {
            if (lbl.style.display !== 'none') {
                const cb = lbl.querySelector('.co-staff-cb');
                if (cb) cb.checked = this.checked;
            }
        });
        updateSelectedStaffCount();
    });

    let rowsCache = [];

    async function loadCompOff() {
        const month = document.getElementById('coFilterMonth').value;
        const tbody = document.getElementById('coTableBody');
        tbody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-4">Loading...</td></tr>';

        try {
            const res = await fetch('/api/comp-off/list?month=' + encodeURIComponent(month), {
                headers: authHeaders,
                credentials: 'same-origin'
            });
            const json = await res.json();
            rowsCache = json.data || [];
            if (!rowsCache.length) {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center text-muted py-4">No Comp-Off records for this month.</td></tr>';
                return;
            }
            tbody.innerHTML = rowsCache.map(r => `
                <tr>
                    <td><span class="badge bg-light text-dark border">${esc(r.emp_code || '-')}</span></td>
                    <td class="fw-semibold">${esc(((r.firstname || '') + ' ' + (r.lastname || '')).trim())}</td>
                    <td>${esc(r.department_name || '-')}</td>
                    <td>${esc(r.month_year)}</td>
                    <td>${parseFloat(r.earned_days)}</td>
                    <td>${parseFloat(r.used_days)}</td>
                    <td><span class="badge bg-success-subtle text-success border border-success-subtle fw-bold">${parseFloat(r.remaining_days)} Days</span></td>
                    <td>${parseFloat(r.remaining_leave_balance)} / ${parseFloat(r.max_leave_cap)} days</td>
                    <td>${esc(r.remarks || '-')}</td>
                    <td>
                        <div class="d-flex flex-nowrap gap-1">
                            <?php if ($canManageCompOff): ?>
                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2 btn-co-edit" data-id="${r.id}" title="Edit">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 btn-co-del" data-id="${r.id}" title="Delete">
                                <i class="mdi mdi-delete"></i>
                            </button>
                            <?php else: ?>
                            <a href="<?= base_url('timesheet') ?>" class="btn btn-sm btn-outline-success py-0 px-2">Apply</a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            `).join('');
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="10" class="text-center text-danger py-4">Failed to load Comp-Off records.</td></tr>';
        }
    }

    document.getElementById('coTableBody').addEventListener('click', async function (e) {
        const editBtn = e.target.closest('.btn-co-edit');
        const delBtn = e.target.closest('.btn-co-del');

        if (editBtn) {
            const id = parseInt(editBtn.dataset.id, 10);
            const row = rowsCache.find(r => parseInt(r.id, 10) === id);
            if (!row) return;
            resetCompOffModalForm();
            const titleEl = document.getElementById('coModalTitle');
            if (titleEl) titleEl.innerHTML = '<i class="mdi mdi-pencil me-1"></i> Edit Comp-Off Leave';
            document.querySelectorAll('.co-staff-cb').forEach(cb => {
                cb.checked = (parseInt(cb.value, 10) === parseInt(row.employee_id, 10));
            });
            updateSelectedStaffCount();
            document.getElementById('co_month_year').value = row.month_year;
            document.getElementById('co_earned').value = parseFloat(row.earned_days || 0);
            document.getElementById('co_used').value = parseFloat(row.used_days || 0);
            document.getElementById('co_add_mode').value = 'set';
            document.getElementById('co_remarks').value = row.remarks || '';
            showCoModal();
        } else if (delBtn) {
            const id = delBtn.dataset.id;
            const ask = window.Swal
                ? await Swal.fire({ icon: 'warning', title: 'Delete Comp-Off?', text: 'This will remove the Comp-Off entry and update leave balance.', showCancelButton: true, confirmButtonText: 'Delete', confirmButtonColor: '#dc3545' })
                : { isConfirmed: confirm('Delete this Comp-Off entry?') };
            if (!ask.isConfirmed) return;

            const res = await fetch('/api/comp-off/delete/' + id, {
                method: 'DELETE',
                headers: authHeaders,
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (json.status) {
                toast('success', json.message || 'Comp-Off deleted.');
                loadCompOff();
            } else {
                toast('error', json.message || 'Failed to delete');
            }
        }
    });

    const form = document.getElementById('compOffForm');
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const empIds = Array.from(document.querySelectorAll('.co-staff-cb:checked')).map(c => parseInt(c.value, 10));
            if (!empIds.length) {
                toast('warning', 'Please select at least one staff member.');
                return;
            }
            const btn = document.getElementById('coSubmitBtn');
            btn.disabled = true;
            try {
                const res = await fetch('/api/comp-off/save', {
                    method: 'POST',
                    headers: { ...authHeaders, 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        employee_ids: empIds,
                        month_year: document.getElementById('co_month_year').value,
                        earned_days: document.getElementById('co_earned').value,
                        used_days: document.getElementById('co_used').value,
                        add_mode: document.getElementById('co_add_mode').value,
                        remarks: document.getElementById('co_remarks').value.trim()
                    })
                });
                const json = await res.json();
                if (json.status) {
                    hideCoModal();
                    loadCompOff();
                    toast('success', json.message || 'Comp-Off saved.');
                } else {
                    const msg = json.messages ? Object.values(json.messages).join(' ') : (json.message || 'Failed to save.');
                    toast('error', msg);
                }
            } catch (err) {
                toast('error', 'Request failed while saving Comp-Off.');
            } finally {
                btn.disabled = false;
            }
        });
    }

    document.getElementById('coFilterMonth').addEventListener('change', loadCompOff);
    loadCompOff();
});
</script>
<?= $this->endSection() ?>
