<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<style>
    .btn-hg-holidays,
    .btn-hg-targets {
        color: #0b3d2e !important;
        border-color: #0b3d2e !important;
        background-color: #ffffff !important;
    }
    .btn-hg-holidays:hover,
    .btn-hg-targets:hover {
        background-color: #ecfdf5 !important;
        color: #0b3d2e !important;
        border-color: #0b3d2e !important;
    }
</style>

<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">
                        <i class="mdi mdi-calendar-multiselect text-primary me-2"></i>Holiday Groups
                    </h4>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="/add" class="btn hr-btnbg text-nowrap">
                        <i class="mdi mdi-plus me-1"></i> Add Holiday
                    </a>
                    <a href="/holidays" class="btn btn-secondary text-nowrap">
                        <i class="mdi mdi-calendar-check me-1"></i> Manage Holiday
                    </a>
                </div>
            </div>

            <input type="hidden" id="hg_edit_id" value="">
            <div class="row g-3 mb-4 align-items-end">
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Group Name <span class="text-danger">*</span></label>
                    <input type="text" id="hg_name" class="form-control" placeholder="e.g. Gujarat Regional Holidays">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Description</label>
                    <input type="text" id="hg_desc" class="form-control" placeholder="Optional description">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold d-block">Default Group</label>
                    <div class="d-flex align-items-center form-control bg-light" style="height: 44px;">
                        <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                            <input type="checkbox" id="hg_default" style="width: 16px; height: 16px;">
                            <span>Set Default</span>
                        </label>
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status</label>
                    <div class="d-flex gap-2">
                        <select id="hg_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <button type="button" id="hg_save_btn" class="btn hr-btnbg px-3">Save</button>
                        <button type="button" id="hg_reset_btn" class="btn btn-secondary px-3">Reset</button>
                    </div>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Group Name</th>
                            <th>Assigned Holidays</th>
                            <th>Assigned Branches / Staff</th>
                            <th style="width: 110px;">Status</th>
                            <th class="text-center" style="width: 210px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="hgTableBody">
                        <tr><td colspan="6" class="text-center text-muted py-3">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Assign Holidays Modal -->
<div class="modal fade" id="hgHolidaysModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="--bs-modal-width: 560px; max-width: 560px;">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-bold mb-0">Assign Holidays — <span id="hgHolModalName"></span></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="hgHolModalGroupId" value="">
                <div class="row g-2 mb-2 align-items-center">
                    <div class="col-sm-5">
                        <input type="text" id="hgHolSearch" class="form-control form-control-sm" placeholder="Search holiday title...">
                    </div>
                    <div class="col-sm-7 d-flex gap-1 justify-content-sm-end flex-wrap">
                        <select id="hgHolYear" class="form-select form-select-sm" style="max-width: 105px;">
                            <option value="all">All Years</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-outline-primary text-nowrap" id="hgHolSelectAll">All</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary text-nowrap" id="hgHolClearAll">Clear</button>
                        <button type="button" class="btn btn-sm btn-outline-success text-nowrap" id="hgHolToggleQuickAdd">+ Quick Add</button>
                    </div>
                </div>
                <div id="hgQuickAddBox" class="border rounded bg-light p-2 mb-2 d-none">
                    <div class="row g-2 align-items-center">
                        <div class="col-sm-5">
                            <input type="text" id="hgQuickTitle" class="form-control form-control-sm" placeholder="Holiday title (e.g. Diwali)">
                        </div>
                        <div class="col-sm-4">
                            <input type="date" id="hgQuickDate" class="form-control form-control-sm">
                        </div>
                        <div class="col-sm-3 d-grid">
                            <button type="button" id="hgQuickAddBtn" class="btn btn-sm hr-btnbg">Add &amp; Select</button>
                        </div>
                    </div>
                </div>
                <div id="hgHolChecklist" class="border rounded p-2" style="max-height: 270px; overflow-y: auto;"></div>
            </div>
            <div class="modal-footer py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn hr-btnbg btn-sm" id="hgHolSaveBtn">Save Holidays</button>
            </div>
        </div>
    </div>
</div>

<!-- Assign Branches & Employees Modal -->
<div class="modal fade" id="hgTargetsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="--bs-modal-width: 560px; max-width: 560px;">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h6 class="modal-title fw-bold mb-0">Assign Branches &amp; Employees — <span id="hgTargetModalName"></span></h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <input type="hidden" id="hgTargetModalGroupId" value="">
                <ul class="nav nav-tabs mb-2" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active py-1 px-3" data-bs-toggle="tab" data-bs-target="#hgTabBranches" type="button">Branches</button>
                    </li>
                    <li class="nav-item">
                        <button class="nav-link py-1 px-3" data-bs-toggle="tab" data-bs-target="#hgTabEmployees" type="button">Employees</button>
                    </li>
                </ul>
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="hgTabBranches">
                        <div id="hgBranchChecklist" class="row g-2" style="max-height: 270px; overflow-y: auto;"></div>
                    </div>
                    <div class="tab-pane fade" id="hgTabEmployees">
                        <input type="text" id="hgEmpSearch" class="form-control form-control-sm mb-2" placeholder="Search employee name or code...">
                        <div id="hgEmpChecklist" class="border rounded p-2" style="max-height: 240px; overflow-y: auto;"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn hr-btnbg btn-sm" id="hgTargetSaveBtn">Save Assignments</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};

    let modalHolidaysData = [];
    let modalAvailableYears = [];
    let selectedHolidayIds = new Set();
    let modalEmployeesData = [];
    let selectedEmployeeIds = new Set();

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    async function apiFetch(url, options = {}) {
        const opts = Object.assign({ credentials: 'same-origin', headers: Object.assign({}, authHeaders, options.headers || {}) }, options);
        let res = await fetch(url, opts);
        let ctype = (res.headers.get('content-type') || '').toLowerCase();
        if ((!res.ok || !ctype.includes('application/json')) && token) {
            const retryHeaders = Object.assign({}, options.headers || {});
            delete retryHeaders['Authorization'];
            res = await fetch(url, Object.assign({}, options, { credentials: 'same-origin', headers: retryHeaders }));
        }
        return res.json();
    }

    async function loadGroups() {
        const tbody = document.getElementById('hgTableBody');
        tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-3">Loading...</td></tr>';
        try {
            const res = await apiFetch('/api/holiday-groups/list');
            const list = (res && res.data) ? res.data : [];
            if (!list.length) {
                tbody.innerHTML = '<tr><td colspan="6" class="text-center text-muted py-4">No holiday groups created yet. Use the form above to add one.</td></tr>';
                return;
            }
            tbody.innerHTML = list.map((g, idx) => {
                const active = g.status === 'active';
                return `
                    <tr>
                        <td>${idx + 1}</td>
                        <td>
                            <div class="fw-semibold">${esc(g.group_name)} ${g.is_default ? '<span class="badge bg-primary ms-1">Default</span>' : ''}</div>
                            ${g.description ? `<small class="text-muted">${esc(g.description)}</small>` : ''}
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-pill btn-hg-holidays" data-id="${g.id}">
                                <i class="mdi mdi-calendar-check me-1"></i>${g.holiday_count} Holiday(s)
                            </button>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-info rounded-pill btn-hg-targets" data-id="${g.id}">
                                <i class="mdi mdi-office-building me-1"></i>${g.branch_count} Branch &bull; ${g.employee_count} Staff
                            </button>
                        </td>
                        <td>
                            <button type="button" class="badge border-0 ${active ? 'bg-success' : 'bg-danger'} btn-hg-toggle" data-id="${g.id}" style="cursor:pointer;">
                                ${active ? 'Active' : 'Inactive'}
                            </button>
                        </td>
                        <td class="text-center text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-hg-edit"
                                data-id="${g.id}" data-name="${esc(g.group_name)}" data-desc="${esc(g.description)}"
                                data-default="${g.is_default}" data-status="${esc(g.status)}" title="Edit">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-hg-del" data-id="${g.id}" title="Delete">
                                <i class="mdi mdi-delete"></i>
                            </button>
                        </td>
                    </tr>`;
            }).join('');
        } catch (err) {
            tbody.innerHTML = '<tr><td colspan="6" class="text-center text-danger py-3">Unable to load holiday groups.</td></tr>';
        }
    }

    function resetForm() {
        document.getElementById('hg_edit_id').value = '';
        document.getElementById('hg_name').value = '';
        document.getElementById('hg_desc').value = '';
        document.getElementById('hg_default').checked = false;
        document.getElementById('hg_status').value = 'active';
    }

    document.getElementById('hg_reset_btn').addEventListener('click', resetForm);

    document.getElementById('hg_save_btn').addEventListener('click', async () => {
        const id = parseInt(document.getElementById('hg_edit_id').value || '0', 10);
        const name = document.getElementById('hg_name').value.trim();
        if (!name) {
            Swal.fire('Validation', 'Holiday group name is required.', 'warning');
            return;
        }
        const payload = {
            id,
            group_name: name,
            description: document.getElementById('hg_desc').value.trim(),
            is_default: document.getElementById('hg_default').checked ? 1 : 0,
            status: document.getElementById('hg_status').value
        };
        const res = await apiFetch('/api/holiday-groups/save', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        if (res && res.status) {
            Swal.fire('Saved!', res.message || 'Holiday group saved.', 'success');
            resetForm();
            loadGroups();
        } else {
            const msg = (res && res.messages) ? Object.values(res.messages).join(' ') : (res.message || 'Failed to save.');
            Swal.fire('Error', msg, 'error');
        }
    });

    function renderHolidayChecklist() {
        const q = document.getElementById('hgHolSearch').value.trim().toLowerCase();
        const yr = document.getElementById('hgHolYear').value;
        const container = document.getElementById('hgHolChecklist');

        const filtered = modalHolidaysData.filter(h => {
            const matchYr = yr === 'all' || String(h.holiday_date || '').startsWith(yr);
            const matchQ = !q || String(h.title || '').toLowerCase().includes(q);
            return matchYr && matchQ;
        });

        if (!filtered.length) {
            const targetYear = (yr !== 'all') ? Number(yr) : <?= (int) date('Y') ?>;
            if (!q && targetYear >= 2024 && targetYear <= 2030) {
                if (!modalHolidaysData.length) {
                    document.getElementById('hgQuickAddBox').classList.remove('d-none');
                }
                container.innerHTML = `
                    <div class="text-center py-4 px-2">
                        <div class="text-muted small mb-2">No holidays added for ${targetYear} yet.</div>
                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                            <button type="button" class="btn btn-sm btn-outline-success" id="hgSeedYearBtn">
                                <i class="mdi mdi-auto-fix me-1"></i>Auto-Generate ${targetYear} Holidays
                            </button>
                            <a href="/add" class="btn btn-sm btn-outline-primary">Open Add Holiday Page</a>
                        </div>
                    </div>`;
                const seedBtn = document.getElementById('hgSeedYearBtn');
                if (seedBtn) {
                    seedBtn.addEventListener('click', async () => {
                        seedBtn.disabled = true;
                        const res = await apiFetch('/api/holiday-groups/seed-year', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ year: targetYear })
                        });
                        if (res && res.status) {
                            modalHolidaysData = res.holidays || [];
                            if (Array.isArray(res.years)) modalAvailableYears = res.years;
                            refreshHolidayYears(String(targetYear));
                            renderHolidayChecklist();
                        } else {
                            seedBtn.disabled = false;
                        }
                    });
                }
            } else {
                container.innerHTML = '<div class="text-center text-muted py-3 small">No holidays match this filter.</div>';
            }
            return;
        }
        container.innerHTML = filtered.map(h => {
            const hid = Number(h.id);
            const checked = selectedHolidayIds.has(hid) ? 'checked' : '';
            return `
                <label class="d-flex align-items-center justify-content-between py-2 px-2 border-bottom mb-0" style="cursor:pointer;">
                    <div class="d-flex align-items-center gap-2">
                        <input type="checkbox" class="form-check-input mt-0 hg-hol-chk" value="${hid}" ${checked}>
                        <span class="fw-semibold">${esc(h.title)}</span>
                    </div>
                    <span class="badge bg-light text-dark border">${esc(h.holiday_date)}</span>
                </label>`;
        }).join('');

        container.querySelectorAll('.hg-hol-chk').forEach(chk => {
            chk.addEventListener('change', () => {
                const hid = Number(chk.value);
                if (chk.checked) selectedHolidayIds.add(hid);
                else selectedHolidayIds.delete(hid);
            });
        });
    }

    function refreshHolidayYears(preferredValue = null) {
        const curYr = new Date().getFullYear();
        const fallbackRange = Array.from({ length: 8 }, (_, i) => curYr - 2 + i);
        const dataYrs = modalHolidaysData.map(h => parseInt(String(h.holiday_date || '').slice(0, 4), 10)).filter(Boolean);
        const merged = Array.from(new Set([...(modalAvailableYears || []), ...fallbackRange, ...dataYrs])).sort((a, b) => a - b);

        const yrSel = document.getElementById('hgHolYear');
        const prev = preferredValue !== null ? preferredValue : (yrSel.value || String(curYr));
        yrSel.innerHTML = '<option value="all">All Years</option>' + merged.map(y => `<option value="${y}">${y}</option>`).join('');
        yrSel.value = Array.from(yrSel.options).some(o => o.value === prev) ? prev : String(curYr);
    }

    function renderEmployeeChecklist() {
        const q = document.getElementById('hgEmpSearch').value.trim().toLowerCase();
        const container = document.getElementById('hgEmpChecklist');
        const filtered = modalEmployeesData.filter(e => {
            const label = `${e.firstname || ''} ${e.lastname || ''} ${e.emp_code || ''} ${e.branch_name || ''}`.toLowerCase();
            return !q || label.includes(q);
        });
        if (!filtered.length) {
            container.innerHTML = '<div class="text-center text-muted py-3 small">No matching employees.</div>';
            return;
        }
        container.innerHTML = filtered.map(e => {
            const eid = Number(e.id);
            const checked = selectedEmployeeIds.has(eid) ? 'checked' : '';
            const fullName = `${e.firstname || ''} ${e.lastname || ''}`.trim();
            return `
                <label class="d-flex align-items-center justify-content-between py-2 px-2 border-bottom mb-0" style="cursor:pointer;">
                    <div class="d-flex align-items-center gap-2">
                        <input type="checkbox" class="form-check-input mt-0 hg-emp-chk" value="${eid}" ${checked}>
                        <span class="fw-semibold">${esc(fullName)}</span>
                        <small class="text-muted">${esc(e.emp_code || '')}</small>
                    </div>
                    <span class="badge bg-light text-dark border">${esc(e.branch_name || 'Main')}</span>
                </label>`;
        }).join('');

        container.querySelectorAll('.hg-emp-chk').forEach(chk => {
            chk.addEventListener('change', () => {
                const eid = Number(chk.value);
                if (chk.checked) selectedEmployeeIds.add(eid);
                else selectedEmployeeIds.delete(eid);
            });
        });
    }

    document.getElementById('hgTableBody').addEventListener('click', async function (e) {
        const editBtn = e.target.closest('.btn-hg-edit');
        if (editBtn) {
            document.getElementById('hg_edit_id').value = editBtn.dataset.id;
            document.getElementById('hg_name').value = editBtn.dataset.name;
            document.getElementById('hg_desc').value = editBtn.dataset.desc || '';
            document.getElementById('hg_default').checked = Number(editBtn.dataset.default) === 1;
            document.getElementById('hg_status').value = editBtn.dataset.status || 'active';
            window.scrollTo({ top: 0, behavior: 'smooth' });
            return;
        }

        const toggleBtn = e.target.closest('.btn-hg-toggle');
        if (toggleBtn) {
            const res = await apiFetch('/api/holiday-groups/toggle/' + toggleBtn.dataset.id, { method: 'POST' });
            if (res && res.status) loadGroups();
            return;
        }

        const delBtn = e.target.closest('.btn-hg-del');
        if (delBtn) {
            const confirmRes = await Swal.fire({
                title: 'Delete Holiday Group?',
                text: 'This removes the group and its assignments (holidays in Manage Holiday stay intact).',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Delete'
            });
            if (!confirmRes.isConfirmed) return;
            const res = await apiFetch('/api/holiday-groups/delete/' + delBtn.dataset.id, { method: 'DELETE' });
            if (res && res.status) {
                Swal.fire('Deleted!', res.message || 'Deleted.', 'success');
                loadGroups();
            }
            return;
        }

        const holBtn = e.target.closest('.btn-hg-holidays');
        if (holBtn) {
            const gid = holBtn.dataset.id;
            const res = await apiFetch('/api/holiday-groups/details/' + gid);
            if (!res || !res.status) return;
            const d = res.data;
            document.getElementById('hgHolModalGroupId').value = gid;
            document.getElementById('hgHolModalName').textContent = d.group.group_name;
            modalHolidaysData = d.holidays || [];
            modalAvailableYears = d.years || [];
            selectedHolidayIds = new Set((d.assigned_holiday_ids || []).map(Number));

            refreshHolidayYears('<?= date('Y') ?>');
            document.getElementById('hgHolSearch').value = '';
            document.getElementById('hgQuickAddBox').classList.toggle('d-none', modalHolidaysData.length > 0);
            renderHolidayChecklist();
            bootstrap.Modal.getOrCreateInstance(document.getElementById('hgHolidaysModal')).show();
            return;
        }

        const tgtBtn = e.target.closest('.btn-hg-targets');
        if (tgtBtn) {
            const gid = tgtBtn.dataset.id;
            const res = await apiFetch('/api/holiday-groups/details/' + gid);
            if (!res || !res.status) return;
            const d = res.data;
            document.getElementById('hgTargetModalGroupId').value = gid;
            document.getElementById('hgTargetModalName').textContent = d.group.group_name;

            const branchIds = new Set((d.assigned_branch_ids || []).map(Number));
            document.getElementById('hgBranchChecklist').innerHTML = (d.branches || []).map(b => `
                <div class="col-md-6">
                    <label class="d-flex align-items-center gap-2 border rounded p-2 mb-0" style="cursor:pointer;">
                        <input type="checkbox" class="form-check-input mt-0 hg-branch-chk" value="${b.id}" ${branchIds.has(Number(b.id)) ? 'checked' : ''}>
                        <span class="fw-semibold">${esc(b.name)}</span>
                        <small class="text-muted">(${esc(b.code || '')})</small>
                    </label>
                </div>`).join('');

            modalEmployeesData = d.employees || [];
            selectedEmployeeIds = new Set((d.assigned_employee_ids || []).map(Number));
            document.getElementById('hgEmpSearch').value = '';
            renderEmployeeChecklist();
            bootstrap.Modal.getOrCreateInstance(document.getElementById('hgTargetsModal')).show();
        }
    });

    document.getElementById('hgHolSearch').addEventListener('input', renderHolidayChecklist);
    document.getElementById('hgHolYear').addEventListener('change', renderHolidayChecklist);
    document.getElementById('hgEmpSearch').addEventListener('input', renderEmployeeChecklist);

    document.getElementById('hgHolToggleQuickAdd').addEventListener('click', () => {
        document.getElementById('hgQuickAddBox').classList.toggle('d-none');
    });

    document.getElementById('hgQuickAddBtn').addEventListener('click', async () => {
        const title = document.getElementById('hgQuickTitle').value.trim();
        const holidayDate = document.getElementById('hgQuickDate').value;
        const gid = parseInt(document.getElementById('hgHolModalGroupId').value || '0', 10);
        if (!title || !holidayDate) {
            Swal.fire('Validation', 'Please enter holiday title and date.', 'warning');
            return;
        }
        const res = await apiFetch('/api/holiday-groups/quick-add-holiday', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ title, holiday_date: holidayDate, holiday_group_id: gid })
        });
        if (res && res.status && res.holiday) {
            const hid = Number(res.holiday.id);
            if (!modalHolidaysData.some(h => Number(h.id) === hid)) {
                modalHolidaysData.push(res.holiday);
                modalHolidaysData.sort((a, b) => String(a.holiday_date).localeCompare(String(b.holiday_date)));
            }
            selectedHolidayIds.add(hid);
            const addedYr = holidayDate.slice(0, 4);
            document.getElementById('hgQuickTitle').value = '';
            document.getElementById('hgQuickDate').value = '';
            refreshHolidayYears(addedYr);
            renderHolidayChecklist();
            loadGroups();
        } else {
            Swal.fire('Error', (res && res.message) || 'Unable to add holiday.', 'error');
        }
    });

    document.getElementById('hgHolSelectAll').addEventListener('click', () => {
        document.querySelectorAll('#hgHolChecklist .hg-hol-chk').forEach(chk => {
            chk.checked = true;
            selectedHolidayIds.add(Number(chk.value));
        });
    });
    document.getElementById('hgHolClearAll').addEventListener('click', () => {
        document.querySelectorAll('#hgHolChecklist .hg-hol-chk').forEach(chk => {
            chk.checked = false;
            selectedHolidayIds.delete(Number(chk.value));
        });
    });

    document.getElementById('hgHolSaveBtn').addEventListener('click', async () => {
        const gid = document.getElementById('hgHolModalGroupId').value;
        const res = await apiFetch('/api/holiday-groups/assign-holidays/' + gid, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ holiday_ids: Array.from(selectedHolidayIds) })
        });
        if (res && res.status) {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('hgHolidaysModal')).hide();
            Swal.fire('Saved!', res.message || 'Holidays updated.', 'success');
            loadGroups();
        }
    });

    document.getElementById('hgTargetSaveBtn').addEventListener('click', async () => {
        const gid = document.getElementById('hgTargetModalGroupId').value;
        const branchIds = Array.from(document.querySelectorAll('#hgBranchChecklist .hg-branch-chk:checked')).map(c => Number(c.value));
        const res = await apiFetch('/api/holiday-groups/assign-targets/' + gid, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ branch_ids: branchIds, employee_ids: Array.from(selectedEmployeeIds) })
        });
        if (res && res.status) {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('hgTargetsModal')).hide();
            Swal.fire('Saved!', res.message || 'Assignments updated.', 'success');
            loadGroups();
        }
    });

    loadGroups();
});
</script>

<?= $this->endSection() ?>
