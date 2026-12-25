<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<style>
    .policy-page-card {
        background: #ffffff;
        border: 1px solid #eef2f6;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        padding: 24px 28px;
    }

    .policy-page-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding-bottom: 16px;
        margin-bottom: 20px;
        border-bottom: 1px solid #e2e8f0;
    }

    .policy-page-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        font-size: 20px;
        font-weight: 700;
        color: #1e293b;
    }

    .policy-page-title i {
        color: var(--hr-primary, #E66136);
        font-size: 22px;
    }

    .policy-nav-pills {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .policy-nav-pills .policy-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 13px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #e2e8f0;
        color: #475569;
        background: #f8fafc;
        transition: all 0.15s ease;
    }

    .policy-nav-pills .policy-pill:hover {
        border-color: var(--hr-primary, #E66136);
        color: var(--hr-primary, #E66136);
    }

    .policy-nav-pills .policy-pill.active {
        background: var(--hr-primary, #E66136);
        border-color: var(--hr-primary, #E66136);
        color: var(--hr-on-primary, #ffffff);
    }

    .policy-content-wrap {
        color: #334155;
        font-size: 14px;
        line-height: 1.7;
    }

    .policy-content-wrap h2 {
        font-size: 19px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 12px;
    }

    .policy-content-wrap h3 {
        font-size: 15.5px;
        font-weight: 700;
        color: #0f172a;
        margin: 18px 0 8px;
    }

    .policy-content-wrap ul {
        padding-left: 22px;
        margin-bottom: 12px;
    }

    .policy-content-wrap li {
        margin-bottom: 5px;
    }

    @media (max-width: 767.98px) {
        .policy-page-card {
            padding: 16px 14px;
        }
        .policy-page-title {
            font-size: 17px;
        }
        .policy-nav-pills {
            width: 100%;
        }
        .policy-nav-pills .policy-pill {
            flex: 1 1 auto;
            justify-content: center;
            font-size: 12px;
            padding: 6px 10px;
        }
    }
</style>

<div class="policy-page-card">
    <div class="policy-page-header">
        <h4 class="policy-page-title">
            <i class="mdi <?= esc($pageIcon) ?>"></i>
            <span><?= esc($pageTitle) ?></span>
        </h4>
        <div class="policy-nav-pills">
            <a href="<?= base_url('/terms-and-conditions') ?>" class="policy-pill <?= $activeKey === 'terms_and_conditions' ? 'active' : '' ?>">
                Terms &amp; Conditions
            </a>
            <a href="<?= base_url('/privacy-policy') ?>" class="policy-pill <?= $activeKey === 'privacy_policy' ? 'active' : '' ?>">
                Privacy Policy
            </a>
            <a href="<?= base_url('/no-refund-cancellation-policy') ?>" class="policy-pill <?= $activeKey === 'refund_cancellation_policy' ? 'active' : '' ?>">
                No Refund &amp; Cancellation
            </a>
        </div>
    </div>

    <div class="policy-content-wrap">
        <?= $htmlBody ?>
    </div>
</div>

<?= $this->endSection() ?>
