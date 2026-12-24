<?php if (($part ?? '') === 'css'): ?>
<?php $expensePrimaryColor = function_exists('getPrimaryColor') ? getPrimaryColor() : '#e66136'; ?>
<link rel="stylesheet" href="<?= base_url(env('ImagePath') . 'assets/vendors/select2/select2.min.css'); ?>">
<style>
    .expense-select2-wrap .select2-container {
        width: 100% !important;
    }
    .expense-select2-wrap .select2-container--default .select2-selection--single {
        height: 38px !important;
        min-height: 38px !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 4px !important;
        background-color: #ffffff !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 30px 0 12px !important;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .expense-select2-wrap .select2-container--default.select2-container--open .select2-selection--single,
    .expense-select2-wrap .select2-container--default.select2-container--focus .select2-selection--single {
        border-color: <?= esc($expensePrimaryColor) ?> !important;
        box-shadow: 0 0 0 0.15rem rgba(230, 97, 54, 0.14) !important;
    }
    .expense-select2-wrap .select2-container--default.select2-container--disabled .select2-selection--single {
        background-color: #e9ecef !important;
        cursor: not-allowed;
    }
    .expense-select2-wrap .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #212529 !important;
        line-height: 36px !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
        font-size: 0.875rem !important;
    }
    .expense-select2-wrap .select2-container--default .select2-selection--single .select2-selection__placeholder {
        color: #6c757d !important;
    }
    .expense-select2-wrap .select2-container--default .select2-selection--single .select2-selection__arrow {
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
    .expense-select2-wrap .select2-container--default .select2-selection--single .select2-selection__arrow b {
        display: none !important;
    }
    .expense-select2-dropdown {
        border: 1px solid #cbd5e1 !important;
        border-radius: 6px !important;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.12) !important;
        overflow: hidden;
        z-index: 1060 !important;
    }
    .expense-select2-dropdown .select2-search--dropdown {
        padding: 8px !important;
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }
    .expense-select2-dropdown .select2-search--dropdown .select2-search__field {
        border: 1px solid #cbd5e1 !important;
        border-radius: 4px !important;
        padding: 6px 10px !important;
        font-size: 0.875rem !important;
        outline: none !important;
    }
    .expense-select2-dropdown .select2-search--dropdown .select2-search__field:focus {
        border-color: <?= esc($expensePrimaryColor) ?> !important;
    }
    .expense-select2-dropdown .select2-results__option {
        padding: 7px 12px !important;
        font-size: 0.875rem !important;
    }
    .expense-select2-dropdown .select2-results__option--highlighted[aria-selected],
    .expense-select2-dropdown .select2-results__option--highlighted {
        background-color: <?= esc($expensePrimaryColor) ?> !important;
        color: #ffffff !important;
    }
</style>
<?php elseif (($part ?? '') === 'js'): ?>
<script src="<?= base_url(env('ImagePath') . 'assets/vendors/select2/select2.min.js'); ?>"></script>
<script>
$(function () {
    function initExpenseSearchSelect(selector, placeholderText) {
        var $el = $(selector);
        if (!$el.length || typeof $.fn.select2 !== 'function') return;

        $el.select2({
            placeholder: placeholderText,
            width: '100%',
            minimumResultsForSearch: 0
        }).on('select2:open', function () {
            setTimeout(function () {
                var searchField = document.querySelector('.select2-container--open .select2-search__field');
                if (searchField) {
                    searchField.placeholder = 'Search...';
                }
            }, 0);
        });
    }

    initExpenseSearchSelect('#category_id', 'Select Category');
    initExpenseSearchSelect('#payment_method', 'Select Payment Method');
    initExpenseSearchSelect('#paid_by', 'Select Paid By');
});
</script>
<?php endif; ?>
