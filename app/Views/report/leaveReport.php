<?= $this->extend("layout") ?>
<?= $this->section("content") ?>

<link rel="stylesheet" href="<?= base_url(env("ImagePath") . "assets/css/empreport.css") ?>">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .capitalize-text {
        text-transform: capitalize;
    }

    .reporstmagin {
        margin-top: 47px !important;
    }

    @media (max-width: 767px) {
        .attendenceall {
            font-size: 12px !important;
            padding: 5px !important;
            margin-top: 5px !important;
        }

        .cart-sm-title {
            font-size: 12px !important;
            margin-bottom: 5px !important;
        }

        .btnpdingam {
            padding: 5.3px !important;
            font-size: 12px !important;
        }
    }

    @media (min-width: 768px) {
        .col-md-3 {
            flex: 0 0 auto !important;
            width: 21% !important;
        }
    }
</style>

<div class="filter-section">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="header-controls">
            <h4 class="card-title fw-bolder mb-0">Leave Report</h4>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn hr-btnbg btnpdingam export-page-btn" data-table="#leaveTable" data-filename="Leave_Report" style="white-space: nowrap;">
                <i class="mdi mdi-file-excel iconfontsize"></i> Export
            </button>
            <button class="btn hr-btnbg btnpdingam" style="white-space: nowrap;" onclick="fetchLeaveReport()">Generate Report</button>
        </div>
    </div>


    <!-- Filter Form -->
    <div id="filters-row" class="row g-3">

        <!-- Department -->
        <div class="col-12 col-sm-6 col-md-3">
            <label for="department_id" class="form-label">Department:</label>
            <select class="form-select" id="department_id" onchange="loadEmployees(this.value)">
                <option value="">All Departments</option>
                <?php foreach ($departments as $department): ?>
                    <option value="<?= $department['id'] ?>"><?= $department['department_name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Employee/HR -->
        <div class="col-12 col-sm-6 col-md-3">
            <label for="user_id" class="form-label">Employee/HR:</label>
            <select class="form-select" id="user_id" onchange="fetchLeaveReport()">
                <option value="">All Employees</option>
            </select>
        </div>

        <!-- Leave Type -->
        <div class="col-12 col-sm-6 col-md-3">
            <label for="leave_type" class="form-label">Leave Type:</label>
            <select class="form-select" id="leave_type" onchange="fetchLeaveReport()">
                <option value="">All Types</option>
                <?php foreach ($leaveTypes as $type): ?>
                    <option value="<?= $type["id"] ?>"><?= esc($type["leave_type"]) ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <!-- Status -->
        <div class="col-12 col-sm-6 col-md-3">
            <label for="status" class="form-label">Status:</label>
            <select class="form-select" id="status" onchange="fetchLeaveReport()">
                <option value="">All Status</option>
                <option value="pending">Pending</option>
                <option value="approved">Approved</option>
                <option value="rejected">Rejected</option>
            </select>
        </div>

        <!-- Year -->
        <div class="col-12 col-sm-6 col-md-3">
            <label class="form-label">Year:</label>
            <select id="year" name="year" class="form-select" onchange="fetchLeaveReport()">
                <option value="">All Years</option>
                <?php
                $currentYear = date('Y');
                for ($i = $currentYear; $i >= $currentYear - 10; $i--): ?>
                    <option value="<?= $i ?>" <?= $i == $currentYear ? 'selected' : '' ?>><?= $i ?></option>
                <?php endfor; ?>
            </select>
        </div>

        <!-- Month -->
        <div class="col-12 col-sm-6 col-md-3">
            <label class="form-label">Month:</label>
            <select id="month" name="month" class="form-select" onchange="fetchLeaveReport()">
                <option value="">All Months</option>
                <option value="1">January</option>
                <option value="2">February</option>
                <option value="3">March</option>
                <option value="4">April</option>
                <option value="5">May</option>
                <option value="6">June</option>
                <option value="7">July</option>
                <option value="8">August</option>
                <option value="9">September</option>
                <option value="10">October</option>
                <option value="11">November</option>
                <option value="12">December</option>
            </select>
        </div>

        <!-- Start Date -->
        <div class="col-12 col-sm-6 col-md-3">
            <label for="start_date" class="form-label">From Date:</label>
            <input type="date" id="start_date" class="form-control" onchange="fetchLeaveReport()">
        </div>

        <!-- End Date -->
        <div class="col-12 col-sm-6 col-md-3">
            <label for="end_date" class="form-label">To Date:</label>
            <input type="date" id="end_date" class="form-control" onchange="fetchLeaveReport()">
        </div>
    </div>

    <!-- Chart -->
    <div class="mt-md-5 mt-3">
        <canvas id="leaveChart"></canvas>
    </div>

    <!-- Table -->
    <div class="table-responsive mt-4" id="table-section" style="display: none;">
        <table id="leaveTable" class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Employee Name</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="leave-table-body">
                <!-- Dynamic rows will be injected here -->
            </tbody>
        </table>
    </div>
</div>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

<script>
    let leaveChartInstance = null;
    let leaveDataTable = null;
    let leaveReportRequestId = 0;

    // ── CSRF token store (refreshed after every AJAX response) ──
    let csrfTokenName  = '<?= csrf_token() ?>';
    let csrfTokenValue = '<?= csrf_hash() ?>';
    function getCSRFData() { let d = {}; d[csrfTokenName] = csrfTokenValue; return d; }
    function refreshCSRF(r) { if (r && r.csrfHash) csrfTokenValue = r.csrfHash; }

    // ── Load employees when department changes ──
    function loadEmployees(departmentId) {
        const sel = document.getElementById('user_id');
        sel.innerHTML = '<option value="">All Employees</option>';
        $.ajax({
            url: '<?= site_url("report/fetchEmployeesByDepartment") ?>',
            type: 'POST',
            dataType: 'json',
            data: { ...getCSRFData(), department_id: departmentId },
            success: function(response) {
                refreshCSRF(response);
                const list = response.employees || [];
                list.forEach(emp => {
                    sel.innerHTML += `<option value="${emp.id}">${emp.firstname} ${emp.lastname}</option>`;
                });
                fetchLeaveReport();
            },
            error: function(xhr) { 
                console.error('loadEmployees error:', xhr.status, xhr.responseText); 
                fetchLeaveReport();
            }
        });
    }

    /* ── Scoped validation helpers ───────────────────────────────── */
    function displayValidationMessage(inputId, message) {
        const el = document.getElementById(inputId);
        const old = el.parentNode.querySelector('.leave-validation-msg');
        if (old) old.remove();
        const div = document.createElement('div');
        div.className = 'text-danger mt-1 leave-validation-msg';
        div.innerText = message;
        el.parentNode.appendChild(div);
    }

    /* Only removes THIS page's own validation messages — NOT navbar/sidebar */
    function clearValidationMessages() {
        document.querySelectorAll('.leave-validation-msg').forEach(m => m.remove());
    }

    function getLeaveReportFilters() {
        return {
            department_id: document.getElementById('department_id').value,
            employee_id: document.getElementById('user_id').value,
            leave_type: document.getElementById('leave_type').value,
            status: document.getElementById('status').value,
            year: document.getElementById('year').value,
            month: document.getElementById('month').value,
            start_date: document.getElementById('start_date').value,
            end_date: document.getElementById('end_date').value
        };
    }

    function resetLeaveReportState() {
        const tbody = document.getElementById('leave-table-body');
        const tableSection = document.getElementById('table-section');
        const chartCanvas = document.getElementById('leaveChart');

        if (leaveDataTable) {
            leaveDataTable.clear();
            leaveDataTable.destroy();
            leaveDataTable = null;
        }

        tbody.innerHTML = '';
        tableSection.style.display = 'none';

        if (leaveChartInstance instanceof Chart) {
            leaveChartInstance.destroy();
            leaveChartInstance = null;
        }

        chartCanvas.getContext('2d').clearRect(0, 0, chartCanvas.width, chartCanvas.height);
    }

    /* ── Fetch ───────────────────────────────────────────────────── */
    function fetchLeaveReport() {
        const requestId = ++leaveReportRequestId;
        const filters = getLeaveReportFilters();
        clearValidationMessages();
        resetLeaveReportState();

        $.ajax({
            url: '<?= site_url("report/fetchLeaveReport") ?>',
            type: 'POST',
            dataType: 'json',
            data: {
                ...getCSRFData(),
                ...filters
            },
            success: function (response) {
                if (requestId !== leaveReportRequestId) {
                    return;
                }

                refreshCSRF(response);

                if (response && response.tableData && Array.isArray(response.tableData)) {
                    populateTable(response.tableData);
                    document.getElementById('table-section').style.display = 'block';
                } else {
                    document.getElementById('table-section').style.display = 'none';
                }

                if (response && response.chartData) {
                    updateChart(response.chartData);
                }
            },
            error: function (xhr) {
                if (requestId !== leaveReportRequestId) {
                    return;
                }
                console.error('Leave report error:', xhr.responseText);
            }
        });
    }

    /* ── Table ───────────────────────────────────────────────────── */
    function populateTable(data) {
        const tbody = document.getElementById('leave-table-body');
        tbody.innerHTML = '';

        if (!data.length) {
            tbody.innerHTML = '<tr><td colspan="5" class="text-center">No data available</td></tr>';
            document.getElementById('table-section').style.display = 'block';
            return;
        }

        let rowsHtml = '';
        data.forEach(row => {
            rowsHtml += `
            <tr>
                <td class="capitalize-text">${row.username || 'N/A'}</td>
                <td class="capitalize-text">${row.leave_type || 'N/A'}</td>
                <td class="capitalize-text">${row.start_date || 'N/A'}</td>
                <td class="capitalize-text">${row.end_date || 'N/A'}</td>
                <td class="capitalize-text">${row.status || 'N/A'}</td>
            </tr>`;
        });
        tbody.innerHTML = rowsHtml;

        initializeLeaveDataTable();
    }

    /* ── DataTable ───────────────────────────────────────────────── */
    function initializeLeaveDataTable() {
        if (leaveDataTable) {
            leaveDataTable.destroy();
            leaveDataTable = null;
        }
        leaveDataTable = $('#leaveTable').DataTable({
            paging: true,
            searching: true,
            ordering: true,
            info: true,
            responsive: false,   // ← false prevents the responsive crash loop
            pageLength: 10,
            displayStart: 0,
            language: {
                search: 'Search leaves:',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ leaves',
                infoEmpty: 'No leaves found',
                zeroRecords: 'No matching leaves found'
            }
        });
    }

    /* ── Chart ───────────────────────────────────────────────────── */
    function updateChart(chartData) {
        const ctx = document.getElementById('leaveChart').getContext('2d');
        if (leaveChartInstance instanceof Chart) {
            leaveChartInstance.destroy();
        }
        leaveChartInstance = new Chart(ctx, {
            type: 'bar',
            data: chartData,
            options: {
                responsive: true,
                plugins: {
                    legend: { position: 'top' },
                    title: { display: true, text: 'Leave Statistics' }
                }
            }
        });
    }


    /* NOTE: Auto-fetch removed — click "Generate Report" to load data */
    document.addEventListener("DOMContentLoaded", function() {
        fetchLeaveReport();
    });
</script>

<style>
    .select2-container--default .select2-selection--single {
        position: relative !important;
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
        white-space: nowrap;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        top: 50% !important;
        transform: translateY(-50%) !important;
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
                    width: '100%',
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
