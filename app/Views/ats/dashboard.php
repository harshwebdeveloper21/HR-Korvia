<?= $this->extend("layout") ?>
<?= $this->section("content") ?>

<style>
    #atsTableBody .hr-act-wrap .hr-act-primary { width: 70px !important; }
    #atsTableBody .hr-act-wrap .hr-act-more { width: 35px !important; min-width: 35px !important; }
</style>

<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold mb-1 text-dark"><i class="mdi mdi-account-search text-primary me-2"></i>ATS &amp; Employee Onboarding</h4>
            <small class="text-muted">Send onboarding invitations, track submissions, review applications, and onboard employees.</small>
        </div>
        <button type="button" class="btn hr-btnbg" data-bs-toggle="modal" data-bs-target="#atsInviteModal">
            <i class="mdi mdi-email-plus-outline me-1"></i> Send Employee Invitation
        </button>
    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-2 col-6"><div class="card border-0 shadow-sm text-center p-3"><small class="text-muted">Total Sent</small><h4 class="fw-bold mb-0" id="sum_total">0</h4></div></div>
        <div class="col-md-2 col-6"><div class="card border-0 shadow-sm text-center p-3"><small class="text-muted">Pending</small><h4 class="fw-bold text-warning mb-0" id="sum_pending">0</h4></div></div>
        <div class="col-md-2 col-6"><div class="card border-0 shadow-sm text-center p-3"><small class="text-muted">Submitted</small><h4 class="fw-bold text-info mb-0" id="sum_submitted">0</h4></div></div>
        <div class="col-md-2 col-6"><div class="card border-0 shadow-sm text-center p-3"><small class="text-muted">Under Review</small><h4 class="fw-bold text-primary mb-0" id="sum_review">0</h4></div></div>
        <div class="col-md-2 col-6"><div class="card border-0 shadow-sm text-center p-3"><small class="text-muted">Accepted</small><h4 class="fw-bold text-success mb-0" id="sum_accepted">0</h4></div></div>
        <div class="col-md-2 col-6"><div class="card border-0 shadow-sm text-center p-3"><small class="text-muted">Rejected</small><h4 class="fw-bold text-danger mb-0" id="sum_rejected">0</h4></div></div>
    </div>

    <!-- Filters & Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-2 mb-3">
                <div class="col-md-3"><input type="text" id="ats_search" class="form-control" placeholder="Search name, email, phone..."></div>
                <div class="col-md-3">
                    <select id="ats_status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="invitation_sent">Invitation Sent</option>
                        <option value="form_pending">Form Pending</option>
                        <option value="submitted">Submitted</option>
                        <option value="under_review">Under Review</option>
                        <option value="correction_requested">Correction Requested</option>
                        <option value="accepted">Accepted</option>
                        <option value="rejected">Rejected</option>
                        <option value="expired">Invitation Expired</option>
                    </select>
                </div>
                <div class="col-md-2"><input type="date" id="ats_from" class="form-control"></div>
                <div class="col-md-2"><input type="date" id="ats_to" class="form-control"></div>
                <div class="col-md-2"><button type="button" id="ats_filter_btn" class="btn hr-btnbg w-100">Filter</button></div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Candidate</th>
                            <th>Contact</th>
                            <th>Department / Designation</th>
                            <th>Invited On</th>
                            <th>Submitted On</th>
                            <th>Status</th>
                            <th class="text-center" style="min-width: 145px;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="atsTableBody">
                        <tr><td colspan="7" class="text-center text-muted">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Send Invitation Modal -->
<div class="modal fade" id="atsInviteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 640px;">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send Employee Onboarding Invitation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Candidate Name *</label>
                        <input type="text" id="inv_name" class="form-control" required>
                        <div class="invalid-feedback">Candidate Name is required.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Candidate Email *</label>
                        <input type="email" id="inv_email" class="form-control" required>
                        <div class="invalid-feedback">Valid Candidate Email is required.</div>
                    </div>
                    <div class="col-md-4"><label class="form-label">Contact Number</label><input type="text" id="inv_phone" class="form-control"></div>
                    <div class="col-md-4">
                        <label class="form-label">Branch</label>
                        <select id="inv_branch" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($branches as $b): ?><option value="<?= (int) $b['id'] ?>"><?= esc($b['name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Department</label>
                        <select id="inv_dept" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($departments as $d): ?><option value="<?= (int) $d['id'] ?>"><?= esc($d['department_name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Designation</label>
                        <select id="inv_desig" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($designations as $des): ?><option value="<?= (int) $des['id'] ?>"><?= esc($des['designation_name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Proposed Joining Date</label><input type="date" id="inv_joining" class="form-control"></div>
                    <div class="col-md-4">
                        <label class="form-label">Employment Type</label>
                        <select id="inv_type" class="form-select">
                            <option value="Full-Time">Full-Time</option>
                            <option value="Part-Time">Part-Time</option>
                            <option value="Contract">Contract</option>
                            <option value="Intern">Intern</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Reporting Manager</label>
                        <select id="inv_manager" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($managers as $m): ?><option value="<?= (int) $m['id'] ?>"><?= esc($m['username']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4"><label class="form-label">Salary / CTC (₹)</label><input type="number" id="inv_salary" class="form-control" min="0" step="any" placeholder="Optional" onkeydown="if(event.key==='-'||event.key==='e')event.preventDefault();" oninput="if(parseFloat(this.value)<0)this.value=0;"></div>
                    <div class="col-md-4">
                        <label class="form-label">Salary Group</label>
                        <select id="inv_sg" class="form-select">
                            <option value="">-- Select --</option>
                            <?php foreach ($salaryGroups as $sg): ?><option value="<?= (int) $sg['id'] ?>"><?= esc($sg['group_name']) ?></option><?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12"><label class="form-label">Additional Notes</label><textarea id="inv_notes" class="form-control" rows="2"></textarea></div>
                    <div class="col-12">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="inv_send_whatsapp" checked>
                            <label class="form-check-label small fw-semibold" for="inv_send_whatsapp">
                                <i class="mdi mdi-whatsapp text-success me-1"></i>Also send onboarding invitation link on WhatsApp (if mobile number is entered)
                            </label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="sendInviteBtn" class="btn hr-btnbg">Send Invitation</button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const badgeMap = {
        invitation_sent: 'bg-secondary',
        form_pending: 'bg-warning text-dark',
        submitted: 'bg-info text-dark',
        under_review: 'bg-primary',
        correction_requested: 'bg-warning text-dark',
        accepted: 'bg-success',
        rejected: 'bg-danger',
        expired: 'bg-dark'
    };

    const atsRowsMap = {};

    function escHtml(s) {
        return String(s ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;', '<':'&lt;', '>':'&gt;', '"':'&quot;', "'":'&#39;' }[m]));
    }

    function loadAtsList() {
        $.getJSON('<?= base_url('api/ats/list') ?>', {
            search: $('#ats_search').val(),
            status: $('#ats_status').val(),
            from_date: $('#ats_from').val(),
            to_date: $('#ats_to').val()
        }, function (res) {
            if (res.summary) {
                $('#sum_total').text(res.summary.total);
                $('#sum_pending').text(res.summary.pending);
                $('#sum_submitted').text(res.summary.submitted);
                $('#sum_review').text(res.summary.under_review);
                $('#sum_accepted').text(res.summary.accepted);
                $('#sum_rejected').text(res.summary.rejected);
            }
            const rows = res.data || [];
            if (!rows.length) {
                $('#atsTableBody').html('<tr><td colspan="7" class="text-center text-muted">No invitations found</td></tr>');
                return;
            }
            let html = '';
            rows.forEach(r => {
                atsRowsMap[r.id] = r;
                const cls = badgeMap[r.status] || 'bg-secondary';
                const welcomeItem = r.status === 'accepted'
                    ? `<li>
                        <button type="button" class="dropdown-item" onclick="sendWelcomeMail(${r.id}, this)">
                            <i class="mdi mdi-email-check-outline text-success me-1"></i> Send Welcome Mail
                        </button>
                       </li>`
                    : '';
                const waItem = `<li>
                        <button type="button" class="dropdown-item" onclick="sendAtsWhatsApp(${r.id})">
                            <i class="mdi mdi-whatsapp text-success me-1"></i> Send WhatsApp
                        </button>
                    </li>`;
                const actionMenu = `<div class="dropdown">
                        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="More Actions">
                            <i class="mdi mdi-dots-horizontal"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                            ${welcomeItem}
                            ${waItem}
                            <li>
                                <button type="button" class="dropdown-item text-danger" onclick="deleteAtsInvitation(${r.id})">
                                    <i class="mdi mdi-delete-outline me-1"></i> Delete
                                </button>
                            </li>
                        </ul>
                    </div>`;
                html += `<tr>
                    <td><div class="fw-semibold">${r.candidate_name}</div><small class="text-muted">${r.candidate_email}</small></td>
                    <td>${r.contact_number || 'N/A'}</td>
                    <td>${r.department_name || '-'} / ${r.designation_name || '-'}</td>
                    <td>${r.created_at ? r.created_at.substring(0, 10) : '-'}</td>
                    <td>${r.submitted_at ? r.submitted_at.substring(0, 10) : '-'}</td>
                    <td><span class="badge ${cls}">${r.status.replace(/_/g, ' ').toUpperCase()}</span></td>
                    <td class="text-center text-nowrap" style="min-width: 145px;">
                        <div class="d-inline-flex align-items-center justify-content-center gap-2">
                            <a href="<?= base_url('ats/review') ?>/${r.id}" class="btn btn-sm btn-outline-primary">Review</a>
                            ${actionMenu}
                        </div>
                    </td>
                </tr>`;
            });
            $('#atsTableBody').html(html);
        });
    }

    $('#ats_filter_btn').on('click', loadAtsList);

    $('#sendInviteBtn').on('click', function () {
        const nameVal  = $('#inv_name').val().trim();
        const emailVal = $('#inv_email').val().trim();
        const emailOk  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal);

        $('#inv_name').toggleClass('is-invalid', !nameVal);
        $('#inv_email').toggleClass('is-invalid', !emailOk);

        if (!nameVal || !emailOk) {
            Swal.fire('Validation Error', 'Please enter a valid Candidate Name and Email.', 'warning');
            return;
        }

        const $btn = $(this);
        const origHtml = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Sending...');

        const payload = {
            candidate_name: $('#inv_name').val().trim(),
            candidate_email: $('#inv_email').val().trim(),
            contact_number: $('#inv_phone').val().trim(),
            branch_id: $('#inv_branch').val(),
            department_id: $('#inv_dept').val(),
            designation_id: $('#inv_desig').val(),
            joining_date: $('#inv_joining').val(),
            employment_type: $('#inv_type').val(),
            reporting_manager_id: $('#inv_manager').val(),
            salary_ctc: $('#inv_salary').val(),
            salary_group_id: $('#inv_sg').val(),
            additional_notes: $('#inv_notes').val().trim(),
            send_whatsapp: $('#inv_send_whatsapp').is(':checked') ? 1 : 0
        };
        $.ajax({
            url: '<?= base_url('api/ats/invite') ?>',
            type: 'POST',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function (res) {
                $btn.prop('disabled', false).html(origHtml);
                $('#atsInviteModal').modal('hide');
                loadAtsList();
                const waNoteHtml = res.whatsapp_notice
                    ? `<div class="small text-muted mb-2"><i class="mdi mdi-whatsapp text-success me-1"></i>${escHtml(res.whatsapp_notice)}</div>`
                    : '';
                const linkHtml = res.onboarding_url
                    ? `<p class="mb-2">${escHtml(res.message || 'Invitation sent.')}</p>${waNoteHtml}<input type="text" class="form-control form-control-sm" value="${escHtml(res.onboarding_url)}" readonly onclick="this.select()">`
                    : (escHtml(res.message || 'Invitation sent.') + waNoteHtml);
                Swal.fire({ title: 'Sent!', html: linkHtml, icon: 'success' });
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(origHtml);
                const msg = (xhr.responseJSON && xhr.responseJSON.messages) ? Object.values(xhr.responseJSON.messages).join(' ') : 'Failed to send invitation.';
                Swal.fire('Error', msg, 'error');
            }
        });
    });

    window.sendAtsWhatsApp = function (id) {
        const r = atsRowsMap[id] || {};
        const safeName = escHtml(r.candidate_name || 'Candidate');
        const safeMob  = escHtml((r.contact_number && r.contact_number !== 'N/A') ? r.contact_number : '');
        const isAcc    = r.status === 'accepted';
        const subHint  = isAcc
            ? 'Sends your Onboarding Welcome message template (or custom message below).'
            : 'Sends the onboarding registration link directly via Personal WhatsApp (or custom message below).';

        Swal.fire({
            title: 'Send WhatsApp',
            width: '480px',
            html: `
                <div style="text-align:left; font-size:13.5px;">
                    <p class="mb-2">Send WhatsApp message to <strong>${safeName}</strong>:</p>
                    <label class="form-label fw-semibold small mb-1">WhatsApp Mobile Number</label>
                    <input id="swalAtsWaMob" type="text" class="form-control form-control-sm mb-2" value="${safeMob}" placeholder="10-digit Indian or international mobile">
                    <label class="form-label fw-semibold small mb-1">Message (Optional)</label>
                    <textarea id="swalAtsWaMsg" class="form-control form-control-sm" rows="3" placeholder="Leave blank for automatic welcome/invitation message"></textarea>
                    <div class="form-check mt-2">
                        <input class="form-check-input" type="checkbox" id="swalAtsWaSave">
                        <label class="form-check-label small" for="swalAtsWaSave">Also update candidate&apos;s saved Contact Number</label>
                    </div>
                    <small class="text-muted d-block mt-1">${subHint} 10-digit Indian numbers add 91 automatically.</small>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Send WhatsApp',
            cancelButtonText: 'Cancel',
            buttonsStyling: false,
            customClass: {
                confirmButton: 'hr-btnbg me-2',
                cancelButton: 'btn btn-light border btn-sm'
            },
            showLoaderOnConfirm: true,
            preConfirm: () => {
                const mobile      = (document.getElementById('swalAtsWaMob')?.value || '').trim();
                const message     = (document.getElementById('swalAtsWaMsg')?.value || '').trim();
                const saveContact = Boolean(document.getElementById('swalAtsWaSave')?.checked);
                if (!mobile) {
                    Swal.showValidationMessage('Please enter a mobile number.');
                    return false;
                }
                return fetch(`<?= base_url('api/ats/send-whatsapp') ?>/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        '<?= csrf_header() ?>': '<?= csrf_hash() ?>'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({ mobile, message, save_contact: saveContact })
                })
                    .then(async resp => ({ ok: resp.ok, data: await resp.json() }))
                    .then(({ ok, data }) => {
                        if (!ok || !data.status) {
                            const errMsg = data?.messages ? Object.values(data.messages).join(' ') : (data?.message || 'Unable to send WhatsApp message.');
                            throw new Error(errMsg);
                        }
                        return { ...data, saveContact };
                    })
                    .catch(err => {
                        Swal.showValidationMessage(err.message || 'Failed to send WhatsApp.');
                    });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then(result => {
            if (result.isConfirmed && result.value) {
                if (result.value.saveContact) {
                    loadAtsList();
                }
                Swal.fire({
                    icon: 'success',
                    title: 'Sent!',
                    text: (result.value.message || 'WhatsApp message sent.') + (result.value.message_id ? ` (ID: ${result.value.message_id})` : ''),
                    confirmButtonText: 'OK',
                    buttonsStyling: false,
                    customClass: { confirmButton: 'hr-btnbg' }
                });
            }
        });
    };

    window.sendWelcomeMail = function (id, btn) {
        const $btn = $(btn);
        const orig = $btn.html();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');
        $.ajax({
            url: `<?= base_url('api/ats/send-welcome') ?>/${id}`,
            type: 'POST',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            success: function (res) {
                $btn.prop('disabled', false).html(orig);
                Swal.fire('Sent!', res.message || 'Welcome email sent.', 'success');
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html(orig);
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to send welcome email.';
                Swal.fire('Error', msg, 'error');
            }
        });
    };

    window.deleteAtsInvitation = function (id) {
        Swal.fire({
            title: 'Delete Invitation?',
            text: 'This will remove the invitation and its submitted application.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Yes, Delete'
        }).then(res => {
            if (!res.isConfirmed) return;
            $.ajax({
                url: `<?= base_url('api/ats/delete') ?>/${id}`,
                type: 'POST',
                headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
                success: function (r) {
                    Swal.fire('Deleted!', r.message || 'Invitation deleted.', 'success');
                    loadAtsList();
                },
                error: function () {
                    Swal.fire('Error', 'Failed to delete invitation.', 'error');
                }
            });
        });
    };

    loadAtsList();
});
</script>
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 12px !important;
        padding-right: 34px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 0.85rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: 14px 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('.content-wrapper select').not('.dataTables_length select').each(function () {
            if ($(this).hasClass('select2-hidden-accessible')) return;
            var $modal = $(this).closest('.modal');
            $(this).select2({
                width: '100%',
                dropdownParent: $modal.length ? $modal : $(document.body),
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
    }
});
</script>
<?= $this->endSection() ?>
