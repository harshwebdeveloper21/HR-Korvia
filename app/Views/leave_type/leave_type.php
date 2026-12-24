<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<style>
    .select2-container:not(.select2-container--open) { width: 100% !important; }
    .select2-container--default .select2-selection--single {
        height: 38px !important;
        border-radius: 6px !important;
        border-color: #ced4da !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 36px !important;
        font-size: 13px;
        color: #1e293b;
        padding-left: 12px !important;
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
    @media (min-width: 375px) and (max-width: 667px) {
        .sm-margin {
            margin-top: 8px !important;
            /* margin-right: -8px !important; */
        }
    }
</style>
<div class="row">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Add Leave Type</h4>
                <form class="form-sample" method="POST" action="" id="LeaveForm">
                     <input type="hidden" name="<?= csrf_token() ?>" value="<?= csrf_hash() ?>" id="csrfToken">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Leave Type</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-calendar fs-5"></i></span>
                                        </div>
                                        <input type="hidden" id="id" name="id" value="">
                                        <input type="text" class="form-control" name="leave_type" id="leave_type" placeholder="Enter Leave type" />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Allow Half Day?</label>
                                <div class="col-sm-9">
                                    <select class="form-control" name="allow_half_day" id="allow_half_day">
                                        <option value="1">Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Number of leaves</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="mdi mdi-calendar-range fs-5"></i></span>
                                        </div>
                                        <input type="number" class="form-control" name="number_of_leaves" id="number_of_leaves" placeholder="Enter Total " />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-sm-3 col-form-label">Short Name</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" name="short_name" id="short_name" placeholder="e.g. CL, FL, LOP" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Attachment Required</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="attachment_required" id="attachment_required">
                                            <option value="No">No</option>
                                            <option value="Yes">Yes</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Apply on Holiday</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="apply_on_holiday" id="apply_on_holiday">
                                            <option value="No">No</option>
                                            <option value="Yes">Yes</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Applicable To</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="applicable_to" id="applicable_to">
                                            <option value="All">All</option>
                                            <option value="Male Only">Male Only</option>
                                            <option value="Female Only">Female Only</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Description</label>
                                    <div class="col-sm-9">
                                        <textarea class="form-control" name="description" id="description" rows="2" placeholder="Leave Type Description"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-sm-3 col-form-label">Status</label>
                                    <div class="col-sm-9">
                                        <select class="form-control" name="is_active" id="is_active">
                                            <option value="1">Active</option>
                                            <option value="0">Inactive</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <div class="form-group text-end sm-margin">

                        <a href="/leavetypeview" class="btn hr-btnbg">
                            Back
                        </a>
                        <button type="submit" class="btn hr-btnbg" id="submitBtn">Submit</button>
                    </div>
                    <div id="responseMessage"></div>

                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        const token = localStorage.getItem('token'); // JWT token from login
        let isEditMode = false; // Track whether we're editing
        let leaveId = null; // Store leave ID for updating

        // Check if we're editing an existing leave type
        const urlParams = new URLSearchParams(window.location.search);
        const editId = urlParams.get('id');
        if (editId) {
            isEditMode = true;
            leaveId = editId;
            fetchLeaveType(leaveId);
        }

        // Fetch LeaveType data for editing
        function fetchLeaveType(leaveId) {
            $.ajax({
                url: `/api/leavetype/${leaveId}`,
                type: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                },
                success: function(responseData) {
                    if (responseData.status === 'success') {
                        const leave = responseData.data;
                        $('#leave_type').val(leave.leave_type);
                        $('#number_of_leaves').val(leave.number_of_leaves);
                        $('#allow_half_day').val(leave.allow_half_day);
                        $('#requires_approval').val(leave.requires_approval);
                        $('#short_name').val(leave.short_name || '');
                        $('#attachment_required').val(leave.attachment_required || 'No');
                        $('#apply_on_holiday').val(leave.apply_on_holiday || 'No');
                        $('#applicable_to').val(leave.applicable_to || 'All');
                        $('#description').val(leave.description || '');
                        $('#is_active').val(leave.is_active !== undefined ? leave.is_active : '1');
                        $('#id').val(leave.id);
                        $('#submitBtn').text('Update');
                    } else {
                        Swal.fire('Error', 'Leave type not found.', 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to fetch leave type.', 'error');
                }
            });
        }

        // Handle form submission (Create/Update)
        $('#LeaveForm').on('submit', function(e) {
            e.preventDefault(); // Prevent default form submission

            // Clear previous error messages
            $('#leave_type').removeClass('is-invalid');
            $('.invalid-feedback').remove();

          const formData = new FormData(this);
        const csrfTokenName = '<?= csrf_token() ?>';
        const csrfTokenValue = $('#csrfToken').val();
        const leaveName = $('#leave_type').val().trim();

            // Basic validation
            if (leaveName === '') {
                $('#leave_type').addClass('is-invalid').after('<div class="invalid-feedback">Leave type is required.</div>');
                return; // Stop if validation fails
            }

            // Determine if we're inserting or updating
            const url = isEditMode ? `/api/leavetype/${leaveId}` : '/api/leavetype';
            const method = isEditMode ? 'POST' : 'POST'; // Both cases use POST
            $('#loader').show();

            $.ajax({
                url: url,
                type: method,
                data: formData,
                headers: {
                    'Authorization': `Bearer ${token}`,
                   
                },
                 contentType: false,
                processData: false,
                success: function(responseData) {
                    $('#loader').hide();

                    if (responseData.status === 'success') {
                        Swal.fire({
                            title: 'Success',
                            text: responseData.message,
                            icon: 'success',
                            timer: 2000,
                            showConfirmButton: false,
                            buttonsStyling: false,
                            customClass: {
                                confirmButton: 'hr-btnbg',

                            }
                        }).then(() => {
                            window.location.href = '/leavetypeview'; // Redirect to listing page
                        });

                        $('#LeaveForm')[0].reset(); // Reset form after success
                        $('#submitBtn').text('Submit'); // Reset button text
                        isEditMode = false;
                    } else {
                        Swal.fire('Error', responseData.message, 'error');
                    }
                },
                error: function(xhr) {
                    $('#loader').hide();

                    let errorMsg = 'An error occurred. Please try again later.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    Swal.fire('Error', errorMsg, 'error');
                }
            });
        });
        if (window.jQuery && $.fn.select2) {
            $('#allow_half_day, #attachment_required, #apply_on_holiday, #applicable_to, #is_active').select2({
                width: '100%',
                minimumResultsForSearch: Infinity
            }).on('select2:select', function () {
                this.dispatchEvent(new Event('change'));
            });
        }
    });
</script>
<?= $this->endSection(); ?>