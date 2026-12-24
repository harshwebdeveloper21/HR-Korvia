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
    .aa-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        padding: 16px 18px;
        margin-bottom: 14px;
    }
    .aa-filter-row {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }
    .aa-select, .aa-month {
        flex: 1 1 180px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        color: #1e293b;
        background: #ffffff;
    }
    .aa-get-btn {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 9px 26px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
    }
    .aa-get-btn:hover { opacity: 0.92; }
    .aa-kpi-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(110px, 1fr));
        gap: 10px;
        margin-bottom: 14px;
    }
    @media (max-width: 1199px) { .aa-kpi-grid { grid-template-columns: repeat(4, 1fr); } }
    @media (max-width: 575px) { .aa-kpi-grid { grid-template-columns: repeat(2, 1fr); } }
    .aa-kpi-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 10px;
        padding: 10px 12px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
    }
    .aa-kpi-label { font-size: 11px; color: #64748b; font-weight: 600; margin-bottom: 4px; }
    .aa-kpi-val { font-size: 19px; font-weight: 700; color: #0f172a; }
    .aa-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 14px;
        font-size: 11.5px;
        color: #475569;
        margin-bottom: 12px;
        align-items: center;
    }
    .aa-dot { width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 4px; }
    .aa-cal-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 8px;
    }
    @media (max-width: 991px) { .aa-cal-grid { grid-template-columns: repeat(2, 1fr); } }
    .aa-cal-head {
        text-align: center;
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        padding: 6px 0;
        text-transform: uppercase;
    }
    .aa-day-cell {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px;
        min-height: 132px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        background: #ffffff;
        font-size: 11.5px;
    }
    .aa-day-cell.is-present { background: #f0fdf4; border-color: #bbf7d0; border-left: 3px solid #16a34a; }
    .aa-day-cell.is-absent { background: #fff7ed; border-color: #fed7aa; border-left: 3px solid #ea580c; }
    .aa-day-cell.is-weekoff { background: #f1f5f9; border-color: #cbd5e1; border-left: 3px solid #64748b; }
    .aa-day-cell.is-holiday { background: #eff6ff; border-color: #bfdbfe; border-left: 3px solid #2563eb; }
    .aa-day-cell.is-empty { background: #f8fafc; border-color: #f1f5f9; opacity: 0.6; }
    .aa-day-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px; }
    .aa-day-num { font-size: 13px; font-weight: 700; color: #0f172a; line-height: 1.1; }
    .aa-day-mon { font-size: 10px; color: #64748b; }
    .aa-pill {
        font-size: 10px;
        font-weight: 600;
        padding: 2px 7px;
        border-radius: 6px;
    }
    .aa-pill-present { background: #dcfce7; color: #15803d; }
    .aa-pill-absent { background: #ffedd5; color: #c2410c; }
    .aa-pill-weekoff { background: #e2e8f0; color: #475569; }
    .aa-pill-holiday { background: #dbeafe; color: #1d4ed8; }
    .aa-day-meta { font-size: 11px; color: #334155; line-height: 1.45; }
    .aa-edit-btn {
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 11px;
        font-weight: 600;
        cursor: pointer;
        align-self: flex-end;
        margin-top: 6px;
    }
    .aa-edit-btn:hover { background: #f1f5f9; }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <h4 class="fw-bold mb-3">Add Attendance</h4>

    <!-- Filter Bar -->
    <div class="aa-card">
        <div class="aa-filter-row">
            <select id="aa-branch" class="aa-select">
                <option value="">All Branches</option>
                <?php foreach ($branches as $b) : ?>
                    <option value="<?= (int)$b['id'] ?>"><?= esc($b['branch_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <select id="aa-department" class="aa-select">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d) : ?>
                    <option value="<?= (int)$d['id'] ?>" data-branch="<?= (int)($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                <?php endforeach; ?>
            </select>

            <select id="aa-employee" class="aa-select">
                <option value="">Select Employee</option>
                <?php foreach ($employees as $e) : ?>
                    <?php
                        $empName = trim(($e['firstname'] ?? '') . ' ' . ($e['lastname'] ?? ''));
                        if ($empName === '') $empName = $e['username'] ?? ('Employee #' . $e['id']);
                    ?>
                    <option value="<?= (int)$e['id'] ?>"
                            data-branch="<?= (int)($e['branch_id'] ?? 0) ?>"
                            data-dept="<?= (int)($e['department_id'] ?? 0) ?>">
                        <?= esc($empName) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <input type="month" id="aa-month" class="aa-month" value="<?= esc($currentMonth) ?>">

            <button type="button" id="aa-get-btn" class="aa-get-btn">GET</button>
        </div>
    </div>

    <!-- Summary KPIs + Calendar (Hidden until GET is clicked) -->
    <div id="aa-results-section" style="display: none;">
    <div class="aa-kpi-grid">
        <div class="aa-kpi-card"><div class="aa-kpi-label">Cycle Days</div><div class="aa-kpi-val" id="kpi-cycle">0</div></div>
        <div class="aa-kpi-card"><div class="aa-kpi-label">Working Days</div><div class="aa-kpi-val" id="kpi-working">0</div></div>
        <div class="aa-kpi-card"><div class="aa-kpi-label">Present Days</div><div class="aa-kpi-val" id="kpi-present">0</div></div>
        <div class="aa-kpi-card"><div class="aa-kpi-label">Week Offs</div><div class="aa-kpi-val" id="kpi-weekoff">0</div></div>
        <div class="aa-kpi-card"><div class="aa-kpi-label">Holidays</div><div class="aa-kpi-val" id="kpi-holidays">0</div></div>
        <div class="aa-kpi-card"><div class="aa-kpi-label">Total Hours</div><div class="aa-kpi-val" id="kpi-hours" style="font-size:15px;">0 hr 00 min</div></div>
        <div class="aa-kpi-card"><div class="aa-kpi-label">Total Late In</div><div class="aa-kpi-val text-danger" id="kpi-late">0</div></div>
    </div>

    <!-- Legend + Calendar -->
    <div class="aa-card">
        <div class="aa-legend">
            <span><span class="aa-dot" style="background:#16a34a;"></span>Present (On Time)</span>
            <span><span class="aa-dot" style="background:#ea580c;"></span>Absent</span>
            <span><span class="aa-dot" style="background:#2563eb;"></span>Holiday</span>
            <span><span class="aa-dot" style="background:#64748b;"></span>Scheduled Week Off</span>
        </div>

        <div class="aa-cal-grid d-none d-lg-grid mb-1">
            <div class="aa-cal-head">Monday</div>
            <div class="aa-cal-head">Tuesday</div>
            <div class="aa-cal-head">Wednesday</div>
            <div class="aa-cal-head">Thursday</div>
            <div class="aa-cal-head">Friday</div>
            <div class="aa-cal-head">Saturday</div>
            <div class="aa-cal-head">Sunday</div>
        </div>
        <div class="aa-cal-grid" id="aa-calendar-body">
            <div class="text-center text-muted py-5" style="grid-column: 1 / -1;">
                Select Branch, Department, Employee, and Month, then click <strong>GET</strong>.
            </div>
        </div>
    </div>
    </div>
</div>

<!-- Edit / Add Attendance Modal -->
<div class="modal fade" id="aaEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Edit Attendance (<span id="aa-modal-date-label"></span>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="aa-modal-date">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status</label>
                    <select id="aa-modal-status" class="form-select">
                        <option value="Present">Present</option>
                        <option value="Half Day">Half Day</option>
                        <option value="Absent">Absent</option>
                    </select>
                </div>
                <div class="row g-3" id="aa-modal-times-row">
                    <div class="col-6">
                        <label class="form-label fw-semibold">Check-In Time</label>
                        <input type="time" id="aa-modal-checkin" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold">Check-Out Time</label>
                        <input type="time" id="aa-modal-checkout" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="aa-get-btn" id="aa-modal-save-btn">Save Attendance</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSel = document.getElementById('aa-branch');
    const deptSel   = document.getElementById('aa-department');
    const empSel    = document.getElementById('aa-employee');
    const monthInp  = document.getElementById('aa-month');
    const getBtn    = document.getElementById('aa-get-btn');
    const calBody   = document.getElementById('aa-calendar-body');

    const allDeptOptions = Array.from(deptSel.options).slice(1).map(opt => ({
        value: opt.value,
        text: opt.text,
        branch: opt.dataset.branch || '0'
    }));
    const allEmpOptions = Array.from(empSel.options).slice(1).map(opt => ({
        value: opt.value,
        text: opt.text,
        branch: opt.dataset.branch || '0',
        dept: opt.dataset.dept || '0'
    }));

    function rebuildSelectOptions(selectEl, placeholderText, items, prevValue) {
        selectEl.innerHTML = '';
        const defOpt = document.createElement('option');
        defOpt.value = '';
        defOpt.textContent = placeholderText;
        selectEl.appendChild(defOpt);

        let keepVal = false;
        items.forEach(item => {
            const opt = document.createElement('option');
            opt.value = item.value;
            opt.textContent = item.text;
            if (item.branch !== undefined) opt.dataset.branch = item.branch;
            if (item.dept !== undefined) opt.dataset.dept = item.dept;
            if (prevValue && String(item.value) === String(prevValue)) {
                keepVal = true;
            }
            selectEl.appendChild(opt);
        });
        selectEl.value = keepVal ? prevValue : '';
        if (window.jQuery && $(selectEl).data('select2')) {
            $(selectEl).trigger('change.select2');
        }
    }

    function filterDepartmentsAndEmployees(source) {
        const b = branchSel.value;
        if (source === 'branch') {
            const prevDept = deptSel.value;
            const filteredDepts = allDeptOptions.filter(opt => !b || opt.branch === '0' || opt.branch === b);
            rebuildSelectOptions(deptSel, 'All Departments', filteredDepts, prevDept);
        }

        const d = deptSel.value;
        const prevEmp = empSel.value;
        const filteredEmps = allEmpOptions.filter(opt => {
            const matchB = !b || opt.branch === b;
            const matchD = !d || opt.dept === d;
            return matchB && matchD;
        });
        rebuildSelectOptions(empSel, 'Select Employee', filteredEmps, prevEmp);
    }

    branchSel.addEventListener('change', () => filterDepartmentsAndEmployees('branch'));
    deptSel.addEventListener('change', () => filterDepartmentsAndEmployees('dept'));

    function loadCalendar() {
        const empId = empSel.value;
        const month = monthInp.value;
        if (!empId) {
            Swal.fire({ icon: 'warning', title: 'Select Employee', text: 'Please select an employee first.', customClass: { confirmButton: 'hr-btnbg' } });
            return;
        }
        document.getElementById('aa-results-section').style.display = 'block';
        calBody.innerHTML = '<div class="text-center text-muted py-5" style="grid-column:1/-1;">Loading...</div>';

        fetch('<?= base_url('add-attendance/data') ?>?employee_id=' + encodeURIComponent(empId) + '&month=' + encodeURIComponent(month), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(resp => {
            if (!resp || resp.status !== 'success') {
                calBody.innerHTML = '<div class="text-center text-danger py-4" style="grid-column:1/-1;">Failed to load data.</div>';
                return;
            }
            const s = resp.summary;
            document.getElementById('kpi-cycle').textContent = s.cycle_days;
            document.getElementById('kpi-working').textContent = s.working_days;
            document.getElementById('kpi-present').textContent = s.present_days;
            document.getElementById('kpi-weekoff').textContent = s.week_offs;
            document.getElementById('kpi-holidays').textContent = s.holidays;
            document.getElementById('kpi-hours').textContent = s.total_hours_str;
            document.getElementById('kpi-late').textContent = s.total_late_in;

            const days = resp.days || [];
            if (!days.length) {
                calBody.innerHTML = '<div class="text-center text-muted py-4" style="grid-column:1/-1;">No days found.</div>';
                return;
            }

            let html = '';
            const firstDow = days[0].dow; // 1=Mon..7=Sun
            for (let i = 1; i < firstDow; i++) {
                html += '<div class="aa-day-cell is-empty d-none d-lg-flex"><span class="text-muted">Prior Cycle</span></div>';
            }

            days.forEach(d => {
                let cls = 'is-absent';
                let pillCls = 'aa-pill-absent';
                let pillTxt = 'Absent';

                if (d.check_in_time) {
                    cls = 'is-present';
                    pillCls = 'aa-pill-present';
                    if (d.status && d.status.toLowerCase() === 'half day') {
                        pillTxt = 'Half Day';
                    } else {
                        pillTxt = d.is_late ? 'Late In' : 'On Time';
                    }
                } else if (d.is_holiday) {
                    cls = 'is-holiday';
                    pillCls = 'aa-pill-holiday';
                    pillTxt = 'Holiday';
                } else if (d.is_sunday) {
                    cls = 'is-weekoff';
                    pillCls = 'aa-pill-weekoff';
                    pillTxt = 'Week Off';
                }

                const inStr  = d.check_in_time ? d.check_in_time.slice(0, 5) : '-';
                const outStr = d.check_out_time ? d.check_out_time.slice(0, 5) : '-';
                const btnLabel = d.check_in_time ? 'Edit Att.' : '+ Add Att.';

                html += `
                <div class="aa-day-cell ${cls}">
                    <div>
                        <div class="aa-day-top">
                            <div>
                                <div class="aa-day-num">${d.day}</div>
                                <div class="aa-day-mon">${d.month_short}</div>
                            </div>
                            <span class="aa-pill ${pillCls}">${pillTxt}</span>
                        </div>
                        <div class="aa-day-meta">
                            ${d.check_in_time ? `
                                <div>In: <strong>${inStr}</strong></div>
                                <div>Out: <strong>${outStr}</strong></div>
                                <div>Effective: <strong>${d.effective_str}</strong></div>
                            ` : (d.is_holiday ? `<div>${d.holiday_title || 'Holiday'}</div>` : (d.is_sunday ? `<div>Sunday Weekend</div>` : `<div class="text-muted">No attendance</div>`))}
                        </div>
                    </div>
                    <button type="button" class="aa-edit-btn"
                        onclick="openAaModal('${d.date}', '${d.check_in_time || ''}', '${d.check_out_time || ''}', '${d.status || 'Present'}')">
                        ${btnLabel}
                    </button>
                </div>`;
            });

            calBody.innerHTML = html;
        });
    }

    getBtn.addEventListener('click', loadCalendar);

    function toggleModalTimes() {
        const st = document.getElementById('aa-modal-status').value;
        const row = document.getElementById('aa-modal-times-row');
        if (row) row.style.display = (st === 'Absent') ? 'none' : 'flex';
    }
    document.getElementById('aa-modal-status').addEventListener('change', toggleModalTimes);

    window.openAaModal = function(dateStr, checkIn, checkOut, status) {
        document.getElementById('aa-modal-date').value = dateStr;
        document.getElementById('aa-modal-date-label').textContent = dateStr;
        document.getElementById('aa-modal-checkin').value = checkIn ? checkIn.slice(0, 5) : '09:30';
        document.getElementById('aa-modal-checkout').value = checkOut ? checkOut.slice(0, 5) : '18:30';

        let normStatus = 'Present';
        if (status) {
            const sLow = status.toLowerCase();
            if (sLow === 'absent') normStatus = 'Absent';
            else if (sLow === 'half day' || sLow === 'half_day') normStatus = 'Half Day';
        }
        document.getElementById('aa-modal-status').value = normStatus;
        toggleModalTimes();
        var modal = new bootstrap.Modal(document.getElementById('aaEditModal'));
        modal.show();
    };

    let aaCsrfHash = '<?= csrf_hash() ?>';

    document.getElementById('aa-modal-save-btn').addEventListener('click', function() {
        const statusVal = document.getElementById('aa-modal-status').value;
        const checkInVal = document.getElementById('aa-modal-checkin').value;
        const checkOutVal = document.getElementById('aa-modal-checkout').value;

        if (statusVal !== 'Absent' && (!checkInVal || !checkOutVal)) {
            Swal.fire({ icon: 'warning', title: 'Time Required', text: 'Please select both Check-In and Check-Out time.', customClass: { confirmButton: 'hr-btnbg' } });
            return;
        }

        const fd = new FormData();
        fd.append('<?= csrf_token() ?>', aaCsrfHash);
        fd.append('employee_id', empSel.value);
        fd.append('date', document.getElementById('aa-modal-date').value);
        fd.append('check_in_time', checkInVal);
        fd.append('check_out_time', checkOutVal);
        fd.append('status', statusVal);

        fetch('<?= base_url('add-attendance/save') ?>', {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        })
        .then(r => r.json())
        .then(data => {
            if (data && data.csrf_hash) {
                aaCsrfHash = data.csrf_hash;
            }
            if (data && data.status === 'success') {
                bootstrap.Modal.getInstance(document.getElementById('aaEditModal')).hide();
                Swal.fire({ icon: 'success', title: 'Saved', text: 'Attendance saved successfully.', timer: 1200, showConfirmButton: false });
                loadCalendar();
            } else {
                Swal.fire({ icon: 'error', title: 'Error', text: (data && data.message) ? data.message : 'Failed to save attendance.', customClass: { confirmButton: 'hr-btnbg' } });
            }
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('#aa-branch, #aa-department, #aa-employee').each(function () {
            $(this).select2({ width: 'style' }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
        const branchEl = document.getElementById('aa-branch');
        if (branchEl && branchEl.value) {
            branchEl.dispatchEvent(new Event('change'));
        }
    }
});
</script>
<?= $this->endSection(); ?>
