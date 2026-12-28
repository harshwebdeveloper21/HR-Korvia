<?php
$gsAuth        = new \App\Services\AuthService(\Config\Services::request());
$gsUser        = $gsAuth->check();
$gsRole        = strtolower(trim((string) ($gsUser->role ?? session()->get('role') ?? '')));
$gsIsAdmin     = ($gsRole === 'admin');
$gsIsHr        = ($gsRole === 'hr');
$gsIsAdminOrHr = ($gsIsAdmin || $gsIsHr);
$gsIsBranch    = ($gsRole === 'branch_admin');
$gsIsDept      = ($gsRole === 'department_manager');
$gsIsEmp       = ($gsRole === 'employee');

if (!function_exists('can_view_salary') && is_file(APPPATH . 'Helpers/salary_permission_helper.php')) {
    helper('salary_permission');
}
if (!function_exists('b2b_has_any_access') && is_file(APPPATH . 'Helpers/b2b_permission_helper.php')) {
    helper('b2b_permission');
}

$gsCanSalary    = $gsIsAdmin || (function_exists('can_view_salary') && can_view_salary(null, $gsUser));
$gsHasB2b       = $gsIsAdmin || (function_exists('b2b_has_any_access') && b2b_has_any_access());
$gsCanB2bView   = $gsIsAdmin || (function_exists('b2b_can') && b2b_can('b2b.view'));
$gsCanB2bManage = $gsIsAdmin || (function_exists('b2b_can') && b2b_can('b2b.manage'));
$gsCanB2bComp   = $gsIsAdmin || (function_exists('b2b_can') && b2b_can('b2b.companies'));

$gsPages = [];
$gsAdd = static function (bool $allowed, string $title, string $group, string $route, string $icon, string $keywords = '') use (&$gsPages): void {
    if (!$allowed) {
        return;
    }
    $gsPages[] = [
        'title'    => $title,
        'group'    => $group,
        'route'    => base_url(ltrim($route, '/')),
        'icon'     => $icon,
        'keywords' => $keywords,
    ];
};

// Dashboard & Dashboard Tabs
$gsAdd(true, 'Dashboard (Main Overview)', 'Dashboard', '/dashboard', 'mdi-speedometer', 'home main overview kpi stats');
$gsAdd(($gsIsAdminOrHr || $gsIsBranch) && $gsCanSalary, 'Financial Dashboard', 'Dashboard', '/financial-dashboard', 'mdi-currency-inr', 'finance payroll salary cost expense budget tab');
$gsAdd(true, 'Attendance Dashboard', 'Dashboard', '/attendance-dashboard', 'mdi-calendar-clock', 'present absent late checkin checkout tab');
$gsAdd(true, 'Employee Dashboard', 'Dashboard', '/employee-dashboard', 'mdi-account-box-outline', 'staff profile overview tab');
$gsAdd($gsCanB2bView, 'B2B Employee Dashboard', 'Dashboard', '/b2b/dashboard', 'mdi-domain', 'b2b field staff dashboard tab');

// HR - Employees
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Manage Employee', 'HR • Employees', '/empview', 'mdi-account-multiple', 'employees staff list directory view');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Add Employee', 'HR • Employees', '/employee', 'mdi-account-plus-outline', 'new employee create onboard joining');
$gsAdd(true, 'Employee Timesheet', 'HR • Employees', '/timesheet', 'mdi-clock-time-four-outline', 'hours log work time');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Gadget Issuance', 'HR • Employees', '/gadget-issuance', 'mdi-laptop', 'assets devices laptop phone');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Allocate ID Card', 'HR • Employees', '/allocate-id-card', 'mdi-card-account-details', 'id badge card assign');
$gsAdd(true, 'Organization Tree', 'HR • Employees', '/organization-tree', 'mdi-sitemap-outline', 'hierarchy org chart team structure');

// HR - B2B
if ($gsHasB2b) {
    $gsAdd($gsCanB2bManage || $gsCanB2bView, 'B2B Manage Staff', 'HR • B2B', '/b2b/employees', 'mdi-account-tie-outline', 'b2b employees field staff');
    $gsAdd($gsCanB2bComp, 'B2B Client Management', 'HR • B2B', '/b2b/clients', 'mdi-storefront-outline', 'b2b clients companies visits');
    $gsAdd($gsIsAdmin, 'B2B Permissions', 'HR • B2B', '/b2b/permissions', 'mdi-shield-account-outline', 'b2b access roles permissions');
}

// HR - Branches, Departments & Transfer
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'All Branches', 'HR • Branches', '/branches', 'mdi-office-building', 'branch office location');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Branch Managers', 'HR • Branches', '/branch-managers', 'mdi-account-star-outline', 'branch admin manager');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'All Departments', 'HR • Departments', '/departmentview', 'mdi-domain', 'dept teams');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Department Managers', 'HR • Departments', '/department-managers', 'mdi-account-supervisor-outline', 'dept manager hod');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Staff Transfer', 'HR • Employees', '/staff-transfer', 'mdi-swap-horizontal-bold', 'branch transfer relocate move');

// HR - Attendance
$gsAdd(true, 'Manage Attendance', 'HR • Attendance', '/view-calendar', 'mdi-calendar-month', 'attendance calendar daily punch present absent');
$gsAdd(!$gsIsEmp, 'Attendance', 'HR • Attendance', '/attendence', 'mdi-card-text-outline', 'attendance list log checkin checkout');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'View Attendance', 'HR • Attendance', '/view', 'mdi-eye-outline', 'attendance records view');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Add Attendance', 'HR • Attendance', '/add-attendance', 'mdi-calendar-plus', 'manual attendance mark');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Monthly Attendance', 'HR • Attendance', '/monthly-attendance', 'mdi-calendar-range', 'month sheet attendance');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Weekly Attendance', 'HR • Attendance', '/weekly-attendance', 'mdi-calendar-week', 'week sheet attendance');
$gsAdd(!$gsIsEmp, 'Late Attendance', 'HR • Attendance', '/late-attendance', 'mdi-clock-alert', 'late in delay coming');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Missing Punch Out', 'HR • Attendance', '/missing-punch-out', 'mdi-logout-variant', 'missed checkout punch out');
$gsAdd(true, 'Missing Punch Out Requests', 'HR • Attendance', '/missing-punch-out-requests', 'mdi-clock-alert-outline', 'missed checkout request approval');
$gsAdd(true, 'Attendance Requests', 'HR • Attendance', '/attendance-requests', 'mdi-calendar-check-outline', 'modification correction request approval');

// HR - Leaves
$gsAdd(true, 'Leaves', 'HR • Leaves', '/leaveview', 'mdi-calendar', 'leave list calendar review branch team');
$gsAdd(!$gsIsEmp, 'Apply Leave', 'HR • Leaves', '/addleave', 'mdi-calendar-plus', 'request add leave holiday');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Employee Leave Request', 'HR • Leaves', '/employee-live-request', 'mdi-calendar-account', 'live pending leave requests approval');
$gsAdd(!$gsIsEmp, 'Add Comp-Off Leave', 'HR • Leaves', '/comp-off/add', 'mdi-calendar-star', 'compensatory off leave');
$gsAdd(!$gsIsEmp, 'Monthly Comp-Off', 'HR • Leaves', '/comp-off', 'mdi-calendar-multiselect', 'comp off summary');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Employee Leave Balance', 'HR • Leaves', '/employee-leave-balance', 'mdi-scale-balance', 'remaining quota balance leave');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Leave Groups', 'HR • Leaves', '/leave-groups', 'mdi-account-group-outline', 'leave policy group');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Monthly Leave & Absence', 'HR • Leaves', '/monthly-leave-absence', 'mdi-calendar-remove', 'absent report monthly leave');

// HR - Payroll
$gsAdd($gsIsAdminOrHr, 'Manage Payroll', 'HR • Payroll', '/payrollview', 'mdi-currency-inr', 'payroll salary payslip wages payment');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'Add Payroll', 'HR • Payroll', '/payroll', 'mdi-cash-plus', 'create generate salary payroll payslip');
$gsAdd($gsIsAdminOrHr, 'Manage Account Detail', 'HR • Payroll', '/account-detail-view', 'mdi-bank-outline', 'bank account ifsc payment salary');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'Manage Incentive', 'HR • Payroll', '/manageIncentive', 'mdi-trophy-outline', 'bonus commission incentive salary');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'Incentive Policies', 'HR • Payroll', '/incentive-policies', 'mdi-file-percent-outline', 'incentive slab target policy commission');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'Salary Structure (PF & ESIC)', 'HR • Payroll', '/salaryStructure', 'mdi-file-table-outline', 'pf esic pt basic hra ctc salary breakdown');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'Direct Daily Payroll', 'HR • Payroll', '/direct-payroll', 'mdi-cash-fast', 'daily wages payroll');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'Salary Groups', 'HR • Payroll', '/salary-groups/manage', 'mdi-account-cash-outline', 'pf pt esic group salary');

// HR - Recruitment & Onboarding
$gsAdd($gsIsAdminOrHr, 'Jobs', 'HR • Recruitment', '/jobview', 'mdi-briefcase-outline', 'recruitment opening vacancy hiring');
$gsAdd($gsIsAdminOrHr, 'Candidates', 'HR • Recruitment', '/candidateview', 'mdi-account-search-outline', 'applicants hiring resume');
$gsAdd($gsIsAdminOrHr, 'Interviews Information', 'HR • Recruitment', '/addinterview', 'mdi-account-voice', 'interview schedule hiring');
$gsAdd($gsIsAdminOrHr, 'Employees Onboarding', 'HR • Recruitment', '/onboardingview', 'mdi-account-arrow-right-outline', 'joining onboard new hire');
$gsAdd($gsIsAdminOrHr, 'Offer Letter Templates', 'HR • Recruitment', '/offer-templates-view', 'mdi-file-document-edit-outline', 'offer letter template');
$gsAdd($gsIsAdminOrHr, 'ATS & Onboarding', 'HR • Recruitment', '/ats', 'mdi-clipboard-account-outline', 'ats pipeline applicant tracking whatsapp invite');

// HR - Performance, Training, Task, Expense, etc.
$gsAdd(true, 'Manage Performance', 'HR • Performance', '/performanceview', 'mdi-gauge', 'review rating appraisal kpi');
$gsAdd(!$gsIsEmp, 'Add Performance Review', 'HR • Performance', '/performance', 'mdi-star-plus-outline', 'review rating appraisal');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Employee of the Month', 'HR • Performance', '/all-empof-month', 'mdi-star-circle', 'eom award winner');
$gsAdd(true, 'Manage Training', 'HR • Training', '/trainingview', 'mdi-school-outline', 'course learning skill');
$gsAdd(!$gsIsEmp, 'Add Training', 'HR • Training', '/training', 'mdi-plus-circle-outline', 'new training session');
$gsAdd(true, 'Manage Task', 'HR • Task', '/taskview', 'mdi-book-open', 'todo work assignment');
$gsAdd(!$gsIsEmp, 'Add Task', 'HR • Task', '/task', 'mdi-playlist-plus', 'new task assign');
$gsAdd(true, 'SubTask List', 'HR • Task', '/all_subtask', 'mdi-format-list-checks', 'subtask checklist');
$gsAdd(true, 'Expense List', 'HR • Expense', '/expenses', 'mdi-wallet', 'reimbursement claim bills');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Add Expense', 'HR • Expense', '/expenses/create', 'mdi-wallet-plus', 'new expense bill claim');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Expense Categories', 'HR • Expense', '/expenses/categories', 'mdi-shape-outline', 'expense type category');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Manage Announcements', 'HR • Announcements', '/announcements/admin', 'mdi-bullhorn', 'notice board news');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Add Announcement', 'HR • Announcements', '/announcements/create', 'mdi-bullhorn-outline', 'new notice post');
$gsAdd($gsIsDept || $gsIsEmp, 'Announcements', 'HR • Announcements', '/announcements', 'mdi-bullhorn', 'notice board news');
$gsAdd($gsIsAdminOrHr, 'Manage Complaints', 'HR • Complaints', '/complaints/admin', 'mdi-message-alert', 'feedback grievance issue');
$gsAdd($gsIsAdminOrHr, 'Add Complaint', 'HR • Complaints', '/complaints/create', 'mdi-message-plus-outline', 'feedback grievance');
$gsAdd(!$gsIsAdminOrHr, 'Complaints & Feedback', 'HR • Complaints', '/complaints', 'mdi-message-alert', 'feedback grievance issue');
$gsAdd($gsIsAdminOrHr, 'EOM Generate', 'HR • EOM', '/addemp-month-performance', 'mdi-certificate-outline', 'employee of the month certificate');
$gsAdd($gsIsAdminOrHr, 'EOM Templates', 'HR • EOM', '/emp-month-view', 'mdi-file-star-outline', 'eom template design');
$gsAdd($gsIsAdminOrHr, 'Experience Template', 'HR • Letters', '/exprience-templates-view', 'mdi-file-account-outline', 'experience certificate template');
$gsAdd($gsIsAdminOrHr, 'Generate Experience Letter', 'HR • Letters', '/generate-letter', 'mdi-file-certificate-outline', 'relieving experience letter');
$gsAdd($gsIsAdminOrHr, 'Increment / Promotion Template', 'HR • Letters', '/increment-letter-template', 'mdi-trending-up', 'salary increment promotion letter');
$gsAdd($gsIsEmp, 'Company Rules', 'HR • Company', '/company-rules', 'mdi-file-document', 'policy handbook rules');
$gsAdd($gsIsEmp, 'Company Holidays', 'HR • Company', '/company-holidays', 'mdi-calendar-star', 'holiday list festival');
$gsAdd(true, 'My Resignation', 'HR • Resignation', '/resignation', 'mdi-exit-to-app', 'exit quit notice period');
$gsAdd(true, 'My Handover Tasks', 'HR • Resignation', '/resignation/my-handover', 'mdi-clipboard-check-outline', 'handover exit checklist');
$gsAdd($gsIsAdminOrHr || $gsIsBranch || $gsIsDept, 'Resignation Manager Approvals', 'HR • Resignation', '/resignation/manager', 'mdi-account-check-outline', 'exit approval');
$gsAdd($gsIsAdminOrHr || $gsIsBranch || $gsIsDept, 'Clearance Approvals', 'HR • Resignation', '/resignation/clearance', 'mdi-shield-check-outline', 'exit clearance noc');
$gsAdd($gsIsAdminOrHr, 'All Resignations (HR)', 'HR • Resignation', '/resignation/hr', 'mdi-account-remove-outline', 'all exit list hr');

// Chat
$gsAdd($gsRole !== 'candidate', 'Chat', 'Chat', '/chat', 'mdi-forum-outline', 'message team conversation inbox');

// Reports
$gsAdd($gsIsAdminOrHr, 'Employee Report', 'Reports', '/empReport', 'mdi-account', 'staff directory export report');
$gsAdd($gsIsAdminOrHr, 'Leave Report', 'Reports', '/leaveReport', 'mdi-calendar', 'leave export report');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'Payrolls Report', 'Reports', '/salaryReport', 'mdi-currency-inr', 'salary payroll export pdf excel report');
$gsAdd($gsIsAdminOrHr, 'Attendance Report', 'Reports', '/attendanceReport', 'mdi-card-text-outline', 'attendance export report');
$gsAdd($gsIsAdminOrHr, 'Performance Report', 'Reports', '/performReport', 'mdi-gauge', 'review appraisal export report');
$gsAdd($gsIsAdminOrHr && $gsCanSalary, 'CTC Report', 'Reports', '/ctcReport', 'mdi-calculator-variant-outline', 'cost to company salary ctc breakdown annual monthly report');

// Settings
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'ID Card Templates', 'Settings', '/id-card-templates', 'mdi-card-account-details-outline', 'badge card design');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'WhatsApp Settings', 'Settings', '/settings/whatsapp', 'mdi-whatsapp', 'qr connect bridge logs message whatsapp');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Shifts', 'Settings • Shift', '/shifts', 'mdi-clock-outline', 'shift timing schedule');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Assign Shift', 'Settings • Shift', '/shifts/assign', 'mdi-account-clock-outline', 'assign employee shift');
$gsAdd(true, 'Shift Change', 'Settings • Shift', '/shift-change', 'mdi-swap-horizontal', 'shift change request');
$gsAdd($gsIsAdminOrHr, 'Job Location', 'Settings', '/locationview', 'mdi-map-marker', 'geofence office location gps');
$gsAdd($gsIsAdminOrHr, 'Job Addresses', 'Settings', '/addressview', 'mdi-map', 'office address');
$gsAdd($gsIsAdminOrHr, 'SMTP Mail', 'Settings', '/SMTPemail', 'mdi-email-outline', 'email mail server config');
$gsAdd($gsIsAdminOrHr, 'Company Rules View', 'Settings', '/view-rules', 'mdi-file-document-outline', 'policy rules');
$gsAdd($gsIsAdminOrHr, 'Add Holiday', 'Settings • Holidays', '/add', 'mdi-calendar-plus', 'new holiday festival');
$gsAdd($gsIsAdminOrHr, 'Manage Holiday', 'Settings • Holidays', '/holidays', 'mdi-calendar-star', 'holiday list');
$gsAdd($gsIsAdminOrHr, 'Holiday Group', 'Settings • Holidays', '/holiday-groups', 'mdi-calendar-multiple', 'branch holiday group');
$gsAdd($gsIsAdminOrHr, 'Push Notifications', 'Settings', '/notification-settings', 'mdi-bell-outline', 'alerts web push fcm');
$gsAdd($gsIsAdminOrHr, 'Chat Settings', 'Settings', '/chat-settings', 'mdi-message-cog-outline', 'messaging config');
$gsAdd($gsIsAdminOrHr, 'Templates', 'Settings', '/offer-templates-view', 'mdi-file-document', 'offer letter template');
$gsAdd($gsIsAdminOrHr, 'Digital Signature', 'Settings', '/digital-signature', 'mdi-draw', 'signature stamp pdf');
$gsAdd($gsIsAdmin, 'Salary Permissions', 'Settings', '/salary-permissions', 'mdi-shield-lock-outline', 'salary visibility roles access');
$gsAdd($gsIsAdminOrHr, 'Multi-Branch Check-In', 'Settings', '/multi-branch-permissions', 'mdi-map-marker-multiple-outline', 'multi branch checkin checkout location permissions');
$gsAdd($gsIsAdminOrHr, 'Theme Color', 'Settings', '/theme-settings', 'mdi-palette-outline', 'branding color ui appearance');

// Masters
$gsAdd($gsIsAdminOrHr, 'Country', 'Masters', '/countryview', 'mdi-earth', 'countries master');
$gsAdd($gsIsAdminOrHr, 'State', 'Masters', '/stateView', 'mdi-map-marker-radius', 'states master');
$gsAdd($gsIsAdminOrHr, 'City', 'Masters', '/cityview', 'mdi-city', 'cities master');
$gsAdd($gsIsAdminOrHr, 'Designations', 'Masters', '/designationview', 'mdi-briefcase-outline', 'job title position role master');
$gsAdd($gsIsAdminOrHr || $gsIsBranch, 'Leave Types', 'Masters', '/leavetypeview', 'mdi-calendar-check', 'casual sick paid leave master');
?>

<style>
  #globalSearchBackdrop {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.52);
    backdrop-filter: blur(2px);
    z-index: 10050;
    display: none;
    align-items: flex-start;
    justify-content: center;
    padding: 64px 16px 24px;
  }
  #globalSearchBackdrop.open {
    display: flex;
  }
  #globalSearchDialog {
    width: 100%;
    max-width: 680px;
    max-height: calc(100dvh - 88px);
    background: #ffffff;
    border-radius: 14px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
    border: 1px solid #e2e8f0;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    font-family: "Manrope", "Poppins", sans-serif;
  }
  .gs-header {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 16px;
    border-bottom: 1px solid #e2e8f0;
    background: #ffffff;
    flex-shrink: 0;
  }
  .gs-header .gs-search-icon {
    font-size: 21px;
    color: var(--hr-primary-text, #0b3d2e);
    flex-shrink: 0;
  }
  #globalSearchInput {
    flex: 1;
    border: none !important;
    outline: none !important;
    box-shadow: none !important;
    font-size: 15px;
    color: #0f172a;
    background: transparent;
    padding: 4px 0;
    min-width: 0;
  }
  #globalSearchInput::placeholder {
    color: #94a3b8;
  }
  .gs-kbd {
    display: inline-flex;
    align-items: center;
    padding: 2px 7px;
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
    background: #f1f5f9;
    border: 1px solid #cbd5e1;
    border-radius: 5px;
    flex-shrink: 0;
  }
  #globalSearchClose {
    border: none;
    background: transparent;
    color: #64748b;
    font-size: 20px;
    padding: 2px 6px;
    border-radius: 6px;
    cursor: pointer;
    line-height: 1;
  }
  #globalSearchClose:hover {
    background: #f1f5f9;
    color: #0f172a;
  }
  #globalSearchBody {
    flex: 1 1 auto;
    min-height: 0;
    overflow-y: auto;
    padding: 10px 10px 12px;
    -webkit-overflow-scrolling: touch;
  }
  .gs-section-title {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    padding: 8px 10px 4px;
  }
  .gs-clear-btn {
    background: none;
    border: none;
    color: var(--hr-primary-text, #0b3d2e);
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
    padding: 0;
    text-transform: none;
    letter-spacing: 0;
  }
  .gs-clear-btn:hover { text-decoration: underline; }
  .gs-item {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 9px 10px;
    border-radius: 9px;
    text-decoration: none !important;
    color: #0f172a;
    cursor: pointer;
    transition: background 0.12s ease;
  }
  .gs-item:hover,
  .gs-item.active {
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.08);
  }
  .gs-item.gs-item-highlight {
    border: 1px solid rgba(var(--hr-primary-rgb, 11, 61, 46), 0.28);
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.05);
    margin-bottom: 4px;
  }
  .gs-item.gs-item-highlight.active,
  .gs-item.gs-item-highlight:hover {
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12);
  }
  .gs-icon-box {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    background: #f1f5f9;
    color: var(--hr-primary-text, #0b3d2e);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .gs-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    object-fit: cover;
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.12);
    color: var(--hr-primary-text, #0b3d2e);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
  }
  .gs-item-title {
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.25;
  }
  .gs-item-sub {
    font-size: 11.5px;
    color: #64748b;
    line-height: 1.3;
    margin-top: 1px;
  }
  .gs-code-badge {
    display: inline-block;
    background: #e2e8f0;
    color: #1e293b;
    font-size: 10.5px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 4px;
    margin-right: 4px;
  }
  .gs-emp-card {
    border-radius: 10px;
    padding: 9px 10px;
    margin-bottom: 4px;
    border: 1px solid transparent;
    transition: background 0.12s ease, border-color 0.12s ease;
  }
  .gs-emp-card:hover,
  .gs-emp-card.active {
    background: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.06);
    border-color: rgba(var(--hr-primary-rgb, 11, 61, 46), 0.18);
  }
  .gs-emp-top {
    display: flex;
    align-items: center;
    gap: 11px;
    text-decoration: none !important;
    color: inherit;
  }
  .gs-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-top: 7px;
    padding-left: 49px;
  }
  .gs-action-chip {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--hr-primary-text, #0b3d2e) !important;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    text-decoration: none !important;
    transition: all 0.12s ease;
  }
  .gs-action-chip:hover {
    background: var(--hr-primary-text, #0b3d2e);
    border-color: var(--hr-primary-text, #0b3d2e);
    color: #ffffff !important;
  }
  .gs-action-chip i { font-size: 13px; }
  .gs-state {
    text-align: center;
    padding: 28px 16px;
    color: #64748b;
    font-size: 13.5px;
  }
  .gs-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 8px 14px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    font-size: 11.5px;
    color: #64748b;
    flex-shrink: 0;
  }
  @media (max-width: 575.98px) {
    #globalSearchBackdrop {
      padding: 12px 10px;
    }
    #globalSearchDialog {
      max-height: calc(100dvh - 24px);
      border-radius: 12px;
    }
    .gs-kbd, .gs-footer {
      display: none;
    }
    .gs-actions {
      padding-left: 0;
    }
  }
</style>

<div id="globalSearchBackdrop" role="dialog" aria-modal="true" aria-label="Global Search">
  <div id="globalSearchDialog">
    <div class="gs-header">
      <i class="mdi mdi-magnify gs-search-icon"></i>
      <input type="text" id="globalSearchInput" placeholder="Search pages, employees, or &quot;payroll amit&quot;..." autocomplete="off" spellcheck="false">
      <span class="gs-kbd">ESC</span>
      <button type="button" id="globalSearchClose" aria-label="Close search"><i class="mdi mdi-close"></i></button>
    </div>
    <div id="globalSearchBody"></div>
    <div class="gs-footer">
      <div><span class="gs-kbd">&uarr;</span> <span class="gs-kbd">&darr;</span> Navigate &nbsp;&middot;&nbsp; <span class="gs-kbd">Enter</span> Open</div>
      <div>Press <span class="gs-kbd">Ctrl+K</span> anytime</div>
    </div>
  </div>
</div>

<script>
(function () {
  const GLOBAL_SEARCH_PAGES = <?= json_encode($gsPages, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?>;
  const GLOBAL_SEARCH_API   = '<?= base_url('api/global-search') ?>';
  const BASE_URL            = '<?= rtrim(base_url(), '/') ?>';
  const RECENT_KEY          = 'korvia_global_search_recent';
  const MAX_RECENT          = 6;

  // Intent map for combined searches like "payroll amit" or "amit leave"
  const INTENT_DEFS = [
    {
      key: 'payroll',
      label: 'Payroll',
      icon: 'mdi-currency-inr',
      words: ['payroll', 'payrolls', 'salary', 'salaries', 'payslip', 'payslips', 'slip'],
      can: (e) => e.actions && e.actions.can_payroll,
      url: (e) => `${BASE_URL}/payrollview?user_id=${encodeURIComponent(e.id)}&q=${encodeURIComponent(e.name)}`
    },
    {
      key: 'ctc',
      label: 'CTC Report',
      icon: 'mdi-calculator-variant-outline',
      words: ['ctc'],
      can: (e) => e.actions && e.actions.can_ctc,
      url: (e) => `${BASE_URL}/ctcReport?employee_id=${encodeURIComponent(e.id)}`
    },
    {
      key: 'attendance',
      label: 'Attendance',
      icon: 'mdi-calendar-clock',
      words: ['attendance', 'attendence', 'present', 'absent', 'punch', 'late'],
      can: (e) => e.actions && e.actions.can_attendance,
      url: (e) => `${BASE_URL}/view-calendar?user_id=${encodeURIComponent(e.id)}`
    },
    {
      key: 'leave',
      label: 'Leaves',
      icon: 'mdi-calendar',
      words: ['leave', 'leaves', 'compoff'],
      can: (e) => e.actions && e.actions.can_leave,
      url: (e) => `${BASE_URL}/leaveview?user_id=${encodeURIComponent(e.id)}`
    },
    {
      key: 'edit',
      label: 'Edit Employee',
      icon: 'mdi-pencil-outline',
      words: ['edit', 'update'],
      can: (e) => e.actions && e.actions.can_edit,
      url: (e) => `${BASE_URL}/employee/${encodeURIComponent(e.id)}`
    },
    {
      key: 'dashboard',
      label: 'Employee Dashboard',
      icon: 'mdi-account-box-outline',
      words: ['dashboard'],
      can: (e) => e.actions && e.actions.can_dashboard,
      url: (e) => `${BASE_URL}/employee-dashboard?employee_id=${encodeURIComponent(e.id)}`
    },
    {
      key: 'profile',
      label: 'Profile',
      icon: 'mdi-account-outline',
      words: ['profile', 'view'],
      can: (e) => e.actions && e.actions.can_view_profile,
      url: (e) => `${BASE_URL}/employee/profile/view/${encodeURIComponent(e.id)}`
    }
  ];

  const backdrop  = document.getElementById('globalSearchBackdrop');
  const input     = document.getElementById('globalSearchInput');
  const body      = document.getElementById('globalSearchBody');
  const closeBtn  = document.getElementById('globalSearchClose');
  if (!backdrop || !input || !body) return;

  let debounceTimer   = null;
  let activeAbortCtrl = null;
  let navItems        = [];
  let activeIndex     = -1;
  let lastQuery       = '';
  let lastEmployees   = [];
  let isLoading       = false;
  let hasError        = false;

  function esc(v) {
    return String(v == null ? '' : v)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function getRecent() {
    try {
      const raw = JSON.parse(localStorage.getItem(RECENT_KEY) || '[]');
      if (!Array.isArray(raw)) return [];
      return raw.map(function (item) {
        if (item && typeof item.url === 'string' && !/\/employee\/profile\/view\//.test(item.url)) {
          return Object.assign({}, item, {
            url: item.url.replace(/\/employee\/profile\/(\d+)([/?#]|$)/, '/employee/profile/view/$1$2')
          });
        }
        return item;
      });
    } catch (e) {
      return [];
    }
  }

  function saveRecent(entry) {
    if (!entry || !entry.title || !entry.url) return;
    try {
      const list = getRecent().filter(x => x.url !== entry.url);
      list.unshift({ title: entry.title, sub: entry.sub || '', icon: entry.icon || 'mdi-history', url: entry.url });
      localStorage.setItem(RECENT_KEY, JSON.stringify(list.slice(0, MAX_RECENT)));
    } catch (e) {}
  }

  function clearRecent() {
    try { localStorage.removeItem(RECENT_KEY); } catch (e) {}
    render();
  }

  function parseCombinedQuery(raw) {
    const tokens = raw.trim().toLowerCase().split(/\s+/).filter(Boolean);
    let matchedIntent = null;
    const empTokens = [];
    tokens.forEach(tok => {
      const norm = tok.replace(/[^a-z0-9]/g, '');
      const found = INTENT_DEFS.find(d => d.words.includes(norm));
      if (found && !matchedIntent && tokens.length > 1) {
        matchedIntent = found;
      } else {
        empTokens.push(tok);
      }
    });
    return {
      intent: matchedIntent,
      empQuery: empTokens.join(' ').trim()
    };
  }

  function filterPages(raw) {
    const q = raw.trim().toLowerCase();
    if (!q) return [];
    const tokens = q.split(/\s+/).filter(Boolean);
    return GLOBAL_SEARCH_PAGES.filter(p => {
      const hay = `${p.title} ${p.group} ${p.keywords}`.toLowerCase();
      return tokens.every(t => hay.indexOf(t) !== -1);
    }).slice(0, 8);
  }

  function navigateTo(url, meta) {
    if (!url) return;
    if (meta) saveRecent(meta);
    closeModal();
    window.location.href = url;
  }

  function setActive(idx) {
    const els = body.querySelectorAll('[data-gs-nav]');
    els.forEach(el => el.classList.remove('active'));
    if (!els.length) {
      activeIndex = -1;
      return;
    }
    if (idx < 0) idx = els.length - 1;
    if (idx >= els.length) idx = 0;
    activeIndex = idx;
    els[idx].classList.add('active');
    els[idx].scrollIntoView({ block: 'nearest' });
  }

  function render() {
    const q = input.value.trim();
    navItems = [];
    activeIndex = -1;

    if (!q) {
      const recent = getRecent();
      if (!recent.length) {
        body.innerHTML = `
          <div class="gs-state">
            <i class="mdi mdi-magnify d-block mb-1" style="font-size:32px;opacity:0.45;"></i>
            Search pages (e.g. <strong>payroll</strong>, <strong>salary</strong>, <strong>attendance</strong>),<br>
            employees by name/code/email/mobile, or <strong>payroll amit</strong>.
          </div>`;
        return;
      }
      let html = `<div class="gs-section-title"><span>Recent Searches</span><button type="button" class="gs-clear-btn" id="gsClearRecentBtn">Clear</button></div>`;
      recent.forEach(item => {
        const i = navItems.length;
        navItems.push({ url: item.url, meta: item });
        html += `
          <a href="${esc(item.url)}" class="gs-item" data-gs-nav="${i}">
            <div class="gs-icon-box"><i class="mdi ${esc(item.icon || 'mdi-history')}"></i></div>
            <div class="min-w-0 flex-grow-1">
              <div class="gs-item-title text-truncate">${esc(item.title)}</div>
              ${item.sub ? `<div class="gs-item-sub text-truncate">${esc(item.sub)}</div>` : ''}
            </div>
            <i class="mdi mdi-arrow-top-left text-muted" style="font-size:16px;"></i>
          </a>`;
      });
      body.innerHTML = html;
      const clr = document.getElementById('gsClearRecentBtn');
      if (clr) clr.addEventListener('click', clearRecent);
      setActive(0);
      return;
    }

    const parsed = parseCombinedQuery(q);
    const pages  = filterPages(q);
    let html     = '';

    // Combined search direct jump (e.g. "payroll amit" or "amit payroll")
    if (parsed.intent && parsed.empQuery.length >= 2 && lastEmployees.length) {
      const matched = lastEmployees.filter(e => parsed.intent.can(e));
      if (matched.length) {
        html += `<div class="gs-section-title"><span>Quick Jump &bull; ${esc(parsed.intent.label)}</span></div>`;
        matched.slice(0, 5).forEach(emp => {
          const url = parsed.intent.url(emp);
          const title = `${emp.name} — ${parsed.intent.label}`;
          const sub = `${emp.code} • ${emp.department} • ${emp.branch}`;
          const i = navItems.length;
          navItems.push({ url, meta: { title, sub, icon: parsed.intent.icon, url } });
          html += `
            <a href="${esc(url)}" class="gs-item gs-item-highlight" data-gs-nav="${i}">
              <div class="gs-icon-box"><i class="mdi ${esc(parsed.intent.icon)}"></i></div>
              <div class="min-w-0 flex-grow-1">
                <div class="gs-item-title text-truncate">${esc(title)}</div>
                <div class="gs-item-sub text-truncate">${esc(sub)}</div>
              </div>
              <i class="mdi mdi-arrow-right text-muted"></i>
            </a>`;
        });
      }
    }

    if (pages.length) {
      html += `<div class="gs-section-title"><span>Pages</span><span>${pages.length}</span></div>`;
      pages.forEach(p => {
        const i = navItems.length;
        navItems.push({ url: p.route, meta: { title: p.title, sub: p.group, icon: p.icon, url: p.route } });
        html += `
          <a href="${esc(p.route)}" class="gs-item" data-gs-nav="${i}">
            <div class="gs-icon-box"><i class="mdi ${esc(p.icon)}"></i></div>
            <div class="min-w-0 flex-grow-1">
              <div class="gs-item-title text-truncate">${esc(p.title)}</div>
              <div class="gs-item-sub text-truncate">${esc(p.group)}</div>
            </div>
            <i class="mdi mdi-chevron-right text-muted"></i>
          </a>`;
      });
    }

    if (q.length >= 2) {
      html += `<div class="gs-section-title"><span>Employees</span>${lastEmployees.length && !isLoading ? `<span>${lastEmployees.length}</span>` : ''}</div>`;
      if (isLoading) {
        html += `<div class="gs-state py-3"><span class="spinner-border spinner-border-sm me-2" style="color:var(--hr-primary-text,#0b3d2e);"></span>Searching employees...</div>`;
      } else if (hasError) {
        html += `<div class="gs-state py-3 text-danger"><i class="mdi mdi-alert-circle-outline me-1"></i>Unable to search employees right now. Please try again.</div>`;
      } else if (lastEmployees.length) {
        lastEmployees.forEach(emp => {
          const act = emp.actions || {};
          const profileUrl = `${BASE_URL}/employee/profile/view/${encodeURIComponent(emp.id)}`;
          const i = navItems.length;
          navItems.push({
            url: profileUrl,
            meta: { title: emp.name, sub: `${emp.code} • ${emp.department} • ${emp.branch}`, icon: 'mdi-account-outline', url: profileUrl }
          });

          const avatarHtml = emp.avatar
            ? `<img src="${esc(emp.avatar)}" alt="" class="gs-avatar" onerror="this.style.display='none';this.nextElementSibling.style.display='flex';"><div class="gs-avatar" style="display:none;">${esc(emp.initials)}</div>`
            : `<div class="gs-avatar">${esc(emp.initials)}</div>`;

          const chips = [];
          if (act.can_view_profile) chips.push(`<a class="gs-action-chip" href="${profileUrl}" data-gs-chip="1" data-gs-title="${esc(emp.name)} — Profile"><i class="mdi mdi-account-outline"></i>Profile</a>`);
          if (act.can_payroll) chips.push(`<a class="gs-action-chip" href="${BASE_URL}/payrollview?user_id=${encodeURIComponent(emp.id)}&q=${encodeURIComponent(emp.name)}" data-gs-chip="1" data-gs-title="${esc(emp.name)} — Payroll"><i class="mdi mdi-currency-inr"></i>Payroll</a>`);
          if (act.can_attendance) chips.push(`<a class="gs-action-chip" href="${BASE_URL}/view-calendar?user_id=${encodeURIComponent(emp.id)}" data-gs-chip="1" data-gs-title="${esc(emp.name)} — Attendance"><i class="mdi mdi-calendar-clock"></i>Attendance</a>`);
          if (act.can_leave) chips.push(`<a class="gs-action-chip" href="${BASE_URL}/leaveview?user_id=${encodeURIComponent(emp.id)}" data-gs-chip="1" data-gs-title="${esc(emp.name)} — Leave"><i class="mdi mdi-calendar"></i>Leave</a>`);
          if (act.can_edit) chips.push(`<a class="gs-action-chip" href="${BASE_URL}/employee/${encodeURIComponent(emp.id)}" data-gs-chip="1" data-gs-title="${esc(emp.name)} — Edit"><i class="mdi mdi-pencil-outline"></i>Edit</a>`);
          if (act.can_ctc) chips.push(`<a class="gs-action-chip" href="${BASE_URL}/ctcReport?employee_id=${encodeURIComponent(emp.id)}" data-gs-chip="1" data-gs-title="${esc(emp.name)} — CTC Report"><i class="mdi mdi-calculator-variant-outline"></i>CTC</a>`);
          if (act.can_dashboard) chips.push(`<a class="gs-action-chip" href="${BASE_URL}/employee-dashboard?employee_id=${encodeURIComponent(emp.id)}" data-gs-chip="1" data-gs-title="${esc(emp.name)} — Dashboard"><i class="mdi mdi-account-box-outline"></i>Dashboard</a>`);

          html += `
            <div class="gs-emp-card" data-gs-nav="${i}">
              <a href="${profileUrl}" class="gs-emp-top" data-gs-profile="1">
                ${avatarHtml}
                <div class="min-w-0 flex-grow-1">
                  <div class="gs-item-title text-truncate">${esc(emp.name)}</div>
                  <div class="gs-item-sub text-truncate">
                    <span class="gs-code-badge">${esc(emp.code)}</span>${esc(emp.department)} &bull; ${esc(emp.branch)}
                  </div>
                </div>
              </a>
              ${chips.length ? `<div class="gs-actions">${chips.join('')}</div>` : ''}
            </div>`;
        });
      }
    }

    if (!isLoading && !hasError && !pages.length && !lastEmployees.length) {
      html = `
        <div class="gs-state">
          <i class="mdi mdi-magnify-remove-outline d-block mb-1" style="font-size:32px;opacity:0.45;"></i>
          No results found for "<strong>${esc(q)}</strong>"
        </div>`;
    } else if (!isLoading && !hasError && pages.length && !lastEmployees.length && q.length >= 2) {
      html += `<div class="text-muted px-3 pb-2" style="font-size:12px;">No matching employees found.</div>`;
    }

    body.innerHTML = html;
    if (navItems.length) setActive(0);
  }

  function fetchEmployees(q) {
    if (activeAbortCtrl) {
      activeAbortCtrl.abort();
      activeAbortCtrl = null;
    }
    if (q.length < 2) {
      lastEmployees = [];
      isLoading = false;
      hasError = false;
      render();
      return;
    }
    isLoading = true;
    hasError = false;
    render();

    activeAbortCtrl = new AbortController();
    const hdrs = { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    const tok = localStorage.getItem('token');
    if (tok) hdrs['Authorization'] = `Bearer ${tok}`;

    fetch(`${GLOBAL_SEARCH_API}?q=${encodeURIComponent(q)}`, {
      method: 'GET',
      headers: hdrs,
      credentials: 'same-origin',
      signal: activeAbortCtrl.signal
    })
      .then(r => {
        if (!r.ok) throw new Error('HTTP ' + r.status);
        return r.json();
      })
      .then(res => {
        if (q !== lastQuery) return;
        isLoading = false;
        hasError = false;
        lastEmployees = Array.isArray(res && res.employees) ? res.employees : [];
        render();
      })
      .catch(err => {
        if (err && err.name === 'AbortError') return;
        isLoading = false;
        hasError = true;
        lastEmployees = [];
        render();
      });
  }

  function openModal() {
    backdrop.classList.add('open');
    document.body.style.overflow = 'hidden';
    const sb = document.getElementById('erpSidebarSearch');
    if (sb && sb.value.trim() && !input.value.trim()) {
      input.value = sb.value.trim();
      sb.value = '';
    }
    lastQuery = input.value.trim();
    render();
    setTimeout(() => { input.focus(); input.select(); }, 20);
    if (lastQuery.length >= 2) fetchEmployees(lastQuery);
  }

  function closeModal() {
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
    if (activeAbortCtrl) {
      activeAbortCtrl.abort();
      activeAbortCtrl = null;
    }
  }

  window.openGlobalSearch = openModal;

  input.addEventListener('input', function () {
    const q = this.value.trim();
    lastQuery = q;
    clearTimeout(debounceTimer);
    if (q.length < 2) {
      fetchEmployees(q);
      return;
    }
    isLoading = true;
    hasError = false;
    render();
    debounceTimer = setTimeout(() => fetchEmployees(q), 300);
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'ArrowDown') {
      e.preventDefault();
      setActive(activeIndex + 1);
    } else if (e.key === 'ArrowUp') {
      e.preventDefault();
      setActive(activeIndex - 1);
    } else if (e.key === 'Enter' && activeIndex >= 0 && navItems[activeIndex]) {
      e.preventDefault();
      navigateTo(navItems[activeIndex].url, navItems[activeIndex].meta);
    } else if (e.key === 'Escape') {
      e.preventDefault();
      closeModal();
    }
  });

  body.addEventListener('click', function (e) {
    const chip = e.target.closest('[data-gs-chip]');
    if (chip) {
      saveRecent({ title: chip.dataset.gsTitle || chip.textContent.trim(), sub: 'Quick Action', icon: 'mdi-flash-outline', url: chip.getAttribute('href') });
      return;
    }
    const navEl = e.target.closest('[data-gs-nav]');
    if (navEl) {
      const idx = parseInt(navEl.dataset.gsNav, 10);
      if (navItems[idx]) {
        e.preventDefault();
        navigateTo(navItems[idx].url, navItems[idx].meta);
      }
    }
  });

  closeBtn.addEventListener('click', closeModal);
  backdrop.addEventListener('click', function (e) {
    if (e.target === backdrop) closeModal();
  });

  document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (backdrop.classList.contains('open')) {
        closeModal();
      } else {
        openModal();
      }
    } else if (e.key === 'Escape' && backdrop.classList.contains('open')) {
      e.preventDefault();
      closeModal();
    }
  });

  // Bind existing sidebar search box
  const bindSidebar = () => {
    const sb = document.getElementById('erpSidebarSearch');
    if (!sb) return;
    sb.setAttribute('placeholder', 'SEARCH... (Ctrl+K)');
    sb.addEventListener('click', function (e) {
      e.preventDefault();
      sb.blur();
      openModal();
    });
    sb.addEventListener('focus', function () {
      sb.blur();
      openModal();
    });
  };
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bindSidebar);
  } else {
    bindSidebar();
  }
})();
</script>
