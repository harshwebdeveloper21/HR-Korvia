<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'Onboarding Status') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center justify-content-center" style="min-height: 100vh;">
    <div class="card shadow-sm border-0 p-4 text-center" style="max-width: 520px; width: 92%;">
        <div class="alert alert-<?= esc($type ?? 'info') ?> mb-3">
            <h4 class="alert-heading mb-2"><?= esc($heading ?? '') ?></h4>
            <p class="mb-0"><?= esc($message ?? '') ?></p>
        </div>
        <small class="text-muted">Korvia HR Portal</small>
    </div>
</body>
</html>
