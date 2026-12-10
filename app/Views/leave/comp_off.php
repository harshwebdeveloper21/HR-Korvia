<?= $this->extend("layout") ?>
<?= $this->section("content") ?>

<div class="container-fluid py-3 hr-compact-mobile-page">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark">
                            <i class="mdi mdi-calendar-check text-success me-2"></i>Monthly Comp-Off &amp; Leave Balance
                        </h4>
                        <p class="text-muted small mb-0">
                            Manage monthly Comp-Off (Earned / Used / Remaining) and view remaining leave balance (capped at <?= (int) ($maxLeaveCap ?? 180) ?> days).
                        </p>
                    </div>
                </div>

                <?php $role = strtolower((string) (session()->get('role') ?? '')); ?>
                <?php if (in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true)): ?>
                <form id="compOffForm" class="row g-3">
                    <?= csrf_field() ?>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Employee <span class="text-danger">*</span></label>
                        <select class="form-select" name="employee_id" id="co_employee_id" required>
                            <option value="">Select Employee</option>
                            <?php foreach (($employees ?? []) as $emp): ?>
                                <option value="<?= (int) $emp['id'] ?>">
                                    <?= esc(($emp['emp_code'] ?? '') . ' - ' . trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''))) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Month <span class="text-danger">*</span></label>
                        <input type="month" class="form-control" name="month_year" id="co_month_year" value="<?= date('Y-m') ?>" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Earned Days <span class="text-danger">*</span></label>
                        <input type="number" step="0.5" min="0" class="form-control" name="earned_days" id="co_earned" value="0" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Used Days</label>
                        <input type="number" step="0.5" min="0" class="form-control" name="used_days" id="co_used" value="0">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Remarks</label>
                        <input type="text" class="form-control" name="remarks" id="co_remarks" placeholder="Optional note">
                    </div>
                    <div class="col-12 d-flex justify-content-end">
                        <button type="submit" class="btn hr-btnbg">
                            <i class="mdi mdi-content-save me-1"></i> Save Monthly Comp-Off
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <h5 class="fw-bold mb-0">Monthly Comp-Off &amp; Leave Summary</h5>
                    <input type="month" id="coFilterMonth" class="form-control w-auto" value="<?= date('Y-m') ?>">
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Emp Code</th>
                                <th>Employee</th>
                                <th>Month</th>
                                <th>Earned Comp-Off</th>
                                <th>Used Comp-Off</th>
                                <th>Remaining Comp-Off</th>
                                <th>Remaining Leave Balance (Max 180)</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="coTableBody">
                            <tr><td colspan="9" class="text-center text-muted py-3">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};
    async function loadCompOff() {
        const month = document.getElementById('coFilterMonth').value;
        const res = await fetch('/api/comp-off/list?month=' + encodeURIComponent(month), { headers: authHeaders });
        const json = await res.json();
        const rows = json.data || [];
        const tbody = document.getElementById('coTableBody');
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="9" class="text-center text-muted py-3">No Comp-Off records for this month.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map(r => `
            <tr>
                <td><span class="badge bg-info text-dark">${r.emp_code || '-'}</span></td>
                <td class="fw-semibold">${((r.firstname || '') + ' ' + (r.lastname || '')).trim()}</td>
                <td>${r.month_year}</td>
                <td>${parseFloat(r.earned_days)}</td>
                <td>${parseFloat(r.used_days)}</td>
                <td class="fw-bold text-success">${parseFloat(r.remaining_days)}</td>
                <td>${parseFloat(r.remaining_leave_balance)} / ${parseFloat(r.max_leave_cap)} days</td>
                <td>${r.remarks || '-'}</td>
                <td>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="deleteCompOff(${r.id})">
                        <i class="mdi mdi-delete"></i>
                    </button>
                </td>
            </tr>
        `).join('');
    }

    window.deleteCompOff = async function (id) {
        if (!confirm('Delete this Comp-Off entry?')) return;
        const res = await fetch('/api/comp-off/delete/' + id, { method: 'DELETE', headers: authHeaders });
        const json = await res.json();
        if (json.status) loadCompOff();
        else alert(json.message || 'Failed to delete');
    };

    const form = document.getElementById('compOffForm');
    if (form) {
        form.addEventListener('submit', async function (e) {
            e.preventDefault();
            const res = await fetch('/api/comp-off/save', { method: 'POST', headers: authHeaders, body: new FormData(this) });
            const json = await res.json();
            if (json.status) {
                loadCompOff();
                if (window.Swal) Swal.fire('Saved', json.message, 'success');
            } else {
                const msg = json.messages ? Object.values(json.messages).join('\n') : (json.message || 'Failed');
                if (window.Swal) Swal.fire('Error', msg, 'error'); else alert(msg);
            }
        });
    }

    document.getElementById('coFilterMonth').addEventListener('change', loadCompOff);
    loadCompOff();
})();
</script>

<?= $this->endSection() ?>
