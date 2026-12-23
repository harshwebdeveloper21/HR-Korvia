<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<style>
    .capitalize-text {
        text-transform: capitalize;
    }

    @media (max-width: 767px) {
        .attendenceall {
            font-size: 9px !important;
            padding: 5.2px !important;
        }

        .iconfontsize {
            font-size: 11px !important;
        }

        .cart-sm-title {
            font-size: 12px !important;
            margin-bottom: 5px !important;
        }

        .dataTables_length {
            margin-left: .1rem !important;
            margin-bottom: .5rem !important;
            font-size: 12px !important;
            float: left !important;
        }

        .dataTables_filter {
            font-size: 12px !important;
            float: left !important;
            /* margin-left: -5rem !important;  */
        }

        .col-sm-12.col-md-6 {
            flex: 0 0 25%;
            max-width: 26%;
        }

        .dataTables_filter label:before {
            content: "" !important;
        }

        #interviews-Table_length label {
            display: flex;
            align-items: center;
        }

        /* Hide the text inside the label */
        #interviews-Table_length label::first-text,
        #interviews-Table_length label::before {
            display: none !important;
        }

        /* Or a simpler and reliable trick */
        #interviews-Table_length label {
            font-size: 0;
            /* hide text */
        }

        #interviews-Table_length label input {
            font-size: 10px;
            /* reset font size for input */
        }

        #interviews-Table_filter label {
            font-size: 0;
        }

        #interviews-Table_filter input {
            font-size: 14px;
            /* Keep input font size normal */
        }

        #interviews-Table_length label {
            font-size: 0;
            /* hide all text inside the label */
        }

        #interviews-Table_length label select {
            font-size: 14px;
            /* restore font size for the dropdown */
        }

        /* .form-control {
            height: 0px !important;
        } */

        div.dataTables_wrapper div.dataTables_filter input {
            margin-left: 0.5em;
            display: inline-block;
            width: 212px !important;
            height: 29px !important
        }

        .custom-select {
            height: 26px !important;
            width: 57px !important;
        }
    }

</style>
<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">


                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
                    <h4 class="card-title mb-0">Manage Interviews</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?= base_url("/assessment") ?>" class="btn hr-btnbg attendenceall text-nowrap">
                            <i class="mdi mdi-clipboard-check-outline iconfontsize"></i> Assessments
                        </a>
                        <button type="button" id="btnExportInterviews" class="btn hr-btnbg attendenceall text-nowrap">
                            <i class="mdi mdi-file-excel iconfontsize"></i> Export
                        </button>
                        <a href="<?= base_url(
                            "/interviews",
                        ) ?>" class="btn hr-btnbg attendenceall text-nowrap">
                            <i class="mdi mdi-plus iconfontsize"></i> Add Interview
                        </a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped w-100" id="interviews-Table">
                        <thead class="table-light">
                            <tr>
                                <th>Candidate Name</th>
                                <th class="desktop-only-col">Job Title</th>
                                <th class="desktop-only-col">Convert To Employee</th>
                                <th class="desktop-only-col">Selection Status</th>
                                <th class="desktop-only-col action-column" style="width: 100px;">Action</th>
                                <th class="mobile-expand-col" style="width: 50px;">Details</th>
                            </tr>
                        </thead>
                        <tbody id="interviews-Table-Body">

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Convert To Employee Modal -->
<div class="modal fade" id="convertToEmployeeModal" tabindex="-1" aria-labelledby="convertToEmployeeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="convertToEmployeeForm">
                <div class="modal-header">
                    <h5 class="modal-title" id="convertToEmployeeModalLabel">Convert to Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="convert_interview_id" name="interview_id">
                    <div class="mb-3">
                        <label class="form-label">Branch *</label>
                        <select class="form-select shadow-none" id="convert_branch_id" name="branch_id" required>
                            <option value="">Select Branch</option>
                            <?php if(!empty($branches)): foreach ($branches as $b): ?>
                                <option value="<?= $b['id'] ?>"><?= htmlspecialchars($b['name']) ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department *</label>
                        <select class="form-select shadow-none" id="convert_department_id" name="department_id" required>
                            <option value="">Select Department</option>
                            <?php if(!empty($departments)): foreach ($departments as $d): ?>
                                <option value="<?= $d['id'] ?>"><?= htmlspecialchars($d['department_name']) ?></option>
                            <?php endforeach; endif; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn hr-btnbg text-white" id="convertSubmitBtn">Convert</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({ icon: 'success', title: <?= json_encode(session()->getFlashdata('success')) ?>, toast: true, position: 'top-end', timer: 2500, showConfirmButton: false });
    });
</script>
<?php endif; ?>
<script>
    function assessmentLink(interview, style) {
        const hasAssessment = !!interview.assessment_id;
        const href = hasAssessment
            ? `/assessment/edit/${interview.assessment_id}?from=interviews`
            : `/assessment/create?interview_id=${interview.id}&from=interviews`;
        const title = hasAssessment ? 'Edit Assessment' : 'Add Assessment';
        if (style === 'button') {
            return `<a href="${href}" class="btn btn-sm hr-btnbg"><i class="mdi mdi-clipboard-check-outline"></i> ${hasAssessment ? 'Assessment' : 'Assess'}</a>`;
        }
        const color = hasAssessment ? 'text-success' : 'text-warning';
        const icon = hasAssessment ? 'mdi-clipboard-check' : 'mdi-clipboard-plus-outline';
        return `<a href="${href}" class="${color} fs-5" title="${title}"><i class="mdi ${icon}"></i></a>`;
    }

    function assessmentPrintLinks(interview, style) {
        if (!interview.assessment_id) return '';
        const url = `/assessment/pdf/${interview.assessment_id}`;
        if (style === 'button') {
            return `<a href="${url}" target="_blank" rel="noopener" class="btn btn-sm btn-secondary text-white"><i class="mdi mdi-printer-check"></i> Assessment</a>`;
        }
        return `<a href="${url}" target="_blank" rel="noopener" class="text-secondary fs-5" title="Print Assessment"><i class="mdi mdi-printer-check"></i></a>
                <a href="${url}?download=1" class="text-info fs-5" title="Download Assessment PDF"><i class="mdi mdi-file-download-outline"></i></a>`;
    }

    function documentsLink(interview, style) {
        if (!interview.candidate_id || interview.candidate_id == 0) return '';
        const href = `/candidate-documents/${interview.candidate_id}`;
        if (style === 'button') {
            return `<a href="${href}" class="btn btn-sm btn-warning text-white"><i class="mdi mdi-file-document-multiple-outline"></i> Documents</a>`;
        }
        return `<a href="${href}" class="text-warning fs-5" title="Candidate Documents"><i class="mdi mdi-file-document-multiple-outline"></i></a>`;
    }

    document.addEventListener("DOMContentLoaded", function () {
        const token = localStorage.getItem('token'); // JWT token from login

        // Fetch interviews when the page loads
        fetch('/api/interviews', {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
            },
        })
            .then((response) => response.json())
            .then((responseData) => {
                if (responseData.status === 'success') {
                    const interviews = responseData.data;
                    let tableRows = '';

                    interviews.forEach((interview, index) => {
                        tableRows += `
                     <tr data-id="${interview.id}">
                        <td class="capitalize-text">
                            <div style="display: flex; align-items: flex-start; gap: 10px;">
                                <div style="flex: 1;">
                                    <a href="/interview/display/${interview.id}" class="text-decoration-none text-dark fw-bold">${interview.candidate_name || 'Candidate'}</a>
                                    <div class="expanded-details" id="interview-details-${interview.id}">
                                        <div class="detail-row">
                                            <span class="detail-label">Job Title:</span>
                                            <span class="detail-value">${interview.job_title || 'N/A'}</span>
                                        </div>
                                        <div class="detail-row">
                                            <span class="detail-label">Selection Status:</span>
                                            <span class="detail-value capitalize-text">${interview.selection_status || 'N/A'}</span>
                                        </div>
                                        <div class="detail-actions">
                                            ${assessmentLink(interview, 'button')}
                                            ${assessmentPrintLinks(interview, 'button')}
                                            ${documentsLink(interview, 'button')}
                                            <a href="/interview/pdf/${interview.id}" target="_blank" rel="noopener" class="btn btn-sm btn-secondary text-white"><i class="mdi mdi-printer"></i> Print</a>
                                            <a href="/interview/pdf/${interview.id}?download=1" class="btn btn-sm btn-info text-white"><i class="mdi mdi-download"></i> PDF</a>
                                            <a href="/interviews/${interview.id}" class="btn btn-sm btn-success text-white"><i class="mdi mdi-pencil"></i> Edit</a>
                                            <button type="button" class="btn btn-sm btn-danger" onclick="deleteInterviewById(${interview.id}, '${interview.status || ''}')"><i class="mdi mdi-delete"></i> Delete</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="desktop-only-col capitalize-text">${interview.job_title || 'N/A'}</td>
                        <td class="desktop-only-col py-1">
                            <select class="form-select convert-select shadow-none" data-id="${interview.id}" style="height: 32px; font-size: 12px; padding: 2px 8px;">
                                <option value="0" ${interview.convert_to_employee != 1 ? 'selected' : ''}>No</option>
                                <option value="1" ${interview.convert_to_employee == 1 ? 'selected' : ''}>Yes</option>
                            </select>
                        </td>
                        <td class="desktop-only-col capitalize-text">${interview.selection_status || 'N/A'}</td>
                        <td class="desktop-only-col">
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <a href="/interview/display/${interview.id}" class="text-primary fs-5" title="View"><i class="mdi mdi-eye"></i></a>
                                ${assessmentLink(interview, 'icon')}
                                ${assessmentPrintLinks(interview, 'icon')}
                                ${documentsLink(interview, 'icon')}
                                <a href="/interview/pdf/${interview.id}" target="_blank" rel="noopener" class="text-secondary fs-5" title="Print Interview Form"><i class="mdi mdi-printer"></i></a>
                                <a href="/interview/pdf/${interview.id}?download=1" class="text-info fs-5" title="Download Interview PDF"><i class="mdi mdi-download"></i></a>
                                <a href="/interviews/${interview.id}" class="text-success fs-5" title="Edit"><i class="mdi mdi-pencil"></i></a>
                                <a href="javascript:void(0);" class="text-danger fs-5" title="Delete"
                                   onclick="deleteInterviewById(${interview.id}, '${interview.status || ''}')">
                                   <i class="mdi mdi-delete"></i>
                                </a>
                            </div>
                        </td>
                        <td class="mobile-expand-col text-center">
                            <button type="button" class="expand-toggle" data-target="interview-details-${interview.id}" aria-label="Expand details"></button>
                        </td>
                    </tr>
                    `;
                    });
                    $('#interviews-Table-Body').html(tableRows);
                    if ($.fn.DataTable.isDataTable('#interviews-Table')) {
                        $('#interviews-Table').DataTable().clear().destroy();
                    }
                    const dt = $('#interviews-Table').DataTable({
                        order: [[0, 'asc']],
                        columnDefs: [
                            {
                                targets: [4, 5],
                                orderable: false,
                                searchable: false
                            }
                        ],
                        language: {
                            search: "",
                            searchPlaceholder: "Search"
                        }
                    });

                    dt.on('draw', function() {
                        if (typeof applyMobileTableVisibility === 'function') {
                            applyMobileTableVisibility();
                        }
                    });

                    if (typeof applyMobileTableVisibility === 'function') {
                        applyMobileTableVisibility();
                    }

                } else {
                    console.error('Failed to fetch leave types:', responseData.message);
                }
            })
            .catch((error) => {
                console.error('Error fetching leave types:', error);
            });
    });
    $(document).on('change', '.status-select', function () {
        const token = localStorage.getItem('token'); // JWT token from login
        const interviewId = $(this).data('id');
        const newStatus = $(this).val();
        const $select = $(this);
        const prevStatus = $select.data('prev-status') || $select.find('option[selected]').val(); // Store previous status

        // If the previous status was already "completed", prevent changes
        if (prevStatus === 'completed') {
            Swal.fire({
                icon: 'warning',
                title: 'Already Completed!',
                text: 'This interview has already been marked as completed and cannot be changed.',
                timer: 3000,
                showConfirmButton: false,
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'hr-btnbg',

                }
            });

            // Revert dropdown to "completed"
            $select.val('completed');
            return;
        }

        // If changing status to "completed", show confirmation popup (only first time)
        if (newStatus === 'completed') {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you really want to mark this interview as completed? This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, complete it!',
                cancelButtonText: 'No, cancel',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'hr-btnbg',
                    cancelButton: 'hr-btnbg',
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    // Proceed with status update
                    updateInterviewStatus(interviewId, newStatus, token, $select);
                } else {
                    // Revert dropdown back to previous value if cancelled
                    $select.val(prevStatus);
                }
            });
        } else {
            // Directly update status for other values
            updateInterviewStatus(interviewId, newStatus, token, $select);
        }
    });

    // Function to update interview status
    function updateInterviewStatus(interviewId, newStatus, token, $select) {
        const csrfName = $('meta[name="csrf-token"]').attr('data-name');
        const csrfHash = $('meta[name="csrf-token"]').attr('content');
        const payload = {
            status: newStatus
        };
        payload[csrfName] = csrfHash; // Add CSRF token to body
        fetch(`/api/interviews/${interviewId}/status`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(payload)
        })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Interview status updated successfully!',
                        timer: 2000,
                        showConfirmButton: false,
                        buttonsStyling: false,
                        customClass: {
                            confirmButton: 'hr-btnbg',

                        }
                    });

                    // If status is changed to "completed", prevent further changes
                    if (newStatus === 'completed') {
                        setTimeout(() => location.reload(), 2000); // Reload page after success
                    }

                    // Store the new status as the previous status
                    $select.data('prev-status', newStatus);
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: data.message || 'Failed to update status'
                    });

                    // Revert to previous status in case of failure
                    $select.val($select.data('prev-status'));
                }
            })
            .catch(error => {
                console.error('Error updating status:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'An error occurred while updating the status.'
                });

                // Revert to previous status in case of error
                $select.val($select.data('prev-status'));
            });
    }

    $(document).on('change', '.convert-select', function () {
        const interviewId = $(this).data('id');
        const newVal = $(this).val();
        const $select = $(this);
        
        if (newVal == '1') {
            // Open modal to get branch and department
            $('#convert_interview_id').val(interviewId);
            $('#convert_branch_id').val('');
            $('#convert_department_id').val('');
            $('#convertToEmployeeModal').modal('show');

            // Store reference to select so we can revert it if cancelled
            $('#convertToEmployeeModal').data('select', $select);
            $('#convertToEmployeeModal').data('prev', '0');
        } else {
            // Un-convert
            submitConversion(interviewId, '0', null, null, $select);
        }
    });

    // Revert select if modal is closed without saving
    $('#convertToEmployeeModal').on('hidden.bs.modal', function () {
        const $select = $(this).data('select');
        if ($select && $select.val() == '1') { // If it wasn't successfully saved
            $select.val($(this).data('prev'));
        }
    });

    $('#convertToEmployeeForm').on('submit', function(e) {
        e.preventDefault();
        const interviewId = $('#convert_interview_id').val();
        const branchId = $('#convert_branch_id').val();
        const departmentId = $('#convert_department_id').val();
        const $select = $('#convertToEmployeeModal').data('select');

        if(!branchId || !departmentId) {
            Swal.fire('Error!', 'Please select both branch and department.', 'error');
            return;
        }

        submitConversion(interviewId, '1', branchId, departmentId, $select);
    });

    function submitConversion(interviewId, convertVal, branchId, departmentId, $select) {
        const token = localStorage.getItem('token');
        const csrfName = $('meta[name="csrf-token"]').attr('data-name');
        const csrfHash = $('meta[name="csrf-token"]').attr('content');
        const payload = {
            convert_to_employee: convertVal,
            branch_id: branchId,
            department_id: departmentId
        };
        payload[csrfName] = csrfHash;

        fetch(`/api/interviews/${interviewId}/convert`, {
            method: 'PUT',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                $('#convertToEmployeeModal').modal('hide');
                $('#convertToEmployeeModal').data('select', null); // clear so it doesn't revert
                
                Swal.fire({
                    icon: 'success',
                    title: 'Updated!',
                    text: 'Conversion status updated successfully!',
                    timer: 1500,
                    showConfirmButton: false,
                    customClass: {
                        confirmButton: 'hr-btnbg',
                    }
                });
            } else {
                Swal.fire('Error!', data.message || 'Failed to update.', 'error');
                if($select) $select.val(convertVal == '1' ? '0' : '1');
            }
        })
        .catch(error => {
            Swal.fire('Error!', 'An unexpected error occurred.', 'error');
            if($select) $select.val(convertVal == '1' ? '0' : '1');
        });
    }



    // Function to handle interview delete — shows extra warning for completed interviews
    window.deleteInterviewById = function(interviewId, status) {
        if (!interviewId) return;
        status = (status || '').toLowerCase();
        const csrfName = $('meta[name="csrf-token"]').attr('data-name') || 'csrf_test_name';
        const csrfHash = $('meta[name="csrf-token"]').attr('content') || '';

        // Helper: actually call the delete API
        function performDelete() {
            $.ajax({
                url: `/api/interviews/${interviewId}`,
                type: 'DELETE',
                data: JSON.stringify({ [csrfName]: csrfHash }),
                contentType: 'application/json',
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('token')}`,
                    'X-CSRF-TOKEN': csrfHash
                },
                success: function(responseData) {
                    if (responseData.status === 'success') {
                        $(`tr[data-id="${interviewId}"]`).remove();
                        Swal.fire({
                            title: 'Deleted!',
                            text: 'The interview has been deleted successfully.',
                            icon: 'success',
                            buttonsStyling: false,
                            customClass: { confirmButton: 'btn hr-btnbg' }
                        });
                    } else {
                        const errorMsg = responseData.message || responseData.messages?.error || 'Only admins can delete interviews.';
                        Swal.fire({
                            title: 'Cannot Delete',
                            text: errorMsg,
                            icon: 'error',
                            buttonsStyling: false,
                            customClass: { confirmButton: 'btn hr-btnbg' }
                        });
                    }
                },
                error: function() {
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while deleting the interview.',
                        icon: 'error',
                        buttonsStyling: false,
                        customClass: { confirmButton: 'btn hr-btnbg' }
                    });
                }
            });
        }

        if (status === 'completed') {
            // ⚠️ Completed interview — show strong two-step warning
            Swal.fire({
                title: '⚠️ Warning: Completed Interview',
                html: `<p>This interview has already been <strong>completed</strong>.</p>
                       <p>Deleting it may affect onboarding and candidate records linked to this interview.</p>
                       <p><strong>Are you absolutely sure you want to proceed?</strong></p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, I understand — Delete',
                cancelButtonText: 'No, Keep It',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-danger me-2',
                    cancelButton: 'btn hr-btnbg'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    performDelete();
                }
            });
        } else {
            // Standard confirmation for scheduled / cancelled
            Swal.fire({
                title: 'Are you sure?',
                text: 'This interview record will be permanently deleted.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn hr-btnbg me-2',
                    cancelButton: 'btn hr-btnbg'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    performDelete();
                }
            });
        }
    };

    window.deleteInterview = function(event) {
        if (event) event.preventDefault();
        const anchor = event.target.closest('a') || event.target.closest('button');
        if (anchor) {
            const interviewId = anchor.getAttribute('data-id');
            const status = anchor.getAttribute('data-status');
            deleteInterviewById(interviewId, status);
        }
    };

    // 📥 Export to Excel functionality
    document.getElementById('btnExportInterviews')?.addEventListener('click', function () {
        const btn = this;
        const search = $('#interviews-Table_filter input').val() || '';
        const token = localStorage.getItem('token');

        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Exporting...';

        const queryParams = new URLSearchParams({ search: search });

        fetch(`<?= base_url('api/interview/export') ?>?${queryParams.toString()}`, {
            method: 'GET',
            headers: { 'Authorization': `Bearer ${token}` }
        })
        .then(async response => {
            btn.disabled = false;
            btn.innerHTML = '<i class="mdi mdi-file-excel iconfontsize"></i> Export';
            if (!response.ok) {
                const err = await response.json().catch(() => ({ message: 'Export failed' }));
                throw new Error(err.message || 'Export failed');
            }
            return response.blob();
        })
        .then(blob => {
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            const dateStr = new Date().toISOString().slice(0, 10);
            a.download = `Interviews_${dateStr}.xlsx`;
            document.body.appendChild(a);
            a.click();
            a.remove();
            window.URL.revokeObjectURL(url);
            Swal.fire({
                icon: 'success',
                title: 'Exported!',
                text: 'Interview list exported to Excel successfully.',
                toast: true,
                position: 'top-end',
                timer: 3000,
                showConfirmButton: false
            });
        })
        .catch(error => {
            btn.disabled = false;
            btn.innerHTML = '<i class="mdi mdi-file-excel iconfontsize"></i> Export';
            Swal.fire('Export Error', error.message || 'Failed to export interviews', 'error');
        });
    });
</script>
<style>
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
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    function initPageSelect2() {
        if (window.jQuery && $.fn.select2) {
            $('.content-wrapper select').not('.dataTables_length select').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) return;
                var $modal = $(this).closest('.modal');
                $(this).select2({
                    width: 'style',
                    dropdownParent: $modal.length ? $modal : $(document.body),
                    minimumResultsForSearch: 8,
                    language: { noResults: function () { return 'No results found'; } }
                }).on('select2:select select2:clear', function () {
                    this.dispatchEvent(new Event('change'));
                });
            });
        }
    }
    initPageSelect2();
    if (window.jQuery) $(document).on('draw.dt', initPageSelect2);
});
</script>
<?= $this->endSection() ?>