<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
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
    .ar-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 10px rgba(15, 23, 42, .04);
        padding: 18px 20px;
        margin-bottom: 16px;
    }
    .ar-kpi-card {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 14px;
    }
    .ar-kpi-label {
        font-size: 11px;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .3px;
    }
    .ar-kpi-val {
        font-size: 1.25rem;
        font-weight: 700;
        color: #0b3d2e;
    }
    .ar-btn {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ar-btn:hover { opacity: .92; color: #fff; }
    .ar-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .ar-table thead th {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        padding: 11px 12px;
        white-space: nowrap;
    }
    .ar-table thead th:first-child { border-top-left-radius: 8px; }
    .ar-table thead th:last-child { border-top-right-radius: 8px; }
    .ar-table tbody td {
        padding: 11px 12px;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .ar-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 6px;
        display: inline-block;
        white-space: nowrap;
    }
    .ar-pending { background: #fef3c7; color: #b45309; }
    .ar-approved { background: #dcfce7; color: #15803d; }
    .ar-rejected { background: #fee2e2; color: #b91c1c; }
    .ar-type-pill {
        background: #eef2f7;
        color: #1e293b;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 8px;
        border-radius: 6px;
        display: inline-block;
        white-space: nowrap;
    }
    .ar-act-btn {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 32px !important;
        height: 30px !important;
        padding: 0 !important;
        border-radius: 6px !important;
        font-size: 15px !important;
    }
    .ar-card .form-select {
        padding-right: 2.2rem !important;
        text-overflow: ellipsis;
        white-space: nowrap;
        overflow: hidden;
    }
    @media (max-width: 767.98px) {
        .ar-card { padding: 12px; border-radius: 10px; margin-bottom: 12px; }
        .ar-table thead th, .ar-table tbody td { padding: 8px; font-size: 12px; }
    }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <?php if ($isApprover) : ?>
        <!-- Approver View (Admin / HR / Branch Manager / Department Manager) -->
        <div class="ar-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-0">Employee Attendance Requests</h4>
                    <small class="text-muted">Review missed check-in, timing correction, half-day, and WFH requests</small>
                </div>
                <?php if ($role !== 'admin') : ?>
                    <button type="button" class="ar-btn" data-bs-toggle="modal" data-bs-target="#submitArModal">
                        <i class="mdi mdi-plus-circle-outline"></i> Request My Attendance
                    </button>
                <?php endif; ?>
            </div>

            <!-- KPI Strip -->
            <div class="row g-2 g-md-3 mb-3">
                <div class="col-6 col-md-3">
                    <div class="ar-kpi-card">
                        <div class="ar-kpi-label">Pending Review</div>
                        <div class="ar-kpi-val text-warning"><?= (int)($counts['pending'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="ar-kpi-card">
                        <div class="ar-kpi-label">Approved</div>
                        <div class="ar-kpi-val text-success"><?= (int)($counts['approved'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="ar-kpi-card">
                        <div class="ar-kpi-label">Rejected</div>
                        <div class="ar-kpi-val text-danger"><?= (int)($counts['rejected'] ?? 0) ?></div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="ar-kpi-card">
                        <div class="ar-kpi-label">Total Requests</div>
                        <div class="ar-kpi-val"><?= (int)($counts['total'] ?? 0) ?></div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <form method="get" action="<?= base_url('attendance-requests') ?>" class="row g-2 mb-3">
                <?php if (in_array($role, ['admin', 'hr'], true)) : ?>
                    <div class="col-12 col-sm-6 col-md-3">
                        <select name="branch_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Branches</option>
                            <?php foreach ($branches as $b) : ?>
                                <option value="<?= (int)$b['id'] ?>" <?= ((string)$filterBranchId === (string)$b['id']) ? 'selected' : '' ?>>
                                    <?= esc($b['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                <?php endif; ?>
                <div class="col-12 col-sm-6 col-md-2">
                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="all" <?= strtolower($filterStatus) === 'all' ? 'selected' : '' ?>>All Statuses</option>
                        <option value="Pending" <?= strtolower($filterStatus) === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="Approved" <?= strtolower($filterStatus) === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="Rejected" <?= strtolower($filterStatus) === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <div class="input-group input-group-sm">
                        <input type="text" name="search" class="form-control" placeholder="Search employee, Emp ID, reason..." value="<?= esc($search) ?>">
                        <button type="submit" class="btn btn-outline-secondary"><i class="mdi mdi-magnify"></i></button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="ar-table" data-no-action-menu="1">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Branch / Dept</th>
                            <th>Date</th>
                            <th>Request Type</th>
                            <th>Requested Time</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($requests)) : ?>
                            <?php foreach ($requests as $r) : ?>
                                <?php
                                    $empName = trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''));
                                    if ($empName === '') $empName = $r['username'] ?? ('Employee #' . $r['user_id']);
                                    $st = strtolower((string)($r['status'] ?? 'pending'));
                                    $bCls = $st === 'approved' ? 'ar-approved' : ($st === 'rejected' ? 'ar-rejected' : 'ar-pending');
                                    $typeLabel = $requestTypes[$r['request_type']] ?? ucfirst(str_replace('_', ' ', (string)$r['request_type']));
                                    $inLabel = !empty($r['requested_check_in']) ? date('h:i A', strtotime($r['requested_check_in'])) : '-';
                                    $outLabel = !empty($r['requested_check_out']) ? date('h:i A', strtotime($r['requested_check_out'])) : 'Not set';
                                ?>
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-dark text-capitalize"><?= esc($empName) ?></div>
                                        <small class="text-muted"><?= esc($r['emp_code'] ?: ('#' . $r['user_id'])) ?></small>
                                    </td>
                                    <td>
                                        <div><?= esc($r['branch_name'] ?? '-') ?></div>
                                        <small class="text-muted"><?= esc($r['department_name'] ?? '-') ?></small>
                                    </td>
                                    <td class="text-nowrap fw-semibold"><?= date('d M Y', strtotime($r['attendance_date'])) ?></td>
                                    <td><span class="ar-type-pill"><?= esc($typeLabel) ?></span></td>
                                    <td class="text-nowrap">
                                        <div><span class="text-muted">In:</span> <strong><?= esc($inLabel) ?></strong></div>
                                        <div><span class="text-muted">Out:</span> <strong><?= esc($outLabel) ?></strong></div>
                                    </td>
                                    <td style="max-width:220px;white-space:normal;word-break:break-word;">
                                        <?= esc($r['reason']) ?>
                                        <?php if (!empty($r['admin_remark'])) : ?>
                                            <div class="small text-muted mt-1"><em>Remark: <?= esc($r['admin_remark']) ?></em></div>
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="ar-badge <?= $bCls ?>"><?= esc($r['status']) ?></span></td>
                                    <td class="text-center text-nowrap" data-no-action-menu="1">
                                        <?php if ($st === 'pending') : ?>
                                            <div class="d-inline-flex gap-1">
                                                <button type="button" class="btn btn-sm ar-act-btn text-white"
                                                    style="background:#0b3d2e;"
                                                    title="Approve &amp; Apply Attendance"
                                                    onclick="openApproveArModal(<?= (int)$r['id'] ?>, '<?= esc($empName) ?>', '<?= esc(date('d M Y', strtotime($r['attendance_date']))) ?>', '<?= esc(substr((string)$r['requested_check_in'], 0, 5)) ?>', '<?= esc(!empty($r['requested_check_out']) ? substr((string)$r['requested_check_out'], 0, 5) : '') ?>')">
                                                    <i class="mdi mdi-check"></i>
                                                </button>
                                                <button type="button" class="btn btn-sm btn-outline-danger ar-act-btn"
                                                    title="Reject"
                                                    onclick="rejectArRequest(<?= (int)$r['id'] ?>, '<?= esc($empName) ?>')">
                                                    <i class="mdi mdi-close"></i>
                                                </button>
                                            </div>
                                        <?php else : ?>
                                            <span class="text-muted small">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">No attendance requests found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else : ?>
        <!-- Employee View: Submit Request + Request History -->
        <div class="ar-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-0">Attendance Request</h4>
                    <small class="text-muted">Request attendance regularization for missed check-in, timing correction, half-day, or WFH</small>
                </div>
            </div>

            <form id="employeeArForm" class="row g-3">
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold">Attendance Date <span class="text-danger">*</span></label>
                    <input type="date" name="attendance_date" id="ar_attendance_date" class="form-control"
                        value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="col-12 col-md-3">
                    <label class="form-label fw-semibold">Request Type <span class="text-danger">*</span></label>
                    <select name="request_type" id="ar_request_type" class="form-select" required>
                        <?php foreach ($requestTypes as $k => $lbl) : ?>
                            <option value="<?= esc($k) ?>"><?= esc($lbl) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold">Check-In Time <span class="text-danger">*</span></label>
                    <input type="time" name="requested_check_in" id="ar_check_in" class="form-control" value="09:00" required>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label fw-semibold">Check-Out Time</label>
                    <input type="time" name="requested_check_out" id="ar_check_out" class="form-control" value="18:00">
                </div>
                <div class="col-12 col-md-9">
                    <label class="form-label fw-semibold">Reason <span class="text-danger">*</span></label>
                    <input type="text" name="reason" id="ar_reason" class="form-control" placeholder="e.g., Forgot to punch in / Network issue / On-site client visit" required>
                </div>
                <div class="col-12 col-md-3 d-flex align-items-end">
                    <button type="submit" class="ar-btn w-100 justify-content-center" id="arSubmitBtn">
                        <i class="mdi mdi-send"></i> Submit Request
                    </button>
                </div>
            </form>
        </div>

        <div class="ar-card">
            <h5 class="fw-bold mb-3">My Attendance Requests</h5>
            <div class="table-responsive">
                <table class="ar-table" data-no-action-menu="1">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Request Type</th>
                            <th>Check-In</th>
                            <th>Check-Out</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Remark</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($requests)) : ?>
                            <?php foreach ($requests as $r) : ?>
                                <?php
                                    $st = strtolower((string)($r['status'] ?? 'pending'));
                                    $bCls = $st === 'approved' ? 'ar-approved' : ($st === 'rejected' ? 'ar-rejected' : 'ar-pending');
                                    $typeLabel = $requestTypes[$r['request_type']] ?? ucfirst(str_replace('_', ' ', (string)$r['request_type']));
                                ?>
                                <tr>
                                    <td class="fw-semibold text-nowrap"><?= date('d M Y', strtotime($r['attendance_date'])) ?></td>
                                    <td><span class="ar-type-pill"><?= esc($typeLabel) ?></span></td>
                                    <td class="text-nowrap"><?= date('h:i A', strtotime($r['requested_check_in'])) ?></td>
                                    <td class="text-nowrap"><?= !empty($r['requested_check_out']) ? date('h:i A', strtotime($r['requested_check_out'])) : '-' ?></td>
                                    <td style="max-width:220px;white-space:normal;word-break:break-word;"><?= esc($r['reason']) ?></td>
                                    <td><span class="ar-badge <?= $bCls ?>"><?= esc($r['status']) ?></span></td>
                                    <td><?= esc($r['admin_remark'] ?: '-') ?></td>
                                    <td class="text-center" data-no-action-menu="1">
                                        <?php if ($st === 'pending') : ?>
                                            <button type="button" class="btn btn-sm btn-outline-danger ar-act-btn"
                                                title="Cancel Request" onclick="deleteArRequest(<?= (int)$r['id'] ?>)">
                                                <i class="mdi mdi-delete-outline"></i>
                                            </button>
                                        <?php else : ?>
                                            <span class="text-muted small">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">No attendance requests submitted yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($isApprover && $role !== 'admin') : ?>
<!-- Submit Own Request Modal for HR/Managers -->
<div class="modal fade" id="submitArModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#0b3d2e;color:#fff;">
                <h5 class="modal-title mb-0"><i class="mdi mdi-calendar-check-outline me-1"></i> Request My Attendance</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="modalArForm">
                <div class="modal-body row g-3">
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold">Date *</label>
                        <input type="date" name="attendance_date" class="form-control" value="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold">Type *</label>
                        <select name="request_type" class="form-select" required>
                            <?php foreach ($requestTypes as $k => $lbl) : ?>
                                <option value="<?= esc($k) ?>"><?= esc($lbl) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Check-In *</label>
                        <input type="time" name="requested_check_in" class="form-control" value="09:00" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Check-Out</label>
                        <input type="time" name="requested_check_out" class="form-control" value="18:00">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Reason *</label>
                        <textarea name="reason" class="form-control" rows="2" required placeholder="Reason for attendance request..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ar-btn">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Approve Attendance Request Modal -->
<div class="modal fade" id="approveArModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#0b3d2e;color:#fff;">
                <h5 class="modal-title mb-0"><i class="mdi mdi-check-circle-outline me-1"></i> Approve Attendance Request</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="approve_ar_id">
                <p class="mb-3 small text-muted">
                    Employee: <strong id="approve_ar_emp" class="text-dark"></strong> &bull;
                    Date: <strong id="approve_ar_date" class="text-dark"></strong>
                </p>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Check-In Time *</label>
                        <input type="time" id="approve_ar_checkin" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Check-Out Time</label>
                        <input type="time" id="approve_ar_checkout" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Approval Remark</label>
                        <input type="text" id="approve_ar_remark" class="form-control" placeholder="Optional remark...">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="ar-btn" id="confirmApproveArBtn">Approve &amp; Mark Attendance</button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const csrfName = '<?= csrf_token() ?>';
    const csrfHash = '<?= csrf_hash() ?>';

    function submitArForm(formEl) {
        const fd = new FormData(formEl);
        fd.append(csrfName, csrfHash);

        fetch('<?= base_url('attendance-requests/submit') ?>', {
            method: 'POST',
            body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(res => {
            if (res.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Submitted', text: res.message, timer: 1800, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Failed to submit request.' });
            }
        })
        .catch(() => {
            Swal.fire({ icon: 'error', title: 'Error', text: 'Network error while submitting request.' });
        });
    }

    const empForm = document.getElementById('employeeArForm');
    if (empForm) {
        empForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitArForm(empForm);
        });
    }

    const modalForm = document.getElementById('modalArForm');
    if (modalForm) {
        modalForm.addEventListener('submit', function (e) {
            e.preventDefault();
            submitArForm(modalForm);
        });
    }

    window.openApproveArModal = function (id, empName, dateLabel, checkIn, checkOut) {
        document.getElementById('approve_ar_id').value = id;
        document.getElementById('approve_ar_emp').textContent = empName;
        document.getElementById('approve_ar_date').textContent = dateLabel;
        document.getElementById('approve_ar_checkin').value = checkIn || '09:00';
        document.getElementById('approve_ar_checkout').value = checkOut || '';
        document.getElementById('approve_ar_remark').value = '';
        bootstrap.Modal.getOrCreateInstance(document.getElementById('approveArModal')).show();
    };

    const confirmBtn = document.getElementById('confirmApproveArBtn');
    if (confirmBtn) {
        confirmBtn.addEventListener('click', function () {
            const id = document.getElementById('approve_ar_id').value;
            const checkIn = document.getElementById('approve_ar_checkin').value;
            const checkOut = document.getElementById('approve_ar_checkout').value;
            const remark = document.getElementById('approve_ar_remark').value;

            const fd = new URLSearchParams({
                [csrfName]: csrfHash,
                id: id,
                action: 'approve',
                check_in_time: checkIn,
                check_out_time: checkOut,
                admin_remark: remark
            });

            fetch('<?= base_url('attendance-requests/action') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Approved', text: res.message, timer: 1800, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Approval failed.' });
                }
            })
            .catch(() => Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to process request.' }));
        });
    }

    window.rejectArRequest = function (id, empName) {
        Swal.fire({
            title: 'Reject Attendance Request?',
            text: 'Reject request from ' + empName + '?',
            input: 'text',
            inputPlaceholder: 'Reason for rejection (optional)',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Reject',
            confirmButtonColor: '#dc2626'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            const fd = new URLSearchParams({
                [csrfName]: csrfHash,
                id: id,
                action: 'reject',
                admin_remark: result.value || ''
            });
            fetch('<?= base_url('attendance-requests/action') ?>', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Rejected', text: res.message, timer: 1600, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Rejection failed.' });
                }
            });
        });
    };

    window.deleteArRequest = function (id) {
        Swal.fire({
            title: 'Cancel Request?',
            text: 'Delete this pending attendance request?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            confirmButtonColor: '#dc2626'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            fetch(`<?= base_url('attendance-requests/delete') ?>/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfHash, 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success') {
                    location.reload();
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: res.message || 'Delete failed.' });
                }
            });
        });
    };
})();
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('select[name="branch_id"], select[name="status"]').each(function () {
            $(this).select2({ width: '100%' }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
