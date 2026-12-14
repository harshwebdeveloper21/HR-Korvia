<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<style>
  .rt-page { font-family: "Manrope", "Poppins", sans-serif; color: #1e293b; overflow-x: clip; }
  .rt-card {
    background: #ffffff;
    border: 1px solid #e6ecf2;
    border-radius: 14px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.035);
    padding: 16px 18px;
  }
  .rt-tabs-bar {
    display: inline-flex;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 999px;
    gap: 4px;
  }
  .rt-tab-btn {
    border: 0;
    background: transparent;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 16px;
    border-radius: 999px;
    cursor: pointer;
    transition: all 0.15s ease;
  }
  .rt-tab-btn.active {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .rt-btn-soft {
    background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0f3d2e) !important;
    border: 1px solid rgba(var(--hr-primary-rgb, 15, 61, 46), 0.24) !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    font-size: 12.5px !important;
    padding: 6px 12px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    text-decoration: none !important;
  }
  .rt-btn-soft:hover {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .rt-kpi-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-top: 3px solid var(--rt-kpi-accent, var(--hr-primary, #0b3d2e));
    border-radius: 12px;
    padding: 13px 15px;
    height: 100%;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
  }
  .rt-kpi-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
  }
  .rt-kpi-label {
    font-size: 10.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
  }
  .rt-kpi-val {
    font-size: 19px;
    font-weight: 700;
    color: #0f172a;
    margin-top: 3px;
  }
  .rt-map-box {
    width: 100%;
    height: 430px;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    background: #f1f5f9;
    overflow: hidden;
  }
  .rt-replay-bar {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 14px;
  }
  .rt-table thead th {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
    border-color: var(--hr-primary, #0b3d2e) !important;
  }
  .rt-pill {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
  }
  .rt-pill-green { background: #dcfce7; color: #15803d; }
  .rt-pill-amber { background: #fef3c7; color: #b45309; }
  .rt-pill-blue  { background: #dbeafe; color: #1d4ed8; }
  .rt-pill-red   { background: #fee2e2; color: #b91c1c; }
  .rt-page .hr-select-menu { z-index: 10050 !important; }
  @media (max-width: 767.98px) {
    .rt-map-box { height: 320px; }
  }
</style>

<div class="rt-page b2b-page">
  <!-- Header -->
  <div class="rt-card mb-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <h4 class="fw-bold mb-1 text-dark">
        <i class="mdi mdi-map-marker-path me-2" style="color: var(--hr-primary, #0b3d2e);"></i>B2B Employee Route Tracking
      </h4>
      <p class="text-muted small mb-0">Inspect field routes, check-in/out pins, stops (&gt;10 min), replay movement, and monitor live active staff.</p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <div class="rt-tabs-bar" role="tablist">
        <button type="button" class="rt-tab-btn active" data-rt-tab="history">Route History &amp; Replay</button>
        <button type="button" class="rt-tab-btn" data-rt-tab="live">
          <i class="mdi mdi-radar me-1"></i>Live View
        </button>
      </div>
      <?php if (b2b_can('b2b.duty')): ?>
        <a href="<?= base_url('/b2b/my-route') ?>" class="btn rt-btn-soft">
          <i class="mdi mdi-crosshairs-gps"></i> My Duty Tracker
        </a>
      <?php endif; ?>
    </div>
  </div>

  <?php if (empty($mapsApiKey)): ?>
    <div class="alert alert-info d-flex align-items-center justify-content-between gap-2 mb-3 py-2">
      <div class="small">
        <i class="mdi mdi-map-check-outline me-1"></i>
        <strong>Map Mode:</strong> Running on OpenStreetMap preview (no API key required for testing). Set <code>GOOGLE_MAPS_API_KEY</code> in <code>.env</code> anytime to switch to Google Maps.
      </div>
    </div>
  <?php endif; ?>

  <!-- TAB 1: ROUTE HISTORY & REPLAY -->
  <div id="rtHistoryPane">
    <!-- Filters Card -->
    <div class="rt-card mb-3">
      <div class="row g-2 align-items-end">
        <div class="col-12 col-md-3">
          <label class="form-label small fw-bold text-muted mb-1">B2B Branch</label>
          <select id="rtBranchFilter" class="form-select form-select-sm" autocomplete="off" <?= !empty($branchLocked) ? 'disabled' : '' ?>>
            <?php if (empty($branchLocked)): ?>
              <option value="0" <?= ((int) $selectedBranch === 0) ? 'selected' : '' ?>>All Branches</option>
            <?php endif; ?>
            <?php foreach ($branches as $b): ?>
              <option value="<?= (int) $b['id'] ?>" <?= ((int) $selectedBranch === (int) $b['id']) ? 'selected' : '' ?>>
                <?= esc($b['name']) ?><?= !empty($b['code']) ? ' (' . esc($b['code']) . ')' : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12 col-md-4">
          <label class="form-label small fw-bold text-muted mb-1">B2B Employee</label>
          <select id="rtEmployeeFilter" class="form-select form-select-sm" autocomplete="off">
            <option value="0" id="rtEmpEmptyOpt" <?= !empty($employees) ? 'hidden' : '' ?>>
              <?= empty($employees) ? 'No B2B employees available' : 'No B2B employees in this branch' ?>
            </option>
            <?php foreach ($employees as $e): ?>
              <?php $eName = trim(($e['first_name'] ?? '') . ' ' . ($e['last_name'] ?? '')); ?>
              <option value="<?= (int) $e['id'] ?>" data-branch="<?= (int) ($e['branch_id'] ?? 0) ?>" <?= ((int) $selectedEmpId === (int) $e['id']) ? 'selected' : '' ?>>
                <?= esc($eName) ?> (<?= esc($e['employee_code']) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-12 col-md-5">
          <label class="form-label small fw-bold text-muted mb-1">Date</label>
          <div class="d-flex gap-1">
            <button type="button" class="btn rt-btn-soft" id="rtPrevDayBtn" title="Previous Day">
              <i class="mdi mdi-chevron-left"></i> Prev
            </button>
            <input type="date" id="rtDateInput" class="form-control form-control-sm" value="<?= esc($selectedDate) ?>">
            <button type="button" class="btn rt-btn-soft" id="rtNextDayBtn" title="Next Day">
              Next <i class="mdi mdi-chevron-right"></i>
            </button>
            <button type="button" class="btn hr-btnbg btn-sm" id="rtLoadBtn">Load</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Dynamic Status Banners -->
    <div id="rtAlertArea" class="mb-3"></div>

    <!-- 6 Summary Cards -->
    <div class="row g-2 mb-3">
      <div class="col-6 col-md-4 col-xl-2">
        <div class="rt-kpi-card" style="--rt-kpi-accent:#16a34a;">
          <div>
            <div class="rt-kpi-label">Check-In</div>
            <div class="rt-kpi-val" id="rtSumCheckIn">—</div>
          </div>
          <span class="rt-kpi-icon" style="background:#dcfce7;color:#15803d;"><i class="mdi mdi-login"></i></span>
        </div>
      </div>
      <div class="col-6 col-md-4 col-xl-2">
        <div class="rt-kpi-card" style="--rt-kpi-accent:#dc2626;">
          <div>
            <div class="rt-kpi-label">Check-Out</div>
            <div class="rt-kpi-val" id="rtSumCheckOut">—</div>
          </div>
          <span class="rt-kpi-icon" style="background:#fee2e2;color:#b91c1c;"><i class="mdi mdi-logout"></i></span>
        </div>
      </div>
      <div class="col-6 col-md-4 col-xl-2">
        <div class="rt-kpi-card" style="--rt-kpi-accent:#0b6e4f;">
          <div>
            <div class="rt-kpi-label">Total Distance</div>
            <div class="rt-kpi-val text-success" id="rtSumDist">0 km</div>
          </div>
          <span class="rt-kpi-icon" style="background:#d1fae5;color:#065f46;"><i class="mdi mdi-map-marker-distance"></i></span>
        </div>
      </div>
      <div class="col-6 col-md-4 col-xl-2">
        <div class="rt-kpi-card" style="--rt-kpi-accent:#2563eb;">
          <div>
            <div class="rt-kpi-label">Travel Time</div>
            <div class="rt-kpi-val text-primary" id="rtSumTravel">0m</div>
          </div>
          <span class="rt-kpi-icon" style="background:#dbeafe;color:#1d4ed8;"><i class="mdi mdi-navigation-variant-outline"></i></span>
        </div>
      </div>
      <div class="col-6 col-md-4 col-xl-2">
        <div class="rt-kpi-card" style="--rt-kpi-accent:#d97706;">
          <div>
            <div class="rt-kpi-label">Stop Time</div>
            <div class="rt-kpi-val text-warning" id="rtSumStopTime">0m</div>
          </div>
          <span class="rt-kpi-icon" style="background:#fef3c7;color:#b45309;"><i class="mdi mdi-timer-pause-outline"></i></span>
        </div>
      </div>
      <div class="col-6 col-md-4 col-xl-2">
        <div class="rt-kpi-card" style="--rt-kpi-accent:#ea580c;">
          <div>
            <div class="rt-kpi-label">Stops (&gt;10m)</div>
            <div class="rt-kpi-val text-danger" id="rtSumStops">0</div>
          </div>
          <span class="rt-kpi-icon" style="background:#ffedd5;color:#c2410c;"><i class="mdi mdi-pause-circle-outline"></i></span>
        </div>
      </div>
    </div>

    <!-- Google Map + Replay Controls -->
    <div class="rt-card mb-3" id="rtMapSection">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <div>
          <h6 class="fw-bold mb-0">Route Map &amp; Replay</h6>
          <small class="text-muted">Green: Check-In &bull; Red: Check-Out &bull; Amber: Stop &gt; 10 min &bull; Click any route point for details</small>
        </div>
        <div class="d-flex align-items-center gap-2 small">
          <span class="rt-pill rt-pill-green">Check-In</span>
          <span class="rt-pill rt-pill-red">Check-Out</span>
          <span class="rt-pill rt-pill-amber">Stop &gt;10m</span>
        </div>
      </div>

      <div id="rtMap" class="rt-map-box mb-3 d-flex align-items-center justify-content-center text-muted">
        <span>Loading map...</span>
      </div>

      <!-- Route Replay Bar -->
      <div class="rt-replay-bar d-flex flex-wrap align-items-center gap-3">
        <div class="d-flex align-items-center gap-1">
          <button type="button" class="btn hr-btnbg btn-sm" id="rtReplayPlayBtn" disabled>
            <i class="mdi mdi-play"></i> Play
          </button>
          <button type="button" class="btn rt-btn-soft btn-sm" id="rtReplayPauseBtn" disabled>
            <i class="mdi mdi-pause"></i> Pause
          </button>
          <button type="button" class="btn rt-btn-soft btn-sm" id="rtReplayResetBtn" disabled>
            <i class="mdi mdi-restart"></i>
          </button>
        </div>

        <div class="flex-grow-1" style="min-width:160px;">
          <input type="range" class="form-range mb-0" id="rtReplaySlider" min="0" max="0" value="0" disabled>
        </div>

        <div class="d-flex align-items-center gap-2">
          <label class="small fw-semibold text-muted mb-0">Speed:</label>
          <select id="rtReplaySpeed" class="form-select form-select-sm" style="width:90px;">
            <option value="1">1x</option>
            <option value="2" selected>2x</option>
            <option value="5">5x</option>
            <option value="10">10x</option>
          </select>
        </div>

        <div class="small fw-semibold text-dark" id="rtReplayReadout">Ready</div>
      </div>
    </div>

    <!-- Timeline Table -->
    <div class="rt-card mb-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
          <h6 class="fw-bold mb-0">Route Timeline</h6>
          <small class="text-muted">Chronological moving and stop segments for selected date</small>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-hover align-middle rt-table mb-0">
          <thead>
            <tr>
              <th>Time</th>
              <th>Place / Coordinates</th>
              <th>Activity</th>
              <th>Duration</th>
            </tr>
          </thead>
          <tbody id="rtTimelineBody">
            <tr><td colspan="4" class="text-center py-3 text-muted">Select an employee and date to view timeline.</td></tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Date-Wise Report Table + Export -->
    <div class="rt-card">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h6 class="fw-bold mb-0">Date-Wise Route Report</h6>
          <small class="text-muted">Click "View route" on any day to inspect its path on the map</small>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
          <input type="date" id="rtRepFrom" class="form-control form-control-sm" value="<?= esc(date('Y-m-01', strtotime($selectedDate))) ?>" style="width:auto;">
          <input type="date" id="rtRepTo" class="form-control form-control-sm" value="<?= esc(date('Y-m-t', strtotime($selectedDate))) ?>" style="width:auto;">
          <button type="button" class="btn rt-btn-soft btn-sm" id="rtRepLoadBtn">Filter</button>
          <a href="#" id="rtExportExcelBtn" class="btn rt-btn-soft btn-sm">
            <i class="mdi mdi-file-excel text-success"></i> Export Excel
          </a>
          <a href="#" id="rtExportPdfBtn" class="btn hr-btnbg btn-sm">
            <i class="mdi mdi-file-pdf-box"></i> Export PDF
          </a>
        </div>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle rt-table mb-0">
          <thead>
            <tr>
              <th>Date</th>
              <th>Employee</th>
              <th>B2B Branch</th>
              <th>Check-In</th>
              <th>Check-Out</th>
              <th>Hours</th>
              <th>Distance</th>
              <th>Stops</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="rtReportBody">
            <tr><td colspan="9" class="text-center py-3 text-muted">Loading report...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- TAB 2: LIVE VIEW (Auto-refreshes every 30s) -->
  <div id="rtLivePane" class="d-none">
    <div class="rt-card mb-3">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h6 class="fw-bold mb-0">Live Checked-In B2B Employees</h6>
          <small class="text-muted">Auto-refreshes every 30 seconds &bull; Last updated: <span id="rtLiveLastRefresh">—</span></small>
        </div>
        <div class="d-flex align-items-center gap-2">
          <span class="rt-pill rt-pill-green" id="rtLiveCountBadge">0 Online</span>
          <button type="button" class="btn hr-btnbg btn-sm" id="rtLiveRefreshBtn">
            <i class="mdi mdi-refresh"></i> Refresh Now
          </button>
        </div>
      </div>

      <div id="rtLiveMap" class="rt-map-box mb-3 d-flex align-items-center justify-content-center text-muted">
        <span>Loading live map...</span>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle rt-table mb-0">
          <thead>
            <tr>
              <th>Employee</th>
              <th>B2B Branch</th>
              <th>Check-In</th>
              <th>Last Update</th>
              <th>Speed</th>
              <th>Battery</th>
              <th>GPS Status</th>
            </tr>
          </thead>
          <tbody id="rtLiveBody">
            <tr><td colspan="7" class="text-center py-3 text-muted">Loading live checked-in employees...</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<?php if (!empty($mapsApiKey)): ?>
<script src="https://maps.googleapis.com/maps/api/js?key=<?= esc($mapsApiKey) ?>&libraries=geometry"></script>
<?php else: ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<?php endif; ?>
<script>
(function () {
  const token      = localStorage.getItem('token') || '';
  const hasMapsKey = <?= !empty($mapsApiKey) ? 'true' : 'false' ?>;

  let routeMap     = null;
  let liveMap      = null;
  let leafletRoute = null;
  let leafletLive  = null;
  let leafletLayer = null;
  let leafletLiveLayer = null;
  let geocoder     = null;
  let mapOverlays  = [];
  let liveOverlays = [];
  let activePoints = [];
  let replayMarker = null;
  let replayTrail  = null;
  let replayTimer  = null;
  let replayIdx    = 0;
  let liveTimer    = null;
  const geocodeCache = {};
  const osrmCache    = {};

  function escHtml(v) {
    return String(v ?? '').replace(/[&<>"']/g, s => ({
      '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[s]));
  }

  function authHeaders() {
    return {
      'Accept': 'application/json',
      ...(token ? { 'Authorization': 'Bearer ' + token } : {})
    };
  }

  function fmtTime(dtStr) {
    if (!dtStr) return '—';
    const d = new Date(String(dtStr).replace(' ', 'T'));
    return isNaN(d.getTime()) ? dtStr : d.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
  }

  function fmtDuration(min) {
    const m = parseInt(min || 0, 10);
    if (m <= 0) return '0m';
    const h = Math.floor(m / 60);
    const r = m % 60;
    if (h > 0 && r > 0) return `${h}h ${r}m`;
    return h > 0 ? `${h}h` : `${r}m`;
  }

  function makePinIcon(colorHex, labelChar) {
    return L.divIcon({
      className: 'rt-osm-pin',
      html: `<div style="width:26px;height:26px;border-radius:50% 50% 50% 0;background:${colorHex};transform:rotate(-45deg);border:2px solid #fff;box-shadow:0 2px 6px rgba(0,0,0,0.35);display:flex;align-items:center;justify-content:center;"><span style="transform:rotate(45deg);color:#fff;font-size:11px;font-weight:700;">${labelChar}</span></div>`,
      iconSize: [26, 26],
      iconAnchor: [13, 26],
      popupAnchor: [0, -24]
    });
  }

  function ensureMaps() {
    if (hasMapsKey && typeof google !== 'undefined' && google.maps) {
      if (!geocoder) geocoder = new google.maps.Geocoder();
      if (!routeMap) {
        routeMap = new google.maps.Map(document.getElementById('rtMap'), {
          center: { lat: 21.1702, lng: 72.8311 },
          zoom: 12,
          mapTypeControl: false,
          streetViewControl: false
        });
      }
      if (!liveMap) {
        liveMap = new google.maps.Map(document.getElementById('rtLiveMap'), {
          center: { lat: 21.1702, lng: 72.8311 },
          zoom: 11,
          mapTypeControl: false,
          streetViewControl: false
        });
      }
      return 'google';
    }
    if (typeof L !== 'undefined') {
      if (!leafletRoute) {
        document.getElementById('rtMap').innerHTML = '';
        leafletRoute = L.map('rtMap').setView([21.1702, 72.8311], 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap'
        }).addTo(leafletRoute);
        leafletLayer = L.layerGroup().addTo(leafletRoute);
      }
      if (!leafletLive) {
        document.getElementById('rtLiveMap').innerHTML = '';
        leafletLive = L.map('rtLiveMap').setView([21.1702, 72.8311], 11);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          maxZoom: 19,
          attribution: '&copy; OpenStreetMap'
        }).addTo(leafletLive);
        leafletLiveLayer = L.layerGroup().addTo(leafletLive);
      }
      return 'leaflet';
    }
    return false;
  }

  function clearOverlays(arr) {
    while (arr.length) {
      const o = arr.pop();
      if (o && typeof o.setMap === 'function') o.setMap(null);
    }
  }

  function reverseGeocode(lat, lng, cb) {
    const key = Number(lat).toFixed(4) + ',' + Number(lng).toFixed(4);
    if (geocodeCache[key]) {
      cb(geocodeCache[key]);
      return;
    }
    if (geocoder) {
      geocoder.geocode({ location: { lat: Number(lat), lng: Number(lng) } }, function (results, status) {
        const addr = (status === 'OK' && results && results[0])
          ? results[0].formatted_address
          : `${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
        geocodeCache[key] = addr;
        cb(addr);
      });
      return;
    }
    // OpenStreetMap Nominatim fallback when Google key is not set
    fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}`)
      .then(r => r.json())
      .then(d => {
        const addr = d?.display_name || `${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
        geocodeCache[key] = addr;
        cb(addr);
      })
      .catch(() => cb(`${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`));
  }

  function stopReplay() {
    if (replayTimer) {
      clearInterval(replayTimer);
      replayTimer = null;
    }
  }

  function setReplayIndex(idx) {
    if (!activePoints.length) return;
    replayIdx = Math.max(0, Math.min(idx, activePoints.length - 1));
    const pt  = activePoints[replayIdx];
    document.getElementById('rtReplaySlider').value = String(replayIdx);
    const spd = pt.speed !== null && pt.speed !== undefined ? `${(Number(pt.speed) * 3.6).toFixed(1)} km/h` : '0 km/h';
    const bat = pt.battery !== null && pt.battery !== undefined ? `${pt.battery}%` : 'N/A';
    document.getElementById('rtReplayReadout').textContent = `${fmtTime(pt.recorded_at)} • ${spd} • Bat: ${bat}`;

    if (routeMap && typeof google !== 'undefined' && google.maps) {
      const pos = { lat: Number(pt.latitude), lng: Number(pt.longitude) };
      if (!replayMarker) {
        replayMarker = new google.maps.Marker({
          position: pos,
          map: routeMap,
          title: 'Replay Position',
          icon: {
            path: google.maps.SymbolPath.FORWARD_CLOSED_ARROW,
            scale: 5,
            fillColor: '#0b3d2e',
            fillOpacity: 1,
            strokeColor: '#ffffff',
            strokeWeight: 2
          },
          zIndex: 999
        });
      } else {
        replayMarker.setPosition(pos);
      }
      routeMap.panTo(pos);
    } else if (leafletRoute && leafletLayer && typeof L !== 'undefined') {
      const pos = [Number(pt.latitude), Number(pt.longitude)];
      const traveled = activePoints.slice(0, replayIdx + 1).map(p => [Number(p.latitude), Number(p.longitude)]);
      if (!replayTrail) {
        replayTrail = L.polyline(traveled, { color: '#2563eb', weight: 5, opacity: 0.95 }).addTo(leafletLayer);
      } else {
        replayTrail.setLatLngs(traveled);
      }
      if (!replayMarker) {
        replayMarker = L.marker(pos, { icon: makePinIcon('#0b3d2e', '▶'), zIndexOffset: 900 }).addTo(leafletLayer);
      } else {
        replayMarker.setLatLng(pos);
      }
      leafletRoute.panTo(pos);
    }
  }

  function fetchRoadPath(pts, cb) {
    if (!Array.isArray(pts) || pts.length < 2) {
      cb(null);
      return;
    }
    // Sample up to 24 evenly spaced waypoints for OSRM URL limits
    const step = Math.max(1, Math.ceil(pts.length / 24));
    const sampled = pts.filter((_, i) => i === 0 || i === pts.length - 1 || i % step === 0);
    const coordStr = sampled.map(p => `${Number(p.longitude).toFixed(5)},${Number(p.latitude).toFixed(5)}`).join(';');
    if (osrmCache[coordStr]) {
      cb(osrmCache[coordStr]);
      return;
    }
    fetch(`https://router.project-osrm.org/route/v1/driving/${coordStr}?overview=full&geometries=geojson`)
      .then(r => r.json())
      .then(json => {
        const coords = json?.routes?.[0]?.geometry?.coordinates;
        if (Array.isArray(coords) && coords.length > 1) {
          const latlngs = coords.map(c => [Number(c[1]), Number(c[0])]);
          osrmCache[coordStr] = latlngs;
          cb(latlngs);
        } else {
          cb(null);
        }
      })
      .catch(() => cb(null));
  }

  function renderMapRoute(data) {
    stopReplay();
    clearOverlays(mapOverlays);
    if (leafletLayer) leafletLayer.clearLayers();
    if (replayTrail) {
      if (typeof replayTrail.remove === 'function') replayTrail.remove();
      replayTrail = null;
    }
    if (replayMarker) {
      if (typeof replayMarker.setMap === 'function') replayMarker.setMap(null);
      if (typeof replayMarker.remove === 'function') replayMarker.remove();
      replayMarker = null;
    }

    const att    = data.attendance || null;
    const pts    = Array.isArray(data.points) ? data.points : [];
    const stops  = Array.isArray(data.stops) ? data.stops : [];
    activePoints = pts;

    const slider   = document.getElementById('rtReplaySlider');
    const playBtn  = document.getElementById('rtReplayPlayBtn');
    const pauseBtn = document.getElementById('rtReplayPauseBtn');
    const resetBtn = document.getElementById('rtReplayResetBtn');
    if (pts.length > 0) {
      slider.max = String(pts.length - 1);
      slider.value = '0';
      slider.disabled = false;
      playBtn.disabled = false;
      pauseBtn.disabled = false;
      resetBtn.disabled = false;
      document.getElementById('rtReplayReadout').textContent = `${pts.length} GPS point(s) ready`;
    } else {
      slider.max = '0';
      slider.value = '0';
      slider.disabled = true;
      playBtn.disabled = true;
      pauseBtn.disabled = true;
      resetBtn.disabled = true;
      document.getElementById('rtReplayReadout').textContent = 'No GPS points';
    }

    const engine = ensureMaps();
    if (!engine) {
      return;
    }

    if (engine === 'leaflet') {
      const lBounds = [];
      if (pts.length > 0) {
        const latlngs = pts.map(p => {
          const ll = [Number(p.latitude), Number(p.longitude)];
          lBounds.push(ll);
          return ll;
        });

        // Draw crisp two-layer route casing + core stroke immediately, then upgrade to road-snapped OSRM geometry when available
        const routeCasing = L.polyline(latlngs, { color: '#ffffff', weight: 8, opacity: 0.92, lineJoin: 'round', lineCap: 'round' }).addTo(leafletLayer);
        const routeCore   = L.polyline(latlngs, { color: '#0b6e4f', weight: 4.5, opacity: 0.95, lineJoin: 'round', lineCap: 'round' }).addTo(leafletLayer);

        fetchRoadPath(pts, roadLatLngs => {
          if (roadLatLngs && leafletLayer && leafletLayer.hasLayer(routeCore)) {
            routeCasing.setLatLngs(roadLatLngs);
            routeCore.setLatLngs(roadLatLngs);
          }
        });

        pts.forEach((p, idx) => {
          const dot = L.circleMarker([Number(p.latitude), Number(p.longitude)], {
            radius: 5.5, fillColor: '#0f766e', color: '#ffffff', weight: 2, fillOpacity: 1
          }).addTo(leafletLayer);
          const spd = p.speed !== null && p.speed !== undefined ? `${(Number(p.speed) * 3.6).toFixed(1)} km/h` : '0 km/h';
          const bat = p.battery !== null && p.battery !== undefined ? `${p.battery}%` : 'N/A';
          dot.bindPopup(`<strong>Point #${idx + 1} @ ${fmtTime(p.recorded_at)}</strong><div>Speed: ${spd} &bull; Battery: ${bat}</div>`);
          dot.on('click', () => {
            reverseGeocode(p.latitude, p.longitude, addr => {
              dot.setPopupContent(`<div style="min-width:190px;font-size:12px;"><strong>Point #${idx + 1} @ ${fmtTime(p.recorded_at)}</strong><div class="my-1">${escHtml(addr)}</div><div>Speed: <strong>${spd}</strong> &bull; Battery: <strong>${bat}</strong></div></div>`);
            });
          });
        });
      }
      if (att && att.check_in_lat && att.check_in_lng) {
        const ciLL = [Number(att.check_in_lat), Number(att.check_in_lng)];
        lBounds.push(ciLL);
        const ciM = L.marker(ciLL, { icon: makePinIcon('#16a34a', 'IN') }).addTo(leafletLayer);
        ciM.bindPopup(`<strong style="color:#15803d;">Check-In @ ${fmtTime(att.check_in_time)}</strong>`);
        ciM.on('click', () => reverseGeocode(ciLL[0], ciLL[1], addr => ciM.setPopupContent(`<strong style="color:#15803d;">Check-In @ ${fmtTime(att.check_in_time)}</strong><div>${escHtml(addr)}</div>`)));
      }
      if (att && att.check_out_lat && att.check_out_lng) {
        const coLL = [Number(att.check_out_lat), Number(att.check_out_lng)];
        lBounds.push(coLL);
        const coM = L.marker(coLL, { icon: makePinIcon('#dc2626', 'OUT') }).addTo(leafletLayer);
        coM.bindPopup(`<strong style="color:#b91c1c;">Check-Out @ ${fmtTime(att.check_out_time)}</strong>`);
        coM.on('click', () => reverseGeocode(coLL[0], coLL[1], addr => coM.setPopupContent(`<strong style="color:#b91c1c;">Check-Out @ ${fmtTime(att.check_out_time)}</strong><div>${escHtml(addr)}</div>`)));
      }
      stops.forEach((s, i) => {
        const stLL = [Number(s.latitude), Number(s.longitude)];
        lBounds.push(stLL);
        const stM = L.marker(stLL, { icon: makePinIcon('#d97706', 'S') }).addTo(leafletLayer);
        stM.bindPopup(`<strong style="color:#b45309;">Stop #${i + 1} (${fmtDuration(s.duration_minutes)})</strong><div>Arrival: ${fmtTime(s.arrival_time)}</div>`);
        stM.on('click', () => reverseGeocode(stLL[0], stLL[1], addr => stM.setPopupContent(`<strong style="color:#b45309;">Stop #${i + 1} &bull; ${fmtDuration(s.duration_minutes)}</strong><div>Arrival: ${fmtTime(s.arrival_time)} &bull; Departure: ${fmtTime(s.departure_time)}</div><div class="mt-1">${escHtml(addr)}</div>`)));
      });
      if (lBounds.length > 0) {
        leafletRoute.fitBounds(lBounds, { padding: [30, 30] });
      }
      setTimeout(() => leafletRoute.invalidateSize(), 120);
      return;
    }

    const bounds = new google.maps.LatLngBounds();
    const infoWin = new google.maps.InfoWindow();

    // Polyline
    if (pts.length > 0) {
      const pathCoords = pts.map(p => {
        const ll = { lat: Number(p.latitude), lng: Number(p.longitude) };
        bounds.extend(ll);
        return ll;
      });
      const poly = new google.maps.Polyline({
        path: pathCoords,
        geodesic: true,
        strokeColor: '#0b6e4f',
        strokeOpacity: 0.9,
        strokeWeight: 4,
        map: routeMap
      });
      mapOverlays.push(poly);

      // Clickable route points
      pts.forEach(p => {
        const dot = new google.maps.Marker({
          position: { lat: Number(p.latitude), lng: Number(p.longitude) },
          map: routeMap,
          icon: {
            path: google.maps.SymbolPath.CIRCLE,
            scale: 4,
            fillColor: '#16a34a',
            fillOpacity: 0.85,
            strokeColor: '#ffffff',
            strokeWeight: 1
          },
          zIndex: 10
        });
        dot.addListener('click', () => {
          const spd = p.speed !== null && p.speed !== undefined ? `${(Number(p.speed) * 3.6).toFixed(1)} km/h` : '0 km/h';
          const bat = p.battery !== null && p.battery !== undefined ? `${p.battery}%` : 'N/A';
          infoWin.setContent(`<div style="min-width:190px;font-size:12px;"><strong>${fmtTime(p.recorded_at)}</strong><div>Loading address...</div><div>Speed: ${spd} &bull; Battery: ${bat}</div></div>`);
          infoWin.open(routeMap, dot);
          reverseGeocode(p.latitude, p.longitude, addr => {
            infoWin.setContent(`<div style="min-width:210px;font-size:12px;">
              <strong>Point @ ${fmtTime(p.recorded_at)}</strong>
              <div class="my-1">${escHtml(addr)}</div>
              <div>Speed: <strong>${spd}</strong> &bull; Battery: <strong>${bat}</strong></div>
            </div>`);
          });
        });
        mapOverlays.push(dot);
      });
    }

    // Check-In Green Marker
    if (att && att.check_in_lat && att.check_in_lng) {
      const ciPos = { lat: Number(att.check_in_lat), lng: Number(att.check_in_lng) };
      bounds.extend(ciPos);
      const ciMarker = new google.maps.Marker({
        position: ciPos,
        map: routeMap,
        title: 'Check-In',
        icon: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png',
        zIndex: 50
      });
      ciMarker.addListener('click', () => {
        reverseGeocode(ciPos.lat, ciPos.lng, addr => {
          infoWin.setContent(`<div style="font-size:12px;"><strong style="color:#15803d;">Check-In @ ${fmtTime(att.check_in_time)}</strong><div>${escHtml(addr)}</div></div>`);
          infoWin.open(routeMap, ciMarker);
        });
      });
      mapOverlays.push(ciMarker);
    }

    // Check-Out Red Marker
    if (att && att.check_out_lat && att.check_out_lng) {
      const coPos = { lat: Number(att.check_out_lat), lng: Number(att.check_out_lng) };
      bounds.extend(coPos);
      const coMarker = new google.maps.Marker({
        position: coPos,
        map: routeMap,
        title: 'Check-Out',
        icon: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
        zIndex: 50
      });
      coMarker.addListener('click', () => {
        reverseGeocode(coPos.lat, coPos.lng, addr => {
          infoWin.setContent(`<div style="font-size:12px;"><strong style="color:#b91c1c;">Check-Out @ ${fmtTime(att.check_out_time)}</strong><div>${escHtml(addr)}</div></div>`);
          infoWin.open(routeMap, coMarker);
        });
      });
      mapOverlays.push(coMarker);
    }

    // Stop Markers (> 10 minutes)
    stops.forEach((s, i) => {
      const stPos = { lat: Number(s.latitude), lng: Number(s.longitude) };
      bounds.extend(stPos);
      const stMarker = new google.maps.Marker({
        position: stPos,
        map: routeMap,
        title: `Stop #${i + 1} (${s.duration_minutes} min)`,
        icon: 'https://maps.google.com/mapfiles/ms/icons/yellow-dot.png',
        zIndex: 60
      });
      stMarker.addListener('click', () => {
        reverseGeocode(stPos.lat, stPos.lng, addr => {
          infoWin.setContent(`<div style="font-size:12px;">
            <strong style="color:#b45309;">Stop #${i + 1} &bull; ${fmtDuration(s.duration_minutes)}</strong>
            <div>Arrival: ${fmtTime(s.arrival_time)} &bull; Departure: ${fmtTime(s.departure_time)}</div>
            <div class="mt-1">${escHtml(addr)}</div>
          </div>`);
          infoWin.open(routeMap, stMarker);
        });
      });
      mapOverlays.push(stMarker);
    });

    if (!bounds.isEmpty()) {
      routeMap.fitBounds(bounds);
    }
  }

  function loadRoute() {
    const branchId = String(document.getElementById('rtBranchFilter').value || '0');
    const empId = document.getElementById('rtEmployeeFilter').value || 0;
    const date  = document.getElementById('rtDateInput').value || '';
    const alertArea = document.getElementById('rtAlertArea');
    alertArea.innerHTML = '';

    if (!empId || Number(empId) <= 0) {
      document.getElementById('rtSumCheckIn').textContent  = '—';
      document.getElementById('rtSumCheckOut').textContent = '—';
      document.getElementById('rtSumDist').textContent     = '0 km';
      document.getElementById('rtSumTravel').textContent   = '0m';
      document.getElementById('rtSumStopTime').textContent = '0m';
      document.getElementById('rtSumStops').textContent    = '0';
      document.getElementById('rtTimelineBody').innerHTML  = '<tr><td colspan="4" class="text-center py-3 text-muted">No B2B employee selected.</td></tr>';
      renderMapRoute({ points: [], stops: [] });
      const emptyMsg = branchId !== '0'
        ? 'No B2B employees are assigned to the selected branch. Switch B2B Branch to All Branches or choose a branch with B2B staff.'
        : 'No B2B employees available.';
      alertArea.innerHTML = `<div class="alert alert-info mb-0"><i class="mdi mdi-information-outline me-1"></i>${emptyMsg}</div>`;
      return;
    }

    fetch(`<?= base_url('api/b2b/tracking/route') ?>?employee_id=${encodeURIComponent(empId)}&date=${encodeURIComponent(date)}`, {
      headers: authHeaders(),
      credentials: 'same-origin'
    })
      .then(r => r.json())
      .then(res => {
        if (!res.status) {
          alertArea.innerHTML = `<div class="alert alert-danger mb-0">${escHtml(res.message || 'Unable to fetch route.')}</div>`;
          return;
        }

        if (!res.has_attendance) {
          document.getElementById('rtSumCheckIn').textContent  = '—';
          document.getElementById('rtSumCheckOut').textContent = '—';
          document.getElementById('rtSumDist').textContent     = '0 km';
          document.getElementById('rtSumTravel').textContent   = '0m';
          document.getElementById('rtSumStopTime').textContent = '0m';
          document.getElementById('rtSumStops').textContent    = '0';
          document.getElementById('rtTimelineBody').innerHTML  = '<tr><td colspan="4" class="text-center py-3 text-muted">No route timeline recorded for this date.</td></tr>';
          alertArea.innerHTML = `<div class="alert alert-secondary mb-0"><i class="mdi mdi-information-outline me-1"></i>${escHtml(res.message)}</div>`;
          renderMapRoute({ points: [], stops: [] });
          return;
        }

        const sum = res.summary || {};
        document.getElementById('rtSumCheckIn').textContent  = fmtTime(sum.check_in_time);
        document.getElementById('rtSumCheckOut').textContent = sum.check_out_time ? fmtTime(sum.check_out_time) : 'Active';
        document.getElementById('rtSumDist').textContent     = `${Number(sum.total_distance_km || 0).toFixed(2)} km`;
        document.getElementById('rtSumTravel').textContent   = sum.travel_display || '0m';
        document.getElementById('rtSumStopTime').textContent = sum.stop_display || '0m';
        document.getElementById('rtSumStops').textContent    = sum.stop_count || 0;

        const notices = [];
        if (res.location_permission_off) {
          notices.push('<div class="alert alert-danger mb-2"><i class="mdi mdi-map-marker-off me-1"></i><strong>Location Off:</strong> Browser/device location permission was denied or unavailable during this check-in.</div>');
        }
        if (!res.has_points) {
          notices.push('<div class="alert alert-warning mb-2"><i class="mdi mdi-alert-outline me-1"></i><strong>No Accurate GPS Points:</strong> No coordinates with accuracy &le; 50m were logged for this shift.</div>');
        }
        if (Array.isArray(res.gaps) && res.gaps.length > 0) {
          const gapDesc = res.gaps.map(g => `${fmtTime(g.from)}–${fmtTime(g.to)} (${g.duration_minutes}m)`).join(', ');
          notices.push(`<div class="alert alert-warning mb-2"><i class="mdi mdi-signal-off me-1"></i><strong>Tracking Gap(s) Detected:</strong> ${escHtml(gapDesc)}</div>`);
        }
        alertArea.innerHTML = notices.join('');

        // Timeline Table
        const tlBody = document.getElementById('rtTimelineBody');
        const tl = Array.isArray(res.timeline) ? res.timeline : [];
        if (!tl.length) {
          tlBody.innerHTML = '<tr><td colspan="4" class="text-center py-3 text-muted">No movement timeline points available.</td></tr>';
        } else {
          tlBody.innerHTML = tl.map((row, idx) => {
            const isStop = row.activity === 'Stopped';
            const placeId = `rtPlaceCell_${idx}`;
            setTimeout(() => {
              reverseGeocode(row.latitude, row.longitude, addr => {
                const cell = document.getElementById(placeId);
                if (cell) cell.textContent = addr;
              });
            }, idx * 80);
            return `
              <tr>
                <td class="small fw-semibold">${fmtTime(row.time)}${row.end_time && row.end_time !== row.time ? ' – ' + fmtTime(row.end_time) : ''}</td>
                <td class="small" id="${placeId}">${Number(row.latitude).toFixed(5)}, ${Number(row.longitude).toFixed(5)}</td>
                <td><span class="rt-pill ${isStop ? 'rt-pill-amber' : 'rt-pill-blue'}">${escHtml(row.activity)}</span></td>
                <td class="small fw-semibold">${fmtDuration(row.duration_minutes)}</td>
              </tr>`;
          }).join('');
        }

        renderMapRoute(res);
      })
      .catch(err => {
        console.error(err);
        alertArea.innerHTML = '<div class="alert alert-danger mb-0">Failed to load route data.</div>';
      });
  }

  function updateExportLinks() {
    const branchId = document.getElementById('rtBranchFilter').value || 0;
    const empId    = document.getElementById('rtEmployeeFilter').value || 0;
    const fromD    = document.getElementById('rtRepFrom').value || '';
    const toD      = document.getElementById('rtRepTo').value || '';
    const qs = `branch_id=${encodeURIComponent(branchId)}&employee_id=${encodeURIComponent(empId)}&from_date=${encodeURIComponent(fromD)}&to_date=${encodeURIComponent(toD)}`;
    document.getElementById('rtExportExcelBtn').href = `<?= base_url('api/b2b/tracking/export-excel') ?>?${qs}`;
    document.getElementById('rtExportPdfBtn').href   = `<?= base_url('api/b2b/tracking/export-pdf') ?>?${qs}`;
  }

  function loadReport() {
    const branchId = document.getElementById('rtBranchFilter').value || 0;
    const empId    = document.getElementById('rtEmployeeFilter').value || 0;
    const fromD    = document.getElementById('rtRepFrom').value || '';
    const toD      = document.getElementById('rtRepTo').value || '';
    updateExportLinks();

    const qs = `branch_id=${encodeURIComponent(branchId)}&employee_id=${encodeURIComponent(empId)}&from_date=${encodeURIComponent(fromD)}&to_date=${encodeURIComponent(toD)}`;
    fetch(`<?= base_url('api/b2b/tracking/report') ?>?${qs}`, {
      headers: authHeaders(),
      credentials: 'same-origin'
    })
      .then(r => r.json())
      .then(res => {
        const rows = Array.isArray(res.data) ? res.data : [];
        const tbody = document.getElementById('rtReportBody');
        if (!rows.length) {
          tbody.innerHTML = '<tr><td colspan="9" class="text-center py-3 text-muted">No route sessions found in this date range.</td></tr>';
          return;
        }
        tbody.innerHTML = rows.map(r => `
          <tr>
            <td class="fw-semibold small">${escHtml(r.date)}</td>
            <td class="small"><strong>${escHtml(r.employee_name)}</strong> <span class="text-muted">(${escHtml(r.employee_code)})</span></td>
            <td class="small">${escHtml(r.branch_name)}</td>
            <td class="small">${fmtTime(r.check_in_time)}</td>
            <td class="small">${r.check_out_time ? fmtTime(r.check_out_time) : '<span class="rt-pill rt-pill-green">Active</span>'}</td>
            <td class="small fw-semibold">${escHtml(r.hours_display)}</td>
            <td class="small fw-semibold text-success">${Number(r.total_distance_km || 0).toFixed(2)} km</td>
            <td class="small">${Number(r.stop_count || 0)}</td>
            <td>
              <button type="button" class="btn rt-btn-soft btn-sm py-0 px-2 btn-view-day-route" data-emp="${r.employee_id}" data-date="${escHtml(r.date)}">
                View route
              </button>
            </td>
          </tr>`).join('');
      })
      .catch(() => {
        document.getElementById('rtReportBody').innerHTML = '<tr><td colspan="9" class="text-center py-3 text-danger">Failed to load date-wise report.</td></tr>';
      });
  }

  function loadLiveView() {
    const branchId = document.getElementById('rtBranchFilter').value || 0;
    fetch(`<?= base_url('api/b2b/tracking/live') ?>?branch_id=${encodeURIComponent(branchId)}`, {
      headers: authHeaders(),
      credentials: 'same-origin'
    })
      .then(r => r.json())
      .then(res => {
        const list = Array.isArray(res.data) ? res.data : [];
        document.getElementById('rtLiveLastRefresh').textContent = fmtTime(res.refreshed_at || new Date().toISOString());
        document.getElementById('rtLiveCountBadge').textContent  = `${list.length} Checked In`;

        const tbody = document.getElementById('rtLiveBody');
        if (!list.length) {
          tbody.innerHTML = '<tr><td colspan="7" class="text-center py-4 text-muted">No B2B employees are currently checked in.</td></tr>';
        } else {
          tbody.innerHTML = list.map(u => `
            <tr>
              <td><strong>${escHtml(u.name)}</strong> <small class="text-muted">(${escHtml(u.employee_code)})</small></td>
              <td class="small">${escHtml(u.branch_name)}</td>
              <td class="small">${fmtTime(u.check_in_time)}</td>
              <td class="small">${fmtTime(u.recorded_at)}</td>
              <td class="small">${(Number(u.speed || 0) * 3.6).toFixed(1)} km/h</td>
              <td class="small">${u.battery !== null ? u.battery + '%' : 'N/A'}</td>
              <td>${u.location_off ? '<span class="rt-pill rt-pill-red">Location Off</span>' : '<span class="rt-pill rt-pill-green">Tracking ON</span>'}</td>
            </tr>`).join('');
        }

        clearOverlays(liveOverlays);
        if (leafletLiveLayer) leafletLiveLayer.clearLayers();
        const engine = ensureMaps();
        if (!engine) {
          return;
        }
        if (engine === 'leaflet') {
          const lBounds = [];
          list.forEach(u => {
            if (u.latitude === null || u.longitude === null) return;
            const pos = [Number(u.latitude), Number(u.longitude)];
            lBounds.push(pos);
            const bat = u.battery !== null ? u.battery + '%' : 'N/A';
            const m = L.marker(pos, { icon: makePinIcon('#0b6e4f', '●') }).addTo(leafletLiveLayer);
            m.bindPopup(`<strong>${escHtml(u.name)} (${escHtml(u.employee_code)})</strong><div>Branch: ${escHtml(u.branch_name)}</div><div>Last Seen: ${fmtTime(u.recorded_at)} &bull; Battery: ${bat}</div>`);
          });
          if (lBounds.length > 0) leafletLive.fitBounds(lBounds, { padding: [30, 30] });
          setTimeout(() => leafletLive.invalidateSize(), 120);
          return;
        }
        const bounds = new google.maps.LatLngBounds();
        const infoWin = new google.maps.InfoWindow();
        list.forEach(u => {
          if (u.latitude === null || u.longitude === null) return;
          const pos = { lat: Number(u.latitude), lng: Number(u.longitude) };
          bounds.extend(pos);
          const m = new google.maps.Marker({
            position: pos,
            map: liveMap,
            title: `${u.name} (${u.employee_code})`,
            icon: 'https://maps.google.com/mapfiles/ms/icons/green-dot.png'
          });
          m.addListener('click', () => {
            const bat = u.battery !== null ? u.battery + '%' : 'N/A';
            infoWin.setContent(`<div style="font-size:12px;">
              <strong>${escHtml(u.name)} (${escHtml(u.employee_code)})</strong>
              <div>Branch: ${escHtml(u.branch_name)}</div>
              <div>Last Seen: ${fmtTime(u.recorded_at)} &bull; Battery: ${bat}</div>
            </div>`);
            infoWin.open(liveMap, m);
          });
          liveOverlays.push(m);
        });
        if (!bounds.isEmpty()) liveMap.fitBounds(bounds);
      })
      .catch(console.error);
  }

  function filterEmployeesByBranch() {
    const brId     = String(document.getElementById('rtBranchFilter').value || '0');
    const empSel   = document.getElementById('rtEmployeeFilter');
    const emptyOpt = document.getElementById('rtEmpEmptyOpt');
    let firstVis   = '';
    let visCount   = 0;

    Array.from(empSel.options).forEach(opt => {
      if (opt.value === '0') return;
      const match = (brId === '0' || String(opt.dataset.branch || '') === brId);
      opt.hidden = !match;
      if (match) {
        visCount++;
        if (!firstVis) firstVis = opt.value;
      }
    });

    if (emptyOpt) {
      emptyOpt.hidden = (visCount > 0);
      if (visCount === 0) {
        const anyEmp = Array.from(empSel.options).some(o => o.value !== '0');
        emptyOpt.textContent = anyEmp
          ? 'No B2B employees in this branch'
          : 'No B2B employees available';
      }
    }

    const curOpt = empSel.selectedOptions[0];
    if (!curOpt || curOpt.hidden || (visCount > 0 && empSel.value === '0')) {
      empSel.value = firstVis || '0';
    }
    if (empSel._korviaRefreshSelect) empSel._korviaRefreshSelect();
  }

  function shiftDate(delta) {
    const inp = document.getElementById('rtDateInput');
    const dt  = new Date((inp.value || new Date().toISOString().slice(0, 10)) + 'T00:00:00');
    dt.setDate(dt.getDate() + delta);
    inp.value = dt.toISOString().slice(0, 10);
    loadRoute();
  }

  document.getElementById('rtPrevDayBtn').addEventListener('click', () => shiftDate(-1));
  document.getElementById('rtNextDayBtn').addEventListener('click', () => shiftDate(1));
  document.getElementById('rtLoadBtn').addEventListener('click', loadRoute);
  document.getElementById('rtDateInput').addEventListener('change', loadRoute);
  document.getElementById('rtEmployeeFilter').addEventListener('change', () => { loadRoute(); loadReport(); });
  document.getElementById('rtBranchFilter').addEventListener('change', () => { filterEmployeesByBranch(); loadRoute(); loadReport(); if (!document.getElementById('rtLivePane').classList.contains('d-none')) loadLiveView(); });
  document.getElementById('rtRepLoadBtn').addEventListener('click', loadReport);

  document.addEventListener('click', e => {
    const vBtn = e.target.closest('.btn-view-day-route');
    if (vBtn) {
      const brSel = document.getElementById('rtBranchFilter');
      const empSel = document.getElementById('rtEmployeeFilter');
      const targetOpt = Array.from(empSel.options).find(o => o.value === String(vBtn.dataset.emp));
      if (targetOpt && targetOpt.hidden && brSel && !brSel.disabled) {
        brSel.value = '0';
        if (brSel._korviaRefreshSelect) brSel._korviaRefreshSelect();
        filterEmployeesByBranch();
      }
      empSel.value = vBtn.dataset.emp;
      if (empSel._korviaRefreshSelect) empSel._korviaRefreshSelect();
      document.getElementById('rtDateInput').value = vBtn.dataset.date;
      loadRoute();
      document.getElementById('rtMapSection').scrollIntoView({ behavior: 'smooth' });
    }
  });

  // Replay Controls
  document.getElementById('rtReplayPlayBtn').addEventListener('click', () => {
    if (!activePoints.length) return;
    stopReplay();
    if (replayIdx >= activePoints.length - 1) replayIdx = 0;
    const speed = parseInt(document.getElementById('rtReplaySpeed').value || '2', 10);
    const intervalMs = Math.max(120, Math.floor(900 / speed));
    setReplayIndex(replayIdx);
    replayTimer = setInterval(() => {
      if (replayIdx >= activePoints.length - 1) {
        stopReplay();
        return;
      }
      setReplayIndex(replayIdx + 1);
    }, intervalMs);
  });
  document.getElementById('rtReplayPauseBtn').addEventListener('click', stopReplay);
  document.getElementById('rtReplayResetBtn').addEventListener('click', () => { stopReplay(); setReplayIndex(0); });
  document.getElementById('rtReplaySlider').addEventListener('input', function () {
    stopReplay();
    setReplayIndex(parseInt(this.value, 10) || 0);
  });

  // Tabs
  document.querySelectorAll('[data-rt-tab]').forEach(btn => {
    btn.addEventListener('click', function () {
      document.querySelectorAll('[data-rt-tab]').forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      const tab = this.dataset.rtTab;
      if (tab === 'live') {
        document.getElementById('rtHistoryPane').classList.add('d-none');
        document.getElementById('rtLivePane').classList.remove('d-none');
        loadLiveView();
        if (liveTimer) clearInterval(liveTimer);
        liveTimer = setInterval(loadLiveView, 30000);
      } else {
        document.getElementById('rtLivePane').classList.add('d-none');
        document.getElementById('rtHistoryPane').classList.remove('d-none');
        if (liveTimer) { clearInterval(liveTimer); liveTimer = null; }
      }
    });
  });
  document.getElementById('rtLiveRefreshBtn').addEventListener('click', loadLiveView);

  if (typeof window.enhanceKorviaSelect === 'function') {
    window.enhanceKorviaSelect('.b2b-page select');
  }
  filterEmployeesByBranch();
  loadRoute();
  loadReport();
})();
</script>
<?= $this->endSection(); ?>
