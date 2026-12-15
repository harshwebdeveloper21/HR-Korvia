<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>

<style>
  .b2b-perm-table thead th {
    background: var(--hr-primary, #0b3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
    border-color: var(--hr-primary, #0b3d2e) !important;
    font-size: 12.5px;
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
    gap: 5px !important;
    text-decoration: none !important;
  }
  .b2b-btn-soft:hover {
    background: var(--hr-primary, #0f3d2e) !important;
    color: var(--hr-on-primary, #ffffff) !important;
  }
  .b2b-page .hr-select-menu { z-index: 10050 !important; }
</style>

<div class="row b2b-page">
  <div class="col-12 grid-margin">
    <div class="card mb-4" style="border-radius:14px; border:1px solid #e6e9ef;">
      <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <div>
            <h4 class="card-title mb-1 fw-bold">
              <i class="mdi mdi-shield-account me-2" style="color: var(--hr-primary, #e66136);"></i>B2B Module Access &amp; Permissions
            </h4>
            <small class="text-muted">Control which roles and individual HR, Managers, and Employees can view B2B Staff and manage B2B Clients. Linked B2B Staff automatically get Client Management (own clients) and view-only access to their own B2B Staff profile unless explicitly denied below.</small>
          </div>
          <a href="<?= base_url('/b2b/dashboard') ?>" class="btn b2b-btn-soft">
            <i class="mdi mdi-arrow-left"></i> Back to B2B Dashboard
          </a>
        </div>

        <h6 class="fw-bold mb-2">Role-Wise B2B Permissions</h6>
        <div class="table-responsive mb-4">
          <table class="table table-bordered align-middle b2b-perm-table">
            <thead>
              <tr>
                <th>Role</th>
                <?php foreach ($permKeys as $pKey => $pDesc): ?>
                  <th class="text-center">
                    <div><code><?= esc($pKey) ?></code></div>
                    <small class="fw-normal text-muted" style="font-size:11px;"><?= esc($pDesc) ?></small>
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

        <h6 class="fw-bold mb-2">User-Wise Overrides (HR / Managers / Employees — Overrides Role Default)</h6>
        <div class="table-responsive">
          <table id="b2bUserPermTable" class="table table-hover align-middle w-100 b2b-perm-table">
            <thead>
              <tr>
                <th>Emp ID</th>
                <th>User</th>
                <th>Role</th>
                <th>Branch</th>
                <?php foreach ($permKeys as $pKey => $pDesc): ?>
                  <th><code><?= esc($pKey) ?></code></th>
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
                              style="min-width:145px;">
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
      </div>
    </div>
  </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
$(document).ready(function () {
  if (typeof window.enhanceKorviaSelect === 'function') {
    window.enhanceKorviaSelect('#b2bUserPermTable select');
  }
  const token    = localStorage.getItem('token') || '';
  const csrfName = '<?= csrf_token() ?>';
  const csrfHash = '<?= csrf_hash() ?>';

  if ($.fn.DataTable) {
    $('#b2bUserPermTable').DataTable({
      pageLength: 25,
      ordering: false,
      responsive: false
    });
  }

  $(document).on('change', '.b2b-role-toggle', function () {
    const $cb  = $(this);
    const role = $cb.data('role');
    const key  = $cb.data('key');
    const allow = $cb.is(':checked') ? 1 : 0;
    const $badge = $cb.closest('div').find('.b2b-role-badge');

    $badge.removeClass('bg-success bg-secondary').addClass(allow ? 'bg-success' : 'bg-secondary').text(allow ? 'Allowed' : 'Restricted');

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
