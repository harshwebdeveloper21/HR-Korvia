<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">

<style>
    .ad-kpi-card { border-radius: 12px; border: 1px solid #eef0f4; background: #fff; padding: 14px 16px; height: 100%; display: flex; flex-direction: column; justify-content: space-between; }
    .select2-container:not(.select2-container--open) { width: 100% !important; }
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
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 14px 10px;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 6px 10px;
        font-size: 13px;
        outline: none;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: #0b3d2e; }
    .select2-container--default .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted {
        background-color: #0b3d2e !important;
        color: #ffffff !important;
    }
    a.ad-kpi-card, a.ad-card-link {
        text-decoration: none !important;
        color: inherit !important;
        cursor: pointer;
        transition: transform 0.16s ease, box-shadow 0.16s ease, border-color 0.16s ease;
    }
    a.ad-kpi-card:hover, a.ad-card-link:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08) !important;
        border-color: #cbd5e1;
        color: inherit !important;
    }
    .ad-kpi-title { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: #6c757d; }
    .ad-kpi-val { font-size: 24px; font-weight: 800; color: #1e293b; line-height: 1.2; }
    .ad-kpi-badge { font-size: 11px; font-weight: 600; padding: 2px 7px; border-radius: 20px; }
    .ad-card { border-radius: 12px; border: 1px solid #eef0f4; background: #fff; }
    .ad-hour-pill { min-width: 78px; border-radius: 10px; border: 1px solid #e2e8f0; padding: 8px 10px; text-align: center; background: #f8fafc; }
    .ad-hour-pill.active { background: #ecfdf5; border-color: #10b981; }
    .ad-split-row { display: flex; justify-content: space-between; align-items: center; padding: 7px 10px; border-radius: 8px; font-size: 12px; font-weight: 600; margin-bottom: 6px; }
    .ad-lb-header { background: #0f4a33; color: #fff; padding: 10px 14px; border-radius: 12px 12px 0 0; font-weight: 700; font-size: 13px; }
    .ad-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; }
    .exec-header-card {
        background: #ffffff;
        border-radius: 14px;
        padding: 14px 18px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
        border: 1px solid #e6ecf2;
        margin-bottom: 14px;
    }
    .ad-pill-live {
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
    .ad-pill-live .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #16a34a;
        display: inline-block;
    }
    .exec-tabs-bar {
        display: inline-flex;
        flex-wrap: wrap;
        gap: 4px;
        background: #f1f5f9;
        padding: 4px;
        border-radius: 999px;
        margin-top: 0;
    }
    .exec-tab-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 12.5px;
        font-weight: 600;
        padding: 7px 16px;
        border-radius: 999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .exec-tab-btn:hover { color: #1e293b; }
    .exec-tab-btn.active {
        background: #ffffff;
        color: var(--hr-primary-text, #0b3d2e) !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }
    @media (max-width: 767.98px) {
        .exec-header-card {
            padding: 10px 12px;
            border-radius: 12px;
            gap: 10px !important;
        }
        .exec-tabs-bar {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            width: 100%;
            border-radius: 12px;
            gap: 4px;
            padding: 4px;
        }
        .exec-tab-btn {
            padding: 8px 6px;
            font-size: 11.5px;
            border-radius: 9px;
            text-align: center;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }
    @media (max-width: 991.98px) {
        .ad-page-wrap {
            padding: 0 0 74px 0 !important;
            overflow-x: clip;
        }
        .ad-page-wrap .exec-header-card {
            margin-bottom: 10px !important;
        }
        .ad-page-wrap > .ad-card {
            padding: 10px 12px !important;
            margin-bottom: 10px !important;
        }
        .ad-page-wrap .row.g-3,
        .ad-page-wrap .row.g-2 {
            --bs-gutter-x: 0.55rem;
            --bs-gutter-y: 0.55rem;
        }
        .ad-page-wrap > .row.mb-3 {
            margin-bottom: 0.65rem !important;
        }
        .ad-page-wrap .ad-card.p-3 {
            padding: 12px !important;
        }
    }
</style>

<div class="container-fluid py-3 ad-page-wrap">
    <!-- Dashboard Navigation Tabs -->
    <div class="exec-header-card d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h4 class="mb-0 fw-bold" style="font-size:18px;">Attendance Dashboard</h4>
                <span class="ad-pill-live"><span class="dot"></span> Live System</span>
            </div>
            <div class="text-muted mt-1" style="font-size:12px;">
                <i class="mdi mdi-calendar-blank-outline me-1"></i>
                <span id="adHeaderPeriod"><?= esc(date('F Y', strtotime(($defaultMonth ?? date('Y-m')) . '-01'))) ?></span> &bull; Branch &amp; Dept Attendance Audit
            </div>
        </div>

        <div class="exec-tabs-bar" role="tablist">
            <button type="button" class="exec-tab-btn" onclick="window.location.href='/dashboard'">Main Overview</button>
            <?php $adRole = strtolower((string) ($role ?? session()->get('role') ?? '')); if (in_array($adRole, ['admin', 'global_hr', 'hr', 'branch_admin'], true) && (in_array($adRole, ['admin', 'global_hr'], true) || can_view_salary())): ?>
                <button type="button" class="exec-tab-btn" onclick="window.location.href='/financial-dashboard'">Financial Dashboard</button>
            <?php endif; ?>
            <button type="button" class="exec-tab-btn active">Attendance Dashboard</button>
            <button type="button" class="exec-tab-btn" onclick="window.location.href='/employee-dashboard'">Employee Dashboard</button>
            <?php
                if (!function_exists('b2b_has_any_access') && is_file(APPPATH . 'Helpers/b2b_permission_helper.php')) {
                    helper('b2b_permission');
                }
                $adPermUser = ['id' => (int)(session()->get('user_id') ?? session()->get('id') ?? 0), 'role' => $adRole];
                if ((in_array($adRole, ['admin', 'global_hr'], true) || (function_exists('b2b_has_any_access') && b2b_has_any_access())) && \App\Services\PermissionService::can($adPermUser, 'b2b_employees', 'view')):
            ?>
                <button type="button" class="exec-tab-btn" onclick="window.location.href='<?= base_url('/b2b/dashboard') ?>'">B2B Employee Dashboard</button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Filter Bar -->
    <?php $isEmpRole = ($adRole === 'employee'); ?>
    <div class="ad-card p-3 mb-3 shadow-sm">
        <div class="row g-2 align-items-center">
            <div class="col-md-3 <?= $isEmpRole ? 'd-none' : '' ?>">
                <select id="adBranchFilter" class="form-select form-select-sm" <?= !empty($branchLocked) ? 'disabled' : '' ?>>
                    <?php if (empty($branchLocked)): ?>
                        <option value="">All Branches</option>
                    <?php endif; ?>
                    <?php foreach (($branches ?? []) as $b): ?>
                        <option value="<?= (int) $b['id'] ?>" <?= ((int) $b['id'] === (int) ($selectedBranch ?? 0)) ? 'selected' : '' ?>><?= esc($b['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 <?= $isEmpRole ? 'd-none' : '' ?>">
                <select id="adDeptFilter" class="form-select form-select-sm">
                    <option value="">All Departments</option>
                    <?php foreach (($departments ?? []) as $d): ?>
                        <option value="<?= (int) $d['id'] ?>" data-branch="<?= (int) ($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="<?= $isEmpRole ? 'col-md-6' : 'col-md-3' ?>">
                <select id="adEmpFilter" class="form-select form-select-sm" <?= $isEmpRole ? 'disabled' : '' ?>>
                    <?php if (!$isEmpRole): ?>
                        <option value="">All Staff</option>
                    <?php endif; ?>
                    <?php foreach (($employees ?? []) as $e): ?>
                        <option value="<?= (int) $e['id'] ?>" data-branch="<?= (int) ($e['branch_id'] ?? 0) ?>" data-dept="<?= (int) ($e['department_id'] ?? 0) ?>" <?= $isEmpRole ? 'selected' : '' ?>>
                            <?= esc(trim(($e['emp_code'] ? $e['emp_code'] . ' - ' : '') . ($e['firstname'] ?? '') . ' ' . ($e['lastname'] ?? ''))) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="<?= $isEmpRole ? 'col-md-6' : 'col-md-3' ?>">
                <input type="month" id="adMonthFilter" class="form-control form-control-sm" value="<?= esc($defaultMonth ?? date('Y-m')) ?>">
            </div>
        </div>
    </div>

    <!-- KPI Row -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-4 col-xl-2">
            <a href="<?= base_url('attendence') ?>" class="ad-kpi-card shadow-sm" title="Open Attendance">
                <div class="ad-kpi-title">Present / Checked In</div>
                <div class="d-flex align-items-center justify-content-between mt-1">
                    <span class="ad-kpi-val" id="kpiPresent">0</span>
                    <span class="ad-kpi-badge bg-success-subtle text-success" id="kpiPresentPct">0%</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="<?= base_url('attendence') ?>" class="ad-kpi-card shadow-sm" title="Open Attendance">
                <div class="ad-kpi-title">Late Arrivals</div>
                <div class="d-flex align-items-center justify-content-between mt-1">
                    <span class="ad-kpi-val" id="kpiLate">0</span>
                    <span class="ad-kpi-badge bg-warning-subtle text-warning" id="kpiLatePct">0%</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="<?= base_url('attendence') ?>" class="ad-kpi-card shadow-sm" title="Open Attendance">
                <div class="ad-kpi-title">Absent / Unlogged</div>
                <div class="d-flex align-items-center justify-content-between mt-1">
                    <span class="ad-kpi-val" id="kpiAbsent">0</span>
                    <span class="ad-kpi-badge bg-danger-subtle text-danger" id="kpiAbsentPct">0%</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="<?= base_url('leaveview') ?>" class="ad-kpi-card shadow-sm" title="Open Leaves">
                <div class="ad-kpi-title">Approved Leave</div>
                <div class="d-flex align-items-center justify-content-between mt-1">
                    <span class="ad-kpi-val" id="kpiLeave">0</span>
                    <span class="ad-kpi-badge bg-info-subtle text-info">Full Day</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="<?= base_url('missing-punch-out') ?>" class="ad-kpi-card shadow-sm" title="Open Missing Punch Out">
                <div class="ad-kpi-title">Missing Punch Out</div>
                <div class="d-flex align-items-center justify-content-between mt-1">
                    <span class="ad-kpi-val" id="kpiMissingOut">0</span>
                    <span class="ad-kpi-badge bg-secondary-subtle text-secondary">Month</span>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-4 col-xl-2">
            <a href="<?= base_url('view-calendar') ?>" class="ad-kpi-card shadow-sm" title="Open Attendance Calendar">
                <div class="ad-kpi-title">On Break / Week Off</div>
                <div class="d-flex align-items-center justify-content-between mt-1">
                    <span class="ad-kpi-val"><span id="kpiBreak">0</span> / <span id="kpiWeekOff">0</span></span>
                    <span class="ad-kpi-badge bg-primary-subtle text-primary">Today</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Main Charts Row -->
    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="ad-card p-3 shadow-sm h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-2">
                    <div>
                        <h6 class="fw-bold mb-0">Employee Attendance Status</h6>
                        <small class="text-muted" id="adDailySubtitle">Daily breakdown</small>
                    </div>
                    <div class="d-flex gap-3 small fw-semibold">
                        <span class="text-success">&#9679; Present</span>
                        <span class="text-warning">&#9679; Missing Punch Out</span>
                        <span class="text-danger">&#9679; Absent</span>
                    </div>
                </div>
                <div style="height:240px;"><canvas id="adDailyChart"></canvas></div>

                <hr class="my-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-bold small"><i class="mdi mdi-clock-outline text-primary me-1"></i>Today's Hourly Punch-in Arrival Distribution</span>
                </div>
                <div class="d-flex gap-2 overflow-auto pb-1" id="adHourlyStrip"></div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="ad-card p-3 shadow-sm h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0">Live Workforce Split</h6>
                    <span class="badge bg-light text-dark border" id="adSplitMonth">-</span>
                </div>
                <div style="height:170px;" class="mb-3"><canvas id="adSplitDonut"></canvas></div>

                <div class="ad-split-row bg-success-subtle text-success"><span>Present / Checked In</span><span id="splitPresent">0</span></div>
                <div class="ad-split-row bg-danger-subtle text-danger"><span>Absent / Unlogged</span><span id="splitAbsent">0</span></div>
                <div class="ad-split-row bg-info-subtle text-info"><span>Approved Leave</span><span id="splitLeave">0</span></div>
                <div class="ad-split-row bg-warning-subtle text-warning"><span>Week Off / Holiday</span><span id="splitOffHol">0</span></div>

                <div class="row g-2 mt-2 pt-2 border-top small">
                    <div class="col-6">
                        <div class="p-2 rounded bg-light">
                            <div class="text-muted fw-semibold">Work Mode</div>
                            <div class="fw-bold text-dark">In-Office: <span id="splitInOffice">0</span></div>
                            <div class="fw-bold text-primary">Remote: <span id="splitRemote">0</span></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="p-2 rounded bg-light">
                            <div class="text-muted fw-semibold">Check-In Platform</div>
                            <div class="fw-bold text-dark">Web/Desktop: <span id="splitWeb">0</span></div>
                            <div class="fw-bold text-success">Mobile: <span id="splitMobile">0</span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Diagnostics & Matrix Row -->
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-3">
            <a href="<?= base_url('attendanceReport') ?>" class="ad-card ad-card-link d-block p-3 shadow-sm h-100" title="Open Attendance Report">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold mb-0 small">Punctuality Diagnostics</h6>
                    <span class="badge bg-success-subtle text-success" id="diagOnTimeBadge">100%</span>
                </div>
                <div class="fs-3 fw-bold text-success" id="diagOnTimePct">100%</div>
                <div class="small text-muted">On-Time Entries: <strong id="diagOnTimeCount">0</strong></div>
                <div class="small text-muted">Late Entries: <strong id="diagLateCount">0</strong></div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="<?= base_url('attendanceReport') ?>" class="ad-card ad-card-link d-block p-3 shadow-sm h-100" title="Open Attendance Report">
                <h6 class="fw-bold mb-2 small">Average Work &amp; Hours</h6>
                <div class="fs-3 fw-bold text-primary" id="diagAvgHours">0h</div>
                <div class="small text-muted">Avg Work Hours / Day</div>
                <div class="small text-muted mt-1">Total Hours: <strong id="diagTotalHours">0h</strong></div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="<?= base_url('attendanceReport') ?>" class="ad-card ad-card-link d-block p-3 shadow-sm h-100" title="Open Attendance Report">
                <h6 class="fw-bold mb-2 small">Overtime Summary</h6>
                <div class="fs-3 fw-bold text-warning" id="diagOtHours">0h</div>
                <div class="small text-muted">Total Logged Overtime (Month)</div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="<?= base_url('view-calendar') ?>" class="ad-card ad-card-link d-block p-3 shadow-sm h-100" title="Open Manage Attendance">
                <h6 class="fw-bold mb-2 small">Dept Attendance Matrix</h6>
                <div id="adDeptMatrix" class="small"></div>
            </a>
        </div>
    </div>

    <!-- 4-Month Trend Row -->
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="ad-card p-3 shadow-sm">
                <h6 class="fw-bold mb-2">Monthly Attendance Status (4-Month Trend)</h6>
                <div style="height:200px;"><canvas id="adTrendAttChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="ad-card p-3 shadow-sm">
                <h6 class="fw-bold mb-2">Monthly Leave Status (4-Month Trend)</h6>
                <div style="height:200px;"><canvas id="adTrendLeaveChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- Leaderboards Row -->
    <div class="row g-3 mb-3">
        <div class="col-lg-4">
            <div class="ad-card shadow-sm h-100">
                <div class="ad-lb-header">Commitment &amp; Recognition (Top Hours)</div>
                <div class="p-3" id="lbTopHours"></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="ad-card shadow-sm h-100">
                <div class="ad-lb-header">Shift Anomalies (Most Late In)</div>
                <div class="p-3" id="lbLateIn"></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="ad-card shadow-sm h-100">
                <div class="ad-lb-header">Discipline &amp; Exceptions (Most Absent)</div>
                <div class="p-3" id="lbMostAbsent"></div>
            </div>
        </div>
    </div>

    <!-- Statutory Absence Alert -->
    <div class="ad-card p-3 shadow-sm border-danger-subtle">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold text-danger mb-0"><i class="mdi mdi-alert-circle-outline me-1"></i>Statutory Absence Alert (&gt; 3 Absent Days)</h6>
            <span class="badge bg-danger-subtle text-danger" id="adAlertCount">0</span>
        </div>
        <div id="adStatutoryAlert" class="small text-muted">No employees exceed 3 absent days.</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};
    const defaultAvatar = "<?= base_url('assets/images/default_avatar.png') ?>";

    let dailyChart = null, splitChart = null, trendAttChart = null, trendLeaveChart = null;

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    function renderLeaderboard(containerId, items, metricFn, emptyMsg) {
        const el = document.getElementById(containerId);
        if (!items || !items.length) {
            el.innerHTML = `<div class="text-center text-muted py-4 small">${emptyMsg}</div>`;
            return;
        }
        el.innerHTML = items.map((item, idx) => {
            const img = item.profile_image ? `/upload/${esc(item.profile_image)}` : defaultAvatar;
            return `
                <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted fw-bold small">#${idx + 1}</span>
                        <img src="${img}" onerror="this.onerror=null;this.src='${defaultAvatar}';" class="ad-avatar">
                        <div>
                            <div class="fw-semibold small">${esc(item.name)}</div>
                            <div class="text-muted" style="font-size:11px;">${esc(item.designation)}</div>
                        </div>
                    </div>
                    <div class="text-end">${metricFn(item)}</div>
                </div>
            `;
        }).join('');
    }

    async function loadDashboard() {
        const params = new URLSearchParams({
            branch_id: document.getElementById('adBranchFilter').value,
            department_id: document.getElementById('adDeptFilter').value,
            employee_id: document.getElementById('adEmpFilter').value,
            month: document.getElementById('adMonthFilter').value,
        });

        const apiUrl = '/api/attendance-dashboard/data?' + params.toString();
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
            console.error('Attendance dashboard fetch error:', err);
        }
        if (!json || !json.status || !json.data) return;
        const d = json.data;
        const k = d.kpis;
        const total = Math.max(k.total_staff, 1);

        document.getElementById('kpiPresent').textContent = k.present_checked_in;
        document.getElementById('kpiPresentPct').textContent = Math.round((k.present_checked_in / total) * 100) + '%';
        document.getElementById('kpiLate').textContent = k.late_arrivals;
        document.getElementById('kpiLatePct').textContent = Math.round((k.late_arrivals / total) * 100) + '%';
        document.getElementById('kpiAbsent').textContent = k.absent_unlogged;
        document.getElementById('kpiAbsentPct').textContent = Math.round((k.absent_unlogged / total) * 100) + '%';
        document.getElementById('kpiLeave').textContent = k.approved_leave;
        document.getElementById('kpiMissingOut').textContent = k.missing_punch_out;
        document.getElementById('kpiBreak').textContent = k.on_break;
        document.getElementById('kpiWeekOff').textContent = k.week_off;

        document.getElementById('adDailySubtitle').textContent = d.monthLabel;
        document.getElementById('adSplitMonth').textContent = d.monthLabel;
        const adPeriodEl = document.getElementById('adHeaderPeriod');
        if (adPeriodEl && d.monthLabel) adPeriodEl.textContent = d.monthLabel;

        // Split panel
        const ws = d.workforce_split;
        document.getElementById('splitPresent').textContent = ws.present;
        document.getElementById('splitAbsent').textContent = ws.absent;
        document.getElementById('splitLeave').textContent = ws.approved_leave;
        document.getElementById('splitOffHol').textContent = ws.week_off + ws.holiday;
        document.getElementById('splitInOffice').textContent = ws.in_office;
        document.getElementById('splitRemote').textContent = ws.remote;
        document.getElementById('splitWeb').textContent = ws.web_checkins;
        document.getElementById('splitMobile').textContent = ws.mobile_checkins;

        // Diagnostics
        const diag = d.diagnostics;
        document.getElementById('diagOnTimePct').textContent = diag.on_time_rate + '%';
        document.getElementById('diagOnTimeBadge').textContent = diag.on_time_rate + '%';
        document.getElementById('diagOnTimeCount').textContent = diag.on_time_count;
        document.getElementById('diagLateCount').textContent = diag.late_count;
        document.getElementById('diagAvgHours').textContent = diag.avg_work_hours + 'h';
        document.getElementById('diagTotalHours').textContent = diag.total_work_hours + 'h';
        document.getElementById('diagOtHours').textContent = diag.total_overtime_hours + 'h';

        // Hourly strip
        const hl = d.hourly_distribution.labels || [];
        const hv = d.hourly_distribution.values || [];
        document.getElementById('adHourlyStrip').innerHTML = hl.map((lbl, i) => `
            <div class="ad-hour-pill ${hv[i] > 0 ? 'active' : ''}">
                <div class="text-muted" style="font-size:10px;">${lbl}</div>
                <div class="fw-bold fs-6">${hv[i]}</div>
            </div>
        `).join('');

        // Dept Matrix
        const dmEl = document.getElementById('adDeptMatrix');
        if (!d.dept_matrix.length) {
            dmEl.innerHTML = '<span class="text-muted">No department data.</span>';
        } else {
            dmEl.innerHTML = d.dept_matrix.map(m => `
                <div class="mb-2">
                    <div class="d-flex justify-content-between"><span>${esc(m.department)}</span><strong>${m.rate}%</strong></div>
                    <div class="progress" style="height:6px;"><div class="progress-bar bg-success" style="width:${m.rate}%"></div></div>
                </div>
            `).join('');
        }

        // Charts
        if (dailyChart) dailyChart.destroy();
        dailyChart = new Chart(document.getElementById('adDailyChart'), {
            type: 'bar',
            data: {
                labels: d.daily_chart.labels,
                datasets: [
                    { label: 'Present', data: d.daily_chart.present, backgroundColor: '#10b981' },
                    { label: 'Missing Out', data: d.daily_chart.missing, backgroundColor: '#f59e0b' },
                    { label: 'Absent', data: d.daily_chart.absent, backgroundColor: '#ef4444' }
                ]
            },
            options: { responsive: true, maintainAspectRatio: false, scales: { x: { stacked: true }, y: { stacked: true, beginAtZero: true } } }
        });

        if (splitChart) splitChart.destroy();
        splitChart = new Chart(document.getElementById('adSplitDonut'), {
            type: 'doughnut',
            data: {
                labels: ['Present', 'Absent', 'Leave', 'Week Off/Holiday'],
                datasets: [{ data: [ws.present, ws.absent, ws.approved_leave, ws.week_off + ws.holiday], backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#e2e8f0'] }]
            },
            options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
        });

        if (trendAttChart) trendAttChart.destroy();
        trendAttChart = new Chart(document.getElementById('adTrendAttChart'), {
            type: 'line',
            data: { labels: d.trends.labels, datasets: [{ label: 'Attendance %', data: d.trends.attendance, borderColor: '#2563eb', tension: 0.35, fill: false }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, max: 100 } } }
        });

        if (trendLeaveChart) trendLeaveChart.destroy();
        trendLeaveChart = new Chart(document.getElementById('adTrendLeaveChart'), {
            type: 'bar',
            data: { labels: d.trends.labels, datasets: [{ label: 'Approved Leaves', data: d.trends.leaves, backgroundColor: '#14b8a6' }] },
            options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
        });

        // Leaderboards
        renderLeaderboard('lbTopHours', d.leaderboards.top_hours, item => `<span class="fw-bold text-success small">${item.work_hours}h</span><div class="text-muted" style="font-size:11px;">${item.present_days} days</div>`, 'No attendance hours recorded.');
        renderLeaderboard('lbLateIn', d.leaderboards.late_in, item => `<span class="badge bg-warning text-dark">${item.late_days} late</span>`, 'No late arrivals found.');
        renderLeaderboard('lbMostAbsent', d.leaderboards.most_absent, item => `<span class="badge bg-danger">${item.absent_days} absent</span>`, 'No absences recorded.');

        // Statutory Absence Alert
        const alerts = d.leaderboards.statutory_alert || [];
        document.getElementById('adAlertCount').textContent = alerts.length;
        const alertEl = document.getElementById('adStatutoryAlert');
        alertEl.innerHTML = alerts.length
            ? alerts.map(a => `<span class="badge bg-danger-subtle text-danger me-2 mb-1 p-2">${esc(a.name)} (${a.absent_days} days)</span>`).join('')
            : 'No employees exceed 3 absent days.';
    }

    if (typeof window.enhanceKorviaSelect === 'function') {
        window.enhanceKorviaSelect('.ad-page-wrap select');
    }

    function syncAdFilterCascade(triggerReload) {
        const branchSel = document.getElementById('adBranchFilter');
        const deptSel = document.getElementById('adDeptFilter');
        const empSel = document.getElementById('adEmpFilter');
        const bId = parseInt(branchSel ? (branchSel.value || '0') : '0', 10) || 0;

        if (deptSel) {
            Array.from(deptSel.options).forEach(opt => {
                if (!opt.value) { opt.hidden = false; return; }
                const ob = parseInt(opt.dataset.branch || '0', 10) || 0;
                opt.hidden = (bId > 0 && ob > 0 && ob !== bId);
            });
            if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) {
                deptSel.value = '';
            }
            if (typeof deptSel._korviaRefreshSelect === 'function') {
                deptSel._korviaRefreshSelect();
            }
        }

        const dId = parseInt(deptSel ? (deptSel.value || '0') : '0', 10) || 0;
        if (empSel && !empSel.disabled) {
            Array.from(empSel.options).forEach(opt => {
                if (!opt.value) { opt.hidden = false; return; }
                const ob = parseInt(opt.dataset.branch || '0', 10) || 0;
                const od = parseInt(opt.dataset.dept || '0', 10) || 0;
                const hideBranch = (bId > 0 && ob !== bId);
                const hideDept = (dId > 0 && od !== dId);
                opt.hidden = (hideBranch || hideDept);
            });
            if (empSel.selectedOptions[0] && empSel.selectedOptions[0].hidden) {
                empSel.value = '';
            }
            if (typeof empSel._korviaRefreshSelect === 'function') {
                empSel._korviaRefreshSelect();
            }
        }

        if (triggerReload) loadDashboard();
    }

    document.getElementById('adBranchFilter').addEventListener('change', () => syncAdFilterCascade(true));
    document.getElementById('adDeptFilter').addEventListener('change', () => syncAdFilterCascade(true));
    document.getElementById('adEmpFilter').addEventListener('change', loadDashboard);
    document.getElementById('adMonthFilter').addEventListener('change', loadDashboard);
    syncAdFilterCascade(false);
    loadDashboard();
})();
</script>
<script src="<?= base_url('assets/vendors/select2/select2.min.js') ?>"></script>
<script>
    if (window.jQuery && $.fn.select2) {
        [
            { id: '#adBranchFilter', msg: 'No branches found' },
            { id: '#adDeptFilter',   msg: 'No departments found' },
            { id: '#adEmpFilter',    msg: 'No employees found' }
        ].forEach(function (cfg) {
            $(cfg.id).select2({
                width: '100%',
                language: { noResults: function () { return cfg.msg; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });

        document.addEventListener('scroll', function (e) {
            if ($(e.target).closest('.select2-container').length) return;
            $('.select2-hidden-accessible').each(function () {
                try {
                    var inst = $(this).data('select2');
                    if (inst && typeof inst.isOpen === 'function' && inst.isOpen()) {
                        $(this).select2('close');
                    }
                } catch (err) {}
            });
        }, true);
    }
</script>

<?= $this->endSection() ?>
