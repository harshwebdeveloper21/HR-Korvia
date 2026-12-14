<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<style>
  .b2b-card {
    border: 1px solid #e6e9ef;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
  }
  .b2b-table thead th {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
    border-color: var(--hr-primary, #0b3d2e) !important;
  }
  .b2b-modal-header {
    background: var(--hr-primary, #0b3d2e);
    color: var(--hr-on-primary, #ffffff);
  }
  .b2b-modal-header .btn-close {
    filter: invert(1) grayscale(100%) brightness(200%);
  }
  #companyModal .modal-dialog {
    max-width: 680px !important;
    width: 94% !important;
    margin: 1.25rem auto !important;
  }
  #viewCompanyModal .modal-dialog {
    max-width: 820px !important;
    width: 94% !important;
    margin: 1.25rem auto !important;
  }
  #companyModal .modal-content,
  #viewCompanyModal .modal-content {
    max-height: 88vh;
    border-radius: 14px;
    overflow: hidden;
  }
  #companyModal .modal-body {
    overflow-y: auto;
    padding: 16px 20px;
  }
  #companyModal .form-label {
    font-size: 12.5px;
    margin-bottom: 4px;
  }
  #companyModal .form-control,
  #companyModal .form-select {
    font-size: 13px;
    padding: 6px 10px;
  }
  .swal2-container {
    z-index: 20000 !important;
  }
  .b2b-btn-soft {
    background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0f3d2e) !important;
    border: 1px solid rgba(var(--hr-primary-rgb, 15, 61, 46), 0.25) !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    font-size: 13px !important;
    padding: 6px 14px !important;
    min-height: 36px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    text-decoration: none !important;
    transition: all 0.15s ease !important;
  }
  .b2b-btn-soft:hover, .b2b-btn-soft:focus {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0f3d2e) !important;
  }
  .b2b-btn-soft:hover i, .b2b-btn-soft:focus i {
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .b2b-icon-btn {
    width: 30px !important;
    height: 30px !important;
    padding: 0 !important;
    border-radius: 7px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
  }
  .b2b-badge-theme {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .b2b-search-group .input-group-text {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0f3d2e) !important;
  }
  .b2b-search-group .form-control {
    color: #111827 !important;
  }
  .b2b-search-group .form-control::placeholder {
    color: #6b7280 !important;
    opacity: 1 !important;
  }
  .b2b-mobile-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 12px;
    background: #fff;
  }
  .b2b-page .hr-select-menu {
    z-index: 10050 !important;
  }
  .b2b-page .hr-act-menu {
    min-width: 175px !important;
    padding: 6px !important;
    border-radius: 10px !important;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14) !important;
    border: 1px solid #e5e7eb !important;
  }
  .b2b-page .hr-act-menu .hr-act-item {
    width: 100% !important;
    height: auto !important;
    min-height: 34px !important;
    padding: 7px 10px !important;
    margin: 0 !important;
    justify-content: flex-start !important;
    align-items: center !important;
    gap: 8px !important;
    border: 0 !important;
    background: transparent !important;
    color: #1f2937 !important;
    font-size: 13px !important;
    font-weight: 500 !important;
    border-radius: 7px !important;
    text-align: left !important;
    white-space: nowrap !important;
    box-shadow: none !important;
  }
  .b2b-page .hr-act-menu .hr-act-item i {
    color: var(--hr-primary-text, #0f3d2e) !important;
    font-size: 16px !important;
    width: 18px;
    text-align: center;
  }
  .b2b-page .hr-act-menu .hr-act-item:hover {
    background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0f3d2e) !important;
  }
  .b2b-page .hr-act-menu .hr-act-item.hr-act-danger,
  .b2b-page .hr-act-menu .hr-act-item.hr-act-danger i {
    color: #dc2626 !important;
  }
  @media (min-width: 768px) {
    .b2b-page .table-responsive {
      overflow: visible !important;
    }
  }
</style>

<div class="row b2b-page">
  <div class="col-12">
    <div class="card b2b-card">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
          <div>
            <h4 class="fw-bold mb-1">
              <i class="mdi mdi-office-building me-2" style="color: var(--hr-primary, #e66136);"></i>B2B Company Management
            </h4>
            <p class="text-muted mb-0 small">Manage B2B business clients, contact details, and company-wise employee records.</p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="<?= base_url('/b2b/employees') ?>" class="btn b2b-btn-soft">
              <i class="mdi mdi-account-group"></i> All B2B Employees
            </a>
            <?php if (!empty($canManageComp)): ?>
              <button type="button" class="btn hr-btnbg" id="btnAddCompany">
                <i class="mdi mdi-plus"></i> Add B2B Company
              </button>
            <?php endif; ?>
          </div>
        </div>

        <!-- Filters -->
        <div class="row g-2 mb-3">
          <div class="col-12 col-md-5 col-lg-4">
            <div class="input-group b2b-search-group">
              <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
              <input type="text" id="companySearch" class="form-control" placeholder="Search company name, code, city, contact...">
            </div>
          </div>
          <div class="col-12 col-md-3 col-lg-2">
            <select id="companyStatusFilter" class="form-select">
              <option value="">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
          <div class="col-12 col-md-4 col-lg-6 d-flex align-items-center justify-content-md-end">
            <span class="text-muted small" id="companyCountLabel">Loading companies...</span>
          </div>
        </div>

        <!-- Desktop / Tablet Table -->
        <div class="table-responsive d-none d-md-block">
          <table class="table table-hover align-middle b2b-table mb-0">
            <thead>
              <tr>
                <th>Code</th>
                <th>Company Name</th>
                <th>Contact Person</th>
                <th>Contact Info</th>
                <th>Industry / City</th>
                <th>Employees</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody id="companiesTableBody">
              <tr>
                <td colspan="8" class="text-center py-4">
                  <div class="spinner-border text-primary spinner-border-sm me-2"></div>Loading B2B companies...
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Mobile Card View -->
        <div class="d-md-none" id="companiesMobileList"></div>
      </div>
    </div>
  </div>
</div>

<!-- Add / Edit B2B Company Modal -->
<div class="modal fade" id="companyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header b2b-modal-header py-2 px-3">
        <h5 class="modal-title fw-bold mb-0" id="companyModalTitle">Add B2B Company</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="companyForm" novalidate class="d-flex flex-column overflow-hidden">
        <div class="modal-body">
          <input type="hidden" id="comp_id" name="id">
          <div class="row g-2">
            <div class="col-12 col-md-8">
              <label class="form-label fw-semibold">Company Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="comp_name" name="company_name" placeholder="e.g. Acme Logistics Pvt. Ltd." required>
              <div class="invalid-feedback">Company name is required.</div>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Company Code</label>
              <input type="text" class="form-control" id="comp_code" name="company_code" placeholder="Auto (e.g. B2BC-001)">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Contact Person</label>
              <input type="text" class="form-control" id="comp_contact" name="contact_person" placeholder="Primary point of contact">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Email Address</label>
              <input type="email" class="form-control" id="comp_email" name="email" placeholder="contact@clientcompany.com">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Phone Number</label>
              <input type="text" class="form-control" id="comp_phone" name="phone" placeholder="+91 9876543210">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Industry</label>
              <input type="text" class="form-control" id="comp_industry" name="industry" placeholder="e.g. IT Services, Retail, Manufacturing">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">GST / Tax Number</label>
              <input type="text" class="form-control" id="comp_gst" name="gst_number" placeholder="Optional">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">City</label>
              <input type="text" class="form-control" id="comp_city" name="city" placeholder="City">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">State</label>
              <input type="text" class="form-control" id="comp_state" name="state" placeholder="State">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Website</label>
              <input type="text" class="form-control" id="comp_website" name="website" placeholder="https://...">
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Status</label>
              <select class="form-select" id="comp_status" name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Address</label>
              <textarea class="form-control" id="comp_address" name="address" rows="2" placeholder="Full office address"></textarea>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Notes</label>
              <textarea class="form-control" id="comp_notes" name="notes" rows="2" placeholder="Contract remarks or client notes"></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer py-2 px-3">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn hr-btnbg" id="btnSaveCompany">
            <i class="mdi mdi-content-save"></i> Save Company
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View Company & Company-Wise Employees Modal -->
<div class="modal fade" id="viewCompanyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header b2b-modal-header">
        <h5 class="modal-title fw-bold mb-0" id="viewCompanyTitle">Company Details</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="viewCompanyBody">
        <div class="text-center py-4"><div class="spinner-border text-primary"></div></div>
      </div>
      <div class="modal-footer">
        <a href="#" id="viewCompanyManageEmpLink" class="btn hr-btnbg btn-sm">
          <i class="mdi mdi-account-plus"></i> Manage / Filter Employees
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
(function () {
  const token         = localStorage.getItem('token') || '';
  const canManageComp = <?= !empty($canManageComp) ? 'true' : 'false' ?>;
  const canViewSalary = <?= !empty($canViewSalary) ? 'true' : 'false' ?>;
  const csrfName      = '<?= csrf_token() ?>';
  const csrfHash      = '<?= csrf_hash() ?>';
  let companiesCache  = [];
  let searchTimer     = null;

  function escHtml(v) {
    return String(v ?? '').replace(/[&<>"']/g, s => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[s]));
  }

  function authHeaders(extra = {}) {
    return Object.assign({
      'Accept': 'application/json',
      ...(token ? { 'Authorization': 'Bearer ' + token } : {})
    }, extra);
  }

  function loadCompanies() {
    const search = document.getElementById('companySearch').value.trim();
    const status = document.getElementById('companyStatusFilter').value;
    const url    = `<?= base_url('api/b2b/companies') ?>?search=${encodeURIComponent(search)}&status=${encodeURIComponent(status)}`;

    fetch(url, { headers: authHeaders(), credentials: 'same-origin' })
      .then(r => r.json())
      .then(res => {
        const tbody      = document.getElementById('companiesTableBody');
        const mobileList = document.getElementById('companiesMobileList');
        const rows       = Array.isArray(res.data) ? res.data : [];
        companiesCache = rows;
        document.getElementById('companyCountLabel').textContent = `${rows.length} company record(s)`;

        if (!rows.length) {
          tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No B2B companies found.</td></tr>';
          if (mobileList) {
            mobileList.innerHTML = '<div class="text-center py-4 text-muted border rounded">No B2B companies found.</div>';
          }
          return;
        }

        tbody.innerHTML = rows.map(c => {
          const isActive = (c.status || 'active') === 'active';
          return `
            <tr>
              <td><span class="badge bg-light text-dark border">${escHtml(c.company_code || '—')}</span></td>
              <td>
                <div class="fw-bold text-dark">${escHtml(c.company_name)}</div>
                ${c.gst_number ? `<small class="text-muted">GST: ${escHtml(c.gst_number)}</small>` : ''}
              </td>
              <td>${escHtml(c.contact_person || '—')}</td>
              <td>
                <div class="small">${escHtml(c.email || '—')}</div>
                <small class="text-muted">${escHtml(c.phone || '')}</small>
              </td>
              <td>
                <div class="small fw-medium">${escHtml(c.industry || '—')}</div>
                <small class="text-muted">${escHtml([c.city, c.state].filter(Boolean).join(', ') || '')}</small>
              </td>
              <td>
                <a href="javascript:void(0)" class="badge b2b-badge-theme text-decoration-none btn-view-company" data-id="${c.id}">
                  ${Number(c.total_employees || 0)} Total
                </a>
                <div class="mt-1" style="font-size:11px;">
                  <span class="text-success">${Number(c.active_employees || 0)} Active</span>
                  ${Number(c.inactive_employees || 0) > 0 ? `• <span class="text-danger">${Number(c.inactive_employees)} Inactive</span>` : ''}
                </div>
              </td>
              <td>
                <span class="badge ${isActive ? 'bg-success' : 'bg-secondary'}">${isActive ? 'Active' : 'Inactive'}</span>
              </td>
              <td>
                <div class="d-flex align-items-center gap-1">
                  <button type="button" class="btn b2b-btn-soft b2b-icon-btn btn-view-company" data-id="${c.id}" title="View Details & Employees">
                    <i class="mdi mdi-eye"></i>
                  </button>
                  ${canManageComp ? `
                    <button type="button" class="btn b2b-btn-soft b2b-icon-btn btn-edit-company" data-id="${c.id}" title="Edit Company">
                      <i class="mdi mdi-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-outline-danger b2b-icon-btn btn-delete-company" data-id="${c.id}" data-name="${escHtml(c.company_name)}" title="Delete Company">
                      <i class="mdi mdi-trash-can"></i>
                    </button>
                  ` : ''}
                </div>
              </td>
            </tr>`;
        }).join('');

        if (mobileList) {
          mobileList.innerHTML = rows.map(c => {
            const isActive = (c.status || 'active') === 'active';
            return `
              <div class="b2b-mobile-card">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                  <div>
                    <span class="badge bg-light text-dark border me-1">${escHtml(c.company_code || '—')}</span>
                    <span class="badge ${isActive ? 'bg-success' : 'bg-secondary'}">${isActive ? 'Active' : 'Inactive'}</span>
                    <h6 class="fw-bold mb-0 mt-1">${escHtml(c.company_name)}</h6>
                    <small class="text-muted">${escHtml(c.industry || 'B2B Client')}${c.city ? ' • ' + escHtml(c.city) : ''}</small>
                  </div>
                </div>
                <div class="small mb-2">
                  <div><strong>Contact:</strong> ${escHtml(c.contact_person || '—')}</div>
                  <div><strong>Email / Phone:</strong> ${escHtml([c.email, c.phone].filter(Boolean).join(' • ') || '—')}</div>
                  <div><strong>Employees:</strong> ${Number(c.total_employees || 0)} Total (${Number(c.active_employees || 0)} Active)</div>
                </div>
                <div class="d-flex flex-wrap gap-1 pt-2 border-top">
                  <button type="button" class="btn b2b-btn-soft btn-sm py-1 px-2 btn-view-company" data-id="${c.id}">View</button>
                  ${canManageComp ? `
                    <button type="button" class="btn b2b-btn-soft btn-sm py-1 px-2 btn-edit-company" data-id="${c.id}">Edit</button>
                    <button type="button" class="btn btn-outline-danger btn-sm py-1 px-2 btn-delete-company" data-id="${c.id}" data-name="${escHtml(c.company_name)}">Delete</button>
                  ` : ''}
                </div>
              </div>`;
          }).join('');
        }
      })
      .catch(err => {
        console.error(err);
        document.getElementById('companiesTableBody').innerHTML =
          '<tr><td colspan="8" class="text-center py-4 text-danger">Failed to load B2B companies.</td></tr>';
      });
  }

  function resetCompanyForm() {
    document.getElementById('companyForm').reset();
    document.getElementById('comp_id').value = '';
    document.getElementById('companyForm').querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
    const statusSel = document.getElementById('comp_status');
    statusSel.value = 'active';
    if (statusSel._korviaRefreshSelect) statusSel._korviaRefreshSelect();
  }

  document.getElementById('btnAddCompany')?.addEventListener('click', function () {
    resetCompanyForm();
    document.getElementById('companyModalTitle').textContent = 'Add B2B Company';
    $('#companyModal').modal('show');
  });

  document.addEventListener('click', function (e) {
    const editBtn = e.target.closest('.btn-edit-company');
    if (editBtn) {
      const id = Number(editBtn.dataset.id);
      const c  = companiesCache.find(item => Number(item.id) === id);
      if (!c) return;
      resetCompanyForm();
      document.getElementById('companyModalTitle').textContent = 'Edit B2B Company';
      document.getElementById('comp_id').value       = c.id;
      document.getElementById('comp_name').value     = c.company_name || '';
      document.getElementById('comp_code').value     = c.company_code || '';
      document.getElementById('comp_contact').value  = c.contact_person || '';
      document.getElementById('comp_email').value    = c.email || '';
      document.getElementById('comp_phone').value    = c.phone || '';
      document.getElementById('comp_industry').value = c.industry || '';
      document.getElementById('comp_gst').value      = c.gst_number || '';
      document.getElementById('comp_city').value     = c.city || '';
      document.getElementById('comp_state').value    = c.state || '';
      document.getElementById('comp_website').value  = c.website || '';
      document.getElementById('comp_address').value  = c.address || '';
      document.getElementById('comp_notes').value    = c.notes || '';
      const statusSel = document.getElementById('comp_status');
      statusSel.value = c.status || 'active';
      if (statusSel._korviaRefreshSelect) statusSel._korviaRefreshSelect();
      $('#companyModal').modal('show');
      return;
    }

    const viewBtn = e.target.closest('.btn-view-company');
    if (viewBtn) {
      const id = Number(viewBtn.dataset.id);
      openCompanyProfile(id);
      return;
    }

    const delBtn = e.target.closest('.btn-delete-company');
    if (delBtn) {
      const id   = Number(delBtn.dataset.id);
      const name = delBtn.dataset.name || 'this company';
      Swal.fire({
        icon: 'warning',
        title: 'Delete B2B Company?',
        text: `Are you sure you want to delete "${name}"?`,
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, Delete'
      }).then(result => {
        if (!result.isConfirmed) return;
        fetch(`<?= base_url('api/b2b/companies') ?>/${id}`, {
          method: 'DELETE',
          headers: authHeaders({ 'X-Requested-With': 'XMLHttpRequest' }),
          credentials: 'same-origin'
        })
          .then(async r => ({ ok: r.ok, data: await r.json() }))
          .then(({ ok, data }) => {
            if (!ok || !data.status) {
              Swal.fire('Cannot Delete', data.message || 'Delete failed.', 'error');
              return;
            }
            Swal.fire({ icon: 'success', title: 'Deleted', text: data.message, timer: 1600, showConfirmButton: false });
            loadCompanies();
          })
          .catch(() => Swal.fire('Error', 'Unable to delete company.', 'error'));
      });
    }
  });

  function openCompanyProfile(id) {
    document.getElementById('viewCompanyTitle').textContent = 'B2B Company Details';
    document.getElementById('viewCompanyBody').innerHTML = '<div class="text-center py-4"><div class="spinner-border text-primary"></div></div>';
    document.getElementById('viewCompanyManageEmpLink').href = `<?= base_url('/b2b/employees') ?>?company_id=${id}`;
    $('#viewCompanyModal').modal('show');

    fetch(`<?= base_url('api/b2b/companies') ?>/${id}`, {
      headers: authHeaders(),
      credentials: 'same-origin'
    })
      .then(r => r.json())
      .then(res => {
        if (!res.status || !res.company) {
          document.getElementById('viewCompanyBody').innerHTML = '<div class="alert alert-danger">Company not found.</div>';
          return;
        }
        const c    = res.company;
        const emps = Array.isArray(res.employees) ? res.employees : [];
        document.getElementById('viewCompanyTitle').textContent = `${c.company_name} (${c.company_code || 'B2B'})`;

        const empRowsHtml = emps.length ? emps.map(emp => {
          const fullName = [emp.first_name, emp.last_name].filter(Boolean).join(' ');
          const active   = (emp.status || 'active') === 'active';
          const salText  = canViewSalary ? ('₹' + Number(emp.salary || 0).toLocaleString('en-IN')) : '******';
          return `
            <tr>
              <td><span class="badge bg-light text-dark border">${escHtml(emp.employee_code)}</span></td>
              <td>
                <div class="fw-semibold">${escHtml(fullName)}</div>
                <small class="text-muted">${escHtml(emp.email)}</small>
              </td>
              <td>${escHtml(emp.mobile || '—')}</td>
              <td>${escHtml(emp.department_name || '—')}</td>
              <td>${escHtml(emp.designation_name || '—')}</td>
              <td>${escHtml(salText)}</td>
              <td><span class="badge ${active ? 'bg-success' : 'bg-secondary'}">${active ? 'Active' : 'Inactive'}</span></td>
              <td>
                <a href="<?= base_url('/b2b/employees/view/') ?>${emp.id}" class="btn b2b-btn-soft btn-sm py-0 px-2">Profile</a>
              </td>
            </tr>`;
        }).join('') : '<tr><td colspan="8" class="text-center py-3 text-muted">No employees assigned to this company yet.</td></tr>';

        document.getElementById('viewCompanyBody').innerHTML = `
          <div class="row g-3 mb-4">
            <div class="col-md-6">
              <div class="p-3 border rounded bg-light h-100">
                <h6 class="fw-bold mb-2">Company Profile</h6>
                <div class="small mb-1"><strong>Code:</strong> ${escHtml(c.company_code || '—')}</div>
                <div class="small mb-1"><strong>Industry:</strong> ${escHtml(c.industry || '—')}</div>
                <div class="small mb-1"><strong>GST / Tax ID:</strong> ${escHtml(c.gst_number || '—')}</div>
                <div class="small mb-1"><strong>Status:</strong> <span class="badge ${c.status === 'active' ? 'bg-success' : 'bg-secondary'}">${escHtml(c.status)}</span></div>
                <div class="small"><strong>Address:</strong> ${escHtml([c.address, c.city, c.state].filter(Boolean).join(', ') || '—')}</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 border rounded bg-light h-100">
                <h6 class="fw-bold mb-2">Primary Contact</h6>
                <div class="small mb-1"><strong>Contact Person:</strong> ${escHtml(c.contact_person || '—')}</div>
                <div class="small mb-1"><strong>Email:</strong> ${escHtml(c.email || '—')}</div>
                <div class="small mb-1"><strong>Phone:</strong> ${escHtml(c.phone || '—')}</div>
                <div class="small mb-1"><strong>Website:</strong> ${escHtml(c.website || '—')}</div>
                <div class="small"><strong>Notes:</strong> ${escHtml(c.notes || '—')}</div>
              </div>
            </div>
          </div>
          <h6 class="fw-bold mb-2">Assigned B2B Employees (${emps.length})</h6>
          <div class="table-responsive">
            <table class="table table-sm table-hover align-middle b2b-table mb-0">
              <thead>
                <tr>
                  <th>Emp ID</th>
                  <th>Name</th>
                  <th>Mobile</th>
                  <th>Department</th>
                  <th>Designation</th>
                  <th>Salary</th>
                  <th>Status</th>
                  <th>View</th>
                </tr>
              </thead>
              <tbody>${empRowsHtml}</tbody>
            </table>
          </div>`;
      })
      .catch(() => {
        document.getElementById('viewCompanyBody').innerHTML = '<div class="alert alert-danger">Failed to load company details.</div>';
      });
  }

  document.getElementById('companyForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const id          = document.getElementById('comp_id').value;
    const companyName = document.getElementById('comp_name').value.trim();
    if (!companyName || companyName.length < 2) {
      document.getElementById('comp_name').classList.add('is-invalid');
      return;
    }

    const payload = {
      company_name:   companyName,
      company_code:   document.getElementById('comp_code').value.trim(),
      contact_person: document.getElementById('comp_contact').value.trim(),
      email:          document.getElementById('comp_email').value.trim(),
      phone:          document.getElementById('comp_phone').value.trim(),
      industry:       document.getElementById('comp_industry').value.trim(),
      gst_number:     document.getElementById('comp_gst').value.trim(),
      city:           document.getElementById('comp_city').value.trim(),
      state:          document.getElementById('comp_state').value.trim(),
      website:        document.getElementById('comp_website').value.trim(),
      status:         document.getElementById('comp_status').value,
      address:        document.getElementById('comp_address').value.trim(),
      notes:          document.getElementById('comp_notes').value.trim(),
      [csrfName]:     csrfHash
    };

    const btn = document.getElementById('btnSaveCompany');
    btn.disabled = true;

    const url = id ? `<?= base_url('api/b2b/companies') ?>/${id}` : `<?= base_url('api/b2b/companies') ?>`;
    fetch(url, {
      method: 'POST',
      headers: authHeaders({ 'Content-Type': 'application/json' }),
      credentials: 'same-origin',
      body: JSON.stringify(payload)
    })
      .then(async r => ({ ok: r.ok, data: await r.json() }))
      .then(({ ok, data }) => {
        btn.disabled = false;
        if (!ok || !data.status) {
          const msg = data.messages ? Object.values(data.messages).join('\n') : (data.message || 'Validation failed.');
          Swal.fire('Validation Error', msg, 'warning');
          return;
        }
        $('#companyModal').modal('hide');
        Swal.fire({ icon: 'success', title: 'Success', text: data.message, timer: 1600, showConfirmButton: false });
        loadCompanies();
      })
      .catch(() => {
        btn.disabled = false;
        Swal.fire('Error', 'Unable to save B2B company.', 'error');
      });
  });

  document.getElementById('companySearch').addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(loadCompanies, 280);
  });
  document.getElementById('companyStatusFilter').addEventListener('change', loadCompanies);

  if (typeof window.enhanceKorviaSelect === 'function') {
    window.enhanceKorviaSelect('.b2b-page select');
  }

  loadCompanies();
})();
</script>
<?= $this->endSection(); ?>
