<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<style>
  .wa-page { font-family: "Manrope", "Poppins", sans-serif; color: #1e293b; overflow-x: clip; }
  .wa-card {
    background: #ffffff;
    border: 1px solid #e6ecf2;
    border-radius: 14px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
    padding: 20px 22px;
  }
  .wa-mode-banner {
    border: 1.5px solid #22c55e;
    background: #f0fdf4;
    border-radius: 12px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }
  .wa-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid transparent;
  }
  .wa-pill-online  { background: #dcfce7; color: #15803d; border-color: #86efac; }
  .wa-pill-offline { background: #fef2f2; color: #b91c1c; border-color: #fecaca; }
  .wa-pill-warn    { background: #fffbeb; color: #b45309; border-color: #fde68a; }
  .wa-pill-muted   { background: #f1f5f9; color: #475569; border-color: #cbd5e1; }
  .wa-dot { width: 7px; height: 7px; border-radius: 50%; background: currentColor; display: inline-block; }

  .wa-connect-strip {
    border: 1px solid #bbf7d0;
    background: #f7fee7;
    border-radius: 12px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .wa-qr-box {
    min-height: 250px;
    border: 1.5px dashed #cbd5e1;
    border-radius: 12px;
    background: #f8fafc;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 20px;
    text-align: center;
  }
  .wa-qr-box img {
    max-width: 215px;
    width: 100%;
    border-radius: 10px;
    border: 5px solid #ffffff;
    box-shadow: 0 6px 20px rgba(15, 23, 42, 0.12);
  }
  .wa-var-chip {
    display: inline-block;
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08);
    color: var(--hr-primary-text, #0b3d2e);
    border: 1px solid rgba(var(--hr-primary-rgb, 11, 61, 46), 0.22);
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 10px;
    margin: 2px 4px 2px 0;
    cursor: pointer;
    user-select: none;
    transition: all 0.15s ease;
  }
  .wa-var-chip:hover { background: var(--hr-primary, #0b3d2e); color: #ffffff; }
  .wa-textarea {
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px !important;
    padding: 12px 14px !important;
    font-size: 13px !important;
    line-height: 1.55 !important;
    color: #0f172a !important;
    resize: vertical;
  }
  #waLogsTable_wrapper .dataTables_length,
  #waLogsTable_wrapper .dataTables_filter {
    margin-bottom: 12px;
    font-size: 13px;
  }
  #waLogsTable_wrapper .dataTables_filter input {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 5px 10px;
    font-size: 13px;
    margin-left: 6px;
  }
  #waLogsTable_wrapper .dataTables_length select {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 4px 8px;
    font-size: 13px;
    margin: 0 4px;
  }
  #waLogsTable_wrapper .dataTables_info,
  #waLogsTable_wrapper .dataTables_paginate {
    margin-top: 12px;
    font-size: 12.5px;
  }
  @media (max-width: 575.98px) {
    #waLogsTable_wrapper .dataTables_length,
    #waLogsTable_wrapper .dataTables_filter {
      text-align: left !important;
      float: none !important;
      width: 100%;
    }
    #waLogsTable_wrapper .dataTables_filter input {
      width: 100%;
      margin: 6px 0 0 0;
    }
  }
  .wa-textarea:focus {
    border-color: var(--hr-primary, #0b3d2e) !important;
    box-shadow: 0 0 0 3px rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12) !important;
  }
  .wa-btn-soft {
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08) !important;
    color: var(--hr-primary-text, #0b3d2e) !important;
    border: 1px solid rgba(var(--hr-primary-rgb, 11, 61, 46), 0.24) !important;
    border-radius: 8px !important;
    font-weight: 600 !important;
    font-size: 13px !important;
    height: 36px;
    padding: 0 12px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
  }
  .wa-btn-soft:hover { background: var(--hr-primary, #0b3d2e) !important; color: #ffffff !important; }
  .wa-table thead th {
    background: var(--hr-primary, #0b3d2e) !important;
    color: #ffffff !important;
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
    padding: 10px 12px !important;
  }
  .wa-table tbody td { padding: 10px 12px !important; vertical-align: middle; }
  .wa-page .hr-select-menu { z-index: 10050 !important; }
</style>

<div class="wa-page">
  <!-- Header Card -->
  <div class="wa-card mb-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
      <div>
        <h4 class="fw-bold mb-1 text-dark">Configure Your WhatsApp Settings</h4>
        <p class="text-muted small mb-0">Connect your Personal WhatsApp by scanning a QR code — no API key needed.</p>
      </div>
      <div class="d-flex flex-wrap align-items-center gap-2">
        <span id="waBridgeBadge" class="wa-pill wa-pill-muted"><span class="wa-dot"></span> Checking...</span>
        <span id="waConnBadge" class="wa-pill wa-pill-offline"><span class="wa-dot"></span> Disconnected</span>
      </div>
    </div>

    <!-- Active Mode Card (matches Personal WhatsApp QR flow) -->
    <div class="wa-mode-banner">
      <div class="d-flex align-items-center gap-3">
        <div style="width:40px;height:40px;border-radius:10px;background:#16a34a;color:#ffffff;display:inline-flex;align-items:center;justify-content:center;font-size:22px;flex-shrink:0;">
          <i class="mdi mdi-whatsapp"></i>
        </div>
        <div>
          <div class="fw-bold text-dark">Personal WhatsApp</div>
          <div class="small text-muted">Scan QR via WhatsApp Linked Devices and send welcome &amp; direct messages directly from your number.</div>
        </div>
      </div>
      <i class="mdi mdi-check-circle text-success" style="font-size:22px;flex-shrink:0;"></i>
    </div>
  </div>

  <div class="row g-3 mb-3">
    <!-- Left Column: QR Scan & Connection -->
    <div class="col-12 col-lg-5">
      <div class="wa-card h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="mb-3">
            <label class="form-label small fw-bold text-muted mb-1">WhatsApp Session Scope (Branch)</label>
            <select id="waBranchSel" class="form-select form-select-sm" autocomplete="off" <?= !empty($branchLocked) ? 'disabled' : '' ?>>
              <?php if (empty($branchLocked)): ?>
                <option value="0" <?= ((int) $selectedBranch === 0) ? 'selected' : '' ?>>Global / All Branches Default</option>
              <?php endif; ?>
              <?php foreach ($branches as $b): ?>
                <option value="<?= (int) $b['id'] ?>" <?= ((int) $selectedBranch === (int) $b['id']) ? 'selected' : '' ?>>
                  <?= esc($b['name']) ?><?= !empty($b['code']) ? ' (' . esc($b['code']) . ')' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Send via Personal WhatsApp action bar -->
          <div class="wa-connect-strip mb-3">
            <div class="d-flex align-items-center gap-2">
              <i class="mdi mdi-whatsapp text-success" style="font-size:22px;"></i>
              <div>
                <div class="fw-bold small text-dark">Send via Personal WhatsApp</div>
                <div class="text-muted" style="font-size:11.5px;">Scan QR from WhatsApp &rarr; Linked Devices</div>
              </div>
            </div>
            <div class="d-flex align-items-center gap-2">
              <button type="button" id="waBtnConnect" class="btn btn-success btn-sm fw-semibold px-3" style="height:34px;">
                Connect
              </button>
              <button type="button" id="waBtnDisconnect" class="btn btn-outline-danger btn-sm fw-semibold px-3 d-none" style="height:34px;">
                Disconnect
              </button>
              <button type="button" id="waBtnRefresh" class="btn wa-btn-soft btn-sm" style="height:34px;" title="Refresh status">
                <i class="mdi mdi-refresh"></i>
              </button>
            </div>
          </div>

          <div class="wa-qr-box mb-3" id="waQrBox">
            <i class="mdi mdi-qrcode-scan text-muted mb-2" style="font-size:42px;"></i>
            <div class="fw-semibold small text-dark">WhatsApp Disconnected</div>
            <div class="small text-muted mt-1">Click <strong>Connect</strong> above to display your QR code.</div>
          </div>
        </div>

        <div class="p-3 rounded-3 border bg-light small">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="text-muted fw-semibold">Session ID</span>
            <code id="waSessionIdLbl">hr_branch_0</code>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="text-muted fw-semibold">Connected Phone</span>
            <span id="waPhoneLbl" class="fw-bold text-dark">Not connected</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Right Column: Staff Welcome Message + Direct Send Test -->
    <div class="col-12 col-lg-7 d-flex flex-column gap-3">
      <div class="wa-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h6 class="fw-bold mb-0 text-dark">Staff Welcome Message (on Employee Onboarding)</h6>
          <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" id="waEnabledChk">
            <label class="form-check-label small fw-semibold" for="waEnabledChk">Enable Auto Send</label>
          </div>
        </div>

        <div class="mb-2">
          <div class="small text-muted mb-1">Click to insert field (password is never sent on WhatsApp):</div>
          <span class="wa-var-chip" data-var="{Employee_Name}">{Employee_Name}</span>
          <span class="wa-var-chip" data-var="{Employee_ID}">{Employee_ID}</span>
          <span class="wa-var-chip" data-var="{Company_Name}">{Company_Name}</span>
          <span class="wa-var-chip" data-var="{Branch}">{Branch}</span>
          <span class="wa-var-chip" data-var="{Department}">{Department}</span>
          <span class="wa-var-chip" data-var="{Joining_Date}">{Joining_Date}</span>
          <span class="wa-var-chip" data-var="{Login_Link}">{Login_Link}</span>
        </div>

        <textarea id="waTemplateTxt" rows="9" class="form-control wa-textarea mb-3"><?= esc($defaultTpl) ?></textarea>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <button type="button" id="waResetTplBtn" class="btn btn-light btn-sm border" style="height:36px;">Reset Default Text</button>
          <button type="button" id="waSaveBtn" class="btn hr-btnbg btn-sm px-3" style="height:36px;">
            <i class="mdi mdi-content-save-outline me-1"></i> Save Welcome Message
          </button>
        </div>
      </div>

      <div class="wa-card">
        <h6 class="fw-bold mb-2 text-dark">Send Message to Any Phone Number</h6>
        <div class="row g-2 mb-2">
          <div class="col-12 col-sm-7">
            <input type="text" id="waTestMobile" class="form-control form-control-sm" style="height:36px;" placeholder="Enter 10-digit mobile (e.g. 9876543210)">
          </div>
          <div class="col-12 col-sm-5">
            <button type="button" id="waTestSendBtn" class="btn hr-btnbg w-100" style="height:36px;">
              <i class="mdi mdi-send me-1"></i> Send Message
            </button>
          </div>
        </div>
        <textarea id="waTestMessageTxt" rows="2" class="form-control wa-textarea" placeholder="Optional custom message (leave empty to send default test message)"></textarea>
      </div>
    </div>
  </div>

  <!-- Delivery Logs -->
  <div class="wa-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h6 class="fw-bold mb-0 text-dark">Recent WhatsApp Delivery Logs</h6>
      <button type="button" id="waRefreshLogsBtn" class="btn wa-btn-soft btn-sm">
        <i class="mdi mdi-refresh"></i> Refresh Logs
      </button>
    </div>
    <div class="table-responsive">
      <table id="waLogsTable" class="table table-hover align-middle wa-table mb-0 small w-100" data-no-action-menu="1">
        <thead>
          <tr>
            <th>Time</th>
            <th>Employee ID</th>
            <th>Mobile</th>
            <th>Type</th>
            <th>Status</th>
            <th>Message / Details</th>
          </tr>
        </thead>
        <tbody id="waLogsBody"></tbody>
      </table>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
(function () {
  const token      = localStorage.getItem('token') || '';
  const csrfName   = '<?= csrf_token() ?>';
  const csrfHash   = '<?= csrf_hash() ?>';
  const defaultTpl = <?= json_encode($defaultTpl) ?>;
  let qrTimer      = null;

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

  function stopPoll() {
    if (qrTimer) {
      clearInterval(qrTimer);
      qrTimer = null;
    }
  }

  function renderStatus(d) {
    const brBadge   = document.getElementById('waBridgeBadge');
    const connBadge = document.getElementById('waConnBadge');
    const qrBox     = document.getElementById('waQrBox');
    const connBtn   = document.getElementById('waBtnConnect');
    const disBtn    = document.getElementById('waBtnDisconnect');

    if (d.bridge_online) {
      brBadge.className = 'wa-pill wa-pill-online';
      brBadge.innerHTML = '<span class="wa-dot"></span> Bridge Online';
    } else {
      brBadge.className = 'wa-pill wa-pill-offline';
      brBadge.innerHTML = '<span class="wa-dot"></span> Bridge Offline';
    }

    document.getElementById('waSessionIdLbl').textContent = d.session_id || 'hr_branch_0';
    document.getElementById('waPhoneLbl').textContent     = d.connected_phone ? `+${d.connected_phone}` : 'Not connected';
    document.getElementById('waEnabledChk').checked       = Boolean(d.is_enabled);
    if (d.onboarding_template) {
      document.getElementById('waTemplateTxt').value = d.onboarding_template;
    }

    if (d.connected) {
      stopPoll();
      connBadge.className = 'wa-pill wa-pill-online';
      connBadge.innerHTML = `<span class="wa-dot"></span> Connected (+${escHtml(d.connected_phone || '')})`;
      connBtn.classList.add('d-none');
      disBtn.classList.remove('d-none');
      qrBox.innerHTML = `
        <i class="mdi mdi-check-circle text-success mb-2" style="font-size:48px;"></i>
        <div class="fw-bold text-success">WhatsApp Connected</div>
        <div class="small text-muted mt-1">${escHtml(d.connected_name || 'Linked Device')} (+${escHtml(d.connected_phone || '')})</div>
        <div class="small text-muted mt-2">Ready to send onboarding &amp; custom messages directly.</div>`;
    } else if (d.qr) {
      connBadge.className = 'wa-pill wa-pill-warn';
      connBadge.innerHTML = '<span class="wa-dot"></span> Scan QR Code';
      connBtn.classList.remove('d-none');
      disBtn.classList.add('d-none');
      qrBox.innerHTML = `
        <img src="${d.qr}" alt="WhatsApp QR Code">
        <div class="small text-muted mt-2">Open WhatsApp &rarr; Linked Devices &rarr; Link a Device</div>`;
    } else if (!d.bridge_online) {
      connBadge.className = 'wa-pill wa-pill-offline';
      connBadge.innerHTML = '<span class="wa-dot"></span> Disconnected';
      connBtn.classList.remove('d-none');
      disBtn.classList.add('d-none');
      qrBox.innerHTML = `
        <i class="mdi mdi-server-network-off text-muted mb-2" style="font-size:40px;"></i>
        <div class="fw-semibold small text-dark">WhatsApp Bridge Not Running</div>
        <div class="small text-muted mt-1">Run <code>cd whatsapp-session-server &amp;&amp; npm start</code>, then click Connect.</div>`;
    } else {
      connBadge.className = 'wa-pill wa-pill-offline';
      connBadge.innerHTML = '<span class="wa-dot"></span> Disconnected';
      connBtn.classList.remove('d-none');
      disBtn.classList.add('d-none');
      qrBox.innerHTML = `
        <i class="mdi mdi-qrcode-scan text-muted mb-2" style="font-size:42px;"></i>
        <div class="fw-semibold small text-dark">Ready to Connect</div>
        <div class="small text-muted mt-1">Click <strong>Connect</strong> above to generate your QR code.</div>`;
    }
  }

  function loadStatus(keepTemplate = false) {
    const branchId = document.getElementById('waBranchSel').value || '0';
    const curTpl   = document.getElementById('waTemplateTxt').value;
    fetch(`<?= base_url('api/whatsapp-settings/status') ?>?branch_id=${branchId}`, { headers: headers(false), credentials: 'same-origin' })
      .then(r => r.json())
      .then(res => {
        if (res.status && res.data) {
          if (keepTemplate) res.data.onboarding_template = curTpl;
          renderStatus(res.data);
        }
      });
  }

  let waLogsDataTable = null;

  function loadLogs() {
    fetch(`<?= base_url('api/whatsapp-settings/logs') ?>`, { headers: headers(false), credentials: 'same-origin' })
      .then(r => r.json())
      .then(res => {
        const rows  = Array.isArray(res.data) ? res.data : [];
        const tbody = document.getElementById('waLogsBody');
        const hasDT = window.jQuery && $.fn && $.fn.DataTable;

        if (hasDT && waLogsDataTable) {
          waLogsDataTable.destroy();
          waLogsDataTable = null;
        }

        if (!rows.length && !hasDT) {
          tbody.innerHTML = '<tr><td colspan="6" class="text-center py-3 text-muted">No WhatsApp logs recorded yet.</td></tr>';
          return;
        }

        tbody.innerHTML = rows.map(r => {
          const badge = r.status === 'sent' ? 'bg-success' : (r.status === 'skipped' ? 'bg-warning text-dark' : 'bg-danger');
          const detail = r.status === 'sent' ? (r.message_id || 'Delivered') : (r.error_message || 'Failed');
          return `
            <tr>
              <td class="text-nowrap">${escHtml(r.created_at)}</td>
              <td>${escHtml(r.employee_code || r.employee_id || '—')}</td>
              <td class="text-nowrap">${escHtml(r.mobile_number || '—')}</td>
              <td>${escHtml(r.template_name)}</td>
              <td><span class="badge ${badge}">${escHtml(r.status)}</span></td>
              <td class="text-muted">${escHtml(detail)}</td>
            </tr>`;
        }).join('');

        if (hasDT) {
          waLogsDataTable = $('#waLogsTable').DataTable({
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
            order: [[0, 'desc']],
            autoWidth: false,
            language: {
              search: '',
              searchPlaceholder: 'Search employee, mobile, status...',
              emptyTable: 'No WhatsApp logs recorded yet.'
            }
          });
        }
      });
  }

  document.getElementById('waBranchSel').addEventListener('change', () => { stopPoll(); loadStatus(false); });
  document.getElementById('waBtnRefresh').addEventListener('click', () => loadStatus(false));
  document.getElementById('waRefreshLogsBtn').addEventListener('click', loadLogs);

  document.getElementById('waBtnConnect').addEventListener('click', function () {
    const btn = this;
    btn.disabled = true;
    btn.textContent = 'Connecting...';
    const branchId = document.getElementById('waBranchSel').value || '0';
    fetch(`<?= base_url('api/whatsapp-settings/connect') ?>`, {
      method: 'POST', headers: headers(true), credentials: 'same-origin',
      body: JSON.stringify({ branch_id: branchId, [csrfName]: csrfHash })
    })
      .then(r => r.json())
      .then(res => {
        btn.disabled = false;
        btn.textContent = 'Connect';
        if (!res.status) {
          Swal.fire('Notice', res.message || 'Unable to start QR session.', 'warning');
          return;
        }
        loadStatus(true);
        stopPoll();
        qrTimer = setInterval(() => loadStatus(true), 2500);
      })
      .catch(() => {
        btn.disabled = false;
        btn.textContent = 'Connect';
        Swal.fire('Error', 'Network error connecting to WhatsApp bridge.', 'error');
      });
  });

  document.getElementById('waBtnDisconnect').addEventListener('click', function () {
    const branchId = document.getElementById('waBranchSel').value || '0';
    fetch(`<?= base_url('api/whatsapp-settings/disconnect') ?>`, {
      method: 'POST', headers: headers(true), credentials: 'same-origin',
      body: JSON.stringify({ branch_id: branchId, [csrfName]: csrfHash })
    })
      .then(r => r.json())
      .then(res => {
        stopPoll();
        Swal.fire(res.status ? 'Disconnected' : 'Notice', res.message, res.status ? 'success' : 'warning');
        loadStatus(true);
      });
  });

  document.getElementById('waSaveBtn').addEventListener('click', function () {
    const branchId = document.getElementById('waBranchSel').value || '0';
    fetch(`<?= base_url('api/whatsapp-settings/save') ?>`, {
      method: 'POST', headers: headers(true), credentials: 'same-origin',
      body: JSON.stringify({
        branch_id:           branchId,
        is_enabled:          document.getElementById('waEnabledChk').checked ? 1 : 0,
        onboarding_template: document.getElementById('waTemplateTxt').value,
        [csrfName]:          csrfHash
      })
    })
      .then(r => r.json())
      .then(res => {
        Swal.fire({ toast: true, position: 'top-end', icon: res.status ? 'success' : 'warning', title: res.message, timer: 1600, showConfirmButton: false });
      });
  });

  document.getElementById('waTestSendBtn').addEventListener('click', function () {
    const btn      = this;
    const branchId = document.getElementById('waBranchSel').value || '0';
    const mobile   = document.getElementById('waTestMobile').value.trim();
    const message  = document.getElementById('waTestMessageTxt').value.trim();
    if (!mobile) { Swal.fire('Mobile Required', 'Please enter a mobile number.', 'warning'); return; }
    btn.disabled = true;
    fetch(`<?= base_url('api/whatsapp-settings/test') ?>`, {
      method: 'POST', headers: headers(true), credentials: 'same-origin',
      body: JSON.stringify({ branch_id: branchId, mobile, message, [csrfName]: csrfHash })
    })
      .then(r => r.json())
      .then(res => {
        btn.disabled = false;
        Swal.fire(res.status ? 'Sent!' : 'Failed', res.message, res.status ? 'success' : 'warning');
        loadLogs();
      })
      .catch(() => { btn.disabled = false; });
  });

  document.getElementById('waResetTplBtn').addEventListener('click', () => {
    document.getElementById('waTemplateTxt').value = defaultTpl;
  });

  document.querySelectorAll('.wa-var-chip').forEach(chip => {
    chip.addEventListener('click', () => {
      const ta = document.getElementById('waTemplateTxt');
      const v  = chip.dataset.var || '';
      const s  = ta.selectionStart || ta.value.length;
      ta.value = ta.value.slice(0, s) + v + ta.value.slice(ta.selectionEnd || s);
      ta.focus();
    });
  });

  if (typeof window.enhanceKorviaSelect === 'function') {
    window.enhanceKorviaSelect('.wa-page select');
  }
  loadStatus(false);
  loadLogs();
})();
</script>
<?= $this->endSection(); ?>
