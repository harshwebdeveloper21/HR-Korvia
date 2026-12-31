<?php

use App\Services\AdminProductPortalService;
use App\Services\AuthService;

$request = \Config\Services::request();
$authService = new AuthService($request);
$user = $authService->check();

$role = $user ? $user->role : null;

$navHelpline = (new AdminProductPortalService())->getHelpline();
$navHlActive = (string) ($navHelpline['helpline_active'] ?? '1') === '1';
$navHlNumber = trim((string) ($navHelpline['helpline_number'] ?? '+91 79846 34531'));
$navHlTel = preg_replace('/[^+\d]/', '', $navHlNumber);
$navHlWhatsapp = trim((string) ($navHelpline['whatsapp_support'] ?? $navHlNumber));
$navHlWaDigits = preg_replace('/\D/', '', $navHlWhatsapp);
$navHlEmail = trim((string) ($navHelpline['support_email'] ?? 'info@fableadtechnolabs.com'));
$navHlMonFri = trim((string) ($navHelpline['monday_friday_timing'] ?? '10:00 AM – 6:00 PM'));
$navHlSat = trim((string) ($navHelpline['saturday_timing'] ?? '10:00 AM – 1:00 PM'));
$navHlSun = trim((string) ($navHelpline['sunday_timing'] ?? 'Closed'));

$branchesList = [];
$branchModel = new \App\Models\BranchModel();
$branchesList = $branchModel->getActiveBranches();
?>
<style>   
    .helpline-modal-info-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 11px 14px;
        border-radius: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        margin-bottom: 10px;
    }
    .helpline-modal-info-row:last-child {
        margin-bottom: 0;
    }
    .check-in-out-container:not(.role-admin) #check-out-btn {
        border-radius: 18px;
        background: linear-gradient(135deg, #e66136, #ff7b4a) !important;
        color: white !important;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }
    .check-in-out-container:not(.role-admin) #check-in-btn {
        border-radius: 18px;
        background: linear-gradient(135deg, #e66136, #ff7b4a) !important;
        color: white !important;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    /* Branch Dropdown Styling */
    .navbar-branch-wrapper {
        position: relative;
        background: #ffffff;
        border: 1px solid #DFDFDF;
        border-radius: 6px;
        height: 40px;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
        transition: all 0.2s ease-in-out;
        overflow: hidden;
    }
    .navbar-branch-wrapper:hover {
        border-color: #CBD5E1;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    }
    .navbar-branch-wrapper:focus-within {
        border-color: #e66136;
        box-shadow: 0 0 0 2px rgba(230, 97, 54, 0.2);
    }
    .navbar-branch-wrapper .branch-icon {
        position: absolute;
        left: 10px;
        font-size: 18px;
        color: #e66136;
        pointer-events: none;
        z-index: 2;
        line-height: 1;
    }
    .navbar-branch-wrapper select#navbarBranchSelect {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        background: transparent !important;
        border: none !important;
        height: 40px !important;
        padding: 0 32px 0 34px !important;
        font-family: 'Manrope', -apple-system, BlinkMacSystemFont, sans-serif;
        font-size: 13.5px;
        font-weight: 600;
        color: #2D3748;
        cursor: pointer;
        min-width: 145px;
        line-height: 40px;
        box-shadow: none !important;
    }
    .navbar-branch-wrapper select#navbarBranchSelect:focus {
        outline: none !important;
        box-shadow: none !important;
    }
    .navbar-branch-wrapper select#navbarBranchSelect option {
        background-color: #ffffff;
        color: #2D3748;
        padding: 8px 12px;
        font-size: 13.5px;
        font-weight: 500;
    }
    .navbar-branch-wrapper .branch-arrow {
        position: absolute;
        right: 9px;
        font-size: 18px;
        color: #64748B;
        pointer-events: none;
        z-index: 2;
        transition: transform 0.2s ease, color 0.2s ease;
        line-height: 1;
    }
    .navbar-branch-wrapper:focus-within .branch-arrow,
    .navbar-branch-wrapper:hover .branch-arrow {
        color: #e66136;
    }
    @media (max-width: 767px) {
        .navbar-branch-wrapper {
            height: 34px;
        }
        .navbar-branch-wrapper select#navbarBranchSelect {
            height: 34px !important;
            font-size: 12px;
            min-width: 110px;
            padding: 0 24px 0 26px !important;
            line-height: 34px;
        }
        .navbar-branch-wrapper .branch-icon {
            left: 7px;
            font-size: 15px;
        }
        .navbar-branch-wrapper .branch-arrow {
            right: 6px;
            font-size: 15px;
        }
    }

    /* Desktop Logo Styling (>= 992px) */
    @media (min-width: 992px) {
        .navbar .navbar-brand-wrapper .navbar-brand img,
        .sidebar-logo {
            max-width: 195px !important;
            max-height: 47px !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            border-radius: 10px !important;
            transition: max-width 0.25s ease, max-height 0.25s ease;
        }

        /* On Scroll Logo Sizing (Compact Mode) */
        .navbar.headerLight .navbar-brand-wrapper .navbar-brand img,
        .navbar.headerLight .sidebar-logo,
        .navbar.is-scrolled .navbar-brand-wrapper .navbar-brand img,
        .navbar.is-scrolled .sidebar-logo {
            max-width: 130px !important;
            max-height: 40px !important;
        }

        .navbar .navbar-brand-wrapper {
            width: 241px !important;
            min-width: 241px !important;
            background: transparent !important;
            border: none !important;
            border-right: 1px solid rgba(255, 255, 255, 0.25) !important;
            padding-right: 15px !important;
        }
        .navbar .navbar-brand-wrapper .brand-logo {
            display: inline-block !important;
        }
        .navbar .navbar-brand-wrapper .brand-logo-mini {
            display: none !important;
        }
        .sidebar-icon-only .navbar .navbar-brand-wrapper {
            width: 70px !important;
            min-width: 70px !important;
            padding-right: 0 !important;
            border-right: none !important;
            justify-content: center !important;
        }
        .sidebar-icon-only .navbar .navbar-brand-wrapper .brand-logo,
        .sidebar-icon-only .navbar .navbar-brand-wrapper .brand-logo-mini {
            display: none !important;
        }
        .sidebar-icon-only .navbar .navbar-brand-wrapper .me-3 {
            margin-right: 0 !important;
            width: 100%;
            display: flex;
            justify-content: center;
        }
        .sidebar-icon-only .navbar .navbar-menu-wrapper {
            width: calc(100% - 70px) !important;
        }
    }

    /* Mobile & Tablet View (< 992px) - Constant Fixed 62px Header On Load & Scroll */
    @media (max-width: 991.98px) {
        .navbar.default-layout,
        .navbar.headerLight {
            height: 62px !important;
            min-height: 62px !important;
            max-height: 62px !important;
            padding: 0 10px !important;
            display: flex !important;
            flex-direction: row !important;
            flex-wrap: nowrap !important;
            align-items: center !important;
            justify-content: space-between !important;
        }
        .navbar .navbar-brand-wrapper,
        .navbar.headerLight .navbar-brand-wrapper {
            height: 62px !important;
            min-height: 62px !important;
            max-height: 62px !important;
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
        .navbar .navbar-brand-wrapper .brand-logo {
            display: inline-flex !important;
            align-items: center !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .navbar .navbar-brand-wrapper .brand-logo-mini {
            display: none !important;
        }
        .navbar .navbar-brand-wrapper .sidebar-logo,
        .sidebar-logo {
            max-width: 110px !important;
            max-height: 38px !important;
            width: auto !important;
            height: auto !important;
            object-fit: contain !important;
            border-radius: 8px !important;
        }
        .navbar .navbar-menu-wrapper,
        .navbar.headerLight .navbar-menu-wrapper {
            height: 62px !important;
            min-height: 62px !important;
            max-height: 62px !important;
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
    }

    @media (max-width: 768px) {
        .navbar .navbar-menu-wrapper {
            width: auto !important;
            background: transparent !important;
        }
        .navbar {
            background: linear-gradient(135deg, #e66136, #ff7b4a) !important;
        }

        .sidebar-logo {
            max-width: 110px !important;
            max-height: 38px !important;
        }

        .check-in-out-container:not(.role-admin) {
            display: flex !important;
        }

        .check-in-out-container.role-admin {
            display: none !important;
        }

        .check-in-out-container:not(.role-admin) #check-out-btn,
        .check-in-out-container:not(.role-admin) #check-in-btn {
            align-items: center;
            justify-content: center;
            padding: 6px 10px !important;
            font-size: 14px !important;
            height: 36px;
            min-width: 36px;
            white-space: nowrap;
            border-radius: 18px;
            background: linear-gradient(135deg, #e66136, #ff7b4a) !important;
            color: white !important;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .check-in-out-container:not(.role-admin) #check-out-btn #check-out-btn-text,
        .check-in-out-container:not(.role-admin) #check-in-btn #check-in-btn-text {
            display: none !important;
        }

        .check-in-out-container:not(.role-admin) #check-out-btn i,
        .check-in-out-container:not(.role-admin) #check-in-btn i {
            font-size: 18px !important;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .check-in-out-container:not(.role-admin) #lunch-btn {
            align-items: center;
            justify-content: center;
            padding: 6px 10px !important;
            font-size: 14px !important;
            height: 36px;
            min-width: 36px;
            white-space: nowrap;
            border-radius: 18px;
        }

        .check-in-out-container:not(.role-admin) #lunch-btn #lunch-btn-text {
            display: none !important;
        }

        .check-in-out-container:not(.role-admin) #lunch-btn i {
            font-size: 18px !important;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .navbar-nav.ms-auto {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 8px !important;
            margin-left: -10px !important;
        }

        .navbar-nav.ms-auto .nav-item {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .notification-dropdown {
            margin-left: 0 !important;
        }

        .user-dropdown.nav-profile {
            margin-left: 0 !important;
        }

        .nav-link-profile {
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding: 4px !important;
        }

        .nav-link.count-indicator {
            padding: 4px !important;
        }

        .navbar-menu-wrapper .navbar-nav.ms-auto>li:not(:last-child) {
            margin-right: 0 !important;
        }
    }

    /* =======================
   TABLET VIEW (768px-1024px)
   ======================= */
    @media (min-width: 768px) and (max-width: 1024px) {

        /* Let flexbox handle width */
        .navbar-menu-wrapper {
            width: auto !important;
            flex: 1 1 auto;
            padding-right: 8px;
            background: transparent !important;
        }

        /* Reduce logo size slightly */
        .sidebar-logo {
            max-width: 110px !important;
            height: auto !important;
        }

        /* Compact greeting font on tablet/laptop */
        .welcome-text {
            font-size: 1.15rem !important;
        }

        /* Check-out button compact */
        .check-in-out-container:not(.role-admin) #check-out-btn {
            align-items: center;
            padding: 6px 12px !important;
            font-size: 14px !important;
            height: 34px;
            border-radius: 18px;
            white-space: nowrap;
        }

        .check-in-out-container i {
            font-size: 16px !important;
            margin-right: 4px;
        }

        /* Right side icons spacing */
        .navbar-nav.ms-auto {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-left: auto !important;
        }

        .nav-link-profile,
        .nav-link.count-indicator {
            padding: 6px !important;
        }

        /* DateTime optional: hide if crowded */
        #datetime-display {
            display: none !important;
        }

        .navbar .navbar-brand-wrapper .navbar-toggler {
            font-size: 2rem !important;
        }

        .navbar .navbar-brand-wrapper {
            width: auto !important;
            background: transparent !important;
        }

        .sidebar-offcanvas.active {
            left: 0 !important;
        }

        .sidebar-offcanvas {
            left: -240px !important;
        }

        .navbar .navbar-menu-wrapper .navbar-nav .nav-item.dropdown .navbar-dropdown {
            left: auto;
            width: calc(35% - 40px);
        }
    }


    @media (min-width: 320px) and (max-width: 667px) {
        .check-in-out-container:not(.role-admin) {
            display: flex !important;
        }

        .check-in-out-container.role-admin {
            display: none !important;
        }

        .check-in-out-container:not(.role-admin) #check-out-btn {
            align-items: center;
            justify-content: center;
            padding: 4px 8px !important;
            font-size: 14px !important;
            height: 32px;
            min-width: 32px;
            border-radius: 16px;
            white-space: nowrap;
        }

        .check-in-out-container:not(.role-admin) #check-out-btn #check-out-btn-text {
            display: none !important;
        }

        .check-in-out-container:not(.role-admin) #check-out-btn i {
            font-size: 18px !important;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .check-in-out-container:not(.role-admin) #lunch-btn {
            align-items: center;
            justify-content: center;
            padding: 4px 8px !important;
            font-size: 14px !important;
            height: 32px;
            min-width: 32px;
            border-radius: 16px;
            white-space: nowrap;
        }

        .check-in-out-container:not(.role-admin) #lunch-btn #lunch-btn-text {
            display: none !important;
        }

        .check-in-out-container:not(.role-admin) #lunch-btn i {
            font-size: 18px !important;
            margin-right: 0 !important;
            margin-left: 0 !important;
        }

        .navbar-all-sm {
            padding: 8px 4px !important;
        }

        .navbar-nav.ms-auto {
            display: flex !important;
            flex-direction: row !important;
            align-items: center !important;
            gap: 8px !important;
            margin-left: -10px !important;
        }

        .navbar-nav.ms-auto .nav-item {
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .notification-dropdown {
            margin-left: 0 !important;
        }

        .user-dropdown.nav-profile {
            margin-left: 0 !important;
        }

        .nav-link-profile {
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding: 4px !important;
        }

        .nav-link.count-indicator {
            padding: 4px !important;
        }

        .navbar .navbar-brand-wrapper .navbar-toggler {
            font-size: 2rem !important;
        }

        .sidebar-offcanvas.active {
            left: 0 !important;
        }

        .sidebar-offcanvas {
            left: -240px !important;
        }
        .navbar .navbar-brand-wrapper{
            background: transparent !important;
        }
    }
    @media (max-width: 767.98px) {
        .check-in-out-container:not(.role-admin) {
            display: flex !important;
            align-items: center !important;
            gap: 4px !important;
            margin-right: 2px !important;
        }
        .check-in-out-container.role-admin {
            display: none !important;
        }
        .check-in-out-container:not(.role-admin) #check-in-btn,
        .check-in-out-container:not(.role-admin) #check-out-btn,
        .check-in-out-container:not(.role-admin) #lunch-btn {
            width: 34px !important;
            height: 34px !important;
            min-width: 34px !important;
            padding: 0 !important;
            border-radius: 50% !important;
            justify-content: center !important;
            align-items: center !important;
        }
        .check-in-out-container:not(.role-admin) #check-in-btn-text,
        .check-in-out-container:not(.role-admin) #check-out-btn-text,
        .check-in-out-container:not(.role-admin) #lunch-btn-text {
            display: none !important;
        }
        .check-in-out-container:not(.role-admin) #check-in-btn i,
        .check-in-out-container:not(.role-admin) #check-out-btn i,
        .check-in-out-container:not(.role-admin) #lunch-btn i {
            font-size: 17px !important;
            margin: 0 !important;
        }
    }
    @media (max-width: 480px) {
        .navbar .navbar-brand-wrapper .sidebar-logo,
        .sidebar-logo {
            max-width: 82px !important;
            max-height: 32px !important;
        }
        .navbar-branch-wrapper #navbarBranchSelect {
            max-width: 108px !important;
            font-size: 11.5px !important;
            padding-left: 24px !important;
            padding-right: 20px !important;
        }
        .navbar-nav .nav-item.me-2 {
            margin-right: 4px !important;
        }
    }
    .navbar .navbar-menu-wrapper .navbar-nav .nav-item.nav-profile img.js-round-avatar {
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        background-color: #ffffff !important;
        border: 2px solid rgba(255, 255, 255, 0.95) !important;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.18);
        object-fit: cover;
        object-position: center;
        box-sizing: border-box;
        overflow: hidden;
        display: block;
        flex-shrink: 0;
    }
    .navbar .navbar-menu-wrapper .navbar-nav .nav-item.nav-profile img.js-round-avatar.is-wide-logo,
    img.js-round-avatar.is-wide-logo {
        object-fit: contain !important;
        background-color: #ffffff !important;
        object-position: center !important;
    }
    .navbar .navbar-menu-wrapper .navbar-nav .nav-item.nav-profile .dropdown-header img.js-round-avatar {
        width: 52px !important;
        height: 52px !important;
        margin: 0 auto;
        border: 2px solid #e2e8f0 !important;
        box-shadow: none;
    }
    @media (max-width: 767.98px) {
        .navbar .navbar-menu-wrapper .navbar-nav .nav-item.nav-profile img.js-round-avatar {
            width: 36px !important;
            height: 36px !important;
        }
    }

    /* Check-in / Check-out Loader & Alert Theme */
    .hr-punch-swal-popup {
        width: min(92vw, 390px) !important;
        border-radius: 16px !important;
        padding: 20px 18px !important;
        box-sizing: border-box !important;
    }
    .hr-punch-swal-popup .swal2-title {
        font-size: 18px !important;
        line-height: 1.3 !important;
        padding: 4px 4px 0 4px !important;
    }
    .hr-punch-swal-popup .swal2-html-container {
        margin: 10px 0 4px 0 !important;
        font-size: 13.5px !important;
        line-height: 1.5 !important;
        color: #475569 !important;
    }
    .hr-punch-swal-popup .swal2-actions {
        gap: 8px !important;
        flex-wrap: wrap !important;
        justify-content: center !important;
        margin-top: 16px !important;
    }
    .hr-punch-loader-wrap {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 6px 4px 2px;
    }
    .hr-punch-spinner {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        border: 4px solid rgba(230, 97, 54, 0.18);
        border-top-color: #e66136;
        animation: hrPunchSpin 0.8s linear infinite;
        margin-bottom: 14px;
    }
    @keyframes hrPunchSpin {
        to { transform: rotate(360deg); }
    }
    .hr-punch-step-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }
    .hr-punch-step-sub {
        font-size: 12.5px;
        color: #64748b;
    }
    .hr-punch-slow-msg {
        display: none;
        margin-top: 12px;
        padding: 8px 12px;
        border-radius: 10px;
        background: #fff7ed;
        border: 1px solid #fed7aa;
        color: #c2410c;
        font-size: 12.5px;
        font-weight: 600;
        width: 100%;
    }
    .hr-punch-slow-msg.is-visible {
        display: block;
    }
    .hr-punch-cancel-btn {
        background-color: #f1f5f9 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 4px !important;
        color: #334155 !important;
        font-family: Poppins, sans-serif !important;
        font-size: 14px !important;
        font-weight: 500 !important;
        padding: 6px 14px !important;
        height: 36px !important;
        min-height: 36px !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        box-shadow: none !important;
    }
    .hr-punch-cancel-btn:hover {
        background-color: #e2e8f0 !important;
        color: #0f172a !important;
    }
    @media (max-width: 420px) {
        .hr-punch-swal-popup {
            width: calc(100vw - 24px) !important;
            padding: 18px 14px !important;
        }
        .hr-punch-swal-popup .swal2-actions {
            width: 100%;
        }
        .hr-punch-swal-popup .swal2-actions button {
            flex: 1 1 110px;
        }
    }
</style>
<script>
    window.applyRoundAvatarFit = function(img) {
        if (!img || !img.naturalWidth || !img.naturalHeight) return;
        const ratio = img.naturalWidth / img.naturalHeight;
        const pad = parseInt(img.getAttribute('data-logo-pad') || '4', 10);
        if (ratio > 1.15) {
            img.classList.add('is-wide-logo');
            img.style.objectFit = 'contain';
            img.style.padding = pad + 'px';
            img.style.backgroundColor = '#ffffff';
        } else {
            img.classList.remove('is-wide-logo');
            img.style.objectFit = 'cover';
            img.style.padding = '0px';
        }
    };
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('img.js-round-avatar').forEach(function(img) {
            if (img.complete && img.naturalWidth > 0) {
                window.applyRoundAvatarFit(img);
            }
        });
    });
</script>
<nav class="navbar default-layout col-lg-12 col-12 p-0 fixed-top d-flex align-items-center flex-row">

    <div class="navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <div class="me-3 d-none d-lg-block">
            <button class="navbar-toggler navbar-toggler align-self-center border-0 bg-transparent text-white" type="button" data-bs-toggle="minimize">
                <span class="icon-menu text-white"></span>
            </button>
        </div>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center p-1 me-2 border-0 bg-transparent text-white" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu text-white fs-4"></span>
        </button>
        <div class="d-none d-lg-flex align-items-center">
            <a class="navbar-brand brand-logo m-0 p-0" href="/dashboard">
                <img src="<?= getCompanyLogo(); ?>" alt="logo" class="sidebar-logo" />
            </a>
            <a class="navbar-brand brand-logo-mini m-0 p-0" href="/dashboard">
                <img src="<?= getCompanyLogo(); ?>" alt="logo" class="sidebar-logo" />
            </a>
        </div>
    </div>
    <div class="navbar-menu-wrapper d-flex align-items-center navbar-all-sm justify-content-end">
        <ul class="navbar-nav">
            <li class="nav-item fw-semibold d-none d-lg-block ms-0">
                <h1 class="welcome-text" style="color: white;">
                    <?php
                    // Set your timezone here (very important!)
                    date_default_timezone_set('Asia/Kolkata'); // Change this to your correct timezone if needed

                    // Fetch user info
                    $username = ucfirst(strtolower(session()->get('username') ?? 'GuestUser'));

                    // Get the hour in 24-hour format
                    $hour = date('H');

                    // Set greeting
                    if ($hour >= 5 && $hour < 12) {
                        echo "Good Morning, <span class='text-capitalize fw-bold' style='color: white; !important' >{$username}</span>";
                    } elseif ($hour >= 12 && $hour < 17) {
                        echo "Good Afternoon, <span class='text-capitalize fw-bold' style='color: white; !important' >{$username}</span>";
                    } elseif ($hour >= 17 && $hour < 21) {
                        echo "Good Evening, <span class='text-capitalize fw-bold' style='color: white;'!important>{$username}</span>";
                    } else {
                        echo "Good Night, <span class='text-capitalize fw-bold' style='color: white;' !important>{$username}</span>";
                    }
                    ?>
                </h1>

            </li>
        </ul>

        <ul class="navbar-nav ms-auto">

            <!-- Check-In Buttons Container -->
            <li class="nav-item d-flex align-items-center gap-2 check-in-out-container <?= $role === 'admin' ? 'role-admin' : '' ?>">
                <!-- Face Check In Button (Hidden - auto modal instead) -->
                <!--
                <button id="face-check-in-btn" class="btn d-none align-items-center" data-bs-toggle="modal" data-bs-target="#faceCheckInModal"
                    style="background: linear-gradient(135deg, #e66136, #ff7b4a); color: white; border: none; border-radius: 20px; padding: 6px 14px; font-size: 13px; font-weight: 500; box-shadow: 0 2px 8px rgba(230,97,54,0.3);">
                    <i class="mdi mdi-face-recognition me-1" style="font-size: 18px;"></i>
                    <span class="d-none d-md-inline">Face</span> Check In
                </button>
                -->

                <!-- Regular Check In Button -->
                <button id="check-in-btn" class="btn chekbtnsm px-2 py-1" style="display: none;" title="Check In">
                    <i class="mdi mdi-alarm-check fs-5"></i>
                    <span id="check-in-btn-text" class="d-none d-md-inline ms-1">Check In</span>
                </button>

                <!-- Lunch Break Button (Single lunch per day) -->
                <button id="lunch-btn" class="btn chekbtnsm px-2 py-1" style="display: none; background: #fff8e1; color: #b45309; border: 1px solid #fde68a;" title="Lunch Break">
                    <i class="mdi mdi-silverware-fork-knife fs-5" id="lunch-btn-icon"></i>
                    <span id="lunch-btn-text" class="d-none d-md-inline ms-1">Lunch Break</span>
                </button>

                <!-- Check Out Button -->
                <button id="check-out-btn" class="btn border-0 chekbtnsm px-2 py-1" style="display: none;" title="Check Out">
                    <i class="mdi mdi-alarm-off fs-5"></i>
                    <span id="check-out-btn-text" class="d-none d-md-inline ms-1">Check Out</span>
                </button>
            </li>
            <!-- Branch Dropdown -->
            <?php if (!empty($branchesList) && in_array($role, ['admin', 'global_hr', 'hr'])): ?>
            <?php $activeBranch = session()->get('admin_active_branch'); ?>
            <li class="nav-item d-flex align-items-center me-2">
                <div class="navbar-branch-wrapper position-relative d-flex align-items-center">
                    <i class="mdi mdi-office-building branch-icon"></i>
                    <select class="form-select shadow-none" id="navbarBranchSelect" aria-label="Select Branch">
                        <option value="">All Branches</option>
                        <?php foreach ($branchesList as $br): ?>
                            <option value="<?= htmlspecialchars($br['id']) ?>" <?= ($activeBranch == $br['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($br['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <i class="mdi mdi-chevron-down branch-arrow"></i>
                </div>
                <style>
                    #navbarBranchSelect.select2-hidden-accessible { display: none !important; }
                    #navbarBranchSelect + .select2-container .select2-selection--single {
                        border: none !important;
                        background: transparent !important;
                        height: 32px !important;
                        display: flex;
                        align-items: center;
                    }
                    #navbarBranchSelect + .select2-container .select2-selection--single .select2-selection__rendered {
                        color: #1e293b !important;
                        font-weight: 600;
                        font-size: 13px;
                        padding-left: 34px !important;
                        padding-right: 24px !important;
                        line-height: 32px !important;
                        white-space: nowrap;
                    }
                    #navbarBranchSelect + .select2-container .select2-selection--single .select2-selection__arrow {
                        display: none !important;
                    }
                    @media (max-width: 991.98px) {
                        #navbarBranchSelect + .select2-container { width: 125px !important; }
                    }
                </style>
                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    if (window.jQuery && $.fn.select2) {
                        $('#navbarBranchSelect').select2({
                            width: '160px',
                            minimumResultsForSearch: 8,
                            language: { noResults: function () { return 'No branches found'; } }
                        }).on('select2:select', function () {
                            this.dispatchEvent(new Event('change'));
                        });
                    }
                });
                document.getElementById('navbarBranchSelect').addEventListener('change', function(e) {
                    const branchId = e.target.value;
                    const token = localStorage.getItem('token');
                    const headers = { 'Content-Type': 'application/json' };
                    if (token) {
                        headers['Authorization'] = 'Bearer ' + token;
                    }
                    fetch('/api/branches/set-active', {
                        method: 'POST',
                        headers: headers,
                        credentials: 'same-origin',
                        body: JSON.stringify({ branch_id: branchId })
                    })
                    .then(r => r.json())
                    .then(() => {
                        window.location.reload();
                    })
                    .catch(console.error);
                });
                </script>
            </li>
            <?php endif; ?>

            <li class="nav-item d-none d-lg-block" id="datetime-display">
                <div class="input-group date datepicker navbar-date-picker">
                    <span class="nav-link text-muted fw-semibold" id="currentDateTime" style="white-space: nowrap;"></span>
                </div>
            </li>
            <!-- Settings Dropdown (Hidden on mobile) -->
            <?php if (in_array($role, ['admin', 'hr'])): ?>
            <li class="nav-item dropdown d-none d-md-block" id="navbarSettingsItem">
                <a class="nav-link count-indicator" id="settingsDropdown" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="mdi mdi-cog fs-5"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end navbar-dropdown" aria-labelledby="settingsDropdown">
                    <a href="/view-rules" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-file-document me-2"></i> Company Rules</a>
                    <a href="/offer-templates-view" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-file-outline me-2"></i> Templates</a>
                    <a href="/digital-signature" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-pen me-2"></i> Digital Signature</a>
                    <div class="dropdown-divider"></div>
                    <a href="/departmentview" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-briefcase me-2"></i> Departments</a>
                    <a href="/branches" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-office-building me-2"></i> Branches</a>
                    <a href="/staff-transfer" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-swap-horizontal me-2"></i> Staff Transfer</a>
                </div>
            </li>
            <?php endif; ?>
            <!-- Notification -->
            <li class="nav-item dropdown  d-lg-block d-block notification-dropdown" id="navbarSection">
                <a class="nav-link count-indicator" id="notificationDropdown" href="#" data-bs-toggle="dropdown">
                    <i class="icon-bell"></i>
                    <!-- <span class="count"></span> -->
                    <span class="count">0</span> <!-- Updated dynamically -->
                </a>

                <div class="dropdown-menu notifications-menu dropdown-menu-right navbar-dropdown preview-list pb-0" aria-labelledby="notificationDropdown">
                    <a class="dropdown-item py-3 border-bottom">
                        <p class="mb-0 fw-medium float-start">You have 4 new notifications </p>
                        <span class="badge badge-pill float-end" style="white-space: nowrap;">View all</span>
                    </a>
                    <a class="dropdown-item py-3 text-center">Loading...</a>
                </div>
            </li>
            <!-- User Dropdown -->
            <li class="nav-item dropdown d-lg-block d-block user-dropdown nav-profile">
                <a class="nav-link nav-link-profile" id="UserDropdown" href="#" aria-expanded="false">

                    <!-- Check if userInfo is stored in session -->
                    <?php 
                        $navProfileImg = session()->has('userInfo') ? (session()->get('userInfo')['profile_image'] ?? null) : null;
                        $navProfileUrl = getUserProfileImage($navProfileImg);
                        $defaultProfileUrl = getDefaultProfileImage();
                    ?>
                    <img class="img-xs rounded-circle js-round-avatar" data-logo-pad="4" src="<?= $navProfileUrl ?>" alt="Profile image" onload="window.applyRoundAvatarFit(this)" onerror="this.onerror=null; this.src='<?= $defaultProfileUrl ?>';">
                </a>
                <div class="dropdown-menu dropdown-menu-end navbar-dropdown" aria-labelledby="UserDropdown">
                    <div class="dropdown-header text-center">
                        <img class="img-fluid rounded-circle js-round-avatar" data-logo-pad="5" src="<?= $navProfileUrl ?>" alt="Profile image" style="width: 52px; height: 52px; object-fit: cover;" onload="window.applyRoundAvatarFit(this)" onerror="this.onerror=null; this.src='<?= $defaultProfileUrl ?>';">

                        <!-- Display username -->

                    </div>
                    <a href="/profile" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-account-outline me-2"></i> My Profile</a>
                    <a href="/change_password" class="dropdown-item"><i class="dropdown-item-icon mdi mdi-lock me-2"></i> Change Password</a>
                    <?php if (!empty($navHlActive) && !empty($navHlNumber)): ?>
                    <a href="#" class="dropdown-item d-flex align-items-center justify-content-between" id="navbarHelplineTrigger" data-bs-toggle="modal" data-bs-target="#globalHelplineModal" style="gap: 10px;">
                        <span class="d-inline-flex align-items-center">
                            <i class="dropdown-item-icon mdi mdi-headset me-2"></i> Helpline Support
                        </span>
                        <span class="helpline-status-badge helpline-status-badge--online" style="border: 1px solid #bbf7d0; padding: 3px 10px !important; font-size: 11px !important;">Online</span>
                    </a>
                    <?php endif; ?>
                    <a href="/logout" class="dropdown-item logout-link" id="logoutBtn"><i class="dropdown-item-icon mdi mdi-power me-2"></i>Sign Out</a>
                </div>
            </li>
        </ul>
        <!-- <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-bs-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
        </button> -->
    </div>
</nav>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    window.__chatUnreadCount = 0;
    window.__notifUnreadCount = 0;

    function updateCombinedBellBadge() {
        const total = (window.__notifUnreadCount || 0) + (window.__chatUnreadCount || 0);
        $('.count').text(total);
        const sb = document.getElementById('sidebar-chat-badge');
        if (sb) {
            const c = window.__chatUnreadCount || 0;
            sb.textContent = c > 99 ? '99+' : String(c);
            sb.style.display = c > 0 ? 'inline-block' : 'none';
        }
    }

    function playChatDingSound() {
        try {
            const AudioCtx = window.AudioContext || window.webkitAudioContext;
            if (!AudioCtx) return;
            const ctx = new AudioCtx();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(880, ctx.currentTime);
            osc.frequency.setValueAtTime(1046.5, ctx.currentTime + 0.08);
            gain.gain.setValueAtTime(0.08, ctx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.28);
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.29);
        } catch (e) {}
    }
    window.playChatDingSound = playChatDingSound;

    const KORVIA_CHAT_UID = <?= (int) ($user->sub ?? 0) ?>;
    const KORVIA_CHAT_ICON = '<?= base_url(env('ImagePath') . 'assets/images/fab_fav_icon.png') ?>';
    const KORVIA_CHAT_SW_PATH = '<?= base_url('service-worker.js') ?>';

    window.formatKorviaChatNotif = function(msg) {
        if (!msg) return null;
        const convId = Number(msg.conversation_id || 0);
        const convType = String(msg.conversation_type || 'direct');
        const sender = String(msg.sender_name || 'Employee').trim() || 'Employee';
        const convName = String(msg.conversation_name || '').trim();
        const preview = String(msg.preview || msg.body || 'New message').trim();
        let timeStr = '';
        if (msg.created_at) {
            let s = String(msg.created_at).trim();
            if (/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}(:\d{2})?$/.test(s)) s = s.replace(' ', 'T') + 'Z';
            else s = s.replace(' ', 'T');
            const dt = new Date(s);
            if (!isNaN(dt.getTime())) {
                timeStr = dt.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
            }
        }
        if (!timeStr && msg.time) timeStr = msg.time;
        const title = (convType === 'direct') ? ('New Message - ' + sender) : (convName || 'Group Chat');
        const bodyBase = (convType === 'direct') ? preview : (sender + ': ' + preview);
        const body = timeStr ? (bodyBase + ' at ' + timeStr) : bodyBase;
        return {
            messageId: Number(msg.id || 0),
            conversationId: convId,
            title: title,
            body: body,
            url: '<?= base_url('chat') ?>' + (convId > 0 ? ('?conversation=' + convId) : '')
        };
    };

    window.korviaMarkChatMsgNotified = function(msgId) {
        const id = Number(msgId || 0);
        if (!id) return true;
        const key = 'korvia_notified_chat_ids_' + KORVIA_CHAT_UID;
        try {
            const raw = localStorage.getItem(key);
            const list = raw ? JSON.parse(raw) : [];
            if (Array.isArray(list) && list.includes(id)) return false;
            const nextList = Array.isArray(list) ? list.slice(-49) : [];
            nextList.push(id);
            localStorage.setItem(key, JSON.stringify(nextList));
            const seenKey = 'korvia_last_seen_chat_msg_id_' + KORVIA_CHAT_UID;
            const prevSeen = parseInt(localStorage.getItem(seenKey) || '0', 10) || 0;
            if (id > prevSeen) localStorage.setItem(seenKey, String(id));
        } catch (e) {}
        return true;
    };

    window.showKorviaChatBrowserNotification = async function(opts) {
        if (!opts || !opts.title) return false;
        const msgId = Number(opts.messageId || 0);
        const convId = Number(opts.conversationId || 0);
        const force = Boolean(opts.force);
        if (msgId > 0 && !force && !window.korviaMarkChatMsgNotified(msgId)) {
            return false;
        }
        if (!opts.silent) {
            playChatDingSound();
        }
        if (!('Notification' in window)) return false;
        if (Notification.permission === 'default') {
            showNotificationPermissionMessage();
            return false;
        }
        if (Notification.permission !== 'granted') return false;

        const targetUrl = opts.url || ('<?= base_url('chat') ?>' + (convId > 0 ? ('?conversation=' + convId) : ''));
        const tag = opts.tag || (msgId > 0 ? ('korvia-chat-msg-' + msgId) : ('korvia-chat-conv-' + (convId || Date.now())));
        const swOptions = {
            body: opts.body || 'You have a new chat message.',
            icon: KORVIA_CHAT_ICON,
            badge: KORVIA_CHAT_ICON,
            tag: tag,
            renotify: true,
            silent: false,
            requireInteraction: false,
            vibrate: [200, 100, 200],
            data: {
                type: 'chat_message',
                conversation_id: convId,
                message_id: msgId,
                tag: tag,
                url: targetUrl
            },
            actions: [
                { action: 'view', title: 'View' },
                { action: 'close', title: 'Close' }
            ]
        };

        if ('serviceWorker' in navigator) {
            try {
                let reg = await navigator.serviceWorker.getRegistration('/');
                if (!reg) {
                    reg = await navigator.serviceWorker.register(KORVIA_CHAT_SW_PATH, { scope: '/' });
                }
                if (reg && !reg.active) {
                    await Promise.race([
                        navigator.serviceWorker.ready,
                        new Promise(res => setTimeout(res, 1500))
                    ]).then(r => { if (r) reg = r; });
                }
                if (reg && typeof reg.showNotification === 'function') {
                    if (!force && typeof reg.getNotifications === 'function') {
                        const existing = await reg.getNotifications({ tag: tag });
                        if (existing && existing.length > 0) return false;
                    }
                    await reg.showNotification(opts.title, swOptions);
                    return true;
                }
            } catch (e) {
                console.warn('[ChatPush] SW showNotification fallback:', e);
            }
        }

        try {
            const n = new Notification(opts.title, {
                body: swOptions.body,
                icon: KORVIA_CHAT_ICON,
                tag: tag
            });
            n.onclick = function() {
                window.focus();
                window.location.href = targetUrl;
                n.close();
            };
            return true;
        } catch (e) {
            return false;
        }
    };

    window.testChatDesktopNotification = function() {
        return window.showKorviaChatBrowserNotification({
            messageId: 0,
            conversationId: Number(window.__korviaActiveChatConvId || 0),
            title: 'New Message - Korvia Chat',
            body: 'Chat browser notifications with View & Close are working at ' + new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true }),
            url: '<?= base_url('chat') ?>',
            tag: 'korvia-chat-test-' + Date.now(),
            force: true
        });
    };

    window.refreshGlobalChatBadge = function(suppressAlert) {
        fetch('<?= base_url('api/chat/unread-count') ?>', {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Authorization': 'Bearer ' + (localStorage.getItem('token') || '')
            },
            credentials: 'same-origin'
        })
        .then(r => r.json())
        .then(d => {
            if (!d || d.status !== 'success') return;
            const prev = window.__chatUnreadCount || 0;
            const next = parseInt(d.unread_count || 0, 10) || 0;
            window.__chatUnreadCount = next;
            updateCombinedBellBadge();

            const u = d.latest_unread || null;
            const seenKey = 'korvia_last_seen_chat_msg_id_' + KORVIA_CHAT_UID;
            const lastSeenId = parseInt(localStorage.getItem(seenKey) || '0', 10) || 0;

            if (u && Number(u.id) > 0) {
                const uId = Number(u.id);
                if (suppressAlert) {
                    if (uId > lastSeenId) {
                        localStorage.setItem(seenKey, String(uId));
                    }
                    window.korviaMarkChatMsgNotified(uId);
                    return;
                }
                if (uId > lastSeenId) {
                    localStorage.setItem(seenKey, String(uId));
                    const isFocusedSameConv = window.__korviaActiveChatConvId
                        && Number(window.__korviaActiveChatConvId) === Number(u.conversation_id)
                        && !document.hidden
                        && (typeof document.hasFocus !== 'function' || document.hasFocus());
                    if (!isFocusedSameConv) {
                        window.showKorviaChatBrowserNotification(window.formatKorviaChatNotif(u));
                    }
                    return;
                }
            }

            if (!suppressAlert && next > prev && (document.hidden || !document.hasFocus())) {
                playChatDingSound();
            }
        })
        .catch(() => {});
    };

    window.addEventListener('korvia:chat-unread', function(e) {
        if (e && e.detail && typeof e.detail.count !== 'undefined') {
            window.__chatUnreadCount = parseInt(e.detail.count || 0, 10) || 0;
            updateCombinedBellBadge();
        }
    });

    function loadNotifications() {
        $.ajax({
            url: '<?= base_url('api/notifications/getNotifications') ?>',
            method: 'GET',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token') // JWT from local storage
            },
            success: function(response) {
                window.__notifUnreadCount = parseInt(response.count || 0, 10) || 0;
                updateCombinedBellBadge();

                let dropdown = '';
                if ((window.__chatUnreadCount || 0) > 0) {
                    dropdown += `<a href="<?= base_url('/chat') ?>" class="dropdown-item preview-item py-2 border-bottom bg-light">
                        <div class="preview-thumbnail"><i class="mdi mdi-forum text-success m-auto"></i></div>
                        <div class="preview-item-content">
                            <h6 class="preview-subject fw-bold text-dark mb-0">${window.__chatUnreadCount} unread chat message(s)</h6>
                            <p class="fw-light small-text mb-0 text-success">Click to open Chat</p>
                        </div>
                    </a>`;
                }
                if (response.notifications.length > 0) {
                    dropdown += `<div class="dropdown-item py-3 border-bottom d-flex justify-content-between align-items-center">
                     <p class="mb-0 fw-medium float-start">You have ${response.count} new notifications</p>
                        <a href="<?= base_url('/notifications') ?>" class="fw-medium text-decoration-none p-2 rounded" style="background:#E66136;color:white;white-space: nowrap;">View All</a>
                        <a href="#" class="fw-medium text-decoration-none clear-all" style="color:#E66136">Clear All</a>
                    </div>`;
                    response.notifications.forEach(function(notification) {
                        const data = JSON.parse(notification.data);
                        let message = '';
                        let icon = 'mdi-bell-ring'; // default icon

                        switch (data.type) {
                            case 'leave':
                                message = `${data.username} applied for leave`;
                                icon = 'mdi-calendar-remove';
                                break;
                            case 'task':
                                message = `New task assigned to ${data.employee} by ${data.username}`;
                                icon = 'mdi-clipboard-text';
                                break;
                            case 'subtask':
                                message = `New Subtask assigned to ${data.employee} by ${data.username}`;
                                icon = 'mdi-format-list-checkbox'; // suitable for subtask
                                break;
                            case 'subtask_update':
                                message = data.message;;
                                icon = 'mdi-briefcase-plus'; // better for "new task"
                                break;
                            case 'candidate':
                                message = data.message;
                                icon = 'mdi-account-star';
                                break;
                            case 'training':
                                message = `New training assigned to ${data.employee} by ${data.username}`;
                                icon = 'mdi-school';
                                break;
                            case 'interview':
                                message = `Interview scheduled for ${data.candidate_name} by ${data.username}`;
                                icon = 'mdi-calendar-check';
                                break;
                            case 'birthday':
                                message = `Wish ${data.username} a happy birthday ðŸŽ‰`;
                                icon = 'mdi-cake-variant';
                                break;
                            case 'employee':
                                if (data.role === 'hr') {
                                    message = `${data.username} was added as a new HR`;
                                    icon = 'mdi-account-plus'; // you can change icon if you want
                                } else if (data.role === 'employee') {
                                    message = `${data.username} was added as a new Employee`;
                                    icon = 'mdi-account-plus'; // same icon for both, or different if you prefer
                                }
                                break;
                            case 'job':
                                message = data.message;
                                icon = 'mdi-briefcase'; // example icon for job
                                break;
                            case 'onboarding':
                                message = `Onboarding started for ${data.candidate_name} by ${data.username}`;
                                icon = 'mdi-briefcase-check';
                                break;
                            case 'payroll':
                                message = `Payroll processed for ${data.employee} by ${data.username}`;
                                icon = 'mdi-cash-multiple';
                                break;
                            case 'performance':
                                message = `Performance reviewed for ${data.employee} by ${data.username}`;
                                icon = 'mdi-chart-line';
                                break;
                            case 'announcement':
                                message = `New Announcement: ${data.title}`;
                                icon = 'mdi-bullhorn';
                                break;
                            case 'complaint':
                            case 'Complaint':
                                message = `<strong>${data.username}</strong> submitted a Complaint: ${data.subject}`;
                                icon = 'mdi-alert-circle';
                                break;
                            case 'feedback':
                            case 'Feedback':
                                message = `<strong>${data.username}</strong> submitted a Feedback: ${data.subject}`;
                                icon = 'mdi-comment-text-outline';
                                break;
                            case 'leave_status': {
                                // Message is already pre-built on the backend
                                const st = (data.status || '').toLowerCase();
                                message = data.message || `Your leave request has been ${data.status}.`;
                                icon = st === 'approved'
                                    ? 'mdi-calendar-check'       // green-ish check
                                    : st === 'rejected'
                                        ? 'mdi-calendar-remove'  // red-ish remove
                                        : 'mdi-calendar-clock';  // pending
                                break;
                            }
                            case 'geofence_alert':
                                message = data.message;
                                icon = 'mdi-map-marker-radius';
                                
                                // Use localStorage so popup is NOT shown again after page refresh
                                const shownKey = 'geofence_shown_' + notification.id;
                                if (!localStorage.getItem(shownKey)) {
                                    localStorage.setItem(shownKey, '1');
                                    setTimeout(() => {
                                        Swal.fire({
                                            icon: 'warning',
                                            title: 'Employee Out of Bounds',
                                            text: data.message,
                                            confirmButtonColor: '#e03a3c',
                                            confirmButtonText: 'Acknowledge'
                                        });
                                    }, 500);
                                }
                                break;
                            default:
                                message = data.message || 'New notification';
                                icon = 'mdi-bell-ring';
                        }

                        dropdown += `
                            <a class="dropdown-item preview-item py-3 notification-link"
                            data-id="${notification.id}"
                            data-type="${data.type}"
                            data-task-id="${data.task_id ?? ''}"
                            data-subtask-id="${data.subtask_id ?? ''}"
                            data-user-id="${data.user_id ?? ''}"
                            data-leave-id="${data.leave_id ?? ''}"
                            data-candidate-id="${data.candidate_id ?? ''}">
                                <div class="preview-thumbnail">
                                    <i class="mdi ${icon} m-auto text-dark"></i>
                                </div>
                                <div class="preview-item-content">
                                    <h6 class="preview-subject fw-normal text-dark mb-1">${message}</h6>
                                    <p class="fw-light small-text mb-0">${new Date(notification.created_at).toLocaleString()}</p>
                                </div>
                            </a>
                            `;

                    });

                } else if ((window.__chatUnreadCount || 0) === 0) {
                    dropdown += `<a class="dropdown-item py-3 text-center text-muted">No new notifications</a>`;
                }

                $('.notifications-menu').html(dropdown);
            }
        });
    }
    $(document).on('click', '.notification-link', function(e) {
        e.preventDefault(); // prevent default behavior just in case

        const notificationId = $(this).data('id');
        const type = $(this).data('type');
        const leaveId = $(this).data('leave-id');
        const userId = $(this).data('user-id');

        // First mark as read
        $.ajax({
            url: '<?= base_url('api/notifications/markAsRead') ?>/' + notificationId,
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            success: function() {
                // Then redirect based on type
                switch (type) {
                    case 'task':
                        window.location.href = '<?= base_url('/taskview') ?>';
                        break;
                    case 'subtask':
                        window.location.href = '<?= base_url('/all_subtask') ?>';
                        break;
                    case 'subtask_update':
                        window.location.href = '<?= base_url('/all_subtask') ?>';
                        break;
                    case 'payroll':
                        window.location.href = '<?= base_url('/payrollview') ?>';
                        break;
                    case 'interview':
                        window.location.href = '<?= base_url('/addinterview') ?>';
                        break;
                    case 'training':
                        window.location.href = '<?= base_url('/trainingview') ?>';
                        break;
                    case 'onboarding':
                        window.location.href = '<?= base_url('/onboardingview') ?>';
                        break;
                    case 'candidate':
                        window.location.href = '<?= base_url('/candidateview') ?>';
                        break;
                        case 'performance':
                            window.location.href = '<?= base_url('/performanceview') ?>';
                            break;
                        case 'announcement':
                            window.location.href = '<?= base_url('/announcements') ?>';
                            break;
                        case 'complaint':
                        case 'feedback':
                            window.location.href = '<?= base_url('/complaints/admin') ?>';
                            break;
                        case 'employee':
                        window.location.href = '<?= base_url('/empview') ?>';
                        break;
                    case 'leave':
                    case 'leave_status':
                        let url = '<?= base_url('/leaveview') ?>';
                        let params = new URLSearchParams();
                        if (userId) params.append('user_id', userId);
                        if (leaveId) params.append('leave_id', leaveId);
                        if (params.toString()) {
                            url += '?' + params.toString();
                        }
                        window.location.href = url;
                        break;
                        <?php if ($role !== 'employee') : ?>

                        case 'birthday':
                            window.location.href = '<?= base_url('/empview') ?>';
                            break;
                        <?php endif; ?>

                    default:
                        window.location.href = '<?= base_url('/dashboard') ?>';
                }
            }
        });
    });


    // Load on page load and every 10 seconds
    $(document).ready(function() {
        loadNotifications();
        window.refreshGlobalChatBadge(true);
        setInterval(loadNotifications, 10000);
        setInterval(function() { window.refreshGlobalChatBadge(false); }, 5000);

        // Initialize push notifications for all authenticated roles
        <?php if (in_array($role, ['admin', 'employee', 'hr', 'branch_admin', 'department_manager'])) : ?>

            // Initialize immediately on login
            initializePushNotifications().then(() => {
                console.log('[Push] initializePushNotifications completed');
            }).catch(error => {
                console.error('[Push] initializePushNotifications failed:', error);
            });

            // Also initialize on visibility change (for desktop browsers)
            document.addEventListener('visibilitychange', function() {
                if (!document.hidden) {
                    console.log('[Push] Page visible, checking subscription...');
                    initializePushNotifications().catch(console.error);
                }
            });

        <?php else : ?>
            // Other users: Do NOT subscribe to push notifications
            console.log('User role: <?= $role ?> - Push notifications not active');
        <?php endif; ?>
    });
</script>

<script>
    function checkTokenExpiration(response) {
        if (response.status === 401) {
            // Token has expired or is invalid, redirect to login
            localStorage.removeItem('token'); // Clear the expired token from localStorage
            window.location.href = '/login'; // Redirect to the login page
        }
    }

    // Define logout function - always clear server session & cookies before redirecting
    function logout() {
        if (window.__isLoggingOut) {
            return false;
        }
        window.__isLoggingOut = true;

        const logoutLinks = document.querySelectorAll('.logout-link');
        logoutLinks.forEach(link => {
            link.style.pointerEvents = 'none';
            link.style.opacity = '0.5';
            link.innerHTML = '<i class="mdi mdi-loading mdi-spin me-2"></i>Signing Out...';
        });

        const token = localStorage.getItem('token') || localStorage.getItem('auth_token');
        localStorage.removeItem('token');
        localStorage.removeItem('auth_token');
        try { sessionStorage.clear(); } catch (e) {}

        let redirected = false;
        const redirectToLogin = () => {
            if (redirected) return;
            redirected = true;
            window.location.replace('/login');
        };

        const headers = { 'Content-Type': 'application/json' };
        if (token) {
            headers['Authorization'] = 'Bearer ' + token;
        }

        // Always call /api/logout even if localStorage token is missing (e.g. mobile / session login)
        fetch('/api/logout', {
            method: 'POST',
            credentials: 'same-origin',
            keepalive: true,
            headers: headers
        })
        .then(() => redirectToLogin())
        .catch(() => {
            window.location.replace('/logout');
        });

        setTimeout(redirectToLogin, 2500);
        return false;
    }

    window.logout = logout;

    // Single clean click delegation (avoids mousedown/click race condition on desktop & mobile)
    document.addEventListener('click', function(e) {
        const logoutLink = e.target.closest('.logout-link');
        if (logoutLink) {
            e.preventDefault();
            e.stopPropagation();
            logout();
            return false;
        }
    }, true);
</script>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const token = localStorage.getItem('token'); // JWT token from login

        const headers = {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json'
        };

        // Geofence background tracking
        window.geofenceTrackerId = null;

        const GEOFENCE_COOLDOWN_MS = 10 * 60 * 1000; // 10 minutes cooldown

        const pingGeofenceLocation = () => {
            if (!navigator.geolocation) return;
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    fetch('/api/geofence/ping', {
                        method: 'POST',
                        headers: headers,
                        body: JSON.stringify({
                            latitude: pos.coords.latitude,
                            longitude: pos.coords.longitude,
                            accuracy: pos.coords.accuracy
                        })
                    }).then(res => res.json()).then(data => {
                        if (data.status === 'alert') {
                            // Check 10-minute cooldown before showing popup
                            const lastShown = parseInt(localStorage.getItem('geofence_popup_last_shown') || '0');
                            const now = Date.now();
                            if (now - lastShown >= GEOFENCE_COOLDOWN_MS) {
                                localStorage.setItem('geofence_popup_last_shown', now.toString());
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Employee Out of Bounds',
                                    text: data.message,
                                    confirmButtonText: 'Acknowledge',
                                    confirmButtonColor: '#e53e3e'
                                });
                            }
                        } else if (data.status === 'ok') {
                            // Employee is back inside — reset so next exit triggers popup again
                            localStorage.removeItem('geofence_popup_last_shown');
                        }
                    }).catch(e => console.error("Geofence ping error:", e));
                },
                (err) => console.warn("Geofence GPS error:", err),
                { enableHighAccuracy: true }
            );
        };

        // Function to check attendance status and update buttons
        const updateAttendanceStatus = () => {
            fetch('/api/attendance/status', {
                    headers
                })
                .then(response => response.json())
                .then(data => {
                    const checkInBtn = document.getElementById('check-in-btn');
                    const checkOutBtn = document.getElementById('check-out-btn');
                    const lunchBtn = document.getElementById('lunch-btn');
                    const lunchBtnText = document.getElementById('lunch-btn-text');
                    const lunchBtnIcon = document.getElementById('lunch-btn-icon');

                    if (['hr', 'branch_admin', 'department_manager', 'employee'].includes(data.role)) {
                        if (data.data === 'not_checked_in') {
                            // User has NOT checked in - open mandatory face check-in modal
                            checkInBtn.style.display = 'none';
                            checkOutBtn.style.display = 'none';
                            if (lunchBtn) lunchBtn.style.display = 'none';

                            if (window.geofenceTrackerId) {
                                clearInterval(window.geofenceTrackerId);
                                window.geofenceTrackerId = null;
                            }

                            if (data.is_remote) {
                                // Remote worker - skip face scan, show normal button
                                checkInBtn.style.display = 'flex';
                                checkInBtn.style.alignItems = 'center';
                            } else if (data.has_face_photo) {
                                // Auto-open face check-in modal if user has face photo
                                openMandatoryFaceCheckIn();
                            } else {
                                // No face photo - show regular check-in
                                checkInBtn.style.display = 'flex';
                                checkInBtn.style.alignItems = 'center';
                            }
                        } else if (data.data === 'on_lunch') {
                            // Currently ON LUNCH BREAK
                            checkInBtn.style.display = 'none';
                            checkOutBtn.style.display = 'none';
                            
                            // Pause tracking during lunch
                            if (window.geofenceTrackerId) {
                                clearInterval(window.geofenceTrackerId);
                                window.geofenceTrackerId = null;
                            }

                            if (lunchBtn) {
                                lunchBtn.style.display = 'inline-flex';
                                lunchBtn.style.alignItems = 'center';
                                lunchBtn.style.justifyContent = 'center';
                                lunchBtn.style.background = '#dc2626';
                                lunchBtn.style.color = '#ffffff';
                                lunchBtn.style.border = '1px solid #b91c1c';
                                lunchBtn.style.cursor = 'pointer';
                                lunchBtn.disabled = false;
                                lunchBtn.dataset.state = 'on_lunch';
                                lunchBtn.setAttribute('title', 'Resume Work');
                                if (lunchBtnIcon) lunchBtnIcon.className = 'mdi mdi-play-circle fs-5';
                                if (lunchBtnText) lunchBtnText.innerText = 'Resume Work';
                            }
                        } else if (data.data === 'checked_in') {
                            // Already checked in - show check out button
                            checkInBtn.style.display = 'none';
                            checkOutBtn.style.display = 'flex';
                            checkOutBtn.style.alignItems = 'center';
                            
                            // Start background geofence tracking for office workers
                            if (!window.geofenceTrackerId && !data.is_remote) {
                                window.geofenceTrackerId = setInterval(pingGeofenceLocation, 10000); // Check every 10s
                                pingGeofenceLocation(); // Do first check immediately
                            }

                            // Lunch button logic
                            if (lunchBtn) {
                                if (data.lunch && data.lunch.lunch_taken) {
                                    // Single lunch already utilized for today - do not show lunch button
                                    lunchBtn.style.display = 'none';
                                } else {
                                    // Lunch not yet taken - can start lunch
                                    lunchBtn.style.display = 'inline-flex';
                                    lunchBtn.style.alignItems = 'center';
                                    lunchBtn.style.justifyContent = 'center';
                                    lunchBtn.style.background = '#fff8e1';
                                    lunchBtn.style.color = '#b45309';
                                    lunchBtn.style.border = '1px solid #fde68a';
                                    lunchBtn.style.cursor = 'pointer';
                                    lunchBtn.disabled = false;
                                    lunchBtn.dataset.state = 'lunch_start';
                                    lunchBtn.setAttribute('title', 'Lunch Break');
                                    if (lunchBtnIcon) lunchBtnIcon.className = 'mdi mdi-silverware-fork-knife fs-5';
                                    if (lunchBtnText) lunchBtnText.innerText = 'Lunch Break';
                                }
                            }
                        } else if (data.data === 'checked_out') {
                            // Checked out - need to check in again
                            checkInBtn.style.display = 'none';
                            checkOutBtn.style.display = 'none';
                            if (lunchBtn) lunchBtn.style.display = 'none';

                            if (data.is_remote) {
                                // Remote worker - skip face scan, show normal button
                                checkInBtn.style.display = 'flex';
                                checkInBtn.style.alignItems = 'center';
                            } else if (data.has_face_photo) {
                                openMandatoryFaceCheckIn();
                            } else {
                                checkInBtn.style.display = 'flex';
                                checkInBtn.style.alignItems = 'center';
                            }
                        }
                    } else {
                        // Admin - no check-in required
                        checkInBtn.style.display = 'none';
                        checkOutBtn.style.display = 'none';
                        if (lunchBtn) lunchBtn.style.display = 'none';
                    }
                })
                .catch(err => {
                    console.error('Attendance status error:', err);
                });
        };

        // Open mandatory face check-in modal
        function openMandatoryFaceCheckIn() {
            // Add page blocker overlay
            if (!document.getElementById('checkin-blocker')) {
                const blocker = document.createElement('div');
                blocker.id = 'checkin-blocker';
                blocker.style.cssText = 'position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.7); z-index: 1040; display: flex; align-items: center; justify-content: center;';
                blocker.innerHTML = '<div style="text-align: center; color: white;"><i class="mdi mdi-lock" style="font-size: 48px; margin-bottom: 10px;"></i><h5>Please complete Face Check-In to continue</h5></div>';
                document.body.appendChild(blocker);
            }

            const modal = new bootstrap.Modal(document.getElementById('faceCheckInModal'), {
                backdrop: 'static', // Cannot close by clicking outside
                keyboard: false // Cannot close with ESC key
            });
            modal.show();
        }

        // Remove blocker after successful check-in
        function removeCheckInBlocker() {
            const blocker = document.getElementById('checkin-blocker');
            if (blocker) blocker.remove();
        }

        // Make updateAttendanceStatus available globally
        window.updateAttendanceStatus = updateAttendanceStatus;

        let attendancePunchInFlight = false;

        function setPunchButtonsDisabled(actionType, isDisabled) {
            const checkInBtn = document.getElementById('check-in-btn');
            const checkOutBtn = document.getElementById('check-out-btn');
            const dashInBtn = document.getElementById('staff-btn-checkin');
            const dashOutBtn = document.getElementById('staff-btn-checkout');

            if (actionType === 'checkin') {
                if (checkInBtn) checkInBtn.disabled = isDisabled;
                if (dashInBtn) dashInBtn.disabled = isDisabled;
            } else {
                if (checkOutBtn) checkOutBtn.disabled = isDisabled;
                if (dashOutBtn) dashOutBtn.disabled = isDisabled;
            }
        }

        function buildLocationErrorInfo(geoErr) {
            if (!geoErr || geoErr.code === 'UNSUPPORTED') {
                return {
                    icon: 'error',
                    title: 'Location Unavailable',
                    text: 'Your browser does not support GPS location. Please use a modern browser with location enabled and try again.'
                };
            }
            if (geoErr.code === 1) {
                return {
                    icon: 'warning',
                    title: 'Location Permission Denied',
                    text: 'Location access is blocked. Click the lock or site-settings icon in your browser address bar, set Location to Allow, turn on device GPS, and tap Retry.'
                };
            }
            if (geoErr.code === 3) {
                return {
                    icon: 'warning',
                    title: 'Location Timeout',
                    text: 'Could not get a GPS or network location fix in time. Turn on device Location & Location Accuracy (or connect to Wi-Fi / move near a window), then tap Retry.'
                };
            }
            return {
                icon: 'error',
                title: 'Location Unavailable',
                text: 'Unable to detect your current location. Make sure device Location/GPS is turned on, then tap Retry.'
            };
        }

        function requestBrowserPosition(options) {
            return new Promise((resolve, reject) => {
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        resolve({
                            latitude: pos.coords.latitude,
                            longitude: pos.coords.longitude,
                            location_status: 'gps'
                        });
                    },
                    (err) => reject(err),
                    options
                );
            });
        }

        async function getFastAccurateLocation(onFallbackAttempt) {
            if (!navigator.geolocation) {
                throw { code: 'UNSUPPORTED' };
            }
            // Try high-accuracy GPS briefly (6s, accepting <=60s warm fix) for 100m geofence precision;
            // on timeout/unavailable (common indoors on Android), fall back to Wi-Fi/network location.
            try {
                return await requestBrowserPosition({ enableHighAccuracy: true, timeout: 6000, maximumAge: 60000 });
            } catch (geoErr) {
                if (!geoErr || geoErr.code === 1) {
                    throw geoErr;
                }
                if (typeof onFallbackAttempt === 'function') {
                    onFallbackAttempt();
                }
                return await requestBrowserPosition({ enableHighAccuracy: false, timeout: 10000, maximumAge: 180000 });
            }
        }

        function runAttendancePunchFlow(actionType) {
            if (attendancePunchInFlight) return;

            const isCheckIn = (actionType === 'checkin');
            const cfg = isCheckIn ? {
                confirmTitle: 'Check-in Confirmation',
                confirmText: 'Do you want to confirm check-in?',
                confirmBtnText: 'Yes, Check In',
                loadingStepText: 'Checking you in...',
                successTitle: 'Success',
                successText: 'Checked in successfully',
                failTitle: 'Check-in Failed',
                endpoint: '/api/attendance/checkin'
            } : {
                confirmTitle: 'Checkout Confirmation',
                confirmText: 'Do you want to confirm checkout?',
                confirmBtnText: 'Yes, Check Out',
                loadingStepText: 'Checking you out...',
                successTitle: 'Checked Out!',
                successText: 'Checked out successfully',
                failTitle: 'Checkout Failed',
                endpoint: '/api/attendance/checkout'
            };

            const executeAttempt = async () => {
                if (attendancePunchInFlight) return;
                attendancePunchInFlight = true;
                setPunchButtonsDisabled(actionType, true);

                let slowTimer = null;
                let completed = false;

                Swal.fire({
                    html: `
                        <div class="hr-punch-loader-wrap">
                            <div class="hr-punch-spinner" aria-hidden="true"></div>
                            <div class="hr-punch-step-title" id="hrPunchStepText">Getting your location...</div>
                            <div class="hr-punch-step-sub" id="hrPunchStepSub">Please keep this window open</div>
                            <div class="hr-punch-slow-msg" id="hrPunchSlowMsg">This is taking a little longer. Please wait.</div>
                        </div>
                    `,
                    showConfirmButton: false,
                    showCancelButton: false,
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    customClass: { popup: 'hr-punch-swal-popup' },
                    didOpen: () => {
                        slowTimer = setTimeout(() => {
                            if (completed) return;
                            const slowEl = document.getElementById('hrPunchSlowMsg');
                            if (slowEl) slowEl.classList.add('is-visible');
                        }, 5000);
                    }
                });

                const cleanupLoader = () => {
                    completed = true;
                    if (slowTimer) {
                        clearTimeout(slowTimer);
                        slowTimer = null;
                    }
                    attendancePunchInFlight = false;
                    setPunchButtonsDisabled(actionType, false);
                    Swal.close();
                };

                const showRetryError = (errCfg) => {
                    Swal.fire({
                        title: errCfg.title,
                        text: errCfg.text,
                        icon: errCfg.icon || 'error',
                        showCancelButton: true,
                        confirmButtonText: 'Retry',
                        cancelButtonText: 'Cancel',
                        allowOutsideClick: false,
                        allowEscapeKey: true,
                        customClass: {
                            popup: 'hr-punch-swal-popup',
                            confirmButton: 'hr-btnbg',
                            cancelButton: 'hr-punch-cancel-btn'
                        }
                    }).then((retryRes) => {
                        if (retryRes.isConfirmed) {
                            executeAttempt();
                        }
                    });
                };

                let loc;
                try {
                    loc = await getFastAccurateLocation(() => {
                        const subEl = document.getElementById('hrPunchStepSub');
                        if (subEl) {
                            subEl.textContent = 'GPS signal is weak — trying Wi-Fi/network location...';
                        }
                    });
                } catch (geoErr) {
                    cleanupLoader();
                    showRetryError(buildLocationErrorInfo(geoErr));
                    return;
                }

                const stepEl = document.getElementById('hrPunchStepText');
                if (stepEl) {
                    stepEl.textContent = cfg.loadingStepText;
                }
                const subEl = document.getElementById('hrPunchStepSub');
                if (subEl) {
                    subEl.textContent = 'Please keep this window open';
                }

                const payload = {};
                if (loc.latitude !== null && loc.longitude !== null) {
                    payload.latitude = loc.latitude;
                    payload.longitude = loc.longitude;
                }
                if (loc.location_status) {
                    payload.location_status = loc.location_status;
                }

                try {
                    const response = await fetch(cfg.endpoint, {
                        method: 'POST',
                        headers: headers,
                        body: JSON.stringify(payload)
                    });
                    let data = null;
                    try {
                        data = await response.json();
                    } catch (_) {
                        data = null;
                    }

                    const apiStatus = data && (data.status || (data.data && data.data.status));
                    const apiMessage = data && (data.message || (data.data && data.data.message) || '');

                    cleanupLoader();

                    if (response.ok && apiStatus === 'success') {
                        const checkInBtn = document.getElementById('check-in-btn');
                        const checkOutBtn = document.getElementById('check-out-btn');
                        if (!isCheckIn) {
                            if (checkOutBtn) checkOutBtn.style.display = 'none';
                            if (checkInBtn) {
                                checkInBtn.style.display = 'flex';
                                checkInBtn.style.alignItems = 'center';
                            }
                        }

                        Swal.fire({
                            title: cfg.successTitle,
                            text: cfg.successText,
                            icon: 'success',
                            confirmButtonText: 'OK',
                            customClass: {
                                popup: 'hr-punch-swal-popup',
                                confirmButton: 'hr-btnbg'
                            }
                        }).then(() => {
                            window.location.reload();
                        });

                        if (isCheckIn) {
                            updateAttendanceStatus();
                        } else {
                            setTimeout(() => updateAttendanceStatus(), 1000);
                        }
                        return;
                    }

                    if (!isCheckIn && apiMessage && (apiMessage.toLowerCase().includes('no active') || apiMessage.toLowerCase().includes('no check-in'))) {
                        const checkInBtn = document.getElementById('check-in-btn');
                        const checkOutBtn = document.getElementById('check-out-btn');
                        if (checkOutBtn) checkOutBtn.style.display = 'none';
                        if (checkInBtn) {
                            checkInBtn.style.display = 'flex';
                            checkInBtn.style.alignItems = 'center';
                        }
                        Swal.fire({
                            title: 'Already Checked Out',
                            text: 'You have already checked out for this session. Please check in again to start a new session.',
                            icon: 'info',
                            confirmButtonText: 'OK',
                            customClass: {
                                popup: 'hr-punch-swal-popup',
                                confirmButton: 'hr-btnbg'
                            }
                        });
                        updateAttendanceStatus();
                        return;
                    }

                    showRetryError({
                        icon: 'error',
                        title: cfg.failTitle,
                        text: apiMessage || `Unable to complete ${isCheckIn ? 'check-in' : 'check-out'}. Please try again.`
                    });
                } catch (netErr) {
                    cleanupLoader();
                    showRetryError({
                        icon: 'error',
                        title: 'Network Error',
                        text: 'Could not reach the server. Please check your internet connection and tap Retry.'
                    });
                }
            };

            Swal.fire({
                title: cfg.confirmTitle,
                text: cfg.confirmText,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: cfg.confirmBtnText,
                cancelButtonText: 'Cancel',
                customClass: {
                    popup: 'hr-punch-swal-popup',
                    confirmButton: 'hr-btnbg',
                    cancelButton: 'hr-punch-cancel-btn'
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    executeAttempt();
                }
            });
        }

        function getCurrentTime() {
            const now = new Date();
            const options = {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false
            };
            return now.toLocaleTimeString('en-US', options); // Returns something like "14:25:30"
        }

        // Event listeners for check-in and check-out (shared flow)
        document.getElementById('check-in-btn').addEventListener('click', function() {
            if (!this.disabled) runAttendancePunchFlow('checkin');
        });

        document.getElementById('check-out-btn').addEventListener('click', function() {
            if (!this.disabled) runAttendancePunchFlow('checkout');
        });

        // Lunch Break Button Handler (Single lunch per day)
        const lunchBtnEl = document.getElementById('lunch-btn');
        if (lunchBtnEl) {
            lunchBtnEl.addEventListener('click', function() {
                if (this.disabled) return;
                const lunchBtnText = document.getElementById('lunch-btn-text');
                const isOnLunch = (this.dataset.state === 'on_lunch') ||
                                  (lunchBtnText && (lunchBtnText.textContent.trim() === 'Resume Work' || lunchBtnText.innerText.trim() === 'Resume Work'));

                if (!isOnLunch) {
                    Swal.fire({
                        title: 'Start Lunch Break?',
                        text: 'You can take one lunch break per day. Ready to start your lunch break now?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Start Lunch',
                        cancelButtonText: 'Cancel',
                        customClass: {
                            confirmButton: 'hr-btnbg',
                            cancelButton: 'btn btn-secondary'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            lunchBtnEl.disabled = true;
                            fetch('/api/attendance/lunch-start', {
                                method: 'POST',
                                headers: headers
                            })
                            .then(res => res.json())
                            .then(data => {
                                lunchBtnEl.disabled = false;
                                if (data.status === 'success') {
                                    Swal.fire({
                                        title: 'Lunch Break Started!',
                                        text: data.message || 'Enjoy your lunch break!',
                                        icon: 'success',
                                        confirmButtonText: 'OK',
                                        customClass: { confirmButton: 'hr-btnbg' }
                                    });
                                    updateAttendanceStatus();
                                    if (window.location.pathname === '/' || window.location.pathname.includes('dashboard')) {
                                        setTimeout(() => window.location.reload(), 1200);
                                    }
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: data.message || 'Could not start lunch break.',
                                        icon: 'error',
                                        confirmButtonText: 'OK',
                                        customClass: { confirmButton: 'hr-btnbg' }
                                    });
                                }
                            })
                            .catch(err => {
                                lunchBtnEl.disabled = false;
                                console.error('Lunch start error:', err);
                            });
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Resume Work?',
                        text: 'Do you want to end your lunch break and resume working?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Yes, Resume Work',
                        cancelButtonText: 'Cancel',
                        customClass: {
                            confirmButton: 'hr-btnbg',
                            cancelButton: 'btn btn-secondary'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            lunchBtnEl.disabled = true;
                            fetch('/api/attendance/lunch-end', {
                                method: 'POST',
                                headers: headers
                            })
                            .then(res => res.json())
                            .then(data => {
                                lunchBtnEl.disabled = false;
                                if (data.status === 'success') {
                                    const iconType = data.is_overdue ? 'warning' : 'success';
                                    const titleText = data.is_overdue ? 'Welcome Back (Overdue)' : 'Welcome Back!';
                                    Swal.fire({
                                        title: titleText,
                                        text: data.message || 'Lunch break ended successfully.',
                                        icon: iconType,
                                        confirmButtonText: 'OK',
                                        customClass: { confirmButton: 'hr-btnbg' }
                                    });
                                    updateAttendanceStatus();
                                    if (window.location.pathname === '/' || window.location.pathname.includes('dashboard')) {
                                        setTimeout(() => window.location.reload(), 1200);
                                    }
                                } else {
                                    Swal.fire({
                                        title: 'Error',
                                        text: data.message || 'Could not end lunch break.',
                                        icon: 'error',
                                        confirmButtonText: 'OK',
                                        customClass: { confirmButton: 'hr-btnbg' }
                                    });
                                }
                            })
                            .catch(err => {
                                lunchBtnEl.disabled = false;
                                console.error('Lunch end error:', err);
                            });
                        }
                    });
                }
            });
        }

        // Initial status update on page load
        updateAttendanceStatus();
    });
</script>
<script>
    setInterval(function() {
        $.ajax({
            url: '<?= base_url('api/getCompanyLogo') ?>',
            type: 'GET',
            success: function(response) {
                if (response.status === 'success') {
                    $('.sidebar-logo, .navbar-logo, .login-logo').attr('src', response.logo_img);
                }
            }
        });
    }, 30000); // Refresh every 30 seconds
</script>
<script>
    function updateDateTime() {
        const now = new Date();
        const options = {
            weekday: 'short',
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        };
        const formattedDateTime = now.toLocaleString('en-US', options);
        document.getElementById('currentDateTime').textContent = formattedDateTime;
    }

    // Update every second
    setInterval(updateDateTime, 1000);
    updateDateTime(); // initial call


    $(document).on('click', '.clear-all', function(e) {
        e.preventDefault();

        $.ajax({
            url: '<?= base_url('notifications/clearAll') ?>',
            method: 'POST',
            headers: {
                'Authorization': 'Bearer ' + localStorage.getItem('token')
            },
            success: function(response) {
                loadNotifications(); // Reload notifications after clearing
            },
            error: function(xhr) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to clear notifications',
                    confirmButtonColor: '#d33'
                });
            }
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profileToggle = document.getElementById('UserDropdown');
        if (!profileToggle) return;

        const dropdownRoot = profileToggle.closest('.dropdown');
        const dropdownMenu = dropdownRoot ? dropdownRoot.querySelector('.dropdown-menu') : null;
        if (!dropdownMenu) return;

        profileToggle.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();

            if (window.bootstrap && bootstrap.Dropdown) {
                bootstrap.Dropdown.getOrCreateInstance(profileToggle).toggle();
                return;
            }

            const isOpen = dropdownMenu.classList.toggle('show');
            profileToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        document.addEventListener('click', function(e) {
            if (!dropdownRoot.contains(e.target)) {
                dropdownMenu.classList.remove('show');
                profileToggle.setAttribute('aria-expanded', 'false');
                if (window.bootstrap && bootstrap.Dropdown) {
                    const instance = bootstrap.Dropdown.getInstance(profileToggle);
                    if (instance) instance.hide();
                }
            }
        });
    });
</script>
<script>
    $(document).ready(function() {
        // Append overlay manually
        if (!$('.sidebar-overlay').length) {
            $('body').append('<div class="sidebar-overlay"></div>');
        }

        $(document).on('click', '[data-toggle="offcanvas"]', function() {
            $('.sidebar-offcanvas').toggleClass('active');
        });

        // Toggle offcanvas manually
        $(document).on('click', '#mobile_btn', function() {
            $('.offcanvas').addClass('show');
            $('body').addClass('offcanvas-opened');
            $('.sidebar-overlay').addClass('opened');
            return false;
        });

        // Hide when overlay clicked
        $(document).on('click', '.sidebar-overlay', function() {
            $('.offcanvas').removeClass('show');
            $('body').removeClass('offcanvas-opened');
            $(this).removeClass('opened');
        });
    });
</script>

<?php if ($navHlNumber !== ''): ?>
<!-- Global Customer Helpline & Support Modal -->
<style>
    #globalHelplineModal .modal-dialog {
        max-width: 540px;
        width: calc(100% - 24px);
        margin: 16px auto;
    }
    #globalHelplineModal .modal-content {
        max-height: calc(100dvh - 32px);
        display: flex;
        flex-direction: column;
    }
    #globalHelplineModal .modal-header {
        padding: 18px 24px !important;
        flex-shrink: 0;
    }
    #globalHelplineModal .modal-title {
        gap: 10px !important;
        align-items: center;
    }
    #globalHelplineModal .helpline-status-badge,
    #navbarHelplineTrigger .helpline-status-badge {
        background: #ffffff !important;
        border-radius: 999px !important;
        padding: 4px 12px !important;
        font-size: 12px !important;
        font-weight: 600 !important;
        opacity: 1 !important;
        display: inline-flex !important;
        align-items: center;
        gap: 6px;
        line-height: 1.2;
        box-shadow: none !important;
    }
    #globalHelplineModal .helpline-status-badge::before,
    #navbarHelplineTrigger .helpline-status-badge::before {
        content: "";
        width: 8px;
        height: 8px;
        border-radius: 50%;
        flex-shrink: 0;
    }
    #globalHelplineModal .helpline-status-badge--online,
    #navbarHelplineTrigger .helpline-status-badge--online {
        color: #15803d !important;
    }
    #globalHelplineModal .helpline-status-badge--online::before,
    #navbarHelplineTrigger .helpline-status-badge--online::before {
        background: #22c55e;
    }
    #globalHelplineModal .helpline-status-badge--offline {
        color: #b91c1c !important;
    }
    #globalHelplineModal .helpline-status-badge--offline::before {
        background: #ef4444;
    }
    #globalHelplineModal .helpline-email-btn {
        color: var(--hr-primary, #0b3d2e) !important;
        border-color: var(--hr-primary, #0b3d2e) !important;
        background: transparent !important;
    }
    #globalHelplineModal .helpline-email-btn i {
        color: var(--hr-primary, #0b3d2e) !important;
    }
    #globalHelplineModal .helpline-email-btn:hover {
        background: rgba(11, 61, 46, 0.06) !important;
    }
    #globalHelplineModal .modal-body {
        padding: 24px !important;
        display: flex;
        flex-direction: column;
        gap: 14px;
        overflow-y: auto;
    }
    #globalHelplineModal .helpline-modal-info-row {
        padding: 16px 18px !important;
        margin: 0 !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }
    #globalHelplineModal .helpline-modal-info-row > div:first-child {
        display: flex;
        flex-direction: column;
        gap: 4px;
        min-width: 0;
        flex: 1 1 auto;
    }
    #globalHelplineModal .helpline-modal-info-row > div:first-child > div:last-child {
        overflow-wrap: anywhere;
        word-break: break-word;
    }
    #globalHelplineModal .helpline-modal-info-row > a.btn {
        width: 120px;
        min-width: 120px;
        height: 40px;
        border-radius: 999px !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        flex-shrink: 0;
    }
    #globalHelplineModal .modal-body > .rounded-3 {
        margin-top: 0 !important;
        padding: 16px 18px !important;
        text-align: left;
    }
    #globalHelplineModal .modal-body > .rounded-3 > div:last-child {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 6px;
    }
    #globalHelplineModal .modal-footer {
        padding: 0 24px 20px !important;
        flex-shrink: 0;
    }
    @media (max-height: 680px) {
        #globalHelplineModal .modal-header {
            padding: 14px 20px !important;
        }
        #globalHelplineModal .modal-body {
            padding: 16px 20px !important;
            gap: 10px;
        }
        #globalHelplineModal .helpline-modal-info-row,
        #globalHelplineModal .modal-body > .rounded-3 {
            padding: 12px 14px !important;
        }
        #globalHelplineModal .modal-footer {
            padding: 0 20px 16px !important;
        }
    }
    @media (max-width: 575.98px) {
        #globalHelplineModal .modal-dialog {
            max-width: calc(100vw - 24px) !important;
            width: calc(100vw - 24px) !important;
            margin: 12px !important;
        }
        #globalHelplineModal .modal-body {
            padding: 18px 16px !important;
        }
        #globalHelplineModal .helpline-modal-info-row {
            padding: 14px !important;
            gap: 12px;
        }
        #globalHelplineModal .helpline-modal-info-row > a.btn {
            width: 108px;
            min-width: 108px;
            height: 38px;
        }
    }
</style>
<div class="modal fade helpline-support-modal" id="globalHelplineModal" tabindex="-1" aria-labelledby="globalHelplineModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header" style="background: var(--hr-primary, #e66136); color: var(--hr-on-primary, #ffffff);">
                <h5 class="modal-title d-flex align-items-center gap-2 mb-0" id="globalHelplineModalLabel" style="color: var(--hr-on-primary, #ffffff); font-weight: 700;">
                    <i class="mdi mdi-headset"></i>
                    <span>Helpline Support</span>
                    <?php if ($navHlActive): ?>
                        <span class="helpline-status-badge helpline-status-badge--online">Online</span>
                    <?php else: ?>
                        <span class="helpline-status-badge helpline-status-badge--offline">Offline</span>
                    <?php endif; ?>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3">
                <div class="helpline-modal-info-row">
                    <div>
                        <div class="text-muted" style="font-size: 11.5px; font-weight: 600;">Helpline Number</div>
                        <div class="fw-bold text-dark" style="font-size: 15px;"><?= esc($navHlNumber) ?></div>
                    </div>
                    <a href="tel:<?= esc($navHlTel) ?>" class="btn btn-sm hr-btnbg">
                        <i class="mdi mdi-phone"></i> Call
                    </a>
                </div>
                <?php if ($navHlWaDigits !== ''): ?>
                <div class="helpline-modal-info-row">
                    <div>
                        <div class="text-muted" style="font-size: 11.5px; font-weight: 600;">WhatsApp Support</div>
                        <div class="fw-bold text-dark" style="font-size: 14.5px;"><?= esc($navHlWhatsapp) ?></div>
                    </div>
                    <a href="https://wa.me/<?= esc($navHlWaDigits) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-success text-white">
                        <i class="mdi mdi-whatsapp"></i> WhatsApp
                    </a>
                </div>
                <?php endif; ?>
                <?php if ($navHlEmail !== ''): ?>
                <div class="helpline-modal-info-row">
                    <div>
                        <div class="text-muted" style="font-size: 11.5px; font-weight: 600;">Support Email</div>
                        <div class="fw-semibold text-dark" style="font-size: 13.5px;"><?= esc($navHlEmail) ?></div>
                    </div>
                    <a href="mailto:<?= esc($navHlEmail) ?>" class="btn btn-sm btn-outline-secondary helpline-email-btn">
                        <i class="mdi mdi-email-outline"></i> Email
                    </a>
                </div>
                <?php endif; ?>
                <div class="mt-3 p-3 rounded-3" style="background: #fff8f5; border: 1px dashed rgba(230, 97, 54, 0.35);">
                    <div class="fw-bold mb-1" style="font-size: 12.5px; color: var(--hr-primary, #e66136);">
                        <i class="mdi mdi-clock-outline me-1"></i> Support Hours
                    </div>
                    <div class="text-dark" style="font-size: 12.5px; line-height: 1.6;">
                        <div><strong>Mon – Fri:</strong> <?= esc($navHlMonFri) ?></div>
                        <div><strong>Saturday:</strong> <?= esc($navHlSat) ?></div>
                        <div><strong>Sunday:</strong> <?= esc($navHlSun) ?></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<script>
    (function () {
        var hlModal = document.getElementById('globalHelplineModal');
        if (hlModal) {
            hlModal.addEventListener('hide.bs.modal', function () {
                if (document.activeElement && hlModal.contains(document.activeElement)) {
                    document.activeElement.blur();
                }
            });
        }
    })();
</script>
<?php endif; ?>

<!-- Face Check-In Modal -->
<div class="modal fade" id="faceCheckInModal" tabindex="-1" aria-labelledby="faceCheckInModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.2);">
            <!-- Header -->
            <div class="modal-header border-0 py-3" style="background: linear-gradient(135deg, #e66136 0%, #ff7b4a 100%);">
                <div class="d-flex align-items-center text-white">
                    <div class="me-3" style="background: rgba(255,255,255,0.2); border-radius: 10px; padding: 8px;">
                        <i class="mdi mdi-face-recognition" style="font-size: 22px;"></i>
                    </div>
                    <div>
                        <h6 class="modal-title mb-0 fw-bold" id="faceCheckInModalLabel">Face Check-In</h6>
                        <small style="opacity: 0.85; font-size: 11px;">Mandatory Attendance Verification</small>
                    </div>
                </div>
                <!-- Close button -->
                <button type="button" id="face-modal-close-btn" onclick="closeFaceCheckInModal()" aria-label="Close"
                    style="margin-left: auto; background: rgba(255,255,255,0.2); border: none; border-radius: 50%; width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; cursor: pointer; color: white; font-size: 18px; line-height: 1;">
                    &times;
                </button>
            </div>

            <!-- Body -->
            <div class="modal-body p-3" style="background: #f8f9fa;">
                <!-- Mandatory Check-in Notice -->
                <div class="alert alert-warning mb-3 d-flex align-items-center" style="border-radius: 10px; border: none; font-size: 12px; padding: 10px 14px;">
                    <i class="mdi mdi-shield-lock me-2" style="font-size: 18px;"></i>
                    <span><strong>Mandatory:</strong> You must verify your face to access the system.</span>
                </div>

                <!-- Status Message -->
                <div id="face-status" class="alert alert-info mb-3 d-flex align-items-center" style="border-radius: 10px; border: none; font-size: 13px; padding: 10px 14px;">
                    <i class="mdi mdi-information-outline me-2" style="font-size: 18px;"></i>
                    <span id="face-status-text">Initializing camera...</span>
                </div>

                <!-- Camera Container -->
                <div class="text-center">
                    <div id="camera-container" style="position: relative; display: inline-block; border-radius: 14px; overflow: hidden; box-shadow: 0 8px 30px rgba(0,0,0,0.15); background: #000;">
                        <video id="face-video" width="380" height="285" autoplay muted playsinline style="display: block; transform: scaleX(-1);"></video>
                        <canvas id="face-canvas" width="380" height="285" style="position: absolute; top: 0; left: 0; transform: scaleX(-1);"></canvas>

                        <!-- Face Overlay Guide -->
                        <div id="face-guide" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 150px; height: 190px; border: 2px dashed rgba(255,255,255,0.5); border-radius: 50%; pointer-events: none;"></div>

                        <!-- Bottom overlay text -->
                        <div style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.6)); padding: 12px; text-align: center;">
                            <small class="text-white" style="font-size: 11px;"><i class="mdi mdi-crosshairs me-1"></i>Position face in oval</small>
                        </div>
                    </div>
                </div>

                <!-- Match Result -->
                <div id="face-match-result" class="mt-3 p-2 text-center" style="display: none; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                    <div class="d-flex align-items-center justify-content-between mb-1 px-2">
                        <small class="text-muted">Match Score</small>
                        <span id="match-percentage" class="fw-bold" style="color: #e66136; font-size: 14px;">0%</span>
                    </div>
                    <div class="progress" style="height: 6px; border-radius: 6px; background: #eee;">
                        <div id="match-progress" class="progress-bar" role="progressbar" style="width: 0%; border-radius: 6px; transition: all 0.3s;"></div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0 justify-content-between gap-2 py-3" style="background: white;">
                <button type="button" id="cancel-face-btn" class="btn btn-light px-4" onclick="closeFaceCheckInModal()" style="border-radius: 20px; font-size: 13px;">
                    <i class="mdi mdi-close me-1"></i>Cancel
                </button>
                <a href="/logout" class="btn btn-light px-4 logout-link"><i class="dropdown-item-icon mdi mdi-power me-2"></i>Sign Out</a>
                <button type="button" id="capture-face-btn" class="btn px-4 text-white" disabled
                    style="border-radius: 20px; font-size: 13px; background: linear-gradient(135deg, #e66136, #ff7b4a); border: none;">
                    <i class="mdi mdi-check-circle me-1"></i>Verify & Check In
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Face Recognition Check-In with Verification -->
<script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
<script>
    (function() {
        let video = null;
        let stream = null;
        let canvas = null;
        let ctx = null;
        let registeredFaceDescriptor = null;
        let faceVerified = false;
        let detectionInterval = null;
        let hasError = false; // Flag to prevent status updates when error occurs

        // When modal opens
        document.getElementById('faceCheckInModal')?.addEventListener('shown.bs.modal', async function() {
            hasError = false; // Reset error flag when modal opens
            faceVerified = false;
            document.getElementById('capture-face-btn').disabled = true;
            await initFaceRecognition();
        });

        // When modal closes (covers all close paths)
        document.getElementById('faceCheckInModal')?.addEventListener('hidden.bs.modal', function() {
            stopCamera();
            // Remove blocker overlay if it exists
            const blocker = document.getElementById('checkin-blocker');
            if (blocker) blocker.remove();
        });

        // Global helper: close modal + stop camera immediately (no confirmation)
        window.closeFaceCheckInModal = function() {
            stopCamera();
            const blocker = document.getElementById('checkin-blocker');
            if (blocker) blocker.remove();
            const modalEl = document.getElementById('faceCheckInModal');
            const bsModal = bootstrap.Modal.getInstance(modalEl) ||
                            new bootstrap.Modal(modalEl);
            bsModal.hide();
        };

        async function initFaceRecognition() {
            video = document.getElementById('face-video');
            canvas = document.getElementById('face-canvas');
            ctx = canvas.getContext('2d');

            updateStatus('Starting camera...', 'info');

            // Start camera first
            try {
                stream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: 380,
                        height: 285
                    },
                    audio: false
                });
                video.srcObject = stream;
                await video.play();
            } catch (error) {
                updateStatus('Camera access denied. Please allow camera.', 'danger');
                return;
            }

            updateStatus('Loading face recognition AI (please wait)...', 'info');

            // Load face-api models
            try {
                const MODEL_URL = 'https://justadudewhohacks.github.io/face-api.js/models';
                await faceapi.nets.tinyFaceDetector.loadFromUri(MODEL_URL);
                await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
                await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
            } catch (err) {
                updateStatus('Failed to load AI. Please refresh and try again.', 'danger');
                return;
            }

            updateStatus('Loading your registered face photo...', 'info');

            // Load registered face
            const loaded = await loadRegisteredFace();
            if (!loaded) {
                return;
            }

            // Start face detection loop
            updateStatus('Look at the camera. Verifying your face...', 'info');
            startFaceDetection();
        }

        async function loadRegisteredFace() {
            try {
                const response = await fetch('/api/attendance/get-face-photo', {
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                        'Content-Type': 'application/json'
                    }
                });
                const data = await response.json();

                if (data.status !== 'success' || !data.face_photo) {
                    updateStatus('No face photo registered. Ask admin to upload your photo first.', 'danger');
                    return false;
                }

                // Load the registered photo and get face descriptor
                const img = await faceapi.fetchImage(data.face_photo);
                const detection = await faceapi.detectSingleFace(img, new faceapi.TinyFaceDetectorOptions())
                    .withFaceLandmarks()
                    .withFaceDescriptor();

                if (!detection) {
                    updateStatus('Cannot detect face in registered photo. Ask admin to re-upload clearer photo.', 'danger');
                    return false;
                }

                registeredFaceDescriptor = detection.descriptor;
                return true;

            } catch (error) {
                console.error('Error loading registered face:', error);
                updateStatus('Error loading your face data.', 'danger');
                return false;
            }
        }

        function startFaceDetection() {
            // Clear any existing interval
            if (detectionInterval) {
                clearInterval(detectionInterval);
            }

            detectionInterval = setInterval(async () => {
                // Don't update status if there's an error
                if (hasError) return;

                if (!video || video.paused || video.ended || !registeredFaceDescriptor) return;

                try {
                    const detection = await faceapi.detectSingleFace(video, new faceapi.TinyFaceDetectorOptions())
                        .withFaceLandmarks()
                        .withFaceDescriptor();

                    ctx.clearRect(0, 0, canvas.width, canvas.height);

                    if (detection) {
                        // Draw face box
                        const box = detection.detection.box;
                        ctx.strokeStyle = '#28a745';
                        ctx.lineWidth = 3;
                        ctx.strokeRect(box.x, box.y, box.width, box.height);

                        // Compare faces
                        const distance = faceapi.euclideanDistance(registeredFaceDescriptor, detection.descriptor);
                        const matchPercent = Math.round(Math.max(0, (1 - distance) * 100));

                        // Show match percentage
                        document.getElementById('face-match-result').style.display = 'block';
                        document.getElementById('match-progress').style.width = matchPercent + '%';
                        document.getElementById('match-percentage').textContent = 'Match: ' + matchPercent + '%';

                        // Check if face matches (threshold: 45%)
                        if (matchPercent >= 45) {
                            document.getElementById('match-progress').style.backgroundColor = '#28a745';
                            document.getElementById('capture-face-btn').disabled = false;
                            faceVerified = true;
                            // Only update status if no error
                            if (!hasError) {
                                updateStatus('Face verified! (' + matchPercent + '% match) Click to check in.', 'success');
                            }
                        } else {
                            document.getElementById('match-progress').style.backgroundColor = '#dc3545';
                            document.getElementById('capture-face-btn').disabled = true;
                            faceVerified = false;
                            // Only update status if no error
                            if (!hasError) {
                                updateStatus('Face not matched (' + matchPercent + '%). Position face properly.', 'warning');
                            }
                        }
                    } else {
                        document.getElementById('face-match-result').style.display = 'none';
                        document.getElementById('capture-face-btn').disabled = true;
                        faceVerified = false;
                        // Only update status if no error
                        if (!hasError) {
                            updateStatus('No face detected. Look at the camera.', 'warning');
                        }
                    }
                } catch (err) {
                    console.error('Detection error:', err);
                }
            }, 500);
        }

        function stopCamera() {
            if (detectionInterval) {
                clearInterval(detectionInterval);
                detectionInterval = null;
            }
            if (stream) {
                stream.getTracks().forEach(track => track.stop());
                stream = null;
            }
            if (video) video.srcObject = null;
            if (ctx) ctx.clearRect(0, 0, canvas.width, canvas.height);
            document.getElementById('capture-face-btn').disabled = true;
            faceVerified = false;
        }

        function updateStatus(message, type, persist = false) {
            const statusDiv = document.getElementById('face-status');
            const icons = {
                'info': 'mdi-information-outline',
                'success': 'mdi-check-circle-outline',
                'warning': 'mdi-alert-outline',
                'danger': 'mdi-alert-circle-outline'
            };

            // If there's already an error and this is not an error message, don't update
            if (hasError && type !== 'danger') {
                return;
            }

            // Set error flag for danger messages
            if (type === 'danger') {
                hasError = true;
                // Stop face detection interval to prevent overwriting error
                if (detectionInterval) {
                    clearInterval(detectionInterval);
                    detectionInterval = null;
                }
            } else {
                hasError = false;
            }

            statusDiv.className = 'alert alert-' + type + ' mb-3';
            statusDiv.innerHTML = '<i class="mdi ' + icons[type] + ' me-2"></i>' + message;

            // For error messages, make them more prominent and persistent
            if (type === 'danger') {
                statusDiv.style.border = '2px solid #dc3545';
                statusDiv.style.fontWeight = '600';
                statusDiv.style.animation = 'none'; // Remove any animations
            } else {
                statusDiv.style.border = 'none';
                statusDiv.style.fontWeight = 'normal';
            }
        }

        // Function to get user's current location with improved accuracy for desktop
        function getUserLocation() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) {
                    reject(new Error('Geolocation is not supported by your browser'));
                    return;
                }

                // For better accuracy on desktop, try to get multiple readings
                let positions = [];
                let watchId = null;
                let timeoutId = null;
                let isResolved = false;

                const cleanup = () => {
                    if (watchId !== null) {
                        navigator.geolocation.clearWatch(watchId);
                    }
                    if (timeoutId !== null) {
                        clearTimeout(timeoutId);
                    }
                };

                // Set overall timeout (30 seconds)
                timeoutId = setTimeout(() => {
                    if (!isResolved) {
                        cleanup();
                        if (positions.length > 0) {
                            // Use the most accurate position we got
                            positions.sort((a, b) => (a.coords.accuracy || Infinity) - (b.coords.accuracy || Infinity));
                            const bestPosition = positions[0];
                            isResolved = true;
                            resolve({
                                latitude: bestPosition.coords.latitude,
                                longitude: bestPosition.coords.longitude,
                                accuracy: bestPosition.coords.accuracy
                            });
                        } else {
                            isResolved = true;
                            reject(new Error('Location request timed out. Please ensure location services are enabled.'));
                        }
                    }
                }, 30000);

                // Detect if desktop (no touch support or larger screen)
                const isDesktop = !('ontouchstart' in window) || window.innerWidth > 1024;

                // For desktop, use more aggressive settings to force actual location services
                const geoOptions = {
                    enableHighAccuracy: true,
                    timeout: isDesktop ? 30000 : 15000, // Longer timeout for desktop
                    maximumAge: 0 // Always get fresh location, don't use cached
                };

                // Try getCurrentPosition first (faster for mobile)
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        // If accuracy is good (within 100m), use it immediately
                        if (position.coords.accuracy && position.coords.accuracy <= 100) {
                            cleanup();
                            if (!isResolved) {
                                isResolved = true;
                                resolve({
                                    latitude: position.coords.latitude,
                                    longitude: position.coords.longitude,
                                    accuracy: position.coords.accuracy
                                });
                            }
                        } else {
                            // Accuracy is poor, start watching for better readings
                            positions.push(position);
                            startWatching();
                        }
                    },
                    (error) => {
                        // If getCurrentPosition fails, try watchPosition
                        startWatching();
                    },
                    geoOptions
                );

                function startWatching() {
                    const isDesktop = !('ontouchstart' in window) || window.innerWidth > 1024;

                    // Watch position to get multiple readings and improve accuracy
                    // For desktop, wait longer and collect more readings to get better location
                    watchId = navigator.geolocation.watchPosition(
                        (position) => {
                            positions.push(position);

                            // If we get a high accuracy reading (within 50m), use it
                            if (position.coords.accuracy && position.coords.accuracy <= 50) {
                                cleanup();
                                if (!isResolved) {
                                    isResolved = true;
                                    resolve({
                                        latitude: position.coords.latitude,
                                        longitude: position.coords.longitude,
                                        accuracy: position.coords.accuracy
                                    });
                                }
                            }

                            // For desktop, collect more readings (5-7) to improve accuracy
                            // For mobile, 3 readings is usually enough
                            const minReadings = isDesktop ? 5 : 3;

                            if (positions.length >= minReadings) {
                                cleanup();
                                if (!isResolved) {
                                    // Sort by accuracy and use the best one
                                    positions.sort((a, b) => (a.coords.accuracy || Infinity) - (b.coords.accuracy || Infinity));
                                    const bestPosition = positions[0];

                                    // For desktop with poor accuracy, try to average the best positions
                                    if (isDesktop && bestPosition.coords.accuracy > 500) {
                                        // Average the top 3 most accurate positions
                                        const topPositions = positions.slice(0, Math.min(3, positions.length));
                                        const avgLat = topPositions.reduce((sum, p) => sum + p.coords.latitude, 0) / topPositions.length;
                                        const avgLng = topPositions.reduce((sum, p) => sum + p.coords.longitude, 0) / topPositions.length;
                                        const avgAccuracy = topPositions.reduce((sum, p) => sum + (p.coords.accuracy || 0), 0) / topPositions.length;

                                        isResolved = true;
                                        resolve({
                                            latitude: avgLat,
                                            longitude: avgLng,
                                            accuracy: avgAccuracy
                                        });
                                    } else {
                                        isResolved = true;
                                        resolve({
                                            latitude: bestPosition.coords.latitude,
                                            longitude: bestPosition.coords.longitude,
                                            accuracy: bestPosition.coords.accuracy
                                        });
                                    }
                                }
                            }
                        },
                        (error) => {
                            cleanup();
                            if (!isResolved) {
                                let errorMessage = 'Unable to get your location. ';
                                switch (error.code) {
                                    case error.PERMISSION_DENIED:
                                        errorMessage += 'Location permission denied. Please enable location access in your browser settings.';
                                        break;
                                    case error.POSITION_UNAVAILABLE:
                                        errorMessage += 'Location information unavailable. On desktop, ensure WiFi is enabled for better location accuracy.';
                                        break;
                                    case error.TIMEOUT:
                                        errorMessage += 'Location request timed out. Please ensure location services are enabled and try again.';
                                        break;
                                    default:
                                        errorMessage += 'An unknown error occurred.';
                                        break;
                                }
                                isResolved = true;
                                reject(new Error(errorMessage));
                            }
                        }, {
                            enableHighAccuracy: true,
                            timeout: isDesktop ? 30000 : 20000, // Longer timeout for desktop
                            maximumAge: 0 // Always get fresh location
                        }
                    );
                }
            });
        }

        // Check-in button - only works if face is verified
        document.getElementById('capture-face-btn')?.addEventListener('click', async function() {
            if (!faceVerified) {
                updateStatus('Face not verified. Cannot check in.', 'danger');
                return;
            }

            const btn = this;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Checking in...';

            try {
                // Get user's location first
                updateStatus('Getting your location (this may take a moment on desktop)...', 'info');
                let userLocation = null;
                try {
                    userLocation = await getUserLocation();

                    // Show accuracy information
                    if (userLocation.accuracy) {
                        const accuracyMeters = Math.round(userLocation.accuracy);
                        if (accuracyMeters > 500) {
                            updateStatus(`Location accuracy: +/-${accuracyMeters}m (may be less accurate on desktop)`, 'warning');
                        } else {
                            updateStatus(`Location accuracy: +/-${accuracyMeters}m`, 'info');
                        }
                    }
                } catch (locationError) {
                    // If location is not available, still try to check in (backend will handle it)
                    console.warn('Location error:', locationError.message);
                    updateStatus('Location not available. Attempting check-in...', 'warning');
                }

                const canvas = document.createElement('canvas');
                canvas.width = video.videoWidth || 380;
                canvas.height = video.videoHeight || 285;
                canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);
                const imageData = canvas.toDataURL('image/jpeg', 0.8);

                const now = new Date();
                const fullDateTime = now.toISOString().slice(0, 19).replace('T', ' ');

                updateStatus('Submitting check-in...', 'info');

                // Prepare request body with location if available
                const requestBody = {
                    face_image: imageData,
                    check_in_time: fullDateTime
                };

                if (userLocation) {
                    requestBody.latitude = userLocation.latitude;
                    requestBody.longitude = userLocation.longitude;
                    // Include accuracy if available (helps backend handle desktop browsers with poor GPS)
                    if (userLocation.accuracy !== undefined && userLocation.accuracy !== null) {
                        requestBody.location_accuracy = userLocation.accuracy;
                    }
                }

                // Timeout so we never stay stuck on "Checking in..." (e.g. slow server or hang)
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 60000);

                const response = await fetch('/api/attendance/face-checkin', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + localStorage.getItem('token'),
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(requestBody),
                    signal: controller.signal
                });

                clearTimeout(timeoutId);

                if (!response.ok) {
                    let errMsg = 'Check-in failed. Please try again.';
                    try {
                        const errBody = await response.json();
                        if (errBody && errBody.message) errMsg = errBody.message;
                    } catch (_) {}
                    updateStatus(errMsg, 'danger', true);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="mdi mdi-camera me-1"></i>Verify & Check In';
                    return;
                }

                let data;
                try {
                    data = await response.json();
                } catch (parseErr) {
                    console.error('Parse error:', parseErr);
                    updateStatus('Invalid response from server. Try again.', 'danger', true);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="mdi mdi-camera me-1"></i>Verify & Check In';
                    return;
                }

                if (data.status === 'success') {
                    updateStatus('Check-in successful! Redirecting...', 'success');
                    btn.innerHTML = '<i class="mdi mdi-check-circle me-1"></i>Done';
                    stopCamera();

                    const blocker = document.getElementById('checkin-blocker');
                    if (blocker) blocker.remove();

                    const modalEl = document.getElementById('faceCheckInModal');
                    if (bootstrap.Modal.getInstance(modalEl)) bootstrap.Modal.getInstance(modalEl).hide();

                    if (typeof window.updateAttendanceStatus === 'function') window.updateAttendanceStatus();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            title: 'Success!',
                            text: data.message || 'Face verified and checked in!',
                            icon: 'success',
                            timer: 1500,
                            timerProgressBar: true,
                            showConfirmButton: false
                        }).catch(function() {});
                    }

                    setTimeout(() => location.reload(), 800);
                } else {
                    const errorMessage = (data && data.message) ? data.message : 'Check-in failed.';
                    updateStatus(errorMessage, 'danger', true);
                    btn.disabled = false;
                    btn.innerHTML = '<i class="mdi mdi-camera me-1"></i>Verify & Check In';
                }
            } catch (error) {
                console.error('Error:', error);
                const isTimeout = error.name === 'AbortError';
                updateStatus(isTimeout ? 'Request timed out. Please try again.' : 'Network error. Try again.', 'danger', true);
                btn.disabled = false;
                btn.innerHTML = '<i class="mdi mdi-camera me-1"></i>Verify & Check In';
            }
        });
    })();
</script>

<!-- Push Notification Registration Script -->
<script>
    // Initialize Push Notifications
    async function initializePushNotifications() {

        // Check if browser supports service workers and push notifications
        if (!('serviceWorker' in navigator)) {
            console.error('Service Worker not supported in this browser');
            return;
        }

        if (!('PushManager' in window)) {
            console.error('Push Manager not supported in this browser');
            return;
        }

        // Check notification permission first
        if (!('Notification' in window)) {
            console.error('Notifications are not supported in this browser');
            return;
        }

        let permission = Notification.permission;

        // If permission is not granted, request it
        if (permission === 'default') {
            try {
                permission = await Notification.requestPermission();
            } catch (error) {
                console.error('Error requesting notification permission:', error);
                return;
            }
        }

        // If permission is denied, don't proceed
        if (permission !== 'granted') {
            console.error('Notification permission denied. Permission:', permission);
            // Show a message to user
            showNotificationPermissionMessage();
            return;
        }

        try {
            // Register service worker with proper scope
            const swPath = '<?= base_url("service-worker.js") ?>';

            const registration = await navigator.serviceWorker.register(swPath, {
                scope: '/'
            });

            // Wait for service worker to be ready
            await navigator.serviceWorker.ready;

            // Check notification permission status

            // Check if already subscribed
            let subscription = await registration.pushManager.getSubscription();

            // If not subscribed, subscribe
            if (!subscription) {

                // Get VAPID public key from server
                try {
                    const response = await fetch('/api/push/public-key', {
                        headers: {
                            'Authorization': 'Bearer ' + localStorage.getItem('token')
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Failed to get public key: ' + response.status);
                    }

                    const data = await response.json();

                    if (data.status === 'success' && data.publicKey) {
                        subscription = await subscribeUser(registration, data.publicKey);
                        if (subscription) {
                            hideNotificationPermissionMessage();
                        } else {
                            console.error('Failed to create subscription');
                        }
                    } else {
                        console.error('Invalid public key response:', data);
                    }
                } catch (error) {
                    console.error('Error getting public key:', error);
                    console.error('Error details:', error.message, error.stack);
                }
            } else {
                const verified = await verifySubscription(subscription);
                if (verified) {} else {
                    await sendSubscriptionToServer(subscription);
                }
                hideNotificationPermissionMessage();
            }
        } catch (error) {
            console.error('Error initializing push notifications:', error);
            console.error('Error details:', error.message, error.stack);
        }
    }

    function showNotificationPermissionMessage() {
        if (document.getElementById('notification-permission-message')) {
            return;
        }

        const isMobile = window.innerWidth <= 768;
        const messageDiv = document.createElement('div');
        messageDiv.id = 'notification-permission-message';
        messageDiv.className = 'notification-permission-toast';
        messageDiv.style.cssText = isMobile 
            ? 'position: fixed; bottom: 75px; left: 15px; right: 15px; background: #e66136; color: white; padding: 12px 14px; border-radius: 10px; box-shadow: 0 4px 16px rgba(0,0,0,0.25); z-index: 10000; max-width: calc(100% - 30px); margin: 0 auto;'
            : 'position: fixed; bottom: 25px; right: 25px; background: #e66136; color: white; padding: 14px 18px; border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.2); z-index: 10000; max-width: 320px;';
        
        messageDiv.innerHTML = `
            <div style="display: flex; align-items: center; gap: 10px; position: relative;">
                <i class="mdi mdi-bell-ring-outline" style="font-size: 22px; flex-shrink: 0;"></i>
                <div style="flex: 1; padding-right: 18px;">
                    <strong style="font-size: 13px; display: block; line-height: 1.2;">Enable Notifications</strong>
                    <small style="font-size: 11px; opacity: 0.9; line-height: 1.2; display: inline-block;">Click to enable push notifications for check-in/out & chat alerts</small>
                </div>
                <button onclick="requestNotificationPermission()" style="background: white; color: #e66136; border: none; padding: 6px 12px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 12px; flex-shrink: 0; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    Enable
                </button>
                <button type="button" onclick="hideNotificationPermissionMessage()" title="Close" style="background: transparent; border: none; color: white; position: absolute; top: -6px; right: -6px; font-size: 18px; cursor: pointer; line-height: 1; opacity: 0.85; padding: 2px;">
                    &times;
                </button>
            </div>
        `;
        document.body.appendChild(messageDiv);
    }

    // Hide notification permission message
    function hideNotificationPermissionMessage() {
        const messageDiv = document.getElementById('notification-permission-message');
        if (messageDiv) {
            messageDiv.remove();
        }
    }

    // Subscribe user to push notifications
    async function subscribeUser(registration, publicKey) {
        try {
            if (Notification.permission !== 'granted') {
                return null;
            }

            const subscription = await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey)
            });

            const saved = await sendSubscriptionToServer(subscription);

            if (saved) {
                return subscription;
            } else {
                console.error('FAILED to save subscription to server!');
                console.error('This is why database is empty!');
                console.error('Check network tab for API errors');
                return null;
            }
        } catch (error) {
            console.error('Error subscribing to push notifications:', error);
            console.error('Error details:', error.message);

            // If subscription fails due to permission, show message
            if (error.message && error.message.includes('permission')) {
                showNotificationPermissionMessage();
            }

            return null;
        }
    }

    // Convert VAPID key from base64 to Uint8Array
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding)
            .replace(/\-/g, '+')
            .replace(/_/g, '/');

        const rawData = window.atob(base64);
        const outputArray = new Uint8Array(rawData.length);

        for (let i = 0; i < rawData.length; ++i) {
            outputArray[i] = rawData.charCodeAt(i);
        }
        return outputArray;
    }

    // Send subscription to server
    async function sendSubscriptionToServer(subscription) {
        try {
            const p256dhKey = subscription.getKey('p256dh');
            const authKey = subscription.getKey('auth');

            if (!p256dhKey || !authKey) {
                console.error('Subscription keys are missing');
                return false;
            }

            const response = await fetch('/api/push/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': 'Bearer ' + localStorage.getItem('token')
                },
                body: JSON.stringify({
                    endpoint: subscription.endpoint,
                    keys: {
                        p256dh: arrayBufferToBase64(p256dhKey),
                        auth: arrayBufferToBase64(authKey)
                    }
                })
            });

            if (!response.ok) {
                throw new Error('Server responded with status: ' + response.status);
            }

            const data = await response.json();

            if (data.status === 'success') {

                setTimeout(async () => {
                    try {
                        const statusResponse = await fetch('/api/push/status', {
                            headers: {
                                'Authorization': 'Bearer ' + localStorage.getItem('token')
                            }
                        });
                        const statusData = await statusResponse.json();

                        if (statusData.count === 0) {
                            console.error('WARNING: Subscription was not saved to database!');
                            console.error('Response was:', data);
                        } else {}
                    } catch (error) {
                        console.error('Error verifying subscription:', error);
                    }
                }, 1000);

                return true;
            } else {
                console.error('Failed to save subscription:', data.message);
                console.error('Response data:', data);
                if (data.errors) {
                    console.error('Validation errors:', data.errors);
                }
                return false;
            }
        } catch (error) {
            console.error('Error sending subscription to server:', error);
            console.error('Error details:', error.message);
            return false;
        }
    }

    // Verify existing subscription with server
    async function verifySubscription(subscription) {
        try {
            await sendSubscriptionToServer(subscription);
        } catch (error) {
            console.error('Error verifying subscription:', error);
        }
    }

    // Convert ArrayBuffer to Base64
    function arrayBufferToBase64(buffer) {
        const bytes = new Uint8Array(buffer);
        let binary = '';
        for (let i = 0; i < bytes.byteLength; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return window.btoa(binary);
    }

    // Request notification permission (called when user clicks enable button)
    async function requestNotificationPermission() {
        if (!('Notification' in window)) {
            Swal.fire({
                icon: 'warning',
                title: 'Not Supported',
                text: 'Notifications are not supported in this browser',
                confirmButtonColor: '#3085d6'
            });
            return;
        }

        try {
            const permission = await Notification.requestPermission();

            if (permission === 'granted') {
                hideNotificationPermissionMessage();

                // Now initialize push notifications
                await initializePushNotifications();

                // Show success message
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Notifications Enabled!',
                        text: 'You will now receive browser notifications for chat messages, check-ins, and check-outs.',
                        icon: 'success',
                        confirmButtonText: 'OK',
                        customClass: {
                            confirmButton: 'hr-btnbg'
                        }
                    });
                }
            } else if (permission === 'denied') {
                Swal.fire({
                    icon: 'error',
                    title: 'Permission Denied',
                    text: 'Notification permission was denied. Please enable it in your browser settings to receive push notifications.',
                    confirmButtonColor: '#d33'
                });
            } else {
                console.log('Notification permission dismissed');
            }
        } catch (error) {
            console.error('Error requesting notification permission:', error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Error requesting notification permission. Please try again.',
                confirmButtonColor: '#d33'
            });
        }
    }

    // Make function globally available
    window.requestNotificationPermission = requestNotificationPermission;

    // Test desktop notification directly (without push)
    window.testDesktopNotification = function() {
        if (Notification.permission === 'granted') {
            const notif = new Notification('Desktop Test Notification', {
                body: 'If you see this, desktop notifications are working!',
                icon: '/favicon.ico',
                tag: 'test-desktop'
            });
            console.log('Desktop notification sent');
            setTimeout(() => notif.close(), 5000);
        } else {
            console.error('Permission not granted. Run: Notification.requestPermission()');
        }
    };

    // Test notification function (for debugging)
    window.testPushNotification = async function() {
        try {
            const response = await fetch('/api/push/test', {
                headers: {
                    'Authorization': 'Bearer ' + localStorage.getItem('token')
                }
            });
            const data = await response.json();
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: data.status === 'success' ? 'Test Sent!' : 'Error',
                    text: data.message || JSON.stringify(data.result),
                    icon: data.status === 'success' ? 'success' : 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'hr-btnbg'
                    }
                });
            }
        } catch (error) {
            console.error('Error testing notification:', error);
        }
    };

    // Dynamic Navbar Scroll Detection for Brand Logo Sizing
    function handleNavbarScroll() {
        const navbar = document.querySelector('.navbar');
        if (!navbar) return;
        if (window.scrollY > 20) {
            navbar.classList.add('is-scrolled');
        } else {
            navbar.classList.remove('is-scrolled');
        }
    }
    window.addEventListener('scroll', handleNavbarScroll, { passive: true });
    handleNavbarScroll();
</script>
