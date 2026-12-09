<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee ID Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center min-vh-100 p-3">
    <div class="card border-0 shadow rounded-4 p-4" style="max-width: 420px; width: 100%;">
        <?php if ($emp) : ?>
            <?php
                $name = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
                if ($name === '') $name = $emp['username'] ?? ('Employee #' . $emp['id']);
            ?>
            <div class="text-center mb-3">
                <?php if (!empty($emp['profile_image'])) : ?>
                    <img src="<?= base_url('upload/profile/' . $emp['profile_image']) ?>" class="rounded-circle mb-2" style="width:84px;height:84px;object-fit:cover;">
                <?php else : ?>
                    <div class="rounded-circle bg-success text-white d-inline-flex align-items-center justify-content-center mb-2 fw-bold fs-3" style="width:84px;height:84px;">
                        <?= esc(strtoupper(substr($name, 0, 1))) ?>
                    </div>
                <?php endif; ?>
                <h5 class="fw-bold mb-0"><?= esc($name) ?></h5>
                <small class="text-muted"><?= esc($emp['designation_name'] ?? 'Employee') ?></small>
            </div>
            <ul class="list-group list-group-flush small">
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Employee ID</span><strong>EMP-<?= (int)$emp['id'] ?></strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Department</span><strong><?= esc($emp['department_name'] ?? '-') ?></strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Branch</span><strong><?= esc($emp['branch_name'] ?? '-') ?></strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Phone</span><strong><?= esc($emp['phone'] ?? '-') ?></strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Email</span><strong><?= esc($emp['email'] ?? '-') ?></strong></li>
                <li class="list-group-item d-flex justify-content-between"><span class="text-muted">Joining Date</span><strong><?= !empty($emp['joining_date']) ? date('d M Y', strtotime($emp['joining_date'])) : '-' ?></strong></li>
            </ul>
        <?php else : ?>
            <div class="text-center text-muted py-4">Employee record not found.</div>
        <?php endif; ?>
    </div>
</body>
</html>
