<?= $this->extend("layout") ?>
<?= $this->section("content") ?>

<div class="container-fluid py-3">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                <div>
                    <h4 class="fw-bold mb-1 text-dark">
                        <i class="mdi mdi-account-group-outline text-primary me-2"></i>Salary Groups
                    </h4>
                    <small class="text-muted">Manage dynamic salary groups and their PF / PT applicability.</small>
                </div>
            </div>

            <input type="hidden" id="sg_page_edit_id" value="">
            <div class="row g-3 mb-4 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Group Name <span class="text-danger">*</span></label>
                    <input type="text" id="sg_page_name" class="form-control" placeholder="e.g. With PF &amp; PT">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold d-block">Deductions</label>
                    <div class="d-flex align-items-center gap-4 form-control bg-light" style="height: 44px;">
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
                <div class="col-md-2">
                    <label class="form-label fw-semibold">PT Amount (₹)</label>
                    <input type="number" id="sg_page_pt_amount" class="form-control" value="200">
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold">Status</label>
                    <div class="d-flex gap-2">
                        <select id="sg_page_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                        <button type="button" id="sg_page_save_btn" class="btn hr-btnbg px-3">Save</button>
                        <button type="button" id="sg_page_reset_btn" class="btn btn-secondary px-3">Reset</button>
                    </div>
                </div>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    function escHtml(s) {
        return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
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
                        <button type="button" class="btn btn-sm btn-outline-primary btn-sg-edit"
                            data-id="${g.id}" data-name="${escHtml(g.group_name)}"
                            data-pf="${g.pf_enabled}" data-pt="${g.pt_enabled}"
                            data-pt-amount="${g.pt_amount || 200}" data-status="${active ? 'active' : 'inactive'}">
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

    $('#sg_page_save_btn').on('click', function () {
        const id = $('#sg_page_edit_id').val();
        const name = $('#sg_page_name').val().trim();
        if (!name) {
            Swal.fire('Validation', 'Group name is required.', 'warning');
            return;
        }
        $.ajax({
            url: id ? `<?= base_url('salary-groups') ?>/${id}` : '<?= base_url('salary-groups') ?>',
            type: id ? 'PUT' : 'POST',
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
                Swal.fire('Success!', id ? 'Salary group updated.' : 'Salary group created.', 'success')
                    .then(() => location.reload());
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.messages) ? Object.values(xhr.responseJSON.messages).join(' ') : 'Failed to save.';
                Swal.fire('Error', msg, 'error');
            }
        });
    });

    $('#sg_page_reset_btn').on('click', function () {
        $('#sg_page_edit_id').val('');
        $('#sg_page_name').val('');
        $('#sg_page_pf').prop('checked', true);
        $('#sg_page_pt').prop('checked', true);
        $('#sg_page_pt_amount').val('200');
        $('#sg_page_status').val('active');
    });

    $(document).on('click', '.btn-sg-edit', function () {
        $('#sg_page_edit_id').val($(this).data('id'));
        $('#sg_page_name').val($(this).data('name'));
        $('#sg_page_pf').prop('checked', Number($(this).data('pf')) === 1);
        $('#sg_page_pt').prop('checked', Number($(this).data('pt')) === 1);
        $('#sg_page_pt_amount').val($(this).data('pt-amount'));
        $('#sg_page_status').val($(this).data('status'));
    });

    window.toggleSalaryGroupStatus = function (id, newStatus) {
        $.ajax({
            url: `<?= base_url('salary-groups') ?>/${id}`,
            type: 'PUT',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            contentType: 'application/json',
            data: JSON.stringify({ status: newStatus }),
            success: function () {
                Swal.fire('Success!', `Status changed to ${newStatus}.`, 'success')
                    .then(() => location.reload());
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
                    .then(() => location.reload());
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to delete.';
                Swal.fire('Error', msg, 'error');
            }
        });
    };

    loadGroups();
});
</script>
<?= $this->endSection() ?>
