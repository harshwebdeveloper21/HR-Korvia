<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
    .b2b-page .select2-container { width: 100% !important; }
    .b2b-page .select2-container--default .select2-selection--single {
        height: 34px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .b2b-page .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 32px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 10px !important;
        padding-right: 34px !important;
    }
    .b2b-page .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 0.85rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: center;
        background-size: 14px 10px;
    }
    .b2b-page .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #ced4da;
        border-radius: 4px;
        padding: 6px 10px;
        font-size: 13px;
        outline: none;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: #0b3d2e; }
    .select2-container--default .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted {
        background-color: #0b3d2e !important;
        color: #ffffff !important;
    }
</style>

<?php
  $branches       = $dash['branches'] ?? [];
  $empDropdown    = $dash['employees_dropdown'] ?? [];
  $selEmp         = $dash['selected_employee'] ?? null;
  $stats          = $dash['stats'] ?? [];
  $calDays        = $dash['calendar_days'] ?? [];
  $branchRows     = $dash['branch_breakdown'] ?? [];
  $trendRows      = $dash['monthly_trend'] ?? [];
  $complianceRows = $dash['compliance'] ?? [];
  $recentRows     = $dash['recent_employees'] ?? [];
  $holidays       = $dash['upcoming_holidays'] ?? [];
  $monthLabel     = $dash['month_label'] ?? date('F Y');
  $firstDow       = (int) ($dash['first_day_dow'] ?? 1);
?>

<style>
  .b2d-page {
    font-family: "Manrope", "Poppins", sans-serif;
    color: #1e293b;
    overflow-x: clip;
  }
  .b2d-card {
    background: #ffffff;
    border: 1px solid #e6ecf2;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
    padding: 16px 18px;
  }
  .b2d-header-card {
    background: #ffffff;
    border: 1px solid #e6ecf2;
    border-radius: 14px;
    padding: 14px 18px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
    margin-bottom: 14px;
  }
  .b2d-tabs-bar {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 4px;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 999px;
  }
  .b2d-tab-btn {
    border: none;
    background: transparent;
    color: #475569;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 14px;
    border-radius: 999px;
    cursor: pointer;
    text-decoration: none;
    transition: all 0.15s ease;
    white-space: nowrap;
  }
  .b2d-tab-btn:hover { color: #0f172a; }
  .b2d-tab-btn.active {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.12);
  }
  .b2d-btn-soft {
    background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0f3d2e) !important;
    border: 1px solid rgba(var(--hr-primary-rgb, 15, 61, 46), 0.22) !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    font-size: 12.5px !important;
    padding: 6px 12px !important;
    min-height: 34px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    text-decoration: none !important;
    transition: all 0.15s ease !important;
  }
  .b2d-btn-soft:hover {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .b2d-filter-card {
    background: #ffffff;
    border: 1px solid #e6ecf2;
    border-radius: 14px;
    padding: 12px 16px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
    margin-bottom: 14px;
  }
  .b2d-filter-label {
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    margin-bottom: 4px;
    display: block;
  }
  .b2d-section-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 2px;
  }
  .b2d-kicker {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
  }
  .b2d-avatar {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    background: var(--hr-primary, #0b3d2e);
    color: var(--hr-on-primary, #ffffff);
    font-size: 14px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
  .b2d-soft-box {
    background: #f8fafc;
    border: 1px solid #eef2f6;
    border-radius: 10px;
    padding: 9px 11px;
  }
  .b2d-soft-box-green {
    background: rgba(22, 163, 74, 0.09);
    border: 1px solid rgba(22, 163, 74, 0.22);
    border-radius: 10px;
    padding: 9px 11px;
  }
  .b2d-soft-box-blue {
    background: rgba(37, 99, 235, 0.09);
    border: 1px solid rgba(37, 99, 235, 0.20);
    border-radius: 10px;
    padding: 10px 12px;
  }
  .b2d-pill {
    display: inline-flex;
    align-items: center;
    padding: 2px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
  }
  .b2d-pill-green { background: #dcfce7; color: #15803d; }
  .b2d-pill-amber { background: #fef3c7; color: #b45309; }
  .b2d-pill-blue  { background: #dbeafe; color: #1d4ed8; }
  .b2d-pill-red   { background: #fee2e2; color: #b91c1c; }
  .b2d-pill-slate { background: #f1f5f9; color: #475569; }
  .b2d-kv-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
    font-size: 12.5px;
    border-bottom: 1px dashed #eef2f6;
    gap: 8px;
  }
  .b2d-kv-row:last-child { border-bottom: 0; padding-bottom: 0; }
  .b2d-ring-wrap {
    position: relative;
    width: 118px;
    height: 118px;
    margin: 8px auto 12px;
  }
  .b2d-ring-svg { width: 118px; height: 118px; transform: rotate(-90deg); }
  .b2d-ring-track { fill: none; stroke: #e2e8f0; stroke-width: 10; }
  .b2d-ring-fill { fill: none; stroke: #0b6e4f; stroke-width: 10; stroke-linecap: round; transition: stroke-dashoffset 0.5s ease; }
  .b2d-ring-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }
  /* Calendar Grid */
  .b2d-cal-grid {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 5px;
  }
  .b2d-cal-head {
    text-align: center;
    font-size: 11px;
    font-weight: 700;
    color: #64748b;
    padding: 3px 0;
  }
  .b2d-cal-cell {
    min-height: 34px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid transparent;
  }
  .b2d-cal-cell.is-empty { background: transparent; }
  .b2d-cal-cell.is-work  { background: #dcfce7; color: #166534; }
  .b2d-cal-cell.is-off   { background: #f1f5f9; color: #64748b; }
  .b2d-cal-cell.is-hol   { background: #fef3c7; color: #b45309; border-color: #fde68a; }
  .b2d-cal-cell.is-join  { background: #dbeafe; color: #1d4ed8; border-color: #93c5fd; }
  /* Tables */
  .b2d-table thead th {
    background: #f8fafc !important;
    color: #64748b !important;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
    border-bottom: 1px solid #e2e8f0 !important;
    border-top: 0 !important;
    white-space: nowrap;
  }
  .b2d-table td {
    font-size: 13px;
    vertical-align: middle;
    border-color: #f1f5f9 !important;
  }
  .b2d-timeline-bar {
    height: 18px;
    border-radius: 999px;
    background: #f1f5f9;
    overflow: hidden;
    position: relative;
    min-width: 140px;
  }
  .b2d-timeline-fill {
    height: 100%;
    border-radius: 999px;
    background: #0b6e4f;
    color: #ffffff;
    font-size: 10.5px;
    font-weight: 600;
    display: flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
    padding: 0 8px;
  }
  .b2d-timeline-fill.is-inactive {
    background: #94a3b8;
  }
  .b2d-progress-track {
    height: 9px;
    background: #e2e8f0;
    border-radius: 999px;
    overflow: hidden;
  }
  .b2d-progress-bar {
    height: 100%;
    background: #0b6e4f;
    border-radius: 999px;
    transition: width 0.4s ease;
  }
  .b2d-chart-wrap {
    position: relative;
    height: 210px;
    width: 100%;
  }
  .b2d-donut-wrap {
    position: relative;
    width: 150px;
    height: 150px;
    flex-shrink: 0;
  }
  .b2d-donut-center {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
  }
  .b2d-page .hr-select-menu { z-index: 10050 !important; }
  @media (max-width: 767.98px) {
    .b2d-tabs-bar {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      width: 100%;
      border-radius: 10px;
    }
    .b2d-tab-btn { text-align: center; font-size: 11.5px; padding: 7px 6px; }
    .b2d-cal-cell { min-height: 28px; font-size: 11px; }
  }
</style>

<div class="b2d-page b2b-page">
  <!-- Header Card -->
  <div class="b2d-header-card d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <h4 class="fw-bold mb-0 text-dark">B2B Employee Dashboard</h4>
        <span class="b2d-pill b2d-pill-green" id="b2dHeaderBadge">
          <?= (int) ($stats['active_employees'] ?? 0) ?> Active / <?= (int) ($stats['total_employees'] ?? 0) ?> Total
        </span>
      </div>
      <div class="text-muted small mt-1" id="b2dHeaderSub">
        <?= esc($monthLabel) ?> &bull; B2B workforce, branch allocation &amp; compensation summary
      </div>
    </div>

    <div class="d-flex flex-wrap align-items-center gap-2">
      <?php if (!empty($canManageEmp)): ?>
        <a href="<?= base_url('/b2b/employees?action=add') ?>" class="btn hr-btnbg btn-sm">
          <i class="mdi mdi-account-plus"></i> Add B2B Employee
        </a>
      <?php endif; ?>
      <a href="<?= base_url('/b2b/employees') ?>" class="btn b2d-btn-soft">
        <i class="mdi mdi-account-group"></i> Manage
      </a>
      <?php if (!empty($isAdmin)): ?>
        <a href="<?= base_url('/b2b/permissions') ?>" class="btn b2d-btn-soft" title="B2B Permissions">
          <i class="mdi mdi-shield-account"></i>
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Filter Card -->
  <div class="b2d-filter-card">
    <div class="row g-2 align-items-end">
      <div class="col-12 col-md-4">
        <label class="b2d-filter-label" for="b2dFilterBranch">B2B Branch</label>
        <select id="b2dFilterBranch" class="form-select form-select-sm">
          <option value="0">All B2B Branches</option>
          <?php foreach ($branches as $br): ?>
            <option value="<?= (int) $br['id'] ?>" <?= ((int) $selectedBranch === (int) $br['id']) ? 'selected' : '' ?>>
              <?= esc($br['name']) ?><?= !empty($br['code']) ? ' (' . esc($br['code']) . ')' : '' ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12 col-md-4">
        <label class="b2d-filter-label" for="b2dFilterEmployee">Employee</label>
        <select id="b2dFilterEmployee" class="form-select form-select-sm">
          <?php if (empty($empDropdown)): ?>
            <option value="0">No B2B employees found</option>
          <?php else: ?>
            <?php foreach ($empDropdown as $empOpt): ?>
              <?php $optName = trim(($empOpt['first_name'] ?? '') . ' ' . ($empOpt['last_name'] ?? '')); ?>
              <option value="<?= (int) $empOpt['id'] ?>" <?= ((int) $selectedEmpId === (int) $empOpt['id']) ? 'selected' : '' ?>>
                <?= esc($optName) ?> (<?= esc($empOpt['employee_code']) ?>)
              </option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
      </div>
      <div class="col-12 col-md-4">
        <label class="b2d-filter-label" for="b2dFilterMonth">Month</label>
        <select id="b2dFilterMonth" class="form-select form-select-sm">
          <?php foreach ($monthOptions as $mo): ?>
            <option value="<?= esc($mo['value']) ?>" <?= ($mo['value'] === $selectedMonth) ? 'selected' : '' ?>>
              <?= esc($mo['label']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
  </div>

  <!-- Row 1: 4 Overview Cards -->
  <div class="row g-3 mb-3">
    <!-- 1. Selected B2B Employee Card -->
    <div class="col-xl-3 col-md-6">
      <div class="b2d-card h-100 d-flex flex-column justify-content-between" id="b2dEmpCard"></div>
    </div>

    <!-- 2. Active Workforce Donut Card -->
    <div class="col-xl-3 col-md-6">
      <div class="b2d-card h-100 d-flex flex-column justify-content-between">
        <div class="d-flex justify-content-between align-items-center">
          <div class="b2d-section-title">Workforce Adherence</div>
          <span class="b2d-pill b2d-pill-green" id="b2dRingTag">Active Ratio</span>
        </div>
        <div class="b2d-ring-wrap">
          <svg class="b2d-ring-svg" viewBox="0 0 120 120">
            <circle class="b2d-ring-track" cx="60" cy="60" r="48"></circle>
            <circle class="b2d-ring-fill" id="b2dRingArc" cx="60" cy="60" r="48" stroke-dasharray="301.59" stroke-dashoffset="301.59"></circle>
          </svg>
          <div class="b2d-ring-center">
            <div class="fw-bold text-dark" style="font-size:22px;line-height:1;" id="b2dRingPct">0%</div>
            <div class="text-muted" style="font-size:11px;">Active</div>
          </div>
        </div>
        <div>
          <div class="b2d-kv-row">
            <span class="text-muted">Active / Total B2B</span>
            <span class="fw-bold text-dark" id="b2dRingRatio">0 / 0</span>
          </div>
          <div class="b2d-kv-row">
            <span class="text-muted">Branches covered</span>
            <span class="fw-bold text-dark" id="b2dRingBranches">0</span>
          </div>
        </div>
      </div>
    </div>

    <!-- 3. Day & Workforce Summary -->
    <div class="col-xl-3 col-md-6">
      <div class="b2d-card h-100 d-flex flex-column justify-content-between">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div class="b2d-section-title">Day Summary</div>
          <span class="text-muted small" id="b2dSumMonthShort"><?= esc($monthLabel) ?></span>
        </div>
        <div class="row g-2">
          <div class="col-6">
            <div class="b2d-soft-box">
              <div class="b2d-kicker" style="font-size:9.5px;">Working days</div>
              <div class="fw-bold fs-5 text-dark mt-1" id="b2dSumWorking">0</div>
            </div>
          </div>
          <div class="col-6">
            <div class="b2d-soft-box-green">
              <div class="b2d-kicker" style="font-size:9.5px;color:#15803d;">Active B2B</div>
              <div class="fw-bold fs-5 mt-1" style="color:#15803d;" id="b2dSumActive">0</div>
            </div>
          </div>
          <div class="col-6">
            <div class="b2d-soft-box">
              <div class="b2d-kicker" style="font-size:9.5px;">Joined / Mo</div>
              <div class="fw-bold fs-5 text-primary mt-1" id="b2dSumJoined">0</div>
            </div>
          </div>
          <div class="col-6">
            <div class="b2d-soft-box">
              <div class="b2d-kicker" style="font-size:9.5px;">Inactive B2B</div>
              <div class="fw-bold fs-5 text-danger mt-1" id="b2dSumInactive">0</div>
            </div>
          </div>
          <div class="col-6">
            <div class="b2d-soft-box">
              <div class="b2d-kicker" style="font-size:9.5px;">Week off</div>
              <div class="fw-bold fs-5 text-dark mt-1" id="b2dSumWeekOff">0</div>
            </div>
          </div>
          <div class="col-6">
            <div class="b2d-soft-box">
              <div class="b2d-kicker" style="font-size:9.5px;">Holiday</div>
              <div class="fw-bold fs-5 text-dark mt-1" id="b2dSumHolidays">0</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- 4. B2B Compensation Card -->
    <div class="col-xl-3 col-md-6">
      <div class="b2d-card h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="b2d-section-title mb-2">B2B Compensation</div>
          <div class="b2d-soft-box-blue mb-2">
            <div class="b2d-kicker" style="font-size:9.5px;color:#1d4ed8;">Selected Monthly Salary</div>
            <div class="fw-bold fs-4 mt-1" style="color:#1d4ed8;" id="b2dCompMonthly">₹0</div>
          </div>
        </div>
        <div>
          <div class="b2d-kv-row">
            <span class="text-muted">B2B Branch</span>
            <span class="fw-bold text-dark text-truncate" style="max-width:140px;" id="b2dCompBranch">—</span>
          </div>
          <div class="b2d-kv-row">
            <span class="text-muted">Basic salary</span>
            <span class="fw-bold text-dark" id="b2dCompBasic">₹0</span>
          </div>
          <div class="b2d-kv-row">
            <span class="text-muted">HRA</span>
            <span class="fw-bold text-dark" id="b2dCompHra">₹0</span>
          </div>
          <div class="b2d-kv-row">
            <span class="text-muted">Other allowances</span>
            <span class="fw-bold text-dark" id="b2dCompOther">₹0</span>
          </div>
          <div class="b2d-kv-row">
            <span class="text-muted">Branch payroll</span>
            <span class="fw-bold text-success" id="b2dCompBranchTotal">₹0</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 2: Monthly B2B Activity & Metrics + Calendar -->
  <div class="row g-3 mb-3">
    <div class="col-lg-7">
      <div class="b2d-card h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="b2d-section-title">Monthly B2B Workforce &amp; Activity</div>
          <span class="b2d-pill b2d-pill-green">Live DB Summary</span>
        </div>
        <div class="row g-2" id="b2dMetricsGrid"></div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="b2d-card h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <div class="b2d-section-title" id="b2dCalTitle">Calendar &mdash; <?= esc($monthLabel) ?></div>
          </div>
          <div class="d-flex flex-wrap gap-1 mb-2">
            <span class="b2d-pill b2d-pill-green">Working</span>
            <span class="b2d-pill b2d-pill-amber">Holiday</span>
            <span class="b2d-pill b2d-pill-slate">Week Off</span>
            <span class="b2d-pill b2d-pill-blue">Joining Date</span>
          </div>
          <div class="b2d-cal-grid" id="b2dCalGrid"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 3: B2B Employees Deployment Timeline / Roster -->
  <div class="b2d-card mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
      <div>
        <div class="b2d-section-title">B2B Workforce Roster &amp; Branch Deployment</div>
        <small class="text-muted">Active status, branch assignment &amp; profile completeness</small>
      </div>
      <a href="<?= base_url('/b2b/employees') ?>" class="btn b2d-btn-soft">View All B2B Employees</a>
    </div>
    <div class="table-responsive">
      <table class="table table-hover b2d-table mb-0">
        <thead>
          <tr>
            <th>Employee</th>
            <th>Status</th>
            <th>Deployment Timeline</th>
            <th>B2B Branch</th>
            <th>Salary</th>
            <th>Profile</th>
          </tr>
        </thead>
        <tbody id="b2dRosterBody"></tbody>
      </table>
    </div>
  </div>

  <!-- Row 4: Employee 360 • Workforce & Financial Ledger -->
  <div class="b2d-card mb-3">
    <div class="b2d-section-title mb-3">B2B 360 &bull; Workforce &amp; Compensation Ledger</div>
    <div class="row g-3" id="b2dLedgerGrid"></div>
  </div>

  <!-- Row 5: Branch Coverage Progress + Compliance Checklist -->
  <div class="row g-3 mb-3">
    <div class="col-lg-7">
      <div class="b2d-card h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="b2d-section-title mb-3">Workforce Coverage &amp; Readiness</div>
          <div class="row g-2 mb-3" id="b2dCoverageGrid"></div>
        </div>
        <div>
          <div class="d-flex justify-content-between align-items-center mb-1 small">
            <span class="text-muted">Active workforce rate</span>
            <span class="fw-bold text-dark" id="b2dCoveragePctLabel">0%</span>
          </div>
          <div class="b2d-progress-track">
            <div class="b2d-progress-bar" id="b2dCoverageBar" style="width:0%;"></div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="b2d-card h-100">
        <div class="d-flex justify-content-between align-items-start mb-2">
          <div>
            <div class="b2d-section-title">Profile &amp; Compliance Checklist</div>
            <small class="text-muted" id="b2dCompChecklistSub">Selected employee verification status</small>
          </div>
          <span class="fw-bold fs-5 text-dark" id="b2dCompScoreBadge">0/5</span>
        </div>
        <div id="b2dComplianceList"></div>
      </div>
    </div>
  </div>

  <!-- Row 6: Bar Charts (Employees by Branch & Monthly Salary by Branch) -->
  <div class="row g-3 mb-3">
    <div class="col-lg-6">
      <div class="b2d-card h-100">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <div class="b2d-section-title">B2B Employees by Branch</div>
            <small class="text-muted">Active staff count across branches</small>
          </div>
        </div>
        <div class="b2d-chart-wrap"><canvas id="b2dChartBranchEmp"></canvas></div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="b2d-card h-100">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <div>
            <div class="b2d-section-title">Monthly Payroll by B2B Branch</div>
            <small class="text-muted" id="b2dSalaryChartSub">Monthly salary allocation per branch</small>
          </div>
        </div>
        <div class="b2d-chart-wrap"><canvas id="b2dChartBranchSal"></canvas></div>
      </div>
    </div>
  </div>

  <!-- Row 7: 6-Month Onboarding Trend + Doughnut Split -->
  <div class="row g-3 mb-3">
    <div class="col-lg-6">
      <div class="b2d-card h-100">
        <div class="b2d-section-title">Active B2B Headcount Trend &mdash; 6 Months</div>
        <small class="text-muted d-block mb-2">Monthly cumulative active staff</small>
        <div class="b2d-chart-wrap"><canvas id="b2dChartTrend"></canvas></div>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="b2d-card h-100">
        <div class="b2d-section-title mb-3">Staff Distribution by B2B Branch</div>
        <div class="d-flex flex-wrap align-items-center gap-4">
          <div class="b2d-donut-wrap mx-auto mx-sm-0">
            <canvas id="b2dChartDonut"></canvas>
            <div class="b2d-donut-center">
              <div class="fw-bold fs-4 text-dark lh-1" id="b2dDonutTotal">0</div>
              <small class="text-muted">B2B Staff</small>
            </div>
          </div>
          <div class="flex-grow-1" id="b2dDonutLegend" style="min-width:180px;"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Row 8: B2B Branch Assignments Table -->
  <div class="b2d-card mb-3">
    <div class="b2d-section-title mb-3">B2B Branch Assignments Summary</div>
    <div class="table-responsive">
      <table class="table table-hover b2d-table mb-0">
        <thead>
          <tr>
            <th>B2B Branch</th>
            <th>Code &amp; City</th>
            <th>Active Staff</th>
            <th>Inactive Staff</th>
            <th>Monthly Payroll</th>
            <th>Status</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody id="b2dBranchesBody"></tbody>
      </table>
    </div>
  </div>

  <!-- Row 9: Recently Added B2B Employees + Upcoming Holidays -->
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="b2d-card h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="b2d-section-title">Recently Added B2B Employees</div>
          <a href="<?= base_url('/b2b/employees') ?>" class="btn b2d-btn-soft">All Employees</a>
        </div>
        <div class="table-responsive">
          <table class="table table-hover b2d-table mb-0">
            <thead>
              <tr>
                <th>Joined Date</th>
                <th>Emp ID</th>
                <th>Employee</th>
                <th>B2B Branch</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody id="b2dRecentBody"></tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="b2d-card h-100">
        <div class="b2d-section-title mb-3">Upcoming Holidays &amp; Milestones</div>
        <div id="b2dUpcomingList"></div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
(function () {
  const token         = localStorage.getItem('token') || '';
  const canViewSalary = <?= !empty($canViewSalary) ? 'true' : 'false' ?>;
  let initialDash     = <?= json_encode($dash) ?>;

  let chBranchEmp = null;
  let chBranchSal = null;
  let chTrend     = null;
  let chDonut     = null;

  function escHtml(v) {
    return String(v ?? '').replace(/[&<>"']/g, s => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[s]));
  }

  function fmtMoney(v) {
    if (!canViewSalary || v === '******') return '******';
    return '₹' + Number(v || 0).toLocaleString('en-IN', { maximumFractionDigits: 0 });
  }

  function fmtDate(d) {
    if (!d) return '—';
    const dt = new Date(String(d).slice(0, 10) + 'T00:00:00');
    return isNaN(dt.getTime()) ? d : dt.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function renderDashboard(data) {
    if (!data) return;
    const stats   = data.stats || {};
    const emp     = data.selected_employee || null;
    const calDays = Array.isArray(data.calendar_days) ? data.calendar_days : [];
    const branchB = Array.isArray(data.branch_breakdown) ? data.branch_breakdown : [];
    const trend   = Array.isArray(data.monthly_trend) ? data.monthly_trend : [];
    const comp    = Array.isArray(data.compliance) ? data.compliance : [];
    const recent  = Array.isArray(data.recent_employees) ? data.recent_employees : [];
    const hols    = Array.isArray(data.upcoming_holidays) ? data.upcoming_holidays : [];

    document.getElementById('b2dHeaderBadge').textContent = `${stats.active_employees || 0} Active / ${stats.total_employees || 0} Total`;
    document.getElementById('b2dHeaderSub').textContent   = `${data.month_label || ''} • B2B workforce, branch allocation & compensation summary`;
    document.getElementById('b2dSumMonthShort').textContent = data.month_label || '';
    document.getElementById('b2dCalTitle').innerHTML      = `Calendar &mdash; ${escHtml(data.month_label || '')}`;

    // Employee Card (#1)
    const empCard = document.getElementById('b2dEmpCard');
    if (emp) {
      const fullName = [emp.first_name, emp.last_name].filter(Boolean).join(' ');
      const initials = ((emp.first_name || 'B')[0] + (emp.last_name || '')[0]).toUpperCase();
      const isAct    = (emp.status || 'active') === 'active';
      empCard.innerHTML = `
        <div class="d-flex align-items-center gap-2 mb-3">
          <div class="b2d-avatar">${escHtml(initials)}</div>
          <div style="min-width:0;">
            <div class="fw-bold text-dark text-truncate">${escHtml(fullName)}</div>
            <div class="text-muted small text-truncate">${escHtml(emp.employee_code)} &bull; ${escHtml(emp.branch_name || 'No Branch')}</div>
            <span class="b2d-pill ${isAct ? 'b2d-pill-green' : 'b2d-pill-red'} mt-1">${isAct ? 'Active' : 'Inactive'}</span>
          </div>
        </div>
        <div class="d-flex flex-column gap-2">
          <div class="b2d-soft-box">
            <div class="b2d-kicker" style="font-size:9.5px;">Designation</div>
            <div class="fw-semibold text-dark small mt-1">${escHtml(emp.designation_name || 'Not Assigned')}</div>
          </div>
          <div class="b2d-soft-box">
            <div class="b2d-kicker" style="font-size:9.5px;">Department &amp; Joining</div>
            <div class="fw-semibold text-dark small mt-1">${escHtml(emp.department_name || '—')} &bull; ${fmtDate(emp.joining_date)}</div>
          </div>
          <div class="b2d-soft-box">
            <div class="b2d-kicker" style="font-size:9.5px;">Contact</div>
            <div class="fw-semibold text-dark small text-truncate mt-1">${escHtml(emp.mobile || '—')} &bull; ${escHtml(emp.email || '')}</div>
          </div>
        </div>`;
    } else {
      empCard.innerHTML = `
        <div class="text-center my-auto py-4">
          <i class="mdi mdi-account-plus-outline fs-2 text-muted d-block mb-2"></i>
          <div class="fw-bold text-dark mb-1">No B2B Employees Yet</div>
          <small class="text-muted d-block mb-3">Add your first B2B employee under a branch to inspect full insights.</small>
          <a href="<?= base_url('/b2b/employees?action=add') ?>" class="btn hr-btnbg btn-sm">Add B2B Employee</a>
        </div>`;
    }

    // Ring Card (#2)
    const pct = Number(stats.active_pct || 0);
    const circ = 301.59;
    document.getElementById('b2dRingArc').setAttribute('stroke-dashoffset', String(circ - (circ * pct / 100)));
    document.getElementById('b2dRingPct').textContent      = pct + '%';
    document.getElementById('b2dRingRatio').textContent    = `${stats.active_employees || 0} / ${stats.total_employees || 0}`;
    document.getElementById('b2dRingBranches').textContent = `${stats.total_branches || 0}`;

    // Day Summary (#3)
    document.getElementById('b2dSumWorking').textContent  = stats.working_days || 0;
    document.getElementById('b2dSumActive').textContent   = stats.active_employees || 0;
    document.getElementById('b2dSumJoined').textContent   = stats.joined_this_month || 0;
    document.getElementById('b2dSumInactive').textContent = stats.inactive_employees || 0;
    document.getElementById('b2dSumWeekOff').textContent  = stats.week_offs || 0;
    document.getElementById('b2dSumHolidays').textContent = stats.holidays_count || 0;

    // Compensation Card (#4)
    document.getElementById('b2dCompMonthly').textContent     = emp ? fmtMoney(emp.salary) : fmtMoney(stats.avg_salary);
    document.getElementById('b2dCompBranch').textContent      = emp ? (emp.branch_name || '—') : 'All Branches';
    document.getElementById('b2dCompBasic').textContent       = emp ? fmtMoney(emp.basic_salary) : '—';
    document.getElementById('b2dCompHra').textContent         = emp ? fmtMoney(emp.hra) : '—';
    document.getElementById('b2dCompOther').textContent       = emp ? fmtMoney(emp.other_allowances) : '—';
    document.getElementById('b2dCompBranchTotal').textContent = fmtMoney(stats.branch_payroll_total);

    // Monthly B2B Workforce & Activity Grid (8 mini cards)
    const metrics = [
      { k: 'Total B2B Staff', v: stats.total_employees || 0, pill: 'b2d-pill-green', pt: 'Total roster' },
      { k: 'Active Staff', v: stats.active_employees || 0, pill: 'b2d-pill-green', pt: `${pct}% active` },
      { k: 'Inactive Staff', v: stats.inactive_employees || 0, pill: (stats.inactive_employees > 0 ? 'b2d-pill-red' : 'b2d-pill-green'), pt: (stats.inactive_employees > 0 ? 'Offboarded' : 'Clear') },
      { k: 'B2B Branches', v: stats.total_branches || 0, pill: 'b2d-pill-blue', pt: 'Active sites' },
      { k: 'Departments', v: stats.dept_count || 0, pill: 'b2d-pill-slate', pt: 'Represented' },
      { k: 'Designations', v: stats.desig_count || 0, pill: 'b2d-pill-slate', pt: 'Roles filled' },
      { k: 'Joined This Mo', v: stats.joined_this_month || 0, pill: 'b2d-pill-blue', pt: data.month_label || 'Month' },
      { k: 'Avg Salary', v: fmtMoney(stats.avg_salary), pill: 'b2d-pill-green', pt: 'Per active staff' },
    ];
    document.getElementById('b2dMetricsGrid').innerHTML = metrics.map(m => `
      <div class="col-6 col-sm-3">
        <div class="b2d-soft-box h-100 d-flex flex-column justify-content-between">
          <div>
            <div class="b2d-kicker" style="font-size:9.5px;">${escHtml(m.k)}</div>
            <div class="fw-bold fs-5 text-dark my-1">${escHtml(m.v)}</div>
          </div>
          <div><span class="b2d-pill ${m.pill}">${escHtml(m.pt)}</span></div>
        </div>
      </div>`).join('');

    // Calendar Grid
    const calGrid = document.getElementById('b2dCalGrid');
    const dows = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
    let calHtml = dows.map(d => `<div class="b2d-cal-head">${d}</div>`).join('');
    const leading = Math.max(0, Number(data.first_day_dow || 1) - 1);
    for (let i = 0; i < leading; i++) {
      calHtml += '<div class="b2d-cal-cell is-empty"></div>';
    }
    calDays.forEach(cd => {
      let cls = 'is-work';
      let ttl = 'Working Day';
      if (cd.is_joining_day) {
        cls = 'is-join';
        ttl = 'Selected Employee Joining Date';
      } else if (cd.holiday_title) {
        cls = 'is-hol';
        ttl = cd.holiday_title;
      } else if (cd.is_sunday) {
        cls = 'is-off';
        ttl = 'Sunday / Week Off';
      }
      calHtml += `<div class="b2d-cal-cell ${cls}" title="${escHtml(ttl)}">${cd.day}</div>`;
    });
    calGrid.innerHTML = calHtml;

    // Roster & Timeline Table (Row 3)
    const rosterBody = document.getElementById('b2dRosterBody');
    if (!recent.length) {
      rosterBody.innerHTML = '<tr><td colspan="6" class="text-center py-4 text-muted">No B2B employees found for this branch.</td></tr>';
    } else {
      rosterBody.innerHTML = recent.map(r => {
        const nm  = [r.first_name, r.last_name].filter(Boolean).join(' ');
        const act = (r.status || 'active') === 'active';
        return `
          <tr>
            <td>
              <div class="fw-semibold text-dark">${escHtml(nm)}</div>
              <small class="text-muted">${escHtml(r.employee_code)} &bull; ${escHtml(r.designation_name || '—')}</small>
            </td>
            <td><span class="b2d-pill ${act ? 'b2d-pill-green' : 'b2d-pill-red'}">${act ? 'Active' : 'Inactive'}</span></td>
            <td>
              <div class="b2d-timeline-bar">
                <div class="b2d-timeline-fill ${act ? '' : 'is-inactive'}" style="width:${act ? '100%' : '45%'};">
                  Joined ${fmtDate(r.joining_date)}
                </div>
              </div>
            </td>
            <td><span class="fw-medium text-dark">${escHtml(r.branch_name || 'Unassigned')}</span></td>
            <td class="fw-semibold">${fmtMoney(r.salary)}</td>
            <td>
              <a href="<?= base_url('/b2b/employees/view/') ?>${r.id}" class="btn b2d-btn-soft btn-sm py-1 px-2">View</a>
            </td>
          </tr>`;
      }).join('');
    }

    // Row 4: 360 Ledger Grid
    const ledgerCards = [
      {
        title: 'Selected Employee Pay',
        main: emp ? fmtMoney(emp.salary) : fmtMoney(0),
        rows: [
          ['Basic', emp ? fmtMoney(emp.basic_salary) : '—'],
          ['HRA', emp ? fmtMoney(emp.hra) : '—'],
          ['Allowances', emp ? fmtMoney(emp.other_allowances) : '—'],
        ]
      },
      {
        title: 'Selected Branch Payroll',
        main: fmtMoney(stats.branch_payroll_total),
        rows: [
          ['Active Staff', stats.active_employees || 0],
          ['Avg Salary', fmtMoney(stats.avg_salary)],
          ['Inactive Staff', stats.inactive_employees || 0],
        ]
      },
      {
        title: 'Organization B2B Total',
        main: fmtMoney(stats.overall_payroll_total),
        rows: [
          ['Total B2B Staff', stats.overall_total || 0],
          ['Active Overall', stats.overall_active || 0],
          ['Total Branches', stats.total_branches || 0],
        ]
      },
      {
        title: 'Role & Deployment Mix',
        main: `${stats.dept_count || 0} Depts`,
        rows: [
          ['Designations', stats.desig_count || 0],
          ['Joined This Mo', stats.joined_this_month || 0],
          ['Work Location', emp ? (emp.work_location || 'Branch Site') : 'All Sites'],
        ]
      }
    ];
    document.getElementById('b2dLedgerGrid').innerHTML = ledgerCards.map(c => `
      <div class="col-xl-3 col-sm-6">
        <div class="b2d-soft-box h-100">
          <div class="b2d-kicker" style="font-size:10px;">${escHtml(c.title)}</div>
          <div class="fw-bold fs-4 text-dark my-1">${escHtml(c.main)}</div>
          ${c.rows.map(([k, v]) => `
            <div class="b2d-kv-row">
              <span class="text-muted">${escHtml(k)}</span>
              <span class="fw-semibold text-dark">${escHtml(v)}</span>
            </div>`).join('')}
        </div>
      </div>`).join('');

    // Row 5: Coverage & Compliance
    const covTiles = [
      ['Total B2B', stats.total_employees || 0, 'text-dark'],
      ['Active', stats.active_employees || 0, 'text-success'],
      ['Inactive', stats.inactive_employees || 0, 'text-danger'],
      ['Branches', stats.total_branches || 0, 'text-primary'],
    ];
    document.getElementById('b2dCoverageGrid').innerHTML = covTiles.map(([lbl, val, cls]) => `
      <div class="col-6 col-sm-3">
        <div class="b2d-soft-box">
          <div class="b2d-kicker" style="font-size:9.5px;">${escHtml(lbl)}</div>
          <div class="fw-bold fs-4 ${cls} mt-1">${escHtml(val)}</div>
        </div>
      </div>`).join('');
    document.getElementById('b2dCoveragePctLabel').textContent = pct + '%';
    document.getElementById('b2dCoverageBar').style.width = pct + '%';

    const doneCnt = comp.filter(x => x.done).length;
    document.getElementById('b2dCompScoreBadge').textContent = comp.length ? `${doneCnt}/${comp.length}` : '0/0';
    document.getElementById('b2dComplianceList').innerHTML = comp.length ? comp.map(item => `
      <div class="b2d-kv-row py-2">
        <span class="text-dark fw-medium">${escHtml(item.label)}</span>
        <span class="b2d-pill ${item.done ? 'b2d-pill-green' : 'b2d-pill-amber'}">${escHtml(item.done ? item.ok_text : item.no_text)}</span>
      </div>`).join('') : '<div class="text-muted small py-3">Select or add a B2B employee to view profile completeness.</div>';

    // Row 8: Branch Assignments Table
    const branchesBody = document.getElementById('b2dBranchesBody');
    branchesBody.innerHTML = branchB.length ? branchB.map(br => `
      <tr>
        <td class="fw-bold text-dark">${escHtml(br.branch_name)}</td>
        <td class="small text-muted">${escHtml(br.branch_code || '—')}${br.city ? ' &bull; ' + escHtml(br.city) : ''}</td>
        <td><span class="fw-bold text-success">${Number(br.active_employees || 0)}</span></td>
        <td><span class="fw-semibold text-danger">${Number(br.inactive_employees || 0)}</span></td>
        <td class="fw-semibold">${fmtMoney(br.payroll_total)}</td>
        <td><span class="b2d-pill b2d-pill-green">Active</span></td>
        <td><a href="<?= base_url('/b2b/employees?branch_id=') ?>${br.id}" class="btn b2d-btn-soft btn-sm py-0 px-2">View Staff</a></td>
      </tr>`).join('') : '<tr><td colspan="7" class="text-center py-3 text-muted">No active branches found.</td></tr>';

    // Row 9: Recently Added + Upcoming Holidays
    document.getElementById('b2dRecentBody').innerHTML = recent.length ? recent.slice(0, 6).map(r => {
      const nm  = [r.first_name, r.last_name].filter(Boolean).join(' ');
      const act = (r.status || 'active') === 'active';
      return `
        <tr>
          <td class="small text-muted">${fmtDate(r.joining_date || r.created_at)}</td>
          <td><span class="badge bg-light text-dark border">${escHtml(r.employee_code)}</span></td>
          <td>
            <div class="fw-semibold text-dark">${escHtml(nm)}</div>
            <small class="text-muted">${escHtml(r.department_name || '—')}</small>
          </td>
          <td>${escHtml(r.branch_name || '—')}</td>
          <td><span class="b2d-pill ${act ? 'b2d-pill-green' : 'b2d-pill-red'}">${act ? 'Active' : 'Inactive'}</span></td>
        </tr>`;
    }).join('') : '<tr><td colspan="5" class="text-center py-4 text-muted">No recent B2B employees.</td></tr>';

    let upHtml = '';
    if (emp && emp.joining_date) {
      upHtml += `
        <div class="b2d-kv-row py-2">
          <div>
            <div class="fw-semibold text-dark small">Employee Joining</div>
            <small class="text-muted">${escHtml([emp.first_name, emp.last_name].filter(Boolean).join(' '))}</small>
          </div>
          <span class="fw-semibold small text-primary">${fmtDate(emp.joining_date)}</span>
        </div>`;
    }
    hols.forEach(h => {
      upHtml += `
        <div class="b2d-kv-row py-2">
          <div>
            <div class="fw-semibold text-dark small">${escHtml(h.title)}</div>
            <small class="text-muted">Company Holiday</small>
          </div>
          <span class="fw-semibold small">${fmtDate(h.holiday_date)}</span>
        </div>`;
    });
    document.getElementById('b2dUpcomingList').innerHTML = upHtml || '<div class="text-muted small py-3">No upcoming holidays scheduled.</div>';

    renderCharts(branchB, trend, stats);
  }

  function renderCharts(branchB, trend, stats) {
    if (typeof Chart === 'undefined') return;

    const brLabels = branchB.map(b => b.branch_name);
    const brCounts = branchB.map(b => Number(b.active_employees || 0));
    const brSal    = branchB.map(b => canViewSalary ? Number(b.payroll_total || 0) : 0);

    if (chBranchEmp) chBranchEmp.destroy();
    chBranchEmp = new Chart(document.getElementById('b2dChartBranchEmp').getContext('2d'), {
      type: 'bar',
      data: {
        labels: brLabels,
        datasets: [{
          label: 'Active B2B Employees',
          data: brCounts,
          backgroundColor: '#0b6e4f',
          borderRadius: 6,
          barThickness: 26
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
          x: { grid: { display: false } }
        }
      }
    });

    if (chBranchSal) chBranchSal.destroy();
    if (!canViewSalary) {
      document.getElementById('b2dSalaryChartSub').textContent = 'Restricted by salary.view permission';
    }
    chBranchSal = new Chart(document.getElementById('b2dChartBranchSal').getContext('2d'), {
      type: 'bar',
      data: {
        labels: brLabels,
        datasets: [{
          label: 'Monthly Payroll (₹)',
          data: brSal,
          backgroundColor: '#1d4ed8',
          borderRadius: 6,
          barThickness: 26
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
          x: { grid: { display: false } }
        }
      }
    });

    if (chTrend) chTrend.destroy();
    chTrend = new Chart(document.getElementById('b2dChartTrend').getContext('2d'), {
      type: 'line',
      data: {
        labels: trend.map(t => t.label),
        datasets: [{
          label: 'Active Headcount',
          data: trend.map(t => Number(t.headcount || 0)),
          borderColor: '#0b6e4f',
          backgroundColor: 'rgba(11, 110, 79, 0.12)',
          fill: true,
          tension: 0.3,
          pointRadius: 4,
          pointBackgroundColor: '#0b6e4f'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#f1f5f9' } },
          x: { grid: { display: false } }
        }
      }
    });

    const colors = ['#0b3d2e', '#16805c', '#52b788', '#95d5b2', '#1d4ed8', '#64748b'];
    const nonZero = branchB.filter(b => Number(b.total_employees || 0) > 0);
    const dLabels = nonZero.length ? nonZero.map(b => b.branch_name) : ['No Staff Assigned'];
    const dData   = nonZero.length ? nonZero.map(b => Number(b.total_employees || 0)) : [1];
    const dColors = nonZero.length ? nonZero.map((_, i) => colors[i % colors.length]) : ['#e2e8f0'];

    if (chDonut) chDonut.destroy();
    chDonut = new Chart(document.getElementById('b2dChartDonut').getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: dLabels,
        datasets: [{ data: dData, backgroundColor: dColors, borderWidth: 0 }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: { legend: { display: false } }
      }
    });

    document.getElementById('b2dDonutTotal').textContent = stats.total_employees || 0;
    document.getElementById('b2dDonutLegend').innerHTML = branchB.length ? branchB.slice(0, 6).map((b, i) => `
      <div class="d-flex justify-content-between align-items-center py-1 small">
        <div class="d-flex align-items-center gap-2">
          <span style="width:10px;height:10px;border-radius:50%;background:${colors[i % colors.length]};display:inline-block;"></span>
          <span class="text-dark fw-medium">${escHtml(b.branch_name)}</span>
        </div>
        <span class="fw-bold text-dark">${Number(b.total_employees || 0)}</span>
      </div>`).join('') : '<div class="text-muted small">No branches available.</div>';
  }

  function syncEmployeeOptions(emps, selectedId) {
    const empSel = document.getElementById('b2dFilterEmployee');
    if (!empSel) return;
    if (!Array.isArray(emps) || !emps.length) {
      empSel.innerHTML = '<option value="0">No B2B employees found</option>';
    } else {
      empSel.innerHTML = emps.map(e => {
        const nm = [e.first_name, e.last_name].filter(Boolean).join(' ');
        const sel = Number(e.id) === Number(selectedId) ? 'selected' : '';
        return `<option value="${e.id}" ${sel}>${escHtml(nm)} (${escHtml(e.employee_code)})</option>`;
      }).join('');
    }
    if (empSel._korviaRefreshSelect) empSel._korviaRefreshSelect();
  }

  function fetchDashboard(resetEmployee) {
    const branchId = document.getElementById('b2dFilterBranch').value || 0;
    const empId    = resetEmployee ? 0 : (document.getElementById('b2dFilterEmployee').value || 0);
    const month    = document.getElementById('b2dFilterMonth').value || '';

    const url = `<?= base_url('api/b2b/dashboard') ?>?branch_id=${encodeURIComponent(branchId)}&employee_id=${encodeURIComponent(empId)}&month=${encodeURIComponent(month)}`;
    fetch(url, {
      headers: {
        'Accept': 'application/json',
        ...(token ? { 'Authorization': 'Bearer ' + token } : {})
      },
      credentials: 'same-origin'
    })
      .then(r => r.json())
      .then(res => {
        if (!res.status || !res.data) return;
        syncEmployeeOptions(res.data.employees_dropdown || [], res.data.selected_employee ? res.data.selected_employee.id : 0);
        renderDashboard(res.data);
      })
      .catch(console.error);
  }

  document.getElementById('b2dFilterBranch').addEventListener('change', () => fetchDashboard(true));
  document.getElementById('b2dFilterEmployee').addEventListener('change', () => fetchDashboard(false));
  document.getElementById('b2dFilterMonth').addEventListener('change', () => fetchDashboard(false));

  renderDashboard(initialDash);
})();
</script>
<script src="<?= base_url('assets/vendors/select2/select2.min.js') ?>"></script>
<script>
    if (window.jQuery && $.fn.select2) {
        [
            { id: '#b2dFilterBranch',   msg: 'No branches found' },
            { id: '#b2dFilterEmployee', msg: 'No employees found' },
            { id: '#b2dFilterMonth',    msg: 'No months found' }
        ].forEach(function (cfg) {
            $(cfg.id).select2({
                width: '100%',
                language: { noResults: function () { return cfg.msg; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
</script>
<?= $this->endSection(); ?>
