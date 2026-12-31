<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">

<style>
    .ed-page {
        font-family: "Manrope", "Poppins", sans-serif;
        color: #1e293b;
        overflow-x: clip;
    }
    .ed-card {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
    }
    .ed-filter-card .select2-container {
        width: 100% !important;
    }
    .ed-filter-card .select2-container--default .select2-selection--single {
        height: 40px !important;
        border-radius: 8px !important;
        border-color: #d8e0e8 !important;
        display: flex;
        align-items: center;
    }
    .ed-filter-card .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 12px !important;
        padding-right: 38px !important;
    }
    .ed-filter-card .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 1rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 14px 10px;
    }
    .ed-filter-card .select2-container--default .select2-selection--single .select2-selection__arrow b {
        display: none !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 6px 10px;
        font-size: 13px;
        outline: none;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus {
        border-color: #0b3d2e;
    }
    .select2-container--default .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted {
        background-color: #0b3d2e !important;
        color: #ffffff !important;
    }
    a.ed-card-link {
        text-decoration: none !important;
        color: inherit !important;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }
    a.ed-card-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
        color: inherit !important;
    }
    .ed-header-card {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 14px;
        padding: 14px 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
        margin-bottom: 14px;
    }
    .ed-tabs-bar {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 999px;
    }
    .ed-tab-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 12.5px;
        font-weight: 600;
        padding: 7px 16px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none;
    }
    .ed-tab-btn:hover { color: #1e293b; }
    .ed-tab-btn.active {
        background: #ffffff;
        color: var(--hr-primary-text, #0b5d46) !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    @media (max-width: 767.98px) {
        .ed-header-card {
            padding: 10px 12px;
            border-radius: 12px;
            gap: 10px !important;
        }
        .ed-tabs-bar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            width: 100%;
            border-radius: 12px;
            gap: 4px;
            padding: 4px;
        }
        .ed-tab-btn {
            padding: 8px 6px;
            font-size: 11.5px;
            border-radius: 9px;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        .ed-cal-grid {
            gap: 3px;
        }
        .ed-cal-head {
            font-size: 10px;
        }
        .ed-cal-cell {
            min-height: 32px;
            font-size: 10.5px;
            padding: 2px;
        }
    }
    @media (max-width: 991.98px) {
        .ed-page {
            padding: 0 0 74px 0 !important;
        }
        .ed-header-card {
            margin-bottom: 10px !important;
        }
        .ed-filter-card {
            padding: 10px 12px !important;
            margin-bottom: 10px !important;
        }
        .ed-page > .row,
        .ed-page .row.g-3 {
            --bs-gutter-x: 0.65rem;
            --bs-gutter-y: 0.65rem;
        }
        .ed-page > .row.mb-3 {
            margin-bottom: 0.65rem !important;
        }
        .ed-page .ed-card.p-3 {
            padding: 12px !important;
        }
    }
    .ed-pill-live {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
    }
    .ed-pill-live .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16a34a;
        display: inline-block;
    }
    .ed-filter-card {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 12px;
        padding: 10px 14px;
        box-shadow: 0 1px 6px rgba(15, 23, 42, 0.03);
        margin-bottom: 14px;
    }
    .ed-filter-select {
        border-radius: 9px;
        border: 1px solid #dbe2ea;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        height: 40px;
    }
    .ed-filter-select:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.12);
    }
    .ed-kicker {
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: 0.45px;
        color: #64748b;
        text-transform: uppercase;
    }
    .ed-card-heading {
        font-size: 14.5px;
        font-weight: 700;
        color: #0f172a;
    }
    .ed-soft-box {
        background: #f8fafc;
        border: 1px solid #e9eff5;
        border-radius: 10px;
        padding: 9px 11px;
    }
    .ed-soft-box-green {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        border-radius: 10px;
        padding: 9px 11px;
    }
    .ed-soft-box-blue {
        background: #eff6ff;
        border: 1px solid #bae6fd;
        border-radius: 10px;
        padding: 9px 11px;
    }
    .ed-soft-box-indigo {
        background: #f1f7fe;
        border: 1px solid #dbeafe;
        border-radius: 10px;
        padding: 11px 13px;
    }
    .ed-avatar-lg {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #e2e8f0;
        flex-shrink: 0;
    }
    .ed-mgr-initials {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #d1fae5;
        color: #047857;
        font-size: 11px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ed-status-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
        background: #dcfce7;
        color: #047857;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .ed-ring-wrap {
        position: relative;
        width: 122px;
        height: 122px;
        margin: 8px auto 12px;
    }
    .ed-ring-svg {
        transform: rotate(-90deg);
        width: 122px;
        height: 122px;
    }
    .ed-ring-track {
        fill: none;
        stroke: #94a3b8;
        stroke-width: 11;
        opacity: 0.55;
    }
    .ed-ring-fill {
        fill: none;
        stroke: #0b7a5c;
        stroke-width: 11;
        stroke-linecap: round;
        transition: stroke-dashoffset 0.45s ease;
    }
    .ed-ring-center {
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    /* Anomaly Signals */
    .ed-signal-box {
        background: #f8fafc;
        border: 1px solid #e9eff5;
        border-radius: 11px;
        padding: 10px 11px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: all 0.16s ease;
    }
    .ed-signal-box.clickable {
        cursor: pointer;
    }
    .ed-signal-box.clickable:hover,
    .ed-signal-box.active-filter {
        border-color: #0d9488;
        background: #f0fdfa;
        transform: translateY(-1px);
    }
    .ed-mini-pill {
        display: inline-block;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 999px;
    }
    .ed-pill-mint { background: #dcfce7; color: #047857; }
    .ed-pill-teal { background: #047857; color: #ffffff; }
    .ed-pill-sky  { background: #dbeafe; color: #1d4ed8; }
    .ed-pill-amber { background: #fef3c7; color: #b45309; }
    .ed-pill-rose  { background: #fee2e2; color: #b91c1c; }
    .ed-pill-slate { background: #f1f5f9; color: #475569; }
    .ed-pill-purple { background: #ede9fe; color: #6d28d9; }

    /* Attendance Calendar */
    .ed-cal-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 6px 10px;
        font-size: 10.5px;
        color: #475569;
        margin-bottom: 10px;
    }
    .ed-cal-legend-item {
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .ed-cal-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
    }
    .ed-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 5px;
    }
    .ed-cal-head {
        text-align: center;
        font-size: 10.5px;
        font-weight: 600;
        color: #64748b;
        padding-bottom: 4px;
    }
    .ed-cal-cell {
        border: 1px solid #e9eff5;
        border-radius: 8px;
        min-height: 38px;
        padding: 4px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        font-size: 11.5px;
        font-weight: 700;
        color: #1e293b;
        background: #ffffff;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ed-cal-cell:hover { border-color: #0d9488; box-shadow: 0 2px 6px rgba(15, 23, 42, 0.06); }
    .ed-cal-cell.empty { border: none; background: transparent; cursor: default; box-shadow: none; }
    .ed-cal-cell.st-present { background: #ecfdf5; border-color: #6ee7b7; color: #065f46; }
    .ed-cal-cell.st-holiday { background: #fff7ed; border-color: #fdba74; color: #9a3412; }
    .ed-cal-cell.st-week_off { background: #f1f5f9; border-color: #cbd5e1; color: #334155; }
    .ed-cal-cell.st-leave { background: #fef2f2; border-color: #fca5a5; color: #991b1b; }
    .ed-cal-cell.st-present_wo { background: #f5f3ff; border-color: #c4b5fd; color: #5b21b6; }
    .ed-cal-cell.st-present_holiday { background: #f7fee7; border-color: #bef264; color: #3f6212; }
    .ed-cal-cell.st-half_day { background: #fffbeb; border-color: #fcd34d; color: #92400e; }
    .ed-cal-cell.st-wfh { background: #eff6ff; border-color: #93c5fd; color: #1e40af; }
    .ed-cal-cell.st-pending { background: #fefce8; border-color: #fde047; color: #854d0e; }
    .ed-cal-cell.st-sandwich { background: repeating-linear-gradient(45deg, #fee2e2, #fee2e2 4px, #ffffff 4px, #ffffff 8px); border-color: #fca5a5; color: #991b1b; }
    .ed-cal-cell.st-absent { background: #fff5f5; border-color: #fecaca; color: #b91c1c; }

    /* Timeline Matrix */
    .ed-timeline-scroll {
        overflow-x: auto;
    }
    .ed-timeline-table {
        min-width: 920px;
        width: 100%;
    }
    .ed-tl-header {
        display: grid;
        grid-template-columns: 145px 1fr 78px 86px 96px;
        align-items: center;
        background: #f8fafc;
        border: 1px solid #e9eff5;
        border-radius: 9px;
        padding: 7px 10px;
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        letter-spacing: 0.4px;
        margin-bottom: 6px;
    }
    .ed-tl-hours {
        display: grid;
        grid-template-columns: repeat(13, 1fr);
        text-align: center;
        font-size: 10px;
        color: #64748b;
    }
    .ed-tl-row {
        display: grid;
        grid-template-columns: 145px 1fr 78px 86px 96px;
        align-items: center;
        border: 1px solid #eef2f6;
        border-radius: 10px;
        padding: 7px 10px;
        margin-bottom: 6px;
        background: #ffffff;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .ed-tl-row.highlighted {
        border-color: #0d9488;
        background: #f0fdfa;
    }
    .ed-tl-track {
        position: relative;
        height: 28px;
        background: #f8fafc;
        border: 1px dashed #d5dde7;
        border-radius: 7px;
        overflow: hidden;
        margin: 0 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .ed-tl-track.has-bar {
        border-style: solid;
        border-color: #e2e8f0;
        display: block;
    }
    .ed-tl-empty-text {
        font-size: 11px;
        color: #94a3b8;
        font-style: italic;
        font-weight: 500;
    }
    .ed-tl-bar {
        position: absolute;
        top: 3px;
        bottom: 3px;
        border-radius: 5px;
        display: flex;
        overflow: hidden;
        align-items: center;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.12);
    }
    .ed-tl-seg-std {
        background: #0d9488;
        height: 100%;
        display: flex;
        align-items: center;
        padding: 0 7px;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 600;
        white-space: nowrap;
        overflow: hidden;
    }
    .ed-tl-seg-std.is-short { background: #ef4444; }
    .ed-tl-seg-ot {
        background: #8b5cf6;
        height: 100%;
    }
    .ed-tl-num {
        text-align: right;
        font-size: 11.5px;
        font-weight: 700;
        color: #1e293b;
        padding-right: 6px;
    }
    /* Ledger & Bottom Cards */
    .ed-ledger-tile {
        background: #f8fafc;
        border: 1px solid #e9eff5;
        border-radius: 10px;
        padding: 8px 10px;
    }
    .ed-progress-thin {
        height: 5px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }
    .ed-progress-thin > div {
        height: 100%;
        border-radius: 999px;
    }
</style>

<div class="container-fluid py-2 ed-page">

    <!-- Top Header + Tabs -->
    <div class="ed-header-card d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h4 class="mb-0 fw-bold" style="font-size:18px;">Employee Dashboard</h4>
                <span class="ed-pill-live" id="edTopStatusPill">
                    <span class="dot"></span>
                    <span id="edTopStatusText">Live System</span>
                </span>
            </div>
            <div class="text-muted mt-1" style="font-size:12px;">
                <i class="mdi mdi-calendar-blank-outline me-1"></i>
                <span id="edHeaderMonth"><?= esc(date('F Y', strtotime($defaultMonth . '-01'))) ?></span>
                &nbsp;&bull;&nbsp;
                Branch &amp; Dept Employee Audit &bull; Shift: <span id="edHeaderShift">09:00 AM – 06:00 PM</span>
            </div>
        </div>

        <div class="ed-tabs-bar" role="tablist">
            <button type="button" class="ed-tab-btn" onclick="window.location.href='/dashboard'">Main Overview</button>
            <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin'], true) && (in_array($role, ['admin', 'global_hr'], true) || can_view_salary())): ?>
                <button type="button" class="ed-tab-btn" onclick="window.location.href='/financial-dashboard'">Financial Dashboard</button>
            <?php endif; ?>
            <?php if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'], true)): ?>
                <button type="button" class="ed-tab-btn" onclick="window.location.href='/attendance-dashboard'">Attendance Dashboard</button>
            <?php endif; ?>
            <button type="button" class="ed-tab-btn active">Employee Dashboard</button>
            <?php
                if (!function_exists('b2b_has_any_access') && is_file(APPPATH . 'Helpers/b2b_permission_helper.php')) {
                    helper('b2b_permission');
                }
                $edRole = strtolower((string) ($role ?? session()->get('role') ?? ''));
                $edPermUser = ['id' => (int)(session()->get('user_id') ?? session()->get('id') ?? 0), 'role' => $edRole];
                if ((in_array($edRole, ['admin', 'global_hr'], true) || (function_exists('b2b_has_any_access') && b2b_has_any_access())) && \App\Services\PermissionService::can($edPermUser, 'b2b_employees', 'view')):
            ?>
                <button type="button" class="ed-tab-btn" onclick="window.location.href='<?= base_url('/b2b/dashboard') ?>'">B2B Employee Dashboard</button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="ed-filter-card">
        <div class="row g-2 align-items-center">
            <div class="col-md-6">
                <select id="edEmpFilter" class="form-select ed-filter-select" <?= $canSwitchEmployee ? '' : 'disabled' ?>>
                    <?php if (empty($employees)): ?>
                        <option value="0">No active employees available</option>
                    <?php else: ?>
                        <?php foreach ($employees as $emp): ?>
                            <?php
                                $eName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
                                $eDesig = $emp['designation_name'] ?: 'Staff';
                                $eCode = $emp['emp_code'] ?: ('EMP-' . $emp['id']);
                            ?>
                            <option value="<?= (int) $emp['id'] ?>" <?= ((int) $emp['id'] === (int) $selectedEmpId) ? 'selected' : '' ?>>
                                <?= esc("{$eName} ({$eDesig}) — ID: {$eCode}") ?>
                            </option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </select>
            </div>
            <div class="col-md-6">
                <select id="edMonthFilter" class="form-select ed-filter-select">
                    <?php foreach ($monthOptions as $mo): ?>
                        <option value="<?= esc($mo['value']) ?>" <?= ($mo['value'] === $defaultMonth) ? 'selected' : '' ?>>
                            <?= esc($mo['label']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>

    <!-- Row 1: 4 Summary Cards -->
    <div class="row g-3 mb-3">
        <!-- 1. Profile & Shift Card -->
        <div class="col-xl-3 col-md-6">
            <a href="<?= $selectedEmpId > 0 ? base_url('employee/profile/view/' . (int) $selectedEmpId) : base_url('empview') ?>" id="edProfCardLink" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" title="Open Employee Profile">
                <div>
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <img id="edProfAvatar" src="<?= esc(getDefaultProfileImage()) ?>" onerror="this.onerror=null;this.src='<?= esc(getDefaultProfileImage()) ?>';" class="ed-avatar-lg" alt="Avatar">
                            <div>
                                <div class="fw-bold" id="edProfName" style="font-size:15px;line-height:1.2;">-</div>
                                <div class="text-muted" id="edProfRoleDept" style="font-size:11.5px;">-</div>
                                <div class="mt-1" style="font-size:11px;">
                                    <span class="text-muted fw-semibold" id="edProfCode">EMP #-</span>
                                    <span class="ms-1 text-success fw-semibold"><i class="mdi mdi-map-marker"></i><span id="edProfBranch">-</span></span>
                                </div>
                            </div>
                        </div>
                        <span class="ed-status-badge" id="edProfStatus">ACTIVE</span>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="ed-soft-box h-100">
                                <div class="ed-kicker" style="font-size:9.5px;">STANDARD SHIFT</div>
                                <div class="fw-bold mt-1" id="edProfShiftTime" style="font-size:12px;line-height:1.25;">09:00 AM — 06:00 PM</div>
                                <div class="mt-1">
                                    <span class="badge bg-primary-subtle text-primary" style="font-size:9.5px;">DAY</span>
                                    <span class="text-muted" id="edProfShiftBadge" style="font-size:10px;">9 AM TO 6 PM</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ed-soft-box h-100">
                                <div class="ed-kicker" style="font-size:9.5px;">DEPLOYMENT MODE</div>
                                <div class="fw-bold mt-1" id="edProfDeploy" style="font-size:12.5px;">-</div>
                                <div class="text-muted mt-1" id="edProfDeployBranch" style="font-size:11px;">-</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="ed-soft-box">
                    <div class="ed-kicker mb-1" style="font-size:9.5px;">REPORTING MANAGER</div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="ed-mgr-initials" id="edMgrInitials">NA</span>
                        <div>
                            <div class="fw-bold" id="edMgrName" style="font-size:12px;">Not Assigned</div>
                            <div class="text-muted" id="edMgrDesig" style="font-size:10.5px;">-</div>
                        </div>
                    </div>
                </div>
            </a>
        </div>

        <!-- 2. Monthly Fulfillment / Shift Volume Quota -->
        <div class="col-xl-3 col-md-6">
            <a href="<?= base_url('view-calendar') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" title="Open Attendance Calendar">
                <div>
                    <div class="ed-kicker">MONTHLY FULFILLMENT</div>
                    <div class="ed-card-heading">Shift Volume Quota</div>
                </div>

                <div class="ed-ring-wrap">
                    <svg class="ed-ring-svg" viewBox="0 0 120 120">
                        <circle class="ed-ring-track" cx="60" cy="60" r="48"></circle>
                        <circle class="ed-ring-fill" id="edQuotaRing" cx="60" cy="60" r="48" stroke-dasharray="301.59" stroke-dashoffset="301.59"></circle>
                    </svg>
                    <div class="ed-ring-center">
                        <div class="fw-bold" id="edQuotaPct" style="font-size:22px;line-height:1;">0%</div>
                        <div class="text-muted" id="edQuotaStatus" style="font-size:11px;">in progress</div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:12px;">
                        <span class="text-muted">Required Hours:</span>
                        <span class="fw-bold" id="edQuotaReqHrs">0 hr</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size:12px;">
                        <span class="text-muted">Monthly Logged:</span>
                        <span class="fw-bold text-success" id="edQuotaLogged">00:00</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- 3. Attendance Summary / Day Summary -->
        <div class="col-xl-3 col-md-6">
            <a href="<?= base_url('attendence') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" title="Open Attendance">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="ed-kicker">ATTENDANCE SUMMARY</div>
                            <div class="ed-card-heading">Day Summary</div>
                        </div>
                        <i class="mdi mdi-calendar text-secondary fs-5"></i>
                    </div>

                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <div class="ed-soft-box">
                                <div class="ed-kicker" style="font-size:9.5px;">WORKING DAYS</div>
                                <div class="fw-bold mt-1" style="font-size:15px;"><span id="edSumWorking">0</span> <span class="fw-semibold" style="font-size:12px;">Days</span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ed-soft-box-green">
                                <div class="ed-kicker text-success" style="font-size:9.5px;">PRESENT DAYS</div>
                                <div class="fw-bold text-success mt-1" style="font-size:15px;"><span id="edSumPresent">0</span> <span class="fw-semibold" style="font-size:12px;">Days</span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ed-soft-box">
                                <div class="ed-kicker" style="font-size:9.5px;">ABSENT DAYS</div>
                                <div class="fw-bold mt-1" style="font-size:15px;"><span id="edSumAbsent">0</span> <span class="fw-semibold" style="font-size:12px;">Days</span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="ed-soft-box">
                                <div class="ed-kicker" style="font-size:9.5px;">EXTRA DAYS</div>
                                <div class="fw-bold mt-1" style="font-size:15px;"><span id="edSumExtra">0</span> <span class="fw-semibold" style="font-size:12px;">Days</span></div>
                            </div>
                        </div>
                    </div>

                    <div class="ed-soft-box-blue mb-2">
                        <div class="ed-kicker text-primary" style="font-size:9.5px;">WORK FROM HOME</div>
                        <div class="fw-bold text-primary mt-1" style="font-size:15px;"><span id="edSumWfh">0</span> <span class="fw-semibold" style="font-size:12px;">Days</span></div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-1" style="font-size:11.5px;">
                    <span class="text-success fw-semibold"><i class="mdi mdi-information me-1"></i><span id="edSumAbsentNote">0 absent day(s)</span></span>
                    <span class="fw-bold">Rate: <span id="edSumRate">0%</span></span>
                </div>
            </a>
        </div>

        <!-- 4. Surplus & Overtime / Surplus & Reconciliation -->
        <div class="col-xl-3 col-md-6">
            <a href="<?= base_url('view-calendar') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" title="Open Attendance Calendar">
                <div>
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <div class="ed-kicker">SURPLUS &amp; OVERTIME</div>
                            <div class="ed-card-heading">Surplus &amp; Reconciliation</div>
                        </div>
                        <i class="mdi mdi-clock-outline text-secondary fs-5"></i>
                    </div>

                    <div class="ed-soft-box-indigo mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:12px;">
                            <span class="text-muted">Extra Hours:</span>
                            <span class="fw-bold text-success" id="edSurplusExtra">0M</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-2" style="font-size:12px;">
                            <span class="text-muted">Remaining Hours:</span>
                            <span class="fw-bold" id="edSurplusRemaining">0H 00M</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center" style="font-size:12px;">
                            <span class="text-primary fw-semibold">Adjusted Remaining Hours:</span>
                            <span class="fw-bold text-primary text-end" id="edSurplusAdjusted">0H 00M</span>
                        </div>
                    </div>
                </div>

                <div>
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:12px;">
                        <span class="text-muted">Total Present Shift Time:</span>
                        <span class="fw-bold" id="edSurplusPresentTime">0M</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1" style="font-size:12px;">
                        <span class="text-muted">Unpaid Leave Hours:</span>
                        <span class="fw-bold" id="edSurplusUnpaidLeave">0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center" style="font-size:12px;">
                        <span class="text-muted">Paid Leave Hours:</span>
                        <span class="fw-bold" id="edSurplusPaidLeave">0</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <!-- Row 2: Monthly Regularization & Anomaly Signals + Attendance Calendar -->
    <div class="row g-3 mb-3">
        <!-- Regularization & Anomaly Signals -->
        <div class="col-xl-7 col-lg-7">
            <div class="ed-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="ed-card-heading" style="color:#0b5d46;">Monthly Regularization &amp; Anomaly Signals</div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="ed-mini-pill ed-pill-mint" id="edAuditHealthPill">Audit Health: Healthy</span>
                            <span class="ed-mini-pill ed-pill-teal" id="edRegRatePill">Reg. Rate: 100%</span>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <!-- 1. LATE IN -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="late" title="Click to highlight Late In days in Timeline">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="ed-kicker" style="font-size:9.5px;">LATE IN</span>
                                        <div class="text-muted" style="font-size:9px;">tap to locate</div>
                                    </div>
                                    <i class="mdi mdi-clock text-primary"></i>
                                </div>
                                <div class="my-1">
                                    <span class="fw-bold" style="font-size:15px;" id="sigLateDays">0</span>
                                    <span class="text-muted" style="font-size:11.5px;">Days</span>
                                    <div class="mt-1"><span class="ed-mini-pill ed-pill-mint" id="sigLateRate">Rate: 0.0%</span></div>
                                </div>
                                <div class="d-flex justify-content-between text-muted" style="font-size:10px;">
                                    <span class="text-success fw-semibold" id="sigLateMin">Total: ~0 Min</span>
                                    <span id="sigLateRatio">0/0 Days</span>
                                </div>
                            </div>
                        </div>

                        <!-- 2. EARLY OUT -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="early_out" title="Click to highlight Early Out days in Timeline">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="ed-kicker" style="font-size:9.5px;">EARLY OUT</span>
                                        <div class="text-muted" style="font-size:9px;">tap to locate</div>
                                    </div>
                                    <i class="mdi mdi-logout text-primary"></i>
                                </div>
                                <div class="my-1">
                                    <span class="fw-bold" style="font-size:15px;" id="sigEarlyDays">0</span>
                                    <span class="text-muted" style="font-size:11.5px;">Days</span>
                                    <div class="mt-1"><span class="ed-mini-pill ed-pill-mint" id="sigEarlyRate">Rate: 0.0%</span></div>
                                </div>
                                <div class="d-flex justify-content-between text-muted" style="font-size:10px;">
                                    <span class="text-success fw-semibold" id="sigEarlyMin">Total: ~0 Min</span>
                                    <span id="sigEarlyRatio">0/0 Days</span>
                                </div>
                            </div>
                        </div>

                        <!-- 3. SHORT / SANDWICH -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="sandwich" title="Click to highlight Sandwich / Short days">
                                <div class="d-flex justify-content-between align-items-start">
                                    <span class="ed-kicker" style="font-size:9.5px;">SHORT / SANDWICH</span>
                                    <i class="mdi mdi-account-alert text-secondary"></i>
                                </div>
                                <div class="my-2">
                                    <span class="fw-bold" style="font-size:15px;" id="sigShortDays">0</span>
                                    <span class="text-muted" style="font-size:11.5px;">Days</span>
                                </div>
                                <div class="text-success fw-semibold" style="font-size:10.5px;" id="sigShortNote">Nil deduction</div>
                            </div>
                        </div>

                        <!-- 4. WEEK OFFS -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="week_off" title="Click to highlight Week Off days in Timeline">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="ed-kicker" style="font-size:9.5px;">WEEK OFFS</span>
                                        <div class="text-muted" style="font-size:9px;">tap to locate</div>
                                    </div>
                                    <i class="mdi mdi-calendar-blank text-secondary"></i>
                                </div>
                                <div class="my-2">
                                    <span class="fw-bold" style="font-size:15px;" id="sigWoDays">0</span>
                                    <span class="text-muted" style="font-size:11.5px;">Days</span>
                                </div>
                                <div class="text-primary fw-semibold" style="font-size:10.5px;" id="sigWoNote">0 Roster offs</div>
                            </div>
                        </div>

                        <!-- 5. HOLIDAYS -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="holiday" title="Click to highlight Holidays in Timeline">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="ed-kicker" style="font-size:9.5px;">HOLIDAYS</span>
                                        <div class="text-muted" style="font-size:9px;">tap to locate</div>
                                    </div>
                                    <i class="mdi mdi-umbrella-outline text-secondary"></i>
                                </div>
                                <div class="my-2">
                                    <span class="fw-bold" style="font-size:15px;" id="sigHolDays">0</span>
                                    <span class="text-muted" style="font-size:11.5px;">Days</span>
                                </div>
                                <div class="text-success fw-semibold" style="font-size:10.5px;" id="sigHolNote">No holidays</div>
                            </div>
                        </div>

                        <!-- 6. LEAVES -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="leave" title="Click to highlight Leave days in Timeline">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="ed-kicker" style="font-size:9.5px;">LEAVES</span>
                                        <div class="text-muted" style="font-size:9px;">tap to locate</div>
                                    </div>
                                    <i class="mdi mdi-airplane text-primary"></i>
                                </div>
                                <div class="my-1">
                                    <span class="fw-bold" style="font-size:15px;" id="sigLeaveDays">0</span>
                                    <span class="text-muted" style="font-size:11.5px;">Days</span>
                                    <div class="mt-1 d-flex flex-column gap-1 align-items-start">
                                        <span class="ed-mini-pill ed-pill-mint" id="sigLeavePaid">Paid Leaves: 0</span>
                                        <span class="ed-mini-pill ed-pill-mint" id="sigLeaveRate">Rate: 0.0%</span>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between text-muted mt-1" style="font-size:10px;">
                                    <span class="text-success fw-semibold" id="sigLeaveHrs">Leave Hours: 0</span>
                                    <span id="sigLeaveRatio">0/0 Days</span>
                                </div>
                            </div>
                        </div>

                        <!-- 7. MISSING PUNCH-OUT -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="missing_out" title="Click to highlight Missing Punch-Out days">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="ed-kicker" style="font-size:9.5px;">MISSING PUNCH-OUT</span>
                                        <div class="text-muted" style="font-size:9px;">tap to locate</div>
                                    </div>
                                    <i class="mdi mdi-checkbox-marked text-primary"></i>
                                </div>
                                <div class="my-1">
                                    <span class="fw-bold" style="font-size:15px;" id="sigMissCount">0</span>
                                    <span class="text-muted" style="font-size:11.5px;">counts</span>
                                    <div class="mt-1"><span class="ed-mini-pill ed-pill-mint" id="sigMissRate">Rate: 0.0%</span></div>
                                </div>
                                <div class="d-flex justify-content-between text-muted" style="font-size:10px;">
                                    <span class="text-success fw-semibold" id="sigMissClosed">100% Closed</span>
                                    <span id="sigMissRatio">0/0 Punches</span>
                                </div>
                            </div>
                        </div>

                        <!-- 8. APPROVAL QUEUE -->
                        <div class="col-6 col-md-3">
                            <div class="ed-signal-box clickable" data-locate="pending" title="Click to highlight Pending requests in Timeline">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="ed-kicker" style="font-size:9.5px;">APPROVAL QUEUE</span>
                                        <div class="text-muted" style="font-size:9px;">tap to locate</div>
                                    </div>
                                    <i class="mdi mdi-format-list-bulleted-square text-primary"></i>
                                </div>
                                <div class="my-2">
                                    <span class="fw-bold text-success" style="font-size:15px;" id="sigQueuePending">0</span>
                                    <span class="text-success fw-semibold" style="font-size:12px;">Pending</span>
                                </div>
                                <div class="text-muted" style="font-size:10.5px;" id="sigQueueRejected">0 Rejected</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top" style="font-size:11.5px;">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <span class="fw-semibold"><i class="mdi mdi-check-circle text-success me-1"></i>Regularization compliance: <strong id="sigFooterCompliance">100%</strong></span>
                        <span class="text-muted">Avg Dwell: <strong id="sigFooterDwell">00:00</strong></span>
                        <span class="ed-mini-pill ed-pill-mint" id="sigFooterGrace">Grace Benchmark OK</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Calendar -->
        <div class="col-xl-5 col-lg-5">
            <div class="ed-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="ed-card-heading">Attendance Calendar</div>
                        <div class="btn-group btn-group-sm" role="group">
                            <button type="button" class="btn" id="edCalPrev" title="Previous Month" style="color:var(--hr-primary-text,#0b3d2e);border:1px solid #cbd5e1;background:#fff;">&lt;</button>
                            <button type="button" class="btn fw-semibold px-3" id="edCalTitle" disabled style="color:var(--hr-primary-text,#0b3d2e);border:1px solid #cbd5e1;background:#fff;opacity:1;">December 2026</button>
                            <button type="button" class="btn" id="edCalNext" title="Next Month" style="color:var(--hr-primary-text,#0b3d2e);border:1px solid #cbd5e1;background:#fff;">&gt;</button>
                        </div>
                    </div>

                    <div class="ed-cal-legend">
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#0d9488;"></span>Present</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#f97316;"></span>Holiday</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#64748b;"></span>Week Off</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#ef4444;"></span>Leave</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#8b5cf6;"></span>Present on WO</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#84cc16;"></span>Present on Holiday</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#f59e0b;"></span>Present (Half Day)</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#3b82f6;"></span>Work from home</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#eab308;"></span>Pending</span>
                        <span class="ed-cal-legend-item"><span class="ed-cal-dot" style="background:#dc2626;"></span>Sandwich</span>
                    </div>

                    <div class="ed-cal-grid mb-2" id="edCalGrid"></div>
                </div>

                <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                    <span class="ed-mini-pill ed-pill-slate" id="edCalTotalPill">Total: 31 Days</span>
                    <span class="ed-mini-pill ed-pill-slate" id="edCalWoPill">0 Week Off</span>
                    <span class="ed-mini-pill ed-pill-mint" id="edCalPresentPill">0 Present</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Row 3: Punch In / Punch Out Timeline Matrix -->
    <div class="ed-card p-3 mb-3" id="edTimelineSection">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <div class="ed-card-heading">Punch In / Punch Out Timeline Matrix</div>
                <span class="ed-mini-pill ed-pill-sky" id="edTlRangePill">Daily Field Trajectory (01–31 December)</span>
            </div>
            <div id="edTlFilterBanner" class="d-none align-items-center gap-2">
                <span class="ed-mini-pill ed-pill-teal" id="edTlFilterLabel">Filter active</span>
                <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size:11px;" id="edTlClearFilter">Clear Filter</button>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-3 mb-3 text-muted" style="font-size:11px;">
            <span><span class="d-inline-block rounded-1 me-1" style="width:9px;height:9px;background:#0d9488;"></span>Standard Hours</span>
            <span><span class="d-inline-block rounded-1 me-1" style="width:9px;height:9px;background:#8b5cf6;"></span>Approved Overtime (OT)</span>
            <span><span class="d-inline-block rounded-1 me-1" style="width:9px;height:9px;background:#ef4444;"></span>Short / Less Hours</span>
            <span><span class="d-inline-block rounded-1 me-1 border" style="width:9px;height:9px;background:#fee2e2;"></span>Sandwich Leave</span>
            <span><span class="d-inline-block rounded-1 me-1 border" style="width:9px;height:9px;border-style:dashed !important;"></span>Weekend / Day Off</span>
            <span class="ms-md-2"><i class="mdi mdi-eye-outline me-1"></i>FaceApp</span>
            <span><i class="mdi mdi-cellphone me-1"></i>Mobile App</span>
            <span><i class="mdi mdi-account-outline me-1"></i>Admin</span>
            <span><i class="mdi mdi-file-document-outline me-1"></i>Bulk Upload</span>
            <span><i class="mdi mdi-fingerprint me-1"></i>Biometric</span>
            <span><i class="mdi mdi-web me-1"></i>Web Portal</span>
        </div>

        <div class="ed-timeline-scroll">
            <div class="ed-timeline-table">
                <div class="ed-tl-header">
                    <div>DATE / STATUS</div>
                    <div class="ed-tl-hours">
                        <span>09:00</span><span>10:00</span><span>11:00</span><span>12:00</span><span>13:00</span><span>14:00</span><span>15:00</span><span>16:00</span><span>17:00</span><span>18:00</span><span>19:00</span><span>20:00</span><span>21:00+</span>
                    </div>
                    <div class="text-end">GROSS TIME</div>
                    <div class="text-end">PRODUCTIVE</div>
                    <div class="text-end">OVERTIME/SHORT</div>
                </div>
                <div id="edTimelineBody"></div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-2 mt-2 border-top">
            <span class="text-muted" id="edTlFooterInfo" style="font-size:11.5px;">Showing Days 1 to 8</span>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3" id="edTlToggleAll" style="font-size:11.5px;">Show All Days</button>
                <button type="button" class="btn btn-sm btn-outline-primary rounded-3" id="edTlExportCsv" style="font-size:11.5px;">Export Timeline CSV</button>
            </div>
        </div>
    </div>

    <!-- Row 4: Employee 360° Operations, Field & Financial Ledger -->
    <div class="ed-card p-3 mb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <div class="ed-card-heading">Employee 360° Operations, Field &amp; Financial Ledger</div>
                <div class="text-muted" style="font-size:11.5px;">Leave &bull; Claims &bull; Loans &bull; Salary &bull; Field Visits &bull; Orders &bull; Travel &bull; Penalties</div>
            </div>
            <span class="badge bg-light text-primary border px-3 py-2 rounded-pill" id="edLedgerCyclePill" style="font-size:11px;">December 2026 Audit Cycle</span>
        </div>

        <div class="row g-3">
            <!-- 1. Leave Requests -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= base_url('leaveview') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" style="background:#fcfdff;" title="Open Leaves">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold" style="font-size:13px;"><i class="mdi mdi-calendar-check text-primary me-1"></i>Leave Requests</span>
                            <span class="ed-mini-pill ed-pill-sky" id="edLedLeaveMonth">Dec 2026</span>
                        </div>
                        <div class="d-flex align-items-baseline justify-content-between mb-2">
                            <div>
                                <span class="fw-bold" id="edLedLeaveCount" style="font-size:22px;">0</span>
                                <span class="text-muted" style="font-size:11.5px;" id="edLedLeaveDays">(0.00 Days Taken)</span>
                            </div>
                            <span class="ed-mini-pill ed-pill-mint" id="edLedLeavePendPill">0 Pending (0.00 d)</span>
                        </div>
                        <div class="ed-progress-thin mb-3"><div class="bg-primary" id="edLedLeaveBar" style="width:0%;"></div></div>
                        <div class="ed-kicker mb-2" style="font-size:9.5px;">TAKEN LEAVE CATEGORY BREAKDOWN</div>
                        <div id="edLedLeaveBreakdown" class="small text-muted">
                            <div class="ed-soft-box text-center py-3" style="border-style:dashed;font-size:11px;">No leave taken in this cycle</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                        <span class="text-muted"><span class="ed-cal-dot me-1" style="background:#2563eb;"></span>Pending Planned Leave:</span>
                        <span class="fw-bold text-primary" id="edLedLeaveFooter">0 requests (0.00 days)</span>
                    </div>
                </a>
            </div>

            <!-- 2. Claim Expenses -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= base_url('expenses') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" style="background:#fcfdff;" title="Open Manage Expenses">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="ed-kicker text-dark"><i class="mdi mdi-receipt text-success me-1"></i>CLAIM EXPENSES</span>
                            <span class="ed-mini-pill ed-pill-mint">Claims Ledger</span>
                        </div>
                        <div class="mb-1">
                            <span class="fw-bold" style="font-size:20px;" id="edLedExpTotal">&#8377; 0.00</span>
                            <span class="ed-kicker ms-1" style="font-size:9.5px;">TOTAL CLAIMED</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" style="font-size:11px;">
                            <span class="text-success fw-semibold" id="edLedExpPaid">&#8377; 0.00 Paid</span>
                            <span class="text-primary fw-semibold" id="edLedExpUnpaid">&#8377; 0.00 Unpaid</span>
                        </div>
                        <div class="ed-progress-thin mb-3"><div class="bg-success" id="edLedExpBar" style="width:0%;"></div></div>
                        <div class="ed-kicker mb-2" style="font-size:9.5px;">ITEMIZED EXPENSE SPEND BREAKDOWN</div>
                        <div id="edLedExpBreakdown" class="small text-muted">
                            <div class="py-3 text-center" style="font-size:11px;">No claims in this cycle</div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                        <span class="text-success fw-semibold"><i class="mdi mdi-check-circle me-1"></i>Claim Audit:</span>
                        <span class="fw-bold text-success" id="edLedExpAudit">All Invoices Attached</span>
                    </div>
                </a>
            </div>

            <!-- 3. Loan EMI -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= base_url('payrollview') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" style="background:#fcfdff;" title="Open Manage Payroll">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="ed-kicker text-dark"><i class="mdi mdi-bank text-primary me-1"></i>LOAN EMI</span>
                            <span class="ed-mini-pill ed-pill-sky" id="edLedLoanBadge">No Active Loan</span>
                        </div>
                        <div class="d-flex align-items-center gap-1 flex-wrap mb-1">
                            <span class="fw-bold" style="font-size:20px;" id="edLedLoanSanctioned">&#8377; 0.00</span>
                            <span class="ed-mini-pill ed-pill-slate">SANCTIONED</span>
                            <span class="ed-mini-pill ed-pill-mint" id="edLedLoanCount">0 Active Loans</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" style="font-size:11px;">
                            <span class="text-muted" id="edLedLoanEmi">EMI: &#8377; 0.00</span>
                            <span class="text-primary fw-semibold" id="edLedLoanOnTime">0% On-Time</span>
                        </div>
                        <div class="ed-progress-thin mb-2"><div class="bg-primary" style="width:0%;"></div></div>
                        <div class="ed-kicker mb-2" style="font-size:9.5px;">REPAYMENT SCHEDULE &amp; TENURE</div>
                        <div class="row g-2">
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Tenure Status</div><div class="fw-bold" style="font-size:11.5px;" id="edLedLoanTenure">EMI 0 of 0</div></div></div>
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Outstanding Bal</div><div class="fw-bold text-primary" style="font-size:11.5px;" id="edLedLoanBal">&#8377; 0.00</div></div></div>
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Principal Paid</div><div class="fw-bold text-success" style="font-size:11.5px;" id="edLedLoanPaid">&#8377; 0.00</div></div></div>
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Interest Rate</div><div class="fw-bold" style="font-size:11.5px;" id="edLedLoanRate">0.0% (Company)</div></div></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                        <span class="text-success fw-semibold"><i class="mdi mdi-check-circle me-1"></i>Payroll Status:</span>
                        <span class="fw-bold text-success" id="edLedLoanPayroll">Autodeduct Clean</span>
                    </div>
                </a>
            </div>

            <!-- 4. Advance Expense & Salary -->
            <div class="col-xl-3 col-md-6">
                <a href="<?= base_url('payrollview') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" style="background:#fcfdff;" title="Open Manage Payroll">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="ed-kicker text-dark"><i class="mdi mdi-wallet text-success me-1"></i>ADVANCE EXPENSE &amp; SALARY</span>
                        </div>
                        <div class="mb-1">
                            <span class="fw-bold" style="font-size:20px;" id="edLedAdvTotal">&#8377; 0.00</span>
                            <span class="ed-kicker ms-1" style="font-size:9.5px;">TOTAL IMPREST</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1" style="font-size:11px;">
                            <span class="text-success fw-semibold" id="edLedAdvRec">Recovered: &#8377; 0.00</span>
                            <span class="text-muted fw-semibold" id="edLedAdvBal">Bal: &#8377; 0.00</span>
                        </div>
                        <div class="ed-progress-thin mb-2"><div class="bg-info" style="width:0%;"></div></div>
                        <div class="ed-kicker mb-2" style="font-size:9.5px;">IMPREST ADVANCE LEDGER BREAKDOWN</div>
                        <div class="row g-2">
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Advance Salary</div><div class="fw-bold" style="font-size:11.5px;">&#8377; 0.00</div></div></div>
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Advance Expense Taken</div><div class="fw-bold" style="font-size:11.5px;">&#8377; 0.00</div></div></div>
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Advance Salary Recovery</div><div class="fw-bold text-success" style="font-size:11.5px;">&#8377; 0.00</div></div></div>
                            <div class="col-6"><div class="ed-ledger-tile"><div class="text-muted" style="font-size:10px;">Return Advance Expense</div><div class="fw-bold text-success" style="font-size:11.5px;">&#8377; 0.00</div></div></div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top" style="font-size:11px;">
                        <span class="text-success fw-semibold"><i class="mdi mdi-bank-transfer me-1"></i>Disbursed Via:</span>
                        <span class="fw-bold text-muted" id="edLedAdvVia">-</span>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Row 5: Field Visits, Orders & Travel Telematics + Compliance & Penalties -->
    <div class="row g-3 mb-3">
        <!-- Field Visits, Orders & Travel Telematics -->
        <div class="col-xl-8 col-lg-7">
            <div class="ed-card p-3 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div class="ed-card-heading"><i class="mdi mdi-map-marker text-primary me-1"></i>Field Visits, Orders &amp; Travel Telematics</div>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="ed-mini-pill ed-pill-mint" id="edTelStrikePill">0.0% Strike Rate</span>
                            <span class="ed-mini-pill ed-pill-sky">GPS &amp; Ticket Verified</span>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <!-- Field Execution & Demand -->
                        <div class="col-md-6">
                            <div class="ed-soft-box h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="ed-kicker" style="font-size:9.5px;"><i class="mdi mdi-radar me-1"></i>FIELD EXECUTION &amp; DEMAND</span>
                                        <span class="text-success fw-bold" style="font-size:11px;" id="edTelInRangeTxt">0 (0.0%) In-Range</span>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-6">
                                            <div class="bg-white border rounded-3 p-2">
                                                <div class="text-muted" style="font-size:10.5px;">Field Visits</div>
                                                <div class="fw-bold text-primary" style="font-size:15px;" id="edTelVisits">0 pts</div>
                                                <div class="text-muted" style="font-size:10px;">In Range: <span class="text-success fw-bold" id="edTelIn">0</span> &nbsp;Out: <span class="text-danger fw-bold" id="edTelOut">0</span></div>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="bg-white border rounded-3 p-2">
                                                <div class="text-muted" style="font-size:10.5px;">Orders Taken</div>
                                                <div class="fw-bold text-primary" style="font-size:15px;">0 deals</div>
                                                <div class="text-muted" style="font-size:10px;">&#8377; 0.00 &nbsp;0 / 0 Deals</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center pt-1" style="font-size:11px;">
                                    <span class="text-success fw-semibold"><i class="mdi mdi-check-circle me-1"></i>Total Order Value: &#8377; 0.00</span>
                                    <span class="ed-mini-pill ed-pill-mint" id="edTelTerritory">No Territory Beat</span>
                                </div>
                            </div>
                        </div>

                        <!-- Multi-Modal Telematics -->
                        <div class="col-md-6">
                            <div class="ed-soft-box h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="ed-kicker" style="font-size:9.5px;"><i class="mdi mdi-routes me-1"></i>MULTI-MODAL TELEMATICS</span>
                                    <span class="text-success fw-bold" style="font-size:11px;">0.0 KM (GPS)</span>
                                </div>
                                <div class="d-flex justify-content-between align-items-baseline mb-2">
                                    <div><span class="fw-bold" style="font-size:18px;">0.0</span> <span class="text-muted" style="font-size:11.5px;">Total Kilometers</span></div>
                                    <span class="text-success fw-semibold" style="font-size:11px;">+0.0 KM Odo Delta</span>
                                </div>
                                <div class="row g-2 mb-2">
                                    <div class="col-6"><div class="bg-white border rounded-3 p-2"><div class="fw-semibold" style="font-size:11px;"><i class="mdi mdi-motorbike text-success me-1"></i>Bike <strong>0.0</strong> <span class="text-muted">km (0%)</span></div><div class="text-muted" style="font-size:10px;">Odometer: 0.0 km</div></div></div>
                                    <div class="col-6"><div class="bg-white border rounded-3 p-2"><div class="fw-semibold" style="font-size:11px;"><i class="mdi mdi-car text-primary me-1"></i>Car <strong>0.0</strong> <span class="text-muted">km (0%)</span></div><div class="text-muted" style="font-size:10px;">Odometer: 0.0 km</div></div></div>
                                    <div class="col-6"><div class="bg-white border rounded-3 p-2"><div class="fw-semibold" style="font-size:11px;"><i class="mdi mdi-train text-success me-1"></i>Train <strong>0.0</strong> <span class="text-muted">km (0%)</span></div><div class="text-muted" style="font-size:10px;">Odometer: 0.0 km</div></div></div>
                                    <div class="col-6"><div class="bg-white border rounded-3 p-2"><div class="fw-semibold" style="font-size:11px;"><i class="mdi mdi-airplane text-warning me-1"></i>Flight <strong>0.0</strong> <span class="text-muted">km (0%)</span></div><div class="text-muted" style="font-size:10px;">Odometer: 0.0 km</div></div></div>
                                </div>
                                <div class="bg-white border rounded-3 p-2">
                                    <div class="ed-kicker" style="font-size:9.5px;">ODOMETER LOGGED</div>
                                    <div class="fw-bold" style="font-size:12px;">0.0 Kilometers</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center pt-2 border-top" style="font-size:11px;">
                    <span class="text-success fw-semibold"><i class="mdi mdi-shield-check me-1"></i>Transit Verification Status: +0.0 KM Odo Delta &amp; E-Tickets Validated</span>
                    <span class="text-primary fw-semibold">Total Geofenced Punches: <strong id="edTelGeofenced">0 / 0</strong></span>
                </div>
            </div>
        </div>

        <!-- Compliance & Penalties -->
        <div class="col-xl-4 col-lg-5">
            <a href="<?= base_url('payrollview') ?>" class="ed-card ed-card-link p-3 h-100 d-flex flex-column justify-content-between" title="Open Manage Payroll">
                <div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div class="ed-card-heading"><i class="mdi mdi-scale-balance text-warning me-1"></i>Compliance &amp; Penalties</div>
                        <div class="d-flex gap-1">
                            <span class="ed-mini-pill ed-pill-sky">Matrix Audited</span>
                            <span class="ed-mini-pill ed-pill-amber" id="edCompMonthPill">Dec Adjusted</span>
                        </div>
                    </div>

                    <div class="mb-1">
                        <span class="fw-bold" style="font-size:21px;color:#b45309;" id="edCompTotal">&#8377; 0.00</span>
                    </div>
                    <div class="ed-kicker mb-1" style="font-size:9.5px;">TOTAL DEDUCTED</div>
                    <div class="text-muted mb-2" style="font-size:11.5px;">Deducted via payroll rule engine across operational criteria.</div>

                    <div class="d-flex justify-content-between mb-2" style="font-size:11.5px;">
                        <span class="text-success fw-semibold" id="edCompPaid">&#8377; 0.00 Paid</span>
                        <span class="text-danger fw-semibold" id="edCompUnpaid">&#8377; 0.00 Unpaid</span>
                    </div>
                    <div class="mb-3">
                        <span class="ed-mini-pill ed-pill-amber" id="edCompBreaches">0 Breaches</span>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="ed-kicker" style="font-size:9.5px;">APPLIED PENALTY CATEGORIES</span>
                        <span class="ed-mini-pill ed-pill-amber" id="edCompAppliedCount">0 APPLIED</span>
                    </div>

                    <div id="edCompCategories" class="small">
                        <div class="ed-soft-box d-flex justify-content-between align-items-center" style="font-size:11.5px;">
                            <span class="fw-semibold">No penalties in this cycle</span>
                            <span class="text-muted">0 occ &nbsp; -</span>
                        </div>
                    </div>
                </div>

                <div class="pt-2 mt-3 border-top" style="font-size:11px;">
                    <span class="text-success fw-semibold"><i class="mdi mdi-check-circle me-1"></i>Disciplinary Status: <strong id="edCompFlags">0 Active Flags</strong></span>
                </div>
            </a>
        </div>
    </div>

    <!-- Row 6: 2 Bottom Charts -->
    <div class="row g-3 mb-2">
        <div class="col-lg-6">
            <div class="ed-card p-3">
                <div class="ed-kicker mb-2">PRODUCTIVE VS BREAK HOURS</div>
                <div style="height:230px;"><canvas id="edProdBreakChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="ed-card p-3">
                <div class="ed-kicker mb-2">STANDARD WORK VS OVERTIME (OT)</div>
                <div style="height:230px;"><canvas id="edWorkOtChart"></canvas></div>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};
    const defaultAvatar = <?= json_encode(getDefaultProfileImage()) ?>;

    let prodBreakChart = null;
    let workOtChart = null;
    let currentData = null;
    let showAllDays = false;
    let activeLocateFlag = '';

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function fmtInr(v) {
        const n = Number(v || 0);
        return '₹ ' + n.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }

    function setText(id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    }

    function sourceIcon(key) {
        const map = {
            face: 'mdi-eye-outline',
            mobile: 'mdi-cellphone',
            admin: 'mdi-account-outline',
            bulk: 'mdi-file-document-outline',
            biometric: 'mdi-fingerprint',
            web: 'mdi-web'
        };
        return map[key] || 'mdi-web';
    }

    function statusBadgeClass(st) {
        const map = {
            present: 'ed-pill-mint',
            present_wo: 'ed-pill-purple',
            present_holiday: 'ed-pill-mint',
            half_day: 'ed-pill-amber',
            wfh: 'ed-pill-sky',
            holiday: 'ed-pill-amber',
            week_off: 'ed-pill-slate',
            leave: 'ed-pill-rose',
            pending: 'ed-pill-amber',
            sandwich: 'ed-pill-rose',
            absent: 'ed-pill-rose',
            future: 'ed-pill-slate'
        };
        return map[st] || 'ed-pill-slate';
    }

    function renderCalendar(cal, monthLabel) {
        setText('edCalTitle', monthLabel);
        const grid = document.getElementById('edCalGrid');
        const headers = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        let html = headers.map(h => `<div class="ed-cal-head"><span class="d-none d-sm-inline">${h}</span><span class="d-inline d-sm-none">${h.slice(0, 3)}</span></div>`).join('');

        const pad = Math.max(0, (cal.first_weekday || 1) - 1);
        for (let i = 0; i < pad; i++) {
            html += `<div class="ed-cal-cell empty"></div>`;
        }

        (cal.days || []).forEach(d => {
            const tip = [
                `${d.date} (${d.weekday}) — ${d.label}`,
                d.check_in ? `In: ${d.check_in}` : '',
                d.check_out ? `Out: ${d.check_out}` : '',
                d.holiday_name ? `Holiday: ${d.holiday_name}` : '',
                d.leave_reason ? `Leave: ${d.leave_reason}` : ''
            ].filter(Boolean).join(' | ');
            html += `
                <div class="ed-cal-cell st-${esc(d.status)}" data-day="${d.day}" title="${esc(tip)}">
                    <span>${d.day}</span>
                    ${d.status === 'week_off' ? '<span class="ed-cal-dot mt-1" style="background:#64748b;width:5px;height:5px;"></span>' : ''}
                </div>`;
        });
        grid.innerHTML = html;

        grid.querySelectorAll('.ed-cal-cell[data-day]').forEach(cell => {
            cell.addEventListener('click', () => {
                const dayNum = parseInt(cell.dataset.day, 10);
                showAllDays = true;
                activeLocateFlag = '';
                renderTimeline(currentData ? currentData.timeline : [], dayNum);
                const target = document.querySelector(`.ed-tl-row[data-day="${dayNum}"]`);
                if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            });
        });

        setText('edCalTotalPill', `Total: ${cal.total_days || 0} Days`);
        setText('edCalWoPill', `${cal.week_off_days || 0} Week Off`);
        setText('edCalPresentPill', `${cal.present_days || 0} Present`);
    }

    function renderTimeline(rows, focusDay = 0) {
        const body = document.getElementById('edTimelineBody');
        const banner = document.getElementById('edTlFilterBanner');
        const toggleBtn = document.getElementById('edTlToggleAll');

        let filtered = rows || [];
        if (activeLocateFlag) {
            filtered = filtered.filter(r => Array.isArray(r.flags) && r.flags.includes(activeLocateFlag));
            banner.classList.remove('d-none');
            banner.classList.add('d-flex');
            setText('edTlFilterLabel', `Showing: ${activeLocateFlag.replace('_', ' ').toUpperCase()} (${filtered.length})`);
        } else {
            banner.classList.add('d-none');
            banner.classList.remove('d-flex');
        }

        const totalCount = filtered.length;
        const limit = (showAllDays || activeLocateFlag) ? totalCount : Math.min(8, totalCount);
        const visible = filtered.slice(0, limit);

        if (!visible.length) {
            body.innerHTML = `<div class="text-center text-muted py-4 small">No matching timeline entries for this selection.</div>`;
        } else {
            body.innerHTML = visible.map(r => {
                const isHl = focusDay > 0 && r.day === focusDay;
                let trackInner = '';
                if (r.is_present && r.bar_width_pct > 0) {
                    const tip = `${r.check_in || '-'} to ${r.check_out || 'Open'} (${r.source_label}) | Prod: ${r.productive_fmt}`;
                    trackInner = `
                        <div class="ed-tl-bar" style="left:${r.bar_start_pct}%;width:${r.bar_width_pct}%;" title="${esc(tip)}">
                            <div class="ed-tl-seg-std ${r.is_short ? 'is-short' : ''}" style="width:${r.std_pct}%;">
                                <i class="mdi ${sourceIcon(r.source_key)} me-1"></i>
                                <span>${esc(r.check_in || '')}${r.check_out ? ' – ' + esc(r.check_out) : ' (Open)'}</span>
                            </div>
                            ${r.ot_pct > 0 ? `<div class="ed-tl-seg-ot" style="width:${r.ot_pct}%;"></div>` : ''}
                        </div>`;
                } else {
                    let msg = r.status_label || 'Absent';
                    if (r.status === 'week_off') msg = 'Scheduled Week Off';
                    else if (r.status === 'holiday' && r.holiday_name) msg = `Holiday: ${r.holiday_name}`;
                    else if (r.status === 'leave' && r.leave_name) msg = `Approved Leave (${r.leave_name})`;
                    trackInner = `<span class="ed-tl-empty-text">${esc(msg)}</span>`;
                }

                const otColor = r.ot_short_type === 'ot' ? 'color:#6d28d9;' : (r.ot_short_type === 'short' ? 'color:#dc2626;' : '');
                return `
                    <div class="ed-tl-row ${isHl ? 'highlighted' : ''}" data-day="${r.day}">
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold" style="font-size:12px;">${esc(r.day_padded)} ${esc(r.weekday)}</span>
                            <span class="ed-mini-pill ${statusBadgeClass(r.status)}">${esc(r.status_label)}</span>
                        </div>
                        <div class="ed-tl-track ${r.is_present ? 'has-bar' : ''}">${trackInner}</div>
                        <div class="ed-tl-num">${esc(r.gross_fmt)}</div>
                        <div class="ed-tl-num">${esc(r.productive_fmt)}</div>
                        <div class="ed-tl-num" style="${otColor}">${esc(r.ot_short_fmt)}</div>
                    </div>`;
            }).join('');
        }

        const mLabel = currentData ? currentData.month_label : '';
        if (activeLocateFlag) {
            setText('edTlFooterInfo', `Filtered view: ${visible.length} matching day(s) in ${mLabel}`);
            toggleBtn.style.display = 'none';
        } else {
            toggleBtn.style.display = totalCount > 8 ? 'inline-block' : 'none';
            toggleBtn.textContent = showAllDays ? 'Show Compact (8 Days)' : `Show All ${totalCount} Days`;
            setText('edTlFooterInfo', showAllDays
                ? `Showing all ${totalCount} days of ${mLabel}`
                : `Showing Days 1 to ${visible.length} of ${totalCount} ${mLabel}`);
        }
    }

    function renderCharts(charts) {
        const labels = charts.labels || [];
        const ctx1 = document.getElementById('edProdBreakChart');
        if (prodBreakChart) prodBreakChart.destroy();
        prodBreakChart = new Chart(ctx1, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'Productive Hours', data: charts.productive_hours || [], backgroundColor: '#0d9488', borderRadius: 4 },
                    { label: 'Break Hours', data: charts.break_hours || [], backgroundColor: '#f59e0b', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { boxWidth: 10, font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, suggestedMax: 5, ticks: { callback: v => v + 'h', font: { size: 10 } } },
                    x: { ticks: { font: { size: 10 } } }
                }
            }
        });

        const ctx2 = document.getElementById('edWorkOtChart');
        if (workOtChart) workOtChart.destroy();
        workOtChart = new Chart(ctx2, {
            type: 'bar',
            data: {
                labels,
                datasets: [
                    { label: 'Standard Work', data: charts.standard_hours || [], backgroundColor: '#2563eb', borderRadius: 4 },
                    { label: 'Overtime (OT)', data: charts.overtime_hours || [], backgroundColor: '#8b5cf6', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top', labels: { boxWidth: 10, font: { size: 11 } } } },
                scales: {
                    y: { beginAtZero: true, suggestedMax: 5, ticks: { callback: v => v + 'h', font: { size: 10 } } },
                    x: { ticks: { font: { size: 10 } } }
                }
            }
        });
    }

    async function loadDashboard() {
        const empId = document.getElementById('edEmpFilter').value;
        const month = document.getElementById('edMonthFilter').value;
        const params = new URLSearchParams({ employee_id: empId, month: month });
        const apiUrl = '/api/employee-dashboard/data?' + params.toString();

        let json = null;
        try {
            let res = await fetch(apiUrl, { headers: authHeaders, credentials: 'same-origin' });
            let ctype = (res.headers.get('content-type') || '').toLowerCase();
            if ((!res.ok || !ctype.includes('application/json')) && token) {
                res = await fetch(apiUrl, { credentials: 'same-origin' });
                ctype = (res.headers.get('content-type') || '').toLowerCase();
            }
            if (res.ok && ctype.includes('application/json')) {
                json = await res.json();
            }
        } catch (err) {
            console.error('Employee dashboard fetch error:', err);
        }
        if (!json || !json.status || !json.data) return;

        const d = json.data;
        currentData = d;

        const profLink = document.getElementById('edProfCardLink');
        if (profLink && empId) {
            profLink.setAttribute('href', '<?= base_url('employee/profile/view/') ?>' + encodeURIComponent(empId));
        }

        setText('edHeaderMonth', d.month_label);
        setText('edHeaderShift', d.shift_label);

        // Profile
        const p = d.profile;
        const av = document.getElementById('edProfAvatar');
        av.src = p.avatar || defaultAvatar;
        setText('edProfName', p.name);
        setText('edProfRoleDept', `${p.designation} • ${p.department}`);
        setText('edProfCode', `EMP #${p.emp_code}`);
        setText('edProfBranch', p.branch_name);
        setText('edProfStatus', p.live_status);
        setText('edProfShiftTime', `${p.shift_start} — ${p.shift_end}`);
        setText('edProfShiftBadge', p.shift_badge);
        setText('edProfDeploy', p.deployment_mode);
        setText('edProfDeployBranch', p.branch_name);
        setText('edMgrInitials', (p.manager && p.manager.initials) || 'NA');
        setText('edMgrName', (p.manager && p.manager.name) || 'Not Assigned');
        setText('edMgrDesig', (p.manager && p.manager.designation) || '-');

        // Quota Ring
        const q = d.quota;
        const pct = Math.max(0, Math.min(100, Number(q.completion_pct || 0)));
        const circumference = 301.59;
        document.getElementById('edQuotaRing').style.strokeDashoffset = circumference - (circumference * pct / 100);
        setText('edQuotaPct', pct + '%');
        setText('edQuotaStatus', q.status_label);
        setText('edQuotaReqHrs', `${q.required_hours} hr`);
        setText('edQuotaLogged', q.logged_hhmm);

        // Day Summary
        const ds = d.day_summary;
        setText('edSumWorking', ds.working_days);
        setText('edSumPresent', ds.present_days);
        setText('edSumAbsent', ds.absent_days);
        setText('edSumExtra', ds.extra_days);
        setText('edSumWfh', ds.wfh_days);
        setText('edSumAbsentNote', `${ds.absent_days} absent day(s)`);
        setText('edSumRate', `${ds.attendance_rate}%`);

        // Surplus & Reconciliation
        const sp = d.surplus;
        setText('edSurplusExtra', sp.extra_fmt);
        setText('edSurplusRemaining', sp.remaining_fmt);
        setText('edSurplusAdjusted', sp.adjusted_remaining_fmt);
        setText('edSurplusPresentTime', sp.total_present_fmt);
        setText('edSurplusUnpaidLeave', sp.unpaid_leave_hours);
        setText('edSurplusPaidLeave', sp.paid_leave_hours);

        // Signals
        const sg = d.signals;
        setText('edAuditHealthPill', `Audit Health: ${sg.audit_health}`);
        setText('edRegRatePill', `Reg. Rate: ${sg.reg_rate}%`);
        setText('sigLateDays', sg.late_in.days);
        setText('sigLateRate', `Rate: ${sg.late_in.rate}%`);
        setText('sigLateMin', `Total: ~${sg.late_in.minutes} Minutes`);
        setText('sigLateRatio', `${sg.late_in.days}/${sg.late_in.base} Days`);
        setText('sigEarlyDays', sg.early_out.days);
        setText('sigEarlyRate', `Rate: ${sg.early_out.rate}%`);
        setText('sigEarlyMin', `Total: ~${sg.early_out.minutes} Minutes`);
        setText('sigEarlyRatio', `${sg.early_out.days}/${sg.early_out.base} Days`);
        setText('sigShortDays', sg.short_sandwich.days);
        setText('sigShortNote', sg.short_sandwich.days > 0
            ? `${sg.short_sandwich.sandwich} Sandwich / ${sg.short_sandwich.short} Short`
            : 'Nil deduction');
        setText('sigWoDays', sg.week_offs.days);
        setText('sigWoNote', `${sg.week_offs.days} Roster offs`);
        setText('sigHolDays', sg.holidays.days);
        setText('sigHolNote', sg.holidays.days > 0 ? sg.holidays.titles.slice(0, 2).join(', ') : 'No holidays');
        setText('sigLeaveDays', sg.leaves.days);
        setText('sigLeavePaid', `Paid Leaves: ${sg.leaves.paid_days}`);
        setText('sigLeaveRate', `Rate: ${sg.leaves.rate}%`);
        setText('sigLeaveHrs', `Leave Hours: ${sg.leaves.hours}`);
        setText('sigLeaveRatio', `${sg.leaves.days}/${sg.leaves.base} Days`);
        setText('sigMissCount', sg.missing_punch_out.count);
        setText('sigMissRate', `Rate: ${sg.missing_punch_out.rate}%`);
        setText('sigMissClosed', `${sg.missing_punch_out.closed_pct}% Closed`);
        setText('sigMissRatio', `${sg.missing_punch_out.count}/${sg.missing_punch_out.total_punches} Punches`);
        setText('sigQueuePending', sg.approval_queue.pending);
        setText('sigQueueRejected', `${sg.approval_queue.rejected} Rejected`);
        setText('sigFooterCompliance', `${sg.reg_rate}%`);
        setText('sigFooterDwell', sg.avg_dwell_hhmm);
        setText('sigFooterGrace', sg.grace_ok ? 'Grace Benchmark OK' : `Grace Exceeded (>${sg.grace_minutes}m)`);

        // Calendar & Timeline
        renderCalendar(d.calendar, d.month_label);
        setText('edTlRangePill', `Daily Field Trajectory (01–${d.calendar.total_days} ${d.month_label.split(' ')[0]})`);
        renderTimeline(d.timeline);

        // Ledger
        setText('edLedgerCyclePill', `${d.month_label} Audit Cycle`);
        const ll = d.ledger.leaves;
        setText('edLedLeaveMonth', d.month_short);
        setText('edLedLeaveCount', ll.taken_count);
        setText('edLedLeaveDays', `(${ll.taken_days.toFixed(2)} Days Taken)`);
        setText('edLedLeavePendPill', `${ll.pending_count} Pending (${ll.pending_days.toFixed(2)} d)`);
        setText('edLedLeaveFooter', `${ll.pending_count} requests (${ll.pending_days.toFixed(2)} days)`);
        const lbBarPct = Math.min(100, ll.taken_days * 10);
        document.getElementById('edLedLeaveBar').style.width = lbBarPct + '%';

        const lbContainer = document.getElementById('edLedLeaveBreakdown');
        let lbItems = (ll.breakdown || []).map(b =>
            `<div class="d-flex justify-content-between py-1 border-bottom" style="font-size:11.5px;"><span>${esc(b.type)}</span><strong>${b.days} d</strong></div>`
        );
        if (ll.comp_off && (ll.comp_off.earned > 0 || ll.comp_off.used > 0 || ll.comp_off.remaining > 0)) {
            lbItems.push(`<div class="d-flex justify-content-between py-1" style="font-size:11.5px;"><span>Monthly Comp-Off Bal</span><strong>${ll.comp_off.remaining} d</strong></div>`);
        }
        lbContainer.innerHTML = lbItems.length
            ? lbItems.join('')
            : `<div class="ed-soft-box text-center py-3" style="border-style:dashed;font-size:11px;">No leave taken in this cycle</div>`;

        const le = d.ledger.expenses;
        setText('edLedExpTotal', fmtInr(le.total_claimed));
        setText('edLedExpPaid', `${fmtInr(le.paid_amount)} Paid`);
        setText('edLedExpUnpaid', `${fmtInr(le.unpaid_amount)} Unpaid`);
        document.getElementById('edLedExpBar').style.width = (le.total_claimed > 0 ? Math.min(100, (le.paid_amount / le.total_claimed) * 100) : 0) + '%';
        setText('edLedExpAudit', le.missing_invoices > 0 ? `${le.missing_invoices} Missing Invoice(s)` : 'All Invoices Attached');
        const expContainer = document.getElementById('edLedExpBreakdown');
        expContainer.innerHTML = (le.items && le.items.length)
            ? le.items.slice(0, 4).map(it =>
                `<div class="d-flex justify-content-between align-items-center py-1 border-bottom" style="font-size:11px;">
                    <span class="text-truncate" style="max-width:140px;" title="${esc(it.title)}">${esc(it.title)}</span>
                    <strong>${fmtInr(it.amount)}</strong>
                </div>`
              ).join('')
            : `<div class="py-3 text-center" style="font-size:11px;">No claims in this cycle</div>`;

        const lloan = d.ledger.loans;
        setText('edLedLoanSanctioned', fmtInr(lloan.sanctioned));
        setText('edLedLoanCount', `${lloan.active_count} Active Loans`);
        setText('edLedLoanEmi', `${d.compliance.month_short} EMI: ${fmtInr(lloan.monthly_emi)}`);
        setText('edLedLoanOnTime', `${lloan.on_time_pct}% On-Time`);
        setText('edLedLoanTenure', lloan.tenure_text);
        setText('edLedLoanBal', fmtInr(lloan.outstanding_bal));
        setText('edLedLoanPaid', fmtInr(lloan.principal_paid));
        setText('edLedLoanRate', lloan.interest_rate);
        setText('edLedLoanPayroll', lloan.payroll_status);

        const ladv = d.ledger.advance;
        setText('edLedAdvTotal', fmtInr(ladv.total_imprest));
        setText('edLedAdvRec', `Recovered: ${fmtInr(ladv.recovered)}`);
        setText('edLedAdvBal', `Bal: ${fmtInr(ladv.balance)}`);
        setText('edLedAdvVia', ladv.disbursed_via || '-');

        // Telematics
        const tel = d.telematics;
        setText('edTelStrikePill', `${tel.strike_rate}% Strike Rate`);
        setText('edTelInRangeTxt', `${tel.in_range_count} (${tel.strike_rate}%) In-Range`);
        setText('edTelVisits', `${tel.total_punches} pts`);
        setText('edTelIn', tel.in_range_count);
        setText('edTelOut', tel.out_of_range);
        setText('edTelTerritory', tel.territory || 'No Territory Beat');
        setText('edTelGeofenced', `${tel.geofenced_punches} / ${tel.total_punches}`);

        // Compliance
        const cp = d.compliance;
        setText('edCompMonthPill', `${cp.month_short} Adjusted`);
        setText('edCompTotal', fmtInr(cp.total_deducted));
        setText('edCompPaid', `${fmtInr(cp.paid_deducted)} Paid`);
        setText('edCompUnpaid', `${fmtInr(cp.unpaid_deducted)} Unpaid`);
        setText('edCompBreaches', `${cp.breaches} Breaches`);
        setText('edCompAppliedCount', `${cp.applied_count} APPLIED`);
        setText('edCompFlags', `${cp.active_flags} Active Flags`);

        const compEl = document.getElementById('edCompCategories');
        compEl.innerHTML = (cp.categories && cp.categories.length)
            ? cp.categories.map(c => `
                <div class="ed-soft-box d-flex justify-content-between align-items-center mb-1" style="font-size:11.5px;">
                    <span class="fw-semibold">${esc(c.label)}</span>
                    <strong class="text-danger">${fmtInr(c.amount)}</strong>
                </div>`).join('')
            : `<div class="ed-soft-box d-flex justify-content-between align-items-center" style="font-size:11.5px;">
                    <span class="fw-semibold">No penalties in this cycle</span>
                    <span class="text-muted">0 occ &nbsp; -</span>
               </div>`;

        renderCharts(d.charts);
    }

    function shiftMonth(delta) {
        const sel = document.getElementById('edMonthFilter');
        const cur = sel.value;
        const [y, m] = cur.split('-').map(Number);
        const dt = new Date(y, (m - 1) + delta, 1);
        const nextVal = dt.getFullYear() + '-' + String(dt.getMonth() + 1).padStart(2, '0');
        let opt = Array.from(sel.options).find(o => o.value === nextVal);
        if (!opt) {
            opt = document.createElement('option');
            opt.value = nextVal;
            opt.textContent = dt.toLocaleString('en-US', { month: 'long', year: 'numeric' });
            sel.appendChild(opt);
        }
        sel.value = nextVal;
        if (typeof sel._korviaRefreshSelect === 'function') {
            sel._korviaRefreshSelect();
        }
        activeLocateFlag = '';
        loadDashboard();
    }

    if (typeof window.enhanceKorviaSelect === 'function') {
        window.enhanceKorviaSelect('.ed-filter-card select');
    }

    document.getElementById('edEmpFilter').addEventListener('change', () => {
        activeLocateFlag = '';
        loadDashboard();
    });
    document.getElementById('edMonthFilter').addEventListener('change', () => {
        activeLocateFlag = '';
        loadDashboard();
    });
    document.getElementById('edCalPrev').addEventListener('click', () => shiftMonth(-1));
    document.getElementById('edCalNext').addEventListener('click', () => shiftMonth(1));

    document.getElementById('edTlToggleAll').addEventListener('click', () => {
        showAllDays = !showAllDays;
        renderTimeline(currentData ? currentData.timeline : []);
    });

    document.getElementById('edTlClearFilter').addEventListener('click', () => {
        activeLocateFlag = '';
        document.querySelectorAll('.ed-signal-box.active-filter').forEach(el => el.classList.remove('active-filter'));
        renderTimeline(currentData ? currentData.timeline : []);
    });

    document.querySelectorAll('.ed-signal-box[data-locate]').forEach(box => {
        box.addEventListener('click', () => {
            const flag = box.dataset.locate;
            if (activeLocateFlag === flag) {
                activeLocateFlag = '';
                box.classList.remove('active-filter');
            } else {
                activeLocateFlag = flag;
                document.querySelectorAll('.ed-signal-box.active-filter').forEach(el => el.classList.remove('active-filter'));
                box.classList.add('active-filter');
            }
            renderTimeline(currentData ? currentData.timeline : []);
            document.getElementById('edTimelineSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    document.getElementById('edTlExportCsv').addEventListener('click', () => {
        if (!currentData || !currentData.timeline) return;
        const header = ['Date', 'Weekday', 'Status', 'Check In', 'Check Out', 'Source', 'Gross Time', 'Productive', 'Overtime/Short'];
        const lines = [header.join(',')];
        currentData.timeline.forEach(r => {
            const row = [r.date, r.weekday, r.status_label, r.check_in || '', r.check_out || '', r.source_label, r.gross_fmt, r.productive_fmt, r.ot_short_fmt]
                .map(v => `"${String(v ?? '').replace(/"/g, '""')}"`);
            lines.push(row.join(','));
        });
        const blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `employee-timeline-${currentData.profile.emp_code}-${currentData.month}.csv`;
        a.click();
        URL.revokeObjectURL(url);
    });

    loadDashboard();
})();
</script>
<script src="<?= base_url('assets/vendors/select2/select2.min.js') ?>"></script>
<script>
    if (window.jQuery && $.fn.select2) {
        $('#edEmpFilter').select2({
            width: '100%',
            language: {
                noResults: function () {
                    return 'No employees found';
                }
            }
        }).on('select2:select select2:clear', function () {
            this.dispatchEvent(new Event('change'));
        });

        $('#edMonthFilter').select2({
            width: '100%',
            minimumResultsForSearch: Infinity
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });
    }
</script>

<?= $this->endSection() ?>
