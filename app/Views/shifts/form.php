<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<?php
$isEdit = !empty($shift);
$shiftId = $isEdit ? (int) $shift['id'] : 0;
$selectedDays = $isEdit
    ? ($shift['working_days_array'] ?? [])
    : ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
$allDays = ['Mon' => 'Monday', 'Tue' => 'Tuesday', 'Wed' => 'Wednesday', 'Thu' => 'Thursday', 'Fri' => 'Friday', 'Sat' => 'Saturday', 'Sun' => 'Sunday'];
$startVal = $isEdit ? substr((string) $shift['start_time'], 0, 5) : '09:00';
$endVal   = $isEdit ? substr((string) $shift['end_time'], 0, 5) : '18:00';
$lStartVal = ($isEdit && !empty($shift['lunch_start_time'])) ? substr((string) $shift['lunch_start_time'], 0, 5) : '';
$lEndVal   = ($isEdit && !empty($shift['lunch_end_time'])) ? substr((string) $shift['lunch_end_time'], 0, 5) : '';
$graceVal  = $isEdit ? (int) $shift['grace_minutes'] : 0;
$statusVal = $isEdit ? strtolower((string) ($shift['status'] ?? 'active')) : 'active';
?>

<style>
    .shift-step-card {
        border: 1px solid #e6ecf2;
        border-radius: 12px;
        background: #ffffff;
        padding: 16px 18px;
        margin-bottom: 14px;
    }
    .shift-step-badge {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: var(--hr-primary, #0b3d2e);
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .shift-summary-card {
        border: 1px solid #dbe4ee;
        border-radius: 14px;
        background: #f8fafc;
        padding: 18px;
        position: sticky;
        top: 84px;
    }
    .shift-metric-box {
        background: #ffffff;
        border: 1px solid #e6ecf2;
        border-radius: 10px;
        padding: 10px 12px;
        margin-bottom: 10px;
    }
    .shift-day-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 12px;
        border-radius: 8px;
        border: 1px solid #dbe2ea;
        background: #fff;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        user-select: none;
    }
    .shift-day-chip:has(input:checked) {
        background: #ecfdf5;
        border-color: #0d9488;
        color: #0f766e;
        font-weight: 600;
    }
    .shift-chip-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        font-size: 12.5px;
        font-weight: 600;
        line-height: 1.2;
        border-radius: 7px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #1e293b;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .shift-chip-btn:hover,
    .shift-chip-btn:focus-visible {
        background: #ecfdf5;
        border-color: var(--hr-primary, #0b3d2e);
        color: var(--hr-primary-text, #0b3d2e);
        outline: none;
    }
    .shift-status-box {
        min-height: 44px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        background: #f8fafc;
        padding: 0 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        cursor: pointer;
        margin-bottom: 0;
        user-select: none;
    }
    .shift-status-box:hover {
        border-color: #cbd5e1;
        background: #f1f5f9;
    }
    .shift-status-switch {
        padding-left: 0 !important;
        margin: 0 !important;
        min-height: auto;
        display: inline-flex;
        align-items: center;
    }
    .shift-status-switch #status_toggle {
        margin: 0 !important;
        float: none !important;
        width: 42px;
        height: 22px;
        cursor: pointer;
        flex-shrink: 0;
    }
    .shift-error-text {
        color: #dc2626;
        font-size: 12px;
        margin-top: 4px;
        min-height: 16px;
    }
    .is-invalid-field {
        border-color: #dc2626 !important;
    }
    @media (max-width: 767.98px) {
        .content-wrapper:has(.shift-form-page) {
            padding: 0 0 70px 0 !important;
        }
        .shift-form-page {
            margin: 0 !important;
        }
        .shift-form-page > .col-lg-12 {
            padding: 0 !important;
        }
        .shift-form-page > .col-lg-12 > .card {
            margin: 0 !important;
            border-radius: 0 !important;
            box-shadow: none !important;
            background: #ffffff !important;
        }
        .shift-form-page > .col-lg-12 > .card > .card-body {
            padding: 10px 10px 14px 10px !important;
        }
        .shift-form-page .card-body > .d-flex.justify-content-between {
            gap: 8px !important;
            margin-bottom: 12px !important;
        }
        .shift-form-page .shift-step-card {
            padding: 12px !important;
            margin-bottom: 10px !important;
            border-radius: 10px;
        }
        .shift-form-page .shift-summary-card {
            padding: 12px !important;
            position: static;
            border-radius: 10px;
        }
    }
    .shift-select-wrap {
        position: relative;
        width: 100%;
    }
    .shift-select-trigger {
        width: 100%;
        display: flex;
        align-items: center;
        text-align: left;
        cursor: pointer;
        padding: 0 2.25rem 0 0.75rem;
        font-size: 0.875rem;
        line-height: 1.2;
    }
    .shift-select-trigger.is-placeholder {
        color: #64748b;
    }
    .shift-select-menu {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        width: 100%;
        max-width: 100%;
        max-height: 220px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
        padding: 4px;
        z-index: 1060;
        display: none;
    }
    .shift-select-wrap.open .shift-select-menu {
        display: block;
    }
    .shift-select-option {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        text-align: left;
        border: 0;
        background: transparent;
        color: #1e293b;
        font-size: 13.5px;
        font-weight: 500;
        padding: 8px 10px;
        border-radius: 6px;
        cursor: pointer;
    }
    .shift-select-option:hover,
    .shift-select-option:focus-visible {
        background: #f1f5f9;
        color: #0f172a;
        outline: none;
    }
    .shift-select-option.active {
        background: #ecfdf5;
        color: var(--hr-primary-text, #0b3d2e);
        font-weight: 600;
    }
    .shift-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        height: 34px;
        padding: 0 13px;
        border-radius: 8px;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        color: #1e293b !important;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05);
        transition: all 0.15s ease;
        white-space: nowrap;
        flex-shrink: 0;
    }
    .shift-back-btn i {
        font-size: 15px;
        color: var(--hr-primary, #0b3d2e);
        line-height: 1;
    }
    .shift-back-btn:hover,
    .shift-back-btn:focus-visible {
        background: #ecfdf5;
        border-color: var(--hr-primary, #0b3d2e);
        color: var(--hr-primary-text, #0b3d2e) !important;
        box-shadow: 0 2px 6px rgba(11, 61, 46, 0.1);
        outline: none;
    }
</style>

<div class="row shift-form-page">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                <div>
                    <h4 class="card-title fw-bold mb-1">
                        <i class="mdi mdi-clock-edit-outline text-primary me-1"></i>
                        <?= $isEdit ? 'Edit Shift: ' . esc($shift['shift_name']) : 'Create New Shift' ?>
                    </h4>
                    <small class="text-muted">Configure shift hours, optional lunch break, grace period, and working days step by step</small>
                </div>
                <a href="<?= base_url('shifts') ?>" class="shift-back-btn">
                    <i class="mdi mdi-arrow-left"></i>
                    <span>Back to Shifts</span>
                </a>
            </div>

            <form id="shiftForm" novalidate>
                <input type="hidden" id="shift_id" value="<?= $shiftId ?>">

                <div class="row g-3">
                    <!-- Left Step-by-Step Sections -->
                    <div class="col-lg-8">
                        <!-- Step 1: Select Branch & Shift Name -->
                        <div class="shift-step-card">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="shift-step-badge">1</span>
                                <h6 class="fw-bold mb-0">Select Branch &amp; Shift Name</h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="branchSelectTrigger" class="form-label fw-semibold">Branch <span class="text-danger">*</span></label>
                                    <div class="shift-select-wrap" id="branchSelectWrap">
                                        <select id="branch_id" name="branch_id" class="d-none">
                                            <option value="">Select a branch</option>
                                            <?php foreach ($branches as $br): ?>
                                                <option value="<?= (int) $br['id'] ?>" <?= ((int) $br['id'] === (int) ($selectedBranchId ?? 0)) ? 'selected' : '' ?>>
                                                    <?= esc($br['name']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="button" id="branchSelectTrigger" class="form-select shift-select-trigger" aria-haspopup="listbox" aria-expanded="false">
                                            <span class="text-truncate" id="branchSelectText">Select a branch</span>
                                        </button>
                                        <div class="shift-select-menu" id="branchSelectMenu" role="listbox"></div>
                                    </div>
                                    <div class="shift-error-text" id="err-branch_id"></div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="shift_name" class="form-label fw-semibold">Shift Name <span class="text-danger">*</span></label>
                                    <input type="text" id="shift_name" name="shift_name" class="form-control" maxlength="150"
                                           value="<?= esc($isEdit ? $shift['shift_name'] : '') ?>"
                                           placeholder="e.g. Morning Shift, Night Shift">
                                    <div class="form-text">Must be unique within the selected branch.</div>
                                    <div class="shift-error-text" id="err-shift_name"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 2: Shift Start & End Time -->
                        <div class="shift-step-card">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="shift-step-badge">2</span>
                                    <h6 class="fw-bold mb-0">Shift Start Time &amp; End Time</h6>
                                </div>
                                <span id="nightShiftBadge" class="badge bg-primary-subtle text-primary d-none">
                                    <i class="mdi mdi-weather-night me-1"></i> Night Shift (Crosses Midnight)
                                </span>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="start_time" class="form-label fw-semibold">Shift Start Time <span class="text-danger">*</span></label>
                                    <input type="time" id="start_time" name="start_time" class="form-control" value="<?= esc($startVal) ?>">
                                    <div class="shift-error-text" id="err-start_time"></div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="end_time" class="form-label fw-semibold">Shift End Time <span class="text-danger">*</span></label>
                                    <input type="time" id="end_time" name="end_time" class="form-control" value="<?= esc($endVal) ?>">
                                    <div class="form-text">If end time is earlier than start time, it is treated as a night shift.</div>
                                    <div class="shift-error-text" id="err-end_time"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 3: Lunch Time (Optional) -->
                        <div class="shift-step-card">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="shift-step-badge">3</span>
                                    <h6 class="fw-bold mb-0">Lunch Break (Optional)</h6>
                                </div>
                                <button type="button" id="clearLunchBtn" class="shift-chip-btn"><i class="mdi mdi-close-circle-outline"></i> Clear Lunch</button>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="lunch_start_time" class="form-label fw-semibold">Lunch Start Time</label>
                                    <input type="time" id="lunch_start_time" name="lunch_start_time" class="form-control" value="<?= esc($lStartVal) ?>">
                                    <div class="shift-error-text" id="err-lunch_start_time"></div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="lunch_end_time" class="form-label fw-semibold">Lunch End Time</label>
                                    <input type="time" id="lunch_end_time" name="lunch_end_time" class="form-control" value="<?= esc($lEndVal) ?>">
                                    <div class="shift-error-text" id="err-lunch_end_time"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Step 4: Grace Minutes, Working Days & Status -->
                        <div class="shift-step-card">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="shift-step-badge">4</span>
                                <h6 class="fw-bold mb-0">Grace Allowance, Working Days &amp; Status</h6>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label for="grace_minutes" class="form-label fw-semibold">Grace Minutes (Late Allowance)</label>
                                    <input type="number" id="grace_minutes" name="grace_minutes" class="form-control" min="0" max="240" value="<?= (int) $graceVal ?>">
                                    <div class="form-text">Allowed minutes after start time before marking Late.</div>
                                    <div class="shift-error-text" id="err-grace_minutes"></div>
                                </div>
                                <div class="col-sm-6">
                                    <label for="status_toggle" class="form-label fw-semibold d-block">Status</label>
                                    <label for="status_toggle" class="shift-status-box">
                                        <span class="fw-semibold text-dark" id="statusToggleLabel">
                                            <?= $statusVal === 'active' ? 'Active' : 'Inactive' ?>
                                        </span>
                                        <span class="form-check form-switch shift-status-switch">
                                            <input class="form-check-input" type="checkbox" role="switch" id="status_toggle" <?= $statusVal === 'active' ? 'checked' : '' ?>>
                                        </span>
                                    </label>
                                </div>
                            </div>

                            <div>
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                                    <label class="form-label fw-semibold mb-0">Working Days <span class="text-danger">*</span></label>
                                    <div class="d-flex flex-wrap gap-2">
                                        <button type="button" class="shift-chip-btn js-day-preset" data-days="Mon,Tue,Wed,Thu,Fri">Mon–Fri</button>
                                        <button type="button" class="shift-chip-btn js-day-preset" data-days="Mon,Tue,Wed,Thu,Fri,Sat">Mon–Sat</button>
                                        <button type="button" class="shift-chip-btn js-day-preset" data-days="Mon,Tue,Wed,Thu,Fri,Sat,Sun">All</button>
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap gap-2" id="workingDaysGroup">
                                    <?php foreach ($allDays as $short => $full): ?>
                                        <label class="shift-day-chip">
                                            <input type="checkbox" class="form-check-input m-0 js-work-day" name="working_days[]" value="<?= $short ?>"
                                                   <?= in_array($short, $selectedDays, true) ? 'checked' : '' ?>>
                                            <span><?= $short ?></span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                                <div class="shift-error-text" id="err-working_days"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Sticky Calculated Summary -->
                    <div class="col-lg-4">
                        <div class="shift-summary-card">
                            <h6 class="fw-bold mb-1">Calculated Shift Summary</h6>
                            <p class="text-muted small mb-3">Updates live based on your selected shift &amp; lunch times.</p>

                            <div class="shift-metric-box">
                                <div class="text-muted small">Shift Type</div>
                                <div class="fw-bold fs-6" id="calcShiftType">Day Shift</div>
                            </div>

                            <div class="shift-metric-box">
                                <div class="text-muted small">Total Shift Hours</div>
                                <div class="fw-bold fs-5 text-dark" id="calcTotalHours">9h 00m</div>
                            </div>

                            <div class="shift-metric-box">
                                <div class="text-muted small">Lunch Duration</div>
                                <div class="fw-bold fs-5 text-warning" id="calcLunchDuration">0h 00m</div>
                            </div>

                            <div class="shift-metric-box border-success">
                                <div class="text-muted small">Net Working Hours</div>
                                <div class="fw-bold fs-4 text-success" id="calcNetHours">9h 00m</div>
                            </div>

                            <div class="d-grid gap-2 mt-3">
                                <button type="submit" id="saveShiftBtn" class="btn hr-btnbg fw-semibold py-2">
                                    <i class="mdi mdi-content-save-outline me-1"></i>
                                    <?= $isEdit ? 'Update Shift' : 'Save Shift' ?>
                                </button>
                                <a href="<?= base_url('shifts') ?>" class="btn btn-light border">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const shiftId = parseInt(document.getElementById('shift_id').value || '0', 10);

    function apiHeaders(extra = {}) {
        const h = Object.assign({}, extra);
        if (token) h['Authorization'] = 'Bearer ' + token;
        return h;
    }

    function timeToMinutes(val) {
        if (!val || !val.includes(':')) return null;
        const [h, m] = val.split(':').map(n => parseInt(n, 10));
        if (isNaN(h) || isNaN(m) || h < 0 || h > 23 || m < 0 || m > 59) return null;
        return (h * 60) + m;
    }

    function fmtMins(mins) {
        mins = Math.max(0, mins);
        return `${Math.floor(mins / 60)}h ${String(mins % 60).padStart(2, '0')}m`;
    }

    function clearErrors() {
        document.querySelectorAll('.shift-error-text').forEach(el => el.textContent = '');
        document.querySelectorAll('.is-invalid-field').forEach(el => el.classList.remove('is-invalid-field'));
    }

    function setFieldError(field, msg) {
        const errEl = document.getElementById('err-' + field);
        if (errEl) errEl.textContent = msg || '';
        const inputEl = document.getElementById(field);
        if (inputEl) inputEl.classList.toggle('is-invalid-field', Boolean(msg));
        if (field === 'branch_id') {
            const triggerEl = document.getElementById('branchSelectTrigger');
            if (triggerEl) triggerEl.classList.toggle('is-invalid-field', Boolean(msg));
        }
    }

    (function initCustomBranchDropdown() {
        const nativeSelect = document.getElementById('branch_id');
        const wrap = document.getElementById('branchSelectWrap');
        const trigger = document.getElementById('branchSelectTrigger');
        const menu = document.getElementById('branchSelectMenu');
        if (!nativeSelect || !wrap || !trigger || !menu) return;

        function renderOptions() {
            menu.innerHTML = '';
            const selectedVal = nativeSelect.value;
            let selectedText = 'Select a branch';

            Array.from(nativeSelect.options).forEach(opt => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'shift-select-option' + (opt.value === selectedVal ? ' active' : '');
                btn.setAttribute('role', 'option');
                btn.setAttribute('aria-selected', opt.value === selectedVal ? 'true' : 'false');
                btn.dataset.value = opt.value;

                const labelSpan = document.createElement('span');
                labelSpan.className = 'text-truncate';
                labelSpan.textContent = opt.text;
                btn.appendChild(labelSpan);

                if (opt.value === selectedVal) {
                    selectedText = opt.text;
                    if (opt.value !== '') {
                        const icon = document.createElement('i');
                        icon.className = 'mdi mdi-check';
                        btn.appendChild(icon);
                    }
                }

                btn.addEventListener('click', () => {
                    nativeSelect.value = opt.value;
                    setFieldError('branch_id', '');
                    renderOptions();
                    closeMenu();
                    nativeSelect.dispatchEvent(new Event('change'));
                });

                menu.appendChild(btn);
            });

            const triggerTextEl = document.getElementById('branchSelectText');
            if (triggerTextEl) triggerTextEl.textContent = selectedText;
            else trigger.textContent = selectedText;
            trigger.classList.toggle('is-placeholder', !selectedVal);
        }

        function openMenu() {
            wrap.classList.add('open');
            trigger.setAttribute('aria-expanded', 'true');
        }

        function closeMenu() {
            wrap.classList.remove('open');
            trigger.setAttribute('aria-expanded', 'false');
        }

        trigger.addEventListener('click', () => {
            if (wrap.classList.contains('open')) closeMenu();
            else openMenu();
        });

        document.addEventListener('click', (e) => {
            if (!wrap.contains(e.target)) closeMenu();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') closeMenu();
        });

        renderOptions();
    })();

    function computeMetricsAndValidate(showFieldErrors = true) {
        if (showFieldErrors) clearErrors();

        const errors = {};
        const branchId = document.getElementById('branch_id').value;
        const shiftName = document.getElementById('shift_name').value.trim();
        const startRaw = document.getElementById('start_time').value;
        const endRaw = document.getElementById('end_time').value;
        const lStartRaw = document.getElementById('lunch_start_time').value;
        const lEndRaw = document.getElementById('lunch_end_time').value;
        const graceRaw = document.getElementById('grace_minutes').value;
        const checkedDays = Array.from(document.querySelectorAll('.js-work-day:checked')).map(c => c.value);

        const startMin = timeToMinutes(startRaw);
        const endMin = timeToMinutes(endRaw);

        if (startMin === null) errors.start_time = 'Shift start time is required.';
        if (endMin === null) errors.end_time = 'Shift end time is required.';
        if (startMin !== null && endMin !== null && startMin === endMin) {
            errors.end_time = 'Shift end time cannot be the same as shift start time.';
        }

        let isNight = false;
        let totalMin = 0;
        let lunchMin = 0;

        if (startMin !== null && endMin !== null && startMin !== endMin) {
            isNight = endMin < startMin;
            totalMin = isNight ? (1440 - startMin + endMin) : (endMin - startMin);

            const hasLStart = Boolean(lStartRaw);
            const hasLEnd = Boolean(lEndRaw);

            if (hasLStart !== hasLEnd) {
                if (!hasLStart) errors.lunch_start_time = 'Lunch start time is required when lunch end time is set.';
                else errors.lunch_end_time = 'Lunch end time is required when lunch start time is set.';
            } else if (hasLStart && hasLEnd) {
                const lStartMin = timeToMinutes(lStartRaw);
                const lEndMin = timeToMinutes(lEndRaw);

                if (lStartMin === null) errors.lunch_start_time = 'Enter a valid lunch start time.';
                if (lEndMin === null) errors.lunch_end_time = 'Enter a valid lunch end time.';

                if (lStartMin !== null && lEndMin !== null) {
                    const toOffset = (m) => (m >= startMin) ? (m - startMin) : (isNight ? (1440 - startMin + m) : (m - startMin));
                    const lStartOff = toOffset(lStartMin);
                    const lEndOff = toOffset(lEndMin);

                    if (lStartOff < 0 || lStartOff >= totalMin) {
                        errors.lunch_start_time = 'Lunch start time must fall within the shift window.';
                    }
                    if (lEndOff <= 0 || lEndOff > totalMin) {
                        errors.lunch_end_time = 'Lunch end time must fall within the shift window.';
                    } else if (!errors.lunch_start_time && lEndOff <= lStartOff) {
                        errors.lunch_end_time = 'Lunch end time must be after lunch start time.';
                    }

                    if (!errors.lunch_start_time && !errors.lunch_end_time) {
                        lunchMin = lEndOff - lStartOff;
                    }
                }
            }
        }

        const netMin = Math.max(0, totalMin - lunchMin);
        document.getElementById('calcShiftType').textContent = isNight ? 'Night Shift (Crosses Midnight)' : 'Day Shift';
        document.getElementById('nightShiftBadge').classList.toggle('d-none', !isNight);
        document.getElementById('calcTotalHours').textContent = fmtMins(totalMin);
        document.getElementById('calcLunchDuration').textContent = fmtMins(lunchMin);
        document.getElementById('calcNetHours').textContent = fmtMins(netMin);

        if (showFieldErrors) {
            if (!branchId) errors.branch_id = 'Please select a branch.';
            if (!shiftName) errors.shift_name = 'Shift name is required.';
            if (graceRaw === '' || parseInt(graceRaw, 10) < 0 || parseInt(graceRaw, 10) > 240) {
                errors.grace_minutes = 'Grace minutes must be between 0 and 240.';
            }
            if (!checkedDays.length) errors.working_days = 'Please select at least one working day.';

            Object.entries(errors).forEach(([field, msg]) => setFieldError(field, msg));
        } else {
            ['start_time', 'end_time', 'lunch_start_time', 'lunch_end_time'].forEach(f => {
                if (errors[f]) setFieldError(f, errors[f]);
            });
        }

        return {
            valid: Object.keys(errors).length === 0,
            payload: {
                branch_id: branchId,
                shift_name: shiftName,
                start_time: startRaw,
                end_time: endRaw,
                lunch_start_time: lStartRaw || null,
                lunch_end_time: lEndRaw || null,
                grace_minutes: parseInt(graceRaw || '0', 10),
                working_days: checkedDays,
                status: document.getElementById('status_toggle').checked ? 'active' : 'inactive',
            }
        };
    }

    ['start_time', 'end_time', 'lunch_start_time', 'lunch_end_time'].forEach(id => {
        document.getElementById(id).addEventListener('change', () => computeMetricsAndValidate(false));
        document.getElementById(id).addEventListener('input', () => computeMetricsAndValidate(false));
    });

    document.getElementById('clearLunchBtn').addEventListener('click', () => {
        document.getElementById('lunch_start_time').value = '';
        document.getElementById('lunch_end_time').value = '';
        setFieldError('lunch_start_time', '');
        setFieldError('lunch_end_time', '');
        computeMetricsAndValidate(false);
    });

    document.getElementById('status_toggle').addEventListener('change', function () {
        document.getElementById('statusToggleLabel').textContent = this.checked ? 'Active' : 'Inactive';
    });

    document.querySelectorAll('.js-day-preset').forEach(btn => {
        btn.addEventListener('click', () => {
            const set = new Set((btn.dataset.days || '').split(','));
            document.querySelectorAll('.js-work-day').forEach(cb => cb.checked = set.has(cb.value));
            setFieldError('working_days', '');
        });
    });

    document.getElementById('shiftForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const check = computeMetricsAndValidate(true);
        if (!check.valid) return;

        const saveBtn = document.getElementById('saveShiftBtn');
        saveBtn.disabled = true;

        try {
            const url = shiftId > 0
                ? `<?= base_url('api/shifts/update/') ?>${shiftId}`
                : '<?= base_url('api/shifts') ?>';

            const res = await fetch(url, {
                method: 'POST',
                headers: apiHeaders({ 'Content-Type': 'application/json' }),
                credentials: 'same-origin',
                body: JSON.stringify(check.payload)
            });
            const json = await res.json();

            if (!res.ok || !json.status) {
                if (json && json.errors && typeof json.errors === 'object') {
                    Object.entries(json.errors).forEach(([field, msg]) => setFieldError(field, msg));
                }
                Swal.fire('Validation Error', json?.message || 'Please review the highlighted fields.', 'warning');
                return;
            }

            await Swal.fire({
                icon: 'success',
                title: shiftId > 0 ? 'Shift Updated!' : 'Shift Created!',
                text: json.message,
                timer: 1800,
                showConfirmButton: false
            });
            window.location.href = '<?= base_url('shifts') ?>';
        } catch (err) {
            Swal.fire('Error', err.message || 'Network error while saving shift.', 'error');
        } finally {
            saveBtn.disabled = false;
        }
    });

    computeMetricsAndValidate(false);
})();
</script>

<?= $this->endSection() ?>
