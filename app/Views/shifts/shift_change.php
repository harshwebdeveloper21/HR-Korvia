<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<?php
helper('company');
$role            = $ctx['role'] ?? 'employee';
$userId          = (int) ($ctx['user_id'] ?? 0);
$isApprover      = !empty($ctx['is_approver']);
$canDirectChange = !empty($ctx['can_direct_change']);
$canRequestSelf  = ($role !== 'admin');
$hasCurrentShift = !empty($myCurrentShift);
$currentShiftId  = (int) ($myCurrentShift['shift_id'] ?? 0);
?>
<style>
    .sc-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        padding: 18px;
        margin-bottom: 14px;
    }
    .sc-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }
    .sc-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .sc-title-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12);
        color: var(--hr-primary-text, #0b3d2e);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }
    .sc-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.25;
    }
    .sc-sub {
        font-size: 12.5px;
        color: #64748b;
        margin: 2px 0 0;
    }
    .sc-btn-primary {
        background: var(--hr-primary-text, #0b3d2e);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 15px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .sc-btn-primary:hover {
        opacity: 0.92;
        color: #fff;
    }
    .sc-btn-primary:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .sc-btn-outline {
        background: #fff;
        color: var(--hr-primary-text, #0b3d2e);
        border: 1px solid var(--hr-primary-text, #0b3d2e);
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        text-decoration: none;
    }
    .sc-btn-outline:hover {
        background: #f0fdf4;
        color: var(--hr-primary-text, #0b3d2e);
    }
    .sc-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 14px;
    }
    .sc-kpi-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .sc-kpi-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        display: block;
    }
    .sc-kpi-value {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .sc-kpi-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }
    .sc-current-banner {
        background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 100%);
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 14px;
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }
    .sc-filter-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        margin-bottom: 14px;
    }
    .sc-input,
    .sc-select {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 7px 11px;
        font-size: 13px;
        color: #1e293b;
        background: #fff;
        min-height: 36px;
    }
    .sc-select {
        min-width: 150px;
    }
    .sc-search-wrap {
        position: relative;
        flex: 1 1 220px;
        min-width: 190px;
    }
    .sc-search-wrap i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 15px;
        pointer-events: none;
    }
    .sc-search-wrap input {
        width: 100%;
        padding-left: 33px;
    }
    .sc-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }
    .sc-table {
        width: 100%;
        min-width: 880px;
        border-collapse: collapse;
        margin: 0;
    }
    .sc-table thead th {
        background: var(--hr-primary-text, #0b3d2e);
        color: #fff;
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.35px;
        padding: 11px 12px;
        white-space: nowrap;
        border: none;
    }
    .sc-table tbody td {
        padding: 11px 12px;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .sc-table tbody tr:hover {
        background: #f8fafc;
    }
    .sc-emp-cell {
        display: flex;
        align-items: center;
        gap: 9px;
    }
    .sc-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
    }
    .sc-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }
    .sc-pending   { background: #fef3c7; color: #b45309; }
    .sc-approved  { background: #dcfce7; color: #15803d; }
    .sc-rejected  { background: #fee2e2; color: #b91c1c; }
    .sc-cancelled { background: #e2e8f0; color: #475569; }
    .sc-type-perm { background: #eef2ff; color: #3730a3; }
    .sc-type-temp { background: #ffedd5; color: #c2410c; }
    .sc-shift-arrow {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        font-size: 12.5px;
    }
    .sc-shift-pill {
        padding: 3px 8px;
        border-radius: 6px;
        font-weight: 600;
        font-size: 11.5px;
        background: #f1f5f9;
        color: #334155;
    }
    .sc-shift-pill.target {
        background: #dcfce7;
        color: #166534;
    }
    .sc-act-btn {
        width: 30px;
        height: 30px;
        border-radius: 7px;
        border: none;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 15px;
        transition: opacity 0.15s ease;
    }
    .sc-act-btn:hover { opacity: 0.86; }
    .sc-act-approve { background: #16a34a; color: #fff; }
    .sc-act-reject  { background: #fee2e2; color: #dc2626; }
    .sc-act-cancel  { background: #f1f5f9; color: #475569; }
    .sc-act-edit    { background: #eff6ff; color: #2563eb; }
    .sc-act-delete  { background: #fee2e2; color: #dc2626; }
    .sc-empty {
        text-align: center;
        padding: 36px 16px;
        color: #64748b;
    }
    @media (max-width: 991.98px) {
        .sc-kpi-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
        .sc-card {
            padding: 12px;
            border-radius: 12px;
        }
        .sc-title { font-size: 16px; }
        .sc-select { flex: 1 1 calc(50% - 6px); min-width: 0; }
        .sc-search-wrap { flex: 1 1 100%; }
    }
    .sc-modal .modal-dialog {
        max-height: calc(100vh - 1.5rem);
    }
    .sc-modal .modal-content {
        border: none;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        max-height: calc(100vh - 1.5rem);
        box-shadow: 0 18px 40px rgba(15, 23, 42, 0.22);
    }
    .sc-modal .modal-content > form {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }
    .sc-modal .modal-header {
        background: var(--hr-primary-text, #0b3d2e);
        color: #fff;
        padding: 12px 18px;
        border-bottom: none;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .sc-modal-x {
        background: transparent !important;
        border: none !important;
        box-shadow: none !important;
        color: rgba(255, 255, 255, 0.85);
        font-size: 20px;
        line-height: 1;
        padding: 2px 6px;
        cursor: pointer;
        border-radius: 6px;
    }
    .sc-modal-x:hover {
        color: #fff;
        background: rgba(255, 255, 255, 0.12) !important;
    }
    .sc-modal .modal-body {
        padding: 14px 18px;
        overflow-y: auto;
        flex: 1 1 auto;
        min-height: 0;
    }
    .sc-modal .form-select,
    .sc-modal .form-control {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        font-size: 13px;
        color: #1e293b;
        min-height: 38px;
    }
    .sc-modal textarea.form-control {
        min-height: 58px;
    }
    .sc-modal .form-select:focus,
    .sc-modal .form-control:focus {
        border-color: var(--hr-primary-text, #0b3d2e);
        box-shadow: 0 0 0 2px rgba(11, 61, 46, 0.12);
    }
    .sc-radio-group {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .sc-radio-card {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0 !important;
        padding: 10px 12px !important;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background: #fff;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
    }
    .sc-radio-card:hover {
        border-color: #94a3b8;
        background: #f8fafc;
    }
    .sc-radio-card.is-selected,
    .sc-radio-card:has(input[type="radio"]:checked) {
        border-color: var(--hr-primary-text, #0b3d2e);
        background: #f0fdf4;
        box-shadow: 0 0 0 2px rgba(11, 61, 46, 0.08);
    }
    .sc-radio-card input[type="radio"] {
        position: static !important;
        margin: 0 !important;
        width: 16px;
        height: 16px;
        flex-shrink: 0;
        cursor: pointer;
        accent-color: var(--hr-primary-text, #0b3d2e);
    }
    .sc-radio-title {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.2;
    }
    .sc-radio-hint {
        display: block;
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
        line-height: 1.2;
    }
    .sc-modal .modal-footer {
        padding: 10px 18px;
        border-top: 1px solid #eef2f6;
        background: #fafbfc;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        flex-shrink: 0;
    }
    .sc-modal .modal-footer .sc-modal-close,
    .sc-modal .modal-footer .sc-btn-primary {
        height: 38px;
        min-height: 38px;
        padding: 0 18px;
        margin: 0 !important;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        line-height: 1;
    }
    .sc-modal .modal-footer .sc-modal-close {
        background: #fff;
        color: #475569;
        border: 1px solid #cbd5e1;
        cursor: pointer;
    }
    .sc-modal .modal-footer .sc-modal-close:hover {
        background: #f1f5f9;
        color: #0f172a;
    }
    @media (max-width: 480px) {
        .sc-radio-group {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <?php if ($canRequestSelf && !$isApprover): ?>
        <!-- Employee Current Shift Banner + Request Card -->
        <div class="sc-card">
            <div class="sc-header">
                <div class="sc-title-wrap">
                    <div class="sc-title-icon"><i class="mdi mdi-swap-horizontal"></i></div>
                    <div>
                        <h4 class="sc-title">Shift Change Request</h4>
                        <p class="sc-sub">View your assigned shift and request a temporary or permanent shift change</p>
                    </div>
                </div>
            </div>

            <div class="sc-current-banner">
                <div>
                    <div class="small text-muted fw-semibold mb-1">My Current Active Shift</div>
                    <?php if ($hasCurrentShift): ?>
                        <div class="fw-bold text-dark" style="font-size:15px;">
                            <?= esc($myCurrentShift['shift_name']) ?>
                            <span class="badge bg-success ms-1" style="font-size:10.5px;">Active</span>
                        </div>
                        <div class="text-muted small mt-1">
                            <i class="mdi mdi-clock-outline me-1"></i><?= esc($myCurrentShift['shift_time_formatted'] ?? '-') ?>
                            <?php if (!empty($myCurrentShift['grace_minutes'])): ?>
                                &bull; Grace: <?= (int) $myCurrentShift['grace_minutes'] ?> min
                            <?php endif; ?>
                            <?php if (!empty($myCurrentShift['working_days_array'])): ?>
                                &bull; <?= esc(implode(', ', $myCurrentShift['working_days_array'])) ?>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="fw-semibold text-muted">No shift assigned yet</div>
                    <?php endif; ?>
                </div>
                <button type="button" class="sc-btn-primary" data-bs-toggle="modal" data-bs-target="#scRequestModal">
                    <i class="mdi mdi-plus-circle-outline"></i> Request Shift Change
                </button>
            </div>
        </div>
    <?php endif; ?>

    <div class="sc-card">
        <div class="sc-header">
            <div class="sc-title-wrap">
                <div class="sc-title-icon"><i class="mdi mdi-swap-horizontal"></i></div>
                <div>
                    <h4 class="sc-title"><?= $isApprover ? 'Shift Change Management' : 'My Shift Change Requests' ?></h4>
                    <p class="sc-sub">
                        <?= $isApprover
                            ? 'Review employee shift change requests or directly update an employee\'s shift'
                            : 'Track status and approvals for your submitted shift change requests' ?>
                    </p>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <?php if ($isApprover && $canRequestSelf): ?>
                    <button type="button" class="sc-btn-outline" data-bs-toggle="modal" data-bs-target="#scRequestModal">
                        <i class="mdi mdi-account-switch-outline"></i> Request My Shift
                    </button>
                <?php endif; ?>
                <?php if ($canDirectChange): ?>
                    <button type="button" class="sc-btn-primary" data-bs-toggle="modal" data-bs-target="#scDirectModal">
                        <i class="mdi mdi-swap-horizontal-bold"></i> Direct Shift Change
                    </button>
                <?php endif; ?>
            </div>
        </div>

        <div class="sc-kpi-grid">
            <div class="sc-kpi-box">
                <div>
                    <span class="sc-kpi-label">Pending Review</span>
                    <span class="sc-kpi-value" style="color:#d97706;"><?= (int) ($stats['pending'] ?? 0) ?></span>
                </div>
                <span class="sc-kpi-icon" style="background:#fef3c7;color:#d97706;"><i class="mdi mdi-clock-outline"></i></span>
            </div>
            <div class="sc-kpi-box">
                <div>
                    <span class="sc-kpi-label">Approved</span>
                    <span class="sc-kpi-value" style="color:#16a34a;"><?= (int) ($stats['approved'] ?? 0) ?></span>
                </div>
                <span class="sc-kpi-icon" style="background:#dcfce7;color:#16a34a;"><i class="mdi mdi-check-circle-outline"></i></span>
            </div>
            <div class="sc-kpi-box">
                <div>
                    <span class="sc-kpi-label">Rejected</span>
                    <span class="sc-kpi-value" style="color:#dc2626;"><?= (int) ($stats['rejected'] ?? 0) ?></span>
                </div>
                <span class="sc-kpi-icon" style="background:#fee2e2;color:#dc2626;"><i class="mdi mdi-close-circle-outline"></i></span>
            </div>
            <div class="sc-kpi-box">
                <div>
                    <span class="sc-kpi-label">Total Records</span>
                    <span class="sc-kpi-value"><?= (int) ($stats['total'] ?? 0) ?></span>
                </div>
                <span class="sc-kpi-icon" style="background:#e0f2fe;color:#0284c7;"><i class="mdi mdi-format-list-bulleted"></i></span>
            </div>
        </div>

        <form method="get" action="/shift-change" class="sc-filter-row">
            <?php if (in_array($role, ['admin', 'hr'], true) && !empty($branches)): ?>
                <select name="branch_id" class="sc-select" onchange="this.form.submit()">
                    <option value="">All Branches</option>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= ((int) ($filterBranchId ?? 0) === (int) $b['id']) ? 'selected' : '' ?>>
                            <?= esc($b['branch_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <select name="status" class="sc-select" onchange="this.form.submit()">
                <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All Statuses</option>
                <option value="pending" <?= $statusFilter === 'pending' ? 'selected' : '' ?>>Pending</option>
                <option value="approved" <?= $statusFilter === 'approved' ? 'selected' : '' ?>>Approved</option>
                <option value="rejected" <?= $statusFilter === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                <option value="cancelled" <?= $statusFilter === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
            </select>

            <div class="sc-search-wrap">
                <i class="mdi mdi-magnify"></i>
                <input type="text" id="scSearchInput" class="sc-input" placeholder="Search employee, Emp ID, shift, reason...">
            </div>

            <button type="button" id="scExportBtn" class="sc-btn-primary">
                <i class="mdi mdi-file-export-outline"></i> Export CSV
            </button>
        </form>

        <div class="sc-table-wrap">
            <table class="sc-table" id="scTable" data-no-action-menu>
                <thead>
                    <tr>
                        <th>#</th>
                        <?php if ($isApprover): ?>
                            <th>Employee</th>
                            <th>Branch / Dept</th>
                        <?php endif; ?>
                        <th>Current Shift</th>
                        <th>Change Shift</th>
                        <th>Type</th>
                        <th>Effective Date</th>
                        <th>Reason / Remarks</th>
                        <th>Status</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($requests)): ?>
                        <tr>
                            <td colspan="<?= $isApprover ? 10 : 8 ?>">
                                <div class="sc-empty">
                                    <i class="mdi mdi-swap-horizontal" style="font-size:38px;color:#cbd5e1;display:block;margin-bottom:6px;"></i>
                                    <div class="fw-bold text-dark">No shift change requests found</div>
                                    <div class="small">New employee shift requests or direct changes will appear here.</div>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($requests as $idx => $r): ?>
                            <?php
                                $st = strtolower((string) ($r['status'] ?? 'pending'));
                                $stCls = match ($st) {
                                    'approved'  => 'sc-approved',
                                    'rejected'  => 'sc-rejected',
                                    'cancelled' => 'sc-cancelled',
                                    default     => 'sc-pending',
                                };
                                $isTemp          = (($r['change_type'] ?? 'permanent') === 'temporary');
                                $isMine          = ((int) $r['user_id'] === $userId);
                                $canAct          = $isApprover && $st === 'pending' && (!$isMine || in_array($role, ['admin', 'hr'], true));
                                $canCancel       = $isMine && $st === 'pending';
                                $canModifyRecord = $canDirectChange || $canCancel;
                                $avatar   = getUserProfileImage($r['profile_image'] ?? null);
                                $fromLbl  = !empty($r['effective_from']) ? date('d M Y', strtotime($r['effective_from'])) : '-';
                                $toLbl    = ($isTemp && !empty($r['effective_to'])) ? date('d M Y', strtotime($r['effective_to'])) : '';
                                $effText  = $toLbl !== '' ? ($fromLbl . ' - ' . $toLbl) : ($fromLbl . ' onward');
                                $currName = trim((string) ($r['current_shift_name'] ?? '')) ?: 'Unassigned';
                                $reqName  = trim((string) ($r['requested_shift_name'] ?? '')) ?: 'Shift';
                                $searchIndex = strtolower(implode(' ', [
                                    $r['emp_code'] ?? '',
                                    $r['employee_name'] ?? '',
                                    $r['branch_name'] ?? '',
                                    $r['department_name'] ?? '',
                                    $currName,
                                    $reqName,
                                    $r['reason'] ?? '',
                                    $r['status'] ?? '',
                                ]));
                            ?>
                            <tr class="sc-row"
                                data-id="<?= (int) $r['id'] ?>"
                                data-branch-id="<?= (int) ($r['branch_id'] ?? 0) ?>"
                                data-curr-shift-id="<?= (int) ($r['current_shift_id'] ?? 0) ?>"
                                data-curr-shift-time="<?= esc($r['current_shift_time'] ?? '') ?>"
                                data-req-shift-id="<?= (int) ($r['requested_shift_id'] ?? 0) ?>"
                                data-change-type="<?= esc((string) ($r['change_type'] ?? 'permanent')) ?>"
                                data-effective-from="<?= esc((string) ($r['effective_from'] ?? '')) ?>"
                                data-effective-to="<?= esc((string) ($r['effective_to'] ?? '')) ?>"
                                data-search="<?= esc($searchIndex) ?>"
                                data-emp="<?= esc($r['employee_name'] ?? '') ?>"
                                data-code="<?= esc($r['emp_code'] ?? '') ?>"
                                data-branch="<?= esc($r['branch_name'] ?? '-') ?>"
                                data-dept="<?= esc($r['department_name'] ?? '-') ?>"
                                data-from-shift="<?= esc($currName) ?>"
                                data-to-shift="<?= esc($reqName) ?>"
                                data-type="<?= esc(ucfirst((string) ($r['change_type'] ?? 'permanent'))) ?>"
                                data-dates="<?= esc($effText) ?>"
                                data-reason="<?= esc($r['reason'] ?? '') ?>"
                                data-status="<?= esc($r['status'] ?? 'Pending') ?>">
                                <td><?= $idx + 1 ?></td>
                                <?php if ($isApprover): ?>
                                    <td>
                                        <div class="sc-emp-cell">
                                            <img src="<?= esc($avatar) ?>" alt="" class="sc-avatar">
                                            <div>
                                                <div class="fw-bold text-dark"><?= esc($r['employee_name'] ?? '') ?></div>
                                                <div class="small text-muted"><?= esc($r['emp_code'] ?? '') ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark"><?= esc($r['branch_name'] ?: '-') ?></div>
                                        <div class="small text-muted"><?= esc($r['department_name'] ?: 'General') ?></div>
                                    </td>
                                <?php endif; ?>
                                <td>
                                    <span class="sc-shift-pill"><?= esc($currName) ?></span>
                                    <?php if (!empty($r['current_shift_time']) && $r['current_shift_time'] !== '-'): ?>
                                        <div class="small text-muted mt-1"><?= esc($r['current_shift_time']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="sc-shift-pill target"><?= esc($reqName) ?></span>
                                    <?php if (!empty($r['requested_shift_time']) && $r['requested_shift_time'] !== '-'): ?>
                                        <div class="small text-muted mt-1"><?= esc($r['requested_shift_time']) ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="sc-badge <?= $isTemp ? 'sc-type-temp' : 'sc-type-perm' ?>">
                                        <?= $isTemp ? 'Temporary' : 'Permanent' ?>
                                    </span>
                                    <?php if (!empty($r['is_direct_admin_change'])): ?>
                                        <div class="small text-muted mt-1">Direct HR Update</div>
                                    <?php endif; ?>
                                </td>
                                <td><span class="fw-semibold"><?= esc($effText) ?></span></td>
                                <td style="max-width:230px;">
                                    <div class="text-dark"><?= esc($r['reason'] ?: '-') ?></div>
                                    <?php if (!empty($r['action_by_name']) && $st !== 'pending'): ?>
                                        <div class="small text-muted mt-1">
                                            By <?= esc($r['action_by_name']) ?><?= !empty($r['action_remark']) ? ': ' . esc($r['action_remark']) : '' ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="sc-badge <?= $stCls ?>"><?= esc($r['status']) ?></span>
                                </td>
                                <td style="text-align:center;">
                                    <?php if ($canAct || $canCancel || $canModifyRecord): ?>
                                        <div class="d-inline-flex gap-1 align-items-center justify-content-center">
                                            <?php if ($canAct): ?>
                                                <button type="button"
                                                        class="sc-act-btn sc-act-approve"
                                                        title="Approve Shift Change"
                                                        onclick="handleShiftAction(<?= (int) $r['id'] ?>, 'approve', '<?= esc($r['employee_name'] ?? '', 'js') ?>', '<?= esc($reqName, 'js') ?>')">
                                                    <i class="mdi mdi-check"></i>
                                                </button>
                                                <button type="button"
                                                        class="sc-act-btn sc-act-reject"
                                                        title="Reject Shift Change"
                                                        onclick="handleShiftAction(<?= (int) $r['id'] ?>, 'reject', '<?= esc($r['employee_name'] ?? '', 'js') ?>', '<?= esc($reqName, 'js') ?>')">
                                                    <i class="mdi mdi-close"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if ($canModifyRecord): ?>
                                                <button type="button"
                                                        class="sc-act-btn sc-act-edit"
                                                        title="Edit Shift Change"
                                                        onclick="openEditShiftChangeModal(this)">
                                                    <i class="mdi mdi-pencil"></i>
                                                </button>
                                                <button type="button"
                                                        class="sc-act-btn sc-act-delete"
                                                        title="Delete Shift Change"
                                                        onclick="handleDeleteShiftChange(<?= (int) $r['id'] ?>, '<?= esc($r['employee_name'] ?? '', 'js') ?>', '<?= esc($st, 'js') ?>')">
                                                    <i class="mdi mdi-delete-outline"></i>
                                                </button>
                                            <?php endif; ?>
                                            <?php if ($canCancel && !$canModifyRecord): ?>
                                                <button type="button"
                                                        class="sc-act-btn sc-act-cancel"
                                                        title="Cancel My Request"
                                                        onclick="handleShiftAction(<?= (int) $r['id'] ?>, 'cancel', '', '')">
                                                    <i class="mdi mdi-cancel"></i>
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="small text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr id="scNoMatchRow" style="display:none;">
                        <td colspan="<?= $isApprover ? 10 : 8 ?>">
                            <div class="sc-empty">
                                <div class="fw-bold text-dark">No matching shift change records</div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if ($canRequestSelf): ?>
<!-- Employee / Manager Request Shift Change Modal -->
<div class="modal fade sc-modal" id="scRequestModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold mb-0"><i class="mdi mdi-swap-horizontal me-1"></i> Request Shift Change</h5>
                <button type="button" class="sc-modal-x" data-bs-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i></button>
            </div>
            <form id="scRequestForm">
                <div class="modal-body">
                    <?php
                        $reqAvailableShifts = array_values(array_filter($myBranchShifts, static function ($sh) use ($currentShiftId) {
                            return (int) ($sh['id'] ?? 0) !== $currentShiftId;
                        }));
                    ?>
                    <div class="row g-2 mb-2">
                        <div class="col-12 col-sm-5">
                            <label class="form-label fw-semibold small">Current Shift</label>
                            <div class="p-2 rounded h-auto" style="background:#f8fafc;border:1px solid #cbd5e1;min-height:40px;">
                                <div class="fw-bold text-dark" style="font-size:13px;line-height:1.25;">
                                    <?= $hasCurrentShift ? esc($myCurrentShift['shift_name']) : 'Not Assigned' ?>
                                </div>
                                <?php if ($hasCurrentShift && !empty($myCurrentShift['shift_time_formatted'])): ?>
                                    <div class="text-muted" style="font-size:11px;"><?= esc($myCurrentShift['shift_time_formatted']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-12 col-sm-7">
                            <label class="form-label fw-semibold small">Change Shift <span class="text-danger">*</span></label>
                            <select name="requested_shift_id" id="reqShiftId" class="form-select" required>
                                <option value=""><?= empty($reqAvailableShifts) ? 'No other shift in branch' : 'Select New Shift' ?></option>
                                <?php foreach ($reqAvailableShifts as $sh): ?>
                                    <option value="<?= (int) $sh['id'] ?>">
                                        <?= esc($sh['shift_name'] . ' (' . $sh['time_label'] . ')') ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <?php if (empty($reqAvailableShifts)): ?>
                                <div class="small text-danger mt-1">No other active shifts exist in your branch.</div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small">Change Type <span class="text-danger">*</span></label>
                        <div class="sc-radio-group">
                            <label class="sc-radio-card is-selected" id="reqPermCard" for="reqTypePerm">
                                <input type="radio" name="change_type" id="reqTypePerm" value="permanent" checked onchange="toggleDateTo('req', false)">
                                <span>
                                    <span class="sc-radio-title">Permanent</span>
                                    <span class="sc-radio-hint">Ongoing shift switch</span>
                                </span>
                            </label>
                            <label class="sc-radio-card" id="reqTempCard" for="reqTypeTemp">
                                <input type="radio" name="change_type" id="reqTypeTemp" value="temporary" onchange="toggleDateTo('req', true)">
                                <span>
                                    <span class="sc-radio-title">Temporary</span>
                                    <span class="sc-radio-hint">Specific date range</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label fw-semibold small">Effective From <span class="text-danger">*</span></label>
                            <input type="date" name="effective_from" id="reqFromDate" class="form-control" min="<?= esc($today) ?>" value="<?= esc($today) ?>" required>
                        </div>
                        <div class="col" id="reqToDateCol" style="display:none;">
                            <label class="form-label fw-semibold small">Effective To <span class="text-danger">*</span></label>
                            <input type="date" name="effective_to" id="reqToDate" class="form-control" min="<?= esc($today) ?>">
                        </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold small">Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" id="reqReason" class="form-control" rows="3" placeholder="Explain why you need this shift change..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="sc-modal-close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="sc-btn-primary">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<?php if ($canDirectChange): ?>
<!-- Admin / HR / Branch Admin Direct Shift Change Modal -->
<div class="modal fade sc-modal" id="scDirectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold mb-0"><i class="mdi mdi-swap-horizontal-bold me-1"></i> Direct Shift Change</h5>
                <button type="button" class="sc-modal-x" data-bs-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i></button>
            </div>
            <form id="scDirectForm">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold small">Select Employee <span class="text-danger">*</span></label>
                        <select name="employee_id" id="directEmpId" class="form-select" required onchange="onDirectEmployeeChange()">
                            <option value="">Choose Employee</option>
                            <?php foreach ($directEmployees as $emp): ?>
                                <option value="<?= (int) $emp['id'] ?>"
                                        data-branch="<?= (int) ($emp['branch_id'] ?? 0) ?>"
                                        data-branch-name="<?= esc($emp['branch_name'] ?: 'this branch') ?>"
                                        data-curr-shift-id="<?= (int) ($emp['current_shift_id'] ?? 0) ?>"
                                        data-curr-shift="<?= esc($emp['current_shift_name'] ?: 'Not Assigned') ?>"
                                        data-curr-time="<?= esc($emp['current_shift_time'] ?? '') ?>">
                                    <?= esc(($emp['full_name'] ?? '') . ($emp['emp_code'] ? ' (' . $emp['emp_code'] . ')' : '') . (!empty($emp['branch_name']) ? ' - ' . $emp['branch_name'] : '')) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-12 col-sm-5">
                            <label class="form-label fw-semibold small">Current Shift</label>
                            <div class="p-2 rounded" id="directCurrShiftBox" style="background:#f8fafc;border:1px solid #cbd5e1;min-height:40px;">
                                <div class="fw-bold text-dark" id="directCurrShiftLabel" style="font-size:13px;line-height:1.25;">Select Employee</div>
                                <div class="text-muted" id="directCurrShiftTime" style="font-size:11px;display:none;"></div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-7">
                            <label class="form-label fw-semibold small">Change Shift <span class="text-danger">*</span></label>
                            <select name="requested_shift_id" id="directShiftId" class="form-select" required>
                                <option value="">Select Employee First</option>
                            </select>
                        </div>
                        <div class="col-12" id="directNoOtherShiftHint" style="display:none;">
                            <div class="small text-warning-emphasis px-2 py-1 rounded" style="background:#fef3c7;border:1px solid #fde68a;color:#92400e;">
                                <i class="mdi mdi-information-outline me-1"></i>
                                <span id="directNoOtherShiftText"></span>
                                <a href="<?= base_url('shifts/create') ?>" class="fw-bold text-decoration-underline ms-1" style="color:#0b3d2e;">+ Add Shift</a>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small">Change Type <span class="text-danger">*</span></label>
                        <div class="sc-radio-group">
                            <label class="sc-radio-card is-selected" id="directPermCard" for="directTypePerm">
                                <input type="radio" name="change_type" id="directTypePerm" value="permanent" checked onchange="toggleDateTo('direct', false)">
                                <span>
                                    <span class="sc-radio-title">Permanent</span>
                                    <span class="sc-radio-hint">Ongoing shift switch</span>
                                </span>
                            </label>
                            <label class="sc-radio-card" id="directTempCard" for="directTypeTemp">
                                <input type="radio" name="change_type" id="directTypeTemp" value="temporary" onchange="toggleDateTo('direct', true)">
                                <span>
                                    <span class="sc-radio-title">Temporary</span>
                                    <span class="sc-radio-hint">Specific date range</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label fw-semibold small">Effective From <span class="text-danger">*</span></label>
                            <input type="date" name="effective_from" id="directFromDate" class="form-control" value="<?= esc($today) ?>" required>
                        </div>
                        <div class="col" id="directToDateCol" style="display:none;">
                            <label class="form-label fw-semibold small">Effective To <span class="text-danger">*</span></label>
                            <input type="date" name="effective_to" id="directToDate" class="form-control" min="<?= esc($today) ?>">
                        </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold small">Reason / Note</label>
                        <textarea name="reason" id="directReason" class="form-control" rows="2" placeholder="Optional reason for changing shift..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="sc-modal-close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="directSubmitBtn" class="sc-btn-primary">Apply Shift Change</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Edit Shift Change Modal -->
<div class="modal fade sc-modal" id="scEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold mb-0"><i class="mdi mdi-pencil-outline me-1"></i> Edit Shift Change</h5>
                <button type="button" class="sc-modal-x" data-bs-dismiss="modal" aria-label="Close"><i class="mdi mdi-close"></i></button>
            </div>
            <form id="scEditForm">
                <input type="hidden" name="request_id" id="editRequestId" value="">
                <div class="modal-body">
                    <div class="mb-2">
                        <label class="form-label fw-semibold small">Employee</label>
                        <div class="p-2 rounded" style="background:#f8fafc;border:1px solid #cbd5e1;">
                            <div class="fw-bold text-dark" id="editEmpNameLabel" style="font-size:13.5px;">-</div>
                            <div class="text-muted small" id="editEmpMetaLabel"></div>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-12 col-sm-5">
                            <label class="form-label fw-semibold small">Current Shift</label>
                            <div class="p-2 rounded" style="background:#f8fafc;border:1px solid #cbd5e1;min-height:40px;">
                                <div class="fw-bold text-dark" id="editCurrShiftLabel" style="font-size:13px;line-height:1.25;">-</div>
                                <div class="text-muted" id="editCurrShiftTime" style="font-size:11px;display:none;"></div>
                            </div>
                        </div>
                        <div class="col-12 col-sm-7">
                            <label class="form-label fw-semibold small">Change Shift <span class="text-danger">*</span></label>
                            <select name="requested_shift_id" id="editShiftId" class="form-select" required>
                                <option value="">Select Shift</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-2">
                        <label class="form-label fw-semibold small">Change Type <span class="text-danger">*</span></label>
                        <div class="sc-radio-group">
                            <label class="sc-radio-card is-selected" id="editPermCard" for="editTypePerm">
                                <input type="radio" name="change_type" id="editTypePerm" value="permanent" checked onchange="toggleDateTo('edit', false)">
                                <span>
                                    <span class="sc-radio-title">Permanent</span>
                                    <span class="sc-radio-hint">Ongoing shift switch</span>
                                </span>
                            </label>
                            <label class="sc-radio-card" id="editTempCard" for="editTypeTemp">
                                <input type="radio" name="change_type" id="editTypeTemp" value="temporary" onchange="toggleDateTo('edit', true)">
                                <span>
                                    <span class="sc-radio-title">Temporary</span>
                                    <span class="sc-radio-hint">Specific date range</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label fw-semibold small">Effective From <span class="text-danger">*</span></label>
                            <input type="date" name="effective_from" id="editFromDate" class="form-control" required>
                        </div>
                        <div class="col" id="editToDateCol" style="display:none;">
                            <label class="form-label fw-semibold small">Effective To <span class="text-danger">*</span></label>
                            <input type="date" name="effective_to" id="editToDate" class="form-control">
                        </div>
                    </div>

                    <div class="mb-1">
                        <label class="form-label fw-semibold small">Reason / Note</label>
                        <textarea name="reason" id="editReason" class="form-control" rows="2" placeholder="Optional reason for shift change..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="sc-modal-close" data-bs-dismiss="modal">Close</button>
                    <button type="submit" id="editSubmitBtn" class="sc-btn-primary">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let scCsrfToken = '<?= csrf_hash() ?>';
const scShiftsByBranch = <?= json_encode($shiftsByBranch ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const scAllActiveShifts = <?= json_encode($allActiveShifts ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const scMyBranchShifts = <?= json_encode($myBranchShifts ?? [], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;
const scAllowCrossBranch = <?= in_array($role, ['admin', 'hr'], true) ? 'true' : 'false' ?>;

function toggleDateTo(prefix, show) {
    const col = document.getElementById(prefix + 'ToDateCol');
    const inp = document.getElementById(prefix + 'ToDate');
    const fromInp = document.getElementById(prefix + 'FromDate');
    const permCard = document.getElementById(prefix + 'PermCard');
    const tempCard = document.getElementById(prefix + 'TempCard');
    if (permCard) permCard.classList.toggle('is-selected', !show);
    if (tempCard) tempCard.classList.toggle('is-selected', !!show);
    if (!col || !inp) return;
    col.style.display = show ? '' : 'none';
    inp.required = !!show;
    if (show && fromInp && fromInp.value) {
        inp.min = fromInp.value;
        if (!inp.value || inp.value < fromInp.value) {
            inp.value = fromInp.value;
        }
    }
    if (!show) {
        inp.value = '';
    }
}

function onDirectEmployeeChange() {
    const empSelect = document.getElementById('directEmpId');
    const shiftSelect = document.getElementById('directShiftId');
    const currLbl = document.getElementById('directCurrShiftLabel');
    const currTime = document.getElementById('directCurrShiftTime');
    const hintBox = document.getElementById('directNoOtherShiftHint');
    const hintText = document.getElementById('directNoOtherShiftText');
    const submitBtn = document.getElementById('directSubmitBtn');
    if (!empSelect || !shiftSelect) return;

    const opt = empSelect.options[empSelect.selectedIndex];
    const branchId = opt ? (opt.getAttribute('data-branch') || '') : '';
    const branchName = opt ? (opt.getAttribute('data-branch-name') || 'this branch') : 'this branch';
    const currShiftId = opt ? parseInt(opt.getAttribute('data-curr-shift-id') || '0', 10) : 0;
    const currShiftName = opt ? (opt.getAttribute('data-curr-shift') || 'Not Assigned') : 'Select Employee';
    const currShiftTime = opt ? (opt.getAttribute('data-curr-time') || '') : '';

    if (currLbl) {
        currLbl.textContent = empSelect.value ? currShiftName : 'Select Employee';
    }
    if (currTime) {
        currTime.textContent = currShiftTime;
        currTime.style.display = (empSelect.value && currShiftTime) ? '' : 'none';
    }

    if (hintBox) hintBox.style.display = 'none';
    if (submitBtn) submitBtn.disabled = false;

    if (!empSelect.value) {
        shiftSelect.innerHTML = '<option value="">Select Employee First</option>';
        return;
    }

    const list = scShiftsByBranch[branchId] || [];
    // Exclude already-assigned current shift so only new target shifts can be chosen
    const sameBranchAvailable = list.filter(function (s) { return s.id !== currShiftId; });
    const otherBranchAvailable = scAllowCrossBranch
        ? scAllActiveShifts.filter(function (s) { return String(s.branch_id) !== String(branchId) && s.id !== currShiftId; })
        : [];

    if (!sameBranchAvailable.length && !otherBranchAvailable.length) {
        shiftSelect.innerHTML = '<option value="">No other shift available</option>';
        if (hintBox && hintText) {
            hintText.textContent = currShiftId > 0
                ? ('Only "' + currShiftName + '" is active right now. Create another shift with a different shift name (e.g. Morning Shift) to switch.')
                : ('No active shifts exist in ' + branchName + '. Create a shift first.');
            hintBox.style.display = '';
        }
        if (submitBtn) submitBtn.disabled = true;
        return;
    }

    shiftSelect.innerHTML = '<option value="">Select New Shift</option>';
    if (sameBranchAvailable.length) {
        const ogSame = document.createElement('optgroup');
        ogSame.label = branchName + ' (Employee Branch)';
        sameBranchAvailable.forEach(function (s) {
            const option = document.createElement('option');
            option.value = s.id;
            option.textContent = s.shift_name + ' (' + s.time_label + ')';
            ogSame.appendChild(option);
        });
        shiftSelect.appendChild(ogSame);
    }
    if (otherBranchAvailable.length) {
        const ogOther = document.createElement('optgroup');
        ogOther.label = 'Other Branches';
        otherBranchAvailable.forEach(function (s) {
            const option = document.createElement('option');
            option.value = s.id;
            option.textContent = s.shift_name + ' (' + s.time_label + ') - ' + s.branch_name;
            ogOther.appendChild(option);
        });
        shiftSelect.appendChild(ogOther);
    }
}

function showScAlert(icon, title, text) {
    if (typeof Swal !== 'undefined') {
        return Swal.fire({
            icon: icon,
            title: title,
            text: text,
            customClass: { confirmButton: 'hr-btnbg' }
        });
    }
    alert(title + ': ' + text);
    return Promise.resolve();
}

function postShiftChangeJson(url, payload) {
    const bodyObj = Object.assign({}, payload || {});
    bodyObj['<?= csrf_token() ?>'] = scCsrfToken;
    return fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-TOKEN': scCsrfToken
        },
        body: JSON.stringify(bodyObj)
    }).then(function (r) {
        return r.text().then(function (txt) {
            try {
                return JSON.parse(txt);
            } catch (e) {
                return { status: 'error', message: 'Unexpected server response (HTTP ' + r.status + ').' };
            }
        });
    });
}

function formToObject(form) {
    const fd = new FormData(form);
    const obj = {};
    fd.forEach(function (v, k) {
        obj[k] = v;
    });
    return obj;
}

function handleShiftAction(requestId, action, empName, shiftName) {
    const isApprove = action === 'approve';
    const isCancel = action === 'cancel';
    const title = isCancel
        ? 'Cancel Shift Request?'
        : (isApprove ? 'Approve Shift Change?' : 'Reject Shift Change?');
    const subText = isCancel
        ? 'Your pending request will be cancelled.'
        : (isApprove
            ? ('Move ' + empName + ' to ' + shiftName + '?')
            : ('Reject shift change request from ' + empName + '?'));

    const proceed = function (remarkVal) {
        postShiftChangeJson('<?= base_url('shift-change/action') ?>', {
            request_id: requestId,
            action: action,
            remark: remarkVal || ''
        })
        .then(d => {
            if (d && d.csrf_hash) scCsrfToken = d.csrf_hash;
            if (d && d.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Done', text: d.message, timer: 1300, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                showScAlert('error', 'Failed', (d && d.message) || 'Action could not be completed.');
            }
        })
        .catch(() => showScAlert('error', 'Error', 'Network or server error occurred.'));
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: title,
            text: subText,
            icon: isApprove ? 'question' : 'warning',
            input: isCancel ? undefined : 'text',
            inputPlaceholder: isCancel ? undefined : 'Optional remark...',
            showCancelButton: true,
            confirmButtonText: isCancel ? 'Yes, Cancel' : (isApprove ? 'Approve & Apply' : 'Reject'),
            customClass: { confirmButton: 'hr-btnbg', cancelButton: 'btn btn-light' }
        }).then(function (res) {
            if (res.isConfirmed) {
                proceed(res.value || '');
            }
        });
    } else if (confirm(title + '\n' + subText)) {
        proceed('');
    }
}

function openEditShiftChangeModal(btn) {
    const row = btn ? btn.closest('tr.sc-row') : null;
    if (!row) return;

    const reqId = row.getAttribute('data-id') || '';
    const branchId = row.getAttribute('data-branch-id') || '';
    const branchName = row.getAttribute('data-branch') || 'Branch';
    const deptName = row.getAttribute('data-dept') || '';
    const empName = row.getAttribute('data-emp') || '';
    const empCode = row.getAttribute('data-code') || '';
    const currShift = row.getAttribute('data-from-shift') || 'Unassigned';
    const currTime = row.getAttribute('data-curr-shift-time') || '';
    const reqShiftId = row.getAttribute('data-req-shift-id') || '';
    const changeType = (row.getAttribute('data-change-type') || 'permanent').toLowerCase();
    const effFrom = row.getAttribute('data-effective-from') || '';
    const effTo = row.getAttribute('data-effective-to') || '';
    const reason = row.getAttribute('data-reason') || '';

    document.getElementById('editRequestId').value = reqId;
    document.getElementById('editEmpNameLabel').textContent = empName ? (empName + (empCode ? ' (' + empCode + ')' : '')) : 'My Request';
    document.getElementById('editEmpMetaLabel').textContent = [branchName, deptName].filter(Boolean).join(' • ');
    document.getElementById('editCurrShiftLabel').textContent = currShift;
    const currTimeEl = document.getElementById('editCurrShiftTime');
    if (currTimeEl) {
        currTimeEl.textContent = (currTime && currTime !== '-') ? currTime : '';
        currTimeEl.style.display = (currTime && currTime !== '-') ? '' : 'none';
    }

    const editShiftSel = document.getElementById('editShiftId');
    editShiftSel.innerHTML = '<option value="">Select Shift</option>';
    const sameBranchList = (scShiftsByBranch[branchId] && scShiftsByBranch[branchId].length)
        ? scShiftsByBranch[branchId]
        : (scMyBranchShifts || []);
    const otherBranchList = scAllowCrossBranch
        ? scAllActiveShifts.filter(function (s) { return String(s.branch_id) !== String(branchId); })
        : [];

    if (sameBranchList.length) {
        const ogSame = document.createElement('optgroup');
        ogSame.label = branchName;
        sameBranchList.forEach(function (s) {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.shift_name + ' (' + s.time_label + ')';
            ogSame.appendChild(opt);
        });
        editShiftSel.appendChild(ogSame);
    }
    if (otherBranchList.length) {
        const ogOther = document.createElement('optgroup');
        ogOther.label = 'Other Branches';
        otherBranchList.forEach(function (s) {
            const opt = document.createElement('option');
            opt.value = s.id;
            opt.textContent = s.shift_name + ' (' + s.time_label + ') - ' + s.branch_name;
            ogOther.appendChild(opt);
        });
        editShiftSel.appendChild(ogOther);
    }
    editShiftSel.value = reqShiftId;

    const isTemp = changeType === 'temporary';
    document.getElementById('editTypePerm').checked = !isTemp;
    document.getElementById('editTypeTemp').checked = isTemp;
    document.getElementById('editFromDate').value = effFrom;
    document.getElementById('editToDate').value = isTemp ? effTo : '';
    toggleDateTo('edit', isTemp);
    if (isTemp && effTo) {
        document.getElementById('editToDate').value = effTo;
    }
    document.getElementById('editReason').value = reason;

    const modalEl = document.getElementById('scEditModal');
    if (modalEl.parentNode !== document.body) {
        document.body.appendChild(modalEl);
    }
    bootstrap.Modal.getOrCreateInstance(modalEl).show();
}

function handleDeleteShiftChange(requestId, empName, status) {
    const isApproved = String(status || '').toLowerCase() === 'approved';
    const msg = isApproved
        ? ('Delete this approved shift change for ' + (empName || 'this employee') + '? This will also revert their applied shift assignment.')
        : ('Are you sure you want to delete this shift change record' + (empName ? (' for ' + empName) : '') + '?');

    const runDelete = function () {
        postShiftChangeJson('<?= base_url('shift-change/delete') ?>', { request_id: requestId })
        .then(d => {
            if (d && d.csrf_hash) scCsrfToken = d.csrf_hash;
            if (d && d.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Deleted', text: d.message, timer: 1300, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                showScAlert('error', 'Delete Failed', (d && d.message) || 'Could not delete shift change record.');
            }
        })
        .catch(() => showScAlert('error', 'Error', 'Network or server error occurred.'));
    };

    if (typeof Swal !== 'undefined') {
        Swal.fire({
            title: 'Delete Shift Change?',
            text: msg,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            confirmButtonColor: '#dc2626',
            customClass: { cancelButton: 'btn btn-light' }
        }).then(function (res) {
            if (res.isConfirmed) {
                runDelete();
            }
        });
    } else if (confirm(msg)) {
        runDelete();
    }
}

document.addEventListener('DOMContentLoaded', function () {
    [['reqFromDate', 'reqToDate'], ['directFromDate', 'directToDate'], ['editFromDate', 'editToDate']].forEach(function (pair) {
        const fromEl = document.getElementById(pair[0]);
        const toEl = document.getElementById(pair[1]);
        if (fromEl && toEl) {
            fromEl.addEventListener('change', function () {
                if (fromEl.value) {
                    toEl.min = fromEl.value;
                    if (toEl.value && toEl.value < fromEl.value) {
                        toEl.value = fromEl.value;
                    }
                }
            });
        }
    });
    const reqForm = document.getElementById('scRequestForm');
    if (reqForm) {
        reqForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = reqForm.querySelector('button[type="submit"]');
            if (btn) btn.disabled = true;
            postShiftChangeJson('<?= base_url('shift-change/request') ?>', formToObject(reqForm))
            .then(d => {
                if (d && d.csrf_hash) scCsrfToken = d.csrf_hash;
                if (d && d.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Submitted', text: d.message, timer: 1400, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    if (btn) btn.disabled = false;
                    showScAlert('error', 'Validation Error', (d && d.message) || 'Could not submit request.');
                }
            })
            .catch(() => {
                if (btn) btn.disabled = false;
                showScAlert('error', 'Error', 'Request failed. Please try again.');
            });
        });
    }

    const directForm = document.getElementById('scDirectForm');
    if (directForm) {
        directForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = document.getElementById('directSubmitBtn');
            if (btn) btn.disabled = true;
            postShiftChangeJson('<?= base_url('shift-change/direct') ?>', formToObject(directForm))
            .then(d => {
                if (d && d.csrf_hash) scCsrfToken = d.csrf_hash;
                if (d && d.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Shift Updated', text: d.message, timer: 1400, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    if (btn) btn.disabled = false;
                    showScAlert('error', 'Could Not Update', (d && d.message) || 'Failed to apply shift change.');
                }
            })
            .catch(() => {
                if (btn) btn.disabled = false;
                showScAlert('error', 'Error', 'Request failed. Please try again.');
            });
        });
    }

    const editForm = document.getElementById('scEditForm');
    if (editForm) {
        editForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = document.getElementById('editSubmitBtn');
            if (btn) btn.disabled = true;
            postShiftChangeJson('<?= base_url('shift-change/update') ?>', formToObject(editForm))
            .then(d => {
                if (d && d.csrf_hash) scCsrfToken = d.csrf_hash;
                if (d && d.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Updated', text: d.message, timer: 1400, showConfirmButton: false })
                        .then(() => location.reload());
                } else {
                    if (btn) btn.disabled = false;
                    showScAlert('error', 'Update Failed', (d && d.message) || 'Could not update shift change record.');
                }
            })
            .catch(() => {
                if (btn) btn.disabled = false;
                showScAlert('error', 'Error', 'Request failed. Please try again.');
            });
        });
    }

    const searchInput = document.getElementById('scSearchInput');
    const rows = Array.from(document.querySelectorAll('#scTable tbody tr.sc-row'));
    const noMatchRow = document.getElementById('scNoMatchRow');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = (this.value || '').trim().toLowerCase();
            let visible = 0;
            rows.forEach(function (tr) {
                const hay = (tr.getAttribute('data-search') || '').toLowerCase();
                const show = q === '' || hay.indexOf(q) !== -1;
                tr.style.display = show ? '' : 'none';
                if (show) visible++;
            });
            if (noMatchRow) {
                noMatchRow.style.display = (rows.length > 0 && visible === 0) ? '' : 'none';
            }
        });
    }

    const exportBtn = document.getElementById('scExportBtn');
    if (exportBtn) {
        exportBtn.addEventListener('click', function () {
            const visibleRows = rows.filter(tr => tr.style.display !== 'none');
            if (!visibleRows.length) {
                showScAlert('info', 'Nothing to Export', 'No shift change records are currently visible.');
                return;
            }
            const csvEsc = v => '"' + String(v == null ? '' : v).replace(/"/g, '""') + '"';
            const lines = [
                ['Emp ID', 'Employee', 'Branch', 'Department', 'From Shift', 'To Shift', 'Type', 'Effective Dates', 'Reason', 'Status'].map(csvEsc).join(',')
            ];
            visibleRows.forEach(function (tr) {
                lines.push([
                    tr.getAttribute('data-code') || '',
                    tr.getAttribute('data-emp') || '',
                    tr.getAttribute('data-branch') || '',
                    tr.getAttribute('data-dept') || '',
                    tr.getAttribute('data-from-shift') || '',
                    tr.getAttribute('data-to-shift') || '',
                    tr.getAttribute('data-type') || '',
                    tr.getAttribute('data-dates') || '',
                    tr.getAttribute('data-reason') || '',
                    tr.getAttribute('data-status') || ''
                ].map(csvEsc).join(','));
            });
            const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'shift-change-requests-<?= esc($today) ?>.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        });
    }
});
</script>
<?= $this->endSection(); ?>
