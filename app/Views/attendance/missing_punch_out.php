<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<style>
    .mpo-card {
        background: #ffffff;
        border-radius: 14px;
        border: 1px solid #eef2f6;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        padding: 20px 22px;
    }
    .mpo-header {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 18px;
    }
    .mpo-title {
        font-size: 18px;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .mpo-filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }
    .mpo-date-input {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 13px;
        color: #1e293b;
        background: #ffffff;
    }
    .mpo-btn {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 7px 14px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .mpo-btn:hover {
        opacity: 0.92;
        color: #ffffff;
    }
    .mpo-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    .mpo-table thead th {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 12px 14px;
        border: none;
    }
    .mpo-table thead th:first-child {
        border-top-left-radius: 8px;
    }
    .mpo-table thead th:last-child {
        border-top-right-radius: 8px;
    }
    .mpo-table tbody td {
        padding: 12px 14px;
        font-size: 13.5px;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }
    .mpo-emp-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .mpo-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        object-fit: cover;
        background: #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-weight: 700;
        font-size: 13px;
        flex-shrink: 0;
    }
    .mpo-badge {
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 6px;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12);
        color: var(--hr-primary-text, #0b3d2e);
        display: inline-block;
    }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <div class="mpo-card">
        <div class="mpo-header">
            <div>
                <h4 class="mpo-title">Missing Punch Out</h4>
                <small class="text-muted">Showing records for <?= date('d M Y', strtotime($selectedDate)) ?> (Past dates only)</small>
            </div>
            <form method="get" action="<?= base_url('missing-punch-out') ?>" class="mpo-filter-form">
                <input type="date" name="date" class="mpo-date-input"
                       value="<?= esc($selectedDate) ?>"
                       max="<?= esc($yesterday) ?>"
                       onchange="this.form.submit()"
                       required>
                <button type="submit" class="mpo-btn">
                    <i class="mdi mdi-filter-outline"></i> Filter
                </button>
                <a href="<?= base_url('missing-punch-out') ?>" class="btn btn-sm btn-outline-secondary rounded-3">
                    Yesterday
                </a>
            </form>
        </div>

        <div class="table-responsive">
            <table class="mpo-table">
                <thead>
                    <tr>
                        <th>Employee</th>
                        <th>Date</th>
                        <th>Check-In Time</th>
                        <th>Status</th>
                        <?php if (in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'])) : ?>
                            <th>Admin Check-Out</th>
                        <?php endif; ?>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($records)) : ?>
                        <?php foreach ($records as $row) : ?>
                            <?php
                                $fullName = trim(($row['firstname'] ?? '') . ' ' . ($row['lastname'] ?? ''));
                                if ($fullName === '') {
                                    $fullName = $row['username'] ?? ('Employee #' . $row['user_id']);
                                }
                                $checkInFmt = !empty($row['check_in_time']) ? date('h:i A', strtotime($row['check_in_time'])) : '-';
                                $initials = strtoupper(substr($fullName, 0, 1));
                            ?>
                            <tr>
                                <td>
                                    <div class="mpo-emp-cell">
                                        <?php if (!empty($row['profile_image'])) : ?>
                                            <?php
                                                $avatarUrl = function_exists('getUserProfileImage')
                                                    ? getUserProfileImage($row['profile_image'])
                                                    : base_url('upload/' . $row['profile_image']);
                                            ?>
                                            <img src="<?= esc($avatarUrl) ?>" alt="" class="mpo-avatar"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            <div class="mpo-avatar" style="display:none;"><?= esc($initials) ?></div>
                                        <?php else : ?>
                                            <div class="mpo-avatar"><?= esc($initials) ?></div>
                                        <?php endif; ?>
                                        <span class="fw-semibold text-dark"><?= esc($fullName) ?></span>
                                    </div>
                                </td>
                                <td><?= date('d M Y', strtotime($row['date'])) ?></td>
                                <td><?= esc($checkInFmt) ?></td>
                                <td><span class="mpo-badge">Missing Punch Out</span></td>
                                <?php if (in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'])) : ?>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="time" class="mpo-date-input mpo-checkout-time" id="mpo-time-<?= (int)$row['id'] ?>" value="18:30" style="padding: 4px 8px; font-size: 12px;">
                                            <button type="button" class="mpo-btn" style="padding: 5px 10px; font-size: 12px;" onclick="adminCheckOut(<?= (int)$row['id'] ?>)">
                                                <i class="mdi mdi-logout"></i> Check Out
                                            </button>
                                        </div>
                                    </td>
                                <?php endif; ?>
                                <td>
                                    <a href="<?= base_url('attendence') ?>" class="mpo-btn" style="padding: 5px 12px; font-size: 12px;">
                                        <i class="mdi mdi-history"></i> View Attendance
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="<?= in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager']) ? 6 : 5 ?>" class="text-center text-muted py-4">
                                <i class="mdi mdi-check-circle-outline fs-4 d-block mb-1"></i>
                                No missing punch out records found for <?= date('d M Y', strtotime($selectedDate)) ?>.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function adminCheckOut(attendanceId) {
    var timeInput = document.getElementById('mpo-time-' + attendanceId);
    var checkOutTime = timeInput ? timeInput.value : '';
    if (!checkOutTime) {
        alert('Please select a check-out time.');
        return;
    }

    var formData = new FormData();
    formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
    formData.append('attendance_id', attendanceId);
    formData.append('check_out_time', checkOutTime);

    fetch('<?= base_url('missing-punch-out/checkout') ?>', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data && data.status === 'success') {
            window.location.reload();
        } else {
            alert((data && data.message) ? data.message : 'Failed to update check-out.');
        }
    })
    .catch(() => alert('Network error while updating check-out.'));
}
</script>
<?= $this->endSection(); ?>
