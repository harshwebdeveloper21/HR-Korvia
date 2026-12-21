<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CTC Report</title>
    <style>
        body { font-family: "DejaVu Sans", sans-serif; font-size: 8.5px; color: #1e293b; margin: 0; padding: 8px; }
        .header { border-bottom: 2px solid #0b3d2e; padding-bottom: 6px; margin-bottom: 10px; }
        .title { font-size: 15px; font-weight: bold; color: #0b3d2e; margin: 0; }
        .subtitle { font-size: 9px; color: #64748b; margin-top: 2px; }
        .summary-table { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin-bottom: 10px; }
        .summary-card { background: #f8fafc; border: 1px solid #cbd5e1; border-radius: 4px; padding: 6px 8px; width: 25%; }
        .summary-label { font-size: 8px; color: #64748b; text-transform: uppercase; }
        .summary-value { font-size: 12px; font-weight: bold; color: #0f172a; margin-top: 2px; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #0b3d2e; color: #ffffff; padding: 4px 3px; font-size: 7.2px; border: 1px solid #0b3d2e; text-align: left; }
        table.data th.num, table.data td.num { text-align: right; white-space: nowrap; }
        table.data td { padding: 3.5px 3px; border: 1px solid #cbd5e1; font-size: 7.2px; }
        table.data tbody tr:nth-child(even) { background: #f8fafc; }
        table.data tfoot td { background: #e2e8f0; font-weight: bold; border: 1px solid #94a3b8; }
        .note { font-size: 7.5px; color: #64748b; margin-top: 8px; }
    </style>
</head>
<body>
    <?php
        $fmt = static function (float $val): string {
            return '₹' . number_format($val, 2);
        };
    ?>
    <div class="header">
        <div class="title">CTC Report (Cost to Company)</div>
        <div class="subtitle">Generated on <?= esc(date('d M Y, h:i A')) ?> | Employee deductions (PF, ESI, PT, Tax) are not added on top of Gross.</div>
    </div>

    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <div class="summary-label">Total Employees</div>
                <div class="summary-value"><?= (int) $summary['total_employees'] ?></div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Monthly CTC</div>
                <div class="summary-value"><?= $fmt((float) $summary['total_monthly_ctc']) ?></div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total Annual CTC</div>
                <div class="summary-value"><?= $fmt((float) $summary['total_annual_ctc']) ?></div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Average Annual CTC</div>
                <div class="summary-value"><?= $fmt((float) $summary['avg_annual_ctc']) ?></div>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>#</th>
                <th>Code</th>
                <th>Name</th>
                <th>Branch</th>
                <th>Dept</th>
                <th>Designation</th>
                <th class="num">Basic</th>
                <th class="num">Bonus</th>
                <th class="num">HRA</th>
                <th class="num">Gross</th>
                <th class="num">Emp. PF</th>
                <th class="num">Emp. ESI</th>
                <th class="num">Er. PF</th>
                <th class="num">Er. ESI</th>
                <th class="num">Gratuity</th>
                <th class="num">Other Ben.</th>
                <th class="num">Monthly CTC</th>
                <th class="num">Annual CTC</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($rows)): ?>
                <tr><td colspan="18" style="text-align:center; padding:12px;">No records found for selected filters.</td></tr>
            <?php else: ?>
                <?php foreach ($rows as $idx => $r): ?>
                <tr>
                    <td><?= $idx + 1 ?></td>
                    <td><?= esc($r['employee_code']) ?></td>
                    <td><?= esc($r['name']) ?></td>
                    <td><?= esc($r['branch_name']) ?></td>
                    <td><?= esc($r['department_name']) ?></td>
                    <td><?= esc($r['designation_name']) ?></td>
                    <td class="num"><?= $fmt((float) $r['basic_salary']) ?></td>
                    <td class="num"><?= $fmt((float) $r['statutory_bonus']) ?></td>
                    <td class="num"><?= $fmt((float) $r['hra']) ?></td>
                    <td class="num"><?= $fmt((float) $r['gross_salary']) ?></td>
                    <td class="num"><?= $fmt((float) $r['pf_employee']) ?></td>
                    <td class="num"><?= $fmt((float) $r['esic_employee']) ?></td>
                    <td class="num"><?= $fmt((float) $r['pf_employer']) ?></td>
                    <td class="num"><?= $fmt((float) $r['esic_employer']) ?></td>
                    <td class="num"><?= $fmt((float) $r['gratuity']) ?></td>
                    <td class="num"><?= $fmt((float) $r['other_benefits']) ?></td>
                    <td class="num"><?= $fmt((float) $r['monthly_ctc']) ?></td>
                    <td class="num"><?= $fmt((float) $r['annual_ctc']) ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="6">TOTAL (<?= count($rows) ?> Employees)</td>
                <td class="num"><?= $fmt((float) $totals['basic_salary']) ?></td>
                <td class="num"><?= $fmt((float) $totals['statutory_bonus']) ?></td>
                <td class="num"><?= $fmt((float) $totals['hra']) ?></td>
                <td class="num"><?= $fmt((float) $totals['gross_salary']) ?></td>
                <td class="num"><?= $fmt((float) $totals['pf_employee']) ?></td>
                <td class="num"><?= $fmt((float) $totals['esic_employee']) ?></td>
                <td class="num"><?= $fmt((float) $totals['pf_employer']) ?></td>
                <td class="num"><?= $fmt((float) $totals['esic_employer']) ?></td>
                <td class="num"><?= $fmt((float) $totals['gratuity']) ?></td>
                <td class="num"><?= $fmt((float) $totals['other_benefits']) ?></td>
                <td class="num"><?= $fmt((float) $totals['monthly_ctc']) ?></td>
                <td class="num"><?= $fmt((float) $totals['annual_ctc']) ?></td>
            </tr>
        </tfoot>
    </table>
    <div class="note">Note: Gratuity, Employer Insurance, and Other/Yearly Benefits are not configured as separate columns in the database and display ₹0.00. No rates are hardcoded.</div>
</body>
</html>
