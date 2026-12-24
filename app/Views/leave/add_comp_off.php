<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<style>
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
        padding-right: 32px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 0.75rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: 14px 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    .aco-card {
        border: 0;
        border-radius: 14px;
        box-shadow: 0 2px 12px rgba(15, 61, 46, 0.08);
    }
    .aco-staff-box {
        border: 1px solid #d9dee3;
        border-radius: 10px;
        max-height: 290px;
        overflow-y: auto;
        padding: 8px 10px;
        background: #ffffff;
    }
    .aco-staff-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 5px 6px;
        border-radius: 7px;
        font-size: 13px;
        cursor: pointer;
        margin-bottom: 0;
    }
    .aco-staff-item:hover {
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.06);
    }
    .swal2-container {
        z-index: 20000 !important;
    }
</style>

<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin">
        <div class="card aco-card">
            <div class="card-body">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 pb-2 border-bottom">
                    <div>
                        <h4 class="fw-bold mb-1 text-dark">
                            <i class="mdi mdi-calendar-plus me-2" style="color: var(--hr-primary-text, #0f3d2e);"></i>Add Comp-Off Leave
                        </h4>
                        <p class="text-muted small mb-0">
                            Credit Comp-Off Leave to one or multiple staff (auto-synced to Leave Balance &amp; Apply Leave).
                        </p>
                    </div>
                    <a href="<?= base_url('comp-off') ?>" class="btn btn-sm btn-light border text-nowrap px-3">
                        <i class="mdi mdi-arrow-left me-1"></i> Back to Monthly Comp-Off
                    </a>
                </div>

                <form id="addCompOffForm" class="row g-4">
                    <?= csrf_field() ?>
                    <!-- Left: Staff Selection -->
                    <div class="col-lg-7">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label fw-semibold mb-0">Select Staff <span class="text-danger">*</span></label>
                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1" id="acoSelectedBadge">0 selected</span>
                        </div>

                        <div class="row g-2 mb-2">
                            <div class="col-sm-4">
                                <select id="acoBranchFilter" class="form-select form-select-sm" <?= !empty($branchLocked) ? 'disabled' : '' ?>>
                                    <?php if (empty($branchLocked)): ?>
                                        <option value="">All Branches</option>
                                    <?php endif; ?>
                                    <?php foreach (($branches ?? []) as $br): ?>
                                        <option value="<?= (int) $br['id'] ?>" <?= ((int) ($selectedBranch ?? 0) === (int) $br['id']) ? 'selected' : '' ?>>
                                            <?= esc($br['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <select id="acoDeptFilter" class="form-select form-select-sm">
                                    <option value="">All Departments</option>
                                    <?php foreach (($departments ?? []) as $d): ?>
                                        <option value="<?= (int) $d['id'] ?>" data-branch="<?= (int) ($d['branch_id'] ?? 0) ?>"><?= esc($d['department_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-sm-4">
                                <input type="text" id="acoStaffSearch" class="form-control form-control-sm" placeholder="Search name or code...">
                            </div>
                        </div>

                        <div class="aco-staff-box">
                            <label class="aco-staff-item fw-semibold border-bottom pb-2 mb-1">
                                <input type="checkbox" id="acoSelectAllStaff">
                                <span>Select All Visible Staff</span>
                            </label>
                            <div id="acoStaffList">
                                <?php foreach (($employees ?? []) as $emp): ?>
                                    <?php
                                        $eCode = trim((string) ($emp['emp_code'] ?? ''));
                                        $eName = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
                                        $dName = trim((string) ($emp['department_name'] ?? ''));
                                        $bName = trim((string) ($emp['branch_name'] ?? ''));
                                    ?>
                                    <label class="aco-staff-item"
                                        data-branch="<?= (int) ($emp['branch_id'] ?? 0) ?>"
                                        data-dept="<?= (int) ($emp['department_id'] ?? 0) ?>"
                                        data-search="<?= esc(strtolower($eCode . ' ' . $eName . ' ' . $dName . ' ' . $bName)) ?>">
                                        <input type="checkbox" class="aco-staff-cb" value="<?= (int) $emp['id'] ?>">
                                        <span class="badge bg-light text-dark border"><?= esc($eCode ?: ('#' . $emp['id'])) ?></span>
                                        <span class="fw-semibold text-dark"><?= esc($eName) ?></span>
                                        <span class="text-muted ms-auto" style="font-size:11.5px;"><?= esc(trim(($bName ? $bName . ' • ' : '') . $dName, ' •')) ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Comp-Off Details -->
                    <div class="col-lg-5">
                        <div class="p-3 rounded border bg-light-subtle h-100 d-flex flex-column justify-content-between">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold small mb-1">Month <span class="text-danger">*</span></label>
                                    <input type="month" class="form-control" id="acoMonth" value="<?= date('Y-m') ?>" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small mb-1">Earned Comp-Off Days <span class="text-danger">*</span></label>
                                    <input type="number" step="0.5" min="0" class="form-control" id="acoEarned" value="1" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label fw-semibold small mb-1">Used Days</label>
                                    <input type="number" step="0.5" min="0" class="form-control" id="acoUsed" value="0">
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small mb-1">Credit Mode</label>
                                    <select class="form-select" id="acoAddMode">
                                        <option value="add" selected>Add (+) to Existing</option>
                                        <option value="set">Set Exact Balance</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label class="form-label fw-semibold small mb-1">Remarks</label>
                                    <textarea class="form-control" id="acoRemarks" rows="2" placeholder="e.g. Worked on Sunday / Holiday duty"></textarea>
                                </div>
                            </div>

                            <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                                <button type="button" id="acoResetBtn" class="btn btn-light border px-3">Reset</button>
                                <button type="submit" id="acoSubmitBtn" class="btn hr-btnbg px-4">
                                    <i class="mdi mdi-content-save me-1"></i> Save Comp-Off Leave
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const token = localStorage.getItem('token') || localStorage.getItem('auth_token') || '';
    const authHeaders = token ? { 'Authorization': 'Bearer ' + token } : {};

    function toast(icon, title) {
        if (window.Swal) {
            Swal.fire({ toast: true, position: 'top-end', icon, title, showConfirmButton: false, timer: 2500, timerProgressBar: true });
        }
    }

    function updateSelectedBadge() {
        const checked = Array.from(document.querySelectorAll('.aco-staff-cb:checked'));
        const badge = document.getElementById('acoSelectedBadge');
        if (!badge) return;
        if (checked.length === 0) {
            badge.textContent = '0 selected';
        } else if (checked.length === 1) {
            const nameEl = checked[0].closest('.aco-staff-item')?.querySelector('.fw-semibold');
            badge.textContent = '1 selected: ' + (nameEl ? nameEl.textContent.trim() : '');
        } else {
            badge.textContent = checked.length + ' selected';
        }
    }

    function filterStaffChecklist() {
        const branchId = document.getElementById('acoBranchFilter')?.value || '';
        const deptSel = document.getElementById('acoDeptFilter');
        if (deptSel) {
            Array.from(deptSel.options).forEach(opt => {
                if (!opt.value) { opt.hidden = false; return; }
                const ob = opt.dataset.branch || '0';
                opt.hidden = (branchId !== '' && ob !== '0' && ob !== branchId);
            });
            if (deptSel.selectedOptions[0] && deptSel.selectedOptions[0].hidden) {
                deptSel.value = '';
            }
        }
        const deptId = deptSel?.value || '';
        const q = (document.getElementById('acoStaffSearch')?.value || '').trim().toLowerCase();

        document.querySelectorAll('#acoStaffList .aco-staff-item').forEach(lbl => {
            const matchBranch = !branchId || lbl.dataset.branch === branchId;
            const matchDept = !deptId || lbl.dataset.dept === deptId;
            const matchQ = !q || (lbl.dataset.search || '').includes(q);
            const show = (matchBranch && matchDept && matchQ);
            lbl.style.display = show ? 'flex' : 'none';
            if (!show) {
                const cb = lbl.querySelector('.aco-staff-cb');
                if (cb) cb.checked = false;
            }
        });
        const selAll = document.getElementById('acoSelectAllStaff');
        if (selAll) selAll.checked = false;
        updateSelectedBadge();
    }

    document.getElementById('acoBranchFilter')?.addEventListener('change', filterStaffChecklist);
    document.getElementById('acoDeptFilter')?.addEventListener('change', filterStaffChecklist);
    document.getElementById('acoStaffSearch')?.addEventListener('input', filterStaffChecklist);
    document.getElementById('acoStaffList')?.addEventListener('change', updateSelectedBadge);
    document.getElementById('acoSelectAllStaff')?.addEventListener('change', function () {
        document.querySelectorAll('#acoStaffList .aco-staff-item').forEach(lbl => {
            if (lbl.style.display !== 'none') {
                const cb = lbl.querySelector('.aco-staff-cb');
                if (cb) cb.checked = this.checked;
            }
        });
        updateSelectedBadge();
    });

    document.getElementById('acoResetBtn')?.addEventListener('click', () => {
        document.getElementById('addCompOffForm')?.reset();
        document.querySelectorAll('.aco-staff-cb').forEach(cb => cb.checked = false);
        const selAll = document.getElementById('acoSelectAllStaff');
        if (selAll) selAll.checked = false;
        if (window.jQuery && $.fn.select2) {
        $('#acoBranchFilter, #acoDeptFilter').each(function () {
            $(this).select2({
                width: '100%',
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
        $('#acoAddMode').select2({
            width: '100%',
            minimumResultsForSearch: Infinity
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });
    }

    filterStaffChecklist();
        updateSelectedBadge();
    });

    document.getElementById('addCompOffForm')?.addEventListener('submit', async function (e) {
        e.preventDefault();
        const empIds = Array.from(document.querySelectorAll('.aco-staff-cb:checked')).map(c => parseInt(c.value, 10));
        if (!empIds.length) {
            toast('warning', 'Please select at least one staff member.');
            return;
        }
        const btn = document.getElementById('acoSubmitBtn');
        btn.disabled = true;
        try {
            const res = await fetch('/api/comp-off/save', {
                method: 'POST',
                headers: { ...authHeaders, 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
                body: JSON.stringify({
                    employee_ids: empIds,
                    month_year: document.getElementById('acoMonth').value,
                    earned_days: document.getElementById('acoEarned').value,
                    used_days: document.getElementById('acoUsed').value,
                    add_mode: document.getElementById('acoAddMode').value,
                    remarks: document.getElementById('acoRemarks').value.trim()
                })
            });
            const json = await res.json();
            if (json.status) {
                if (window.Swal) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Comp-Off Saved',
                        text: json.message || 'Comp-Off leave added successfully.',
                        timer: 1600,
                        showConfirmButton: false
                    });
                }
                window.location.href = '<?= base_url('comp-off') ?>';
            } else {
                const msg = json.messages ? Object.values(json.messages).join(' ') : (json.message || 'Failed to save.');
                toast('error', msg);
            }
        } catch (err) {
            toast('error', 'Request failed while saving Comp-Off.');
        } finally {
            btn.disabled = false;
        }
    });

    if (window.jQuery && $.fn.select2) {
        $('#acoBranchFilter, #acoDeptFilter').each(function () {
            $(this).select2({
                width: '100%',
                language: { noResults: function () { return 'No results found'; } }
            }).on('select2:select select2:clear', function () {
                this.dispatchEvent(new Event('change'));
            });
        });
        $('#acoAddMode').select2({
            width: '100%',
            minimumResultsForSearch: Infinity
        }).on('select2:select', function () {
            this.dispatchEvent(new Event('change'));
        });
    }

    filterStaffChecklist();
});
</script>
<?= $this->endSection() ?>
