<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<div class="row">
    <div class="col-12 grid-margin">
        <div class="card mb-4">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h4 class="card-title mb-1">Salary View Permission (<code>salary.view</code>)</h4>
                        <small class="text-muted">Control which roles and individual staff members can view salary amounts across the portal. Employees can always view their own salary &amp; payslip.</small>
                    </div>
                </div>

                <h6 class="fw-bold mb-2">Role-Wise Permission</h6>
                <div class="table-responsive mb-4">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Role</th>
                                <th>Permission Key</th>
                                <th class="text-center">Access</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($roles as $r): ?>
                                <tr>
                                    <td class="fw-semibold"><?= esc($r['label']) ?></td>
                                    <td><code>salary.view</code></td>
                                    <td class="text-center">
                                        <?php if ($r['locked']): ?>
                                            <span class="badge bg-success">Always Allowed (Super Admin)</span>
                                        <?php else: ?>
                                            <div class="form-check form-switch d-inline-flex align-items-center gap-2">
                                                <input class="form-check-input role-perm-toggle" type="checkbox"
                                                       data-role="<?= esc($r['role']) ?>"
                                                       <?= $r['is_allowed'] ? 'checked' : '' ?>>
                                                <span class="role-status-text badge <?= $r['is_allowed'] ? 'bg-success' : 'bg-secondary' ?>">
                                                    <?= $r['is_allowed'] ? 'Allowed' : 'Hidden' ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <h6 class="fw-bold mb-2">User-Wise Override (Overrides Role Setting)</h6>
                <div class="table-responsive">
                    <table id="userSalaryPermTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>Emp ID</th>
                                <th>Employee Name</th>
                                <th>Role</th>
                                <th>Branch</th>
                                <th>User Override</th>
                                <th>Effective Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                                <?php
                                $fullName = trim(($u['firstname'] ?? '') . ' ' . ($u['lastname'] ?? '')) ?: ($u['username'] ?? 'N/A');
                                $empCode  = !empty($u['emp_code']) ? $u['emp_code'] : ('K-' . str_pad((string) $u['id'], 4, '0', STR_PAD_LEFT));
                                $mode     = $u['access_mode'] ?? 'default';
                                $roleAllowed = (int) ($roleMap[$u['role']] ?? 0) === 1;
                                $effective = $mode === 'allow' ? true : ($mode === 'deny' ? false : $roleAllowed);
                                ?>
                                <tr data-role="<?= esc($u['role']) ?>">
                                    <td><span class="badge bg-secondary"><?= esc($empCode) ?></span></td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($fullName) ?></div>
                                        <small class="text-muted"><?= esc($u['email']) ?></small>
                                    </td>
                                    <td><?= esc($roleLabels[$u['role']] ?? ucfirst($u['role'])) ?></td>
                                    <td><?= esc($u['branch_name'] ?? 'N/A') ?></td>
                                    <td>
                                        <select class="form-select form-select-sm user-perm-select" data-user-id="<?= (int) $u['id'] ?>" style="min-width: 170px;">
                                            <option value="default" <?= $mode === 'default' ? 'selected' : '' ?>>Use Role Default</option>
                                            <option value="allow" <?= $mode === 'allow' ? 'selected' : '' ?>>Allow</option>
                                            <option value="deny" <?= $mode === 'deny' ? 'selected' : '' ?>>Deny</option>
                                        </select>
                                    </td>
                                    <td>
                                        <span class="effective-badge badge <?= $effective ? 'bg-success' : 'bg-danger' ?>">
                                            <?= $effective ? 'Visible' : 'Hidden (******)' ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const token = localStorage.getItem('token') || '';
    const roleState = <?= json_encode($roleMap) ?>;

    $('#userSalaryPermTable').DataTable({
        pageLength: 25,
        ordering: false,
        responsive: true
    });

    function refreshEffectiveBadges() {
        $('#userSalaryPermTable tbody tr').each(function () {
            const $tr = $(this);
            const role = $tr.data('role');
            const mode = $tr.find('.user-perm-select').val();
            const roleAllowed = Number(roleState[role] || 0) === 1;
            const eff = mode === 'allow' ? true : (mode === 'deny' ? false : roleAllowed);
            const $badge = $tr.find('.effective-badge');
            $badge
                .toggleClass('bg-success', eff)
                .toggleClass('bg-danger', !eff)
                .text(eff ? 'Visible' : 'Hidden (******)');
        });
    }

    $('.role-perm-toggle').on('change', function () {
        const $cb = $(this);
        const role = $cb.data('role');
        const allowed = $cb.is(':checked') ? 1 : 0;

        $.ajax({
            url: '<?= base_url("api/salary-permissions/role") ?>',
            type: 'POST',
            data: { role: role, is_allowed: allowed },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (res.status) {
                    roleState[role] = allowed;
                    const $badge = $cb.closest('.form-check').find('.role-status-text');
                    $badge
                        .toggleClass('bg-success', allowed === 1)
                        .toggleClass('bg-secondary', allowed === 0)
                        .text(allowed === 1 ? 'Allowed' : 'Hidden');
                    refreshEffectiveBadges();
                    Swal.fire({ icon: 'success', title: 'Updated', text: res.message, toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                }
            },
            error: function () {
                $cb.prop('checked', allowed !== 1);
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update role permission.' });
            }
        });
    });

    $(document).on('change', '.user-perm-select', function () {
        const $sel = $(this);
        const userId = $sel.data('user-id');
        const mode = $sel.val();

        $.ajax({
            url: '<?= base_url("api/salary-permissions/user") ?>',
            type: 'POST',
            data: { user_id: userId, access_mode: mode },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (res.status) {
                    refreshEffectiveBadges();
                    Swal.fire({ icon: 'success', title: 'Updated', text: res.message, toast: true, position: 'top-end', showConfirmButton: false, timer: 2000 });
                }
            },
            error: function () {
                Swal.fire({ icon: 'error', title: 'Error', text: 'Failed to update user permission.' });
            }
        });
    });
});
</script>
<?= $this->endSection() ?>
