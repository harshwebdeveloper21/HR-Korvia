<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .mbp-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px 22px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        margin-bottom: 18px;
    }
    .mbp-table thead th {
        background: #0f4a33 !important;
        color: #ffffff !important;
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        border-color: #0f4a33 !important;
        padding: 10px 14px;
        white-space: nowrap;
    }
    .mbp-table tbody td {
        padding: 11px 14px;
        vertical-align: middle;
        font-size: 13.5px;
    }
    .mbp-check {
        width: 18px;
        height: 18px;
        cursor: pointer;
        accent-color: #0f4a33;
    }
    .mbp-pill-gps {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
        margin-left: 6px;
    }
    .mbp-pill-gps.ok { background: #cffafe; color: #0e7490; }
    .mbp-pill-gps.none { background: #e2e8f0; color: #475569; }
    .mbp-pill-main {
        display: inline-block;
        font-size: 11px;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 4px;
        margin-left: 6px;
        background: #dcfce7;
        color: #166534;
    }
    .mbp-count-badge {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
    }
    .mbp-count-badge.active {
        background: #dcfce7;
        color: #166534;
        border-color: #86efac;
    }
    .mbp-branch-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 3px 10px;
        font-size: 11.5px;
        margin: 2px 4px 2px 0;
        color: #0f172a;
    }
    .mbp-io-tag {
        font-size: 10px;
        font-weight: 700;
        padding: 1px 5px;
        border-radius: 4px;
    }
    .mbp-io-in  { background: #dcfce7; color: #166534; }
    .mbp-io-out { background: #e0f2fe; color: #0369a1; }

    /* Theme-matched Toolbar Buttons */
    .mbp-btn {
        height: 36px !important;
        padding: 0 14px !important;
        border-radius: 6px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px;
        white-space: nowrap;
        transition: all 0.15s ease;
    }
    .mbp-btn-outline-theme {
        background: #ffffff !important;
        color: var(--hr-primary-text, #0f4a33) !important;
        border: 1px solid var(--hr-primary-text, #0f4a33) !important;
    }
    .mbp-btn-outline-theme:hover {
        background: var(--hr-primary-text, #0f4a33) !important;
        color: #ffffff !important;
    }
    .mbp-btn-neutral {
        background: #ffffff !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1 !important;
    }
    .mbp-btn-neutral:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    .mbp-btn-primary {
        background: var(--hr-primary-text, #0f4a33) !important;
        color: #ffffff !important;
        border: 1px solid var(--hr-primary-text, #0f4a33) !important;
    }
    .mbp-btn-primary:hover {
        opacity: 0.92;
        color: #ffffff !important;
    }

    /* Clean Select2 multi-select chips matching theme */
    .mbp-card .select2-container--default .select2-selection--multiple {
        min-height: 38px !important;
        max-height: 92px;
        overflow-y: auto;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 3px 26px 3px 6px !important;
        background: #ffffff !important;
    }
    .mbp-card .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background-color: rgba(var(--hr-primary-rgb, 15, 74, 51), 0.1) !important;
        color: var(--hr-primary-text, #0f4a33) !important;
        border: 1px solid rgba(var(--hr-primary-rgb, 15, 74, 51), 0.25) !important;
        border-radius: 5px !important;
        font-size: 11.5px !important;
        font-weight: 600 !important;
        padding: 2px 8px !important;
        margin: 2px 4px 2px 0 !important;
    }
    .mbp-card .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: var(--hr-primary-text, #0f4a33) !important;
        margin-right: 5px !important;
        font-weight: 700 !important;
    }
    .mbp-card .select2-container--default .select2-selection--multiple .select2-selection__choice__remove:hover {
        background: transparent !important;
        color: #dc2626 !important;
    }
    .mbp-card #mbp_source_branch_id {
        height: 38px;
        border: 1px solid #cbd5e1;
        border-radius: 6px;
        font-size: 13.5px;
    }
</style>

<div class="container-fluid py-2 px-0 px-sm-2 hr-compact-mobile-page">
    <!-- Assign Multi-Branch Permissions Card -->
    <div class="mbp-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3" style="border-bottom: 1px solid #e2e8f0;">
            <div>
                <h4 class="fw-bold mb-1 text-dark">
                    <i class="mdi mdi-map-marker-multiple-outline me-2" style="color: #0f4a33;"></i>Multi-Branch Check-In / Check-Out Permissions
                </h4>
                <small class="text-muted">Select a Branch (auto-selects all employees of that branch) or select specific employee(s), then choose allowed check-in/check-out branches.</small>
            </div>
            <span id="mbpSelectedCountBadge" class="mbp-count-badge">No branches selected</span>
        </div>

        <div class="row g-3 align-items-start mb-3">
            <div class="col-12 col-md-4">
                <label for="mbp_source_branch_id" class="form-label mb-1" style="font-weight: 500; color: #334155;">Select Branch</label>
                <select id="mbp_source_branch_id" class="form-select">
                    <option value="">All Branches</option>
                    <?php
                        $brEmpCounts = [];
                        foreach (($employees ?? []) as $emp) {
                            $eb = (int) ($emp['branch_id'] ?? 0);
                            if ($eb > 0) {
                                $brEmpCounts[$eb] = ($brEmpCounts[$eb] ?? 0) + 1;
                            }
                        }
                    ?>
                    <?php foreach (($branches ?? []) as $br): ?>
                        <?php $cnt = (int) ($brEmpCounts[(int) $br['id']] ?? 0); ?>
                        <option value="<?= (int) $br['id'] ?>">
                            <?= esc($br['name']) ?> (<?= $cnt ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-8">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <label for="mbp_employee_id" class="form-label mb-0" style="font-weight: 500; color: #334155;">Employees <span class="text-danger">*</span></label>
                    <small id="mbpAutoEmpBadge" class="fw-semibold d-none" style="color: var(--hr-primary-text, #0f4a33);"></small>
                </div>
                <select id="mbp_employee_id" class="form-select" multiple="multiple">
                    <?php foreach (($employees ?? []) as $emp): ?>
                        <?php
                            $fullName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
                            if ($fullName === '') $fullName = (string) ($emp['username'] ?? 'Employee');
                            $codePart = !empty($emp['emp_code']) ? ' (' . $emp['emp_code'] . ')' : '';
                            $brPart   = !empty($emp['branch_name']) ? ' — ' . $emp['branch_name'] : '';
                        ?>
                        <option value="<?= (int) $emp['id'] ?>" data-main-branch="<?= (int) ($emp['branch_id'] ?? 0) ?>" data-main-branch-name="<?= esc($emp['branch_name'] ?? 'Unassigned') ?>">
                            <?= esc($fullName . $codePart . $brPart) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end align-items-center gap-2 mb-3">
            <button type="button" class="btn mbp-btn mbp-btn-outline-theme" id="btnMbpSelectAll">
                <i class="mdi mdi-checkbox-multiple-marked-outline"></i>Allow All Branches
            </button>
            <button type="button" class="btn mbp-btn mbp-btn-neutral" id="btnMbpClearAll">
                <i class="mdi mdi-close-box-multiple-outline"></i>Clear
            </button>
            <button type="button" class="btn mbp-btn mbp-btn-primary" id="btnMbpSave">
                <i class="mdi mdi-content-save-outline"></i>Save Permissions
            </button>
        </div>

        <div id="mbpAlert" class="alert py-2 px-3 d-none mb-3" style="font-size: 13px;"></div>

        <!-- All Branches Permission Table -->
        <div class="table-responsive border rounded">
            <table class="table table-hover align-middle mb-0 mbp-table" id="mbpBranchesTable">
                <thead>
                    <tr>
                        <th>BRANCH</th>
                        <th class="text-center" style="width: 120px;">ALLOWED</th>
                        <th class="text-center" style="width: 120px;">CHECK-IN</th>
                        <th class="text-center" style="width: 120px;">CHECK-OUT</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($branches)): ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No active branches found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($branches as $br): ?>
                        <?php
                            $bid    = (int) $br['id'];
                            $hasGps = !empty($br['latitude']) && !empty($br['longitude']);
                            $rad    = (int) ($br['radius'] ?? 100) ?: 100;
                        ?>
                        <tr class="js-mbp-row" data-branch-id="<?= $bid ?>">
                            <td>
                                <span class="fw-semibold text-dark"><?= esc($br['name']) ?></span>
                                <?php if ($hasGps): ?>
                                    <span class="mbp-pill-gps ok"><?= $rad ?>m</span>
                                <?php else: ?>
                                    <span class="mbp-pill-gps none">No GPS set</span>
                                <?php endif; ?>
                                <span class="mbp-pill-main d-none js-main-branch-tag">Main Branch</span>
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="mbp-check js-mbp-allowed" data-branch-id="<?= $bid ?>" aria-label="Allow <?= esc($br['name']) ?>">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="mbp-check js-mbp-in" data-branch-id="<?= $bid ?>" aria-label="Allow Check-In <?= esc($br['name']) ?>">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="mbp-check js-mbp-out" data-branch-id="<?= $bid ?>" aria-label="Allow Check-Out <?= esc($br['name']) ?>">
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Configured Employees Summary Card -->
    <div class="mbp-card">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0 text-dark">Employees with Multi-Branch Access</h5>
                <small class="text-muted">Employees allowed to check in / check out across multiple branches.</small>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle w-100 mbp-table" id="mbpSummaryTable">
                <thead>
                    <tr>
                        <th style="width: 55px;" class="text-center">#</th>
                        <th>EMPLOYEE</th>
                        <th>MAIN BRANCH</th>
                        <th>ALLOWED ADDITIONAL BRANCHES</th>
                        <th class="text-center" style="width: 110px;">ACTION</th>
                    </tr>
                </thead>
                <tbody id="mbpSummaryBody">
                    <?php foreach (($summary ?? []) as $idx => $row): ?>
                    <tr>
                        <td class="text-center text-muted fw-semibold"><?= $idx + 1 ?></td>
                        <td>
                            <div class="fw-semibold text-dark"><?= esc($row['employee_name']) ?></div>
                            <?php if (!empty($row['emp_code'])): ?>
                                <small class="text-muted"><?= esc($row['emp_code']) ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?= esc($row['main_branch_name']) ?></td>
                        <td>
                            <?php foreach ($row['branches'] as $b): ?>
                                <span class="mbp-branch-chip">
                                    <span><?= esc($b['branch_name']) ?></span>
                                    <?php if ((int) $b['allow_check_in'] === 1): ?><span class="mbp-io-tag mbp-io-in">IN</span><?php endif; ?>
                                    <?php if ((int) $b['allow_check_out'] === 1): ?><span class="mbp-io-tag mbp-io-out">OUT</span><?php endif; ?>
                                </span>
                            <?php endforeach; ?>
                        </td>
                        <td class="text-center text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-primary me-1 js-mbp-edit-user" data-user-id="<?= (int) $row['user_id'] ?>" title="Edit">
                                <i class="mdi mdi-pencil"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger js-mbp-del-user" data-user-id="<?= (int) $row['user_id'] ?>" title="Clear Permissions">
                                <i class="mdi mdi-delete"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const token = localStorage.getItem('token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};
    let summaryTable = null;

    if ($.fn.select2) {
        $('#mbp_employee_id').select2({
            placeholder: 'Select Branch or pick employee(s)...',
            allowClear: true,
            width: '100%'
        });
    }

    function updateSelectedEmpBadge() {
        const vals = $('#mbp_employee_id').val() || [];
        const $badge = $('#mbpAutoEmpBadge');
        if (!vals.length) {
            $badge.addClass('d-none').text('');
        } else {
            $badge.removeClass('d-none').text(`${vals.length} employee${vals.length > 1 ? 's' : ''} selected`);
        }
    }

    $('#mbp_source_branch_id').on('change', function () {
        const bid = String($(this).val() || '');
        resetBranchCheckboxes();
        $('#mbpAlert').addClass('d-none');

        if (!bid) {
            $('#mbp_employee_id').val([]).trigger('change');
            updateSelectedEmpBadge();
            return;
        }

        const matchedIds = [];
        $('#mbp_employee_id option').each(function () {
            if (String($(this).attr('data-main-branch') || '') === bid) {
                matchedIds.push($(this).val());
            }
        });

        const $mainRow = $(`.js-mbp-row[data-branch-id="${bid}"]`);
        $mainRow.find('.js-main-branch-tag').removeClass('d-none');
        $mainRow.find('.js-mbp-allowed, .js-mbp-in, .js-mbp-out').prop('checked', true);

        $('#mbp_employee_id').val(matchedIds).trigger('change');
        updateSelectedEmpBadge();
        updateSelectedCount();

        if (!matchedIds.length) {
            $('#mbpAlert').removeClass('d-none alert-success').addClass('alert-warning').text('No active employees belong to the selected branch.');
        }
    });

    function initSummaryDataTable() {
        if (summaryTable) summaryTable.destroy();
        if ($.fn.DataTable) {
            summaryTable = $('#mbpSummaryTable').DataTable({
                pageLength: 10,
                ordering: false,
                language: { emptyTable: 'No employees have additional multi-branch permissions configured yet.' }
            });
        }
    }
    initSummaryDataTable();

    function escHtml(s) {
        return $('<div>').text(s ?? '').html();
    }

    function updateSelectedCount() {
        let count = 0;
        $('.js-mbp-row').each(function () {
            if ($(this).find('.js-mbp-in').is(':checked') || $(this).find('.js-mbp-out').is(':checked')) {
                count++;
            }
        });
        const $badge = $('#mbpSelectedCountBadge');
        if (count === 0) {
            $badge.removeClass('active').text('No branches selected');
        } else {
            $badge.addClass('active').text(`${count} branch${count > 1 ? 'es' : ''} selected`);
        }
    }

    function resetBranchCheckboxes() {
        $('.js-mbp-allowed, .js-mbp-in, .js-mbp-out').prop('checked', false);
        $('.js-main-branch-tag').addClass('d-none');
        updateSelectedCount();
    }

    function loadUserPermissions(selectedVals) {
        const vals = Array.isArray(selectedVals) ? selectedVals.filter(Boolean) : (selectedVals ? [selectedVals] : []);
        $('.js-main-branch-tag').addClass('d-none');
        updateSelectedEmpBadge();

        if (vals.length === 1) {
            const userId = vals[0];
            resetBranchCheckboxes();
            $('#mbpAlert').addClass('d-none');
            const $opt = $(`#mbp_employee_id option[value="${userId}"]`);
            const mainBranchId = Number($opt.attr('data-main-branch') || 0);
            if (mainBranchId > 0) {
                $(`.js-mbp-row[data-branch-id="${mainBranchId}"] .js-main-branch-tag`).removeClass('d-none');
            }
            $.ajax({
                url: `<?= base_url('api/multi-branch-permissions/user') ?>/${userId}`,
                type: 'GET',
                headers: authHeaders,
                success: function (res) {
                    if (!res || !res.status) return;
                    const perms = Array.isArray(res.permissions) ? res.permissions : [];
                    if (mainBranchId > 0) {
                        $(`.js-mbp-row[data-branch-id="${mainBranchId}"]`).find('.js-mbp-allowed, .js-mbp-in, .js-mbp-out').prop('checked', true);
                    }
                    perms.forEach(function (p) {
                        const $row = $(`.js-mbp-row[data-branch-id="${p.branch_id}"]`);
                        if (!$row.length) return;
                        const allowIn = Number(p.allow_check_in || 0) === 1;
                        const allowOut = Number(p.allow_check_out || 0) === 1;
                        $row.find('.js-mbp-in').prop('checked', allowIn);
                        $row.find('.js-mbp-out').prop('checked', allowOut);
                        $row.find('.js-mbp-allowed').prop('checked', allowIn || allowOut);
                    });
                    updateSelectedCount();
                }
            });
        } else {
            const srcBranch = $('#mbp_source_branch_id').val();
            if (srcBranch) {
                $(`.js-mbp-row[data-branch-id="${srcBranch}"] .js-main-branch-tag`).removeClass('d-none');
            }
        }
    }

    function renderSummaryRows(list) {
        if (summaryTable) {
            summaryTable.destroy();
            summaryTable = null;
        }
        const $tbody = $('#mbpSummaryBody').empty();
        (list || []).forEach(function (row, idx) {
            const chips = (row.branches || []).map(function (b) {
                const inTag = Number(b.allow_check_in) === 1 ? '<span class="mbp-io-tag mbp-io-in">IN</span>' : '';
                const outTag = Number(b.allow_check_out) === 1 ? '<span class="mbp-io-tag mbp-io-out">OUT</span>' : '';
                return `<span class="mbp-branch-chip"><span>${escHtml(b.branch_name)}</span>${inTag}${outTag}</span>`;
            }).join('');

            $tbody.append(`
                <tr>
                    <td class="text-center text-muted fw-semibold">${idx + 1}</td>
                    <td>
                        <div class="fw-semibold text-dark">${escHtml(row.employee_name)}</div>
                        ${row.emp_code ? `<small class="text-muted">${escHtml(row.emp_code)}</small>` : ''}
                    </td>
                    <td>${escHtml(row.main_branch_name)}</td>
                    <td>${chips}</td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary me-1 js-mbp-edit-user" data-user-id="${row.user_id}" title="Edit">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger js-mbp-del-user" data-user-id="${row.user_id}" title="Clear Permissions">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </td>
                </tr>
            `);
        });
        initSummaryDataTable();
    }

    $('#mbp_employee_id').on('change', function () {
        loadUserPermissions($(this).val());
    });

    $(document).on('change', '.js-mbp-allowed', function () {
        const checked = $(this).is(':checked');
        const $row = $(this).closest('tr');
        $row.find('.js-mbp-in, .js-mbp-out').prop('checked', checked);
        updateSelectedCount();
    });

    $(document).on('change', '.js-mbp-in, .js-mbp-out', function () {
        const $row = $(this).closest('tr');
        const anyChecked = $row.find('.js-mbp-in').is(':checked') || $row.find('.js-mbp-out').is(':checked');
        $row.find('.js-mbp-allowed').prop('checked', anyChecked);
        updateSelectedCount();
    });

    $('#btnMbpSelectAll').on('click', function () {
        $('.js-mbp-allowed, .js-mbp-in, .js-mbp-out').prop('checked', true);
        updateSelectedCount();
    });

    $('#btnMbpClearAll').on('click', function () {
        $('.js-mbp-allowed, .js-mbp-in, .js-mbp-out').prop('checked', false);
        updateSelectedCount();
    });

    $('#btnMbpSave').on('click', function () {
        const selectedIds = ($('#mbp_employee_id').val() || []).filter(Boolean).map(Number);
        const sourceBranchId = Number($('#mbp_source_branch_id').val() || 0);
        if (!selectedIds.length && !sourceBranchId) {
            $('#mbpAlert').removeClass('d-none alert-success alert-warning').addClass('alert-danger').text('Please select a Branch or at least one Employee first.');
            return;
        }

        const permissions = [];
        $('.js-mbp-row').each(function () {
            const bid = Number($(this).data('branch-id'));
            const allowIn = $(this).find('.js-mbp-in').is(':checked') ? 1 : 0;
            const allowOut = $(this).find('.js-mbp-out').is(':checked') ? 1 : 0;
            if (allowIn || allowOut) {
                permissions.push({
                    branch_id: bid,
                    allow_check_in: allowIn,
                    allow_check_out: allowOut
                });
            }
        });

        const $btn = $(this).prop('disabled', true);
        $('#mbpAlert').addClass('d-none');

        $.ajax({
            url: '<?= base_url('api/multi-branch-permissions/save') ?>',
            type: 'POST',
            headers: authHeaders,
            contentType: 'application/json',
            data: JSON.stringify({
                user_ids: selectedIds,
                source_branch_id: sourceBranchId,
                permissions: permissions
            }),
            success: function (res) {
                if (res && res.status) {
                    renderSummaryRows(res.summary || []);
                    Swal.fire({ icon: 'success', title: 'Saved', text: res.message, timer: 1600, showConfirmButton: false });
                } else {
                    $('#mbpAlert').removeClass('d-none alert-success').addClass('alert-danger').text((res && res.message) || 'Failed to save.');
                }
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save.';
                $('#mbpAlert').removeClass('d-none alert-success').addClass('alert-danger').text(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.js-mbp-edit-user', function () {
        const uid = String($(this).data('user-id'));
        $('#mbp_source_branch_id').val('');
        $('#mbp_employee_id').val([uid]).trigger('change');
        $('html, body').animate({ scrollTop: 0 }, 250);
    });

    $(document).on('click', '.js-mbp-del-user', function () {
        const uid = $(this).data('user-id');
        Swal.fire({
            title: 'Clear Multi-Branch Permissions?',
            text: 'This employee will only be able to check in/out at their Main Branch.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Clear',
            confirmButtonColor: '#dc2626'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            $.ajax({
                url: `<?= base_url('api/multi-branch-permissions/user') ?>/${uid}`,
                type: 'DELETE',
                headers: authHeaders,
                success: function (res) {
                    if (res && res.status) {
                        renderSummaryRows(res.summary || []);
                        if (String($('#mbp_employee_id').val()) === String(uid)) {
                            resetBranchCheckboxes();
                        }
                        Swal.fire({ icon: 'success', title: 'Cleared', text: res.message, timer: 1400, showConfirmButton: false });
                    }
                }
            });
        });
    });
});
</script>

<?= $this->endSection() ?>
