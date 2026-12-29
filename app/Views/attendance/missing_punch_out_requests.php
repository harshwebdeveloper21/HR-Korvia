<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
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
    .mpr-card { background:#fff; border-radius:14px; border:1px solid #eef2f6; box-shadow:0 2px 10px rgba(15,23,42,.04); padding:18px 20px; margin-bottom:16px; }
    .mpr-btn { background:var(--hr-primary-text,#0b3d2e); color:#fff; border:none; border-radius:8px; padding:7px 14px; font-size:12.5px; font-weight:600; cursor:pointer; }
    .mpr-btn:hover { opacity:.92; }
    .mpr-table { width:100%; border-collapse:separate; border-spacing:0; }
    .mpr-table thead th { background:var(--hr-primary-text,#0b3d2e); color:#fff; font-size:12px; font-weight:600; text-transform:uppercase; padding:11px 14px; }
    .mpr-table thead th:first-child { border-top-left-radius:8px; }
    .mpr-table thead th:last-child { border-top-right-radius:8px; }
    .mpr-table tbody td { padding:11px 14px; font-size:13px; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
    .mpr-badge { font-size:11px; font-weight:600; padding:3px 9px; border-radius:6px; display:inline-block; }
    .mpr-pending { background:#fef3c7; color:#b45309; }
    .mpr-approved { background:#dcfce7; color:#15803d; }
    .mpr-rejected { background:#fee2e2; color:#b91c1c; }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <?php if ($isAdminView) : ?>
        <div class="mpr-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h4 class="fw-bold mb-0">Missing Punch Out Requests</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="mpr-btn d-inline-flex align-items-center gap-1" style="height: 38px;" data-bs-toggle="modal" data-bs-target="#addPunchOutModal">
                        <i class="mdi mdi-plus"></i> Add Punch Out
                    </button>
                    <?php if (in_array($role, ['admin', 'hr'])) : ?>
                        <form method="get" action="<?= base_url('missing-punch-out-requests') ?>" class="d-flex align-items-center gap-2">
                            <select name="branch_id" class="form-select form-select-sm" style="min-width:180px;" onchange="this.form.submit()">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $b) : ?>
                                    <option value="<?= (int)$b['id'] ?>" <?= ((string)$filterBranchId === (string)$b['id']) ? 'selected' : '' ?>>
                                        <?= esc($b['branch_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </form>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table class="mpr-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Branch</th>
                            <th>Date</th>
                            <th>Check-In</th>
                            <th>Requested Check-Out</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($requests)) : ?>
                            <?php foreach ($requests as $r) : ?>
                                <?php
                                    $empName = trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''));
                                    if ($empName === '') $empName = $r['username'] ?? ('Employee #' . $r['user_id']);
                                    $st = strtolower($r['status'] ?? 'pending');
                                    $bCls = $st === 'approved' ? 'mpr-approved' : ($st === 'rejected' ? 'mpr-rejected' : 'mpr-pending');
                                ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= esc($empName) ?></td>
                                    <td><?= esc($r['branch_name'] ?? '-') ?></td>
                                    <td><?= date('d M Y', strtotime($r['date'])) ?></td>
                                    <td><?= !empty($r['check_in_time']) ? date('h:i A', strtotime($r['check_in_time'])) : '-' ?></td>
                                    <td class="fw-semibold"><?= date('h:i A', strtotime($r['requested_check_out_time'])) ?></td>
                                    <td><?= esc($r['reason'] ?: '-') ?></td>
                                    <td><span class="mpr-badge <?= $bCls ?>"><?= esc($r['status']) ?></span></td>
                                    <td>
                                        <?php if ($st === 'pending') : ?>
                                            <div class="d-flex gap-2 align-items-center flex-nowrap">
                                                <button type="button" class="mpr-btn" style="padding:5px 9px;font-size:14px;" title="Approve &amp; Punch Out" onclick="openApproveMpr(<?= (int)$r['id'] ?>, '<?= esc(substr($r['requested_check_out_time'], 0, 5)) ?>')"><i class="mdi mdi-check"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" style="padding:4px 9px;font-size:14px;" title="Reject" onclick="handleMprAction(<?= (int)$r['id'] ?>, 'reject')"><i class="mdi mdi-close"></i></button>
                                            </div>
                                        <?php else : ?>
                                            <span class="text-muted small">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">No missing punch out requests found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else : ?>
        <div class="mpr-card">
            <h4 class="fw-bold mb-3">My Missing Punch Out Records</h4>
            <div class="table-responsive">
                <table class="mpr-table">
                    <thead>
                        <tr><th>Date</th><th>Check-In Time</th><th>Requested Check-Out</th><th>Reason</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($missingRecords)) : ?>
                            <?php foreach ($missingRecords as $m) : ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($m['date'])) ?></td>
                                    <td><?= date('h:i A', strtotime($m['check_in_time'])) ?></td>
                                    <td><input type="time" class="form-control form-control-sm" id="mpr-time-<?= (int)$m['id'] ?>" value="18:30"></td>
                                    <td><input type="text" class="form-control form-control-sm" id="mpr-reason-<?= (int)$m['id'] ?>" placeholder="Reason (optional)"></td>
                                    <td><button type="button" class="mpr-btn" onclick="submitMpr(<?= (int)$m['id'] ?>)">Request Punch Out</button></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No missing punch out records found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mpr-card">
            <h5 class="fw-bold mb-3">My Submitted Requests</h5>
            <div class="table-responsive">
                <table class="mpr-table">
                    <thead><tr><th>Date</th><th>Requested Check-Out</th><th>Reason</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php if (!empty($requests)) : ?>
                            <?php foreach ($requests as $r) : ?>
                                <?php
                                    $st = strtolower($r['status'] ?? 'pending');
                                    $bCls = $st === 'approved' ? 'mpr-approved' : ($st === 'rejected' ? 'mpr-rejected' : 'mpr-pending');
                                ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($r['date'])) ?></td>
                                    <td><?= date('h:i A', strtotime($r['requested_check_out_time'])) ?></td>
                                    <td><?= esc($r['reason'] ?: '-') ?></td>
                                    <td><span class="mpr-badge <?= $bCls ?>"><?= esc($r['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No requests submitted yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($isAdminView) : ?>
<div class="modal fade" id="addPunchOutModal" tabindex="-1" aria-labelledby="addPunchOutModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;overflow:hidden;">
            <div class="modal-header" style="background:var(--hr-primary-text,#0b3d2e);color:#fff;">
                <h5 class="modal-title fw-bold mb-0" id="addPunchOutModalLabel" style="color:#fff;">Add Missing Punch Out</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addPunchOutForm">
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label for="mprAddEmployee" class="form-label fw-semibold small">Employee <span class="text-danger">*</span></label>
                        <select id="mprAddEmployee" class="form-select" required>
                            <option value="">Select Employee</option>
                            <?php foreach (($employees ?? []) as $emp) : ?>
                                <?php
                                    $eName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
                                    if ($eName === '') $eName = $emp['username'] ?? ('Employee #' . $emp['id']);
                                    $eCode = !empty($emp['emp_code']) ? ' (' . $emp['emp_code'] . ')' : '';
                                ?>
                                <option value="<?= (int)$emp['id'] ?>"><?= esc($eName . $eCode) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label for="mprAddDate" class="form-label fw-semibold small">Date <span class="text-danger">*</span></label>
                            <input type="date" id="mprAddDate" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d', strtotime('-1 day')) ?>" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="mprAddStatus" class="form-label fw-semibold small">Status</label>
                            <select id="mprAddStatus" class="form-select">
                                <option value="Pending" selected>Pending</option>
                                <option value="Approved">Approved</option>
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-12 col-sm-6">
                            <label for="mprAddCheckInTime" class="form-label fw-semibold small">Punch-In Time</label>
                            <input type="time" id="mprAddCheckInTime" class="form-control" value="09:30">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="mprAddTime" class="form-label fw-semibold small">Punch-Out Time <span class="text-danger">*</span></label>
                            <input type="time" id="mprAddTime" class="form-control" value="18:30" required>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label for="mprAddReason" class="form-label fw-semibold small">Reason</label>
                        <textarea id="mprAddReason" class="form-control" rows="2" placeholder="Optional reason..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="mpr-btn" id="mprAddSubmitBtn">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
let mprCsrf = '<?= csrf_hash() ?>';

document.addEventListener('DOMContentLoaded', function () {
    var addModalEl = document.getElementById('addPunchOutModal');
    if (addModalEl && addModalEl.parentElement !== document.body) {
        document.body.appendChild(addModalEl);
    }
    if (addModalEl && window.jQuery && $.fn.select2) {
        $('#mprAddEmployee').select2({
            width: '100%',
            dropdownParent: $('#addPunchOutModal')
        });
        $('#mprAddStatus').select2({
            width: '100%',
            minimumResultsForSearch: Infinity,
            dropdownParent: $('#addPunchOutModal')
        });
    }
    var addForm = document.getElementById('addPunchOutForm');
    if (addForm) {
        addForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var empId = document.getElementById('mprAddEmployee').value;
            var dt = document.getElementById('mprAddDate').value;
            var st = document.getElementById('mprAddStatus').value;
            var cin = document.getElementById('mprAddCheckInTime').value;
            var tm = document.getElementById('mprAddTime').value;
            var rsn = document.getElementById('mprAddReason').value;
            if (!empId || !dt || !tm) {
                Swal.fire({ icon:'warning', title:'Required', text:'Please select employee, date, and punch-out time.', customClass:{confirmButton:'hr-btnbg'} });
                return;
            }
            var btn = document.getElementById('mprAddSubmitBtn');
            btn.disabled = true;
            var fd = new FormData();
            fd.append('<?= csrf_token() ?>', mprCsrf);
            fd.append('employee_id', empId);
            fd.append('date', dt);
            fd.append('status', st);
            if (cin) fd.append('check_in_time', cin);
            fd.append('requested_check_out_time', tm);
            fd.append('reason', rsn);
            fetch('<?= base_url('missing-punch-out-requests/submit') ?>', {
                method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:fd
            }).then(res => res.json()).then(data => {
                btn.disabled = false;
                if (data && data.csrf_hash) mprCsrf = data.csrf_hash;
                if (data && data.status === 'success') {
                    Swal.fire({ icon:'success', title:'Submitted', text:data.message, timer:1200, showConfirmButton:false }).then(() => location.reload());
                } else {
                    Swal.fire({ icon:'error', title:'Error', text:(data && data.message) || 'Failed.', customClass:{confirmButton:'hr-btnbg'} });
                }
            }).catch(() => {
                btn.disabled = false;
                Swal.fire({ icon:'error', title:'Error', text:'Request failed.', customClass:{confirmButton:'hr-btnbg'} });
            });
        });
    }
});

function submitMpr(attendanceId) {
    const t = document.getElementById('mpr-time-' + attendanceId).value;
    const r = document.getElementById('mpr-reason-' + attendanceId).value;
    if (!t) {
        Swal.fire({ icon:'warning', title:'Time Required', text:'Please select punch-out time.', customClass:{confirmButton:'hr-btnbg'} });
        return;
    }
    const fd = new FormData();
    fd.append('<?= csrf_token() ?>', mprCsrf);
    fd.append('attendance_id', attendanceId);
    fd.append('requested_check_out_time', t);
    fd.append('reason', r);

    fetch('<?= base_url('missing-punch-out-requests/submit') ?>', {
        method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:fd
    }).then(res => res.json()).then(data => {
        if (data && data.csrf_hash) mprCsrf = data.csrf_hash;
        if (data && data.status === 'success') {
            Swal.fire({ icon:'success', title:'Submitted', text:data.message, timer:1200, showConfirmButton:false }).then(() => location.reload());
        } else {
            Swal.fire({ icon:'error', title:'Error', text:(data && data.message) || 'Failed.', customClass:{confirmButton:'hr-btnbg'} });
        }
    });
}

function openApproveMpr(reqId, defaultTime) {
    Swal.fire({
        title: 'Approve & Punch Out',
        html: '<label class="form-label small text-muted d-block mb-2">Select Punch-Out Time</label>' +
              '<input type="time" id="swal-mpr-time" class="form-control" value="' + (defaultTime || '18:30') + '">',
        showCancelButton: true,
        confirmButtonText: 'Approve',
        customClass: { confirmButton: 'hr-btnbg', cancelButton: 'btn btn-light' },
        preConfirm: () => {
            const val = document.getElementById('swal-mpr-time').value;
            if (!val) {
                Swal.showValidationMessage('Please select a punch-out time.');
                return false;
            }
            return val;
        }
    }).then(res => {
        if (res.isConfirmed && res.value) {
            handleMprAction(reqId, 'approve', res.value);
        }
    });
}

function handleMprAction(reqId, action, checkOutTime) {
    const fd = new FormData();
    fd.append('<?= csrf_token() ?>', mprCsrf);
    fd.append('request_id', reqId);
    fd.append('action', action);
    if (checkOutTime) fd.append('check_out_time', checkOutTime);

    fetch('<?= base_url('missing-punch-out-requests/action') ?>', {
        method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:fd
    }).then(res => res.json()).then(data => {
        if (data && data.csrf_hash) mprCsrf = data.csrf_hash;
        if (data && data.status === 'success') {
            Swal.fire({ icon:'success', title:'Done', text:data.message, timer:1200, showConfirmButton:false }).then(() => location.reload());
        } else {
            Swal.fire({ icon:'error', title:'Error', text:(data && data.message) || 'Failed.', customClass:{confirmButton:'hr-btnbg'} });
        }
    });
}
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('select[name="branch_id"]').select2({ width: '100%' }).on('select2:select select2:clear', function () {
            this.dispatchEvent(new Event('change'));
        });
    }
});
</script>
<?= $this->endSection(); ?>
