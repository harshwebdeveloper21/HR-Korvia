<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<?php
  $empId       = (int) ($employee['id'] ?? 0);
  $empName     = $employee ? trim(($employee['first_name'] ?? '') . ' ' . ($employee['last_name'] ?? '')) : '';
  $empInitials = '';
  if ($empName !== '') {
      $parts = preg_split('/\s+/', $empName);
      $empInitials = strtoupper(substr($parts[0] ?? 'B', 0, 1) . substr($parts[1] ?? '', 0, 1));
  }
  $isCheckedIn = !empty($activeAttendance);
?>

<style>
  .mr-page { font-family: "Manrope", "Poppins", sans-serif; color: #1e293b; overflow-x: clip; min-width: 0; }
  .mr-card {
    background: #ffffff;
    border: 1px solid #e6ecf2;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    padding: 18px 20px;
    min-width: 0;
  }
  .mr-hero-icon {
    width: 44px; height: 44px; border-radius: 12px;
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.1);
    color: var(--hr-primary, #0b3d2e);
    display: inline-flex; align-items: center; justify-content: center;
    font-size: 22px; flex-shrink: 0;
  }
  .mr-btn-soft {
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0b3d2e) !important;
    border: 1px solid rgba(var(--hr-primary-rgb, 11, 61, 46), 0.24) !important;
    border-radius: 9px !important;
    font-weight: 600 !important;
    font-size: 13px !important;
    padding: 7px 14px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    text-decoration: none !important;
  }
  .mr-btn-soft:hover {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .dc-kpi-card {
    background: #ffffff;
    border: 1px solid #e6ecf2;
    border-left: 4px solid var(--dc-accent, #0b3d2e);
    border-radius: 12px;
    padding: 14px 16px;
    height: 100%;
  }
  .dc-kpi-lbl { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; }
  .dc-kpi-val { font-size: 22px; font-weight: 800; color: #0f172a; margin-top: 3px; line-height: 1.2; }
  .dc-table-wrap { width: 100%; overflow-x: auto; border: 1px solid #e6ecf2; border-radius: 12px; }
  .dc-table { width: 100%; min-width: 860px; }
  .dc-table thead th {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.02em;
    white-space: nowrap;
    padding: 10px 9px !important;
    border-color: var(--hr-primary, #0b3d2e) !important;
  }
  .dc-table tbody td { padding: 10px 9px !important; vertical-align: middle; border-color: #eef2f6; }
  .dc-loc-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11.5px;
    font-weight: 600;
    color: #0369a1;
    text-decoration: none;
  }
  .dc-loc-link:hover { text-decoration: underline; color: #075985; }
  .dc-stop-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #fffbeb;
    color: #92400e;
    border: 1px solid #fde68a;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    margin: 2px 4px 2px 0;
    cursor: pointer;
    text-decoration: none;
  }
  .dc-stop-chip:hover { background: #fef3c7; color: #78350f; }
  .dc-client-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background: #ecfdf5;
    color: #065f46;
    border: 1px solid #a7f3d0;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    margin: 2px 4px 2px 0;
  }
  .dc-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
  }
  .dc-status-on { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
  .dc-status-off { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
  .dc-dot { width: 7px; height: 7px; border-radius: 50%; background: #16a34a; display: inline-block; }
  .dc-act-btn {
    background: #ffffff;
    color: #1e293b;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 4px 10px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    text-decoration: none;
    white-space: nowrap;
  }
  .dc-act-btn:hover { background: #04362b; color: #ffffff; border-color: #04362b; }
  .mr-page .hr-select-menu { z-index: 10050 !important; }
  .mr-mini-map { height: 220px; width: 100%; border-radius: 12px; border: 1px solid #e2e8f0; background: #f1f5f9; overflow: hidden; }
  .mr-status-banner { border-radius: 12px; padding: 14px 16px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 10px; }
  .mr-status-on { background: linear-gradient(135deg, #dcfce7 0%, #ecfdf5 100%); border: 1px solid #86efac; color: #14532d; }
  .mr-status-off { background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; }
  .mr-pulse { width: 10px; height: 10px; border-radius: 50%; background: #16a34a; display: inline-block; box-shadow: 0 0 0 4px rgba(22,163,74,0.25); }
  .mr-avatar { width: 40px; height: 40px; border-radius: 50%; background: var(--hr-primary, #0b3d2e); color: #fff; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; }
</style>

<div class="mr-page b2b-page">
  <!-- Header -->
  <div class="mr-card mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="d-flex align-items-center gap-3">
      <div class="mr-hero-icon"><i class="mdi mdi-map-marker-check-outline"></i></div>
      <div>
        <h4 class="fw-bold mb-1 text-dark">B2B Duty Check-In &amp; Route Locations</h4>
        <p class="text-muted small mb-0">Table view of B2B employee check-in, check-out, client site, and other business visit locations.</p>
      </div>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <?php if ($employee): ?>
        <button type="button" class="btn mr-btn-soft" data-bs-toggle="collapse" data-bs-target="#mrSelfConsole">
          <i class="mdi mdi-crosshairs-gps"></i> My Check-In Console
        </button>
      <?php endif; ?>
      <?php if (b2b_can('b2b.view')): ?>
        <a href="<?= base_url('/b2b/employees') ?>" class="btn mr-btn-soft">
          <i class="mdi mdi-account-group-outline"></i> B2B Staff
        </a>
      <?php endif; ?>
      <?php if (!empty($canViewRoutes)): ?>
        <a href="<?= base_url('/b2b/route-tracking') ?>" class="btn hr-btnbg btn-sm px-3 py-2">
          <i class="mdi mdi-map-marker-path me-1"></i> Open Route Map
        </a>
      <?php endif; ?>
    </div>
  </div>

  <?php if ($employee): ?>
    <!-- Optional Linked B2B Employee Self Check-In Bar -->
    <div class="collapse <?= $isCheckedIn ? 'show' : '' ?> mb-3" id="mrSelfConsole">
      <div class="mr-card">
        <div class="row g-3 align-items-center">
          <div class="col-12 col-lg-7">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
              <div class="d-flex align-items-center gap-2">
                <span class="mr-avatar"><?= esc($empInitials ?: 'B2') ?></span>
                <div>
                  <div class="fw-bold text-dark"><?= esc($empName) ?> <span class="badge bg-light text-dark border"><?= esc($employee['employee_code']) ?></span></div>
                  <small class="text-muted">Branch: <?= esc($employee['branch_name'] ?? '—') ?></small>
                </div>
              </div>
              <span class="badge bg-light text-dark border px-2 py-1" id="mrNetBadge"><i class="mdi mdi-wifi text-success"></i> Online</span>
            </div>
            <div class="mr-status-banner <?= $isCheckedIn ? 'mr-status-on' : 'mr-status-off' ?> mb-2" id="mrTrackingBanner">
              <div class="d-flex align-items-center gap-2">
                <span class="mr-pulse <?= $isCheckedIn ? '' : 'd-none' ?>" id="mrPulseDot"></span>
                <div>
                  <div class="fw-bold small" id="mrBannerTitle"><?= $isCheckedIn ? 'Tracking is ON' : 'Tracking is OFF' ?></div>
                  <small id="mrBannerSub"><?= $isCheckedIn ? 'Checked in since ' . esc(date('h:i A', strtotime($activeAttendance['check_in_time']))) : 'Check in with consent to record your live route.' ?></small>
                </div>
              </div>
              <span class="badge bg-white text-dark border" id="mrQueueBadge">0 queued offline</span>
            </div>
            <div class="rounded-3 p-2 mb-2 <?= $isCheckedIn ? 'd-none' : '' ?>" id="mrConsentBox" style="background:#f8fafc;border:1px solid #cbd5e1;">
              <div class="form-check mb-0">
                <input class="form-check-input" type="checkbox" id="mrConsentCheck">
                <label class="form-check-label small text-dark" for="mrConsentCheck">
                  I consent to sharing my GPS location (30s / 25m) during duty hours between Check-In and Check-Out.
                </label>
              </div>
            </div>
            <div class="d-flex flex-wrap gap-2">
              <button type="button" class="btn hr-btnbg btn-sm <?= $isCheckedIn ? 'd-none' : '' ?>" id="mrBtnCheckIn">
                <i class="mdi mdi-login me-1"></i> Check In &amp; Start Tracking
              </button>
              <button type="button" class="btn btn-danger btn-sm <?= $isCheckedIn ? '' : 'd-none' ?>" id="mrBtnCheckOut">
                <i class="mdi mdi-logout me-1"></i> Check Out &amp; Stop Tracking
              </button>
              <button type="button" class="btn mr-btn-soft btn-sm d-none" id="mrBtnSyncNow">
                <i class="mdi mdi-cloud-upload"></i> Sync Offline
              </button>
              <span class="small text-muted align-self-center ms-1" id="mrStatusLog">Points synced: <strong id="mrSyncedCnt"><?= (int) $loggedPoints ?></strong></span>
            </div>
          </div>
          <div class="col-12 col-lg-5">
            <div id="mrMiniMap" class="mr-mini-map"></div>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>

  <!-- Summary KPIs -->
  <div class="row g-3 mb-3">
    <div class="col-6 col-md-3">
      <div class="dc-kpi-card" style="--dc-accent:#15803d;">
        <div class="dc-kpi-lbl">Active Checked-In</div>
        <div class="dc-kpi-val" id="dcSumActive">0</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="dc-kpi-card" style="--dc-accent:#04362b;">
        <div class="dc-kpi-lbl">Total Duty Logs</div>
        <div class="dc-kpi-val" id="dcSumSessions">0</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="dc-kpi-card" style="--dc-accent:#b45309;">
        <div class="dc-kpi-lbl">Client / Stop Visits</div>
        <div class="dc-kpi-val" id="dcSumStops">0</div>
      </div>
    </div>
    <div class="col-6 col-md-3">
      <div class="dc-kpi-card" style="--dc-accent:#4f46e5;">
        <div class="dc-kpi-lbl">Total Distance</div>
        <div class="dc-kpi-val" id="dcSumDist">0 km</div>
      </div>
    </div>
  </div>

  <!-- Filters + Table Card -->
  <div class="mr-card">
    <div class="row g-2 align-items-end mb-3 dc-filter-row">
      <div class="col-6 col-md-2">
        <label class="form-label small fw-bold text-muted mb-1">From Date</label>
        <input type="date" id="dcFromDate" class="form-control form-control-sm" value="<?= esc($defaultFromDate) ?>">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small fw-bold text-muted mb-1">To Date</label>
        <input type="date" id="dcToDate" class="form-control form-control-sm" value="<?= esc($defaultToDate) ?>">
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small fw-bold text-muted mb-1">B2B Branch</label>
        <select id="dcBranch" class="form-select form-select-sm" <?= !empty($branchLocked) ? 'disabled' : '' ?>>
          <?php if (empty($branchLocked)): ?><option value="0">All Branches</option><?php endif; ?>
          <?php foreach ($branches as $b): ?>
            <option value="<?= (int) $b['id'] ?>" <?= ((int) ($selectedBranch ?? 0) === (int) $b['id']) ? 'selected' : '' ?>><?= esc($b['name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small fw-bold text-muted mb-1">B2B Employee</label>
        <select id="dcEmployee" class="form-select form-select-sm">
          <option value="0">All Employees</option>
          <?php foreach ($employees as $e): ?>
            <option value="<?= (int) $e['id'] ?>"><?= esc($e['employee_code'] . ' — ' . trim(($e['first_name'] ?? '') . ' ' . ($e['last_name'] ?? ''))) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <label class="form-label small fw-bold text-muted mb-1">Status</label>
        <select id="dcStatus" class="form-select form-select-sm">
          <option value="">All Status</option>
          <option value="checked_in">Checked In (Active)</option>
          <option value="checked_out">Checked Out</option>
        </select>
      </div>
      <div class="col-6 col-md-2 d-flex gap-1">
        <input type="text" id="dcSearch" class="form-control form-control-sm" placeholder="Search staff / site...">
        <button type="button" id="dcResetBtn" class="btn mr-btn-soft btn-sm px-2" style="min-height:31px;" title="Reset Filters">
          <i class="mdi mdi-refresh"></i>
        </button>
      </div>
    </div>

    <div class="dc-table-wrap">
      <table class="table table-hover align-middle dc-table mb-0" data-no-action-menu="1">
        <thead>
          <tr>
            <th>Date</th>
            <th>B2B Employee</th>
            <th>Check-In Location &amp; Time</th>
            <th>Check-Out Location &amp; Time</th>
            <th>Client / Other Business Locations</th>
            <th>Distance &amp; Time</th>
            <th>Status</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody id="dcTableBody">
          <tr><td colspan="8" class="text-center py-4 text-muted">Loading check-in &amp; location records...</td></tr>
        </tbody>
      </table>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3 small text-muted" id="dcPager"></div>
  </div>
</div>

<!-- Client / Visit / Check-In & Check-Out Locations Modal -->
<div class="modal fade" id="dcLocModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" style="max-width:780px;width:calc(100% - 16px);">
    <div class="modal-content" style="border-radius:14px;overflow:hidden;">
      <div class="modal-header text-white" style="background:var(--hr-primary, #0b3d2e);">
        <h5 class="modal-title fw-bold mb-0" id="dcLocModalTitle">Check-In &amp; Client Visit Locations</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body" id="dcLocModalBody" style="max-height:74dvh;overflow-y:auto;"></div>
      <div class="modal-footer justify-content-between">
        <span class="small text-muted" id="dcLocFooterMeta"></span>
        <div class="d-flex gap-2">
          <?php if (!empty($canViewRoutes)): ?>
            <a href="#" id="dcLocMapLink" class="btn hr-btnbg btn-sm"><i class="mdi mdi-map-marker-path me-1"></i>View Route Map</a>
          <?php endif; ?>
          <button type="button" class="btn btn-light btn-sm border" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<?php if ($employee): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>
<script>
(function () {
  const token         = localStorage.getItem('token') || '';
  const csrfName      = '<?= csrf_token() ?>';
  const csrfHash      = '<?= csrf_hash() ?>';
  const canViewRoutes = <?= !empty($canViewRoutes) ? 'true' : 'false' ?>;
  const locModal      = new bootstrap.Modal(document.getElementById('dcLocModal'));

  let allRows  = [];
  let curPage  = 1;
  const perPg  = 10;
  const geoCache = {};

  function headers(json = false) {
    return {
      'Accept': 'application/json',
      ...(json ? { 'Content-Type': 'application/json' } : {}),
      ...(token ? { 'Authorization': 'Bearer ' + token } : {})
    };
  }

  function escHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
  }

  function fmtDate(d) {
    if (!d) return '—';
    const dt = new Date(d + 'T00:00:00');
    return isNaN(dt.getTime()) ? d : dt.toLocaleDateString('en-IN', { day: '2-digit', month: 'short', year: 'numeric' });
  }

  function fmtTime(dtStr) {
    if (!dtStr) return '—';
    const dt = new Date(String(dtStr).replace(' ', 'T'));
    return isNaN(dt.getTime()) ? dtStr : dt.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', hour12: true });
  }

  function fmtCoord(lat, lng) {
    if (lat === null || lat === undefined || lng === null || lng === undefined) return '';
    return `${Number(lat).toFixed(4)}, ${Number(lng).toFixed(4)}`;
  }

  function mapUrl(lat, lng) {
    return `https://www.google.com/maps?q=${encodeURIComponent(lat + ',' + lng)}`;
  }

  function renderPointCell(timeStr, addrStr, lat, lng, emptyLabel, placeDomId) {
    if (!timeStr && (lat === null || lat === undefined)) {
      return `<span class="text-muted small">${escHtml(emptyLabel)}</span>`;
    }
    const coords = fmtCoord(lat, lng);
    const placeLabel = addrStr || (coords ? 'Fetching location...' : '');
    const addr   = placeLabel ? `<div id="${placeDomId}" class="small fw-semibold text-dark text-truncate" style="max-width:225px;" title="${escHtml(placeLabel)}">${escHtml(placeLabel)}</div>` : '';
    const pin    = coords
      ? `<a href="${mapUrl(lat, lng)}" target="_blank" rel="noopener" class="dc-loc-link"><i class="mdi mdi-map-marker"></i> ${escHtml(coords)}</a>`
      : '<span class="text-muted small">No GPS pin</span>';
    return `
      <div class="fw-bold text-dark small">${escHtml(fmtTime(timeStr))}</div>
      ${addr}
      ${pin}`;
  }

  function renderTable() {
    const totalRows = allRows.length;
    const totalPgs  = Math.max(1, Math.ceil(totalRows / perPg));
    if (curPage > totalPgs) curPage = totalPgs;
    const startIdx  = (curPage - 1) * perPg;
    const pageRows  = allRows.slice(startIdx, startIdx + perPg);

    const tbody = document.getElementById('dcTableBody');
    if (!pageRows.length) {
      tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No B2B duty check-in or location records found for these filters.</td></tr>';
    } else {
      tbody.innerHTML = pageRows.map(r => {
        const isOn   = r.status === 'checked_in';
        const stops  = Array.isArray(r.stops) ? r.stops : [];
        const wps    = Array.isArray(r.waypoints) ? r.waypoints : [];

        // Check-Out cell: compact Live/Ping header + place name + map pin
        const coHtml = r.check_out_time
          ? renderPointCell(r.check_out_time, r.check_out_address, r.check_out_lat, r.check_out_lng, '—', `dcRowOut_${r.attendance_id}`)
          : `<div class="d-flex align-items-center gap-1 flex-wrap mb-1">
               <span class="badge bg-success-subtle text-success border border-success-subtle">Live on Duty</span>
               ${r.last_recorded_at ? `<small class="text-muted">${escHtml(fmtTime(r.last_recorded_at))}</small>` : ''}
             </div>` +
            (r.last_lat !== null
              ? `<div class="small fw-semibold text-dark text-truncate" style="max-width:190px;" id="dcRowOut_${r.attendance_id}" title="${escHtml(r.last_location || '')}">${escHtml(r.last_location || 'Fetching location...')}</div>
                 <a href="${mapUrl(r.last_lat, r.last_lng)}" target="_blank" rel="noopener" class="dc-loc-link"><i class="mdi mdi-crosshairs-gps"></i> ${escHtml(fmtCoord(r.last_lat, r.last_lng))}</a>`
              : '<small class="text-muted">Awaiting live GPS</small>');

        // Client / Business / Stop locations cell: ONE primary location + View button opening All Locations modal
        let primaryLocHtml = '<span class="text-muted small">Direct check-in/out</span>';
        let extraCount = 0;
        if (stops.length > 0) {
          const s0 = stops[0];
          const sTitle = s0.location_name ? s0.location_name : fmtCoord(s0.latitude, s0.longitude);
          primaryLocHtml = `
            <span class="dc-stop-chip text-truncate mb-0" style="max-width:170px;" title="${escHtml(sTitle)} (${s0.duration_minutes}m)">
              <i class="mdi mdi-store-marker-outline"></i> <span id="dcRowStop_${r.attendance_id}_0">${escHtml(sTitle)}</span> (${s0.duration_minutes}m)
            </span>`;
          extraCount = Math.max(0, stops.length - 1) + (r.company_name ? 1 : 0) + (r.work_location ? 1 : 0);
        } else if (r.company_name || r.work_location) {
          const label = r.company_name || r.work_location;
          primaryLocHtml = `<span class="dc-client-chip text-truncate mb-0" style="max-width:170px;" title="${escHtml(label)}"><i class="mdi mdi-domain"></i> ${escHtml(label)}</span>`;
          extraCount = wps.length;
        } else if (wps.length > 0) {
          const w0 = wps[0];
          const wTitle = w0.location_name ? w0.location_name : fmtCoord(w0.latitude, w0.longitude);
          primaryLocHtml = `<span class="dc-client-chip text-truncate mb-0" style="max-width:170px;" title="${escHtml(wTitle)}"><i class="mdi mdi-map-marker-outline"></i> ${escHtml(wTitle)}</span>`;
          extraCount = Math.max(0, wps.length - 1);
        }

        const totalLocCount = stops.length + wps.length + (r.check_in_lat !== null ? 1 : 0) + ((r.check_out_lat ?? r.last_lat) !== null ? 1 : 0);
        const viewBtnHtml = `<button type="button" class="dc-act-btn btn-dc-locs flex-shrink-0" data-att="${r.attendance_id}" title="View all ${totalLocCount} location(s)">View${extraCount > 0 ? ' (' + totalLocCount + ')' : ''}</button>`;
        const visitsHtml = `<div class="d-flex align-items-center justify-content-between gap-2">${primaryLocHtml}${viewBtnHtml}</div>`;

        const mapHref = `<?= base_url('/b2b/route-tracking') ?>?branch_id=${r.branch_id || 0}&employee_id=${r.employee_id}&date=${encodeURIComponent(r.date)}`;

        return `
          <tr>
            <td class="text-nowrap small fw-semibold">${escHtml(fmtDate(r.date))}</td>
            <td>
              <div class="d-flex align-items-center gap-1 flex-wrap">
                <span class="badge bg-light text-dark border">${escHtml(r.employee_code)}</span>
                <span class="fw-bold text-dark small">${escHtml(r.employee_name)}</span>
              </div>
              <div class="text-muted" style="font-size:11px;">
                ${escHtml(r.branch_name || '—')} · ${escHtml(r.mobile || '—')}
              </div>
            </td>
            <td>${renderPointCell(r.check_in_time, r.check_in_address, r.check_in_lat, r.check_in_lng, 'Not checked in', `dcRowIn_${r.attendance_id}`)}</td>
            <td>${coHtml}</td>
            <td style="max-width:260px;">${visitsHtml}</td>
            <td class="text-nowrap small">
              <div class="fw-bold text-dark">${Number(r.total_distance_km || 0).toFixed(2)} km</div>
              <div class="text-muted" style="font-size:11px;">Travel ${escHtml(r.travel_display || '0m')} · Stop ${escHtml(r.stop_display || '0m')}</div>
            </td>
            <td>
              <span class="dc-status-pill ${isOn ? 'dc-status-on' : 'dc-status-off'}">
                ${isOn ? '<span class="dc-dot"></span> Active On Duty' : 'Checked Out'}
              </span>
            </td>
            <td class="text-center text-nowrap" data-no-action-menu="1">
              <div class="d-inline-flex gap-1">
                <button type="button" class="dc-act-btn btn-dc-locs" data-att="${r.attendance_id}" title="View All Visit Locations">
                  <i class="mdi mdi-map-marker-multiple"></i> Locations
                </button>
                ${canViewRoutes ? `<a href="${mapHref}" class="dc-act-btn" title="View Route on Map"><i class="mdi mdi-map-outline"></i> Map</a>` : ''}
              </div>
            </td>
          </tr>`;
      }).join('');
    }

    const fromN = totalRows ? startIdx + 1 : 0;
    const toN   = Math.min(totalRows, startIdx + pageRows.length);
    let pgHtml  = '';
    for (let p = 1; p <= totalPgs; p++) {
      pgHtml += `<button type="button" class="btn btn-sm ${p === curPage ? 'hr-btnbg py-0 px-2' : 'btn-light border py-0 px-2'}" data-dc-pg="${p}">${p}</button>`;
    }
    document.getElementById('dcPager').innerHTML = `
      <span>Showing ${fromN}–${toN} of ${totalRows} duty log(s)</span>
      <div class="d-flex gap-1">${pgHtml}</div>`;
  }

  function loadDutyLogs() {
    const qs = new URLSearchParams({
      from_date:   document.getElementById('dcFromDate').value,
      to_date:     document.getElementById('dcToDate').value,
      branch_id:   document.getElementById('dcBranch').value || '0',
      employee_id: document.getElementById('dcEmployee').value || '0',
      status:      document.getElementById('dcStatus').value || '',
      search:      document.getElementById('dcSearch').value.trim(),
    }).toString();

    fetch(`<?= base_url('api/b2b/tracking/duty-logs') ?>?${qs}`, { headers: headers(false), credentials: 'same-origin' })
      .then(r => r.json())
      .then(res => {
        if (!res.status) {
          document.getElementById('dcTableBody').innerHTML = `<tr><td colspan="8" class="text-center py-4 text-danger">${escHtml(res.message || 'Failed to load data.')}</td></tr>`;
          return;
        }
        const sum = res.summary || {};
        document.getElementById('dcSumActive').textContent   = sum.active_count ?? 0;
        document.getElementById('dcSumSessions').textContent = sum.total_sessions ?? 0;
        document.getElementById('dcSumStops').textContent    = sum.total_stops ?? 0;
        document.getElementById('dcSumDist').textContent     = `${Number(sum.total_distance_km || 0).toFixed(2)} km`;

        allRows = Array.isArray(res.data) ? res.data : [];
        curPage = 1;
        renderTable();
      })
      .catch(() => {
        document.getElementById('dcTableBody').innerHTML = '<tr><td colspan="8" class="text-center py-4 text-danger">Network error loading duty logs.</td></tr>';
      });
  }

  async function resolvePlaceName(elId, lat, lng, fallbackText) {
    const el = document.getElementById(elId);
    if (!el || lat === null || lng === null) return;
    if (fallbackText) { el.textContent = fallbackText; return; }
    const key = `${Number(lat).toFixed(4)},${Number(lng).toFixed(4)}`;
    if (geoCache[key]) { el.textContent = geoCache[key]; return; }
    try {
      const resp = await fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`);
      const json = await resp.json();
      const addr = json?.address || {};
      const parts = [];
      ['amenity', 'shop', 'office', 'building', 'industrial', 'commercial', 'road', 'neighbourhood', 'suburb', 'residential', 'village', 'town', 'city', 'state_district', 'county'].forEach(f => {
        const v = String(addr[f] || '').trim();
        if (v && !parts.some(p => p.toLowerCase() === v.toLowerCase() || p.toLowerCase().includes(v.toLowerCase())) && parts.length < 3) {
          parts.push(v);
        }
      });
      const label = parts.join(', ') || String(json?.display_name || '').split(',').slice(0, 3).map(s => s.trim()).filter(Boolean).join(', ');
      if (label) {
        geoCache[key] = label;
        el.textContent = label;
      }
    } catch (e) {}
  }

  function openLocationsModal(attId) {
    const r = allRows.find(x => Number(x.attendance_id) === Number(attId));
    if (!r) return;

    document.getElementById('dcLocModalTitle').textContent = `${r.employee_code} — ${r.employee_name} (${fmtDate(r.date)})`;
    document.getElementById('dcLocFooterMeta').textContent = `Branch: ${r.branch_name || '—'} · Distance: ${Number(r.total_distance_km || 0).toFixed(2)} km`;
    const mapBtn = document.getElementById('dcLocMapLink');
    if (mapBtn) mapBtn.href = `<?= base_url('/b2b/route-tracking') ?>?branch_id=${r.branch_id || 0}&employee_id=${r.employee_id}&date=${encodeURIComponent(r.date)}`;

    const stops = Array.isArray(r.stops) ? r.stops : [];
    const wps   = Array.isArray(r.waypoints) ? r.waypoints : [];

    const checkInCard = `
      <div class="p-3 rounded-3 border bg-light h-100">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="badge bg-success">Check-In Location</span>
          <span class="small fw-bold">${escHtml(fmtTime(r.check_in_time))}</span>
        </div>
        <div class="small text-dark fw-medium mb-1" id="dcGeoIn">${escHtml(r.check_in_address || (r.check_in_lat !== null ? 'Resolving area name...' : 'No location logged'))}</div>
        ${r.check_in_lat !== null ? `<a href="${mapUrl(r.check_in_lat, r.check_in_lng)}" target="_blank" rel="noopener" class="dc-loc-link"><i class="mdi mdi-map-marker"></i> ${escHtml(fmtCoord(r.check_in_lat, r.check_in_lng))} (Open Map)</a>` : ''}
      </div>`;

    const outLat = r.check_out_lat !== null ? r.check_out_lat : r.last_lat;
    const outLng = r.check_out_lng !== null ? r.check_out_lng : r.last_lng;
    const outTime = r.check_out_time || r.last_recorded_at;
    const outLabel = r.check_out_time ? 'Check-Out Location' : 'Current / Last Live Location';
    const outAddr  = r.check_out_address || r.last_location || '';
    const checkOutCard = `
      <div class="p-3 rounded-3 border bg-light h-100">
        <div class="d-flex justify-content-between align-items-center mb-1">
          <span class="badge ${r.check_out_time ? 'bg-danger' : 'bg-primary'}">${escHtml(outLabel)}</span>
          <span class="small fw-bold">${escHtml(fmtTime(outTime))}</span>
        </div>
        <div class="small text-dark fw-medium mb-1" id="dcGeoOut">${escHtml(outAddr || (outLat !== null ? 'Resolving area name...' : 'Not checked out yet'))}</div>
        ${outLat !== null ? `<a href="${mapUrl(outLat, outLng)}" target="_blank" rel="noopener" class="dc-loc-link"><i class="mdi mdi-map-marker"></i> ${escHtml(fmtCoord(outLat, outLng))} (Open Map)</a>` : ''}
      </div>`;

    const visitRows = stops.map((s, idx) => ({
      idx: idx + 1,
      type: 'Client / Stop (>10m)',
      badge: 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
      time: `${fmtTime(s.arrival_time)} – ${fmtTime(s.departure_time)}`,
      dur: `${s.duration_minutes} min`,
      locName: s.location_name || '',
      lat: s.latitude,
      lng: s.longitude
    }));

    wps.forEach((w, idx) => {
      visitRows.push({
        idx: stops.length + idx + 1,
        type: 'Other Visit Point',
        badge: 'bg-light text-dark border',
        time: fmtTime(w.recorded_at),
        dur: w.speed ? `${w.speed} m/s` : 'Waypoint',
        locName: w.location_name || '',
        lat: w.latitude,
        lng: w.longitude
      });
    });

    document.getElementById('dcLocModalBody').innerHTML = `
      ${(r.company_name || r.work_location) ? `
        <div class="p-2 px-3 rounded border mb-3 small" style="background:#ecfdf5;border-color:#a7f3d0 !important;">
          ${r.company_name ? `<span class="me-3"><strong>Assigned Client / Business:</strong> ${escHtml(r.company_name)}</span>` : ''}
          ${r.work_location ? `<span><strong>Work Site:</strong> ${escHtml(r.work_location)}</span>` : ''}
        </div>` : ''}
      <div class="row g-2 mb-3">
        <div class="col-12 col-md-6">${checkInCard}</div>
        <div class="col-12 col-md-6">${checkOutCard}</div>
      </div>
      <h6 class="fw-bold small mb-2">Other Business / Client Stop Locations &amp; Route Points (${visitRows.length})</h6>
      ${visitRows.length ? `
        <div class="table-responsive border rounded">
          <table class="table table-sm align-middle mb-0 small" data-no-action-menu="1">
            <thead class="table-light">
              <tr><th>#</th><th>Location Type</th><th>Time</th><th>Duration / Info</th><th>Location Name</th><th>Map Pin</th></tr>
            </thead>
            <tbody>
              ${visitRows.map((v, i) => `
                <tr>
                  <td>${i + 1}</td>
                  <td><span class="badge ${v.badge}">${escHtml(v.type)}</span></td>
                  <td class="text-nowrap">${escHtml(v.time)}</td>
                  <td class="text-nowrap">${escHtml(v.dur)}</td>
                  <td id="dcGeoV_${i}" class="fw-medium text-dark">${escHtml(v.locName || 'Resolving area...')}</td>
                  <td class="text-nowrap"><a href="${mapUrl(v.lat, v.lng)}" target="_blank" rel="noopener" class="dc-loc-link"><i class="mdi mdi-open-in-new"></i> ${escHtml(fmtCoord(v.lat, v.lng))}</a></td>
                </tr>`).join('')}
            </tbody>
          </table>
        </div>` : '<div class="text-muted small py-2">No intermediate stops or waypoints logged for this session.</div>'}
    `;

    locModal.show();

    if (r.check_in_lat !== null && !r.check_in_address) resolvePlaceName('dcGeoIn', r.check_in_lat, r.check_in_lng, '');
    if (outLat !== null && !outAddr) resolvePlaceName('dcGeoOut', outLat, outLng, '');
    let delayIdx = 0;
    visitRows.forEach((v, i) => {
      if (!v.locName) {
        setTimeout(() => resolvePlaceName(`dcGeoV_${i}`, v.lat, v.lng, ''), delayIdx * 280);
        delayIdx++;
      }
    });
  }

  document.addEventListener('click', e => {
    const locBtn = e.target.closest('.btn-dc-locs');
    if (locBtn) { openLocationsModal(locBtn.dataset.att); return; }
    const pgBtn = e.target.closest('[data-dc-pg]');
    if (pgBtn) { curPage = parseInt(pgBtn.dataset.dcPg, 10) || 1; renderTable(); }
  });

  ['dcFromDate', 'dcToDate', 'dcBranch', 'dcEmployee', 'dcStatus'].forEach(id => {
    document.getElementById(id)?.addEventListener('change', loadDutyLogs);
  });
  let sTimer = null;
  document.getElementById('dcSearch')?.addEventListener('input', () => { clearTimeout(sTimer); sTimer = setTimeout(loadDutyLogs, 280); });
  document.getElementById('dcResetBtn')?.addEventListener('click', () => {
    document.getElementById('dcFromDate').value = '<?= esc($defaultFromDate) ?>';
    document.getElementById('dcToDate').value   = '<?= esc($defaultToDate) ?>';
    if (!<?= !empty($branchLocked) ? 'true' : 'false' ?>) document.getElementById('dcBranch').value = '0';
    document.getElementById('dcEmployee').value = '0';
    document.getElementById('dcStatus').value   = '';
    document.getElementById('dcSearch').value   = '';
    ['dcBranch', 'dcEmployee', 'dcStatus'].forEach(id => {
      const el = document.getElementById(id);
      if (el && typeof el._korviaRefreshSelect === 'function') el._korviaRefreshSelect();
    });
    loadDutyLogs();
  });

  if (typeof window.enhanceKorviaSelect === 'function') window.enhanceKorviaSelect('.dc-filter-row select');
  loadDutyLogs();

  <?php if ($employee): ?>
  // Linked B2B Employee Self Check-In Controller
  const empId = <?= (int) $empId ?>;
  const qKey  = `b2b_loc_queue_${empId}`;
  let trackingOn = <?= $isCheckedIn ? 'true' : 'false' ?>;
  let watchId = null, timerId = null, lastSavedPt = null, latestPos = null, batteryPct = null, syncing = false;
  let miniMap = null, selfMarker = null, trailCoords = [], trailLine = null;

  function initMiniMap() {
    const el = document.getElementById('mrMiniMap');
    if (!el || typeof L === 'undefined' || miniMap) return;
    miniMap = L.map(el).setView([21.1702, 72.8311], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap' }).addTo(miniMap);
    trailLine = L.polyline([], { color: '#0b6e4f', weight: 4 }).addTo(miniMap);
  }
  function updateMiniMap(lat, lng) {
    initMiniMap();
    if (!miniMap || !lat || !lng) return;
    const pos = [Number(lat), Number(lng)];
    trailCoords.push(pos);
    if (trailLine) trailLine.setLatLngs(trailCoords);
    if (!selfMarker) {
      selfMarker = L.circleMarker(pos, { radius: 8, fillColor: '#0b6e4f', color: '#fff', weight: 2, fillOpacity: 1 }).addTo(miniMap);
    } else selfMarker.setLatLng(pos);
    miniMap.setView(pos, 15);
  }
  function haversineMeters(a1, o1, a2, o2) {
    const R = 6371000, r = d => d * Math.PI / 180;
    const x = Math.sin(r(a2 - a1) / 2) ** 2 + Math.cos(r(a1)) * Math.cos(r(a2)) * Math.sin(r(o2 - o1) / 2) ** 2;
    return R * (2 * Math.asin(Math.sqrt(x)));
  }
  function getQueue() { try { return JSON.parse(localStorage.getItem(qKey) || '[]'); } catch { return []; } }
  function saveQueue(arr) {
    localStorage.setItem(qKey, JSON.stringify(arr));
    const b = document.getElementById('mrQueueBadge');
    if (b) b.textContent = `${arr.length} queued offline`;
    document.getElementById('mrBtnSyncNow')?.classList.toggle('d-none', arr.length === 0 || !trackingOn);
  }
  if (navigator.getBattery) navigator.getBattery().then(b => { batteryPct = Math.round((b.level || 0) * 100); }).catch(() => {});
  function formatMySqlNow(ms) {
    const d = new Date(ms || Date.now()), p = n => String(n).padStart(2, '0');
    return `${d.getFullYear()}-${p(d.getMonth() + 1)}-${p(d.getDate())} ${p(d.getHours())}:${p(d.getMinutes())}:${p(d.getSeconds())}`;
  }
  function enqueuePoint(pos) {
    if (!trackingOn || !pos?.coords) return;
    const acc = Number(pos.coords.accuracy || 999);
    if (acc > 50) return;
    updateMiniMap(pos.coords.latitude, pos.coords.longitude);
    const nowMs = Date.now();
    if (lastSavedPt && (nowMs - lastSavedPt.ts) / 1000 < 30 && haversineMeters(lastSavedPt.lat, lastSavedPt.lng, pos.coords.latitude, pos.coords.longitude) <= 25) return;
    const pt = { latitude: pos.coords.latitude, longitude: pos.coords.longitude, accuracy: Math.round(acc * 100) / 100, speed: Math.round(Number(pos.coords.speed || 0) * 100) / 100, battery: batteryPct, recorded_at: formatMySqlNow(nowMs) };
    lastSavedPt = { lat: pt.latitude, lng: pt.longitude, ts: nowMs };
    const q = getQueue(); q.push(pt); saveQueue(q); flushQueue();
  }
  function flushQueue() {
    if (!trackingOn || syncing || !navigator.onLine) return;
    const q = getQueue(); if (!q.length) return;
    syncing = true;
    const batch = q.slice(0, 50);
    fetch('<?= base_url('api/b2b/tracking/location') ?>', { method: 'POST', headers: headers(true), credentials: 'same-origin', body: JSON.stringify({ points: batch, [csrfName]: csrfHash }) })
      .then(async r => ({ ok: r.ok, status: r.status, data: await r.json() }))
      .then(({ ok, status, data }) => {
        syncing = false;
        if (ok && data.status) {
          saveQueue(getQueue().slice(batch.length));
          const el = document.getElementById('mrSyncedCnt');
          if (el) el.textContent = String((parseInt(el.textContent || '0', 10) || 0) + (data.inserted || 0));
          loadDutyLogs();
        } else if (status === 409) stopTrackingClient();
      }).catch(() => { syncing = false; });
  }
  function startTrackingClient() {
    trackingOn = true;
    document.getElementById('mrTrackingBanner').className = 'mr-status-banner mr-status-on mb-2';
    document.getElementById('mrPulseDot').classList.remove('d-none');
    document.getElementById('mrBannerTitle').textContent = 'Tracking is ON';
    document.getElementById('mrConsentBox').classList.add('d-none');
    document.getElementById('mrBtnCheckIn').classList.add('d-none');
    document.getElementById('mrBtnCheckOut').classList.remove('d-none');
    if (navigator.geolocation) {
      if (watchId !== null) navigator.geolocation.clearWatch(watchId);
      watchId = navigator.geolocation.watchPosition(p => { latestPos = p; enqueuePoint(p); }, () => {}, { enableHighAccuracy: true, maximumAge: 10000, timeout: 15000 });
    }
    if (timerId) clearInterval(timerId);
    timerId = setInterval(() => { if (trackingOn) { if (latestPos) enqueuePoint(latestPos); flushQueue(); } }, 30000);
  }
  function stopTrackingClient() {
    trackingOn = false;
    if (watchId !== null && navigator.geolocation) { navigator.geolocation.clearWatch(watchId); watchId = null; }
    if (timerId) { clearInterval(timerId); timerId = null; }
    document.getElementById('mrTrackingBanner').className = 'mr-status-banner mr-status-off mb-2';
    document.getElementById('mrPulseDot').classList.add('d-none');
    document.getElementById('mrBannerTitle').textContent = 'Tracking is OFF';
    document.getElementById('mrBtnCheckOut').classList.add('d-none');
    document.getElementById('mrBtnCheckIn').classList.remove('d-none');
    document.getElementById('mrConsentBox').classList.remove('d-none');
  }
  document.getElementById('mrBtnCheckIn')?.addEventListener('click', function () {
    if (!document.getElementById('mrConsentCheck').checked) { Swal.fire('Consent Required', 'Please check tracking consent first.', 'warning'); return; }
    const btn = this; btn.disabled = true;
    navigator.geolocation?.getCurrentPosition(pos => {
      latestPos = pos; updateMiniMap(pos.coords.latitude, pos.coords.longitude);
      fetch('<?= base_url('api/b2b/tracking/check-in') ?>', {
        method: 'POST', headers: headers(true), credentials: 'same-origin',
        body: JSON.stringify({ consent_given: true, location_permission: 'granted', latitude: pos.coords.latitude, longitude: pos.coords.longitude, accuracy: pos.coords.accuracy, speed: pos.coords.speed || 0, battery: batteryPct, [csrfName]: csrfHash })
      }).then(async r => ({ ok: r.ok, data: await r.json() })).then(({ ok, data }) => {
        btn.disabled = false;
        if (!ok || !data.status) { Swal.fire('Error', data.message || 'Check-in failed.', 'error'); return; }
        startTrackingClient(); loadDutyLogs();
        Swal.fire({ icon: 'success', title: 'Tracking is ON', text: data.message, timer: 1400, showConfirmButton: false });
      }).catch(() => { btn.disabled = false; });
    }, err => { btn.disabled = false; Swal.fire('GPS Required', err.message, 'warning'); }, { enableHighAccuracy: true, timeout: 15000 });
  });
  document.getElementById('mrBtnCheckOut')?.addEventListener('click', function () {
    const btn = this; btn.disabled = true;
    const sendOut = (lat, lng, acc) => fetch('<?= base_url('api/b2b/tracking/check-out') ?>', {
      method: 'POST', headers: headers(true), credentials: 'same-origin',
      body: JSON.stringify({ latitude: lat, longitude: lng, accuracy: acc, battery: batteryPct, points: getQueue(), [csrfName]: csrfHash })
    }).then(r => r.json()).then(d => {
      btn.disabled = false;
      if (!d.status) { Swal.fire('Error', d.message || 'Check-out failed.', 'error'); return; }
      saveQueue([]); stopTrackingClient(); loadDutyLogs();
      Swal.fire({ icon: 'success', title: 'Checked Out', text: d.message, timer: 1400, showConfirmButton: false });
    }).catch(() => { btn.disabled = false; });
    if (navigator.geolocation) navigator.geolocation.getCurrentPosition(p => sendOut(p.coords.latitude, p.coords.longitude, p.coords.accuracy), () => sendOut(null, null, null), { enableHighAccuracy: true, timeout: 8000 });
    else sendOut(null, null, null);
  });
  document.getElementById('mrBtnSyncNow')?.addEventListener('click', flushQueue);
  document.getElementById('mrSelfConsole')?.addEventListener('shown.bs.collapse', () => { initMiniMap(); if (miniMap) miniMap.invalidateSize(); });
  if (trackingOn) { initMiniMap(); startTrackingClient(); }
  <?php endif; ?>
})();
</script>
<?= $this->endSection(); ?>
