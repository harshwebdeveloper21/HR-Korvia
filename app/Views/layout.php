<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>HR Portal</title>
    <!-- plugins:css -->
    <?= $this->include('dashboard/header_link'); ?>
    <style>
        /* Deduction modals: always on top (fixes mobile popup not visible) */
        .modal-backdrop { z-index: 9998 !important; }
        .modal { z-index: 9999 !important; }
        @media (max-width: 768px) {
            .modal .modal-dialog { max-height: 90vh; overflow-y: auto; }

            /* Mobile view: padding 0 for main column containers (col-md-12, col-12, col-lg-12, stretch-card) */
            .content-wrapper > .row > .col-md-12,
            .content-wrapper > .row > .col-12,
            .content-wrapper > .row > .col-lg-12,
            .content-wrapper > .row > .col-lg-13,
            .col-lg-12.grid-margin.stretch-card,
            .col-12.grid-margin.stretch-card,
            .col-12.grid-margin {
                padding: 0 !important;
            }

            /* .col-lg-12.grid-margin.stretch-card > .card,
            .col-lg-12.grid-margin.stretch-card .card,
            .col-12.grid-margin.stretch-card > .card,
            .col-12.grid-margin.stretch-card .card {
                background: transparent !important;
                background-color: transparent !important;
                --bs-card-bg: transparent !important;
            } */

            /* Sidebar mobile header: keep logo and close button inline horizontally */
            .sidebar .sidebar-mobile-header,
            #sidebar .sidebar-mobile-header {
                display: flex !important;
                flex-direction: row !important;
                justify-content: space-between !important;
                align-items: center !important;
                width: 100% !important;
                box-sizing: border-box !important;
            }

            .sidebar .sidebar-mobile-header a,
            #sidebar .sidebar-mobile-header a {
                width: auto !important;
                max-width: none !important;
                flex: 0 0 auto !important;
                display: inline-flex !important;
                align-items: center !important;
                justify-content: center !important;
                margin: 0 !important;
                padding: 0 !important;
            }

            .sidebar .sidebar-mobile-header img,
            #sidebar .sidebar-mobile-header img {
                max-height: 35px !important;
                width: auto !important;
                max-width: 150px !important;
                object-fit: contain !important;
                flex: 0 0 auto !important;
                margin: 0 !important;
            }
        }
        @media (min-width: 992px) {
            .sidebar-mobile-header,
            #sidebar .sidebar-mobile-header {
                display: none !important;
            }
        }
        /* Global Uniform Button Styling */
        .btn-secondary, .modal-footer .btn-secondary, .btn-light-secondary {
            background-color: #6c757d !important;
            border: 2px solid #6c757d !important;
            color: #ffffff !important;
            border-radius: 4px !important;
            font-family: Poppins, sans-serif !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            padding: 6px 14px !important;
            min-height: 36px !important;
            line-height: 1.2 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            transition: all 0.2s ease !important;
        }
        .btn-secondary:hover, .btn-secondary:focus {
            background-color: #5a6268 !important;
            border-color: #545b62 !important;
            color: #ffffff !important;
        }

        .hr-btnbg, .btn-primary.hr-btnbg, button.hr-btnbg, a.hr-btnbg, .btn.hr-btnbg {
            background-color: #E66136 !important;
            border: 2px solid #F05929 !important;
            border-radius: 4px !important;
            color: #ffffff !important;
            font-family: Poppins, sans-serif !important;
            font-size: 14px !important;
            font-weight: 500 !important;
            padding: 6px 14px !important;
            height: 36px !important;
            min-height: 36px !important;
            line-height: 1.2 !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
            text-decoration: none !important;
            white-space: nowrap !important;
            transition: all 0.2s ease !important;
            box-shadow: none !important;
        }
        .hr-btnbg:hover, .hr-btnbg:focus, .hr-btnbg:active,
        .btn.hr-btnbg:hover, .btn.hr-btnbg:focus, .btn.hr-btnbg:active {
            border: 2px solid #e66136 !important;
            background-color: #ffffff !important;
            color: #e66136 !important;
            text-decoration: none !important;
        }
        .hr-btnbg i, .btn.hr-btnbg i {
            color: #ffffff !important;
            font-size: 15px !important;
            line-height: 1 !important;
            transition: color 0.2s ease !important;
        }
        .hr-btnbg:hover i, .hr-btnbg:focus i, .hr-btnbg:active i,
        .btn.hr-btnbg:hover i, .btn.hr-btnbg:focus i, .btn.hr-btnbg:active i {
            color: #e66136 !important;
        }
        .hr-btnbg:disabled, .hr-btnbg[disabled] {
            background-color: #f0845a !important;
            border-color: #f0845a !important;
            color: #ffffff !important;
            opacity: 0.8 !important;
            cursor: not-allowed !important;
        }

        .interviewsmbtn {
            font-size: 14px !important;
            padding: 6px 16px !important;
            min-height: 36px !important;
        }

        /* ══════════════════════════════════════════════════════
           Sidebar Sub-menu (Dropdown) Compact & Clean Hierarchy
           ══════════════════════════════════════════════════════ */
        .sidebar .nav.sub-menu {
            margin: 0 12px 6px 26px !important;
            padding: 4px 0 6px 0 !important;
            list-style: none !important;
            background: #fafafa !important;
            border-radius: 0 0 10px 10px !important;
            border-left: 2px solid rgba(230, 97, 54, 0.25) !important;
        }

        .sidebar .nav.sub-menu .nav-item {
            position: relative !important;
            margin: 1px 0 !important;
            padding: 0 !important;
        }

        .sidebar .nav.sub-menu .nav-item::before {
            content: "" !important;
            position: absolute !important;
            left: 12px !important;
            top: 50% !important;
            transform: translateY(-50%) !important;
            width: 5px !important;
            height: 5px !important;
            border-radius: 50% !important;
            background: #94a3b8 !important;
            margin: 0 !important;
            transition: all 0.2s ease !important;
            z-index: 1 !important;
        }

        .sidebar .nav.sub-menu .nav-item:hover::before,
        .sidebar .nav.sub-menu .nav-item:has(.nav-link.active)::before {
            background: #E66136 !important;
            transform: translateY(-50%) scale(1.3) !important;
        }

        .sidebar .nav.sub-menu .nav-item .nav-link {
            display: flex !important;
            align-items: center !important;
            padding: 6px 12px 6px 26px !important;
            font-size: 13px !important;
            line-height: 1.35 !important;
            color: #475569 !important;
            font-weight: 500 !important;
            border-radius: 6px !important;
            height: auto !important;
            white-space: normal !important;
            transition: all 0.18s ease !important;
        }

        .sidebar .nav.sub-menu .nav-item .nav-link:hover {
            color: #E66136 !important;
            background: rgba(230, 97, 54, 0.08) !important;
        }

        .sidebar .nav.sub-menu .nav-item .nav-link.active {
            color: #E66136 !important;
            font-weight: 600 !important;
            background: rgba(230, 97, 54, 0.1) !important;
        }

        /* Submenu Flyout in Minimized/Icon-Only Sidebar Mode */
        body.sidebar-icon-only .sidebar .nav.sub-menu {
            margin: 0 !important;
            padding: 8px 0 !important;
            border-left: none !important;
            border-radius: 8px !important;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.12) !important;
            background: #ffffff !important;
        }

        body.sidebar-icon-only .sidebar .nav.sub-menu .nav-item::before {
            display: none !important;
        }

        body.sidebar-icon-only .sidebar .nav.sub-menu .nav-item .nav-link {
            padding: 8px 18px !important;
        }

        /* ══════════════════════════════════════════════════════════════════════════
           Global Fix for Input Groups & Prepend/Append Icons Alignment
           ══════════════════════════════════════════════════════════════════════════ */
        .input-group {
            position: relative;
            display: flex !important;
            flex-wrap: nowrap !important;
            align-items: stretch !important;
            width: 100% !important;
        }

        .input-group > .input-group-prepend,
        .input-group > .input-group-append,
        .input-group-prepend,
        .input-group-append {
            display: flex !important;
            align-items: stretch !important;
            margin: 0 !important;
        }

        .input-group-prepend .input-group-text,
        .input-group-append .input-group-text,
        .input-group > .input-group-text {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            height: auto !important;
            min-height: 38px !important;
            padding: 0.375rem 0.75rem !important;
            background-color: #E66136 !important;
            color: #ffffff !important;
            border: 1px solid #dee2e6 !important;
        }

        .input-group-prepend .input-group-text,
        .input-group > .input-group-text:first-child {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
            border-top-left-radius: 4px !important;
            border-bottom-left-radius: 4px !important;
        }

        .input-group-append .input-group-text,
        .input-group > .input-group-text:last-child {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-top-right-radius: 4px !important;
            border-bottom-right-radius: 4px !important;
        }

        .input-group > .input-group-prepend ~ .form-control,
        .input-group > .input-group-prepend ~ .form-select,
        .input-group > .input-group-text ~ .form-control,
        .input-group > .input-group-text ~ .form-select {
            border-top-left-radius: 0 !important;
            border-bottom-left-radius: 0 !important;
            border-top-right-radius: 4px !important;
            border-bottom-right-radius: 4px !important;
            flex: 1 1 auto !important;
            width: 1% !important;
            min-width: 0 !important;
            height: auto !important;
            min-height: 38px !important;
        }

        .input-group > .form-control:not(:last-child),
        .input-group > .form-select:not(:last-child) {
            border-top-right-radius: 0 !important;
            border-bottom-right-radius: 0 !important;
        }

        /* ══════════════════════════════════════════════════════
           Unified Table Action Icons Standard Across Entire Portal
           ══════════════════════════════════════════════════════ */
        table td a.text-primary i,
        table td a[title*="View" i] i,
        table td .text-primary i.mdi-eye {
            color: #2563eb !important;
            transition: color 0.15s ease, transform 0.15s ease;
        }
        table td a.text-primary:hover i,
        table td a[title*="View" i]:hover i {
            color: #1d4ed8 !important;
            transform: scale(1.15);
        }

        table td a.text-warning i,
        table td button.text-warning i,
        table td a[title*="Edit" i] i,
        table td .text-warning i.mdi-pencil {
            color: #f59e0b !important;
            transition: color 0.15s ease, transform 0.15s ease;
        }
        table td a.text-warning:hover i,
        table td button.text-warning:hover i,
        table td a[title*="Edit" i]:hover i {
            color: #d97706 !important;
            transform: scale(1.15);
        }

           /* ══════════════════════════════════════════════════════
           Unified Seamless Header Styles
           ══════════════════════════════════════════════════════ */
        .navbar.default-layout {
            background: linear-gradient(135deg, #e66136, #ff7b4a) !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08) !important;
            border: none !important;
            transition: all 0.25s ease !important;
        }

        .navbar.default-layout .navbar-brand-wrapper,
        .navbar.default-layout .navbar-menu-wrapper {
            background: transparent !important;
            border: none !important;
            box-shadow: none !important;
        }

        .navbar.headerLight .welcome-text,
        .with-welcome-text .navbar.headerLight .welcome-text {
            display: block !important;
        }

        /* ── DESKTOP VIEW (>= 992px): 70px on Top -> 62px on Scroll ── */
        @media (min-width: 992px) {
            .navbar.default-layout {
                height: 70px !important;
                min-height: 70px !important;
            }

            .navbar.default-layout .navbar-brand-wrapper,
            .navbar.default-layout .navbar-menu-wrapper {
                height: 70px !important;
                min-height: 70px !important;
                transition: height 0.25s ease !important;
            }

            .navbar.default-layout .navbar-menu-wrapper .navbar-nav .nav-item .welcome-text {
                font-size: 22px !important;
                line-height: 1.3 !important;
                margin-bottom: 0 !important;
            }

            .navbar.default-layout.headerLight,
            .navbar.headerLight {
                height: 62px !important;
                min-height: 62px !important;
                max-height: 62px !important;
            }

            .navbar.headerLight .navbar-brand-wrapper,
            .navbar.headerLight .navbar-menu-wrapper {
                height: 62px !important;
                min-height: 62px !important;
                max-height: 62px !important;
            }

            .navbar .navbar-brand-wrapper {
                width: 270px !important;
                min-width: 270px !important;
                max-width: 270px !important;
                border-right: 1px solid rgba(255, 255, 255, 0.25) !important;
                padding-right: 15px !important;
            }

            .page-body-wrapper {
                padding-top: 70px !important;
                display: flex !important;
                min-height: calc(100vh - 70px) !important;
                position: relative !important;
                transition: padding-top 0.25s ease !important;
            }

            .sidebar {
                position: fixed !important;
                top: 70px !important;
                left: 0 !important;
                bottom: 0 !important;
                width: 270px !important;
                height: calc(100vh - 70px) !important;
                max-height: calc(100vh - 70px) !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                overscroll-behavior: contain !important;
                -ms-scroll-chaining: none !important;
                -webkit-overflow-scrolling: touch !important;
                z-index: 100 !important;
                background: #ffffff !important;
                border-right: 1px solid #e9ecef !important;
                transition: width 0.25s ease, transform 0.25s ease, top 0.25s ease, height 0.25s ease !important;
            }

            /* Synced Sidebar Top Offset When Header Is Scrolled (Zero Gap) */
            body.has-scrolled .sidebar,
            .navbar.headerLight ~ .page-body-wrapper .sidebar {
                top: 62px !important;
                height: calc(100vh - 62px) !important;
                max-height: calc(100vh - 62px) !important;
            }

            .sidebar .nav {
                overflow: visible !important;
                margin-bottom: 40px !important;
                padding-bottom: 30px !important;
            }

            .main-panel {
                margin-left: 270px !important;
                width: calc(100% - 270px) !important;
                min-height: calc(100vh - 70px) !important;
                transition: width 0.25s ease, margin-left 0.25s ease !important;
            }

            /* Collapsed / Minimized Sidebar */
            body.sidebar-icon-only .sidebar {
                width: 70px !important;
                overflow-y: visible !important;
                overflow-x: visible !important;
            }

            body.sidebar-icon-only .main-panel {
                margin-left: 70px !important;
                width: calc(100% - 70px) !important;
            }

            /* Hidden Sidebar */
            body.sidebar-hidden .sidebar {
                width: 0 !important;
                display: none !important;
            }

            body.sidebar-hidden .main-panel {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }

        /* ── MOBILE & TABLET VIEW (< 992px): Constant Fixed Height (62px) On Load & On Scroll ── */
        @media (max-width: 991.98px) {
            .navbar.default-layout,
            .navbar.headerLight,
            .navbar.default-layout .navbar-brand-wrapper,
            .navbar.headerLight .navbar-brand-wrapper,
            .navbar.default-layout .navbar-menu-wrapper,
            .navbar.headerLight .navbar-menu-wrapper {
                height: 62px !important;
                min-height: 62px !important;
                max-height: 62px !important;
            }

            .navbar.default-layout {
                padding: 0 10px !important;
                display: flex !important;
                flex-direction: row !important;
                align-items: center !important;
                justify-content: space-between !important;
            }

            .navbar .navbar-brand-wrapper {
                width: auto !important;
                min-width: auto !important;
                max-width: none !important;
                padding: 0 !important;
                display: flex !important;
                align-items: center !important;
                background: transparent !important;
                border: none !important;
                border-right: none !important;
                flex: 0 0 auto !important;
            }

            .navbar .navbar-menu-wrapper {
                width: auto !important;
                min-width: auto !important;
                flex: 1 1 auto !important;
                background: transparent !important;
                border: none !important;
                padding: 0 !important;
                display: flex !important;
                align-items: center !important;
                justify-content: flex-end !important;
            }

            .page-body-wrapper {
                padding-top: 62px !important;
                min-height: calc(100vh - 62px) !important;
            }

            .content-wrapper {
                padding: 1.25rem 0.85rem 1.5rem 0.85rem !important;
            }

            /* Compact Mobile Pages (full-width cards without redundant outer/inner gaps) */
            .content-wrapper:has(.hr-compact-mobile-page) {
                padding: 0 0 74px 0 !important;
                overflow-x: clip !important;
            }
            .hr-compact-mobile-page {
                padding: 0 !important;
                margin-left: 0 !important;
                margin-right: 0 !important;
                margin-top: 0 !important;
                margin-bottom: 0 !important;
            }
            .hr-compact-mobile-page > [class*="col-"] {
                padding: 0 !important;
                margin-bottom: 0 !important;
            }
            .hr-compact-mobile-page > h4,
            .hr-compact-mobile-page > .d-flex {
                padding: 10px 12px 6px 12px !important;
                margin-bottom: 0 !important;
                background: #ffffff;
            }
            .hr-compact-mobile-page > .card,
            .hr-compact-mobile-page > [class*="col-"] > .card,
            .hr-compact-mobile-page .elb-card,
            .hr-compact-mobile-page .mpr-card,
            .hr-compact-mobile-page .mpo-card,
            .hr-compact-mobile-page .wa-card,
            .hr-compact-mobile-page .ma-card,
            .hr-compact-mobile-page .aa-card {
                margin: 0 0 8px 0 !important;
                border-radius: 0 !important;
                box-shadow: none !important;
                border-left: 0 !important;
                border-right: 0 !important;
            }
            .hr-compact-mobile-page > .card:last-child,
            .hr-compact-mobile-page > [class*="col-"] > .card:last-child,
            .hr-compact-mobile-page .elb-card:last-child,
            .hr-compact-mobile-page .mpr-card:last-child,
            .hr-compact-mobile-page .mpo-card:last-child,
            .hr-compact-mobile-page .wa-card:last-child,
            .hr-compact-mobile-page .ma-card:last-child,
            .hr-compact-mobile-page .aa-card:last-child {
                margin-bottom: 0 !important;
            }
            .hr-compact-mobile-page > .card > .card-body,
            .hr-compact-mobile-page > [class*="col-"] > .card > .card-body {
                padding: 12px 12px 14px 12px !important;
            }
            .hr-compact-mobile-page .elb-card,
            .hr-compact-mobile-page .mpr-card,
            .hr-compact-mobile-page .mpo-card,
            .hr-compact-mobile-page .wa-card,
            .hr-compact-mobile-page .ma-card,
            .hr-compact-mobile-page .aa-card {
                padding: 12px !important;
            }
            .hr-compact-mobile-page .row.g-3 {
                --bs-gutter-x: 0.6rem;
                --bs-gutter-y: 0.6rem;
            }
            .hr-compact-mobile-page .mb-4 {
                margin-bottom: 0.75rem !important;
            }
            .hr-compact-mobile-page .mb-3 {
                margin-bottom: 0.6rem !important;
            }

            .sidebar {
                position: fixed !important;
                top: 0 !important;
                bottom: 0 !important;
                height: 100vh !important;
                max-height: 100vh !important;
                overflow-y: auto !important;
                overflow-x: hidden !important;
                overscroll-behavior: contain !important;
                -webkit-overflow-scrolling: touch !important;
                z-index: 1050 !important;
            }

            .main-panel {
                margin-left: 0 !important;
                width: 100% !important;
            }
        }

        /* Sleek Modern Custom Scrollbar for Sidebar */
        .sidebar {
            scrollbar-width: thin;
            scrollbar-color: rgba(230, 97, 54, 0.25) transparent;
        }

        .sidebar:hover {
            scrollbar-color: rgba(230, 97, 54, 0.5) transparent;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(0, 0, 0, 0.12);
            border-radius: 6px;
        }

        .sidebar:hover::-webkit-scrollbar-thumb {
            background: rgba(230, 97, 54, 0.4);
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #e66136;
        }

        /* Shared Contained Select Dropdown (prevents oversized OS native popup on mobile) */
        .hr-select-wrap {
            position: relative;
            width: 100%;
        }
        .hr-select-native {
            position: absolute !important;
            inset: 0 !important;
            width: 1px !important;
            height: 1px !important;
            opacity: 0 !important;
            pointer-events: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .hr-select-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-align: left;
            cursor: pointer;
            background-color: #ffffff;
            padding-right: 2.1rem;
        }
        .hr-select-trigger:disabled {
            background-color: #e9ecef;
            opacity: 0.75;
            cursor: not-allowed;
        }
        .hr-select-trigger .hr-select-label {
            display: block;
            width: 100%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .hr-select-menu {
            position: absolute;
            top: calc(100% + 4px);
            left: 0;
            right: 0;
            width: 100%;
            max-width: 100%;
            max-height: 230px;
            overflow-y: auto;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.14);
            padding: 4px;
            z-index: 1060;
            display: none;
        }
        .hr-select-wrap.open .hr-select-menu {
            display: block;
        }
        .hr-select-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            width: 100%;
            text-align: left;
            border: 0;
            background: transparent;
            color: #1e293b;
            font-size: 13px;
            font-weight: 500;
            padding: 7px 10px;
            border-radius: 6px;
            cursor: pointer;
        }
        .hr-select-option:hover,
        .hr-select-option:focus-visible {
            background: #f1f5f9;
            color: #0f172a;
            outline: none;
        }
        .hr-select-option.active {
            background: #ecfdf5;
            color: var(--hr-primary-text, #0b3d2e);
            font-weight: 600;
        }

    </style>
<link rel="stylesheet" href="<?= base_url('assets/vendors/select2/select2.min.css') ?>">
<style>
    .select2-dropdown {
        border: 1px solid #e2e8f0 !important;
        border-radius: 12px !important;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12) !important;
        padding: 6px !important;
        margin-top: 4px !important;
        overflow: hidden;
        z-index: 1060 !important;
    }
    .select2-container--default .select2-search--dropdown { padding: 4px 4px 8px !important; }
    .select2-container--default .select2-search--dropdown .select2-search__field {
        border: 1px solid #d8e0e8 !important;
        border-radius: 8px !important;
        padding: 6px 10px !important;
        font-size: 13px !important;
        outline: none !important;
    }
    .select2-container--default .select2-search--dropdown .select2-search__field:focus { border-color: #0b3d2e !important; }
    .select2-container--default .select2-results__options { max-height: 250px !important; overflow-y: auto !important; }
    .select2-container--default .select2-results__option {
        border-radius: 8px;
        padding: 8px 12px !important;
        font-size: 13px !important;
        color: #1e293b;
    }
    body .select2-container--default .select2-results__option--highlighted.select2-results__option--selectable,
    body .select2-container--default .select2-results__option--highlighted[aria-selected],
    body .select2-container--default .select2-results__option--highlighted,
    body .select2-container--default .select2-results__option[aria-selected="true"] {
        background-color: #ecfdf5 !important;
        color: #0b3d2e !important;
        font-weight: 600;
    }
    @media (max-width: 991.98px) {
        .content-wrapper { padding-top: 10px !important; }
        .content-wrapper > .container-fluid.py-3 { padding-top: 0 !important; }
    }
</style>
</head>

<body class="with-welcome-text">
<div id="loader">
    <div class="loader-dots">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>
    <div class="container-scroller">
        <!-- partial:partials/_navbar.html -->
        <?= $this->include('dashboard/navbar.php'); ?>
        <!-- partial -->
        <div class="container-fluid page-body-wrapper">
            <!-- partial:partials/_sidebar.html -->
            <?= $this->include('dashboard/sidebar.php'); ?>
            <!-- partial -->
            <div class="main-panel">
                <div class="content-wrapper">
                    <?= $this->renderSection('content'); ?>
                </div>

                <?= $this->include('dashboard/footer.php'); ?>
                <!-- partial -->
            </div>
            <!-- main-panel ends -->
        </div>
        <!-- page-body-wrapper ends -->
    </div>
    <?= $this->include('dashboard/mobile_bottom_nav.php'); ?>
    <?= $this->include('dashboard/global_search_modal.php'); ?>
    <?= $this->include('dashboard/footer_link.php'); ?>
    <script>
    (function () {
        function closeAllKorviaSelects(exceptWrap) {
            document.querySelectorAll('.hr-select-wrap.open').forEach(function (w) {
                if (w === exceptWrap) return;
                w.classList.remove('open');
                var trig = w.querySelector('.hr-select-trigger');
                if (trig) trig.setAttribute('aria-expanded', 'false');
                var host = w.closest('.ad-card, .fd-filter-card, .ed-filter-card, .idc-employee');
                if (host) {
                    host.style.position = '';
                    host.style.zIndex = '';
                }
            });
        }

        window.enhanceKorviaSelect = function (target) {
            var list = [];
            if (!target) return;
            if (typeof target === 'string') {
                list = Array.from(document.querySelectorAll(target));
            } else if (target instanceof HTMLSelectElement) {
                list = [target];
            } else if (target.length !== undefined) {
                list = Array.from(target);
            }

            list.forEach(function (nativeSelect) {
                if (!nativeSelect || nativeSelect.tagName !== 'SELECT') return;
                if (nativeSelect.dataset.korviaSelectInit === '1' || nativeSelect.multiple) return;
                nativeSelect.dataset.korviaSelectInit = '1';

                var wrap = document.createElement('div');
                wrap.className = 'hr-select-wrap';
                nativeSelect.parentNode.insertBefore(wrap, nativeSelect);
                wrap.appendChild(nativeSelect);

                var baseClass = nativeSelect.className
                    .replace(/\bhr-select-native\b/g, '')
                    .trim();
                nativeSelect.classList.add('hr-select-native');
                nativeSelect.tabIndex = -1;
                nativeSelect.setAttribute('aria-hidden', 'true');

                var trigger = document.createElement('button');
                trigger.type = 'button';
                trigger.className = (baseClass || 'form-select form-select-sm') + ' hr-select-trigger';
                trigger.setAttribute('aria-haspopup', 'listbox');
                trigger.setAttribute('aria-expanded', 'false');

                var labelSpan = document.createElement('span');
                labelSpan.className = 'hr-select-label';
                trigger.appendChild(labelSpan);

                var menu = document.createElement('div');
                menu.className = 'hr-select-menu';
                menu.setAttribute('role', 'listbox');

                wrap.appendChild(trigger);
                wrap.appendChild(menu);

                function renderOptions() {
                    trigger.disabled = Boolean(nativeSelect.disabled);
                    menu.innerHTML = '';
                    var selectedVal = nativeSelect.value;
                    var selectedText = '';

                    Array.from(nativeSelect.options).forEach(function (opt) {
                        var isSelected = (opt.value === selectedVal);
                        if (isSelected) selectedText = opt.textContent;
                        if (opt.hidden) return;

                        var btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'hr-select-option' + (isSelected ? ' active' : '');
                        btn.setAttribute('role', 'option');
                        btn.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                        btn.disabled = Boolean(opt.disabled);

                        var optSpan = document.createElement('span');
                        optSpan.className = 'text-truncate';
                        optSpan.textContent = opt.textContent;
                        btn.appendChild(optSpan);

                        if (isSelected && opt.value !== '') {
                            var chk = document.createElement('i');
                            chk.className = 'mdi mdi-check';
                            btn.appendChild(chk);
                        }

                        btn.addEventListener('click', function () {
                            if (nativeSelect.disabled || opt.disabled) return;
                            var changed = (nativeSelect.value !== opt.value);
                            nativeSelect.value = opt.value;
                            renderOptions();
                            closeAllKorviaSelects(null);
                            if (changed) {
                                nativeSelect.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        });

                        menu.appendChild(btn);
                    });

                    if (!selectedText && nativeSelect.options.length > 0) {
                        var firstVisible = Array.from(nativeSelect.options).find(function (o) { return !o.hidden; });
                        if (firstVisible) selectedText = firstVisible.textContent;
                    }
                    labelSpan.textContent = selectedText;
                }

                nativeSelect._korviaRefreshSelect = renderOptions;
                nativeSelect.addEventListener('change', renderOptions);

                if (typeof MutationObserver !== 'undefined') {
                    var obs = new MutationObserver(renderOptions);
                    obs.observe(nativeSelect, {
                        childList: true,
                        subtree: true,
                        attributes: true,
                        attributeFilter: ['disabled', 'hidden']
                    });
                }

                trigger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    if (nativeSelect.disabled) return;
                    var willOpen = !wrap.classList.contains('open');
                    closeAllKorviaSelects(willOpen ? wrap : null);
                    wrap.classList.toggle('open', willOpen);
                    trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                    var host = wrap.closest('.ad-card, .fd-filter-card, .ed-filter-card, .idc-employee');
                    if (host) {
                        host.style.position = willOpen ? 'relative' : '';
                        host.style.zIndex = willOpen ? '60' : '';
                    }
                });

                renderOptions();
            });
        };

        document.addEventListener('click', function (e) {
            if (!e.target.closest('.hr-select-wrap')) {
                closeAllKorviaSelects(null);
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllKorviaSelects(null);
            }
        });
    })();
    </script>
    <script src="<?= base_url('assets/vendors/select2/select2.min.js') ?>"></script>
    <script>
        document.addEventListener('scroll', function (e) {
            if (e && e.target && e.target.nodeType === 1 && (e.target.closest('.select2-container') || e.target.closest('.hr-select-menu'))) return;
            document.querySelectorAll('.hr-select-wrap.open').forEach(function (wrap) {
                wrap.classList.remove('open');
            });
            if (!document.querySelector('.select2-container--open')) return;
            if (window.jQuery && $.fn.select2) {
                $('.select2-hidden-accessible').each(function () {
                    try {
                        var inst = $(this).data('select2');
                        if (inst && typeof inst.isOpen === 'function' && inst.isOpen()) {
                            $(this).select2('close');
                        }
                    } catch (err) {}
                });
            }
            if (document.querySelector('.select2-container--open')) {
                document.body.dispatchEvent(new MouseEvent('mousedown', { bubbles: true, cancelable: true }));
            }
        }, true);
    </script>
    <?= $this->renderSection('scripts'); ?>
<?php
    $appBasePath = rtrim((string) parse_url(base_url(), PHP_URL_PATH), '/');
    if ($appBasePath !== '' && $appBasePath !== '/') :
?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var basePath = <?= json_encode($appBasePath) ?>;
    document.querySelectorAll('a[href^="/"]').forEach(function(a) {
        var href = a.getAttribute('href');
        if (href && !href.startsWith('//') && !href.startsWith(basePath + '/') && href !== basePath) {
            a.setAttribute('href', basePath + href);
        }
    });
});
</script>
<?php endif; ?>
</body>

</html>