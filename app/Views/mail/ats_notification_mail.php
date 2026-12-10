<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'HR Portal Notification') ?></title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f6f9; margin: 0; padding: 20px;">
    <div style="max-width: 620px; margin: 0 auto; background: #ffffff; border-radius: 10px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
        <div style="background: #144d3b; color: #ffffff; padding: 22px 28px;">
            <h2 style="margin: 0; font-size: 20px;"><?= esc($companyName ?? 'Korvia HR Portal') ?></h2>
        </div>
        <div style="padding: 28px; color: #333333; line-height: 1.6;">
            <h3 style="margin-top: 0; color: #144d3b;"><?= esc($heading ?? '') ?></h3>
            <p>Dear <?= esc($candidateName ?? 'Candidate') ?>,</p>
            <p><?= nl2br(esc($messageBody ?? '')) ?></p>

            <?php if (!empty($metaRows) && is_array($metaRows)): ?>
                <table style="width: 100%; border-collapse: collapse; margin: 18px 0;">
                    <?php foreach ($metaRows as $label => $val): ?>
                        <tr>
                            <td style="padding: 8px; border: 1px solid #e5e7eb; background: #f9fafb; font-weight: bold; width: 40%;"><?= esc($label) ?></td>
                            <td style="padding: 8px; border: 1px solid #e5e7eb;"><?= esc($val) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            <?php endif; ?>

            <?php if (!empty($actionUrl)): ?>
                <div style="text-align: center; margin: 26px 0;">
                    <a href="<?= esc($actionUrl) ?>" style="display: inline-block; background: #144d3b; color: #ffffff; padding: 12px 26px; text-decoration: none; border-radius: 6px; font-weight: bold;">
                        <?= esc($actionText ?? 'Open Link') ?>
                    </a>
                </div>
                <p style="font-size: 12px; color: #6b7280;">If the button doesn't work, copy this link: <br><a href="<?= esc($actionUrl) ?>"><?= esc($actionUrl) ?></a></p>
            <?php endif; ?>

            <?php if (!empty($expiryNote)): ?>
                <p style="font-size: 13px; color: #b45309;"><strong>Note:</strong> <?= esc($expiryNote) ?></p>
            <?php endif; ?>

            <hr style="border: none; border-top: 1px solid #e5e7eb; margin: 22px 0;">
            <p style="font-size: 12px; color: #6b7280; margin: 0;">
                Regards,<br>
                HR Team — <?= esc($companyName ?? 'Korvia HR Portal') ?>
            </p>
        </div>
    </div>
</body>
</html>
