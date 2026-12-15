<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<?php
  $shortTitles = [
      'b2b.view'      => 'View B2B',
      'b2b.manage'    => 'Manage Staff',
      'b2b.companies' => 'Client Management',
  ];
?>

<style>
  .b2b-perm-table thead th,
  .b2b-perm-table tbody td {
    padding: 8px 10px !important;
    font-size: 12.5px;
  }
  .b2b-perm-table thead th {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0b3d2e) !important;
    font-size: 12px;
    font-weight: 600;
    vertical-align: middle;
  }
  .b2b-perm-table thead th code,
  .b2b-perm-table thead th small {
    color: var(--hr-on-primary, #ffffff) !important;
    opacity: 0.9;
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
  }
  .b2b-btn-soft:hover {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .b2b-search-group .input-group-text {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0f3d2e) !important;
  }
  .b2b-mobile-card {
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 13px;
    margin-bottom: 10px;
    background: #ffffff;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
  }
  .b2b-perm-row-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    padding: 7px 0;
    border-top: 1px solid #f1f5f9;
  }
  .b2b-perm-row-item:first-child {
    border-top: 0;
    padding-top: 2px;
  }
  .b2b-perm-row-item:last-child {
    padding-bottom: 0;
  }
  .b2b-page .hr-select-menu { z-index: 10050 !important; }
  @media (max-width: 767.98px) {
    .content-wrapper:has(.b2b-perm-page) {
      padding: 8px 6px 76px 6px !important;
    }
    .b2b-perm-page {
      margin-left: 0 !important;
      margin-right: 0 !important;
    }
    .b2b-perm-page > [class*="col-"] {
      padding-left: 0 !important;
      padding-right: 0 !important;
    }
    .b2b-perm-page .card {
      border-radius: 10px !important;
    }
    .b2b-perm-page .card > .card-body {
      padding: 12px 10px !important;
    }
    .b2b-perm-page .b2b-header-back {
      width: 100%;
    }
  }
</style>

<div class="row b2b-page b2b-perm-page">
  <div class="col-12 grid-margin">
    <div class="card mb-4" style="border-radius:14px; border:1px solid #e6e9ef;">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h4 class="card-title mb-0 fw-bold">
            <i class="mdi mdi-shield-account me-2" style="color: var(--hr-primary, #e66136);"></i>B2B Module Access &amp; Permissions
          </h4>
          <a href="<?= base_url('/b2b/dashboard') ?>" class="btn b2b-btn-soft b2b-header-back">
            <i class="mdi mdi-arrow-left"></i> Back to B2B Dashboard
          </a>
        </div>

        <h6 class="fw-bold mb-2">Role-Wise B2B Permissions</h6>

        <!-- Desktop Role-Wise Table -->
        <div class="table-responsive mb-4 d-none d-md-block">
          <table class="table table-bordered align-middle b2b-perm-table">
            <thead>
              <tr>
                <th>Role</th>
                <?php foreach ($permKeys as $pKey => $pDesc): ?>
                  <th class="text-center" title="<?= esc($pDesc) ?>">
                    <div><?= esc($shortTitles[$pKey] ?? $pKey) ?></div>
                    <small class="fw-normal" style="font-size:10.5px;"><code><?= esc($pKey) ?></code></small>
                  </th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($roles as $r): ?>
                <tr>
                  <td class="fw-semibold"><?= esc($r['label']) ?></td>
                  <?php foreach ($permKeys as $pKey => $pDesc): ?>
                    <?php $allowed = (int) ($r['perms'][$pKey] ?? 0) === 1; ?>
                    <td class="text-center">
                      <?php if ($r['locked']): ?>
                        <span class="badge bg-success">Always Allowed</span>
                      <?php else: ?>
                        <div class="form-check form-switch d-inline-flex align-items-center gap-2">
                          <input class="form-check-input b2b-role-toggle" type="checkbox"
                                 data-role="<?= esc($r['role']) ?>"
                                 data-key="<?= esc($pKey) ?>"
                                 <?= $allowed ? 'checked' : '' ?>>
                          <span class="badge <?= $allowed ? 'bg-success' : 'bg-secondary' ?> b2b-role-badge">
                            <?= $allowed ? 'Allowed' : 'Restricted' ?>
                          </span>
                        </div>
                      <?php endif; ?>
                    </td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Mobile Role-Wise Cards -->
        <div class="d-md-none mb-3">
          <?php foreach ($roles as $r): ?>
            <div class="b2b-mobile-card">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="fw-bold text-dark"><?= esc($r['label']) ?></span>
                <?php if ($r['locked']): ?>
                  <span class="badge bg-success">Always Allowed</span>
                <?php endif; ?>
              </div>
              <?php foreach ($permKeys as $pKey => $pDesc): ?>
                <?php $allowed = (int) ($r['perms'][$pKey] ?? 0) === 1; ?>
                <div class="b2b-perm-row-item">
                  <div class="min-w-0">
                    <div class="fw-semibold small text-dark"><?= esc($shortTitles[$pKey] ?? $pKey) ?></div>
                    <div class="text-muted" style="font-size:11px;"><?= esc($pKey) ?></div>
                  </div>
                  <?php if ($r['locked']): ?>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">Allowed</span>
                  <?php else: ?>
                    <div class="form-check form-switch mb-0 d-flex align-items-center gap-2 flex-shrink-0">
                      <input class="form-check-input b2b-role-toggle" type="checkbox"
                             data-role="<?= esc($r['role']) ?>"
                             data-key="<?= esc($pKey) ?>"
                             <?= $allowed ? 'checked' : '' ?>>
                      <span class="badge <?= $allowed ? 'bg-success' : 'bg-secondary' ?> b2b-role-badge" style="min-width:68px;">
                        <?= $allowed ? 'Allowed' : 'Restricted' ?>
                      </span>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endforeach; ?>
        </div>

        <h6 class="fw-bold mb-2">User-Wise Overrides (HR / Managers / Employees)</h6>

        <!-- Desktop User-Wise Table -->
        <div class="table-responsive d-none d-md-block">
          <table id="b2bUserPermTable" class="table table-hover align-middle w-100 b2b-perm-table">
            <thead>
              <tr>
                <th>Emp ID</th>
                <th>User</th>
                <th>Role</th>
                <th>Branch</th>
                <?php foreach ($permKeys as $pKey => $pDesc): ?>
                  <th title="<?= esc($pDesc) ?>"><?= esc($shortTitles[$pKey] ?? $pKey) ?></th>
                <?php endforeach; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($users as $u): ?>
                <?php
                  $uid      = (int) $u['id'];
                  $fullName = trim(($u['firstname'] ?? '') . ' ' . ($u['lastname'] ?? '')) ?: ($u['username'] ?? 'N/A');
                  $empCode  = !empty($u['emp_code']) ? $u['emp_code'] : ('K-' . str_pad((string) $uid, 4, '0', STR_PAD_LEFT));
                ?>
                <tr>
                  <td><span class="badge bg-secondary"><?= esc($empCode) ?></span></td>
                  <td>
                    <div class="fw-semibold"><?= esc($fullName) ?></div>
                    <small class="text-muted"><?= esc($u['email']) ?></small>
                  </td>
                  <td><?= esc($roleLabels[$u['role']] ?? ucfirst($u['role'])) ?></td>
                  <td><?= esc($u['branch_name'] ?? 'N/A') ?></td>
                  <?php foreach ($permKeys as $pKey => $pDesc): ?>
                    <?php $mode = $userMatrix[$uid][$pKey] ?? 'default'; ?>
                    <td>
                      <select class="form-select form-select-sm b2b-user-select"
                              data-user-id="<?= $uid ?>"
                              data-key="<?= esc($pKey) ?>"
                              style="min-width:118px;">
                        <option value="default" <?= $mode === 'default' ? 'selected' : '' ?>>Role Default</option>
                        <option value="allow" <?= $mode === 'allow' ? 'selected' : '' ?>>Allow</option>
                        <option value="deny" <?= $mode === 'deny' ? 'selected' : '' ?>>Deny</option>
                      </select>
                    </td>
                  <?php endforeach; ?>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Mobile User-Wise Cards -->
        <div class="d-md-none" id="b2bUserPermMobile">
          <div class="input-group input-group-sm b2b-search-group mb-2">
            <span class="input-group-text"><i class="mdi mdi-magnify"></i></span>
            <input type="text" class="form-control" id="mobilePermSearch" placeholder="Search name, ID, role, branch...">
          </div>

          <div id="mobilePermCardsWrap">
            <?php foreach ($users as $u): ?>
              <?php
                $uid       = (int) $u['id'];
                $fullName  = trim(($u['firstname'] ?? '') . ' ' . ($u['lastname'] ?? '')) ?: ($u['username'] ?? 'N/A');
                $empCode   = !empty($u['emp_code']) ? $u['emp_code'] : ('K-' . str_pad((string) $uid, 4, '0', STR_PAD_LEFT));
                $roleLabel = $roleLabels[$u['role']] ?? ucfirst($u['role']);
                $branchLbl = $u['branch_name'] ?? 'N/A';
                $searchIdx = strtolower($empCode . ' ' . $fullName . ' ' . ($u['email'] ?? '') . ' ' . $roleLabel . ' ' . $branchLbl);
              ?>
              <div class="b2b-mobile-card b2b-mobile-user-card" data-search="<?= esc($searchIdx) ?>">
                <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                  <div class="min-w-0">
                    <div class="d-flex align-items-center gap-1 flex-wrap">
                      <span class="badge bg-secondary" style="font-size:10.5px;"><?= esc($empCode) ?></span>
                      <span class="fw-bold text-dark text-truncate"><?= esc($fullName) ?></span>
                    </div>
                    <small class="text-muted d-block text-truncate"><?= esc($u['email']) ?></small>
                  </div>
                  <span class="badge bg-light text-dark border flex-shrink-0" style="font-size:10.5px;"><?= esc($branchLbl) ?></span>
                </div>
                <div class="small text-muted mb-2"><i class="mdi mdi-account-badge-outline me-1"></i><?= esc($roleLabel) ?></div>

                <?php foreach ($permKeys as $pKey => $pDesc): ?>
                  <?php $mode = $userMatrix[$uid][$pKey] ?? 'default'; ?>
                  <div class="b2b-perm-row-item">
                    <span class="small fw-semibold text-dark"><?= esc($shortTitles[$pKey] ?? $pKey) ?></span>
                    <select class="form-select form-select-sm b2b-user-select"
                            data-user-id="<?= $uid ?>"
                            data-key="<?= esc($pKey) ?>"
                            style="width:132px;flex-shrink:0;">
                      <option value="default" <?= $mode === 'default' ? 'selected' : '' ?>>Role Default</option>
                      <option value="allow" <?= $mode === 'allow' ? 'selected' : '' ?>>Allow</option>
                      <option value="deny" <?= $mode === 'deny' ? 'selected' : '' ?>>Deny</option>
                    </select>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endforeach; ?>
          </div>

          <div id="mobilePermNoMatch" class="text-center text-muted small py-3 d-none">No users match your search.</div>

          <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2" id="mobilePermPager">
            <button type="button" class="btn b2b-btn-soft btn-sm px-3" id="mobilePermPrev">Prev</button>
            <small class="text-muted fw-semibold" id="mobilePermPageLbl">Page 1</small>
            <button type="button" class="btn b2b-btn-soft btn-sm px-3" id="mobilePermNext">Next</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
$(document).ready(function () {
  if (typeof window.enhanceKorviaSelect === 'function') {
    window.enhanceKorviaSelect('#b2bUserPermTable select, #mobilePermCardsWrap select');
  }
  const token    = localStorage.getItem('token') || '';
  const csrfName = '<?= csrf_token() ?>';
  const csrfHash = '<?= csrf_hash() ?>';

  if ($.fn.DataTable) {
    $('#b2bUserPermTable').DataTable({
      pageLength: 10,
      lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
      ordering: false,
      responsive: false
    }).on('draw.dt', function () {
      if (typeof window.enhanceKorviaSelect === 'function') {
        window.enhanceKorviaSelect('#b2bUserPermTable select');
      }
    });
  }

  // Mobile 10-per-page pagination & search for User-Wise cards
  const mobilePerPage = 10;
  let mobilePage = 1;
  function renderMobileUserCards() {
    const q = ($('#mobilePermSearch').val() || '').trim().toLowerCase();
    const $all = $('#mobilePermCardsWrap .b2b-mobile-user-card');
    const matched = [];
    $all.each(function () {
      const text = $(this).data('search') || '';
      if (!q || text.indexOf(q) !== -1) {
        matched.push(this);
      } else {
        $(this).hide();
      }
    });
    const totalPages = Math.max(1, Math.ceil(matched.length / mobilePerPage));
    if (mobilePage > totalPages) mobilePage = totalPages;
    const start = (mobilePage - 1) * mobilePerPage;
    const end   = start + mobilePerPage;
    matched.forEach((el, idx) => {
      $(el).toggle(idx >= start && idx < end);
    });
    $('#mobilePermNoMatch').toggleClass('d-none', matched.length > 0);
    $('#mobilePermPager').toggleClass('d-none', matched.length <= mobilePerPage);
    $('#mobilePermPageLbl').text(`Page ${mobilePage} of ${totalPages}`);
    $('#mobilePermPrev').prop('disabled', mobilePage <= 1);
    $('#mobilePermNext').prop('disabled', mobilePage >= totalPages);
  }
  $('#mobilePermSearch').on('input', function () {
    mobilePage = 1;
    renderMobileUserCards();
  });
  $('#mobilePermPrev').on('click', function () {
    if (mobilePage > 1) { mobilePage--; renderMobileUserCards(); }
  });
  $('#mobilePermNext').on('click', function () {
    mobilePage++;
    renderMobileUserCards();
  });
  renderMobileUserCards();

  $(document).on('change', '.b2b-role-toggle', function () {
    const $cb   = $(this);
    const role  = $cb.data('role');
    const key   = $cb.data('key');
    const allow = $cb.is(':checked') ? 1 : 0;

    // Keep desktop & mobile role toggles synced
    $(`.b2b-role-toggle[data-role="${role}"][data-key="${key}"]`).each(function () {
      this.checked = Boolean(allow);
      $(this).closest('div').find('.b2b-role-badge')
        .removeClass('bg-success bg-secondary')
        .addClass(allow ? 'bg-success' : 'bg-secondary')
        .text(allow ? 'Allowed' : 'Restricted');
    });

    fetch('<?= base_url('api/b2b/permissions/role') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(token ? { 'Authorization': 'Bearer ' + token } : {})
      },
      credentials: 'same-origin',
      body: JSON.stringify({ role: role, permission_key: key, is_allowed: allow, [csrfName]: csrfHash })
    })
      .then(r => r.json())
      .then(data => {
        if (!data.status) {
          Swal.fire('Error', data.message || 'Unable to update role permission.', 'error');
        }
      })
      .catch(() => Swal.fire('Error', 'Network error saving permission.', 'error'));
  });

  $(document).on('change', '.b2b-user-select', function () {
    const $sel = $(this);
    const uid  = $sel.data('user-id');
    const key  = $sel.data('key');
    const mode = $sel.val();

    // Sync desktop & mobile selects for the same user/key
    $(`.b2b-user-select[data-user-id="${uid}"][data-key="${key}"]`).each(function () {
      if (this !== $sel[0] && $(this).val() !== mode) {
        $(this).val(mode);
        if (this._korviaRefreshSelect) this._korviaRefreshSelect();
      }
    });

    fetch('<?= base_url('api/b2b/permissions/user') ?>', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        ...(token ? { 'Authorization': 'Bearer ' + token } : {})
      },
      credentials: 'same-origin',
      body: JSON.stringify({ user_id: uid, permission_key: key, access_mode: mode, [csrfName]: csrfHash })
    })
      .then(r => r.json())
      .then(data => {
        if (!data.status) {
          Swal.fire('Error', data.message || 'Unable to update user override.', 'error');
          return;
        }
        Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: data.message, timer: 1600, showConfirmButton: false });
      })
      .catch(() => Swal.fire('Error', 'Network error saving permission.', 'error'));
  });
});
</script>
<?= $this->endSection(); ?>
