<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm" style="border-radius:14px;">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-1">Manage Permissions</h4>
                    <div class="text-muted small">
                        <strong><?= esc($empName) ?></strong>
                        &middot; ID: <strong><?= esc($empCode) ?></strong>
                        &middot; Role: <span class="badge bg-light text-dark border text-uppercase"><?= esc($empRole) ?></span>
                    </div>
                </div>
                <a href="<?= base_url('/empview') ?>" class="btn btn-secondary btn-sm">Back to Employees</a>
            </div>

            <form method="post" action="<?= base_url('/employee/permissions/' . (int)$targetUserId) ?>">
                <?= csrf_field() ?>
                <?= view('partials/permission_table', [
                    'userPermissions' => $userPermissions,
                    'isEditMode'      => true,
                ]) ?>

                <div class="d-flex justify-content-end gap-2 mt-4">
                    <a href="<?= base_url('/empview') ?>" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn hr-btnbg">Save Permissions</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
