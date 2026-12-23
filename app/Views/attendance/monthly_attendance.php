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
    .ma-card { background:#fff; border-radius:14px; border:1px solid #eef2f6; box-shadow:0 2px 10px rgba(15,23,42,.04); padding:16px 18px; margin-bottom:14px; }
    .ma-filter-row { display:flex; flex-wrap:wrap; gap:10px; align-items:center; }
    .ma-select, .ma-month { flex:1 1 135px; border:1px solid #cbd5e1; border-radius:8px; padding:8px 10px; font-size:12.5px; color:#1e293b; background:#fff; }
    .ma-btn { background:var(--hr-primary-text,#0b3d2e); color:#fff; border:none; border-radius:8px; padding:9px 22px; font-size:13px; font-weight:700; cursor:pointer; }
    .ma-btn:hover { opacity:.92; }
    .ma-ring-wrap { position:relative; width:110px; height:110px; margin:10px auto; }
    .ma-ring-svg { transform:rotate(-90deg); width:110px; height:110px; }
    .ma-ring-bg { fill:none; stroke:#e2e8f0; stroke-width:10; }
    .ma-ring-fg { fill:none; stroke:var(--hr-primary-text,#0b3d2e); stroke-width:10; stroke-linecap:round; transition:stroke-dashoffset .4s ease; }
    .ma-ring-center { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; }
    .ma-mini-stat { background:#f8fafc; border:1px solid #cbd5e1; border-radius:10px; padding:10px 12px; }
    .ma-mini-label { font-size:10.5px; font-weight:700; color:#64748b; text-transform:uppercase; }
    .ma-mini-val { font-size:16px; font-weight:700; color:#0f172a; margin-top:2px; }
    .ma-cal-grid { display:grid; grid-template-columns:repeat(7,1fr); gap:6px; text-align:center; }
    .ma-cal-head { font-size:11px; font-weight:700; color:#64748b; padding:4px 0; }
    .ma-cal-day { padding:7px 4px; border-radius:8px; font-size:12px; font-weight:600; background:#f8fafc; color:#334155; }
    .ma-cal-day.present { background:#dcfce7; color:#15803d; }
    .ma-cal-day.absent { background:#fee2e2; color:#b91c1c; }
    .ma-cal-day.halfday { background:#fef3c7; color:#b45309; }
    .ma-cal-day.holiday { background:#dbeafe; color:#1d4ed8; }
    .ma-cal-day.weekoff { background:#e2e8f0; color:#475569; }
    .ma-cal-day.leave   { background:#ede9fe; color:#6d28d9; }
    .ma-cal-day.future  { background:#f8fafc; color:#94a3b8; }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold mb-0">Monthly Attendance</h4>
        <a href="<?= base_url('weekly-attendance') ?>" class="ma-btn text-decoration-none" style="padding:7px 16px;font-size:12px;">VIEW WEEKLY</a>
    </div>

    <div class="ma-card">
        <div class="ma-filter-row">
            <select id="ma-branch" class="ma-select">
                <option value="">All Branches</option>
                <?php foreach ($branches as $b) : ?>
                    <option value="<?= (int)$b['id'] ?>"><?= esc($b['branch_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="ma-department" class="ma-select">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d) : ?>
                    <option value="<?= (int)$d['id'] ?>" data-branch="<?= (int)($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="ma-employee" class="ma-select">
                <option value="">Select Employee</option>
                <?php foreach ($employees as $e) : ?>
                    <?php
                        $empName = trim(($e['firstname'] ?? '') . ' ' . ($e['lastname'] ?? ''));
                        if ($empName === '') $empName = $e['username'] ?? ('Employee #' . $e['id']);
                    ?>
                    <option value="<?= (int)$e['id'] ?>"
                            data-branch="<?= (int)($e['branch_id'] ?? 0) ?>"
                            data-dept="<?= (int)($e['department_id'] ?? 0) ?>"
                            data-deleted="<?= (int)($e['is_deleted'] ?? 0) ?>">
                        <?= esc($empName) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <select id="ma-status" class="ma-select">
                <option value="0">Active Employee</option>
                <option value="1">Former Employee</option>
            </select>
            <input type="month" id="ma-month" class="ma-month" value="<?= esc($currentMonth) ?>">
            <button type="button" id="ma-get-btn" class="ma-btn">RETRIEVE DATA</button>
        </div>
    </div>

    <div id="ma-results" style="display:none;">
        <div class="row g-3 mb-3">
            <div class="col-lg-3">
                <div class="ma-card h-100 text-center">
                    <div class="text-muted small fw-bold">MONTHLY FULFILLMENT</div>
                    <div class="fw-bold mb-2">Shift Volume Quota</div>
                    <div class="ma-ring-wrap">
                        <svg class="ma-ring-svg" viewBox="0 0 110 110">
                            <circle class="ma-ring-bg" cx="55" cy="55" r="45"></circle>
                            <circle class="ma-ring-fg" id="ma-ring-fg" cx="55" cy="55" r="45" stroke-dasharray="282.74" stroke-dashoffset="282.74"></circle>
                        </svg>
                        <div class="ma-ring-center">
                            <span class="fw-bold fs-5" id="ma-pct">0%</span>
                            <small class="text-muted" style="font-size:10px;">in progress</small>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between small mt-2">
                        <span class="text-muted">Required Hours:</span><strong id="ma-req-hrs">0 hr</strong>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted">Monthly Logged:</span><strong id="ma-log-hrs">00:00</strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ma-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-bold">ATTENDANCE SUMMARY</div>
                            <div class="fw-bold">Day Summary</div>
                        </div>
                        <i class="mdi mdi-calendar-blank fs-5 text-muted"></i>
                    </div>
                    <div class="row g-2">
                        <div class="col-6"><div class="ma-mini-stat"><div class="ma-mini-label">Working Days</div><div class="ma-mini-val" id="ma-working">0 Days</div></div></div>
                        <div class="col-6"><div class="ma-mini-stat" style="background:#f0fdf4;"><div class="ma-mini-label">Present Days</div><div class="ma-mini-val text-success" id="ma-present">0 Days</div></div></div>
                        <div class="col-6"><div class="ma-mini-stat"><div class="ma-mini-label">Absent Days</div><div class="ma-mini-val text-danger" id="ma-absent">0 Days</div></div></div>
                        <div class="col-6"><div class="ma-mini-stat"><div class="ma-mini-label">Extra Days</div><div class="ma-mini-val" id="ma-extra-days">0 Days</div></div></div>
                        <div class="col-12"><div class="ma-mini-stat" style="background:#eff6ff;"><div class="ma-mini-label">Work From Home</div><div class="ma-mini-val text-primary" id="ma-wfh">0 Days</div></div></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center small mt-3 pt-2 border-top">
                        <span class="text-success fw-semibold"><i class="mdi mdi-information-outline"></i> <span id="ma-absent-note">0 absent day(s)</span></span>
                        <span class="fw-bold text-dark" id="ma-rate-note">Rate: 0%</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ma-card h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted small fw-bold">SURPLUS &amp; OVERTIME</div>
                            <div class="fw-bold">Surplus &amp; Reconciliation</div>
                        </div>
                        <i class="mdi mdi-clock-outline fs-5 text-muted"></i>
                    </div>
                    <div class="p-2 rounded-3 mb-3" style="background:#f8fafc;border:1px solid #eef2f6;">
                        <div class="d-flex justify-content-between small py-1"><span class="text-muted">Extra Hours:</span><strong id="ma-extra">00:00</strong></div>
                        <div class="d-flex justify-content-between small py-1"><span class="text-muted">Remaining Hours:</span><strong id="ma-remain">00:00</strong></div>
                        <div class="d-flex justify-content-between small py-1"><span class="text-muted">Adjusted Remaining Hours:</span><strong id="ma-adj-remain">00:00</strong></div>
                    </div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Total Present Shift Time:</span><strong id="ma-log-hrs-2">00:00</strong></div>
                    <div class="d-flex justify-content-between small py-1 border-bottom"><span class="text-muted">Unpaid Leave Hours:</span><strong>0</strong></div>
                    <div class="d-flex justify-content-between small py-1"><span class="text-muted">Paid Leave Hours:</span><strong>0</strong></div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-lg-7">
                <div class="ma-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h6 class="fw-bold mb-0">Monthly Regularization &amp; Anomaly Signals</h6>
                        <span class="badge bg-light text-dark border">Live Signals</span>
                    </div>
                    <div class="row g-2">
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Late In</span><i class="mdi mdi-clock-outline text-primary"></i></div>
                                <div class="ma-mini-val" id="ma-late">0 Days</div>
                                <small class="text-muted" style="font-size:10px;">Rate: 0.0%</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Early Out</span><i class="mdi mdi-logout text-primary"></i></div>
                                <div class="ma-mini-val">0 Days</div>
                                <small class="text-muted" style="font-size:10px;">Rate: 0.0%</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Half Day</span><i class="mdi mdi-account-clock-outline text-primary"></i></div>
                                <div class="ma-mini-val" id="ma-half-2">0 Days</div>
                                <small class="text-muted" style="font-size:10px;">Nil deduction</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100" style="border-color:#bfdbfe;">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Week Offs</span><i class="mdi mdi-calendar-blank text-primary"></i></div>
                                <div class="ma-mini-val" id="ma-weekoff">0 Days</div>
                                <small class="text-primary" style="font-size:10px;" id="ma-weekoff-note">0 Roster offs</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Holidays</span><i class="mdi mdi-umbrella-outline text-primary"></i></div>
                                <div class="ma-mini-val" id="ma-holidays">0 Days</div>
                                <small class="text-muted" style="font-size:10px;">Scheduled</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Leaves</span><i class="mdi mdi-airplane text-primary"></i></div>
                                <div class="ma-mini-val" id="ma-leaves">0 Days</div>
                                <small class="text-muted" style="font-size:10px;">Approved</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Missing Punch-Out</span><i class="mdi mdi-checkbox-marked text-primary"></i></div>
                                <div class="ma-mini-val" id="ma-mpo">0</div>
                                <small class="text-success" style="font-size:10px;">Live count</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="ma-mini-stat h-100">
                                <div class="d-flex justify-content-between align-items-center"><span class="ma-mini-label">Approval Queue</span><i class="mdi mdi-format-list-bulleted text-primary"></i></div>
                                <div class="ma-mini-val">0 Pending</div>
                                <small class="text-muted" style="font-size:10px;">0 Rejected</small>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-2 border-top small">
                        <span class="text-success fw-semibold"><i class="mdi mdi-check-circle"></i> Regularization compliance: <span id="ma-comp-pct">100%</span></span>
                        <span class="badge bg-success-subtle text-success rounded-pill">Grace Benchmark OK</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ma-card h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold mb-0">Attendance Calendar (<span id="ma-cal-month"></span>)</h6>
                        <small class="text-muted">Total: <span id="ma-total-days">0</span> Days</small>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mb-2" style="font-size:10.5px;color:#475569;">
                        <span><span style="width:7px;height:7px;border-radius:50%;background:#16a34a;display:inline-block;margin-right:3px;"></span>Present</span>
                        <span><span style="width:7px;height:7px;border-radius:50%;background:#2563eb;display:inline-block;margin-right:3px;"></span>Holiday</span>
                        <span><span style="width:7px;height:7px;border-radius:50%;background:#64748b;display:inline-block;margin-right:3px;"></span>Week Off</span>
                        <span><span style="width:7px;height:7px;border-radius:50%;background:#d97706;display:inline-block;margin-right:3px;"></span>Half Day</span>
                        <span><span style="width:7px;height:7px;border-radius:50%;background:#6d28d9;display:inline-block;margin-right:3px;"></span>Leave</span>
                        <span><span style="width:7px;height:7px;border-radius:50%;background:#dc2626;display:inline-block;margin-right:3px;"></span>Absent</span>
                    </div>
                    <div class="ma-cal-grid mb-1">
                        <div class="ma-cal-head">Mon</div><div class="ma-cal-head">Tue</div><div class="ma-cal-head">Wed</div>
                        <div class="ma-cal-head">Thu</div><div class="ma-cal-head">Fri</div><div class="ma-cal-head">Sat</div><div class="ma-cal-head">Sun</div>
                    </div>
                    <div class="ma-cal-grid" id="ma-cal-body"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSel = document.getElementById('ma-branch');
    const deptSel   = document.getElementById('ma-department');
    const empSel    = document.getElementById('ma-employee');
    const statusSel = document.getElementById('ma-status');
    const monthInp  = document.getElementById('ma-month');

    function filterOptions() {
        const b = branchSel.value;
        Array.from(deptSel.options).forEach(opt => {
            if (!opt.value) return;
            opt.hidden = !!(b && opt.dataset.branch && opt.dataset.branch !== '0' && opt.dataset.branch !== b);
        });
        if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) deptSel.value = '';

        const d = deptSel.value;
        const st = statusSel.value;
        Array.from(empSel.options).forEach(opt => {
            if (!opt.value) return;
            const okB = !b || opt.dataset.branch === b;
            const okD = !d || opt.dataset.dept === d;
            const okS = opt.dataset.deleted === st;
            opt.hidden = !(okB && okD && okS);
        });
        if (empSel.selectedOptions[0] && empSel.selectedOptions[0].hidden) empSel.value = '';
    }

    branchSel.addEventListener('change', filterOptions);
    deptSel.addEventListener('change', filterOptions);
    statusSel.addEventListener('change', filterOptions);
    filterOptions();

    document.getElementById('ma-get-btn').addEventListener('click', function() {
        if (!empSel.value) {
            Swal.fire({ icon: 'warning', title: 'Select Employee', text: 'Please select an employee first.', customClass: { confirmButton: 'hr-btnbg' } });
            return;
        }
        fetch('<?= base_url('monthly-attendance/data') ?>?employee_id=' + encodeURIComponent(empSel.value) + '&month=' + encodeURIComponent(monthInp.value), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(resp => {
            if (!resp || resp.status !== 'success') return;
            const d = resp.data;
            document.getElementById('ma-results').style.display = 'block';
            document.getElementById('ma-pct').textContent = d.fulfillment_pct + '%';
            const circ = 282.74;
            document.getElementById('ma-ring-fg').setAttribute('stroke-dashoffset', circ - (circ * d.fulfillment_pct / 100));
            document.getElementById('ma-req-hrs').textContent = d.required_hours;
            document.getElementById('ma-log-hrs').textContent = d.logged_hours;
            document.getElementById('ma-working').textContent = d.working_days + ' Days';
            document.getElementById('ma-present').textContent = d.present_days + ' Days';
            document.getElementById('ma-absent').textContent = d.absent_days + ' Days';
            document.getElementById('ma-absent-note').textContent = d.absent_days + ' absent day(s)';
            document.getElementById('ma-rate-note').textContent = 'Rate: ' + d.fulfillment_pct + '%';
            document.getElementById('ma-extra').textContent = d.extra_hours;
            document.getElementById('ma-remain').textContent = d.remaining_hours;
            document.getElementById('ma-adj-remain').textContent = '-' + d.remaining_hours;
            document.getElementById('ma-log-hrs-2').textContent = d.logged_hours;
            document.getElementById('ma-late').textContent = d.late_in + ' Days';
            document.getElementById('ma-half-2').textContent = d.half_days + ' Days';
            document.getElementById('ma-weekoff').textContent = d.week_offs + ' Days';
            document.getElementById('ma-weekoff-note').textContent = d.week_offs + ' Roster offs';
            document.getElementById('ma-holidays').textContent = d.holidays + ' Days';
            document.getElementById('ma-leaves').textContent = d.leaves + ' Days';
            document.getElementById('ma-mpo').textContent = d.missing_punch_out;
            document.getElementById('ma-cal-month').textContent = d.month_label;
            document.getElementById('ma-total-days').textContent = d.total_days;

            let html = '';
            const days = d.calendar_days || [];
            if (days.length) {
                for (let i = 1; i < days[0].dow; i++) html += '<div></div>';
                days.forEach(x => { html += `<div class="ma-cal-day ${x.type}">${x.day}</div>`; });
            }
            document.getElementById('ma-cal-body').innerHTML = html;
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('#ma-branch, #ma-department, #ma-employee, #ma-status').each(function () {
            $(this).select2({ width: 'style' }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
