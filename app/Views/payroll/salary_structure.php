<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<?php $b = $defaultBreakdown; ?>
<style>
    .ss-section-header {
        background-color: #0f4a33;
        color: #ffffff;
        font-weight: 600;
        font-size: 13px;
        letter-spacing: 0.3px;
    }
    .ss-highlight-row {
        background-color: #eaf5ef !important;
        font-weight: 700;
        color: #0f4a33;
    }
    .ss-ctc-row {
        background-color: #0f4a33 !important;
        color: #ffffff !important;
        font-weight: 700;
    }
    .ss-ctc-row td {
        color: #ffffff !important;
        background-color: #0f4a33 !important;
    }
    .ss-amount {
        text-align: right;
        font-variant-numeric: tabular-nums;
        font-weight: 600;
    }
    .ss-formula-box {
        background-color: #f8faf9;
        border: 1px solid #dce8e1;
        border-radius: 8px;
        padding: 14px 18px;
        font-size: 13px;
    }
    .ss-formula-box li {
        margin-bottom: 4px;
        color: #3a4252;
    }
    .ss-mobile-expand-btn {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        border: 2px solid #0f4a33;
        background: #ffffff;
        color: #0f4a33;
        font-weight: 700;
        font-size: 16px;
        line-height: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
        cursor: pointer;
    }
    .ss-mobile-expand-btn.expanded {
        background: #0f4a33;
        color: #ffffff;
    }
    .ss-child-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 12.5px;
    }
    .ss-child-btn {
        height: 32px !important;
        padding: 0 12px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 5px;
    }
    .ss-child-btn-edit {
        background: #ffffff !important;
        color: #0f4a33 !important;
        border: 1px solid #0f4a33 !important;
    }
    .ss-child-btn-del {
        background: #dc2626 !important;
        color: #ffffff !important;
        border: 1px solid #dc2626 !important;
    }
    @media (max-width: 767.98px) {
        #ssAssumptionsTable {
            width: 100% !important;
            table-layout: fixed !important;
        }
        #ssAssumptionsTable thead th:last-child,
        #ssAssumptionsTable tbody td:last-child {
            width: 74px !important;
            text-align: center !important;
        }
    }
</style>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                    <div>
                        <h4 class="card-title mb-1">Korvia Smart – Salary Structure (PF &amp; ESIC)</h4>
                        <small class="text-muted">Indian Statutory PF, ESIC, Professional Tax &amp; Company CTC Reference</small>
                    </div>
                    <div>
                        <button type="button" id="btnAddFormulaAssumption" class="btn btn-sm hr-btnbg text-nowrap">
                            <i class="mdi mdi-plus me-1"></i> Add Formula
                        </button>
                    </div>
                </div>

                <!-- Formula & Assumptions -->
                <?php
                    $rules = $formulaRules ?? [];
                    $fmtPct = static function ($v): string {
                        return rtrim(rtrim(number_format((float) $v, 2, '.', ''), '0'), '.') . '%';
                    };
                    $fmtAmt = static function ($v): string {
                        return '₹' . number_format((float) $v, 0, '.', ',');
                    };
                ?>
                <div class="mb-4">
                    <h6 class="fw-bold mb-2 text-dark"><i class="mdi mdi-information-outline me-1"></i> Formula &amp; Statutory Assumptions</h6>
                    <div class="table-responsive border rounded">
                        <table class="table table-bordered table-hover align-middle mb-0" id="ssAssumptionsTable">
                            <thead>
                                <tr class="ss-section-header">
                                    <th style="width: 50px;" class="d-none d-md-table-cell text-center">#</th>
                                    <th style="width: 170px;">COMPONENT</th>
                                    <th style="width: 165px;" class="d-none d-md-table-cell">PERCENTAGE (%)</th>
                                    <th style="width: 175px;" class="d-none d-md-table-cell">AMOUNT (₹)</th>
                                    <th class="d-none d-md-table-cell">FORMULA / STATUTORY ASSUMPTION</th>
                                    <th style="width: 105px;" class="d-none d-md-table-cell text-center">ACTION</th>
                                    <th class="d-md-none text-center" style="width: 74px;">DETAILS</th>
                                </tr>
                            </thead>
                            <tbody id="ssAssumptionsList">
                                <?php if (empty($assumptions)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-3">No formula assumptions added yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($assumptions as $idx => $item): ?>
                                    <?php
                                        $pPct = $item['primary_pct'] ?? null;
                                        $sPct = $item['secondary_pct'] ?? null;
                                        $pAmt = $item['primary_amount'] ?? null;
                                        $sAmt = $item['secondary_amount'] ?? null;
                                        $rk   = (string) ($item['rule_key'] ?? '');

                                        $pctDisplay = '—';
                                        if ($pPct !== null && $pPct !== '' && $sPct !== null && $sPct !== '') {
                                            if ($rk === 'pf' || $rk === 'esic') {
                                                $pctDisplay = 'Emp: ' . $fmtPct($pPct) . ' | Er: ' . $fmtPct($sPct);
                                            } elseif ($rk === 'earnings_bonus') {
                                                $pctDisplay = 'Bonus: ' . $fmtPct($pPct) . ' | HRA: ' . $fmtPct($sPct);
                                            } else {
                                                $pctDisplay = $fmtPct($pPct) . ' / ' . $fmtPct($sPct);
                                            }
                                        } elseif ($pPct !== null && $pPct !== '') {
                                            $pctDisplay = $fmtPct($pPct);
                                        }

                                        $amtDisplay = '—';
                                        if ($pAmt !== null && $pAmt !== '' && $sAmt !== null && $sAmt !== '') {
                                            $amtDisplay = $fmtAmt($pAmt) . ' (≥ ' . $fmtAmt($sAmt) . ')';
                                        } elseif ($pAmt !== null && $pAmt !== '') {
                                            $amtDisplay = ($rk === 'basic_salary' ? 'Min ' : ($rk === 'esic' ? 'Limit ' : '')) . $fmtAmt($pAmt);
                                        }
                                    ?>
                                    <tr data-id="<?= (int) $item['id'] ?>"
                                        data-idx="<?= $idx + 1 ?>"
                                        data-pct="<?= esc($pctDisplay) ?>"
                                        data-amt="<?= esc($amtDisplay) ?>">
                                        <td class="d-none d-md-table-cell text-center fw-semibold text-muted"><?= $idx + 1 ?></td>
                                        <td class="fw-semibold text-dark">
                                            <div><?= esc($item['title']) ?></div>
                                            <div class="d-md-none d-flex flex-wrap gap-1 mt-1">
                                                <?php if ($pctDisplay !== '—'): ?>
                                                    <span class="badge bg-light text-dark border" style="font-size: 10.5px;"><?= esc($pctDisplay) ?></span>
                                                <?php endif; ?>
                                                <?php if ($amtDisplay !== '—'): ?>
                                                    <span class="badge bg-light text-dark border" style="font-size: 10.5px;"><?= esc($amtDisplay) ?></span>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="d-none d-md-table-cell text-nowrap fw-semibold text-dark"><?= esc($pctDisplay) ?></td>
                                        <td class="d-none d-md-table-cell text-nowrap fw-semibold text-dark"><?= esc($amtDisplay) ?></td>
                                        <td class="d-none d-md-table-cell text-wrap"><?= esc($item['description']) ?></td>
                                        <td class="d-none d-md-table-cell text-center text-nowrap">
                                            <button type="button" class="btn btn-sm btn-outline-primary me-1 js-edit-formula"
                                                    data-id="<?= (int) $item['id'] ?>"
                                                    data-rule-key="<?= esc($rk) ?>"
                                                    data-title="<?= esc($item['title']) ?>"
                                                    data-primary-pct="<?= $pPct !== null && $pPct !== '' ? esc((string) $pPct) : '' ?>"
                                                    data-secondary-pct="<?= $sPct !== null && $sPct !== '' ? esc((string) $sPct) : '' ?>"
                                                    data-primary-amount="<?= $pAmt !== null && $pAmt !== '' ? esc((string) $pAmt) : '' ?>"
                                                    data-secondary-amount="<?= $sAmt !== null && $sAmt !== '' ? esc((string) $sAmt) : '' ?>"
                                                    data-desc="<?= esc($item['description']) ?>"
                                                    data-sort="<?= (int) $item['sort_order'] ?>"
                                                    title="Edit Formula">
                                                <i class="mdi mdi-pencil"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger js-del-formula"
                                                    data-id="<?= (int) $item['id'] ?>" title="Delete Formula">
                                                <i class="mdi mdi-delete"></i>
                                            </button>
                                        </td>
                                        <td class="d-md-none text-center">
                                            <button type="button" class="ss-mobile-expand-btn js-ss-mobile-expand" data-id="<?= (int) $item['id'] ?>" aria-label="Show Details">+</button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Breakdown Table -->
                <div class="row g-4 mb-0">
                    <div class="col-lg-6">
                        <div class="table-responsive border rounded">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="ss-section-header">
                                        <th>EARNINGS</th>
                                        <th class="text-end">AMOUNT (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Basic Salary</td>
                                        <td class="ss-amount" id="out_basic">₹<?= number_format($b['basic_salary'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>HRA</td>
                                        <td class="ss-amount" id="out_hra">₹<?= number_format($b['hra'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Statutory Bonus</td>
                                        <td class="ss-amount" id="out_bonus">₹<?= number_format($b['statutory_bonus'], 2) ?></td>
                                    </tr>
                                    <tr id="row_other_allowance" style="<?= ($b['other_allowance'] ?? 0) > 0 ? '' : 'display:none;' ?>">
                                        <td>Other Allowance</td>
                                        <td class="ss-amount" id="out_other">₹<?= number_format($b['other_allowance'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-highlight-row">
                                        <td>Gross Salary</td>
                                        <td class="ss-amount" id="out_gross">₹<?= number_format($b['gross_salary'], 2) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="table-responsive border rounded">
                            <table class="table table-bordered mb-0">
                                <thead>
                                    <tr class="ss-section-header">
                                        <th>DEDUCTIONS / EMPLOYER COST</th>
                                        <th class="text-end">AMOUNT (₹)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td id="lbl_pf_emp">Employee PF (<?= $fmtPct($rules['pf_emp_pct'] ?? 12) ?>)</td>
                                        <td class="ss-amount" id="out_pf_emp">₹<?= number_format($b['pf_employee'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td id="lbl_esic_emp">Employee ESIC (<?= $fmtPct($rules['esic_emp_pct'] ?? 0.75) ?>)</td>
                                        <td class="ss-amount" id="out_esic_emp">₹<?= number_format($b['esic_employee'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td>Professional Tax</td>
                                        <td class="ss-amount" id="out_pt">₹<?= number_format($b['professional_tax'], 2) ?></td>
                                    </tr>
                                    <tr class="table-light fw-semibold">
                                        <td>Total Employee Deductions</td>
                                        <td class="ss-amount text-danger" id="out_total_ded">₹<?= number_format($b['total_employee_deductions'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-highlight-row">
                                        <td>NET Salary (In-Hand)</td>
                                        <td class="ss-amount" id="out_net">₹<?= number_format($b['net_salary'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td id="lbl_pf_er">Employer PF (<?= $fmtPct($rules['pf_er_pct'] ?? 13) ?>)</td>
                                        <td class="ss-amount" id="out_pf_er">₹<?= number_format($b['pf_employer'], 2) ?></td>
                                    </tr>
                                    <tr>
                                        <td id="lbl_esic_er">Employer ESIC (<?= $fmtPct($rules['esic_er_pct'] ?? 3.25) ?>)</td>
                                        <td class="ss-amount" id="out_esic_er">₹<?= number_format($b['esic_employer'], 2) ?></td>
                                    </tr>
                                    <tr class="table-light fw-semibold">
                                        <td>Total Employer Contributions</td>
                                        <td class="ss-amount" id="out_total_er">₹<?= number_format($b['total_employer_contributions'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-ctc-row">
                                        <td>Company CTC (Monthly)</td>
                                        <td class="ss-amount" id="out_ctc">₹<?= number_format($b['company_ctc'], 2) ?></td>
                                    </tr>
                                    <tr class="ss-highlight-row">
                                        <td>Annual Company CTC</td>
                                        <td class="ss-amount" id="out_annual_ctc">₹<?= number_format($b['annual_company_ctc'], 2) ?></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Formula & Statutory Assumption Modal -->
<div class="modal fade" id="formulaAssumptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content" style="background:#ffffff;">
            <form id="formulaAssumptionForm" novalidate>
                <div class="modal-header py-2 py-md-3">
                    <h5 class="modal-title fw-bold mb-0" id="formulaModalTitle" style="font-size: 16px;">Add Formula &amp; Assumption</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-2 py-md-3">
                    <input type="hidden" id="fa_id" value="0">
                    <input type="hidden" id="fa_rule_key" value="custom">
                    <div id="fa_alert" class="alert alert-danger py-2 px-3 d-none" style="font-size: 12.5px;"></div>
                    <div class="row g-2 mb-2 mb-md-3">
                        <div class="col-8">
                            <label for="fa_title" class="form-label mb-1" style="font-weight: 400; color: #334155; font-size: 12.5px;">Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-sm" id="fa_title" placeholder="e.g. Basic Salary" style="height: 36px;">
                        </div>
                        <div class="col-4">
                            <label for="fa_sort_order" class="form-label mb-1" style="font-weight: 400; color: #334155; font-size: 12.5px;">Order</label>
                            <input type="number" class="form-control form-control-sm" id="fa_sort_order" min="1" value="1" style="height: 36px;">
                        </div>
                    </div>
                    <div class="row g-2 mb-2 mb-md-3">
                        <div class="col-6" id="fa_primary_pct_wrap">
                            <label for="fa_primary_pct" id="lbl_fa_primary_pct" class="form-label mb-1" style="font-weight: 400; color: #334155; font-size: 12px;">Percentage (%)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" min="0" class="form-control js-fa-num" id="fa_primary_pct" placeholder="e.g. 50" style="height: 34px;">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-6" id="fa_secondary_pct_wrap">
                            <label for="fa_secondary_pct" id="lbl_fa_secondary_pct" class="form-label mb-1" style="font-weight: 400; color: #334155; font-size: 12px;">Secondary (%)</label>
                            <div class="input-group input-group-sm">
                                <input type="number" step="0.01" min="0" class="form-control js-fa-num" id="fa_secondary_pct" placeholder="e.g. 13" style="height: 34px;">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <div class="col-6" id="fa_primary_amt_wrap">
                            <label for="fa_primary_amount" id="lbl_fa_primary_amount" class="form-label mb-1" style="font-weight: 400; color: #334155; font-size: 12px;">Amount (₹)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" min="0" class="form-control js-fa-num" id="fa_primary_amount" placeholder="e.g. 15000" style="height: 34px;">
                            </div>
                        </div>
                        <div class="col-6" id="fa_secondary_amt_wrap">
                            <label for="fa_secondary_amount" id="lbl_fa_secondary_amount" class="form-label mb-1" style="font-weight: 400; color: #334155; font-size: 12px;">Limit (₹)</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text">₹</span>
                                <input type="number" step="0.01" min="0" class="form-control js-fa-num" id="fa_secondary_amount" placeholder="e.g. 12000" style="height: 34px;">
                            </div>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label for="fa_description" class="form-label mb-1" style="font-weight: 400; color: #334155; font-size: 12.5px;">Formula / Description <span class="text-danger">*</span></label>
                        <textarea class="form-control form-control-sm" id="fa_description" rows="2" placeholder="e.g. MAX(50% of Gross, ₹15,000)."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2 d-flex justify-content-end gap-2 flex-nowrap">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm hr-btnbg px-4" id="btnSaveFormulaAssumption">
                        <i class="mdi mdi-content-save-outline me-1"></i> Save
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
$(document).ready(function () {
    const token = localStorage.getItem('token') || '';
    let savedTable = null;
    let ptManuallyEdited = false;

    function formatINR(num) {
        return '₹' + Number(num || 0).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escapeHtml(text) {
        return $('<div>').text(text ?? '').html();
    }

    function computeAndRender() {
        if (!$('#ss_gross_salary').length) return;
        const gross = Math.max(parseFloat($('#ss_gross_salary').val()) || 0, 0);
        const formulaMode = $('#ss_formula_mode').val();
        const esicMode = $('#ss_esic_mode').val();
        const pfEnabled = $('#ss_pf_enabled').is(':checked');
        const esicEnabled = $('#ss_esic_enabled').is(':checked');

        if (!ptManuallyEdited) {
            $('#ss_pt').val((gross >= 12000 ? 200 : 0).toFixed(2));
        }
        const pt = Math.max(parseFloat($('#ss_pt').val()) || 0, 0);

        const basic = gross > 0 ? Math.round(Math.min(gross, Math.max(gross * 0.5, 15000))) : 0;

        let hra = 0;
        let bonus = 0;
        let other = 0;

        if (formulaMode === 'standard_40_10') {
            hra = Math.round(basic * 0.40);
            bonus = Math.round(basic * 0.10);
            const used = basic + hra + bonus;
            if (used > gross && gross > 0) {
                const rem = Math.max(gross - basic, 0);
                const ratio = (hra + bonus) > 0 ? (rem / (hra + bonus)) : 0;
                hra = Math.round(hra * ratio);
                bonus = Math.round(Math.max(rem - hra, 0));
            } else {
                other = Math.round(Math.max(gross - used, 0));
            }
        } else {
            const bonusWage = Math.min(basic, 15000);
            bonus = Math.round(bonusWage * 0.0833);
            if (basic + bonus > gross) {
                bonus = Math.round(Math.max(gross - basic, 0));
            }
            hra = Math.round(Math.max(gross - basic - bonus, 0));
        }

        const pfWage = pfEnabled ? basic : 0;
        const pfEmp = pfEnabled ? Math.round(pfWage * 0.12) : 0;
        const pfEr = pfEnabled ? Math.round(pfWage * 0.13) : 0;

        let esicEmp = 0;
        let esicEr = 0;
        if (esicEnabled && gross > 0) {
            if (esicMode === 'gross_21000') {
                if (gross <= 21000) {
                    esicEmp = Math.ceil(gross * 0.0075);
                    esicEr = Math.ceil(gross * 0.0325);
                }
            } else if (esicMode === 'basic_21000') {
                if (basic <= 21000) {
                    esicEmp = Math.ceil(basic * 0.0075);
                    esicEr = Math.ceil(basic * 0.0325);
                }
            } else {
                esicEmp = Math.ceil(basic * 0.0075);
                esicEr = Math.ceil(basic * 0.0325);
            }
        }

        const totalDed = +(pfEmp + esicEmp + pt).toFixed(2);
        const net = +Math.max(gross - totalDed, 0).toFixed(2);
        const totalEr = +(pfEr + esicEr).toFixed(2);
        const ctc = +(gross + totalEr).toFixed(2);
        const annualCtc = +(ctc * 12).toFixed(2);

        $('#out_basic').text(formatINR(basic));
        $('#out_hra').text(formatINR(hra));
        $('#out_bonus').text(formatINR(bonus));
        $('#out_other').text(formatINR(other));
        $('#row_other_allowance').toggle(other > 0);
        $('#out_gross').text(formatINR(gross));

        $('#out_pf_emp').text(formatINR(pfEmp));
        $('#out_esic_emp').text(formatINR(esicEmp));
        $('#out_pt').text(formatINR(pt));
        $('#out_total_ded').text(formatINR(totalDed));
        $('#out_net').text(formatINR(net));

        $('#out_pf_er').text(formatINR(pfEr));
        $('#out_esic_er').text(formatINR(esicEr));
        $('#out_total_er').text(formatINR(totalEr));
        $('#out_ctc').text(formatINR(ctc));
        $('#out_annual_ctc').text(formatINR(annualCtc));
    }

    function loadSavedStructures() {
        if (!$('#savedStructuresTable').length) return;
        $.ajax({
            url: '<?= base_url("api/salary-structure/list") ?>',
            type: 'GET',
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (savedTable) savedTable.destroy();
                const $tbody = $('#savedStructuresTable tbody');
                $tbody.empty();

                const rows = (res.status && Array.isArray(res.data)) ? res.data : [];
                rows.forEach(function (item) {
                    const name = `${item.firstname || ''} ${item.lastname || ''}`.trim() || 'N/A';
                    const code = item.emp_code || ('K-' + String(item.employee_id).padStart(4, '0'));
                    $tbody.append(`
                        <tr>
                            <td>
                                <div class="fw-semibold text-dark">${escapeHtml(name)}</div>
                                <small class="text-muted">${escapeHtml(code)}</small>
                            </td>
                            <td>${escapeHtml(item.department_name || 'N/A')}</td>
                            <td>${formatINR(item.gross_salary)}</td>
                            <td>${formatINR(item.basic_salary)}</td>
                            <td>${formatINR(item.pf_employee)}</td>
                            <td>${formatINR(item.esic_employee)}</td>
                            <td>${formatINR(item.professional_tax)}</td>
                            <td class="fw-bold text-success">${formatINR(item.net_salary)}</td>
                            <td class="fw-bold">${formatINR(item.company_ctc)}</td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-primary me-1 btn-load-structure" data-emp-id="${item.employee_id}" title="Load into Calculator">
                                    <i class="mdi mdi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-structure" data-id="${item.id}" title="Delete">
                                    <i class="mdi mdi-delete"></i>
                                </button>
                            </td>
                        </tr>
                    `);
                });

                savedTable = $('#savedStructuresTable').DataTable({
                    pageLength: 10,
                    ordering: false,
                    responsive: true,
                    language: { emptyTable: 'No saved salary structures yet.' }
                });
            }
        });
    }

    function loadEmployeeStructure(empId) {
        if (!empId) return;
        $.ajax({
            url: `<?= base_url("api/salary-structure/employee") ?>/${empId}`,
            type: 'GET',
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                if (!res.status || !res.structure) return;
                const s = res.structure;
                ptManuallyEdited = !!res.is_saved;
                $('#ss_gross_salary').val(Number(s.gross_salary || 0).toFixed(2));
                $('#ss_formula_mode').val(s.formula_mode || 'korvia_statutory');
                $('#ss_esic_mode').val(s.esic_mode || 'basic_all');
                $('#ss_pf_enabled').prop('checked', Number(s.pf_enabled ?? 1) === 1);
                $('#ss_esic_enabled').prop('checked', Number(s.esic_enabled ?? 1) === 1);
                $('#ss_pt').val(Number(s.professional_tax || 0).toFixed(2));
                computeAndRender();
            }
        });
    }

    $('#ss_employee_id').on('change', function () {
        ptManuallyEdited = false;
        const empId = $(this).val();
        if (empId) {
            loadEmployeeStructure(empId);
        }
    });

    $('#ss_gross_salary').on('input change', function () {
        ptManuallyEdited = false;
        computeAndRender();
    });

    $('#cascade_salary_group').on('change', function () {
        const $opt = $(this).find('option:selected');
        if ($(this).val()) {
            $('#ss_pf_enabled').prop('checked', String($opt.data('pf')) === '1');
            if (String($opt.data('pt')) === '1') {
                ptManuallyEdited = true;
                $('#ss_pt').val(parseFloat($opt.data('pt-amount') || 200).toFixed(2));
            } else {
                ptManuallyEdited = true;
                $('#ss_pt').val('0.00');
            }
        } else {
            ptManuallyEdited = false;
        }
        computeAndRender();
    });

    $('#ss_formula_mode, #ss_esic_mode, #ss_pf_enabled, #ss_esic_enabled').on('change', function () {
        computeAndRender();
    });

    $('#ss_pt').on('input change', function () {
        ptManuallyEdited = true;
        computeAndRender();
    });

    $('#saveStructureBtn').on('click', function () {
        const empId = $('#ss_employee_id').val();
        const gross = parseFloat($('#ss_gross_salary').val()) || 0;
        if (!empId) {
            Swal.fire({ icon: 'warning', title: 'Select Employee', text: 'Please select an employee to save the salary structure.' });
            return;
        }
        if (gross <= 0) {
            Swal.fire({ icon: 'warning', title: 'Invalid Gross Salary', text: 'Gross salary must be greater than 0.' });
            return;
        }

        const $btn = $(this);
        $btn.prop('disabled', true);

        $.ajax({
            url: '<?= base_url("api/salary-structure/save") ?>',
            type: 'POST',
            data: {
                employee_id: empId,
                salary_group_id: $('#cascade_salary_group').val(),
                salary_type: $('#ss_salary_type').val(),
                daily_rate: $('#ss_daily_rate').val(),
                gross_salary: gross,
                formula_mode: $('#ss_formula_mode').val(),
                esic_mode: $('#ss_esic_mode').val(),
                pf_enabled: $('#ss_pf_enabled').is(':checked') ? 1 : 0,
                esic_enabled: $('#ss_esic_enabled').is(':checked') ? 1 : 0,
                professional_tax: $('#ss_pt').val(),
                sync_user_salary: $('#ss_sync_salary').is(':checked') ? 1 : 0
            },
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            success: function (res) {
                $btn.prop('disabled', false);
                if (res.status) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Saved',
                        text: res.message || 'Salary structure saved.',
                        confirmButtonText: 'OK',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn hr-btnbg' }
                    });
                    loadSavedStructures();
                }
            },
            error: function (xhr) {
                $btn.prop('disabled', false);
                const resp = xhr.responseJSON || {};
                Swal.fire({ icon: 'error', title: 'Error', text: resp.message || 'Failed to save salary structure.' });
            }
        });
    });

    $('#exportStructureBtn').on('click', function () {
        const q = $.param({
            gross_salary: $('#ss_gross_salary').val(),
            formula_mode: $('#ss_formula_mode').val(),
            esic_mode: $('#ss_esic_mode').val(),
            pf_enabled: $('#ss_pf_enabled').is(':checked') ? 1 : 0,
            esic_enabled: $('#ss_esic_enabled').is(':checked') ? 1 : 0,
            professional_tax: $('#ss_pt').val()
        });
        window.location.href = `<?= base_url("api/salary-structure/export") ?>?${q}`;
    });

    $(document).on('click', '.btn-load-structure', function () {
        const empId = $(this).data('emp-id');
        $('#ss_employee_id').val(empId).trigger('change');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    $(document).on('click', '.btn-delete-structure', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete Salary Structure?',
            text: 'Are you sure you want to remove this saved salary structure?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            cancelButtonText: 'Cancel'
        }).then(function (result) {
            if (!result.isConfirmed) return;
            $.ajax({
                url: `<?= base_url("api/salary-structure/delete") ?>/${id}`,
                type: 'DELETE',
                headers: token ? { 'Authorization': 'Bearer ' + token } : {},
                success: function (res) {
                    if (res.status) {
                        loadSavedStructures();
                    }
                }
            });
        });
    });

    // Cascading Dropdowns: Salary Group -> Branch -> Department -> Employee
    function reloadSalaryGroupDropdown() {
        const $sg = $('#cascade_salary_group');
        $sg.html('<option value="">Loading...</option>').prop('disabled', true);
        $.getJSON('<?= base_url('salary-groups') ?>', function (res) {
            const list = (res && res.data) ? res.data : [];
            if (!list.length) {
                $sg.html('<option value="">No data found</option>').prop('disabled', false);
                return;
            }
            let html = '<option value="">-- Select --</option>';
            list.forEach(g => {
                html += `<option value="${g.id}" data-pf="${g.pf_applicable ? 1 : 0}" data-pt="${g.pt_applicable ? 1 : 0}" data-pt-amount="${g.pt_amount || 0}">${escapeHtml(g.name)}</option>`;
            });
            $sg.html(html).prop('disabled', false);
        }).fail(() => $sg.html('<option value="">No data found</option>').prop('disabled', false));
    }

    (function initCascadingDropdowns() {
        const $sg   = $('#cascade_salary_group');
        const $br   = $('#cascade_branch');
        const $dept = $('#cascade_department');
        const $emp  = $('#ss_employee_id');

        function setLoading($el, text = 'Loading...') {
            $el.html(`<option value="">${text}</option>`).prop('disabled', true);
        }

        function loadBranches() {
            setLoading($br);
            $.getJSON('<?= base_url('api/branches/list-all') ?>', function (res) {
                const list = (res && res.data) ? res.data : [];
                if (!list.length) {
                    $br.html('<option value="">No data found</option>').prop('disabled', false);
                    return;
                }
                let html = '<option value="">-- Select --</option>';
                list.forEach(b => {
                    html += `<option value="${b.id}">${escapeHtml(b.name || b.branch_name)}</option>`;
                });
                $br.html(html).prop('disabled', false);
            }).fail(() => $br.html('<option value="">No data found</option>').prop('disabled', false));
        }

        function loadDepartments(branchId) {
            $dept.html('<option value="">-- Select --</option>').prop('disabled', true);
            if (!branchId) return;
            setLoading($dept);
            $.getJSON(`<?= base_url('branches') ?>/${branchId}/departments`, function (res) {
                const list = (res && res.data) ? res.data : [];
                if (!list.length) {
                    $dept.html('<option value="">No data found</option>').prop('disabled', false);
                    return;
                }
                let html = '<option value="">-- Select --</option>';
                list.forEach(d => {
                    html += `<option value="${d.id}">${escapeHtml(d.department_name)}</option>`;
                });
                $dept.html(html).prop('disabled', false);
            }).fail(() => $dept.html('<option value="">No data found</option>').prop('disabled', false));
        }

        function loadFilteredEmployees() {
            const sgId   = $sg.val();
            const brId   = $br.val();
            const deptId = $dept.val();
            if (!sgId || !brId || !deptId) return;

            setLoading($emp);
            $.getJSON('<?= base_url('employees') ?>', {
                salary_group_id: sgId,
                branch_id: brId,
                department_id: deptId
            }, function (res) {
                const list = (res && res.data) ? res.data : [];
                if (!list.length) {
                    $emp.html('<option value="">No data found</option>').prop('disabled', false);
                    return;
                }
                let html = '<option value="">-- Select --</option>';
                list.forEach(e => {
                    const name = ((e.firstname || '') + ' ' + (e.lastname || '')).trim() || e.username;
                    html += `<option value="${e.id}">${e.employee_id ? escapeHtml(e.employee_id) + ' - ' : ''}${escapeHtml(name)}</option>`;
                });
                $emp.html(html).prop('disabled', false);
            }).fail(() => $emp.html('<option value="">No data found</option>').prop('disabled', false));
        }

        $sg.on('change', function () {
            $dept.html('<option value="">-- Select --</option>').prop('disabled', !$br.val());
            if ($br.val()) loadDepartments($br.val());
        });
        $br.on('change', function () {
            loadDepartments($(this).val());
        });
        $dept.on('change', loadFilteredEmployees);

        reloadSalaryGroupDropdown();
        loadBranches();
    })();

    // Dynamic Salary Group CRUD Modal
    function loadAllSalaryGroupsTable() {
        const $tbody = $('#salaryGroupTableBody');
        $tbody.html('<tr><td colspan="5" class="text-center text-muted">Loading...</td></tr>');
        $.getJSON('<?= base_url('salary-groups/all') ?>', function (res) {
            const list = (res && res.data) ? res.data : [];
            if (!list.length) {
                $tbody.html('<tr><td colspan="5" class="text-center text-muted">No data found</td></tr>');
                return;
            }
            let rows = '';
            list.forEach(g => {
                const isActive = (g.status ? g.status === 'active' : Number(g.is_active) === 1);
                rows += `<tr>
                    <td class="fw-semibold">${escapeHtml(g.group_name)}</td>
                    <td>${Number(g.pf_enabled) === 1 ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                    <td>${Number(g.pt_enabled) === 1 ? '<span class="badge bg-success">Yes (₹' + parseFloat(g.pt_amount || 200).toFixed(0) + ')</span>' : '<span class="badge bg-secondary">No</span>'}</td>
                    <td>${isActive ? '<span class="badge bg-success">Active</span>' : '<span class="badge bg-danger">Inactive</span>'}</td>
                    <td class="text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-edit-sg"
                            data-id="${g.id}" data-name="${escapeHtml(g.group_name)}"
                            data-pf="${g.pf_enabled}" data-pt="${g.pt_enabled}"
                            data-pt-amount="${g.pt_amount || 200}" data-status="${isActive ? 'active' : 'inactive'}">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-del-sg" data-id="${g.id}">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </td>
                </tr>`;
            });
            $tbody.html(rows);
        });
    }

    $('#salaryGroupModal').on('show.bs.modal', loadAllSalaryGroupsTable);

    $('#saveSalaryGroupBtn').on('click', function () {
        const id   = $('#sg_edit_id').val();
        const name = $('#sg_name').val().trim();
        if (!name) {
            Swal.fire('Validation', 'Group name is required.', 'warning');
            return;
        }
        const payload = {
            name: name,
            pf_applicable: $('#sg_pf_applicable').is(':checked'),
            pt_applicable: $('#sg_pt_applicable').is(':checked'),
            pt_amount: parseFloat($('#sg_pt_amount').val()) || 200,
            status: $('#sg_status').val()
        };
        $.ajax({
            url: id ? `<?= base_url('salary-groups') ?>/${id}` : '<?= base_url('salary-groups') ?>',
            type: id ? 'PUT' : 'POST',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function () {
                $('#sg_edit_id').val('');
                $('#sg_name').val('');
                loadAllSalaryGroupsTable();
                reloadSalaryGroupDropdown();
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.messages) ? Object.values(xhr.responseJSON.messages).join(' ') : 'Failed to save salary group.';
                Swal.fire('Error', msg, 'error');
            }
        });
    });

    $(document).on('click', '.btn-edit-sg', function () {
        $('#sg_edit_id').val($(this).data('id'));
        $('#sg_name').val($(this).data('name'));
        $('#sg_pf_applicable').prop('checked', Number($(this).data('pf')) === 1);
        $('#sg_pt_applicable').prop('checked', Number($(this).data('pt')) === 1);
        $('#sg_pt_amount').val($(this).data('pt-amount'));
        $('#sg_status').val($(this).data('status'));
    });

    $(document).on('click', '.btn-del-sg', function () {
        const id = $(this).data('id');
        $.ajax({
            url: `<?= base_url('salary-groups') ?>/${id}`,
            type: 'DELETE',
            headers: { '<?= csrf_header() ?>': '<?= csrf_hash() ?>' },
            success: function (res) {
                Swal.fire('Done', res.message || 'Updated.', 'success');
                loadAllSalaryGroupsTable();
                reloadSalaryGroupDropdown();
            }
        });
    });

    computeAndRender();
    loadSavedStructures();

    // --- Formula & Statutory Assumptions Add / Edit / Delete ---
    const faModalEl = document.getElementById('formulaAssumptionModal');
    const faModal = faModalEl && window.bootstrap ? new bootstrap.Modal(faModalEl) : null;

    function fmtPct(v) {
        if (v === null || v === undefined || v === '') return '';
        const n = Number(v);
        return (Number.isInteger(n) ? n.toString() : n.toFixed(2).replace(/\.?0+$/, '')) + '%';
    }

    function fmtAmt(v) {
        if (v === null || v === undefined || v === '') return '';
        return '₹' + Number(v).toLocaleString('en-IN', { maximumFractionDigits: 0 });
    }

    function configureFormulaModalFields(ruleKey) {
        const rk = ruleKey || 'custom';
        $('#fa_primary_pct_wrap, #fa_secondary_pct_wrap, #fa_primary_amt_wrap, #fa_secondary_amt_wrap').show();

        if (rk === 'basic_salary') {
            $('#lbl_fa_primary_pct').text('Basic % of Gross');
            $('#lbl_fa_primary_amount').text('Minimum Basic Amount (₹)');
            $('#fa_secondary_pct_wrap, #fa_secondary_amt_wrap').hide();
        } else if (rk === 'earnings_bonus') {
            $('#lbl_fa_primary_pct').text('Statutory Bonus (%)');
            $('#lbl_fa_secondary_pct').text('Standard HRA (%)');
            $('#fa_primary_amt_wrap, #fa_secondary_amt_wrap').hide();
        } else if (rk === 'pf') {
            $('#lbl_fa_primary_pct').text('Employee PF (%)');
            $('#lbl_fa_secondary_pct').text('Employer PF (%)');
            $('#fa_primary_amt_wrap, #fa_secondary_amt_wrap').hide();
        } else if (rk === 'esic') {
            $('#lbl_fa_primary_pct').text('Employee ESIC (%)');
            $('#lbl_fa_secondary_pct').text('Employer ESIC (%)');
            $('#lbl_fa_primary_amount').text('ESIC Wage Limit (₹)');
            $('#fa_secondary_amt_wrap').hide();
        } else if (rk === 'professional_tax') {
            $('#lbl_fa_primary_amount').text('PT Amount (₹ / Month)');
            $('#lbl_fa_secondary_amount').text('Gross Threshold (₹)');
            $('#fa_primary_pct_wrap, #fa_secondary_pct_wrap').hide();
        } else if (rk === 'net_salary' || rk === 'company_ctc') {
            $('#fa_primary_pct_wrap, #fa_secondary_pct_wrap, #fa_primary_amt_wrap, #fa_secondary_amt_wrap').hide();
        } else {
            $('#lbl_fa_primary_pct').text('Percentage (%)');
            $('#lbl_fa_secondary_pct').text('Secondary (%)');
            $('#lbl_fa_primary_amount').text('Amount (₹)');
            $('#lbl_fa_secondary_amount').text('Threshold / Limit (₹)');
        }
    }

    function syncFormulaDescriptionFromNumbers() {
        const rk = $('#fa_rule_key').val() || 'custom';
        const pPct = $('#fa_primary_pct').val();
        const sPct = $('#fa_secondary_pct').val();
        const pAmt = $('#fa_primary_amount').val();
        const sAmt = $('#fa_secondary_amount').val();

        if (rk === 'basic_salary' && pPct !== '' && pAmt !== '') {
            $('#fa_description').val(`MAX(${fmtPct(pPct)} of Gross, ${fmtAmt(pAmt)}).`);
        } else if (rk === 'earnings_bonus' && pPct !== '' && sPct !== '') {
            $('#fa_description').val(`Korvia Statutory uses ${fmtPct(pPct)} Statutory Bonus on PF wage + balancing HRA; Standard mode uses ${fmtPct(sPct)} HRA + 10% Statutory Bonus + balancing Other Allowance.`);
        } else if (rk === 'pf' && pPct !== '' && sPct !== '') {
            $('#fa_description').val(`Employee ${fmtPct(pPct)} & Employer ${fmtPct(sPct)} calculated on Basic Salary (no fixed cap).`);
        } else if (rk === 'esic' && pPct !== '' && sPct !== '') {
            const lim = pAmt !== '' ? fmtAmt(pAmt) : '₹21,000';
            $('#fa_description').val(`Employee ${fmtPct(pPct)} & Employer ${fmtPct(sPct)} (rounded up to next ₹1) calculated on Basic Salary (or ≤ ${lim} limit when selected).`);
        } else if (rk === 'professional_tax' && pAmt !== '' && sAmt !== '') {
            $('#fa_description').val(`Gujarat PT default ${fmtAmt(pAmt)}/month when Gross ≥ ${fmtAmt(sAmt)}.`);
        }
    }

    $(document).on('input change', '.js-fa-num', syncFormulaDescriptionFromNumbers);

    function applyBreakdownFromServer(b, rules) {
        if (!b) return;
        $('#out_basic').text(formatINR(b.basic_salary));
        $('#out_hra').text(formatINR(b.hra));
        $('#out_bonus').text(formatINR(b.statutory_bonus));
        $('#out_other').text(formatINR(b.other_allowance));
        $('#row_other_allowance').toggle(Number(b.other_allowance || 0) > 0);
        $('#out_gross').text(formatINR(b.gross_salary));

        $('#out_pf_emp').text(formatINR(b.pf_employee));
        $('#out_esic_emp').text(formatINR(b.esic_employee));
        $('#out_pt').text(formatINR(b.professional_tax));
        $('#out_total_ded').text(formatINR(b.total_employee_deductions));
        $('#out_net').text(formatINR(b.net_salary));

        $('#out_pf_er').text(formatINR(b.pf_employer));
        $('#out_esic_er').text(formatINR(b.esic_employer));
        $('#out_total_er').text(formatINR(b.total_employer_contributions));
        $('#out_ctc').text(formatINR(b.company_ctc));
        $('#out_annual_ctc').text(formatINR(b.annual_company_ctc));

        if (rules) {
            $('#lbl_pf_emp').text(`Employee PF (${fmtPct(rules.pf_emp_pct ?? 12)})`);
            $('#lbl_esic_emp').text(`Employee ESIC (${fmtPct(rules.esic_emp_pct ?? 0.75)})`);
            $('#lbl_pf_er').text(`Employer PF (${fmtPct(rules.pf_er_pct ?? 13)})`);
            $('#lbl_esic_er').text(`Employer ESIC (${fmtPct(rules.esic_er_pct ?? 3.25)})`);
        }
    }

    function renderAssumptionsList(items) {
        const $tbody = $('#ssAssumptionsList').empty();
        const list = items || [];
        if (!list.length) {
            $tbody.append('<tr><td colspan="6" class="text-center text-muted py-3">No formula assumptions added yet.</td></tr>');
            return;
        }
        list.forEach(function (item, idx) {
            const pPct = item.primary_pct;
            const sPct = item.secondary_pct;
            const pAmt = item.primary_amount;
            const sAmt = item.secondary_amount;
            const rk   = item.rule_key || '';

            let pctDisplay = '—';
            if (pPct !== null && pPct !== '' && sPct !== null && sPct !== '') {
                if (rk === 'pf' || rk === 'esic') {
                    pctDisplay = `Emp: ${fmtPct(pPct)} | Er: ${fmtPct(sPct)}`;
                } else if (rk === 'earnings_bonus') {
                    pctDisplay = `Bonus: ${fmtPct(pPct)} | HRA: ${fmtPct(sPct)}`;
                } else {
                    pctDisplay = `${fmtPct(pPct)} / ${fmtPct(sPct)}`;
                }
            } else if (pPct !== null && pPct !== '') {
                pctDisplay = fmtPct(pPct);
            }

            let amtDisplay = '—';
            if (pAmt !== null && pAmt !== '' && sAmt !== null && sAmt !== '') {
                amtDisplay = `${fmtAmt(pAmt)} (≥ ${fmtAmt(sAmt)})`;
            } else if (pAmt !== null && pAmt !== '') {
                amtDisplay = (rk === 'basic_salary' ? 'Min ' : (rk === 'esic' ? 'Limit ' : '')) + fmtAmt(pAmt);
            }

            $tbody.append(`
                <tr data-id="${item.id}" data-idx="${idx + 1}" data-pct="${escapeHtml(pctDisplay)}" data-amt="${escapeHtml(amtDisplay)}">
                    <td class="d-none d-md-table-cell text-center fw-semibold text-muted">${idx + 1}</td>
                    <td class="fw-semibold text-dark">
                        <div>${escapeHtml(item.title)}</div>
                        <div class="d-md-none d-flex flex-wrap gap-1 mt-1">
                            ${pctDisplay !== '—' ? `<span class="badge bg-light text-dark border" style="font-size: 10.5px;">${escapeHtml(pctDisplay)}</span>` : ''}
                            ${amtDisplay !== '—' ? `<span class="badge bg-light text-dark border" style="font-size: 10.5px;">${escapeHtml(amtDisplay)}</span>` : ''}
                        </div>
                    </td>
                    <td class="d-none d-md-table-cell text-nowrap fw-semibold text-dark">${escapeHtml(pctDisplay)}</td>
                    <td class="d-none d-md-table-cell text-nowrap fw-semibold text-dark">${escapeHtml(amtDisplay)}</td>
                    <td class="d-none d-md-table-cell text-wrap">${escapeHtml(item.description)}</td>
                    <td class="d-none d-md-table-cell text-center text-nowrap">
                        <button type="button" class="btn btn-sm btn-outline-primary me-1 js-edit-formula"
                            data-id="${item.id}" data-rule-key="${escapeHtml(rk)}" data-title="${escapeHtml(item.title)}"
                            data-primary-pct="${pPct ?? ''}" data-secondary-pct="${sPct ?? ''}"
                            data-primary-amount="${pAmt ?? ''}" data-secondary-amount="${sAmt ?? ''}"
                            data-desc="${escapeHtml(item.description)}" data-sort="${item.sort_order}" title="Edit Formula">
                            <i class="mdi mdi-pencil"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-danger js-del-formula"
                            data-id="${item.id}" title="Delete Formula">
                            <i class="mdi mdi-delete"></i>
                        </button>
                    </td>
                    <td class="d-md-none text-center">
                        <button type="button" class="ss-mobile-expand-btn js-ss-mobile-expand" data-id="${item.id}" aria-label="Show Details">+</button>
                    </td>
                </tr>
            `);
        });
    }

    $(document).on('click', '.js-ss-mobile-expand', function () {
        const $btn = $(this);
        const $tr = $btn.closest('tr');
        const $next = $tr.next('.ss-mobile-detail-row');
        if ($next.length) {
            $next.remove();
            $btn.removeClass('expanded').text('+');
            return;
        }
        const $edit = $tr.find('.js-edit-formula');
        const idx = $tr.attr('data-idx') || '-';
        const pct = $tr.attr('data-pct') || '—';
        const amt = $tr.attr('data-amt') || '—';
        const desc = $edit.attr('data-desc') || '';
        const id = $tr.attr('data-id');

        const detailRow = `
            <tr class="ss-mobile-detail-row d-md-none">
                <td colspan="2" style="background: #f8fafc; padding: 8px 6px;">
                    <div class="ss-child-card">
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">#</span><span class="fw-semibold text-dark">${escapeHtml(idx)}</span></div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Percentage (%)</span><span class="fw-semibold text-dark">${escapeHtml(pct)}</span></div>
                        <div class="d-flex justify-content-between py-1 border-bottom"><span class="text-muted">Amount (₹)</span><span class="fw-semibold text-dark">${escapeHtml(amt)}</span></div>
                        <div class="py-1 border-bottom"><div class="text-muted">Formula / Description</div><div class="text-dark text-wrap">${escapeHtml(desc)}</div></div>
                        <div class="d-flex justify-content-end gap-2 pt-2">
                            <button type="button" class="btn btn-sm ss-child-btn ss-child-btn-edit js-ss-proxy-edit" data-id="${id}"><i class="mdi mdi-pencil"></i>Edit</button>
                            <button type="button" class="btn btn-sm ss-child-btn ss-child-btn-del js-ss-proxy-del" data-id="${id}"><i class="mdi mdi-delete"></i>Delete</button>
                        </div>
                    </div>
                </td>
            </tr>
        `;
        $tr.after(detailRow);
        $btn.addClass('expanded').text('−');
    });

    $(document).on('click', '.js-ss-proxy-edit', function () {
        const id = $(this).data('id');
        $(`#ssAssumptionsList tr[data-id="${id}"] .js-edit-formula`).trigger('click');
    });

    $(document).on('click', '.js-ss-proxy-del', function () {
        const id = $(this).data('id');
        $(`#ssAssumptionsList tr[data-id="${id}"] .js-del-formula`).trigger('click');
    });

    $('#btnAddFormulaAssumption').on('click', function () {
        $('#fa_alert').addClass('d-none').text('');
        $('#fa_id').val(0);
        $('#fa_rule_key').val('custom');
        $('#fa_title').val('');
        $('#fa_primary_pct, #fa_secondary_pct, #fa_primary_amount, #fa_secondary_amount').val('');
        $('#fa_description').val('');
        $('#fa_sort_order').val($('#ssAssumptionsList tr[data-id]').length + 1);
        configureFormulaModalFields('custom');
        $('#formulaModalTitle').text('Add Formula & Assumption');
        if (faModal) faModal.show();
        setTimeout(() => $('#fa_title').focus(), 200);
    });

    $(document).on('click', '.js-edit-formula', function () {
        const $btn = $(this);
        const rk = $btn.attr('data-rule-key') || 'custom';
        $('#fa_alert').addClass('d-none').text('');
        $('#fa_id').val($btn.attr('data-id'));
        $('#fa_rule_key').val(rk);
        $('#fa_title').val($btn.attr('data-title'));
        $('#fa_primary_pct').val($btn.attr('data-primary-pct') || '');
        $('#fa_secondary_pct').val($btn.attr('data-secondary-pct') || '');
        $('#fa_primary_amount').val($btn.attr('data-primary-amount') || '');
        $('#fa_secondary_amount').val($btn.attr('data-secondary-amount') || '');
        $('#fa_description').val($btn.attr('data-desc'));
        $('#fa_sort_order').val($btn.attr('data-sort') || 1);
        configureFormulaModalFields(rk);
        $('#formulaModalTitle').text('Edit Formula & Assumption');
        if (faModal) faModal.show();
        setTimeout(() => $('#fa_title').focus(), 200);
    });

    $('#formulaAssumptionForm').on('submit', function (e) {
        e.preventDefault();
        $('#fa_alert').addClass('d-none').text('');
        const $btn = $('#btnSaveFormulaAssumption').prop('disabled', true);
        $.ajax({
            url: '<?= base_url("api/salary-structure/formula/save") ?>',
            type: 'POST',
            headers: token ? { 'Authorization': 'Bearer ' + token } : {},
            contentType: 'application/json',
            data: JSON.stringify({
                id: Number($('#fa_id').val() || 0),
                rule_key: $('#fa_rule_key').val() || 'custom',
                title: $('#fa_title').val(),
                primary_pct: $('#fa_primary_pct').val(),
                secondary_pct: $('#fa_secondary_pct').val(),
                primary_amount: $('#fa_primary_amount').val(),
                secondary_amount: $('#fa_secondary_amount').val(),
                description: $('#fa_description').val(),
                sort_order: Number($('#fa_sort_order').val() || 1)
            }),
            success: function (res) {
                if (res && res.status) {
                    if (faModal) faModal.hide();
                    renderAssumptionsList(res.assumptions || []);
                    applyBreakdownFromServer(res.breakdown, res.rules);
                    Swal.fire({ icon: 'success', title: 'Saved', text: res.message, timer: 1400, showConfirmButton: false });
                } else {
                    $('#fa_alert').removeClass('d-none').text((res && res.message) || 'Failed to save.');
                }
            },
            error: function (xhr) {
                const msg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Failed to save.';
                $('#fa_alert').removeClass('d-none').text(msg);
            },
            complete: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    $(document).on('click', '.js-del-formula', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Delete Formula?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            confirmButtonColor: '#dc2626'
        }).then(function (r) {
            if (!r.isConfirmed) return;
            $.ajax({
                url: `<?= base_url("api/salary-structure/formula/delete") ?>/${id}`,
                type: 'DELETE',
                headers: token ? { 'Authorization': 'Bearer ' + token } : {},
                success: function (res) {
                    if (res && res.status) {
                        renderAssumptionsList(res.assumptions || []);
                        applyBreakdownFromServer(res.breakdown, res.rules);
                    }
                }
            });
        });
    });
});
</script>

<!-- Manage Salary Groups Modal -->
<div class="modal fade" id="salaryGroupModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Manage Salary Groups</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="sg_edit_id" value="">
                <div class="row g-2 mb-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Group Name <span class="text-danger">*</span></label>
                        <input type="text" id="sg_name" class="form-control" placeholder="e.g. With PF & PT">
                    </div>
                    <div class="col-md-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sg_pf_applicable" checked>
                            <label class="form-check-label" for="sg_pf_applicable">PF</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="sg_pt_applicable" checked>
                            <label class="form-check-label" for="sg_pt_applicable">PT</label>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">PT (₹)</label>
                        <input type="number" id="sg_pt_amount" class="form-control" value="200">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Status</label>
                        <select id="sg_status" class="form-select">
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type="button" id="saveSalaryGroupBtn" class="btn hr-btnbg w-100">Save</button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>PF Applicable</th>
                                <th>PT Applicable</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="salaryGroupTableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
