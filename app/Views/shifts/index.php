<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .shift-header-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .shift-header-title {
        font-size: 1.15rem;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }
    .shift-header-sub {
        font-size: 12.5px;
        color: #64748b;
    }
    .shift-controls-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }
    .shift-filters-row {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .shift-filters-row .form-select {
        height: 36px !important;
        min-height: 36px !important;
        width: 155px !important;
        min-width: 155px !important;
        font-size: 13px !important;
        border-radius: 6px !important;
        border: 1px solid #d1d5db !important;
        background-color: #ffffff !important;
        color: #1e293b !important;
        padding: 0 28px 0 10px !important;
        box-shadow: none !important;
    }
    .shift-filters-row .form-select#shiftStatusFilter {
        width: 130px !important;
        min-width: 130px !important;
    }
    .shift-filters-row .form-select:focus {
        border-color: var(--hr-primary, #0b3d2e) !important;
        box-shadow: 0 0 0 2px rgba(11, 61, 46, 0.12) !important;
    }
    .shift-btn-group {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: nowrap;
    }
    .shift-btn-group .btn,
    .shift-btn-group .btn-group > .btn {
        height: 36px !important;
        min-height: 36px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px;
        font-size: 13px !important;
        font-weight: 600 !important;
        padding: 0 13px !important;
        border-radius: 6px !important;
        white-space: nowrap;
        line-height: 1 !important;
    }
    .shift-btn-group .btn-group > .btn:first-child {
        border-top-right-radius: 0 !important;
        border-bottom-right-radius: 0 !important;
    }
    .shift-btn-group .btn-group > .dropdown-toggle-split {
        padding: 0 9px !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-left: 1px solid rgba(255, 255, 255, 0.25) !important;
    }
    .shift-btn-outline {
        background: #ffffff !important;
        color: var(--hr-primary-text, #0b3d2e) !important;
        border: 1px solid var(--hr-primary, #0b3d2e) !important;
    }
    .shift-btn-outline:hover,
    .shift-btn-outline:focus {
        background: #f0fdf4 !important;
        color: var(--hr-primary-text, #0b3d2e) !important;
    }
    .shift-kpi-strip {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 16px;
    }
    .shift-kpi-box {
        background: #f8fafc;
        border: 1px solid #e6ecf2;
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .shift-kpi-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
    }
    .shift-kpi-val {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.15;
    }
    .shift-kpi-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .shift-badge-night {
        background: #ede9fe;
        color: #5b21b6;
        font-size: 10.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }
    .shift-status-pill {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        display: inline-block;
    }
    .shift-status-active { background: #dcfce7; color: #15803d; }
    .shift-status-inactive { background: #f1f5f9; color: #475569; }
    #shifts-table th,
    #shifts-table td {
        padding: 11px 10px !important;
        font-size: 0.84rem;
        vertical-align: middle;
    }
    #shifts-table tbody td.dataTables_empty {
        background: #ffffff !important;
        color: #64748b !important;
        padding: 28px 12px !important;
    }
    @media (min-width: 992px) {
        .shift-table-wrap { overflow-x: visible !important; }
        div.dataTables_wrapper div.dataTables_filter label input {
            width: 240px !important;
            height: 34px !important;
            border-radius: 6px !important;
        }
    }
    @media (max-width: 1199.98px) {
        .shift-header-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .shift-controls-bar {
            justify-content: space-between;
        }
    }
    @media (max-width: 767.98px) {
        .shift-kpi-strip {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .shift-controls-bar {
            flex-direction: column;
            align-items: stretch;
        }
        .shift-filters-row {
            width: 100%;
            flex-wrap: wrap;
        }
        .shift-filters-row .form-select,
        .shift-filters-row .form-select#shiftStatusFilter {
            flex: 1 1 140px !important;
            width: auto !important;
            min-width: 0 !important;
        }
        .shift-btn-group {
            width: 100%;
            flex-wrap: wrap;
        }
        .shift-btn-group > .btn,
        .shift-btn-group > .btn-group {
            flex: 1 1 auto;
        }
    }
</style>

<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <!-- Clean Top Header & Toolbar -->
                <div class="shift-header-bar">
                    <div>
                        <h4 class="shift-header-title">Manage Shifts</h4>
                        <div class="shift-header-sub">Configure branch work schedules, lunch breaks, grace minutes, and assigned staff</div>
                    </div>

                    <div class="shift-controls-bar">
                        <div class="shift-filters-row">
                            <select id="shiftBranchFilter" class="form-select" <?= !empty($isBranchAdmin) ? 'disabled' : '' ?>>
                                <?php if (empty($isBranchAdmin)): ?>
                                    <option value="">All Branches</option>
                                <?php endif; ?>
                                <?php foreach ($branches as $br): ?>
                                    <option value="<?= (int) $br['id'] ?>" <?= ((int) $br['id'] === (int) ($selectedBranchId ?? 0) || (!empty($isBranchAdmin) && count($branches) === 1)) ? 'selected' : '' ?>>
                                        <?= esc($br['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                            <select id="shiftStatusFilter" class="form-select">
                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="shift-btn-group">
                            <div class="btn-group">
                                <button type="button" id="btnExportShiftsExcel" class="btn hr-btnbg">
                                    <i class="mdi mdi-file-excel"></i> Export
                                </button>
                                <button type="button" class="btn hr-btnbg dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="visually-hidden">Export Options</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                    <li><a class="dropdown-item" href="javascript:void(0)" id="exportShiftsXlsx"><i class="mdi mdi-file-excel text-success me-2"></i>Export Excel (.xlsx)</a></li>
                                    <li><a class="dropdown-item" href="javascript:void(0)" id="exportShiftsCsv"><i class="mdi mdi-file-delimited text-primary me-2"></i>Export CSV (.csv)</a></li>
                                </ul>
                            </div>

                            <a href="<?= base_url('shifts/assign') ?>" class="btn shift-btn-outline">
                                <i class="mdi mdi-account-clock-outline"></i> Assign Shift
                            </a>

                            <?php if (!empty($canManageShifts)): ?>
                                <a href="<?= base_url('shifts/create') ?>" class="btn hr-btnbg">
                                    <i class="mdi mdi-plus"></i> Add Shift
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Summary KPI Strip -->
                <div class="shift-kpi-strip">
                    <div class="shift-kpi-box">
                        <div>
                            <div class="shift-kpi-label">Total Shifts</div>
                            <div class="shift-kpi-val" id="kpiTotalShifts">0</div>
                        </div>
                        <span class="shift-kpi-icon bg-primary-subtle text-primary"><i class="mdi mdi-clock-outline"></i></span>
                    </div>
                    <div class="shift-kpi-box">
                        <div>
                            <div class="shift-kpi-label">Active Shifts</div>
                            <div class="shift-kpi-val text-success" id="kpiActiveShifts">0</div>
                        </div>
                        <span class="shift-kpi-icon bg-success-subtle text-success"><i class="mdi mdi-check-circle-outline"></i></span>
                    </div>
                    <div class="shift-kpi-box">
                        <div>
                            <div class="shift-kpi-label">Night Shifts</div>
                            <div class="shift-kpi-val text-info" id="kpiNightShifts">0</div>
                        </div>
                        <span class="shift-kpi-icon bg-info-subtle text-info"><i class="mdi mdi-weather-night"></i></span>
                    </div>
                    <div class="shift-kpi-box">
                        <div>
                            <div class="shift-kpi-label">Assigned Staff</div>
                            <div class="shift-kpi-val" id="kpiAssignedStaff">0</div>
                        </div>
                        <span class="shift-kpi-icon bg-warning-subtle text-warning"><i class="mdi mdi-account-group-outline"></i></span>
                    </div>
                </div>

                <!-- Shifts Table -->
                <div class="table-responsive shift-table-wrap">
                    <table class="table table-hover w-100" id="shifts-table">
                        <thead class="table-light">
                            <tr>
                                <th>Shift Name</th>
                                <th>Branch</th>
                                <th>Shift Time</th>
                                <th>Lunch Time</th>
                                <th class="text-center">Net Hours</th>
                                <th class="text-center">Employees</th>
                                <th class="text-center">Status</th>
                                <th class="text-center action-column" style="width: 100px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="shifts-table-body">
                            <tr><td colspan="8" class="text-center text-muted py-4">Loading shifts...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Shift Details Modal -->
<div class="modal fade" id="shiftDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="--bs-modal-width: 600px; max-width: 600px;">
        <div class="modal-content">
            <div class="modal-header py-2 px-3">
                <h5 class="modal-title fw-bold mb-0"><i class="mdi mdi-clock-outline me-1"></i> <span id="viewShiftTitle">Shift Details</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div id="viewShiftBody">Loading...</div>
            </div>
            <div class="modal-footer py-2 px-3">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const canManage = <?= !empty($canManageShifts) ? 'true' : 'false' ?>;

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function apiHeaders(extra = {}) {
        const h = Object.assign({}, extra);
        if (token) h['Authorization'] = 'Bearer ' + token;
        return h;
    }

    function updateKpis(rows) {
        const total = rows.length;
        const active = rows.filter(r => String(r.status || '').toLowerCase() === 'active').length;
        const night = rows.filter(r => parseInt(r.is_night_shift, 10) === 1).length;
        const assigned = rows.reduce((sum, r) => sum + parseInt(r.assigned_count || 0, 10), 0);
        document.getElementById('kpiTotalShifts').textContent = total;
        document.getElementById('kpiActiveShifts').textContent = active;
        document.getElementById('kpiNightShifts').textContent = night;
        document.getElementById('kpiAssignedStaff').textContent = assigned;
    }

    async function loadShifts() {
        const branchId = document.getElementById('shiftBranchFilter').value || '';
        const status   = document.getElementById('shiftStatusFilter').value || '';
        const params   = new URLSearchParams();
        if (branchId) params.set('branch_id', branchId);
        if (status) params.set('status', status);

        try {
            const res = await fetch('<?= base_url('api/shifts') ?>?' + params.toString(), {
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!json || !json.status) {
                throw new Error(json?.message || 'Failed to load shifts');
            }

            const rows = json.shifts || [];
            updateKpis(rows);

            const $table = $('#shifts-table');
            if ($.fn.DataTable.isDataTable($table)) {
                $table.DataTable().clear().destroy();
            }

            let html = '';
            rows.forEach(s => {
                const isActive = (String(s.status || '').toLowerCase() === 'active');
                const statusBadge = isActive
                    ? '<span class="shift-status-pill shift-status-active">Active</span>'
                    : '<span class="shift-status-pill shift-status-inactive">Inactive</span>';
                const nightBadge = parseInt(s.is_night_shift, 10) === 1
                    ? ' <span class="shift-badge-night ms-1"><i class="mdi mdi-weather-night"></i> Night</span>'
                    : '';
                const assignUrl = `<?= base_url('shifts/assign') ?>?branch_id=${encodeURIComponent(s.branch_id)}&shift_id=${encodeURIComponent(s.id)}`;

                let menuItems = `
                    <li><a class="dropdown-item py-2 js-view-shift" href="javascript:void(0)" data-id="${s.id}">
                        <i class="mdi mdi-eye text-primary me-2"></i> View Details
                    </a></li>
                    <li><a class="dropdown-item py-2" href="${assignUrl}">
                        <i class="mdi mdi-account-plus-outline text-success me-2"></i> Assign Employees
                    </a></li>
                `;
                if (canManage) {
                    menuItems += `
                        <li><a class="dropdown-item py-2" href="<?= base_url('shifts/edit/') ?>${s.id}">
                            <i class="mdi mdi-pencil text-warning me-2"></i> Edit Shift
                        </a></li>
                        <li><a class="dropdown-item py-2 js-toggle-shift" href="javascript:void(0)" data-id="${s.id}" data-status="${esc(s.status)}">
                            <i class="mdi ${isActive ? 'mdi-pause-circle-outline text-secondary' : 'mdi-check-circle-outline text-success'} me-2"></i> ${isActive ? 'Deactivate' : 'Activate'}
                        </a></li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li><a class="dropdown-item py-2 text-danger js-delete-shift" href="javascript:void(0)" data-id="${s.id}" data-name="${esc(s.shift_name)}" data-count="${s.assigned_count}">
                            <i class="mdi mdi-delete me-2"></i> Delete Shift
                        </a></li>
                    `;
                }

                html += `
                    <tr>
                        <td>
                            <div class="fw-bold text-dark">${esc(s.shift_name)}${nightBadge}</div>
                            <small class="text-muted">Grace: ${s.grace_minutes} min &bull; ${esc(s.working_days_label)}</small>
                        </td>
                        <td>${esc(s.branch_name || '-')}</td>
                        <td class="text-nowrap fw-semibold">${esc(s.shift_time_formatted)}</td>
                        <td class="text-nowrap">${esc(s.lunch_time_formatted)}</td>
                        <td class="text-center fw-bold text-primary text-nowrap">${esc(s.net_hours_label)}</td>
                        <td class="text-center">
                            <a href="javascript:void(0)" class="badge bg-info-subtle text-info text-decoration-none px-2 py-1 js-view-shift" data-id="${s.id}" title="View assigned employees">
                                ${s.assigned_count} Assigned
                            </a>
                        </td>
                        <td class="text-center">${statusBadge}</td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                <a href="javascript:void(0)" class="text-primary fs-5 me-1 js-view-shift" data-id="${s.id}" title="View Shift">
                                    <i class="mdi mdi-eye"></i>
                                </a>
                                <div class="dropdown d-inline-block">
                                    <a href="javascript:void(0)" class="text-secondary fs-5" data-bs-toggle="dropdown" aria-expanded="false" title="More Actions">
                                        <i class="mdi mdi-dots-vertical"></i>
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end shadow border-0" style="font-size: 13px; border-radius: 8px; z-index: 1060;">
                                        ${menuItems}
                                    </ul>
                                </div>
                            </div>
                        </td>
                    </tr>
                `;
            });

            $('#shifts-table-body').html(html);

            $table.DataTable({
                pageLength: 10,
                order: [[1, 'asc'], [0, 'asc']],
                columnDefs: [
                    { targets: [7], orderable: false, searchable: false }
                ],
                language: {
                    search: '',
                    searchPlaceholder: 'Search shifts...',
                    emptyTable: 'No shifts created yet. Click "+ Add Shift" to create your first shift.'
                }
            });
        } catch (err) {
            $('#shifts-table-body').html(`<tr><td colspan="8" class="text-center text-danger py-4">${esc(err.message)}</td></tr>`);
        }
    }

    async function viewShift(shiftId) {
        const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('shiftDetailsModal'));
        document.getElementById('viewShiftTitle').textContent = 'Shift Details';
        document.getElementById('viewShiftBody').innerHTML = '<div class="text-center py-4 text-muted">Loading...</div>';
        modal.show();

        try {
            const res = await fetch(`<?= base_url('api/shifts/') ?>${shiftId}`, {
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!json || !json.status || !json.shift) {
                throw new Error(json?.message || 'Unable to load shift details');
            }
            const s = json.shift;
            document.getElementById('viewShiftTitle').textContent = s.shift_name;

            const daysPills = (s.working_days_array || []).map(d =>
                `<span class="badge bg-light text-dark border me-1 mb-1">${esc(d)}</span>`
            ).join('') || '-';

            const empList = s.assigned_employees || [];
            const empRows = empList.length
                ? empList.map((e, i) => `
                    <tr>
                        <td>${i + 1}</td>
                        <td><span class="badge bg-light text-dark border">${esc(e.emp_code)}</span></td>
                        <td class="fw-semibold">${esc(e.full_name)}</td>
                        <td>${esc(e.department_name)}</td>
                        <td>${esc(e.effective_from)}</td>
                    </tr>`).join('')
                : '<tr><td colspan="5" class="text-center text-muted py-3">No active employees currently assigned.</td></tr>';

            document.getElementById('viewShiftBody').innerHTML = `
                <div class="row g-2 mb-3 small">
                    <div class="col-6"><strong>Branch:</strong> ${esc(s.branch_name || '-')}</div>
                    <div class="col-6"><strong>Status:</strong> <span class="badge ${s.status === 'active' ? 'bg-success' : 'bg-secondary'}">${esc(String(s.status || '').toUpperCase())}</span></div>
                    <div class="col-6"><strong>Shift Time:</strong> ${esc(s.shift_time_formatted)}${parseInt(s.is_night_shift, 10) === 1 ? ' (Night)' : ''}</div>
                    <div class="col-6"><strong>Lunch Time:</strong> ${esc(s.lunch_time_formatted)}</div>
                    <div class="col-4"><strong>Total Hours:</strong> ${esc(s.total_hours_label)}</div>
                    <div class="col-4"><strong>Lunch:</strong> ${esc(s.lunch_duration_label)}</div>
                    <div class="col-4"><strong>Net Working:</strong> <span class="text-primary fw-bold">${esc(s.net_hours_label)}</span></div>
                    <div class="col-6"><strong>Grace Allowance:</strong> ${s.grace_minutes} min</div>
                    <div class="col-12"><strong>Working Days:</strong> ${daysPills}</div>
                </div>
                <h6 class="fw-bold mb-2">Assigned Employees (${empList.length})</h6>
                <div class="table-responsive" style="max-height: 240px; overflow-y: auto;">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Emp ID</th>
                                <th>Employee</th>
                                <th>Department</th>
                                <th>Effective From</th>
                            </tr>
                        </thead>
                        <tbody>${empRows}</tbody>
                    </table>
                </div>
            `;
        } catch (err) {
            document.getElementById('viewShiftBody').innerHTML = `<div class="alert alert-danger mb-0">${esc(err.message)}</div>`;
        }
    }

    function exportShifts(format) {
        const branchId = document.getElementById('shiftBranchFilter').value || '';
        const status   = document.getElementById('shiftStatusFilter').value || '';
        const params   = new URLSearchParams({ format });
        if (branchId) params.set('branch_id', branchId);
        if (status) params.set('status', status);

        fetch('<?= base_url('api/shifts/export') ?>?' + params.toString(), {
            headers: apiHeaders(),
            credentials: 'same-origin'
        })
        .then(res => {
            if (!res.ok) throw new Error('Export failed');
            return res.blob();
        })
        .then(blob => {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `shifts_${new Date().toISOString().slice(0, 10)}.${format}`;
            document.body.appendChild(a);
            a.click();
            a.remove();
            URL.revokeObjectURL(url);
        })
        .catch(err => Swal.fire('Error', err.message, 'error'));
    }

    $(document).on('click', '.js-view-shift', function () {
        viewShift($(this).data('id'));
    });

    $(document).on('click', '.js-toggle-shift', async function () {
        const id = $(this).data('id');
        try {
            const res = await fetch(`<?= base_url('api/shifts/') ?>${id}/toggle-status`, {
                method: 'POST',
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!res.ok || !json.status) {
                throw new Error(json?.message || 'Status update failed');
            }
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: json.message, showConfirmButton: false, timer: 2200 });
            loadShifts();
        } catch (err) {
            Swal.fire('Error', err.message, 'error');
        }
    });

    $(document).on('click', '.js-delete-shift', async function () {
        const id = $(this).data('id');
        const name = $(this).data('name');
        const count = parseInt($(this).data('count') || '0', 10);

        if (count > 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Cannot Delete Shift',
                text: `${count} employee(s) are currently assigned to "${name}". Please reassign them to another shift first.`
            });
            return;
        }

        const confirm = await Swal.fire({
            icon: 'warning',
            title: 'Delete Shift?',
            text: `Are you sure you want to delete "${name}"?`,
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'Yes, Delete'
        });
        if (!confirm.isConfirmed) return;

        try {
            const res = await fetch(`<?= base_url('api/shifts/') ?>${id}`, {
                method: 'DELETE',
                headers: apiHeaders(),
                credentials: 'same-origin'
            });
            const json = await res.json();
            if (!res.ok || !json.status) {
                throw new Error(json?.message || 'Delete failed');
            }
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: json.message, showConfirmButton: false, timer: 2200 });
            loadShifts();
        } catch (err) {
            Swal.fire('Cannot Delete', err.message, 'warning');
        }
    });

    document.getElementById('shiftBranchFilter').addEventListener('change', loadShifts);
    document.getElementById('shiftStatusFilter').addEventListener('change', loadShifts);
    document.getElementById('btnExportShiftsExcel').addEventListener('click', () => exportShifts('xlsx'));
    document.getElementById('exportShiftsXlsx').addEventListener('click', () => exportShifts('xlsx'));
    document.getElementById('exportShiftsCsv').addEventListener('click', () => exportShifts('csv'));

    loadShifts();
})();
</script>

<?= $this->endSection() ?>
