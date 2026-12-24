<?= $this->extend("layout") ?>
<?= $this->section("content") ?>
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
<style>
.status-badge{display:inline-block;padding:3px 12px;border-radius:20px;font-size:.75rem;font-weight:700;text-transform:uppercase;}
.s-submitted{background:#FEF3C7;color:#92400E;} .s-manager_approved{background:#DBEAFE;color:#1E40AF;}
.s-manager_rejected,.s-hr_rejected{background:#FEE2E2;color:#991B1B;}
.s-notice_period,.s-hr_approved{background:#D1FAE5;color:#065F46;}
.s-handover{background:#EDE9FE;color:#5B21B6;} .s-clearance{background:#FEF3C7;color:#92400E;}
.s-fnf{background:#E0F2FE;color:#075985;} .s-relieved{background:#D1FAE5;color:#065F46;}
.s-withdrawn{background:#F3F4F6;color:#374151;}
.filter-btn { border: 1px solid #E5E7EB; background: #fff; color: #4B5563; border-radius: 20px; padding: 6px 16px; font-size: 0.85rem; font-weight: 600; transition: all 0.2s ease; cursor: pointer; }
.filter-btn:hover { border-color: #E66136; color: #E66136; background: #FFF1F0; }
.filter-btn.active { background: #E66136; color: #fff; border-color: #E66136; box-shadow: 0 4px 6px -1px rgba(230, 97, 54, 0.2); }

</style>
<div class="container-fluid">
  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show"><i class="mdi mdi-check-circle me-2"></i><?= session()->getFlashdata('success') ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
  <?php endif; ?>

  <div class="d-flex align-items-center justify-content-between mb-4">
    <h4 class="mb-0 fw-bold"><i class="mdi mdi-account-group me-2" style="color:#E66136"></i>All Resignations</h4>
    <span class="badge rounded-pill" style="background:#E66136;font-size:.85rem;"><?= count($resignations) ?> Total</span>
  </div>

  <!-- Filter pills -->
  <div class="d-flex gap-2 flex-wrap mb-4">
    <button class="filter-btn active" data-filter="all">All</button>
    <?php foreach(['submitted','manager_approved','notice_period','handover','clearance','fnf','relieved'] as $s): ?>
    <button class="filter-btn" data-filter="<?= $s ?>"><?= $s === 'submitted' ? 'Pending' : ucfirst(str_replace('_',' ',$s)) ?></button>
    <?php endforeach; ?>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-body p-4">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" id="hrResTable">
          <thead style="background:#1F2937;color:#fff;">
            <tr>
              <th class="py-3 px-4">Employee</th>
              <th>Emp Code</th>
              <th>Resignation Date</th>
              <th>Final LWD</th>
              <th>Notice Days</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($resignations)): ?>
            <tr><td colspan="7" class="text-center py-5 text-muted">No resignations found.</td></tr>
            <?php else: ?>
            <?php foreach ($resignations as $r): ?>
            <tr class="data-row" data-status="<?= $r['status'] ?>">
              <td class="px-4">
                <div class="fw-semibold"><?= esc($r['employee_name'] ?? '—') ?></div>
                <small class="text-muted"><?= esc($r['email'] ?? '') ?></small>
              </td>
              <td><span class="badge bg-light text-dark"><?= esc($r['emp_code'] ?? '—') ?></span></td>
              <td><?= $r['resignation_date'] ?></td>
              <td><?= $r['final_lwd'] ?? '<span class="text-muted">TBD</span>' ?></td>
              <td><?= $r['notice_days'] ?> d<?= $r['notice_waived'] ? ' <span class="badge bg-info text-dark">Waived</span>' : '' ?></td>
              <td><span class="status-badge s-<?= $r['status'] ?>"><?= $r['status'] === 'submitted' ? 'Pending' : ucfirst(str_replace('_',' ',$r['status'])) ?></span></td>
              <td>
                <?php 
                  $tabMap = ['notice_period' => 'notice', 'handover' => 'handover', 'clearance' => 'clearance', 'fnf' => 'fnf', 'relieved' => 'fnf'];
                  $tabQuery = isset($tabMap[$r['status']]) ? '?tab=' . $tabMap[$r['status']] : '';
                ?>
                <a href="<?= base_url('/resignation/hr/detail/'.$r['id']) . $tabQuery ?>" class="btn btn-sm" style="background:#E66136;color:#fff;">
                  <i class="mdi mdi-eye me-1"></i>View
                </a>
              </td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?= $this->section('scripts') ?>
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    // Custom DataTables filter for the status tabs
    $.fn.dataTable.ext.search.push(function(settings, data, dataIndex, rowData, counter) {
        if (settings.nTable.id !== 'hrResTable') {
            return true;
        }
        
        const activeFilterBtn = document.querySelector('.filter-btn.active');
        if (!activeFilterBtn) return true;
        
        const filter = activeFilterBtn.dataset.filter;
        if (filter === 'all') return true;
        
        // Get the data-status attribute from the row node
        const rowNode = settings.aoData[dataIndex].nTr;
        if (!rowNode) return true;
        
        return rowNode.dataset.status === filter;
    });

    const table = $('#hrResTable').DataTable({
        "pageLength": 10,
        "language": {
            "emptyTable": "No resignations match the selected filter or found."
        }
    });

    document.querySelectorAll('.filter-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            table.draw();
        });
    });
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
            $('.content-wrapper select').each(function () {
                if ($(this).hasClass('select2-hidden-accessible')) return;
                var $modal = $(this).closest('.modal');
                var isDtLen = $(this).closest('.dataTables_length').length > 0;
                $(this).select2({
                    width: isDtLen ? '75px' : 'style',
                    dropdownParent: $modal.length ? $modal : $(document.body),
                    minimumResultsForSearch: isDtLen ? Infinity : 8,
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
<?= $this->endSection() ?>
