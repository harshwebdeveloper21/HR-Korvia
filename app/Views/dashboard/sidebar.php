<?php

use App\Services\AdminProductPortalService;
use App\Services\AuthService;
use App\Services\PermissionService;

$request = \Config\Services::request();
$authService = new AuthService($request);
$user = $authService->check();

$role = $user ? $user->role : null;
$sidebarHelpline = (new AdminProductPortalService())->getHelpline();
$sidebarHlActive = (string) ($sidebarHelpline['helpline_active'] ?? '1') === '1';
$sidebarHlNumber = trim((string) ($sidebarHelpline['helpline_number'] ?? '+91 79846 34531'));
$sidebarHlMonFri = trim((string) ($sidebarHelpline['monday_friday_timing'] ?? '10:00 AM – 6:00 PM'));
$sidebarHlSat    = trim((string) ($sidebarHelpline['saturday_timing'] ?? '10:00 AM – 1:00 PM'));
$isAdmin = ($role === 'admin');
$isHr = in_array(strtolower((string)$role), ['hr', 'global_hr'], true);
$isAdminOrHr = ($isAdmin || $isHr);
$isBranchAdmin = ($role === 'branch_admin');
$isDeptManager = ($role === 'department_manager');
$isEmployee = ($role === 'employee');
?>

<style>
#sidebar.erp-sidebar {
  background: #f5f6fa !important;
  font-family: "Manrope", sans-serif;
}
#sidebar.erp-sidebar .nav {
  padding: 0 0 24px !important;
  margin-bottom: 0 !important;
}
#sidebar.erp-sidebar .erp-search-wrap {
  position: relative;
  margin: 12px 12px 14px;
}
#sidebar.erp-sidebar .erp-search-wrap .mdi-magnify {
  position: absolute;
  left: 12px;
  top: 50%;
  transform: translateY(-50%);
  color: #9aa3b2;
  font-size: 18px;
  pointer-events: none;
}
#sidebar.erp-sidebar .erp-search-wrap input {
  width: 100%;
  height: 42px;
  border: 1px solid #e5e7ee;
  border-radius: 10px;
  background: #fff;
  padding: 0 12px 0 38px;
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.08em;
  color: #334155;
  outline: none;
  box-shadow: none;
}
#sidebar.erp-sidebar .erp-search-wrap input::placeholder {
  color: #b0b7c3;
  letter-spacing: 0.14em;
  font-weight: 600;
}
#sidebar.erp-sidebar .erp-search-wrap input:focus {
  border-color: #c5cad6;
}

#sidebar.erp-sidebar .nav-link {
  border-radius: 12px !important;
  white-space: normal !important;
}
#sidebar.erp-sidebar .menu-title {
  white-space: normal;
  line-height: 1.3;
}
/* Only the current page is filled with the theme color; open parents get a soft tint. */
#sidebar.erp-sidebar .erp-dashboard-link,
#sidebar.erp-sidebar .erp-chat-link,
#sidebar.erp-sidebar .erp-module-toggle {
  display: flex !important;
  align-items: center !important;
  margin: 3px 12px !important;
  padding: 8px 12px !important;
  font-weight: 600 !important;
  font-size: 14px !important;
  background: #ffffff !important;
  color: #3a4252 !important;
  border: 1px solid #eceef3 !important;
  transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
}
#sidebar.erp-sidebar .erp-dashboard-link {
  margin-bottom: 6px !important;
}
#sidebar.erp-sidebar .erp-dashboard-link .menu-icon,
#sidebar.erp-sidebar .erp-chat-link .menu-icon,
#sidebar.erp-sidebar .erp-module-toggle .menu-icon {
  font-size: 18px !important;
  margin-right: 10px !important;
  line-height: 1;
  color: #6b7280 !important;
  background: transparent !important;
}
#sidebar.erp-sidebar .erp-dashboard-link:hover,
#sidebar.erp-sidebar .erp-chat-link:hover,
#sidebar.erp-sidebar .erp-module-toggle:hover {
  background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.06) !important;
  border-color: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.2) !important;
}
#sidebar.erp-sidebar .erp-chevron {
  margin-left: auto;
  font-size: 18px;
  color: #9aa3b2 !important;
  transition: transform 0.2s ease;
}
#sidebar.erp-sidebar .erp-module-toggle[aria-expanded="true"] .erp-chevron {
  transform: rotate(180deg);
}

/* Open module (e.g. HR): soft tint, no heavy fill */
#sidebar.erp-sidebar .erp-module-toggle[aria-expanded="true"] {
  background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.08) !important;
  border-color: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.18) !important;
  color: var(--hr-primary-text, #e66136) !important;
}
#sidebar.erp-sidebar .erp-module-toggle[aria-expanded="true"] .menu-icon,
#sidebar.erp-sidebar .erp-module-toggle[aria-expanded="true"] .erp-chevron {
  color: var(--hr-primary-text, #e66136) !important;
}

/* Current page: Dashboard & Chat */
#sidebar.erp-sidebar .erp-dashboard-wrap.active > .nav-link,
#sidebar.erp-sidebar .erp-dashboard-link.active,
#sidebar.erp-sidebar .erp-chat-wrap.active > .nav-link,
#sidebar.erp-sidebar .erp-chat-link.active {
  background: var(--hr-primary, #e66136) !important;
  border-color: var(--hr-primary, #e66136) !important;
  color: var(--hr-on-primary, #ffffff) !important;
}
#sidebar.erp-sidebar .erp-dashboard-wrap.active > .nav-link .menu-icon,
#sidebar.erp-sidebar .erp-dashboard-wrap.active > .nav-link .menu-title,
#sidebar.erp-sidebar .erp-dashboard-link.active .menu-icon,
#sidebar.erp-sidebar .erp-dashboard-link.active .menu-title,
#sidebar.erp-sidebar .erp-chat-wrap.active > .nav-link .menu-icon,
#sidebar.erp-sidebar .erp-chat-wrap.active > .nav-link .menu-title,
#sidebar.erp-sidebar .erp-chat-link.active .menu-icon,
#sidebar.erp-sidebar .erp-chat-link.active .menu-title {
  color: var(--hr-on-primary, #ffffff) !important;
}
#sidebar.erp-sidebar .erp-chat-link.active #sidebar-chat-badge {
  background: #ffffff !important;
  color: var(--hr-primary-text, #0b3d2e) !important;
}

#sidebar.erp-sidebar .erp-group-list {
  padding: 2px 0 4px !important;
  margin: 0 !important;
}
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link {
  display: flex !important;
  align-items: center !important;
  background: transparent !important;
  color: #3a4252 !important;
  margin: 1px 12px !important;
  padding: 6px 12px !important;
  font-weight: 500 !important;
  font-size: 13.5px !important;
  line-height: 1.35 !important;
  border: none !important;
}
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link i.menu-icon {
  color: #6b7280 !important;
  font-size: 18px !important;
  margin-right: 10px !important;
  width: 18px;
  text-align: center;
}
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link .menu-arrow {
  color: #9aa3b2 !important;
}
#sidebar.erp-sidebar .nav .nav-item .nav-link i.menu-arrow:before {
  transform: rotate(0deg) !important;
}
#sidebar.erp-sidebar .nav .nav-item .nav-link[aria-expanded="true"] i.menu-arrow:before {
  transform: rotate(180deg) !important;
}
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:hover {
  background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.06) !important;
  color: var(--hr-primary-text, #e66136) !important;
}
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:hover i.menu-icon {
  color: var(--hr-primary-text, #e66136) !important;
}

/* Open parent menu (e.g. Employees): colored text + light tint */
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link[data-bs-toggle][aria-expanded="true"],
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link[data-bs-toggle].active {
  background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.08) !important;
  color: var(--hr-primary-text, #e66136) !important;
  font-weight: 600 !important;
}
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link[data-bs-toggle][aria-expanded="true"] i,
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link[data-bs-toggle].active i {
  color: var(--hr-primary-text, #e66136) !important;
}

/* Current page as a direct link (e.g. Staff Transfer, report items) */
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:not([data-bs-toggle]).active,
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:not([data-bs-toggle]).active:hover {
  background: var(--hr-primary, #e66136) !important;
  color: var(--hr-on-primary, #ffffff) !important;
  font-weight: 600 !important;
}
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:not([data-bs-toggle]).active i,
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:not([data-bs-toggle]).active .menu-title,
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:not([data-bs-toggle]).active:hover i,
#sidebar.erp-sidebar .erp-group-list > .nav-item > .nav-link:not([data-bs-toggle]).active:hover .menu-title {
  color: var(--hr-on-primary, #ffffff) !important;
}

#sidebar.erp-sidebar .nav.sub-menu {
  padding: 1px 0 4px !important;
  margin: 0 !important;
  background: transparent !important;
}
#sidebar.erp-sidebar .nav.sub-menu .nav-item::before {
  display: none !important;
}
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link {
  color: #4b5568 !important;
  background: transparent !important;
  margin: 1px 12px 1px 32px !important;
  padding: 6px 12px !important;
  line-height: 1.35 !important;
  border-radius: 10px !important;
  font-size: 13px !important;
  font-weight: 500 !important;
  border-left: 2px solid transparent !important;
  white-space: normal !important;
  overflow-wrap: anywhere;
}
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link:hover {
  background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.06) !important;
  color: var(--hr-primary-text, #e66136) !important;
}

/* Current page inside a sub-menu (e.g. Manage Employee) */
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link.active,
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link.active:hover {
  background: var(--hr-primary, #e66136) !important;
  color: var(--hr-on-primary, #ffffff) !important;
  font-weight: 600 !important;
}
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link.active .menu-title,
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link.active:hover .menu-title,
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link.active i,
#sidebar.erp-sidebar .nav.sub-menu .nav-item .nav-link.active:hover i {
  color: var(--hr-on-primary, #ffffff) !important;
}

#sidebar.erp-sidebar .erp-geofence > .nav-link {
  display: flex !important;
  align-items: center !important;
  margin: 6px 12px !important;
  padding: 7px 12px !important;
  color: #3a4252 !important;
  background: transparent !important;
  font-weight: 500 !important;
}
#sidebar.erp-sidebar .erp-geofence > .nav-link .menu-icon {
  color: #6b7280 !important;
  font-size: 18px !important;
  margin-right: 10px !important;
}
@media (min-width: 992px) {
  body.sidebar-icon-only #sidebar.erp-sidebar .erp-search-wrap,
  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item > .nav-link .erp-chevron,
  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item:not(.hover-open) > .nav-link .menu-title {
    display: none !important;
  }

  /* Flyout panel for top-level module on hover in icon-only mode */
  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .nav-link .menu-title {
    display: flex !important;
    align-items: center !important;
    width: 240px !important;
    left: 70px !important;
  }

  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse,
  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapsing {
    display: block !important;
    position: absolute !important;
    left: 70px !important;
    top: 100% !important;
    width: 240px !important;
    max-height: 72vh !important;
    overflow-y: auto !important;
    overflow-x: hidden !important;
    background: #ffffff !important;
    border: 1px solid #e5e7eb !important;
    border-radius: 0 0 8px 8px !important;
    box-shadow: 0 10px 25px rgba(15, 23, 42, 0.14) !important;
    z-index: 1050 !important;
    padding: 6px 0 !important;
  }

  /* Inside the flyout, show item labels & chevrons normally and keep nested submenus inline (never stacked at left:70px) */
  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .nav-link {
    display: flex !important;
    align-items: center !important;
    justify-content: flex-start !important;
    text-align: left !important;
    padding: 8px 14px !important;
    margin: 2px 8px !important;
  }

  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .nav-link .menu-title {
    display: inline-block !important;
    position: static !important;
    width: auto !important;
    padding: 0 !important;
    margin: 0 !important;
    background: transparent !important;
    box-shadow: none !important;
    line-height: 1.35 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
  }

  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .nav-link i.menu-icon {
    margin-right: 10px !important;
    flex-shrink: 0 !important;
  }

  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .erp-chevron {
    display: inline-block !important;
    margin-left: auto !important;
  }

  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .collapse,
  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .collapsing {
    position: static !important;
    left: auto !important;
    width: 100% !important;
    box-shadow: none !important;
    background: transparent !important;
    display: none !important;
    padding-left: 10px !important;
  }

  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .collapse.show {
    display: block !important;
  }

  body.sidebar-icon-only #sidebar.erp-sidebar > .nav > .nav-item.hover-open > .collapse .nav.sub-menu {
    position: static !important;
    box-shadow: none !important;
    border: none !important;
    padding: 2px 0 !important;
    background: transparent !important;
  }

  /* Position Chat unread badge neatly at the top-right corner of the Chat icon in icon-only mode */
  body.sidebar-icon-only #sidebar.erp-sidebar .erp-chat-wrap,
  body.sidebar-icon-only #sidebar.erp-sidebar .erp-chat-link {
    position: relative !important;
  }
  body.sidebar-icon-only #sidebar.erp-sidebar #sidebar-chat-badge {
    position: absolute !important;
    top: -4px !important;
    right: -4px !important;
    min-width: 18px !important;
    height: 18px !important;
    padding: 0 5px !important;
    line-height: 14px !important;
    font-size: 10px !important;
    font-weight: 700 !important;
    text-align: center !important;
    border: 2px solid #ffffff !important;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.18) !important;
    z-index: 5 !important;
  }
}
#sidebar.erp-sidebar .erp-helpline-card {
  margin: 10px 4px 4px;
  padding: 9px 11px;
  border-radius: 10px;
  background: #fff8f5;
  border: 1px dashed rgba(var(--hr-primary-rgb, 230, 97, 54), 0.35);
  cursor: pointer;
  transition: border-color 0.15s ease, background 0.15s ease;
}
#sidebar.erp-sidebar .erp-helpline-card:hover {
  border-color: var(--hr-primary, #E66136);
  background: rgba(var(--hr-primary-rgb, 230, 97, 54), 0.08);
}
#sidebar.erp-sidebar .erp-helpline-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 6px;
}
#sidebar.erp-sidebar .erp-helpline-label {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-size: 12.5px;
  font-weight: 700;
  color: var(--hr-primary, #E66136);
}
#sidebar.erp-sidebar .erp-helpline-online {
  font-size: 11px;
  font-weight: 700;
  color: #16a34a;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}
#sidebar.erp-sidebar .erp-helpline-online::before {
  content: "";
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #16a34a;
}
#sidebar.erp-sidebar .erp-helpline-offline {
  font-size: 11px;
  font-weight: 700;
  color: #64748b;
  display: inline-flex;
  align-items: center;
  gap: 4px;
}
#sidebar.erp-sidebar .erp-helpline-hours {
  margin-top: 2px;
  font-size: 10.5px;
  color: #64748b;
  line-height: 1.35;
}
body.sidebar-icon-only #sidebar.erp-sidebar .erp-helpline-wrap {
  display: none !important;
}
</style>

<nav class="sidebar sidebar-offcanvas erp-sidebar" id="sidebar">
  <div class="sidebar-mobile-header justify-content-between align-items-center d-lg-none px-4 py-3" style="border-bottom: 1px solid #f3f3f3; background: #fff;">
    <img src="<?= getCompanyLogo(); ?>" alt="logo" style="max-height: 35px; width: auto; max-width: 150px; object-fit: contain; margin: 0; flex: 0 0 auto;" />
    <a href="javascript:void(0)" data-toggle="offcanvas" class="text-secondary text-decoration-none" style="width: auto; margin: 0; padding: 0; display: inline-flex; align-items: center; justify-content: center; flex: 0 0 auto;">
      <i class="mdi mdi-close fs-3 text-dark"></i>
    </a>
  </div>

  <div class="erp-search-wrap">
    <i class="mdi mdi-magnify"></i>
    <input type="text" id="erpSidebarSearch" placeholder="SEARCH... (Ctrl+K)" autocomplete="off" readonly style="cursor:pointer;" aria-label="Open global search">
  </div>

  <ul class="nav">
    <li class="nav-item erp-module erp-dashboard-wrap">
      <a class="nav-link erp-dashboard-link" href="<?= base_url('/dashboard') ?>">
        <i class="mdi mdi-speedometer menu-icon"></i>
        <span class="menu-title">Dashboard</span>
      </a>
    </li>

    <li class="nav-item erp-module">
      <a class="nav-link erp-module-toggle erp-module-hr" data-bs-toggle="collapse" href="#erpHrMenu" aria-expanded="true" aria-controls="erpHrMenu">
        <i class="mdi mdi-badge-account-horizontal menu-icon"></i>
        <span class="menu-title">HR</span>
        <i class="mdi mdi-chevron-down erp-chevron"></i>
      </a>
      <div class="collapse show" id="erpHrMenu">
        <ul class="nav flex-column erp-group-list">

          <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'employees', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                <i class="menu-icon mdi mdi-account-multiple"></i>
                <span class="menu-title">Employees</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ui-basic">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/employee-dashboard">Employee Dashboard</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/timesheet">Employee Timesheet</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/empview">Manage Employee</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/employee">Add Employee</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/gadget-issuance">Gadget Issuance</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('allocate-id-card') ?>">Allocate ID Card</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/organization-tree">Organization Tree</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isDeptManager || $isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/employee-dashboard') ?>">
                <i class="menu-icon mdi mdi-account-box-outline"></i>
                <span class="menu-title">Employee Dashboard</span>
              </a>
            </li>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/timesheet') ?>">
                <i class="menu-icon mdi mdi-clock-time-four-outline"></i>
                <span class="menu-title">Timesheet</span>
              </a>
            </li>
            <?php if (PermissionService::can($user, 'organization_tree', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/organization-tree') ?>">
                <i class="menu-icon mdi mdi-sitemap-outline"></i>
                <span class="menu-title">Organization Tree</span>
              </a>
            </li>
            <?php endif; ?>
          <?php endif; ?>

          <?php
            if (!function_exists('b2b_has_any_access') && is_file(APPPATH . 'Helpers/b2b_permission_helper.php')) {
              helper('b2b_permission');
            }
            $hasB2bAccess = ($isAdmin || $role === 'global_hr') || (function_exists('b2b_has_any_access') && b2b_has_any_access());
            $canB2b = static fn (string $k): bool => ($isAdmin || $role === 'global_hr') || (function_exists('b2b_can') && b2b_can($k));
          ?>
          <?php if ($hasB2bAccess && PermissionService::can($user, 'b2b_employees', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#b2bEmployeesMenu" aria-expanded="false" aria-controls="b2bEmployeesMenu">
                <i class="menu-icon mdi mdi-domain"></i>
                <span class="menu-title">B2B Employees</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="b2bEmployeesMenu">
                <ul class="nav flex-column sub-menu">
                  <?php if ($canB2b('b2b.view') || $canB2b('b2b.manage') || $canB2b('b2b.companies')): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/b2b/dashboard') ?>">Dashboard</a></li>
                  <?php endif; ?>
                  <?php if ($canB2b('b2b.view') || $canB2b('b2b.manage')): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/b2b/employees') ?>">Manage Staff</a></li>
                  <?php endif; ?>
                  <?php if ($canB2b('b2b.view') || $canB2b('b2b.companies') || $canB2b('b2b.manage')): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/b2b/clients') ?>">Client Management</a></li>
                  <?php endif; ?>
                  <?php if ($isAdmin): ?>
                    <li class="nav-item"><a class="nav-link" href="<?= base_url('/b2b/permissions') ?>">Permissions</a></li>
                  <?php endif; ?>
                </ul>
              </div>
            </li>
          <?php endif; ?>

          <?php if ($isAdminOrHr && PermissionService::can($user, 'branches', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#branchesMenu" aria-expanded="false" aria-controls="branchesMenu">
                <i class="menu-icon mdi mdi-office-building"></i>
                <span class="menu-title">Branches</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="branchesMenu">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('/branches') ?>">All Branches</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('/branch-managers') ?>">Branch Managers</a></li>
                </ul>
              </div>
            </li>
            <?php if ($isAdminOrHr && PermissionService::can($user, 'departments', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#departmentsMenu" aria-expanded="false" aria-controls="departmentsMenu">
                <i class="menu-icon mdi mdi-briefcase"></i>
                <span class="menu-title">Departments</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="departmentsMenu">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('/departmentview') ?>">All Departments</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('/department-managers') ?>">Department Managers</a></li>
                </ul>
              </div>
            </li>
            <?php endif; ?>
            <?php if (PermissionService::can($user, 'staff_transfer', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/staff-transfer') ?>">
                <i class="menu-icon mdi mdi-swap-horizontal"></i>
                <span class="menu-title">Staff Transfer</span>
              </a>
            </li>
            <?php endif; ?>
          <?php endif; ?>

          <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'attendance', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
                <i class="menu-icon mdi mdi-card-text-outline"></i>
                <span class="menu-title">Attendance</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="form-elements">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"><a class="nav-link" href="/attendance-dashboard">Attendance Dashboard</a></li>
                  <li class="nav-item"><a class="nav-link" href="/view-calendar">Manage Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/attendence">Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/view">View Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/add-attendance">Add Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/monthly-attendance">Monthly Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/weekly-attendance">Weekly Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/late-attendance">Late Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/missing-punch-out">Missing Punch Out</a></li>
                  <?php
                    $mprPendingCount = 0;
                    try {
                        $mprDb = \Config\Database::connect();
                        $mprPendingCount = (int)($mprDb->query("SELECT COUNT(*) AS cnt FROM missing_punch_out_requests WHERE LOWER(status) = 'pending'")->getRowArray()['cnt'] ?? 0);
                    } catch (\Throwable $e) {
                        $mprPendingCount = 0;
                    }
                  ?>
                  <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between" href="/missing-punch-out-requests">
                      <span>Missing Punch Out Request</span>
                      <span id="mpr-sidebar-badge" class="badge rounded-pill" style="background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.15); color: var(--hr-primary-text, #0b3d2e); font-size: 11px; <?= $mprPendingCount > 0 ? '' : 'display:none;' ?>"><?= $mprPendingCount ?></span>
                    </a>
                  </li>
                  <?php
                    $addReqPendingCount = 0;
                    try {
                        $addReqDb = \Config\Database::connect();
                        if ($addReqDb->tableExists('additional_attendance_requests')) {
                            $addReqPendingCount = (int)($addReqDb->query("SELECT COUNT(*) AS cnt FROM additional_attendance_requests WHERE status = 'Pending'")->getRowArray()['cnt'] ?? 0);
                        }
                    } catch (\Throwable $e) {
                        $addReqPendingCount = 0;
                    }
                  ?>
                  <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between" href="/additional-requests">
                      <span>Additional Request</span>
                      <span id="ar-add-sidebar-badge" class="badge rounded-pill" style="background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.15); color: var(--hr-primary-text, #0b3d2e); font-size: 11px; <?= $addReqPendingCount > 0 ? '' : 'display:none;' ?>"><?= $addReqPendingCount ?></span>
                    </a>
                  </li>
                  <?php
                    $arPendingCount = 0;
                    try {
                        $arDb = \Config\Database::connect();
                        if ($arDb->tableExists('attendance_requests')) {
                            $arPendingCount = (int)($arDb->query("SELECT COUNT(*) AS cnt FROM attendance_requests WHERE status = 'Pending'")->getRowArray()['cnt'] ?? 0);
                        }
                    } catch (\Throwable $e) {
                        $arPendingCount = 0;
                    }
                  ?>
                  <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between" href="/attendance-requests">
                      <span>Attendance Request</span>
                      <span id="ar-sidebar-badge" class="badge rounded-pill" style="background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.15); color: var(--hr-primary-text, #0b3d2e); font-size: 11px; <?= $arPendingCount > 0 ? '' : 'display:none;' ?>"><?= $arPendingCount ?></span>
                    </a>
                  </li>
                  <script>
                  (function() {
                      function refreshMprBadge() {
                          fetch('<?= base_url('missing-punch-out-requests/count') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                              .then(r => r.json())
                              .then(d => {
                                  var b = document.getElementById('mpr-sidebar-badge');
                                  if (!b || !d) return;
                                  var c = parseInt(d.count || 0, 10);
                                  b.textContent = c;
                                  b.style.display = c > 0 ? 'inline-block' : 'none';
                              })
                              .catch(() => {});
                          fetch('<?= base_url('attendance-requests/count') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                              .then(r => r.json())
                              .then(d => {
                                  var b = document.getElementById('ar-sidebar-badge');
                                  if (!b || !d) return;
                                  var c = parseInt(d.count || 0, 10);
                                  b.textContent = c;
                                  b.style.display = c > 0 ? 'inline-block' : 'none';
                              })
                              .catch(() => {});
                      }
                      setInterval(refreshMprBadge, 15000);
                  })();
                  </script>
                </ul>
              </div>
            </li>
          <?php elseif ($isDeptManager): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#form-elements" aria-expanded="false" aria-controls="form-elements">
                <i class="menu-icon mdi mdi-card-text-outline"></i>
                <span class="menu-title">Attendance</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="form-elements">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"><a class="nav-link" href="/view-calendar">Dept Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/attendence">My Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/attendance-requests">Attendance Request</a></li>
                  <li class="nav-item"><a class="nav-link" href="/attendance-dashboard">Attendance Dashboard</a></li>
                  <li class="nav-item"><a class="nav-link" href="/late-attendance">Late Attendance</a></li>
                  <li class="nav-item"><a class="nav-link" href="/shift-change">Shift Change</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/view-calendar') ?>">
                <i class="menu-icon mdi mdi-card-text-outline"></i>
                <span class="menu-title">Attendance</span>
              </a>
            </li>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/attendance-requests') ?>">
                <i class="menu-icon mdi mdi-calendar-check-outline"></i>
                <span class="menu-title">Attendance Request</span>
              </a>
            </li>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/missing-punch-out-requests') ?>">
                <i class="menu-icon mdi mdi-clock-alert-outline"></i>
                <span class="menu-title">Missing Punch Out Request</span>
              </a>
            </li>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/additional-requests') ?>">
                <i class="menu-icon mdi mdi-clipboard-text-clock-outline"></i>
                <span class="menu-title">Additional Request</span>
              </a>
            </li>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/shift-change') ?>">
                <i class="menu-icon mdi mdi-swap-horizontal"></i>
                <span class="menu-title">Shift Change Request</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'leaves', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#cha-rts" aria-expanded="false" aria-controls="cha-rts">
                <i class="menu-icon mdi mdi-calendar"></i>
                <span class="menu-title">Leaves</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="cha-rts">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/leaveview">Review Branch Leaves</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/addleave">Apply Leave</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/employee-live-request">Employee Leave Request</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/comp-off/add">Add Comp-Off Leave</a></li>
                  <?php if ($isAdminOrHr): ?>
                  <li class="nav-item"> <a class="nav-link" href="/weekly-off">Weekly Off</a></li>
                  <?php endif; ?>
                  <li class="nav-item"> <a class="nav-link" href="/comp-off">Monthly Comp-Off</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/leavetypeview">Leave Types</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/employee-leave-balance">Employee Leave Balance</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/leave-groups">Leave Groups</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/monthly-leave-absence">Monthly Leave &amp; Absence</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isDeptManager): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#cha-rts" aria-expanded="false" aria-controls="cha-rts">
                <i class="menu-icon mdi mdi-calendar"></i>
                <span class="menu-title">Leaves</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="cha-rts">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/leaveview">Review Team Leaves</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/addleave">Apply Leave</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/comp-off/add">Add Comp-Off Leave</a></li>
                  <?php if ($isAdminOrHr): ?>
                  <li class="nav-item"> <a class="nav-link" href="/weekly-off">Weekly Off</a></li>
                  <?php endif; ?>
                  <li class="nav-item"> <a class="nav-link" href="/comp-off">Monthly Comp-Off</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/leaveview') ?>">
                <i class="menu-icon mdi mdi-calendar"></i>
                <span class="menu-title">Leaves</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if ($isAdminOrHr && PermissionService::can($user, 'payroll', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#tabs" aria-expanded="false" aria-controls="tabs">
                <i class="menu-icon mdi mdi-currency-inr"></i>
                <span class="menu-title">Payroll</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="tabs">
                <ul class="nav flex-column sub-menu">
                  <?php if ($isAdmin || $role === 'global_hr' || can_view_salary()): ?>
                    <li class="nav-item"> <a class="nav-link" href="/financial-dashboard">Financial Dashboard</a></li>
                  <?php endif; ?>
                  <li class="nav-item"> <a class="nav-link" href="/payrollview">Manage Payroll</a></li>
                  <?php if (can_view_salary()): ?>
                    <li class="nav-item"> <a class="nav-link" href="/payroll">Add Payroll</a></li>
                  <?php endif; ?>
                  <li class="nav-item"> <a class="nav-link" href="/account-detail-view">Manage Account Detail</a></li>
                  <?php if (can_view_salary()): ?>
                    <li class="nav-item"> <a class="nav-link" href="/manageIncentive">Manage Incentive</a></li>
                    <li class="nav-item"> <a class="nav-link" href="/incentive-policies">Incentive Policies</a></li>
                    <li class="nav-item"> <a class="nav-link" href="/salaryStructure">Salary Structure (PF &amp; ESIC)</a></li>
                    <li class="nav-item"> <a class="nav-link" href="/direct-payroll">Direct Daily Payroll</a></li>
                    <li class="nav-item"> <a class="nav-link" href="/salary-groups/manage">Salary Groups</a></li>
                  <?php endif; ?>
                </ul>
              </div>
            </li>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#tables" aria-expanded="false" aria-controls="tables">
                <i class="menu-icon mdi mdi-table"></i>
                <span class="menu-title lh-base">Recruitment &amp; Onboarding</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="tables">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/jobview">Jobs</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/candidateview">Candidates</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/addinterview">Interviews Information</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/onboardingview">Employees Onboarding</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/offer-templates-view">Offer Letter Templates</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/ats">ATS &amp; Onboarding</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isBranchAdmin && can_view_salary()): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/financial-dashboard') ?>">
                <i class="menu-icon mdi mdi-currency-inr"></i>
                <span class="menu-title">Financial Dashboard</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'performance', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#ico-nsss" aria-expanded="false" aria-controls="ico-nsss">
                <i class="menu-icon mdi mdi-gauge"></i>
                <span class="menu-title">Performance</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ico-nsss">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/performanceview">Manage Performance</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/performance">Add Reviews</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/all-empof-month">Employee of the Month</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isDeptManager): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#ico-nsss" aria-expanded="false" aria-controls="ico-nsss">
                <i class="menu-icon mdi mdi-gauge"></i>
                <span class="menu-title">Performance</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="ico-nsss">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/performanceview">Team Performance</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/performance">Add Review</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="/performanceview">
                <i class="menu-icon mdi mdi-gauge"></i>
                <span class="menu-title">Performance</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'training', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                <i class="menu-icon mdi mdi-account-circle-outline"></i>
                <span class="menu-title">Training</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="auth">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/trainingview">Manage Training</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/training">Add Training</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isDeptManager): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#auth" aria-expanded="false" aria-controls="auth">
                <i class="menu-icon mdi mdi-account-circle-outline"></i>
                <span class="menu-title">Training</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="auth">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/trainingview">Team Training</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/training">Add Training</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="/trainingview">
                <i class="menu-icon mdi mdi-account-circle-outline"></i>
                <span class="menu-title">Training</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'task', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#task" aria-expanded="false" aria-controls="task">
                <i class="menu-icon mdi mdi-book-open"></i>
                <span class="menu-title">Task</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="task">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/taskview">Manage Task</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/task">Add Task</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/all_subtask">SubTask List</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#subtasks" aria-expanded="false" aria-controls="subtasks">
                <i class="menu-icon mdi mdi-book-open"></i>
                <span class="menu-title">Task</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="subtasks">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/taskview">Task</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/all_subtask">SubTask List</a></li>
                </ul>
              </div>
            </li>
          <?php endif; ?>

          <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'expense', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#expense" aria-expanded="false" aria-controls="expense">
                <i class="menu-icon mdi mdi-wallet"></i>
                <span class="menu-title">Expense</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="expense">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('expenses') ?>">Expense List</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('expenses/create') ?>">Add Expense</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('expenses/categories') ?>">Expense Categories</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('expenses') ?>">
                <i class="menu-icon mdi mdi-wallet"></i>
                <span class="menu-title">Expense</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if ($isAdminOrHr || $isBranchAdmin): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#announcementsMenu" aria-expanded="false" aria-controls="announcementsMenu">
                <i class="menu-icon mdi mdi-bullhorn"></i>
                <span class="menu-title">Announcements</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="announcementsMenu">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('announcements/admin') ?>">Manage Announcements</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('announcements/create') ?>">Add Announcement</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isDeptManager || $isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('announcements') ?>">
                <i class="menu-icon mdi mdi-bullhorn"></i>
                <span class="menu-title">Announcements</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if ($isAdminOrHr): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#complaintsMenu" aria-expanded="false" aria-controls="complaintsMenu">
                <i class="menu-icon mdi mdi-message-alert"></i>
                <span class="menu-title">Complaints &amp; Feedback</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="complaintsMenu">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('complaints/admin') ?>">Manage Complaints</a></li>
                  <li class="nav-item"> <a class="nav-link" href="<?= base_url('complaints/create') ?>">Add Complaint</a></li>
                </ul>
              </div>
            </li>
          <?php elseif ($isBranchAdmin || $isDeptManager || $isEmployee): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('complaints') ?>">
                <i class="menu-icon mdi mdi-message-alert"></i>
                <span class="menu-title">Complaints &amp; Feedback</span>
              </a>
            </li>
          <?php endif; ?>

          <?php if ($isAdminOrHr && PermissionService::can($user, 'eom', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#eomletter" aria-expanded="false" aria-controls="eomletter">
                <i class="menu-icon mdi mdi-star-circle"></i>
                <span class="menu-title">EOM</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="eomletter">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/all-empof-month">All EOM</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/addemp-month-performance">EOM Generate</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/emp-month-view">EOM Templates</a></li>
                </ul>
              </div>
            </li>
            <?php if ($isAdminOrHr && PermissionService::can($user, 'experience_letter', 'view')): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#exp" aria-expanded="false" aria-controls="exp">
                <i class="menu-icon mdi mdi-file-account-outline"></i>
                <span class="menu-title">Experience Letter</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="exp">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/exprience-templates-view">Experience Template</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/generate-letter">Generate Letter</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/increment-letter-template">Increment / Promotion Template</a></li>
                </ul>
              </div>
            </li>
            <?php endif; ?>
          <?php endif; ?>

          <?php if ($isEmployee || $role === 'hr'): ?>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/company-rules') ?>">
                <i class="menu-icon mdi mdi-file-document"></i>
                <span class="menu-title">Company Rule</span>
              </a>
            </li>
            <li class="nav-item erp-entry">
              <a class="nav-link" href="<?= base_url('/company-holidays') ?>">
                <i class="menu-icon mdi mdi-calendar-star"></i>
                <span class="menu-title">Company Holidays</span>
              </a>
            </li>
          <?php endif; ?>

          <li class="nav-item erp-entry">
            <a class="nav-link" data-bs-toggle="collapse" href="#resignationMenu" aria-expanded="false" aria-controls="resignationMenu">
              <i class="menu-icon mdi mdi-exit-to-app"></i>
              <span class="menu-title">Resignation &amp; Exit</span>
              <i class="menu-arrow"></i>
            </a>
            <div class="collapse" id="resignationMenu">
              <ul class="nav flex-column sub-menu">
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/resignation') ?>">My Resignation</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= base_url('/resignation/my-handover') ?>">My Handover Tasks</a></li>
                <?php if ($isAdminOrHr || $isBranchAdmin || $isDeptManager): ?>
                  <li class="nav-item"><a class="nav-link" href="<?= base_url('/resignation/manager') ?>">Manager Approvals</a></li>
                  <li class="nav-item"><a class="nav-link" href="<?= base_url('/resignation/clearance') ?>">Clearance Approvals</a></li>
                <?php endif; ?>
                <?php if ($isAdminOrHr): ?>
                  <li class="nav-item"><a class="nav-link" href="<?= base_url('/resignation/hr') ?>">All Resignations (HR)</a></li>
                <?php endif; ?>
              </ul>
            </div>
          </li>

        </ul>
      </div>
    </li>

    <?php if (strtolower((string) ($role ?? '')) !== 'candidate' && PermissionService::can($user, 'chat', 'view')): ?>
      <li class="nav-item erp-module erp-chat-wrap">
        <a class="nav-link erp-chat-link" href="<?= base_url('/chat') ?>">
          <i class="mdi mdi-forum-outline menu-icon"></i>
          <span class="menu-title">Chat</span>
          <span id="sidebar-chat-badge" class="badge rounded-pill ms-auto" style="background: var(--hr-primary, #0b3d2e); color: #ffffff; font-size: 11px; display: none;">0</span>
        </a>
      </li>
    <?php endif; ?>


    
    <?php if ($isAdminOrHr && PermissionService::can($user, 'reports', 'view')): ?>
      <li class="nav-item erp-module">
        <a class="nav-link erp-module-toggle erp-module-reports" data-bs-toggle="collapse" href="#erpReportsMenu" aria-expanded="false" aria-controls="erpReportsMenu">
          <i class="mdi mdi-chart-box-outline menu-icon"></i>
          <span class="menu-title">Reports</span>
          <i class="mdi mdi-chevron-down erp-chevron"></i>
        </a>
        <div class="collapse" id="erpReportsMenu">
          <ul class="nav flex-column erp-group-list">
            <li class="nav-item erp-entry"><a class="nav-link" href="/empReport"><i class="menu-icon mdi mdi-account"></i><span class="menu-title">Employee Report</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/leaveReport"><i class="menu-icon mdi mdi-calendar"></i><span class="menu-title">Leave Report</span></a></li>
            <?php if (can_view_salary()): ?>
              <li class="nav-item erp-entry"><a class="nav-link" href="/salaryReport"><i class="menu-icon mdi mdi-currency-inr"></i><span class="menu-title">Payrolls Report</span></a></li>
            <?php endif; ?>
            <li class="nav-item erp-entry"><a class="nav-link" href="/attendanceReport"><i class="menu-icon mdi mdi-card-text-outline"></i><span class="menu-title">Attendance Report</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/performReport"><i class="menu-icon mdi mdi-gauge"></i><span class="menu-title">Performance Report</span></a></li>
            <?php if (can_view_salary()): ?>
              <li class="nav-item erp-entry"><a class="nav-link" href="/ctcReport"><i class="menu-icon mdi mdi-calculator-variant-outline"></i><span class="menu-title">CTC Report</span></a></li>
            <?php endif; ?>
          </ul>
        </div>
      </li>

    <?php endif; ?>

    <?php if (($isAdminOrHr || $isBranchAdmin) && PermissionService::can($user, 'settings', 'view')): ?>
      <li class="nav-item erp-module">
        <a class="nav-link erp-module-toggle erp-module-settings" data-bs-toggle="collapse" href="#erpSettingsMenu" aria-expanded="false" aria-controls="erpSettingsMenu">
          <i class="mdi mdi-cog-outline menu-icon"></i>
          <span class="menu-title">Settings</span>
          <i class="mdi mdi-chevron-down erp-chevron"></i>
        </a>
        <div class="collapse" id="erpSettingsMenu">
          <ul class="nav flex-column erp-group-list">
            <li class="nav-item erp-entry"><a class="nav-link" href="/id-card-templates"><i class="menu-icon mdi mdi-card-account-details-outline"></i><span class="menu-title">ID Card Templates</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/settings/whatsapp"><i class="menu-icon mdi mdi-whatsapp"></i><span class="menu-title">WhatsApp Settings</span></a></li>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#shiftManagementMenu" aria-expanded="false" aria-controls="shiftManagementMenu">
                <i class="menu-icon mdi mdi-clock-outline"></i>
                <span class="menu-title">Shift Management</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="shiftManagementMenu">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"><a class="nav-link" href="/shifts">Shifts</a></li>
                  <li class="nav-item"><a class="nav-link" href="/shifts/assign">Assign Shift</a></li>
                  <?php
                    $scPendingCount = 0;
                    try {
                        $scRoleKey  = strtolower((string) ($role ?? 'employee'));
                        $scUserId   = (int) ($user->sub ?? 0);
                        $scBranchId = $authService->getBranchId();
                        if ($scUserId > 0) {
                            $scPendingCount = (new \App\Models\ShiftChangeRequestModel())->getScopedPendingCount($scRoleKey, $scUserId, $scBranchId ? (int) $scBranchId : null);
                        }
                    } catch (\Throwable $e) {
                        $scPendingCount = 0;
                    }
                  ?>
                  <li class="nav-item">
                    <a class="nav-link d-flex align-items-center justify-content-between" href="/shift-change">
                      <span>Shift Change</span>
                      <span id="sc-sidebar-badge" class="badge rounded-pill" style="background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.15); color: var(--hr-primary-text, #0b3d2e); font-size: 11px; <?= $scPendingCount > 0 ? '' : 'display:none;' ?>"><?= $scPendingCount ?></span>
                    </a>
                  </li>
                  <script>
                  (function() {
                      function refreshScBadge() {
                          fetch('<?= base_url('shift-change/count') ?>', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                              .then(r => r.json())
                              .then(d => {
                                  var b = document.getElementById('sc-sidebar-badge');
                                  if (!b || !d) return;
                                  var c = parseInt(d.count || 0, 10);
                                  b.textContent = c;
                                  b.style.display = c > 0 ? 'inline-block' : 'none';
                              })
                              .catch(() => {});
                      }
                      refreshScBadge();
                      setInterval(refreshScBadge, 20000);
                  })();
                  </script>
                </ul>
              </div>
            </li>
            <?php if ($isAdminOrHr): ?>
            <li class="nav-item erp-entry"><a class="nav-link" href="/locationview"><i class="menu-icon mdi mdi-map-marker"></i><span class="menu-title">Job Location</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/addressview"><i class="menu-icon mdi mdi-map"></i><span class="menu-title">Job Addresses</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/SMTPemail"><i class="menu-icon mdi mdi-email-outline"></i><span class="menu-title">SMTP Mail</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/view-rules"><i class="menu-icon mdi mdi-file-document-outline"></i><span class="menu-title">Company Rules View</span></a></li>
            <li class="nav-item erp-entry">
              <a class="nav-link" data-bs-toggle="collapse" href="#holidaysMenu" aria-expanded="false" aria-controls="holidaysMenu">
                <i class="menu-icon mdi mdi-calendar-star"></i>
                <span class="menu-title">Holidays</span>
                <i class="menu-arrow"></i>
              </a>
              <div class="collapse" id="holidaysMenu">
                <ul class="nav flex-column sub-menu">
                  <li class="nav-item"> <a class="nav-link" href="/add">Add Holiday</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/holidays">Manage Holiday</a></li>
                  <li class="nav-item"> <a class="nav-link" href="/holiday-groups">Holiday Group</a></li>
                </ul>
              </div>
            </li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/notification-settings"><i class="menu-icon mdi mdi-bell-outline"></i><span class="menu-title">Push Notifications</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/chat-settings"><i class="menu-icon mdi mdi-message-cog-outline"></i><span class="menu-title">Chat Settings</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/offer-templates-view"><i class="menu-icon mdi mdi-file-document"></i><span class="menu-title">Templates</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/digital-signature"><i class="menu-icon mdi mdi-draw"></i><span class="menu-title">Digital Signature</span></a></li>
            <?php if (strtolower((string) ($role ?? '')) === 'admin'): ?>
              <li class="nav-item erp-entry"><a class="nav-link" href="/salary-permissions"><i class="menu-icon mdi mdi-shield-lock-outline"></i><span class="menu-title">Salary Permissions</span></a></li>
            <?php endif; ?>
            <li class="nav-item erp-entry"><a class="nav-link" href="/multi-branch-permissions"><i class="menu-icon mdi mdi-map-marker-multiple-outline"></i><span class="menu-title">Multi-Branch Check-In</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/theme-settings"><i class="menu-icon mdi mdi-palette-outline"></i><span class="menu-title">Theme Color</span></a></li>
            <?php endif; ?>
          </ul>
        </div>
      </li>

    <?php endif; ?>

    <?php if ($isAdminOrHr && PermissionService::can($user, 'masters', 'view')): ?>
      <li class="nav-item erp-module">
        <a class="nav-link erp-module-toggle erp-module-masters" data-bs-toggle="collapse" href="#erpMastersMenu" aria-expanded="false" aria-controls="erpMastersMenu">
          <i class="mdi mdi-database-outline menu-icon"></i>
          <span class="menu-title">Masters</span>
          <i class="mdi mdi-chevron-down erp-chevron"></i>
        </a>
        <div class="collapse" id="erpMastersMenu">
          <ul class="nav flex-column erp-group-list">
            <li class="nav-item erp-entry"><a class="nav-link" href="/countryview"><i class="menu-icon mdi mdi-earth"></i><span class="menu-title">Country</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/stateView"><i class="menu-icon mdi mdi-map-marker-radius"></i><span class="menu-title">State</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/cityview"><i class="menu-icon mdi mdi-city"></i><span class="menu-title">City</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/designationview"><i class="menu-icon mdi mdi-briefcase-outline"></i><span class="menu-title">Designations</span></a></li>
            <li class="nav-item erp-entry"><a class="nav-link" href="/leavetypeview"><i class="menu-icon mdi mdi-calendar-check"></i><span class="menu-title">Leave Types</span></a></li>
          </ul>
        </div>
      </li>
    <?php endif; ?>

    <?php /* Geofence Test hidden from sidebar
    <li class="nav-item erp-module erp-geofence">
      <a class="nav-link" href="<?= base_url('/geofence/test') ?>">
        <i class="menu-icon mdi mdi-crosshairs-gps"></i>
        <span class="menu-title">Geofence Test</span>
      </a>
    </li>
    */ ?>

    <!-- Legal Policies -->
    <li class="erp-legal-divider" aria-hidden="true"></li>
    <li class="nav-item erp-module erp-legal-item">
      <a class="nav-link" href="<?= base_url('/terms-and-conditions') ?>">
        <i class="menu-icon mdi mdi-file-document-outline"></i>
        <span class="menu-title">Terms &amp; Conditions</span>
      </a>
    </li>
    <li class="nav-item erp-module erp-legal-item">
      <a class="nav-link" href="<?= base_url('/privacy-policy') ?>">
        <i class="menu-icon mdi mdi-shield-account-outline"></i>
        <span class="menu-title">Privacy Policy</span>
      </a>
    </li>
    <li class="nav-item erp-module erp-legal-item">
      <a class="nav-link" href="<?= base_url('/no-refund-cancellation-policy') ?>">
        <i class="menu-icon mdi mdi-cancel"></i>
        <span class="menu-title">No Refund &amp; Cancellation Policy</span>
      </a>
    </li>

    <?php if ($sidebarHlNumber !== ''): ?>
    <li class="nav-item erp-helpline-wrap">
      <div class="erp-helpline-card" role="button" tabindex="0" data-bs-toggle="modal" data-bs-target="#globalHelplineModal" title="Open Customer Helpline Support">
        <div class="erp-helpline-top">
          <span class="erp-helpline-label"><i class="mdi mdi-headset"></i> Helpline</span>
          <?php if ($sidebarHlActive): ?>
            <span class="erp-helpline-online">Online</span>
          <?php else: ?>
            <span class="erp-helpline-offline">Offline</span>
          <?php endif; ?>
        </div>
        <div class="erp-helpline-hours">Mon–Fri: <?= esc($sidebarHlMonFri) ?> | Sat: <?= esc($sidebarHlSat) ?></div>
      </div>
    </li>
    <?php endif; ?>
  </ul>
</nav>

<script>
(function () {
  var input = document.getElementById('erpSidebarSearch');
  if (!input) return;

  input.addEventListener('input', function () {
    var query = this.value.trim().toLowerCase();
    var modules = document.querySelectorAll('#sidebar .erp-module');

    modules.forEach(function (module) {
      if (module.classList.contains('erp-dashboard-wrap') || module.classList.contains('erp-geofence')) {
        var label = (module.textContent || '').toLowerCase();
        module.style.display = (!query || label.indexOf(query) !== -1) ? '' : 'none';
        return;
      }

      var entries = module.querySelectorAll('.erp-entry');
      var any = false;
      entries.forEach(function (entry) {
        var text = (entry.textContent || '').toLowerCase();
        var match = !query || text.indexOf(query) !== -1;
        entry.style.display = match ? '' : 'none';
        if (match) any = true;
      });

      var title = '';
      var toggle = module.querySelector('.erp-module-toggle .menu-title');
      if (toggle) title = (toggle.textContent || '').toLowerCase();
      if (query && title.indexOf(query) !== -1) {
        entries.forEach(function (entry) { entry.style.display = ''; });
        any = true;
      }

      module.style.display = any ? '' : 'none';
      var panel = module.querySelector(':scope > .collapse');
      if (query && any && panel) panel.classList.add('show');
    });
  });
})();
</script>
