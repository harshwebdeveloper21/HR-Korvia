<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
    .select2-hidden-accessible,
    .hr-select-trigger,
    .hr-select-menu { display: none !important; }
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 34px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 32px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 10px !important;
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
    .select2-dropdown {
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
        padding: 6px !important;
        margin-top: 4px !important;
        overflow: hidden;
    }
    .select2-container--default .select2-search--dropdown { padding: 4px 4px 8px !important; }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #d8e0e8;
        border-radius: 8px;
        padding: 6px 10px;
        font-size: 13px;
        outline: none;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: #0b3d2e; }
    .select2-container--default .select2-results__option {
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
        color: #1e293b;
    }
    body .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable,
    body .select2-container--default .select2-results__option--highlighted[aria-selected],
    body .select2-container--default .select2-results__option--highlighted,
    body .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #ecfdf5 !important;
        color: #0b3d2e !important;
        font-weight: 600;
    }
</style>
<?php
$companyLogo = getCompanyLogo();
$companyName = getCompanyName();
$allocate = $allocate ?? false;
$layouts = [
    'classic' => 'ocean',
    'diagonal' => 'olive',
    'ribbon' => 'crimson',
    'wave' => 'azure',
];
?>
<style id="idc-preview-styles">
    .idc-preview {
        --ink: #172c41;
        --accent: #215980;
        --highlight: #8fb8d6;
        --surface: #fff;
        box-sizing: border-box;
        width: 100%;
        max-width: 224px;
        min-height: 350px;
        padding: 12px 0 0;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        container-type: inline-size;
        display: flex;
        flex-direction: column;
        align-items: center;
        border: 1px solid #cfdae4;
        border-radius: 8px;
        background: var(--surface);
        color: var(--ink);
        font: 11px/1.28 Arial, sans-serif;
        text-align: center;
        print-color-adjust: exact;
        -webkit-print-color-adjust: exact;
    }
    .idc-preview *, .idc-preview *::before, .idc-preview *::after { box-sizing: border-box; }
    .idc-art { position: absolute; z-index: -1; inset: 0; width: 100%; height: 100%; }
    .idc-logo {
        width: min(94px, 74%);
        height: 34px;
        margin: 0 0 13px;
        padding: 4px 7px;
        border-radius: 5px;
        background: #f3f5f7;
        object-fit: contain;
    }
    .idc-avatar {
        display: grid;
        place-items: center;
        width: 70px;
        height: 70px;
        border: 2px solid var(--accent);
        border-radius: 50%;
        overflow: hidden;
        background: #edf2f6;
        color: #33485c;
        font-size: 24px;
        font-weight: 700;
    }
    .idc-avatar img { width: 100%; height: 100%; object-fit: cover; }
    .idc-identity { width: 100%; padding: 7px 11px 4px; }
    .idc-name { font-size: 14px; font-weight: 700; line-height: 1.13; overflow-wrap: anywhere; }
    .idc-role { margin-top: 3px; font-size: 10px; overflow-wrap: anywhere; }
    .idc-details { display: grid; flex: 1; align-content: center; justify-items: center; gap: 6px; width: 100%; padding: 4px 10px 10px; }
    .idc-meta { width: 100%; min-width: 0; max-width: 174px; margin: 0; text-align: left; font-size: 9px; }
    .idc-meta > div { display: grid; grid-template-columns: 54px minmax(0, 1fr); gap: 4px; }
    .idc-meta dt { font-weight: 700; }
    .idc-meta dd { margin: 0; overflow-wrap: anywhere; }
    .idc-qr-frame { display: grid; place-items: center; width: 64px; height: 64px; background: #fff; border-radius: 5px; }
    .idc-qr { display: block; width: 60px; height: 60px; font-size: 8px; color: #172c41; }
    .idc-qr[hidden] { display: none; }
    .idc-qr-demo { display: grid; place-items: center; width: 60px; height: 60px; color: #172c41; opacity: .82; }
    .idc-qr-demo[hidden] { display: none; }
    .idc-footer { width: 100%; margin-top: auto; padding: 8px 9px; font-size: 9px; overflow-wrap: anywhere; }
    .idc-company { display: block; font-size: 10px; }

    .idc-layout-classic { border-color: var(--accent); }
    .idc-layout-classic .idc-qr-frame { border: 1px solid #dce4ec; }
    .idc-layout-classic .idc-footer { border-top: 3px solid var(--highlight); background: var(--accent); color: #fff; }
    .idc-layout-classic .idc-avatar { margin-top: 9px; }
    .idc-layout-classic .idc-name { letter-spacing: .04em; }

    .idc-layout-diagonal { color: #fff; }
    .idc-layout-diagonal .idc-avatar { border-color: var(--accent); box-shadow: 0 0 0 2px var(--highlight); }
    .idc-layout-diagonal .idc-name { letter-spacing: .06em; }
    .idc-layout-diagonal .idc-identity, .idc-layout-diagonal .idc-details, .idc-layout-diagonal .idc-footer { background: var(--accent); }

    .idc-layout-ribbon .idc-avatar { margin-top: 8px; }
    .idc-layout-ribbon .idc-name { color: var(--accent); font-family: Georgia, serif; text-transform: uppercase; }
    .idc-layout-ribbon .idc-footer { padding-bottom: 23px; }

    .idc-layout-wave .idc-avatar { margin-top: 8px; }
    .idc-layout-wave .idc-name { text-transform: uppercase; }
    .idc-layout-wave .idc-identity, .idc-layout-wave .idc-details { background: var(--accent); color: #fff; }
    .idc-layout-wave .idc-identity { margin-top: 4px; border-radius: 48% 48% 0 0 / 10px 10px 0 0; border-top: 2px solid var(--highlight); }
    .idc-layout-wave .idc-footer { border-top: 2px solid var(--highlight); }

    @container (min-width: 192px) {
        .idc-layout-classic .idc-details { grid-template-columns: 64px minmax(0, 1fr); align-items: center; }
        .idc-layout-classic .idc-meta { grid-column: 2; grid-row: 1; }
        .idc-layout-classic .idc-meta > div { grid-template-columns: 49px minmax(0, 1fr); }
        .idc-layout-classic .idc-qr-frame { grid-column: 1; grid-row: 1; }
    }

    .idc-palette-olive { --accent: #303117; --highlight: #bec94c; }
    .idc-palette-crimson { --accent: #9e353c; --highlight: #e2a0a1; }
    .idc-palette-azure { --accent: #204d76; --highlight: #0fa6d2; }
</style>
<style>
    .idc-page { container-type: inline-size; }
    .idc-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 18px;
    }
    .idc-employee { display: grid; gap: 4px; width: min(100%, 250px); }
    .idc-employee label { margin: 0; font-size: .82rem; font-weight: 600; }
    .idc-gallery { display: grid; grid-template-columns: minmax(0, 1fr); gap: 14px; }
    .idc-tile {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 12px;
        min-width: 0;
        padding: 10px;
        border: 1px solid #dee5ec;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 36, 59, .05);
    }
    .idc-tile .idc-preview { flex: 1; }
    .idc-tile.is-selectable .idc-preview {
        cursor: pointer;
        transition: transform .16s ease, box-shadow .16s ease;
    }
    .idc-tile.is-selectable .idc-preview:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(15, 36, 59, .14);
    }
    .idc-tile.is-selected {
        border-color: #0d9488;
        box-shadow: 0 0 0 2px rgba(13, 148, 136, .18);
    }
    .idc-tile-head {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }
    .idc-tile-title { margin: 0; font-size: .86rem; font-weight: 600; }
    .idc-select-chip {
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-size: .72rem;
        font-weight: 600;
        padding: 2px 8px;
        border-radius: 999px;
        cursor: pointer;
    }
    .idc-select-chip:hover { border-color: #0d9488; color: #0f766e; }
    .idc-tile.is-selected .idc-select-chip {
        background: #0d9488;
        border-color: #0d9488;
        color: #fff;
    }
    .idc-demo-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding: 8px 12px;
        margin-bottom: 14px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        background: #f8fafc;
        font-size: .8rem;
        color: #475569;
    }
    .idc-demo-bar[hidden] { display: none; }
    .idc-print { width: 100%; }
    .idc-allocation-filters {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr));
        gap: 12px;
        margin-bottom: 14px;
    }
    .idc-allocation-filters .idc-employee { width: 100%; }
    .idc-gallery[hidden], .idc-tile[hidden] { display: none; }
    .idc-gallery.idc-allocation-preview { grid-template-columns: minmax(0, 260px); }
    @media (max-width: 991.98px) {
        .idc-page {
            padding: 0 0 74px 0 !important;
            overflow-x: clip;
        }
        .idc-toolbar {
            margin-bottom: 10px;
            gap: 8px;
        }
        .idc-allocation-filters {
            gap: 8px;
            margin-bottom: 10px;
        }
        .idc-demo-bar {
            padding: 8px 10px;
            margin-bottom: 10px;
        }
        .idc-gallery {
            gap: 10px;
        }
        .idc-gallery.idc-allocation-preview {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    @container (min-width: 500px) {
        .idc-gallery { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @container (min-width: 780px) {
        .idc-gallery { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    }
</style>

<div class="container-fluid py-3 idc-page">
    <div class="idc-toolbar">
        <h4 class="fw-bold mb-0"><?= $allocate ? 'Allocate ID Card' : 'ID Card Templates' ?></h4>
    <?php if ($allocate) : ?>
    </div>
    <div class="idc-allocation-filters">
        <div class="idc-employee">
            <label for="idc-branch-select">Branch</label>
            <select id="idc-branch-select" class="form-select form-select-sm"></select>
        </div>
        <div class="idc-employee">
            <label for="idc-department-select">Department</label>
            <select id="idc-department-select" class="form-select form-select-sm" disabled></select>
        </div>
    <?php endif; ?>
        <div class="idc-employee">
            <label for="idc-emp-select">Employee</label>
            <select id="idc-emp-select" class="form-select form-select-sm" <?= empty($employees) ? 'disabled' : '' ?>>
                <?php if ($allocate || empty($employees)) : ?>
                    <option value=""><?= empty($employees) ? 'No employees available' : 'Select an employee' ?></option>
                <?php endif; ?>
                <?php foreach ($employees as $e) : ?>
                    <?php
                    $name = trim(($e['firstname'] ?? '') . ' ' . ($e['lastname'] ?? ''));
                    if ($name === '') {
                        $name = $e['username'] ?? ('Employee #' . $e['id']);
                    }
                    $employeeId = trim((string) ($e['employee_id'] ?? ''));
                    ?>
                    <option value="<?= (int) $e['id'] ?>"
                            data-name="<?= esc($name, 'attr') ?>"
                            data-role="<?= esc($e['designation_name'] ?? 'Employee', 'attr') ?>"
                            data-dept="<?= esc($e['department_name'] ?? '-', 'attr') ?>"
                            data-branch="<?= esc($e['branch_name'] ?? '-', 'attr') ?>"
                            data-department-id="<?= (int) ($e['department_id'] ?? 0) ?>"
                            data-branch-id="<?= (int) ($e['branch_id'] ?? 0) ?>"
                            data-employee-id="<?= esc($employeeId, 'attr') ?>"
                            data-phone="<?= esc($e['phone'] ?? '-', 'attr') ?>"
                            data-img="<?= esc(!empty($e['profile_image']) ? base_url('upload/' . rawurlencode($e['profile_image'])) : '', 'attr') ?>">
                        <?= esc($allocate ? $name . ' (' . ($employeeId !== '' ? $employeeId : 'EMP-' . $e['id']) . ')' : $name) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($allocate) : ?>
            <div class="idc-employee">
                <label for="idc-template-select">ID Card Template</label>
                <select id="idc-template-select" class="form-select form-select-sm">
                    <option value="">All Demo Templates</option>
                    <?php for ($number = 1; $number <= count($layouts); $number++) : ?>
                        <option value="idc-tpl-<?= $number ?>">ID Card Template <?= $number ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        <?php endif; ?>
    </div>

    <?php if ($allocate) : ?>
        <div id="idc-demo-bar" class="idc-demo-bar">
            <span id="idc-demo-status">Showing demo templates &mdash; select an employee or click a template to preview &amp; allocate.</span>
            <button type="button" id="idc-show-all-btn" class="btn btn-outline-secondary btn-sm py-0 px-2" hidden>Show All Templates</button>
        </div>
    <?php endif; ?>

    <div id="idc-gallery" class="idc-gallery">
        <?php $template = 0; ?>
        <?php foreach ($layouts as $layout => $palette) : ?>
            <?php $template++; ?>
            <article class="idc-tile<?= $allocate ? ' is-selectable' : '' ?>" data-card-id="idc-tpl-<?= $template ?>" aria-labelledby="idc-title-<?= $template ?>">
                <div class="idc-preview idc-layout-<?= $layout ?> idc-palette-<?= $palette ?>" id="idc-tpl-<?= $template ?>" title="<?= $allocate ? 'Click to select ID Card Template ' . $template : '' ?>">
                    <?php if ($layout === 'diagonal') : ?>
                        <svg class="idc-art" viewBox="0 0 224 350" preserveAspectRatio="none" aria-hidden="true">
                            <path fill="var(--accent)" d="M0 123 224 26V350H0Z" />
                        </svg>
                    <?php elseif ($layout === 'ribbon') : ?>
                        <svg class="idc-art" viewBox="0 0 224 350" preserveAspectRatio="none" aria-hidden="true">
                            <path fill="none" stroke="var(--accent)" stroke-width="3" d="M0 61C95 10 139 69 224 38" />
                            <path fill="none" stroke="var(--highlight)" stroke-width="2" d="M0 69C97 12 142 77 224 45" />
                            <path fill="var(--accent)" d="M0 344C82 307 133 360 224 321V350H0Z" />
                        </svg>
                    <?php elseif ($layout === 'wave') : ?>
                        <svg class="idc-art" viewBox="0 0 224 350" preserveAspectRatio="none" aria-hidden="true">
                            <path fill="var(--highlight)" d="M0 44Q112 112 224 43V58Q112 126 0 59Z" />
                            <path fill="var(--accent)" d="M0 78Q112 142 224 78V93Q112 157 0 94Z" />
                        </svg>
                    <?php endif; ?>
                    <img class="idc-logo" src="<?= esc($companyLogo, 'attr') ?>" onerror="this.onerror=null;this.src='<?= esc(base_url(env('ImagePath') . 'assets/images/fab_logo.png'), 'attr') ?>';" alt="">
                    <div class="idc-avatar js-idc-avatar" aria-hidden="true">D</div>
                    <div class="idc-identity">
                        <div class="idc-name js-idc-name">Demo Employee</div>
                        <div class="idc-role js-idc-role">Software Engineer</div>
                    </div>
                    <div class="idc-details">
                        <dl class="idc-meta">
                            <div><dt>Department</dt><dd class="js-idc-dept">IT Department</dd></div>
                            <div><dt>Branch</dt><dd class="js-idc-branch">Main Branch</dd></div>
                            <div><dt>Phone</dt><dd class="js-idc-phone">+91 98765 43210</dd></div>
                            <div><dt>Employee ID</dt><dd class="js-idc-id">EMP-001</dd></div>
                        </dl>
                        <div class="idc-qr-frame">
                            <div class="idc-qr-demo js-idc-qr-demo" aria-hidden="true" title="Demo QR Preview">
                                <svg viewBox="0 0 24 24" width="46" height="46" fill="currentColor">
                                    <path d="M3 11h8V3H3v8zm2-6h4v4H5V5zM3 21h8v-8H3v8zm2-6h4v4H5v-4zm8-12v8h8V3h-8zm6 6h-4V5h4v4zm-6 4h2v2h-2v-2zm2 2h2v2h-2v-2zm-2 2h2v2h-2v-2zm4 0h2v4h-2v-4zm2-4h2v2h-2v-2zm0 6h2v2h-2v-2zm-4-2h2v2h-2v-2z"/>
                                </svg>
                            </div>
                            <img alt="Employee profile QR code" class="idc-qr js-idc-qr" hidden>
                        </div>
                    </div>
                    <div class="idc-footer">
                        <strong class="idc-company"><?= esc($companyName) ?></strong>
                    </div>
                </div>
                <div class="idc-tile-head">
                    <h5 class="idc-tile-title" id="idc-title-<?= $template ?>">ID Card Template <?= $template ?></h5>
                    <?php if ($allocate) : ?>
                        <button type="button" class="idc-select-chip js-idc-select" data-card="idc-tpl-<?= $template ?>">Select</button>
                    <?php endif; ?>
                </div>
                <button type="button" class="btn btn-primary btn-sm idc-print" data-card="idc-tpl-<?= $template ?>" disabled>
                    <i class="mdi mdi-printer-outline" aria-hidden="true"></i> <?= $allocate ? 'Print ID Card' : 'Print Template ' . $template ?>
                </button>
            </article>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const select = document.getElementById('idc-emp-select');
    const branch = document.getElementById('idc-branch-select');
    const department = document.getElementById('idc-department-select');
    const template = document.getElementById('idc-template-select');
    const gallery = document.getElementById('idc-gallery');
    const demoStatus = document.getElementById('idc-demo-status');
    const showAllBtn = document.getElementById('idc-show-all-btn');
    const profileUrl = <?= json_encode(base_url('employee-qr/'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const demoFields = {
        name: 'Demo Employee',
        role: 'Software Engineer',
        dept: 'IT Department',
        branch: 'Main Branch',
        phone: '+91 98765 43210',
        id: 'EMP-001',
    };

    function updateCards() {
        const employee = select.selectedOptions[0];
        const selectedTpl = template ? template.value : '';
        const hasEmployee = Boolean(!select.disabled && employee && employee.value);

        gallery.hidden = false;
        if (template) {
            gallery.classList.toggle('idc-allocation-preview', Boolean(selectedTpl));
            gallery.querySelectorAll('.idc-tile').forEach(tile => {
                const cardId = tile.dataset.cardId;
                const isSelected = selectedTpl === cardId;
                tile.hidden = Boolean(selectedTpl) && !isSelected;
                tile.classList.toggle('is-selected', isSelected);
                const chip = tile.querySelector('.js-idc-select');
                if (chip) chip.textContent = isSelected ? 'Selected' : 'Select';
            });
            if (showAllBtn) showAllBtn.hidden = !selectedTpl;
        }

        gallery.querySelectorAll('.idc-print').forEach(btn => {
            btn.disabled = !hasEmployee;
            btn.title = hasEmployee ? 'Print this ID card' : 'Select an employee first to print';
        });

        const fields = hasEmployee ? {
            name: employee.dataset.name || 'Employee',
            role: employee.dataset.role || 'Employee',
            dept: employee.dataset.dept || '-',
            branch: employee.dataset.branch || '-',
            phone: employee.dataset.phone || '-',
            id: employee.dataset.employeeId !== '' ? employee.dataset.employeeId : 'EMP-' + employee.value,
        } : demoFields;

        if (demoStatus) {
            if (hasEmployee && selectedTpl) {
                demoStatus.textContent = `Previewing ID card for ${fields.name} (${fields.id}).`;
            } else if (hasEmployee) {
                demoStatus.textContent = `Showing all 4 templates for ${fields.name} — click a template to allocate & print.`;
            } else if (selectedTpl) {
                demoStatus.textContent = 'Demo preview for selected template — select an employee above to populate real details & print.';
            } else {
                demoStatus.textContent = 'Showing demo templates — select an employee or click any template card below to preview & allocate.';
            }
        }

        Object.entries(fields).forEach(([field, value]) => {
            gallery.querySelectorAll('.js-idc-' + field).forEach(el => el.textContent = value);
        });

        if (hasEmployee) {
            const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&qzone=4&data=' + encodeURIComponent(profileUrl + employee.value);
            gallery.querySelectorAll('.js-idc-qr').forEach(image => {
                image.src = qrUrl;
                image.hidden = false;
            });
            gallery.querySelectorAll('.js-idc-qr-demo').forEach(demo => {
                demo.hidden = true;
            });

            const initial = Array.from(fields.name.trim())[0]?.toUpperCase() || 'E';
            gallery.querySelectorAll('.js-idc-avatar').forEach(avatar => {
                avatar.textContent = initial;
                if (!employee.dataset.img) return;

                const image = new Image();
                image.alt = '';
                image.addEventListener('error', () => {
                    if (avatar.contains(image)) avatar.textContent = initial;
                }, { once: true });
                image.src = employee.dataset.img;
                avatar.replaceChildren(image);
            });
        } else {
            gallery.querySelectorAll('.js-idc-qr').forEach(image => {
                image.removeAttribute('src');
                image.hidden = true;
            });
            gallery.querySelectorAll('.js-idc-qr-demo').forEach(demo => {
                demo.hidden = false;
            });
            gallery.querySelectorAll('.js-idc-avatar').forEach(avatar => {
                avatar.textContent = 'D';
            });
        }
    }

    if (branch) {
        const employees = Array.from(select.options).filter(option => option.value);

        function setChoices(control, choices, placeholder) {
            control.replaceChildren(new Option(placeholder, ''), ...choices);
            control.disabled = choices.length === 0;
        }

        function groupChoices(options, id, label, fallback) {
            const groups = new Map(options.map(option => [
                option.dataset[id],
                option.dataset[label] === '-' ? fallback : option.dataset[label],
            ]));
            return Array.from(groups, ([value, name]) => new Option(name, value))
                .sort((a, b) => a.text.localeCompare(b.text));
        }

        function updateEmployees() {
            const currentEmp = select.value;
            const matches = employees.filter(option =>
                (!branch.value || option.dataset.branchId === branch.value) &&
                (!department.value || option.dataset.departmentId === department.value)
            );
            setChoices(select, matches, employees.length ? 'Select an employee' : 'No employees available');
            if (currentEmp && matches.some(o => o.value === currentEmp)) {
                select.value = currentEmp;
            }
            if (typeof select._korviaRefreshSelect === 'function') select._korviaRefreshSelect();
            updateCards();
        }

        function updateDepartments() {
            const currentDept = department.value;
            const matches = branch.value
                ? employees.filter(option => option.dataset.branchId === branch.value)
                : employees;
            setChoices(department, groupChoices(matches, 'departmentId', 'dept', 'Unassigned department'), 'Select a department');
            if (currentDept && matches.some(o => o.dataset.departmentId === currentDept)) {
                department.value = currentDept;
            }
            if (typeof department._korviaRefreshSelect === 'function') department._korviaRefreshSelect();
            updateEmployees();
        }

        setChoices(branch, groupChoices(employees, 'branchId', 'branch', 'Unassigned branch'),
            employees.length ? 'Select a branch' : 'No branches with employees');
        branch.addEventListener('change', updateDepartments);
        department.addEventListener('change', updateEmployees);
        select.addEventListener('change', updateCards);
        template.addEventListener('change', updateCards);

        gallery.querySelectorAll('.idc-tile.is-selectable').forEach(tile => {
            const cardId = tile.dataset.cardId;
            tile.querySelector('.idc-preview')?.addEventListener('click', () => {
                template.value = (template.value === cardId) ? '' : cardId;
                if (typeof template._korviaRefreshSelect === 'function') template._korviaRefreshSelect();
                updateCards();
            });
            tile.querySelector('.js-idc-select')?.addEventListener('click', () => {
                template.value = (template.value === cardId) ? '' : cardId;
                if (typeof template._korviaRefreshSelect === 'function') template._korviaRefreshSelect();
                updateCards();
            });
        });
        if (showAllBtn) {
            showAllBtn.addEventListener('click', () => {
                template.value = '';
                if (typeof template._korviaRefreshSelect === 'function') template._korviaRefreshSelect();
                updateCards();
            });
        }
        updateDepartments();
    } else {
        select.addEventListener('change', updateCards);
    }
    if (typeof window.enhanceKorviaSelect === 'function') {
        window.enhanceKorviaSelect('.idc-page select');
    }
    updateCards();

    document.querySelectorAll('.idc-print').forEach(button => {
        button.addEventListener('click', async () => {
            const printWindow = window.open('', '_blank', 'width=420,height=520');
            if (!printWindow) return;

            const card = document.getElementById(button.dataset.card).cloneNode(true);
            const printDocument = printWindow.document;
            printDocument.open();
            printDocument.write('<!DOCTYPE html><html><head><meta charset="utf-8"><title>Print ID Card</title></head><body></body></html>');
            printDocument.close();
            printDocument.head.append(document.getElementById('idc-preview-styles').cloneNode(true));

            const printLayout = printDocument.createElement('style');
            printLayout.textContent = `
                html, body {
                    margin: 0;
                    padding: 0;
                    height: auto !important;
                    min-height: 0 !important;
                    background: #fff;
                }
                body {
                    padding: 16px;
                    display: flex;
                    justify-content: center;
                    align-items: flex-start;
                }
                .idc-preview {
                    width: 224px;
                    max-width: 224px;
                    height: auto;
                    min-height: 350px;
                    flex: 0 0 auto;
                }
                @media print {
                    html, body {
                        height: auto !important;
                        padding: 0;
                    }
                    body {
                        padding: 8px;
                    }
                    * {
                        -webkit-print-color-adjust: exact;
                        print-color-adjust: exact;
                    }
                }
            `;
            printDocument.head.append(printLayout);
            printDocument.body.append(card);

            const images = Array.from(card.querySelectorAll('img'), image =>
                (!image.hidden && image.getAttribute('src')) ? image.decode() : Promise.resolve()
            );
            await Promise.allSettled(images);
            if (printWindow.closed) return;
            printWindow.focus();
            printWindow.print();
        });
    });

    function initIdcSelect2() {
        if (window.jQuery && $.fn.select2) {
            [
                { id: '#idc-branch-select',     msg: 'No branches found' },
                { id: '#idc-department-select', msg: 'No departments found' },
                { id: '#idc-emp-select',        msg: 'No employees found' },
                { id: '#idc-template-select',   msg: 'No templates found' }
            ].forEach(function (cfg) {
                var $el = $(cfg.id);
                if (!$el.length) return;
                $el.attr('data-korvia-select-init', '1').removeClass('hr-select-native');
                if ($el.parent().hasClass('hr-select-wrap')) {
                    $el.siblings('.hr-select-trigger, .hr-select-menu').remove();
                    $el.unwrap();
                }
                $el.siblings('label').removeAttr('for').off('click.idcSelect2').on('click.idcSelect2', function (e) {
                    e.preventDefault();
                    if (!$el.prop('disabled')) {
                        $el.select2('open');
                    }
                });
                $el.select2({
                    width: '100%',
                    language: { noResults: function () { return cfg.msg; } }
                }).on('select2:select select2:clear', function () {
                    this.dispatchEvent(new Event('change'));
                });
            });
        }
    }
    if (window.jQuery && $.fn.select2) {
        initIdcSelect2();
    } else if (window.jQuery) {
        $.getScript('<?= base_url('assets/vendors/select2/select2.min.js') ?>', initIdcSelect2);
    }
});
</script>
<?= $this->endSection(); ?>
