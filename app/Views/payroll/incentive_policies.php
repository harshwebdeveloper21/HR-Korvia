<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 36px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important;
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
    .ip-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }
    .ip-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }
    .ip-stat-value {
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.1;
    }
    .ip-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.1);
        color: var(--hr-primary-text, #0b3d2e);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .ip-badge-soft {
        background: #f1f5f9;
        color: #334155;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 9px;
        border-radius: 999px;
        display: inline-block;
    }
    .ip-slab-table th {
        font-size: 11.5px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        background: #f8fafc;
        color: #475569;
        white-space: nowrap;
    }
    .ip-slab-table td {
        vertical-align: middle;
        padding: 6px 8px;
    }
    .ip-slab-preview {
        font-size: 11.5px;
        color: #475569;
        white-space: nowrap;
    }
    .ip-btn-secondary {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        height: 36px !important;
        padding: 0 14px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px;
        white-space: nowrap;
        text-decoration: none !important;
        box-shadow: none !important;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }
    .ip-btn-secondary:hover,
    .ip-btn-secondary:focus {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    .ip-btn-primary {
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
    }
    .ip-policy-name-text {
        display: inline-block;
        max-width: 210px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        vertical-align: middle;
    }
    @media (max-width: 767.98px) {
        #incentivePoliciesTable {
            width: 100% !important;
            table-layout: fixed !important;
        }
        #incentivePoliciesTable th,
        #incentivePoliciesTable td {
            padding: 10px 8px !important;
        }
        #incentivePoliciesTable thead th:last-child,
        #incentivePoliciesTable tbody td:last-child {
            width: 78px !important;
            white-space: nowrap !important;
            text-align: center !important;
        }
        .ip-policy-name-text {
            max-width: 100% !important;
            white-space: normal !important;
            word-break: break-word !important;
        }
        #incentivePoliciesTable_wrapper {
            overflow-x: hidden !important;
        }
    }
    .ip-inline-view-btn {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 2px 8px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: var(--hr-primary-text, #0b3d2e);
        cursor: pointer;
        line-height: 1.4;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .ip-inline-view-btn:hover {
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08);
        border-color: var(--hr-primary, #0b3d2e);
    }
    .ip-inline-view-btn i {
        font-size: 13px;
        color: #2563eb !important;
    }
    #policyDetailsModal .modal-dialog {
        max-width: 680px !important;
        width: calc(100% - 24px) !important;
        margin: 1.25rem auto !important;
    }
    #policyDetailsModal .modal-content,
    #policyDetailsModal .modal-header,
    #policyDetailsModal .modal-body,
    #policyDetailsModal .modal-footer {
        background-color: #ffffff !important;
    }
    #policyDetailsModal .modal-content {
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.16) !important;
    }
    .ip-detail-box {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        height: 100%;
    }
    #policyFormModal .modal-dialog {
        max-width: 780px !important;
        width: calc(100% - 24px) !important;
        margin: 1.25rem auto !important;
    }
    #policyFormModal .modal-content,
    #policyFormModal .modal-header,
    #policyFormModal .modal-body,
    #policyFormModal .modal-footer {
        background-color: #ffffff !important;
    }
    #policyFormModal .modal-content {
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 14px 36px rgba(15, 23, 42, 0.16) !important;
    }
    #policyFormModal .ip-check-inline {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        margin: 0;
    }
    #policyFormModal .ip-check-inline input[type="checkbox"] {
        width: 16px;
        height: 16px;
        margin: 0;
        position: static;
        accent-color: var(--hr-primary, #0b3d2e);
    }
    .ip-slab-del-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        padding: 0;
        border: 1px solid #fecaca;
        border-radius: 6px;
        background: #ffffff;
        color: #dc3545;
        cursor: pointer;
        transition: background-color 0.15s ease, border-color 0.15s ease;
    }
    .ip-slab-del-btn:hover {
        background: #fdecee;
        border-color: #dc3545;
    }
    .ip-slab-del-btn i {
        font-size: 17px;
        line-height: 1;
        color: #dc3545 !important;
    }
    #slabBuilderTable .js-slab-label { min-width: 105px; }
    #slabBuilderTable .js-slab-min,
    #slabBuilderTable .js-slab-max { min-width: 68px; }
    #slabBuilderTable .js-slab-type { min-width: 112px; }
    #slabBuilderTable .js-slab-val { min-width: 78px; }
    .ip-mobile-expand-btn {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        border: 1.5px solid var(--hr-primary, #0b3d2e);
        background: #ffffff;
        color: var(--hr-primary-text, #0b3d2e);
        font-size: 18px;
        font-weight: 700;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
        transition: all 0.15s ease;
    }
    .ip-mobile-expand-btn.is-open {
        background: var(--hr-primary, #0b3d2e);
        color: #ffffff;
    }
    .ip-mobile-detail-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3px solid var(--hr-primary, #0b3d2e);
        border-radius: 8px;
        padding: 10px 12px;
        font-size: 12.5px;
        width: 100%;
        max-width: 100%;
        box-sizing: border-box;
        white-space: normal;
        overflow-wrap: anywhere;
    }
    .ip-mobile-detail-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        padding: 5px 0;
        border-bottom: 1px solid #e2e8f0;
    }
    .ip-mobile-detail-row > span:first-child {
        flex-shrink: 0;
    }
    .ip-mobile-detail-row > span:last-child {
        text-align: right;
        word-break: break-word;
    }
    .ip-mobile-detail-row:last-of-type {
        border-bottom: none;
    }
    .ip-mob-actions-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
        margin-top: 10px;
        padding-top: 8px;
        border-top: 1px solid #e2e8f0;
    }
    .ip-mob-act-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
        height: 34px;
        padding: 0 10px;
        border-radius: 6px;
        font-size: 12.5px;
        font-weight: 600;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #1e293b;
        cursor: pointer;
        width: 100%;
    }
    .ip-mob-act-btn.is-edit {
        background: var(--hr-primary, #0b3d2e);
        border-color: var(--hr-primary, #0b3d2e);
        color: #ffffff;
    }
    .ip-mob-act-btn.is-delete {
        background: #fff5f5;
        border-color: #fecaca;
        color: #dc2626;
    }
    @media (max-width: 767.98px) {
        #incentivePoliciesTable {
            width: 100% !important;
            table-layout: fixed;
        }
        #incentivePoliciesTable td,
        #incentivePoliciesTable th {
            white-space: normal !important;
            word-break: break-word;
        }
        #incentivePoliciesTable .ip-policy-name-text {
            max-width: 100%;
        }
        #slabBuilderTable thead {
            display: none;
        }
        #slabBuilderTable,
        #slabBuilderTable tbody {
            display: block;
            width: 100%;
        }
        #slabBuilderTable tbody tr {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            border: 1px solid #e2e8f0 !important;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 10px;
            background: #ffffff;
        }
        #slabBuilderTable tbody td {
            display: block;
            border: none !important;
            padding: 0 !important;
            width: 100% !important;
        }
        #slabBuilderTable tbody td:nth-child(1),
        #slabBuilderTable tbody td:nth-child(6),
        #slabBuilderTable tbody td:nth-child(7) {
            grid-column: 1 / -1;
        }
        #slabBuilderTable tbody td::before {
            content: attr(data-label);
            display: block;
            font-size: 10.5px;
            font-weight: 700;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        #slabBuilderTable tbody td:nth-child(7) {
            display: flex;
            justify-content: flex-end;
            padding-top: 4px !important;
        }
        #slabBuilderTable tbody td:nth-child(7)::before {
            display: none;
        }
        #slabBuilderTable .js-slab-label,
        #slabBuilderTable .js-slab-min,
        #slabBuilderTable .js-slab-max,
        #slabBuilderTable .js-slab-type,
        #slabBuilderTable .js-slab-val {
            min-width: 0 !important;
            width: 100% !important;
        }
        #slabBuilderTable .ip-slab-preview {
            white-space: normal;
            background: #f8fafc;
            padding: 6px 8px !important;
            border-radius: 6px;
        }
    }
</style>

<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="ip-stat-card">
            <div>
                <div class="ip-stat-label">Total Policies</div>
                <div class="ip-stat-value"><?= (int) $totalPolicies ?></div>
            </div>
            <div class="ip-stat-icon"><i class="mdi mdi-file-document-multiple-outline"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="ip-stat-card">
            <div>
                <div class="ip-stat-label">Active Policies</div>
                <div class="ip-stat-value text-success"><?= (int) $activePolicies ?></div>
            </div>
            <div class="ip-stat-icon"><i class="mdi mdi-check-circle-outline"></i></div>
        </div>
    </div>
    <div class="col-12 col-xl-4">
        <div class="ip-stat-card">
            <div>
                <div class="ip-stat-label">Store Target &amp; Slabs</div>
                <div class="ip-stat-value" style="font-size: 14px; font-weight: 600; color: #334155;">Dynamic ₹, % &amp; Eligibility Rules</div>
            </div>
            <div class="ip-stat-icon"><i class="mdi mdi-tune-vertical"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3 mb-3">
                    <div>
                        <h4 class="card-title mb-1">Incentive Policies &amp; Dynamic Targets</h4>
                        <p class="text-muted mb-0" style="font-size: 12.5px;">Configure monthly store/department/individual sales targets, achievement % slabs, fixed ₹ or % payouts, caps, and eligibility thresholds.</p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 flex-shrink-0">
                        <a href="<?= base_url('/manageIncentive') ?>" class="btn ip-btn-secondary">
                            <i class="mdi mdi-arrow-left"></i> Manage Incentive
                        </a>
                        <a href="<?= base_url('/incentive-policies/create') ?>" class="btn hr-btnbg ip-btn-primary">
                            <i class="mdi mdi-plus"></i> Add Policy
                        </a>
                    </div>
                </div>

                <!-- Filters -->
                <form method="GET" action="<?= base_url('/incentive-policies') ?>" class="row g-2 align-items-center mb-3 p-3 rounded-2" style="background-color: #ffffff; border: 1px solid #e2e8f0;">
                    <div class="col-12 col-md-3">
                        <select name="branch_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                            <option value="">All Branches / Stores</option>
                            <?php foreach ($branches as $br): ?>
                                <option value="<?= (int) $br['id'] ?>" <?= (string) ($filters['branch_id'] ?? '') === (string) $br['id'] ? 'selected' : '' ?>>
                                    <?= esc($br['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-4">
                        <select name="role_key" class="form-select form-select-sm shadow-none" style="height: 36px;">
                            <option value="">All Roles / Positions</option>
                            <?php foreach ($roleLabels as $rk => $rl): ?>
                                <option value="<?= esc($rk) ?>" <?= (string) ($filters['role_key'] ?? '') === $rk ? 'selected' : '' ?>>
                                    <?= esc($rl) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-12 col-md-2">
                        <select name="is_active" class="form-select form-select-sm shadow-none" style="height: 36px;">
                            <option value="">All Status</option>
                            <option value="1" <?= (string) ($filters['is_active'] ?? '') === '1' ? 'selected' : '' ?>>Active</option>
                            <option value="0" <?= (string) ($filters['is_active'] ?? '') === '0' ? 'selected' : '' ?>>Inactive</option>
                        </select>
                    </div>
                    <div class="col-12 col-md-3 d-flex gap-2">
                        <button type="submit" class="btn hr-btnbg ip-btn-primary flex-fill">Filter</button>
                        <a href="<?= base_url('/incentive-policies') ?>" class="btn ip-btn-secondary flex-fill">Reset</a>
                    </div>
                </form>

                <!-- Policies Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="incentivePoliciesTable">
                        <thead>
                            <tr>
                                <th class="d-none d-md-table-cell">#</th>
                                <th>Policy Name</th>
                                <th class="d-none d-md-table-cell">Store / Branch</th>
                                <th class="d-none d-md-table-cell">Role / Basis</th>
                                <th class="d-none d-md-table-cell">Monthly Target</th>
                                <th class="d-none d-md-table-cell text-end">Actions</th>
                                <th class="d-md-none text-end" style="width: 70px;">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($policies as $idx => $p): ?>
                            <?php
                                $isActiveRow = (int) ($p['is_active'] ?? 0) === 1;
                                $branchText  = !empty($p['branch_name']) ? (string) $p['branch_name'] : 'All Branches';
                                $roleText    = (string) ($roleLabels[$p['role_key']] ?? $p['role_key']);
                                $basisText   = (string) ($basisLabels[$p['target_basis']] ?? $p['target_basis']);
                                $targetText  = '₹' . number_format((float) $p['monthly_target_amount'], 0);
                            ?>
                            <tr data-policy-row="<?= (int) $p['id'] ?>"
                                data-policy-name="<?= esc($p['policy_name']) ?>"
                                data-branch="<?= esc($branchText) ?>"
                                data-role="<?= esc($roleText) ?>"
                                data-basis="<?= esc($basisText) ?>"
                                data-target="<?= esc($targetText) ?>"
                                data-active="<?= $isActiveRow ? '1' : '0' ?>">
                                <td class="d-none d-md-table-cell"><?= $idx + 1 ?></td>
                                <td>
                                    <div class="fw-semibold text-dark">
                                        <span class="ip-policy-name-text" title="<?= esc($p['policy_name']) ?>"><?= esc($p['policy_name']) ?></span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2 flex-wrap mt-1">
                                        <span class="badge rounded-pill <?= $isActiveRow ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>" style="font-size: 10.5px;">
                                            <?= $isActiveRow ? 'Active' : 'Inactive' ?>
                                        </span>
                                        <button type="button" class="ip-inline-view-btn js-view-policy" data-id="<?= (int) $p['id'] ?>" title="View Full Name &amp; Policy Details">
                                            <i class="mdi mdi-eye"></i> View
                                        </button>
                                        <?php if (!empty($p['department_name'])): ?>
                                            <span class="ip-badge-soft"><?= esc($p['department_name']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell"><?= !empty($p['branch_name']) ? esc($p['branch_name']) : '<span class="text-muted">All Branches</span>' ?></td>
                                <td class="d-none d-md-table-cell">
                                    <div class="fw-semibold" style="font-size: 13px;"><?= esc($roleText) ?></div>
                                    <div class="text-muted" style="font-size: 11.5px;"><?= esc($basisText) ?></div>
                                </td>
                                <td class="d-none d-md-table-cell fw-bold text-dark text-nowrap"><?= esc($targetText) ?></td>
                                <td class="d-none d-md-table-cell text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary js-edit-policy" data-id="<?= (int) $p['id'] ?>" title="Edit Policy">
                                        <i class="mdi mdi-pencil"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-info js-view-policy" data-id="<?= (int) $p['id'] ?>" title="View Eligibility, Slabs &amp; Status">
                                        <i class="mdi mdi-eye"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary js-toggle-policy" data-id="<?= (int) $p['id'] ?>" title="<?= $isActiveRow ? 'Deactivate Policy' : 'Activate Policy' ?>">
                                        <i class="mdi <?= $isActiveRow ? 'mdi-close-circle-outline' : 'mdi-check-circle-outline' ?>"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary js-clone-policy" data-id="<?= (int) $p['id'] ?>" title="Clone Policy">
                                        <i class="mdi mdi-content-copy"></i>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger js-delete-policy" data-id="<?= (int) $p['id'] ?>" title="Delete Policy">
                                        <i class="mdi mdi-delete-outline"></i>
                                    </button>
                                </td>
                                <td class="d-md-none text-end" data-no-action-menu>
                                    <button type="button" class="ip-mobile-expand-btn js-mobile-expand" data-id="<?= (int) $p['id'] ?>" aria-label="Show Details">+</button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Policy Details Modal (Eligibility, Cap, Status & Slabs) -->
<div class="modal fade" id="policyDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="policyDetailsTitle">Policy Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="policyDetailsBody">
                <div class="text-center py-4 text-muted">Loading...</div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Incentive Policy Modal -->
<div class="modal fade" id="policyFormModal" tabindex="-1" aria-hidden="true">
    <style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 36px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 34px !important;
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
        #policyFormModal .form-label,
        #policyFormModal .ip-check-inline,
        #policyFormModal .ip-check-inline span {
            font-weight: 400 !important;
            color: #334155 !important;
        }
    </style>
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="policyModalTitle">Add Incentive Policy</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="policyFormModalBody">
                <form id="policyForm" novalidate>
                    <input type="hidden" id="policy_id" value="0">

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Policy Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="policy_name" placeholder="e.g. Store Manager - Varachha" required>
                            <div class="invalid-feedback" id="err_policy_name"></div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Role / Position <span class="text-danger">*</span></label>
                            <select class="form-select" id="role_key" required>
                                <?php foreach ($roleLabels as $rk => $rl): ?>
                                    <option value="<?= esc($rk) ?>"><?= esc($rl) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback" id="err_role_key"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Store / Branch</label>
                            <select class="form-select" id="branch_id">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $br): ?>
                                    <option value="<?= (int) $br['id'] ?>"><?= esc($br['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Department (Optional)</label>
                            <select class="form-select" id="department_id">
                                <option value="">All / Store-Wide</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int) $d['id'] ?>" data-branch="<?= (int) ($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Target Basis <span class="text-danger">*</span></label>
                            <select class="form-select" id="target_basis" required>
                                <?php foreach ($basisLabels as $bk => $bl): ?>
                                    <option value="<?= esc($bk) ?>"><?= esc($bl) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback" id="err_target_basis"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Monthly Target (&#8377;) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="1" class="form-control" id="monthly_target_amount" placeholder="e.g. 10000000" required>
                            <div class="invalid-feedback" id="err_monthly_target_amount"></div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Max Cap (% Net Sales)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="max_cap_percent" placeholder="Optional e.g. 0.50">
                            <div class="invalid-feedback" id="err_max_cap_percent"></div>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Min Achievement (%)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="min_achievement_pct" value="80">
                            <div class="invalid-feedback" id="err_min_achievement_pct"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min Gross Margin (%)</label>
                            <input type="number" step="0.01" min="0" class="form-control" id="min_gross_margin_pct" value="12">
                            <div class="invalid-feedback" id="err_min_gross_margin_pct"></div>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Min Google Reviews / Mo</label>
                            <input type="number" min="0" class="form-control" id="min_google_reviews" value="50">
                            <div class="invalid-feedback" id="err_min_google_reviews"></div>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label">Policy Notes / Conditions</label>
                            <input type="text" class="form-control" id="policy_notes" placeholder="Optional eligibility or payout notes...">
                        </div>
                        <div class="col-md-4 d-flex align-items-end gap-4 pb-2">
                            <label class="ip-check-inline" for="exclude_gst">
                                <input type="checkbox" id="exclude_gst" checked>
                                <span>Exclude GST</span>
                            </label>
                            <label class="ip-check-inline" for="is_active">
                                <input type="checkbox" id="is_active" checked>
                                <span>Active</span>
                            </label>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <h6 class="fw-bold mb-0">Department-wise Monthly Sales Targets</h6>
                            <small class="text-muted">Add multiple departments with staff count &amp; targets (optional).</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn ip-btn-secondary" id="btnUseDeptTotalTarget" title="Copy total department target into Monthly Target">
                                <i class="mdi mdi-check-circle-outline"></i> Use Total as Target
                            </button>
                            <button type="button" class="btn ip-btn-secondary" id="btnAddDeptTargetRow">
                                <i class="mdi mdi-plus"></i> Add Department
                            </button>
                        </div>
                    </div>

                    <div class="table-responsive mb-3">
                        <table class="table table-bordered ip-slab-table mb-0" id="deptTargetsTable">
                            <thead>
                                <tr>
                                    <th>Department</th>
                                    <th style="width: 100px;">Staff</th>
                                    <th style="width: 165px;">Individual Target (&#8377;)</th>
                                    <th style="width: 175px;">Department Target (&#8377;)</th>
                                    <th style="width: 50px;"></th>
                                </tr>
                            </thead>
                            <tbody id="deptTargetsBody"></tbody>
                            <tfoot>
                                <tr style="background:#f8fafc; font-weight:700;">
                                    <td>Total</td>
                                    <td id="deptTotalStaff">0</td>
                                    <td></td>
                                    <td id="deptTotalTarget">&#8377;0.00</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <hr>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <h6 class="fw-bold mb-0">Achievement Slabs (Dynamic &#8377; or %)</h6>
                            <small class="text-muted">Leave "Max %" empty on the top slab for open-ended tiers (e.g. 300% &amp; Above).</small>
                        </div>
                        <button type="button" class="btn ip-btn-secondary" id="btnAddSlabRow">
                            <i class="mdi mdi-plus"></i> Add Slab Row
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-bordered ip-slab-table mb-0" id="slabBuilderTable">
                            <thead>
                                <tr>
                                    <th>Slab Label</th>
                                    <th style="width: 110px;">Min %</th>
                                    <th style="width: 110px;">Max %</th>
                                    <th style="width: 145px;">Payout Type</th>
                                    <th style="width: 140px;">Amount / %</th>
                                    <th>Preview (on Target &#8377;)</th>
                                    <th style="width: 55px;"></th>
                                </tr>
                            </thead>
                            <tbody id="slabBuilderBody"></tbody>
                        </table>
                    </div>
                    <div class="text-danger small mt-2 d-none" id="err_slabs"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn hr-btnbg btn-sm" id="btnSavePolicy">
                    <i class="mdi mdi-content-save-outline me-1"></i> Save Policy
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    if ($.fn.DataTable && $('#incentivePoliciesTable').length) {
        $('#incentivePoliciesTable').DataTable({
            pageLength: 10,
            order: [[0, 'asc']],
            language: { search: '', searchPlaceholder: 'Search policies...' }
        });
    }

    const modalEl = document.getElementById('policyFormModal');
    const policyModal = modalEl ? new bootstrap.Modal(modalEl) : null;
    const detailsModalEl = document.getElementById('policyDetailsModal');
    const detailsModal = detailsModalEl ? new bootstrap.Modal(detailsModalEl) : null;

    function formatINR(num) {
        return '₹' + Number(num || 0).toLocaleString('en-IN', { maximumFractionDigits: 2 });
    }

    function updateSlabPreviews() {
        const target = parseFloat($('#monthly_target_amount').val()) || 0;
        $('#slabBuilderBody tr').each(function () {
            const $tr = $(this);
            const minPct = parseFloat($tr.find('.js-slab-min').val()) || 0;
            const maxRaw = $tr.find('.js-slab-max').val();
            const maxPct = maxRaw === '' ? null : (parseFloat(maxRaw) || 0);
            const type = $tr.find('.js-slab-type').val();
            const val = parseFloat($tr.find('.js-slab-val').val()) || 0;

            const minSales = target * (minPct / 100);
            const maxSales = maxPct !== null ? target * (maxPct / 100) : null;
            const salesText = maxSales !== null ? `${formatINR(minSales)} – ${formatINR(maxSales)}` : `${formatINR(minSales)}+`;
            const payoutText = type === 'percent'
                ? `${val}% (at min: ${formatINR(minSales * (val / 100))})`
                : formatINR(val);

            $tr.find('.js-slab-preview').html(`Sales: <strong>${salesText}</strong><br>Payout: <strong>${payoutText}</strong>`);
        });
    }

    function addSlabRow(s) {
        const row = s || { slab_label: '', min_achievement_pct: 80, max_achievement_pct: '', payout_type: 'fixed', payout_value: 0 };
        const maxVal = (row.max_achievement_pct === null || row.max_achievement_pct === undefined) ? '' : row.max_achievement_pct;
        const tr = `
            <tr>
                <td data-label="Slab Label"><input type="text" class="form-control form-control-sm js-slab-label" value="${$('<div>').text(row.slab_label || '').html()}" placeholder="e.g. 80% - 89%"></td>
                <td data-label="Min %"><input type="number" step="0.01" class="form-control form-control-sm js-slab-min" value="${row.min_achievement_pct ?? 0}"></td>
                <td data-label="Max %"><input type="number" step="0.01" class="form-control form-control-sm js-slab-max" value="${maxVal}" placeholder="Above"></td>
                <td data-label="Payout Type">
                    <select class="form-select form-select-sm js-slab-type">
                        <option value="fixed" ${row.payout_type === 'fixed' ? 'selected' : ''}>Fixed (₹)</option>
                        <option value="percent" ${row.payout_type === 'percent' ? 'selected' : ''}>% of Net Sales</option>
                    </select>
                </td>
                <td data-label="Amount / %"><input type="number" step="0.01" min="0" class="form-control form-control-sm js-slab-val" value="${row.payout_value ?? 0}"></td>
                <td data-label="Preview" class="ip-slab-preview js-slab-preview"></td>
                <td class="text-center">
                    <button type="button" class="ip-slab-del-btn js-remove-slab" title="Delete Slab Row">
                        <i class="mdi mdi-delete-outline"></i>
                    </button>
                </td>
            </tr>`;
        $('#slabBuilderBody').append(tr);
        updateSlabPreviews();
    }

    const ipDepartmentsList = <?= json_encode(array_map(static fn ($d) => ['id' => (int) $d['id'], 'name' => (string) $d['department_name'], 'branch_id' => (int) ($d['branch_id'] ?? 0)], $departments), JSON_UNESCAPED_UNICODE) ?>;

    function buildDeptOptionsHtml(selectedId, selectedName) {
        let html = '<option value="">-- Select Department --</option>';
        let matched = false;
        ipDepartmentsList.forEach(d => {
            const isSel = (selectedId && Number(selectedId) === Number(d.id)) || (!selectedId && selectedName && selectedName.toLowerCase() === d.name.toLowerCase());
            if (isSel) matched = true;
            html += `<option value="${d.id}" data-name="${$('<div>').text(d.name).html()}" ${isSel ? 'selected' : ''}>${$('<div>').text(d.name).html()}</option>`;
        });
        if (!matched && selectedName) {
            html += `<option value="" data-name="${$('<div>').text(selectedName).html()}" selected>${$('<div>').text(selectedName).html()}</option>`;
        }
        return html;
    }

    function updateDeptTargetsTotals() {
        let totalStaff = 0;
        let totalTarget = 0;
        $('#deptTargetsBody tr').each(function () {
            const staff = parseInt($(this).find('.js-dt-staff').val() || 0, 10) || 0;
            const dTarget = parseFloat($(this).find('.js-dt-dept-target').val() || 0) || 0;
            totalStaff += staff;
            totalTarget += dTarget;
        });
        $('#deptTotalStaff').text(totalStaff);
        $('#deptTotalTarget').text(formatINR(totalTarget));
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
                <td>
                    <select class="form-select form-select-sm js-dt-dept">
                        ${buildDeptOptionsHtml(deptId, deptName)}
                    </select>
                </td>
                <td>
                    <input type="number" min="0" step="1" class="form-control form-control-sm js-dt-staff" value="${staff}">
                </td>
                <td>
                    <input type="number" min="0" step="0.01" class="form-control form-control-sm js-dt-ind-target" placeholder="e.g. 1400000" value="${indTarget}">
                </td>
                <td>
                    <input type="number" min="0" step="0.01" class="form-control form-control-sm js-dt-dept-target" placeholder="Auto calculated" value="${deptTarget}">
                </td>
                <td class="text-center">
                    <button type="button" class="ip-slab-del-btn js-remove-dt" title="Delete Department Row">
                        <i class="mdi mdi-delete-outline"></i>
                    </button>
                </td>
            </tr>
        `);
        updateDeptTargetsTotals();
    }

    $('#btnAddDeptTargetRow').on('click', () => addDeptTargetRow());
    $(document).on('click', '.js-remove-dt', function () {
        $(this).closest('tr').remove();
        updateDeptTargetsTotals();
    });
    $(document).on('input change', '.js-dt-staff, .js-dt-ind-target', function () {
        const $tr = $(this).closest('tr');
        const staff = parseInt($tr.find('.js-dt-staff').val() || 0, 10) || 0;
        const ind = parseFloat($tr.find('.js-dt-ind-target').val() || 0) || 0;
        if (ind > 0 || staff >= 0) {
            $tr.find('.js-dt-dept-target').val((staff * ind).toFixed(2));
        }
        updateDeptTargetsTotals();
    });
    $(document).on('input change', '.js-dt-dept-target', updateDeptTargetsTotals);
    $('#btnUseDeptTotalTarget').on('click', function () {
        const total = updateDeptTargetsTotals();
        if (total > 0) {
            $('#monthly_target_amount').val(total.toFixed(2)).trigger('input');
        }
    });

    function resetPolicyModal() {
        $('#policy_id').val(0);
        $('#policyModalTitle').text('Add Incentive Policy');
        $('#policy_name').val('');
        $('#role_key').val('store_manager');
        $('#branch_id').val('');
        $('#department_id').val('');
        $('#deptTargetsBody').empty();
        updateDeptTargetsTotals();
        $('#target_basis').val('store_net_sales');
        $('#monthly_target_amount').val('10000000');
        $('#max_cap_percent').val('');
        $('#min_achievement_pct').val('80');
        $('#min_gross_margin_pct').val('12');
        $('#min_google_reviews').val('50');
        $('#exclude_gst').prop('checked', true);
        $('#is_active').prop('checked', true);
        $('#policy_notes').val('');
        $('#slabBuilderBody').empty();
        addSlabRow({ slab_label: 'Below 80%', min_achievement_pct: 0, max_achievement_pct: 79.99, payout_type: 'fixed', payout_value: 0 });
        addSlabRow({ slab_label: '80% - 89%', min_achievement_pct: 80, max_achievement_pct: 89.99, payout_type: 'fixed', payout_value: 16000 });
        addSlabRow({ slab_label: '100% & Above', min_achievement_pct: 100, max_achievement_pct: '', payout_type: 'fixed', payout_value: 40000 });
    }

    function clearPolicyFormErrors() {
        $('#policyForm .is-invalid').removeClass('is-invalid');
        $('#policyForm .invalid-feedback').text('').hide();
        $('#err_slabs').addClass('d-none').text('');
    }

    function showPolicyValidationErrors(errors, fallbackMsg) {
        clearPolicyFormErrors();
        const errMap = errors && typeof errors === 'object' ? errors : {};
        let firstTarget = null;

        Object.keys(errMap).forEach((field) => {
            const msg = String(errMap[field] || '');
            if (!msg) return;

            if (field === 'slabs') {
                $('#err_slabs').removeClass('d-none').text(msg);
                if (!firstTarget) firstTarget = document.getElementById('err_slabs');
                return;
            }
            const $input = $('#' + field);
            const $errEl = $('#err_' + field);
            if ($input.length) {
                $input.addClass('is-invalid');
                if (!firstTarget) firstTarget = $input[0];
            }
            if ($errEl.length) $errEl.text(msg).show();
        });

        if (firstTarget && typeof firstTarget.scrollIntoView === 'function') {
            firstTarget.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else if (!Object.keys(errMap).length && fallbackMsg) {
            $('#err_slabs').removeClass('d-none').text(fallbackMsg);
        }
    }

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

    $('#btnAddPolicy').on('click', function () {
        clearPolicyFormErrors();
        resetPolicyModal();
        if (policyModal) policyModal.show();
    });

    $('#btnAddSlabRow').on('click', () => addSlabRow());
    $(document).on('click', '.js-remove-slab', function () {
        $(this).closest('tr').remove();
    });
    $(document).on('input change', '#monthly_target_amount, .js-slab-min, .js-slab-max, .js-slab-type, .js-slab-val', updateSlabPreviews);

    function openPolicyForEdit(id, isClone) {
        clearPolicyFormErrors();
        $.getJSON(`<?= base_url('api/incentive-policies') ?>/${id}`, function (res) {
            if (!res || res.status !== 'success') return;
            const p = res.data.policy;
            const slabs = res.data.slabs || [];
            const deptTargets = res.data.department_targets || [];
            $('#policy_id').val(isClone ? 0 : p.id);
            $('#policyModalTitle').text(isClone ? 'Clone Incentive Policy' : 'Edit Incentive Policy');
            $('#policy_name').val(isClone ? (p.policy_name + ' (Copy)') : p.policy_name);
            $('#role_key').val(p.role_key);
            $('#branch_id').val(p.branch_id || '');
            $('#department_id').val(p.department_id || '');
            $('#target_basis').val(p.target_basis);
            $('#monthly_target_amount').val(p.monthly_target_amount);
            $('#max_cap_percent').val(p.max_cap_percent !== null ? p.max_cap_percent : '');
            $('#min_achievement_pct').val(p.min_achievement_pct);
            $('#min_gross_margin_pct').val(p.min_gross_margin_pct);
            $('#min_google_reviews').val(p.min_google_reviews);
            $('#exclude_gst').prop('checked', Number(p.exclude_gst) === 1);
            $('#is_active').prop('checked', Number(p.is_active) === 1);
            $('#policy_notes').val(p.notes || '');

            $('#deptTargetsBody').empty();
            if (deptTargets.length) {
                deptTargets.forEach(addDeptTargetRow);
            }
            updateDeptTargetsTotals();

            $('#slabBuilderBody').empty();
            if (slabs.length) {
                slabs.forEach(addSlabRow);
            } else {
                addSlabRow();
            }
            if (policyModal) policyModal.show();
        });
    }

    $(document).on('click', '.js-mobile-expand', function () {
        const $btn = $(this);
        const $tr = $btn.closest('tr');
        const id = $btn.data('id');
        const $next = $tr.next('tr.ip-mobile-detail-tr');

        if ($next.length) {
            $next.remove();
            $btn.removeClass('is-open').text('+');
            return;
        }

        const esc = (v) => $('<div>').text(v || '').html();
        const isActive = String($tr.attr('data-active')) === '1';
        const visibleCols = $('#incentivePoliciesTable thead th:visible').length || 2;
        const detailHtml = `
            <tr class="ip-mobile-detail-tr d-md-none">
                <td colspan="${visibleCols}" class="p-2" style="background: #ffffff;">
                    <div class="ip-mobile-detail-box">
                        <div class="ip-mobile-detail-row"><span class="text-muted">Full Name</span><span class="fw-semibold">${esc($tr.attr('data-policy-name'))}</span></div>
                        <div class="ip-mobile-detail-row"><span class="text-muted">Store / Branch</span><span class="fw-semibold">${esc($tr.attr('data-branch'))}</span></div>
                        <div class="ip-mobile-detail-row"><span class="text-muted">Role</span><span class="fw-semibold">${esc($tr.attr('data-role'))}</span></div>
                        <div class="ip-mobile-detail-row"><span class="text-muted">Basis</span><span>${esc($tr.attr('data-basis'))}</span></div>
                        <div class="ip-mobile-detail-row"><span class="text-muted">Monthly Target</span><span class="fw-bold text-dark">${esc($tr.attr('data-target'))}</span></div>
                        <div class="ip-mob-actions-grid">
                            <button type="button" class="ip-mob-act-btn is-edit js-edit-policy" data-id="${id}"><i class="mdi mdi-pencil"></i> Edit</button>
                            <button type="button" class="ip-mob-act-btn js-toggle-policy" data-id="${id}"><i class="mdi ${isActive ? 'mdi-close-circle-outline' : 'mdi-check-circle-outline'}"></i> ${isActive ? 'Deactivate' : 'Activate'}</button>
                            <button type="button" class="ip-mob-act-btn js-clone-policy" data-id="${id}"><i class="mdi mdi-content-copy"></i> Clone</button>
                            <button type="button" class="ip-mob-act-btn is-delete js-delete-policy" data-id="${id}"><i class="mdi mdi-delete-outline"></i> Delete</button>
                        </div>
                    </div>
                </td>
            </tr>`;
        $tr.after(detailHtml);
        $btn.addClass('is-open').text('−');
    });

    $(document).on('click', '.js-view-policy', function () {
        const id = $(this).data('id');
        $('#policyDetailsTitle').text('Policy Eligibility, Slabs & Status');
        $('#policyDetailsBody').html('<div class="text-center py-4 text-muted">Loading policy details...</div>');
        if (detailsModal) detailsModal.show();

        $.getJSON(`<?= base_url('api/incentive-policies') ?>/${id}`, function (res) {
            if (!res || res.status !== 'success') {
                $('#policyDetailsBody').html('<div class="alert alert-danger mb-0">Unable to load policy details.</div>');
                return;
            }
            const p = res.data.policy;
            const slabs = res.data.slabs || [];
            const target = parseFloat(p.monthly_target_amount) || 0;
            const isActive = Number(p.is_active) === 1;
            const capText = p.max_cap_percent !== null && p.max_cap_percent !== '' ? `${Number(p.max_cap_percent).toFixed(2)}% of Net Sales` : 'No Cap';

            let slabRows = '';
            slabs.forEach((s) => {
                const minPct = parseFloat(s.min_achievement_pct) || 0;
                const maxPct = s.max_achievement_pct !== null && s.max_achievement_pct !== '' ? parseFloat(s.max_achievement_pct) : null;
                const minSales = target * (minPct / 100);
                const maxSales = maxPct !== null ? target * (maxPct / 100) : null;
                const salesRange = maxSales !== null ? `${formatINR(minSales)} – ${formatINR(maxSales)}` : `${formatINR(minSales)}+`;
                const payout = s.payout_type === 'percent' ? `${Number(s.payout_value).toFixed(2)}% of Net Sales` : formatINR(s.payout_value);
                slabRows += `<tr>
                    <td class="fw-semibold">${$('<div>').text(s.slab_label || '').html()}</td>
                    <td>${minPct}%${maxPct !== null ? ' – ' + maxPct + '%' : '+'}</td>
                    <td>${salesRange}</td>
                    <td class="fw-bold text-dark">${payout}</td>
                </tr>`;
            });

            $('#policyDetailsTitle').text(p.policy_name || 'Policy Details');
            $('#policyDetailsBody').html(`
                <div class="ip-detail-box mb-3">
                    <div class="text-muted" style="font-size:11px; text-transform:uppercase; letter-spacing:0.04em;">Full Policy Name</div>
                    <div class="fw-bold text-dark" style="font-size:15px;">${$('<div>').text(p.policy_name || '').html()}</div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6 col-md-3">
                        <div class="ip-detail-box">
                            <div class="text-muted" style="font-size:11px;">Status</div>
                            <div class="fw-bold ${isActive ? 'text-success' : 'text-secondary'}">${isActive ? 'Active' : 'Inactive'}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="ip-detail-box">
                            <div class="text-muted" style="font-size:11px;">Monthly Target</div>
                            <div class="fw-bold text-dark">${formatINR(target)}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="ip-detail-box">
                            <div class="text-muted" style="font-size:11px;">Min Achievement</div>
                            <div class="fw-bold">${Number(p.min_achievement_pct || 0)}%</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="ip-detail-box">
                            <div class="text-muted" style="font-size:11px;">Min Gross Margin</div>
                            <div class="fw-bold">${Number(p.min_gross_margin_pct || 0)}%</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="ip-detail-box">
                            <div class="text-muted" style="font-size:11px;">Min Google Reviews / Mo</div>
                            <div class="fw-bold">${Number(p.min_google_reviews || 0)}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-4">
                        <div class="ip-detail-box">
                            <div class="text-muted" style="font-size:11px;">Max Incentive Cap</div>
                            <div class="fw-bold">${capText}</div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4">
                        <div class="ip-detail-box">
                            <div class="text-muted" style="font-size:11px;">GST Rule</div>
                            <div class="fw-bold">${Number(p.exclude_gst) === 1 ? 'Excludes GST' : 'Includes GST'}</div>
                        </div>
                    </div>
                </div>
                ${p.notes ? `<div class="ip-detail-box mb-3" style="font-size:12.5px;"><strong>Notes:</strong> ${$('<div>').text(p.notes).html()}</div>` : ''}
                ${(() => {
                    const dts = res.data.department_targets || [];
                    if (!dts.length) return '';
                    let ts = 0, tt = 0;
                    const dtRows = dts.map(d => {
                        const s = parseInt(d.staff_count || 0, 10) || 0;
                        const t = parseFloat(d.department_target || 0) || 0;
                        ts += s; tt += t;
                        return `<tr>
                            <td class="fw-semibold">${$('<div>').text(d.department_name || '-').html()}</td>
                            <td>${s}</td>
                            <td class="text-end">${formatINR(d.individual_target || 0)}</td>
                            <td class="text-end fw-bold">${formatINR(t)}</td>
                        </tr>`;
                    }).join('');
                    return `
                        <h6 class="fw-bold mb-2">Department-wise Monthly Sales Targets</h6>
                        <div class="table-responsive mb-3">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Department</th>
                                        <th>Staff</th>
                                        <th class="text-end">Individual Target</th>
                                        <th class="text-end">Department Target</th>
                                    </tr>
                                </thead>
                                <tbody>${dtRows}</tbody>
                                <tfoot>
                                    <tr style="background:#f8fafc; font-weight:700;">
                                        <td>Total</td>
                                        <td>${ts}</td>
                                        <td></td>
                                        <td class="text-end">${formatINR(tt)}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        ${slabs.length ? dts.filter(d => (parseFloat(d.individual_target || 0) || 0) > 0).map((d, dIdx) => {
                            const indT = parseFloat(d.individual_target || 0) || 0;
                            const fmtCompact = (n) => {
                                if (n >= 100000) {
                                    const l = n / 100000;
                                    return '₹' + ((Math.abs(l - Math.round(l)) < 0.005) ? Math.round(l) : l.toFixed(2).replace(/\.?0+$/, '')) + 'L';
                                }
                                return formatINR(n);
                            };
                            const pRows = slabs.map(s => {
                                const mn = Number(s.min_achievement_pct || 0);
                                const mx = s.max_achievement_pct !== null && s.max_achievement_pct !== '' ? Number(s.max_achievement_pct) : null;
                                const mnSales = indT * (mn / 100);
                                const mxSales = mx !== null ? indT * ((mx + (mx % 1 === 0 ? 0.99 : 0)) / 100) : null;
                                const sRange = (mn === 0 && mx !== null)
                                    ? `Below ${formatINR(indT * (Math.ceil(mx) / 100))}`
                                    : (mxSales !== null ? `${fmtCompact(mnSales)} – ${fmtCompact(mxSales)}` : `${fmtCompact(mnSales)} & Above`);
                                const v = Number(s.payout_value || 0);
                                const incTxt = s.payout_type === 'percent'
                                    ? (v === 0 ? '₹0' : (mxSales !== null ? `${formatINR(mnSales * (v / 100))} – ${formatINR(mxSales * (v / 100))}` : `${formatINR(mnSales * (v / 100))} & Above`))
                                    : formatINR(v);
                                return `<tr>
                                    <td class="fw-semibold">${$('<div>').text(s.slab_label || (mx === null ? mn + '% & Above' : mn + '%–' + mx + '%')).html()}</td>
                                    <td>${sRange}</td>
                                    <td class="fw-semibold text-dark">${incTxt}</td>
                                </tr>`;
                            }).join('');
                            return `
                                <div class="mb-3">
                                    <div class="fw-bold text-dark mb-1" style="font-size:13px;">${dIdx + 1}. ${$('<div>').text(d.department_name || '-').html()} &ndash; Individual Target ${formatINR(indT)}</div>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Achievement</th>
                                                    <th>Actual Net Sales</th>
                                                    <th>Incentive Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>${pRows}</tbody>
                                        </table>
                                    </div>
                                </div>`;
                        }).join('') : ''}`;
                })()}
                <h6 class="fw-bold mb-2">Achievement Slabs (${slabs.length})</h6>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Slab</th>
                                <th>Achievement %</th>
                                <th>Net Sales Range</th>
                                <th>Incentive</th>
                            </tr>
                        </thead>
                        <tbody>${slabRows || '<tr><td colspan="4" class="text-center text-muted">No slabs defined.</td></tr>'}</tbody>
                    </table>
                </div>
            `);
        });
    });

    $(document).on('click', '.js-edit-policy', function () {
        window.location.href = `<?= base_url('incentive-policies/edit') ?>/${$(this).data('id')}`;
    });
    $(document).on('click', '.js-clone-policy', function () {
        window.location.href = `<?= base_url('incentive-policies/clone') ?>/${$(this).data('id')}`;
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
            department_id: $('#department_id').val() || null,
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

        clearPolicyFormErrors();
        const $btn = $(this).prop('disabled', true);
        $.ajax({
            url: '<?= base_url('api/incentive-policies/save') ?>',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function (res) {
                $btn.prop('disabled', false);
                if (res && res.status === 'success') {
                    if (policyModal) policyModal.hide();
                    Swal.fire({ icon: 'success', title: 'Saved', text: res.message, timer: 1400, showConfirmButton: false })
                        .then(() => window.location.reload());
                } else {
                    showPolicyValidationErrors(res && res.errors, (res && res.message) || 'Could not save policy.');
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false);
                const json = xhr.responseJSON || {};
                showPolicyValidationErrors(json.errors, json.message || 'Failed to save policy.');
            }
        });
    });

    $(document).on('click', '.js-toggle-policy', function () {
        const id = $(this).data('id');
        $.post(`<?= base_url('api/incentive-policies/toggle') ?>/${id}`, function (res) {
            if (res && res.status === 'success') {
                window.location.reload();
            }
        });
    });

    $(document).on('click', '.js-delete-policy', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete Policy?',
            text: 'This will remove the policy and its achievement slabs.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            confirmButtonColor: '#dc2626'
        }).then((r) => {
            if (!r.isConfirmed) return;
            $.ajax({
                url: `<?= base_url('api/incentive-policies/delete') ?>/${id}`,
                method: 'DELETE',
                success: function (res) {
                    if (res && res.status === 'success') {
                        window.location.reload();
                    }
                }
            });
        });
    });
    if (window.jQuery && $.fn.select2) {
        $('select[name="branch_id"], select[name="role_key"], select[name="is_active"], #role_key, #branch_id, #department_id, #target_basis').each(function () {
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
