<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<?php
    $e = $employee;
    $fmt = static function (float $val): string {
        return '₹' . number_format($val, 2);
    };
    $empDedMonthly = (float) $e['pf_employee'] + (float) $e['esic_employee'];
    $erContribMonthly = (float) $e['pf_employer'] + (float) $e['esic_employer'] + (float) $e['gratuity'] + (float) $e['other_benefits'];
?>
<style>
    .ctcv-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 15px 18px;
        height: 100%;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    }
    .ctcv-stat-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 4px;
    }
    .ctcv-stat-value {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
    }
    .ctcv-info-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 10px 14px;
        height: 100%;
    }
    .ctcv-btn-back {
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
        gap: 6px;
        text-decoration: none !important;
    }
    .ctcv-btn-back:hover {
        background: #f1f5f9 !important;
        color: #0f172a !important;
    }
    .ctcv-table th {
        font-size: 12px;
        white-space: nowrap;
    }
    .ctcv-table td {
        font-size: 13.5px;
    }
    .ctcv-section-row td {
        background: #f1f5f9 !important;
        color: #0b3d2e !important;
        font-weight: 700;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
</style>

<!-- Header -->
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1" style="color: #0f172a;"><?= esc($e['name']) ?> <span class="text-muted fw-semibold" style="font-size: 14px;">(<?= esc($e['employee_code']) ?>)</span></h4>
        <div class="text-muted" style="font-size: 12.5px;">Full CTC Breakup &bull; <?= esc($e['branch_name']) ?> &bull; <?= esc($e['department_name']) ?></div>
    </div>
    <a href="<?= base_url('/ctcReport') ?>" class="btn ctcv-btn-back">
        <i class="mdi mdi-arrow-left"></i> Back to CTC Report
    </a>
</div>

<!-- Summary Cards -->
<div class="row g-3 mb-3">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctcv-stat-card">
            <div class="ctcv-stat-label">Monthly Gross Salary</div>
            <div class="ctcv-stat-value"><?= $fmt((float) $e['gross_salary']) ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctcv-stat-card">
            <div class="ctcv-stat-label">Employee PF + ESI (Monthly)</div>
            <div class="ctcv-stat-value text-muted"><?= $fmt($empDedMonthly) ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctcv-stat-card">
            <div class="ctcv-stat-label">Monthly Company CTC</div>
            <div class="ctcv-stat-value" style="color: #0b3d2e;"><?= $fmt((float) $e['monthly_ctc']) ?></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="ctcv-stat-card">
            <div class="ctcv-stat-label">Annual Company CTC</div>
            <div class="ctcv-stat-value text-success"><?= $fmt((float) $e['annual_ctc']) ?></div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <!-- Employee Info -->
        <div class="row g-2 mb-4">
            <div class="col-6 col-md-4 col-lg-2">
                <div class="ctcv-info-box">
                    <div class="text-muted" style="font-size: 11px;">Employee Code</div>
                    <div class="fw-semibold text-dark"><?= esc($e['employee_code']) ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="ctcv-info-box">
                    <div class="text-muted" style="font-size: 11px;">Branch</div>
                    <div class="fw-semibold text-dark"><?= esc($e['branch_name']) ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="ctcv-info-box">
                    <div class="text-muted" style="font-size: 11px;">Department</div>
                    <div class="fw-semibold text-dark"><?= esc($e['department_name']) ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="ctcv-info-box">
                    <div class="text-muted" style="font-size: 11px;">Designation</div>
                    <div class="fw-semibold text-dark"><?= esc($e['designation_name']) ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="ctcv-info-box">
                    <div class="text-muted" style="font-size: 11px;">Joining Date</div>
                    <div class="fw-semibold text-dark"><?= esc($e['joining_date']) ?></div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2">
                <div class="ctcv-info-box">
                    <div class="text-muted" style="font-size: 11px;">Status / Source</div>
                    <div class="fw-semibold text-dark"><?= esc($e['status_label']) ?></div>
                    <div class="text-muted" style="font-size: 10.5px;"><?= esc($e['source']) ?><?= ($e['source_period'] ?? '-') !== '-' ? ' (' . esc($e['source_period']) . ')' : '' ?></div>
                </div>
            </div>
        </div>

        <!-- Complete Breakup Table -->
        <h6 class="fw-bold mb-2" style="color: #0f172a;">Complete CTC Calculation Breakup</h6>
        <div class="table-responsive">
            <table class="table table-bordered ctcv-table mb-0">
                <thead>
                    <tr>
                        <th>Component</th>
                        <th class="text-end" style="width: 180px;">Monthly</th>
                        <th class="text-end" style="width: 180px;">Annual</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="ctcv-section-row"><td colspan="3">1. Earnings (Part of Gross Salary)</td></tr>
                    <tr><td>Basic Salary</td><td class="text-end"><?= $fmt((float) $e['basic_salary']) ?></td><td class="text-end"><?= $fmt((float) $e['basic_salary'] * 12) ?></td></tr>
                    <tr><td>Statutory Bonus</td><td class="text-end"><?= $fmt((float) $e['statutory_bonus']) ?></td><td class="text-end"><?= $fmt((float) $e['statutory_bonus'] * 12) ?></td></tr>
                    <tr><td>HRA</td><td class="text-end"><?= $fmt((float) $e['hra']) ?></td><td class="text-end"><?= $fmt((float) $e['hra'] * 12) ?></td></tr>
                    <tr><td>Other Allowances</td><td class="text-end"><?= $fmt((float) $e['other_allowance']) ?></td><td class="text-end"><?= $fmt((float) $e['other_allowance'] * 12) ?></td></tr>
                    <tr class="fw-bold" style="background: #f8fafc;"><td>Gross Salary</td><td class="text-end"><?= $fmt((float) $e['gross_salary']) ?></td><td class="text-end"><?= $fmt((float) $e['gross_salary'] * 12) ?></td></tr>

                    <tr class="ctcv-section-row"><td colspan="3">2. Employee Deductions (Info Only &mdash; Not Added to CTC)</td></tr>
                    <tr><td>Employee PF</td><td class="text-end text-muted"><?= $fmt((float) $e['pf_employee']) ?></td><td class="text-end text-muted"><?= $fmt((float) $e['pf_employee'] * 12) ?></td></tr>
                    <tr><td>Employee ESI</td><td class="text-end text-muted"><?= $fmt((float) $e['esic_employee']) ?></td><td class="text-end text-muted"><?= $fmt((float) $e['esic_employee'] * 12) ?></td></tr>

                    <tr class="ctcv-section-row"><td colspan="3">3. Employer Contributions (Added to Gross for CTC)</td></tr>
                    <tr><td>Employer PF</td><td class="text-end"><?= $fmt((float) $e['pf_employer']) ?></td><td class="text-end"><?= $fmt((float) $e['pf_employer'] * 12) ?></td></tr>
                    <tr><td>Employer ESI</td><td class="text-end"><?= $fmt((float) $e['esic_employer']) ?></td><td class="text-end"><?= $fmt((float) $e['esic_employer'] * 12) ?></td></tr>
                    <tr><td>Gratuity <small class="text-muted">(Not configured in DB)</small></td><td class="text-end"><?= $fmt((float) $e['gratuity']) ?></td><td class="text-end"><?= $fmt((float) $e['gratuity'] * 12) ?></td></tr>
                    <tr><td>Other Benefits / Insurance <small class="text-muted">(Not configured in DB)</small></td><td class="text-end"><?= $fmt((float) $e['other_benefits']) ?></td><td class="text-end"><?= $fmt((float) $e['other_benefits'] * 12) ?></td></tr>
                    <tr><td>Yearly Benefits <small class="text-muted">(Counted once annually)</small></td><td class="text-end">&mdash;</td><td class="text-end"><?= $fmt((float) $e['yearly_benefits']) ?></td></tr>
                    <tr class="fw-bold" style="background: #f8fafc;"><td>Total Employer Contributions</td><td class="text-end"><?= $fmt($erContribMonthly) ?></td><td class="text-end"><?= $fmt($erContribMonthly * 12 + (float) $e['yearly_benefits']) ?></td></tr>

                    <tr class="fw-bold" style="background: #ecfdf5;">
                        <td style="color: #0b3d2e; font-size: 14.5px;">Total Cost to Company (CTC)</td>
                        <td class="text-end" style="color: #0b3d2e; font-size: 14.5px;"><?= $fmt((float) $e['monthly_ctc']) ?></td>
                        <td class="text-end text-success" style="font-size: 14.5px;"><?= $fmt((float) $e['annual_ctc']) ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
