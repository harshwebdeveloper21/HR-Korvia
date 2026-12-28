<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<style>
    .ctc-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 15px 18px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        height: 100%;
    }
    .ctc-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }
    .ctc-stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.15;
    }
    .ctc-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.1);
        color: var(--hr-primary-text, #0b3d2e);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .ctc-btn-secondary {
        background: #ffffff !important;
        color: #1e293b !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        height: 36px !important;
        padding: 0 13px !important;
        font-size: 13px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 6px;
        white-space: nowrap;
        text-decoration: none !important;
    }
    .ctc-btn-secondary:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
        border-color: #94a3b8 !important;
    }
    .ctc-emp-link {
        color: var(--hr-primary-text, #0b3d2e);
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }
    .ctc-emp-link:hover {
        text-decoration: underline;
    }
    .ctc-action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 6px;
        border: 1px solid var(--hr-primary-text, #0b3d2e);
        background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08);
        color: var(--hr-primary-text, #0b3d2e) !important;
        font-size: 15px;
        text-decoration: none !important;
        transition: all 0.15s ease;
    }
    .ctc-action-btn:hover {
        background: var(--hr-primary-text, #0b3d2e);
        border-color: var(--hr-primary-text, #0b3d2e);
        color: #ffffff !important;
    }
    .ctc-action-btn-edit {
        border-color: #0b3d2e;
        background: #0b3d2e;
        color: #ffffff !important;
    }
    .ctc-action-btn-edit:hover {
        background: #082e23;
        border-color: #082e23;
        color: #ffffff !important;
    }
    #ctcReportTable thead th {
        white-space: nowrap;
        font-size: 11.5px;
    }
    #ctcReportTable tbody td,
    #ctcReportTable tfoot td {
        white-space: nowrap;
        font-size: 12.5px;
    }
    #ctcReportTable tfoot td {
        background: #e2e8f0;
        color: #0f172a;
        font-weight: 700;
    }
    #ctcBreakupModal .modal-dialog {
        max-width: 680px !important;
        width: calc(100% - 24px) !important;
        margin: 1.25rem auto !important;
    }
    #ctcBreakupModal .modal-content,
    #ctcBreakupModal .modal-header,
    #ctcBreakupModal .modal-body,
    #ctcBreakupModal .modal-footer,
    #ctcEditModal .modal-content,
    #ctcEditModal .modal-header,
    #ctcEditModal .modal-body,
    #ctcEditModal .modal-footer {
        background-color: #ffffff !important;
    }
    #ctcEditModal .modal-dialog {
        max-width: 820px !important;
        width: calc(100% - 20px) !important;
        margin: 0.75rem auto !important;
    }
    #ctcEditForm {
        display: flex;
        flex-direction: column;
        max-height: calc(100dvh - 1.5rem);
        min-height: 0;
        overflow: hidden;
    }
    #ctcEditModal .modal-header,
    #ctcEditModal .modal-footer {
        flex: 0 0 auto;
    }
    #ctcEditModal .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    #btnCtcSaveSalary {
        background: var(--hr-primary-text, #0b3d2e) !important;
        border-color: var(--hr-primary-text, #0b3d2e) !important;
        color: #ffffff !important;
    }
    #btnCtcSaveSalary:hover {
        background: #082e23 !important;
        border-color: #082e23 !important;
        color: #ffffff !important;
    }
    #btnCtcSaveSalary:disabled {
        opacity: 0.65;
    }
    .ctc-breakup-box {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 12px;
        height: 100%;
    }
    .ctc-stat-card > div:first-child {
        min-width: 0;
    }
    .ctc-stat-value {
        word-break: break-word;
    }
    @media (max-width: 767.98px) {
        #ctcReportTable tfoot {
            display: none !important;
        }
        #ctcReportTable .expand-toggle {
            border-color: var(--hr-primary-text, #0b3d2e);
            color: var(--hr-primary-text, #0b3d2e);
            margin: 0 auto;
        }
        #ctcReportTable .expand-toggle:hover,
        #ctcReportTable .expand-toggle.expanded {
            background: var(--hr-primary-text, #0b3d2e);
            border-color: var(--hr-primary-text, #0b3d2e);
            color: #ffffff;
        }
        #ctcReportTable td.ctc-name-cell {
            white-space: normal !important;
        }
        #ctcReportTable .expanded-details {
            border-left-color: var(--hr-primary-text, #0b3d2e);
            padding: 10px 12px;
        }
        #ctcReportTable .expanded-details.show {
            width: calc(100% + 60px);
            max-width: calc(100vw - 52px);
            margin-right: -60px;
            margin-top: 10px;
            box-sizing: border-box;
        }
        #ctcReportTable .detail-label,
        #ctcReportTable .detail-value {
            font-size: 12px;
        }
        #ctcReportTable .detail-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            margin-top: 10px;
        }
        #ctcReportTable .detail-actions .btn {
            width: 100%;
            justify-content: center;
            font-size: 12px;
            padding: 6px 10px;
            border-radius: 6px;
        }
    }
    .ctc-code-badge {
        display: inline-block;
        background: #5cb4e4;
        color: #ffffff;
        font-size: 10.5px;
        font-weight: 600;
        padding: 1px 6px;
        border-radius: 4px;
        line-height: 1.4;
        margin-right: 5px;
    }
    @media (max-width: 575.98px) {
        .ctc-stat-card {
            padding: 12px 14px;
        }
        .ctc-stat-value {
            font-size: 18px;
        }
        .ctc-export-actions {
            display: grid !important;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
            width: 100%;
        }
        .ctc-export-actions .btn {
            width: 100% !important;
            margin: 0 !important;
            padding: 0 10px !important;
            justify-content: center;
        }
    }
</style>

<!-- Summary Cards -->
<div class="row g-2 g-sm-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Total Employees</div>
                <div class="ctc-stat-value" id="ctcStatEmployees">0</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-account-group-outline"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Total Monthly CTC</div>
                <div class="ctc-stat-value" id="ctcStatMonthly">&#8377;0.00</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-calendar-month-outline"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Total Annual CTC</div>
                <div class="ctc-stat-value" id="ctcStatAnnual">&#8377;0.00</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-cash-multiple"></i></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctc-stat-card">
            <div>
                <div class="ctc-stat-label">Average Annual CTC</div>
                <div class="ctc-stat-value" id="ctcStatAvg">&#8377;0.00</div>
            </div>
            <div class="ctc-stat-icon"><i class="mdi mdi-chart-line"></i></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-2 mb-3">
                    <div>
                        <h4 class="card-title mb-0">CTC Report (Cost to Company)</h4>
                    </div>
                    <div class="d-flex flex-wrap gap-2 flex-shrink-0 ctc-export-actions">
                        <button type="button" class="btn hr-btnbg btn-sm" id="btnCtcExportExcel" style="height: 36px;">
                            <i class="mdi mdi-file-excel me-1"></i> Export Excel
                        </button>
                        <button type="button" class="btn ctc-btn-secondary" id="btnCtcExportPdf">
                            <i class="mdi mdi-file-pdf-box text-danger"></i> Export PDF
                        </button>
                    </div>
                </div>

                <!-- Filters -->
                <div class="p-3 rounded-2 mb-3" style="background: #ffffff; border: 1px solid #e2e8f0;">
                    <div class="row g-2 align-items-end">
                        <div class="col-12 col-sm-6 col-lg-2">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Branch</label>
                            <select id="ctc_branch_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Branches</option>
                                <?php foreach ($branches as $br): ?>
                                    <option value="<?= (int) $br['id'] ?>" <?= (string) $activeBranch === (string) $br['id'] ? 'selected' : '' ?>>
                                        <?= esc($br['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Department</label>
                            <select id="ctc_department_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Departments</option>
                                <?php foreach ($departments as $d): ?>
                                    <option value="<?= (int) $d['id'] ?>"><?= esc($d['department_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-2">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Designation</label>
                            <select id="ctc_designation_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Designations</option>
                                <?php foreach ($designations as $des): ?>
                                    <option value="<?= (int) $des['id'] ?>"><?= esc($des['designation_name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 col-sm-6 col-lg-3">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Employee</label>
                            <select id="ctc_employee_id" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All Employees</option>
                                <?php foreach ($employees as $emp): ?>
                                    <?php
                                        $empName = trim(((string) ($emp['firstname'] ?? '')) . ' ' . ((string) ($emp['lastname'] ?? '')));
                                        if ($empName === '') $empName = (string) ($emp['username'] ?? '');
                                        $empLabel = (!empty($emp['employee_id']) ? $emp['employee_id'] . ' - ' : '') . $empName;
                                    ?>
                                    <option value="<?= (int) $emp['id'] ?>"><?= esc($empLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6 col-lg-1">
                            <label class="form-label mb-1 fw-semibold" style="font-size: 12px;">Status</label>
                            <select id="ctc_status" class="form-select form-select-sm shadow-none" style="height: 36px;">
                                <option value="">All</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>
                        <div class="col-6 col-lg-2 d-flex gap-2">
                            <button type="button" class="btn hr-btnbg btn-sm flex-fill" id="btnCtcApply" style="height: 36px;">Filter</button>
                            <button type="button" class="btn ctc-btn-secondary flex-fill" id="btnCtcReset">Reset</button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="ctcReportTable" class="table table-hover align-middle w-100">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th class="text-end desktop-only-col">Basic</th>
                                <th class="text-end desktop-only-col" title="Statutory Bonus (part of Gross)">Bonus</th>
                                <th class="text-end desktop-only-col">HRA</th>
                                <th class="text-end desktop-only-col">Gross</th>
                                <th class="text-end desktop-only-col">Monthly CTC</th>
                                <th class="text-end desktop-only-col">Annual CTC</th>
                                <th class="text-center desktop-only-col">Action</th>
                                <th class="mobile-expand-col text-center" style="width: 68px;">Details</th>
                            </tr>
                        </thead>
                        <tbody id="ctcReportBody"></tbody>
                        <tfoot id="ctcReportFoot">
                            <tr>
                                <td>TOTAL (0 Employees)</td>
                                <td class="text-end desktop-only-col">&#8377;0.00</td>
                                <td class="text-end desktop-only-col">&#8377;0.00</td>
                                <td class="text-end desktop-only-col">&#8377;0.00</td>
                                <td class="text-end desktop-only-col">&#8377;0.00</td>
                                <td class="text-end desktop-only-col">&#8377;0.00</td>
                                <td class="text-end desktop-only-col">&#8377;0.00</td>
                                <td class="desktop-only-col"></td>
                                <td class="mobile-expand-col"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Employee Full CTC Breakup Modal -->
<div class="modal fade" id="ctcBreakupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="ctcBreakupTitle">Employee CTC Breakup</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="ctcBreakupBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Edit Salary Breakdown & Statutory CTC Modal (No Page Reload) -->
<div class="modal fade" id="ctcEditModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="ctcEditForm">
                <?= csrf_field() ?>
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="ctcEditTitle">Edit Salary Breakdown</h5>
                        <div class="text-muted" style="font-size:12px;" id="ctcEditSubtitle"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="edit_ctc_user_id" name="user_id" value="">
                    <div id="ctcEditAlert" class="alert alert-danger py-2 px-3 d-none" style="font-size:13px;"></div>

                    <div class="row g-3 align-items-end mb-3">
                        <div class="col-12 col-md-5">
                            <label class="form-label fw-semibold mb-1" style="font-size:12.5px;">Salary Group</label>
                            <select class="form-select form-select-sm" id="edit_ctc_salary_group_id" name="salary_group_id" style="height:36px;">
                                <option value="">-- Select Salary Group --</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold mb-1" style="font-size:12.5px;">Gross Salary (Monthly)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control" id="edit_ctc_gross_salary" name="gross_salary" value="0.00" style="height:36px;">
                            </div>
                        </div>
                        <div class="col-12 col-md-3">
                            <button type="button" class="btn ctc-btn-secondary w-100" id="btnCtcAutoCalc" title="Auto calculate from Salary Group & Gross">
                                <i class="mdi mdi-calculator-variant-outline"></i> Auto Calc
                            </button>
                        </div>
                    </div>

                    <h6 class="fw-semibold mb-2 pt-2" style="color:#0f172a; font-size:13.5px; border-top:1px solid #e2e8f0;">Salary Breakdown &amp; Statutory CTC</h6>

                    <div class="row g-3">
                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Basic Salary</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_basic_salary" name="basic_salary" value="0.00">
                            </div>
                            <div class="text-danger mt-1 d-none" id="err_ctc_basic" style="font-size:11px;"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">HRA</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_hra" name="hra" value="0.00">
                            </div>
                            <div class="text-danger mt-1 d-none" id="err_ctc_hra" style="font-size:11px;"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Statutory Bonus</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_statutory_bonus" name="statutory_bonus" value="0.00">
                            </div>
                            <div class="text-danger mt-1 d-none" id="err_ctc_bonus" style="font-size:11px;"></div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Other Allowance</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_other_allowance" name="other_allowance" value="0.00">
                            </div>
                            <div class="text-danger mt-1 d-none" id="err_ctc_other" style="font-size:11px;"></div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Employee PF (12%)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_pf_employee" name="pf_employee" value="0.00">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Employee ESIC (0.75%)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_esic_employee" name="esic_employee" value="0.00">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Professional Tax (PT)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_professional_tax" name="professional_tax" value="0.00">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Total Emp. Deductions</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" class="form-control fw-semibold bg-light" id="edit_ctc_total_employee_deductions" value="0.00" readonly>
                            </div>
                        </div>

                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Employer PF</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_pf_employer" name="pf_employer" value="0.00">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label mb-1" style="font-size:12px;">Employer ESIC</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" min="0" class="form-control js-modal-ctc-input" id="edit_ctc_esic_employer" name="esic_employer" value="0.00">
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Monthly Company CTC</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" class="form-control fw-bold bg-light" id="edit_ctc_company_ctc" value="0.00" readonly>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <label class="form-label fw-semibold mb-1" style="font-size:12px;">Annual Company CTC</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">&#8377;</span>
                                <input type="number" step="0.01" class="form-control fw-bold text-success bg-light" id="edit_ctc_annual_company_ctc" value="0.00" readonly>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn ctc-btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn hr-btnbg btn-sm px-4" id="btnCtcSaveSalary" style="height:36px;">
                        <i class="mdi mdi-content-save-outline me-1"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<style>
    .select2-container--default .select2-selection--single {
        position: relative !important;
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
        white-space: nowrap;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%) !important;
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
    function initPageSelect2() {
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
    }
    initPageSelect2();
    if (window.jQuery) $(document).on('draw.dt', initPageSelect2);
});
</script>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(function () {
    let ctcDataTable = null;
    let ctcRowsCache = [];
    const breakupModalEl = document.getElementById('ctcBreakupModal');
    const breakupModal = breakupModalEl && window.bootstrap ? new bootstrap.Modal(breakupModalEl) : null;
    const editModalEl = document.getElementById('ctcEditModal');
    const editModal = editModalEl && window.bootstrap ? new bootstrap.Modal(editModalEl) : null;
    let salaryGroupsLoaded = false;

    function fmt2(v) {
        return (parseFloat(v) || 0).toFixed(2);
    }

    function recalcEditModalTotals() {
        const gross   = parseFloat($('#edit_ctc_gross_salary').val()) || 0;
        const pfEmp   = parseFloat($('#edit_ctc_pf_employee').val()) || 0;
        const esicEmp = parseFloat($('#edit_ctc_esic_employee').val()) || 0;
        const pt      = parseFloat($('#edit_ctc_professional_tax').val()) || 0;
        const pfEr    = parseFloat($('#edit_ctc_pf_employer').val()) || 0;
        const esicEr  = parseFloat($('#edit_ctc_esic_employer').val()) || 0;

        const totDed = pfEmp + esicEmp + pt;
        const mCtc   = gross + pfEr + esicEr;
        const aCtc   = mCtc * 12;

        $('#edit_ctc_total_employee_deductions').val(fmt2(totDed));
        $('#edit_ctc_company_ctc').val(fmt2(mCtc));
        $('#edit_ctc_annual_company_ctc').val(fmt2(aCtc));
    }

    function loadSalaryGroups(selectedId) {
        const $sg = $('#edit_ctc_salary_group_id');
        if (salaryGroupsLoaded) {
            $sg.val(selectedId ? String(selectedId) : '');
            return;
        }
        $.getJSON('<?= base_url('salary-groups') ?>', function (res) {
            const list = (res && res.data) ? res.data : [];
            let html = '<option value="">-- Select Salary Group --</option>';
            list.forEach(function (g) {
                html += `<option value="${g.id}">${escHtml(g.name || '')}</option>`;
            });
            $sg.html(html);
            salaryGroupsLoaded = true;
            $sg.val(selectedId ? String(selectedId) : '');
        });
    }

    function fmtINR(val) {
        return '₹' + Number(val || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escHtml(v) {
        return $('<div>').text(v == null ? '' : String(v)).html();
    }

    function getFilterParams() {
        return {
            branch_id: $('#ctc_branch_id').val() || '',
            department_id: $('#ctc_department_id').val() || '',
            designation_id: $('#ctc_designation_id').val() || '',
            employee_id: $('#ctc_employee_id').val() || '',
            status: $('#ctc_status').val() || ''
        };
    }

    function updateSummaryAndTotals(summary, totals) {
        $('#ctcStatEmployees').text(Number(summary.total_employees || 0).toLocaleString('en-IN'));
        $('#ctcStatMonthly').text(fmtINR(summary.total_monthly_ctc));
        $('#ctcStatAnnual').text(fmtINR(summary.total_annual_ctc));
        $('#ctcStatAvg').text(fmtINR(summary.avg_annual_ctc));

        $('#ctcReportFoot').html(`
            <tr>
                <td>TOTAL (${Number(summary.total_employees || 0).toLocaleString('en-IN')} Employees)</td>
                <td class="text-end desktop-only-col">${fmtINR(totals.basic_salary)}</td>
                <td class="text-end desktop-only-col">${fmtINR(totals.statutory_bonus)}</td>
                <td class="text-end desktop-only-col">${fmtINR(totals.hra)}</td>
                <td class="text-end desktop-only-col">${fmtINR(totals.gross_salary)}</td>
                <td class="text-end desktop-only-col">${fmtINR(totals.monthly_ctc)}</td>
                <td class="text-end desktop-only-col">${fmtINR(totals.annual_ctc)}</td>
                <td class="desktop-only-col"></td>
                <td class="mobile-expand-col"></td>
            </tr>
        `);
    }

    function loadCtcReport() {
        const params = getFilterParams();
        $.getJSON('<?= base_url('ctc-report/data') ?>', params, function (res) {
            if (!res || res.status !== 'success') return;
            ctcRowsCache = res.rows || [];

            if (ctcDataTable) {
                ctcDataTable.destroy();
                ctcDataTable = null;
            }

            const $tbody = $('#ctcReportBody').empty();
            ctcRowsCache.forEach(function (r, idx) {
                $tbody.append(`
                    <tr>
                        <td class="ctc-name-cell">
                            <div class="d-flex align-items-center gap-2">
                                <div class="flex-shrink-0 d-flex align-items-center justify-content-center d-md-none" style="width:36px;height:36px;border-radius:50%;background:#e2e8f0;color:#64748b;font-size:20px;">
                                    <i class="mdi mdi-account"></i>
                                </div>
                                <div class="min-w-0">
                                    <a href="javascript:void(0)" class="ctc-emp-link js-open-breakup d-block" data-idx="${idx}">${escHtml(r.name)}</a>
                                    <div class="text-muted mt-1" style="font-size: 11px;">
                                        <span class="ctc-code-badge">${escHtml(r.employee_code)}</span><span>${escHtml(r.branch_name)}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="expanded-details" id="ctc-details-${r.user_id}">
                                <div class="detail-row">
                                    <span class="detail-label">Basic Salary</span>
                                    <span class="detail-value fw-semibold">${fmtINR(r.basic_salary)}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Bonus</span>
                                    <span class="detail-value">${fmtINR(r.statutory_bonus)}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">HRA</span>
                                    <span class="detail-value">${fmtINR(r.hra)}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Gross Salary</span>
                                    <span class="detail-value fw-semibold">${fmtINR(r.gross_salary)}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Monthly CTC</span>
                                    <span class="detail-value fw-bold text-dark">${fmtINR(r.monthly_ctc)}</span>
                                </div>
                                <div class="detail-row">
                                    <span class="detail-label">Annual CTC</span>
                                    <span class="detail-value fw-bold text-success">${fmtINR(r.annual_ctc)}</span>
                                </div>
                                <div class="detail-actions">
                                    <button type="button" class="btn btn-sm btn-outline-success js-open-breakup" data-idx="${idx}" style="border-color:var(--hr-primary-text,#0b3d2e);color:var(--hr-primary-text,#0b3d2e);">
                                        <i class="mdi mdi-eye-outline"></i> View
                                    </button>
                                    <button type="button" class="btn btn-sm text-white js-edit-ctc" data-idx="${idx}" style="background:var(--hr-primary-text,#0b3d2e);">
                                        <i class="mdi mdi-pencil-outline"></i> Edit
                                    </button>
                                </div>
                            </div>
                        </td>
                        <td class="text-end desktop-only-col" data-order="${r.basic_salary}">${fmtINR(r.basic_salary)}</td>
                        <td class="text-end desktop-only-col" data-order="${r.statutory_bonus}">${fmtINR(r.statutory_bonus)}</td>
                        <td class="text-end desktop-only-col" data-order="${r.hra}">${fmtINR(r.hra)}</td>
                        <td class="text-end fw-semibold desktop-only-col" data-order="${r.gross_salary}">${fmtINR(r.gross_salary)}</td>
                        <td class="text-end fw-bold text-dark desktop-only-col" data-order="${r.monthly_ctc}">${fmtINR(r.monthly_ctc)}</td>
                        <td class="text-end fw-bold text-success desktop-only-col" data-order="${r.annual_ctc}">${fmtINR(r.annual_ctc)}</td>
                        <td class="text-center desktop-only-col" data-no-action-menu="1">
                            <div class="d-inline-flex align-items-center gap-1">
                                <button type="button" class="ctc-action-btn js-open-breakup" data-idx="${idx}" title="View Full CTC Details">
                                    <i class="mdi mdi-eye-outline"></i>
                                </button>
                                <button type="button" class="ctc-action-btn ctc-action-btn-edit js-edit-ctc" data-idx="${idx}" title="Edit Salary Breakdown">
                                    <i class="mdi mdi-pencil-outline"></i>
                                </button>
                            </div>
                        </td>
                        <td class="mobile-expand-col text-center" data-no-action-menu="1">
                            <button type="button" class="expand-toggle" data-target="ctc-details-${r.user_id}" aria-label="Expand CTC details"></button>
                        </td>
                    </tr>
                `);
            });

            updateSummaryAndTotals(res.summary || {}, res.totals || {});

            if ($.fn.DataTable) {
                ctcDataTable = $('#ctcReportTable').DataTable({
                    pageLength: 10,
                    order: [[0, 'asc']],
                    columnDefs: [
                        { orderable: false, targets: [7, 8] }
                    ],
                    language: { search: '', searchPlaceholder: 'Search employee, code, branch...' },
                    drawCallback: function () {
                        if (typeof window.applyMobileTableVisibility === 'function') {
                            window.applyMobileTableVisibility();
                        }
                    }
                });
            }
            if (typeof window.applyMobileTableVisibility === 'function') {
                window.applyMobileTableVisibility();
            }
        });
    }

    $(document).on('click', '.js-edit-ctc', function () {
        const r = ctcRowsCache[Number($(this).data('idx'))];
        if (!r || !editModal) return;

        $('#ctcEditAlert').addClass('d-none').text('');
        clearCtcFieldErrors();
        $('#edit_ctc_user_id').val(r.user_id);
        $('#ctcEditTitle').text('Edit Salary Breakdown');
        $('#ctcEditSubtitle').text(r.name + ' (' + r.employee_code + ' • ' + r.branch_name + ')');

        loadSalaryGroups(r.salary_group_id || '');
        $('#edit_ctc_gross_salary').val(fmt2(r.gross_salary));
        $('#edit_ctc_basic_salary').val(fmt2(r.basic_salary));
        $('#edit_ctc_hra').val(fmt2(r.hra));
        $('#edit_ctc_statutory_bonus').val(fmt2(r.statutory_bonus));
        $('#edit_ctc_other_allowance').val(fmt2(r.other_allowance));
        $('#edit_ctc_pf_employee').val(fmt2(r.pf_employee));
        $('#edit_ctc_esic_employee').val(fmt2(r.esic_employee));
        $('#edit_ctc_professional_tax').val(fmt2(r.professional_tax));
        $('#edit_ctc_pf_employer').val(fmt2(r.pf_employer));
        $('#edit_ctc_esic_employer').val(fmt2(r.esic_employer));
        recalcEditModalTotals();

        editModal.show();
    });

    function clearCtcFieldErrors() {
        $('#err_ctc_basic, #err_ctc_hra, #err_ctc_bonus, #err_ctc_other').addClass('d-none').text('');
        $('#edit_ctc_basic_salary, #edit_ctc_hra, #edit_ctc_statutory_bonus, #edit_ctc_other_allowance').removeClass('is-invalid');
        $('#btnCtcSaveSalary').prop('disabled', false);
    }

    function setCtcFieldError(inputSel, errSel, msg) {
        $(inputSel).addClass('is-invalid');
        $(errSel).removeClass('d-none').text(msg);
        $('#btnCtcSaveSalary').prop('disabled', true);
    }

    function validateCtcBreakdown() {
        clearCtcFieldErrors();
        const gross = parseFloat($('#edit_ctc_gross_salary').val()) || 0;
        const basic = parseFloat($('#edit_ctc_basic_salary').val()) || 0;
        const hra   = parseFloat($('#edit_ctc_hra').val()) || 0;
        const bonus = parseFloat($('#edit_ctc_statutory_bonus').val()) || 0;
        const other = parseFloat($('#edit_ctc_other_allowance').val()) || 0;

        if (gross > 0 && basic > gross) {
            setCtcFieldError('#edit_ctc_basic_salary', '#err_ctc_basic', 'Basic cannot exceed Gross (' + fmtINR(gross) + ').');
            return false;
        }
        const sum = Math.round((basic + hra + bonus + other) * 100) / 100;
        if (gross > 0 && sum > gross + 0.01) {
            setCtcFieldError('#edit_ctc_hra', '#err_ctc_hra', 'Total exceeds Gross (' + fmtINR(gross) + ').');
            return false;
        }
        return true;
    }

    function balanceHraAndBonus(changedField) {
        const gross = parseFloat($('#edit_ctc_gross_salary').val()) || 0;
        const basic = parseFloat($('#edit_ctc_basic_salary').val()) || 0;
        const other = parseFloat($('#edit_ctc_other_allowance').val()) || 0;
        const remaining = Math.round(Math.max(0, gross - basic - other) * 100) / 100;

        clearCtcFieldErrors();

        if (gross > 0 && basic > gross) {
            setCtcFieldError('#edit_ctc_basic_salary', '#err_ctc_basic', 'Basic cannot exceed Gross (' + fmtINR(gross) + ').');
            recalcEditModalTotals();
            return;
        }

        if (changedField === 'hra') {
            const hra = parseFloat($('#edit_ctc_hra').val()) || 0;
            if (hra > remaining + 0.01) {
                $('#edit_ctc_statutory_bonus').val('0.00');
                setCtcFieldError('#edit_ctc_hra', '#err_ctc_hra', 'Max allowed: ' + fmtINR(remaining));
            } else {
                const newBonus = Math.round(Math.max(0, remaining - hra) * 100) / 100;
                $('#edit_ctc_statutory_bonus').val(fmt2(newBonus));
            }
        } else if (changedField === 'bonus') {
            const bonus = parseFloat($('#edit_ctc_statutory_bonus').val()) || 0;
            if (bonus > remaining + 0.01) {
                $('#edit_ctc_hra').val('0.00');
                setCtcFieldError('#edit_ctc_statutory_bonus', '#err_ctc_bonus', 'Max allowed: ' + fmtINR(remaining));
            } else {
                const newHra = Math.round(Math.max(0, remaining - bonus) * 100) / 100;
                $('#edit_ctc_hra').val(fmt2(newHra));
            }
        } else if (changedField === 'other') {
            const bonus = parseFloat($('#edit_ctc_statutory_bonus').val()) || 0;
            const maxOther = Math.round(Math.max(0, gross - basic) * 100) / 100;
            if (other > maxOther + 0.01) {
                $('#edit_ctc_hra').val('0.00');
                setCtcFieldError('#edit_ctc_other_allowance', '#err_ctc_other', 'Max allowed: ' + fmtINR(maxOther));
            } else {
                const newHra = Math.round(Math.max(0, gross - basic - bonus - other) * 100) / 100;
                $('#edit_ctc_hra').val(fmt2(newHra));
            }
        }

        recalcEditModalTotals();
    }

    $('#edit_ctc_hra').on('input change', function () {
        balanceHraAndBonus('hra');
    });
    $('#edit_ctc_statutory_bonus').on('input change', function () {
        balanceHraAndBonus('bonus');
    });
    $('#edit_ctc_other_allowance').on('input change', function () {
        balanceHraAndBonus('other');
    });

    $(document).on('input change', '.js-modal-ctc-input, #edit_ctc_gross_salary', recalcEditModalTotals);

    let editCalcTimer = null;
    function runModalSalaryCalc(useCustomBasic) {
        const gross = parseFloat($('#edit_ctc_gross_salary').val()) || 0;
        const sgId  = $('#edit_ctc_salary_group_id').val() || '';
        if (gross <= 0) {
            recalcEditModalTotals();
            return;
        }
        clearCtcFieldErrors();
        const payload = { gross_salary: gross, salary_group_id: sgId };
        if (useCustomBasic) {
            const customBasic = parseFloat($('#edit_ctc_basic_salary').val());
            if (!isNaN(customBasic) && customBasic > gross) {
                setCtcFieldError('#edit_ctc_basic_salary', '#err_ctc_basic', 'Basic cannot exceed Gross (' + fmtINR(gross) + ').');
                return;
            }
            if (!isNaN(customBasic) && customBasic >= 0) {
                payload.basic_salary = customBasic;
            }
        }
        $.ajax({
            url: '<?= base_url('api/salary-structure/calculate') ?>',
            type: 'POST',
            headers: { 'Authorization': `Bearer ${localStorage.getItem('token') || ''}` },
            data: payload,
            success: function (res) {
                if (!res || !res.data) return;
                const d = res.data;
                if (!useCustomBasic) {
                    $('#edit_ctc_basic_salary').val(fmt2(d.basic_salary));
                }
                $('#edit_ctc_hra').val(fmt2(d.hra));
                $('#edit_ctc_statutory_bonus').val(fmt2(d.statutory_bonus));
                $('#edit_ctc_other_allowance').val(fmt2(d.other_allowance));
                $('#edit_ctc_pf_employee').val(fmt2(d.pf_employee));
                $('#edit_ctc_esic_employee').val(fmt2(d.esic_employee));
                $('#edit_ctc_professional_tax').val(fmt2(d.professional_tax));
                $('#edit_ctc_pf_employer').val(fmt2(d.pf_employer));
                $('#edit_ctc_esic_employer').val(fmt2(d.esic_employer));
                recalcEditModalTotals();
            }
        });
    }

    $('#edit_ctc_gross_salary').on('input change', function () {
        clearTimeout(editCalcTimer);
        editCalcTimer = setTimeout(function () {
            runModalSalaryCalc(false);
        }, 250);
    });

    $('#edit_ctc_basic_salary').on('input change', function () {
        clearTimeout(editCalcTimer);
        editCalcTimer = setTimeout(function () {
            runModalSalaryCalc(true);
        }, 250);
    });

    $('#btnCtcAutoCalc, #edit_ctc_salary_group_id').on('click change', function (e) {
        if (e.type === 'click' && this.id !== 'btnCtcAutoCalc') return;
        if (e.type === 'change' && this.id !== 'edit_ctc_salary_group_id') return;
        runModalSalaryCalc(false);
    });

    $('#ctcEditForm').on('submit', function (e) {
        e.preventDefault();
        if (!validateCtcBreakdown()) return;
        const userId = $('#edit_ctc_user_id').val();
        const $btn = $('#btnCtcSaveSalary');
        const $alert = $('#ctcEditAlert').addClass('d-none').text('');

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        $.ajax({
            url: '<?= base_url('ctc-report/update-salary') ?>/' + userId,
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function (res) {
                if (res && res.status === 'success') {
                    if (editModal) editModal.hide();
                    if (window.Swal) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Saved',
                            text: res.message || 'Salary breakdown updated successfully.',
                            timer: 1800,
                            showConfirmButton: false
                        });
                    }
                    loadCtcReport();
                } else {
                    $alert.removeClass('d-none').text((res && res.message) ? res.message : 'Unable to save changes.');
                }
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save changes. Please try again.';
                $alert.removeClass('d-none').text(msg);
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="mdi mdi-content-save-outline me-1"></i> Save Changes');
            }
        });
    });

    $(document).on('click', '.js-open-breakup', function () {
        const r = ctcRowsCache[Number($(this).data('idx'))];
        if (!r) return;

        $('#ctcBreakupTitle').text(r.name + ' (' + r.employee_code + ')');
        $('#ctcBreakupBody').html(`
            <div class="row g-2 mb-3">
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Branch</div><div class="fw-semibold">${escHtml(r.branch_name)}</div></div></div>
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Department</div><div class="fw-semibold">${escHtml(r.department_name)}</div></div></div>
                <div class="col-12 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Designation</div><div class="fw-semibold">${escHtml(r.designation_name)}</div></div></div>
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Joining Date</div><div class="fw-semibold">${escHtml(r.joining_date)}</div></div></div>
                <div class="col-6 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Status</div><div class="fw-semibold">${escHtml(r.status_label)}</div></div></div>
                <div class="col-12 col-md-4"><div class="ctc-breakup-box"><div class="text-muted" style="font-size:11px;">Data Source</div><div class="fw-semibold">${escHtml(r.source)}${r.source_period && r.source_period !== '-' ? ' (' + escHtml(r.source_period) + ')' : ''}</div></div></div>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="table-light">
                        <tr><th>CTC Component</th><th class="text-end">Monthly</th><th class="text-end">Annual</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>Basic Salary</td><td class="text-end">${fmtINR(r.basic_salary)}</td><td class="text-end">${fmtINR(r.basic_salary * 12)}</td></tr>
                        <tr><td>HRA</td><td class="text-end">${fmtINR(r.hra)}</td><td class="text-end">${fmtINR(r.hra * 12)}</td></tr>
                        <tr><td>Statutory Bonus (part of Gross)</td><td class="text-end">${fmtINR(r.statutory_bonus)}</td><td class="text-end">${fmtINR(r.statutory_bonus * 12)}</td></tr>
                        <tr><td>Other Allowances</td><td class="text-end">${fmtINR(r.other_allowance)}</td><td class="text-end">${fmtINR(r.other_allowance * 12)}</td></tr>
                        <tr class="fw-bold" style="background:#f8fafc;"><td>Gross Salary</td><td class="text-end">${fmtINR(r.gross_salary)}</td><td class="text-end">${fmtINR(r.gross_salary * 12)}</td></tr>
                        <tr><td>Employee PF <small class="text-muted">(Deduction)</small></td><td class="text-end">${fmtINR(r.pf_employee)}</td><td class="text-end">${fmtINR(r.pf_employee * 12)}</td></tr>
                        <tr><td>Employee ESI <small class="text-muted">(Deduction)</small></td><td class="text-end">${fmtINR(r.esic_employee)}</td><td class="text-end">${fmtINR(r.esic_employee * 12)}</td></tr>
                        <tr><td>Professional Tax (PT) <small class="text-muted">(Deduction)</small></td><td class="text-end">${fmtINR(r.professional_tax)}</td><td class="text-end">${fmtINR((r.professional_tax || 0) * 12)}</td></tr>
                        <tr class="fw-bold" style="background:#f8fafc;"><td>Net Salary <small class="text-muted">(Gross - Deductions)</small></td><td class="text-end">${fmtINR((r.gross_salary || 0) - (r.pf_employee || 0) - (r.esic_employee || 0) - (r.professional_tax || 0))}</td><td class="text-end">${fmtINR(((r.gross_salary || 0) - (r.pf_employee || 0) - (r.esic_employee || 0) - (r.professional_tax || 0)) * 12)}</td></tr>
                        <tr><td>Employer PF</td><td class="text-end">${fmtINR(r.pf_employer)}</td><td class="text-end">${fmtINR(r.pf_employer * 12)}</td></tr>
                        <tr><td>Employer ESI</td><td class="text-end">${fmtINR(r.esic_employer)}</td><td class="text-end">${fmtINR(r.esic_employer * 12)}</td></tr>
                        <tr><td>Gratuity <small class="text-muted">(Not configured in DB)</small></td><td class="text-end">${fmtINR(r.gratuity)}</td><td class="text-end">${fmtINR(r.gratuity * 12)}</td></tr>
                        <tr><td>Other Benefits / Insurance <small class="text-muted">(Not configured in DB)</small></td><td class="text-end">${fmtINR(r.other_benefits)}</td><td class="text-end">${fmtINR(r.other_benefits * 12)}</td></tr>
                        <tr><td>Yearly Benefits <small class="text-muted">(Counted once, not in DB)</small></td><td class="text-end">—</td><td class="text-end">${fmtINR(r.yearly_benefits)}</td></tr>
                        <tr class="fw-bold" style="background:#ecfdf5;"><td>Total Cost to Company (CTC)</td><td class="text-end">${fmtINR(r.monthly_ctc)}</td><td class="text-end text-success">${fmtINR(r.annual_ctc)}</td></tr>
                    </tbody>
                </table>
            </div>
            <div class="text-muted mt-2" style="font-size:11.5px;">Note: Employee deductions (Employee PF, Employee ESI, PT, Tax) are excluded from CTC.</div>
        `);
        if (breakupModal) breakupModal.show();
    });

    function buildExportUrl(baseUrl) {
        const params = new URLSearchParams(getFilterParams());
        if (ctcDataTable) {
            const q = ctcDataTable.search();
            if (q) params.set('search', q);
        }
        return baseUrl + '?' + params.toString();
    }

    $('#btnCtcApply').on('click', loadCtcReport);
    $('#ctc_branch_id, #ctc_department_id, #ctc_designation_id, #ctc_employee_id, #ctc_status').on('change', loadCtcReport);

    $('#btnCtcReset').on('click', function () {
        $('#ctc_branch_id').val('');
        $('#ctc_department_id').val('');
        $('#ctc_designation_id').val('');
        $('#ctc_employee_id').val('');
        $('#ctc_status').val('');
        loadCtcReport();
    });

    $('#btnCtcExportExcel').on('click', function () {
        window.location.href = buildExportUrl('<?= base_url('ctc-report/export-excel') ?>');
    });

    $('#btnCtcExportPdf').on('click', function () {
        window.location.href = buildExportUrl('<?= base_url('ctc-report/export-pdf') ?>');
    });

    const gsCtcEmpId = new URLSearchParams(window.location.search).get('employee_id');
    if (gsCtcEmpId) {
        $('#ctc_employee_id').val(String(gsCtcEmpId));
    }

    loadCtcReport();
});
</script>
<style>
    .select2-container--default .select2-selection--single {
        position: relative !important;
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
        white-space: nowrap;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%) !important;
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
    function initPageSelect2() {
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
    }
    initPageSelect2();
    if (window.jQuery) $(document).on('draw.dt', initPageSelect2);
});
</script>
<?= $this->endSection() ?>
