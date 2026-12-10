<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Onboarding Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-light py-4">
<div class="container" style="max-width: 960px;">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header text-white py-3" style="background:#144d3b;">
            <h4 class="mb-0">Employee Onboarding Registration</h4>
            <small>Welcome, <?= esc($invitation['candidate_name']) ?> — Please complete all required sections below.</small>
        </div>
        <div class="card-body p-4">
            <form id="publicOnboardingForm" class="needs-validation" enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>
                <h5 class="text-success border-bottom pb-2 mb-3">A. Personal Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><label class="form-label">Full Name *</label><input type="text" name="full_name" class="form-control" value="<?= esc($invitation['candidate_name']) ?>" required></div>
                    <div class="col-md-4"><label class="form-label">Father's / Husband's Name *</label><input type="text" name="father_name" class="form-control" required><div class="invalid-feedback">Please enter Father's / Husband's Name.</div></div>
                    <div class="col-md-4"><label class="form-label">Date of Birth *</label><input type="date" name="dob" class="form-control" required><div class="invalid-feedback">Please select Date of Birth.</div></div>
                    <div class="col-md-4"><label class="form-label">Gender *</label><select name="gender" class="form-select" required><option value="">-- Select --</option><option>Male</option><option>Female</option><option>Other</option></select><div class="invalid-feedback">Please select Gender.</div></div>
                    <div class="col-md-4"><label class="form-label">Personal Email *</label><input type="email" name="email" class="form-control" value="<?= esc($invitation['candidate_email']) ?>" required></div>
                    <div class="col-md-4"><label class="form-label">Contact Number *</label><input type="text" name="contact_number" class="form-control" value="<?= esc($invitation['contact_number']) ?>" required></div>
                    <div class="col-md-4"><label class="form-label">Profile Photograph *</label><input type="file" name="documents[profile_photo]" class="form-control" accept="image/*" required><div class="invalid-feedback">Please upload Profile Photograph.</div></div>
                </div>

                <h5 class="text-success border-bottom pb-2 mb-3">B. Address Information</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-6"><label class="form-label">Current Address *</label><textarea name="address[current_address]" class="form-control" rows="2" required></textarea><div class="invalid-feedback">Please enter Current Address.</div></div>
                    <div class="col-md-6"><label class="form-label">Permanent Address *</label><textarea name="address[permanent_address]" class="form-control" rows="2" required></textarea><div class="invalid-feedback">Please enter Permanent Address.</div></div>
                    <div class="col-md-3"><label class="form-label">City *</label><input type="text" name="address[city]" class="form-control" required><div class="invalid-feedback">Please enter City.</div></div>
                    <div class="col-md-3"><label class="form-label">State *</label><input type="text" name="address[state]" class="form-control" required><div class="invalid-feedback">Please enter State.</div></div>
                    <div class="col-md-3"><label class="form-label">Country *</label><input type="text" name="address[country]" class="form-control" value="India" required><div class="invalid-feedback">Please enter Country.</div></div>
                    <div class="col-md-3"><label class="form-label">PIN Code *</label><input type="text" name="address[pin_code]" class="form-control" required><div class="invalid-feedback">Please enter PIN Code.</div></div>
                </div>

                <h5 class="text-success border-bottom pb-2 mb-3">C. Identity &amp; Documents</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><label class="form-label">Aadhaar Number *</label><input type="text" name="identity[aadhaar_number]" class="form-control" required><div class="invalid-feedback">Please enter Aadhaar Number.</div></div>
                    <div class="col-md-4"><label class="form-label">PAN Number *</label><input type="text" name="identity[pan_number]" class="form-control" required><div class="invalid-feedback">Please enter PAN Number.</div></div>
                    <div class="col-md-4"><label class="form-label">Passport Number (Optional)</label><input type="text" name="identity[passport_number]" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">PAN Card Upload *</label><input type="file" name="documents[pan_card]" class="form-control" required><div class="invalid-feedback">Please upload PAN Card.</div></div>
                    <div class="col-md-6"><label class="form-label">Aadhaar Card Upload *</label><input type="file" name="documents[aadhaar_card]" class="form-control" required><div class="invalid-feedback">Please upload Aadhaar Card.</div></div>
                </div>

                <h5 class="text-success border-bottom pb-2 mb-3">D. Bank Details</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><label class="form-label">Account Holder Name *</label><input type="text" name="account_holder_name" class="form-control" required><div class="invalid-feedback">Please enter Account Holder Name.</div></div>
                    <div class="col-md-4"><label class="form-label">Bank Name *</label><input type="text" name="bank_name" class="form-control" required><div class="invalid-feedback">Please enter Bank Name.</div></div>
                    <div class="col-md-4"><label class="form-label">IFSC Code</label><input type="text" name="ifsc_code" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Account Number *</label><input type="text" name="account_number" class="form-control" required><div class="invalid-feedback">Please enter Account Number.</div></div>
                    <div class="col-md-4"><label class="form-label">Confirm Account Number *</label><input type="text" name="confirm_account_number" class="form-control" required><div class="invalid-feedback">Please confirm Account Number.</div></div>
                    <div class="col-md-4"><label class="form-label">Cancelled Cheque Upload *</label><input type="file" name="documents[cancelled_cheque]" class="form-control" required><div class="invalid-feedback">Please upload Cancelled Cheque.</div></div>
                </div>

                <h5 class="text-success border-bottom pb-2 mb-3">E. Emergency Contact</h5>
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><label class="form-label">Contact Person</label><input type="text" name="emergency[person]" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Relationship</label><input type="text" name="emergency[relationship]" class="form-control"></div>
                    <div class="col-md-4"><label class="form-label">Phone Number</label><input type="text" name="emergency[phone]" class="form-control"></div>
                </div>

                <h5 class="text-success border-bottom pb-2 mb-3">F. Declaration &amp; Consent</h5>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="declaration_agreed" id="decl_agree" value="1" required>
                        <label class="form-check-label" for="decl_agree">I confirm that all submitted information is accurate and consent to company policies.</label>
                    </div>
                </div>
                <div class="mb-4 col-md-4">
                    <label class="form-label">Digital Signature (Full Name) *</label>
                    <input type="text" name="signature" class="form-control" required>
                </div>

                <div class="d-flex gap-2 justify-content-end">
                    <button type="button" id="saveDraftBtn" class="btn btn-outline-secondary">Save Draft</button>
                    <button type="submit" id="submitAppBtn" class="btn text-white" style="background:#144d3b;">Submit Application</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function submitOnboarding(isDraft) {
    const form = document.getElementById('publicOnboardingForm');
    if (!isDraft) {
        form.classList.add('was-validated');
        if (!form.checkValidity()) {
            const firstInvalid = form.querySelector(':invalid');
            if (firstInvalid) {
                firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
                firstInvalid.focus();
            }
            return;
        }
    }

    const btn = document.getElementById(isDraft ? 'saveDraftBtn' : 'submitAppBtn');
    const origHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> ${isDraft ? 'Saving...' : 'Submitting...'}`;

    const fd = new FormData(form);
    fd.append('is_draft', isDraft ? '1' : '0');

    fetch('<?= base_url('onboarding/' . $token . '/submit') ?>', {
        method: 'POST',
        body: fd
    })
    .then(r => r.json())
    .then(res => {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        if (res.status) {
            Swal.fire({ title: 'Success!', text: res.message, icon: 'success', confirmButtonColor: '#144d3b' }).then(() => {
                if (!isDraft) location.reload();
            });
        } else {
            const msg = res.messages ? Object.values(res.messages).join(' ') : (res.message || 'Submission failed.');
            Swal.fire('Error', msg, 'error');
        }
    })
    .catch(() => {
        btn.disabled = false;
        btn.innerHTML = origHtml;
        Swal.fire('Error', 'Network error occurred.', 'error');
    });
}

document.getElementById('saveDraftBtn').addEventListener('click', () => submitOnboarding(true));
document.getElementById('publicOnboardingForm').addEventListener('submit', e => {
    e.preventDefault();
    submitOnboarding(false);
});

document.querySelectorAll('#publicOnboardingForm input[type="file"]').forEach(input => {
    input.addEventListener('change', function () {
        let preview = this.parentElement.querySelector('.file-preview-box');
        if (!preview) {
            preview = document.createElement('div');
            preview.className = 'file-preview-box mt-2';
            this.parentElement.appendChild(preview);
        }
        preview.innerHTML = '';
        const file = this.files && this.files[0];
        if (!file) return;
        if (file.type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = URL.createObjectURL(file);
            img.style.maxHeight = '90px';
            img.style.borderRadius = '6px';
            img.className = 'border shadow-sm';
            preview.appendChild(img);
        } else {
            preview.innerHTML = `<span class="badge bg-secondary">${file.name}</span>`;
        }
    });
});
</script>
</body>
</html>
