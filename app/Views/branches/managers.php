 <?php $this->extend('layout'); ?>
<?php $this->section('content'); ?>
<style>
  .bm-mobile-expand-btn {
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
  .bm-mobile-expand-btn.expanded {
    background: #0f4a33;
    color: #ffffff;
  }
  .bm-child-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 12.5px;
  }
  @media (max-width: 767.98px) {
    #branchManagersTable {
      width: 100% !important;
      table-layout: fixed !important;
    }
    #branchManagersTable thead th:last-child,
    #branchManagersTable tbody td:last-child {
      width: 74px !important;
      text-align: center !important;
    }
  }
</style>

<div class="row hr-compact-mobile-page">
  <div class="col-12">
    <div class="card mb-4">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3 mb-md-4 flex-wrap gap-2">
          <div>
            <h4 class="card-title mb-1">
              <i class="mdi mdi-account-tie text-primary me-2"></i>Branch Managers Directory
            </h4>
            <p class="text-muted mb-0 small">Overview of all company branches and their appointed Branch Admins.</p>
          </div>
          <div class="d-flex flex-wrap gap-2 w-100 w-md-auto" style="width: auto;">
            <a href="<?= base_url('/branches') ?>" class="btn btn-sm hr-btnbg flex-fill flex-md-grow-0 text-nowrap">
              <i class="mdi mdi-office-building me-1"></i> Manage Branches
            </a>
            <a href="<?= base_url('/department-managers') ?>" class="btn btn-sm hr-btnbg flex-fill flex-md-grow-0 text-nowrap">
              <i class="mdi mdi-account-multiple me-1"></i> Department Managers
            </a>
          </div>
        </div>

        <!-- Quick Summary Cards -->
        <div class="row g-2 g-md-3 mb-3 mb-md-4">
          <div class="col-6 col-md-3">
            <div class="p-2 p-md-3 border rounded bg-light text-center h-100">
              <div class="text-muted small mb-1">Total Branches</div>
              <h3 class="fw-bold mb-0 text-dark fs-4 fs-md-3" id="statTotalBranches">—</h3>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="p-2 p-md-3 border rounded bg-light text-center h-100">
              <div class="text-muted small mb-1">Assigned Managers</div>
              <h3 class="fw-bold mb-0 text-success fs-4 fs-md-3" id="statAssignedManagers">—</h3>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="p-2 p-md-3 border rounded bg-light text-center h-100">
              <div class="text-muted small mb-1">Unassigned Branches</div>
              <h3 class="fw-bold mb-0 text-warning fs-4 fs-md-3" id="statUnassignedBranches">—</h3>
            </div>
          </div>
          <div class="col-6 col-md-3">
            <div class="p-2 p-md-3 border rounded bg-light text-center h-100">
              <div class="text-muted small mb-1">Total Branch Staff</div>
              <h3 class="fw-bold mb-0 text-primary fs-4 fs-md-3" id="statTotalStaff">—</h3>
            </div>
          </div>
        </div>

        <!-- Search Bar -->
        <div class="row mb-3">
          <div class="col-12 col-md-4">
            <div class="input-group">
              <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
              <input type="text" id="managerSearch" class="form-control" placeholder="Search branch, manager, city...">
            </div>
          </div>
        </div>

        <!-- Branch Managers Table -->
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="branchManagersTable">
            <thead class="table-light">
              <tr>
                <th class="d-none d-md-table-cell" style="width: 45px;">#</th>
                <th>Branch</th>
                <th class="d-none d-md-table-cell">Location</th>
                <th class="d-none d-md-table-cell">Branch Manager</th>
                <th class="d-none d-md-table-cell text-center">Depts</th>
                <th class="d-none d-md-table-cell text-center">Staff</th>
                <th class="d-none d-md-table-cell text-center">Status</th>
                <th class="d-none d-md-table-cell text-center" style="width: 80px;">Actions</th>
                <th class="d-md-none text-center" style="width: 74px;">Details</th>
              </tr>
            </thead>
            <tbody id="branchManagersTableBody">
              <tr><td colspan="9" class="text-center py-4"><div class="spinner-border text-primary"></div></td></tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>
  </div>
</div>

<?php $this->endSection(); ?>

<?php $this->section('scripts'); ?>
<script>
let allBranchManagers = [];

function loadBranchManagers() {
  fetch('/api/branch-managers', {
    headers: { 'Authorization': 'Bearer ' + localStorage.getItem('token') },
    credentials: 'same-origin'
  })
  .then(r => r.json())
  .then(res => {
    if (res.status === 'success' && res.data) {
      allBranchManagers = res.data;
      updateStats(allBranchManagers);
      renderTable(allBranchManagers);
    } else {
      document.getElementById('branchManagersTableBody').innerHTML =
        '<tr><td colspan="8" class="text-center py-4 text-muted">No branch manager data found.</td></tr>';
    }
  })
  .catch(() => {
    document.getElementById('branchManagersTableBody').innerHTML =
      '<tr><td colspan="8" class="text-center py-4 text-danger">Failed to load branch managers.</td></tr>';
  });
}

function updateStats(data) {
  const total = data.length;
  let assigned = 0;
  let unassigned = 0;
  let staff = 0;

  data.forEach(b => {
    if (b.manager_id) assigned++;
    else unassigned++;
    staff += parseInt(b.staff_count || 0, 10);
  });

  document.getElementById('statTotalBranches').textContent = total;
  document.getElementById('statAssignedManagers').textContent = assigned;
  document.getElementById('statUnassignedBranches').textContent = unassigned;
  document.getElementById('statTotalStaff').textContent = staff;
}

function renderTable(data) {
  const tbody = document.getElementById('branchManagersTableBody');
  if (!data.length) {
    tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted">No matching branch managers.</td></tr>';
    return;
  }

  window._bmRowsMap = {};
  tbody.innerHTML = data.map((b, i) => {
    window._bmRowsMap[b.branch_id] = b;
    const hasManager = !!b.manager_id;
    const managerName = hasManager ? `${b.firstname || ''} ${b.lastname || ''}`.trim() || b.manager_email : null;
    const initial = managerName ? managerName.charAt(0).toUpperCase() : '?';

    const managerCell = hasManager
      ? `<div class="d-flex align-items-center gap-2">
           <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 34px; height: 34px; font-weight: 600; font-size: 13px;">
             ${initial}
           </div>
           <div>
             <div class="fw-bold">${escHtml(managerName)}</div>
             <div class="small text-muted">${escHtml(b.manager_email || '')} ${b.contact_number ? '• ' + escHtml(b.contact_number) : ''}</div>
           </div>
         </div>`
      : `<span class="badge bg-warning text-dark"><i class="mdi mdi-alert-circle-outline me-1"></i>No Manager Assigned</span>`;

    return `
      <tr>
        <td class="d-none d-md-table-cell">${i + 1}</td>
        <td>
          <strong>${escHtml(b.branch_name)}</strong>
          <div class="d-flex align-items-center gap-1 flex-wrap mt-1">
            <span class="badge bg-secondary" style="font-size: 10px;">${escHtml(b.branch_code)}</span>
            <span class="d-md-none small text-muted">${escHtml(managerName || 'No Manager')}</span>
          </div>
        </td>
        <td class="d-none d-md-table-cell">${escHtml(b.branch_city || '—')}</td>
        <td class="d-none d-md-table-cell">${managerCell}</td>
        <td class="d-none d-md-table-cell text-center"><span class="badge bg-info text-dark">${b.department_count || 0}</span></td>
        <td class="d-none d-md-table-cell text-center"><span class="badge bg-primary">${b.staff_count || 0}</span></td>
        <td class="d-none d-md-table-cell text-center">
          ${b.branch_status === 'active'
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-secondary">Inactive</span>'}
        </td>
        <td class="d-none d-md-table-cell text-center">
          <a href="/branches/assign-manager/${b.branch_id}" class="btn btn-sm hr-btnbg px-2" title="${hasManager ? 'Change Manager' : 'Assign Manager'}" aria-label="${hasManager ? 'Change Manager' : 'Assign Manager'}">
            <i class="mdi mdi-account-cog"></i>
          </a>
        </td>
        <td class="d-md-none text-center">
          <button type="button" class="bm-mobile-expand-btn" onclick="toggleBmMobileRow(this, ${b.branch_id})" aria-label="Show Details">+</button>
        </td>
      </tr>`;
  }).join('');
}

function toggleBmMobileRow(btn, branchId) {
  const tr = btn.closest('tr');
  const next = tr.nextElementSibling;
  if (next && next.classList.contains('bm-mobile-detail-row')) {
    next.remove();
    btn.classList.remove('expanded');
    btn.textContent = '+';
    return;
  }
  const b = (window._bmRowsMap || {})[branchId];
  if (!b) return;
  const hasManager = !!b.manager_id;
  const managerName = hasManager ? `${b.firstname || ''} ${b.lastname || ''}`.trim() || b.manager_email : null;
  const managerText = hasManager
    ? `<div class="fw-semibold text-dark">${escHtml(managerName)}</div><div class="small text-muted">${escHtml(b.manager_email || '')}</div>`
    : `<span class="badge bg-warning text-dark">No Manager Assigned</span>`;
  const statusBadge = b.branch_status === 'active'
    ? '<span class="badge bg-success">Active</span>'
    : '<span class="badge bg-secondary">Inactive</span>';

  const detailTr = document.createElement('tr');
  detailTr.className = 'bm-mobile-detail-row d-md-none';
  detailTr.innerHTML = `
    <td colspan="2" style="background: #f8fafc; padding: 8px 6px;">
      <div class="bm-child-card">
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Location</span><span class="fw-semibold text-dark">${escHtml(b.branch_city || '—')}</span></div>
        <div class="py-1 border-bottom"><div class="text-muted">Branch Manager</div>${managerText}</div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Departments</span><span class="badge bg-info text-dark">${b.department_count || 0}</span></div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Staff Count</span><span class="badge bg-primary">${b.staff_count || 0}</span></div>
        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Status</span>${statusBadge}</div>
        <div class="d-flex justify-content-end pt-2">
          <a href="/branches/assign-manager/${b.branch_id}" class="btn btn-sm hr-btnbg text-nowrap">
            <i class="mdi mdi-account-cog me-1"></i>${hasManager ? 'Change Manager' : 'Assign Manager'}
          </a>
        </div>
      </div>
    </td>
  `;
  tr.parentNode.insertBefore(detailTr, tr.nextSibling);
  btn.classList.add('expanded');
  btn.textContent = '−';
}

document.getElementById('managerSearch')?.addEventListener('input', function(e) {
  const query = e.target.value.toLowerCase().trim();
  const filtered = allBranchManagers.filter(b => {
    const bName = (b.branch_name || '').toLowerCase();
    const bCode = (b.branch_code || '').toLowerCase();
    const city  = (b.branch_city || '').toLowerCase();
    const mName = `${b.firstname || ''} ${b.lastname || ''}`.toLowerCase();
    const mMail = (b.manager_email || '').toLowerCase();
    return bName.includes(query) || bCode.includes(query) || city.includes(query) || mName.includes(query) || mMail.includes(query);
  });
  renderTable(filtered);
});

function escHtml(str) {
  return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

loadBranchManagers();
</script>
<?php $this->endSection(); ?>
