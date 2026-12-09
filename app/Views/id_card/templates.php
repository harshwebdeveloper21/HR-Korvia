<?= $this->extend('layout'); ?>

<?= $this->section('content'); ?>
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
    .idc-meta dd { margin: 0; overflow-wrap: anywhere; }
    .idc-qr-frame { display: grid; place-items: center; width: 64px; height: 64px; background: #fff; border-radius: 5px; }
    .idc-qr { display: block; width: 60px; height: 60px; font-size: 8px; color: #172c41; }
    .idc-qr[hidden] { display: none; }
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
    .idc-tile-title { width: 100%; margin: 0; font-size: .86rem; font-weight: 600; }
    .idc-print { width: 100%; }
    .idc-allocation-filters {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(min(100%, 180px), 1fr));
        gap: 12px;
        margin-bottom: 18px;
    }
    .idc-allocation-filters .idc-employee { width: 100%; }
    .idc-gallery[hidden], .idc-tile[hidden] { display: none; }
    .idc-gallery.idc-allocation-preview { grid-template-columns: minmax(0, 260px); }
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
                <select id="idc-template-select" class="form-select form-select-sm" disabled>
                    <option value="">Select a template</option>
                    <?php for ($number = 1; $number <= count($layouts); $number++) : ?>
                        <option value="idc-tpl-<?= $number ?>">ID Card Template <?= $number ?></option>
                    <?php endfor; ?>
                </select>
            </div>
        <?php endif; ?>
    </div>

    <div id="idc-gallery" class="idc-gallery<?= $allocate ? ' idc-allocation-preview' : '' ?>" <?= $allocate ? 'hidden' : '' ?>>
        <?php $template = 0; ?>
        <?php foreach ($layouts as $layout => $palette) : ?>
            <?php $template++; ?>
            <article class="idc-tile" aria-labelledby="idc-title-<?= $template ?>">
                <div class="idc-preview idc-layout-<?= $layout ?> idc-palette-<?= $palette ?>" id="idc-tpl-<?= $template ?>">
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
                    <img class="idc-logo" src="<?= esc($companyLogo, 'attr') ?>" alt="">
                    <div class="idc-avatar js-idc-avatar" aria-hidden="true">E</div>
                    <div class="idc-identity">
                        <div class="idc-name js-idc-name">Employee Name</div>
                        <div class="idc-role js-idc-role">Designation</div>
                    </div>
                    <div class="idc-details">
                        <dl class="idc-meta">
                            <div><dt>Department</dt><dd class="js-idc-dept">-</dd></div>
                            <div><dt>Branch</dt><dd class="js-idc-branch">-</dd></div>
                            <div><dt>Phone</dt><dd class="js-idc-phone">-</dd></div>
                            <div><dt>Employee ID</dt><dd class="js-idc-id">-</dd></div>
                        </dl>
                        <div class="idc-qr-frame">
                            <img alt="Employee profile QR code" class="idc-qr js-idc-qr" hidden>
                        </div>
                    </div>
                    <div class="idc-footer">
                        <strong class="idc-company"><?= esc($companyName) ?></strong>
                    </div>
                </div>
                <h5 class="idc-tile-title" id="idc-title-<?= $template ?>">ID Card Template <?= $template ?></h5>
                <button type="button" class="btn btn-primary btn-sm idc-print" data-card="idc-tpl-<?= $template ?>" <?= empty($employees) ? 'disabled' : '' ?>>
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
    const profileUrl = <?= json_encode(base_url('employee-qr/'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

    function updateCards() {
        const employee = select.selectedOptions[0];
        if (template) {
            gallery.hidden = !employee?.value || !template.value;
            gallery.querySelectorAll('.idc-tile').forEach(tile => {
                tile.hidden = tile.querySelector('.idc-preview').id !== template.value;
            });
        }
        if (select.disabled || !employee?.value || gallery.hidden) return;

        const name = employee.dataset.name || 'Employee';
        const fields = {
            name,
            role: employee.dataset.role || 'Employee',
            dept: employee.dataset.dept || '-',
            branch: employee.dataset.branch || '-',
            phone: employee.dataset.phone || '-',
            id: employee.dataset.employeeId !== '' ? employee.dataset.employeeId : 'EMP-' + employee.value,
        };

        const cards = template ? document.getElementById(template.value) : gallery;
        Object.entries(fields).forEach(([field, value]) => {
            cards.querySelectorAll('.js-idc-' + field).forEach(el => el.textContent = value);
        });

        const qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&qzone=4&data=' + encodeURIComponent(profileUrl + employee.value);
        cards.querySelectorAll('.js-idc-qr').forEach(image => {
            image.src = qrUrl;
            image.hidden = false;
        });

        const initial = Array.from(name.trim())[0]?.toUpperCase() || 'E';
        cards.querySelectorAll('.js-idc-avatar').forEach(avatar => {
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
            const matches = department.value ? employees.filter(option =>
                option.dataset.branchId === branch.value && option.dataset.departmentId === department.value
            ) : [];
            setChoices(select, matches, employees.length ? 'Select an employee' : 'No employees available');
            template.value = '';
            template.disabled = true;
            updateCards();
        }

        function updateDepartments() {
            const matches = employees.filter(option => option.dataset.branchId === branch.value);
            setChoices(department, groupChoices(matches, 'departmentId', 'dept', 'Unassigned department'), 'Select a department');
            updateEmployees();
        }

        setChoices(branch, groupChoices(employees, 'branchId', 'branch', 'Unassigned branch'),
            employees.length ? 'Select a branch' : 'No branches with employees');
        branch.addEventListener('change', updateDepartments);
        department.addEventListener('change', updateEmployees);
        select.addEventListener('change', () => {
            template.disabled = !select.value;
            updateCards();
        });
        template.addEventListener('change', updateCards);
        updateDepartments();
    } else {
        select.addEventListener('change', updateCards);
    }
    updateCards();

    document.querySelectorAll('.idc-print').forEach(button => {
        button.addEventListener('click', async () => {
            const printWindow = window.open('', '_blank', 'width=420,height=520');
            if (!printWindow) return;

            const card = document.getElementById(button.dataset.card).cloneNode(true);
            const printDocument = printWindow.document;
            printDocument.title = 'Print ID Card';
            printDocument.head.append(document.getElementById('idc-preview-styles').cloneNode(true));

            const printLayout = printDocument.createElement('style');
            printLayout.textContent = 'body { margin: 0; padding: 16px; display: grid; justify-items: center; } .idc-preview { width: 224px; }';
            printDocument.head.append(printLayout);
            printDocument.body.append(card);

            const images = Array.from(card.querySelectorAll('img'), image => image.decode());
            await Promise.allSettled(images);
            if (printWindow.closed) return;
            printWindow.focus();
            printWindow.print();
        });
    });
});
</script>
<?= $this->endSection(); ?>
