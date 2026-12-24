<?= $this->extend('layout'); ?>
<?= $this->section('content'); ?>
<style>
    .capitalize-text {
        text-transform: capitalize;
    }
</style>
<div class="row">
    <div class="col-12 grid-margin">
        <div class="card">
            <div class="card-body">

                <!-- Header: Title + Back Button -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="card-title mb-1">Template</h4>
                    </div>

                    <a href="/emp-month-view" class="btn hr-btnbg">
                        <i class="mdi mdi-arrow-left"></i> All Templates
                    </a>
                </div>

                <?php if (!empty($templates)): ?>
                    <!-- Template Title -->
                    <div class="mb-4">
                        <h5 class="fw-bold text-dark">
                            <i class="mdi mdi-file-document-outline me-1"></i>
                            <span class="capitalize-text"><?= esc($templates['title']) ?></span>
                        </h5>
                    </div>

                    <!-- Template Content -->
                    <div class="template-preview border rounded shadow-sm p-4 bg-white">
                        <div class="template-content">
                            <?= $templates['content'] ?> <!-- Render as raw HTML -->
                        </div>
                    </div>
                <?php else: ?>
                    <p>No templates found.</p>
                <?php endif; ?>

                <div id="responseMessage" class="mt-3"></div>
            </div>

        </div>
    </div>
</div>

<style>
    .input-group > .select2-container { flex: 1 1 auto !important; width: 1% !important; min-width: 0; }
    .select2-container--default .select2-selection--single {
        height: 100% !important;
        min-height: 38px;
        border-radius: 6px !important;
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
        padding-right: 34px !important;
    }
    body .select2-container--default .select2-selection--single .select2-selection__arrow {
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
    body .select2-container--default .select2-selection--single .select2-selection__arrow b { display: none !important; }
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (window.jQuery && $.fn.select2) {
        $('form select').not('.dataTables_length select').each(function () {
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
});
</script>
<?= $this->endSection(); ?>