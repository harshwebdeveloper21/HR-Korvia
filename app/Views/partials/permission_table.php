<?php
if (!class_exists(\Config\Permissions::class) && is_file(APPPATH . 'Config/Permissions.php')) {
    require_once APPPATH . 'Config/Permissions.php';
}
$permConfig = config(\Config\Permissions::class);
if (!$permConfig && class_exists(\Config\Permissions::class)) {
    $permConfig = new \Config\Permissions();
}
if (!$permConfig) {
    return;
}
$modules      = $permConfig->modules ?? [];
$roleDefaults = [];
foreach (['hr', 'branch_admin', 'department_manager', 'employee'] as $rKey) {
    $roleDefaults[$rKey] = $permConfig->roleDefaults($rKey);
}
$currentPerms = $userPermissions ?? [];
?>
<style>
    .hr-perm-wrap { margin-top: 18px; }
    .hr-perm-table { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden; }
    .hr-perm-table thead th { background: var(--hr-primary-text, #0b3d2e); color: #fff; font-size: 11.5px; font-weight: 600; text-transform: uppercase; padding: 10px 12px; text-align: center; white-space: nowrap; }
    .hr-perm-table thead th:first-child { text-align: left; }
    .hr-perm-table tbody td { padding: 9px 12px; font-size: 13px; color: #334155; border-bottom: 1px solid #f1f5f9; text-align: center; vertical-align: middle; }
    .hr-perm-table tbody td:first-child { text-align: left; font-weight: 500; }
    .hr-perm-table tbody tr:last-child td { border-bottom: none; }
    .hr-perm-table tbody tr:hover { background: #f8fafc; }
    .hr-perm-cb { width: 16px; height: 16px; accent-color: var(--hr-primary-text, #0b3d2e); cursor: pointer; }
    .hr-perm-cb:disabled { opacity: 0.3; cursor: not-allowed; }
</style>

<div class="hr-perm-wrap" id="hrPermissionSection">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
        <h6 class="fw-semibold mb-0" style="color:#0f172a;font-size:14.5px;">Module Permissions</h6>
        <label class="d-inline-flex align-items-center gap-2 mb-0 fw-semibold small" style="cursor:pointer;color:var(--hr-primary-text,#0b3d2e);">
            <input type="checkbox" id="permSelectAllModules" class="hr-perm-cb">
            <span>Select All Module</span>
        </label>
    </div>

    <div class="table-responsive">
        <table class="hr-perm-table">
            <thead>
                <tr>
                    <th>Module Name</th>
                    <th>View</th>
                    <th>Insert</th>
                    <th>Edit</th>
                    <th>Delete</th>
                    <th>All</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($modules as $modKey => $meta) :
                    $allowed = $meta['actions'];
                    $saved   = $currentPerms[$modKey] ?? [];
                ?>
                    <tr data-module="<?= esc($modKey) ?>">
                        <td>
                            <span class="d-inline-flex align-items-center gap-2">
                                <i class="mdi <?= esc($meta['icon']) ?>" style="color:var(--hr-primary-text,#0b3d2e);font-size:16px;"></i>
                                <span><?= esc($meta['label']) ?></span>
                            </span>
                        </td>
                        <?php foreach (['view', 'insert', 'edit', 'delete'] as $act) :
                            $isChecked = !empty($saved['can_' . $act]);
                        ?>
                            <td>
                                <input type="checkbox"
                                       class="hr-perm-cb perm-action-cb"
                                       name="permissions[<?= esc($modKey) ?>][<?= $act ?>]"
                                       value="1"
                                       data-module="<?= esc($modKey) ?>"
                                       data-action="<?= $act ?>"
                                       <?= $isChecked ? 'checked' : '' ?>>
                            </td>
                        <?php endforeach; ?>
                        <td>
                            <input type="checkbox" class="hr-perm-cb perm-row-all" data-module="<?= esc($modKey) ?>">
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
(function () {
    const roleDefaults = <?= json_encode($roleDefaults) ?>;

    function syncRowAll(tr) {
        const enabled = Array.from(tr.querySelectorAll('.perm-action-cb:not(:disabled)'));
        const rowAll = tr.querySelector('.perm-row-all');
        if (rowAll && enabled.length) {
            rowAll.checked = enabled.every(cb => cb.checked);
        }
    }

    function syncMasterAll() {
        const allEnabled = Array.from(document.querySelectorAll('#hrPermissionSection .perm-action-cb:not(:disabled)'));
        const master = document.getElementById('permSelectAllModules');
        if (master && allEnabled.length) {
            master.checked = allEnabled.every(cb => cb.checked);
        }
    }

    function applyRoleDefaults(role) {
        const defs = roleDefaults[(role || '').toLowerCase()] || roleDefaults.employee;
        document.querySelectorAll('#hrPermissionSection tbody tr').forEach(tr => {
            const mod = tr.getAttribute('data-module');
            const mDef = defs[mod] || {};
            tr.querySelectorAll('.perm-action-cb:not(:disabled)').forEach(cb => {
                const act = cb.getAttribute('data-action');
                cb.checked = !!mDef['can_' + act];
            });
            syncRowAll(tr);
        });
        syncMasterAll();
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('#hrPermissionSection tbody tr').forEach(syncRowAll);
        syncMasterAll();

        document.querySelectorAll('#hrPermissionSection .perm-action-cb').forEach(cb => {
            cb.addEventListener('change', function () {
                const tr = this.closest('tr');
                const act = this.getAttribute('data-action');
                if (act !== 'view' && this.checked) {
                    const viewCb = tr.querySelector('.perm-action-cb[data-action="view"]:not(:disabled)');
                    if (viewCb) viewCb.checked = true;
                } else if (act === 'view' && !this.checked) {
                    tr.querySelectorAll('.perm-action-cb:not(:disabled)').forEach(c => { c.checked = false; });
                }
                syncRowAll(tr);
                syncMasterAll();
            });
        });

        document.querySelectorAll('#hrPermissionSection .perm-row-all').forEach(rowAll => {
            rowAll.addEventListener('change', function () {
                const tr = this.closest('tr');
                tr.querySelectorAll('.perm-action-cb:not(:disabled)').forEach(cb => {
                    cb.checked = this.checked;
                });
                syncMasterAll();
            });
        });

        const master = document.getElementById('permSelectAllModules');
        if (master) {
            master.addEventListener('change', function () {
                document.querySelectorAll('#hrPermissionSection .perm-action-cb:not(:disabled)').forEach(cb => {
                    cb.checked = this.checked;
                });
                document.querySelectorAll('#hrPermissionSection tbody tr').forEach(syncRowAll);
            });
        }

        const roleSelect = document.getElementById('role');
        if (roleSelect) {
            const isEditMode = <?= json_encode(!empty($isEditMode)) ?>;
            if (!isEditMode) {
                applyRoleDefaults(roleSelect.value);
            }
            roleSelect.addEventListener('change', function () {
                const newRole = this.value;
                if (!isEditMode) {
                    applyRoleDefaults(newRole);
                    return;
                }
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Reset Permissions?',
                        text: 'Role changed. Do you want to reset permissions to the new role defaults?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Reset',
                        cancelButtonText: 'Keep Custom',
                        customClass: { confirmButton: 'hr-btnbg' }
                    }).then(res => {
                        if (res.isConfirmed) applyRoleDefaults(newRole);
                    });
                } else if (confirm('Role changed. Reset permissions to the new role defaults?')) {
                    applyRoleDefaults(newRole);
                }
            });
        }
    });
})();
</script>
