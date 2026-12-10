<?= $this->extend("layout") ?>
<?= $this->section("content") ?>

<?php
$personal   = json_decode($application['personal_info'] ?? '{}', true) ?: [];
$address    = json_decode($application['address_info'] ?? '{}', true) ?: [];
$identity   = json_decode($application['identity_info'] ?? '{}', true) ?: [];
$employment = json_decode($application['employment_info'] ?? '{}', true) ?: [];
$bank       = json_decode($application['bank_info'] ?? '{}', true) ?: [];
$emergency  = json_decode($application['emergency_info'] ?? '{}', true) ?: [];
$education  = json_decode($application['education_info'] ?? '[]', true) ?: [];
$prevEmp    = json_decode($application['previous_employment'] ?? '[]', true) ?: [];
$other      = json_decode($application['other_info'] ?? '{}', true) ?: [];
$decl       = json_decode($application['declaration_info'] ?? '{}', true) ?: [];
?>

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1">Review Onboarding Application</h4>
            <small class="text-muted"><?= esc($invitation['candidate_name']) ?> (<?= esc($invitation['candidate_email']) ?>) — Status: <strong><?= esc(strtoupper(str_replace('_', ' ', $invitation['status']))) ?></strong></small>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('ats') ?>" class="btn btn-secondary btn-sm">Back to ATS</a>
            <?php if (!in_array($invitation['status'], ['accepted', 'rejected'], true) && $application): ?>
                <button type="button" id="btnRequestCorrection" class="btn btn-warning btn-sm">Request Corrections</button>
                <button type="button" id="btnRejectApp" class="btn btn-danger btn-sm">Reject</button>
                <button type="button" id="btnAcceptApp" class="btn btn-success btn-sm">Accept &amp; Onboard</button>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!$application): ?>
        <div class="alert alert-info">The candidate has not submitted the onboarding form yet.</div>
    <?php else: ?>
        <div class="row g-3">
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <h6 class="fw-bold text-primary mb-3">Personal &amp; Address Information</h6>
                    <p class="mb-1"><strong>Full Name:</strong> <?= esc($personal['full_name'] ?? '-') ?></p>
                    <p class="mb-1"><strong>Father/Husband:</strong> <?= esc($personal['father_name'] ?? '-') ?></p>
                    <p class="mb-1"><strong>DOB / Gender:</strong> <?= esc(($personal['dob'] ?? '-') . ' / ' . ($personal['gender'] ?? '-')) ?></p>
                    <p class="mb-1"><strong>Contact:</strong> <?= esc($personal['contact_number'] ?? '-') ?></p>
                    <p class="mb-0"><strong>Address:</strong> <?= esc(($address['current_address'] ?? '-') . ', ' . ($address['city'] ?? '') . ' ' . ($address['pin_code'] ?? '')) ?></p>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <h6 class="fw-bold text-primary mb-3">Identity, Bank &amp; Emergency</h6>
                    <p class="mb-1"><strong>Aadhaar / PAN:</strong> <?= esc(($identity['aadhaar_number'] ?? '-') . ' / ' . ($identity['pan_number'] ?? '-')) ?></p>
                    <p class="mb-1"><strong>Bank:</strong> <?= esc(($bank['bank_name'] ?? '-') . ' — ' . ($bank['account_number'] ?? '-')) ?></p>
                    <p class="mb-1"><strong>IFSC:</strong> <?= esc($bank['ifsc_code'] ?? '-') ?></p>
                    <p class="mb-0"><strong>Emergency Contact:</strong> <?= esc(($emergency['person'] ?? '-') . ' (' . ($emergency['relationship'] ?? '-') . ') ' . ($emergency['phone'] ?? '')) ?></p>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <h6 class="fw-bold text-primary mb-3">Uploaded Documents</h6>
                    <?php if (empty($documents)): ?><p class="text-muted mb-0">No documents uploaded.</p><?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ($documents as $doc): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span><?= esc(ucwords(str_replace('_', ' ', $doc['document_type']))) ?> (<?= esc($doc['original_name']) ?>)</span>
                                    <a href="<?= base_url('api/ats/document/' . $doc['id']) ?>" class="btn btn-sm btn-outline-primary">Download</a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div></div>
            </div>
            <div class="col-md-6">
                <div class="card border-0 shadow-sm h-100"><div class="card-body">
                    <h6 class="fw-bold text-primary mb-3">Application History</h6>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($history as $h): ?>
                            <li class="list-group-item px-0">
                                <strong><?= esc($h['action']) ?></strong> <small class="text-muted">(<?= esc($h['created_at']) ?>)</small>
                                <?php if (!empty($h['remarks'])): ?><div class="small text-muted"><?= esc($h['remarks']) ?></div><?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div></div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const invId = <?= (int) $invitation['id'] ?>;

    $('#btnAcceptApp').on('click', function () {
        Swal.fire({
            title: 'Accept & Onboard Employee?',
            text: 'This will create the employee record and integrate with Payroll.',
            icon: 'question',
            input: 'text',
            inputLabel: 'Internal Remarks (Optional)',
            showCancelButton: true,
            confirmButtonText: 'Yes, Accept'
        }).then(res => {
            if (!res.isConfirmed) return;
            $.ajax({
                url: `<?= base_url('api/ats/accept') ?>/${invId}`,
                type: 'POST',
                headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
                contentType: 'application/json',
                data: JSON.stringify({ remarks: res.value || '' }),
                success: r => Swal.fire('Accepted!', r.message, 'success').then(() => location.reload()),
                error: xhr => Swal.fire('Error', (xhr.responseJSON && xhr.responseJSON.message) || 'Failed to accept.', 'error')
            });
        });
    });

    $('#btnRejectApp').on('click', function () {
        Swal.fire({
            title: 'Reject Application',
            input: 'textarea',
            inputLabel: 'Rejection Reason *',
            inputValidator: v => !v && 'Rejection reason is required.',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Reject'
        }).then(res => {
            if (!res.isConfirmed) return;
            $.ajax({
                url: `<?= base_url('api/ats/reject') ?>/${invId}`,
                type: 'POST',
                headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
                contentType: 'application/json',
                data: JSON.stringify({ reason: res.value }),
                success: r => Swal.fire('Rejected', r.message, 'success').then(() => location.reload()),
                error: () => Swal.fire('Error', 'Failed to reject.', 'error')
            });
        });
    });

    $('#btnRequestCorrection').on('click', function () {
        Swal.fire({
            title: 'Request Corrections',
            input: 'textarea',
            inputLabel: 'What needs to be corrected? *',
            inputValidator: v => !v && 'Please enter correction details.',
            showCancelButton: true,
            confirmButtonText: 'Send Request'
        }).then(res => {
            if (!res.isConfirmed) return;
            $.ajax({
                url: `<?= base_url('api/ats/request-correction') ?>/${invId}`,
                type: 'POST',
                headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
                contentType: 'application/json',
                data: JSON.stringify({ remarks: res.value }),
                success: r => Swal.fire('Sent!', r.message, 'success').then(() => location.reload()),
                error: () => Swal.fire('Error', 'Failed to send correction request.', 'error')
            });
        });
    });
});
</script>
<?= $this->endSection() ?>
