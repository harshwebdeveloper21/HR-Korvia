<?= $this->extend("layout") ?>
<?= $this->section("content") ?>

<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 40px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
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
    #salaryGroupModal .modal-content,
    #salaryGroupModal .modal-header,
    #salaryGroupModal .modal-body,
    #salaryGroupModal .modal-footer {
        background-color: #ffffff !important;
    }
    #salaryGroupModal .modal-dialog {
        max-width: 520px !important;
        width: calc(100% - 24px) !important;
        margin: 1rem auto !important;
    }
    .sg-btn-primary {
        background: var(--hr-primary-text, #0b3d2e) !important;
        border: 1px solid var(--hr-primary-text, #0b3d2e) !important;
        color: #ffffff !important;
        border-radius: 6px !important;
        height: 36px;
        padding: 0 14px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .sg-btn-primary:hover {
        background: #082e23 !important;
        border-color: #082e23 !important;
        color: #ffffff !important;
    }
</style>

<div class="container-fluid py-3 hr-compact-mobile-page">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">
                        <i class="mdi mdi-account-group-outline me-2" style="color: var(--hr-primary-text, #0b3d2e);"></i>Salary Groups
                    </h4>
                    <small class="text-muted">Manage dynamic salary groups and their PF / PT applicability.</small>
                </div>
                <button type="button" id="sg_open_add_modal_btn" class="btn sg-btn-primary">
                    <i class="mdi mdi-plus"></i> Add Group
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>PF Applicable</th>
                            <th>PT Applicable</th>
                            <th>Status</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="sgPageTableBody">
                        <tr><td colspan="6" class="text-center text-muted">Loading...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Salary Group Modal -->
<div class="modal fade" id="salaryGroupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold mb-0" id="salaryGroupModalTitle">Add Salary Group</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="sg_page_edit_id" value="">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold mb-1">Group Name <span class="text-danger">*</span></label>
                        <input type="text" id="sg_page_name" class="form-control" placeholder="e.g. With PF &amp; PT">
                        <div class="text-danger mt-1 d-none" id="sg_name_error" style="font-size: 12px;">Group name is required.</div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold d-block mb-1">Deductions</label>
                        <div class="d-flex align-items-center gap-4 form-control bg-light" style="height: 40px;">
                            <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                                <input type="checkbox" id="sg_page_pf" checked style="width: 16px; height: 16px;">
                                <span>PF</span>
                            </label>
                            <label class="d-inline-flex align-items-center gap-2 mb-0" style="cursor: pointer;">
                                <input type="checkbox" id="sg_page_pt" checked style="width: 16px; height: 16px;">
                                <span>PT</span>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <label class="form-label fw-semibold mb-1">PT Amount (₹)</label>
                        <input type="number" id="sg_page_pt_amount" class="form-control" value="200" min="0" step="1" style="height: 40px;">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold mb-1">Status</label>
                        <select id="sg_page_status" class="form-select" style="height: 40px;">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="button" id="sg_page_save_btn" class="btn sg-btn-primary px-4">
                    <i class="mdi mdi-content-save-outline"></i> Save
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('salaryGroupModal');
    const sgModal = modalEl && window.bootstrap ? new bootstrap.Modal(modalEl) : null;

    function escHtml(s) {
        return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function resetGroupForm() {
        $('#sg_page_edit_id').val('');
        $('#sg_page_name').val('').removeClass('is-invalid');
        $('#sg_name_error').addClass('d-none');
        $('#sg_page_pf').prop('checked', true);
        $('#sg_page_pt').prop('checked', true);
        $('#sg_page_pt_amount').val('200');
        $('#sg_page_status').val('active');
    }

    function loadGroups() {
        const $tbody = $('#sgPageTableBody');
        $tbody.html('<tr><td colspan="6" class="text-center text-muted">Loading...</td></tr>');
        $.getJSON('<?= base_url('salary-groups/all') ?>', function (res) {
            const list = (res && res.data) ? res.data : [];
            if (!list.length) {
                $tbody.html('<tr><td colspan="6" class="text-center text-muted">No data found</td></tr>');
                return;
            }
            window._sgList = list;
            let html = '';
            list.forEach((g, idx) => {
                const active = (g.status ? g.status === 'active' : Number(g.is_active) === 1);
                html += `<tr>
                    <td>${idx + 1}</td>
                    <td class="fw-semibold">${escHtml(g.group_name)}</td>
                    <td>${Number(g.pf_enabled) === 1 ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                    <td>${Number(g.pt_enabled) === 1 ? '<span class="badge bg-success">Yes (₹' + parseFloat(g.pt_amount || 200).toFixed(0) + ')</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                    <td>
                        <button type="button" class="badge border-0 ${active ? 'bg-success' : 'bg-danger'}" style="cursor:pointer;"
                            onclick="toggleSalaryGroupStatus(${g.id}, '${active ? 'inactive' : 'active'}')" title="Click to toggle status">
                            ${active ? 'Active' : 'Inactive'}
                        </button>
                    </td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-sg-edit" onclick="editSalaryGroup(${g.id})">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-sg-del" data-id="${g.id}" onclick="deleteSalaryGroup(${g.id})">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </td>
                </tr>`;
            });
            $tbody.html(html);
        });
    }

    $('#sg_open_add_modal_btn').on('click', function () {
        resetGroupForm();
        $('#salaryGroupModalTitle').text('Add Salary Group');
        if (sgModal) sgModal.show();
        setTimeout(() => $('#sg_page_name').focus(), 200);
    });

    $('#sg_page_name').on('input', function () {
        if ($(this).val().trim()) {
            $(this).removeClass('is-invalid');
            $('#sg_name_error').addClass('d-none');
        }
    });

    $('#sg_page_save_btn').on('click', function () {
        const id = $('#sg_page_edit_id').val();
        const name = $('#sg_page_name').val().trim();
        if (!name) {
            $('#sg_page_name').addClass('is-invalid').focus();
            $('#sg_name_error').removeClass('d-none');
            return;
        }
        const $btn = $(this).prop('disabled', true);
        $.ajax({
            url: id ? `<?= base_url('salary-groups') ?>/${id}` : '<?= base_url('salary-groups') ?>',
            type: 'POST',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            contentType: 'application/json',
            data: JSON.stringify({
                name: name,
                pf_applicable: $('#sg_page_pf').is(':checked'),
                pt_applicable: $('#sg_page_pt').is(':checked'),
                pt_amount: parseFloat($('#sg_page_pt_amount').val()) || 200,
                status: $('#sg_page_status').val()
            }),
            success: function () {
                if (sgModal) sgModal.hide();
                Swal.fire({
                    icon: 'success',
                    title: 'Success!',
                    text: id ? 'Salary group updated.' : 'Salary group created.',
                    timer: 1500,
                    showConfirmButton: false
                });
                if (window.jQuery && $.fn.select2) {
        $('#sg_page_status').select2({
            width: '100%',
            dropdownParent: $('#salaryGroupModal'),
            minimumResultsForSearch: 8
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });
    }

    loadGroups();
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.messages) ? Object.values(xhr.responseJSON.messages).join(' ') : 'Failed to save.';
                Swal.fire('Error', msg, 'error');
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    window.editSalaryGroup = function (id) {
        const g = (window._sgList || []).find(item => Number(item.id) === Number(id));
        if (!g) return;
        const active = (g.status ? g.status === 'active' : Number(g.is_active) === 1);
        resetGroupForm();
        $('#sg_page_edit_id').val(g.id);
        $('#sg_page_name').val(g.group_name);
        $('#sg_page_pf').prop('checked', Number(g.pf_enabled) === 1);
        $('#sg_page_pt').prop('checked', Number(g.pt_enabled) === 1);
        $('#sg_page_pt_amount').val(g.pt_amount || 200);
        $('#sg_page_status').val(active ? 'active' : 'inactive');
        $('#salaryGroupModalTitle').text('Edit Salary Group');
        if (sgModal) sgModal.show();
        setTimeout(() => $('#sg_page_name').focus(), 200);
    };

    window.toggleSalaryGroupStatus = function (id, newStatus) {
        $.ajax({
            url: `<?= base_url('salary-groups') ?>/${id}`,
            type: 'POST',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            contentType: 'application/json',
            data: JSON.stringify({ status: newStatus }),
            success: function () {
                Swal.fire('Success!', `Status changed to ${newStatus}.`, 'success')
                    .then(() => loadGroups());
            },
            error: function () {
                Swal.fire('Error', 'Failed to update status.', 'error');
            }
        });
    };

    window.deleteSalaryGroup = function (id) {
        $.ajax({
            url: `<?= base_url('salary-groups') ?>/${id}`,
            type: 'DELETE',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            success: function (res) {
                Swal.fire('Success!', res.message || 'Salary group deleted.', 'success')
                    .then(() => loadGroups());
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete.';
                Swal.fire('Error', msg, 'error');
            }
        });
    };

    if (window.jQuery && $.fn.select2) {
        $('#sg_page_status').select2({
            width: '100%',
            dropdownParent: $('#salaryGroupModal'),
            minimumResultsForSearch: 8
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });
    }

    loadGroups();
});
</script>
<?= $this->endSection() ?>
