<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<style>
    .input-group > .select2-container { flex: 1 1 auto !important; width: 1% !important; min-width: 0; }
    .select2-container--default .select2-selection--single {
        height: 100% !important;
        min-height: 38px;
        border-color: #ced4da !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 12px !important;
        padding-right: 36px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%);
        height: 16px !important;
        width: 16px !important;
        right: 1rem !important;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: 14px 10px !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
    

    @media (max-width: 576px) {
        .leave-sm-emp {
            min-height: 24px;
            display: flex;
            align-items: center;
        }
        .form-label {
            font-size: 14px;
        }
    }
    .al-emp-dropdown {
        position: relative;
        width: 100%;
    }
    .al-emp-trigger {
        width: 100%;
        text-align: left;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #ffffff;
        border: 1px solid #ced4da;
        border-radius: 8px !important;
        min-height: 40px;
        padding: 7px 34px 7px 12px;
        font-size: 14px;
        color: #1f2937;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .al-emp-trigger:focus,
    .al-emp-trigger[aria-expanded="true"] {
        border-color: var(--hr-primary, #0f3d2e);
        box-shadow: 0 0 0 3px rgba(var(--hr-primary-rgb, 15, 61, 46), 0.12);
    }
    .al-emp-trigger.is-placeholder {
        color: #6b7280;
    }
    .al-emp-trigger.is-invalid {
        border-color: #dc3545;
    }
    .al-emp-trigger-inner {
        display: flex;
        align-items: center;
        gap: 9px;
        min-width: 0;
        flex: 1 1 auto;
    }
    .al-emp-trigger-icon {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.10);
        color: var(--hr-primary-text, #0f3d2e);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }
    .al-emp-menu {
        width: 100% !important;
        min-width: 100% !important;
        margin-top: 6px !important;
        padding: 0;
        overflow: hidden;
        border-radius: 12px;
        box-shadow: 0 12px 32px rgba(15, 61, 46, 0.16);
        border: 1px solid #dce5e0;
        background: #ffffff;
        z-index: 1055;
    }
    .al-emp-search-wrap {
        padding: 10px;
        background: #f6f9f7;
        border-bottom: 1px solid #e5ece8;
        position: relative;
    }
    .al-emp-search-icon {
        position: absolute;
        left: 21px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        font-size: 16px;
        pointer-events: none;
    }
    .al-emp-search-input {
        width: 100%;
        height: 36px;
        padding: 0 12px 0 34px;
        border: 1px solid #d5e0da;
        border-radius: 9px;
        background: #ffffff;
        font-size: 13px;
        color: #1f2937;
        outline: none;
    }
    .al-emp-search-input:focus {
        border-color: var(--hr-primary, #0f3d2e);
    }
    .al-emp-list {
        max-height: 240px;
        overflow-y: auto;
        padding: 6px;
    }
    .al-emp-opt {
        display: flex !important;
        align-items: center !important;
        gap: 10px;
        border-radius: 8px !important;
        font-size: 13.5px;
        font-weight: 500;
        padding: 7px 10px !important;
        margin-bottom: 2px;
        color: #1f2937;
        white-space: normal;
        transition: background 0.12s ease;
    }
    .al-emp-opt:hover {
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.07) !important;
        color: var(--hr-primary-text, #0f3d2e) !important;
    }
    .al-emp-opt.active,
    .al-emp-opt:active {
        background: var(--hr-primary, #0f3d2e) !important;
        color: var(--hr-on-primary, #ffffff) !important;
    }
    .al-emp-avatar {
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: rgba(var(--hr-primary-rgb, 15, 61, 46), 0.12);
        color: var(--hr-primary-text, #0f3d2e);
        font-size: 11.5px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .al-emp-opt.active .al-emp-avatar {
        background: rgba(255, 255, 255, 0.22);
        color: #ffffff;
    }
    .al-emp-empty {
        padding: 14px 10px;
        text-align: center;
        font-size: 12.5px;
        color: #6b7280;
    }
    @media (max-width: 767.98px) {
        .al-emp-list {
            max-height: 210px;
        }
    }
</style>
<div class="modal fade" id="addLeaveModal" tabindex="-1" aria-labelledby="addLeaveModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addLeaveModalLabel">Add Leave Type</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="AddLeaveForm">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <div class="mb-3">
                        <label for="address_details" class="form-label">Leave Type</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-calendar fs-5"></i></span>
                            </div>
                            <input type="text" class="form-control" name="leave_type" id="leave_type" placeholder="Enter Leave type" />
                        </div>
                        <small class="text-danger error" id="leaveError"></small>
                    </div>
                    <div class="mb-3">
                        <label for="address_details" class="form-label">Number Of Leaves</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-calendar-range fs-5"></i></span>
                            </div>

                            <input type="number" class="form-control" name="number_of_leaves" id="number_of_leaves" placeholder="Enter Total " />
                        </div>
                    </div>
                    <button class="btn hr-btnbg float-end" id="addsubmitBtn">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row hr-compact-mobile-page">
    <div class="col-12 grid-margin">
        <div class="card border-0 shadow-sm" style="border-radius: 14px;">
            <div class="card-body">
                <h4 class="card-title sm-padding-leave">Add Leave</h4>
                <form class="form-sample" method="POST" id="LeaveForm">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>">
                    <div class="row gy-3">
                        <!-- Employee Name -->
                        <div class="col-md-6">
                            <label class="form-label leave-sm-emp">Employee Name</label>
                            <?php if ($role == 'admin' || $role == 'hr') : ?>
                                <input type="hidden" name="user_id" id="al_user_id" value="">
                                <div class="dropdown al-emp-dropdown">
                                    <button type="button" class="form-select al-emp-trigger is-placeholder" id="alEmpDropdownBtn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                        <span class="al-emp-trigger-inner">
                                            <span class="al-emp-trigger-icon"><i class="mdi mdi-account"></i></span>
                                            <span id="alEmpLabel" class="text-truncate">Select Employee</span>
                                        </span>
                                    </button>
                                    <div class="dropdown-menu al-emp-menu" aria-labelledby="alEmpDropdownBtn">
                                        <div class="al-emp-search-wrap">
                                            <i class="mdi mdi-magnify al-emp-search-icon"></i>
                                            <input type="text" id="alEmpSearch" class="al-emp-search-input" placeholder="Search employee name...">
                                        </div>
                                        <div class="al-emp-list" id="alEmpList">
                                            <?php foreach ($users as $user) : ?>
                                                <?php
                                                    $uName = trim((string) ($user['username'] ?? 'User'));
                                                    $uInit = strtoupper(substr($uName !== '' ? $uName : 'U', 0, 1));
                                                ?>
                                                <button type="button" class="dropdown-item al-emp-opt" data-value="<?= esc($user['id']); ?>" data-label="<?= esc($uName); ?>">
                                                    <span class="al-emp-avatar"><?= esc($uInit); ?></span>
                                                    <span class="flex-grow-1 text-truncate"><?= esc($uName); ?></span>
                                                </button>
                                            <?php endforeach; ?>
                                            <div class="al-emp-empty d-none" id="alEmpEmpty">No matching employees found.</div>
                                        </div>
                                    </div>
                                </div>
                            <?php else : ?>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="mdi mdi-account fs-5"></i></span>
                                    <input type="text" class="form-control" value="<?= esc($users[0]['username']); ?>" readonly>
                                    <input type="hidden" name="user_id" value="<?= esc($users[0]['id']); ?>">
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label leave-sm-emp mb-0">Leave Type</label>

                                <?php if ($role == 'admin' || $role == 'hr') : ?>
                                    <button type="button"
                                        class="btn btn-sm d-flex align-items-center rounded"
                                        style="background-color:#E66136; color:#fff;"
                                        data-bs-toggle="modal"
                                        data-bs-target="#addLeaveModal">
                                        <i class="mdi mdi-plus me-1"></i> Add Leave Type
                                    </button>
                                <?php endif; ?>
                            </div>

                            <div id="leaveGroupNotice" class="alert alert-warning py-2 px-3 mt-2 mb-0 <?= !empty($hasLeaveGroup) ? 'd-none' : '' ?>" style="font-size:13px;">
                                <i class="mdi mdi-alert-circle-outline me-1"></i>
                                <span id="leaveGroupNoticeText">No leave policy assigned. Contact HR.</span>
                            </div>

                            <div class="input-group mt-2">
                                <span class="input-group-text"><i class="mdi mdi-account fs-5"></i></span>
                                <select class="form-select" name="leave_id" id="leaveTypeSelect" <?= empty($hasLeaveGroup) ? 'disabled' : '' ?>>
                                    <option value="" disabled selected>Select Leave Type</option>
                                    <?php foreach ($leaveTypes as $leaveType) : ?>
                                        <?php
                                            $ltId = $leaveType['leave_type_id'] ?? $leaveType['id'];
                                            $rem  = isset($leaveType['remaining_days']) ? (float) $leaveType['remaining_days'] : null;
                                            $used = isset($leaveType['used_days']) ? (float) $leaveType['used_days'] : null;
                                            $remTxt = $rem !== null ? rtrim(rtrim(number_format($rem, 2, '.', ''), '0'), '.') : '';
                                            $usedTxt = $used !== null ? rtrim(rtrim(number_format($used, 2, '.', ''), '0'), '.') : '';
                                            $label = $leaveType['leave_type'];
                                            if ($rem !== null && $used !== null) {
                                                $label .= " ({$remTxt} left • {$usedTxt} used)";
                                            } elseif ($rem !== null) {
                                                $label .= " ({$remTxt} left)";
                                            }
                                        ?>
                                        <option value="<?= esc($ltId); ?>" <?= $rem !== null ? 'data-remaining="' . esc($rem) . '"' : '' ?>>
                                            <?= esc($label); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- Leave Type Used & Unused Comp-Off Summary -->
                            <div id="alLeaveBalanceStrip" class="d-flex flex-wrap gap-2 mt-2 <?= ($role == 'admin' || $role == 'hr') ? 'd-none' : '' ?>" style="font-size: 12px;">
                                <?php if ($role !== 'admin' && $role !== 'hr') : ?>
                                    <?php foreach ($leaveTypes as $leaveType) : ?>
                                        <?php
                                            $rem  = (float) ($leaveType['remaining_days'] ?? 0);
                                            $used = (float) ($leaveType['used_days'] ?? 0);
                                            $alloc = (float) ($leaveType['allocated_days'] ?? 0);
                                            $fmt = static fn($n) => rtrim(rtrim(number_format((float)$n, 2, '.', ''), '0'), '.');
                                        ?>
                                        <span class="badge bg-light text-dark border px-2 py-1">
                                            <?= esc($leaveType['leave_type']) ?>:
                                            <strong class="text-success"><?= $fmt($rem) ?> left</strong> &bull; <?= $fmt($used) ?> used / <?= $fmt($alloc) ?>
                                        </span>
                                    <?php endforeach; ?>
                                    <?php
                                        $coEarned = (float) ($compOffSummary['earned'] ?? 0);
                                        $coUsed   = (float) ($compOffSummary['used'] ?? 0);
                                        $coRem    = (float) ($compOffSummary['remaining'] ?? 0);
                                        $fmtCo = static fn($n) => rtrim(rtrim(number_format((float)$n, 2, '.', ''), '0'), '.');
                                    ?>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                                        Comp-Off: <strong><?= $fmtCo($coRem) ?> unused</strong> (<?= $fmtCo($coUsed) ?> used / <?= $fmtCo($coEarned) ?> earned)
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Reason -->
                        <div class="col-md-6">
                            <label class="form-label leave-sm-emp">Reason</label>
                            <textarea class="form-control" name="reason" placeholder="Enter Reason" rows="4"></textarea>
                        </div>

                        <!-- Leave Duration -->
                        <div class="col-md-6">
                            <label class="form-label leave-sm-emp">Duration</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="mdi mdi-clock-outline fs-5"></i></span>
                                <select class="form-select" name="leave_duration" id="leave_duration">
                                    <option value="full_day" selected>Full Day</option>
                                    <option value="half_day">Half Day</option>
                                </select>
                            </div>
                        </div>

                        <!-- Half Day Type -->
                        <div class="col-md-6 d-none" id="half_day_type_container">
                            <label class="form-label leave-sm-emp">Half Day Type</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="mdi mdi-clock-fast fs-5"></i></span>
                                <select class="form-select" name="half_day_type" id="half_day_type">
                                    <option value="first_half">First Half</option>
                                    <option value="second_half">Second Half</option>
                                </select>
                            </div>
                        </div>

                        <!-- No. of Days -->
                        <div class="col-md-6">
                            <label class="form-label leave-sm-emp">No. of Days</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="mdi mdi-calendar-range fs-5"></i></span>
                                <input type="number" class="form-control" name="no_of_day" id="no_of_day" placeholder="Enter Number of Days" step="0.5" />
                            </div>
                        </div>

                        <!-- Start Date -->
                        <div class="col-md-6">
                            <label class="form-label leave-sm-emp">Start Date</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="mdi mdi-calendar fs-5"></i></span>
                                <input type="date" class="form-control" name="start_date" id="start_date" />
                            </div>
                        </div>

                        <!-- End Date -->
                        <div class="col-md-6">
                            <label class="form-label leave-sm-emp">End Date</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="mdi mdi-calendar fs-5"></i></span>
                                <input type="date" class="form-control" name="end_date" id="end_date" />
                            </div>
                        </div>
                        <?php if ($role == 'admin' || $role == 'hr') : ?>
                            <div class="col-md-6">
                                <label class="form-label leave-sm-emp">Status</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="mdi mdi-check-circle fs-5"></i></span>
                                    <select class="form-select" name="status" id="status">
                                        <option value="" disabled selected>Select Status</option>
                                        <option value="Pending">Pending</option>
                                        <option value="approved">approved</option>
                                        <option value="rejected">rejected</option>
                                    </select>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Buttons -->
                    <div class="mt-4 text-end">
                        <a href="<?= base_url('leaveview') ?>" class="btn hr-btnbg interviewsmbtn me-2">Back</a>
                        <button type="submit" class="btn hr-btnbg interviewsmbtn">Submit</button>
                    </div>

                    <div id="responseMessage" class="mt-2"></div>
                </form>

            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const now = new Date();
        const today = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}-${String(now.getDate()).padStart(2, '0')}`;
        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');
        const leaveDuration = document.getElementById('leave_duration');
        const halfDayTypeContainer = document.getElementById('half_day_type_container');
        const noOfDaysInput = document.getElementById('no_of_day');

        startDateInput.setAttribute("min", today);

        (function prefillFromQuery() {
            const params = new URLSearchParams(window.location.search);
            const qDate = params.get('date');
            const qDur = params.get('duration');
            if (qDate && /^\d{4}-\d{2}-\d{2}$/.test(qDate)) {
                if (qDate < today) {
                    startDateInput.setAttribute("min", qDate);
                }
                startDateInput.value = qDate;
                endDateInput.value = qDate;
            }
            if (qDur === 'half_day') {
                leaveDuration.value = 'half_day';
                halfDayTypeContainer.classList.remove('d-none');
                noOfDaysInput.value = '0.5';
                if (window.jQuery && $.fn.select2) {
                    $(leaveDuration).trigger('change.select2');
                }
            }
        })();

        function calcInclusiveDays(sVal, eVal) {
            if (!sVal || !eVal) return null;
            const [sy, sm, sd] = sVal.split('-').map(Number);
            const [ey, em, ed] = eVal.split('-').map(Number);
            const sUtc = Date.UTC(sy, sm - 1, sd);
            const eUtc = Date.UTC(ey, em - 1, ed);
            if (isNaN(sUtc) || isNaN(eUtc) || eUtc < sUtc) return null;
            return Math.round((eUtc - sUtc) / 86400000) + 1;
        }

        function clearFieldValidation(el) {
            if (!el) return;
            el.classList.remove('is-invalid');
            const name = el.getAttribute('name') || '';
            const col = el.closest('.col-md-6, .col-12, .mb-3') || el.parentElement;
            if (col && name) {
                col.querySelectorAll(`.invalid-feedback[data-for="${name}"]`).forEach(n => n.remove());
            }
        }

        function syncDaysFromDates() {
            if (leaveDuration.value === 'half_day') {
                noOfDaysInput.value = '0.5';
                if (startDateInput.value) {
                    endDateInput.value = startDateInput.value;
                    clearFieldValidation(endDateInput);
                }
                clearFieldValidation(noOfDaysInput);
                return;
            }
            if (startDateInput.value && (!endDateInput.value || endDateInput.value < startDateInput.value)) {
                endDateInput.value = startDateInput.value;
                clearFieldValidation(endDateInput);
            }
            const days = calcInclusiveDays(startDateInput.value, endDateInput.value);
            if (days !== null) {
                noOfDaysInput.value = String(days);
                clearFieldValidation(noOfDaysInput);
            }
        }

        leaveDuration.addEventListener('change', function() {
            if (this.value === 'half_day') {
                halfDayTypeContainer.classList.remove('d-none');
                noOfDaysInput.value = '0.5';
                noOfDaysInput.setAttribute('readonly', 'true');
                if (startDateInput.value) {
                    endDateInput.value = startDateInput.value;
                }
                endDateInput.setAttribute('readonly', 'true');
                clearFieldValidation(endDateInput);
                clearFieldValidation(noOfDaysInput);
            } else {
                halfDayTypeContainer.classList.add('d-none');
                noOfDaysInput.removeAttribute('readonly');
                endDateInput.removeAttribute('readonly');
                syncDaysFromDates();
            }
        });

        startDateInput.addEventListener('change', function() {
            endDateInput.min = this.value || '';
            clearFieldValidation(startDateInput);
            syncDaysFromDates();
        });

        endDateInput.addEventListener('change', function() {
            clearFieldValidation(endDateInput);
            if (leaveDuration.value === 'half_day') {
                this.value = startDateInput.value;
                noOfDaysInput.value = '0.5';
                return;
            }
            const days = calcInclusiveDays(startDateInput.value, this.value);
            if (days !== null) {
                noOfDaysInput.value = String(days);
                clearFieldValidation(noOfDaysInput);
            }
        });
    });
    $(document).ready(function () {
    const token = localStorage.getItem('token'); // JWT token
    const form = document.querySelector('#LeaveForm');

    function showLeaveFieldError(fieldElement, message) {
        if (!fieldElement) return;
        fieldElement.classList.add('is-invalid');
        const fieldName = fieldElement.getAttribute('name') || '';
        if (fieldName === 'user_id') {
            document.getElementById('alEmpDropdownBtn')?.classList.add('is-invalid');
        }
        const anchor = (fieldName === 'user_id' ? document.getElementById('alEmpDropdown') : null)
            || fieldElement.closest('.input-group')
            || fieldElement;
        const container = anchor.parentElement;
        const existing = container ? container.querySelector(`.invalid-feedback[data-for="${fieldName}"]`) : null;
        if (existing) {
            existing.innerText = message;
            return;
        }
        const errorDiv = document.createElement('div');
        errorDiv.classList.add('invalid-feedback', 'd-block');
        errorDiv.setAttribute('data-for', fieldName);
        errorDiv.innerText = message;
        anchor.insertAdjacentElement('afterend', errorDiv);
    }

    form.querySelectorAll('input, select, textarea').forEach(el => {
        const evt = (el.tagName === 'SELECT' || el.type === 'date' || el.type === 'hidden') ? 'change' : 'input';
        el.addEventListener(evt, function () {
            this.classList.remove('is-invalid');
            const fname = this.getAttribute('name') || '';
            const col = this.closest('.col-md-6, .col-12, .mb-3') || this.parentElement;
            if (col && fname) {
                col.querySelectorAll(`.invalid-feedback[data-for="${fname}"]`).forEach(n => n.remove());
            }
        });
    });

    form.addEventListener('submit', function (e) {
        e.preventDefault(); // Prevent default submission

        const formData = new FormData(form);
        $('form .is-invalid').removeClass('is-invalid');
        $('form .invalid-feedback').remove();

        let hasError = false;

        const requiredFields = [
            'user_id',
            'leave_id',
            'reason',
            'no_of_day',
            'start_date',
            'end_date',
        ];

        // If user is admin or HR, validate status too
        const role = "<?= $role ?>";
        if (role === 'admin' || role === 'hr') {
            requiredFields.push('status');
        }

        requiredFields.forEach((field) => {
            const fieldElement = document.querySelector(`[name="${field}"]`);
            if (fieldElement) {
                const value = fieldElement.value.trim();
                if (!value) {
                    hasError = true;
                    showLeaveFieldError(fieldElement, 'This field is required.');
                }
            }
        });

        const sEl = document.getElementById('start_date');
        const eEl = document.getElementById('end_date');
        const dEl = document.getElementById('no_of_day');
        if (sEl && eEl && sEl.value && eEl.value && eEl.value < sEl.value) {
            hasError = true;
            showLeaveFieldError(eEl, 'End date cannot be earlier than start date.');
        }
        if (dEl && dEl.value.trim() !== '' && (isNaN(parseFloat(dEl.value)) || parseFloat(dEl.value) <= 0)) {
            hasError = true;
            showLeaveFieldError(dEl, 'No. of days must be greater than 0.');
        }

        if (hasError) {
            return; // Stop submission if validation fails
        }

        const ltSelect = document.getElementById('leaveTypeSelect');
        const selectedOpt = ltSelect ? ltSelect.options[ltSelect.selectedIndex] : null;
        if (selectedOpt && selectedOpt.dataset.remaining !== undefined) {
            const remDays = parseFloat(selectedOpt.dataset.remaining);
            const reqDays = parseFloat((document.querySelector('[name="no_of_day"]') || {}).value || '0');
            if (!isNaN(remDays) && reqDays > remDays) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Insufficient Leave Balance',
                    text: 'You only have ' + remDays + ' day(s) remaining for this leave type.',
                    confirmButtonColor: '#0f3d2e'
                });
                return;
            }
        }

        const data = {};
        formData.forEach((value, key) => {
            data[key] = value;
        });

        // Append CSRF token
        data['<?= csrf_token() ?>'] = '<?= csrf_hash() ?>';

        // Send POST request
        fetch('/api/leave', {
            method: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(data),
        })
            .then(async (response) => {
                const responseData = await response.json();
                if (!response.ok) {
                    if (response.status === 400 && responseData.errors) {
                        // Server-side validation error handling
                        Object.entries(responseData.errors).forEach(([field, errorMsg]) => {
                            const inputField = document.querySelector(`[name="${field}"]`);
                            if (inputField) {
                                showLeaveFieldError(inputField, errorMsg);
                            }
                        });
                        throw new Error('Validation failed');
                    }
                    throw new Error(responseData.message || `HTTP error! Status: ${response.status}`);
                }
                return responseData;
            })
            .then((responseData) => {
                if (responseData.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: responseData.message,
                        timer: 2000,
                        showConfirmButton: false,
                    }).then(() => {
                        window.location.href = "/leaveview";
                    });

                    form.reset();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: responseData.message,
                    });
                }
            })
            .catch((error) => {
                console.error('Error submitting leave record:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'An error occurred. Please try again later.',
                });
            });
    });
});


    $(document).ready(function() {
        $("#AddLeaveForm").submit(function(e) {
            e.preventDefault(); // Prevent default form submission
            $(".error").html(""); // Clear previous validation errors

            // var formData = $(this).serialize(); // Serialize form data
            const form = $(this);
            const formData = form.serializeArray();

            // Add CSRF token manually
            formData.push({
                name: '<?= csrf_token() ?>',
                value: '<?= csrf_hash() ?>'
            });
            $('#loader').show();

            $.ajax({
                url: "<?= base_url('api/leavetype/add'); ?>", // API route to handle insertion
                type: "POST",
                data: formData,
                dataType: "json",
                success: function(response) {
                    $('#loader').hide();

                    if (response.success) {
                        // Append new leave type to the dropdown inside the modal
                        $("#leave_id").append(
                            `<option value="${response.leave_type.leave_id}" selected>
                            ${response.leave_type.leave_type}
                        </option>`
                        );

                        // Append new leave type to the main dropdown (outside modal)
                        $("select[name='leave_id']").append(
                            `<option value="${response.leave_type.id}" selected>
                            ${response.leave_type.leave_type}
                        </option>`
                        );

                        // Show success message
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: "Leave Type added successfully!",
                            timer: 2000,
                            showConfirmButton: false,

                        });

                        // Reset form and close modal
                        $("#AddLeaveForm")[0].reset();
                        $("#addLeaveModal").modal("hide");
                    } else {
                        // Display validation errors below input fields
                        if (response.errors) {
                            if (response.errors.leave_type) {
                                $("#leaveError").html(response.errors.leave_type);
                            }
                        } else {
                            Swal.fire({
                                icon: "error",
                                title: "Error",
                                text: response.message,

                            });
                        }
                    }
                },
                error: function(xhr, status, error) {
                    $('#loader').hide();

                    console.error("AJAX Error: " + error);
                }
            });
        });

        // Dynamic Leave Group leave types + searchable Employee dropdown for Admin/HR
        function fmtLeaveNum(n) {
            const v = parseFloat(n ?? 0) || 0;
            return Number.isInteger(v) ? String(v) : v.toFixed(2).replace(/\.?0+$/, '');
        }
        function escHtml(v) {
            return String(v ?? '').replace(/[&<>"']/g, s => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[s]));
        }

        function loadLeaveTypesForEmployee(empId) {
            const ltSelect = document.getElementById('leaveTypeSelect');
            const noticeEl = document.getElementById('leaveGroupNotice');
            const stripEl  = document.getElementById('alLeaveBalanceStrip');
            if (!empId || !ltSelect) return;

            const token = localStorage.getItem('token') || '';
            fetch('/api/employee/leave-types?employee_id=' + encodeURIComponent(empId), {
                headers: token ? { 'Authorization': 'Bearer ' + token } : {},
                credentials: 'same-origin'
            })
            .then(r => r.json())
            .then(res => {
                ltSelect.innerHTML = '<option value="" disabled selected>Select Leave Type</option>';
                const items = Array.isArray(res?.leave_types) ? res.leave_types : [];
                const co = res?.comp_off || { earned: 0, used: 0, remaining: 0 };

                if (stripEl) {
                    const badges = items.map(lt => {
                        const rem = fmtLeaveNum(lt.remaining_days);
                        const used = fmtLeaveNum(lt.used_days);
                        const alloc = fmtLeaveNum(lt.allocated_days);
                        return `<span class="badge bg-light text-dark border px-2 py-1">${escHtml(lt.leave_type)}: <strong class="text-success">${rem} left</strong> &bull; ${used} used / ${alloc}</span>`;
                    });
                    const hasCompInItems = items.some(lt => String(lt.leave_type || '').toLowerCase().includes('comp'));
                    if (!hasCompInItems) {
                        badges.push(`<span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Comp-Off: <strong>${fmtLeaveNum(co.remaining)} unused</strong> (${fmtLeaveNum(co.used)} used / ${fmtLeaveNum(co.earned)} earned)</span>`);
                    }
                    stripEl.innerHTML = badges.join('');
                    stripEl.classList.remove('d-none');
                }

                if (!res || !res.has_group) {
                    ltSelect.disabled = true;
                    if (noticeEl) noticeEl.classList.remove('d-none');
                    return;
                }
                if (noticeEl) noticeEl.classList.add('d-none');
                ltSelect.disabled = false;
                items.forEach(lt => {
                    const opt = document.createElement('option');
                    const remText = fmtLeaveNum(lt.remaining_days);
                    const usedText = fmtLeaveNum(lt.used_days);
                    opt.value = lt.leave_type_id || lt.id;
                    opt.dataset.remaining = parseFloat(lt.remaining_days ?? 0);
                    opt.textContent = `${lt.leave_type} (${remText} left • ${usedText} used)`;
                    ltSelect.appendChild(opt);
                });
            })
            .catch(console.error);
        }

        const empBtn = document.getElementById('alEmpDropdownBtn');
        const empSearch = document.getElementById('alEmpSearch');
        const empHidden = document.getElementById('al_user_id');
        const empLabel = document.getElementById('alEmpLabel');

        if (empBtn && empSearch && empHidden && empLabel) {
            const empEmpty = document.getElementById('alEmpEmpty');
            empBtn.addEventListener('shown.bs.dropdown', function () {
                empSearch.value = '';
                document.querySelectorAll('#alEmpList .al-emp-opt').forEach(o => o.style.display = '');
                if (empEmpty) empEmpty.classList.add('d-none');
                setTimeout(() => empSearch.focus(), 50);
            });

            empSearch.addEventListener('input', function () {
                const q = this.value.trim().toLowerCase();
                let visibleCount = 0;
                document.querySelectorAll('#alEmpList .al-emp-opt').forEach(opt => {
                    const txt = (opt.dataset.label || opt.textContent || '').toLowerCase();
                    const match = (!q || txt.includes(q));
                    opt.style.display = match ? '' : 'none';
                    if (match) visibleCount++;
                });
                if (empEmpty) empEmpty.classList.toggle('d-none', visibleCount > 0);
            });

            document.getElementById('alEmpList')?.addEventListener('click', function (e) {
                const opt = e.target.closest('.al-emp-opt');
                if (!opt) return;
                const val = opt.dataset.value || '';
                const lbl = opt.dataset.label || 'Select Employee';
                empHidden.value = val;
                empHidden.classList.remove('is-invalid');
                empLabel.textContent = lbl;
                empBtn.classList.remove('is-placeholder', 'is-invalid');
                empHidden.closest('.col-md-6, .col-12, .mb-3')?.querySelectorAll('.invalid-feedback[data-for="user_id"]').forEach(n => n.remove());
                document.querySelectorAll('#alEmpList .al-emp-opt').forEach(o => o.classList.remove('active'));
                opt.classList.add('active');
                if (window.bootstrap && bootstrap.Dropdown) {
                    bootstrap.Dropdown.getOrCreateInstance(empBtn).hide();
                }
                loadLeaveTypesForEmployee(val);
            });
        }

        if (window.jQuery && $.fn.select2) {
            $('#leaveTypeSelect, #leave_duration, #status').each(function () {
                $(this).select2({
                    width: '100%',
                    minimumResultsForSearch: Infinity
                }).on('select2:select', function () {
                    this.dispatchEvent(new Event('change'));
                });
            });
        }
    });
</script>

<?= $this->endSection(); ?>