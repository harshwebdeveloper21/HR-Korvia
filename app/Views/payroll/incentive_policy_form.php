
<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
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
<?php
    $isEdit     = !empty($policy) && !$isClone;
    $pageTitle  = $isClone ? 'Clone Incentive Policy' : ($isEdit ? 'Edit Incentive Policy' : 'Add Incentive Policy');
    $policyId   = ($isEdit && isset($policy['id'])) ? (int) $policy['id'] : 0;
    $policyName = $policy ? ($isClone ? ($policy['policy_name'] . ' (Copy)') : $policy['policy_name']) : '';
    $roleKey    = $policy['role_key'] ?? 'store_manager';
    $branchId   = $policy['branch_id'] ?? '';
    $basisKey   = $policy['target_basis'] ?? 'store_net_sales';
    $monthlyTgt = $policy['monthly_target_amount'] ?? '';
    $maxCap     = ($policy && $policy['max_cap_percent'] !== null) ? $policy['max_cap_percent'] : '';
    $minAch     = $policy['min_achievement_pct'] ?? 80;
    $minMargin  = $policy['min_gross_margin_pct'] ?? 12;
    $minRev     = $policy['min_google_reviews'] ?? 50;
    $notes      = $policy['notes'] ?? '';
    $exclGst    = $policy ? ((int) ($policy['exclude_gst'] ?? 1) === 1) : true;
    $isActive   = $policy ? ((int) ($policy['is_active'] ?? 1) === 1) : true;
?>
<style>
    .ipf-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px 22px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
        margin-bottom: 16px;
    }
    .ipf-card .form-control:not(textarea),
    .ipf-card .form-select {
        height: 38px;
        font-size: 13.5px;
    }
    .ipf-card .form-label,
    .ipf-check-inline,
    .ipf-check-inline span {
        font-weight: 400 !important;
        color: #334155 !important;
        font-size: 13px;
        margin-bottom: 5px;
    }
    .ipf-check-inline {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        user-select: none;
        margin-bottom: 0;
    }
    .ipf-check-inline input[type="checkbox"] {
        width: 16px;
        height: 16px;
        accent-color: var(--hr-primary-text, #0b3d2e);
    }
    .ipf-btn-primary {
        background: var(--hr-primary-text, #0b3d2e) !important;
        border: 1px solid var(--hr-primary-text, #0b3d2e) !important;
        color: #ffffff !important;
        border-radius: 6px !important;
        height: 38px;
        padding: 0 18px;
        font-size: 13.5px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none !important;
    }
    .ipf-btn-primary:hover {
        background: #082e23 !important;
        border-color: #082e23 !important;
        color: #ffffff !important;
    }
    .ipf-btn-secondary {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        height: 36px;
        padding: 0 14px;
        font-size: 13px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        text-decoration: none !important;
    }
    .ipf-btn-secondary:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .ipf-table thead th {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        white-space: nowrap;
        border-color: var(--hr-primary-text, #0b3d2e);
        padding: 10px 10px;
    }
    .ipf-table td {
        vertical-align: middle;
        padding: 8px 10px;
    }
    .ipf-del-btn {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        border: 1px solid #fecaca;
        background: #ffffff;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        transition: all 0.15s ease;
    }
    .ipf-del-btn:hover {
        background: #dc2626;
        border-color: #dc2626;
        color: #ffffff;
    }
    .ipf-slab-tab {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ipf-slab-tab:hover {
        border-color: var(--hr-primary-text, #0b3d2e);
        color: var(--hr-primary-text, #0b3d2e);
    }
    .ipf-slab-tab.active {
        background: var(--hr-primary-text, #0b3d2e);
        border-color: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
    }
    .ipf-slab-preview {
        font-size: 11.5px;
        color: #475569;
        line-height: 1.4;
        white-space: normal !important;
        word-break: break-word;
        overflow-wrap: anywhere;
        max-width: 220px;
    }
    #slabBuilderTable th,
    #slabBuilderTable td {
        vertical-align: middle;
    }
    #slabBuilderTable .js-slab-label { min-width: 115px; }
    #slabBuilderTable .js-slab-min { min-width: 72px; }
    #slabBuilderTable .js-slab-max { min-width: 82px; }
    #slabBuilderTable .js-slab-type { min-width: 128px; }
    #slabBuilderTable .js-slab-val { min-width: 72px; }
    #slabBuilderTable .js-slab-amt { min-width: 105px; }
    .ipf-preview-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        background: #ffffff;
        margin-bottom: 14px;
    }
    .ipf-preview-head {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 10px 14px;
        font-weight: 700;
        font-size: 14px;
        color: #0f172a;
    }
    .ipf-preview-table thead th {
        background: var(--hr-primary-text, #0b3d2e);
        color: #ffffff;
        font-size: 12px;
        padding: 8px 12px;
        border-color: var(--hr-primary-text, #0b3d2e);
    }
    .ipf-preview-table tbody td {
        font-size: 13px;
        padding: 8px 12px;
        color: #1e293b;
    }
    @media (max-width: 575.98px) {
        .ipf-card {
            padding: 14px 14px;
        }
        .ipf-header-actions {
            width: 100%;
        }
        .ipf-header-actions .btn {
            width: 100%;
        }
    }
</style>

<div class="container-fluid py-2 px-0 px-sm-2">
    <form id="policyForm" novalidate>
        <input type="hidden" id="policy_id" value="<?= $policyId ?>">

        <!-- Page Header -->
        <div class="ipf-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-3" style="border-bottom: 1px solid #e2e8f0;">
                <div>
                    <h4 class="fw-bold mb-0 text-dark"><?= esc($pageTitle) ?></h4>
                </div>
                <div class="ipf-header-actions">
                    <a href="<?= base_url('/incentive-policies') ?>" class="btn ipf-btn-secondary">
                        <i class="mdi mdi-arrow-left"></i> Back to Policies
                    </a>
                </div>
            </div>

            <!-- Basic Policy Fields -->
            <div class="row g-3">
                <div class="col-12 col-md-4">
                    <label class="form-label">Policy Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control" id="policy_name" placeholder="e.g. Sales Executive Incentive Policy - Varachha" value="<?= esc($policyName) ?>" required>
                    <div class="invalid-feedback" id="err_policy_name"></div>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Store / Branch</label>
                    <select class="form-select" id="branch_id">
                        <option value="">All Branches</option>
                        <?php foreach ($branches as $br): ?>
                            <option value="<?= (int) $br['id'] ?>" <?= (string) $branchId === (string) $br['id'] ? 'selected' : '' ?>>
                                <?= esc($br['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <label class="form-label">Role / Position <span class="text-danger">*</span></label>
                    <select class="form-select" id="role_key" required>
                        <?php
                            $optsList = $roleOptions ?? [];
                            if (empty($optsList)) {
                                foreach ($roleLabels as $rk => $rl) {
                                    $optsList[] = ['key' => $rk, 'label' => $rl, 'staff_count' => 0];
                                }
                            }
                            $foundSelRole = false;
                            foreach ($optsList as $ro):
                                if ((string) $roleKey === (string) $ro['key']) $foundSelRole = true;
                                $cntTxt = ((int) ($ro['staff_count'] ?? 0)) > 0 ? ' (' . (int) $ro['staff_count'] . ' staff)' : '';
                        ?>
                            <option value="<?= esc($ro['key']) ?>" <?= (string) $roleKey === (string) $ro['key'] ? 'selected' : '' ?>>
                                <?= esc($ro['label'] . $cntTxt) ?>
                            </option>
                        <?php endforeach; ?>
                        <?php if (!$foundSelRole && $roleKey !== ''): ?>
                            <option value="<?= esc($roleKey) ?>" selected><?= esc($roleLabels[$roleKey] ?? ucwords(str_replace('_', ' ', $roleKey))) ?></option>
                        <?php endif; ?>
                    </select>
                    <div class="invalid-feedback" id="err_role_key"></div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label mb-0">Target Basis <span class="text-danger">*</span></label>
                        <button type="button" class="btn btn-link btn-sm p-0 text-decoration-none" id="btnManageTargetBasis" style="color: var(--hr-primary-text, #0b3d2e); font-size: 12px; font-weight: 600;">
                            <i class="mdi mdi-pencil-box-outline me-1"></i>Add / Edit
                        </button>
                    </div>
                    <select class="form-select" id="target_basis" required>
                        <?php foreach ($basisLabels as $bk => $bl): ?>
                            <option value="<?= esc($bk) ?>" <?= $basisKey === $bk ? 'selected' : '' ?>><?= esc($bl) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="invalid-feedback" id="err_target_basis"></div>
                </div>

                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label">Monthly Target (&#8377;) <span class="text-danger">*</span></label>
                    <input type="number" step="0.01" min="1" class="form-control" id="monthly_target_amount" placeholder="e.g. 10000000" value="<?= esc($monthlyTgt) ?>" required>
                    <div class="invalid-feedback" id="err_monthly_target_amount"></div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label">Max Cap (% Net Sales)</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="max_cap_percent" placeholder="Optional e.g. 0.50" value="<?= esc($maxCap) ?>">
                    <div class="invalid-feedback" id="err_max_cap_percent"></div>
                </div>
                <div class="col-12 col-sm-4 col-md-4">
                    <label class="form-label">Min Achievement (%)</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="min_achievement_pct" value="<?= esc($minAch) ?>">
                    <div class="invalid-feedback" id="err_min_achievement_pct"></div>
                </div>
                <div class="col-12 col-sm-4 col-md-4">
                    <label class="form-label">Min Gross Margin (%)</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="min_gross_margin_pct" value="<?= esc($minMargin) ?>">
                    <div class="invalid-feedback" id="err_min_gross_margin_pct"></div>
                </div>
                <div class="col-12 col-sm-4 col-md-4">
                    <label class="form-label">Min Google Reviews / Month</label>
                    <input type="number" min="0" class="form-control" id="min_google_reviews" value="<?= esc($minRev) ?>">
                    <div class="invalid-feedback" id="err_min_google_reviews"></div>
                </div>

                <div class="col-12 col-md-8">
                    <label class="form-label">Policy Notes / Conditions</label>
                    <input type="text" class="form-control" id="policy_notes" placeholder="Optional eligibility or payout notes..." value="<?= esc($notes) ?>">
                </div>
                <div class="col-12 col-md-4 d-flex align-items-end gap-4 pb-2">
                    <label class="ipf-check-inline" for="exclude_gst">
                        <input type="checkbox" id="exclude_gst" <?= $exclGst ? 'checked' : '' ?>>
                        <span>Exclude GST</span>
                    </label>
                    <label class="ipf-check-inline" for="is_active">
                        <input type="checkbox" id="is_active" <?= $isActive ? 'checked' : '' ?>>
                        <span>Active</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Department-wise Monthly Sales Targets -->
        <div class="ipf-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h6 class="fw-bold mb-0 text-dark">Department-wise Monthly Sales Targets</h6>
                    <span id="ipAutoFetchBadge" class="badge rounded-pill d-none" style="background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.1); color: var(--hr-primary-text, #0b3d2e); font-size: 11px; font-weight: 600;"></span>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="btn ipf-btn-secondary" id="btnUseDeptTotalTarget">
                        <i class="mdi mdi-check-circle-outline"></i> Use Total as Target
                    </button>
                    <button type="button" class="btn ipf-btn-secondary" id="btnAddDeptTargetRow">
                        <i class="mdi mdi-plus"></i> Add Department
                    </button>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered ipf-table mb-0" id="deptTargetsTable">
                    <thead>
                        <tr>
                            <th style="min-width: 220px;">Department</th>
                            <th style="width: 110px;">Staff</th>
                            <th style="width: 185px;">Individual Target (&#8377;)</th>
                            <th style="width: 195px;">Department Target (&#8377;)</th>
                            <th style="width: 60px;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="deptTargetsBody"></tbody>
                    <tfoot>
                        <tr style="background:#f8fafc; font-weight:700;">
                            <td>Total</td>
                            <td id="deptTotalStaff">0</td>
                            <td></td>
                            <td id="deptTotalTarget">&#8377;0</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Individual Target Incentive Slabs (Department-wise) -->
        <div class="ipf-card<?= (!empty($slabs) || $isEdit || $isClone) ? '' : ' d-none' ?>" id="individualSlabsCard">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div>
                    <h6 class="fw-bold mb-0 text-dark">Individual Target Slabs (&#8377; / %)</h6>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <button type="button" class="btn ipf-btn-secondary d-none" id="btnCopySlabsAllDepts" title="Copy current department slabs to all departments">
                        <i class="mdi mdi-content-copy"></i> Copy to All Depts
                    </button>
                    <button type="button" class="btn ipf-btn-secondary" id="btnAddSlabRow">
                        <i class="mdi mdi-plus"></i> Add Row
                    </button>
                </div>
            </div>

            <!-- Auto-generated Department Tabs -->
            <div class="d-flex flex-wrap gap-2 mb-3 d-none" id="deptSlabTabs"></div>

            <div class="table-responsive">
                <table class="table table-bordered ipf-table mb-0" id="slabBuilderTable">
                    <thead>
                        <tr>
                            <th>Achievement</th>
                            <th style="width: 110px;">Min %</th>
                            <th style="width: 120px;">Max %</th>
                            <th style="width: 155px;">Payout Type</th>
                            <th style="width: 240px;">% &nbsp;/&nbsp; Amount (&#8377;)</th>
                            <th style="width: 64px;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody id="slabBuilderBody"></tbody>
                </table>
            </div>
            <div class="text-danger small mt-2 d-none" id="err_slabs"></div>
        </div>

        <!-- Auto-Generated Department-wise Preview Tables -->
        <div class="ipf-card d-none" id="deptPreviewSection">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h6 class="fw-bold mb-0 text-dark">Department-wise Incentive Preview</h6>
                <button type="button" class="btn ipf-btn-secondary d-none" id="btnToggleAllPreviews" style="height:30px; font-size:12px; padding:0 10px;">
                    Show All Departments
                </button>
            </div>
            <div id="deptPreviewContainer"></div>
        </div>

        <!-- Save Bar -->
        <div class="ipf-card d-flex flex-wrap justify-content-end align-items-center gap-2">
            <a href="<?= base_url('/incentive-policies') ?>" class="btn ipf-btn-secondary px-4">Cancel</a>
            <button type="button" class="btn ipf-btn-primary px-4" id="btnSavePolicy">
                <i class="mdi mdi-content-save-outline"></i> Save Policy
            </button>
        </div>
    </form>
</div>

<!-- Add / Edit Target Basis Modal -->
<div class="modal fade" id="targetBasisModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background: #ffffff;">
            <div class="modal-header" style="background: #ffffff; border-bottom: 1px solid #e2e8f0;">
                <h5 class="modal-title fw-bold text-dark mb-0">Manage Target Basis</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="background: #ffffff;">
                <input type="hidden" id="tb_id" value="0">
                <div id="tb_alert" class="alert alert-danger py-2 px-3 d-none" style="font-size: 12.5px;"></div>
                <div class="d-flex gap-2 mb-3">
                    <input type="text" class="form-control" id="tb_label" placeholder="Enter Target Basis name (e.g. Store Monthly Net Sales)">
                    <button type="button" class="btn ipf-btn-primary text-nowrap" id="btnSaveTargetBasis">Save</button>
                    <button type="button" class="btn ipf-btn-secondary d-none" id="btnCancelTargetBasisEdit">Cancel</button>
                </div>
                <div class="table-responsive border rounded">
                    <table class="table table-sm table-bordered align-middle mb-0">
                        <thead style="background: var(--hr-primary-text, #0b3d2e); color: #ffffff;">
                            <tr>
                                <th class="text-center" style="width: 45px;">#</th>
                                <th>Target Basis Name</th>
                                <th class="text-center" style="width: 95px;">Action</th>
                            </tr>
                        </thead>
                        <tbody id="targetBasisTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    const allDepartments = <?= json_encode(array_map(static fn ($d) => ['id' => (int) $d['id'], 'name' => (string) $d['department_name'], 'branch_id' => !empty($d['branch_id']) ? (int) $d['branch_id'] : 0], $departments), JSON_UNESCAPED_UNICODE) ?>;
    let targetBasisRows = <?= json_encode($targetBasisRows ?? [], JSON_UNESCAPED_UNICODE) ?>;

    // --- Target Basis Add / Edit / Delete ---
    const tbModalEl = document.getElementById('targetBasisModal');
    const tbModal = tbModalEl && window.bootstrap ? new bootstrap.Modal(tbModalEl) : null;

    function renderTargetBasisUI(selectedKey) {
        const $sel = $('#target_basis');
        const keepKey = selectedKey || $sel.val() || '';
        $sel.empty();
        const $tbody = $('#targetBasisTableBody').empty();

        (targetBasisRows || []).forEach(function (r, idx) {
            $sel.append($('<option>').val(r.basis_key).text(r.basis_label));
            $tbody.append(`
                <tr>
                    <td class="text-center text-muted">${idx + 1}</td>
                    <td class="text-dark">${esc(r.basis_label)}</td>
                    <td class="text-center text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary me-1 js-edit-tb" data-id="${r.id}" data-label="${esc(r.basis_label)}" title="Edit">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger js-del-tb" data-id="${r.id}" title="Delete">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </td>
                </tr>
            `);
        });
        if (keepKey && $sel.find(`option[value="${keepKey}"]`).length) {
            $sel.val(keepKey);
        }
    }

    function resetTargetBasisForm() {
        $('#tb_id').val(0);
        $('#tb_label').val('');
        $('#tb_alert').addClass('d-none').text('');
        $('#btnSaveTargetBasis').text('Save');
        $('#btnCancelTargetBasisEdit').addClass('d-none');
    }

    $('#btnManageTargetBasis').on('click', function () {
        resetTargetBasisForm();
        renderTargetBasisUI();
        if (tbModal) tbModal.show();
        setTimeout(() => $('#tb_label').focus(), 200);
    });

    $('#btnCancelTargetBasisEdit').on('click', resetTargetBasisForm);

    $(document).on('click', '.js-edit-tb', function () {
        $('#tb_id').val($(this).data('id'));
        $('#tb_label').val($(this).attr('data-label') || '');
        $('#tb_alert').addClass('d-none').text('');
        $('#btnSaveTargetBasis').text('Update');
        $('#btnCancelTargetBasisEdit').removeClass('d-none');
        $('#tb_label').focus();
    });

    $('#btnSaveTargetBasis').on('click', function () {
        const label = ($('#tb_label').val() || '').trim();
        if (!label) {
            $('#tb_alert').removeClass('d-none').text('Target Basis name is required.');
            return;
        }
        const $btn = $(this).prop('disabled', true);
        fetch('<?= base_url('api/incentive-policies/target-basis/save') ?>', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            body: JSON.stringify({ id: Number($('#tb_id').val() || 0), basis_label: label })
        })
            .then(r => r.json())
            .then(res => {
                if (res && res.status === 'success') {
                    targetBasisRows = res.bases || [];
                    renderTargetBasisUI(res.selected_key);
                    resetTargetBasisForm();
                } else {
                    $('#tb_alert').removeClass('d-none').text((res && res.message) || 'Failed to save.');
                }
            })
            .catch(() => $('#tb_alert').removeClass('d-none').text('Network error.'))
            .finally(() => $btn.prop('disabled', false));
    });

    $(document).on('click', '.js-del-tb', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete Target Basis?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            confirmButtonColor: '#dc2626'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            fetch(`<?= base_url('api/incentive-policies/target-basis/delete') ?>/${id}`, {
                method: 'DELETE',
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
                .then(resp => resp.json())
                .then(res => {
                    if (res && res.status === 'success') {
                        targetBasisRows = res.bases || [];
                        renderTargetBasisUI();
                    } else {
                        $('#tb_alert').removeClass('d-none').text((res && res.message) || 'Cannot delete.');
                    }
                });
        });
    });
    const initialDeptTargets = <?= json_encode($departmentTargets, JSON_UNESCAPED_UNICODE) ?>;
    const initialSlabs = <?= json_encode($slabs, JSON_UNESCAPED_UNICODE) ?>;

    function esc(v) {
        return $('<div>').text(v == null ? '' : String(v)).html();
    }

    function formatINR(num) {
        return '₹' + Math.round(Number(num || 0)).toLocaleString('en-IN');
    }

    const DEFAULT_NINE_SLABS = [
        { slab_label: 'Below 80%',    min_achievement_pct: 0,   max_achievement_pct: 79.99,  payout_type: 'percent', payout_value: 0.00 },
        { slab_label: '80%–89%',      min_achievement_pct: 80,  max_achievement_pct: 89.99,  payout_type: 'percent', payout_value: 0.50 },
        { slab_label: '90%–99%',      min_achievement_pct: 90,  max_achievement_pct: 99.99,  payout_type: 'percent', payout_value: 0.75 },
        { slab_label: '100%–109%',    min_achievement_pct: 100, max_achievement_pct: 109.99, payout_type: 'percent', payout_value: 1.00 },
        { slab_label: '110%–119%',    min_achievement_pct: 110, max_achievement_pct: 119.99, payout_type: 'percent', payout_value: 1.00 },
        { slab_label: '120%–149%',    min_achievement_pct: 120, max_achievement_pct: 149.99, payout_type: 'percent', payout_value: 1.00 },
        { slab_label: '150%–199%',    min_achievement_pct: 150, max_achievement_pct: 199.99, payout_type: 'percent', payout_value: 1.00 },
        { slab_label: '200%–299%',    min_achievement_pct: 200, max_achievement_pct: 299.99, payout_type: 'percent', payout_value: 1.00 },
        { slab_label: '300% & Above', min_achievement_pct: 300, max_achievement_pct: '',     payout_type: 'percent', payout_value: 1.00 }
    ];

    function formatCompactINR(num) {
        const n = Number(num || 0);
        if (n >= 100000) {
            const trunc = Math.floor((n / 100000) * 100 + 1e-6) / 100;
            const formatted = (Math.abs(trunc - Math.round(trunc)) < 0.005)
                ? String(Math.round(trunc))
                : trunc.toFixed(2).replace(/0$/, '');
            return '₹' + formatted + 'L';
        }
        return formatINR(n);
    }

    function getFilteredDepartments() {
        const branchId = parseInt($('#branch_id').val() || 0, 10) || 0;
        if (branchId <= 0) {
            return allDepartments; // All Branches -> show all departments
        }
        const matched = allDepartments.filter(d => d.branch_id === branchId || d.branch_id === 0);
        return matched.length ? matched : allDepartments;
    }

    function buildDeptOptionsHtml(selectedId, selectedName) {
        const list = getFilteredDepartments();
        let html = '<option value="">-- Select Department --</option>';
        let matched = false;
        list.forEach(d => {
            const isSel = (selectedId && Number(selectedId) === Number(d.id)) ||
                (!selectedId && selectedName && selectedName.toLowerCase() === d.name.toLowerCase());
            if (isSel) matched = true;
            html += `<option value="${d.id}" data-name="${esc(d.name)}" ${isSel ? 'selected' : ''}>${esc(d.name)}</option>`;
        });
        if (!matched && selectedName) {
            html += `<option value="${esc(selectedId || '')}" data-name="${esc(selectedName)}" selected>${esc(selectedName)}</option>`;
        }
        return html;
    }

    function refreshAllDeptDropdowns() {
        $('#deptTargetsBody tr').each(function () {
            const $sel = $(this).find('.js-dt-dept');
            const curId = $sel.val() || '';
            const curName = $sel.find('option:selected').data('name') || '';
            $sel.html(buildDeptOptionsHtml(curId, curName));
        });
        renderDeptPreviews();
    }

    // Per-department slab storage keyed by department row key (name or id)
    let deptSlabsMap = {};
    let activeSlabDeptKey = null;

    function cloneSlabs(arr) {
        return (arr || []).map(s => ({
            slab_label: s.slab_label || '',
            min_achievement_pct: s.min_achievement_pct !== undefined && s.min_achievement_pct !== null ? s.min_achievement_pct : '',
            max_achievement_pct: s.max_achievement_pct !== undefined && s.max_achievement_pct !== null ? s.max_achievement_pct : '',
            payout_type: s.payout_type || 'percent',
            payout_value: s.payout_value !== undefined && s.payout_value !== null ? s.payout_value : 0
        }));
    }

    function readCurrentTableSlabs() {
        const list = [];
        $('#slabBuilderBody tr').each(function () {
            list.push({
                slab_label: $(this).find('.js-slab-label').val(),
                min_achievement_pct: $(this).find('.js-slab-min').val(),
                max_achievement_pct: $(this).find('.js-slab-max').val(),
                payout_type: $(this).find('.js-slab-type').val(),
                payout_value: $(this).find('.js-slab-val').val()
            });
        });
        return list;
    }

    function getDeptRowsMeta() {
        const rows = [];
        $('#deptTargetsBody tr').each(function (idx) {
            const $opt = $(this).find('.js-dt-dept option:selected');
            const id = $(this).find('.js-dt-dept').val() || '';
            const name = ($opt.data('name') || ($opt.val() ? $opt.text().trim() : '')).trim() || ('Department ' + (idx + 1));
            const indTarget = parseFloat($(this).find('.js-dt-ind-target').val() || 0) || 0;
            const key = id ? ('id_' + id) : ('idx_' + idx + '_' + name.toLowerCase());
            rows.push({ key, id, name, indTarget, idx });
        });
        return rows;
    }

    function getActiveSlabTarget() {
        if (activeSlabDeptKey) {
            const d = getDeptRowsMeta().find(x => x.key === activeSlabDeptKey);
            if (d && d.indTarget > 0) return d.indTarget;
        }
        return parseFloat($('#monthly_target_amount').val() || 0) || 0;
    }

    function syncDeptSlabTabs() {
        const depts = getDeptRowsMeta();
        const $tabs = $('#deptSlabTabs');
        const $copyBtn = $('#btnCopySlabsAllDepts');

        if (!depts.length) {
            $tabs.addClass('d-none').empty();
            $copyBtn.addClass('d-none');
            activeSlabDeptKey = null;
            return;
        }

        // Save current edits to currently active dept before re-rendering tabs
        if (activeSlabDeptKey && $('#slabBuilderBody tr').length) {
            deptSlabsMap[activeSlabDeptKey] = readCurrentTableSlabs();
        }

        // Ensure every dept row has slab data (default 9 rows)
        const fallback = $('#slabBuilderBody tr').length ? readCurrentTableSlabs() : cloneSlabs(DEFAULT_NINE_SLABS);
        depts.forEach(d => {
            if (!deptSlabsMap[d.key] || !deptSlabsMap[d.key].length) {
                deptSlabsMap[d.key] = cloneSlabs(fallback.length ? fallback : DEFAULT_NINE_SLABS);
            }
        });

        const prevKey = activeSlabDeptKey;
        if (!activeSlabDeptKey || !depts.some(d => d.key === activeSlabDeptKey)) {
            activeSlabDeptKey = depts[0].key;
        }

        $tabs.html(depts.map(d => {
            const badge = d.indTarget > 0 ? ` • ${formatCompactINR(d.indTarget)}` : '';
            return `<button type="button" class="ipf-slab-tab${d.key === activeSlabDeptKey ? ' active' : ''}" data-dept-key="${esc(d.key)}">
                <i class="mdi mdi-domain" style="font-size:14px;"></i>${esc(d.name)}${badge}
            </button>`;
        }).join('')).removeClass('d-none');

        $copyBtn.toggleClass('d-none', depts.length < 2);

        if (prevKey !== activeSlabDeptKey) {
            $('#slabBuilderBody').empty();
            (deptSlabsMap[activeSlabDeptKey] || DEFAULT_NINE_SLABS).forEach(addSlabRow);
        }
    }

    $(document).on('click', '.ipf-slab-tab', function () {
        const nextKey = $(this).data('dept-key');
        if (!nextKey || nextKey === activeSlabDeptKey) return;
        if (activeSlabDeptKey) {
            deptSlabsMap[activeSlabDeptKey] = readCurrentTableSlabs();
        }
        activeSlabDeptKey = nextKey;
        $('#deptSlabTabs .ipf-slab-tab').removeClass('active');
        $(this).addClass('active');
        $('#slabBuilderBody').empty();
        (deptSlabsMap[activeSlabDeptKey] || DEFAULT_NINE_SLABS).forEach(addSlabRow);
        updateSlabPreviews();
    });

    $('#btnCopySlabsAllDepts').on('click', function () {
        const current = readCurrentTableSlabs();
        getDeptRowsMeta().forEach(d => {
            deptSlabsMap[d.key] = cloneSlabs(current);
        });
        renderDeptPreviews();
        if (window.Swal) {
            Swal.fire({ icon: 'success', title: 'Copied', text: 'Current slabs copied to all departments.', timer: 1200, showConfirmButton: false });
        }
    });

    function updateDeptTargetsTotals() {
        let totalStaff = 0;
        let totalTarget = 0;
        $('#deptTargetsBody tr').each(function () {
            totalStaff += parseInt($(this).find('.js-dt-staff').val() || 0, 10) || 0;
            totalTarget += parseFloat($(this).find('.js-dt-dept-target').val() || 0) || 0;
        });
        $('#deptTotalStaff').text(totalStaff);
        $('#deptTotalTarget').text(formatINR(totalTarget));
        syncDeptSlabTabs();
        updateSlabPreviews();
        return totalTarget;
    }

    function addDeptTargetRow(row) {
        const dt = row || {};
        const deptId = dt.department_id || '';
        const deptName = dt.department_name || '';
        const staff = dt.staff_count !== undefined && dt.staff_count !== null ? dt.staff_count : 1;
        const indTarget = dt.individual_target !== undefined && dt.individual_target !== null ? dt.individual_target : '';
        const deptTarget = dt.department_target !== undefined && dt.department_target !== null ? dt.department_target : ((Number(staff) || 0) * (Number(indTarget) || 0) || '');

        $('#deptTargetsBody').append(`
            <tr>
                <td><select class="form-select form-select-sm js-dt-dept">${buildDeptOptionsHtml(deptId, deptName)}</select></td>
                <td><input type="number" min="0" step="1" class="form-control form-control-sm js-dt-staff" value="${esc(staff)}"></td>
                <td><input type="number" min="0" step="0.01" class="form-control form-control-sm js-dt-ind-target" placeholder="e.g. 1400000" value="${esc(indTarget)}"></td>
                <td><input type="number" min="0" step="0.01" class="form-control form-control-sm js-dt-dept-target" placeholder="Auto calculated" value="${esc(deptTarget)}"></td>
                <td class="text-center">
                    <button type="button" class="ipf-del-btn js-remove-dt" title="Delete Department Row">
                        <i class="mdi mdi-delete-outline"></i>
                    </button>
                </td>
            </tr>
        `);
        if (window.jQuery && $.fn.select2) {
            $('#deptTargetsBody tr:last-child .js-dt-dept').select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No departments found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        }
        updateDeptTargetsTotals();
    }

    function addSlabRow(s) {
        const row = s || { slab_label: '', min_achievement_pct: '', max_achievement_pct: '', payout_type: 'fixed', payout_value: 0 };
        const html = `
            <tr>
                <td><input type="text" class="form-control form-control-sm js-slab-label" placeholder="e.g. 100%-109%" value="${esc(row.slab_label)}"></td>
                <td><input type="number" step="0.01" min="0" class="form-control form-control-sm js-slab-min" value="${row.min_achievement_pct !== '' && row.min_achievement_pct !== null ? esc(row.min_achievement_pct) : ''}"></td>
                <td><input type="number" step="0.01" min="0" class="form-control form-control-sm js-slab-max" placeholder="Open" value="${row.max_achievement_pct !== null && row.max_achievement_pct !== '' ? esc(row.max_achievement_pct) : ''}"></td>
                <td>
                    <select class="form-select form-select-sm js-slab-type">
                        <option value="fixed" ${row.payout_type === 'fixed' ? 'selected' : ''}>Fixed (&#8377;)</option>
                        <option value="percent" ${row.payout_type === 'percent' ? 'selected' : ''}>% of Net Sales</option>
                    </select>
                </td>
                <td>
                    <div class="d-flex align-items-center gap-1">
                        <input type="number" step="0.01" min="0" class="form-control form-control-sm js-slab-val" title="Percentage (%) or Fixed Amount (₹)" value="${row.payout_value ?? 0}">
                        <input type="number" step="1" min="0" class="form-control form-control-sm js-slab-amt${row.payout_type === 'fixed' ? ' d-none' : ''}" placeholder="₹ Amt" title="Actual Incentive Amount (₹) at Min % of Target">
                    </div>
                </td>
                <td class="text-center">
                    <button type="button" class="ipf-del-btn js-remove-slab" title="Delete Slab Row">
                        <i class="mdi mdi-delete-outline"></i>
                    </button>
                </td>
            </tr>`;
        $('#slabBuilderBody').append(html);
        updateSlabPreviews();
    }

    function updateSlabPreviews() {
        const target = getActiveSlabTarget();
        if (activeSlabDeptKey) {
            deptSlabsMap[activeSlabDeptKey] = readCurrentTableSlabs();
        }
        $('#slabBuilderBody tr').each(function () {
            const $tr = $(this);
            const minPct = parseFloat($tr.find('.js-slab-min').val() || 0);
            const type = $tr.find('.js-slab-type').val();
            const val = parseFloat($tr.find('.js-slab-val').val() || 0);
            const $amt = $tr.find('.js-slab-amt');

            if (type === 'fixed') {
                $amt.addClass('d-none').val('');
            } else {
                $amt.removeClass('d-none');
                // Don't overwrite the amount field while the user is actively typing inside it
                if (!$amt.is(':focus')) {
                    const baseSales = minPct > 0 ? (target * (minPct / 100)) : target;
                    const calcAmt = (target > 0 && val > 0) ? Math.round(baseSales * (val / 100)) : (val === 0 ? 0 : '');
                    $amt.val(calcAmt);
                }
            }
        });
        renderDeptPreviews();
    }

    $(document).on('input', '.js-slab-amt', function () {
        const $tr = $(this).closest('tr');
        const target = getActiveSlabTarget();
        const minPct = parseFloat($tr.find('.js-slab-min').val() || 0);
        const amt = parseFloat($(this).val() || 0) || 0;
        const baseSales = minPct > 0 ? (target * (minPct / 100)) : target;
        if (baseSales > 0) {
            const pct = Math.round((amt / baseSales) * 100 * 100) / 100;
            $tr.find('.js-slab-val').val(pct);
            if (activeSlabDeptKey) {
                deptSlabsMap[activeSlabDeptKey] = readCurrentTableSlabs();
            }
            renderDeptPreviews();
        }
    });

    let showAllDeptPreviews = false;

    $('#btnToggleAllPreviews').on('click', function () {
        showAllDeptPreviews = !showAllDeptPreviews;
        $(this).text(showAllDeptPreviews ? 'Show Selected Only' : 'Show All Departments');
        renderDeptPreviews();
    });

    function renderDeptPreviews() {
        const fallbackSlabs = [];
        $('#slabBuilderBody tr').each(function () {
            const minRaw = $(this).find('.js-slab-min').val();
            if (minRaw === '') return;
            const minPct = parseFloat(minRaw || 0);
            const maxRaw = $(this).find('.js-slab-max').val();
            const maxPct = maxRaw !== '' ? parseFloat(maxRaw) : null;
            const type = $(this).find('.js-slab-type').val();
            const val = parseFloat($(this).find('.js-slab-val').val() || 0);
            const label = ($(this).find('.js-slab-label').val() || '').trim() || (maxPct === null ? `${minPct}% & Above` : `${minPct}%–${maxPct}%`);
            fallbackSlabs.push({ label, minPct, maxPct, type, val });
        });

        const allWithTargets = getDeptRowsMeta().filter(d => d.indTarget > 0);
        const $toggleBtn = $('#btnToggleAllPreviews');
        $toggleBtn.toggleClass('d-none', allWithTargets.length < 2);

        const depts = (!showAllDeptPreviews && activeSlabDeptKey)
            ? allWithTargets.filter(d => d.key === activeSlabDeptKey)
            : allWithTargets;

        const $sec = $('#deptPreviewSection');
        const $cont = $('#deptPreviewContainer');

        if (!depts.length || !fallbackSlabs.length) {
            $sec.addClass('d-none');
            $cont.empty();
            return;
        }

        let html = '';
        depts.forEach((d, idx) => {
            const rawDeptSlabs = (deptSlabsMap[d.key] && deptSlabsMap[d.key].length) ? deptSlabsMap[d.key] : null;
            const slabs = rawDeptSlabs
                ? rawDeptSlabs.filter(s => s.min_achievement_pct !== '').map(s => {
                    const mn = parseFloat(s.min_achievement_pct || 0);
                    const mx = (s.max_achievement_pct !== '' && s.max_achievement_pct !== null) ? parseFloat(s.max_achievement_pct) : null;
                    return {
                        label: (s.slab_label || '').trim() || (mx === null ? `${mn}% & Above` : `${mn}%–${mx}%`),
                        minPct: mn,
                        maxPct: mx,
                        type: s.payout_type || 'percent',
                        val: parseFloat(s.payout_value || 0)
                    };
                })
                : fallbackSlabs;
            const rows = slabs.map(s => {
                const minSales = d.indTarget * (s.minPct / 100);
                const maxSales = s.maxPct !== null ? d.indTarget * (s.maxPct / 100) : null;
                let salesRange = '';
                if (s.minPct === 0 && s.maxPct !== null) {
                    salesRange = `Below ${formatINR(d.indTarget * (Math.ceil(s.maxPct) / 100))}`;
                } else if (maxSales !== null) {
                    salesRange = `${formatCompactINR(minSales)}–${formatCompactINR(maxSales)}`;
                } else {
                    salesRange = `${formatCompactINR(minSales)} & Above`;
                }

                let incText = '';
                if (s.type === 'percent') {
                    const minInc = Math.floor(minSales * (s.val / 100));
                    if (s.val === 0) {
                        incText = '₹0';
                    } else if (maxSales !== null) {
                        const maxInc = Math.floor(maxSales * (s.val / 100));
                        incText = `${formatINR(minInc)}–${formatINR(maxInc)}`;
                    } else {
                        incText = `${formatINR(minInc)} & Above`;
                    }
                } else {
                    incText = formatINR(s.val);
                }

                return `<tr>
                    <td class="fw-semibold">${esc(s.label)}</td>
                    <td>${salesRange}</td>
                    <td class="fw-semibold text-dark">${incText}</td>
                </tr>`;
            }).join('');

            html += `
                <div class="ipf-preview-card">
                    <div class="ipf-preview-head">${idx + 1}. ${esc(d.name)} &ndash; Individual Target ${formatINR(d.indTarget)}</div>
                    <div class="table-responsive">
                        <table class="table table-bordered ipf-preview-table mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 28%;">Achievement</th>
                                    <th style="width: 36%;">Actual Net Sales</th>
                                    <th style="width: 36%;">Incentive Amount</th>
                                </tr>
                            </thead>
                            <tbody>${rows}</tbody>
                        </table>
                    </div>
                </div>`;
        });

        $cont.html(html);
        $sec.removeClass('d-none');
    }

    function clearErrors() {
        $('#policyForm .is-invalid').removeClass('is-invalid');
        $('#policyForm .invalid-feedback').text('').hide();
        $('#err_slabs').addClass('d-none').text('');
    }

    function showErrors(errors, fallback) {
        clearErrors();
        let firstEl = null;
        if (errors && typeof errors === 'object') {
            Object.keys(errors).forEach(k => {
                if (k === 'slabs') {
                    $('#err_slabs').removeClass('d-none').text(errors[k]);
                    if (!firstEl) firstEl = $('#err_slabs')[0];
                } else {
                    const $input = $('#' + k);
                    if ($input.length) {
                        $input.addClass('is-invalid');
                        $('#err_' + k).text(errors[k]).show();
                        if (!firstEl) firstEl = $input[0];
                    }
                }
            });
        }
        if (firstEl) {
            firstEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else if (fallback && window.Swal) {
            Swal.fire({ icon: 'error', title: 'Validation Error', text: fallback });
        }
    }

    let defaultsAbortCtrl = null;
    function populateDynamicRoles(roles) {
        if (!Array.isArray(roles) || !roles.length) return;
        const $sel = $('#role_key');
        const prevVal = $sel.val() || '';
        $sel.empty();
        roles.forEach(function (r) {
            const cnt = parseInt(r.staff_count || 0, 10) || 0;
            const txt = cnt > 0 ? `${r.label} (${cnt} staff)` : r.label;
            $sel.append($('<option>').val(r.key).text(txt));
        });
        if (prevVal && $sel.find(`option[value="${prevVal}"]`).length) {
            $sel.val(prevVal);
        }
    }

    function fetchBranchDefaults(evt) {
        const isEditMode = Number($('#policy_id').val() || 0) > 0;
        const branchChanged = !evt || (evt.target && evt.target.id === 'branch_id');
        const branchId = $('#branch_id').val() || '';
        const roleKey  = $('#role_key').val() || '';
        const $badge   = $('#ipAutoFetchBadge');

        if (!branchId && !isEditMode) {
            $('#deptTargetsBody').empty();
            updateDeptTargetsTotals();
            $('#slabBuilderBody').empty();
            $('#individualSlabsCard').addClass('d-none');
            $('#deptPreviewSection').addClass('d-none');
            $badge.addClass('d-none');
        }

        if (defaultsAbortCtrl) defaultsAbortCtrl.abort();
        defaultsAbortCtrl = new AbortController();

        if (branchId && !isEditMode) {
            $badge.removeClass('d-none').text('Loading branch defaults...');
        }
        const params = new URLSearchParams();
        if (branchId) params.set('branch_id', branchId);
        if (roleKey) params.set('role_key', roleKey);

        fetch(`<?= base_url('api/incentive-policies/defaults') ?>?${params.toString()}`, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
            signal: defaultsAbortCtrl.signal
        })
            .then(r => r.json())
            .then(res => {
                if (!res || res.status !== 'success') {
                    $badge.addClass('d-none');
                    return;
                }

                if (branchChanged && Array.isArray(res.roles)) {
                    populateDynamicRoles(res.roles);
                }

                if (isEditMode) {
                    refreshAllDeptDropdowns();
                    return;
                }
                if (!branchId) {
                    return;
                }

                // Populate Department-wise Monthly Sales Targets & reset per-dept slab map
                deptSlabsMap = {};
                activeSlabDeptKey = null;
                const dts = Array.isArray(res.department_targets) ? res.department_targets : [];
                const slabs = Array.isArray(res.slabs) ? res.slabs : [];
                const seedSlabs = (slabs.length >= 9) ? slabs : DEFAULT_NINE_SLABS;

                $('#individualSlabsCard').removeClass('d-none');
                $('#slabBuilderBody').empty();
                seedSlabs.forEach(addSlabRow);

                $('#deptTargetsBody').empty();
                if (dts.length) {
                    dts.forEach(addDeptTargetRow);
                }
                updateDeptTargetsTotals();

                // Fill default thresholds if available
                const pd = res.policy_defaults;
                if (pd) {
                    if (!$('#monthly_target_amount').val() && pd.monthly_target_amount) {
                        $('#monthly_target_amount').val(pd.monthly_target_amount);
                    }
                    if (pd.min_achievement_pct !== null && pd.min_achievement_pct !== undefined) {
                        $('#min_achievement_pct').val(pd.min_achievement_pct);
                    }
                    if (pd.min_gross_margin_pct !== null && pd.min_gross_margin_pct !== undefined) {
                        $('#min_gross_margin_pct').val(pd.min_gross_margin_pct);
                    }
                    if (pd.min_google_reviews !== null && pd.min_google_reviews !== undefined) {
                        $('#min_google_reviews').val(pd.min_google_reviews);
                    }
                    if (pd.max_cap_percent !== null && pd.max_cap_percent !== undefined && pd.max_cap_percent !== '') {
                        $('#max_cap_percent').val(pd.max_cap_percent);
                    }
                    updateSlabPreviews();
                }

                const branchTxt = $('#branch_id option:selected').text().trim();
                const parts = [];
                if (dts.length) parts.push(`${dts.length} dept${dts.length > 1 ? 's' : ''}`);
                if (slabs.length) parts.push(`${slabs.length} slab${slabs.length > 1 ? 's' : ''}`);
                if (parts.length) {
                    $badge.removeClass('d-none').text(`Auto-loaded ${parts.join(' & ')} (${branchTxt})`);
                } else {
                    $badge.addClass('d-none');
                }
            })
            .catch(err => {
                if (err && err.name === 'AbortError') return;
                $badge.addClass('d-none');
            });
    }

    $('#branch_id, #role_key').on('change', fetchBranchDefaults);
    $('#btnAddDeptTargetRow').on('click', () => addDeptTargetRow());
    $(document).on('click', '.js-remove-dt', function () {
        $(this).closest('tr').remove();
        if (window.jQuery && $.fn.select2) {
            $('#deptTargetsBody tr:last-child .js-dt-dept').select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No departments found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        }
        updateDeptTargetsTotals();
    });
    $(document).on('input change', '.js-dt-staff, .js-dt-ind-target', function () {
        const $tr = $(this).closest('tr');
        const staff = parseInt($tr.find('.js-dt-staff').val() || 0, 10) || 0;
        const ind = parseFloat($tr.find('.js-dt-ind-target').val() || 0) || 0;
        $tr.find('.js-dt-dept-target').val((staff * ind).toFixed(2));
        if (window.jQuery && $.fn.select2) {
            $('#deptTargetsBody tr:last-child .js-dt-dept').select2({
                width: '100%',
                minimumResultsForSearch: 8,
                language: { noResults: function () { return 'No departments found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        }
        updateDeptTargetsTotals();
    });
    $(document).on('input change', '.js-dt-dept-target, .js-dt-dept', updateDeptTargetsTotals);
    $('#btnUseDeptTotalTarget').on('click', function () {
        const total = updateDeptTargetsTotals();
        if (total > 0) {
            $('#monthly_target_amount').val(total.toFixed(2)).trigger('input');
        }
    });

    $('#btnAddSlabRow').on('click', () => {
        $('#individualSlabsCard').removeClass('d-none');
        addSlabRow();
    });
    $(document).on('click', '.js-remove-slab', function () {
        $(this).closest('tr').remove();
        updateSlabPreviews();
    });
    $(document).on('input change', '#monthly_target_amount, .js-slab-label, .js-slab-min, .js-slab-max, .js-slab-type, .js-slab-val', updateSlabPreviews);

    $('#policyForm').on('input change', 'input, select', function () {
        const $el = $(this);
        if ($el.hasClass('is-invalid')) {
            $el.removeClass('is-invalid');
            const id = $el.attr('id');
            if (id) $('#err_' + id).text('').hide();
        }
        if ($el.closest('#slabBuilderTable').length) {
            $('#err_slabs').addClass('d-none').text('');
        }
    });

    $('#btnSavePolicy').on('click', function () {
        const slabs = [];
        $('#slabBuilderBody tr').each(function () {
            slabs.push({
                slab_label: $(this).find('.js-slab-label').val(),
                min_achievement_pct: $(this).find('.js-slab-min').val(),
                max_achievement_pct: $(this).find('.js-slab-max').val(),
                payout_type: $(this).find('.js-slab-type').val(),
                payout_value: $(this).find('.js-slab-val').val()
            });
        });

        const departmentTargets = [];
        $('#deptTargetsBody tr').each(function () {
            const $opt = $(this).find('.js-dt-dept option:selected');
            departmentTargets.push({
                department_id: $(this).find('.js-dt-dept').val() || null,
                department_name: $opt.data('name') || ($opt.val() ? $opt.text().trim() : ''),
                staff_count: $(this).find('.js-dt-staff').val(),
                individual_target: $(this).find('.js-dt-ind-target').val(),
                department_target: $(this).find('.js-dt-dept-target').val()
            });
        });

        const hasPercent = slabs.some(s => s.payout_type === 'percent');
        const hasFixed = slabs.some(s => s.payout_type === 'fixed');
        const payoutMode = (hasPercent && hasFixed) ? 'mixed' : (hasPercent ? 'percent_of_sales' : 'fixed_amount');

        const payload = {
            id: Number($('#policy_id').val() || 0),
            policy_name: $('#policy_name').val(),
            role_key: $('#role_key').val(),
            branch_id: $('#branch_id').val() || null,
            department_id: null,
            target_basis: $('#target_basis').val(),
            monthly_target_amount: $('#monthly_target_amount').val(),
            payout_mode: payoutMode,
            max_cap_percent: $('#max_cap_percent').val(),
            min_achievement_pct: $('#min_achievement_pct').val(),
            min_gross_margin_pct: $('#min_gross_margin_pct').val(),
            min_google_reviews: $('#min_google_reviews').val(),
            exclude_gst: $('#exclude_gst').is(':checked') ? 1 : 0,
            is_active: $('#is_active').is(':checked') ? 1 : 0,
            notes: $('#policy_notes').val(),
            slabs: slabs,
            department_targets: departmentTargets
        };

        clearErrors();
        const $btn = $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $.ajax({
            url: '<?= base_url('api/incentive-policies/save') ?>',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function (res) {
                if (res && res.status === 'success') {
                    Swal.fire({ icon: 'success', title: 'Saved', text: res.message, timer: 1400, showConfirmButton: false })
                        .then(() => { window.location.href = '<?= base_url('/incentive-policies') ?>'; });
                } else {
                    $btn.prop('disabled', false).html('<i class="mdi mdi-content-save-outline"></i> Save Policy');
                    showErrors(res && res.errors, (res && res.message) || 'Could not save policy.');
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false).html('<i class="mdi mdi-content-save-outline"></i> Save Policy');
                const json = xhr.responseJSON || {};
                showErrors(json.errors, json.message || 'Failed to save policy.');
            }
        });
    });

    // Hydrate initial rows
    if (Array.isArray(initialDeptTargets) && initialDeptTargets.length) {
        initialDeptTargets.forEach(addDeptTargetRow);
    }

    if (Array.isArray(initialSlabs) && initialSlabs.length) {
        $('#individualSlabsCard').removeClass('d-none');
        initialSlabs.forEach(addSlabRow);
    } else if ($('#branch_id').val()) {
        $('#individualSlabsCard').removeClass('d-none');
        DEFAULT_NINE_SLABS.forEach(addSlabRow);
    }
    updateDeptTargetsTotals();
    updateSlabPreviews();

    if (window.jQuery && $.fn.select2) {
        $('#branch_id, #role_key, #target_basis').each(function () {
            $(this).select2({
                width: '100%',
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
