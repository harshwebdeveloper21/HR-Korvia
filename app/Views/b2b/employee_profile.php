<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<?php
  $emp        = $employee;
  $fullName   = trim(($emp['first_name'] ?? '') . ' ' . ($emp['last_name'] ?? ''));
  $initials   = strtoupper(substr($emp['first_name'] ?? 'B', 0, 1) . substr($emp['last_name'] ?? '', 0, 1));
  $isActive   = strtolower((string) ($emp['status'] ?? 'active')) === 'active';
  $salAllowed = !empty($canViewSalary) && ($emp['salary'] !== '******');
?>

<style>
  .b2b-profile-card {
    border: 1px solid #e6e9ef;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    background: #fff;
  }
  .b2b-profile-banner {
    background: linear-gradient(135deg, var(--hr-primary, #0b3d2e), var(--hr-primary-dark, #082b20));
    color: var(--hr-on-primary, #fff);
    border-radius: 14px 14px 0 0;
    padding: 24px;
  }
  .b2b-lg-avatar {
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.18);
    color: #fff;
    font-size: 24px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 2px solid rgba(255, 255, 255, 0.45);
    flex-shrink: 0;
  }
  .b2b-detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 10px 0;
    border-bottom: 1px dashed #e5e7eb;
    gap: 16px;
    font-size: 13.5px;
  }
  .b2b-detail-row:last-child {
    border-bottom: 0;
    padding-bottom: 2px;
  }
  .b2b-detail-row:first-child {
    padding-top: 2px;
  }
  .b2b-detail-label {
    color: #6b7280;
    font-weight: 500;
    flex-shrink: 0;
  }
  .b2b-detail-val {
    color: #111827;
    font-weight: 600;
    text-align: right;
    word-break: break-word;
  }
  .b2b-info-panel {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
  }
  .b2b-section-head {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    color: var(--hr-primary-text, #0f3d2e);
    margin-bottom: 10px;
  }
  .b2b-status-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 700;
  }
  .b2b-status-pill.is-active {
    background: #dcfce7;
    color: #15803d;
  }
  .b2b-status-pill.is-inactive {
    background: #fee2e2;
    color: #b91c1c;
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
    gap: 5px !important;
    text-decoration: none !important;
  }
  .b2b-btn-soft:hover, .b2b-btn-soft:focus {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0f3d2e) !important;
  }
  .b2b-page .hr-select-menu { z-index: 10050 !important; }
</style>

<div class="row b2b-page">
  <div class="col-12">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <a href="<?= base_url('/b2b/employees') ?>" class="btn b2b-btn-soft">
        <i class="mdi mdi-arrow-left"></i> Back to B2B Employees
      </a>
      <?php if (!empty($canManageEmp)): ?>
        <div class="d-flex flex-wrap gap-2">
          <button type="button" class="btn b2b-btn-soft" id="btnProfileToggleStatus">
            <i class="mdi <?= $isActive ? 'mdi-account-off' : 'mdi-account-check' ?>"></i>
            <?= $isActive ? 'Deactivate' : 'Activate' ?>
          </button>
          <button type="button" class="btn hr-btnbg" id="btnProfileAssignCo">
            <i class="mdi mdi-office-building-cog"></i> Reassign Branch
          </button>
        </div>
      <?php endif; ?>
    </div>

    <div class="b2b-profile-card mb-4">
      <div class="b2b-profile-banner">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
          <div class="d-flex align-items-center gap-3">
            <div class="b2b-lg-avatar"><?= esc($initials) ?></div>
            <div>
              <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                <span class="badge bg-white text-dark fw-semibold px-2 py-1"><?= esc($emp['employee_code']) ?></span>
                <span class="b2b-status-pill <?= $isActive ? 'is-active' : 'is-inactive' ?>" id="profileStatusBadge">
                  <?= $isActive ? 'Active' : 'Inactive' ?>
                </span>
              </div>
              <h4 class="fw-bold mb-1 text-white"><?= esc($fullName) ?></h4>
              <div class="small" style="color: rgba(255,255,255,0.85);">
                <?= esc($emp['designation_name'] ?? 'B2B Staff') ?>
                <?= !empty($emp['department_name']) ? ' • ' . esc($emp['department_name']) : '' ?>
                <?php $branchOrComp = $emp['branch_name'] ?? $emp['company_name'] ?? ''; ?>
                <?= $branchOrComp !== '' ? ' • ' . esc($branchOrComp) : '' ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card-body p-4">
        <div class="row g-4">
          <!-- Personal & Job Info -->
          <div class="col-12 col-lg-6">
            <div class="b2b-section-head">
              <i class="mdi mdi-account-card-details-outline fs-6"></i> Employee Information
            </div>
            <div class="b2b-info-panel">
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Employee ID</span>
                <span class="b2b-detail-val"><?= esc($emp['employee_code']) ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Full Name</span>
                <span class="b2b-detail-val"><?= esc($fullName) ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Email Address</span>
                <span class="b2b-detail-val"><?= esc($emp['email']) ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Mobile Number</span>
                <span class="b2b-detail-val"><?= esc($emp['mobile']) ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Department</span>
                <span class="b2b-detail-val"><?= esc($emp['department_name'] ?? '—') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Designation</span>
                <span class="b2b-detail-val"><?= esc($emp['designation_name'] ?? '—') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Joining Date</span>
                <span class="b2b-detail-val"><?= !empty($emp['joining_date']) ? esc(date('d M Y', strtotime($emp['joining_date']))) : '—' ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Work Location</span>
                <span class="b2b-detail-val"><?= esc($emp['work_location'] ?: '—') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Gender</span>
                <span class="b2b-detail-val"><?= esc($emp['gender'] ? ucfirst($emp['gender']) : '—') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Address</span>
                <span class="b2b-detail-val"><?= esc($emp['address'] ?: '—') ?></span>
              </div>
              <?php if (!$isActive && !empty($emp['status_reason'])): ?>
                <div class="b2b-detail-row">
                  <span class="b2b-detail-label">Deactivation Reason</span>
                  <span class="b2b-detail-val text-danger"><?= esc($emp['status_reason']) ?></span>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- B2B Branch + Salary Details -->
          <div class="col-12 col-lg-6">
            <div class="b2b-section-head">
              <i class="mdi mdi-office-building-outline fs-6"></i> Assigned B2B Branch
            </div>
            <div class="b2b-info-panel mb-4">
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">B2B Branch</span>
                <span class="b2b-detail-val" id="profileCompanyName"><?= esc($emp['branch_name'] ?? $emp['company_name'] ?? 'Unassigned') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Branch Code</span>
                <span class="b2b-detail-val"><?= esc($emp['branch_code'] ?? $emp['company_code'] ?? '—') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">City</span>
                <span class="b2b-detail-val"><?= esc($emp['branch_city'] ?? $emp['company_city'] ?? '—') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Phone</span>
                <span class="b2b-detail-val"><?= esc($emp['branch_phone'] ?? $emp['company_phone'] ?? '—') ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Address</span>
                <span class="b2b-detail-val"><?= esc($emp['branch_address'] ?? $emp['company_address'] ?? '—') ?></span>
              </div>
            </div>

            <div class="b2b-section-head">
              <i class="mdi mdi-cash-multiple fs-6"></i> Salary Details
            </div>
            <div class="b2b-info-panel">
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Basic Salary</span>
                <span class="b2b-detail-val"><?= $salAllowed ? '₹' . number_format((float) $emp['basic_salary'], 2) : '******' ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">HRA</span>
                <span class="b2b-detail-val"><?= $salAllowed ? '₹' . number_format((float) $emp['hra'], 2) : '******' ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label">Other Allowances</span>
                <span class="b2b-detail-val"><?= $salAllowed ? '₹' . number_format((float) $emp['other_allowances'], 2) : '******' ?></span>
              </div>
              <div class="b2b-detail-row">
                <span class="b2b-detail-label fw-bold text-dark">Total Monthly Salary</span>
                <span class="b2b-detail-val fs-6" style="color: #15803d;"><?= $salAllowed ? '₹' . number_format((float) $emp['salary'], 2) : '******' ?></span>
              </div>
              <?php if ($salAllowed && !empty($emp['salary_notes'])): ?>
                <div class="b2b-detail-row">
                  <span class="b2b-detail-label">Notes</span>
                  <span class="b2b-detail-val"><?= esc($emp['salary_notes']) ?></span>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Reassign Branch Modal -->
<div class="modal fade" id="profileAssignModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background: var(--hr-primary, #0b3d2e); color: var(--hr-on-primary, #fff);">
        <h5 class="modal-title fw-bold mb-0">Reassign B2B Branch</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="profileAssignForm">
        <div class="modal-body">
          <label class="form-label fw-semibold">Select B2B Branch</label>
          <select class="form-select" id="profile_branch_select" required>
            <?php foreach ($branches as $b): ?>
              <option value="<?= (int) $b['id'] ?>" <?= ((int) ($emp['branch_id'] ?? 0) === (int) $b['id']) ? 'selected' : '' ?>>
                <?= esc($b['name']) ?><?= !empty($b['code']) ? ' (' . esc($b['code']) . ')' : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn hr-btnbg">Save Assignment</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
(function () {
  const empId     = <?= (int) $emp['id'] ?>;
  let curStatus   = '<?= esc(strtolower((string) ($emp['status'] ?? 'active'))) ?>';
  const token     = localStorage.getItem('token') || '';
  const csrfName  = '<?= csrf_token() ?>';
  const csrfHash  = '<?= csrf_hash() ?>';

  function headers() {
    return {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      ...(token ? { 'Authorization': 'Bearer ' + token } : {})
    };
  }

  document.getElementById('btnProfileToggleStatus')?.addEventListener('click', function () {
    const nextStatus = curStatus === 'active' ? 'inactive' : 'active';
    Swal.fire({
      icon: 'question',
      title: `${nextStatus === 'active' ? 'Activate' : 'Deactivate'} Employee?`,
      input: nextStatus === 'inactive' ? 'text' : undefined,
      inputLabel: nextStatus === 'inactive' ? 'Reason (optional)' : undefined,
      showCancelButton: true,
      confirmButtonColor: '#0b3d2e'
    }).then(res => {
      if (!res.isConfirmed) return;
      fetch(`<?= base_url('api/b2b/employees') ?>/${empId}/toggle-status`, {
        method: 'POST',
        headers: headers(),
        credentials: 'same-origin',
        body: JSON.stringify({ status: nextStatus, status_reason: res.value || '', [csrfName]: csrfHash })
      })
        .then(r => r.json())
        .then(data => {
          if (!data.status) {
            Swal.fire('Error', data.message || 'Update failed.', 'error');
            return;
          }
          Swal.fire({ icon: 'success', title: 'Updated', text: data.message, timer: 1300, showConfirmButton: false })
            .then(() => location.reload());
        });
    });
  });

  document.getElementById('btnProfileAssignCo')?.addEventListener('click', function () {
    $('#profileAssignModal').modal('show');
  });

  if (typeof window.enhanceKorviaSelect === 'function') {
    window.enhanceKorviaSelect('.b2b-page select');
  }

  document.getElementById('profileAssignForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const branchId = document.getElementById('profile_branch_select').value;
    fetch(`<?= base_url('api/b2b/employees') ?>/${empId}/assign-branch`, {
      method: 'POST',
      headers: headers(),
      credentials: 'same-origin',
      body: JSON.stringify({ branch_id: branchId, [csrfName]: csrfHash })
    })
      .then(r => r.json())
      .then(data => {
        if (!data.status) {
          Swal.fire('Error', data.message || 'Failed.', 'error');
          return;
        }
        $('#profileAssignModal').modal('hide');
        Swal.fire({ icon: 'success', title: 'Assigned', text: data.message, timer: 1300, showConfirmButton: false })
          .then(() => location.reload());
      });
  });
})();
</script>
<?= $this->endSection(); ?>
