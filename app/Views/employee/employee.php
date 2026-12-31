<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
    .input-group > .select2-container { flex: 1 1 auto !important; width: 1% !important; min-width: 0; }
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 100% !important;
        min-height: 38px;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .input-group > .select2-container--default .select2-selection--single {
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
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
    .select2-dropdown {
        border-radius: 12px !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
        padding: 6px !important;
        margin-top: 4px !important;
        overflow: hidden;
    }
    .select2-container--default .select2-search--dropdown {
        padding: 4px 4px 8px !important;
    }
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
    .select2-container--default .select2-results__option--highlighted[aria-selected],
    .select2-container--default .select2-results__option--highlighted,
    .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #ecfdf5 !important;
        color: #0b3d2e !important;
        font-weight: 600;
    }
</style>
<link rel="stylesheet" href="<?= base_url(
    env("ImagePath") . "assets/css/multistepform.css",
) ?>">
<style>
    @media (max-width: 767px) {

        .iconfontsize {
            font-size: 11px !important;
        }

        .cart-sm-title {
            font-size: 12px !important;
            margin-bottom: 5px !important;
        }

        .dataTables_length {
            margin-left: 1rem !important;
            margin-bottom: .5rem !important;
            font-size: 12px !important;
            float: left !important;
        }

        .dataTables_filter {
            font-size: 12px !important;
            float: left !important;
            /* margin-left: -5rem !important;  */
        }

        .interviewsmbtn {
            font-size: 12px !important;
            padding: 8px !important;
            margin-top: 10px !important;
        }
    }
</style>
<div class="modal fade" id="addStateModal" tabindex="-1" aria-labelledby="addStateModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addStateModalLabel">Add Country</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="stateForm">
                    <div class="mb-3">
                        <label for="country_name" class="form-label">State Name</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-earth fs-5"></i></span>
                            </div>
                            <input type="text" id="state_name" name="state_name" class="form-control"
                                placeholder="Enter State Name" />
                        </div>
                        <div id="state_name_error" class="invalid-feedback d-block mt-1 text-danger"></div>
                    </div>

                    <button type="submit" class="btn hr-btnbg float-end" id="submitState">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- city modal -->
<div class="modal fade" id="addCityModal" tabindex="-1" aria-labelledby="addCityModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCityModalLabel">Add City</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="cityForm">
                    <div class="mb-3">
                        <label for="city_name" class="form-label">City Name</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-city fs-5"></i></span>
                            </div>
                            <input type="text" class="form-control" name="city_name" id="city_name"
                                placeholder="Enter city Name" />

                        </div>
                        <div id="city_name_error" class="invalid-feedback d-block text-danger mt-1"></div>
                    </div>
                    <div class="mb-3">
                        <label for="address_details" class="form-label">Country Name</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-earth fs-5"></i></span>
                            </div>
                            <select class="form-select" name="country_id" id="countries_id_modal">
                                <option value="">Select your country</option>
                                <?php foreach ($countries as $country): ?>
                                    <option value="<?= $country["id"] ?>"><?= $country["country_name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div id="country_id_error" class="invalid-feedback d-block text-danger mt-1"></div>
                    </div>

                    <button type="submit" class="btn hr-btnbg float-end">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- country modal -->
<div class="modal fade" id="addCountryModal" tabindex="-1" aria-labelledby="addCountryModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addCountryModalLabel">Add Country</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="countryForm">
                    <div class="mb-3">
                        <label for="country_name" class="form-label">Country Name</label>

                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-earth fs-5"></i></span>
                            </div>
                            <input type="text" id="country_name" name="country_name" class="form-control"
                                placeholder="Enter Country Name" />
                        </div>
                        <div id="country_name_error" class="invalid-feedback d-block text-danger mt-1"></div>
                    </div>

                    <button type="submit" class="btn hr-btnbg float-end" id="submitContry">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- designation -->
<div class="modal fade" id="addDesignationModal" tabindex="-1" aria-labelledby="addDesignationModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addDesignationModalLabel">Add Designation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="designationForm">
                    <div class="mb-3">

                        <label for="address_details" class="form-label">Department Name</label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-domain fs-5"></i></span>
                            </div>
                            <select class="form-select" name="department_id" id="department_id_modal">
                                <option value="">Select Department</option>
                                <?php foreach ($departments as $department): ?>
                                    <option value="<?= $department["id"] ?>"><?= $department["department_name"] ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div id="departmentError" class="text-danger mt-1"></div>
                    </div>
                    <div class="mb-3">
                        <label for="address_details" class="form-label">Designation Name</label>
                        <div class="input-group">

                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-calendar fs-5"></i></span>
                            </div>
                            <input type="text" class="form-control" name="designation_name" id="designation_name"
                                placeholder="Enter Designation Name" />

                        </div>
                        <div id="designationError" class="text-danger mt-1"></div>
                    </div>

                    <button type="submit" class="btn hr-btnbg float-end">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- departement -->

<div class="modal fade" id="adddepartementModal" tabindex="-1" aria-labelledby="adddepartementModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="adddepartementModalLabel">Add Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="departmentForm">
                    <?php
                        $curUserRole = $currentUserRole ?? session()->get('role') ?? 'employee';
                        $isAdminOrHr = in_array($curUserRole, ['admin', 'hr']);
                        $isBranchAdminRole = ($curUserRole === 'branch_admin');
                        $userBranchId = $currentUserBranchId ?? session()->get('branch_id') ?? '';
                    ?>

                    <?php if ($isAdminOrHr): ?>
                    <!-- Branch selector for Admin / HR -->
                    <div class="mb-3">
                        <label class="form-label">Branch <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-office-building fs-5"></i></span>
                            </div>
                            <select class="form-select" name="branch_id" id="dept_modal_branch_id">
                                <option value="">Select Branch</option>
                                <?php foreach ($branches as $branch): ?>
                                    <option value="<?= $branch['id'] ?>"><?= esc($branch['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="text-danger mt-1" id="dept_branch_error"></div>
                    </div>
                    <?php elseif ($isBranchAdminRole): ?>
                    <!-- Hidden branch_id for branch manager -->
                    <input type="hidden" name="branch_id" id="dept_modal_branch_id" value="<?= esc($userBranchId) ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label for="department_name" class="form-label">Department Name <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="mdi mdi-briefcase fs-5"></i></span>
                            </div>
                            <input type="text" class="form-control" name="department_name" id="department_name"
                                placeholder="Enter Department Name" />
                        </div>
                        <div class="text-danger mt-1" id="department_name_error"></div>
                    </div>

                    <button type="submit" class="btn hr-btnbg float-end">Submit</button>
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">

                <div class="d-md-flex justify-content-between align-items-center mb-3">
                    <h4 class="card-title">Add Employee</h4>
                    <div class="d-flex">
                        <a href="<?= base_url(
                            "/empview",
                        ) ?>" class="btn hr-btnbg">
                            <i class="mdi mdi-list iconfontsize"></i> All Employee
                        </a>
                    </div>
                </div>
                <style>
                    #multistepForm .form-step {
                        display: block !important;
                        margin-top: 0;
                        padding: 18px 0 6px;
                        border-top: 1px solid #eef0f4;
                    }
                    #multistepForm .form-step:first-of-type {
                        border-top: none;
                        padding-top: 6px;
                    }
                    #multistepForm .form-step > h5 {
                        display: flex;
                        align-items: center;
                        gap: 8px;
                        font-size: 15px;
                        font-weight: 600;
                        color: var(--hr-primary-text, #e66136);
                        margin-bottom: 16px;
                    }
                    #multistepForm .form-step > h5::before {
                        content: "";
                        width: 4px;
                        height: 18px;
                        border-radius: 4px;
                        background: var(--hr-primary, #e66136);
                    }
                    /* Compact spacing to reduce scrolling */
                    #multistepForm .form-step {
                        padding: 12px 0 2px;
                    }
                    #multistepForm .form-step > h5 {
                        margin-bottom: 10px;
                    }
                    #multistepForm .form-group {
                        margin-bottom: 12px !important;
                    }
                    #multistepForm .form-group > label,
                    #multistepForm label.form-label {
                        font-size: 12.5px;
                        margin-bottom: 4px !important;
                        font-weight: 500;
                    }
                    #multistepForm .input-group > .form-control,
                    #multistepForm .input-group > .form-select,
                    #multistepForm .input-group-text {
                        min-height: 38px;
                        height: 38px;
                        padding-top: 6px;
                        padding-bottom: 6px;
                        font-size: 13px;
                    }
                    #multistepForm .input-group > textarea.form-control {
                        height: auto;
                        min-height: 62px;
                        resize: vertical;
                    }
                    #multistepForm .error:empty {
                        display: none;
                    }

                    /* Each section is split into many 2-field rows; flatten them so fields flow into one grid. */
                    #multistepForm .form-step {
                        --bs-gutter-x: 1.5rem;
                        display: flex !important;
                        flex-wrap: wrap;
                        align-items: flex-start;
                        margin-left: calc(var(--bs-gutter-x) * -0.5);
                        margin-right: calc(var(--bs-gutter-x) * -0.5);
                    }
                    #multistepForm .form-step > .row {
                        display: contents;
                    }
                    #multistepForm .form-step > h5 {
                        flex: 0 0 100%;
                        padding: 0 calc(var(--bs-gutter-x) * 0.5);
                    }
                    #multistepForm .form-step > [class*="col-"],
                    #multistepForm .form-step > .row > [class*="col-"] {
                        padding-left: calc(var(--bs-gutter-x) * 0.5);
                        padding-right: calc(var(--bs-gutter-x) * 0.5);
                    }
                    #multistepForm .employee-form-actions {
                        border-top: 1px solid #eef0f4;
                        padding-top: 16px;
                        margin-top: 8px;
                    }
                </style>

                <!-- Single-page Employee Form -->
                <form id="multistepForm" enctype="multipart/form-data" autocomplete="off">
                    <!-- Dummy inputs to absorb Chrome autofill before the real fields -->
                    <input type="text"     name="fake_user" style="display:none;" autocomplete="username"     tabindex="-1" aria-hidden="true">
                    <input type="password" name="fake_pass" style="display:none;" autocomplete="new-password" tabindex="-1" aria-hidden="true">
                    <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrfToken">
                    <!-- Step 1: Personal Information -->
                        <div class="form-step" id="step1">
                        <input type="hidden" id="id" name="id" value="<?= !empty($user['id']) ? esc($user['id']) : '' ?>" />

                        <h5>Personal Information</h5>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>First Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-account fs-5"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="firstname" id="firstname"
                                            placeholder="Enter your first name" />
                                    </div>
                                    <div class="error" id="firstname-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Last Name <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-account-multiple fs-5"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="lastname" id="lastname"
                                            placeholder="Enter your last name" />
                                    </div>
                                    <div class="error" id="lastname-Error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Email <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-email-outline fs-5"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="emp_email" id="emp_email"
                                            placeholder="Enter email address" autocomplete="off"
                                            readonly onfocus="this.removeAttribute('readonly');"
                                            <?= in_array($currentUserRole ?? 'employee', ['admin', 'hr']) ? '' : 'style="pointer-events:none;"' ?> />
                                    </div>
                                    <div class="error" id="email-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Password <span class="text-danger password-required-star">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-lock-outline fs-5"></i></span>
                                        </div>
                                        <input type="password" class="form-control" id="emp_new_password" name="emp_new_password"
                                            placeholder="Leave blank to keep current password" autocomplete="new-password"
                                            readonly onfocus="this.removeAttribute('readonly');"
                                            <?= in_array($currentUserRole ?? 'employee', ['admin', 'hr']) ? '' : 'style="pointer-events:none;"' ?> />
                                    </div>
                                    <div class="error" id="password-Error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Gender</label>
                                    <div class="input-group border rounded-1">
                                        <span class="input-group-text bg-white"><i
                                                class="mdi mdi-gender-male-female"></i></span>
                                        <div class="d-flex flex-wrap align-items-center ms-3">
                                            <div class="form-check m-0 mx-4 p-0">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    id="gender_male" value="male" checked>
                                                <label class="form-check-label mb-0" for="male">Male</label>
                                            </div>
                                            <div class="form-check m-0 mx-4 p-0">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    id="gender_female" value="female">
                                                <label class="form-check-label mb-0" for="female">Female</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="error" id="gender-Error"></div>
                                </div>
                            </div>

                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Date of Birth</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-calendar-today fs-5"></i></span>
                                        </div>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth"
                                            placeholder="Enter your birth date" />
                                    </div>
                                    <div class="error" id="date_of_birth-Error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Remaining Paid Leave</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-calendar-plus fs-5"></i></span>
                                        </div>
                                        <input type="number" step="0.5" class="form-control" id="remaining_paid_leave"
                                            name="remaining_paid_leave" placeholder="Enter remaining paid leave"
                                            value="0" />
                                    </div>
                                    <div class="error" id="remaining_paid_leave-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Remaining Sick Leave</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-calendar-plus fs-5"></i></span>
                                        </div>
                                        <input type="number" step="0.5" class="form-control" id="remaining_sick_leave"
                                            name="remaining_sick_leave" placeholder="Enter remaining sick leave"
                                            value="0" />
                                    </div>
                                    <div class="error" id="remaining_sick_leave-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Salary Type</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-cash-multiple fs-5"></i></span>
                                        </div>
                                        <select class="form-select" id="salary_type" name="salary_type">
                                            <option value="fixed_monthly" selected>Fixed Monthly Salary</option>
                                            <option value="monthly_per_day">Monthly Salary per Day (Attendance)</option>
                                            <option value="fixed_daily">Fixed Daily Salary (Attendance)</option>
                                            <option value="fixed_hourly">Fixed Hourly Salary (Attendance)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Address -->
                    <div class="form-step" id="step2">
                        <h5>Address & Contacts</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Address 1</label>
                                    <div class="input-group">
                                        <textarea class="form-control" name="address_1" id="address_1"
                                            placeholder="Enter your primary address" rows="2"></textarea>
                                    </div>
                                    <div class="error" id="address_1-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Address 2</label>
                                    <div class="input-group">
                                        <textarea class="form-control" name="address_2" id="address_2"
                                            placeholder="Enter your secondary address (optional)" rows="2"></textarea>
                                    </div>
                                    <div class="error" id="address_2-Error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <label>State</label>
                                        <button type="button"
                                            class="btn p-1 btn-sm d-flex align-items-center rounded addbtn-white"
                                            style="background-color: #E66136;font-size:14px" data-bs-toggle="modal"
                                            data-bs-target="#addStateModal">
                                            <i class="mdi mdi-plus"></i> Add State
                                        </button>
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-earth fs-5"></i></span>
                                        </div>
                                        <select class="form-select" name="state_id" id="state_id_main">
                                            <option value="">Select your state</option>
                                            <?php foreach ($state as $country): ?>
                                                <option value="<?= $country["id"] ?>"><?= $country["state_name"] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="error" id="state_id-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <label>Country</label>
                                        <button type="button"
                                            class="btn p-1 btn-sm d-flex align-items-center rounded addbtn-white"
                                            style="background-color: #E66136;font-size:14px" data-bs-toggle="modal"
                                            data-bs-target="#addCountryModal">
                                            <i class="mdi mdi-plus"></i> Add Country
                                        </button>
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-earth fs-5"></i></span>
                                        </div>
                                        <select class="form-select" name="country_id" id="country_id_main">
                                            <option value="">Select your country</option>
                                            <?php foreach (
                                                $countries
                                                as $country
                                            ): ?>
                                                <option value="<?= $country["id"] ?>"><?= $country["country_name"] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="error" id="country_id-Error"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <label>City</label>
                                        <button type="button"
                                            class="btn p-1 btn-sm d-flex align-items-center rounded addbtn-white"
                                            style="background-color: #E66136;font-size:14px" data-bs-toggle="modal"
                                            data-bs-target="#addCityModal">
                                            <i class="mdi mdi-plus"></i> Add City
                                        </button>
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-city fs-5"></i></span>
                                        </div>
                                        <select class="form-select" name="city_id" id="city_id">
                                            <option value="">Select your city</option>
                                            <?php foreach ($cities as $city): ?>
                                                <option value="<?= $city["id"] ?>"><?= $city["city_name"] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="error" id="city_id-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Postcode</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-mailbox-outline fs-5"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="postcode" id="postcode"
                                            placeholder="Enter your postcode/ZIP code" />
                                    </div>
                                    <div class="error" id="postcode-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Contact Number</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-phone-outline fs-5"></i></span>
                                        </div>
                                        <input type="number" class="form-control" id="contact_number"
                                            name="contact_number" placeholder="Enter your phone number" />
                                    </div>
                                    <div class="error" id="contact_number-Error"></div>
                                </div>
                            </div>
                            <?php 
                                $empUserRole = $currentUserRole ?? session()->get('role') ?? 'employee';
                                $isEmpAdminOrHr = in_array($empUserRole, ['admin', 'hr']);
                                $isEmpBranchAdmin = ($empUserRole === 'branch_admin');
                                $empBranchId = $currentUserBranchId ?? session()->get('branch_id') ?? '';
                                $branchesList = !empty($branches) ? $branches : (new \App\Models\BranchModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll();
                            ?>
                            <?php if ($isEmpAdminOrHr): ?>
                                <div class="col-md-6 col-lg-4">
                                    <div class="form-group">
                                        <label>Branch <span class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="mdi mdi-source-branch fs-5"></i></span>
                                            </div>
                                            <select class="form-select" name="branch_id" id="branch_id">
                                                <option value="">Select Branch</option>
                                                <?php foreach ($branchesList as $branch): ?>
                                                    <option value="<?= htmlspecialchars($branch['id']) ?>"><?= htmlspecialchars($branch['name']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                        <div class="error" id="branch_id-Error"></div>
                                    </div>
                                </div>
                            <?php elseif ($isEmpBranchAdmin): ?>
                                <input type="hidden" name="branch_id" id="branch_id" value="<?= htmlspecialchars($empBranchId) ?>">
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Step 3: Job Details -->
                    <div class="form-step" id="step3">
                        <h5>Job Details</h5>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Employee ID <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-badge-account-outline fs-5"></i></span>
                                        </div>
                                        <input type="text" class="form-control" name="employee_id" id="employee_id" placeholder="Enter Employee ID (e.g. K-0001)" required />
                                    </div>
                                    <div class="error text-danger mt-1" id="employee_id-Error"></div>

                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <label>Department <span class="text-danger">*</span></label>
                                        <button type="button"
                                            class="btn p-1 btn-sm d-flex align-items-center rounded addbtn-white"
                                            style="background-color: #E66136;font-size:14px" data-bs-toggle="modal"
                                            data-bs-target="#adddepartementModal">
                                            <i class="mdi mdi-plus"></i> Add Department
                                        </button>
                                    </div>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-domain fs-5"></i></span>
                                        </div>
                                        <select class="form-select" id="department_id" name="department_id">
                                            <option value="">Select Department</option>
                                            <?php foreach ($departments as $department): ?>
                                                <?php 
                                                    if ($isEmpBranchAdmin) {
                                                        if ((int) ($department['branch_id'] ?? 0) !== (int) $empBranchId) {
                                                            continue;
                                                        }
                                                        $deptName = strtolower(trim($department["department_name"]));
                                                        if (in_array($deptName, ['hr', 'admin', 'superadmin', 'super admin', 'branch admin', 'branch manager', 'barnch manger'])) {
                                                            continue;
                                                        }
                                                    }
                                                ?>
                                                <option value="<?= $department["id"] ?>">
                                                    <?= $department["department_name"] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="error" id="department_id-Error"></div>
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <div class="mb-2 d-flex justify-content-between align-items-center">
                                        <label>Designation</label>
                                        <button type="button"
                                            class="btn p-1 btn-sm d-flex align-items-center rounded addbtn-white"
                                            style="background-color: #E66136;font-size:14px" data-bs-toggle="modal"
                                            data-bs-target="#addDesignationModal">
                                            <i class="mdi mdi-plus"></i> Add Designation
                                        </button>
                                    </div>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-briefcase-outline fs-5"></i></span>
                                        </div>
                                        <select class="form-select" name="designation_id" id="designation_id">
                                            <option value="">Select Designation</option>
                                            <?php foreach ($designations as $designation): ?>
                                                <?php 
                                                    if ($isEmpBranchAdmin) {
                                                        $dName = strtolower(trim($designation["designation_name"]));
                                                        if (in_array($dName, ['hr', 'admin', 'superadmin', 'super admin', 'branch admin', 'manager'])) {
                                                            continue;
                                                        }
                                                    }
                                                ?>
                                                <option value="<?= $designation["id"] ?>">
                                                    <?= $designation["designation_name"] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="error" id="designation_id-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Joining Date</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-calendar-check-outline fs-5"></i></span>
                                        </div>
                                        <input type="date" class="form-control" id="joining_date" name="joining_date"
                                            placeholder="Select your Joining Date" />
                                    </div>
                                    <div class="error" id="joining_date-Error"></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Shift</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-clock-outline fs-5"></i></span>
                                        </div>
                                        <select class="form-select" id="shift_id" name="shift_id">
                                            <option value="">Select Shift</option>
                                        </select>
                                    </div>
                                    <div class="error" id="shift_id-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Working Location</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-map-marker-outline fs-5"></i></span>
                                        </div>
                                        <select class="form-select" id="working_location" name="working_location">
                                            <option value="">Select Working Location</option>
                                            <option value="Remote">Remote</option>
                                            <option value="On-Site" selected>On-Site</option>
                                        </select>
                                    </div>
                                    <div class="error" id="working_location-Error"></div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <?php $canViewEmpSalary = can_view_salary(!empty($user['id']) ? (int)$user['id'] : null); ?>
                                    <label>Salary <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i
                                                    class="mdi mdi-currency-inr fs-5"></i></span>
                                        </div>
                                        <?php if ($canViewEmpSalary): ?>
                                            <input type="number" class="form-control" id="salary" name="salary"
                                                placeholder="Enter salary" value="0" />
                                        <?php else: ?>
                                            <input type="text" class="form-control bg-light" value="******" readonly disabled />
                                        <?php endif; ?>
                                    </div>
                                    <div class="error" id="salary-Error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Employment Status</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-account-check-outline fs-5"></i></span>
                                        </div>
                                        <select class="form-select" id="status" name="status">
                                            <option value="Active" selected>Active</option>
                                            <option value="Inactive">Inactive</option>
                                            <option value="Resigned">Resigned</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Last Working Day <small class="text-muted">(If Inactive/Resigned)</small></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-calendar-remove-outline fs-5"></i></span>
                                        </div>
                                        <input type="date" class="form-control" id="last_working_day" name="last_working_day" />
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Role <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-account-cog-outline fs-5"></i></span>
                                        </div>
                                        <select class="form-select" id="role" name="role">
                                            <option value="">Select Role</option>
                                            <?php
                                                $curRole = $currentUserRole ?? 'employee';
                                                $editRole = isset($user) ? ($user['role'] ?? 'employee') : '';
                                            ?>
                                            <?php if (in_array($curRole, ['admin', 'global_hr'], true)): ?>
                                                <option value="admin" <?= $editRole === 'admin' ? 'selected' : '' ?>>Admin</option>
                                                <option value="global_hr" <?= $editRole === 'global_hr' ? 'selected' : '' ?>>Global HR</option>
                                                <option value="hr" <?= $editRole === 'hr' ? 'selected' : '' ?>>HR</option>
                                                <option value="branch_admin" <?= $editRole === 'branch_admin' ? 'selected' : '' ?>>Branch Manager</option>
                                                <option value="department_manager" <?= $editRole === 'department_manager' ? 'selected' : '' ?>>Department Manager</option>
                                                <option value="employee" <?= ($editRole === 'employee' || $editRole === '') ? 'selected' : '' ?>>Employee</option>
                                                <option value="candidate" <?= $editRole === 'candidate' ? 'selected' : '' ?>>Candidate</option>
                                            <?php elseif ($curRole === 'hr'): ?>
                                                <option value="department_manager" <?= $editRole === 'department_manager' ? 'selected' : '' ?>>Department Manager</option>
                                                <option value="employee" <?= ($editRole === 'employee' || $editRole === '') ? 'selected' : '' ?>>Employee</option>
                                                <option value="candidate" <?= $editRole === 'candidate' ? 'selected' : '' ?>>Candidate</option>
                                            <?php elseif ($curRole === 'branch_admin'): ?>
                                                <option value="department_manager" <?= $editRole === 'department_manager' ? 'selected' : '' ?>>Department Manager</option>
                                                <option value="employee" <?= ($editRole === 'employee' || $editRole === '') ? 'selected' : '' ?>>Employee</option>
                                            <?php else: ?>
                                                <option value="employee" selected>Employee</option>
                                            <?php endif; ?>
                                        </select>
                                    </div>
                                    <div class="error" id="role-Error"></div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Profile Image</label>
                                    <input type="file" name="profile_image" class="file-upload-default profile_image"
                                        id="file-upload" style="display: none;" />
                                    <div class="input-group col-xs-12">
                                        <input type="text" class="form-control file-upload-info" disabled
                                            placeholder="Upload Image" id="file-name" />
                                        <span class="input-group-append">
                                            <button class="file-upload-browse btnbg" type="button"
                                                onclick="document.getElementById('file-upload').click();">
                                                Upload
                                            </button>
                                        </span>
                                    </div>
                                    <img id="profile-preview" class="profile_image" src="" alt="Profile Image"
                                        style="max-width: 100px; display: none;">
                                </div>
                            </div>
                            <div class="col-md-6 col-lg-4">
                                <div class="form-group">
                                    <label>Face Photo <small class="text-muted">(For Biometric
                                            Attendance)</small></label>
                                    <input type="file" name="face_photo" class="file-upload-default"
                                        id="face-photo-upload" accept="image/*" style="display: none;" />
                                    <div class="input-group col-xs-12">
                                        <input type="text" class="form-control file-upload-info" disabled
                                            placeholder="Upload Face Photo" id="face-photo-name" />
                                        <span class="input-group-append">
                                            <button class="file-upload-browse btnbg" type="button"
                                                onclick="document.getElementById('face-photo-upload').click();">
                                                Upload
                                            </button>
                                        </span>
                                    </div>
                                    <img id="face-photo-preview" src="" alt="Face Photo"
                                        style="max-width: 100px; display: none; border-radius: 8px;">
                                    <div class="error" id="face_photo-Error"></div>
                                    <small class="text-muted d-block mt-1">Upload a clear front-facing photo for face recognition check-in.</small>
                                </div>
                            </div>
                        </div>

                    </div>

                    <?php if ($canViewEmpSalary): ?>
                    <div class="col-12 mt-3 pt-3" style="border-top: 1px solid #e2e8f0;" id="employeeSalaryBreakdownSection">
                        <div class="row g-3 align-items-end mb-3">
                            <div class="col-12 col-md-4 form-group mb-0">
                                <label class="form-label fw-semibold">Salary Group</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="mdi mdi-account-group"></i></span>
                                    <select class="form-select" id="emp_salary_group_id" name="salary_group_id">
                                        <option value="">-- Select Salary Group --</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <h6 class="fw-semibold mb-3" style="color: #0f172a; font-size: 14.5px;">Salary Breakdown &amp; Statutory CTC</h6>

                        <div class="row g-3">
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Basic Salary <small class="text-muted">(Editable)</small></label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_basic_salary" name="basic_salary" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">HRA</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_hra" name="hra" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Statutory Bonus</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_statutory_bonus" name="statutory_bonus" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Other Allowance</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_other_allowance" name="other_allowance" value="0.00">
                                </div>
                            </div>

                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Employee PF (12%)</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_pf_employee" name="pf_employee" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Employee ESIC (0.75%)</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_esic_employee" name="esic_employee" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Professional Tax (PT)</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_professional_tax" name="professional_tax" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label fw-semibold" style="font-size: 12.5px;">Total Employee Deductions</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" class="form-control fw-semibold" id="emp_total_employee_deductions" name="total_employee_deductions" value="0.00" readonly>
                                </div>
                            </div>

                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Employer PF</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_pf_employer" name="pf_employer" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label" style="font-size: 12.5px;">Employer ESIC</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" min="0" class="form-control js-emp-ctc-input" id="emp_esic_employer" name="esic_employer" value="0.00">
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label fw-semibold" style="font-size: 12.5px;">Monthly Company CTC</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" class="form-control fw-bold" id="emp_company_ctc" name="company_ctc" value="0.00" readonly>
                                </div>
                            </div>
                            <div class="col-6 col-lg-3 form-group mb-0">
                                <label class="form-label fw-semibold" style="font-size: 12.5px;">Annual Company CTC</label>
                                <div class="input-group">
                                    <span class="input-group-text">&#8377;</span>
                                    <input type="number" step="0.01" class="form-control fw-bold" id="emp_annual_company_ctc" name="annual_company_ctc" value="0.00" readonly>
                                </div>
                            </div>
                        </div>
                        <input type="hidden" id="emp_total_employer_contributions" name="total_employer_contributions" value="0.00">
                    </div>
                    <?php endif; ?>

                    <?php
                        $loggedRole = strtolower((string)(session()->get('role') ?? ''));
                        if (in_array($loggedRole, ['admin', 'global_hr'], true)) :
                            $targetId = (int)($id ?? $user_id ?? service('uri')->getSegment(2) ?? 0);
                            $savedPerms = $targetId > 0 ? \App\Services\PermissionService::getUserPermissions($targetId) : [];
                    ?>
                        <?= view('partials/permission_table', [
                            'userPermissions' => $savedPerms,
                            'isEditMode'      => $targetId > 0,
                        ]) ?>
                    <?php endif; ?>

                    <div class="form-group text-end employee-form-actions mt-3">
                        <a href="<?= base_url('/empview') ?>" class="btn btn-secondary interviewsmbtn me-2">Cancel</a>
                        <button type="submit" class="btn hr-btnbg submit-form interviewsmbtn" id="submitForm">Submit</button>
                    </div>
                </form>
                <div class="error" id="form_error" style="display: none;"></div>
                <div class="success text-success" id="form_success" style="display: none;"></div>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('file-upload').addEventListener('change', function (event) {
        let file = event.target.files[0];
        if (file) {
            document.getElementById('file-name').value = file.name; // Set file name in input field

            // Show preview
            let reader = new FileReader();
            reader.onload = function (e) {
                let imgPreview = document.getElementById('profile-preview');
                imgPreview.src = e.target.result;
                imgPreview.style.display = 'block'; // Show image preview
            };
            reader.readAsDataURL(file);
        }
    });

    // Face photo upload handler
    document.getElementById('face-photo-upload').addEventListener('change', function (event) {
        let file = event.target.files[0];
        if (file) {
            document.getElementById('face-photo-name').value = file.name;

            let reader = new FileReader();
            reader.onload = function (e) {
                let imgPreview = document.getElementById('face-photo-preview');
                imgPreview.src = e.target.result;
                imgPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });

    // Function to display existing image (for update case)
    function displayExistingImage(imageUrl) {
        if (imageUrl) {
            document.getElementById('profile-preview').src = imageUrl;
            document.getElementById('profile-preview').style.display = 'block';
        }
    }

    // Function to display existing face photo (for update case)
    function displayExistingFacePhoto(imageUrl) {
        if (imageUrl) {
            document.getElementById('face-photo-preview').src = imageUrl;
            document.getElementById('face-photo-preview').style.display = 'block';
        }
    }

    var existingImageUrl = ""; // Default to empty or set dynamically using PHP

    if (existingImageUrl) {
        displayExistingImage(existingImageUrl);
    }
</script>
<script>
    const token = localStorage.getItem('token'); // JWT token
    let formData = new FormData();

    // All sections are shown on one page; kept so existing calls stay harmless.
    function showStep() {}

    function clearFormErrors() {
        $('#multistepForm .error').text('').hide();
        $('#multistepForm .has-error').removeClass('has-error');
    }

    function scrollToFirstError(fallbackSection) {
        let $target = $('#multistepForm .error').filter(function () {
            return $(this).text().trim() !== '';
        }).first();
        if (!$target.length) {
            $target = $(fallbackSection);
        }
        if ($target.length) {
            $('html, body').animate({ scrollTop: $target.offset().top - 140 }, 300);
        }
    }

    // Server-side validation runs section by section and stops at the first invalid one.
    function validateAllSections(callback) {
        clearFormErrors();
        validateStep(1, function (ok1) {
            if (!ok1) {
                scrollToFirstError('#step1');
                return callback(false);
            }
            validateStep(2, function (ok2) {
                if (!ok2) {
                    scrollToFirstError('#step2');
                    return callback(false);
                }
                validateStep(3, function (ok3) {
                    if (!ok3) {
                        scrollToFirstError('#step3');
                    }
                    callback(ok3);
                });
            });
        });
    }

    function validateStep(step, callback) {
        let data = new FormData();
        data.append('current_step', step);
        let user_id = $('#id').val();
        if (user_id) {
            data.append('user_id', user_id);
        }

        if (step === 1) {
            console.log(user_id);

            if (user_id) {
                var fields = ['firstname', 'lastname', 'date_of_birth'];
            } else {
                var fields = ['firstname', 'lastname', 'date_of_birth'];
            }

            // Always append email and password using renamed field IDs
            var emailVal = $('#emp_email').val();
            var passwordVal = $('#emp_new_password').val();
            data.append('email', emailVal);
            formData.append('email', emailVal);
            if (!user_id && passwordVal) {
                data.append('password', passwordVal);
                formData.append('password', passwordVal);
            } else if (user_id && passwordVal) {
                data.append('password', passwordVal);
                formData.append('password', passwordVal);
            }

            fields.forEach(field => {
                data.append(field, $('#' + field).val());
                formData.append(field, $('#' + field).val());

                let gender = $('input[name="gender"]:checked').val();
                if (!gender) {
                    callback(false);
                    return;
                } else {
                    data.append('gender', gender);
                    formData.append('gender', gender);
                }
            });
        } else if (step === 2) {
            let fields = ['address_1', 'address_2', 'state_id', 'postcode', 'city_id', 'country_id', 'contact_number', 'branch_id'];
            fields.forEach(field => {
                data.append(field, $('#' + field).val());
                formData.append(field, $('#' + field).val());
            });
            // Correct placement of country_id
            data.append('country_id', $('#country_id_main').val() || '');
            formData.append('country_id', $('#country_id_main').val() || '');
        } else if (step === 3) {
            let fields = ['employee_id', 'salary', 'designation_id', 'department_id', 'joining_date', 'working_location', 'role', 'remaining_paid_leave', 'remaining_sick_leave', 'status', 'last_working_day'];
            fields.forEach(field => {
                data.append(field, $('#' + field).val());
                formData.append(field, $('#' + field).val());
            });

            let fileInput = $('.profile_image')[0].files[0];
            if (fileInput) {
                data.append('profile_image', fileInput);
                formData.append('profile_image', fileInput);
            }
        }
        let csrfTokenName = '<?= csrf_token() ?>';
        let csrfTokenValue = $('#csrfToken').val();
        data.append(csrfTokenName, csrfTokenValue);

        $.ajax({
            url: '<?= base_url("api/employee/validateStep") ?>',
            type: 'POST',
            headers: {
                'Authorization': `Bearer ${token}`
            },
            data: data,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.status) {
                    callback(true);
                } else {
                    $('.error').text('');
                    if (response.errors) {
                        for (let field in response.errors) {
                            $('#' + field + '-Error').text(response.errors[field]).show();
                            $('#' + field).addClass('has-error');
                        }
                    }
                    callback(false);
                }
            },
            error: function (xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validation Error',
                    text: 'An error occurred during validation.',
                    confirmButtonText: 'OK',
                    buttonsStyling: false,
                    customClass: {
                        confirmButton: 'hr-btnbg',
                    }
                });
                callback(false);
            }
        });
    }


    function fetchNextEmployeeId(callback) {
        if ($('#id').val()) return; // Don't overwrite in edit mode
        const currentVal = $('#employee_id').val();
        if (currentVal && currentVal.trim() !== '') {
            if (typeof callback === 'function') callback();
            return; // Don't overwrite what the user has already entered!
        }
        const token = localStorage.getItem('token');
        $.ajax({
            url: '<?= base_url("api/employee/lastEmployeeId") ?>',
            type: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`
            },
            success: function (response) {
                if (response.status && response.formatted_id) {
                    if (!$('#employee_id').val() || $('#employee_id').val().trim() === '') {
                        $('#employee_id').val(response.formatted_id);
                        $('#employee_id_display').val(response.formatted_id);
                    }
                }
                if (typeof callback === 'function') callback(response);
            }
        });
    }

    $(document).ready(function () {
        function loadBranchShifts(branchId, selectedShiftId = '') {
            const $shiftSelect = $('#shift_id');
            if (!$shiftSelect.length) return;
            if (!branchId) {
                $shiftSelect.html('<option value="">Select branch first</option>');
                return;
            }
            $.ajax({
                url: `<?= base_url('api/shifts') ?>?branch_id=${encodeURIComponent(branchId)}&status=active`,
                type: 'GET',
                headers: token ? { 'Authorization': `Bearer ${token}` } : {},
                success: function (res) {
                    const shifts = res?.shifts || [];
                    let html = '<option value="">Select Shift</option>';
                    shifts.forEach(s => {
                        html += `<option value="${s.id}">${s.shift_name} (${s.shift_time_formatted})</option>`;
                    });
                    $shiftSelect.html(html);
                    if (selectedShiftId) {
                        $shiftSelect.val(String(selectedShiftId));
                    }
                },
                error: function () {
                    $shiftSelect.html('<option value="">Select Shift</option>');
                }
            });
        }
        window.loadBranchShifts = loadBranchShifts;

        $('#branch_id').on('change', function () {
            loadBranchShifts($(this).val(), '');
        });
        if ($('#branch_id').val() && !$('#id').val()) {
            loadBranchShifts($('#branch_id').val(), '');
        }

        let isSubmittingEmployee = false;
        $(document).on('click', '#submitForm', function (e) {
            e.preventDefault();
            if (isSubmittingEmployee) {
                return;
            }
            let myform = document.getElementById("multistepForm");

            if (myform) {
                const $submitBtn = $('#submitForm');
                // Remove EMP# prefix before FormData is created
                let rawEmpId = $('#employee_id').val();
                if (rawEmpId.startsWith('EMP#')) {
                    $('#employee_id_display').val($('#employee_id').val()); // Optional redundancy
                }
                let fd = new FormData(myform);
                // Map renamed anti-autofill fields back to server-expected keys
                fd.delete('emp_email');
                fd.delete('emp_new_password');
                fd.delete('fake_user');
                fd.delete('fake_pass');
                fd.append('email', $('#emp_email').val() || '');
                var newPwd = $('#emp_new_password').val();
                if (newPwd) {
                    fd.append('password', newPwd);
                }
                let csrfTokenName = '<?= csrf_token() ?>';
                let csrfTokenValue = $('#csrfToken').val();
                fd.append(csrfTokenName, csrfTokenValue);

                const userId = $('#id').val();

                validateAllSections(function (isValid) {
                    if (isValid) {
                        isSubmittingEmployee = true;
                        $submitBtn.prop('disabled', true);
                        $('#loader').show();

                        if (userId) {
                            // Update existing employee
                            $.ajax({
                                url: `<?= base_url("api/employee/update/") ?>${userId}`,
                                type: 'POST',
                                headers: {
                                    'Authorization': `Bearer ${token}`
                                },
                                data: fd,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    $('#loader').hide();

                                    if (response.message) {
                                        Swal.fire({
                                            icon: 'success',
                                            title: 'Updated Successfully!',
                                            text: response.message,
                                            confirmButtonText: 'OK',
                                            buttonsStyling: false,
                                            customClass: {
                                                confirmButton: 'hr-btnbg',
                                            }
                                        }).then(() => {
                                            window.location.href = "/empview"; // Redirect after success
                                        });
                                    } else {
                                        isSubmittingEmployee = false;
                                        $submitBtn.prop('disabled', false);
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Update Failed!',
                                            text: response.message || 'Error updating employee details.',
                                            confirmButtonText: 'OK',
                                            buttonsStyling: false,
                                            customClass: {
                                                confirmButton: 'hr-btnbg',
                                            }
                                        });
                                    }
                                },
                                error: function (xhr) {
                                    $('#loader').hide();
                                    isSubmittingEmployee = false;
                                    $submitBtn.prop('disabled', false);
                                    let errorMsg = 'An error occurred during the update.';
                                    if (xhr.responseJSON) {
                                        // CodeIgniter returns validation errors under .messages
                                        if (xhr.responseJSON.messages && typeof xhr.responseJSON.messages === 'object') {
                                            errorMsg = Object.values(xhr.responseJSON.messages).join('\n');
                                        } else if (xhr.responseJSON.message) {
                                            errorMsg = xhr.responseJSON.message;
                                        }
                                    }
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Error!',
                                        text: errorMsg,
                                        confirmButtonText: 'OK',
                                        buttonsStyling: false,
                                        customClass: {
                                            confirmButton: 'hr-btnbg',
                                        }
                                    });
                                }
                            });
                        } else {
                            // Create new employee
                            $.ajax({
                                url: '<?= base_url("api/emp/create") ?>',
                                type: 'POST',
                                headers: {
                                    'Authorization': `Bearer ${token}`
                                },
                                data: fd,
                                contentType: false,
                                processData: false,
                                success: function (response) {
                                    $('#loader').hide();

                                    if (response.message) {
                                        const waWarn = response.whatsapp_warning || '';
                                        Swal.fire({
                                            icon: waWarn ? 'warning' : 'success',
                                            title: 'Success!',
                                            text: waWarn ? `${response.message} (Note: ${waWarn})` : response.message,
                                            confirmButtonText: 'OK',
                                            buttonsStyling: false,
                                            customClass: {
                                                confirmButton: 'hr-btnbg',
                                            }
                                        }).then(() => {
                                            window.location.href = "/empview"; // Redirect after success
                                        });
                                    } else {
                                        isSubmittingEmployee = false;
                                        $submitBtn.prop('disabled', false);
                                        if (response.errors) {
                                            $('.error').text('');
                                            for (let field in response.errors) {
                                                $('#' + field + '_error').text(response.errors[field]).show();
                                                $('#' + field).addClass('has-error');
                                            }
                                        }
                                    }
                                },
                                error: function (xhr) {
                                    $('#loader').hide();
                                    isSubmittingEmployee = false;
                                    $submitBtn.prop('disabled', false);

                                    let response = xhr.responseJSON;
                                    if (response && response.messages) {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error!',
                                            text: response.messages, // Display server error message
                                            confirmButtonText: 'OK',
                                            buttonsStyling: false,
                                            customClass: {
                                                confirmButton: 'hr-btnbg',
                                            }
                                        });
                                    } else {
                                        Swal.fire({
                                            icon: 'error',
                                            title: 'Error!',
                                            text: 'An error occurred during submission.',
                                            confirmButtonText: 'OK',
                                            buttonsStyling: false,
                                            customClass: {
                                                confirmButton: 'hr-btnbg',
                                            }
                                        });
                                    }
                                }
                            });
                        }
                    }
                });
            } else {
                console.error('Form element not found');
            }
        });
    });

    $(document).ready(function () {
        const token = localStorage.getItem('token'); // JWT token from login
        const params = new URLSearchParams(window.location.search);
        let userId = params.get('id');

        // If not found, try extracting from the URL path
        if (!userId) {
            const pathParts = window.location.pathname.split('/');
            var temp_id = pathParts[pathParts.length - 1];
            if (!isNaN(temp_id) && !isNaN(parseFloat(temp_id))) {
                userId = temp_id;
            }
        }

        if (userId) {
            // ================= EDIT MODE =================
            $('h4.card-title').text('Edit Employee');
            $('.password-required-star').hide();
            // Edit mode init: clear password, let AJAX fill email from DB
            $('#emp_new_password').val('');

            $.ajax({
                url: `<?= base_url("api/employee/") ?>${userId}`,
                type: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                success: function (response) {
                    if (response.user && response.user_info) {
                        const user = response.user;
                        const userInfo = response.user_info;

                        // Populate form fields
                        $('#id').val(user.id);
                        $('#firstname').val(userInfo.firstname);
                        $('#lastname').val(userInfo.lastname);
                        // Set employee email explicitly; clear password (never prefill)
                        $('#emp_email').val(user.email);
                        $('#emp_new_password').val('');
                        // Defeat late-firing Chrome autofill: re-apply after 300ms
                        const _empEmail = user.email;
                        setTimeout(function () {
                            $('#emp_email').val(_empEmail);
                            $('#emp_new_password').val('');
                        }, 300);
                        $('input[name="gender"][value="' + (userInfo.gender || 'male') + '"]').prop('checked', true);
                        $('#marital_status').val(userInfo.marital_status);
                        $('#date_of_birth').val(userInfo.date_of_birth);
                        $('#nationality').val(userInfo.nationality);
                        $('#address_1').val(userInfo.address_1);
                        $('#address_2').val(userInfo.address_2);
                        $('#state_id_main').val(userInfo.state_id);
                        $('#postcode').val(userInfo.postcode);
                        $('#city_id').val(userInfo.city_id);
                        $('#country_id_main').val(userInfo.country_id);
                        $('#contact_number').val(userInfo.contact_number);
                        $('#branch_id').val(user.branch_id);
                        $('#emergency_contact').val(userInfo.emergency_contact);

                        const empIdVal = userInfo.employee_id || ('K-' + String(user.id).padStart(4, '0'));
                        $('#employee_id').val(empIdVal);
                        $('#employee_id_display').val(empIdVal);

                        $('#designation_id').val(userInfo.designation_id);
                        $('#department_id').val(userInfo.department_id);
                        loadBranchShifts(user.branch_id, userInfo.shift_id || '');
                        $('#joining_date').val(userInfo.joining_date);
                        $('#working_location').val(userInfo.working_location);
                        $('#emp_type').val(userInfo.emp_type);
                        $('#role').val(userInfo.role || 'employee');
                        if ($('#salary').length && userInfo.salary !== '******') {
                            $('#salary').val(userInfo.salary);
                        }
                        $('#remaining_paid_leave').val(userInfo.remaining_paid_leave);
                        $('#remaining_sick_leave').val(userInfo.remaining_sick_leave);

                        if (userInfo.profile_image) {
                            $('.profile_image').attr('src', userInfo.profile_image).show();
                        } else {
                            $('.profile_image').hide();
                        }

                        // Display face photo if exists
                        if (userInfo.face_photo) {
                            displayExistingFacePhoto(userInfo.face_photo);
                        }

                        // Set status and last_working_day
                        let empStatus = (userInfo.status || 'Active').trim();
                        empStatus = empStatus.charAt(0).toUpperCase() + empStatus.slice(1).toLowerCase();
                        if (!['Active', 'Inactive', 'Resigned'].includes(empStatus)) {
                            empStatus = 'Active';
                        }
                        $('#status').val(empStatus);
                        $('#last_working_day').val(userInfo.last_working_day || '');

                        // Populate Salary Breakdown & Statutory CTC (Edit mode)
                        if (response.salary_structure && typeof window.applyEmpSalaryStructure === 'function') {
                            window.applyEmpSalaryStructure(response.salary_structure);
                        }

                        showStep(1);
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'No Data',
                            text: response.message || 'Employee data not found',
                            confirmButtonText: 'OK',
                            buttonsStyling: false,
                            customClass: {
                                confirmButton: 'hr-btnbg',
                            }
                        });
                    }
                },
                error: function () {
                    $('#form_error').text('Error fetching employee data.').show();
                }
            });
        } else {
            // ================= CREATE MODE =================
            $('h4.card-title').text('Add Employee');
            $('.password-required-star').show();
            // Add mode init: clear both fields for a fresh form
            $('#emp_email').val('');
            $('#emp_new_password').val('');

            // Fetch the last employee ID for new employee
            $.ajax({
                url: '<?= base_url("api/employee/lastEmployeeId") ?>',
                type: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`
                },
                success: function (response) {
                    if (response.status) {
                        let formattedId = response.formatted_id || (response.next_employee_id ? `K-${String(response.next_employee_id).padStart(4, '0')}` : 'K-0001');

                        if (!$('#employee_id').val() || $('#employee_id').val().trim() === '') {
                            $('#employee_id').val(formattedId);
                            $('#employee_id_display').val(formattedId);
                        }
                    }
                }
            });
            showStep(1);
        }
    });


    $(document).ready(function () {
        $("#countryForm").submit(function (e) {
            e.preventDefault();

            const countryName = $("#country_name").val().trim();
            const errorContainer = $("#country_name_error");
            errorContainer.text("");

            if (countryName === "") {
                errorContainer.text("Please enter a country name.");
                return;
            }

            $.ajax({
                url: "<?= base_url("api/add-country") ?>",
                type: "POST",
                data: {
                    country_name: countryName
                },
                headers: {
                    Authorization: "Bearer " + token
                },
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: "Country added successfully!",
                            timer: 2000,
                            showConfirmButton: false
                        });

                        $("#countryForm")[0].reset();
                        $("#addCountryModal").modal("hide");

                        $("#country_id_main").append(
                            `<option value="${response.country.id}" selected>${response.country.country_name}</option>`
                        );
                        $("#countries_id_modal").append(
                            `<option value="${response.country.id}">${response.country.country_name}</option>`
                        );
                    } else {
                        // Ã°Å¸â€Â¥ Handle duplicate error or other custom message
                        Swal.fire({
                            icon: "error",
                            title: "Failed",
                            text: response.message || "Failed to add country."
                        });
                    }
                },
                error: function (xhr) {
                    let res = xhr.responseJSON;
                    if (res?.errors?.country_name) {
                        errorContainer.text(res.errors.country_name);
                    } else if (res?.message) {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: res.message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "Something went wrong. Please try again."
                        });
                    }
                }
            });
        });
    });

    $(document).ready(function () {
        $("#stateForm").submit(function (e) {
            e.preventDefault();

            let stateName = $("#state_name").val().trim();
            let errorContainer = $("#state_name_error");
            errorContainer.text("");

            if (stateName === "") {
                errorContainer.text("Please enter a state name.");
                return;
            }

            $.ajax({
                url: "<?= base_url("api/add-state") ?>",
                type: "POST",
                data: {
                    state_name: stateName
                },
                headers: {
                    Authorization: "Bearer " + token
                },
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: "State added successfully!",
                            timer: 2000,
                            showConfirmButton: false
                        });

                        $("#addStateModal").modal("hide");
                        $("#stateForm")[0].reset();
                        errorContainer.text("");

                        $("#state_id_main, #state_id_modal").append(
                            `<option value="${response.country.id}" selected>${response.country.state_name}</option>`
                        );
                    } else {
                        // Ã°Å¸â€˜â€¡ Show duplicate or custom error message
                        Swal.fire({
                            icon: "error",
                            title: "Failed",
                            text: response.message || "Failed to add state."
                        });
                    }
                },
                error: function (xhr) {
                    const res = xhr.responseJSON;
                    if (res?.errors?.state_name) {
                        errorContainer.text(res.errors.state_name);
                    } else if (res?.message) {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: res.message
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: "An unexpected error occurred."
                        });
                    }
                }
            });
        });
    });

    $(document).ready(function () {
        $("#cityForm").submit(function (e) {
            e.preventDefault();

            let cityName = $("#city_name").val().trim();
            let countryId = $("#countries_id_modal").val();
            let cityError = $("#city_name_error");
            let countryError = $("#country_id_error");

            // Reset previous errors
            cityError.text("");
            countryError.text("");

            let isValid = true;

            if (cityName === "") {
                cityError.text("Please enter a city name.");
                isValid = false;
            }
            if (countryId === "") {
                countryError.text("Please select a country.");
                isValid = false;
            }

            if (!isValid) return;

            $.ajax({
                url: "<?= base_url("api/add-city") ?>",
                type: "POST",
                data: {
                    city_name: cityName,
                    country_id: countryId
                },
                headers: {
                    Authorization: "Bearer " + token // if required
                },
                success: function (response) {
                    if (response.status === "success") {
                        Swal.fire({
                            icon: "success",
                            title: "Success",
                            text: "City added successfully!",
                            timer: 2000,
                            showConfirmButton: false
                        });

                        // Reset form and close modal
                        $("#cityForm")[0].reset();
                        $("#addCityModal").modal("hide");

                        // Add new city to dropdown
                        $("#city_id").append(
                            `<option value="${response.city.id}" selected>${response.city.city_name}</option>`
                        );
                    } else {
                        // Ã°Å¸â€˜â€¡ Handle duplicate or general error message
                        Swal.fire({
                            icon: "error",
                            title: "Failed",
                            text: response.message || "Failed to add city."
                        });
                    }
                },
                error: function (xhr) {
                    const res = xhr.responseJSON;
                    if (res?.errors?.city_name) {
                        $("#city_name_error").text(res.errors.city_name);
                    }
                    if (res?.errors?.country_id) {
                        $("#country_id_error").text(res.errors.country_id);
                    }
                    if (res?.message) {
                        Swal.fire({
                            icon: "error",
                            title: "Error",
                            text: res.message
                        });
                    }
                }
            });
        });
    });

    $(document).ready(function () {
        $('#adddepartementModal').on('show.bs.modal', function () {
            let mainBranch = $('#branch_id').val();
            if (mainBranch && $('#dept_modal_branch_id').is('select')) {
                $('#dept_modal_branch_id').val(mainBranch);
            }
        });

        $("#departmentForm").submit(function (e) {
            e.preventDefault();

            $('#department_name_error').text('');
            $('#dept_branch_error').text('');

            let departmentName = $("#department_name").val().trim();
            let branchId = $("#dept_modal_branch_id").length ? $("#dept_modal_branch_id").val() : null;

            if (departmentName === "") {
                $('#department_name_error').text('Department Name is required.');
                return;
            }

            // For admin/hr: branch is required
            <?php if (in_array($currentUserRole ?? session()->get('role') ?? '', ['admin', 'hr'])): ?>
            if (!branchId) {
                $('#dept_branch_error').text('Please select a branch.');
                return;
            }
            <?php endif; ?>

            let formData = $(this).serialize();

            const empDeptToken = localStorage.getItem('token');
            $.ajax({
                url: "<?= base_url("api/department/add") ?>",
                type: "POST",
                data: formData,
                dataType: "json",
                headers: { 'Authorization': 'Bearer ' + empDeptToken },
                success: function (response) {
                    $('#department_name_error').text('');
                    $('#dept_branch_error').text('');

                    if (response.success) {
                        let newOption = `<option value="${response.department.id}" selected>${response.department.department_name}</option>`;
                        $("#department_id").append(newOption);
                        // Remove previous selected and select new
                        $("#department_id option").removeAttr("selected");
                        $("#department_id").val(response.department.id);

                        // Also update edit modal department dropdown if present
                        if ($("#department_id_modal").length) {
                            $("#department_id_modal").append(newOption);
                        }

                        $("#department_name").val('');
                        if ($('#dept_modal_branch_id').is('select')) {
                            $('#dept_modal_branch_id').val('');
                        }
                        $("#adddepartementModal").modal("hide");

                        Swal.fire({
                            icon: "success",
                            title: "Success!",
                            text: "Department added successfully.",
                            showConfirmButton: false,
                            timer: 2000
                        });
                    } else {
                        Swal.fire({
                            icon: "error",
                            title: "Error!",
                            text: response.message,
                            showConfirmButton: true
                        });
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error: " + error);
                    let errorMessage = "Something went wrong while adding the department.";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: "error",
                        title: "AJAX Error",
                        text: errorMessage,
                        showConfirmButton: true
                    });
                }
            });
        });
    });

    $("#designationForm").submit(function (e) {
        e.preventDefault();
        var formData = $(this).serialize();

        // Clear previous errors
        $(".text-danger").text("");

        $.ajax({
            url: "<?= base_url("api/designation/add") ?>",
            type: "POST",
            data: formData,
            dataType: "json",
            success: function (response) {
                if (response.success) {
                    $("#designation_id").append(
                        `<option value="${response.designation.id}" selected>
                        ${response.designation.designation_name}
                    </option>`
                    );

                    $("#designationForm")[0].reset();
                    $("#addDesignationModal").modal("hide");

                    Swal.fire({
                        icon: "success",
                        title: "Success!",
                        text: "Designation added successfully.",
                        showConfirmButton: false,
                        timer: 2000
                    });
                } else if (response.errors) {
                    // Show field-specific errors
                    if (response.errors.department_id) {
                        $("#departmentError").text(response.errors.department_id);
                    }
                    if (response.errors.designation_name) {
                        $("#designationError").text(response.errors.designation_name);
                    }
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Error!",
                        text: response.message,
                    });
                }
            },
            error: function (xhr, status, error) {
                console.error("AJAX Error: " + error);
                let errorMessage = "Something went wrong while adding the department.";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: "error",
                    title: "AJAX Error",
                    text: errorMessage,
                    showConfirmButton: true
                });
            }
        });
    });

    $(document).ready(function () {
        const token = localStorage.getItem('token');

        // Check if we're creating a new employee (not editing)
        const params = new URLSearchParams(window.location.search);
        let userId = params.get('id');

        if (!userId) {
            const pathParts = window.location.pathname.split('/');
            var temp_id = pathParts[pathParts.length - 1];
            if (!isNaN(temp_id) && !isNaN(parseFloat(temp_id))) {
                userId = temp_id;
            }

        }

        // Only auto-populate for new employees
        if (!userId) {
            autoPopulateLocationAndDate();
            const today = new Date().toISOString().split('T')[0];
            $('#joining_date').val(today);
        }
    });

    function autoPopulateLocationAndDate() {
        const token = localStorage.getItem('token');

        $.ajax({
            url: '<?= base_url("api/location/detect") ?>',
            type: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`
            },
            success: function (response) {
                if (response.status && response.data) {
                    const data = response.data;

                    // Set country, state, and city if found
                    if (data.matched_ids.country_id) {
                        $('#country_id_main').val(data.matched_ids.country_id).trigger('change');
                    }

                    if (data.matched_ids.state_id) {
                        $('#state_id_main').val(data.matched_ids.state_id).trigger('change');
                    }

                    if (data.matched_ids.city_id) {
                        $('#city_id').val(data.matched_ids.city_id).trigger('change');
                    }

                    // Show success notification
                    if (data.matched_ids.country_id || data.matched_ids.state_id || data.matched_ids.city_id) {
                    }
                }
            },
            error: function (xhr) {
                console.error('Location detection failed:', xhr);
            }
        });
    }

    // ── Employee Add/Edit: Salary Group & Statutory CTC Breakdown ──
    (function initEmpSalaryBreakdown() {
        const $sg = $('#emp_salary_group_id');
        if (!$sg.length) return;

        let pendingGroupId = null;

        function fmt2(v) {
            return (parseFloat(v) || 0).toFixed(2);
        }

        function recalcTotalsLocal() {
            const gross   = parseFloat($('#salary').val()) || 0;
            const pfEmp   = parseFloat($('#emp_pf_employee').val()) || 0;
            const esicEmp = parseFloat($('#emp_esic_employee').val()) || 0;
            const pt      = parseFloat($('#emp_professional_tax').val()) || 0;
            const pfEr    = parseFloat($('#emp_pf_employer').val()) || 0;
            const esicEr  = parseFloat($('#emp_esic_employer').val()) || 0;

            const totDed  = pfEmp + esicEmp + pt;
            const totEr   = pfEr + esicEr;
            const mCtc    = gross + totEr;
            const aCtc    = mCtc * 12;

            $('#emp_total_employee_deductions').val(fmt2(totDed));
            $('#emp_total_employer_contributions').val(fmt2(totEr));
            $('#emp_company_ctc').val(fmt2(mCtc));
            $('#emp_annual_company_ctc').val(fmt2(aCtc));
        }

        window.applyEmpSalaryStructure = function (ss) {
            if (!ss) return;
            if (ss.salary_group_id) {
                pendingGroupId = String(ss.salary_group_id);
                $sg.val(pendingGroupId);
            }
            $('#emp_basic_salary').val(fmt2(ss.basic_salary));
            $('#emp_hra').val(fmt2(ss.hra));
            $('#emp_statutory_bonus').val(fmt2(ss.statutory_bonus));
            $('#emp_other_allowance').val(fmt2(ss.other_allowance));
            $('#emp_pf_employee').val(fmt2(ss.pf_employee));
            $('#emp_esic_employee').val(fmt2(ss.esic_employee));
            $('#emp_professional_tax').val(fmt2(ss.professional_tax));
            $('#emp_pf_employer').val(fmt2(ss.pf_employer));
            $('#emp_esic_employer').val(fmt2(ss.esic_employer));
            $('#emp_total_employee_deductions').val(fmt2(ss.total_employee_deductions));
            $('#emp_total_employer_contributions').val(fmt2(ss.total_employer_contributions));
            $('#emp_company_ctc').val(fmt2(ss.company_ctc));
            $('#emp_annual_company_ctc').val(fmt2(ss.annual_company_ctc));
            if ((parseFloat(ss.company_ctc) || 0) <= 0) {
                recalcTotalsLocal();
            }
        };

        function fetchCalculatedBreakdown() {
            const gross = parseFloat($('#salary').val()) || 0;
            const sgId  = $sg.val() || '';
            if (gross <= 0) {
                recalcTotalsLocal();
                return;
            }
            $.ajax({
                url: '<?= base_url("api/salary-structure/calculate") ?>',
                type: 'POST',
                headers: { 'Authorization': `Bearer ${localStorage.getItem('token') || ''}` },
                data: {
                    gross_salary: gross,
                    salary_group_id: sgId
                },
                success: function (res) {
                    if (!res || !res.data) return;
                    const d = res.data;
                    $('#emp_basic_salary').val(fmt2(d.basic_salary));
                    $('#emp_hra').val(fmt2(d.hra));
                    $('#emp_statutory_bonus').val(fmt2(d.statutory_bonus));
                    $('#emp_other_allowance').val(fmt2(d.other_allowance));
                    $('#emp_pf_employee').val(fmt2(d.pf_employee));
                    $('#emp_esic_employee').val(fmt2(d.esic_employee));
                    $('#emp_professional_tax').val(fmt2(d.professional_tax));
                    $('#emp_pf_employer').val(fmt2(d.pf_employer));
                    $('#emp_esic_employer').val(fmt2(d.esic_employer));
                    $('#emp_total_employee_deductions').val(fmt2(d.total_employee_deductions));
                    $('#emp_total_employer_contributions').val(fmt2(d.total_employer_contributions));
                    $('#emp_company_ctc').val(fmt2(d.company_ctc));
                    $('#emp_annual_company_ctc').val(fmt2(d.annual_company_ctc));
                }
            });
        }

        // Load Salary Groups dropdown
        $.getJSON('<?= base_url("salary-groups") ?>', function (res) {
            const list = (res && res.data) ? res.data : [];
            let html = '<option value="">-- Select Salary Group --</option>';
            list.forEach(function (g) {
                html += `<option value="${g.id}">${$('<div>').text(g.name || '').html()}</option>`;
            });
            $sg.html(html);
            if (pendingGroupId) {
                $sg.val(pendingGroupId);
            }
        });

        let calcTimer = null;
        $('#salary').on('input change', function () {
            clearTimeout(calcTimer);
            calcTimer = setTimeout(fetchCalculatedBreakdown, 250);
        });
        $sg.on('change', fetchCalculatedBreakdown);
        $(document).on('input change', '.js-emp-ctc-input', recalcTotalsLocal);
    })();

    document.addEventListener('DOMContentLoaded', function () {
        function initEmpSelect2() {
            if (window.jQuery && $.fn.select2) {
                $('form select').select2({
                    width: '100%',
                    language: {
                        noResults: function () {
                            return 'No results found';
                        }
                    }
                }).on('select2:select select2:clear', function () {
                    this.dispatchEvent(new Event('change'));
                });
            }
        }
        if (window.jQuery && $.fn.select2) {
            initEmpSelect2();
        } else if (window.jQuery) {
            $.getScript('<?= base_url('assets/vendors/select2/select2.min.js') ?>', initEmpSelect2);
        }
    });
</script>

<?= $this->endSection() ?>
