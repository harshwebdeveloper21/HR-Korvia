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
    .wa-card { background:#fff; border-radius:14px; border:1px solid #eef2f6; box-shadow:0 2px 10px rgba(15,23,42,.04); padding:16px 18px; margin-bottom:14px; }
    .wa-filter-row { display:flex; flex-wrap:wrap; gap:10px; align-items:center; }
    .wa-select, .wa-month { flex:1 1 180px; border:1px solid #cbd5e1; border-radius:8px; padding:8px 12px; font-size:13px; color:#1e293b; background:#fff; }
    .wa-btn { background:var(--hr-primary-text,#0b3d2e); color:#fff; border:none; border-radius:8px; padding:9px 24px; font-size:13px; font-weight:700; cursor:pointer; }
    .wa-btn:hover { opacity:.92; }
    .wa-table { width:100%; border-collapse:separate; border-spacing:0; }
    .wa-table thead th { font-size:12px; font-weight:700; color:#475569; padding:12px 14px; border-bottom:1px solid #e2e8f0; }
    .wa-table tbody td { padding:12px 14px; font-size:13px; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
    .wa-eye-btn { background:rgba(var(--hr-primary-rgb,11,61,46),.12); color:var(--hr-primary-text,#0b3d2e); border:none; border-radius:8px; padding:6px 10px; cursor:pointer; }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <h4 class="fw-bold mb-3">Weekly Attendance</h4>

    <div class="wa-card">
        <div class="wa-filter-row">
            <select id="wa-branch" class="wa-select">
                <option value="">All Branches</option>
                <?php foreach ($branches as $b) : ?>
                    <option value="<?= (int)$b['id'] ?>"><?= esc($b['branch_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="wa-department" class="wa-select">
                <option value="">All Departments</option>
                <?php foreach ($departments as $d) : ?>
                    <option value="<?= (int)$d['id'] ?>" data-branch="<?= (int)($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select id="wa-employee" class="wa-select">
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
            <input type="month" id="wa-month" class="wa-month" value="<?= esc($currentMonth) ?>">
            <button type="button" id="wa-get-btn" class="wa-btn">GET</button>
        </div>
    </div>

    <div id="wa-results" class="wa-card" style="display:none;">
        <div class="table-responsive">
            <table class="wa-table">
                <thead>
                    <tr>
                        <th>Sr. No.</th>
                        <th>Weekly Date</th>
                        <th>Weekly Hours</th>
                        <th>Working Hours</th>
                        <th>Extra Hours</th>
                        <th>Fewer Hours</th>
                        <th>History</th>
                    </tr>
                </thead>
                <tbody id="wa-tbody"></tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="waHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 560px;">
        <div class="modal-content rounded-4 border-0 shadow">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Weekly History (<span id="wa-modal-range"></span>)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm align-middle">
                    <thead><tr><th>Date</th><th>Check-In</th><th>Check-Out</th><th>Status</th></tr></thead>
                    <tbody id="wa-modal-body"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSel = document.getElementById('wa-branch');
    const deptSel   = document.getElementById('wa-department');
    const empSel    = document.getElementById('wa-employee');
    const monthInp  = document.getElementById('wa-month');
    let lastWeeks   = [];

    function filterOptions() {
        const b = branchSel.value;
        Array.from(deptSel.options).forEach(opt => {
            if (!opt.value) return;
            opt.hidden = !!(b && opt.dataset.branch && opt.dataset.branch !== '0' && opt.dataset.branch !== b);
        });
        if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) deptSel.value = '';

        const d = deptSel.value;
        Array.from(empSel.options).forEach(opt => {
            if (!opt.value) return;
            const okB = !b || opt.dataset.branch === b;
            const okD = !d || opt.dataset.dept === d;
            const okA = opt.dataset.deleted === '0';
            opt.hidden = !(okB && okD && okA);
        });
        if (empSel.selectedOptions[0] && empSel.selectedOptions[0].hidden) empSel.value = '';
    }

    branchSel.addEventListener('change', filterOptions);
    deptSel.addEventListener('change', filterOptions);
    filterOptions();

    document.getElementById('wa-get-btn').addEventListener('click', function() {
        if (!empSel.value) {
            Swal.fire({ icon: 'warning', title: 'Select Employee', text: 'Please select an employee first.', customClass: { confirmButton: 'hr-btnbg' } });
            return;
        }
        fetch('<?= base_url('weekly-attendance/data') ?>?employee_id=' + encodeURIComponent(empSel.value) + '&month=' + encodeURIComponent(monthInp.value), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(resp => {
            if (!resp || resp.status !== 'success') return;
            lastWeeks = resp.weeks || [];
            document.getElementById('wa-results').style.display = 'block';
            document.getElementById('wa-tbody').innerHTML = lastWeeks.map((w, idx) => `
                <tr>
                    <td>${w.sr}</td>
                    <td>${w.range_label}</td>
                    <td>${w.weekly_hours}</td>
                    <td>${w.working_hours}</td>
                    <td>${w.extra_hours}</td>
                    <td>${w.fewer_hours}</td>
                    <td><button type="button" class="wa-eye-btn" onclick="openWaHistory(${idx})"><i class="mdi mdi-eye-outline"></i></button></td>
                </tr>
            `).join('');
        });
    });

    window.openWaHistory = function(idx) {
        const w = lastWeeks[idx];
        if (!w) return;
        document.getElementById('wa-modal-range').textContent = w.range_label;
        document.getElementById('wa-modal-body').innerHTML = w.history.map(h => `
            <tr><td>${h.date}</td><td>${h.check_in}</td><td>${h.check_out}</td><td>${h.status}</td></tr>
        `).join('');
        new bootstrap.Modal(document.getElementById('waHistoryModal')).show();
    };
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('#wa-branch, #wa-department, #wa-employee').each(function () {
            $(this).select2({ width: 'style' }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
