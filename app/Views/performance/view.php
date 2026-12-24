<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<style>
    .capitalize-text {
        text-transform: capitalize;
    }

    @media (max-width: 767px) {
        .attendenceall {
            font-size: 8px !important;
            padding: 6px !important;
        }

        .iconfontsize {
            font-size: 11px !important;
        }

        .cart-sm-title {
            font-size: 12px !important;
            margin-bottom: 5px !important;
        }
    }
</style>
<div class="row">
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">


                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-2 mb-3">
                    <h4 class="card-title mb-0">Manage Performances</h4>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" id="btnExportPerformance" class="btn hr-btnbg attendenceall text-nowrap">
                            <i class="mdi mdi-file-excel iconfontsize"></i> Export
                        </button>
                        <?php $role = session()->get("role"); ?>
                        <?php if ($role !== "employee"): ?>
                            <a href="<?= base_url(
                                "/performance",
                            ) ?>" class="btn hr-btnbg attendenceall text-nowrap">
                                <i class="mdi mdi-plus iconfontsize"></i> Add Performance
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped w-100" id="performance-table">
                        <thead>
                            <tr>
                                <th>Employee Name</th>
                                <th class="desktop-only-col">Review Date</th>
                                <th class="desktop-only-col">Designation</th>
                                <th class="desktop-only-col">Rating</th>
                                <th style="display: none;">Created At</th>
                                <th class="desktop-only-col">Action</th>
                                <th class="mobile-expand-col" style="width: 50px;">Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Dynamic Rows will be appended here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        const token = localStorage.getItem('token');

        function getUserRole() {
            let payload = JSON.parse(atob(token.split('.')[1])); // Decode JWT
            return payload.role; // Extract user role
        }

        function fetchPerformance() {
            $.ajax({
                url: '<?= base_url("/api/performance/getAll") ?>',
                type: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json',
                },
                success: function(response) {
                    if (response.status === 'success' && response.data) {
                        const performances = response.data;
                        let tableRows = '';
                        let userRole = getUserRole(); // Get role from JWT
                        var baseImagePath = "<?= base_url(env("ImagePath")) ?>";
                        performances.forEach((performance, index) => {
                            let imageUrl = performance.profile_image ?
                                `/upload/${performance.profile_image}` :
                                `${baseImagePath}upload/1789966027_54c5a38ccda20f7c2bac.jpg`;

                            // Desktop action buttons
                            let actionButtons = '';
                            if (userRole !== 'employee') {
                                actionButtons = `
                                <a href="/performance/profile/${performance.id}" class="text-primary fs-5" title="View"><i class="mdi mdi-eye"></i></a>
                                <a href="/performance/${performance.id}" class="text-warning fs-5" title="Edit"><i class="mdi mdi-pencil"></i></a>
                                <a href="javascript:void(0);" class="text-danger fs-5" title="Delete" onclick="deletePerformanceRecord(${performance.id})"><i class="mdi mdi-delete"></i></a>
                            `;
                            } else {
                                actionButtons = `
                                <a href="/performance/profile/${performance.id}" class="text-primary fs-5" title="View"><i class="mdi mdi-eye"></i></a>
                            `;
                            }

                            // Mobile expanded details HTML
                            let mobileActionsHtml = '';
                            if (userRole !== 'employee') {
                                mobileActionsHtml = `
                                    <div class="detail-actions">
                                        <a href="/performance/profile/${performance.id}" class="btn btn-sm btn-primary" title="View"><i class="mdi mdi-eye"></i> View</a>
                                        <a href="/performance/${performance.id}" class="btn btn-sm btn-warning" title="Edit"><i class="mdi mdi-pencil"></i> Edit</a>
                                        <button type="button" class="btn btn-sm btn-danger" onclick="deletePerformanceRecord(${performance.id})"><i class="mdi mdi-delete"></i> Delete</button>
                                    </div>
                                `;
                            } else {
                                mobileActionsHtml = `
                                    <div class="detail-actions">
                                        <a href="/performance/profile/${performance.id}" class="btn btn-sm btn-primary" title="View"><i class="mdi mdi-eye"></i> View</a>
                                    </div>
                                `;
                            }

                            tableRows += `
                            <tr data-id="${performance.id}" class="main-row">
                                <td class="py-1">
                                    <div style="display: flex; align-items: flex-start; gap: 10px;">
                                        <a href="/performance/profile/${performance.id}" class="text-decoration-none">
                                            <img src="${imageUrl}"
                                                alt="Profile"
                                                style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                        </a>
                                        <div style="flex: 1;">
                                            <a href="/performance/profile/${performance.id}" class="text-decoration-none text-dark">
                                                <span class="capitalize-text">${performance.employee_name}</span>
                                            </a>
                                            <div class="expanded-details" id="details-${performance.id}">
                                                <div class="detail-row">
                                                    <span class="detail-label">Designation:</span>
                                                    <span class="detail-value">${performance.designation_name}</span>
                                                </div>
                                                <div class="detail-row">
                                                    <span class="detail-label">Rating:</span>
                                                    <span class="detail-value">${performance.rating}/10</span>
                                                </div>
                                                <div class="detail-row">
                                                    <span class="detail-label">Review Date:</span>
                                                    <span class="detail-value">${performance.review_date}</span>
                                                </div>
                                                ${mobileActionsHtml}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="desktop-only-col">${performance.review_date}</td>
                                <td class="desktop-only-col">${performance.designation_name}</td>
                                <td class="desktop-only-col">${performance.rating}</td>
                                <td style="display: none;">${performance.created_at}</td>
                                <td class="desktop-only-col" style="display: flex; align-items: center; gap: 8px;">
                                    ${actionButtons}
                                </td>
                                <td class="mobile-expand-col text-center">
                                    <button type="button" class="expand-toggle" data-target="details-${performance.id}" aria-label="Expand details"></button>
                                </td>
                            </tr>
                        `;
                        });

                        if ($.fn.DataTable.isDataTable('#performance-table')) {
                            $('#performance-table').DataTable().clear().destroy();
                        }

                        $('#performance-table tbody').html(tableRows);
                        const dt = $('#performance-table').DataTable({
                            order: [
                                [4, 'desc']
                            ], // column index 4 = created_at
                            columnDefs: [
                                {
                                    targets: 4,
                                    visible: false,
                                    searchable: false
                                },
                                {
                                    targets: 6, // mobile expand column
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
                        Swal.fire('Error', 'Failed to load performance records', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'Failed to fetch performance records', 'error');
                }
            });
        }

        fetchPerformance();

        window.deletePerformanceRecord = function(performanceId) {
            if (!performanceId) return;

            Swal.fire({
                title: 'Are you sure?',
                text: 'This action cannot be undone!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'No, cancel!',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn hr-btnbg me-2',
                    cancelButton: 'btn hr-btnbg'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: `/api/performance/${performanceId}`,
                        type: 'POST',
                        data: { _method: 'DELETE' },
                        headers: {
                            'Authorization': `Bearer ${token}`,
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    title: 'Deleted!',
                                    text: 'The performance record has been deleted.',
                                    icon: 'success',
                                    buttonsStyling: false,
                                    customClass: {
                                        confirmButton: 'btn hr-btnbg'
                                    }
                                }).then(() => {
                                    $(`tr[data-id="${performanceId}"]`).remove();
                                });
                            } else {
                                Swal.fire({
                                    title: 'Error!',
                                    text: 'Failed to delete the performance record.',
                                    icon: 'error',
                                    buttonsStyling: false,
                                    customClass: {
                                        confirmButton: 'btn hr-btnbg'
                                    }
                                });
                            }
                        },
                        error: function() {
                            Swal.fire({
                                title: 'Error!',
                                text: 'There was an error deleting the performance record.',
                                icon: 'error',
                                buttonsStyling: false,
                                customClass: {
                                    confirmButton: 'btn hr-btnbg'
                                }
                            });
                        }
                    });
                }
            });
        };

        $(document).on('click', '.delete-performance', function(e) {
            e.preventDefault();
            deletePerformanceRecord($(this).data('id'));
        });

        // ðŸ“¥ Export to Excel functionality
        $('#btnExportPerformance').on('click', function () {
            const $btn = $(this);
            const search = $('#performance-table_filter input').val() || '';
            const token = localStorage.getItem('token');

            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Exporting...');

            const queryParams = new URLSearchParams({ search: search });

            fetch(`<?= base_url('api/performance/export') ?>?${queryParams.toString()}`, {
                method: 'GET',
                headers: { 'Authorization': `Bearer ${token}` }
            })
            .then(async response => {
                $btn.prop('disabled', false).html('<i class="mdi mdi-file-excel iconfontsize"></i> Export');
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
                a.download = `Performance_Reviews_${dateStr}.xlsx`;
                document.body.appendChild(a);
                a.click();
                a.remove();
                window.URL.revokeObjectURL(url);
                Swal.fire({
                    icon: 'success',
                    title: 'Exported!',
                    text: 'Performance reviews exported to Excel successfully.',
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    showConfirmButton: false
                });
            })
            .catch(error => {
                $btn.prop('disabled', false).html('<i class="mdi mdi-file-excel iconfontsize"></i> Export');
                Swal.fire('Export Error', error.message || 'Failed to export performance reviews', 'error');
            });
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
