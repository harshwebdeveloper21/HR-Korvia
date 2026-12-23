<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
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
</style>
<?php
helper('company');
$formatMins = static function (int $mins): string {
    if ($mins <= 0) {
        return 'Late';
    }
    $hours = intdiv($mins, 60);
    $rem = $mins % 60;
    if ($hours > 0 && $rem > 0) {
        return $hours . 'h ' . $rem . 'm';
    }
    if ($hours > 0) {
        return $hours . 'h';
    }
    return $rem . ' min';
};
$selectedDateLabel = date('d M Y', strtotime($selectedDate));
$isToday = ($selectedDate === $today);
$isYesterday = ($selectedDate === $yesterday);
$buildDateUrl = static function (string $targetDate) use ($role, $selectedBranchId, $selectedDepartmentId): string {
    $params = ['date' => $targetDate];
    if ($role === 'admin' || $role === 'hr') {
        $params['branch_id'] = $selectedBranchId !== null ? (string) $selectedBranchId : '';
    }
    if (!empty($selectedDepartmentId)) {
        $params['department_id'] = (string) $selectedDepartmentId;
    }
    return '/late-attendance?' . http_build_query($params);
};
?>
<style>
    .mpo-card,
    .la-card {
        background: #fff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        padding: 18px;
        margin-bottom: 14px;
    }
    .la-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 14px;
    }
    .la-title-wrap {
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .la-title-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        background: #ffedd5;
        color: #ea580c;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        flex-shrink: 0;
    }
    .la-title {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.25;
    }
    .la-subtitle {
        font-size: 12.5px;
        color: #64748b;
        margin: 2px 0 0;
    }
    .la-date-controls {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
    }
    .la-pill-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 13px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #334155;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    .la-pill-btn:hover {
        background: #f8fafc;
        color: #0f172a;
        text-decoration: none;
    }
    .la-pill-btn.active {
        background: var(--hr-primary-text, #0b3d2e);
        border-color: var(--hr-primary-text, #0b3d2e);
        color: #fff;
    }
    .la-filter-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        margin-bottom: 14px;
    }
    .la-input,
    .la-select {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 7px 11px;
        font-size: 13px;
        color: #1e293b;
        background: #fff;
        min-height: 36px;
    }
    .la-select {
        min-width: 155px;
    }
    .la-search-box {
        position: relative;
        flex: 1 1 220px;
        min-width: 190px;
    }
    .la-search-box i {
        position: absolute;
        left: 11px;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        font-size: 15px;
        pointer-events: none;
    }
    .la-search-box input {
        width: 100%;
        padding-left: 33px;
    }
    .la-export-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--hr-primary-text, #0b3d2e);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 12.5px;
        font-weight: 700;
        cursor: pointer;
        white-space: nowrap;
    }
    .la-export-btn:hover {
        opacity: 0.92;
    }
    .la-summary-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-bottom: 14px;
    }
    .la-stat-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .la-stat-label {
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        display: block;
    }
    .la-stat-value {
        font-size: 17px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .la-stat-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }
    .la-table-wrap {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
    }
    .la-table {
        width: 100%;
        min-width: 780px;
        border-collapse: collapse;
        margin: 0;
    }
    .la-table thead th {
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
    .la-table tbody td {
        padding: 11px 12px;
        font-size: 13px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .la-table tbody tr:hover {
        background: #f8fafc;
    }
    .la-emp-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .la-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 1px solid #e2e8f0;
        flex-shrink: 0;
        background: #f1f5f9;
    }
    .la-emp-name {
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }
    .la-emp-sub {
        font-size: 11.5px;
        color: #64748b;
    }
    .la-badge-late {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 9px;
        border-radius: 999px;
        font-size: 11.5px;
        font-weight: 700;
        background: #ffedd5;
        color: #c2410c;
        white-space: nowrap;
    }
    .la-badge-late.severe {
        background: #fee2e2;
        color: #b91c1c;
    }
    .la-badge-shift {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        background: #eef2ff;
        color: #3730a3;
        font-size: 11.5px;
        font-weight: 600;
    }
    .la-badge-in {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 8px;
        border-radius: 6px;
        background: #ecfdf5;
        color: #047857;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }
    .la-badge-open {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 6px;
        background: #fef3c7;
        color: #b45309;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }
    .la-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.1);
        color: var(--hr-primary-text, #0b3d2e);
        text-decoration: none;
        transition: all 0.15s ease;
    }
    .la-action-btn:hover {
        background: var(--hr-primary-text, #0b3d2e);
        color: #fff;
        text-decoration: none;
    }
    .la-empty {
        text-align: center;
        padding: 36px 16px;
        color: #64748b;
    }
    .la-empty i {
        font-size: 40px;
        color: #cbd5e1;
        display: block;
        margin-bottom: 8px;
    }
    @media (max-width: 991.98px) {
        .la-summary-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }
        .mpo-card,
        .la-card {
            padding: 12px;
            border-radius: 12px;
        }
        .la-title {
            font-size: 16px;
        }
        .la-select {
            flex: 1 1 calc(50% - 6px);
            min-width: 0;
        }
        .la-search-box {
            flex: 1 1 100%;
        }
    }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <div class="mpo-card">
        <div class="la-header">
            <div class="la-title-wrap">
                <div class="la-title-icon">
                    <i class="mdi mdi-clock-alert-outline"></i>
                </div>
                <div>
                    <h4 class="la-title">Late Attendance</h4>
                    <p class="la-subtitle">
                        Late punch-in report for
                        <strong><?= esc($selectedDateLabel) ?><?= $isToday ? ' (Today)' : ($isYesterday ? ' (Yesterday)' : '') ?></strong>
                    </p>
                </div>
            </div>

            <div class="la-date-controls">
                <a href="<?= esc($buildDateUrl($today)) ?>"
                   class="la-pill-btn <?= $isToday ? 'active' : '' ?>">
                    <i class="mdi mdi-calendar-today"></i> Today
                </a>
                <a href="<?= esc($buildDateUrl($yesterday)) ?>"
                   class="la-pill-btn <?= $isYesterday ? 'active' : '' ?>">
                    <i class="mdi mdi-calendar-arrow-left"></i> Yesterday
                </a>
                <form method="get" action="/late-attendance" id="laDateForm" class="d-inline-flex align-items-center gap-2 m-0">
                    <?php if ($role === 'admin' || $role === 'hr'): ?>
                        <input type="hidden" name="branch_id" value="<?= $selectedBranchId !== null ? (int) $selectedBranchId : '' ?>">
                    <?php endif; ?>
                    <?php if (!empty($selectedDepartmentId)): ?>
                        <input type="hidden" name="department_id" value="<?= (int) $selectedDepartmentId ?>">
                    <?php endif; ?>
                    <input type="date"
                           name="date"
                           value="<?= esc($selectedDate) ?>"
                           max="<?= esc($today) ?>"
                           class="la-input"
                           aria-label="Select date"
                           onchange="this.form.submit()">
                </form>
            </div>
        </div>

        <form method="get" action="/late-attendance" id="laFilterForm" class="la-filter-row">
            <input type="hidden" name="date" value="<?= esc($selectedDate) ?>">

            <?php if (($role === 'admin' || $role === 'hr') && !empty($branches)): ?>
                <select name="branch_id" class="la-select" aria-label="Filter by Branch" onchange="this.form.submit()">
                    <option value="">All Branches</option>
                    <?php foreach ($branches as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= ((int) ($selectedBranchId ?? 0) === (int) $b['id']) ? 'selected' : '' ?>>
                            <?= esc($b['branch_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <?php if ($isAdminView && $role !== 'department_manager' && !empty($departments)): ?>
                <select name="department_id" class="la-select" aria-label="Filter by Department" onchange="this.form.submit()">
                    <option value="">All Departments</option>
                    <?php foreach ($departments as $d): ?>
                        <option value="<?= (int) $d['id'] ?>" <?= ((int) ($selectedDepartmentId ?? 0) === (int) $d['id']) ? 'selected' : '' ?>>
                            <?= esc($d['department_name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>

            <div class="la-search-box">
                <i class="mdi mdi-magnify"></i>
                <input type="text"
                       id="laSearchInput"
                       class="la-input"
                       placeholder="Search employee name, ID, branch, shift...">
            </div>

            <button type="button" id="laExportBtn" class="la-export-btn">
                <i class="mdi mdi-file-export-outline"></i> Export CSV
            </button>
        </form>

        <div class="la-summary-grid">
            <div class="la-stat-box">
                <div>
                    <span class="la-stat-label">Late Employees</span>
                    <span class="la-stat-value" style="color:#ea580c;"><?= (int) ($summary['late_employees'] ?? 0) ?></span>
                </div>
                <span class="la-stat-icon" style="background:#ffedd5;color:#ea580c;">
                    <i class="mdi mdi-account-clock-outline"></i>
                </span>
            </div>
            <div class="la-stat-box">
                <div>
                    <span class="la-stat-label">Late Punches</span>
                    <span class="la-stat-value"><?= (int) ($summary['late_punches'] ?? 0) ?></span>
                </div>
                <span class="la-stat-icon" style="background:#e0f2fe;color:#0284c7;">
                    <i class="mdi mdi-fingerprint"></i>
                </span>
            </div>
            <div class="la-stat-box">
                <div>
                    <span class="la-stat-label">Average Late</span>
                    <span class="la-stat-value"><?= esc($summary['avg_late_mins'] > 0 ? $formatMins((int) $summary['avg_late_mins']) : '0 min') ?></span>
                </div>
                <span class="la-stat-icon" style="background:#fef3c7;color:#d97706;">
                    <i class="mdi mdi-timer-sand"></i>
                </span>
            </div>
            <div class="la-stat-box">
                <div>
                    <span class="la-stat-label">Max Late</span>
                    <span class="la-stat-value" style="color:#b91c1c;"><?= esc($summary['max_late_mins'] > 0 ? $formatMins((int) $summary['max_late_mins']) : '0 min') ?></span>
                </div>
                <span class="la-stat-icon" style="background:#fee2e2;color:#b91c1c;">
                    <i class="mdi mdi-alert-circle-outline"></i>
                </span>
            </div>
        </div>

        <div class="la-table-wrap">
            <table class="la-table" id="laTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Emp ID</th>
                        <th>Employee</th>
                        <th>Branch / Dept</th>
                        <th>Shift</th>
                        <th>Check-In</th>
                        <th>Check-Out</th>
                        <th>Late By</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="9">
                                <div class="la-empty">
                                    <i class="mdi mdi-check-circle-outline" style="color:#16a34a;"></i>
                                    <div style="font-weight:700;color:#1e293b;margin-bottom:2px;">No late punch-in records found</div>
                                    <div style="font-size:12.5px;">Everyone punched in on time (or no attendance recorded) for <?= esc($selectedDateLabel) ?>.</div>
                                </div>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($records as $idx => $row): ?>
                            <?php
                                $fullName = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? ''));
                                if ($fullName === '') {
                                    $fullName = $row['username'] ?? ('Employee #' . (int) ($row['user_id'] ?? 0));
                                }
                                $empCode = trim((string) ($row['emp_code'] ?? ''));
                                if ($empCode === '') {
                                    $empCode = 'EMP-' . str_pad((string) ((int) ($row['user_id'] ?? 0)), 3, '0', STR_PAD_LEFT);
                                }
                                $avatarUrl = getUserProfileImage($row['profile_image'] ?? null);
                                $branchLabel = trim((string) ($row['branch_name'] ?? ''));
                                $deptLabel = trim((string) ($row['department_name'] ?? ''));
                                $shiftName = trim((string) ($row['shift_name'] ?? ''));
                                $shiftStartFormatted = !empty($row['shift_start_time']) ? date('h:i A', strtotime($row['shift_start_time'])) : '';
                                $checkInFormatted = !empty($row['check_in_time']) ? date('h:i:s A', strtotime($row['check_in_time'])) : '-';
                                $checkOutFormatted = !empty($row['check_out_time']) ? date('h:i:s A', strtotime($row['check_out_time'])) : '';
                                $lateMins = (int) ($row['computed_late_minutes'] ?? $row['late_minutes'] ?? 0);
                                $lateLabel = $formatMins($lateMins);
                                $isSevere = $lateMins >= 30;
                                $searchIndex = strtolower(implode(' ', [
                                    $empCode,
                                    $fullName,
                                    $row['username'] ?? '',
                                    $branchLabel,
                                    $deptLabel,
                                    $shiftName,
                                    $lateLabel,
                                ]));
                                $profileUrl = $isAdminView
                                    ? '/employee/profile/view/' . (int) ($row['user_id'] ?? 0)
                                    : '/attendence';
                            ?>
                            <tr class="la-row"
                                data-search="<?= esc($searchIndex) ?>"
                                data-emp-id="<?= esc($empCode) ?>"
                                data-name="<?= esc($fullName) ?>"
                                data-branch="<?= esc($branchLabel !== '' ? $branchLabel : '-') ?>"
                                data-dept="<?= esc($deptLabel !== '' ? $deptLabel : '-') ?>"
                                data-shift="<?= esc($shiftName !== '' ? ($shiftStartFormatted !== '' ? $shiftName . ' (' . $shiftStartFormatted . ')' : $shiftName) : 'Standard Shift') ?>"
                                data-checkin="<?= esc($checkInFormatted) ?>"
                                data-checkout="<?= esc($checkOutFormatted !== '' ? $checkOutFormatted : 'Not Punched Out') ?>"
                                data-late="<?= esc($lateLabel) ?>">
                                <td><?= $idx + 1 ?></td>
                                <td><span style="font-weight:700;color:#0f172a;"><?= esc($empCode) ?></span></td>
                                <td>
                                    <div class="la-emp-cell">
                                        <img src="<?= esc($avatarUrl) ?>" alt="" class="la-avatar">
                                        <div>
                                            <div class="la-emp-name"><?= esc($fullName) ?></div>
                                            <?php if (!empty($row['checkin_method'])): ?>
                                                <div class="la-emp-sub">Via <?= esc(ucwords(str_replace('_', ' ', $row['checkin_method']))) ?></div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight:600;color:#1e293b;"><?= esc($branchLabel !== '' ? $branchLabel : '-') ?></div>
                                    <div class="la-emp-sub"><?= esc($deptLabel !== '' ? $deptLabel : 'General') ?></div>
                                </td>
                                <td>
                                    <?php if ($shiftName !== ''): ?>
                                        <span class="la-badge-shift"><?= esc($shiftName) ?></span>
                                        <?php if ($shiftStartFormatted !== ''): ?>
                                            <div class="la-emp-sub mt-1">Starts <?= esc($shiftStartFormatted) ?><?= !empty($row['shift_grace_minutes']) ? ' (+' . (int) $row['shift_grace_minutes'] . 'm grace)' : '' ?></div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="la-emp-sub">Default Shift</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="la-badge-in">
                                        <i class="mdi mdi-login"></i> <?= esc($checkInFormatted) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($checkOutFormatted !== ''): ?>
                                        <span style="font-weight:600;color:#334155;"><?= esc($checkOutFormatted) ?></span>
                                    <?php else: ?>
                                        <span class="la-badge-open">Not Punched Out</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="la-badge-late <?= $isSevere ? 'severe' : '' ?>">
                                        <i class="mdi mdi-clock-alert-outline"></i> <?= esc($lateLabel) ?>
                                    </span>
                                </td>
                                <td style="text-align:center;">
                                    <a href="<?= esc($profileUrl) ?>"
                                       class="la-action-btn"
                                       title="<?= $isAdminView ? 'View Employee Profile' : 'View My Attendance' ?>">
                                        <i class="mdi mdi-eye-outline"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <tr id="laNoMatchRow" style="display:none;">
                        <td colspan="9">
                            <div class="la-empty">
                                <i class="mdi mdi-magnify-close"></i>
                                <div style="font-weight:700;color:#1e293b;">No matching records</div>
                                <div style="font-size:12.5px;">Try clearing or adjusting your search query.</div>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('laSearchInput');
    const rows = Array.from(document.querySelectorAll('#laTable tbody tr.la-row'));
    const noMatchRow = document.getElementById('laNoMatchRow');
    const exportBtn = document.getElementById('laExportBtn');

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = (this.value || '').trim().toLowerCase();
            let visibleCount = 0;
            rows.forEach(function (tr) {
                const hay = (tr.getAttribute('data-search') || '').toLowerCase();
                const match = q === '' || hay.indexOf(q) !== -1;
                tr.style.display = match ? '' : 'none';
                if (match) {
                    visibleCount++;
                }
            });
            if (noMatchRow) {
                noMatchRow.style.display = (rows.length > 0 && visibleCount === 0) ? '' : 'none';
            }
        });
    }

    if (exportBtn) {
        exportBtn.addEventListener('click', function () {
            const visibleRows = rows.filter(function (tr) {
                return tr.style.display !== 'none';
            });
            if (!visibleRows.length) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'info', title: 'Nothing to export', text: 'No late attendance records available for export.' });
                } else {
                    alert('No late attendance records available for export.');
                }
                return;
            }
            const csvEscape = function (v) {
                const s = String(v == null ? '' : v).replace(/"/g, '""');
                return '"' + s + '"';
            };
            const lines = [
                ['Emp ID', 'Employee Name', 'Branch', 'Department', 'Shift', 'Check-In', 'Check-Out', 'Late By'].map(csvEscape).join(',')
            ];
            visibleRows.forEach(function (tr) {
                lines.push([
                    tr.getAttribute('data-emp-id') || '',
                    tr.getAttribute('data-name') || '',
                    tr.getAttribute('data-branch') || '',
                    tr.getAttribute('data-dept') || '',
                    tr.getAttribute('data-shift') || '',
                    tr.getAttribute('data-checkin') || '',
                    tr.getAttribute('data-checkout') || '',
                    tr.getAttribute('data-late') || ''
                ].map(csvEscape).join(','));
            });
            const blob = new Blob([lines.join('\r\n')], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'late-attendance-<?= esc($selectedDate) ?>.csv';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            URL.revokeObjectURL(url);
        });
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('select[name="branch_id"], select[name="department_id"]').each(function () {
            $(this).select2({ width: 'style' }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
