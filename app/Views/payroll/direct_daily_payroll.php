<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<style>
    .dp-mobile-expand-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid #0f4a33;
        background: #ffffff;
        color: #0f4a33;
        font-weight: 700;
        font-size: 16px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
    }
    .dp-mobile-expand-btn.expanded {
        background: #0f4a33;
        color: #ffffff;
    }
    .dp-child-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 12.5px;
    }
    .dp-child-btn {
        height: 32px !important;
        padding: 0 11px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 4px;
    }
    @media (max-width: 767.98px) {
        #directPayrollTable {
            width: 100% !important;
            table-layout: fixed !important;
        }
        #directPayrollTable thead th:last-child,
        #directPayrollTable tbody td:last-child {
            width: 74px !important;
            text-align: center !important;
        }
    }
    .select2-container:not(.select2-container--open) { width: 100% !important; }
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

<div class="container-fluid py-3 hr-compact-mobile-page">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark">
                            <i class="mdi mdi-cash-fast text-primary me-2"></i>Direct Daily Payroll (Non-Employee)
                        </h4>
                        <p class="text-muted small mb-0">
                            Process daily-rate payments without an employee ID. Totals are rounded up to the next whole rupee and included in payroll reports.
                        </p>
                    </div>
                </div>

                <form id="directPayrollForm" class="row g-3" novalidate>
                    <?= csrf_field() ?>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Person Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="person_name" id="dp_person_name" placeholder="Full Name">
                        <div class="text-danger small mt-1 dp-err" id="err_person_name"></div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="payment_date" id="dp_payment_date" value="<?= date('Y-m-d') ?>">
                        <div class="text-danger small mt-1 dp-err" id="err_payment_date"></div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Daily Rate (₹) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" class="form-control" name="daily_rate" id="dp_daily_rate" placeholder="e.g. 500">
                        <div class="text-danger small mt-1 dp-err" id="err_daily_rate"></div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Payable Days <span class="text-danger">*</span></label>
                        <input type="number" step="0.5" min="0.5" class="form-control" name="payable_days" id="dp_payable_days" value="1">
                        <div class="text-danger small mt-1 dp-err" id="err_payable_days"></div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Rounded Total (₹)</label>
                        <input type="text" class="form-control fw-bold text-success bg-light" id="dp_total_preview" value="₹0" readonly>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Branch</label>
                        <select class="form-select" name="branch_id" id="dp_branch_id">
                            <option value="">All / Head Office</option>
                            <?php foreach (($branches ?? []) as $b): ?>
                                <option value="<?= (int) $b['id'] ?>"><?= esc($b['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Payment Status</label>
                        <select class="form-select" name="payment_status" id="dp_payment_status">
                            <option value="Paid" selected>Paid</option>
                            <option value="Pending">Pending</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Remarks</label>
                        <input type="text" class="form-control" name="remarks" id="dp_remarks" placeholder="Work description / note">
                    </div>
                    <div class="col-md-2 d-flex align-items-start pt-md-4">
                        <button type="submit" class="btn hr-btnbg w-100 mt-md-1" id="dpSaveBtn">
                            <i class="mdi mdi-content-save me-1"></i> Save Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                    <h5 class="fw-bold mb-0">Direct Daily Payroll Transactions</h5>
                    <div class="d-flex align-items-center gap-2">
                        <input type="month" id="dpFilterMonth" class="form-control w-auto" value="<?= date('Y-m') ?>">
                        <button type="button" class="btn btn-outline-dark btn-sm" id="dpPrintAllBtn">
                            <i class="mdi mdi-printer me-1"></i> Print All
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped align-middle" id="directPayrollTable">
                        <thead class="table-dark">
                            <tr>
                                <th class="d-none d-md-table-cell">#</th>
                                <th>Person Name</th>
                                <th class="d-none d-md-table-cell">Payment Date</th>
                                <th class="d-none d-md-table-cell">Branch</th>
                                <th class="d-none d-md-table-cell">Daily Rate</th>
                                <th class="d-none d-md-table-cell">Payable Days</th>
                                <th class="d-none d-md-table-cell">Calculated</th>
                                <th class="d-none d-md-table-cell">Total (Rounded)</th>
                                <th class="d-none d-md-table-cell">Status</th>
                                <th class="d-none d-md-table-cell">Remarks</th>
                                <th class="d-none d-md-table-cell">Action</th>
                                <th class="d-md-none text-center" style="width: 74px;">Details</th>
                            </tr>
                        </thead>
                        <tbody id="dpTableBody">
                            <tr><td colspan="11" class="text-center text-muted py-3">Loading...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>

<!-- View Direct Payroll Modal -->
<div class="modal fade" id="dpViewModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:#0f4a33;color:#fff;">
                <h5 class="modal-title"><i class="mdi mdi-receipt me-2"></i>Direct Daily Payment Voucher</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="dpViewBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn hr-btnbg" id="dpModalPrintBtn">
                    <i class="mdi mdi-printer me-1"></i> Print Voucher
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};
    let cachedRows = [];
    let activeViewRow = null;

    function escHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
    }
    const rateEl = document.getElementById('dp_daily_rate');
    const daysEl = document.getElementById('dp_payable_days');
    const previewEl = document.getElementById('dp_total_preview');

    function updatePreview() {
        const rate = parseFloat(rateEl.value) || 0;
        const days = parseFloat(daysEl.value) || 0;
        const raw = rate * days;
        const rounded = Math.ceil(raw);
        previewEl.value = '₹' + rounded.toLocaleString('en-IN');
    }
    rateEl.addEventListener('input', updatePreview);
    daysEl.addEventListener('input', updatePreview);

    async function loadList() {
        const month = document.getElementById('dpFilterMonth').value;
        const res = await fetch('/api/direct-payroll/list?month=' + encodeURIComponent(month), { headers: authHeaders });
        const json = await res.json();
        const tbody = document.getElementById('dpTableBody');
        const rows = json.data || [];
        cachedRows = rows;
        if (!rows.length) {
            tbody.innerHTML = '<tr><td colspan="11" class="text-center text-muted py-3">No direct daily payroll entries found for this month.</td></tr>';
            return;
        }
        tbody.innerHTML = rows.map((r, i) => `
            <tr data-dp-id="${r.id}">
                <td class="d-none d-md-table-cell">${i + 1}</td>
                <td>
                    <div class="fw-semibold text-dark">${escHtml(r.person_name)}</div>
                    <div class="d-md-none d-flex align-items-center gap-2 flex-wrap mt-1">
                        <span class="fw-bold text-success small">₹${parseFloat(r.total_amount).toLocaleString('en-IN')}</span>
                        <span class="badge ${r.payment_status === 'Paid' ? 'bg-success' : 'bg-warning text-dark'}" style="font-size: 10px;">${escHtml(r.payment_status)}</span>
                    </div>
                </td>
                <td class="d-none d-md-table-cell">${escHtml(r.payment_date)}</td>
                <td class="d-none d-md-table-cell">${escHtml(r.branch_name || 'All / Head Office')}</td>
                <td class="d-none d-md-table-cell">₹${parseFloat(r.daily_rate).toFixed(2)}</td>
                <td class="d-none d-md-table-cell">${parseFloat(r.payable_days)}</td>
                <td class="d-none d-md-table-cell">₹${parseFloat(r.calculated_amount).toFixed(2)}</td>
                <td class="d-none d-md-table-cell fw-bold text-success">₹${parseFloat(r.total_amount).toLocaleString('en-IN')}</td>
                <td class="d-none d-md-table-cell"><span class="badge ${r.payment_status === 'Paid' ? 'bg-success' : 'bg-warning text-dark'}">${escHtml(r.payment_status)}</span></td>
                <td class="d-none d-md-table-cell">${escHtml(r.remarks || '-')}</td>
                <td class="d-none d-md-table-cell text-nowrap">
                    <button type="button" class="btn btn-sm btn-outline-primary me-1" title="View" onclick="viewDirectPayroll(${r.id})">
                        <i class="mdi mdi-eye"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-dark me-1" title="Print" onclick="printDirectPayroll(${r.id})">
                        <i class="mdi mdi-printer"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" title="Delete" onclick="deleteDirectPayroll(${r.id})">
                        <i class="mdi mdi-delete"></i>
                    </button>
                </td>
                <td class="d-md-none text-center">
                    <button type="button" class="dp-mobile-expand-btn js-dp-mobile-expand" onclick="toggleDpMobileRow(this, ${r.id})" aria-label="Show Details">+</button>
                </td>
            </tr>
        `).join('');
    }

    window.toggleDpMobileRow = function (btn, id) {
        const tr = btn.closest('tr');
        const next = tr.nextElementSibling;
        if (next && next.classList.contains('dp-mobile-detail-row')) {
            next.remove();
            btn.classList.remove('expanded');
            btn.textContent = '+';
            return;
        }
        const r = cachedRows.find(x => Number(x.id) === Number(id));
        if (!r) return;
        const detailTr = document.createElement('tr');
        detailTr.className = 'dp-mobile-detail-row d-md-none';
        detailTr.innerHTML = `
            <td colspan="2" style="background: #f8fafc; padding: 8px 6px;">
                <div class="dp-child-card">
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Payment Date</span><span class="fw-semibold text-dark">${escHtml(r.payment_date)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Branch</span><span class="fw-semibold text-dark">${escHtml(r.branch_name || 'All / Head Office')}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Daily Rate</span><span class="fw-semibold text-dark">₹${parseFloat(r.daily_rate).toFixed(2)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Payable Days</span><span class="fw-semibold text-dark">${parseFloat(r.payable_days)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Calculated</span><span class="fw-semibold text-dark">₹${parseFloat(r.calculated_amount).toFixed(2)}</span></div>
                    <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Total (Rounded)</span><span class="fw-bold text-success">₹${parseFloat(r.total_amount).toLocaleString('en-IN')}</span></div>
                    <div class="py-1 border-bottom"><div class="text-muted">Remarks</div><div class="text-dark text-wrap">${escHtml(r.remarks || '-')}</div></div>
                    <div class="d-flex justify-content-end gap-2 pt-2">
                        <button type="button" class="btn btn-sm dp-child-btn" style="background:#ffffff;color:#0f4a33;border:1px solid #0f4a33;" onclick="viewDirectPayroll(${r.id})"><i class="mdi mdi-eye"></i>View</button>
                        <button type="button" class="btn btn-sm dp-child-btn" style="background:#ffffff;color:#1e293b;border:1px solid #94a3b8;" onclick="printDirectPayroll(${r.id})"><i class="mdi mdi-printer"></i>Print</button>
                        <button type="button" class="btn btn-sm dp-child-btn" style="background:#dc2626;color:#ffffff;border:1px solid #dc2626;" onclick="deleteDirectPayroll(${r.id})"><i class="mdi mdi-delete"></i>Delete</button>
                    </div>
                </div>
            </td>
        `;
        tr.parentNode.insertBefore(detailTr, tr.nextSibling);
        btn.classList.add('expanded');
        btn.textContent = '−';
    };

    window.viewDirectPayroll = function (id) {
        const r = cachedRows.find(x => Number(x.id) === Number(id));
        if (!r) return;
        activeViewRow = r;
        document.getElementById('dpViewBody').innerHTML = `
            <table class="table table-bordered table-sm mb-0">
                <tr><th class="bg-light w-40">Voucher No.</th><td>DDP-${r.id}</td></tr>
                <tr><th class="bg-light">Person Name</th><td class="fw-semibold">${escHtml(r.person_name)}</td></tr>
                <tr><th class="bg-light">Payment Date</th><td>${escHtml(r.payment_date)}</td></tr>
                <tr><th class="bg-light">Branch</th><td>${escHtml(r.branch_name || 'All / Head Office')}</td></tr>
                <tr><th class="bg-light">Daily Rate</th><td>₹${parseFloat(r.daily_rate).toFixed(2)}</td></tr>
                <tr><th class="bg-light">Payable Days</th><td>${parseFloat(r.payable_days)}</td></tr>
                <tr><th class="bg-light">Calculated Amount</th><td>₹${parseFloat(r.calculated_amount).toFixed(2)}</td></tr>
                <tr><th class="bg-light">Total Payable (Rounded)</th><td class="fw-bold text-success fs-6">₹${parseFloat(r.total_amount).toLocaleString('en-IN')}</td></tr>
                <tr><th class="bg-light">Status</th><td>${escHtml(r.payment_status)}</td></tr>
                <tr><th class="bg-light">Remarks</th><td>${escHtml(r.remarks || '-')}</td></tr>
            </table>
        `;
        new bootstrap.Modal(document.getElementById('dpViewModal')).show();
    };

    window.printDirectPayroll = function (id) {
        const r = cachedRows.find(x => Number(x.id) === Number(id));
        if (!r) return;
        const win = window.open('', '_blank', 'width=750,height=600');
        win.document.write(`
            <html><head><title>Direct Daily Payroll Voucher #DDP-${r.id}</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 30px; color: #222; }
                .header { border-bottom: 2px solid #0f4a33; padding-bottom: 10px; margin-bottom: 20px; display:flex; justify-content:space-between; }
                .title { font-size: 20px; font-weight: bold; color: #0f4a33; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                th, td { border: 1px solid #ccc; padding: 8px 12px; text-align: left; }
                th { background: #f4f6f8; width: 40%; }
                .total { font-size: 16px; font-weight: bold; color: #0f4a33; }
                .sign { margin-top: 50px; display:flex; justify-content:space-between; }
                @media print { button { display:none; } }
            </style></head><body>
            <div class="header">
                <div class="title">Direct Daily Payment Voucher</div>
                <div>Voucher #: <strong>DDP-${r.id}</strong><br>Date: ${escHtml(r.payment_date)}</div>
            </div>
            <table>
                <tr><th>Payee Name</th><td><strong>${escHtml(r.person_name)}</strong></td></tr>
                <tr><th>Branch</th><td>${escHtml(r.branch_name || 'All / Head Office')}</td></tr>
                <tr><th>Daily Rate</th><td>₹${parseFloat(r.daily_rate).toFixed(2)}</td></tr>
                <tr><th>Payable Days</th><td>${parseFloat(r.payable_days)}</td></tr>
                <tr><th>Calculated Amount</th><td>₹${parseFloat(r.calculated_amount).toFixed(2)}</td></tr>
                <tr><th>Total Paid (Rounded)</th><td class="total">₹${parseFloat(r.total_amount).toLocaleString('en-IN')}</td></tr>
                <tr><th>Payment Status</th><td>${escHtml(r.payment_status)}</td></tr>
                <tr><th>Remarks</th><td>${escHtml(r.remarks || '-')}</td></tr>
            </table>
            <div class="sign"><div>Prepared By</div><div>Receiver Signature</div></div>
            <script>window.onload = function(){ window.print(); };<\/script>
            </body></html>
        `);
        win.document.close();
    };

    document.getElementById('dpModalPrintBtn').addEventListener('click', function () {
        if (activeViewRow) printDirectPayroll(activeViewRow.id);
    });

    document.getElementById('dpPrintAllBtn').addEventListener('click', function () {
        if (!cachedRows.length) {
            if (window.Swal) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Records',
                    text: 'No records to print for this month.',
                    confirmButtonColor: '#0f4a33'
                });
            }
            return;
        }
        const month = document.getElementById('dpFilterMonth').value;
        const grandTotal = cachedRows.reduce((sum, r) => sum + (parseFloat(r.total_amount) || 0), 0);
        const win = window.open('', '_blank', 'width=950,height=700');
        win.document.write(`
            <html><head><title>Direct Daily Payroll Report (${month})</title>
            <style>
                body { font-family: Arial, sans-serif; padding: 24px; color: #222; }
                h2 { color: #0f4a33; margin-bottom: 4px; }
                table { width: 100%; border-collapse: collapse; margin-top: 15px; font-size: 13px; }
                th, td { border: 1px solid #ccc; padding: 7px 10px; text-align: left; }
                th { background: #0f4a33; color: #fff; }
                tfoot td { font-weight: bold; background: #f4f6f8; }
            </style></head><body>
            <h2>Direct Daily Payroll Summary — ${escHtml(month)}</h2>
            <table>
                <thead><tr><th>#</th><th>Person Name</th><th>Date</th><th>Branch</th><th>Daily Rate</th><th>Days</th><th>Total (Rounded)</th><th>Status</th><th>Remarks</th></tr></thead>
                <tbody>
                    ${cachedRows.map((r, i) => `<tr><td>${i+1}</td><td>${escHtml(r.person_name)}</td><td>${escHtml(r.payment_date)}</td><td>${escHtml(r.branch_name || 'All / Head Office')}</td><td>₹${parseFloat(r.daily_rate).toFixed(2)}</td><td>${parseFloat(r.payable_days)}</td><td>₹${parseFloat(r.total_amount).toLocaleString('en-IN')}</td><td>${escHtml(r.payment_status)}</td><td>${escHtml(r.remarks || '-')}</td></tr>`).join('')}
                </tbody>
                <tfoot><tr><td colspan="6" style="text-align:right;">Grand Total</td><td colspan="3">₹${grandTotal.toLocaleString('en-IN')}</td></tr></tfoot>
            </table>
            <script>window.onload = function(){ window.print(); };<\/script>
            </body></html>
        `);
        win.document.close();
    });

    window.deleteDirectPayroll = async function (id) {
        if (window.Swal) {
            const confirmRes = await Swal.fire({
                title: 'Delete Entry?',
                text: 'Are you sure you want to delete this direct payroll entry?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, Delete',
                confirmButtonColor: '#dc2626'
            });
            if (!confirmRes.isConfirmed) return;
        }
        const res = await fetch('/api/direct-payroll/delete/' + id, { method: 'DELETE', headers: authHeaders });
        const json = await res.json();
        if (json.status) {
            loadList();
            if (window.Swal) Swal.fire({ icon: 'success', title: 'Deleted', text: json.message || 'Entry deleted.', timer: 1400, showConfirmButton: false });
        } else {
            if (window.Swal) Swal.fire({ icon: 'error', title: 'Error', text: json.message || 'Failed to delete.' });
        }
    };

    function clearDpErrors() {
        document.querySelectorAll('#directPayrollForm .dp-err').forEach(el => el.textContent = '');
        document.querySelectorAll('#directPayrollForm .is-invalid').forEach(el => el.classList.remove('is-invalid'));
    }

    ['dp_person_name', 'dp_payment_date', 'dp_daily_rate', 'dp_payable_days'].forEach(id => {
        const el = document.getElementById(id);
        if (!el) return;
        const evt = el.type === 'date' ? 'change' : 'input';
        el.addEventListener(evt, () => {
            el.classList.remove('is-invalid');
            const errEl = document.getElementById('err_' + el.name);
            if (errEl) errEl.textContent = '';
        });
    });

    document.getElementById('directPayrollForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        clearDpErrors();
        const btn = document.getElementById('dpSaveBtn');
        if (btn) btn.disabled = true;

        try {
            const formData = new FormData(this);
            const res = await fetch('/api/direct-payroll/save', { method: 'POST', headers: authHeaders, body: formData });
            const json = await res.json();
            if (json.status) {
                this.reset();
                document.getElementById('dp_payment_date').value = new Date().toISOString().split('T')[0];
                document.getElementById('dp_payable_days').value = '1';
                updatePreview();
                loadList();
                if (window.Swal) Swal.fire({ icon: 'success', title: 'Saved', text: json.message, timer: 1500, showConfirmButton: false });
            } else {
                const errs = json.errors || json.messages || null;
                if (errs && typeof errs === 'object') {
                    let firstInvalid = null;
                    Object.entries(errs).forEach(([field, msg]) => {
                        const input = this.querySelector(`[name="${field}"]`);
                        const errEl = document.getElementById('err_' + field);
                        if (input) {
                            input.classList.add('is-invalid');
                            if (!firstInvalid) firstInvalid = input;
                        }
                        if (errEl) errEl.textContent = msg;
                    });
                    if (firstInvalid) firstInvalid.focus();
                } else {
                    const msg = json.message || 'Validation failed';
                    if (window.Swal) Swal.fire('Error', msg, 'error'); else alert(msg);
                }
            }
        } catch (err) {
            if (window.Swal) Swal.fire('Error', 'Network error. Please try again.', 'error');
        } finally {
            if (btn) btn.disabled = false;
        }
    });

    document.getElementById('dpFilterMonth').addEventListener('change', loadList);
    loadList();
})();
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('#dp_branch_id, #dp_payment_status').each(function () {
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

<?= $this->endSection() ?>
