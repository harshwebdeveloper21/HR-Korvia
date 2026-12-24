<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border-radius: 8px !important;
        border-color: #cbd5e1 !important;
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
    .elb-card { background:#fff; border-radius:14px; border:1px solid #eef2f6; box-shadow:0 2px 10px rgba(15,23,42,.04); padding:16px 18px; margin-bottom:14px; }
    .elb-select { border:1px solid #cbd5e1; border-radius:8px; padding:8px 12px; font-size:13px; color:#1e293b; background:#fff; width:100%; }
    .elb-btn { background:var(--hr-primary-text,#0b3d2e); color:#fff; border:none; border-radius:8px; padding:9px 22px; font-size:13px; font-weight:700; cursor:pointer; }
    .elb-btn:hover { opacity:.92; }
    .elb-table { width:100%; border-collapse:separate; border-spacing:0; }
    .elb-table thead th { background:var(--hr-primary-text,#0b3d2e); color:#fff; font-size:12px; font-weight:600; text-transform:uppercase; padding:11px 14px; }
    .elb-table thead th:first-child { border-top-left-radius:8px; }
    .elb-table thead th:last-child { border-top-right-radius:8px; }
    .elb-table tbody td { padding:11px 14px; font-size:13px; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
    .elb-stat-label { font-size:12px; font-weight:600; color:#64748b; }
    .elb-stat-val { font-size:20px; font-weight:700; margin-top:2px; }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <h4 class="fw-bold mb-3">Employee Leave Balance</h4>

    <div class="elb-card">
        <div class="row g-2 mb-2">
            <div class="col-md-3">
                <select id="elb-branch" class="elb-select">
                    <option value="">Select Branch</option>
                    <?php foreach ($branches as $b) : ?>
                        <option value="<?= (int)$b['id'] ?>"><?= esc($b['branch_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select id="elb-department" class="elb-select">
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $d) : ?>
                        <option value="<?= (int)$d['id'] ?>" data-branch="<?= (int)($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select id="elb-employee" class="elb-select">
                    <option value="">Search for Employee</option>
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
            </div>
            <div class="col-md-3">
                <select id="elb-status" class="elb-select">
                    <option value="0">Active Employee</option>
                    <option value="1">Former Employee</option>
                </select>
            </div>
        </div>
        <div class="row g-2 align-items-center">
            <div class="col-md-3">
                <select id="elb-leavetype" class="elb-select">
                    <option value="">All Leave Types</option>
                    <?php foreach ($leaveTypes as $lt) : ?>
                        <option value="<?= (int)$lt['id'] ?>"><?= esc($lt['leave_type']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <select id="elb-year" class="elb-select">
                    <?php for ($y = $currentYear - 1; $y <= $currentYear + 1; $y++) : ?>
                        <option value="<?= $y ?>" <?= $y === $currentYear ? 'selected' : '' ?>><?= $y ?></option>
                    <?php endfor; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" id="elb-get-btn" class="elb-btn">VIEW DATA</button>
            </div>
        </div>
    </div>

    <div id="elb-note" class="elb-card text-muted">
        <strong>Note :</strong> Please select an employee.
    </div>

    <div id="elb-results" style="display:none;">
        <div class="elb-card">
            <div class="table-responsive">
                <table class="elb-table">
                    <thead>
                        <tr>
                            <th>Sr. No.</th>
                            <th>Leave Type</th>
                            <th>Assign Leaves</th>
                            <th>Remaining Paid Leave</th>
                            <th>Used Paid Leave</th>
                            <th>Unpaid Leave</th>
                            <th>Payout</th>
                            <th>Carry Forward</th>
                        </tr>
                    </thead>
                    <tbody id="elb-tbody"></tbody>
                </table>
            </div>
        </div>

        <div class="elb-card">
            <div class="row g-3">
                <div class="col-6 col-md-3">
                    <div class="elb-stat-label">Assign leave</div>
                    <div class="elb-stat-val text-dark" id="elb-sum-assign">0</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="elb-stat-label text-success">Remaining Paid Leave</div>
                    <div class="elb-stat-val text-success" id="elb-sum-remain">0</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="elb-stat-label text-danger">Used Paid Leave</div>
                    <div class="elb-stat-val text-danger" id="elb-sum-used">0</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="elb-stat-label text-danger">Unpaid Leave</div>
                    <div class="elb-stat-val text-danger" id="elb-sum-unpaid">0</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="elb-stat-label text-success">Payout of Paid Leave</div>
                    <div class="elb-stat-val text-success" id="elb-sum-payout">0</div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="elb-stat-label text-success">Carry Forward Paid Leave</div>
                    <div class="elb-stat-val text-success" id="elb-sum-cf">0</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const branchSel = document.getElementById('elb-branch');
    const deptSel   = document.getElementById('elb-department');
    const empSel    = document.getElementById('elb-employee');
    const statusSel = document.getElementById('elb-status');
    const ltSel     = document.getElementById('elb-leavetype');
    const yearSel   = document.getElementById('elb-year');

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

    document.getElementById('elb-get-btn').addEventListener('click', function() {
        if (!empSel.value) {
            Swal.fire({ icon:'warning', title:'Select Employee', text:'Please select an employee.', customClass:{confirmButton:'hr-btnbg'} });
            return;
        }
        const url = '<?= base_url('employee-leave-balance/data') ?>?employee_id=' + encodeURIComponent(empSel.value)
                  + '&leave_type_id=' + encodeURIComponent(ltSel.value)
                  + '&year=' + encodeURIComponent(yearSel.value);
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(resp => {
                if (!resp || resp.status !== 'success') return;
                document.getElementById('elb-note').style.display = 'none';
                document.getElementById('elb-results').style.display = 'block';

                document.getElementById('elb-tbody').innerHTML = (resp.rows || []).map(r => `
                    <tr>
                        <td>${r.sr}</td>
                        <td class="fw-semibold text-dark">${r.leave_type}</td>
                        <td>${r.assign_leaves}</td>
                        <td class="text-success fw-semibold">${r.remaining_paid}</td>
                        <td>${r.used_paid}</td>
                        <td>${r.unpaid}</td>
                        <td>${r.payout}</td>
                        <td>${r.carry_forward}</td>
                    </tr>
                `).join('');

                const s = resp.summary || {};
                document.getElementById('elb-sum-assign').textContent = s.assign ?? 0;
                document.getElementById('elb-sum-remain').textContent = s.remaining ?? 0;
                document.getElementById('elb-sum-used').textContent = s.used ?? 0;
                document.getElementById('elb-sum-unpaid').textContent = s.unpaid ?? 0;
                document.getElementById('elb-sum-payout').textContent = s.payout ?? 0;
                document.getElementById('elb-sum-cf').textContent = s.carry_forward ?? 0;
            });
    });
    if (window.jQuery && $.fn.select2) {
        $('#elb-branch, #elb-department, #elb-employee, #elb-status, #elb-leavetype, #elb-year').each(function () {
            $(this).select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
});
</script>
<?= $this->endSection(); ?>
