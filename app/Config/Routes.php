<?php

use CodeIgniter\Router\RouteCollection;
use App\Controllers\AuthController;
use SebastianBergmann\CodeCoverage\Report\Xml\Report;

/**
 * @var RouteCollection $routes
 */



// ═══════════════════════════════════════════════════════════════════════════
// MULTI-BRANCH ROUTES
// ═══════════════════════════════════════════════════════════════════════════

// ── Branch CRUD (Admin only) ─────────────────────────────────────────────
$routes->get('/branches',                    'api\BranchController::index',   ['filter' => 'admin_only']);
$routes->get('/branches/create',             'api\BranchController::create',  ['filter' => 'admin_only']);
$routes->get('/branches/edit/(:num)',        'api\BranchController::edit/$1', ['filter' => 'admin_only']);
$routes->get('/branches/assign-hr/(:num)',      'api\BranchController::assignHrPage/$1', ['filter' => 'admin_only']);
$routes->get('/branches/assign-manager/(:num)', 'api\BranchController::assignHrPage/$1', ['filter' => 'admin_only']);
$routes->get('/branch-managers',             'api\BranchController::managersPage');
$routes->get('api/branch-managers',          'api\BranchController::getBranchManagers');

$routes->get('api/branches',                'api\BranchController::list',    ['filter' => 'admin_only']);
$routes->get('api/branches/list-all',       'api\BranchController::listAll');
$routes->get('api/branches/(:num)',         'api\BranchController::show/$1', ['filter' => 'admin_only']);
$routes->post('api/branches',              'api\BranchController::store',   ['filter' => 'admin_only']);
$routes->put('api/branches/(:num)',        'api\BranchController::update/$1', ['filter' => 'admin_only']);
$routes->delete('api/branches/(:num)',     'api\BranchController::delete/$1', ['filter' => 'admin_only']);
$routes->post('api/branches/assign-hr',    'api\BranchController::assignHr', ['filter' => 'admin_only']);
$routes->post('api/branches/toggle-transfer-permission', 'api\BranchController::toggleTransferPermission', ['filter' => 'admin_only']);
$routes->post('api/branches/set-active',   'api\BranchController::setActiveBranch');
$routes->get('branches/(:num)/departments', 'api\BranchController::departmentsByBranch/$1');
$routes->get('employees',                   'api\EmployeeController::filterEmployees');
$routes->get('api/global-search',           'api\GlobalSearchController::search');

// ── ATS & Employee Onboarding ──────────────────────────────────────────────
$routes->get('ats',                              'api\AtsController::index');
$routes->get('ats/review/(:num)',                'api\AtsController::review/$1');
$routes->get('api/ats/list',                     'api\AtsController::list');
$routes->post('api/ats/invite',                  'api\AtsController::invite');
$routes->post('api/ats/accept/(:num)',           'api\AtsController::accept/$1');
$routes->post('api/ats/send-welcome/(:num)',     'api\AtsController::sendWelcome/$1');
$routes->post('api/ats/send-whatsapp/(:num)',    'api\AtsController::sendWhatsApp/$1');
$routes->post('api/ats/reject/(:num)',           'api\AtsController::reject/$1');
$routes->post('api/ats/request-correction/(:num)','api\AtsController::requestCorrection/$1');
$routes->get('api/ats/document/(:num)',          'api\AtsController::document/$1');
$routes->delete('api/ats/delete/(:num)',         'api\AtsController::delete/$1');
$routes->post('api/ats/delete/(:num)',           'api\AtsController::delete/$1');

$routes->get('onboarding/(:segment)',            'api\AtsPublicController::show/$1');
$routes->post('onboarding/(:segment)/submit',    'api\AtsPublicController::submit/$1');

// ── Dynamic Salary Groups ────────────────────────────────────────────────────
$routes->get('salary-groups/manage',        'api\SalaryGroupController::manage');
$routes->get('salary-groups',               'api\SalaryGroupController::index');
$routes->get('salary-groups/all',           'api\SalaryGroupController::all');
$routes->post('salary-groups',              'api\SalaryGroupController::store');
$routes->post('salary-groups/(:num)',       'api\SalaryGroupController::update/$1');
$routes->put('salary-groups/(:num)',        'api\SalaryGroupController::update/$1');
$routes->delete('salary-groups/(:num)',     'api\SalaryGroupController::delete/$1');

// ── Branch Rules ─────────────────────────────────────────────────────────
$routes->get('/branch-rules/edit',            'api\BranchRulesController::editPage');
$routes->get('/branch-rules/edit/(:num)',     'api\BranchRulesController::editPage/$1');
$routes->get('api/branch-rules/get',          'api\BranchRulesController::get');
$routes->post('api/branch-rules/store',       'api\BranchRulesController::store');

// ── Staff Transfers ───────────────────────────────────────────────────────
$routes->get('/staff-transfer',               'api\StaffTransferController::page');
$routes->post('api/staff-transfer/initiate',  'api\StaffTransferController::initiate');
$routes->post('api/staff-transfer/update/(:num)', 'api\StaffTransferController::update/$1');
$routes->delete('api/staff-transfer/delete/(:num)', 'api\StaffTransferController::delete/$1');
$routes->get('api/staff-transfer/history',    'api\StaffTransferController::history');
$routes->get('api/staff-transfer/eligible-staff', 'api\StaffTransferController::eligibleStaff');

// ═══════════════════════════════════════════════════════════════════════════

$routes->get("/state", "api\StateController::creates");
$routes->get("/stateView", "api\StateController::display");
$routes->get("payroll/salary", "api\PayrollController::groupsalaryPage");
//account_deatils employee
$routes->get("/accountdetail", "api\AccountController::index");
$routes->get("/account-detail-view", "api\AccountController::display");
$routes->get("edit/detail/(:num)", 'api\AccountController::EditPage/$1');
//dawonload salary slip
$routes->get(
    "payroll/download-slip/(:num)",
    'api\PayrollController::downloadSlip/$1',
);
$routes->post(
    "api/payroll/downloadMultiple",
    "api\PayrollController::downloadMultiple",
);
$routes->post(
    "api/payroll/downloadMultipleByIds",
    "api\PayrollController::downloadMultipleByIds",
);

$routes->get("api/payroll/getEmployees", "api\PayrollController::getEmployees");
$routes->post("api/payroll/downloadYearly", "api\PayrollController::downloadYearly");

$routes->get("payroll/salary-details", "api\PayrollController::salaryDetails");
$routes->post("api/payroll/get-extra-day-details", "api\PayrollController::getExtraDayDetails");


//chat
$routes->get("/chat", "api\ChatController::view");
$routes->get("/chat-settings", "api\ChatSettingsController::view", ["filter" => "auth:admin,hr"]);
// Personal WhatsApp QR Settings
$routes->get("/settings/whatsapp", "api\WhatsappSettingsController::index");
$routes->get("api/whatsapp-settings/status", "api\WhatsappSettingsController::status");
$routes->post("api/whatsapp-settings/connect", "api\WhatsappSettingsController::connect");
$routes->post("api/whatsapp-settings/save", "api\WhatsappSettingsController::save");
$routes->post("api/whatsapp-settings/disconnect", "api\WhatsappSettingsController::disconnect");
$routes->post("api/whatsapp-settings/test", "api\WhatsappSettingsController::testSend");
$routes->get("api/whatsapp-settings/logs", "api\WhatsappSettingsController::logs");
// SMTP
$routes->post("send-email", "EmailController::sendTestEmail");
$routes->get("smtp-settings", "api\SmtpController::getSmtpSettings");
$routes->post("smtp-settings/update", "api\SmtpController::updateSmtpSettings");
$routes->get("/welcome_mail", "api\SmtpController::display");
$routes->get("/SMTPemail", "api\SmtpController::view");

$routes->get("api/smtp/getSmtpSettings", "api\SmtpController::getSmtpSettings");
$routes->post(
    "api/smtp/updateSmtpSettings",
    "api\SmtpController::updateSmtpSettings",
);

// Location Settings Routes (for check-in location verification)
$routes->get(
    "api/location-settings/get",
    "api\LocationSettingsController::getSettings",
);
$routes->post(
    "api/location-settings/update",
    "api\LocationSettingsController::updateSettings",
);
$routes->get(
    "api/location-settings/checkin",
    "api\LocationSettingsController::getSettingsForCheckIn",
);
$routes->get(
    'api/location/detect',
    'api\LocationSettingsController::getLocationByIP',
);

$routes->get(
    "notification-settings/",
    "api\NotificationSettingsController::view",
);
$routes->get(
    "api/notification-settings/get",
    "api\NotificationSettingsController::getSettings",
);
$routes->post(
    "api/notification-settings/update",
    "api\NotificationSettingsController::updateSettings",
);

$routes->get("theme-settings", "api\ThemeSettingsController::view");
$routes->get("api/theme-settings/get", "api\ThemeSettingsController::getSettings");
$routes->post("api/theme-settings/update", "api\ThemeSettingsController::updateSettings");

$routes->get("/job/display/(:num)", 'api\JobController::singlejob/$1');
$routes->get(
    "/interview/display/(:num)",
    'api\InterviewController::singlejob/$1',
);
$routes->get(
    "/candidate/display/(:num)",
    'api\CandidateController::singlejob/$1',
);
$routes->get(
    "/onboarding/display/(:num)",
    'api\OnboardingController::singlejob/$1',
);
$routes->get(
    "api/get-candidate-job/(:num)",
    'api\InterviewController::getCandidateJob/$1',
);

$routes->put(
    "/api/interviews/(:num)/status",
    'api\InterviewController::updateStatus/$1',
);
$routes->put(
    "/api/interviews/(:num)/convert",
    'api\InterviewController::updateConvertToEmployee/$1',
);
$routes->get(
    "api/interview/export",
    'api\InterviewController::exportExcel'
);
$routes->get(
    "api/assessment/export",
    'InterviewAssessments::exportExcel'
);

$routes->get("/dashboard", "api\AdminController::index");
$routes->get("/missing-punch-out", "api\AdminController::missingPunchOutPage");
$routes->post("/missing-punch-out/checkout", "api\AdminController::adminMissingPunchOutCheckout");
$routes->get("/missing-punch-out-requests", "api\AdminController::missingPunchOutRequestsPage");
$routes->get("/missing-punch-out-requests/count", "api\AdminController::missingPunchOutRequestCount");
$routes->post("/missing-punch-out-requests/submit", "api\AdminController::submitMissingPunchOutRequest");
$routes->post("/missing-punch-out-requests/action", "api\AdminController::actionMissingPunchOutRequest");
$routes->get("/attendance-requests", "api\AttendanceRequestController::index");
$routes->get("/attendance-requests/count", "api\AttendanceRequestController::pendingCount");
$routes->post("/attendance-requests/submit", "api\AttendanceRequestController::submit");
$routes->post("/attendance-requests/action", "api\AttendanceRequestController::action");
$routes->delete("/attendance-requests/delete/(:num)", 'api\AttendanceRequestController::delete/$1');
$routes->get("/additional-requests", "api\AdditionalRequestController::index");
$routes->get("/additional-requests/count", "api\AdditionalRequestController::pendingCount");
$routes->post("/additional-requests/submit", "api\AdditionalRequestController::submit");
$routes->post("/additional-requests/action", "api\AdditionalRequestController::action");
$routes->get("/add-attendance", "api\AdminController::addAttendancePage");
$routes->get("/add-attendance/data", "api\AdminController::addAttendanceData");
$routes->post("/add-attendance/save", "api\AdminController::saveAddAttendance");
$routes->get("/monthly-attendance", "api\AdminController::monthlyAttendancePage");
$routes->get("/monthly-attendance/data", "api\AdminController::monthlyAttendanceData");
$routes->get("/weekly-attendance", "api\AdminController::weeklyAttendancePage");
$routes->get("/weekly-attendance/data", "api\AdminController::weeklyAttendanceData");
$routes->get("/late-attendance", "api\AdminController::lateAttendancePage");
$routes->get("/employee-leave-balance", "api\AdminController::employeeLeaveBalancePage");
$routes->get("/employee-leave-balance/data", "api\AdminController::employeeLeaveBalanceData");
$routes->get("/id-card-templates", "api\AdminController::idCardTemplatesPage");
$routes->get("/allocate-id-card", "api\AdminController::allocateIdCardPage");
$routes->get("/employee-qr/(:num)", "api\AdminController::employeeQrProfile/$1");
$routes->get("/executive-overview-counts", "api\AdminController::executiveOverviewCounts");
$routes->get("/executive-shift-employees", "api\AdminController::executiveShiftEmployees");
$routes->get("/geofence/test", "api\GeofenceController::testPage");
$routes->get(
    "/auto-leave-daily",
    "api\AdminController::triggerAutoLeaveOnceDaily",
);
$routes->get("api/admin/getTaskData", "api\AdminController::getTaskData");

$routes->get("/change_password", "api\AuthController::display");
$routes->post("api/changePassword", "api\AuthController::changePassword");
$routes->get("/forgot_password", "api\ForgotPasswordController::index");
$routes->get("/reset_password", "api\ForgotPasswordController::display");
$routes->post(
    "api/resetPassword",
    "api\ForgotPasswordController::resetPassword",
);
$routes->post(
    "api/sendResetLink",
    "api\ForgotPasswordController::sendResetLink",
);

$routes->get(
    "api/performance/yearly",
    "api\AdminController::getYearlyPerformanceData",
);

$routes->get("/", "api\AuthController::index");
$routes->get("/login", "api\AuthController::index");

$routes->get("/employee", "api\EmployeeController::creates"); // New employee creation
$routes->get("employee/(:num)", 'api\EmployeeController::creates/$1'); // Existing employee details

$routes->get("/employee/permissions/json/(:num)", 'api\EmployeeController::permissionsJson/$1');
$routes->get("/employee/permissions/(:num)", 'api\EmployeeController::permissionsPage/$1');
$routes->post("/employee/permissions/(:num)", 'api\EmployeeController::savePermissions/$1');
$routes->get("/employee/profile/(:num)", 'api\EmployeeController::profile/$1');
$routes->get("/employee/profile/view/(:num)", 'api\EmployeeController::profileview/$1');
$routes->get("/employee/details/(:num)", 'api\EmployeeController::details/$1');

$routes->get("/empview", "api\EmployeeController::display");
$routes->get("/organization-tree", "OrgTreeController::index");
$routes->get("/employee/joining-form/(:num)", "JoiningFormController::pdf/$1");
$routes->get("/employee/joining-form/(:num)/edit", "JoiningFormController::edit/$1");
$routes->post("/employee/joining-form/(:num)/save", "JoiningFormController::save/$1");
$routes->get("/employee/increment-letter/(:num)", "IncrementLetterController::pdf/$1");
$routes->get("/employee/increment-letter/latest/(:num)", "IncrementLetterController::latest/$1");
$routes->get("/increment-letter-template", "IncrementLetterController::template");
$routes->post("/increment-letter-template/save", "IncrementLetterController::saveTemplate");
$routes->post("/increment-letter-template/preview", "IncrementLetterController::previewTemplate");
$routes->get("/employee-live-request", "api\EmployeeController::liveRequest");

$routes->get("/job", "api\JobController::creates");
$routes->get("/jobview", "api\JobController::display");
$routes->get("/applyjob", "api\JobController::applyjob");
$routes->get("api/applyjob", "api\JobController::applyget");

$routes->get("/interviews", "api\InterviewController::creates");
$routes->get("/interviews/(:num)", 'api\InterviewController::creates/$1');
$routes->get("/interview/pdf/(:num)", 'api\InterviewController::pdf/$1');
$routes->get("/addinterview", "api\InterviewController::display");

$routes->get("/candidate", "api\CandidateController::create");
$routes->get("/candidate/(:num)", 'api\CandidateController::create/$1');
$routes->get("/candidateview", "api\CandidateController::display");
$routes->get("/assessment", "InterviewAssessments::index");
$routes->get("/assessment/create", "InterviewAssessments::create");
$routes->post("/assessment/store", "InterviewAssessments::store");
$routes->get("/assessment/edit/(:num)", "InterviewAssessments::edit/$1");
$routes->post("/assessment/update/(:num)", "InterviewAssessments::update/$1");
$routes->get("/assessment/delete/(:num)", "InterviewAssessments::delete/$1");
$routes->get("/assessment/view/(:num)", "InterviewAssessments::show/$1");
$routes->get("/assessment/pdf/(:num)", "InterviewAssessments::pdf/$1");

$routes->get("/candidate-documents", "CandidateDocumentsController::index");
$routes->post("/candidate-documents/upload", "CandidateDocumentsController::upload");
$routes->post("/candidate-documents/remove", "CandidateDocumentsController::remove");

$routes->get("/onboarding", "api\OnboardingController::create");
$routes->get("/onboarding/(:num)", 'api\OnboardingController::create/$1');
$routes->get("/onboardingview", "api\OnboardingController::display");

$routes->get("/performance", "api\PerformanceController::creates");
$routes->get("/performance/(:num)", 'api\PerformanceController::creates/$1');
$routes->get("/performanceview", "api\PerformanceController::display");
$routes->get(
    "/performance/profile/(:num)",
    'api\PerformanceController::profilePage/$1',
);
$routes->get(
    "/performance/details/(:num)",
    'api\PerformanceController::getProfile/$1',
);

$routes->get("/notifications", "api\NotificationsController::display");
$routes->post(
    "/notifications/clearAll",
    "api\NotificationsController::clearAll",
);

$routes->get("/training", "api\TrainingController::create");
$routes->get("/training/get/(:num)", 'api\TrainingController::create/$1');
$routes->get(
    "/training/profile/(:num)",
    'api\TrainingController::profilePage/$1',
);
$routes->get(
    "/training/details/(:num)",
    'api\TrainingController::getProfile/$1',
);
$routes->get("/trainingview", "api\TrainingController::display");

$routes->get("/task", "api\TaskController::creates");
$routes->get("/task/(:num)", 'api\TaskController::creates/$1');
$routes->get("/taskview", "api\TaskController::displays");
$routes->get("/task/profile/(:num)", 'api\TaskController::profilePage/$1');
$routes->get("/task/details/(:num)", 'api\TaskController::getProfile/$1');

// SubTask Routes

$routes->get("/add_subtask", "api\SubTaskController::CreatePage");
$routes->get("/all_subtask", "api\SubTaskController::displays");
$routes->get("/subtask/edit/(:num)", 'api\SubTaskController::EditPage/$1');

$routes->get("/payroll", "api\PayrollController::page");
$routes->get("/payrollview", "api\PayrollController::display");
$routes->get("/payroll/(:num)", 'api\PayrollController::page/$1');
$routes->get(
    "/payroll/profile/(:num)",
    'api\PayrollController::profilePage/$1',
);
$routes->get("/payroll/details/(:num)", 'api\PayrollController::getProfile/$1');

// Employee Incentives (Web Pages)
$routes->get("/addIncentive", "api\IncentiveController::addPage");
$routes->get("/manageIncentive", "api\IncentiveController::managePage");
$routes->get("/incentive-policies", "IncentivePolicyController::index");
$routes->get("/incentive-policies/create", "IncentivePolicyController::create");
$routes->get("/incentive-policies/edit/(:num)", "IncentivePolicyController::edit/$1");
$routes->get("/incentive-policies/clone/(:num)", "IncentivePolicyController::clone/$1");
$routes->get("api/incentive-policies/defaults", "IncentivePolicyController::defaults");
$routes->post("api/incentive-policies/target-basis/save", "IncentivePolicyController::saveTargetBasis");
$routes->delete("api/incentive-policies/target-basis/delete/(:num)", "IncentivePolicyController::deleteTargetBasis/$1");
$routes->get("api/incentive-policies/(:num)", "IncentivePolicyController::get/$1");
$routes->post("api/incentive-policies/save", "IncentivePolicyController::save");
$routes->post("api/incentive-policies/toggle/(:num)", "IncentivePolicyController::toggleStatus/$1");
$routes->delete("api/incentive-policies/delete/(:num)", "IncentivePolicyController::delete/$1");
$routes->get("/editIncentive/(:num)", 'api\IncentiveController::editPage/$1');
$routes->get("api/incentives/export", "api\IncentiveController::exportExcel");

// Salary Structure (PF & ESIC)
$routes->get("/salaryStructure", "api\SalaryStructureController::index");
$routes->get("api/salary-structure/export", "api\SalaryStructureController::exportExcel");

// Salary View Permissions (Super Admin only)
$routes->get("/salary-permissions", "api\SalaryPermissionController::index");
$routes->get("/multi-branch-permissions", "api\MultiBranchPermissionController::index");

// Public session-safe logout routes (desktop & mobile)
$routes->get("/logout", "api\AuthController::logout");
$routes->post("/api/logout", "api\AuthController::logout");

// Direct Daily Payroll & Monthly Comp-Off
$routes->get("/direct-payroll", "api\DirectDailyPayrollController::index");
$routes->get("/comp-off", "api\CompOffController::index");
$routes->get("/comp-off/add", "api\CompOffController::add");
$routes->get("/attendance-dashboard", "api\AttendanceDashboardController::index");
$routes->get("/employee-dashboard", "api\EmployeeDashboardController::index");
$routes->get("/timesheet", "api\TimesheetController::index");
$routes->get("/employee-timesheet", "api\TimesheetController::index");
$routes->get("/financial-dashboard", "api\FinancialDashboardController::index");

$routes->get("/city", "api\CityController::creates");
$routes->get("/cityview", "api\CityController::display");

$routes->get("/country", "api\CountryController::creates");
$routes->get("/countryview", "api\CountryController::display");

$routes->get("/designation", "api\DesignationController::creates");
$routes->get("/designationview", "api\DesignationController::display");

$routes->get("/department", "api\DepartmentController::creates");
$routes->get("/departmentview", "api\DepartmentController::display");
$routes->get("/department-managers", "api\DepartmentController::managersPage");
$routes->get("api/department-managers", "api\DepartmentController::getDepartmentManagers");

//job location
$routes->get("/joblocation", "api\JoblocationController::creates");
$routes->get("/locationview", "api\JoblocationController::display");

//job location addresses
$routes->get("/offficeaddress", "api\JobaddressController::creates");
$routes->get("/addressview", "api\JobaddressController::display");

$routes->get("/leave_type", "api\LeaveTypeController::creates");
$routes->get("/leavetypeview", "api\LeaveTypeController::display");
$routes->get("/leave-groups", "api\LeaveGroupController::index");
$routes->get("/monthly-leave-absence", "api\MonthlyLeaveAbsenceController::index");
$routes->get("/employee/leave-types", "api\LeaveGroupController::employeeLeaveTypes");

// B2B Employee Module (Pages)
$routes->get("/b2b", "api\B2bEmployeeController::dashboard");
$routes->get("/b2b/dashboard", "api\B2bEmployeeController::dashboard");
$routes->get("/b2b/companies", "api\B2bEmployeeController::companiesPage");
$routes->get("/b2b/clients", "api\B2bClientController::index");
$routes->get("/b2b/employees", "api\B2bEmployeeController::employeesPage");
$routes->get("/b2b/employees/view/(:num)", "api\B2bEmployeeController::profilePage/$1");
$routes->get("/b2b/permissions", "api\B2bEmployeeController::permissionsPage");
$routes->get("/b2b/route-tracking", "api\B2bTrackingController::index");
$routes->get("/b2b/my-route", "api\B2bTrackingController::myRoutePage");

$routes->get("/empReport", "api\EmployeeReportController::create");
$routes->post("report/fetchEmployeesByDepartment", "api\EmployeeReportController::fetchEmployeesByDepartment");


$routes->get("/leaveReport", "api\LeaveReportController::create");

$routes->get("/salaryReport", "api\PayrollReportController::create");

$routes->get("/attendanceReport", "api\AttendanceReportController::create");
$routes->get("/get-employees", "api\AttendanceController::getEmployees");
$routes->get("api/getEmployees", "api\LeaveController::getEmployees");
$routes->get("api/get-leaves", "api\LeaveController::getLeaves");
$routes->get("api/leave/export", "api\LeaveController::exportExcel");
$routes->post(
    "api/leave/update/(:num)",
    'api\LeaveController::updateStatus/$1',
);

// Weekly Off Management
$routes->get("/weekly-off", "api\WeeklyOffController::index");
$routes->get("api/weekly-off/departments", "api\WeeklyOffController::getDepartments");
$routes->get("api/weekly-off/employees", "api\WeeklyOffController::getEmployees");
$routes->get("api/weekly-off/list", "api\WeeklyOffController::listConfigs");
$routes->post("api/weekly-off/save", "api\WeeklyOffController::saveConfig");
$routes->post("api/weekly-off/toggle-status", "api\WeeklyOffController::toggleStatus");
$routes->delete("api/weekly-off/delete/(:num)", "api\WeeklyOffController::deleteConfig/$1");
$routes->post("api/weekly-off/assign", "api\WeeklyOffController::assign");

$routes->get("/performReport", "api\PerformanceReportController::create");
$routes->get("/ctcReport", "CtcReportController::index");
$routes->get("/ctcReport/view/(:num)", "CtcReportController::view/$1");
$routes->get("ctc-report/data", "CtcReportController::fetchData");
$routes->post("ctc-report/update-salary/(:num)", "CtcReportController::updateSalary/$1");
$routes->get("ctc-report/export-excel", "CtcReportController::exportExcel");
$routes->get("ctc-report/export-pdf", "CtcReportController::exportPdf");

// OfferLater

$routes->get(
    "/add-offer-templates",
    "api\OfferLetterTemplateController::index",
);
$routes->get(
    "/offer-templates-view",
    "api\OfferLetterTemplateController::view",
);

$routes->get(
    "template/(:num)",
    'api\OfferLetterTemplateController::EditPage/$1',
);
$routes->get(
    "template/view/(:num)",
    'api\OfferLetterTemplateController::templateView/$1',
);

$routes->get(
    "offer-templates/preview-pdf/(:num)",
    'api\OfferLetterTemplateController::generateOfferLetter/sample/$1',
);

$routes->get(
    "offer-letter/generate/(:num)/(:num)",
    'api\OfferLetterTemplateController::generateOfferLetter/$1/$2',
);

//exprience letter
$routes->get(
    "/add-exprience-templates",
    "api\ExprienceLetterController::index",
);
$routes->get(
    "/exprience-templates-view",
    "api\ExprienceLetterController::view",
);
$routes->get(
    "edit/template/(:num)",
    'api\ExprienceLetterController::EditPage/$1',
);
$routes->get(
    "exprience/view/(:num)",
    'api\ExprienceLetterController::templateView/$1',
);
$routes->get(
    "/add-emp-exprience",
    "api\ExprienceLetterController::addemployeePage",
);

$routes->get("/generate-letter", "api\ExprienceLetterController::display");

// Employee Of The Month PDF

$routes->get("/add-empof-month", "api\EmployeeOfTheMonthController::index");
$routes->get("/emp-month-view", "api\EmployeeOfTheMonthController::view");
$routes->get(
    "empof_month/(:num)",
    'api\EmployeeOfTheMonthController::EditPage/$1',
);
$routes->get(
    "empof_month/view/(:num)",
    'api\EmployeeOfTheMonthController::templateView/$1',
);

// Employee Of the month Performance

$routes->get(
    "/addemp-month-performance",
    "api\EmployeeOftheMonthPerformance::view",
);
$routes->get(
    "/all-empof-month",
    "api\EmployeeOftheMonthPerformance::AllEmpOfMonth",
);
$routes->get(
    "api/employee-of-month/generate-pdf/(:num)/(:num)",
    'api\EmployeeOftheMonthPerformance::generatePerformancePdf/$1/$2',
);

// Report
$routes->post(
    "report/fetchEmployeeReport",
    "api\EmployeeReportController::fetchEmployeeReport",
);
$routes->post("report/fetchLeaveReport", "api\LeaveReportController::fetchLeaveReport");
$routes->post('report/fetchAttendanceEmployeesByDepartment', 'api\AttendanceReportController::fetchEmployeesByDepartment');
$routes->post(
    "report/fetchPayrollReport",
    "api\PayrollReportController::fetchPayrollReport",
);
$routes->post(
    "report/fetchAttendanceReport",
    "api\AttendanceReportController::fetchAttendanceReport",
);
$routes->post(
    "report/fetchPerformanceReport",
    "api\PerformanceReportController::fetchtPerformanceReport",
);
$routes->get("taskcontroller/getTasks", "api\TaskController::getTasks");

$routes->get("/dashboard", "api\AdminController::index");
$routes->get("/missing-punch-out", "api\AdminController::missingPunchOutPage");
$routes->post("/missing-punch-out/checkout", "api\AdminController::adminMissingPunchOutCheckout");
$routes->get("/missing-punch-out-requests", "api\AdminController::missingPunchOutRequestsPage");
$routes->get("/missing-punch-out-requests/count", "api\AdminController::missingPunchOutRequestCount");
$routes->post("/missing-punch-out-requests/submit", "api\AdminController::submitMissingPunchOutRequest");
$routes->post("/missing-punch-out-requests/action", "api\AdminController::actionMissingPunchOutRequest");
$routes->get("/attendance-requests", "api\AttendanceRequestController::index");
$routes->get("/attendance-requests/count", "api\AttendanceRequestController::pendingCount");
$routes->post("/attendance-requests/submit", "api\AttendanceRequestController::submit");
$routes->post("/attendance-requests/action", "api\AttendanceRequestController::action");
$routes->delete("/attendance-requests/delete/(:num)", 'api\AttendanceRequestController::delete/$1');
$routes->get("/additional-requests", "api\AdditionalRequestController::index");
$routes->get("/additional-requests/count", "api\AdditionalRequestController::pendingCount");
$routes->post("/additional-requests/submit", "api\AdditionalRequestController::submit");
$routes->post("/additional-requests/action", "api\AdditionalRequestController::action");
$routes->get("/add-attendance", "api\AdminController::addAttendancePage");
$routes->get("/add-attendance/data", "api\AdminController::addAttendanceData");
$routes->post("/add-attendance/save", "api\AdminController::saveAddAttendance");
$routes->get("/monthly-attendance", "api\AdminController::monthlyAttendancePage");
$routes->get("/monthly-attendance/data", "api\AdminController::monthlyAttendanceData");
$routes->get("/weekly-attendance", "api\AdminController::weeklyAttendancePage");
$routes->get("/weekly-attendance/data", "api\AdminController::weeklyAttendanceData");
$routes->get("/late-attendance", "api\AdminController::lateAttendancePage");
$routes->get("/employee-leave-balance", "api\AdminController::employeeLeaveBalancePage");
$routes->get("/employee-leave-balance/data", "api\AdminController::employeeLeaveBalanceData");
$routes->get("/id-card-templates", "api\AdminController::idCardTemplatesPage");
$routes->get("/employee-qr/(:num)", "api\AdminController::employeeQrProfile/$1");
$routes->get("/executive-overview-counts", "api\AdminController::executiveOverviewCounts");
$routes->get("/executive-shift-employees", "api\AdminController::executiveShiftEmployees");
$routes->get("/profile", "api\AdminController::profile");

// company logo
$routes->get("/logopage", "api\CompanyLogoController::index");
$routes->post("api/updateLogo", "api\CompanyLogoController::updateLogo");
$routes->get("api/getCompanyLogo", "api\CompanyLogoController::getCompanyLogo");

$routes->get("/login", "api\AuthController::index");
$routes->post("login", "api\AuthController::login");
$routes->get('api/get-face-photo-unauth', 'api\AuthController::getFacePhotoUnauth');
$routes->get('api/get-face-data', 'api\AuthController::getFaceData');
$routes->post('api/face-login', 'api\AuthController::faceLogin');
$routes->get("company-holidays", "api\HolidaysController::company_holidays");
$routes->get("holidays", "api\HolidaysController::display_holidays");
$routes->get("add", "api\HolidaysController::add_holidays");
$routes->get("edit-holiday/(:num)", 'api\HolidaysController::edit/$1');
$routes->get("holiday-groups", "api\HolidayGroupController::index");

// Shift Management Routes
$routes->get("shifts", "api\ShiftController::index");
$routes->get("shifts/create", "api\ShiftController::create");
$routes->get("shifts/edit/(:num)", 'api\ShiftController::edit/$1');
$routes->get("shifts/assign", "api\ShiftController::assignPage");
$routes->get("shift-change", "api\ShiftChangeController::index");
$routes->post("shift-change/request", "api\ShiftChangeController::submit");
$routes->post("shift-change/action", "api\ShiftChangeController::action");
$routes->post("shift-change/direct", "api\ShiftChangeController::directChange");
$routes->post("shift-change/update", "api\ShiftChangeController::updateRecord");
$routes->post("shift-change/delete", "api\ShiftChangeController::deleteRecord");
$routes->get("shift-change/count", "api\ShiftChangeController::pendingCount");

$routes->get("view-rules", "api\CompanyRulesController::display_rules");
$routes->get("/creates-rules", "api\CompanyRulesController::create_rules");
$routes->get("/company-rules", "api\CompanyRulesController::company_rules");

// Announcement Routes
$routes->get("announcements", "api\AnnouncementController::index");
$routes->get("announcements/admin", "api\AnnouncementController::adminIndex", ["filter" => "auth:admin,hr,branch_admin"]);
$routes->get("announcements/create", "api\AnnouncementController::create", ["filter" => "auth:admin,hr,branch_admin"]);
$routes->post("announcements/store", "api\AnnouncementController::store", ["filter" => "auth:admin,hr,branch_admin"]);
$routes->get("announcements/edit/(:num)", "api\AnnouncementController::edit/$1", ["filter" => "auth:admin,hr,branch_admin"]);
$routes->post("announcements/update/(:num)", "api\AnnouncementController::update/$1", ["filter" => "auth:admin,hr,branch_admin"]);
$routes->delete("announcements/delete/(:num)", "api\AnnouncementController::delete/$1", ["filter" => "auth:admin,hr,branch_admin"]);
$routes->post("announcements/mark-read/(:num)", "api\AnnouncementController::markRead/$1");

// Complaint & Feedback Routes
$routes->get("complaints", "api\ComplaintsController::index", ["filter" => "auth"]);
$routes->get("complaints/create", "api\ComplaintsController::create", ["filter" => "auth"]);
$routes->post("complaints/store", "api\ComplaintsController::store", ["filter" => "auth"]);
$routes->get("complaints/admin", "api\ComplaintsController::adminIndex", ["filter" => "auth:admin,hr"]);
$routes->get("complaints/update/(:num)", "api\ComplaintsController::updateView/$1", ["filter" => "auth:admin,hr"]);
$routes->get("api/complaints/list", "api\ComplaintsController::list", ["filter" => "auth:admin,hr"]);
$routes->get("api/complaints/show/(:num)", "api\ComplaintsController::show/$1", ["filter" => "auth:admin,hr"]);
$routes->post("api/complaints/update/(:num)", "api\ComplaintsController::updateComplaint/$1", ["filter" => "auth:admin,hr"]);
$routes->post("api/complaints/store", "api\ComplaintsController::store", ["filter" => "auth"]);
$routes->post("api/complaints/delete/(:num)", "api\ComplaintsController::deleteComplaint/$1", ["filter" => "auth"]); // Any owner can try, logic is in controller

$routes->group(
    "api",
    ["namespace" => "App\Controllers\api", "filter" => "auth"],
    function ($routes) {
        $routes->get(
            "checkTokenValidity",
            "AuthController::checkTokenValidity",
        );
        $routes->get("get_holidays", "HolidaysController::get_holidays");
        $routes->post("holioday/store", "HolidaysController::store");
        $routes->post(
            "holioday/delete/(:num)",
            'HolidaysController::delete/$1',
        );
        $routes->get(
            "holidays/edit_holiday/(:num)",
            'HolidaysController::edit_holiday/$1',
        );
        $routes->post("holidays/update", "HolidaysController::update");
        $routes->get("dashboardData", "AdminController::DashboardData");
        $routes->post(
            "upload_profile_image_admin",
            "AdminController::upload_profile_image_admin",
        );

        $routes->post(
            "change-password-user",
            "EmployeeController::change_password_user",
        );
        $routes->post("change_image", "EmployeeController::change_image");
        $routes->post("save_overview", "EmployeeController::save_overview");
        $routes->get(
            "get_user_address_data/(:num)",
            'EmployeeController::get_user_address_data/$1',
        );
        $routes->post(
            "update_user_address",
            "EmployeeController::update_user_address",
        );
        $routes->get(
            "get_user_bank_data/(:num)",
            'EmployeeController::get_user_bank_data/$1',
        );
        $routes->post(
            "update_user_bank_data",
            "EmployeeController::update_user_bank_data",
        );
        $routes->post(
            "update_user_job_data",
            "EmployeeController::update_user_job_data",
        );
        $routes->get(
            "get_user_details/(:num)",
            'EmployeeController::get_user_details/$1',
        ); // Existing employee details
    
        $routes->get("get_holidays", "HolidaysController::get_holidays");
        $routes->post("holioday/store", "HolidaysController::store");
        $routes->post(
            "holioday/delete/(:num)",
            'HolidaysController::delete/$1',
        );
        $routes->get(
            "holidays/edit_holiday/(:num)",
            'HolidaysController::edit_holiday/$1',
        );
        $routes->post("holidays/update", "HolidaysController::update");
        $routes->get("holiday-groups/list", "HolidayGroupController::list");
        $routes->post("holiday-groups/save", "HolidayGroupController::save");
        $routes->post("holiday-groups/toggle/(:num)", 'HolidayGroupController::toggle/$1');
        $routes->delete("holiday-groups/delete/(:num)", 'HolidayGroupController::delete/$1');
        $routes->get("holiday-groups/details/(:num)", 'HolidayGroupController::details/$1');
        $routes->post("holiday-groups/assign-holidays/(:num)", 'HolidayGroupController::assignHolidays/$1');
        $routes->post("holiday-groups/assign-targets/(:num)", 'HolidayGroupController::assignTargets/$1');
        $routes->post("holiday-groups/quick-add-holiday", "HolidayGroupController::quickAddHoliday");
        $routes->post("holiday-groups/seed-year", "HolidayGroupController::seedYear");

        // Shift Management API Routes
        $routes->get("shifts", "ShiftController::list");
        $routes->get("shifts/export", "ShiftController::export");
        $routes->get("shifts/assign-employees", "ShiftController::assignEmployeesList");
        $routes->post("shifts/assign", "ShiftController::assign");
        $routes->get("shifts/(:num)", 'ShiftController::show/$1');
        $routes->post("shifts", "ShiftController::store");
        $routes->post("shifts/update/(:num)", 'ShiftController::update/$1');
        $routes->put("shifts/(:num)", 'ShiftController::update/$1');
        $routes->post("shifts/(:num)/toggle-status", 'ShiftController::toggleStatus/$1');
        $routes->delete("shifts/(:num)", 'ShiftController::delete/$1');
        $routes->get("employee/(:num)/current-shift", 'ShiftController::employeeCurrentShift/$1');
        $routes->get("employee/(:num)/shift-history", 'ShiftController::employeeShiftHistory/$1');
        $routes->get("shift-change-requests", "ShiftChangeController::apiList");
        $routes->post("shift-change-requests", "ShiftChangeController::apiCreate");
        $routes->post("shift-change-requests/(:num)/action", 'ShiftChangeController::apiAction/$1');
        $routes->get("dashboardData", "AdminController::DashboardData");
        $routes->post(
            "upload_profile_image_admin",
            "AdminController::upload_profile_image_admin",
        );

        $routes->get("company-rules/create", "CompanyRulesController::create");
        $routes->get("company-rules/rules", "CompanyRulesController::rules");
        $routes->post("company-rules/store", "CompanyRulesController::store");
        $routes->get("rules_get", "CompanyRulesController::rules_get");
        $routes->get(
            "company-rules/edit/(:num)",
            'CompanyRulesController::edit/$1',
        );
        $routes->post(
            "company-rules/update/(:num)",
            'CompanyRulesController::update/$1',
        );
        $routes->delete("rules/(:num)", 'CompanyRulesController::delete/$1');
        //login
        $routes->post("logout", "AuthController::logout");

        $routes->get("admin", "AdminController::index", [
            "filter" => "auth:admin",
        ]);
        $routes->get("hr", "HrController::index", ["filter" => "auth:hr"]);
        $routes->get("employee", "EmployeeController::index", [
            "filter" => "auth:employee",
        ]);

        $routes->post("leave", "LeaveController::create");
        $routes->get(
            "attendance/absent-reason",
            "AttendanceController::getAbsentReason",
        );
        $routes->post(
            "attendance/update-reason",
            "AttendanceController::updateStatus",
        );

        //account deatil employee
        $routes->post("account-detail/store", "AccountController::store");
        $routes->get("account-detail/view", "AccountController::fetch");
        $routes->get(
            "account-detail/getdata/(:num)",
            'AccountController::getById/$1',
        );
        $routes->get(
            "account-detail-get/(:num)",
            'AccountController::getAccountDetail/$1',
        );
        $routes->post(
            "account-detail-update/(:num)",
            'AccountController::updatedata/$1',
        );
        $routes->delete(
            "account-detail/delete/(:num)",
            'AccountController::delete/$1',
        );
        // // Notifications
        $routes->get(
            "notifications/getNotifications",
            "NotificationsController::getNotifications",
        );
        $routes->get(
            "notifications/getNotificationsAll",
            "NotificationsController::getNotificationsAll",
        );
        $routes->post(
            "notifications/markAsRead/(:num)",
            'NotificationsController::markAsRead/$1',
        );

        // OffrerLater
    
        $routes->post(
            "offer-templates/saveTemplate",
            "OfferLetterTemplateController::saveTemplate",
        );
        $routes->post(
            "offer-template/save",
            "OfferLetterTemplateController::saveTemplate",
        );
        $routes->get(
            "offer-template/list",
            "OfferLetterTemplateController::listTemplates",
        );
        $routes->delete(
            "offer-template/delete/(:num)",
            'OfferLetterTemplateController::delete/$1',
        );
        $routes->get(
            "offer-templates/get-template/(:num)",
            'OfferLetterTemplateController::getTemplate/$1',
        );
        $routes->post(
            "offer-template/update-template/(:num)",
            'OfferLetterTemplateController::updateTemplate/$1',
        );

        // Employee Of The Month
    
        $routes->post(
            "empof-month/SaveEmpMonth",
            "EmployeeOfTheMonthController::SaveEmpMonth",
        );
        $routes->get(
            "empof-month/list",
            "EmployeeOfTheMonthController::listTemplates",
        );
        $routes->delete(
            "empof-month/delete/(:num)",
            'EmployeeOfTheMonthController::delete/$1',
        );
        $routes->get(
            "empof_month-templates/get-template/(:num)",
            'EmployeeOfTheMonthController::getTemplate/$1',
        );
        $routes->post(
            "empof-month-template/update-template/(:num)",
            'EmployeeOfTheMonthController::updateTemplate/$1',
        );

        // EOP Performance Apis
    
        $routes->post(
            "employee-ofthe-month-performance/generate",
            "EmployeeOftheMonthPerformance::generateAndSaveCertificate",
        );
        $routes->get(
            "employee-of-month/all",
            "EmployeeOftheMonthPerformance::getAllPerformances",
        );
        $routes->delete(
            "employee-of-month/delete/(:num)",
            'EmployeeOftheMonthPerformance::deletePerformance/$1',
        );

        //exprience letter
        $routes->post(
            "exprience-templates/savedata",
            "ExprienceLetterController::saveTemplate",
        );
        $routes->get(
            "exprience-template/exprience",
            "ExprienceLetterController::listTemplates",
        );
        $routes->delete(
            "exprience-template/delete/(:num)",
            'ExprienceLetterController::delete/$1',
        );
        $routes->get(
            "exprience-templates/get-data/(:num)",
            'ExprienceLetterController::getTemplate/$1',
        );
        $routes->post(
            "exprience-template/update-data/(:num)",
            'ExprienceLetterController::updateTemplate/$1',
        );
        $routes->get(
            "employee/joining-date/(:num)",
            'ExprienceLetterController::getJoiningDate/$1',
        );
        $routes->get("getdata", "ExprienceLetterController::getAll");
        $routes->get(
            "generate-experience/(:num)",
            'ExprienceLetterController::downloadExperienceLetter/$1',
        );
        $routes->delete(
            "exprience-data/delete/(:num)",
            'ExprienceLetterController::deleteletter/$1',
        );
        $routes->post(
            "generate-experience-letter",
            "ExprienceLetterController::generateExperienceLetter",
        );

        // Chat Module API (Web & Mobile)
        $routes->get("chat/conversations", "ChatController::conversations");
        $routes->post("chat/conversations/direct", "ChatController::startDirect");
        $routes->post("chat/conversations/manager", "ChatController::startManagerChat");
        $routes->get("chat/conversations/(:num)/messages", 'ChatController::messages/$1');
        $routes->post("chat/conversations/(:num)/messages", 'ChatController::sendConversationMessage/$1');
        $routes->put("chat/messages/(:num)", 'ChatController::editMessage/$1');
        $routes->post("chat/messages/(:num)/edit", 'ChatController::editMessage/$1');
        $routes->delete("chat/messages/(:num)", 'ChatController::deleteMessage/$1');
        $routes->post("chat/conversations/(:num)/read", 'ChatController::markRead/$1');
        $routes->get("chat/messages/(:num)/reads", 'ChatController::messageReads/$1');
        $routes->get("chat/contacts", "ChatController::contacts");
        $routes->post("chat/conversations/(:num)/settings", 'ChatController::updateConversationSettings/$1');
        $routes->get("chat/conversations/(:num)/members", 'ChatController::members/$1');
        $routes->get("chat/sync", "ChatController::sync");
        $routes->get("chat/unread-count", "ChatController::unreadCount");
        $routes->post("chat/presence", "ChatController::presence");
        $routes->get("chat/attachments/(:num)", 'ChatController::downloadAttachment/$1');
        $routes->get("chat/settings", "ChatSettingsController::get");
        $routes->post("chat/settings", "ChatSettingsController::updateSettings");
        // Legacy chat routes
        $routes->get(
            "chat/getMessages/(:num)",
            'ChatController::getMessages/$1',
        );
        $routes->post("chat/sendMessage", "ChatController::sendMessage");
        $routes->post(
            "chat/sendMessage_api",
            "ChatController::sendMessage_api",
        );
        $routes->get("chat/getUsers", "ChatController::getUsers");
        $routes->post("chat/getUsers_api", "ChatController::getUsers_api");
        $routes->get("chat/searchUsers", "ChatController::searchUsers");
        $routes->get("chat/searchUsers", "ChatController::searchUsers");

        $routes->post("onboarding", "OnboardingController::creates");
        $routes->get("onboarding", "OnboardingController::getAll");
        $routes->get("onboarding/(:num)", 'OnboardingController::get/$1');
        $routes->get("onboarding/(:num)", 'OnboardingController::getById/$1');
        $routes->post("onboarding/(:num)", 'OnboardingController::update/$1');
        $routes->delete("onboarding/(:num)", 'OnboardingController::delete/$1');
        //employee
        $routes->post("emp/create", "EmployeeController::create");
        $routes->delete("employee/(:num)", 'EmployeeController::delete/$1');
        $routes->get("employee/(:num)", 'EmployeeController::show/$1'); // Fetch employee details
        $routes->post(
            "employee/update/(:num)",
            'EmployeeController::update/$1',
        ); // Update employee data
        $routes->get("employees", "EmployeeController::index");
        $routes->post(
            "employee/validateStep",
            "EmployeeController::validateStep",
        );
        $routes->get(
            "employee/lastEmployeeId",
            "EmployeeController::lastEmployeeId",
        );

        // Salary Increment routes
        $routes->post("employee/increment-salary", "EmployeeController::incrementSalary");
        $routes->post("employee/send-whatsapp/(:num)", "EmployeeController::sendWhatsApp/$1");
        $routes->get("employee/increment-history/(:num)", "EmployeeController::getIncrementHistory/$1");
        $routes->get("employee/increment-history-user/(:num)", "EmployeeController::getIncrementHistoryByUserId/$1");

        // Country CRUD routes
        $routes->post("country", "CountryController::create"); // Create country
        $routes->get("country", "CountryController::getAll"); // Display all country
        $routes->delete("country/(:num)", 'CountryController::delete/$1'); // Delete country
        $routes->post("country/(:num)", 'CountryController::update/$1'); // Update country
        $routes->get("country/(:num)", 'CountryController::getById/$1'); // Fetch single country by ID
        $routes->get("countries", "CountryController::getAllCountry");

        $routes->post("state", "StateController::create"); // Create country
        $routes->get("state", "StateController::getAll"); // Display all country
        $routes->delete("state/(:num)", 'StateController::delete/$1'); // Delete country
        $routes->post("state/(:num)", 'StateController::update/$1'); // Update country
        $routes->get("state/(:num)", 'StateController::getById/$1'); // Fetch single country by ID
        $routes->get("countries", "StateController::getAllCountry");
        $routes->post("add-state", "StateController::addState");

        // City CRUD routes
        $routes->post("city", "CityController::create"); // Create city
        $routes->get("city", "CityController::getAll"); // Display all cities
        $routes->get("city/(:num)", 'CityController::getById/$1'); // Display single city
        $routes->post("city/(:num)", 'CityController::update/$1'); // Update city
        $routes->delete("city/(:num)", 'CityController::delete/$1'); // Delete city
        $routes->get("cities", "CityController::getAllCities");

        //job location  routes
        $routes->post("joblocation", "JoblocationController::create");
        $routes->get("joblocation", "JoblocationController::index");
        $routes->get("joblocation/(:num)", 'JoblocationController::getById/$1');
        $routes->post("joblocation/(:num)", 'JoblocationController::update/$1');
        $routes->delete(
            "joblocation/(:num)",
            'JoblocationController::delete/$1',
        ); // Create department
    
        // job location address
        $routes->post("save-location-address", "JobaddressController::store");
        $routes->get("job_address", "JobaddressController::getAll");
        $routes->get("job_address/(:num)", 'JobaddressController::getById/$1');
        $routes->delete(
            "job_address/(:num)",
            'JobaddressController::delete/$1',
        ); // Create department
        $routes->post(
            "save-location-address/(:num)",
            'JobaddressController::update/$1',
        );
        // Department CRUD routes
        $routes->post("department", "DepartmentController::create"); // Create department
        $routes->get("department", "DepartmentController::index"); // Display all departments
        $routes->get("department/(:num)", 'DepartmentController::getById/$1'); // Display single department
        $routes->post("department/(:num)", 'DepartmentController::update/$1'); // Update department
        $routes->delete("department/(:num)", 'DepartmentController::delete/$1'); // Delete department
        $routes->get("departments", "DepartmentController::getAllDepartement");
        $routes->get("getdepartments", "DepartmentController::getDepartments");
        // Designation CRUD routes
        $routes->post("designation", "DesignationController::create"); // Create designation
        $routes->get("designation", "DesignationController::index"); // Display all designations
        $routes->get("designation/(:num)", 'DesignationController::getById/$1'); // Display single designation
        $routes->post("designation/(:num)", 'DesignationController::update/$1'); // Update designation
        $routes->delete(
            "designation/(:num)",
            'DesignationController::delete/$1',
        ); // Delete designation
        $routes->get(
            "designations",
            "DesignationController::getAllDesignation",
        );
        //Report
        $routes->get("report/empReport", "ReportController::empReport");
        $routes->get("report/leaveReport", "ReportController::leaveReport");
        //interviews
        $routes->post("interviews", "InterviewController::create");
        $routes->get("interviews", "InterviewController::getAll");
        $routes->get("interviews/(:num)", 'InterviewController::get/$1');
        $routes->post("interviews/(:num)", 'InterviewController::update/$1');
        $routes->delete("interviews/(:num)", 'InterviewController::delete/$1');
        // Leaves_type CRUD routes
        $routes->post("leavetype", "LeaveTypeController::create"); // Create leave_type
        $routes->get("leavetype", "LeaveTypeController::getAll"); // Display all leave_type
        $routes->post("leavetype/(:num)", 'LeaveTypeController::update/$1'); // Update leave_type
        $routes->delete("leavetype/(:num)", 'LeaveTypeController::delete/$1'); // Delete leave_type
        $routes->get("leavetype/(:segment)", 'LeaveTypeController::getById/$1');

        // Leave Groups CRUD & Assignment
        $routes->get("leave-groups", "LeaveGroupController::list");
        $routes->post("leave-groups", "LeaveGroupController::create");
        $routes->get("leave-groups/filter-employees", "LeaveGroupController::filterEmployees");
        $routes->get("leave-groups/(:num)", "LeaveGroupController::show/$1");
        $routes->put("leave-groups/(:num)", "LeaveGroupController::update/$1");
        $routes->post("leave-groups/(:num)", "LeaveGroupController::update/$1");
        $routes->delete("leave-groups/(:num)", "LeaveGroupController::delete/$1");
        $routes->get("leave-groups/(:num)/employees", "LeaveGroupController::employees/$1");
        $routes->post("leave-groups/(:num)/assign", "LeaveGroupController::assign/$1");
        $routes->delete("leave-groups/(:num)/employees/(:num)", "LeaveGroupController::removeEmployee/$1/$2");
        $routes->get("employee/leave-types", "LeaveGroupController::employeeLeaveTypes");

        // Monthly Employee Leave & Absence
        $routes->get("monthly-leave-absence/data", "MonthlyLeaveAbsenceController::data");
        $routes->get("monthly-leave-absence/details/(:num)", "MonthlyLeaveAbsenceController::details/$1");
        $routes->post("monthly-leave-absence/store", "MonthlyLeaveAbsenceController::store");
        $routes->post("monthly-leave-absence/update/(:num)", "MonthlyLeaveAbsenceController::update/$1");
        $routes->post("monthly-leave-absence/approve/(:num)", "MonthlyLeaveAbsenceController::approve/$1");
        $routes->post("monthly-leave-absence/reject/(:num)", "MonthlyLeaveAbsenceController::reject/$1");
        $routes->delete("monthly-leave-absence/delete/(:num)", "MonthlyLeaveAbsenceController::delete/$1");
        $routes->get("monthly-leave-absence/export-excel", "MonthlyLeaveAbsenceController::exportExcel");
        $routes->post("leavetype/add", "LeaveController::add"); // Create leave_type00000000000000000
        $routes->get("leaves/remaining", "LeaveController::getRemainingLeaves");
        $routes->get(
            "leave/summary/(:num)",
            'LeaveController::getEmployeeLeaveSummary/$1',
        );
        $routes->post("leave/remainingLeaves", "LeaveController::remainingLeaves");
        $routes->post("leave/cancel/(:num)", "LeaveController::cancelLeave/$1");
        $routes->post("leave/update-dates/(:num)", "LeaveController::updateDates/$1");

        // Employee Leave Balance Management
         $routes->get("employee-leaves/details", "EmployeeLeaveController::getLeaveDetails");
        $routes->get("employee-leaves", "EmployeeLeaveController::getAll");
        $routes->post("employee-leaves/store", "EmployeeLeaveController::store");
        $routes->get("employee-leaves/(:num)", "EmployeeLeaveController::getByEmployee/$1");

        $routes->post("attendance/checkin", "AttendanceController::checkIn");
        $routes->post("attendance/checkout", "AttendanceController::checkOut");
        $routes->post("attendance/lunch-start", "AttendanceController::lunchStart");
        $routes->post("attendance/lunch-end", "AttendanceController::lunchEnd");
        $routes->get("attendance/status", "AttendanceController::getStatus");
        $routes->post("geofence/ping", "GeofenceController::pingLocation");

        $routes->get(
            "attendance/getAttendanceData",
            "AttendanceController::getAttendanceData",
        );
        $routes->get(
            "attendance/getAttendance/(:num)/(:num)",
            'AttendanceController::getAttendance/$1/$2',
        );
        $routes->get(
            "attendance/export",
            "AttendanceController::exportExcel",
        );
        $routes->get(
            "dashboard-stats",
            "AttendanceController::getDashboardStats",
        );
        $routes->get(
            "leave/getLeaveDetails/(:num)",
            'AttendanceController::getLeaveDetails/$1',
        );

        // Face Recognition Attendance Routes
        $routes->get(
            "attendance/get-face-photo",
            "AttendanceController::getFacePhoto",
        );
        $routes->post(
            "attendance/face-checkin",
            "AttendanceController::faceCheckIn",
        );

        // Delete today's attendance records
        $routes->delete(
            "attendance/delete-today",
            "AttendanceController::deleteTodayAttendance",
        );
        $routes->get(
            "attendance/day-records",
            "AttendanceController::getDayAttendanceRecords",
        );
        $routes->post(
            "attendance/update-day-records",
            "AttendanceController::updateDayAttendanceRecords",
        );
        $routes->post(
            "attendance/bulk-update",
            "AttendanceController::bulkUpdateAttendanceRecords",
        );

        // Push Notification Routes
        $routes->get(
            "push/public-key",
            "PushNotificationController::getPublicKey",
        );
        $routes->post(
            "push/subscribe",
            "PushNotificationController::subscribe",
        );
        $routes->post(
            "push/unsubscribe",
            "PushNotificationController::unsubscribe",
        );


        $routes->get("push/test", "PushNotificationController::test");
        $routes->get("push/status", "PushNotificationController::getStatus");

        $routes->post("users/register", "UserController::register");
        $routes->post("users/login", "UserController::login");
        $routes->get("users", "UserController::index");
        $routes->get("users/(:num)", 'UserController::show/$1');
        $routes->put("users/(:num)", 'UserController::update/$1');
        $routes->delete("users/(:num)", 'UserController::delete/$1');
        $routes->post(
            "chat/update-activity",
            "UserController::updateLastActivity",
        );
        $routes->post(
            "chat/mark-inactive-users-offline",
            "UserController::markInactiveUsersOffline",
        );

        $routes->post("leave", "LeaveController::create");
        $routes->get("leave", "LeaveController::getAll");
        $routes->put("leave/(:num)", 'LeaveController::update/$1');

        $routes->delete("leave/(:num)", 'LeaveController::delete/$1');

        $routes->post("job", "JobController::create");
        $routes->get("job", "JobController::getAll");
        $routes->get("job/(:num)", 'JobController::get/$1');
        $routes->get("jobupdate/(:segment)", 'JobController::getById/$1');
        $routes->post("job/(:num)", 'JobController::update/$1');
        $routes->get("/job/display/(:num)", 'JobController::singlejob/$1');
        $routes->delete("job/(:num)", 'JobController::delete/$1');
        $routes->get(
            "getAddressesByLocation",
            "JobController::getAddressesByLocation",
        );
        $routes->post("getAddresses", "JobController::getAddresses");
        $routes->post("save-location", "JobController::savelocation");
        $routes->post("addAddress", "JobController::addAddress");
        $routes->post("location/add", "JobController::add");

        $routes->post("candidate", "CandidateController::creates");
        $routes->get("candidate", "CandidateController::getAll");
        $routes->get("candidate/(:num)", 'CandidateController::get/$1');
        $routes->post("candidate/(:num)", 'CandidateController::update/$1');
        $routes->get(
            "candidateedit/(:segment)",
            'CandidateController::getById/$1',
        );
        $routes->delete("candidate/(:num)", 'CandidateController::delete/$1');
        $routes->get(
            "candidate/download-resume/(:num)",
            'CandidateController::downloadResume/$1',
        );

        $routes->post("onboarding", "OnboardingController::creates");
        $routes->get("onboarding", "OnboardingController::getAll");
        $routes->get("onboarding/(:num)", 'OnboardingController::get/$1');
        $routes->get(
            "onboardingedit/(:segment)",
            'OnboardingController::getById/$1',
        );
        $routes->post("onboarding/(:num)", 'OnboardingController::update/$1');
        $routes->delete("onboarding/(:num)", 'OnboardingController::delete/$1');

        $routes->post("performance/create", "PerformanceController::create");
        $routes->get("performance/getAll", "PerformanceController::getAll");
        $routes->get(
            "performance/(:num)",
            'PerformanceController::getByEmployee/$1',
        );
        $routes->post(
            "performance/update/(:num)",
            'PerformanceController::update/$1',
        );
        $routes->delete(
            "performance/(:num)",
            'PerformanceController::delete/$1',
        );
        $routes->post("designation/add", "PerformanceController::add");
        $routes->get(
            "get-user-designation/(:num)",
            'PerformanceController::getUserDesignation/$1',
        );

        $routes->post("training/creates", "TrainingController::creates");
        $routes->get("training/getAll", "TrainingController::getAll");
        $routes->get(
            "training/get/(:num)",
            'TrainingController::getByEmployee/$1',
        );
        $routes->post(
            "training/update/(:num)",
            'TrainingController::update/$1',
        );
        $routes->delete("training/(:num)", 'TrainingController::delete/$1');
        $routes->post("department/add", "TrainingController::addDepartment");

        $routes->post("payroll/create", "PayrollController::create");
        $routes->get("payroll/getAll", "PayrollController::getAll");
        $routes->get("payroll/(:num)", 'PayrollController::getByEmployee/$1');
        $routes->post("payroll/update/(:num)", 'PayrollController::update/$1');
        $routes->delete("payroll/(:num)", 'PayrollController::delete/$1');
        $routes->post(
            "payroll/get-worked-hours",
            "PayrollController::getWorkedHours",
        );
        $routes->post(
            "payroll/get-working-days",
            "PayrollController::getWorkingDays",
        );
        $routes->post(
            "payroll/calculate-payroll",
            "PayrollController::calculatePayroll",
        );
        $routes->get("get-salary", "PayrollController::getSalary");
        $routes->post("account/save", "PayrollController::save");

        $routes->post("payroll/save", "PayrollController::savedata"); // For single save
        $routes->post("payroll/saveAll", "PayrollController::saveAll"); // For bulk save

        // Employee Incentives (API)
        $routes->get("incentives/employees", "IncentiveController::getEmployees");
        $routes->get("incentives/base-salary", "IncentiveController::getBaseSalary");
        $routes->get("incentives/policy-calc", "IncentiveController::getPolicyCalculation");
        $routes->get("incentives/list", "IncentiveController::list");
        $routes->get("incentives/staff-product-sales", "IncentiveController::fetchStaffProductSales");
        $routes->post("incentives/create", "IncentiveController::create");
        $routes->post("incentives/update/(:num)", 'IncentiveController::update/$1');
        $routes->delete("incentives/delete/(:num)", 'IncentiveController::delete/$1');

        // Salary Structure (PF & ESIC) API
        $routes->post("salary-structure/calculate", "SalaryStructureController::calculate");
        $routes->get("salary-structure/employee/(:num)", 'SalaryStructureController::getEmployeeStructure/$1');
        $routes->post("salary-structure/save", "SalaryStructureController::save");
        $routes->get("salary-structure/list", "SalaryStructureController::list");
        $routes->post("salary-structure/formula/save", "SalaryStructureController::saveFormula");
        $routes->delete("salary-structure/formula/delete/(:num)", 'SalaryStructureController::deleteFormula/$1');
        $routes->delete("salary-structure/delete/(:num)", 'SalaryStructureController::delete/$1');

        // Salary View Permissions API (Super Admin only)
        $routes->post("salary-permissions/role", "SalaryPermissionController::updateRole");
        $routes->post("salary-permissions/user", "SalaryPermissionController::updateUser");

        // Multi-Branch Check-In / Check-Out Permissions
        $routes->get("multi-branch-permissions/list", "MultiBranchPermissionController::listAll");
        $routes->get("multi-branch-permissions/user/(:num)", "MultiBranchPermissionController::getForUser/$1");
        $routes->post("multi-branch-permissions/save", "MultiBranchPermissionController::save");
        $routes->delete("multi-branch-permissions/user/(:num)", "MultiBranchPermissionController::deleteForUser/$1");

        // B2B Employee Module API
        $routes->get("b2b/dashboard", "B2bEmployeeController::dashboardData");
        $routes->get("b2b/companies", "B2bEmployeeController::companiesList");
        $routes->get("b2b/companies/(:num)", "B2bEmployeeController::showCompany/$1");
        $routes->post("b2b/companies", "B2bEmployeeController::storeCompany");
        $routes->put("b2b/companies/(:num)", "B2bEmployeeController::updateCompany/$1");
        $routes->post("b2b/companies/(:num)", "B2bEmployeeController::updateCompany/$1");
        $routes->delete("b2b/companies/(:num)", "B2bEmployeeController::deleteCompany/$1");

        $routes->get("b2b/employees/next-code", "B2bEmployeeController::nextEmployeeCode");
        $routes->get("b2b/employees", "B2bEmployeeController::employeesList");
        $routes->get("b2b/employees/(:num)", "B2bEmployeeController::showEmployee/$1");
        $routes->post("b2b/employees", "B2bEmployeeController::storeEmployee");
        $routes->put("b2b/employees/(:num)", "B2bEmployeeController::updateEmployee/$1");
        $routes->post("b2b/employees/(:num)", "B2bEmployeeController::updateEmployee/$1");
        $routes->post("b2b/employees/(:num)/toggle-status", "B2bEmployeeController::toggleEmployeeStatus/$1");
        $routes->post("b2b/employees/(:num)/assign-branch", "B2bEmployeeController::assignBranch/$1");
        $routes->post("b2b/employees/(:num)/assign-company", "B2bEmployeeController::assignCompany/$1");
        $routes->delete("b2b/employees/(:num)", "B2bEmployeeController::deleteEmployee/$1");

        $routes->post("b2b/permissions/role", "B2bEmployeeController::updateRolePermission");
        $routes->post("b2b/permissions/user", "B2bEmployeeController::updateUserPermission");

        // B2B Client Management API
        $routes->get("b2b/clients", "B2bClientController::list");
        $routes->get("b2b/clients/(:num)", "B2bClientController::show/$1");
        $routes->post("b2b/clients", "B2bClientController::store");
        $routes->put("b2b/clients/(:num)", "B2bClientController::update/$1");
        $routes->post("b2b/clients/(:num)", "B2bClientController::update/$1");
        $routes->delete("b2b/clients/(:num)", "B2bClientController::delete/$1");

        // B2B Route Tracking API
        $routes->get("b2b/tracking/my-status", "B2bTrackingController::myStatus");
        $routes->post("b2b/tracking/check-in", "B2bTrackingController::checkIn");
        $routes->post("b2b/tracking/location", "B2bTrackingController::logLocation");
        $routes->post("b2b/tracking/check-out", "B2bTrackingController::checkOut");
        $routes->get("b2b/tracking/route", "B2bTrackingController::getRoute");
        $routes->get("b2b/tracking/duty-logs", "B2bTrackingController::dutyLogs");
        $routes->get("b2b/tracking/report", "B2bTrackingController::getReport");
        $routes->get("b2b/tracking/live", "B2bTrackingController::live");
        $routes->get("b2b/tracking/export-excel", "B2bTrackingController::exportExcel");
        $routes->get("b2b/tracking/export-pdf", "B2bTrackingController::exportPdf");

        // Direct Daily Payroll API
        $routes->get("direct-payroll/list", "DirectDailyPayrollController::list");
        $routes->post("direct-payroll/save", "DirectDailyPayrollController::save");
        $routes->delete("direct-payroll/delete/(:num)", 'DirectDailyPayrollController::delete/$1');

        // Monthly Comp-Off API
        $routes->get("comp-off/list", "CompOffController::list");
        $routes->post("comp-off/save", "CompOffController::save");
        $routes->delete("comp-off/delete/(:num)", 'CompOffController::delete/$1');

        // Attendance Dashboard API
        $routes->get("attendance-dashboard/data", "AttendanceDashboardController::data");

        // Employee Dashboard API
        $routes->get("employee-dashboard/data", "EmployeeDashboardController::data");
        $routes->get("timesheet/data", "TimesheetController::data");
        $routes->post("timesheet/toggle-task", "TimesheetController::toggleTask");

        // Financial Dashboard API
        $routes->get("financial-dashboard/data", "FinancialDashboardController::data");
    
        //calculate salary
        $routes->post(
            "payroll/get-monthly-leaves",
            "PayrollController::getMonthLeaves",
        );
        $routes->post(
            "payroll/get-leave-details",
            "PayrollController::getLeaveDetails",
        );
        $routes->post(
            "payroll/get-remaining-leaves/(:num)",
            'PayrollController::getRemainingPaidLeaves/$1',
        );
        $routes->post(
            "payroll/get-deduction-breakdown",
            "PayrollController::getDeductionBreakdown",
        );
        $routes->get(
            "payroll/get-deduction-breakdown",
            "PayrollController::getDeductionBreakdown",
        );

        $routes->post("task/create", "TaskController::create");
        $routes->get("task/getAll", "TaskController::getAll");
        $routes->get("task/(:num)", 'TaskController::getByEmployee/$1');
        $routes->post("task/update/(:num)", 'TaskController::update/$1');
        $routes->delete("task/(:num)", 'TaskController::delete/$1');
        $routes->post("department/add", "TaskController::addDepartment");
        $routes->post("task/updateStatus", "TaskController::updateStatus");
        //task comment
    
        // Sub Task Routes
        $routes->get(
            "subtasks/get-tasks-by-user/(:num)",
            'SubTaskController::getTasksByUser/$1',
        );
        $routes->post("subtasks/create", "SubTaskController::create");
        $routes->get("subtask/getAll", "SubTaskController::getAll");
        $routes->delete(
            "subtask/(:num)",
            'SubTaskController::subTaskdelete/$1',
        );
        $routes->post(
            "subtask/updateStatus",
            "SubTaskController::subTaskupdateStatus",
        );
        $routes->get(
            "subtask-detail-get/(:num)",
            'SubTaskController::getSubtaskDetail/$1',
        );
        $routes->post(
            "subtasks/update/(:num)",
            'SubTaskController::updateSubtask/$1',
        );
        $routes->post(
            "subtask/update-status/(:num)",
            'SubTaskController::ProfileSubtaskUpdateStatus/$1',
        );
        //task commnets
        $routes->post("task/addComment", "CommnetController::addComment");

        $routes->get("profile", "ProfileController::getProfile");
        $routes->get("editprofile", "ProfileController::editProfile");
        $routes->post("profile/update", "ProfileController::updateProfile");
        $routes->post(
            "profile/removeImage",
            "ProfileController::removeProfileImage",
        );
        $routes->post("company/update", "ProfileController::updatecompany");
        $routes->post("update", "ProfileController::uploadLogo");

        //dropdawon disaply
        $routes->post("department/add", "DepartmentController::addDepartment");
        $routes->post(
            "designation/add",
            "DesignationController::addDesignation",
        );

        $routes->post("add-country", "CountryController::addCountry");
        $routes->post("add-city", "CityController::addCity");
        $routes->get(
            "template/getEmpMonthTemplate/(:num)",
            'EmployeeOftheMonthPerformance::getEmpMonthTemplate/$1',
        );
        $routes->get(
            "template/get/(:num)",
            'ExprienceLetterController::getTemplateById/$1',
        );
        $routes->get(
            "offer-template/(:num)",
            'OfferLetterTemplateController::getOfferTemplate/$1',
        );

        // PDF Recorder API routes
        $routes->post("pdf-recorder/upload", "PdfRecorderController::upload");
        $routes->get(
            "pdf-recorder/filtered-data",
            "PdfRecorderController::getFilteredData",
        );
        $routes->get("pdf-recorder/export", "PdfRecorderController::export");
    },
);

$routes->get("/view", "api\AttendanceController::view");
$routes->get("/view-calendar", "api\AttendanceController::viewCalendar");
$routes->get("/attendence", "api\AttendanceController::display");
$routes->get("/leaveview", "api\LeaveController::view");
$routes->get("/addleave", "api\LeaveController::display");
$routes->get("/manage-leaves", "api\LeaveController::manage_index");
// $routes->get("/manage-leaves", "App\Controllers\Api\EmployeeLeaveController::index");
$routes->get("public/upload/resumes/(:any)", function ($file) {
    return redirect()->to(base_url("public/upload/resumes/" . $file));
});

// PDF Recorder Routes
$routes->get("/pdf-recorder", "api\PdfRecorderController::index");
$routes->get("/pdf-recorder/preview", "api\PdfRecorderController::preview");

$routes->group("api", ["filter" => "auth"], function ($routes) { });

$routes->group("", ["filter" => "noauth"], function ($routes) {
    $routes->get("/job", "api\JobController::creates");
    $routes->get("/jobview", "api\JobController::display");
});

$routes->get("run_db_update", "\App\Controllers\DBUpdateController::index");
$routes->get("/candidate-documents/(:num)", "CandidateDocumentsController::show/$1");
$routes->get("/employee-documents/(:num)", "CandidateDocumentsController::employee/$1");

$routes->get(
    "api/interview/export",
    'api\InterviewController::exportExcel'
);
$routes->get(
    "api/assessment/export",
    'InterviewAssessments::exportExcel'
);

// Digital Signature Routes
$routes->get("/digital-signature", "DigitalSignatureController::index");
$routes->post("/digital-signature/save", "DigitalSignatureController::save");
$routes->get("/digital-signature/delete/(:num)", "DigitalSignatureController::delete/$1");
$routes->get("/digital-signature/set-default/(:num)", "DigitalSignatureController::setDefault/$1");

// Gadget Issuance Routes
$routes->get("/gadget-issuance", "GadgetIssuanceController::index");
$routes->get("/api/gadget-issuance", "GadgetIssuanceController::getAll");
$routes->get("/api/gadget-issuance/types", "GadgetIssuanceController::getTypes");
$routes->post("/api/gadget-issuance/add-type", "GadgetIssuanceController::addType");
$routes->get("/api/gadget-issuance/get/(:num)", "GadgetIssuanceController::getOne/$1");
$routes->post("/api/gadget-issuance/save", "GadgetIssuanceController::save");
$routes->get("/api/gadget-issuance/delete/(:num)", "GadgetIssuanceController::delete/$1");

// ── Resignation Module ────────────────────────────────────────────────────────
// Employee routes
$routes->get('/resignation',                   'ResignationController::index');
$routes->post('/resignation/submit',           'ResignationController::submit');
$routes->get('/resignation/detail/(:num)',     'ResignationController::myDetail/$1');
$routes->get('/resignation/withdraw/(:num)',   'ResignationController::withdraw/$1');
$routes->get('/resignation/handover/(:num)',   'ResignationController::handoverPage/$1');
$routes->get('/resignation/my-handover',       'ResignationController::myHandoverTasks');

// Manager routes
$routes->get('/resignation/manager',              'ResignationController::managerList',  ['filter' => 'hr_or_manager']);
$routes->post('/resignation/manager/action/(:num)','ResignationController::managerAction/$1', ['filter' => 'hr_or_manager']);

// HR routes
$routes->get('/resignation/hr',                    'ResignationController::hrList',      ['filter' => 'admin_only']);
$routes->get('/resignation/hr/detail/(:num)',       'ResignationController::hrDetail/$1', ['filter' => 'admin_only']);
$routes->post('/resignation/hr/action/(:num)',      'ResignationController::hrAction/$1', ['filter' => 'admin_only']);
$routes->post('/resignation/hr/notice/(:num)',      'ResignationController::updateNotice/$1', ['filter' => 'admin_only']);
$routes->post('/resignation/hr/advance-handover/(:num)', 'ResignationController::advanceHandover/$1', ['filter' => 'admin_only']);
$routes->post('/resignation/hr/fnf/prepare/(:num)', 'ResignationController::fnfPrepare/$1', ['filter' => 'admin_only']);

// Clearance
$routes->get('/resignation/clearance',             'ResignationController::clearanceList', ['filter' => 'hr_or_manager']);
$routes->post('/api/resignation/clearance/(:num)', 'ResignationController::clearanceAction/$1');

// Handover API
$routes->post('/api/resignation/handover/add',           'ResignationController::addHandoverTask');
$routes->post('/api/resignation/handover/update/(:num)', 'ResignationController::updateHandoverTask/$1');

// F&F API
$routes->post('/api/resignation/fnf/finance-approve/(:num)', 'ResignationController::fnfFinanceApprove/$1');
$routes->post('/api/resignation/fnf/mark-paid/(:num)',       'ResignationController::fnfMarkPaid/$1');

// Detail API
$routes->get('/api/resignation/(:num)', 'ResignationController::apiDetail/$1');

// ── Expense Module ────────────────────────────────────────────────────────────
$routes->get('/expenses',                                'ExpenseController::index');
$routes->get('/expenses/create',                         'ExpenseController::create');
$routes->post('/expenses/store',                         'ExpenseController::store');
$routes->get('/expenses/edit/(:num)',                    'ExpenseController::edit/$1');
$routes->post('/expenses/update/(:num)',                 'ExpenseController::update/$1');
$routes->match(['get', 'post'], '/expenses/delete/(:num)',  'ExpenseController::delete/$1');
$routes->match(['get', 'post'], '/expenses/approve/(:num)', 'ExpenseController::approve/$1');
$routes->match(['get', 'post'], '/expenses/reject/(:num)',  'ExpenseController::reject/$1');
$routes->get('/expenses/categories',                     'ExpenseController::categories');
$routes->post('/expenses/categories/store',              'ExpenseController::storeCategory');
$routes->match(['get', 'post'], '/expenses/categories/delete/(:num)', 'ExpenseController::deleteCategory/$1');

// ── Legal Policy Pages ────────────────────────────────────────────────────────
$routes->get('/terms-and-conditions',          'LegalPolicyController::terms');
$routes->get('/no-refund-cancellation-policy', 'LegalPolicyController::refund');
$routes->get('/privacy-policy',                'LegalPolicyController::privacy');
