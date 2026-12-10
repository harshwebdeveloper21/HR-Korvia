<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<link rel="stylesheet" href="<?= base_url(env('ImagePath') . 'assets/vendors/select2/select2.min.css'); ?>">
<style>
    @media (min-width: 375px) and (max-width: 667px) {
        .sm-margin {
            margin-top: 8px !important;
        }
    }
    .dept-form-card .input-group {
        flex-wrap: nowrap;
        align-items: stretch;
    }
    .dept-form-card .input-group-prepend .input-group-text {
        height: 44px;
        min-width: 46px;
        justify-content: center;
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .dept-form-card .form-control {
        height: 44px;
    }
    .dept-form-card .input-group > .select2-container {
        flex: 1 1 auto !important;
        width: 1% !important;
        min-width: 0;
    }
    .dept-form-card .select2-container--default .select2-selection--single {
        height: 44px !important;
        border: 1px solid #dee2e6 !important;
        border-left: none !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-top-right-radius: 4px !important;
        border-bottom-right-radius: 4px !important;
        background-color: #fff !important;
        display: flex;
        align-items: center;
        padding: 0 34px 0 12px;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .dept-form-card .select2-container--default.select2-container--open .select2-selection--single,
    .dept-form-card .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: var(--hr-primary, #0b3d2e) !important;
        box-shadow: 0 0 0 2px rgba(11, 61, 46, 0.12);
    }
    .dept-form-card .is-invalid + .select2-container--default .select2-selection--single {
        border-color: #dc3545 !important;
    }
    .dept-form-card .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #1e293b !important;
        font-size: 13.5px;
        line-height: 42px !important;
        padding-left: 0 !important;
        padding-right: 14px !important;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        width: 100%;
    }
    .dept-form-card .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6c757d !important;
    }
    .dept-form-card .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 42px !important;
        right: 8px !important;
        top: 1px !important;
    }
    .dept-form-card .select2-container--default .select2-selection--single .select2-selection__clear {
        margin-right: 8px;
        color: #64748b;
        font-size: 16px;
        font-weight: 700;
        line-height: 42px;
    }
    .dept-select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 8px !important;
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14) !important;
        overflow: hidden;
        margin-top: 3px;
        z-index: 1055 !important;
    }
    .dept-select2-dropdown .select2-search--dropdown {
        padding: 8px !important;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }
    .dept-select2-dropdown .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        padding: 6px 10px !important;
        font-size: 13px !important;
        outline: none !important;
    }
    .dept-select2-dropdown .select2-search__field:focus {
        border-color: var(--hr-primary, #0b3d2e) !important;
    }
    .dept-select2-dropdown .select2-results__options {
        max-height: 250px !important;
        overflow-y: auto !important;
    }
    .dept-select2-dropdown .select2-results__option {
        padding: 8px 12px !important;
        font-size: 13px !important;
        color: #1e293b;
    }
    .dept-select2-dropdown .select2-results__option--highlighted[aria-selected],
    .dept-select2-dropdown .select2-results__option--highlighted.select2-results__option--selectable {
        background-color: var(--hr-primary, #0b3d2e) !important;
        color: #fff !important;
    }
    .dept-select2-dropdown .select2-results__option[aria-selected="true"] {
        background-color: #ecfdf5;
        color: #0b3d2e;
        font-weight: 600;
    }
</style>
<div class="row">
    <div class="col-12 grid-margin">
        <div class="card dept-form-card">
            <div class="card-body">
                <h4 class="card-title">Add Department</h4>
                <form class="form-sample" id="departmentForm">
                     <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrfToken">
                    <input type="hidden" id="id" name="id" /> <!-- For editing -->
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Department Name <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-briefcase fs-5"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="department_name" id="department_name" placeholder="Enter Department Name" required />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                        $curUserRole = $currentUserRole ?? session()->get('role') ?? '';
                        $isAdminOrHr = in_array($curUserRole, ['admin', 'hr']);
                        $isBranchAdminRole = ($curUserRole === 'branch_admin');
                        $userBranchId = $currentUserBranchId ?? session()->get('branch_id') ?? '';
                    ?>
                    <?php if ($isAdminOrHr): ?>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Branch <span class="text-danger">*</span></label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-office-building fs-5"></i></span>
                                        </div>
                                        <select class="form-select form-control" name="branch_id" id="branch_id" required>
                                            <option value="">Select Branch</option>
                                            <?php foreach ($branches ?? [] as $b): ?>
                                                <option value="<?= esc($b['id']) ?>"><?= esc($b['name']) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="text-danger mt-1" id="branch_error"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php elseif ($isBranchAdminRole): ?>
                    <!-- Hidden branch_id auto-filled for branch_admin -->
                    <input type="hidden" name="branch_id" id="branch_id" value="<?= esc($userBranchId) ?>">
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-10">
                            <div class="form-group row">
                                <label class="col-sm-4 col-form-label">Department Manager</label>
                                <div class="col-sm-8">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-account-tie fs-5"></i></span>
                                        </div>
                                        <select class="form-select form-control" name="manager_id" id="manager_id">
                                            <option value="">Select Department Manager (Optional)</option>
                                        </select>
                                    </div>
                                    <small class="text-muted">Assigning a user here will update their role to Department Manager.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="form-group text-end sm-margin">

                        <a href="/departmentview" class="btn hr-btnbg">
                            Back
                        </a>
                        <button type="submit" class="btn hr-btnbg" id="submitBtn">Submit</button>
                    </div>
                </form>
                <div id="responseMessage"></div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script src="<?= base_url(env('ImagePath') . 'assets/vendors/select2/select2.min.js'); ?>"></script>
<script>
$(document).ready(function () {
    const token = localStorage.getItem('token');
    let isEditMode = false;
    let departmentId = null;

    function initDepartmentSelect2() {
        if (!$.fn.select2) return;
        if ($('#branch_id').is('select')) {
            if ($('#branch_id').hasClass('select2-hidden-accessible')) {
                $('#branch_id').select2('destroy');
            }
            $('#branch_id').select2({
                width: '100%',
                placeholder: 'Select Branch',
                dropdownCssClass: 'dept-select2-dropdown'
            });
        }
        if ($('#manager_id').is('select')) {
            if ($('#manager_id').hasClass('select2-hidden-accessible')) {
                $('#manager_id').select2('destroy');
            }
            $('#manager_id').select2({
                width: '100%',
                placeholder: 'Select Department Manager (Optional)',
                allowClear: true,
                dropdownCssClass: 'dept-select2-dropdown'
            });
        }
    }

    initDepartmentSelect2();

    $('#branch_id').on('change', function () {
        if ($(this).val()) {
            $(this).removeClass('is-invalid');
            $('#branch_error').text('');
        }
    });

    $('#departmentForm').on('submit', function (e) {
        e.preventDefault();

        const formData = new FormData(this);
        const csrfTokenName = '<?= csrf_token() ?>';
        const csrfTokenValue = $('#csrfToken').val();
        formData.append(csrfTokenName, csrfTokenValue);

        let isValid = true;
        const departmentName = $('#department_name').val().trim();

        if (departmentName === '') {
            $('#department_name').addClass('is-invalid');
            let errorDiv = $('#department_name').parent().find('.invalid-feedback');
            if (errorDiv.length === 0) {
                errorDiv = $('<div class="invalid-feedback"></div>');
                $('#department_name').parent().append(errorDiv);
            }
            errorDiv.text('Department name is required.');
            isValid = false;
        } else {
            $('#department_name').removeClass('is-invalid');
        }

        if ($('#branch_id').is('select') && !$('#branch_id').val()) {
            $('#branch_id').addClass('is-invalid');
            $('#branch_error').text('Please select a branch.');
            isValid = false;
        } else {
            $('#branch_id').removeClass('is-invalid');
            $('#branch_error').text('');
        }

        if (isValid) {
            const url = isEditMode ? `/api/department/${departmentId}` : '/api/department';
            $('#loader').show();

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                contentType: false,
                processData: false,
                success: function (responseData) {
                    $('#loader').hide();
                    Swal.fire({
                        title: "Success!",
                        text: responseData.message,
                        icon: "success",
                        confirmButtonText: "OK",
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'hr-btnbg'
                        }
                    }).then(() => {
                        window.location.href = "/departmentview";
                    });
                },
                error: function (xhr) {
                    $('#loader').hide();
                    let errorMessage = "An error occurred. Please try again later.";
                    if (xhr.responseJSON) {
                        if (xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON.messages) {
                            errorMessage = Object.values(xhr.responseJSON.messages).join('\n');
                        }
                    }
                    Swal.fire({
                        title: "Error!",
                        text: errorMessage,
                        icon: "error",
                        confirmButtonText: "OK",
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'hr-btnbg'
                        }
                    });
                }
            });
        }
    });

    function loadBranchesDropdown(selectedBranchId = null) {
        if (!$('#branch_id').is('select')) return;
        $.ajax({
            url: '/api/branches/list-all',
            type: 'GET',
            headers: { 'Authorization': `Bearer ${token}` },
            success: function (res) {
                if (res.data) {
                    let options = '<option value="">Select Branch</option>';
                    res.data.forEach(b => {
                        const sel = (selectedBranchId && parseInt(selectedBranchId, 10) === parseInt(b.id, 10)) ? 'selected' : '';
                        options += `<option value="${b.id}" ${sel}>${b.name}${b.code ? ' (' + b.code + ')' : ''}</option>`;
                    });
                    $('#branch_id').html(options);
                    initDepartmentSelect2();
                }
            }
        });
    }

    function loadStaffDropdown(selectedManagerId = null) {
        $.ajax({
            url: '/api/employees?view=active',
            type: 'GET',
            headers: { 'Authorization': `Bearer ${token}` },
            success: function (res) {
                if (res.employees) {
                    let options = '<option value="">Select Department Manager (Optional)</option>';
                    res.employees.forEach(emp => {
                        const name = `${emp.user_info.firstname || ''} ${emp.user_info.lastname || ''}`.trim() || emp.user.email;
                        const empCode = emp.user_info.employee_id ? `[${emp.user_info.employee_id}] ` : '';
                        const sel = (selectedManagerId && parseInt(selectedManagerId, 10) === parseInt(emp.user.id, 10)) ? 'selected' : '';
                        options += `<option value="${emp.user.id}" ${sel}>${empCode}${name} (${emp.user.email})</option>`;
                    });
                    $('#manager_id').html(options);
                    initDepartmentSelect2();
                }
            }
        });
    }

    const params = new URLSearchParams(window.location.search);
    const Id = params.get('id');
    if (Id) {
        fetchDepartmentData(Id);
    } else {
        if ($('#branch_id').is('select')) {
            loadBranchesDropdown();
        }
        loadStaffDropdown();
    }

    function fetchDepartmentData(Id) {
        $.ajax({
            url: `/api/department/${Id}`,
            type: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json'
            },
            success: function (responseData) {
                if (responseData.status === 'success') {
                    const department = responseData.data;
                    $('#department_name').val(department.department_name);
                    $('#submitBtn').text('Update');
                    $('.card-title').text('Edit Department');
                    departmentId = department.id;
                    isEditMode = true;

                    loadBranchesDropdown(department.branch_id);
                    loadStaffDropdown(department.manager_id);
                } else {
                    Swal.fire({
                        title: "Error!",
                        text: "Department not found.",
                        icon: "error",
                        confirmButtonText: "OK",
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'hr-btnbg'
                        }
                    });
                }
            },
            error: function (xhr) {
                console.error('Error fetching department:', xhr);
                Swal.fire({
                    title: "Error!",
                    text: "Error fetching department.",
                    icon: "error",
                    confirmButtonText: "OK",
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'hr-btnbg'
                    }
                });
            }
        });
    }
});
</script>
<?= $this->endSection(); ?>