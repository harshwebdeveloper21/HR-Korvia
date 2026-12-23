<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">

<style>
  #empModal .select2-container { width: 100% !important; }
  #empModal .select2-container--default .select2-selection--single,
  .b2b-page .select2-container--default .select2-selection--single {
    height: 38px !important;
    border-radius: 6px !important;
    border-color: #ced4da !important;
    display: flex;
    align-items: center;
  }
  #empModal .select2-container--default .select2-selection--single .select2-selection__rendered,
  .b2b-page .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px !important;
    font-size: 13px;
    color: #1e293b;
    padding-left: 12px !important;
    padding-right: 36px !important;
  }
  #empModal .select2-container--default .select2-selection--single .select2-selection__arrow,
  .b2b-page .select2-container--default .select2-selection--single .select2-selection__arrow {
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
  #empModal .select2-container--default .select2-selection--single .select2-selection__arrow b,
  .b2b-page .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
  .select2-dropdown {
    border-radius: 12px !important;
    border: 1px solid #e2e8f0 !important;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
    padding: 6px !important;
    margin-top: 4px !important;
    overflow: hidden;
  }
  .select2-container--default .select2-search--dropdown { padding: 4px 4px 8px !important; }
  .select2-container--default .select2-search--dropdown .select2-search__field {
    border: 1px solid #d8e0e8;
    border-radius: 8px;
    padding: 6px 10px;
    font-size: 13px;
    outline: none;
  }
  .select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: #0b3d2e; }
  .select2-container--default .select2-results__option {
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 13px;
    color: #1e293b;
  }
  body .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable,
  body .select2-container--default .select2-results__option--highlighted[aria-selected],
  body .select2-container--default .select2-results__option--highlighted,
  body .select2-container--default .select2-results__option[aria-selected="true"] {
    background-color: #ecfdf5 !important;
    color: #0b3d2e !important;
    font-weight: 600;
  }
  .b2b-card {
    border: 1px solid #e6e9ef;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
  }
  .b2b-table {
    width: 100%;
    table-layout: auto;
  }
  .b2b-table thead th {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    font-size: 11px !important;
    font-weight: 600;
    letter-spacing: 0.02em;
    white-space: nowrap;
    padding: 10px 8px !important;
    border-color: var(--hr-primary, #0b3d2e) !important;
  }
  .b2b-table tbody td {
    padding: 10px 8px !important;
    font-size: 12.5px;
    vertical-align: middle;
  }
  .b2b-emp-page .table-responsive {
    overflow-x: auto !important;
    overflow-y: visible;
    max-width: 100%;
  }
  .b2b-modal-header {
    background: var(--hr-primary, #0b3d2e);
    color: var(--hr-on-primary, #ffffff);
  }
  .b2b-modal-header .btn-close {
    filter: invert(1) grayscale(100%) brightness(200%);
  }
  .b2b-emp-avatar {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.14);
    color: var(--hr-primary-text, #0b3d2e);
    font-weight: 700;
    font-size: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .b2b-mobile-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 13px;
    margin-bottom: 10px;
    background: #ffffff;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
  }
  .b2b-mobile-meta {
    background: #f8fafc;
    border: 1px solid #eef2f6;
    border-radius: 9px;
    padding: 8px 10px;
    font-size: 12.5px;
    margin-bottom: 10px;
  }
  .b2b-mobile-actions {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 7px;
  }
  .b2b-mobile-actions.single-col {
    grid-template-columns: 1fr;
  }
  .b2b-mobile-actions .btn {
    width: 100% !important;
    min-height: 34px !important;
    padding: 5px 8px !important;
    font-size: 12.5px !important;
    white-space: nowrap !important;
  }
  .b2b-header-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
  }
  .b2b-header-actions .btn {
    white-space: nowrap;
    min-height: 36px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
  }
  .b2b-btn-warn-soft {
    background: rgba(217, 119, 6, 0.09) !important;
    color: #b45309 !important;
    border: 1px solid rgba(217, 119, 6, 0.28) !important;
    border-radius: 6px !important;
    font-weight: 600 !important;
    font-size: 13px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 5px !important;
    transition: all 0.15s ease !important;
  }
  .b2b-btn-warn-soft:hover {
    background: #b45309 !important;
    color: #ffffff !important;
    border-color: #b45309 !important;
  }
  @media (max-width: 767.98px) {
    .content-wrapper:has(.b2b-emp-page) {
      padding: 8px 6px 76px 6px !important;
    }
    .b2b-emp-page {
      margin-left: 0 !important;
      margin-right: 0 !important;
    }
    .b2b-emp-page > [class*="col-"] {
      padding-left: 0 !important;
      padding-right: 0 !important;
    }
    .b2b-emp-page .b2b-card {
      border-radius: 10px;
    }
    .b2b-emp-page .b2b-card > .card-body {
      padding: 12px 10px !important;
    }
    #empModal,
    #assignCompanyModal {
      z-index: 10600 !important;
    }
    #empModal .modal-dialog,
    #assignCompanyModal .modal-dialog {
      margin: 0.5rem auto 76px auto !important;
      width: calc(100% - 16px) !important;
      max-width: 100% !important;
    }
    #empModal .modal-content,
    #assignCompanyModal .modal-content {
      max-height: calc(100dvh - 90px);
    }
    #empModal .modal-body,
    #assignCompanyModal .modal-body {
      padding: 12px 14px;
    }
    #empModal .form-control,
    #empModal .form-select,
    #assignCompanyModal .form-select {
      font-size: 14px !important;
      min-height: 38px;
      border-radius: 8px;
    }
    #empModal .modal-footer,
    #assignCompanyModal .modal-footer {
      padding: 10px 14px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }
    #empModal .modal-footer .btn,
    #assignCompanyModal .modal-footer .btn {
      width: 100% !important;
      margin: 0 !important;
      min-height: 40px !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }
  }
  @media (max-width: 575.98px) {
    .b2b-header-actions {
      width: 100%;
      display: grid;
      grid-template-columns: 1fr 1.35fr;
      gap: 8px;
    }
    .b2b-header-actions.single-action {
      grid-template-columns: 1fr;
    }
    .b2b-header-actions .btn,
    .b2b-header-actions .hr-btnbg {
      width: 100% !important;
      padding: 8px 10px !important;
      font-size: 12.5px !important;
    }
  }
  #empModal .modal-dialog {
    max-width: 760px !important;
    width: 94% !important;
    margin: 1.25rem auto !important;
  }
  #assignCompanyModal .modal-dialog {
    max-width: 480px !important;
    width: 94% !important;
    margin: 1.25rem auto !important;
  }
  #empModal .modal-content,
  #assignCompanyModal .modal-content {
    max-height: 88vh;
    border-radius: 14px;
    overflow: hidden;
  }
  #empModal .modal-body {
    overflow-y: auto;
    padding: 16px 20px;
  }
  #empModal .form-label {
    font-size: 12.5px;
    margin-bottom: 4px;
  }
  #empModal .form-control,
  #empModal .form-select {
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
  .b2b-page .hr-select-menu,
  #empModal .hr-select-menu,
  #assignCompanyModal .hr-select-menu {
    z-index: 10665 !important;
    max-height: 220px;
    overflow-y: auto;
    left: 0 !important;
    right: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
  }
  #empModal .hr-select-wrap.open,
  #assignCompanyModal .hr-select-wrap.open {
    position: relative;
    z-index: 10660 !important;
  }
  #empModal .hr-select-trigger,
  #assignCompanyModal .hr-select-trigger {
    width: 100%;
    text-align: left;
  }
  .b2b-soft-badge {
    background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.10) !important;
    color: var(--hr-primary-text, #0f3d2e) !important;
    border: 1px solid rgba(var(--hr-primary-rgb, 15, 61, 46), 0.22) !important;
    font-weight: 600;
    padding: 5px 10px;
    border-radius: 999px;
  }
  .b2b-status-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 11px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
  }
  .b2b-status-pill.is-active {
    background: rgba(22, 163, 74, 0.12);
    color: #15803d;
    border: 1px solid rgba(22, 163, 74, 0.25);
  }
  .b2b-status-pill.is-inactive {
    background: rgba(107, 114, 128, 0.12);
    color: #4b5563;
    border: 1px solid rgba(107, 114, 128, 0.25);
  }
  /* Fix action-menu.js kebab dropdown items so .b2b-btn-soft/.b2b-icon-btn don't shrink or misalign menu entries */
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
  .b2b-page .hr-act-menu .hr-act-item.hr-act-danger:hover {
    background: rgba(220, 38, 38, 0.08) !important;
    color: #b91c1c !important;
  }
  .b2b-emp-page .hr-act-wrap {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .b2b-emp-page .hr-act-wrap .hr-act-primary,
  .b2b-emp-page .hr-act-wrap .hr-act-more {
    width: 32px !important;
    height: 30px !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 7px !important;
    background: #ffffff !important;
  }
  .b2b-emp-page .hr-act-wrap .hr-act-primary {
    color: #2563eb !important;
  }
  .b2b-emp-page .hr-act-wrap .hr-act-more {
    color: #111827 !important;
  }
  .b2b-dept-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
  }
  .b2b-dept-chip {
    border: 1px solid rgba(var(--hr-primary-rgb, 15, 61, 46), 0.24);
    background: #ffffff;
    color: var(--hr-primary-text, #0f3d2e);
    border-radius: 999px;
    padding: 4px 12px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }
  .b2b-dept-chip:hover,
  .b2b-dept-chip.active {
    background: var(--hr-primary, #0f3d2e);
    color: var(--hr-on-primary, #ffffff);
    border-color: var(--hr-primary, #0f3d2e);
  }
</style>

<div class="row b2b-page b2b-emp-page">
  <div class="col-12">
    <div class="card b2b-card">
      <div class="card-body">
        <!-- Header -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 gap-md-3 mb-3 mb-md-4">
          <div>
            <div class="d-flex flex-wrap align-items-center gap-2">
              <h4 class="fw-bold mb-1">
                <i class="mdi mdi-account-network me-2" style="color: var(--hr-primary, #e66136);"></i>B2B Employee Management
              </h4>
              <?php if (!empty($isSelfViewOnly)): ?>
                <span class="badge bg-success-subtle text-success border border-success-subtle">Own Profile (View Only)</span>
              <?php endif; ?>
            </div>
            <p class="text-muted mb-0 small">Manage B2B employees, assign them to B2B branches, track salary &amp; status.</p>
          </div>
          <div class="b2b-header-actions <?= empty($canManageEmp) ? 'single-action' : '' ?>">
            <a href="<?= base_url('/b2b/dashboard') ?>" class="btn b2b-btn-soft">
              <i class="mdi mdi-view-dashboard"></i> Dashboard
            </a>
            <?php if (!empty($canManageEmp)): ?>
              <button type="button" class="btn hr-btnbg" id="btnAddB2bEmp">
                <i class="mdi mdi-account-plus"></i> Add B2B Employee
              </button>
            <?php endif; ?>
          </div>
        </div>

        <?php if (!empty($isAdminOrHr)): ?>
          <div class="b2b-dept-bar mb-3 pb-2 border-bottom" id="empDeptChipBar">
            <span class="small fw-semibold text-muted me-1"><i class="mdi mdi-briefcase-outline"></i> Department:</span>
            <button type="button" class="b2b-dept-chip active" data-dept="">All Departments</button>
            <?php foreach ($departments as $d): ?>
              <button type="button" class="b2b-dept-chip" data-dept="<?= (int) $d['id'] ?>"><?= esc($d['department_name']) ?></button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Filters -->
        <div class="row g-2 mb-3 align-items-center">
          <div class="col-10 col-md-10 col-lg-3">
            <div class="input-group b2b-search-group">
              <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
              <input type="text" id="empSearch" class="form-control" placeholder="Search ID, name, email, mobile...">
            </div>
          </div>
          <div class="col-2 col-md-2 col-lg-1 order-lg-last d-grid">
            <button type="button" id="btnResetFilters" class="btn b2b-btn-soft" style="height:38px;padding:0!important;" title="Reset Filters">
              <i class="mdi mdi-refresh"></i>
            </button>
          </div>
          <div class="col-6 col-md-3 col-lg-2">
            <select id="filterBranch" class="form-select">
              <option value="">All B2B Branches</option>
              <?php foreach ($branches as $b): ?>
                <option value="<?= (int) $b['id'] ?>" <?= (!empty($preselectBranch) && (int) $preselectBranch === (int) $b['id']) ? 'selected' : '' ?>>
                  <?= esc($b['name']) ?><?= !empty($b['code']) ? ' (' . esc($b['code']) . ')' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-3 col-lg-2">
            <select id="filterDepartment" class="form-select">
              <option value="">All Departments</option>
              <?php foreach ($departments as $d): ?>
                <option value="<?= (int) $d['id'] ?>"><?= esc($d['department_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-3 col-lg-2">
            <select id="filterDesignation" class="form-select">
              <option value="">All Designations</option>
              <?php foreach ($designations as $des): ?>
                <option value="<?= (int) $des['id'] ?>"><?= esc($des['designation_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-3 col-lg-2">
            <select id="filterStatus" class="form-select">
              <option value="">All Status</option>
              <option value="active">Active</option>
              <option value="inactive">Inactive</option>
            </select>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-2">
          <small class="text-muted" id="empCountLabel">Loading...</small>
        </div>

        <!-- Desktop / Tablet Table -->
        <div class="table-responsive d-none d-md-block">
          <table class="table table-hover align-middle b2b-table mb-0">
            <thead>
              <tr>
                <th>ID</th>
                <th>Employee</th>
                <th>Mobile</th>
                <th>Branch</th>
                <th>Dept &amp; Role</th>
                <th>Joined</th>
                <th>Salary</th>
                <th>Status</th>
                <th class="text-center">Actions</th>
              </tr>
            </thead>
            <tbody id="empTableBody">
              <tr>
                <td colspan="9" class="text-center py-4">
                  <div class="spinner-border text-primary spinner-border-sm me-2"></div>Loading B2B employees...
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Mobile Card View -->
        <div class="d-md-none" id="empMobileList"></div>
      </div>
    </div>
  </div>
</div>

<!-- Add / Edit B2B Employee Modal -->
<div class="modal fade" id="empModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header b2b-modal-header py-2 px-3">
        <h5 class="modal-title fw-bold mb-0" id="empModalTitle">Add B2B Employee</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="empForm" novalidate class="d-flex flex-column overflow-hidden">
        <div class="modal-body">
          <input type="hidden" id="emp_id" name="id">

          <h6 class="fw-bold mb-2 text-uppercase text-muted" style="font-size:12px;">Basic &amp; B2B Branch Info</h6>
          <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Employee ID <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="emp_code" name="employee_code" placeholder="B2B-0001" required>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">B2B Branch <span class="text-danger">*</span></label>
              <select class="form-select" id="emp_branch_id" name="branch_id" required>
                <option value="">Select B2B Branch</option>
                <?php foreach ($branches as $b): ?>
                  <option value="<?= (int) $b['id'] ?>"><?= esc($b['name']) ?><?= !empty($b['code']) ? ' (' . esc($b['code']) . ')' : '' ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Employee Status</label>
              <select class="form-select" id="emp_status" name="status">
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">First Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="emp_first_name" name="first_name" required>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Last Name</label>
              <input type="text" class="form-control" id="emp_last_name" name="last_name">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Gender</label>
              <select class="form-select" id="emp_gender" name="gender">
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
              </select>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
              <input type="email" class="form-control" id="emp_email" name="email" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label fw-semibold">Mobile Number <span class="text-danger">*</span></label>
              <input type="text" class="form-control" id="emp_mobile" name="mobile" required>
            </div>
          </div>

          <hr class="my-3">
          <h6 class="fw-bold mb-2 text-uppercase text-muted" style="font-size:12px;">Role &amp; Deployment</h6>
          <div class="row g-3 mb-3">
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Department</label>
              <select class="form-select" id="emp_department_id" name="department_id">
                <option value="">Select Department</option>
                <?php foreach ($departments as $d): ?>
                  <option value="<?= (int) $d['id'] ?>"><?= esc($d['department_name']) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Designation</label>
              <select class="form-select" id="emp_designation_id" name="designation_id">
                <option value="">Select Designation</option>
                <?php foreach ($designations as $des): ?>
                  <option value="<?= (int) $des['id'] ?>" data-dept="<?= (int) ($des['department_id'] ?? 0) ?>">
                    <?= esc($des['designation_name']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Joining Date</label>
              <input type="date" class="form-control" id="emp_joining_date" name="joining_date">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Work Location</label>
              <input type="text" class="form-control" id="emp_location" name="work_location" placeholder="Client site / Remote / Hybrid">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Address</label>
              <input type="text" class="form-control" id="emp_address" name="address" placeholder="Residential address">
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label fw-semibold">Portal Login Password <small class="text-muted">(Optional)</small></label>
              <input type="password" class="form-control" id="emp_portal_password" name="portal_password" placeholder="Set/reset login for Route Tracking" autocomplete="new-password">
            </div>
          </div>

          <hr class="my-3">
          <h6 class="fw-bold mb-2 text-uppercase text-muted" style="font-size:12px;">Salary Details</h6>
          <?php if (!empty($canViewSalary)): ?>
            <div class="row g-3">
              <div class="col-6 col-md-3">
                <label class="form-label fw-semibold">Basic Salary (₹)</label>
                <input type="number" step="0.01" min="0" class="form-control b2b-sal-part" id="emp_basic_salary" name="basic_salary" value="0">
              </div>
              <div class="col-6 col-md-3">
                <label class="form-label fw-semibold">HRA (₹)</label>
                <input type="number" step="0.01" min="0" class="form-control b2b-sal-part" id="emp_hra" name="hra" value="0">
              </div>
              <div class="col-6 col-md-3">
                <label class="form-label fw-semibold">Other Allowances (₹)</label>
                <input type="number" step="0.01" min="0" class="form-control b2b-sal-part" id="emp_other_allowances" name="other_allowances" value="0">
              </div>
              <div class="col-6 col-md-3">
                <label class="form-label fw-semibold">Total Monthly Salary (₹)</label>
                <input type="number" step="0.01" min="0" class="form-control fw-bold" id="emp_salary" name="salary" value="0">
              </div>
              <div class="col-12">
                <label class="form-label fw-semibold">Salary Notes</label>
                <input type="text" class="form-control" id="emp_salary_notes" name="salary_notes" placeholder="e.g. Monthly billing / CTC notes">
              </div>
            </div>
          <?php else: ?>
            <div class="alert alert-light border small text-muted mb-0">
              <i class="mdi mdi-lock-outline me-1"></i>
              Salary fields are restricted based on your <code>salary.view</code> permission. Existing salary data will be preserved on edit.
            </div>
          <?php endif; ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn hr-btnbg" id="btnSaveEmp">
            <i class="mdi mdi-content-save"></i> Save B2B Employee
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Assign B2B Branch Modal -->
<div class="modal fade" id="assignCompanyModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header b2b-modal-header">
        <h5 class="modal-title fw-bold mb-0">Assign B2B Branch</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="assignCompanyForm">
        <div class="modal-body">
          <input type="hidden" id="assign_emp_id">
          <p class="small text-muted mb-2">Assign <strong id="assign_emp_name"></strong> to a B2B branch:</p>
          <label class="form-label fw-semibold">Select B2B Branch <span class="text-danger">*</span></label>
          <select class="form-select" id="assign_branch_select" required>
            <option value="">Choose Branch</option>
            <?php foreach ($branches as $b): ?>
              <option value="<?= (int) $b['id'] ?>"><?= esc($b['name']) ?><?= !empty($b['code']) ? ' (' . esc($b['code']) . ')' : '' ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn hr-btnbg">Assign Branch</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
(function () {
  const token         = localStorage.getItem('token') || '';
  const canManageEmp  = <?= !empty($canManageEmp) ? 'true' : 'false' ?>;
  const canViewSalary = <?= !empty($canViewSalary) ? 'true' : 'false' ?>;
  const csrfName      = '<?= csrf_token() ?>';
  const csrfHash      = '<?= csrf_hash() ?>';
  let employeesCache  = [];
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

  function refreshSelectUI(el) {
    if (el && el._korviaRefreshSelect) {
      el._korviaRefreshSelect();
    }
  }

  function formatSalaryDisplay(emp) {
    if (!canViewSalary || emp.salary === '******') return '<span class="text-muted">******</span>';
    return '₹' + Number(emp.salary || 0).toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function formatDateDisplay(d) {
    if (!d) return '—';
    const dt = new Date(d + 'T00:00:00');
    return isNaN(dt.getTime()) ? d : dt.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function loadEmployees() {
    const params = new URLSearchParams({
      search:         document.getElementById('empSearch').value.trim(),
      branch_id:      document.getElementById('filterBranch').value,
      department_id:  document.getElementById('filterDepartment').value,
      designation_id: document.getElementById('filterDesignation').value,
      status:         document.getElementById('filterStatus').value
    });

    fetch(`<?= base_url('api/b2b/employees') ?>?` + params.toString(), {
      headers: authHeaders(),
      credentials: 'same-origin'
    })
      .then(r => r.json())
      .then(res => {
        const rows       = Array.isArray(res.data) ? res.data : [];
        employeesCache   = rows;
        const tbody      = document.getElementById('empTableBody');
        const mobileList = document.getElementById('empMobileList');
        document.getElementById('empCountLabel').textContent = `${rows.length} B2B employee record(s)`;

        if (!rows.length) {
          tbody.innerHTML = '<tr><td colspan="9" class="text-center py-4 text-muted">No B2B employees match the selected filters.</td></tr>';
          mobileList.innerHTML = '<div class="text-center py-4 text-muted">No B2B employees found.</div>';
          return;
        }

        tbody.innerHTML = rows.map(emp => {
          const fullName = [emp.first_name, emp.last_name].filter(Boolean).join(' ');
          const initials = ((emp.first_name || 'B')[0] + (emp.last_name || '')[0]).toUpperCase();
          const active   = (emp.status || 'active') === 'active';
          return `
            <tr>
              <td><span class="badge bg-light text-dark border">${escHtml(emp.employee_code)}</span></td>
              <td>
                <div class="d-flex align-items-center gap-2">
                  <span class="b2b-emp-avatar">${escHtml(initials)}</span>
                  <div class="min-w-0">
                    <a href="<?= base_url('/b2b/employees/view/') ?>${emp.id}" class="fw-bold text-dark text-decoration-none d-block text-truncate" style="max-width:150px;">${escHtml(fullName)}</a>
                    <small class="text-muted d-block text-truncate" style="max-width:150px;" title="${escHtml(emp.email)}">${escHtml(emp.email)}</small>
                  </div>
                </div>
              </td>
              <td class="small text-nowrap">${escHtml(emp.mobile || '—')}</td>
              <td class="text-nowrap">
                <span class="badge b2b-soft-badge">${escHtml(emp.branch_name || emp.company_name || 'Unassigned')}</span>
              </td>
              <td>
                <div class="small fw-medium">
                  ${emp.department_id
                    ? `<button type="button" class="btn btn-link p-0 text-dark fw-semibold text-decoration-none btn-emp-dept-pick" data-dept="${escHtml(emp.department_id)}" title="Filter by Department">${escHtml(emp.department_name || '—')}</button>`
                    : escHtml(emp.department_name || '—')}
                </div>
                <small class="text-muted d-block text-truncate" style="max-width:140px;">${escHtml(emp.designation_name || '—')}</small>
              </td>
              <td class="small text-nowrap">${formatDateDisplay(emp.joining_date)}</td>
              <td class="small fw-semibold text-nowrap">${formatSalaryDisplay(emp)}</td>
              <td class="text-nowrap">
                <span class="b2b-status-pill ${active ? 'is-active' : 'is-inactive'}">${active ? 'Active' : 'Inactive'}</span>
              </td>
              <td class="text-center text-nowrap">
                <div class="d-flex align-items-center justify-content-center gap-1">
                  <a href="<?= base_url('/b2b/employees/view/') ?>${emp.id}" class="btn btn-link p-0 text-primary fs-5" title="View Profile">
                    <i class="mdi mdi-eye"></i>
                  </a>
                  ${canManageEmp ? `
                    <button type="button" class="btn btn-link p-0 text-warning fs-5 btn-edit-emp" data-id="${emp.id}" title="Edit">
                      <i class="mdi mdi-pencil"></i>
                    </button>
                    <button type="button" class="btn btn-link p-0 text-secondary fs-5 btn-assign-emp" data-id="${emp.id}" title="Assign B2B Branch">
                      <i class="mdi mdi-office-building-cog"></i>
                    </button>
                    <button type="button" class="btn btn-link p-0 text-info fs-5 btn-toggle-emp" data-id="${emp.id}" data-status="${emp.status}" title="${active ? 'Deactivate' : 'Activate'}">
                      <i class="mdi ${active ? 'mdi-account-off' : 'mdi-account-check'}"></i>
                    </button>
                    <button type="button" class="btn btn-link p-0 text-danger fs-5 btn-delete-emp" data-id="${emp.id}" data-name="${escHtml(fullName)}" title="Delete">
                      <i class="mdi mdi-trash-can"></i>
                    </button>
                  ` : ''}
                </div>
              </td>
            </tr>`;
        }).join('');

        mobileList.innerHTML = rows.map(emp => {
          const fullName = [emp.first_name, emp.last_name].filter(Boolean).join(' ');
          const initials = ((emp.first_name || 'B')[0] + (emp.last_name || '')[0]).toUpperCase();
          const active   = (emp.status || 'active') === 'active';
          return `
            <div class="b2b-mobile-card">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                <div class="d-flex align-items-center gap-2 min-w-0">
                  <span class="b2b-emp-avatar">${escHtml(initials)}</span>
                  <div class="min-w-0">
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                      <span class="fw-bold text-dark text-truncate">${escHtml(fullName)}</span>
                      <span class="badge bg-light text-dark border" style="font-size:10.5px;">${escHtml(emp.employee_code)}</span>
                    </div>
                    <div class="small text-muted text-truncate">
                      <a href="mailto:${escHtml(emp.email)}" class="text-muted text-decoration-none">${escHtml(emp.email)}</a>
                    </div>
                  </div>
                </div>
                <span class="b2b-status-pill flex-shrink-0 ${active ? 'is-active' : 'is-inactive'}" style="font-size:11px;padding:3px 9px;">${active ? 'Active' : 'Inactive'}</span>
              </div>

              <div class="b2b-mobile-meta">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                  <span class="text-truncate"><i class="mdi mdi-office-building-outline text-muted me-1"></i><strong>${escHtml(emp.branch_name || emp.company_name || 'Unassigned')}</strong></span>
                  ${emp.mobile ? `<a href="tel:${escHtml(emp.mobile)}" class="text-decoration-none fw-semibold text-dark text-nowrap"><i class="mdi mdi-phone-outline text-success me-1"></i>${escHtml(emp.mobile)}</a>` : ''}
                </div>
                <div class="text-muted text-truncate mb-1">
                  <i class="mdi mdi-briefcase-outline me-1"></i>${escHtml(emp.department_name || '—')} &bull; ${escHtml(emp.designation_name || '—')}
                </div>
                <div class="d-flex justify-content-between align-items-center text-muted">
                  <span><i class="mdi mdi-calendar-outline me-1"></i>${formatDateDisplay(emp.joining_date)}</span>
                  <span class="fw-semibold text-dark">${formatSalaryDisplay(emp)}</span>
                </div>
              </div>

              <div class="b2b-mobile-actions ${!canManageEmp ? 'single-col' : ''}">
                <a href="<?= base_url('/b2b/employees/view/') ?>${emp.id}" class="btn b2b-btn-soft btn-sm">
                  <i class="mdi mdi-eye-outline"></i> View
                </a>
                ${canManageEmp ? `
                  <button type="button" class="btn b2b-btn-soft btn-sm btn-edit-emp" data-id="${emp.id}">
                    <i class="mdi mdi-pencil-outline"></i> Edit
                  </button>
                  <button type="button" class="btn b2b-btn-soft btn-sm btn-assign-emp" data-id="${emp.id}">
                    <i class="mdi mdi-office-building-cog-outline"></i> Assign Branch
                  </button>
                  <button type="button" class="btn ${active ? 'b2b-btn-warn-soft' : 'b2b-btn-soft'} btn-sm btn-toggle-emp" data-id="${emp.id}" data-status="${emp.status}">
                    <i class="mdi ${active ? 'mdi-account-off-outline' : 'mdi-account-check-outline'}"></i> ${active ? 'Deactivate' : 'Activate'}
                  </button>
                ` : ''}
              </div>
            </div>`;
        }).join('');
      })
      .catch(err => {
        console.error(err);
        document.getElementById('empTableBody').innerHTML =
          '<tr><td colspan="9" class="text-center py-4 text-danger">Failed to load B2B employees.</td></tr>';
      });
  }

  function filterDesignationDropdownByDept(deptId) {
    const desSel = document.getElementById('emp_designation_id');
    if (!desSel) return;
    Array.from(desSel.options).forEach(opt => {
      if (!opt.value) {
        opt.hidden = false;
        return;
      }
      const optDept = String(opt.dataset.dept || '');
      opt.hidden = Boolean(deptId && optDept && optDept !== String(deptId));
    });
    if (desSel.selectedOptions[0]?.hidden) {
      desSel.value = '';
    }
    refreshSelectUI(desSel);
  }

  document.getElementById('emp_department_id')?.addEventListener('change', function () {
    filterDesignationDropdownByDept(this.value);
  });

  if (canViewSalary) {
    document.querySelectorAll('.b2b-sal-part').forEach(inp => {
      inp.addEventListener('input', function () {
        const b = parseFloat(document.getElementById('emp_basic_salary')?.value || 0) || 0;
        const h = parseFloat(document.getElementById('emp_hra')?.value || 0) || 0;
        const o = parseFloat(document.getElementById('emp_other_allowances')?.value || 0) || 0;
        document.getElementById('emp_salary').value = (b + h + o).toFixed(2);
      });
    });
  }

  function openAddModal() {
    document.getElementById('empForm').reset();
    document.getElementById('emp_id').value = '';
    document.getElementById('empModalTitle').textContent = 'Add B2B Employee';
    filterDesignationDropdownByDept('');
    ['emp_branch_id', 'emp_status', 'emp_gender', 'emp_department_id', 'emp_designation_id'].forEach(id => {
      refreshSelectUI(document.getElementById(id));
    });
    const preBranch = document.getElementById('filterBranch').value;
    if (preBranch) {
      document.getElementById('emp_branch_id').value = preBranch;
      refreshSelectUI(document.getElementById('emp_branch_id'));
    }

    fetch(`<?= base_url('api/b2b/employees/next-code') ?>`, { headers: authHeaders(), credentials: 'same-origin' })
      .then(r => r.json())
      .then(d => {
        if (d.code && !document.getElementById('emp_code').value) {
          document.getElementById('emp_code').value = d.code;
        }
      })
      .catch(() => {});

    $('#empModal').modal('show');
  }

  document.getElementById('btnAddB2bEmp')?.addEventListener('click', openAddModal);

  document.addEventListener('click', function (e) {
    const editBtn = e.target.closest('.btn-edit-emp');
    if (editBtn) {
      const emp = employeesCache.find(x => Number(x.id) === Number(editBtn.dataset.id));
      if (!emp) return;
      document.getElementById('empForm').reset();
      document.getElementById('empModalTitle').textContent = 'Edit B2B Employee';
      document.getElementById('emp_id').value            = emp.id;
      document.getElementById('emp_code').value          = emp.employee_code || '';
      document.getElementById('emp_branch_id').value     = emp.branch_id || '';
      document.getElementById('emp_status').value        = emp.status || 'active';
      document.getElementById('emp_first_name').value    = emp.first_name || '';
      document.getElementById('emp_last_name').value     = emp.last_name || '';
      document.getElementById('emp_gender').value        = emp.gender || '';
      document.getElementById('emp_email').value         = emp.email || '';
      document.getElementById('emp_mobile').value        = emp.mobile || '';
      document.getElementById('emp_department_id').value = emp.department_id || '';
      filterDesignationDropdownByDept(emp.department_id || '');
      document.getElementById('emp_designation_id').value = emp.designation_id || '';
      document.getElementById('emp_joining_date').value  = emp.joining_date || '';
      document.getElementById('emp_location').value      = emp.work_location || '';
      document.getElementById('emp_address').value       = emp.address || '';

      if (canViewSalary && emp.salary !== '******') {
        document.getElementById('emp_basic_salary').value     = parseFloat(emp.basic_salary || 0);
        document.getElementById('emp_hra').value              = parseFloat(emp.hra || 0);
        document.getElementById('emp_other_allowances').value = parseFloat(emp.other_allowances || 0);
        document.getElementById('emp_salary').value           = parseFloat(emp.salary || 0);
        document.getElementById('emp_salary_notes').value     = emp.salary_notes || '';
      }
      ['emp_branch_id', 'emp_status', 'emp_gender', 'emp_department_id', 'emp_designation_id'].forEach(id => {
        refreshSelectUI(document.getElementById(id));
      });
      $('#empModal').modal('show');
      return;
    }

    const assignBtn = e.target.closest('.btn-assign-emp');
    if (assignBtn) {
      const emp = employeesCache.find(x => Number(x.id) === Number(assignBtn.dataset.id));
      if (!emp) return;
      document.getElementById('assign_emp_id').value = emp.id;
      document.getElementById('assign_emp_name').textContent = [emp.first_name, emp.last_name].filter(Boolean).join(' ');
      document.getElementById('assign_branch_select').value = emp.branch_id || '';
      refreshSelectUI(document.getElementById('assign_branch_select'));
      $('#assignCompanyModal').modal('show');
      return;
    }

    const toggleBtn = e.target.closest('.btn-toggle-emp');
    if (toggleBtn) {
      const id         = Number(toggleBtn.dataset.id);
      const curStatus  = (toggleBtn.dataset.status || 'active').toLowerCase();
      const nextStatus = curStatus === 'active' ? 'inactive' : 'active';
      Swal.fire({
        icon: 'question',
        title: `${nextStatus === 'active' ? 'Activate' : 'Deactivate'} Employee?`,
        input: nextStatus === 'inactive' ? 'text' : undefined,
        inputLabel: nextStatus === 'inactive' ? 'Reason (optional)' : undefined,
        showCancelButton: true,
        confirmButtonColor: '#0b3d2e',
        confirmButtonText: `Yes, ${nextStatus === 'active' ? 'Activate' : 'Deactivate'}`
      }).then(res => {
        if (!res.isConfirmed) return;
        fetch(`<?= base_url('api/b2b/employees') ?>/${id}/toggle-status`, {
          method: 'POST',
          headers: authHeaders({ 'Content-Type': 'application/json' }),
          credentials: 'same-origin',
          body: JSON.stringify({ status: nextStatus, status_reason: res.value || '', [csrfName]: csrfHash })
        })
          .then(r => r.json())
          .then(data => {
            if (!data.status) {
              Swal.fire('Error', data.message || 'Status update failed.', 'error');
              return;
            }
            Swal.fire({ icon: 'success', title: 'Updated', text: data.message, timer: 1400, showConfirmButton: false });
            loadEmployees();
          });
      });
      return;
    }

    const delBtn = e.target.closest('.btn-delete-emp');
    if (delBtn) {
      const id   = Number(delBtn.dataset.id);
      const name = delBtn.dataset.name || 'this employee';
      Swal.fire({
        icon: 'warning',
        title: 'Delete B2B Employee?',
        text: `Remove "${name}" from B2B employees?`,
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Yes, Delete'
      }).then(res => {
        if (!res.isConfirmed) return;
        fetch(`<?= base_url('api/b2b/employees') ?>/${id}`, {
          method: 'DELETE',
          headers: authHeaders({ 'X-Requested-With': 'XMLHttpRequest' }),
          credentials: 'same-origin'
        })
          .then(r => r.json())
          .then(data => {
            if (!data.status) {
              Swal.fire('Error', data.message || 'Delete failed.', 'error');
              return;
            }
            Swal.fire({ icon: 'success', title: 'Deleted', text: data.message, timer: 1400, showConfirmButton: false });
            loadEmployees();
          });
      });
    }
  });

  document.getElementById('empForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const id = document.getElementById('emp_id').value;
    const payload = {
      employee_code:  document.getElementById('emp_code').value.trim(),
      branch_id:      document.getElementById('emp_branch_id').value,
      status:         document.getElementById('emp_status').value,
      first_name:     document.getElementById('emp_first_name').value.trim(),
      last_name:      document.getElementById('emp_last_name').value.trim(),
      gender:         document.getElementById('emp_gender').value,
      email:          document.getElementById('emp_email').value.trim(),
      mobile:         document.getElementById('emp_mobile').value.trim(),
      department_id:  document.getElementById('emp_department_id').value,
      designation_id: document.getElementById('emp_designation_id').value,
      joining_date:   document.getElementById('emp_joining_date').value,
      work_location:  document.getElementById('emp_location').value.trim(),
      address:        document.getElementById('emp_address').value.trim(),
      portal_password: document.getElementById('emp_portal_password')?.value || '',
      [csrfName]:     csrfHash
    };
    if (canViewSalary) {
      payload.basic_salary     = document.getElementById('emp_basic_salary').value;
      payload.hra              = document.getElementById('emp_hra').value;
      payload.other_allowances = document.getElementById('emp_other_allowances').value;
      payload.salary           = document.getElementById('emp_salary').value;
      payload.salary_notes     = document.getElementById('emp_salary_notes').value.trim();
    }

    const btn = document.getElementById('btnSaveEmp');
    btn.disabled = true;
    const url = id ? `<?= base_url('api/b2b/employees') ?>/${id}` : `<?= base_url('api/b2b/employees') ?>`;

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
        $('#empModal').modal('hide');
        Swal.fire({ icon: 'success', title: 'Success', text: data.message, timer: 1600, showConfirmButton: false });
        loadEmployees();
      })
      .catch(() => {
        btn.disabled = false;
        Swal.fire('Error', 'Unable to save B2B employee.', 'error');
      });
  });

  document.getElementById('assignCompanyForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const empId    = document.getElementById('assign_emp_id').value;
    const branchId = document.getElementById('assign_branch_select').value;
    if (!branchId) {
      Swal.fire('Select Branch', 'Please select a B2B branch.', 'warning');
      return;
    }
    fetch(`<?= base_url('api/b2b/employees') ?>/${empId}/assign-branch`, {
      method: 'POST',
      headers: authHeaders({ 'Content-Type': 'application/json' }),
      credentials: 'same-origin',
      body: JSON.stringify({ branch_id: branchId, [csrfName]: csrfHash })
    })
      .then(r => r.json())
      .then(data => {
        if (!data.status) {
          Swal.fire('Error', data.message || 'Assignment failed.', 'error');
          return;
        }
        $('#assignCompanyModal').modal('hide');
        Swal.fire({ icon: 'success', title: 'Assigned', text: data.message, timer: 1400, showConfirmButton: false });
        loadEmployees();
      });
  });

  document.getElementById('empSearch').addEventListener('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(loadEmployees, 280);
  });
  ['filterBranch', 'filterDepartment', 'filterDesignation', 'filterStatus'].forEach(id => {
    document.getElementById(id).addEventListener('change', function () {
      if (id === 'filterDepartment') {
        const val = String(this.value || '');
        document.querySelectorAll('#empDeptChipBar .b2b-dept-chip').forEach(btn => {
          btn.classList.toggle('active', String(btn.dataset.dept || '') === val);
        });
      }
      loadEmployees();
    });
  });
  document.addEventListener('click', function (e) {
    const deptBtn = e.target.closest('#empDeptChipBar .b2b-dept-chip, .btn-emp-dept-pick');
    if (deptBtn) {
      const val = String(deptBtn.dataset.dept || '');
      const sel = document.getElementById('filterDepartment');
      if (sel) {
        sel.value = val;
        refreshSelectUI(sel);
      }
      document.querySelectorAll('#empDeptChipBar .b2b-dept-chip').forEach(btn => {
        btn.classList.toggle('active', String(btn.dataset.dept || '') === val);
      });
      loadEmployees();
    }
  });
  document.getElementById('btnResetFilters').addEventListener('click', function () {
    document.getElementById('empSearch').value = '';
    ['filterBranch', 'filterDepartment', 'filterDesignation', 'filterStatus'].forEach(id => {
      const el = document.getElementById(id);
      el.value = '';
      refreshSelectUI(el);
    });
    document.querySelectorAll('#empDeptChipBar .b2b-dept-chip').forEach(btn => {
      btn.classList.toggle('active', String(btn.dataset.dept || '') === '');
    });
    loadEmployees();
  });

  if (typeof window.enhanceKorviaSelect === 'function') {
    window.enhanceKorviaSelect('#assignCompanyModal select');
  }

  if (window.jQuery && $.fn.select2) {
    $('#filterBranch, #filterDepartment, #filterDesignation, #filterStatus').each(function () {
      $(this).select2({
        width: 'resolve',
        language: {
          noResults: function () {
            return 'No results found';
          }
        }
      }).on('select2:select select2:clear', function () {
        this.dispatchEvent(new Event('change'));
      });
    });

    $('#empModal select').each(function () {
      $(this).select2({
        width: '100%',
        dropdownParent: $('#empModal'),
        language: {
          noResults: function () {
            return 'No results found';
          }
        }
      }).on('select2:select select2:clear', function () {
        this.dispatchEvent(new Event('change'));
      });
    });
  }

  loadEmployees();

  if (canManageEmp && new URLSearchParams(window.location.search).get('action') === 'add') {
    setTimeout(openAddModal, 200);
  }
})();
</script>
<?= $this->endSection(); ?>
