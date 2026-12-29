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
    .ar-card { background:#fff; border-radius:14px; border:1px solid #eef2f6; box-shadow:0 2px 10px rgba(15,23,42,.04); padding:18px 20px; margin-bottom:16px; }
    .ar-btn { background:var(--hr-primary-text,#0b3d2e); color:#fff; border:none; border-radius:8px; padding:7px 14px; font-size:12.5px; font-weight:600; cursor:pointer; }
    .ar-btn:hover { opacity:.92; }
    .ar-table { width:100%; border-collapse:separate; border-spacing:0; }
    .ar-table thead th { background:var(--hr-primary-text,#0b3d2e); color:#fff; font-size:12px; font-weight:600; text-transform:uppercase; padding:11px 14px; white-space:nowrap; }
    .ar-table thead th:first-child { border-top-left-radius:8px; }
    .ar-table thead th:last-child { border-top-right-radius:8px; }
    .ar-table tbody td { padding:11px 14px; font-size:13px; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
    .ar-badge { font-size:11px; font-weight:600; padding:3px 9px; border-radius:6px; display:inline-block; }
    .ar-pending { background:#fef3c7; color:#b45309; }
    .ar-approved { background:#dcfce7; color:#15803d; }
    .ar-rejected { background:#fee2e2; color:#b91c1c; }
    #addAdditionalRequestModal .modal-dialog {
        max-width: 900px;
        width: 90%;
        margin: 1.75rem auto;
    }
    #addAdditionalRequestModal .modal-content {
        max-height: calc(100dvh - 2.5rem);
        display: flex;
        flex-direction: column;
    }
    #addAdditionalRequestModal .modal-body {
        overflow-y: auto;
        overflow-x: hidden;
        padding: 16px 20px !important;
    }
    #addAdditionalRequestModal .row {
        --bs-gutter-y: 0.6rem;
        --bs-gutter-x: 0.75rem;
    }
    #addAdditionalRequestModal .form-label {
        margin-bottom: 4px !important;
        font-size: 12.5px !important;
    }
    #addAdditionalRequestModal .form-control,
    #addAdditionalRequestModal .form-select {
        height: 36px !important;
        min-height: 36px !important;
        padding: 5px 10px !important;
        font-size: 13px !important;
    }
    #addAdditionalRequestModal input[type="file"].form-control {
        padding: 4px 10px !important;
        line-height: 24px !important;
    }
    #addAdditionalRequestModal textarea.form-control {
        height: 68px !important;
        min-height: 68px !important;
        padding: 7px 10px !important;
    }
    #addAdditionalRequestModal .select2-container--default .select2-selection--single {
        height: 36px !important;
    }
    #addAdditionalRequestModal .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important;
        font-size: 13px !important;
    }
    @media (max-width: 991.98px) {
        #addAdditionalRequestModal .modal-dialog {
            max-width: 90%;
            width: 90%;
            margin: 1.25rem auto;
        }
    }
    @media (max-width: 575.98px) {
        #addAdditionalRequestModal .modal-dialog {
            max-width: 95%;
            width: 95%;
            margin: 0.75rem auto;
        }
    }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <?php if ($isAdminView) : ?>
        <div class="ar-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h4 class="fw-bold mb-0">Additional Attendance Requests</h4>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="ar-btn d-inline-flex align-items-center gap-1" style="height: 38px;" data-bs-toggle="modal" data-bs-target="#addAdditionalRequestModal">
                        <i class="mdi mdi-plus"></i> Add Additional Request
                    </button>
                    <?php if (in_array($role, ['admin', 'hr'])) : ?>
                        <form method="get" action="<?= base_url('additional-requests') ?>" class="d-flex align-items-center gap-2">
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
                <table class="ar-table">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Emp ID</th>
                            <th>Branch</th>
                            <th>Department</th>
                            <th>Date</th>
                            <th>Request Type</th>
                            <th>Punch In</th>
                            <th>Punch Out</th>
                            <th>Reason</th>
                            <th>Attachment</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($requests)) : ?>
                            <?php foreach ($requests as $r) : ?>
                                <?php
                                    $eName = trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''));
                                    if ($eName === '') $eName = $r['username'] ?? ('Employee #' . $r['user_id']);
                                    $st = strtolower($r['status'] ?? 'pending');
                                    $bCls = $st === 'approved' ? 'ar-approved' : ($st === 'rejected' ? 'ar-rejected' : 'ar-pending');
                                ?>
                                <tr>
                                    <td class="fw-semibold text-dark"><?= esc($eName) ?></td>
                                    <td><?= esc($r['emp_code'] ?: '-') ?></td>
                                    <td><?= esc($r['branch_name'] ?: '-') ?></td>
                                    <td><?= esc($r['department_name'] ?: '-') ?></td>
                                    <td><?= date('d M Y', strtotime($r['request_date'])) ?></td>
                                    <td><?= esc($r['request_type']) ?></td>
                                    <td><?= !empty($r['requested_check_in_time']) ? date('h:i A', strtotime($r['requested_check_in_time'])) : '-' ?></td>
                                    <td><?= !empty($r['requested_check_out_time']) ? date('h:i A', strtotime($r['requested_check_out_time'])) : '-' ?></td>
                                    <td style="max-width:200px;white-space:normal;"><?= esc($r['reason']) ?></td>
                                    <td>
                                        <?php if (!empty($r['attachment'])) : ?>
                                            <a href="<?= base_url($r['attachment']) ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View</a>
                                        <?php else : ?>
                                            -
                                        <?php endif; ?>
                                    </td>
                                    <td><span class="ar-badge <?= $bCls ?>"><?= esc($r['status']) ?></span></td>
                                    <td>
                                        <?php if ($st === 'pending') : ?>
                                            <div class="d-flex gap-2 align-items-center flex-nowrap">
                                                <button type="button" class="ar-btn" style="padding:5px 9px;font-size:14px;" title="Approve" onclick="handleArAction(<?= (int)$r['id'] ?>, 'approve')"><i class="mdi mdi-check"></i></button>
                                                <button type="button" class="btn btn-sm btn-outline-danger" style="padding:4px 9px;font-size:14px;" title="Reject" onclick="openRejectAr(<?= (int)$r['id'] ?>)"><i class="mdi mdi-close"></i></button>
                                            </div>
                                        <?php else : ?>
                                            <span class="text-muted small">Processed</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="12" class="text-center text-muted py-4">No additional attendance requests found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else : ?>
        <div class="ar-card">
            <h4 class="fw-bold mb-3">Submit Additional Attendance Request</h4>
            <form id="arSubmitForm" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold small">Employee Name</label>
                        <input type="text" class="form-control" value="<?= esc($empName) ?>" readonly>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold small">Employee ID</label>
                        <input type="text" class="form-control" value="<?= esc($empCode) ?>" readonly>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold small">Branch</label>
                        <input type="text" class="form-control" value="<?= esc($empBranch ?? '-') ?>" readonly>
                    </div>
                    <div class="col-12 col-md-3">
                        <label class="form-label fw-semibold small">Department</label>
                        <input type="text" class="form-control" value="<?= esc($empDept ?? '-') ?>" readonly>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="arDate" class="form-label fw-semibold small">Request Date <span class="text-danger">*</span></label>
                        <input type="date" id="arDate" name="request_date" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12 col-md-4">
                        <label for="arType" class="form-label fw-semibold small">Request Type <span class="text-danger">*</span></label>
                        <select id="arType" name="request_type" class="form-select" required>
                            <option value="Missing Punch In">Missing Punch In</option>
                            <option value="Missing Punch Out">Missing Punch Out</option>
                            <option value="Both Punch In and Punch Out">Both Punch In and Punch Out</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-4" id="arInWrap">
                        <label for="arInTime" class="form-label fw-semibold small">Requested Punch In <span class="text-danger">*</span></label>
                        <input type="time" id="arInTime" name="requested_check_in_time" class="form-control" value="09:30">
                    </div>
                    <div class="col-12 col-md-4" id="arOutWrap" style="display:none;">
                        <label for="arOutTime" class="form-label fw-semibold small">Requested Punch Out <span class="text-danger">*</span></label>
                        <input type="time" id="arOutTime" name="requested_check_out_time" class="form-control" value="18:30">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="arLocation" class="form-label fw-semibold small">Work Location</label>
                        <input type="text" id="arLocation" name="work_location" class="form-control" placeholder="e.g., Client Office / Site Visit">
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="arAttachment" class="form-label fw-semibold small">Supporting Attachment</label>
                        <input type="file" id="arAttachment" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                    </div>
                    <div class="col-12">
                        <label for="arReason" class="form-label fw-semibold small">Reason / Description <span class="text-danger">*</span></label>
                        <textarea id="arReason" name="reason" class="form-control" rows="2" placeholder="Describe the official work..." required></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="ar-btn" id="arSubmitBtn">Submit Request</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="ar-card">
            <h5 class="fw-bold mb-3">My Additional Requests</h5>
            <div class="table-responsive">
                <table class="ar-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Request Type</th>
                            <th>Requested Punch In</th>
                            <th>Requested Punch Out</th>
                            <th>Reason</th>
                            <th>Submitted Date</th>
                            <th>Status</th>
                            <th>Admin Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($requests)) : ?>
                            <?php foreach ($requests as $r) : ?>
                                <?php
                                    $st = strtolower($r['status'] ?? 'pending');
                                    $bCls = $st === 'approved' ? 'ar-approved' : ($st === 'rejected' ? 'ar-rejected' : 'ar-pending');
                                ?>
                                <tr>
                                    <td><?= date('d M Y', strtotime($r['request_date'])) ?></td>
                                    <td><?= esc($r['request_type']) ?></td>
                                    <td><?= !empty($r['requested_check_in_time']) ? date('h:i A', strtotime($r['requested_check_in_time'])) : '-' ?></td>
                                    <td><?= !empty($r['requested_check_out_time']) ? date('h:i A', strtotime($r['requested_check_out_time'])) : '-' ?></td>
                                    <td><?= esc($r['reason']) ?></td>
                                    <td><?= !empty($r['created_at']) ? date('d M Y', strtotime($r['created_at'])) : '-' ?></td>
                                    <td><span class="ar-badge <?= $bCls ?>"><?= esc($r['status']) ?></span></td>
                                    <td><?= esc($r['admin_remarks'] ?: '-') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">No additional requests submitted yet.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php if ($isAdminView) : ?>
<div class="modal fade" id="addAdditionalRequestModal" tabindex="-1" aria-labelledby="addAdditionalRequestModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:14px;overflow:hidden;">
            <div class="modal-header" style="background:var(--hr-primary-text,#0b3d2e);color:#fff;">
                <h5 class="modal-title fw-bold mb-0" id="addAdditionalRequestModalLabel" style="color:#fff;">Add Additional Request</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="adminArSubmitForm" enctype="multipart/form-data">
                <div class="modal-body p-3">
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <label for="adminArEmp" class="form-label fw-semibold small">Employee <span class="text-danger">*</span></label>
                            <select id="adminArEmp" name="employee_id" class="form-select" required>
                                <option value="">Select Employee</option>
                                <?php foreach (($employees ?? []) as $emp) : ?>
                                    <?php
                                        $optName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
                                        if ($optName === '') $optName = $emp['username'] ?? ('Employee #' . $emp['id']);
                                        $optCode = $emp['emp_code'] ?: ('EMP-' . $emp['id']);
                                    ?>
                                    <option value="<?= (int)$emp['id'] ?>"
                                            data-code="<?= esc($optCode) ?>"
                                            data-branch="<?= esc($emp['branch_name'] ?: '-') ?>"
                                            data-dept="<?= esc($emp['department_name'] ?: '-') ?>">
                                        <?= esc($optName . ' (' . $optCode . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small">Employee ID</label>
                            <input type="text" id="adminArEmpCode" class="form-control" readonly placeholder="-">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small">Branch</label>
                            <input type="text" id="adminArBranch" class="form-control" readonly placeholder="-">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-semibold small">Department</label>
                            <input type="text" id="adminArDept" class="form-control" readonly placeholder="-">
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="adminArDate" class="form-label fw-semibold small">Request Date <span class="text-danger">*</span></label>
                            <input type="date" id="adminArDate" name="request_date" class="form-control" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="adminArType" class="form-label fw-semibold small">Request Type <span class="text-danger">*</span></label>
                            <select id="adminArType" name="request_type" class="form-select" required>
                                <option value="Missing Punch In">Missing Punch In</option>
                                <option value="Missing Punch Out">Missing Punch Out</option>
                                <option value="Both Punch In and Punch Out">Both Punch In and Punch Out</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4" id="adminArInWrap">
                            <label for="adminArInTime" class="form-label fw-semibold small">Requested Punch In <span class="text-danger">*</span></label>
                            <input type="time" id="adminArInTime" name="requested_check_in_time" class="form-control" value="09:30">
                        </div>
                        <div class="col-12 col-md-4" id="adminArOutWrap" style="display:none;">
                            <label for="adminArOutTime" class="form-label fw-semibold small">Requested Punch Out <span class="text-danger">*</span></label>
                            <input type="time" id="adminArOutTime" name="requested_check_out_time" class="form-control" value="18:30">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="adminArLocation" class="form-label fw-semibold small">Work Location</label>
                            <input type="text" id="adminArLocation" name="work_location" class="form-control" placeholder="e.g., Client Office / Site Visit">
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="adminArAttachment" class="form-label fw-semibold small">Supporting Attachment</label>
                            <input type="file" id="adminArAttachment" name="attachment" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        </div>
                        <div class="col-12">
                            <label for="adminArReason" class="form-label fw-semibold small">Reason / Description <span class="text-danger">*</span></label>
                            <textarea id="adminArReason" name="reason" class="form-control" rows="2" placeholder="Describe the official work..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ar-btn" id="adminArSubmitBtn">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
let arCsrf = '<?= csrf_hash() ?>';

function toggleArTimeFields() {
    var typeEl = document.getElementById('arType');
    if (!typeEl) return;
    var val = typeEl.value;
    var inWrap = document.getElementById('arInWrap');
    var outWrap = document.getElementById('arOutWrap');
    if (inWrap) inWrap.style.display = (val === 'Missing Punch In' || val === 'Both Punch In and Punch Out') ? '' : 'none';
    if (outWrap) outWrap.style.display = (val === 'Missing Punch Out' || val === 'Both Punch In and Punch Out') ? '' : 'none';
}

function handleArAction(reqId, action, remarks) {
    var fd = new FormData();
    fd.append('<?= csrf_token() ?>', arCsrf);
    fd.append('request_id', reqId);
    fd.append('action', action);
    if (remarks) fd.append('admin_remarks', remarks);

    fetch('<?= base_url('additional-requests/action') ?>', {
        method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd
    }).then(r => r.json()).then(data => {
        if (data && data.csrf_hash) arCsrf = data.csrf_hash;
        if (data && data.status === 'success') {
            Swal.fire({ icon: 'success', title: 'Done', text: data.message, timer: 1200, showConfirmButton: false }).then(() => location.reload());
        } else {
            Swal.fire({ icon: 'error', title: 'Error', text: (data && data.message) || 'Failed.', customClass: { confirmButton: 'hr-btnbg' } });
        }
    });
}

function openRejectAr(reqId) {
    Swal.fire({
        title: 'Reject Request',
        input: 'textarea',
        inputLabel: 'Rejection Remarks (Optional)',
        inputPlaceholder: 'Enter reason for rejection...',
        showCancelButton: true,
        confirmButtonText: 'Reject',
        confirmButtonColor: '#dc2626',
        cancelButtonText: 'Cancel'
    }).then(res => {
        if (res.isConfirmed) {
            handleArAction(reqId, 'reject', res.value || '');
        }
    });
}

document.addEventListener('DOMContentLoaded', function () {
    var addModalEl = document.getElementById('addAdditionalRequestModal');
    if (addModalEl && addModalEl.parentElement !== document.body) {
        document.body.appendChild(addModalEl);
    }

    function toggleAdminArTimeFields() {
        var el = document.getElementById('adminArType');
        if (!el) return;
        var v = el.value;
        var inW = document.getElementById('adminArInWrap');
        var outW = document.getElementById('adminArOutWrap');
        if (inW) inW.style.display = (v === 'Missing Punch In' || v === 'Both Punch In and Punch Out') ? '' : 'none';
        if (outW) outW.style.display = (v === 'Missing Punch Out' || v === 'Both Punch In and Punch Out') ? '' : 'none';
    }

    if (window.jQuery && $.fn.select2) {
        $('select[name="branch_id"]').select2({ width: '100%' }).on('select2:select select2:clear', function () {
            this.dispatchEvent(new Event('change'));
        });
        $('#arType').select2({ width: '100%', minimumResultsForSearch: Infinity }).on('change', toggleArTimeFields);
        if (addModalEl) {
            $('#adminArEmp').select2({
                width: '100%',
                dropdownParent: $('#addAdditionalRequestModal')
            }).on('change', function () {
                var opt = this.options[this.selectedIndex];
                document.getElementById('adminArEmpCode').value = opt ? (opt.getAttribute('data-code') || '-') : '-';
                document.getElementById('adminArBranch').value = opt ? (opt.getAttribute('data-branch') || '-') : '-';
                document.getElementById('adminArDept').value = opt ? (opt.getAttribute('data-dept') || '-') : '-';
            });
            $('#adminArType').select2({
                width: '100%',
                minimumResultsForSearch: Infinity,
                dropdownParent: $('#addAdditionalRequestModal')
            }).on('change', toggleAdminArTimeFields);
        }
    }
    var adminForm = document.getElementById('adminArSubmitForm');
    if (adminForm) {
        toggleAdminArTimeFields();
        adminForm.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = document.getElementById('adminArSubmitBtn');
            btn.disabled = true;
            var fd = new FormData(adminForm);
            fd.append('<?= csrf_token() ?>', arCsrf);
            fetch('<?= base_url('additional-requests/submit') ?>', {
                method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd
            }).then(r => r.json()).then(data => {
                btn.disabled = false;
                if (data && data.csrf_hash) arCsrf = data.csrf_hash;
                if (data && data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Submitted', text: data.message, timer: 1200, showConfirmButton: false }).then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: (data && data.message) || 'Failed.', customClass: { confirmButton: 'hr-btnbg' } });
                }
            }).catch(() => {
                btn.disabled = false;
                Swal.fire({ icon: 'error', title: 'Error', text: 'Request failed.', customClass: { confirmButton: 'hr-btnbg' } });
            });
        });
    }
    var typeEl = document.getElementById('arType');
    if (typeEl) {
        typeEl.addEventListener('change', toggleArTimeFields);
        toggleArTimeFields();
    }

    var form = document.getElementById('arSubmitForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var btn = document.getElementById('arSubmitBtn');
            btn.disabled = true;
            var fd = new FormData(form);
            fd.append('<?= csrf_token() ?>', arCsrf);
            fetch('<?= base_url('additional-requests/submit') ?>', {
                method: 'POST', headers: { 'X-Requested-With': 'XMLHttpRequest' }, body: fd
            }).then(r => r.json()).then(data => {
                btn.disabled = false;
                if (data && data.csrf_hash) arCsrf = data.csrf_hash;
                if (data && data.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Submitted', text: data.message, timer: 1200, showConfirmButton: false }).then(() => location.reload());
                } else {
                    Swal.fire({ icon: 'error', title: 'Error', text: (data && data.message) || 'Failed.', customClass: { confirmButton: 'hr-btnbg' } });
                }
            }).catch(() => {
                btn.disabled = false;
                Swal.fire({ icon: 'error', title: 'Error', text: 'Request failed.', customClass: { confirmButton: 'hr-btnbg' } });
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
