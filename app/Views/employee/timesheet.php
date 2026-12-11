<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<style>
    .ts-wrap {
        background: #f5f7fb;
        min-height: calc(100vh - 120px);
        padding: 14px 16px 28px;
    }
    .ts-card {
        background: #ffffff;
        border: 1px solid #e6ebf2;
        border-radius: 16px;
        padding: 18px 20px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .03);
    }
    .ts-card-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }
    .ts-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .ts-muted { color: #64748b; font-size: 12.5px; }

    /* Top Greeting / Controls */
    .ts-top-bar {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 16px;
    }
    .ts-greet-title {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 2px;
    }
    .ts-btn-outline {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1d4ed8;
        font-weight: 600;
        font-size: 13px;
        border-radius: 10px;
        padding: 8px 14px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .ts-btn-outline:hover { background: #eff6ff; color: #1d4ed8; }
    .ts-btn-danger {
        border: none;
        background: #dc2626;
        color: #ffffff;
        font-weight: 600;
        font-size: 13px;
        border-radius: 10px;
        padding: 8px 16px;
        cursor: pointer;
    }
    .ts-btn-primary {
        border: none;
        background: #0b3d2e;
        color: #ffffff;
        font-weight: 600;
        font-size: 13px;
        border-radius: 10px;
        padding: 8px 16px;
        cursor: pointer;
    }

    /* KPI 4-Card Row */
    .ts-kpi-card {
        background: #ffffff;
        border: 1px solid #e6ebf2;
        border-radius: 14px;
        padding: 16px 18px;
        height: 100%;
    }
    .ts-kpi-label { font-size: 12.5px; color: #64748b; font-weight: 500; margin-bottom: 6px; }
    .ts-kpi-val { font-size: 24px; font-weight: 700; color: #0f172a; line-height: 1.1; }
    .ts-kpi-val small { font-size: 13px; font-weight: 500; color: #64748b; }
    .ts-prog {
        height: 6px;
        background: #eef2f6;
        border-radius: 99px;
        overflow: hidden;
        margin: 10px 0 8px;
    }
    .ts-prog-bar { height: 100%; border-radius: 99px; transition: width .35s ease; }

    /* Calendar */
    .ts-cal-nav {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .ts-cal-nav-btn {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        color: #334155;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .ts-cal-nav-btn:hover { background: #f1f5f9; }
    .ts-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        font-size: 12px;
        color: #475569;
    }
    .ts-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 5px;
    }
    .ts-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 8px;
    }
    .ts-cal-dow {
        text-align: center;
        font-size: 11.5px;
        font-weight: 600;
        color: #64748b;
        padding-bottom: 4px;
    }
    .ts-day-cell {
        border-radius: 10px;
        padding: 8px 6px;
        min-height: 62px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        cursor: pointer;
        transition: transform .1s ease, box-shadow .15s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .ts-day-cell:hover { transform: translateY(-1px); box-shadow: 0 3px 8px rgba(15, 23, 42, .08); }
    .ts-day-cell.is-empty { border: none; background: transparent; cursor: default; box-shadow: none; transform: none; }
    .ts-day-cell.st-present { background: #15803d; border-color: #15803d; color: #ffffff; }
    .ts-day-cell.st-absent { background: #dc2626; border-color: #dc2626; color: #ffffff; }
    .ts-day-cell.st-leave { background: #b45309; border-color: #b45309; color: #ffffff; }
    .ts-day-cell.st-weekend { background: #f1f5f9; border-color: #e2e8f0; color: #64748b; }
    .ts-day-cell.st-holiday { background: #eff6ff; border-color: #bfdbfe; color: #1d4ed8; }
    .ts-day-cell.is-selected { outline: 2px solid #2563eb; outline-offset: 2px; }
    .ts-day-num { font-size: 13px; font-weight: 700; line-height: 1; }
    .ts-day-sub { font-size: 10px; opacity: .92; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-top: 4px; }

    .ts-selected-strip {
        margin-top: 14px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #334155;
    }

    /* Weekly Bar Chart */
    .ts-week-bars {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 10px;
        align-items: end;
        height: 165px;
        padding-top: 22px;
    }
    .ts-bar-col {
        display: flex;
        flex-direction: column;
        align-items: center;
        height: 100%;
        justify-content: flex-end;
    }
    .ts-bar-val { font-size: 11px; font-weight: 600; color: #334155; margin-bottom: 4px; }
    .ts-bar-fill {
        width: 100%;
        max-width: 34px;
        border-radius: 8px 8px 4px 4px;
        background: #93c5fd;
        min-height: 4px;
        transition: height .35s ease;
    }
    .ts-bar-fill.is-today { background: #2563eb; }
    .ts-bar-day { font-size: 11.5px; color: #64748b; margin-top: 6px; font-weight: 500; }

    /* Tasks & Holidays */
    .ts-task-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .ts-task-item:last-child { border-bottom: none; padding-bottom: 0; }
    .ts-task-check {
        width: 18px;
        height: 18px;
        accent-color: #2563eb;
        cursor: pointer;
        flex-shrink: 0;
    }
    .ts-prio {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 9px;
        border-radius: 99px;
        white-space: nowrap;
    }
    .ts-prio-high { background: #fee2e2; color: #b91c1c; }
    .ts-prio-medium { background: #fef3c7; color: #b45309; }
    .ts-prio-low { background: #f1f5f9; color: #475569; }
    .ts-hol-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 9px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .ts-hol-item:last-child { border-bottom: none; padding-bottom: 0; }
    .ts-hol-badge {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #f1f5f9;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ts-hol-mon { font-size: 10px; font-weight: 700; color: #64748b; line-height: 1; }
    .ts-hol-day { font-size: 15px; font-weight: 800; color: #0f172a; line-height: 1.1; }

    /* Mobile Specific Elements */
    .ts-mobile-profile {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 12px;
    }
    .ts-avatar-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #2563eb;
        color: #ffffff;
        font-weight: 700;
        font-size: 15px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ts-mobile-punch-bar {
        display: none;
        background: #111827;
        color: #ffffff;
        border-radius: 14px;
        padding: 14px 16px;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }
    .ts-mobile-summary-pills {
        display: none;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-top: 12px;
    }
    .ts-sum-pill {
        border-radius: 10px;
        padding: 10px;
    }
    .ts-sum-pill.is-p { background: #ecfdf5; color: #15803d; }
    .ts-sum-pill.is-a { background: #fef2f2; color: #dc2626; }
    .ts-sum-pill.is-l { background: #fffbeb; color: #b45309; }
    .ts-leave-mini-grid {
        display: none;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 8px;
        margin-bottom: 10px;
    }
    .ts-leave-mini-box {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        background: #f8fafc;
    }

    /* Apply Leave Modal Polish */
    #tsApplyLeaveModal .modal-content {
        border-radius: 16px;
        overflow: hidden;
    }
    #tsApplyLeaveModal .modal-header {
        padding: 15px 20px;
    }
    #tsApplyLeaveModal .modal-body {
        padding: 18px 20px;
    }
    #tsApplyLeaveModal .modal-footer {
        padding: 12px 20px;
        background: #f8fafc;
        border-top: 1px solid #e2e8f0;
    }
    #tsApplyLeaveModal .form-control,
    #tsApplyLeaveModal .form-select {
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        font-size: 13.5px;
    }
    .ts-dur-group {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }
    .ts-dur-option {
        position: relative;
    }
    .ts-dur-option input[type="radio"] {
        position: absolute;
        opacity: 0;
        pointer-events: none;
    }
    .ts-dur-label {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 10px 12px;
        border: 1.5px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        margin: 0;
        transition: all .15s ease;
    }
    .ts-dur-option input[type="radio"]:checked + .ts-dur-label {
        border-color: #0b3d2e;
        background: #ecfdf5;
        color: #0b3d2e;
        box-shadow: 0 0 0 2px rgba(11, 61, 46, .12);
    }
    .ts-days-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #0b3d2e;
        border: 1px solid #a7f3d0;
        border-radius: 8px;
        padding: 5px 12px;
        font-size: 12.5px;
        font-weight: 600;
    }
    .ts-select-btn {
        height: 42px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #0f172a;
        font-size: 13.5px;
        font-weight: 500;
        padding: 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        text-align: left;
        cursor: pointer;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .ts-select-btn:focus,
    .ts-select-btn[aria-expanded="true"] {
        border-color: #0b3d2e;
        box-shadow: 0 0 0 3px rgba(11, 61, 46, .12);
        outline: none;
    }
    .swal2-container {
        z-index: 20000 !important;
    }
    .ts-select-btn.is-invalid {
        border-color: #dc2626 !important;
    }
        color: #64748b;
    }
    .ts-select-menu {
        width: 100% !important;
        max-height: 220px;
        overflow-y: auto;
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, .12) !important;
        padding: 6px !important;
        margin-top: 4px !important;
    }
    .ts-select-menu .dropdown-item {
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 13.5px;
        font-weight: 500;
        color: #1e293b;
        white-space: normal;
    }
    .ts-select-menu .dropdown-item:hover,
    .ts-select-menu .dropdown-item.active {
        background: #ecfdf5 !important;
        color: #0b3d2e !important;
        font-weight: 600;
    }
    #tsApplyLeaveModal .ts-modal-btn-cancel,
    #tsApplyLeaveModal .ts-modal-btn-submit {
        height: 40px !important;
        min-height: 40px !important;
        padding: 0 18px !important;
        border-radius: 10px !important;
        font-size: 13.5px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px !important;
        margin: 0 !important;
        line-height: 1 !important;
    }
    #tsApplyLeaveModal .ts-modal-btn-cancel {
        background: #ffffff !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1 !important;
    }
    #tsApplyLeaveModal .ts-modal-btn-cancel:hover {
        background: #f1f5f9 !important;
    }
    #tsApplyLeaveModal .ts-modal-btn-submit {
        background: #0b3d2e !important;
        color: #ffffff !important;
        border: 1px solid #0b3d2e !important;
    }
    #tsApplyLeaveModal .ts-modal-btn-submit:hover {
        background: #06281e !important;
    }
    #tsApplyLeaveModal .modal-footer {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }
    @media (max-width: 575.98px) {
        #tsApplyLeaveModal .modal-footer {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        #tsApplyLeaveModal .ts-modal-btn-cancel,
        #tsApplyLeaveModal .ts-modal-btn-submit {
            width: 100%;
        }
    }

    @media (max-width: 767.98px) {
        .content-wrapper:has(.ts-wrap) {
            padding-left: 0 !important;
            padding-right: 0 !important;
            padding-top: 8px !important;
        }
        .ts-wrap {
            padding: 4px 6px 24px !important;
            overflow-x: hidden;
        }
        .ts-wrap > .row {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }
        .ts-wrap > .row > [class*="col-"] {
            padding-left: 0 !important;
            padding-right: 0 !important;
        }
        .ts-mobile-profile { padding: 0 4px; }
        .ts-card { padding: 12px; border-radius: 12px; margin-bottom: 12px; }
        .ts-cal-nav {
            width: 100%;
            justify-content: space-between;
        }
        .ts-legend {
            width: 100%;
            justify-content: center;
            gap: 10px;
            font-size: 11.5px;
        }
        .ts-desktop-only { display: none !important; }
        .ts-mobile-profile { display: flex; }
        .ts-mobile-punch-bar { display: flex; }
        .ts-mobile-summary-pills { display: grid; }
        .ts-leave-mini-grid { display: grid; }
        .ts-cal-grid { gap: 5px; }
        .ts-day-cell {
            min-height: 40px;
            padding: 4px;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }
        .ts-day-sub { display: none; }
    }
</style>

<div class="ts-wrap hr-compact-mobile-page">
    <!-- Mobile Profile Header -->
    <div class="ts-mobile-profile">
        <div class="d-flex align-items-center gap-2">
            <div class="ts-avatar-circle" id="tsMobileInitials">E</div>
            <div>
                <div class="fw-bold text-dark" style="font-size:15px;" id="tsMobileName">Loading...</div>
                <div class="ts-muted" id="tsMobileMeta">-</div>
            </div>
        </div>
        <?php if ($canSwitchEmployee) : ?>
            <select id="tsEmpSelectMobile" class="form-select form-select-sm" style="max-width: 150px;">
                <?php foreach ($employees as $emp) : ?>
                    <option value="<?= (int)$emp['id'] ?>" <?= ((int)$emp['id'] === (int)$selectedEmpId) ? 'selected' : '' ?>>
                        <?= esc($emp['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        <?php endif; ?>
    </div>

    <!-- Desktop Top Greeting & Actions -->
    <div class="ts-top-bar ts-desktop-only">
        <div>
            <h2 class="ts-greet-title" id="tsDesktopGreeting">Timesheet</h2>
            <div class="ts-muted" id="tsDesktopSub">-</div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <?php if ($canSwitchEmployee) : ?>
                <select id="tsEmpSelectDesktop" class="form-select form-select-sm" style="min-width: 210px;">
                    <?php foreach ($employees as $emp) : ?>
                        <option value="<?= (int)$emp['id'] ?>" <?= ((int)$emp['id'] === (int)$selectedEmpId) ? 'selected' : '' ?>>
                            <?= esc($emp['name']) ?> (<?= esc($emp['emp_code']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            <?php endif; ?>
            <button type="button" class="ts-btn-outline js-open-apply-leave-modal">Apply for leave</button>
            <button type="button" id="tsDesktopPunchBtn" class="ts-btn-primary d-none">Check in</button>
        </div>
    </div>

    <!-- Desktop 4 KPI Cards -->
    <div class="row g-3 mb-3 ts-desktop-only">
        <div class="col-md-3">
            <div class="ts-kpi-card">
                <div class="ts-kpi-label">Hours this week</div>
                <div class="ts-kpi-val"><span id="kpiWeekHrs">0h</span> <small id="kpiWeekTarget">/ 40h</small></div>
                <div class="ts-prog"><div class="ts-prog-bar" id="kpiWeekBar" style="width:0%;background:#2563eb;"></div></div>
                <div class="ts-muted" id="kpiWeekNote">-</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="ts-kpi-card">
                <div class="ts-kpi-label">Attendance this month</div>
                <div class="ts-kpi-val"><span id="kpiAttDays">0</span> <small id="kpiAttTotal">/ 0 days</small></div>
                <div class="ts-prog"><div class="ts-prog-bar" id="kpiAttBar" style="width:0%;background:#15803d;"></div></div>
                <div class="ts-muted" id="kpiAttNote">-</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="ts-kpi-card">
                <div class="ts-kpi-label">Leave remaining</div>
                <div class="ts-kpi-val"><span id="kpiLeaveLeft">0</span> <small>days</small></div>
                <div class="ts-prog"><div class="ts-prog-bar" id="kpiLeaveBar" style="width:0%;background:#b45309;"></div></div>
                <div class="ts-muted" id="kpiLeaveNote">-</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="ts-kpi-card">
                <div class="ts-kpi-label">Tasks completed</div>
                <div class="ts-kpi-val"><span id="kpiTasksDone">0</span> <small id="kpiTasksTotal">/ 0</small></div>
                <div class="ts-prog"><div class="ts-prog-bar" id="kpiTasksBar" style="width:0%;background:#7c3aed;"></div></div>
                <div class="ts-muted" id="kpiTasksNote">Monthly target</div>
            </div>
        </div>
    </div>

    <!-- Main 2-Col Area (Calendar + Leave/Holidays) -->
    <div class="row g-3 mb-3">
        <!-- Calendar Card -->
        <div class="col-lg-7">
            <div class="ts-card h-100">
                <div class="ts-card-head flex-wrap">
                    <div class="ts-cal-nav">
                        <button type="button" class="ts-cal-nav-btn" id="tsPrevMonthBtn"><i class="mdi mdi-chevron-left"></i></button>
                        <div class="text-center">
                            <h5 class="ts-card-title" id="tsMonthLabel">December 2026</h5>
                            <div class="ts-muted d-md-none">Attendance</div>
                        </div>
                        <button type="button" class="ts-cal-nav-btn" id="tsNextMonthBtn"><i class="mdi mdi-chevron-right"></i></button>
                    </div>
                    <div class="ts-legend">
                        <span><i class="ts-dot" style="background:#15803d;"></i>Present <strong id="legPresent">0</strong></span>
                        <span><i class="ts-dot" style="background:#dc2626;"></i>Absent <strong id="legAbsent">0</strong></span>
                        <span><i class="ts-dot" style="background:#b45309;"></i>Leave <strong id="legLeave">0</strong></span>
                        <span><i class="ts-dot" style="background:#cbd5e1;"></i>Weekend</span>
                    </div>
                </div>

                <div class="ts-cal-grid mb-1">
                    <div class="ts-cal-dow">Mon</div>
                    <div class="ts-cal-dow">Tue</div>
                    <div class="ts-cal-dow">Wed</div>
                    <div class="ts-cal-dow">Thu</div>
                    <div class="ts-cal-dow">Fri</div>
                    <div class="ts-cal-dow">Sat</div>
                    <div class="ts-cal-dow">Sun</div>
                </div>
                <div class="ts-cal-grid" id="tsCalendarGrid"></div>

                <!-- Selected Day Detail Strip -->
                <div class="ts-selected-strip" id="tsSelectedDayStrip">
                    <span class="ts-dot" style="background:#15803d;"></span>
                    <span>Select a day to view check-in and check-out details.</span>
                </div>

                <!-- Mobile Present / Absent / On leave summary pills -->
                <div class="ts-mobile-summary-pills">
                    <div class="ts-sum-pill is-p">
                        <div class="fw-bold fs-5" id="mobSumPresent">0</div>
                        <div class="small fw-semibold">Present</div>
                    </div>
                    <div class="ts-sum-pill is-a">
                        <div class="fw-bold fs-5" id="mobSumAbsent">0</div>
                        <div class="small fw-semibold">Absent</div>
                    </div>
                    <div class="ts-sum-pill is-l">
                        <div class="fw-bold fs-5" id="mobSumLeave">0</div>
                        <div class="small fw-semibold">On leave</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Dark Check-In / Out Bar (shown between calendar and leave balance on mobile) -->
        <div class="col-12 d-md-none">
            <div class="ts-mobile-punch-bar" id="tsMobilePunchBar">
                <div>
                    <div style="font-size:11px;color:#9ca3af;" id="mobPunchDate">Today</div>
                    <div class="fw-bold" style="font-size:15px;" id="mobPunchTitle">Not checked in</div>
                    <div style="font-size:11.5px;color:#d1d5db;" id="mobPunchSub">-</div>
                </div>
                <button type="button" id="tsMobilePunchBtn" class="ts-btn-danger d-none">Check out</button>
            </div>
        </div>

        <!-- Right Column: Leave Balance + Upcoming Holidays -->
        <div class="col-lg-5 d-flex flex-column gap-3">
            <!-- Leave Balance Card -->
            <div class="ts-card">
                <div class="ts-card-head">
                    <h5 class="ts-card-title">Leave balance</h5>
                    <span class="ts-muted" id="tsLeaveHeaderLeft">0 days left</span>
                </div>

                <!-- Desktop Leave Bars -->
                <div class="ts-desktop-only">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-dark">Paid Leave</span>
                            <span class="ts-muted" id="dskPaidText">0 left</span>
                        </div>
                        <div class="ts-prog mt-0"><div class="ts-prog-bar" id="dskPaidBar" style="width:60%;background:#2563eb;"></div></div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold text-dark">Casual / Sick Leave</span>
                            <span class="ts-muted" id="dskCasualText">0 left</span>
                        </div>
                        <div class="ts-prog mt-0"><div class="ts-prog-bar" id="dskCasualBar" style="width:50%;background:#0f766e;"></div></div>
                    </div>
                </div>

                <!-- Mobile Mini Leave Grid -->
                <div class="ts-leave-mini-grid">
                    <div class="ts-leave-mini-box">
                        <div class="ts-muted">Paid</div>
                        <div class="fw-bold fs-6 text-dark" id="mobPaidLeft">0</div>
                        <div class="ts-muted" style="font-size:10.5px;">available</div>
                    </div>
                    <div class="ts-leave-mini-box">
                        <div class="ts-muted">Casual</div>
                        <div class="fw-bold fs-6 text-dark" id="mobCasualLeft">0</div>
                        <div class="ts-muted" style="font-size:10.5px;">available</div>
                    </div>
                    <div class="ts-leave-mini-box">
                        <div class="ts-muted">Used</div>
                        <div class="fw-bold fs-6 text-dark" id="mobLeaveUsed">0</div>
                        <div class="ts-muted" style="font-size:10.5px;">this year</div>
                    </div>
                </div>

                <div id="tsUpcomingLeaveBox" class="d-none p-2 rounded border mb-2" style="background:#f8fafc;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold small text-dark" id="tsUpLeaveTitle">-</div>
                            <div class="ts-muted" style="font-size:11px;" id="tsUpLeaveSub">-</div>
                        </div>
                        <span class="badge bg-success-subtle text-success">Approved</span>
                    </div>
                </div>

                <button type="button" class="ts-btn-outline w-100 justify-content-center d-md-none mt-1 js-open-apply-leave-modal">
                    <i class="mdi mdi-plus"></i> Apply for leave
                </button>
            </div>

            <!-- Upcoming Holidays Card -->
            <div class="ts-card flex-grow-1">
                <div class="ts-card-head">
                    <h5 class="ts-card-title">Upcoming holidays</h5>
                </div>
                <div id="tsHolidaysList">
                    <div class="ts-muted">Loading holidays...</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom 3-Column Row -->
    <div class="row g-3">
        <!-- Weekly Hours Chart (Desktop) -->
        <div class="col-lg-4 ts-desktop-only">
            <div class="ts-card h-100">
                <div class="ts-card-head">
                    <h5 class="ts-card-title">Hours this week</h5>
                    <span class="ts-muted" id="tsWeeklyTargetTag">Target: 8h / day</span>
                </div>
                <div class="ts-week-bars" id="tsWeeklyBars"></div>
            </div>
        </div>

        <!-- Monthly Targets -->
        <div class="col-lg-4">
            <div class="ts-card h-100">
                <div class="ts-card-head">
                    <h5 class="ts-card-title" id="tsTargetsTitle">Monthly targets</h5>
                    <span class="ts-muted" id="tsDaysToGo">-</span>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Working hours</span>
                        <strong id="tsTgtHoursVal">0h / 0h</strong>
                    </div>
                    <div class="ts-prog mt-0"><div class="ts-prog-bar" id="tsTgtHoursBar" style="width:0%;background:#2563eb;"></div></div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Tasks completed</span>
                        <strong id="tsTgtTasksVal">0 / 0</strong>
                    </div>
                    <div class="ts-prog mt-0"><div class="ts-prog-bar" id="tsTgtTasksBar" style="width:0%;background:#2563eb;"></div></div>
                </div>
                <div>
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Attendance</span>
                        <strong id="tsTgtAttVal">0 days / 0 days</strong>
                    </div>
                    <div class="ts-prog mt-0"><div class="ts-prog-bar" id="tsTgtAttBar" style="width:0%;background:#2563eb;"></div></div>
                </div>
            </div>
        </div>

        <!-- My Tasks -->
        <div class="col-lg-4">
            <div class="ts-card h-100">
                <div class="ts-card-head">
                    <h5 class="ts-card-title">My tasks</h5>
                    <span class="ts-muted" id="tsTasksSummaryTag">0 of 0 done</span>
                </div>
                <div id="tsTasksList">
                    <div class="ts-muted">Loading tasks...</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Apply Leave Modal -->
<div class="modal fade" id="tsApplyLeaveModal" tabindex="-1" aria-labelledby="tsApplyLeaveModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header" style="background:#0b3d2e;color:#ffffff;">
                <h5 class="modal-title mb-0" id="tsApplyLeaveModalLabel">
                    <i class="mdi mdi-calendar-plus me-1"></i> Apply for Leave
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tsApplyLeaveForm" novalidate>
                <div class="modal-body row g-3">
                    <div class="col-12 d-none" id="tsApplyLeaveAlertWrap">
                        <div class="alert mb-0 py-2 px-3 small" id="tsApplyLeaveAlert" role="alert"></div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Leave Type <span class="text-danger">*</span></label>
                        <input type="hidden" name="leave_id" id="ts_leave_id" value="">
                        <div class="dropdown w-100">
                            <button type="button" class="ts-select-btn is-placeholder" id="tsLeaveTypeBtn" data-bs-toggle="dropdown" aria-expanded="false">
                                <span id="tsLeaveTypeLabel">Select Leave Type</span>
                                <i class="mdi mdi-chevron-down fs-5 text-muted"></i>
                            </button>
                            <ul class="dropdown-menu ts-select-menu" aria-labelledby="tsLeaveTypeBtn" id="tsLeaveTypeMenu">
                                <?php if (!empty($leaveTypes)) : ?>
                                    <?php foreach ($leaveTypes as $lt) : ?>
                                        <li>
                                            <button type="button" class="dropdown-item ts-leave-type-opt"
                                                data-value="<?= (int) $lt['id'] ?>"
                                                data-label="<?= esc($lt['leave_type']) ?>">
                                                <?= esc($lt['leave_type']) ?>
                                            </button>
                                        </li>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <li><span class="dropdown-item-text text-muted small">No leave types configured</span></li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Duration <span class="text-danger">*</span></label>
                        <div class="ts-dur-group">
                            <div class="ts-dur-option">
                                <input type="radio" name="leave_duration" id="ts_dur_full" value="full_day" checked>
                                <label class="ts-dur-label" for="ts_dur_full">
                                    <i class="mdi mdi-calendar-today"></i> Full Day
                                </label>
                            </div>
                            <div class="ts-dur-option">
                                <input type="radio" name="leave_duration" id="ts_dur_half" value="half_day">
                                <label class="ts-dur-label" for="ts_dur_half">
                                    <i class="mdi mdi-clock-time-four-outline"></i> Half Day (0.5)
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 d-none" id="tsHalfDayTypeWrap">
                        <label class="form-label fw-semibold">Half Day Session</label>
                        <select name="half_day_type" id="ts_half_day_type" class="form-select">
                            <option value="first_half">First Half (Morning)</option>
                            <option value="second_half">Second Half (Afternoon)</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Start Date <span class="text-danger">*</span></label>
                        <input type="date" name="start_date" id="ts_start_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-6" id="tsEndDateWrap">
                        <label class="form-label fw-semibold">End Date <span class="text-danger">*</span></label>
                        <input type="date" name="end_date" id="ts_end_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                    </div>
                    <div class="col-12">
                        <div class="ts-days-pill" id="tsLeaveDaysPreview"><i class="mdi mdi-calendar-clock"></i> Total Days: <strong>1</strong></div>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Reason <span class="text-danger">*</span></label>
                        <textarea name="reason" id="ts_leave_reason" class="form-control" rows="2" placeholder="Enter reason for leave..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="ts-modal-btn-cancel" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="ts-modal-btn-submit" id="tsApplyLeaveSubmitBtn">
                        <i class="mdi mdi-send"></i> Submit Leave
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    let activeEmpId = <?= (int) $selectedEmpId ?>;
    let activeMonth = '<?= esc($defaultMonth) ?>';
    let cachedDays = [];
    const csrfName = '<?= csrf_token() ?>';
    const csrfHash = '<?= csrf_hash() ?>';

    function escapeHtml(s) {
        const d = document.createElement('div');
        d.textContent = s ?? '';
        return d.innerHTML;
    }

    function shiftMonth(monthStr, delta) {
        const [y, m] = monthStr.split('-').map(Number);
        const dt = new Date(y, m - 1 + delta, 1);
        return `${dt.getFullYear()}-${String(dt.getMonth() + 1).padStart(2, '0')}`;
    }

    function selectDay(dayObj) {
        if (!dayObj) return;
        document.querySelectorAll('.ts-day-cell.is-selected').forEach(el => el.classList.remove('is-selected'));
        const cell = document.querySelector(`.ts-day-cell[data-date="${dayObj.date}"]`);
        if (cell) cell.classList.add('is-selected');

        const dotColor = dayObj.status === 'present' ? '#15803d'
            : (dayObj.status === 'absent' ? '#dc2626'
            : (dayObj.status === 'leave' ? '#b45309'
            : (dayObj.status === 'holiday' ? '#1d4ed8' : '#94a3b8')));

        document.getElementById('tsSelectedDayStrip').innerHTML = `
            <span class="ts-dot" style="background:${dotColor};"></span>
            <strong>${escapeHtml(dayObj.full_label)}</strong> &bull;
            <span>${escapeHtml(dayObj.status_label)}</span> &bull;
            <span class="ts-muted">Check-in ${escapeHtml(dayObj.check_in)} &bull; Check-out ${escapeHtml(dayObj.check_out)}</span>
        `;
    }

    function triggerPunch(isCheckedIn) {
        const targetId = isCheckedIn ? 'check-out-btn' : 'check-in-btn';
        const navBtn = document.getElementById(targetId);
        if (navBtn) {
            navBtn.click();
        } else {
            window.location.href = '<?= base_url('/dashboard') ?>';
        }
    }

    function renderTimesheet(d) {
        const emp = d.employee || {};
        const sum = d.summary || {};
        const todaySt = d.today_status || {};
        const lb = d.leave_balance || {};

        const hour = new Date().getHours();
        const greet = hour < 12 ? 'Good morning' : (hour < 17 ? 'Good afternoon' : 'Good evening');

        document.getElementById('tsMobileInitials').textContent = emp.initials || 'E';
        document.getElementById('tsMobileName').textContent = emp.name || 'Employee';
        document.getElementById('tsMobileMeta').textContent = `${emp.designation || ''} • ${emp.emp_code || ''}`;
        document.getElementById('tsDesktopGreeting').textContent = `${greet}, ${emp.first_name || emp.name || 'User'}`;
        document.getElementById('tsDesktopSub').textContent = `${d.today_label || ''} • ${todaySt.check_in_time ? ('Checked in at ' + todaySt.check_in_time) : (todaySt.working_label || '')}`;

        // Punch buttons (only for own profile, non-admin)
        const dskPunch = document.getElementById('tsDesktopPunchBtn');
        const mobPunch = document.getElementById('tsMobilePunchBtn');
        document.getElementById('mobPunchDate').textContent = `Today • ${d.today_short || ''}`;
        document.getElementById('mobPunchTitle').textContent = todaySt.check_in_time
            ? (todaySt.is_checked_in ? `Checked in at ${todaySt.check_in_time}` : `Checked out at ${todaySt.check_out_time}`)
            : 'Not checked in yet';
        document.getElementById('mobPunchSub').textContent = todaySt.working_label || '';

        if (emp.can_punch && !todaySt.is_checked_out) {
            const isIn = !!todaySt.is_checked_in;
            [dskPunch, mobPunch].forEach(btn => {
                btn.classList.remove('d-none', 'ts-btn-danger', 'ts-btn-primary');
                btn.classList.add(isIn ? 'ts-btn-danger' : 'ts-btn-primary');
                btn.textContent = isIn ? 'Check out' : 'Check in';
                btn.onclick = () => triggerPunch(isIn);
            });
        } else {
            dskPunch.classList.add('d-none');
            mobPunch.classList.add('d-none');
        }

        // KPI Row
        const wkHrs = Number(sum.weekly_hours || 0);
        const wkTgt = Number(sum.weekly_target || 40);
        document.getElementById('kpiWeekHrs').textContent = `${wkHrs}h`;
        document.getElementById('kpiWeekTarget').textContent = `/ ${wkTgt}h`;
        document.getElementById('kpiWeekBar').style.width = `${wkTgt > 0 ? Math.min(100, (wkHrs / wkTgt) * 100) : 0}%`;
        const wkLeft = Math.max(0, +(wkTgt - wkHrs).toFixed(1));
        document.getElementById('kpiWeekNote').textContent = wkLeft > 0 ? `${wkLeft}h left to reach target` : 'Weekly target achieved';

        const attElapsed = Math.max(Number(sum.elapsed_working_days || 0), 1);
        document.getElementById('kpiAttDays').textContent = sum.present || 0;
        document.getElementById('kpiAttTotal').textContent = `/ ${sum.elapsed_working_days || 0} days`;
        document.getElementById('kpiAttBar').style.width = `${Math.min(100, ((sum.present || 0) / attElapsed) * 100)}%`;
        document.getElementById('kpiAttNote').textContent = `${sum.absent || 0} absent • ${sum.leave || 0} on leave`;

        document.getElementById('kpiLeaveLeft').textContent = lb.total_left || 0;
        document.getElementById('kpiLeaveBar').style.width = `${Math.min(100, ((lb.total_left || 0) / Math.max((lb.total_left || 0) + (lb.used_year || 0), 1)) * 100)}%`;
        document.getElementById('kpiLeaveNote').textContent = lb.upcoming ? `${lb.upcoming.days} days planned (${lb.upcoming.label})` : `${lb.used_year || 0} days used this year`;

        const tDone = Number(sum.tasks_done || 0);
        const tTot = Number(sum.tasks_total || 0);
        document.getElementById('kpiTasksDone').textContent = tDone;
        document.getElementById('kpiTasksTotal').textContent = `/ ${tTot}`;
        document.getElementById('kpiTasksBar').style.width = `${tTot > 0 ? Math.min(100, (tDone / tTot) * 100) : 0}%`;

        // Calendar
        document.getElementById('tsMonthLabel').textContent = d.month_label || d.month;
        document.getElementById('legPresent').textContent = sum.present || 0;
        document.getElementById('legAbsent').textContent = sum.absent || 0;
        document.getElementById('legLeave').textContent = sum.leave || 0;
        document.getElementById('mobSumPresent').textContent = sum.present || 0;
        document.getElementById('mobSumAbsent').textContent = sum.absent || 0;
        document.getElementById('mobSumLeave').textContent = sum.leave || 0;

        cachedDays = Array.isArray(d.calendar_days) ? d.calendar_days : [];
        const grid = document.getElementById('tsCalendarGrid');
        grid.innerHTML = '';

        const blanks = Math.max(0, (Number(d.first_day_dow || 1)) - 1);
        for (let i = 0; i < blanks; i++) {
            const empCell = document.createElement('div');
            empCell.className = 'ts-day-cell is-empty';
            grid.appendChild(empCell);
        }

        let defaultSelected = null;
        cachedDays.forEach(dayObj => {
            const cell = document.createElement('div');
            cell.className = `ts-day-cell st-${dayObj.status}`;
            cell.dataset.date = dayObj.date;
            if (dayObj.is_today) {
                defaultSelected = dayObj;
            }
            const sub = dayObj.time_range ? dayObj.time_range : (dayObj.status === 'upcoming' ? '' : dayObj.status_label);
            cell.innerHTML = `
                <div class="ts-day-num">${dayObj.day}</div>
                ${sub ? `<div class="ts-day-sub">${escapeHtml(sub)}</div>` : ''}
            `;
            cell.addEventListener('click', () => selectDay(dayObj));
            grid.appendChild(cell);
        });
        selectDay(defaultSelected || cachedDays[0]);

        // Leave Balance
        document.getElementById('tsLeaveHeaderLeft').textContent = `${lb.total_left || 0} days left`;
        document.getElementById('dskPaidText').textContent = `${lb.paid || 0} days available`;
        document.getElementById('dskCasualText').textContent = `${lb.casual || 0} days available`;
        document.getElementById('mobPaidLeft').textContent = lb.paid || 0;
        document.getElementById('mobCasualLeft').textContent = lb.casual || 0;
        document.getElementById('mobLeaveUsed').textContent = lb.used_year || 0;

        const upBox = document.getElementById('tsUpcomingLeaveBox');
        if (lb.upcoming) {
            upBox.classList.remove('d-none');
            document.getElementById('tsUpLeaveTitle').textContent = `${lb.upcoming.label} • ${lb.upcoming.type}`;
            document.getElementById('tsUpLeaveSub').textContent = `Upcoming • ${lb.upcoming.days} day(s)`;
        } else {
            upBox.classList.add('d-none');
        }

        // Holidays
        const holList = document.getElementById('tsHolidaysList');
        const hols = Array.isArray(d.upcoming_holidays) ? d.upcoming_holidays : [];
        if (hols.length) {
            holList.innerHTML = hols.map(h => `
                <div class="ts-hol-item">
                    <div class="ts-hol-badge">
                        <span class="ts-hol-mon">${escapeHtml(h.month_short)}</span>
                        <span class="ts-hol-day">${escapeHtml(h.day_num)}</span>
                    </div>
                    <div>
                        <div class="fw-semibold text-dark small">${escapeHtml(h.title)}</div>
                        <div class="ts-muted" style="font-size:11.5px;">${escapeHtml(h.subtitle)}</div>
                    </div>
                </div>
            `).join('');
        } else {
            holList.innerHTML = '<div class="ts-muted">No upcoming holidays scheduled.</div>';
        }

        // Weekly Bars
        const barsEl = document.getElementById('tsWeeklyBars');
        const wkRows = Array.isArray(d.weekly_hours) ? d.weekly_hours : [];
        const maxBarH = Math.max(Number(sum.std_hours_day || 8), ...wkRows.map(x => Number(x.hours || 0)), 8);
        document.getElementById('tsWeeklyTargetTag').textContent = `Target: ${sum.std_hours_day || 8}h / day`;
        barsEl.innerHTML = wkRows.map(w => {
            const pct = maxBarH > 0 ? Math.max(3, Math.round((Number(w.hours || 0) / maxBarH) * 105)) : 4;
            return `
                <div class="ts-bar-col">
                    <div class="ts-bar-val">${w.hours > 0 ? w.hours + 'h' : '-'}</div>
                    <div class="ts-bar-fill ${w.is_today ? 'is-today' : ''}" style="height:${w.hours > 0 ? pct : 4}px;"></div>
                    <div class="ts-bar-day">${escapeHtml(w.day)}</div>
                </div>
            `;
        }).join('');

        // Monthly Targets
        document.getElementById('tsTargetsTitle').textContent = `${d.month_short || 'Monthly'} targets`;
        const remDays = Math.max(0, (sum.working_days_total || 0) - (sum.present || 0));
        document.getElementById('tsDaysToGo').textContent = `${remDays} days to go`;
        const tgtHrs = Math.max(Number(sum.target_hours || 0), 1);
        const wrkHrs = Number(sum.worked_hours || 0);
        document.getElementById('tsTgtHoursVal').textContent = `${wrkHrs}h / ${sum.target_hours || 0}h`;
        document.getElementById('tsTgtHoursBar').style.width = `${Math.min(100, (wrkHrs / tgtHrs) * 100)}%`;
        document.getElementById('tsTgtTasksVal').textContent = `${tDone} / ${tTot}`;
        document.getElementById('tsTgtTasksBar').style.width = `${tTot > 0 ? Math.min(100, (tDone / tTot) * 100) : 0}%`;
        const totWorkDays = Math.max(Number(sum.working_days_total || 0), 1);
        document.getElementById('tsTgtAttVal').textContent = `${sum.present || 0} days / ${sum.working_days_total || 0} days`;
        document.getElementById('tsTgtAttBar').style.width = `${Math.min(100, ((sum.present || 0) / totWorkDays) * 100)}%`;

        // My Tasks
        document.getElementById('tsTasksSummaryTag').textContent = `${tDone} of ${tTot} done`;
        const tList = document.getElementById('tsTasksList');
        const tasks = Array.isArray(d.tasks) ? d.tasks : [];
        if (tasks.length) {
            tList.innerHTML = tasks.slice(0, 6).map(t => {
                const pCls = t.priority === 'High' ? 'ts-prio-high' : (t.priority === 'Medium' ? 'ts-prio-medium' : 'ts-prio-low');
                return `
                    <div class="ts-task-item">
                        <div class="d-flex align-items-start gap-2">
                            <input type="checkbox" class="ts-task-check mt-1" data-task-id="${t.id}" ${t.is_done ? 'checked' : ''}>
                            <div>
                                <div class="small fw-semibold ${t.is_done ? 'text-decoration-line-through text-muted' : 'text-dark'}">${escapeHtml(t.title)}</div>
                                <div class="ts-muted" style="font-size:11px;">${escapeHtml(t.subtitle)}</div>
                            </div>
                        </div>
                        <span class="ts-prio ${pCls}">${escapeHtml(t.priority)}</span>
                    </div>
                `;
            }).join('');
        } else {
            tList.innerHTML = '<div class="ts-muted">No tasks assigned.</div>';
        }
    }

    function loadTimesheet() {
        const url = `<?= base_url('api/timesheet/data') ?>?employee_id=${encodeURIComponent(activeEmpId)}&month=${encodeURIComponent(activeMonth)}`;
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(res => {
                if (res && res.status && res.data) {
                    renderTimesheet(res.data);
                }
            });
    }

    document.getElementById('tsPrevMonthBtn').addEventListener('click', () => {
        activeMonth = shiftMonth(activeMonth, -1);
        function updateLeaveDaysPreview() {
        const isHalf = document.getElementById('ts_dur_half').checked;
        const halfWrap = document.getElementById('tsHalfDayTypeWrap');
        const endWrap = document.getElementById('tsEndDateWrap');
        const startEl = document.getElementById('ts_start_date');
        const endEl = document.getElementById('ts_end_date');
        const preview = document.getElementById('tsLeaveDaysPreview');

        if (isHalf) {
            halfWrap.classList.remove('d-none');
            endEl.value = startEl.value;
            endWrap.classList.add('d-none');
            preview.innerHTML = '<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>0.5</strong>';
            return;
        }
        halfWrap.classList.add('d-none');
        endWrap.classList.remove('d-none');
        if (startEl.value && (!endEl.value || endEl.value < startEl.value)) {
            endEl.value = startEl.value;
        }
        if (startEl.value && endEl.value) {
            const diff = Math.round((new Date(endEl.value) - new Date(startEl.value)) / 86400000) + 1;
            preview.innerHTML = `<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>${Math.max(1, diff)}</strong>`;
        }
    }

    document.querySelectorAll('.ts-leave-type-opt').forEach(opt => {
        opt.addEventListener('click', function () {
            const val = this.dataset.value || '';
            const lbl = this.dataset.label || 'Select Leave Type';
            document.getElementById('ts_leave_id').value = val;
            const btn = document.getElementById('tsLeaveTypeBtn');
            document.getElementById('tsLeaveTypeLabel').textContent = lbl;
            btn.classList.remove('is-placeholder', 'is-invalid');
            document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
        });
    });

    function showLeaveModalAlert(type, msg) {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        const alertEl = document.getElementById('tsApplyLeaveAlert');
        if (!wrap || !alertEl) return;
        alertEl.className = `alert mb-0 py-2 px-3 small ${type === 'success' ? 'alert-success' : 'alert-danger'}`;
        alertEl.textContent = msg;
        wrap.classList.remove('d-none');
    }

    function clearLeaveModalAlert() {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        if (wrap) wrap.classList.add('d-none');
        document.getElementById('tsLeaveTypeBtn')?.classList.remove('is-invalid');
    }

    document.querySelectorAll('.js-open-apply-leave-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const modalEl = document.getElementById('tsApplyLeaveModal');
            if (!modalEl) return;
            if (modalEl.parentNode !== document.body) {
                document.body.appendChild(modalEl);
            }
            clearLeaveModalAlert();
            updateLeaveDaysPreview();
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });

    ['ts_dur_full', 'ts_dur_half', 'ts_start_date', 'ts_end_date'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateLeaveDaysPreview);
    });

    const applyLeaveForm = document.getElementById('tsApplyLeaveForm');
    if (applyLeaveForm) {
        applyLeaveForm.addEventListener('submit', function (e) {
            e.preventDefault();
            clearLeaveModalAlert();
            const isHalf = document.getElementById('ts_dur_half').checked;
            const startDate = document.getElementById('ts_start_date').value;
            const endDate = isHalf ? startDate : document.getElementById('ts_end_date').value;
            const leaveId = document.getElementById('ts_leave_id').value;
            const reason = document.getElementById('ts_leave_reason').value.trim();
            const halfType = isHalf ? document.getElementById('ts_half_day_type').value : null;

            if (!leaveId) {
                document.getElementById('tsLeaveTypeBtn')?.classList.add('is-invalid');
                const msg = 'Please select a Leave Type.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Leave Type Required', text: msg });
                return;
            }
            if (!startDate || !endDate || !reason) {
                const msg = 'Please fill in Start Date, End Date, and Reason.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Required Fields', text: msg });
                return;
            }
            if (endDate < startDate) {
                const msg = 'End date cannot be before start date.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Invalid Dates', text: msg });
                return;
            }

            const diffDays = isHalf ? 0.5 : (Math.round((new Date(endDate) - new Date(startDate)) / 86400000) + 1);
            const btn = document.getElementById('tsApplyLeaveSubmitBtn');
            btn.disabled = true;

            const token = localStorage.getItem('token') || '';
            const headers = {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfHash,
                'X-Requested-With': 'XMLHttpRequest'
            };
            if (token) headers['Authorization'] = 'Bearer ' + token;

            fetch('<?= base_url('api/leave') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({
                    user_id: activeEmpId,
                    leave_id: leaveId,
                    leave_duration: isHalf ? 'half_day' : 'full_day',
                    half_day_type: halfType,
                    start_date: startDate,
                    end_date: endDate,
                    no_of_day: String(diffDays),
                    reason: reason
                })
            })
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                if (res && (res.status === 'success' || res.status === true)) {
                    const inst = bootstrap.Modal.getInstance(document.getElementById('tsApplyLeaveModal'));
                    if (inst) inst.hide();
                    applyLeaveForm.reset();
                    document.getElementById('ts_leave_id').value = '';
                    document.getElementById('tsLeaveTypeLabel').textContent = 'Select Leave Type';
                    document.getElementById('tsLeaveTypeBtn').classList.add('is-placeholder');
                    document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
                    Swal.fire({ icon: 'success', title: 'Leave Applied', text: res.message || 'Leave request submitted successfully.', timer: 2000, showConfirmButton: false });
                    loadTimesheet();
                } else {
                    const errMsg = typeof res?.message === 'object' ? Object.values(res.message).join(' ') : (res?.message || 'Failed to submit leave.');
                    showLeaveModalAlert('error', errMsg);
                    Swal.fire({ icon: 'error', title: 'Error', text: errMsg });
                }
            })
            .catch(() => {
                btn.disabled = false;
                const msg = 'Network error while submitting leave.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            });
        });
    }

    loadTimesheet();
    });
    document.getElementById('tsNextMonthBtn').addEventListener('click', () => {
        activeMonth = shiftMonth(activeMonth, 1);
        function updateLeaveDaysPreview() {
        const isHalf = document.getElementById('ts_dur_half').checked;
        const halfWrap = document.getElementById('tsHalfDayTypeWrap');
        const endWrap = document.getElementById('tsEndDateWrap');
        const startEl = document.getElementById('ts_start_date');
        const endEl = document.getElementById('ts_end_date');
        const preview = document.getElementById('tsLeaveDaysPreview');

        if (isHalf) {
            halfWrap.classList.remove('d-none');
            endEl.value = startEl.value;
            endWrap.classList.add('d-none');
            preview.innerHTML = '<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>0.5</strong>';
            return;
        }
        halfWrap.classList.add('d-none');
        endWrap.classList.remove('d-none');
        if (startEl.value && (!endEl.value || endEl.value < startEl.value)) {
            endEl.value = startEl.value;
        }
        if (startEl.value && endEl.value) {
            const diff = Math.round((new Date(endEl.value) - new Date(startEl.value)) / 86400000) + 1;
            preview.innerHTML = `<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>${Math.max(1, diff)}</strong>`;
        }
    }

    document.querySelectorAll('.ts-leave-type-opt').forEach(opt => {
        opt.addEventListener('click', function () {
            const val = this.dataset.value || '';
            const lbl = this.dataset.label || 'Select Leave Type';
            document.getElementById('ts_leave_id').value = val;
            const btn = document.getElementById('tsLeaveTypeBtn');
            document.getElementById('tsLeaveTypeLabel').textContent = lbl;
            btn.classList.remove('is-placeholder', 'is-invalid');
            document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
        });
    });

    function showLeaveModalAlert(type, msg) {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        const alertEl = document.getElementById('tsApplyLeaveAlert');
        if (!wrap || !alertEl) return;
        alertEl.className = `alert mb-0 py-2 px-3 small ${type === 'success' ? 'alert-success' : 'alert-danger'}`;
        alertEl.textContent = msg;
        wrap.classList.remove('d-none');
    }

    function clearLeaveModalAlert() {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        if (wrap) wrap.classList.add('d-none');
        document.getElementById('tsLeaveTypeBtn')?.classList.remove('is-invalid');
    }

    document.querySelectorAll('.js-open-apply-leave-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const modalEl = document.getElementById('tsApplyLeaveModal');
            if (!modalEl) return;
            if (modalEl.parentNode !== document.body) {
                document.body.appendChild(modalEl);
            }
            clearLeaveModalAlert();
            updateLeaveDaysPreview();
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });

    ['ts_dur_full', 'ts_dur_half', 'ts_start_date', 'ts_end_date'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateLeaveDaysPreview);
    });

    const applyLeaveForm = document.getElementById('tsApplyLeaveForm');
    if (applyLeaveForm) {
        applyLeaveForm.addEventListener('submit', function (e) {
            e.preventDefault();
            clearLeaveModalAlert();
            const isHalf = document.getElementById('ts_dur_half').checked;
            const startDate = document.getElementById('ts_start_date').value;
            const endDate = isHalf ? startDate : document.getElementById('ts_end_date').value;
            const leaveId = document.getElementById('ts_leave_id').value;
            const reason = document.getElementById('ts_leave_reason').value.trim();
            const halfType = isHalf ? document.getElementById('ts_half_day_type').value : null;

            if (!leaveId) {
                document.getElementById('tsLeaveTypeBtn')?.classList.add('is-invalid');
                const msg = 'Please select a Leave Type.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Leave Type Required', text: msg });
                return;
            }
            if (!startDate || !endDate || !reason) {
                const msg = 'Please fill in Start Date, End Date, and Reason.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Required Fields', text: msg });
                return;
            }
            if (endDate < startDate) {
                const msg = 'End date cannot be before start date.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Invalid Dates', text: msg });
                return;
            }

            const diffDays = isHalf ? 0.5 : (Math.round((new Date(endDate) - new Date(startDate)) / 86400000) + 1);
            const btn = document.getElementById('tsApplyLeaveSubmitBtn');
            btn.disabled = true;

            const token = localStorage.getItem('token') || '';
            const headers = {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfHash,
                'X-Requested-With': 'XMLHttpRequest'
            };
            if (token) headers['Authorization'] = 'Bearer ' + token;

            fetch('<?= base_url('api/leave') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({
                    user_id: activeEmpId,
                    leave_id: leaveId,
                    leave_duration: isHalf ? 'half_day' : 'full_day',
                    half_day_type: halfType,
                    start_date: startDate,
                    end_date: endDate,
                    no_of_day: String(diffDays),
                    reason: reason
                })
            })
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                if (res && (res.status === 'success' || res.status === true)) {
                    const inst = bootstrap.Modal.getInstance(document.getElementById('tsApplyLeaveModal'));
                    if (inst) inst.hide();
                    applyLeaveForm.reset();
                    document.getElementById('ts_leave_id').value = '';
                    document.getElementById('tsLeaveTypeLabel').textContent = 'Select Leave Type';
                    document.getElementById('tsLeaveTypeBtn').classList.add('is-placeholder');
                    document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
                    Swal.fire({ icon: 'success', title: 'Leave Applied', text: res.message || 'Leave request submitted successfully.', timer: 2000, showConfirmButton: false });
                    loadTimesheet();
                } else {
                    const errMsg = typeof res?.message === 'object' ? Object.values(res.message).join(' ') : (res?.message || 'Failed to submit leave.');
                    showLeaveModalAlert('error', errMsg);
                    Swal.fire({ icon: 'error', title: 'Error', text: errMsg });
                }
            })
            .catch(() => {
                btn.disabled = false;
                const msg = 'Network error while submitting leave.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            });
        });
    }

    loadTimesheet();
    });

    ['tsEmpSelectDesktop', 'tsEmpSelectMobile'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('change', function () {
                activeEmpId = this.value;
                ['tsEmpSelectDesktop', 'tsEmpSelectMobile'].forEach(other => {
                    const o = document.getElementById(other);
                    if (o && o !== this) o.value = this.value;
                });
                function updateLeaveDaysPreview() {
        const isHalf = document.getElementById('ts_dur_half').checked;
        const halfWrap = document.getElementById('tsHalfDayTypeWrap');
        const endWrap = document.getElementById('tsEndDateWrap');
        const startEl = document.getElementById('ts_start_date');
        const endEl = document.getElementById('ts_end_date');
        const preview = document.getElementById('tsLeaveDaysPreview');

        if (isHalf) {
            halfWrap.classList.remove('d-none');
            endEl.value = startEl.value;
            endWrap.classList.add('d-none');
            preview.innerHTML = '<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>0.5</strong>';
            return;
        }
        halfWrap.classList.add('d-none');
        endWrap.classList.remove('d-none');
        if (startEl.value && (!endEl.value || endEl.value < startEl.value)) {
            endEl.value = startEl.value;
        }
        if (startEl.value && endEl.value) {
            const diff = Math.round((new Date(endEl.value) - new Date(startEl.value)) / 86400000) + 1;
            preview.innerHTML = `<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>${Math.max(1, diff)}</strong>`;
        }
    }

    document.querySelectorAll('.ts-leave-type-opt').forEach(opt => {
        opt.addEventListener('click', function () {
            const val = this.dataset.value || '';
            const lbl = this.dataset.label || 'Select Leave Type';
            document.getElementById('ts_leave_id').value = val;
            const btn = document.getElementById('tsLeaveTypeBtn');
            document.getElementById('tsLeaveTypeLabel').textContent = lbl;
            btn.classList.remove('is-placeholder', 'is-invalid');
            document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
        });
    });

    function showLeaveModalAlert(type, msg) {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        const alertEl = document.getElementById('tsApplyLeaveAlert');
        if (!wrap || !alertEl) return;
        alertEl.className = `alert mb-0 py-2 px-3 small ${type === 'success' ? 'alert-success' : 'alert-danger'}`;
        alertEl.textContent = msg;
        wrap.classList.remove('d-none');
    }

    function clearLeaveModalAlert() {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        if (wrap) wrap.classList.add('d-none');
        document.getElementById('tsLeaveTypeBtn')?.classList.remove('is-invalid');
    }

    document.querySelectorAll('.js-open-apply-leave-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const modalEl = document.getElementById('tsApplyLeaveModal');
            if (!modalEl) return;
            if (modalEl.parentNode !== document.body) {
                document.body.appendChild(modalEl);
            }
            clearLeaveModalAlert();
            updateLeaveDaysPreview();
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });

    ['ts_dur_full', 'ts_dur_half', 'ts_start_date', 'ts_end_date'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateLeaveDaysPreview);
    });

    const applyLeaveForm = document.getElementById('tsApplyLeaveForm');
    if (applyLeaveForm) {
        applyLeaveForm.addEventListener('submit', function (e) {
            e.preventDefault();
            clearLeaveModalAlert();
            const isHalf = document.getElementById('ts_dur_half').checked;
            const startDate = document.getElementById('ts_start_date').value;
            const endDate = isHalf ? startDate : document.getElementById('ts_end_date').value;
            const leaveId = document.getElementById('ts_leave_id').value;
            const reason = document.getElementById('ts_leave_reason').value.trim();
            const halfType = isHalf ? document.getElementById('ts_half_day_type').value : null;

            if (!leaveId) {
                document.getElementById('tsLeaveTypeBtn')?.classList.add('is-invalid');
                const msg = 'Please select a Leave Type.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Leave Type Required', text: msg });
                return;
            }
            if (!startDate || !endDate || !reason) {
                const msg = 'Please fill in Start Date, End Date, and Reason.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Required Fields', text: msg });
                return;
            }
            if (endDate < startDate) {
                const msg = 'End date cannot be before start date.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Invalid Dates', text: msg });
                return;
            }

            const diffDays = isHalf ? 0.5 : (Math.round((new Date(endDate) - new Date(startDate)) / 86400000) + 1);
            const btn = document.getElementById('tsApplyLeaveSubmitBtn');
            btn.disabled = true;

            const token = localStorage.getItem('token') || '';
            const headers = {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfHash,
                'X-Requested-With': 'XMLHttpRequest'
            };
            if (token) headers['Authorization'] = 'Bearer ' + token;

            fetch('<?= base_url('api/leave') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({
                    user_id: activeEmpId,
                    leave_id: leaveId,
                    leave_duration: isHalf ? 'half_day' : 'full_day',
                    half_day_type: halfType,
                    start_date: startDate,
                    end_date: endDate,
                    no_of_day: String(diffDays),
                    reason: reason
                })
            })
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                if (res && (res.status === 'success' || res.status === true)) {
                    const inst = bootstrap.Modal.getInstance(document.getElementById('tsApplyLeaveModal'));
                    if (inst) inst.hide();
                    applyLeaveForm.reset();
                    document.getElementById('ts_leave_id').value = '';
                    document.getElementById('tsLeaveTypeLabel').textContent = 'Select Leave Type';
                    document.getElementById('tsLeaveTypeBtn').classList.add('is-placeholder');
                    document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
                    Swal.fire({ icon: 'success', title: 'Leave Applied', text: res.message || 'Leave request submitted successfully.', timer: 2000, showConfirmButton: false });
                    loadTimesheet();
                } else {
                    const errMsg = typeof res?.message === 'object' ? Object.values(res.message).join(' ') : (res?.message || 'Failed to submit leave.');
                    showLeaveModalAlert('error', errMsg);
                    Swal.fire({ icon: 'error', title: 'Error', text: errMsg });
                }
            })
            .catch(() => {
                btn.disabled = false;
                const msg = 'Network error while submitting leave.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            });
        });
    }

    loadTimesheet();
            });
        }
    });

    document.addEventListener('change', function (e) {
        const cb = e.target.closest('.ts-task-check');
        if (!cb) return;
        const taskId = cb.dataset.taskId;
        fetch('<?= base_url('api/timesheet/toggle-task') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded', 'X-Requested-With': 'XMLHttpRequest' },
            body: new URLSearchParams({ [csrfName]: csrfHash, task_id: taskId })
        })
        .then(r => r.json())
        .then(res => {
            if (res && res.status) {
                function updateLeaveDaysPreview() {
        const isHalf = document.getElementById('ts_dur_half').checked;
        const halfWrap = document.getElementById('tsHalfDayTypeWrap');
        const endWrap = document.getElementById('tsEndDateWrap');
        const startEl = document.getElementById('ts_start_date');
        const endEl = document.getElementById('ts_end_date');
        const preview = document.getElementById('tsLeaveDaysPreview');

        if (isHalf) {
            halfWrap.classList.remove('d-none');
            endEl.value = startEl.value;
            endWrap.classList.add('d-none');
            preview.innerHTML = '<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>0.5</strong>';
            return;
        }
        halfWrap.classList.add('d-none');
        endWrap.classList.remove('d-none');
        if (startEl.value && (!endEl.value || endEl.value < startEl.value)) {
            endEl.value = startEl.value;
        }
        if (startEl.value && endEl.value) {
            const diff = Math.round((new Date(endEl.value) - new Date(startEl.value)) / 86400000) + 1;
            preview.innerHTML = `<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>${Math.max(1, diff)}</strong>`;
        }
    }

    document.querySelectorAll('.ts-leave-type-opt').forEach(opt => {
        opt.addEventListener('click', function () {
            const val = this.dataset.value || '';
            const lbl = this.dataset.label || 'Select Leave Type';
            document.getElementById('ts_leave_id').value = val;
            const btn = document.getElementById('tsLeaveTypeBtn');
            document.getElementById('tsLeaveTypeLabel').textContent = lbl;
            btn.classList.remove('is-placeholder', 'is-invalid');
            document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
        });
    });

    function showLeaveModalAlert(type, msg) {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        const alertEl = document.getElementById('tsApplyLeaveAlert');
        if (!wrap || !alertEl) return;
        alertEl.className = `alert mb-0 py-2 px-3 small ${type === 'success' ? 'alert-success' : 'alert-danger'}`;
        alertEl.textContent = msg;
        wrap.classList.remove('d-none');
    }

    function clearLeaveModalAlert() {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        if (wrap) wrap.classList.add('d-none');
        document.getElementById('tsLeaveTypeBtn')?.classList.remove('is-invalid');
    }

    document.querySelectorAll('.js-open-apply-leave-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const modalEl = document.getElementById('tsApplyLeaveModal');
            if (!modalEl) return;
            if (modalEl.parentNode !== document.body) {
                document.body.appendChild(modalEl);
            }
            clearLeaveModalAlert();
            updateLeaveDaysPreview();
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });

    ['ts_dur_full', 'ts_dur_half', 'ts_start_date', 'ts_end_date'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateLeaveDaysPreview);
    });

    const applyLeaveForm = document.getElementById('tsApplyLeaveForm');
    if (applyLeaveForm) {
        applyLeaveForm.addEventListener('submit', function (e) {
            e.preventDefault();
            clearLeaveModalAlert();
            const isHalf = document.getElementById('ts_dur_half').checked;
            const startDate = document.getElementById('ts_start_date').value;
            const endDate = isHalf ? startDate : document.getElementById('ts_end_date').value;
            const leaveId = document.getElementById('ts_leave_id').value;
            const reason = document.getElementById('ts_leave_reason').value.trim();
            const halfType = isHalf ? document.getElementById('ts_half_day_type').value : null;

            if (!leaveId) {
                document.getElementById('tsLeaveTypeBtn')?.classList.add('is-invalid');
                const msg = 'Please select a Leave Type.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Leave Type Required', text: msg });
                return;
            }
            if (!startDate || !endDate || !reason) {
                const msg = 'Please fill in Start Date, End Date, and Reason.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Required Fields', text: msg });
                return;
            }
            if (endDate < startDate) {
                const msg = 'End date cannot be before start date.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Invalid Dates', text: msg });
                return;
            }

            const diffDays = isHalf ? 0.5 : (Math.round((new Date(endDate) - new Date(startDate)) / 86400000) + 1);
            const btn = document.getElementById('tsApplyLeaveSubmitBtn');
            btn.disabled = true;

            const token = localStorage.getItem('token') || '';
            const headers = {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfHash,
                'X-Requested-With': 'XMLHttpRequest'
            };
            if (token) headers['Authorization'] = 'Bearer ' + token;

            fetch('<?= base_url('api/leave') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({
                    user_id: activeEmpId,
                    leave_id: leaveId,
                    leave_duration: isHalf ? 'half_day' : 'full_day',
                    half_day_type: halfType,
                    start_date: startDate,
                    end_date: endDate,
                    no_of_day: String(diffDays),
                    reason: reason
                })
            })
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                if (res && (res.status === 'success' || res.status === true)) {
                    const inst = bootstrap.Modal.getInstance(document.getElementById('tsApplyLeaveModal'));
                    if (inst) inst.hide();
                    applyLeaveForm.reset();
                    document.getElementById('ts_leave_id').value = '';
                    document.getElementById('tsLeaveTypeLabel').textContent = 'Select Leave Type';
                    document.getElementById('tsLeaveTypeBtn').classList.add('is-placeholder');
                    document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
                    Swal.fire({ icon: 'success', title: 'Leave Applied', text: res.message || 'Leave request submitted successfully.', timer: 2000, showConfirmButton: false });
                    loadTimesheet();
                } else {
                    const errMsg = typeof res?.message === 'object' ? Object.values(res.message).join(' ') : (res?.message || 'Failed to submit leave.');
                    showLeaveModalAlert('error', errMsg);
                    Swal.fire({ icon: 'error', title: 'Error', text: errMsg });
                }
            })
            .catch(() => {
                btn.disabled = false;
                const msg = 'Network error while submitting leave.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            });
        });
    }

    loadTimesheet();
            }
        });
    });

    function updateLeaveDaysPreview() {
        const isHalf = document.getElementById('ts_dur_half').checked;
        const halfWrap = document.getElementById('tsHalfDayTypeWrap');
        const endWrap = document.getElementById('tsEndDateWrap');
        const startEl = document.getElementById('ts_start_date');
        const endEl = document.getElementById('ts_end_date');
        const preview = document.getElementById('tsLeaveDaysPreview');

        if (isHalf) {
            halfWrap.classList.remove('d-none');
            endEl.value = startEl.value;
            endWrap.classList.add('d-none');
            preview.innerHTML = '<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>0.5</strong>';
            return;
        }
        halfWrap.classList.add('d-none');
        endWrap.classList.remove('d-none');
        if (startEl.value && (!endEl.value || endEl.value < startEl.value)) {
            endEl.value = startEl.value;
        }
        if (startEl.value && endEl.value) {
            const diff = Math.round((new Date(endEl.value) - new Date(startEl.value)) / 86400000) + 1;
            preview.innerHTML = `<i class="mdi mdi-calendar-clock"></i> Total Days: <strong>${Math.max(1, diff)}</strong>`;
        }
    }

    document.querySelectorAll('.ts-leave-type-opt').forEach(opt => {
        opt.addEventListener('click', function () {
            const val = this.dataset.value || '';
            const lbl = this.dataset.label || 'Select Leave Type';
            document.getElementById('ts_leave_id').value = val;
            const btn = document.getElementById('tsLeaveTypeBtn');
            document.getElementById('tsLeaveTypeLabel').textContent = lbl;
            btn.classList.remove('is-placeholder', 'is-invalid');
            document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
            this.classList.add('active');
        });
    });

    function showLeaveModalAlert(type, msg) {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        const alertEl = document.getElementById('tsApplyLeaveAlert');
        if (!wrap || !alertEl) return;
        alertEl.className = `alert mb-0 py-2 px-3 small ${type === 'success' ? 'alert-success' : 'alert-danger'}`;
        alertEl.textContent = msg;
        wrap.classList.remove('d-none');
    }

    function clearLeaveModalAlert() {
        const wrap = document.getElementById('tsApplyLeaveAlertWrap');
        if (wrap) wrap.classList.add('d-none');
        document.getElementById('tsLeaveTypeBtn')?.classList.remove('is-invalid');
    }

    document.querySelectorAll('.js-open-apply-leave-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            const modalEl = document.getElementById('tsApplyLeaveModal');
            if (!modalEl) return;
            if (modalEl.parentNode !== document.body) {
                document.body.appendChild(modalEl);
            }
            clearLeaveModalAlert();
            updateLeaveDaysPreview();
            bootstrap.Modal.getOrCreateInstance(modalEl).show();
        });
    });

    ['ts_dur_full', 'ts_dur_half', 'ts_start_date', 'ts_end_date'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('change', updateLeaveDaysPreview);
    });

    const applyLeaveForm = document.getElementById('tsApplyLeaveForm');
    if (applyLeaveForm) {
        applyLeaveForm.addEventListener('submit', function (e) {
            e.preventDefault();
            clearLeaveModalAlert();
            const isHalf = document.getElementById('ts_dur_half').checked;
            const startDate = document.getElementById('ts_start_date').value;
            const endDate = isHalf ? startDate : document.getElementById('ts_end_date').value;
            const leaveId = document.getElementById('ts_leave_id').value;
            const reason = document.getElementById('ts_leave_reason').value.trim();
            const halfType = isHalf ? document.getElementById('ts_half_day_type').value : null;

            if (!leaveId) {
                document.getElementById('tsLeaveTypeBtn')?.classList.add('is-invalid');
                const msg = 'Please select a Leave Type.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Leave Type Required', text: msg });
                return;
            }
            if (!startDate || !endDate || !reason) {
                const msg = 'Please fill in Start Date, End Date, and Reason.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Required Fields', text: msg });
                return;
            }
            if (endDate < startDate) {
                const msg = 'End date cannot be before start date.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'warning', title: 'Invalid Dates', text: msg });
                return;
            }

            const diffDays = isHalf ? 0.5 : (Math.round((new Date(endDate) - new Date(startDate)) / 86400000) + 1);
            const btn = document.getElementById('tsApplyLeaveSubmitBtn');
            btn.disabled = true;

            const token = localStorage.getItem('token') || '';
            const headers = {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfHash,
                'X-Requested-With': 'XMLHttpRequest'
            };
            if (token) headers['Authorization'] = 'Bearer ' + token;

            fetch('<?= base_url('api/leave') ?>', {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({
                    user_id: activeEmpId,
                    leave_id: leaveId,
                    leave_duration: isHalf ? 'half_day' : 'full_day',
                    half_day_type: halfType,
                    start_date: startDate,
                    end_date: endDate,
                    no_of_day: String(diffDays),
                    reason: reason
                })
            })
            .then(r => r.json())
            .then(res => {
                btn.disabled = false;
                if (res && (res.status === 'success' || res.status === true)) {
                    const inst = bootstrap.Modal.getInstance(document.getElementById('tsApplyLeaveModal'));
                    if (inst) inst.hide();
                    applyLeaveForm.reset();
                    document.getElementById('ts_leave_id').value = '';
                    document.getElementById('tsLeaveTypeLabel').textContent = 'Select Leave Type';
                    document.getElementById('tsLeaveTypeBtn').classList.add('is-placeholder');
                    document.querySelectorAll('.ts-leave-type-opt').forEach(o => o.classList.remove('active'));
                    Swal.fire({ icon: 'success', title: 'Leave Applied', text: res.message || 'Leave request submitted successfully.', timer: 2000, showConfirmButton: false });
                    loadTimesheet();
                } else {
                    const errMsg = typeof res?.message === 'object' ? Object.values(res.message).join(' ') : (res?.message || 'Failed to submit leave.');
                    showLeaveModalAlert('error', errMsg);
                    Swal.fire({ icon: 'error', title: 'Error', text: errMsg });
                }
            })
            .catch(() => {
                btn.disabled = false;
                const msg = 'Network error while submitting leave.';
                showLeaveModalAlert('error', msg);
                Swal.fire({ icon: 'error', title: 'Error', text: msg });
            });
        });
    }

    loadTimesheet();
})();
</script>
<?= $this->endSection(); ?>
