<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">

<style>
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
    padding-right: 36px !important;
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
  .b2b-kpi-card {
    border: 1px solid #e6e9ef;
    border-radius: 12px;
    background: #fff;
    padding: 14px 16px;
    height: 100%;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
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
  @media (max-width: 575.98px) {
    .b2b-header-actions {
      width: 100%;
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 8px;
    }
    .b2b-header-actions.single-action {
      grid-template-columns: 1fr;
    }
    .b2b-header-actions .btn,
    .b2b-header-actions .hr-btnbg {
      width: 100% !important;
      padding: 8px 10px !important;
      font-size: 13px !important;
    }
  }
  .b2b-kpi-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.06);
  }
  .b2b-kpi-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.1);
    color: var(--hr-primary, #0b3d2e);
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
  #clientModal .modal-dialog {
    max-width: 820px !important;
    width: 95% !important;
    margin: 1.25rem auto !important;
  }
  #viewClientModal .modal-dialog {
    max-width: 780px !important;
    width: 95% !important;
    margin: 1.25rem auto !important;
  }
  #clientModal .modal-content,
  #viewClientModal .modal-content {
    max-height: 88vh;
    border-radius: 14px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }
  #clientForm {
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    min-height: 0;
    overflow: hidden;
  }
  #clientModal .modal-body,
  #viewClientModal .modal-body {
    overflow-y: auto;
    -webkit-overflow-scrolling: touch;
    flex: 1 1 auto;
    padding: 18px 22px;
  }
  @media (max-width: 767.98px) {
    #clientModal,
    #viewClientModal {
      z-index: 10600 !important;
    }
    #clientModal .modal-dialog,
    #viewClientModal .modal-dialog {
      margin: 0.5rem auto 76px auto !important;
      width: calc(100% - 16px) !important;
      max-width: 100% !important;
    }
    #clientModal .modal-content,
    #viewClientModal .modal-content {
      max-height: calc(100dvh - 90px);
      border-radius: 14px;
    }
    #clientModal .modal-header,
    #viewClientModal .modal-header {
      padding: 12px 16px;
    }
    #clientModal .modal-body,
    #viewClientModal .modal-body {
      padding: 12px 14px;
    }
    #clientModal .modal-footer,
    #viewClientModal .modal-footer {
      padding: 10px 14px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 8px;
    }
    #viewClientModal .modal-footer.single-footer-btn {
      grid-template-columns: 1fr;
    }
    #clientModal .modal-footer .btn,
    #viewClientModal .modal-footer .btn {
      width: 100% !important;
      margin: 0 !important;
      min-height: 40px !important;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-size: 13.5px !important;
    }
    #clientModal .form-control,
    #clientModal .form-select {
      font-size: 14px !important;
      min-height: 38px;
      border-radius: 8px;
    }
  }
  .client-section-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    margin-bottom: 12px;
  }
  #clientModal .form-label {
    font-size: 12.5px;
    font-weight: 600;
    margin-bottom: 4px;
    color: #334155;
  }
  #clientModal .form-control,
  #clientModal .form-select {
    font-size: 13px;
    padding: 7px 10px;
  }
  .client-section-title {
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: var(--hr-primary, #0b3d2e);
    border-bottom: 1px solid #e5e7eb;
    padding-bottom: 6px;
    margin-bottom: 12px;
  }
  .b2b-btn-soft {
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0b3d2e) !important;
    border: 1px solid rgba(var(--hr-primary-rgb, 11, 61, 46), 0.25) !important;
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
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0b3d2e) !important;
  }
  .b2b-btn-danger-soft {
    background: rgba(220, 38, 38, 0.08) !important;
    color: #dc2626 !important;
    border: 1px solid rgba(220, 38, 38, 0.28) !important;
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
  .b2b-btn-danger-soft:hover, .b2b-btn-danger-soft:focus {
    background: #dc2626 !important;
    color: #ffffff !important;
    border-color: #dc2626 !important;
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
  .b2b-clients-page .hr-act-wrap {
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  .b2b-clients-page .hr-act-wrap .hr-act-primary,
  .b2b-clients-page .hr-act-wrap .hr-act-more {
    width: 34px !important;
    height: 32px !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 8px !important;
    background: #ffffff !important;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05) !important;
  }
  .b2b-clients-page .hr-act-wrap .hr-act-primary {
    color: #2563eb !important;
  }
  .b2b-clients-page .hr-act-wrap .hr-act-more {
    color: #111827 !important;
  }
  .b2b-clients-page .hr-act-menu {
    min-width: 170px !important;
    padding: 6px !important;
    border-radius: 10px !important;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14) !important;
    border: 1px solid #e5e7eb !important;
  }
  .b2b-clients-page .hr-act-menu .hr-act-item {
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
  .b2b-clients-page .hr-act-menu .hr-act-item i {
    color: var(--hr-primary-text, #0b3d2e) !important;
    font-size: 16px !important;
    width: 18px;
    text-align: center;
  }
  .b2b-clients-page .hr-act-menu .hr-act-item:hover {
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0b3d2e) !important;
  }
  .b2b-clients-page .hr-act-menu .hr-act-item.hr-act-danger,
  .b2b-clients-page .hr-act-menu .hr-act-item.hr-act-danger i {
    color: #dc2626 !important;
  }
  .b2b-clients-page .hr-act-menu .hr-act-item.hr-act-danger:hover {
    background: rgba(220, 38, 38, 0.08) !important;
    color: #b91c1c !important;
  }
  .b2b-search-group .input-group-text {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0b3d2e) !important;
  }
  .b2b-dept-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    align-items: center;
  }
  .b2b-dept-chip {
    border: 1px solid rgba(var(--hr-primary-rgb, 11, 61, 46), 0.25);
    background: #ffffff;
    color: var(--hr-primary-text, #0b3d2e);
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
    background: var(--hr-primary, #0b3d2e);
    color: var(--hr-on-primary, #ffffff);
    border-color: var(--hr-primary, #0b3d2e);
  }
  .b2b-mobile-card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 14px;
    margin-bottom: 12px;
    background: #fff;
  }
  .swal2-container {
    z-index: 20000 !important;
  }
  @media (max-width: 767.98px) {
    .content-wrapper:has(.b2b-clients-page) {
      padding: 8px 6px 76px 6px !important;
    }
    .b2b-clients-page {
      padding: 0 !important;
    }
    .b2b-clients-page .b2b-kpi-row {
      --bs-gutter-x: 8px;
      --bs-gutter-y: 8px;
      margin-bottom: 10px !important;
    }
    .b2b-clients-page .b2b-kpi-card {
      padding: 10px 12px;
      border-radius: 10px;
    }
    .b2b-clients-page .b2b-kpi-icon {
      width: 34px;
      height: 34px;
      font-size: 17px;
      flex-shrink: 0;
    }
    .b2b-clients-page .b2b-card {
      border-radius: 10px;
      margin-bottom: 10px !important;
    }
    .b2b-clients-page .b2b-card .card-body {
      padding: 10px 12px !important;
    }
  }
</style>

<div class="container-fluid py-3 b2b-page b2b-clients-page">
  <!-- Header -->
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <h4 class="mb-0 fw-bold text-dark">
          <i class="mdi mdi-account-tie me-1" style="color: var(--hr-primary, #0b3d2e);"></i> B2B Client Management
        </h4>
        <?php if (!empty($isOwnScope)): ?>
          <span class="badge bg-success-subtle text-success border border-success-subtle">My Added Clients</span>
        <?php endif; ?>
      </div>
      <small class="text-muted">Manage B2B clients, contact details, locations, and client-wise product information.</small>
    </div>
    <div class="b2b-header-actions <?= empty($canManageClients) ? 'single-action' : '' ?>">
      <a href="<?= base_url('/b2b/dashboard') ?>" class="btn btn-sm b2b-btn-soft">
        <i class="mdi mdi-arrow-left"></i> B2B Dashboard
      </a>
      <?php if (!empty($canManageClients)): ?>
        <button type="button" class="btn hr-btnbg btn-sm" id="btnOpenAddClient">
          <i class="mdi mdi-plus"></i> Add Client
        </button>
      <?php endif; ?>
    </div>
  </div>

  <!-- Summary KPIs -->
  <div class="row g-3 mb-3 b2b-kpi-row">
    <div class="col-6 col-lg-3">
      <div class="b2b-kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Total Clients</div>
          <div class="fs-4 fw-bold text-dark" id="statTotalClients">0</div>
        </div>
        <span class="b2b-kpi-icon"><i class="mdi mdi-account-group-outline"></i></span>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="b2b-kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Active Clients</div>
          <div class="fs-4 fw-bold text-success" id="statActiveClients">0</div>
        </div>
        <span class="b2b-kpi-icon"><i class="mdi mdi-check-circle-outline"></i></span>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="b2b-kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Product Categories</div>
          <div class="fs-4 fw-bold text-dark" id="statCategories">0</div>
        </div>
        <span class="b2b-kpi-icon"><i class="mdi mdi-package-variant-closed"></i></span>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="b2b-kpi-card d-flex align-items-center justify-content-between">
        <div>
          <div class="text-muted small fw-semibold">Inactive Clients</div>
          <div class="fs-4 fw-bold text-secondary" id="statInactiveClients">0</div>
        </div>
        <span class="b2b-kpi-icon"><i class="mdi mdi-pause-circle-outline"></i></span>
      </div>
    </div>
  </div>

  <!-- Search & Filters -->
  <div class="card b2b-card mb-3">
    <div class="card-body py-3">
      <?php if (!empty($isAdminOrHr)): ?>
        <div class="b2b-dept-bar mb-2 pb-2 border-bottom" id="deptChipBar">
          <span class="small fw-semibold text-muted me-1"><i class="mdi mdi-briefcase-outline"></i> Department:</span>
          <button type="button" class="b2b-dept-chip active" data-dept="">All Departments</button>
          <?php foreach ($departments ?? [] as $dept): ?>
            <button type="button" class="b2b-dept-chip" data-dept="<?= (int) $dept['id'] ?>"><?= esc($dept['department_name']) ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="row g-2 align-items-end">
        <div class="<?= !empty($isAdminOrHr) ? 'col-md-3' : 'col-md-4' ?>">
          <label class="form-label small fw-semibold mb-1">Search Clients</label>
          <div class="input-group input-group-sm b2b-search-group">
            <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
            <input type="text" class="form-control" id="filterSearch" placeholder="Name, company, phone, email, product...">
          </div>
        </div>
        <?php if (!empty($isAdminOrHr)): ?>
          <div class="col-6 col-md-2">
            <label class="form-label small fw-semibold mb-1">Department</label>
            <select class="form-select form-select-sm" id="filterDepartment">
              <option value="">All Departments</option>
              <?php foreach ($departments ?? [] as $dept): ?>
                <option value="<?= (int) $dept['id'] ?>"><?= esc($dept['department_name']) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        <?php endif; ?>
        <div class="col-6 col-md-2">
          <label class="form-label small fw-semibold mb-1">Product Category</label>
          <select class="form-select form-select-sm" id="filterCategory">
            <option value="">All Categories</option>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small fw-semibold mb-1">City</label>
          <select class="form-select form-select-sm" id="filterCity">
            <option value="">All Cities</option>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <label class="form-label small fw-semibold mb-1">Status</label>
          <select class="form-select form-select-sm" id="filterStatus">
            <option value="">All Status</option>
            <option value="active">Active</option>
            <option value="inactive">Inactive</option>
          </select>
        </div>
        <div class="col-6 col-md-<?= !empty($isAdminOrHr) ? '1' : '2' ?> d-flex gap-2">
          <button type="button" class="btn btn-sm btn-outline-secondary w-100" id="btnResetFilters" title="Reset Filters">
            <i class="mdi mdi-refresh"></i> Reset
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- Clients Table -->
  <div class="card b2b-card">
    <div class="card-body">
      <div class="table-responsive d-none d-md-block">
        <table class="table table-hover align-middle b2b-table w-100" id="clientsTable">
          <thead>
            <tr>
              <th>#</th>
              <th>Client</th>
              <th>Company &amp; Contact</th>
              <th>Mobile &amp; Email</th>
              <th>Location</th>
              <th>Product Details</th>
              <th>Status</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody id="clientsTableBody">
            <tr><td colspan="8" class="text-center text-muted py-4">Loading clients...</td></tr>
          </tbody>
        </table>
      </div>

      <!-- Mobile Card View -->
      <div class="d-md-none" id="clientsMobileList">
        <div class="text-center text-muted py-4">Loading clients...</div>
      </div>
    </div>
  </div>
</div>

<!-- Add / Edit Client Modal -->
<div class="modal fade" id="clientModal" tabindex="-1" aria-labelledby="clientModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header b2b-modal-header">
        <h5 class="modal-title fw-bold mb-0" id="clientModalTitle">
          <i class="mdi mdi-account-plus-outline me-1"></i> Add New Client
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="clientForm" novalidate>
        <div class="modal-body">
          <input type="hidden" id="client_id" value="">

          <div class="client-section-box">
            <div class="client-section-title">Client &amp; Contact Information</div>
            <div class="row g-2 g-md-3">
              <div class="col-12 col-md-6">
                <label class="form-label" for="client_name">Client Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="client_name" name="client_name" placeholder="Enter client name" required>
                <div class="invalid-feedback" id="err_client_name"></div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="company_name">Company Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter company name" required>
                <div class="invalid-feedback" id="err_company_name"></div>
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label" for="contact_person_name">Contact Person Name</label>
                <input type="text" class="form-control" id="contact_person_name" name="contact_person_name" placeholder="Primary contact person">
                <div class="invalid-feedback" id="err_contact_person_name"></div>
              </div>
              <div class="col-6 col-md-4">
                <label class="form-label" for="mobile_number">Mobile Number <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="mobile_number" name="mobile_number" placeholder="9876543210" required>
                <div class="invalid-feedback" id="err_mobile_number"></div>
              </div>
              <div class="col-6 col-md-4">
                <label class="form-label" for="email_address">Email Address</label>
                <input type="email" class="form-control" id="email_address" name="email_address" placeholder="client@company.com">
                <div class="invalid-feedback" id="err_email_address"></div>
              </div>
            </div>
          </div>

          <div class="client-section-box">
            <div class="client-section-title">Location Details</div>
            <div class="row g-2 g-md-3">
              <div class="col-12">
                <label class="form-label" for="client_address">Client Location / Address</label>
                <textarea class="form-control" id="client_address" name="client_address" rows="2" placeholder="Street, building, area..."></textarea>
              </div>
              <div class="col-6 col-md-4">
                <label class="form-label" for="city">City</label>
                <input type="text" class="form-control" id="city" name="city" placeholder="e.g. Surat">
              </div>
              <div class="col-6 col-md-4">
                <label class="form-label" for="state">State</label>
                <input type="text" class="form-control" id="state" name="state" placeholder="e.g. Gujarat">
              </div>
              <div class="col-12 col-md-4">
                <label class="form-label" for="country">Country</label>
                <input type="text" class="form-control" id="country" name="country" value="India" placeholder="e.g. India">
              </div>
            </div>
          </div>

          <div class="client-section-box mb-0">
            <div class="client-section-title">Product &amp; Additional Details</div>
            <div class="row g-2 g-md-3">
              <div class="col-12 col-md-5">
                <label class="form-label" for="product_name">Product Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="product_name" name="product_name" placeholder="Enter product name" required>
                <div class="invalid-feedback" id="err_product_name"></div>
              </div>
              <div class="col-7 col-md-4">
                <label class="form-label" for="product_category">Product Category</label>
                <input type="text" class="form-control" id="product_category" name="product_category" list="productCategoryList" placeholder="Software, Services...">
                <datalist id="productCategoryList">
                  <option value="Software"></option>
                  <option value="Hardware"></option>
                  <option value="SaaS"></option>
                  <option value="Services"></option>
                  <option value="Manufacturing"></option>
                  <option value="Logistics"></option>
                </datalist>
              </div>
              <div class="col-5 col-md-3">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>
              <?php if (!empty($isAdminOrHr)): ?>
                <div class="col-12 col-md-6">
                  <label class="form-label" for="department_id">Department</label>
                  <select class="form-select" id="department_id" name="department_id">
                    <option value="">Auto / Staff Department</option>
                    <?php foreach ($departments ?? [] as $dept): ?>
                      <option value="<?= (int) $dept['id'] ?>"><?= esc($dept['department_name']) ?></option>
                    <?php endforeach; ?>
                  </select>
                </div>
              <?php endif; ?>
              <div class="col-12">
                <label class="form-label" for="product_description">Product Description</label>
                <textarea class="form-control" id="product_description" name="product_description" rows="2" placeholder="Describe the product or scope..."></textarea>
              </div>
              <div class="col-12">
                <label class="form-label" for="additional_notes">Additional Details / Notes</label>
                <textarea class="form-control" id="additional_notes" name="additional_notes" rows="2" placeholder="Any extra remarks or follow-up notes..."></textarea>
              </div>
            </div>
          </div>
        </div>
        <div class="modal-footer bg-light">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn hr-btnbg btn-sm" id="btnSaveClient">
            <i class="mdi mdi-content-save-outline me-1"></i> Save Client
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- View Client Details Modal -->
<div class="modal fade" id="viewClientModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
    <div class="modal-content">
      <div class="modal-header b2b-modal-header">
        <h5 class="modal-title fw-bold mb-0">
          <i class="mdi mdi-account-details-outline me-1"></i> Client Details
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="viewClientBody">
        <div class="text-center py-4 text-muted">Loading...</div>
      </div>
      <div class="modal-footer bg-light <?= empty($canManageClients) ? 'single-footer-btn' : '' ?>">
        <?php if (!empty($canManageClients)): ?>
          <button type="button" class="btn hr-btnbg btn-sm d-none" id="btnViewModalEdit">
            <i class="mdi mdi-pencil-outline me-1"></i> Edit Client
          </button>
        <?php endif; ?>
        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  const canManage   = <?= !empty($canManageClients) ? 'true' : 'false' ?>;
  const isAdminOrHr = <?= !empty($isAdminOrHr) ? 'true' : 'false' ?>;
  const apiBase     = '<?= base_url('/api/b2b/clients') ?>';
  const csrfName  = '<?= csrf_token() ?>';
  let csrfHash    = '<?= csrf_hash() ?>';
  let clientsDT   = null;
  let allClients  = [];
  let searchTimer = null;

  function authHeaders(isJson = true) {
    const token = localStorage.getItem('token') || '';
    const h = { 'Accept': 'application/json' };
    if (isJson) h['Content-Type'] = 'application/json';
    if (token) h['Authorization'] = `Bearer ${token}`;
    return h;
  }

  function esc(v) {
    return String(v ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#039;');
  }

  function clearValidation() {
    $('#clientForm .is-invalid').removeClass('is-invalid');
    $('#clientForm .invalid-feedback').text('');
  }

  function showFieldErrors(errors) {
    clearValidation();
    if (!errors || typeof errors !== 'object') return;
    Object.entries(errors).forEach(([field, msg]) => {
      const $el = $(`#${field}`);
      if ($el.length) {
        $el.addClass('is-invalid');
        $(`#err_${field}`).text(msg);
      }
    });
  }

  function validateFormClientSide() {
    clearValidation();
    let ok = true;
    const clientName  = $('#client_name').val().trim();
    const companyName = $('#company_name').val().trim();
    const mobile      = $('#mobile_number').val().trim();
    const email       = $('#email_address').val().trim();
    const productName = $('#product_name').val().trim();

    if (clientName.length < 2) {
      $('#client_name').addClass('is-invalid');
      $('#err_client_name').text('Client Name is required (min 2 characters).');
      ok = false;
    }
    if (companyName.length < 2) {
      $('#company_name').addClass('is-invalid');
      $('#err_company_name').text('Company Name is required (min 2 characters).');
      ok = false;
    }
    if (!mobile || !/^[0-9+\-\s()]{7,20}$/.test(mobile)) {
      $('#mobile_number').addClass('is-invalid');
      $('#err_mobile_number').text('Enter a valid Mobile Number (7-20 digits).');
      ok = false;
    }
    if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      $('#email_address').addClass('is-invalid');
      $('#err_email_address').text('Enter a valid Email Address.');
      ok = false;
    }
    if (!productName) {
      $('#product_name').addClass('is-invalid');
      $('#err_product_name').text('Product Name is required.');
      ok = false;
    }
    return ok;
  }

  function populateFilterDropdowns(filters) {
    const prevCat  = $('#filterCategory').val();
    const prevCity = $('#filterCity').val();

    let catOpts = '<option value="">All Categories</option>';
    (filters.categories || []).forEach(c => {
      catOpts += `<option value="${esc(c)}">${esc(c)}</option>`;
    });
    $('#filterCategory').html(catOpts).val(prevCat);

    let cityOpts = '<option value="">All Cities</option>';
    (filters.cities || []).forEach(ct => {
      cityOpts += `<option value="${esc(ct)}">${esc(ct)}</option>`;
    });
    $('#filterCity').html(cityOpts).val(prevCity);
  }

  function renderClients(rows) {
    if (clientsDT && $.fn.DataTable.isDataTable('#clientsTable')) {
      clientsDT.destroy();
      clientsDT = null;
    }

    if (!rows.length) {
      $('#clientsTableBody').html('<tr><td colspan="8" class="text-center text-muted py-4">No client records found.</td></tr>');
      $('#clientsMobileList').html('<div class="text-center text-muted py-4">No client records found.</div>');
      return;
    }

    let tableHtml = '';
    let mobileHtml = '';

    rows.forEach((c, idx) => {
      const locationParts = [c.city, c.state, c.country].filter(Boolean);
      const locationText  = locationParts.length ? locationParts.join(', ') : '-';
      const statusBadge   = (c.status === 'active')
        ? '<span class="badge bg-success-subtle text-success border border-success-subtle">Active</span>'
        : '<span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">Inactive</span>';

      const productDescSnippet = c.product_description
        ? `<div class="small text-muted text-truncate" style="max-width:210px;" title="${esc(c.product_description)}">${esc(c.product_description)}</div>`
        : '';

      const catBadge = c.product_category
        ? `<span class="badge bg-light text-dark border mt-1">${esc(c.product_category)}</span>`
        : '';

      const actionBtns = `
        <div class="d-flex align-items-center justify-content-center gap-1">
          <button type="button" class="btn btn-link p-0 text-primary fs-5 btn-view-client" data-id="${c.id}" title="View Details">
            <i class="mdi mdi-eye"></i>
          </button>
          ${canManage ? `
            <button type="button" class="btn btn-link p-0 text-warning fs-5 btn-edit-client" data-id="${c.id}" title="Edit Client">
              <i class="mdi mdi-pencil"></i>
            </button>
            <button type="button" class="btn btn-link p-0 text-danger fs-5 btn-delete-client" data-id="${c.id}" data-name="${esc(c.client_name)}" title="Delete Client">
              <i class="mdi mdi-trash-can"></i>
            </button>
          ` : ''}
        </div>
      `;

      tableHtml += `
        <tr>
          <td>${idx + 1}</td>
          <td>
            <div class="fw-bold text-dark">${esc(c.client_name)}</div>
            <small class="text-muted">${esc(c.client_code || '')}</small>
          </td>
          <td>
            <div class="fw-semibold text-dark">${esc(c.company_name)}</div>
            ${c.contact_person_name ? `<small class="text-muted d-block"><i class="mdi mdi-account-outline"></i> ${esc(c.contact_person_name)}</small>` : ''}
            ${isAdminOrHr && (c.department_name || c.owner_name) ? `<div class="mt-1 d-flex flex-wrap gap-1 align-items-center">${c.department_name ? `<button type="button" class="badge bg-light text-dark border btn-client-dept-pick" style="cursor:pointer;" data-dept="${esc(c.effective_department_id || '')}" title="Filter by Department"><i class="mdi mdi-briefcase-outline"></i> ${esc(c.department_name)}</button>` : ''}${c.owner_name ? `<small class="text-muted">by ${esc(c.owner_name)}</small>` : ''}</div>` : ''}
          </td>
          <td>
            <div><i class="mdi mdi-phone-outline text-muted"></i> ${esc(c.mobile_number)}</div>
            ${c.email_address ? `<small class="text-muted"><i class="mdi mdi-email-outline"></i> ${esc(c.email_address)}</small>` : ''}
          </td>
          <td>
            <div>${esc(locationText)}</div>
            ${c.client_address ? `<small class="text-muted d-block text-truncate" style="max-width:170px;" title="${esc(c.client_address)}">${esc(c.client_address)}</small>` : ''}
          </td>
          <td>
            <div class="fw-semibold text-dark">${esc(c.product_name)}</div>
            ${catBadge}
            ${productDescSnippet}
          </td>
          <td>${statusBadge}</td>
          <td class="text-center">${actionBtns}</td>
        </tr>
      `;

      mobileHtml += `
        <div class="b2b-mobile-card shadow-sm">
          <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <div class="min-w-0">
              <div class="fw-bold text-dark text-truncate">${esc(c.client_name)} <small class="text-muted fw-normal">(${esc(c.client_code || '')})</small></div>
              <div class="small text-muted text-truncate">${esc(c.company_name)}</div>
            </div>
            <div class="flex-shrink-0">${statusBadge}</div>
          </div>
          <div class="small mb-1 text-dark"><i class="mdi mdi-account-outline text-muted me-1"></i>${esc(c.contact_person_name || '-')} &bull; <a href="tel:${esc(c.mobile_number)}" class="text-decoration-none fw-semibold text-dark">${esc(c.mobile_number)}</a></div>
          ${c.email_address ? `<div class="small mb-1 text-truncate"><i class="mdi mdi-email-outline text-muted me-1"></i><a href="mailto:${esc(c.email_address)}" class="text-decoration-none text-muted">${esc(c.email_address)}</a></div>` : ''}
          <div class="small mb-1 text-muted"><i class="mdi mdi-map-marker-outline me-1"></i>${esc(locationText)}</div>
          ${isAdminOrHr && (c.department_name || c.owner_name) ? `<div class="small mb-1 text-muted"><i class="mdi mdi-briefcase-outline me-1"></i>${esc(c.department_name || '-')}${c.owner_name ? ` &bull; Added by ${esc(c.owner_name)}` : ''}</div>` : ''}
          <div class="small mb-2"><i class="mdi mdi-package-variant-closed text-muted me-1"></i><strong>${esc(c.product_name)}</strong> ${c.product_category ? `<span class="badge bg-light text-dark border ms-1">${esc(c.product_category)}</span>` : ''}</div>
          <div class="d-flex gap-2 border-top pt-2 mt-2">
            <button type="button" class="btn b2b-btn-soft btn-sm flex-fill btn-view-client" data-id="${c.id}"><i class="mdi mdi-eye-outline"></i> View</button>
            ${canManage ? `
              <button type="button" class="btn b2b-btn-soft btn-sm flex-fill btn-edit-client" data-id="${c.id}"><i class="mdi mdi-pencil-outline"></i> Edit</button>
              <button type="button" class="btn b2b-btn-danger-soft btn-sm flex-fill btn-delete-client" data-id="${c.id}" data-name="${esc(c.client_name)}"><i class="mdi mdi-trash-can-outline"></i> Delete</button>
            ` : ''}
          </div>
        </div>
      `;
    });

    $('#clientsTableBody').html(tableHtml);
    $('#clientsMobileList').html(mobileHtml);

    if ($.fn.DataTable) {
      clientsDT = $('#clientsTable').DataTable({
        pageLength: 10,
        order: [],
        searching: false,
        lengthMenu: [[10, 25, 50, -1], [10, 25, 50, 'All']],
        columnDefs: [{ orderable: false, targets: [7] }]
      });
    }
  }

  function loadClients() {
    const params = new URLSearchParams();
    const search       = $('#filterSearch').val().trim();
    const category     = $('#filterCategory').val();
    const city         = $('#filterCity').val();
    const status       = $('#filterStatus').val();
    const departmentId = $('#filterDepartment').length ? $('#filterDepartment').val() : '';

    if (search) params.set('search', search);
    if (category) params.set('category', category);
    if (city) params.set('city', city);
    if (status) params.set('status', status);
    if (departmentId) params.set('department_id', departmentId);

    fetch(`${apiBase}?${params.toString()}`, { headers: authHeaders(false) })
      .then(res => res.json())
      .then(res => {
        if (res.status !== 'success') {
          throw new Error(res.message || 'Failed to load clients.');
        }
        allClients = res.data || [];
        if (res.stats) {
          $('#statTotalClients').text(res.stats.total ?? 0);
          $('#statActiveClients').text(res.stats.active ?? 0);
          $('#statCategories').text(res.stats.categories ?? 0);
          $('#statInactiveClients').text(res.stats.inactive ?? 0);
        }
        if (res.filters) {
          populateFilterDropdowns(res.filters);
        }
        renderClients(allClients);
      })
      .catch(err => {
        $('#clientsTableBody').html(`<tr><td colspan="8" class="text-center text-danger py-4">${esc(err.message)}</td></tr>`);
        $('#clientsMobileList').html(`<div class="text-center text-danger py-4">${esc(err.message)}</div>`);
      });
  }

  function openAddModal() {
    clearValidation();
    $('#clientForm')[0].reset();
    $('#client_id').val('');
    $('#country').val('India');
    $('#status').val('active');
    $('#clientModalTitle').html('<i class="mdi mdi-account-plus-outline me-1"></i> Add New Client');
    $('#btnSaveClient').html('<i class="mdi mdi-content-save-outline me-1"></i> Save Client');
    new bootstrap.Modal(document.getElementById('clientModal')).show();
  }

  function openEditModal(clientId) {
    clearValidation();
    fetch(`${apiBase}/${clientId}`, { headers: authHeaders(false) })
      .then(res => res.json())
      .then(res => {
        if (res.status !== 'success' || !res.data) {
          throw new Error(res.message || 'Client not found.');
        }
        const c = res.data;
        $('#client_id').val(c.id);
        $('#client_name').val(c.client_name || '');
        $('#company_name').val(c.company_name || '');
        $('#contact_person_name').val(c.contact_person_name || '');
        $('#mobile_number').val(c.mobile_number || '');
        $('#email_address').val(c.email_address || '');
        $('#client_address').val(c.client_address || '');
        $('#city').val(c.city || '');
        $('#state').val(c.state || '');
        $('#country').val(c.country || 'India');
        $('#product_name').val(c.product_name || '');
        $('#product_category').val(c.product_category || '');
        $('#product_description').val(c.product_description || '');
        $('#additional_notes').val(c.additional_notes || '');
        $('#status').val(c.status || 'active');
        if ($('#department_id').length) {
          $('#department_id').val(c.department_id || '');
        }

        $('#clientModalTitle').html('<i class="mdi mdi-pencil-outline me-1"></i> Edit Client');
        $('#btnSaveClient').html('<i class="mdi mdi-content-save-outline me-1"></i> Update Client');
        new bootstrap.Modal(document.getElementById('clientModal')).show();
      })
      .catch(err => {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
      });
  }

  function openViewModal(clientId) {
    $('#viewClientBody').html('<div class="text-center py-4 text-muted">Loading...</div>');
    const modal = new bootstrap.Modal(document.getElementById('viewClientModal'));
    modal.show();

    fetch(`${apiBase}/${clientId}`, { headers: authHeaders(false) })
      .then(res => res.json())
      .then(res => {
        if (res.status !== 'success' || !res.data) {
          throw new Error(res.message || 'Client not found.');
        }
        const c = res.data;
        const loc = [c.city, c.state, c.country].filter(Boolean).join(', ') || '-';
        const statusBadge = (c.status === 'active')
          ? '<span class="badge bg-success">Active</span>'
          : '<span class="badge bg-secondary">Inactive</span>';

        $('#viewClientBody').html(`
          <div class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom">
            <div>
              <h5 class="fw-bold mb-0">${esc(c.client_name)}</h5>
              <small class="text-muted">${esc(c.company_name)} &bull; ${esc(c.client_code || '')}</small>
            </div>
            ${statusBadge}
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <div class="p-3 rounded border bg-light h-100">
                <div class="fw-bold small text-uppercase text-muted mb-2">Contact &amp; Address</div>
                <div class="small mb-1"><strong>Contact Person:</strong> ${esc(c.contact_person_name || '-')}</div>
                <div class="small mb-1"><strong>Mobile:</strong> ${esc(c.mobile_number || '-')}</div>
                <div class="small mb-1"><strong>Email:</strong> ${esc(c.email_address || '-')}</div>
                <div class="small mb-1"><strong>City / State / Country:</strong> ${esc(loc)}</div>
                <div class="small"><strong>Address:</strong> ${esc(c.client_address || '-')}</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 rounded border bg-light h-100">
                <div class="fw-bold small text-uppercase text-muted mb-2">Product Information</div>
                <div class="small mb-1"><strong>Product Name:</strong> ${esc(c.product_name || '-')}</div>
                <div class="small mb-1"><strong>Category:</strong> ${esc(c.product_category || '-')}</div>
                <div class="small mb-2"><strong>Description:</strong><br>${esc(c.product_description || '-')}</div>
              </div>
            </div>
          </div>
          <div class="p-3 rounded border">
            <div class="fw-bold small text-uppercase text-muted mb-1">Additional Details / Notes</div>
            <div class="small">${esc(c.additional_notes || 'No additional notes.')}</div>
          </div>
        `);

        if (canManage) {
          $('#btnViewModalEdit').removeClass('d-none').off('click').on('click', function () {
            bootstrap.Modal.getInstance(document.getElementById('viewClientModal'))?.hide();
            openEditModal(c.id);
          });
        }
      })
      .catch(err => {
        $('#viewClientBody').html(`<div class="text-center text-danger py-4">${esc(err.message)}</div>`);
      });
  }

  $('#btnOpenAddClient').on('click', openAddModal);

  $('#clientForm').on('submit', function (e) {
    e.preventDefault();
    if (!validateFormClientSide()) return;

    const id = $('#client_id').val().trim();
    const url = id ? `${apiBase}/${id}` : apiBase;
    const payload = {
      client_name:         $('#client_name').val().trim(),
      company_name:        $('#company_name').val().trim(),
      contact_person_name: $('#contact_person_name').val().trim(),
      mobile_number:       $('#mobile_number').val().trim(),
      email_address:       $('#email_address').val().trim(),
      client_address:      $('#client_address').val().trim(),
      city:                $('#city').val().trim(),
      state:               $('#state').val().trim(),
      country:             $('#country').val().trim() || 'India',
      product_name:        $('#product_name').val().trim(),
      product_category:    $('#product_category').val().trim(),
      product_description: $('#product_description').val().trim(),
      additional_notes:    $('#additional_notes').val().trim(),
      status:              $('#status').val(),
      ...( $('#department_id').length ? { department_id: $('#department_id').val() } : {} ),
      [csrfName]:          csrfHash
    };

    const $btn = $('#btnSaveClient');
    $btn.prop('disabled', true);

    fetch(url, {
      method: 'POST',
      headers: authHeaders(true),
      body: JSON.stringify(payload)
    })
      .then(async res => {
        const data = await res.json();
        if (!res.ok || data.status !== 'success') {
          if (res.status === 422 && data.errors) {
            showFieldErrors(data.errors);
          }
          throw new Error(data.message || 'Failed to save client.');
        }
        bootstrap.Modal.getInstance(document.getElementById('clientModal'))?.hide();
        Swal.fire({ icon: 'success', title: 'Success', text: data.message, timer: 1600, showConfirmButton: false });
        loadClients();
      })
      .catch(err => {
        Swal.fire({ icon: 'error', title: 'Error', text: err.message });
      })
      .finally(() => {
        $btn.prop('disabled', false);
      });
  });

  $(document).on('click', '.btn-view-client', function () {
    openViewModal($(this).data('id'));
  });

  $(document).on('click', '.btn-edit-client', function () {
    openEditModal($(this).data('id'));
  });

  $(document).on('click', '.btn-delete-client', function () {
    const id   = $(this).data('id');
    const name = $(this).data('name');
    Swal.fire({
      icon: 'warning',
      title: 'Delete Client?',
      text: `Are you sure you want to delete "${name}"?`,
      showCancelButton: true,
      confirmButtonText: 'Yes, Delete',
      confirmButtonColor: '#dc3545'
    }).then(result => {
      if (!result.isConfirmed) return;
      fetch(`${apiBase}/${id}`, {
        method: 'DELETE',
        headers: authHeaders(true),
        body: JSON.stringify({ [csrfName]: csrfHash })
      })
        .then(res => res.json())
        .then(res => {
          if (res.status !== 'success') throw new Error(res.message || 'Failed to delete client.');
          Swal.fire({ icon: 'success', title: 'Deleted', text: res.message, timer: 1500, showConfirmButton: false });
          loadClients();
        })
        .catch(err => {
          Swal.fire({ icon: 'error', title: 'Error', text: err.message });
        });
    });
  });

  $('#filterSearch').on('input', function () {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(loadClients, 300);
  });
  $('#filterCategory, #filterCity, #filterStatus, #filterDepartment').on('change', function () {
    if (this.id === 'filterDepartment') {
      const val = String($(this).val() || '');
      $('#deptChipBar .b2b-dept-chip').removeClass('active');
      $(`#deptChipBar .b2b-dept-chip[data-dept="${val}"]`).addClass('active');
    }
    loadClients();
  });
  $(document).on('click', '#deptChipBar .b2b-dept-chip, .btn-client-dept-pick', function () {
    const dept = String($(this).data('dept') || '');
    $('#deptChipBar .b2b-dept-chip').removeClass('active');
    $(`#deptChipBar .b2b-dept-chip[data-dept="${dept}"]`).addClass('active');
    if ($('#filterDepartment').length) {
      $('#filterDepartment').val(dept);
    }
    loadClients();
  });
  $('#btnResetFilters').on('click', function () {
    $('#filterSearch').val('');
    $('#filterCategory').val('');
    $('#filterCity').val('').trigger('change.select2');
    $('#filterStatus').val('').trigger('change.select2');
    $('#filterCategory').val('').trigger('change.select2');
    if ($('#filterDepartment').length) {
      $('#filterDepartment').val('').trigger('change.select2');
    }
    $('#deptChipBar .b2b-dept-chip').removeClass('active');
    $('#deptChipBar .b2b-dept-chip[data-dept=""]').addClass('active');
    loadClients();
  });

  document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
      $('#filterDepartment, #filterCategory, #filterCity, #filterStatus').each(function () {
        $(this).select2({
          width: '100%',
          language: {
            noResults: function () {
              return 'No results found';
            }
          }
        }).on('select2:select select2:clear', function () {
          this.dispatchEvent(new Event('change'));
        });
      });

      $('#status, #department_id').each(function () {
        var $modal = $(this).closest('.modal');
        $(this).select2({
          width: '100%',
          dropdownParent: $modal.length ? $modal : $(document.body),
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
  });

  $(document).ready(loadClients);
})();
</script>

<?= $this->endSection(); ?>
