<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;
use CodeIgniter\Controller;
use App\Services\AuthService;
use App\Models\UserModel;
use App\Models\LeaveModel;
use App\Models\AttendanceModel;
use App\Models\TaskModel;
use App\Models\UserInfoModel;
use App\Models\PerformanceModel;
use App\Models\OnboardingModel;
use App\Models\InterviewModel;
use App\Models\CandidateModel;
use App\Models\HolidayCalendarModel;
use App\Models\CompanyRulesModel;
use App\Models\StateModel;

class AdminController extends ResourceController
{
    protected $authService;
    protected $userModel;
    protected $leaveModel;
    protected $attendanceModel;
    protected $taskModel;
    protected $userInfoModel;
    protected $performanceModel;
    protected $onboardingModel;
    protected $interviewModel;
    protected $candidateModel;
    protected $stateModel;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
        $this->userModel = new UserModel();
        $this->leaveModel = new LeaveModel();
        $this->attendanceModel = new AttendanceModel();
        $this->taskModel = new TaskModel();
        $this->userInfoModel = new UserInfoModel();  // Add the new model
        $this->performanceModel = new PerformanceModel();
        $this->onboardingModel = new OnboardingModel();
        $this->stateModel = new StateModel();
        $this->interviewModel = new InterviewModel();
        $this->candidateModel = new CandidateModel();
    }

    public function profile()
    {
        if (!$this->authService->check()) {
            return redirect()->to('/login');
        }
        $user = $this->authService->user(); // Get logged-in user
        $role = $user->role; // User role
        $cityModel = new \App\Models\CityModel();
        $countryModel = new \App\Models\CountryModel();
        $departmentModel = new \App\Models\DepartmentModel();
        $designationModel = new \App\Models\DesignationModel();
        $stateModel = new \App\Models\StateModel();

        $cities = $cityModel->findAll();

        $countries = $countryModel->findAll();
        $states = $stateModel->findAll();

        $departments = $departmentModel->findAll();

        $designations = $designationModel->findAll();

        return view('dashboard/profile', [
            'cities' => $cities,
            'countries' => $countries,
            'departments' => $departments,
            'designations' => $designations,
            'states' => $states,
            'role' => $role
        ]);
    }

    public function index()
    {
        if (!$this->authService->check()) {
            return redirect()->to('/login');
        }
        $user = $this->authService->user(); // Get logged-in user
        $role = $user->role; // User role

        $filterBranchId = $this->authService->getBranchId();
        if ($role === 'branch_admin' && empty($filterBranchId)) {
            $uRow = $this->userModel->find($user->sub);
            $filterBranchId = $uRow['branch_id'] ?? null;
        }

        $filterDepartmentId = null;
        if ($role === 'department_manager') {
            $uInfo = $this->userInfoModel->where('user_id', $user->sub)->first();
            $filterDepartmentId = $uInfo['department_id'] ?? null;
            if (empty($filterBranchId)) {
                $uRow = $this->userModel->find($user->sub);
                $filterBranchId = $uRow['branch_id'] ?? null;
            }
        }

        // Fetch user info from the users table
        $users = $this->userModel->where('id', $user->sub)->first();

        $userInfo = $this->userInfoModel->where('user_id', $user->sub)->first();

        if (!$users) {
            // Default to a guest user
            $users = [
                'username' => 'GuestUser', // Default username
            ];
        }
        // Store the user info in session
        session()->set([
            'userInfo' => $userInfo,
            'role' => $role,
            'username' => $users['username'], // Store username directly
        ]);

        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            $candidateQuery = $this->candidateModel
                ->select('candidate.id,candidate.candidate_name, candidate.email, candidate.phone_number, candidate.status,jobs.job_title')
                ->join('jobs', 'jobs.id = candidate.job_id', 'left')
                ->join('onboarding', 'onboarding.candidate_id = candidate.id', 'left') // Left join to include candidates without onboarding records
                ->where('(onboarding.onboarding_status IS NULL OR onboarding.onboarding_status != "completed")'); // Exclude completed onboarding
            $candidates = $candidateQuery->orderBy('candidate.created_at', 'DESC')->findAll();
        } else {
            $candidates = [];
        }
        // Fetch latest 5 employees with designation and department
        $currentMonth = date('m');
        $currentYear = date('Y');
        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            $empQuery = $this->userInfoModel
                ->select('user_info.*, designation.designation_name, department.department_name')
                ->join('designation', 'designation.id = user_info.designation_id', 'left')
                ->join('department', 'department.id = user_info.department_id', 'left')
                ->join('users', 'users.id = user_info.user_id', 'inner')
                ->where('users.is_deleted', 0)
                ->where('MONTH(user_info.joining_date)', $currentMonth)
                ->where('YEAR(user_info.joining_date)', $currentYear);

            if ($role === 'branch_admin' && !empty($filterBranchId)) {
                $empQuery->where('users.branch_id', (int)$filterBranchId)
                         ->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
            } elseif ($role === 'department_manager') {
                if (!empty($filterDepartmentId)) {
                    $empQuery->where('user_info.department_id', (int)$filterDepartmentId);
                }
                $empQuery->where('users.role', 'employee');
            } elseif (in_array($role, ['admin', 'global_hr', 'hr'])) {
                if (!empty($filterBranchId)) {
                    $empQuery->where('users.branch_id', (int)$filterBranchId);
                }
                $empQuery->whereIn('users.role', ['employee', 'hr', 'global_hr', 'branch_admin', 'department_manager']);
            }
            $employees = $empQuery->orderBy('user_info.joining_date', 'DESC')
                ->limit(5)
                ->findAll();
        } else {
            $employees = $this->userInfoModel
                ->select('user_info.*, designation.designation_name, department.department_name')
                ->join('designation', 'designation.id = user_info.designation_id', 'left')
                ->join('department', 'department.id = user_info.department_id', 'left')
                ->where('user_info.user_id', $user->sub)
                ->where('MONTH(user_info.joining_date)', $currentMonth)
                ->where('YEAR(user_info.joining_date)', $currentYear)
                ->orderBy('user_info.joining_date', 'DESC')
                ->limit(5)
                ->findAll();
        }

        $this->triggerAutoLeaveOnceDaily();

        $todayCheckinCheckoutHistory = $this->attendanceModel
            ->where('DATE(date)', date('Y-m-d'))
            ->where('user_id', $user->sub)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        // Calculate today's hours worked and remaining hours for all check-in staff roles (including HR & managers)
        $todayHoursData = null;
        if (in_array($role, ['employee', 'hr', 'global_hr', 'branch_admin', 'department_manager'], true)) {
            $todayHoursData = $this->calculateTodayHours($user->sub);
        }

        // Fetch active announcements
        $announcementModel = new \App\Models\AnnouncementModel();
        $activeAnnouncements = $announcementModel->getActiveAnnouncements($user->sub, $role, 5);

        // Fetch Employee of the Month Data (Top 5)
        $eomModel = new \App\Models\EmployeeOfMonthPerformanceModel();
        $eomData = $eomModel->select('employee_of_month_certificates.*, users.username as user_name, user_info.profile_image')
            ->join('users', 'users.id = employee_of_month_certificates.user_id')
            ->join('user_info', 'user_info.user_id = employee_of_month_certificates.user_id', 'left')
            ->orderBy('employee_of_month_certificates.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        // Fetch Performance Overview Data (Top 5)
        $performanceModel = new \App\Models\PerformanceModel();
        $performanceData = $performanceModel->select('performance.*, users.username, user_info.profile_image')
            ->join('users', 'users.id = performance.user_id')
            ->join('user_info', 'user_info.user_id = performance.user_id', 'left')
            ->orderBy('performance.created_at', 'DESC')
            ->limit(5)
            ->findAll();

        // Fetch Upcoming Trainings (Top 5)
        $trainingModel = new \App\Models\TrainingModel();
        $upcomingTrainings = $trainingModel->select('training.*, users.username, user_info.profile_image')
            ->join('users', 'users.id = training.user_id')
            ->join('user_info', 'user_info.user_id = training.user_id', 'left')
            ->where('training.end_date >=', date('Y-m-d'))
            ->orderBy('training.start_date', 'ASC')
            ->limit(5)
            ->findAll();

        // Fetch Tasks (Top 5)
        $taskModel = new \App\Models\TaskModel();
        $taskQuery = $taskModel->select('task.*, users.username, user_info.profile_image')
            ->join('users', 'users.id = task.user_id')
            ->join('user_info', 'user_info.user_id = task.user_id', 'left')
            ->where('task.due_date >=', date('Y-m-d'));
        if ($role === 'branch_admin' && !empty($filterBranchId)) {
            $taskQuery->where('users.branch_id', (int)$filterBranchId);
        } elseif ($role === 'department_manager' && !empty($filterDepartmentId)) {
            $taskQuery->where('user_info.department_id', (int)$filterDepartmentId);
        } elseif ($role === 'employee') {
            $taskQuery->where('task.user_id', $user->sub);
        } elseif (!empty($filterBranchId)) {
            $taskQuery->where('users.branch_id', (int)$filterBranchId);
        }
        $tasksData = $taskQuery->orderBy('task.created_at', 'DESC')->limit(5)->findAll();

        // Fetch Recruitment & Hiring (Top 5 Jobs)
        $jobModel = new \App\Models\JobModel();
        $jobsData = $jobModel->where('status', 'open')
            ->groupStart()
                ->where('close_date >=', date('Y-m-d'))
                ->orWhere('close_date', null)
                ->orWhere('close_date', '')
                ->orWhere('close_date', '0000-00-00')
            ->groupEnd()
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        // Fetch Complaints (Top 5)
        $complaintModel = new \App\Models\ComplaintModel();
        $complaintQuery = $complaintModel->select('complaints.*, users.username, user_info.profile_image')
            ->join('users', 'users.id = complaints.user_id', 'left')
            ->join('user_info', 'user_info.user_id = complaints.user_id', 'left')
            ->where('complaints.status !=', 'resolved');
        if ($role === 'branch_admin' && !empty($filterBranchId)) {
            $complaintQuery->where('users.branch_id', (int)$filterBranchId);
        } elseif ($role === 'department_manager' && !empty($filterDepartmentId)) {
            $complaintQuery->where('user_info.department_id', (int)$filterDepartmentId);
        } elseif ($role === 'employee') {
            $complaintQuery->where('complaints.user_id', $user->sub);
        } elseif (!empty($filterBranchId)) {
            $complaintQuery->where('users.branch_id', (int)$filterBranchId);
        }
        $complaintsData = $complaintQuery->orderBy('complaints.created_at', 'DESC')->limit(5)->findAll();

        return view('dashboard/dashboard', [
            'role' => $role,
            'employees' => $employees,
            'userInfo' => $userInfo,
            'candidates' => $candidates ?? 0,
            'todayCheckinCheckoutHistory' => $todayCheckinCheckoutHistory,
            'todayHoursData' => $todayHoursData,
            'activeAnnouncements' => $activeAnnouncements,
            'employeeOfTheMonthData' => $eomData,
            'performanceOverviewData' => $performanceData,
            'upcomingTrainings' => $upcomingTrainings,
            'tasksData' => $tasksData,
            'jobsData' => $jobsData,
            'complaintsData' => $complaintsData
        ]);
    }

    // public function DashboardData()
    // {
    //     if (!$this->authService->check()) {
    //         return redirect()->to('/login');
    //     }

    //     $user = $this->authService->user(); // Get logged-in user
    //     $role = $user->role;
    //     $userId = $user->sub;
    //     $startOfWeek = date('Y-m-d', strtotime('monday this week'));
    //     $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
    //     $today = date('Y-m-d');
    //     $startOfMonth = date('Y-m-01'); // 1st of current month
    //     $endOfMonth = date('Y-m-t');    // Last day of current month
    //     $startOfYear = date('Y-01-01'); // 1st Jan this year
    //     $endOfYear = date('Y-m-d'); // today
    //     // Only admin and HR can see new employees this week
    //     if (in_array($role, ['admin', 'global_hr', 'hr'])) {
    //         $totalThisWeekEmployees = $this->userModel
    //             ->where('role', 'employee')
    //             ->where('DATE(created_at) >=', $startOfWeek)
    //             ->where('DATE(created_at) <=', $today)
    //             ->where('is_deleted', 0)
    //             ->countAllResults();
    //         $startOfMonth = date('Y-m-01'); // 1st of current month
    //         $endOfMonth = date('Y-m-t');    // Last day of current month
    //         $totalEmployeesThisMonth = $this->userModel
    //             ->where('role', 'employee')
    //             ->where('DATE(created_at) >=', $startOfMonth)
    //             ->where('DATE(created_at) <=', $endOfMonth)
    //             ->where('is_deleted', 0)
    //             ->countAllResults();
    //         $totalEmployeesThisYear = $this->userModel
    //             ->where('role', 'employee')
    //             ->where('YEAR(created_at)', date('Y')) // Filters based on the current year (e.g., 2025)
    //             ->where('is_deleted', 0)
    //             ->countAllResults();
    //     }

    //     $todayDate = date('Y-m-d');
    //     $totalLeavesToday = $this->leaveModel
    //         ->select('leaves.*, users.username, user_info.profile_image')
    //         ->join('users', 'users.id = leaves.user_id')
    //         ->join('user_info', 'user_info.user_id = users.id')
    //         ->where('start_date <=', $todayDate)
    //         ->where('end_date >=', $todayDate)
    //         ->where('leaves.status', 'approved') // ✅ Fully qualified
    //         ->findAll();
    //     $todayAttendance = $this->attendanceModel
    //         ->select('attendance.check_in_time, attendance.check_out_time, users.username, user_info.profile_image')
    //         ->join('users', 'users.id = attendance.user_id', 'inner')
    //         ->join('user_info', 'user_info.user_id = users.id', 'left')
    //         ->where('attendance.date', $todayDate)
    //         ->where('users.is_deleted', 0)
    //         ->groupBy('attendance.user_id')
    //         ->orderBy('attendance.check_in_time', 'ASC')
    //         ->findAll();
    //     // Leave count for all roles
    //     if (in_array($role, ['admin', 'global_hr', 'hr'])) {
    //         $totalLeavesThisWeek = $this->leaveModel
    //             ->where('start_date >=', $startOfWeek)
    //             ->where('start_date <=', $endOfWeek)
    //             ->countAllResults();
    //         $totalLeavesThisYear = $this->leaveModel
    //             ->where('YEAR(created_at)', date('Y')) // Filter by current year
    //             ->countAllResults();
    //         $attendanceCountThisWeek = $this->attendanceModel
    //             ->select('user_id')
    //             ->where('date >=', $startOfWeek)
    //             ->where('date <=', $endOfWeek)
    //             ->groupBy('user_id')
    //             ->countAllResults();
    //         $totalTasksThisWeek = $this->taskModel
    //             ->where('assigned_date >=', $startOfWeek)
    //             ->where('assigned_date <=', $endOfWeek)
    //             ->countAllResults();
    //         $totalLeaves = $this->leaveModel
    //             ->where('start_date >=', $startOfMonth)
    //             ->where('start_date <=', $endOfMonth)
    //             ->countAllResults();
    //         $attendanceCountThisMonth = $this->attendanceModel
    //             ->select('user_id')
    //             ->where('date >=', $startOfMonth)
    //             ->where('date <=', $endOfMonth)
    //             ->groupBy('user_id')
    //             ->countAllResults();
    //         // HR/Admin: count unique employees who marked attendance this year
    //         $attendanceCountThisYear = $this->attendanceModel
    //             ->select('user_id')
    //             ->where('YEAR(date)', date('Y'))
    //             ->groupBy('user_id')
    //             ->countAllResults();
    //         $totalTasksThisMonth = $this->taskModel
    //             ->where('assigned_date >=', $startOfMonth)
    //             ->where('assigned_date <=', $endOfMonth)
    //             ->countAllResults();
    //         $totalTasksThisYear = $this->taskModel
    //             ->where('assigned_date >=', $startOfYear)
    //             ->where('assigned_date <=', $endOfYear)
    //             ->countAllResults();
    //         $remoteEmployees = $this->userInfoModel->where('working_location', 'remote')->countAllResults();
    //         $onSiteEmployees = $this->userInfoModel->where('working_location', 'on-site')->countAllResults();
    //         $workingFormatTotal = $remoteEmployees + $onSiteEmployees;
    //         $remotePercentage = 0;
    //         $onSitePercentage = 0;
    //         if ($workingFormatTotal > 0) {
    //             $remotePercentage = $remoteEmployees / $workingFormatTotal;
    //             $onSitePercentage = 1 - $remotePercentage;
    //         }
    //     } else {
    //         $employeeId = $user->sub; // Get the logged-in employee's ID
    //         $startOfYear = date('Y-01-01'); // 1st January this year
    //         $todayDate = date('Y-m-d');  // Define todayDate for employee
    //         $totalLeavesThisWeek = $this->leaveModel
    //             ->where('user_id', $userId)
    //             ->where('start_date >=', $startOfWeek)
    //             ->where('start_date <=', $endOfWeek)
    //             ->countAllResults();
    //         // Total leaves this year
    //         $totalLeavesThisYear = $this->leaveModel
    //             ->where('user_id', $employeeId) // Only logged-in employee's leaves
    //             ->where('YEAR(created_at)', date('Y')) // start_date is inside current year
    //             ->countAllResults();
    //         $todayDate = date('Y-m-d');
    //         $totalLeavesToday = $this->leaveModel
    //             ->select('leaves.*, users.username, user_info.profile_image')
    //             ->join('users', 'users.id = leaves.user_id')
    //             ->join('user_info', 'user_info.user_id = users.id')
    //             ->where('start_date <=', $todayDate)
    //             ->where('end_date >=', $todayDate)
    //             ->where('leaves.status', 'approved') // ✅ Fully qualified
    //             ->findAll();
    //         $todayAttendance = $this->attendanceModel
    //                 ->select('attendance.check_in_time, users.username, user_info.profile_image')
    //                 ->join('users', 'users.id = attendance.user_id', 'inner')
    //                 ->join('user_info', 'user_info.user_id = users.id', 'left')
    //                 ->where('attendance.date', $todayDate)
    //                 ->where('users.is_deleted', 0)
    //                 ->groupBy('attendance.user_id')
    //                 ->orderBy('attendance.check_in_time', 'ASC')
    //                 ->findAll();
    //         $attendanceCountThisWeek = $this->attendanceModel
    //             ->select('user_id')
    //             ->where('user_id', $employeeId)
    //             ->where('date >=', $startOfWeek)
    //             ->where('date <=', $endOfWeek)
    //             ->groupBy('user_id')
    //             ->countAllResults();
    //         $totalTasksThisWeek = $this->taskModel->where('user_id', $employeeId)
    //             ->where('assigned_date >=', $startOfWeek)
    //             ->where('assigned_date <=', $endOfWeek)
    //             ->countAllResults();

    //         $totalLeaves = $this->leaveModel
    //             ->where('user_id', $employeeId)
    //             ->where('start_date >=', $startOfMonth)
    //             ->where('start_date <=', $endOfMonth)
    //             ->countAllResults();

    //         $attendanceCountThisMonth = $this->attendanceModel
    //             ->where('user_id', $employeeId)
    //             ->where('date >=', $startOfMonth)
    //             ->where('date <=', $endOfMonth)
    //             ->groupBy('user_id')
    //             ->countAllResults();
    //         $attendanceCountThisYear = $this->attendanceModel
    //             ->where('user_id', $employeeId)
    //             ->where('YEAR(date)', date('Y')) // Filter by current year
    //             ->countAllResults();
    //         $totalTasksThisMonth = $this->taskModel
    //             ->where('user_id', $employeeId)
    //             ->where('assigned_date >=', $startOfMonth)
    //             ->where('assigned_date <=', $endOfMonth)
    //             ->countAllResults();
    //         $totalTasksThisYear = $this->taskModel
    //             ->where('user_id', $employeeId)
    //             ->where('assigned_date >=', $startOfYear)
    //             ->where('assigned_date <=', $endOfYear)
    //             ->countAllResults();
    //     }

    //     if ($role == 'admin' || $role == 'hr') {
    //         $departmentData = $this->userInfoModel
    //             ->select("department.department_name, COUNT(user_info.id) as employee_count")
    //             ->join('department', 'department.id = user_info.department_id', 'left')
    //             ->join('users', 'users.id = user_info.user_id', 'inner')
    //             ->where('users.is_deleted', 0)
    //             ->where('department.department_name IS NOT NULL') // Remove unassigned
    //             ->groupBy('department.department_name')
    //             ->orderBy('department.id', 'DESC') // Sort by latest departments
    //             ->limit(4) // Get only latest 6 departments
    //             ->findAll();
    //     } else {

    //         $departmentData = $this->userInfoModel
    //             ->select("department.department_name, COUNT(user_info.id) as employee_count")
    //             ->join('department', 'department.id = user_info.department_id', 'left')
    //             ->join('users', 'users.id = user_info.user_id', 'inner')
    //             ->where('users.is_deleted', 0)
    //             ->where('department.department_name IS NOT NULL') // Remove unassigned
    //             ->where('user_info.user_id', $user->sub)
    //             ->groupBy('department.department_name')
    //             ->orderBy('department.id', 'DESC') // Sort by latest departments
    //             ->limit(4) // Get only latest 6 departments
    //             ->findAll();
    //     }
    //     // Determine if there is any data available
    //     $hasData = !empty($departmentData);
    //     // Prepare data for JavaScript
    //     $departmentLabels = [];
    //     $employeeCounts = [];
    //     foreach ($departmentData as $data) {
    //         $departmentLabels[] = $data['department_name'];
    //         $employeeCounts[] = (int) $data['employee_count'];
    //     }
    //     // Fetch birthdays for the current week (Monday-Sunday)
    //     $weekDates = [];
    //     for ($i = 0; $i < 7; $i++) {
    //         $weekDates[] = date('m-d', strtotime("monday this week +$i days"));
    //     }

    //     $birthdayUsers = $this->userInfoModel->select('user_info.*')
    //                 ->join('users', 'users.id = user_info.user_id', 'inner')
    //                 ->where('users.is_deleted', 0)
    //                 ->whereIn('DATE_FORMAT(user_info.date_of_birth, "%m-%d")', $weekDates)
    //                 ->findAll();

    //     $currentMonth = date('m');
    //     $currentYear = date('Y');
    //     if ($role == 'admin' || $role == 'hr') {
    //         $employees = $this->userInfoModel
    //             ->select('user_info.*, designation.designation_name, department.department_name')
    //             ->join('designation', 'designation.id = user_info.designation_id', 'left')
    //             ->join('department', 'department.id = user_info.department_id', 'left')
    //             ->join('users', 'users.id = user_info.user_id', 'inner')
    //             ->where('users.is_deleted', 0)
    //             ->where('user_info.role', 'employee')
    //             ->where('MONTH(user_info.joining_date)', $currentMonth)
    //             ->where('YEAR(user_info.joining_date)', $currentYear)
    //             ->orderBy('user_info.joining_date', 'DESC')
    //             ->limit(5)
    //             ->findAll();
    //     } else {
    //         $employees = $this->userInfoModel
    //             ->select('user_info.*, designation.designation_name, department.department_name')
    //             ->join('designation', 'designation.id = user_info.designation_id', 'left')
    //             ->join('department', 'department.id = user_info.department_id', 'left')
    //             ->join('users', 'users.id = user_info.user_id', 'inner')
    //             ->where('users.is_deleted', 0)
    //             ->where('user_info.user_id', $user->sub)
    //             ->where('user_info.role', 'employee')
    //             ->where('MONTH(user_info.joining_date)', $currentMonth)
    //             ->where('YEAR(user_info.joining_date)', $currentYear)
    //             ->orderBy('user_info.joining_date', 'DESC')
    //             ->limit(5)
    //             ->findAll();
    //     }
    //     // Fetch the count of completed and scheduled interviews
    //     if ($role == 'admin' || $role == 'hr') {
    //         $completedInterviews = $this->interviewModel->where('status', 'completed')->countAllResults();
    //         $scheduledInterviews = $this->interviewModel->where('status', 'scheduled')->countAllResults();
    //         // Total interviews (prevent division by zero)
    //         $totalInterviews = $completedInterviews + $scheduledInterviews;
    //     } else {
    //         $completedInterviews = 0;
    //         $scheduledInterviews = 0;
    //         $totalInterviews = 0;
    //     }

    //     if ($role == 'admin' || $role == 'hr') {
    //         $candidates = $this->candidateModel
    //             ->select('candidate.candidate_name, candidate.email, candidate.phone_number, candidate.status,jobs.job_title')
    //             ->join('jobs', 'jobs.id = candidate.job_id', 'left')
    //             ->join('onboarding', 'onboarding.candidate_id = candidate.id', 'left') // Left join to include candidates without onboarding records
    //             ->where('(onboarding.onboarding_status IS NULL OR onboarding.onboarding_status != "completed")') // Exclude completed onboarding
    //             ->orderBy('candidate.created_at', 'DESC')
    //             ->findAll();
    //     } else {
    //         $candidates = $this->candidateModel
    //             ->select('candidate.candidate_name,candidate.email,candidate.phone_number,candidate.status,jobs.job_title')
    //             ->join('jobs', 'jobs.id = candidate.job_id', 'left')
    //             ->join('onboarding', 'onboarding.candidate_id = candidate.id', 'left') // Left join to include candidates without onboarding records
    //             ->where('(onboarding.onboarding_status IS NULL OR onboarding.onboarding_status != "completed")') // Exclude completed onboarding
    //             ->orderBy('candidate.created_at', 'DESC')
    //             ->findAll();
    //     }
    //     // Check if data exists
    //     $hasInterviewData = ($totalInterviews > 0);
    //     return $this->response->setJSON([
    //         'totalThisWeekEmployees' => $totalThisWeekEmployees ?? 0,
    //         'totalLeavesThisWeek' => $totalLeavesThisWeek ?? 0,
    //         'attendanceCountThisWeek' => $attendanceCountThisWeek ?? 0,
    //         'totalTasksThisWeek' => $totalTasksThisWeek ?? 0,
    //         'totalEmployeesThisMonth' => $totalEmployeesThisMonth ?? 0,
    //         'totalLeaves' => $totalLeaves ?? 0,
    //         'attendanceCountThisMonth' => $attendanceCountThisMonth ?? 0,
    //         'totalTasksThisMonth' => $totalTasksThisMonth ?? 0,
    //         'totalEmployeesThisYear' => $totalEmployeesThisYear ?? 0,
    //         'totalLeavesThisYear' => $totalLeavesThisYear ?? 0,
    //         'totalLeavesToday' => !empty($totalLeavesToday) ? $totalLeavesToday : [],
    //         'todayAttendance' => !empty($todayAttendance) ? $todayAttendance : [],
    //         'attendanceCountThisYear' => $attendanceCountThisYear ?? 0,
    //         'totalTasksThisYear' => $totalTasksThisYear ?? 0,
    //         'departmentLabels' => $departmentLabels,
    //         'employeeCounts' => $employeeCounts, // ✅ add this line
    //         'workingFormatTotal' => $workingFormatTotal ?? 0,
    //         'remotePercentage' => $remotePercentage ?? 0,
    //         'onSitePercentage' => $onSitePercentage ?? 0,
    //         'birthdayUsers' => !empty($birthdayUsers) ? $birthdayUsers : [],
    //         'employees' => $employees,
    //         'completedInterviews' => $completedInterviews,
    //         'scheduledInterviews' => $scheduledInterviews,
    //         'hasInterviewData' => $hasInterviewData,
    //         'totalInterviews' => $totalInterviews,
    //         'candidates' => $candidates ?? 0,
    //         'latestComplaints' => $this->getLatestComplaints($role, $userId),
    //     ]);
    // }


    public function DashboardData()
    {
        if (!$this->authService->check()) {
            return redirect()->to('/login');
        }

        $user = $this->authService->user(); // Get logged-in user
        $role = $user->role;
        $userId = $user->sub;
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
        $today = date('Y-m-d');
        $startOfMonth = date('Y-m-01'); // 1st of current month
        $endOfMonth = date('Y-m-t');    // Last day of current month
        $startOfYear = date('Y-01-01'); // 1st Jan this year
        $endOfYear = date('Y-m-d'); // today

        // Determine branch and department filters
        $filterBranchId = $this->authService->getBranchId();
        if ($role === 'branch_admin' && empty($filterBranchId)) {
            $uRow = $this->userModel->find($userId);
            $filterBranchId = $uRow['branch_id'] ?? null;
        }

        $filterDepartmentId = null;
        if ($role === 'department_manager') {
            $uInfo = $this->userInfoModel->where('user_id', $userId)->first();
            $uRow = $this->userModel->find($userId);
            $filterDepartmentId = $uInfo['department_id'] ?? $uRow['department_id'] ?? null;
            $filterBranchId = $uRow['branch_id'] ?? null;
        }

        $branchFilterSql = "";
        if (!empty($filterBranchId)) {
            $branchFilterSql = " AND users.branch_id = " . (int)$filterBranchId . " ";
        }
        $deptFilterSql = "";
        if (!empty($filterDepartmentId)) {
            $deptFilterSql = " AND (user_info.department_id = " . (int)$filterDepartmentId . " OR users.department_id = " . (int)$filterDepartmentId . ") ";
        }

        if ($role === 'branch_admin') {
            $staffRoles = ['employee', 'department_manager', 'branch_admin'];
        } elseif ($role === 'department_manager') {
            $staffRoles = ['employee', 'department_manager'];
        } elseif (in_array($role, ['admin', 'global_hr', 'hr'])) {
            $staffRoles = ['employee', 'hr', 'global_hr', 'branch_admin', 'department_manager'];
        } else {
            $staffRoles = ['employee'];
        }
        $rolesList = "'" . implode("','", $staffRoles) . "'";

        $db = \Config\Database::connect();
        $todayDate = date('Y-m-d');

        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            // Count only active (non-inactive, non-resigned) staff
            $activeEmpSQL = "SELECT COUNT(users.id) as cnt
                             FROM users
                             LEFT JOIN user_info ON user_info.user_id = users.id
                             WHERE users.role IN ({$rolesList})
                                AND users.is_deleted = 0
                                {$branchFilterSql}
                                {$deptFilterSql}
                                AND (
                                    user_info.status IS NULL
                                    OR (LOWER(user_info.status) NOT IN ('inactive', 'resigned'))
                                )
                                AND (user_info.last_working_day IS NULL OR user_info.last_working_day >= CURDATE())";
            $activeEmpResult = $db->query($activeEmpSQL)->getRow();
            $activeEmpCount  = (int)($activeEmpResult->cnt ?? 0);

            $totalThisWeekEmployees  = $activeEmpCount;
            $totalEmployeesThisMonth = $activeEmpCount;
            $totalEmployeesThisYear  = $activeEmpCount;
        } else {
            $totalThisWeekEmployees  = 0;
            $totalEmployeesThisMonth = 0;
            $totalEmployeesThisYear  = 0;
        }

        // 1. Fetch active employees (excluding admins, deleted, inactive, or resigned past last working day)
        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            $activeEmpSql = "SELECT users.id, users.username, user_info.profile_image
                             FROM users
                             LEFT JOIN user_info ON user_info.user_id = users.id
                             WHERE users.role IN ({$rolesList})
                               AND users.is_deleted = 0
                               {$branchFilterSql}
                               {$deptFilterSql}
                               AND (
                                   user_info.status IS NULL
                                   OR (LOWER(user_info.status) NOT IN ('inactive', 'resigned'))
                               )
                               AND (user_info.last_working_day IS NULL OR user_info.last_working_day >= '{$todayDate}')
                             ORDER BY users.username ASC";
            $activeEmployees = $db->query($activeEmpSql)->getResultArray();

            // 2. Fetch approved leaves for today
            $leaveSql = "SELECT leaves.*, users.username, user_info.profile_image
                         FROM leaves
                         JOIN users ON users.id = leaves.user_id
                         JOIN user_info ON user_info.user_id = users.id
                         WHERE leaves.start_date <= '{$todayDate}'
                           AND leaves.end_date >= '{$todayDate}'
                           AND leaves.status = 'approved'
                           AND users.role IN ({$rolesList})
                           AND users.is_deleted = 0
                           {$branchFilterSql}
                           {$deptFilterSql}
                           AND (user_info.status IS NULL OR LOWER(user_info.status) NOT IN ('inactive', 'resigned'))
                           AND (user_info.last_working_day IS NULL OR user_info.last_working_day >= '{$todayDate}')
                         ORDER BY users.username ASC";
            $approvedLeavesToday = $db->query($leaveSql)->getResultArray();
        } else {
            $activeEmployees = [];
            $approvedLeavesToday = [];
        }

        $attendanceQuery = $this->attendanceModel
            ->select('attendance.id, attendance.user_id, attendance.check_in_time, attendance.check_out_time, users.username, user_info.profile_image, user_info.working_location')
            ->join('users', 'users.id = attendance.user_id', 'inner')
            ->join('user_info', 'user_info.user_id = users.id', 'left')
            ->where('attendance.date', $todayDate)
            ->where('users.is_deleted', 0);

        if ($role === 'branch_admin') {
            if (!empty($filterBranchId)) {
                $attendanceQuery->where('users.branch_id', (int)$filterBranchId);
            }
            $attendanceQuery->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
        } elseif ($role === 'department_manager') {
            if (!empty($filterDepartmentId)) {
                $attendanceQuery->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if (!empty($filterBranchId)) {
                $attendanceQuery->where('users.branch_id', (int)$filterBranchId);
            }
            $attendanceQuery->whereIn('users.role', ['employee', 'department_manager']);
        } elseif (in_array($role, ['admin', 'global_hr', 'hr'])) {
            if (!empty($filterBranchId)) {
                $attendanceQuery->where('users.branch_id', (int)$filterBranchId);
            }
            $attendanceQuery->whereIn('users.role', ['employee', 'hr', 'branch_admin', 'department_manager']);
        } else {
            $attendanceQuery->where('attendance.user_id', $userId);
        }

        $todayAttendanceRaw = $attendanceQuery->orderBy('attendance.id', 'DESC')->findAll();

        // ── Group all records per user, accumulate completed sessions ──
        $todayAttendance = [];
        $byUser = [];
        foreach ($todayAttendanceRaw as $att) {
            $byUser[$att['user_id']][] = $att;
        }
        foreach ($byUser as $uid => $records) {
            usort($records, function ($a, $b) {
                return strcmp($a['check_in_time'], $b['check_in_time']);
            });

            $completedSeconds = 0;
            $activeRecord = null; // latest record that has no checkout

            foreach ($records as $rec) {
                if ($rec['check_out_time']) {
                    $parts = explode(':', $rec['check_out_time'] ? ($rec['work_hours'] ?? '00:00:00') : '00:00:00');
                    if (count($parts) === 3) {
                        $completedSeconds += ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2];
                    }
                } else {
                    $activeRecord = $rec;
                }
            }

            $firstRecord = $records[0];
            $displayRecord = $activeRecord ?? $firstRecord;

            $todayAttendance[] = [
                'id'               => $displayRecord['id'],
                'user_id'          => $displayRecord['user_id'],
                'check_in_time'    => $firstRecord['check_in_time'],
                'check_out_time'   => $displayRecord['check_out_time'],
                'completed_seconds'=> $completedSeconds,
                'username'         => $displayRecord['username'],
                'profile_image'    => $displayRecord['profile_image'],
                'working_location' => $displayRecord['working_location'],
            ];
        }

        // Sort by earliest check-in time
        usort($todayAttendance, function ($a, $b) {
            return strcmp($a['check_in_time'], $b['check_in_time']);
        });

        // ── Build Today's Absent Or Leave list ───────────────────────────────
        $checkedInUserIds = array_column($todayAttendance, 'user_id');

        $totalLeavesToday = [];
        $leaveUserIds = [];

        // 1. Employees on approved leave
        foreach ($approvedLeavesToday as $leave) {
            if (in_array($leave['user_id'], $checkedInUserIds)) {
                continue;
            }
            $leaveUserIds[$leave['user_id']] = true;
            $totalLeavesToday[] = [
                'id'            => $leave['id'],
                'user_id'       => $leave['user_id'],
                'username'      => $leave['username'],
                'profile_image' => $leave['profile_image'],
                'start_date'    => $leave['start_date'],
                'end_date'      => $leave['end_date'],
                'reason'        => $leave['reason'] ?? '',
                'type'          => 'leave',
                'status_text'   => 'On Leave',
            ];
        }

        // 2. Active employees who neither checked in nor have an approved leave today (Absent)
        foreach ($activeEmployees as $emp) {
            $empId = $emp['id'];
            if (in_array($empId, $checkedInUserIds) || isset($leaveUserIds[$empId])) {
                continue;
            }
            $totalLeavesToday[] = [
                'id'            => null,
                'user_id'       => $empId,
                'username'      => $emp['username'],
                'profile_image' => $emp['profile_image'],
                'start_date'    => $todayDate,
                'end_date'      => $todayDate,
                'reason'        => 'Absent',
                'type'          => 'absent',
                'status_text'   => 'Absent',
            ];
        }
        // ────────────────────────────────────────────────────────────────────

        // KPI counts for Management vs Employee
        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            // Leaves This Week
            $leaveQWeek = $this->leaveModel
                ->join('users', 'users.id = leaves.user_id')
                ->where('users.is_deleted', 0)
                ->where('leaves.status', 'approved')
                ->where('((leaves.start_date >= \'' . $startOfWeek . '\' AND leaves.start_date <= \'' . $endOfWeek . '\') OR (leaves.end_date >= \'' . $startOfWeek . '\' AND leaves.end_date <= \'' . $endOfWeek . '\') OR (leaves.start_date <= \'' . $startOfWeek . '\' AND leaves.end_date >= \'' . $endOfWeek . '\'))');
            if (!empty($filterBranchId)) $leaveQWeek->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $leaveQWeek->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $leaveQWeek->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
            } elseif ($role === 'department_manager') {
                $leaveQWeek->where('users.role', 'employee');
            }
            $totalLeavesThisWeek = $leaveQWeek->countAllResults();

            // Leaves This Year
            $leaveQYear = $this->leaveModel
                ->join('users', 'users.id = leaves.user_id')
                ->where('users.is_deleted', 0)
                ->where('leaves.status', 'approved')
                ->where('YEAR(leaves.start_date)', date('Y'));
            if (!empty($filterBranchId)) $leaveQYear->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $leaveQYear->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $leaveQYear->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
            } elseif ($role === 'department_manager') {
                $leaveQYear->where('users.role', 'employee');
            }
            $totalLeavesThisYear = $leaveQYear->countAllResults();

            // Total Leaves This Month
            $leaveQMonth = $this->leaveModel
                ->join('users', 'users.id = leaves.user_id')
                ->where('users.is_deleted', 0)
                ->where('leaves.status', 'approved')
                ->where('((leaves.start_date >= \'' . $startOfMonth . '\' AND leaves.start_date <= \'' . $endOfMonth . '\') OR (leaves.end_date >= \'' . $startOfMonth . '\' AND leaves.end_date <= \'' . $endOfMonth . '\') OR (leaves.start_date <= \'' . $startOfMonth . '\' AND leaves.end_date >= \'' . $endOfMonth . '\'))');
            if (!empty($filterBranchId)) $leaveQMonth->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $leaveQMonth->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $leaveQMonth->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
            } elseif ($role === 'department_manager') {
                $leaveQMonth->where('users.role', 'employee');
            }
            $totalLeaves = $leaveQMonth->countAllResults();

            // Attendance This Week
            $attQWeek = $this->attendanceModel
                ->select('COUNT(DISTINCT attendance.date, attendance.user_id) as cnt', false)
                ->join('users', 'users.id = attendance.user_id')
                ->where('users.is_deleted', 0)
                ->where('attendance.date >=', $startOfWeek)
                ->where('attendance.date <=', $endOfWeek);
            if (!empty($filterBranchId)) $attQWeek->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $attQWeek->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $attQWeek->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
            } elseif ($role === 'department_manager') {
                $attQWeek->whereIn('users.role', ['employee', 'department_manager']);
            }
            $attRowWeek = $attQWeek->get()->getRow();
            $attendanceCountThisWeek = (int)($attRowWeek->cnt ?? 0);

            // Attendance This Month
            $attQMonth = $this->attendanceModel
                ->select('COUNT(DISTINCT attendance.date, attendance.user_id) as cnt', false)
                ->join('users', 'users.id = attendance.user_id')
                ->where('users.is_deleted', 0)
                ->where('attendance.date >=', $startOfMonth)
                ->where('attendance.date <=', $endOfMonth);
            if (!empty($filterBranchId)) $attQMonth->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $attQMonth->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $attQMonth->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
            } elseif ($role === 'department_manager') {
                $attQMonth->whereIn('users.role', ['employee', 'department_manager']);
            }
            $attRowMonth = $attQMonth->get()->getRow();
            $attendanceCountThisMonth = (int)($attRowMonth->cnt ?? 0);

            // Attendance This Year
            $attQYear = $this->attendanceModel
                ->select('COUNT(DISTINCT attendance.date, attendance.user_id) as cnt', false)
                ->join('users', 'users.id = attendance.user_id')
                ->where('users.is_deleted', 0)
                ->where('YEAR(attendance.date)', date('Y'));
            if (!empty($filterBranchId)) $attQYear->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $attQYear->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $attQYear->whereIn('users.role', ['employee', 'department_manager', 'branch_admin']);
            } elseif ($role === 'department_manager') {
                $attQYear->whereIn('users.role', ['employee', 'department_manager']);
            }
            $attRowYear = $attQYear->get()->getRow();
            $attendanceCountThisYear = (int)($attRowYear->cnt ?? 0);

            // Tasks This Week
            $taskQWeek = $this->taskModel
                ->join('users', 'users.id = task.user_id')
                ->where('users.is_deleted', 0)
                ->where('task.assigned_date >=', $startOfWeek)
                ->where('task.assigned_date <=', $endOfWeek);
            if (!empty($filterBranchId)) $taskQWeek->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $taskQWeek->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $taskQWeek->whereIn('users.role', ['employee', 'department_manager']);
            } elseif ($role === 'department_manager') {
                $taskQWeek->where('users.role', 'employee');
            }
            $totalTasksThisWeek = $taskQWeek->countAllResults();

            // Tasks This Month
            $taskQMonth = $this->taskModel
                ->join('users', 'users.id = task.user_id')
                ->where('users.is_deleted', 0)
                ->where('task.assigned_date >=', $startOfMonth)
                ->where('task.assigned_date <=', $endOfMonth);
            if (!empty($filterBranchId)) $taskQMonth->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $taskQMonth->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $taskQMonth->whereIn('users.role', ['employee', 'department_manager']);
            } elseif ($role === 'department_manager') {
                $taskQMonth->where('users.role', 'employee');
            }
            $totalTasksThisMonth = $taskQMonth->countAllResults();

            // Tasks This Year
            $taskQYear = $this->taskModel
                ->join('users', 'users.id = task.user_id')
                ->where('users.is_deleted', 0)
                ->where('task.assigned_date >=', $startOfYear)
                ->where('task.assigned_date <=', $endOfYear);
            if (!empty($filterBranchId)) $taskQYear->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) {
                $taskQYear->join('user_info', 'user_info.user_id = users.id', 'left')->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $taskQYear->whereIn('users.role', ['employee', 'department_manager']);
            } elseif ($role === 'department_manager') {
                $taskQYear->where('users.role', 'employee');
            }
            $totalTasksThisYear = $taskQYear->countAllResults();

            // Working location breakdown
            $remoteQ = $this->userInfoModel->join('users', 'users.id = user_info.user_id')
                ->where('users.is_deleted', 0)->where('user_info.working_location', 'remote');
            if (!empty($filterBranchId)) $remoteQ->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) $remoteQ->where('user_info.department_id', (int)$filterDepartmentId);
            if ($role === 'branch_admin') $remoteQ->whereIn('users.role', ['employee', 'department_manager']);
            elseif ($role === 'department_manager') $remoteQ->where('users.role', 'employee');
            $remoteEmployees = $remoteQ->countAllResults();

            $onSiteQ = $this->userInfoModel->join('users', 'users.id = user_info.user_id')
                ->where('users.is_deleted', 0)->where('user_info.working_location', 'on-site');
            if (!empty($filterBranchId)) $onSiteQ->where('users.branch_id', (int)$filterBranchId);
            if (!empty($filterDepartmentId)) $onSiteQ->where('user_info.department_id', (int)$filterDepartmentId);
            if ($role === 'branch_admin') $onSiteQ->whereIn('users.role', ['employee', 'department_manager']);
            elseif ($role === 'department_manager') $onSiteQ->where('users.role', 'employee');
            $onSiteEmployees = $onSiteQ->countAllResults();

            $workingFormatTotal = $remoteEmployees + $onSiteEmployees;
            $remotePercentage = $workingFormatTotal > 0 ? ($remoteEmployees / $workingFormatTotal) : 0;
            $onSitePercentage = $workingFormatTotal > 0 ? (1 - $remotePercentage) : 0;
        } else {
            // Employee personal block
            $employeeId = $user->sub;
            $startOfYear = date('Y-01-01');
            $todayDate = date('Y-m-d');
            $totalLeavesThisWeek = $this->leaveModel
                ->where('user_id', $employeeId)
                ->where('status', 'approved')
                ->where('((start_date >= \'' . $startOfWeek . '\' AND start_date <= \'' . $endOfWeek . '\') OR (end_date >= \'' . $startOfWeek . '\' AND end_date <= \'' . $endOfWeek . '\') OR (start_date <= \'' . $startOfWeek . '\' AND end_date >= \'' . $endOfWeek . '\'))')
                ->countAllResults();
            $totalLeavesThisYear = $this->leaveModel
                ->where('user_id', $employeeId)
                ->where('status', 'approved')
                ->where('YEAR(start_date)', date('Y'))
                ->countAllResults();

            $attRowEmpWeek = $this->attendanceModel
                ->select('COUNT(DISTINCT date) as cnt', false)
                ->where('user_id', $employeeId)
                ->where('date >=', $startOfWeek)
                ->where('date <=', $endOfWeek)
                ->get()->getRow();
            $attendanceCountThisWeek = (int)($attRowEmpWeek->cnt ?? 0);
            $totalTasksThisWeek = $this->taskModel->where('user_id', $employeeId)
                ->where('assigned_date >=', $startOfWeek)
                ->where('assigned_date <=', $endOfWeek)
                ->countAllResults();

            $totalLeaves = $this->leaveModel
                ->where('user_id', $employeeId)
                ->where('status', 'approved')
                ->where('((start_date >= \'' . $startOfMonth . '\' AND start_date <= \'' . $endOfMonth . '\') OR (end_date >= \'' . $startOfMonth . '\' AND end_date <= \'' . $endOfMonth . '\') OR (start_date <= \'' . $startOfMonth . '\' AND end_date >= \'' . $endOfMonth . '\'))')
                ->countAllResults();

            $attRowEmpMonth = $this->attendanceModel
                ->select('COUNT(DISTINCT date) as cnt', false)
                ->where('user_id', $employeeId)
                ->where('date >=', $startOfMonth)
                ->where('date <=', $endOfMonth)
                ->get()->getRow();
            $attendanceCountThisMonth = (int)($attRowEmpMonth->cnt ?? 0);
            $attRowEmpYear = $this->attendanceModel
                ->select('COUNT(DISTINCT date) as cnt', false)
                ->where('user_id', $employeeId)
                ->where('YEAR(date)', date('Y'))
                ->get()->getRow();
            $attendanceCountThisYear = (int)($attRowEmpYear->cnt ?? 0);
            $totalTasksThisMonth = $this->taskModel
                ->where('user_id', $employeeId)
                ->where('assigned_date >=', $startOfMonth)
                ->where('assigned_date <=', $endOfMonth)
                ->countAllResults();
            $totalTasksThisYear = $this->taskModel
                ->where('user_id', $employeeId)
                ->where('assigned_date >=', $startOfYear)
                ->where('assigned_date <=', $endOfYear)
                ->countAllResults();
        }

        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            $deptQuery = $this->userInfoModel
                ->select("department.department_name, COUNT(user_info.id) as employee_count")
                ->join('department', 'department.id = user_info.department_id', 'left')
                ->join('users', 'users.id = user_info.user_id', 'inner')
                ->where('users.is_deleted', 0)
                ->where('department.department_name IS NOT NULL')
                ->where("(LOWER(user_info.status) NOT IN ('inactive', 'resigned') OR user_info.status IS NULL)");
            if (!empty($filterBranchId)) {
                $deptQuery->where('users.branch_id', (int)$filterBranchId);
            }
            if (!empty($filterDepartmentId)) {
                $deptQuery->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if ($role === 'branch_admin') {
                $deptQuery->whereIn('users.role', ['employee', 'department_manager']);
            } elseif ($role === 'department_manager') {
                $deptQuery->where('users.role', 'employee');
            }
            $departmentData = $deptQuery->groupBy('department.department_name')
                ->orderBy('department.id', 'DESC')
                ->limit(4)
                ->findAll();
        } else {
            $departmentData = $this->userInfoModel
                ->select("department.department_name, COUNT(user_info.id) as employee_count")
                ->join('department', 'department.id = user_info.department_id', 'left')
                ->join('users', 'users.id = user_info.user_id', 'inner')
                ->where('users.is_deleted', 0)
                ->where('department.department_name IS NOT NULL')
                ->where('user_info.user_id', $user->sub)
                ->groupBy('department.department_name')
                ->orderBy('department.id', 'DESC')
                ->limit(4)
                ->findAll();
        }

        $hasData = !empty($departmentData);
        $departmentLabels = [];
        $employeeCounts = [];
        foreach ($departmentData as $data) {
            $departmentLabels[] = $data['department_name'];
            $employeeCounts[] = (int) $data['employee_count'];
        }

        // Fetch birthdays for the current week (Monday-Sunday)
        $weekDates = [];
        for ($i = 0; $i < 7; $i++) {
            $weekDates[] = date('m-d', strtotime("monday this week +$i days"));
        }

        $birthdayQuery = $this->userInfoModel->select('user_info.*')
            ->join('users', 'users.id = user_info.user_id', 'inner')
            ->where('users.is_deleted', 0)
            ->where("(LOWER(user_info.status) NOT IN ('inactive', 'resigned') OR user_info.status IS NULL)")
            ->whereIn('DATE_FORMAT(user_info.date_of_birth, "%m-%d")', $weekDates);

        if ($role === 'branch_admin' && !empty($filterBranchId)) {
            $birthdayQuery->where('users.branch_id', (int)$filterBranchId)
                          ->whereIn('users.role', ['employee', 'department_manager']);
        } elseif ($role === 'department_manager') {
            if (!empty($filterDepartmentId)) {
                $birthdayQuery->where('user_info.department_id', (int)$filterDepartmentId);
            }
            if (!empty($filterBranchId)) {
                $birthdayQuery->where('users.branch_id', (int)$filterBranchId);
            }
            $birthdayQuery->where('users.role', 'employee');
        } elseif (!empty($filterBranchId)) {
            $birthdayQuery->where('users.branch_id', (int)$filterBranchId);
        }
        $birthdayUsers = $birthdayQuery->findAll();

        $currentMonth = date('m');
        $currentYear = date('Y');
        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            $empQ = $this->userInfoModel
                ->select('user_info.*, designation.designation_name, department.department_name')
                ->join('designation', 'designation.id = user_info.designation_id', 'left')
                ->join('department', 'department.id = user_info.department_id', 'left')
                ->join('users', 'users.id = user_info.user_id', 'inner')
                ->where('users.is_deleted', 0)
                ->where('MONTH(user_info.joining_date)', $currentMonth)
                ->where('YEAR(user_info.joining_date)', $currentYear);

            if ($role === 'branch_admin' && !empty($filterBranchId)) {
                $empQ->where('users.branch_id', (int)$filterBranchId)
                     ->whereIn('users.role', ['employee', 'department_manager']);
            } elseif ($role === 'department_manager') {
                if (!empty($filterDepartmentId)) {
                    $empQ->where('user_info.department_id', (int)$filterDepartmentId);
                }
                $empQ->where('users.role', 'employee');
            } elseif (in_array($role, ['admin', 'global_hr', 'hr'])) {
                if (!empty($filterBranchId)) {
                    $empQ->where('users.branch_id', (int)$filterBranchId);
                }
                $empQ->whereIn('users.role', ['employee', 'hr', 'branch_admin', 'department_manager']);
            }
            $employees = $empQ->orderBy('user_info.joining_date', 'DESC')
                ->limit(5)
                ->findAll();
        } else {
            $employees = $this->userInfoModel
                ->select('user_info.*, designation.designation_name, department.department_name')
                ->join('designation', 'designation.id = user_info.designation_id', 'left')
                ->join('department', 'department.id = user_info.department_id', 'left')
                ->join('users', 'users.id = user_info.user_id', 'inner')
                ->where('users.is_deleted', 0)
                ->where('user_info.user_id', $user->sub)
                ->where('MONTH(user_info.joining_date)', $currentMonth)
                ->where('YEAR(user_info.joining_date)', $currentYear)
                ->orderBy('user_info.joining_date', 'DESC')
                ->limit(5)
                ->findAll();
        }

        // Fetch the count of completed and scheduled interviews
        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin'])) {
            $completedInterviews = $this->interviewModel->where('status', 'completed')->countAllResults();
            $scheduledInterviews = $this->interviewModel->where('status', 'scheduled')->countAllResults();
            $totalInterviews = $completedInterviews + $scheduledInterviews;
        } else {
            $completedInterviews = 0;
            $scheduledInterviews = 0;
            $totalInterviews = 0;
        }

        if (in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            $candidates = $this->candidateModel
                ->select('candidate.candidate_name, candidate.email, candidate.phone_number, candidate.status,jobs.job_title')
                ->join('jobs', 'jobs.id = candidate.job_id', 'left')
                ->join('onboarding', 'onboarding.candidate_id = candidate.id', 'left')
                ->where('(onboarding.onboarding_status IS NULL OR onboarding.onboarding_status != "completed")')
                ->orderBy('candidate.created_at', 'DESC')
                ->findAll();
        } else {
            $candidates = [];
        }

        $hasInterviewData = ($totalInterviews > 0);
        return $this->response->setJSON([
            'totalThisWeekEmployees' => $totalThisWeekEmployees ?? 0,
            'totalLeavesThisWeek' => $totalLeavesThisWeek ?? 0,
            'attendanceCountThisWeek' => $attendanceCountThisWeek ?? 0,
            'totalTasksThisWeek' => $totalTasksThisWeek ?? 0,
            'totalEmployeesThisMonth' => $totalEmployeesThisMonth ?? 0,
            'totalLeaves' => $totalLeaves ?? 0,
            'attendanceCountThisMonth' => $attendanceCountThisMonth ?? 0,
            'totalTasksThisMonth' => $totalTasksThisMonth ?? 0,
            'totalEmployeesThisYear' => $totalEmployeesThisYear ?? 0,
            'totalLeavesThisYear' => $totalLeavesThisYear ?? 0,
            'totalLeavesToday' => !empty($totalLeavesToday) ? $totalLeavesToday : [],
            'todayAttendance' => !empty($todayAttendance) ? $todayAttendance : [],
            'attendanceCountThisYear' => $attendanceCountThisYear ?? 0,
            'totalTasksThisYear' => $totalTasksThisYear ?? 0,
            'departmentLabels' => $departmentLabels,
            'employeeCounts' => $employeeCounts,
            'workingFormatTotal' => $workingFormatTotal ?? 0,
            'remotePercentage' => $remotePercentage ?? 0,
            'onSitePercentage' => $onSitePercentage ?? 0,
            'birthdayUsers' => !empty($birthdayUsers) ? $birthdayUsers : [],
            'employees' => $employees,
            'completedInterviews' => $completedInterviews,
            'scheduledInterviews' => $scheduledInterviews,
            'hasInterviewData' => $hasInterviewData,
            'totalInterviews' => $totalInterviews,
            'candidates' => $candidates ?? 0,
            'latestComplaints' => $this->getLatestComplaints($role, $userId, $filterBranchId, $filterDepartmentId),
        ]);
    }


    private function getLatestComplaints($role, $userId, $filterBranchId = null, $filterDepartmentId = null)
    {
        $complaintModel = new \App\Models\ComplaintModel();
        $query = $complaintModel->select('complaints.*, users.username, user_info.profile_image')
            ->join('users', 'users.id = complaints.user_id')
            ->join('user_info', 'user_info.user_id = users.id', 'left')
            ->where('complaints.status !=', 'resolved');

        if ($role === 'branch_admin' && !empty($filterBranchId)) {
            $query->where('users.branch_id', (int)$filterBranchId);
        } elseif ($role === 'department_manager' && !empty($filterDepartmentId)) {
            $query->where('user_info.department_id', (int)$filterDepartmentId);
        } elseif ($role === 'employee') {
            $query->where('complaints.user_id', $userId);
        } elseif (!empty($filterBranchId)) {
            $query->where('users.branch_id', (int)$filterBranchId);
        }

        return $query->orderBy('complaints.created_at', 'DESC')
            ->limit(5)
            ->findAll();
    }

    public function getYearlyPerformanceData()
    {
        $user = $this->authService->user();
        $role = $user->role;
        $employeeId = $user->sub;
        $currentYear = date('Y');
        $query = $this->performanceModel
            ->select('MONTH(review_date) as month, AVG(rating) as avg_rating')
            ->where('YEAR(review_date)', $currentYear)
            ->groupBy('month')
            ->orderBy('month', 'ASC');
        if ($role === 'employee') {
            $query->where('user_id', $employeeId);
        }
        $data = $query->findAll();
        return $this->respond([
            'year' => $currentYear,
            'monthly_avg' => $data
        ]);
    }

    public function getTaskData()
    {
        $user = $this->authService->user(); // Get logged-in user
        $role = $user->role; // User role
        $taskModel = new TaskModel();
        $currentYear = date('Y'); // Get current year
        // Base query
        $builder = $taskModel
            ->select("MONTH(assigned_date) as month, COUNT(id) as assigned_count, COUNT(CASE WHEN task_status = 'completed' THEN 1 END) as completed_count")
            ->where('YEAR(assigned_date)', $currentYear) // Only current year
            ->groupBy("month")
            ->orderBy("month", "ASC");
        if ($role != 'admin' && $role != 'hr') {
            // Employee role: Add condition for the logged-in user
            $builder->where('user_id', $user->sub);
        }
        $taskData = $builder->findAll();
        // Format response
        $formattedData = [
            'labels' => [],
            'assigned' => [],
            'completed' => [],
        ];
        foreach ($taskData as $task) {
            $formattedData['labels'][] = date("M", mktime(0, 0, 0, $task['month'], 1));
            $formattedData['assigned'][] = (int) $task['assigned_count'];
            $formattedData['completed'][] = (int) $task['completed_count'];
        }
        return $this->response->setJSON($formattedData);
    }
    // day dashbord call
    public function triggerAutoLeaveOnceDaily()
    {
        $today = date('Y-m-d');

        $lastRunFile = WRITEPATH . 'auto_leave_last_run.txt';
        $lastRun = file_exists($lastRunFile) ? trim(file_get_contents($lastRunFile)) : '';

        // if ($lastRun !== $today) {
        $this->autoMarkAbsentLeaves();
        file_put_contents($lastRunFile, $today);
        // }
    }

    public function autoMarkAbsentLeaves()
    {
        $attendanceModel = new AttendanceModel();
        $leaveModel = new LeaveModel();
        $holidayModel = new HolidayCalendarModel();
        $rulesModel = new CompanyRulesModel();
        $userModel = new UserModel();

        $today = date('Y-m-d');
        $monthStart = date('Y-m-01');
        $monthEnd = date('Y-m-t');

        // 🔹 Get all holidays in the current month
        $holidays = $holidayModel
            ->where('holiday_date >=', $monthStart)
            ->where('holiday_date <=', $monthEnd)
            ->findAll();
        $holidayDates = array_column($holidays, 'holiday_date');

        // 🔹 Get Saturday off pattern from company rules
        $rule = $rulesModel->first();
        if (!$rule || empty($rule['start_time'])) {
            return;
        }
        $currentTime = new \DateTime('now', new \DateTimeZone('Asia/Kolkata'));
        $officeTime = new \DateTime(
            date('Y-m-d') . ' ' . $rule['start_time'],
            new \DateTimeZone('Asia/Kolkata')
        );

        if ($currentTime < $officeTime) {
            return;
        }

        if ($rule['saturday_off_enabled'] == 1) {
            if ($rule['saturday_off_type'] == 'all') {
                $saturdayPattern = "1, 2, 3, 4, 5";
            } else if ($rule['saturday_off_type'] == 'alternate-even') {
                $saturdayPattern = "2, 4";
            } else if ($rule['saturday_off_type'] == 'alternate-odd') {
                $saturdayPattern = "1, 3, 5";
            } else if ($rule['saturday_off_type'] == 'custom') {
                $saturdayPattern = $rule['saturday_off_pattern'];
            } else {
                $saturdayPattern = "0,0";
            }
        } else {
            $saturdayPattern = "0,0";
        }
        $offSaturdays = $this->getOffSaturdaysInMonth($saturdayPattern);

        // 🧹 Clean up any auto-absence leaves mistakenly created for inactive/resigned/deleted employees or outside active employment period
        $db = \Config\Database::connect();
        $db->query("DELETE leaves FROM leaves
            INNER JOIN users ON users.id = leaves.user_id
            LEFT JOIN user_info ON user_info.user_id = users.id
            WHERE leaves.reason = 'Auto leave for full-day absence'
            AND (
                users.is_deleted = 1
                OR LOWER(user_info.status) IN ('inactive', 'resigned', 'fired', 'removed')
                OR (user_info.last_working_day IS NOT NULL AND leaves.start_date > user_info.last_working_day)
                OR (user_info.joining_date IS NOT NULL AND leaves.start_date < user_info.joining_date)
            )");

        // ✅ Get only ACTIVE employees and HRs (exclude inactive, resigned, fired, removed)
        $users = $db->table('users')
            ->select('users.id, users.role, user_info.status, user_info.joining_date, user_info.last_working_day')
            ->join('user_info', 'user_info.user_id = users.id', 'left')
            ->where('users.is_deleted', 0)
            ->whereIn('users.role', ['employee', 'hr'])
            ->where("(user_info.status IS NULL OR LOWER(user_info.status) NOT IN ('inactive', 'resigned', 'fired', 'removed'))")
            ->where("(user_info.last_working_day IS NULL OR user_info.last_working_day >= CURDATE())")
            ->get()
            ->getResultArray();

        // ✅ Get logged-in user ID and role
        $currentUserId = session()->get('user_id');
        $currentUser = $userModel->find($currentUserId);

        // 🔄 Determine created_by ID
        if ($currentUser && in_array($currentUser['role'], ['admin', 'global_hr', 'hr'])) {
            $createdBy = $currentUser['id'];
        } else {
            $admin = $userModel->where('role', 'admin')->first();
            $createdBy = $admin ? $admin['id'] : 1; // fallback to ID 1
        }
        foreach ($users as $user) {
            $userId = $user['id'];
            $joiningDate = !empty($user['joining_date']) ? $user['joining_date'] : null;
            $lastWorkingDay = !empty($user['last_working_day']) ? $user['last_working_day'] : null;

            $current = strtotime($monthStart);
            $end = strtotime($today);

            while ($current <= $end) {
                $date = date('Y-m-d', $current);
                $dayOfWeek = date('w', $current); // 0 = Sunday

                // Skip if date is before employee's joining date or after their last working day
                if ($joiningDate && $date < $joiningDate) {
                    $current = strtotime('+1 day', $current);
                    continue;
                }
                if ($lastWorkingDay && $date > $lastWorkingDay) {
                    $current = strtotime('+1 day', $current);
                    continue;
                }

                if (
                    $dayOfWeek == 0 ||
                    in_array($date, $holidayDates) ||
                    ($dayOfWeek == 6 && in_array($date, $offSaturdays))
                ) {
                    $current = strtotime('+1 day', $current);
                    continue;
                }

                // ✅ Skip if already marked present or half-day
                $existingAttendance = $attendanceModel
                    ->where('user_id', $userId)
                    ->where('date', $date)
                    ->whereIn('status', ['present', 'half-day'])
                    ->first();

                if ($existingAttendance) {
                    $current = strtotime('+1 day', $current);
                    continue;
                }

                $existingLeave = $leaveModel
                    ->where('user_id', $userId)
                    ->where('start_date <=', $date)
                    ->where('end_date >=', $date)
                    ->first();

                if (!$existingLeave) {
                    $leaveModel->insert([
                        'user_id' => $userId,
                        'reason' => 'Auto leave for full-day absence',
                        'start_date' => $date,
                        'end_date' => $date,
                        'no_of_day' => 1,
                        'leave_id' => 1,
                        'status' => 'approved',
                        'paid_days' => 0,
                        'unpaid_days' => 1,
                        'created_by' => $createdBy,
                        'created_at' => date('Y-m-d H:i:s'),
                        'updated_at' => date('Y-m-d H:i:s'),
                    ]);
                }

                $current = strtotime('+1 day', $current);
            }
        }
    }

    private function getOffSaturdaysInMonth($pattern)
    {
        $offSaturdays = [];
        $month = date('m');
        $year = date('Y');

        // Convert "1,3" to [1, 3]
        $patternArray = array_map('intval', explode(',', str_replace(' ', '', $pattern)));

        $saturdayCount = 0;

        for ($day = 1; $day <= 31; $day++) {
            if (!checkdate($month, $day, $year))
                break;

            $date = "$year-$month-" . str_pad($day, 2, '0', STR_PAD_LEFT);
            $dayOfWeek = date('w', strtotime($date)); // 6 = Saturday

            if ($dayOfWeek == 6) {
                $saturdayCount++;
                if (in_array($saturdayCount, $patternArray)) {
                    $offSaturdays[] = $date;
                }
            }
        }

        return $offSaturdays;
    }

    public function upload_profile_image_admin()
    {
        $id = $this->request->getPost('user_id');
        $profileImage = $this->request->getFile('image');
        $userInfo = $this->userInfoModel->where('user_id', $id)->first();

        if (!$userInfo) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'User not found.'
            ]);
        }

        $profileImageName = $userInfo['profile_image'];

        if ($profileImage && $profileImage->isValid() && !$profileImage->hasMoved()) {
            $newImageName = $profileImage->getRandomName();
            $profileImage->move(FCPATH . 'upload/', $newImageName);

            if (!empty($profileImageName) && file_exists(FCPATH . 'upload/' . $profileImageName)) {
                unlink(FCPATH . 'upload/' . $profileImageName);
            }

            $profileImageName = $newImageName;
        }

        $this->userInfoModel->where('user_id', $id)->set([
            'profile_image' => $profileImageName,
        ])->update();
        $userInfo = session()->get('userInfo');
        $userInfo['profile_image'] = $profileImageName;
        session()->set('userInfo', $userInfo);
        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Profile image updated successfully.'
        ]);
    }

    /**
     * Calculate today's hours worked and remaining hours for an employee
     * @param int $userId
     * @return array|null
     */
    private function calculateTodayHours($userId)
    {
        $today = date('Y-m-d');

        // Get ALL today's attendance records (not just the latest)
        $todayAttendanceRecords = $this->attendanceModel
            ->where('date', $today)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'ASC')
            ->findAll();

        // Get company rules for standard working hours
        $companyRulesModel = new CompanyRulesModel();
        $companyRule = $companyRulesModel->orderBy('id', 'DESC')->first();

        $standardHoursPerDay = 8.0; // Default 8 hours
        if (!empty($companyRule) && isset($companyRule['working_hours_per_day'])) {
            $standardHoursPerDay = (float) $companyRule['working_hours_per_day'];
        }

        $standardHoursSeconds = $standardHoursPerDay * 3600;

        // If no attendance records, return default values
        if (empty($todayAttendanceRecords)) {
            return [
                'hours_worked' => '00:00:00',
                'hours_worked_seconds' => 0,
                'remaining_hours' => '00:00:00',
                'remaining_hours_seconds' => 0,
                'standard_hours' => sprintf('%02d:%02d:%02d', floor($standardHoursPerDay), floor(($standardHoursPerDay - floor($standardHoursPerDay)) * 60), 0),
                'is_checked_in' => false,
                'is_checked_out' => false
            ];
        }

        $totalWorkedSeconds = 0;
        $completedHoursSeconds = 0; // Hours from completed check-in/check-out pairs
        $currentTime = date('H:i:s');
        $latestCheckInTime = null;
        $latestCheckOutTime = null;
        $isCheckedIn = false;
        $isCheckedOut = false;
        $mealBreakSeconds = 0;
        $elapsedSecondsAtLoad = 0;

        // Default meal break (30 minutes)
        if (!empty($companyRule) && isset($companyRule['lunch_break'])) {
            $mealBreakParts = explode(':', $companyRule['lunch_break']);
            $mealBreakSeconds = ($mealBreakParts[0] * 3600) + ($mealBreakParts[1] * 60) + ($mealBreakParts[2] ?? 0);
        } else {
            $mealBreakSeconds = 30 * 60; // Default 30 minutes
        }

        // Get the latest record (most recent) to determine current status
        // Records are ordered by created_at ASC, so the last one in array is latest
        $latestRecord = end($todayAttendanceRecords);
        $latestRecordIndex = key($todayAttendanceRecords);
        reset($todayAttendanceRecords);

        // Determine current check-in/check-out status from latest record
        if ($latestRecord) {
            if (!empty($latestRecord['check_in_time']) && empty($latestRecord['check_out_time'])) {
                // Latest record has check-in but no check-out = currently checked in
                $isCheckedIn = true;
                $isCheckedOut = false;
                $latestCheckInTime = $latestRecord['check_in_time'];
            } elseif (!empty($latestRecord['check_in_time']) && !empty($latestRecord['check_out_time'])) {
                // Latest record has both = checked out
                $isCheckedIn = false;
                $isCheckedOut = true;
                $latestCheckInTime = $latestRecord['check_in_time'];
                $latestCheckOutTime = $latestRecord['check_out_time'];
            }
        }

        // Process all attendance records to calculate total hours
        $recordIndex = 0;
        foreach ($todayAttendanceRecords as $attendance) {
            $isLatestRecord = ($recordIndex === $latestRecordIndex);

            // If this record has both check-in and check-out, it's a completed session
            if (!empty($attendance['check_in_time']) && !empty($attendance['check_out_time'])) {
                $workHoursSeconds = 0;

                // Calculate actual session duration first to validate stored work_hours
                $checkInParts = explode(':', $attendance['check_in_time']);
                $checkOutParts = explode(':', $attendance['check_out_time']);

                $checkInSeconds = ($checkInParts[0] * 3600) + ($checkInParts[1] * 60) + ($checkInParts[2] ?? 0);
                $checkOutSeconds = ($checkOutParts[0] * 3600) + ($checkOutParts[1] * 60) + ($checkOutParts[2] ?? 0);

                $rawSessionSeconds = max(0, $checkOutSeconds - $checkInSeconds);

                // Try to use stored work_hours if available and valid (already has meal break subtracted)
                if (!empty($attendance['work_hours']) && $attendance['work_hours'] !== '00:00:00') {
                    // Parse work_hours (format: HH:MM:SS)
                    $workHoursParts = explode(':', $attendance['work_hours']);
                    $storedWorkHoursSeconds = ($workHoursParts[0] * 3600) + ($workHoursParts[1] * 60) + ($workHoursParts[2] ?? 0);

                    // Validate: stored work_hours should be reasonable (not more than raw session, not negative)
                    // If stored value seems wrong, recalculate
                    if ($storedWorkHoursSeconds > 0 && $storedWorkHoursSeconds <= $rawSessionSeconds) {
                        $workHoursSeconds = $storedWorkHoursSeconds;
                    }
                }

                // If work_hours is missing, zero, or invalid, calculate manually
                if ($workHoursSeconds <= 0) {
                    $sessionSeconds = $rawSessionSeconds;

                    // Only subtract meal break if total gross day duration is at least 5 hours
                    // Calculate total gross duration for all records
                    $totalGrossDaySeconds = 0;
                    foreach ($todayAttendanceRecords as $r) {
                        if (!empty($r['check_in_time']) && !empty($r['check_out_time'])) {
                            $rCi = explode(':', $r['check_in_time']);
                            $rCo = explode(':', $r['check_out_time']);
                            $totalGrossDaySeconds += (($rCo[0] * 3600 + $rCo[1] * 60 + ($rCo[2] ?? 0)) - ($rCi[0] * 3600 + $rCi[1] * 60 + ($rCi[2] ?? 0)));
                        }
                    }

                    if ($totalGrossDaySeconds >= (5 * 3600)) {
                        $sessionSeconds = max(0, $sessionSeconds - $mealBreakSeconds);
                    }

                    $workHoursSeconds = $sessionSeconds;
                }

                // Add to totals
                $totalWorkedSeconds += $workHoursSeconds;
                $completedHoursSeconds += $workHoursSeconds;
            } elseif (!empty($attendance['check_in_time']) && empty($attendance['check_out_time'])) {
                // Only process if this is the latest active session
                if ($isLatestRecord) {
                    // Use DateTime with explicit IST timezone to avoid system timezone issues
                    $tz = new \DateTimeZone('Asia/Kolkata');
                    $checkInDt = new \DateTime($today . ' ' . $attendance['check_in_time'], $tz);
                    $currentDt = new \DateTime('now', $tz);

                    // Calculate worked seconds for active session (server-accurate)
                    $activeSessionSeconds = max(0, $currentDt->getTimestamp() - $checkInDt->getTimestamp());

                    // Deduct lunch break from active working time if taken or currently on lunch
                    $lunchDeduction = 0;
                    if (!empty($attendance['lunch_duration_seconds']) && $attendance['lunch_duration_seconds'] > 0) {
                        $lunchDeduction = (int)$attendance['lunch_duration_seconds'];
                    } elseif (!empty($attendance['lunch_start_time']) && empty($attendance['lunch_end_time'])) {
                        $lunchStartDt = new \DateTime($today . ' ' . $attendance['lunch_start_time'], $tz);
                        $lunchDeduction = max(0, $currentDt->getTimestamp() - $lunchStartDt->getTimestamp());
                    }
                    $activeSessionSeconds = max(0, $activeSessionSeconds - $lunchDeduction);

                    // Store elapsed at page-load for the frontend counter
                    $elapsedSecondsAtLoad = $activeSessionSeconds;

                    $totalWorkedSeconds += $activeSessionSeconds;
                }
            }

            $recordIndex++;
        }

        // Format hours worked
        $hours = floor($totalWorkedSeconds / 3600);
        $minutes = floor(($totalWorkedSeconds % 3600) / 60);
        $seconds = $totalWorkedSeconds % 60;
        $hoursWorkedFormatted = sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);

        // Calculate remaining hours
        $remainingSeconds = max(0, $standardHoursSeconds - $totalWorkedSeconds);
        $remainingHours = floor($remainingSeconds / 3600);
        $remainingMinutes = floor(($remainingSeconds % 3600) / 60);
        $remainingSecs = $remainingSeconds % 60;
        $remainingHoursFormatted = sprintf('%02d:%02d:%02d', $remainingHours, $remainingMinutes, $remainingSecs);

        // Format standard hours
        $standardHoursFormatted = sprintf('%02d:%02d:%02d', floor($standardHoursPerDay), floor(($standardHoursPerDay - floor($standardHoursPerDay)) * 60), 0);



        
        return [
            'hours_worked' => $hoursWorkedFormatted,
            'hours_worked_seconds' => $totalWorkedSeconds,
            'completed_hours_seconds' => $completedHoursSeconds,
            'remaining_hours' => $remainingHoursFormatted,
            'remaining_hours_seconds' => $remainingSeconds,
            'standard_hours' => $standardHoursFormatted,
            'standard_hours_decimal' => $standardHoursPerDay,
            'standard_hours_seconds' => $standardHoursSeconds,
            'meal_break_seconds' => $mealBreakSeconds,
            'is_checked_in' => $isCheckedIn,
            'is_checked_out' => $isCheckedOut,
            'check_in_time' => $latestCheckInTime,
            'check_out_time' => $latestCheckOutTime,
            'elapsed_seconds_at_load' => $elapsedSecondsAtLoad,  // Pre-calculated by server (IST-accurate)
            'is_on_lunch' => (!empty($latestRecord['lunch_start_time']) && empty($latestRecord['lunch_end_time'])),
            'lunch_start_time' => $latestRecord['lunch_start_time'] ?? null,
            'lunch_end_time' => $latestRecord['lunch_end_time'] ?? null,
            'lunch_duration' => $latestRecord['lunch_duration'] ?? null,
            'lunch_is_overdue' => (int)($latestRecord['lunch_is_overdue'] ?? 0),
            'lunch_overdue_minutes' => (int)($latestRecord['lunch_overdue_minutes'] ?? 0)
        ];
    }

    public function executiveOverviewCounts()
    {
        $db = \Config\Database::connect();
        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        $userId = (int)($user->sub ?? 0);
        $isAdminView = in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager']);

        $today = date('Y-m-d');
        $currentMonth = (int)date('m');
        $currentYear = (int)date('Y');

        $safeCount = function (string $sql, array $binds = []) use ($db): int {
            try {
                $row = $db->query($sql, $binds)->getRowArray();
                return (int)($row['cnt'] ?? 0);
            } catch (\Throwable $e) {
                return 0;
            }
        };

        $scope = $this->resolveDashboardScope($user, $role, $userId);
        $shiftChange = 0;
        try {
            $shiftChange = (new \App\Models\ShiftChangeRequestModel())->getScopedPendingCount(
                $role,
                $userId,
                $scope['branch_id'] ?? null,
                $scope['department_id'] ?? null
            );
        } catch (\Throwable $e) {
            $shiftChange = 0;
        }

        if ($isAdminView) {
            $scopeBranchId = $scope['branch_id'] ?? null;
            $scopeDeptId   = $scope['department_id'] ?? null;
            $scopeRoles    = $scope['staff_roles'] ?? ['employee', 'hr', 'branch_admin', 'department_manager'];
            $rolesSql      = "'" . implode("','", array_map(static fn($r) => addslashes((string) $r), $scopeRoles)) . "'";

            $uWhere = "u.is_deleted = 0 AND u.role IN ({$rolesSql})";
            $uBinds = [];
            if (!empty($scopeBranchId)) {
                $uWhere .= " AND u.branch_id = ?";
                $uBinds[] = (int) $scopeBranchId;
            }
            if (!empty($scopeDeptId)) {
                $uWhere .= " AND (u.department_id = ? OR ui.department_id = ?)";
                $uBinds[] = (int) $scopeDeptId;
                $uBinds[] = (int) $scopeDeptId;
            }
            $activeUiWhere = " AND (ui.status IS NULL OR LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed')) AND (ui.last_working_day IS NULL OR ui.last_working_day >= ?)";

            $totalEmployees = $safeCount(
                "SELECT COUNT(DISTINCT u.id) AS cnt FROM users u LEFT JOIN user_info ui ON ui.user_id = u.id WHERE {$uWhere}{$activeUiWhere}",
                array_merge($uBinds, [$today])
            );
            $presentToday = $safeCount(
                "SELECT COUNT(DISTINCT a.user_id) AS cnt FROM attendance a INNER JOIN users u ON u.id = a.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE a.date = ? AND (a.check_in_time IS NOT NULL OR LOWER(a.status) IN ('present', 'half day', 'half_day')) AND {$uWhere}{$activeUiWhere}",
                array_merge([$today], $uBinds, [$today])
            );
            $lateInToday = $safeCount(
                "SELECT COUNT(DISTINCT a.user_id) AS cnt FROM attendance a INNER JOIN users u ON u.id = a.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE a.date = ? AND (a.is_late = 1 OR a.late_minutes > 0) AND {$uWhere}{$activeUiWhere}",
                array_merge([$today], $uBinds, [$today])
            );
            $fullDayLeaveToday = $safeCount(
                "SELECT COUNT(DISTINCT l.user_id) AS cnt FROM leaves l INNER JOIN users u ON u.id = l.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE LOWER(l.status) = 'approved' AND ? BETWEEN l.start_date AND l.end_date AND {$uWhere}{$activeUiWhere}",
                array_merge([$today], $uBinds, [$today])
            );
            $absentToday = max(0, $totalEmployees - $presentToday - $fullDayLeaveToday);

            $holidayCount = $safeCount("SELECT COUNT(*) AS cnt FROM holiday_calendar WHERE MONTH(holiday_date) = ? AND YEAR(holiday_date) = ?", [$currentMonth, $currentYear]);
            $allLeaveRequests = $safeCount(
                "SELECT COUNT(*) AS cnt FROM leaves l INNER JOIN users u ON u.id = l.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE LOWER(l.status) = 'pending' AND {$uWhere}",
                $uBinds
            );
            $allLeavesCount = $safeCount(
                "SELECT COUNT(*) AS cnt FROM leaves l INNER JOIN users u ON u.id = l.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE MONTH(l.created_at) = ? AND YEAR(l.created_at) = ? AND {$uWhere}",
                array_merge([$currentMonth, $currentYear], $uBinds)
            );
            $allAttendanceCount = $safeCount(
                "SELECT COUNT(*) AS cnt FROM attendance a INNER JOIN users u ON u.id = a.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE MONTH(a.date) = ? AND YEAR(a.date) = ? AND {$uWhere}",
                array_merge([$currentMonth, $currentYear], $uBinds)
            );
            $allTasksCount = $safeCount(
                "SELECT COUNT(*) AS cnt FROM task t INNER JOIN users u ON u.id = t.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE {$uWhere}",
                $uBinds
            );
            $pendingTasksCount = $safeCount(
                "SELECT COUNT(*) AS cnt FROM task t INNER JOIN users u ON u.id = t.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE LOWER(t.task_status) NOT IN ('completed', 'done') AND {$uWhere}",
                $uBinds
            );
            $missingPunchOut = $safeCount(
                "SELECT COUNT(*) AS cnt FROM attendance a INNER JOIN users u ON u.id = a.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE a.date < ? AND a.date >= DATE_SUB(?, INTERVAL 30 DAY) AND a.check_in_time IS NOT NULL AND (a.check_out_time IS NULL OR a.check_out_time = '') AND {$uWhere}",
                array_merge([$today, $today], $uBinds)
            );
            $pendingExpenses = $safeCount(
                "SELECT COUNT(*) AS cnt FROM expenses e INNER JOIN users u ON u.id = e.created_by LEFT JOIN user_info ui ON ui.user_id = u.id WHERE {$uWhere}",
                $uBinds
            );
            $outOfRange = $safeCount(
                "SELECT COUNT(*) AS cnt FROM attendance a INNER JOIN users u ON u.id = a.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE MONTH(a.date) = ? AND YEAR(a.date) = ? AND (a.is_out_of_range = 1 OR LOWER(a.location_status) = 'out_of_range') AND {$uWhere}",
                array_merge([$currentMonth, $currentYear], $uBinds)
            );
            $shortLeave = $safeCount(
                "SELECT COUNT(*) AS cnt FROM leaves l INNER JOIN users u ON u.id = l.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE LOWER(l.status) = 'pending' AND (LOWER(l.leave_type) LIKE '%short%' OR LOWER(l.duration_type) = 'short') AND {$uWhere}",
                $uBinds
            );
            $attendanceMod = $safeCount(
                "SELECT COUNT(*) AS cnt FROM attendance_requests ar INNER JOIN users u ON u.id = ar.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE MONTH(ar.created_at) = ? AND YEAR(ar.created_at) = ? AND LOWER(ar.status) = 'pending' AND {$uWhere}",
                array_merge([$currentMonth, $currentYear], $uBinds)
            );
            $advanceSalary = $safeCount(
                "SELECT COUNT(*) AS cnt FROM advance_salary s INNER JOIN users u ON u.id = s.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE MONTH(s.created_at) = ? AND YEAR(s.created_at) = ? AND LOWER(s.status) = 'pending' AND {$uWhere}",
                array_merge([$currentMonth, $currentYear], $uBinds)
            );
            $advanceExpenses = $safeCount(
                "SELECT COUNT(*) AS cnt FROM expenses e INNER JOIN users u ON u.id = e.created_by LEFT JOIN user_info ui ON ui.user_id = u.id WHERE MONTH(e.created_at) = ? AND YEAR(e.created_at) = ? AND LOWER(e.expense_type) = 'advance' AND {$uWhere}",
                array_merge([$currentMonth, $currentYear], $uBinds)
            );
            $openComplaints = $safeCount(
                "SELECT COUNT(*) AS cnt FROM complaints c INNER JOIN users u ON u.id = c.user_id LEFT JOIN user_info ui ON ui.user_id = u.id WHERE LOWER(c.status) != 'resolved' AND {$uWhere}",
                $uBinds
            );
            $activeCandidates = $safeCount("SELECT COUNT(*) AS cnt FROM candidate WHERE LOWER(status) != 'rejected'");
            $pctBase = $totalEmployees;
        } else {
            $totalEmployees = 1;
            $presentToday = $safeCount("SELECT COUNT(*) AS cnt FROM attendance WHERE date = ? AND user_id = ? AND (check_in_time IS NOT NULL OR LOWER(status) IN ('present', 'half day', 'half_day'))", [$today, $userId]);
            $lateInToday = $safeCount("SELECT COUNT(*) AS cnt FROM attendance WHERE date = ? AND user_id = ? AND (is_late = 1 OR late_minutes > 0)", [$today, $userId]);
            $fullDayLeaveToday = $safeCount("SELECT COUNT(*) AS cnt FROM leaves WHERE LOWER(status) = 'approved' AND user_id = ? AND ? BETWEEN start_date AND end_date", [$userId, $today]);
            $absentToday = ($presentToday > 0 || $fullDayLeaveToday > 0) ? 0 : 1;

            $holidayCount = $safeCount("SELECT COUNT(*) AS cnt FROM holiday_calendar WHERE MONTH(holiday_date) = ? AND YEAR(holiday_date) = ?", [$currentMonth, $currentYear]);
            $allLeaveRequests = $safeCount("SELECT COUNT(*) AS cnt FROM leaves WHERE LOWER(status) = 'pending' AND user_id = ?", [$userId]);
            $allLeavesCount = $safeCount("SELECT COUNT(*) AS cnt FROM leaves WHERE MONTH(created_at) = ? AND YEAR(created_at) = ? AND user_id = ?", [$currentMonth, $currentYear, $userId]);
            $allAttendanceCount = $safeCount("SELECT COUNT(*) AS cnt FROM attendance WHERE MONTH(date) = ? AND YEAR(date) = ? AND user_id = ?", [$currentMonth, $currentYear, $userId]);
            $allTasksCount = $safeCount("SELECT COUNT(*) AS cnt FROM task WHERE user_id = ?", [$userId]);
            $pendingTasksCount = $safeCount("SELECT COUNT(*) AS cnt FROM task WHERE user_id = ? AND LOWER(task_status) NOT IN ('completed', 'done')", [$userId]);
            $missingPunchOut = $safeCount("SELECT COUNT(*) AS cnt FROM attendance WHERE user_id = ? AND date < ? AND date >= DATE_SUB(?, INTERVAL 30 DAY) AND check_in_time IS NOT NULL AND (check_out_time IS NULL OR check_out_time = '')", [$userId, $today, $today]);
            $pendingExpenses = $safeCount("SELECT COUNT(*) AS cnt FROM expenses WHERE created_by = ?", [$userId]);
            $outOfRange = $safeCount("SELECT COUNT(*) AS cnt FROM attendance WHERE user_id = ? AND MONTH(date) = ? AND YEAR(date) = ? AND (is_out_of_range = 1 OR LOWER(location_status) = 'out_of_range')", [$userId, $currentMonth, $currentYear]);
            $shortLeave = $safeCount("SELECT COUNT(*) AS cnt FROM leaves WHERE user_id = ? AND LOWER(status) = 'pending' AND (LOWER(leave_type) LIKE '%short%' OR LOWER(duration_type) = 'short')", [$userId]);
            $attendanceMod = $safeCount("SELECT COUNT(*) AS cnt FROM attendance_requests WHERE user_id = ? AND MONTH(created_at) = ? AND YEAR(created_at) = ? AND LOWER(status) = 'pending'", [$userId, $currentMonth, $currentYear]);
            $advanceSalary = $safeCount("SELECT COUNT(*) AS cnt FROM advance_salary WHERE user_id = ? AND MONTH(created_at) = ? AND YEAR(created_at) = ? AND LOWER(status) = 'pending'", [$userId, $currentMonth, $currentYear]);
            $advanceExpenses = $safeCount("SELECT COUNT(*) AS cnt FROM expenses WHERE created_by = ? AND MONTH(created_at) = ? AND YEAR(created_at) = ? AND LOWER(expense_type) = 'advance'", [$userId, $currentMonth, $currentYear]);
            $openComplaints = $safeCount("SELECT COUNT(*) AS cnt FROM complaints WHERE user_id = ? AND LOWER(status) != 'resolved'", [$userId]);
            $activeCandidates = 0;
            $pctBase = 1;
        }

        $pct = function (int $num) use ($pctBase): string {
            if ($pctBase <= 0) {
                return '0.0%';
            }
            return number_format(($num / $pctBase) * 100, 1) . '%';
        };

        $shiftSummary = $this->buildShiftWiseSummary($scope, $role, $userId, false);

        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'all_employees' => $totalEmployees,
                'all_leaves' => $allLeavesCount,
                'all_attendance' => $allAttendanceCount,
                'all_tasks' => $allTasksCount,
                'present' => $presentToday,
                'present_pct' => $pct($presentToday),
                'late_in' => $lateInToday,
                'late_in_pct' => $pct($lateInToday),
                'absent' => $absentToday,
                'absent_pct' => $pct($absentToday),
                'week_off' => 0,
                'holiday' => $holidayCount,
                'full_day_leave' => $fullDayLeaveToday,
                'full_day_leave_pct' => $pct($fullDayLeaveToday),
                'all_leave_requests' => $allLeaveRequests,
                'missing_punch_out' => $missingPunchOut,
                'pending_expenses' => $pendingExpenses,
                'out_of_range' => $outOfRange,
                'shift_change' => $shiftChange,
                'short_leave' => $shortLeave,
                'attendance_modification' => $attendanceMod,
                'advance_salary' => $advanceSalary,
                'advance_expenses' => $advanceExpenses,
                'shift_count' => $shiftSummary['total_shifts'],
                'shift_assigned_employees' => $shiftSummary['assigned_count'],
                'pending_tasks' => $pendingTasksCount,
                'open_complaints' => $openComplaints,
                'active_candidates' => $activeCandidates,
                'month_label' => date('F Y'),
            ]
        ]);
    }

    /**
     * GET /executive-shift-employees
     * Returns active shifts with their currently assigned employees (and unassigned staff) in caller scope.
     */
    public function executiveShiftEmployees()
    {
        if (!$this->authService->check()) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized',
            ]);
        }

        $user = $this->authService->user();
        $role = strtolower((string) ($user->role ?? 'employee'));
        $userId = (int) ($user->sub ?? 0);
        $scope = $this->resolveDashboardScope($user, $role, $userId);
        $summary = $this->buildShiftWiseSummary($scope, $role, $userId, true);

        return $this->response->setJSON([
            'status' => 'success',
            'role'   => $role,
            'data'   => $summary,
        ]);
    }

    /**
     * Resolve branch, department, and staff role filters for executive dashboard helpers.
     */
    private function resolveDashboardScope(object $user, string $role, int $userId): array
    {
        $branchId = $this->authService->getBranchId();
        $departmentId = null;

        if ($role === 'branch_admin') {
            if (empty($branchId)) {
                $uRow = $this->userModel->find($userId);
                $branchId = $uRow['branch_id'] ?? null;
            }
            $staffRoles = ['employee', 'department_manager', 'branch_admin'];
        } elseif ($role === 'department_manager') {
            $uInfo = $this->userInfoModel->where('user_id', $userId)->first();
            $uRow = $this->userModel->find($userId);
            $departmentId = $uInfo['department_id'] ?? ($uRow['department_id'] ?? null);
            if (empty($branchId)) {
                $branchId = $uRow['branch_id'] ?? null;
            }
            $staffRoles = ['employee', 'department_manager'];
        } elseif (in_array($role, ['admin', 'global_hr', 'hr'], true)) {
            $staffRoles = ['employee', 'hr', 'branch_admin', 'department_manager'];
        } else {
            $uRow = $this->userModel->find($userId);
            $branchId = $uRow['branch_id'] ?? null;
            $staffRoles = ['employee'];
        }

        return [
            'branch_id'     => !empty($branchId) ? (int) $branchId : null,
            'department_id' => !empty($departmentId) ? (int) $departmentId : null,
            'staff_roles'   => $staffRoles,
        ];
    }

    /**
     * Build shift-wise employee grouping for the dashboard KPI tile and modal.
     */
    private function buildShiftWiseSummary(array $scope, string $role, int $userId, bool $withEmployees = true): array
    {
        \App\Models\ShiftModel::ensureTablesExist();
        $db = \Config\Database::connect();
        $isManagement = in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'], true);

        $shiftBuilder = $db->table('shifts s')
            ->select("s.id, s.branch_id, s.shift_name, s.start_time, s.end_time, s.lunch_start_time, s.lunch_end_time, s.grace_minutes, s.is_night_shift, COALESCE(b.name, '-') AS branch_name", false)
            ->join('branches b', 'b.id = s.branch_id', 'left')
            ->where('s.deleted_at IS NULL', null, false)
            ->where('s.status', 'active');

        if (!empty($scope['branch_id'])) {
            $shiftBuilder->where('s.branch_id', (int) $scope['branch_id']);
        }

        $shiftRows = $shiftBuilder
            ->orderBy('b.name', 'ASC')
            ->orderBy('s.start_time', 'ASC')
            ->orderBy('s.shift_name', 'ASC')
            ->get()
            ->getResultArray();

        $shiftsById = [];
        foreach ($shiftRows as $sRow) {
            $sid = (int) $sRow['id'];
            $calc = \App\Models\ShiftModel::calculateShiftMetrics(
                $sRow['start_time'],
                $sRow['end_time'],
                $sRow['lunch_start_time'] ?? null,
                $sRow['lunch_end_time'] ?? null
            );
            $shiftsById[$sid] = [
                'id'             => $sid,
                'shift_name'     => $sRow['shift_name'],
                'branch_id'      => (int) $sRow['branch_id'],
                'branch_name'    => $sRow['branch_name'],
                'time_label'     => \App\Models\ShiftModel::formatTime12($sRow['start_time']) . ' - ' . \App\Models\ShiftModel::formatTime12($sRow['end_time']),
                'net_hours'      => $calc['net_formatted'],
                'is_night_shift' => (int) $sRow['is_night_shift'] === 1,
                'grace_minutes'  => (int) $sRow['grace_minutes'],
                'employee_count' => 0,
                'employees'      => [],
            ];
        }

        $empBuilder = $db->table('users u')
            ->select("u.id, u.username, ui.employee_id AS emp_code,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname, ''), ' ', COALESCE(ui.lastname, ''))), ''), u.username) AS full_name,
                COALESCE(b.name, '-') AS branch_name,
                COALESCE(d.department_name, '-') AS department_name,
                COALESCE(des.designation_name, '-') AS designation_name,
                es.effective_from,
                s.id AS active_shift_id", false)
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)', 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->join('employee_shifts es', 'es.employee_id = u.id AND es.effective_to IS NULL', 'left')
            ->join('shifts s', "s.id = es.shift_id AND s.deleted_at IS NULL AND s.status = 'active'", 'left')
            ->where('u.is_deleted', 0)
            ->whereIn('u.role', $scope['staff_roles'])
            ->where("(ui.status IS NULL OR LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed'))", null, false)
            ->where('(ui.last_working_day IS NULL OR ui.last_working_day >= CURDATE())', null, false);

        if (!$isManagement) {
            $empBuilder->where('u.id', $userId);
        } else {
            if (!empty($scope['branch_id'])) {
                $empBuilder->where('u.branch_id', (int) $scope['branch_id']);
            }
            if (!empty($scope['department_id'])) {
                $empBuilder->where('COALESCE(NULLIF(u.department_id, 0), ui.department_id)', (int) $scope['department_id'], false);
            }
        }

        $empRows = $empBuilder->orderBy('full_name', 'ASC')->get()->getResultArray();

        $assignedCount = 0;
        $unassignedEmployees = [];
        foreach ($empRows as $eRow) {
            $uid = (int) $eRow['id'];
            $sid = (int) ($eRow['active_shift_id'] ?? 0);
            $empPayload = $withEmployees ? [
                'id'               => $uid,
                'emp_code'         => !empty($eRow['emp_code']) ? $eRow['emp_code'] : ('K-' . sprintf('%04d', $uid)),
                'name'             => $eRow['full_name'],
                'branch_name'      => $eRow['branch_name'],
                'department_name'  => $eRow['department_name'],
                'designation_name' => $eRow['designation_name'],
                'effective_from'   => $eRow['effective_from'] ?? null,
            ] : null;

            if ($sid > 0 && isset($shiftsById[$sid])) {
                $shiftsById[$sid]['employee_count']++;
                $assignedCount++;
                if ($withEmployees && $empPayload !== null) {
                    $shiftsById[$sid]['employees'][] = $empPayload;
                }
            } elseif ($withEmployees && $empPayload !== null) {
                $unassignedEmployees[] = $empPayload;
            }
        }

        $shiftList = array_values($shiftsById);
        if (!$isManagement) {
            $shiftList = array_values(array_filter($shiftList, static fn ($s) => $s['employee_count'] > 0));
        }

        return [
            'total_shifts'         => count($shiftList),
            'assigned_count'       => $assignedCount,
            'unassigned_count'     => max(0, count($empRows) - $assignedCount),
            'total_staff'          => count($empRows),
            'shifts'               => $shiftList,
            'unassigned_employees' => $withEmployees ? $unassignedEmployees : [],
        ];
    }

    public function missingPunchOutPage()
    {
        if (!$this->authService->check()) {
            return redirect()->to('/login');
        }

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        $userId = (int)($user->sub ?? 0);
        $isAdminView = in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager']);

        $yesterday = date('Y-m-d', strtotime('-1 day'));
        $today = date('Y-m-d');
        $selectedDate = $this->request->getGet('date');
        if (empty($selectedDate) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate) || $selectedDate >= $today) {
            $selectedDate = $yesterday;
        }

        $db = \Config\Database::connect();
        $records = [];
        try {
            $sql = "SELECT a.id, a.user_id, a.date, a.check_in_time, a.status,
                           u.username, ui.firstname, ui.lastname, ui.profile_image
                    FROM attendance a
                    LEFT JOIN users u ON u.id = a.user_id
                    LEFT JOIN user_info ui ON ui.user_id = a.user_id
                    WHERE a.date = ?
                      AND a.check_in_time IS NOT NULL
                      AND (a.check_out_time IS NULL OR a.check_out_time = '')";
            $binds = [$selectedDate];
            if (!$isAdminView) {
                $sql .= " AND a.user_id = ?";
                $binds[] = $userId;
            }
            $sql .= " ORDER BY a.check_in_time ASC";
            $records = $db->query($sql, $binds)->getResultArray();
        } catch (\Throwable $e) {
            $records = [];
        }

        return view('attendance/missing_punch_out', [
            'records' => $records,
            'selectedDate' => $selectedDate,
            'yesterday' => $yesterday,
            'role' => $role,
        ]);
    }

    /**
     * GET /late-attendance
     * Render today's (or any selected date's) late punch-in attendance records.
     */
    public function lateAttendancePage()
    {
        if (!$this->authService->check()) {
            return redirect()->to('/login');
        }

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        $userId = (int) ($user->sub ?? 0);
        $isAdminView = in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'], true);
        $scope = $this->resolveDashboardScope($user, $role, $userId);

        $istTz = new \DateTimeZone('Asia/Kolkata');
        $nowIst = new \DateTimeImmutable('now', $istTz);
        $today = $nowIst->format('Y-m-d');
        $yesterday = $nowIst->modify('-1 day')->format('Y-m-d');

        $selectedDate = trim((string) $this->request->getGet('date'));
        if ($selectedDate === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDate) || $selectedDate > $today) {
            $selectedDate = $today;
        }

        $branchQuery = $this->request->getGet('branch_id');
        if ($role === 'admin' || $role === 'hr') {
            if ($branchQuery !== null) {
                $selectedBranchId = $branchQuery === '' ? null : ((int) $branchQuery ?: null);
            } else {
                $selectedBranchId = $scope['branch_id'];
            }
        } else {
            $selectedBranchId = $scope['branch_id'];
        }

        $deptQuery = $this->request->getGet('department_id');
        if ($role === 'department_manager') {
            $selectedDepartmentId = $scope['department_id'];
        } else {
            $selectedDepartmentId = ($deptQuery !== null && $deptQuery !== '') ? ((int) $deptQuery ?: null) : null;
        }

        $db = \Config\Database::connect();
        $branches = [];
        $departments = [];

        if ($role === 'admin' || $role === 'hr') {
            try {
                $branches = $db->table('branches')->select('id, name AS branch_name')->where('deleted_at IS NULL')->orderBy('name', 'ASC')->get()->getResultArray();
            } catch (\Throwable $e) {
                try {
                    $branches = $db->table('branches')->select('id, name AS branch_name')->orderBy('name', 'ASC')->get()->getResultArray();
                } catch (\Throwable $e2) {}
            }
        }

        if ($isAdminView && $role !== 'department_manager') {
            try {
                $deptBuilder = $db->table('department')->select('id, department_name, branch_id')->orderBy('department_name', 'ASC');
                if ($selectedBranchId !== null) {
                    $deptBuilder->where('branch_id', $selectedBranchId);
                }
                $departments = $deptBuilder->get()->getResultArray();
            } catch (\Throwable $e) {
                try {
                    $departments = $db->table('department')->select('id, department_name')->orderBy('department_name', 'ASC')->get()->getResultArray();
                } catch (\Throwable $e2) {}
            }
        }

        $records = $this->fetchLateAttendanceRecords($db, $selectedDate, $isAdminView, $userId, $selectedBranchId, $selectedDepartmentId);

        // Compute late summary counts and formatted duration breakdown
        $uniqueUserIds = [];
        $totalLateMinutes = 0;
        $maxLateMinutes = 0;
        foreach ($records as &$rec) {
            $uid = (int) ($rec['user_id'] ?? 0);
            if ($uid > 0) {
                $uniqueUserIds[$uid] = true;
            }
            $lateMins = max(0, (int) ($rec['late_minutes'] ?? 0));
            if ($lateMins === 0 && !empty($rec['check_in_time']) && !empty($rec['shift_start_time'])) {
                $checkInTs = strtotime($rec['check_in_time']);
                $shiftStartTs = strtotime($selectedDate . ' ' . $rec['shift_start_time']);
                $graceMins = max(0, (int) ($rec['shift_grace_minutes'] ?? 0));
                if ($checkInTs !== false && $shiftStartTs !== false && $checkInTs > ($shiftStartTs + $graceMins * 60)) {
                    $lateMins = (int) floor(($checkInTs - $shiftStartTs) / 60);
                }
            }
            $rec['computed_late_minutes'] = $lateMins;
            $totalLateMinutes += $lateMins;
            if ($lateMins > $maxLateMinutes) {
                $maxLateMinutes = $lateMins;
            }
        }
        unset($rec);

        $recordCount = count($records);
        $summary = [
            'late_employees' => count($uniqueUserIds),
            'late_punches'   => $recordCount,
            'avg_late_mins'  => $recordCount > 0 ? (int) round($totalLateMinutes / $recordCount) : 0,
            'max_late_mins'  => $maxLateMinutes,
        ];

        return view('attendance/late_attendance', [
            'records'              => $records,
            'selectedDate'         => $selectedDate,
            'today'                => $today,
            'yesterday'            => $yesterday,
            'role'                 => $role,
            'isAdminView'          => $isAdminView,
            'branches'             => $branches,
            'departments'          => $departments,
            'selectedBranchId'     => $selectedBranchId,
            'selectedDepartmentId' => $selectedDepartmentId,
            'summary'              => $summary,
        ]);
    }

    /**
     * Query late check-in records for a given date with branch/department/role scoping.
     */
    private function fetchLateAttendanceRecords($db, string $selectedDate, bool $isAdminView, int $userId, ?int $branchId, ?int $departmentId): array
    {
        $binds = [$selectedDate];
        $whereSql = '';
        if (!$isAdminView) {
            $whereSql .= ' AND a.user_id = ?';
            $binds[] = $userId;
        }
        if ($branchId !== null) {
            $whereSql .= ' AND COALESCE(NULLIF(a.branch_id, 0), u.branch_id) = ?';
            $binds[] = $branchId;
        }
        if ($departmentId !== null) {
            $whereSql .= ' AND ui.department_id = ?';
            $binds[] = $departmentId;
        }

        $records = [];
        try {
            $sql = "SELECT a.id, a.user_id, a.date, a.check_in_time, a.check_out_time, a.status,
                           a.is_late, a.late_minutes, a.checkin_method, a.shift_id,
                           COALESCE(NULLIF(a.branch_id, 0), u.branch_id) AS effective_branch_id,
                           u.username, ui.employee_id AS emp_code, ui.firstname, ui.lastname, ui.profile_image,
                           ui.department_id, b.name AS branch_name, d.department_name,
                           s.shift_name, s.start_time AS shift_start_time, s.end_time AS shift_end_time,
                           s.grace_minutes AS shift_grace_minutes
                    FROM attendance a
                    LEFT JOIN users u ON u.id = a.user_id
                    LEFT JOIN user_info ui ON ui.user_id = a.user_id
                    LEFT JOIN branches b ON b.id = COALESCE(NULLIF(a.branch_id, 0), u.branch_id)
                    LEFT JOIN department d ON d.id = ui.department_id
                    LEFT JOIN shifts s ON s.id = a.shift_id
                    WHERE a.date = ?
                      AND (a.is_late = 1 OR a.late_minutes > 0)
                      {$whereSql}
                    ORDER BY a.late_minutes DESC, a.check_in_time ASC";
            $records = $db->query($sql, $binds)->getResultArray();
        } catch (\Throwable $e) {
            // Fallback query in case shifts table is unavailable in this environment
            try {
                $sqlFallback = "SELECT a.id, a.user_id, a.date, a.check_in_time, a.check_out_time, a.status,
                                       a.is_late, a.late_minutes, a.checkin_method, a.shift_id,
                                       COALESCE(NULLIF(a.branch_id, 0), u.branch_id) AS effective_branch_id,
                                       u.username, ui.employee_id AS emp_code, ui.firstname, ui.lastname, ui.profile_image,
                                       ui.department_id, b.name AS branch_name, d.department_name,
                                       NULL AS shift_name, NULL AS shift_start_time, NULL AS shift_end_time,
                                       0 AS shift_grace_minutes
                                FROM attendance a
                                LEFT JOIN users u ON u.id = a.user_id
                                LEFT JOIN user_info ui ON ui.user_id = a.user_id
                                LEFT JOIN branches b ON b.id = COALESCE(NULLIF(a.branch_id, 0), u.branch_id)
                                LEFT JOIN department d ON d.id = ui.department_id
                                WHERE a.date = ?
                                  AND (a.is_late = 1 OR a.late_minutes > 0)
                                  {$whereSql}
                                ORDER BY a.late_minutes DESC, a.check_in_time ASC";
                $records = $db->query($sqlFallback, $binds)->getResultArray();
            } catch (\Throwable $e2) {
                $records = [];
            }
        }

        // Backfill assigned shift info if attendance.shift_id was null
        $missingShiftUsers = [];
        foreach ($records as $rec) {
            if (empty($rec['shift_name']) && !empty($rec['user_id'])) {
                $missingShiftUsers[] = (int) $rec['user_id'];
            }
        }
        $missingShiftUsers = array_values(array_unique($missingShiftUsers));
        if (!empty($missingShiftUsers)) {
            try {
                $placeholders = implode(',', array_fill(0, count($missingShiftUsers), '?'));
                $shiftBinds = array_merge($missingShiftUsers, [$selectedDate, $selectedDate]);
                $esRows = $db->query("
                    SELECT es.employee_id, s.shift_name, s.start_time, s.end_time, s.grace_minutes
                    FROM employee_shifts es
                    INNER JOIN shifts s ON s.id = es.shift_id
                    WHERE es.employee_id IN ({$placeholders})
                      AND es.effective_from <= ?
                      AND (es.effective_to IS NULL OR es.effective_to >= ?)
                    ORDER BY es.effective_from DESC, es.id DESC
                ", $shiftBinds)->getResultArray();

                $shiftByUser = [];
                foreach ($esRows as $sr) {
                    $eid = (int) ($sr['employee_id'] ?? 0);
                    if ($eid > 0 && !isset($shiftByUser[$eid])) {
                        $shiftByUser[$eid] = $sr;
                    }
                }
                foreach ($records as &$rec) {
                    $uid = (int) ($rec['user_id'] ?? 0);
                    if (empty($rec['shift_name']) && isset($shiftByUser[$uid])) {
                        $rec['shift_name'] = $shiftByUser[$uid]['shift_name'];
                        $rec['shift_start_time'] = $shiftByUser[$uid]['start_time'];
                        $rec['shift_end_time'] = $shiftByUser[$uid]['end_time'];
                        $rec['shift_grace_minutes'] = $shiftByUser[$uid]['grace_minutes'];
                    }
                }
                unset($rec);
            } catch (\Throwable $e) {}
        }

        return $records;
    }

    public function adminMissingPunchOutCheckout()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        if (!in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Forbidden'])->setStatusCode(403);
        }

        $attendanceId = (int)($this->request->getPost('attendance_id') ?? 0);
        $checkOutTime = trim((string)($this->request->getPost('check_out_time') ?? ''));

        if ($attendanceId <= 0 || !preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $checkOutTime)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid attendance ID or check-out time.'])->setStatusCode(400);
        }

        if (strlen($checkOutTime) === 5) {
            $checkOutTime .= ':00';
        }

        $db = \Config\Database::connect();
        $db->table('attendance')->where('id', $attendanceId)->update([
            'check_out_time' => $checkOutTime,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Check-out time updated successfully.',
        ]);
    }

    public function addAttendancePage()
    {
        if (!$this->authService->check()) {
            return redirect()->to('/login');
        }
        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        if (!in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            return redirect()->to('/dashboard');
        }

        $db = \Config\Database::connect();
        $branches = [];
        $departments = [];
        $employees = [];

        try {
            $branches = $db->table('branches')->select('id, name AS branch_name')->where('deleted_at IS NULL')->orderBy('name', 'ASC')->get()->getResultArray();
        } catch (\Throwable $e) {
            try {
                $branches = $db->table('branches')->select('id, name AS branch_name')->orderBy('name', 'ASC')->get()->getResultArray();
            } catch (\Throwable $e2) {}
        }

        try {
            $departments = $db->table('department')->select('id, department_name, branch_id')->orderBy('department_name', 'ASC')->get()->getResultArray();
        } catch (\Throwable $e) {
            try {
                $departments = $db->table('department')->select('id, department_name')->orderBy('department_name', 'ASC')->get()->getResultArray();
            } catch (\Throwable $e2) {}
        }

        try {
            $employees = $db->query("
                SELECT u.id, u.username, u.branch_id, ui.department_id, ui.firstname, ui.lastname
                FROM users u
                LEFT JOIN user_info ui ON ui.user_id = u.id
                WHERE u.is_deleted = 0 AND u.role != 'admin'
                ORDER BY ui.firstname ASC, u.username ASC
            ")->getResultArray();
        } catch (\Throwable $e) {}

        return view('attendance/add_attendance', [
            'branches' => $branches,
            'departments' => $departments,
            'employees' => $employees,
            'currentMonth' => date('Y-m'),
        ]);
    }

    public function addAttendanceData()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $employeeId = (int)($this->request->getGet('employee_id') ?? 0);
        $monthParam = trim((string)($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            $monthParam = date('Y-m');
        }

        if ($employeeId <= 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select an employee.'])->setStatusCode(400);
        }

        [$year, $month] = array_map('intval', explode('-', $monthParam));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);

        $db = \Config\Database::connect();
        $attendanceRows = [];
        try {
            $rows = $db->table('attendance')
                ->where('user_id', $employeeId)
                ->where('date >=', $startDate)
                ->where('date <=', $endDate)
                ->get()->getResultArray();
            foreach ($rows as $r) {
                $attendanceRows[$r['date']] = $r;
            }
        } catch (\Throwable $e) {}

        $holidays = [];
        try {
            $hRows = $db->table('holiday_calendar')
                ->where('holiday_date >=', $startDate)
                ->where('holiday_date <=', $endDate)
                ->get()->getResultArray();
            foreach ($hRows as $h) {
                $holidays[$h['holiday_date']] = $h['title'] ?? 'Holiday';
            }
        } catch (\Throwable $e) {}

        $presentDays = 0;
        $weekOffs = 0;
        $holidayCount = count($holidays);
        $lateInCount = 0;
        $totalMinutes = 0;

        $days = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $dow = (int)date('N', strtotime($dateStr)); // 1=Mon .. 7=Sun
            $rec = $attendanceRows[$dateStr] ?? null;
            $isSunday = ($dow === 7);
            $isHoliday = isset($holidays[$dateStr]);

            if ($isSunday) {
                $weekOffs++;
            }

            $effMinutes = 0;
            if ($rec) {
                if (!empty($rec['check_in_time']) && !empty($rec['check_out_time'])) {
                    $t1 = strtotime($dateStr . ' ' . $rec['check_in_time']);
                    $t2 = strtotime($dateStr . ' ' . $rec['check_out_time']);
                    if ($t2 > $t1) {
                        $effMinutes = (int)round(($t2 - $t1) / 60);
                        $totalMinutes += $effMinutes;
                    }
                    $presentDays++;
                } elseif (!empty($rec['check_in_time'])) {
                    $presentDays++;
                }
                if (!empty($rec['is_late']) || (!empty($rec['late_minutes']) && (int)$rec['late_minutes'] > 0)) {
                    $lateInCount++;
                }
            }

            $days[] = [
                'date' => $dateStr,
                'day' => sprintf('%02d', $d),
                'month_short' => date('M', strtotime($dateStr)),
                'dow' => $dow,
                'is_sunday' => $isSunday,
                'is_holiday' => $isHoliday,
                'holiday_title' => $holidays[$dateStr] ?? null,
                'attendance_id' => $rec['id'] ?? null,
                'check_in_time' => $rec['check_in_time'] ?? null,
                'check_out_time' => $rec['check_out_time'] ?? null,
                'status' => $rec['status'] ?? null,
                'is_late' => !empty($rec['is_late']),
                'effective_str' => $effMinutes > 0 ? sprintf('%d hr %02d min', intdiv($effMinutes, 60), $effMinutes % 60) : '-',
            ];
        }

        $workingDays = max(0, $daysInMonth - $weekOffs - $holidayCount);

        return $this->response->setJSON([
            'status' => 'success',
            'summary' => [
                'cycle_days' => $daysInMonth,
                'working_days' => $workingDays,
                'present_days' => $presentDays,
                'week_offs' => $weekOffs,
                'holidays' => $holidayCount,
                'total_hours_str' => sprintf('%d hr %02d min', intdiv($totalMinutes, 60), $totalMinutes % 60),
                'total_late_in' => $lateInCount,
            ],
            'days' => $days,
        ]);
    }

    public function saveAddAttendance()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        if (!in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Forbidden'])->setStatusCode(403);
        }

        $employeeId = (int)($this->request->getPost('employee_id') ?? 0);
        $date = trim((string)($this->request->getPost('date') ?? ''));
        $checkIn = trim((string)($this->request->getPost('check_in_time') ?? ''));
        $checkOut = trim((string)($this->request->getPost('check_out_time') ?? ''));
        $status = trim((string)($this->request->getPost('status') ?? 'Present'));

        if ($employeeId <= 0 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid employee or date.'])->setStatusCode(400);
        }

        if ($checkIn !== '' && strlen($checkIn) === 5) $checkIn .= ':00';
        if ($checkOut !== '' && strlen($checkOut) === 5) $checkOut .= ':00';

        $db = \Config\Database::connect();
        $existing = $db->table('attendance')->where('user_id', $employeeId)->where('date', $date)->get()->getRowArray();

        $isAbsent = (strtolower($status) === 'absent');
        $payload = [
            'user_id' => $employeeId,
            'date' => $date,
            'check_in_time' => (!$isAbsent && $checkIn !== '') ? $checkIn : null,
            'check_out_time' => (!$isAbsent && $checkOut !== '') ? $checkOut : null,
            'status' => $status !== '' ? $status : 'Present',
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        if ($existing) {
            $db->table('attendance')->where('id', $existing['id'])->update($payload);
        } else {
            $payload['created_at'] = date('Y-m-d H:i:s');
            $db->table('attendance')->insert($payload);
        }

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Attendance saved successfully.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    private function getAttendanceFilterLists(): array
    {
        $db = \Config\Database::connect();
        $branches = [];
        $departments = [];
        $employees = [];

        try {
            $branches = $db->table('branches')->select('id, name AS branch_name')->where('deleted_at IS NULL')->orderBy('name', 'ASC')->get()->getResultArray();
        } catch (\Throwable $e) {}

        try {
            $departments = $db->table('department')->select('id, department_name, branch_id')->orderBy('department_name', 'ASC')->get()->getResultArray();
        } catch (\Throwable $e) {
            try {
                $departments = $db->table('department')->select('id, department_name')->orderBy('department_name', 'ASC')->get()->getResultArray();
            } catch (\Throwable $e2) {}
        }

        try {
            $employees = $db->query("
                SELECT u.id, u.username, u.branch_id, u.is_deleted, ui.department_id, ui.firstname, ui.lastname
                FROM users u
                LEFT JOIN user_info ui ON ui.user_id = u.id
                WHERE u.role != 'admin'
                ORDER BY ui.firstname ASC, u.username ASC
            ")->getResultArray();
        } catch (\Throwable $e) {}

        return [$branches, $departments, $employees];
    }

    public function monthlyAttendancePage()
    {
        if (!$this->authService->check()) return redirect()->to('/login');
        [$branches, $departments, $employees] = $this->getAttendanceFilterLists();
        return view('attendance/monthly_attendance', [
            'branches' => $branches,
            'departments' => $departments,
            'employees' => $employees,
            'currentMonth' => date('Y-m'),
        ]);
    }

    public function monthlyAttendanceData()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $employeeId = (int)($this->request->getGet('employee_id') ?? 0);
        $monthParam = trim((string)($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $monthParam)) $monthParam = date('Y-m');
        if ($employeeId <= 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select an employee.'])->setStatusCode(400);
        }

        [$year, $month] = array_map('intval', explode('-', $monthParam));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);

        $db = \Config\Database::connect();
        $branchRulesModel = new \App\Models\BranchRulesModel();
        $rules = $branchRulesModel->getRulesForUser($employeeId);
        if (empty($rules)) {
            $firstRule = $branchRulesModel->orderBy('id', 'ASC')->first();
            $rules = !empty($firstRule) ? $firstRule : $branchRulesModel->getDefaultRules();
        }
        $userInfoRow = $db->table('user_info')->select('joining_date')->where('user_id', $employeeId)->get()->getRowArray() ?? [];
        $joiningDate = !empty($userInfoRow['joining_date']) ? substr(trim((string) $userInfoRow['joining_date']), 0, 10) : null;
        if ($joiningDate && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $joiningDate)) {
            $joiningDate = null;
        }

        $attMap = [];
        try {
            foreach ($db->table('attendance')->where('user_id', $employeeId)->where('date >=', $startDate)->where('date <=', $endDate)->get()->getResultArray() as $r) {
                $attMap[substr((string) ($r['date'] ?? ''), 0, 10)] = $r;
            }
        } catch (\Throwable $e) {}

        $holidays = [];
        try {
            foreach ($db->table('holiday_calendar')->where('holiday_date >=', $startDate)->where('holiday_date <=', $endDate)->get()->getResultArray() as $h) {
                $holidays[substr((string) ($h['holiday_date'] ?? ''), 0, 10)] = $h['title'] ?? 'Holiday';
            }
        } catch (\Throwable $e) {}

        $leaveDates = [];
        $leavesCount = 0.0;
        try {
            $lvRows = $db->table('leaves')
                ->where('user_id', $employeeId)
                ->where('LOWER(status)', 'approved')
                ->where('start_date <=', $endDate)
                ->where('end_date >=', $startDate)
                ->get()
                ->getResultArray();
            foreach ($lvRows as $lv) {
                $ls = max($startDate, substr((string) $lv['start_date'], 0, 10));
                $le = min($endDate, substr((string) $lv['end_date'], 0, 10));
                $isHdLeave = (isset($lv['leave_duration']) && $lv['leave_duration'] === 'half_day');
                $curTs = strtotime($ls);
                $endTs = strtotime($le);
                while ($curTs <= $endTs) {
                    $ds = date('Y-m-d', $curTs);
                    $leaveDates[$ds] = $isHdLeave ? 0.5 : 1.0;
                    $curTs = strtotime('+1 day', $curTs);
                }
            }
        } catch (\Throwable $e) {}

        // Precompute configured Saturday week-offs (only when saturday_off_enabled = 1)
        $saturdayOffMap = [];
        if (($rules['saturday_off_enabled'] ?? 0) == 1) {
            $satType = (string) ($rules['saturday_off_type'] ?? 'all');
            $satPattern = array_filter(array_map('intval', explode(',', (string) ($rules['saturday_off_pattern'] ?? ''))), fn($w) => $w > 0);
            $satIdx = 0;
            for ($d = 1; $d <= $daysInMonth; $d++) {
                $ds = sprintf('%04d-%02d-%02d', $year, $month, $d);
                if ((int) date('N', strtotime($ds)) === 6) {
                    $satIdx++;
                    if (
                        $satType === 'all' ||
                        ($satType === 'alternate-even' && $satIdx % 2 === 0) ||
                        ($satType === 'alternate-odd' && $satIdx % 2 === 1) ||
                        ($satType === 'custom' && in_array($satIdx, $satPattern, true))
                    ) {
                        $saturdayOffMap[$ds] = true;
                    }
                }
            }
        }

        $todayIst = (new \DateTimeImmutable('now', new \DateTimeZone('Asia/Kolkata')))->format('Y-m-d');
        $includeHolidaysInWorkingDays = (($rules['include_holidays_in_working_days'] ?? 0) == 1);
        $sundayOffEnabled = (($rules['sunday_off'] ?? 1) == 1);

        $presentDays = 0;
        $absentDays = 0;
        $halfDays = 0;
        $weekOffs = 0;
        $holidayCountInWorking = 0;
        $lateIn = 0;
        $missingPunchOut = 0;
        $loggedMinutes = 0;
        $calendarDays = [];

        for ($d = 1; $d <= $daysInMonth; $d++) {
            $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
            $dow = (int) date('N', strtotime($dateStr)); // 1=Mon .. 7=Sun
            $isSundayOff = ($dow === 7 && $sundayOffEnabled);
            $isRuleWeekOff = ($isSundayOff || isset($saturdayOffMap[$dateStr]));
            $isHoliday = isset($holidays[$dateStr]);
            $rec = $attMap[$dateStr] ?? null;
            $recStatus = strtolower(trim((string) ($rec['status'] ?? '')));

            if ($isRuleWeekOff) {
                $weekOffs++;
            } elseif ($isHoliday && !$includeHolidaysInWorkingDays) {
                $holidayCountInWorking++;
            }

            $dayType = 'future';
            if ($rec && (!empty($rec['check_in_time']) || in_array($recStatus, ['present', 'half-day', 'half_day', 'half day', 'late', 'working'], true))) {
                if (in_array($recStatus, ['half-day', 'half_day', 'half day'], true)) {
                    $halfDays++;
                    $dayType = 'halfday';
                } else {
                    $presentDays++;
                    $dayType = 'present';
                }
                if (!empty($rec['check_in_time']) && !empty($rec['check_out_time'])) {
                    $t1 = strtotime($dateStr . ' ' . $rec['check_in_time']);
                    $t2 = strtotime($dateStr . ' ' . $rec['check_out_time']);
                    if ($t2 > $t1) $loggedMinutes += (int) round(($t2 - $t1) / 60);
                } elseif (!empty($rec['check_in_time'])) {
                    $missingPunchOut++;
                }
                if (!empty($rec['is_late']) || (!empty($rec['late_minutes']) && (int) $rec['late_minutes'] > 0)) {
                    $lateIn++;
                }
            } elseif ($isHoliday) {
                $dayType = 'holiday';
            } elseif ($isRuleWeekOff) {
                $dayType = 'weekoff';
            } elseif (isset($leaveDates[$dateStr])) {
                $leavesCount += $leaveDates[$dateStr];
                $dayType = 'leave';
            } elseif ($dateStr > $todayIst || ($joiningDate && $dateStr < $joiningDate)) {
                $dayType = 'future';
            } else {
                $absentDays++;
                $dayType = 'absent';
            }

            $calendarDays[] = [
                'day' => $d,
                'dow' => $dow,
                'type' => $dayType,
            ];
        }

        $workingDays = max(1, $daysInMonth - $weekOffs - $holidayCountInWorking);
        $reqHoursPerDay = (float) ($rules['working_hours_per_day'] ?? 8);
        $requiredMinutes = (int) round($workingDays * $reqHoursPerDay * 60);
        $pct = $requiredMinutes > 0 ? min(100, round(($loggedMinutes / $requiredMinutes) * 100)) : 0;
        $extraMinutes = max(0, $loggedMinutes - $requiredMinutes);
        $remainMinutes = max(0, $requiredMinutes - $loggedMinutes);

        $fmtHm = fn(int $m): string => sprintf('%02d:%02d', intdiv($m, 60), $m % 60);

        return $this->response->setJSON([
            'status' => 'success',
            'data' => [
                'fulfillment_pct' => $pct,
                'required_hours' => round($workingDays * $reqHoursPerDay) . ' hr',
                'logged_hours' => $fmtHm($loggedMinutes),
                'working_days' => $workingDays,
                'present_days' => $presentDays,
                'absent_days' => $absentDays,
                'half_days' => $halfDays,
                'extra_hours' => $fmtHm($extraMinutes),
                'remaining_hours' => $fmtHm($remainMinutes),
                'late_in' => $lateIn,
                'week_offs' => $weekOffs,
                'holidays' => count($holidays),
                'leaves' => $leavesCount,
                'missing_punch_out' => $missingPunchOut,
                'total_days' => $daysInMonth,
                'month_label' => date('F Y', strtotime($startDate)),
                'calendar_days' => $calendarDays,
            ]
        ]);
    }

    public function weeklyAttendancePage()
    {
        if (!$this->authService->check()) return redirect()->to('/login');
        [$branches, $departments, $employees] = $this->getAttendanceFilterLists();
        return view('attendance/weekly_attendance', [
            'branches' => $branches,
            'departments' => $departments,
            'employees' => $employees,
            'currentMonth' => date('Y-m'),
        ]);
    }

    public function weeklyAttendanceData()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $employeeId = (int)($this->request->getGet('employee_id') ?? 0);
        $monthParam = trim((string)($this->request->getGet('month') ?? date('Y-m')));
        if (!preg_match('/^\d{4}-\d{2}$/', $monthParam)) $monthParam = date('Y-m');
        if ($employeeId <= 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select an employee.'])->setStatusCode(400);
        }

        [$year, $month] = array_map('intval', explode('-', $monthParam));
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        $startDate = sprintf('%04d-%02d-01', $year, $month);
        $endDate = sprintf('%04d-%02d-%02d', $year, $month, $daysInMonth);

        $db = \Config\Database::connect();
        $attMap = [];
        try {
            foreach ($db->table('attendance')->where('user_id', $employeeId)->where('date >=', $startDate)->where('date <=', $endDate)->get()->getResultArray() as $r) {
                $attMap[$r['date']] = $r;
            }
        } catch (\Throwable $e) {}

        $weeks = [];
        $sr = 1;
        for ($startDay = 1; $startDay <= $daysInMonth; $startDay += 7) {
            $endDay = min($daysInMonth, $startDay + 6);
            $wStart = sprintf('%04d-%02d-%02d', $year, $month, $startDay);
            $wEnd = sprintf('%04d-%02d-%02d', $year, $month, $endDay);

            $workedMin = 0;
            $workingDaysInWeek = 0;
            $history = [];

            for ($d = $startDay; $d <= $endDay; $d++) {
                $dateStr = sprintf('%04d-%02d-%02d', $year, $month, $d);
                if ((int)date('N', strtotime($dateStr)) !== 7) {
                    $workingDaysInWeek++;
                }
                $rec = $attMap[$dateStr] ?? null;
                if ($rec && !empty($rec['check_in_time']) && !empty($rec['check_out_time'])) {
                    $t1 = strtotime($dateStr . ' ' . $rec['check_in_time']);
                    $t2 = strtotime($dateStr . ' ' . $rec['check_out_time']);
                    if ($t2 > $t1) $workedMin += (int)round(($t2 - $t1) / 60);
                }
                $history[] = [
                    'date' => date('d M Y', strtotime($dateStr)),
                    'check_in' => $rec['check_in_time'] ?? '-',
                    'check_out' => $rec['check_out_time'] ?? '-',
                    'status' => $rec['status'] ?? ((int)date('N', strtotime($dateStr)) === 7 ? 'Week Off' : 'Absent'),
                ];
            }

            $targetMin = $workingDaysInWeek * 8 * 60;
            $extraMin = max(0, $workedMin - $targetMin);
            $fewerMin = max(0, $targetMin - $workedMin);
            $fmt = fn(int $m): string => sprintf('%02d:%02d', intdiv($m, 60), $m % 60);

            $weeks[] = [
                'sr' => $sr++,
                'range_label' => date('d F Y', strtotime($wStart)) . ' - ' . date('d F Y', strtotime($wEnd)),
                'weekly_hours' => ($workingDaysInWeek * 8) . ' hr',
                'working_hours' => $fmt($workedMin),
                'extra_hours' => $fmt($extraMin),
                'fewer_hours' => $fmt($fewerMin),
                'history' => $history,
            ];
        }

        return $this->response->setJSON(['status' => 'success', 'weeks' => $weeks]);
    }

    private function ensureMissingPunchOutRequestsTable(): void
    {
        $db = \Config\Database::connect();
        $db->query("CREATE TABLE IF NOT EXISTS missing_punch_out_requests (
            id INT AUTO_INCREMENT PRIMARY KEY,
            attendance_id INT NOT NULL,
            user_id INT NOT NULL,
            branch_id INT NULL,
            date DATE NOT NULL,
            requested_check_out_time TIME NOT NULL,
            reason VARCHAR(255) NULL,
            status VARCHAR(20) NOT NULL DEFAULT 'Pending',
            approved_by INT NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        )");
    }

    public function missingPunchOutRequestsPage()
    {
        if (!$this->authService->check()) return redirect()->to('/login');
        $this->ensureMissingPunchOutRequestsTable();

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        $userId = (int)($user->sub ?? 0);
        $isAdminView = in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager']);

        $db = \Config\Database::connect();
        $userRow = $db->table('users')->select('branch_id')->where('id', $userId)->get()->getRowArray();
        $userBranchId = (int)($userRow['branch_id'] ?? 0);

        $branches = [];
        try {
            $branches = $db->table('branches')->select('id, name AS branch_name')->where('deleted_at IS NULL')->orderBy('name', 'ASC')->get()->getResultArray();
        } catch (\Throwable $e) {}

        $filterBranchId = $this->request->getGet('branch_id');
        if (in_array($role, ['branch_admin', 'department_manager']) && $userBranchId > 0) {
            $filterBranchId = $userBranchId;
        } elseif ($filterBranchId === null || $filterBranchId === '') {
            $sessionBranch = $this->authService->getBranchId();
            $filterBranchId = $sessionBranch ? (int)$sessionBranch : '';
        } else {
            $filterBranchId = (int)$filterBranchId;
        }

        $missingRecords = [];
        $requests = [];

        if ($isAdminView) {
            $sql = "SELECT r.*, u.username, ui.firstname, ui.lastname, b.name AS branch_name, a.check_in_time
                    FROM missing_punch_out_requests r
                    LEFT JOIN users u ON u.id = r.user_id
                    LEFT JOIN user_info ui ON ui.user_id = r.user_id
                    LEFT JOIN branches b ON b.id = r.branch_id
                    LEFT JOIN attendance a ON a.id = r.attendance_id
                    WHERE 1=1";
            $binds = [];
            if (!empty($filterBranchId)) {
                $sql .= " AND r.branch_id = ?";
                $binds[] = (int)$filterBranchId;
            }
            $sql .= " ORDER BY CASE WHEN r.status = 'Pending' THEN 0 ELSE 1 END, r.created_at DESC";
            $requests = $db->query($sql, $binds)->getResultArray();
        } else {
            $today = date('Y-m-d');
            $missingRecords = $db->query("
                SELECT a.id, a.date, a.check_in_time
                FROM attendance a
                WHERE a.user_id = ?
                  AND a.date < ?
                  AND a.check_in_time IS NOT NULL
                  AND (a.check_out_time IS NULL OR a.check_out_time = '')
                ORDER BY a.date DESC
                LIMIT 30
            ", [$userId, $today])->getResultArray();

            $requests = $db->query("
                SELECT r.*, a.check_in_time
                FROM missing_punch_out_requests r
                LEFT JOIN attendance a ON a.id = r.attendance_id
                WHERE r.user_id = ?
                ORDER BY r.created_at DESC
            ", [$userId])->getResultArray();
        }

        $employees = [];
        if ($isAdminView) {
            $empBuilder = $db->table('users u')
                ->select('u.id, u.username, ui.firstname, ui.lastname, ui.employee_id AS emp_code')
                ->join('user_info ui', 'ui.user_id = u.id', 'left')
                ->where('u.is_deleted', 0)
                ->whereIn('u.role', ['hr', 'branch_admin', 'department_manager', 'employee']);
            if (!empty($filterBranchId)) {
                $empBuilder->where('u.branch_id', (int)$filterBranchId);
            }
            $employees = $empBuilder->orderBy('ui.firstname', 'ASC')->orderBy('u.username', 'ASC')->get()->getResultArray();
        }

        return view('attendance/missing_punch_out_requests', [
            'role' => $role,
            'isAdminView' => $isAdminView,
            'branches' => $branches,
            'filterBranchId' => $filterBranchId,
            'missingRecords' => $missingRecords,
            'requests' => $requests,
            'employees' => $employees,
        ]);
    }

    public function submitMissingPunchOutRequest()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }
        $this->ensureMissingPunchOutRequestsTable();

        $user = $this->authService->user();
        $loggedInUserId = (int)($user->sub ?? 0);
        $role = strtolower($user->role ?? 'employee');
        $isAdminRole = in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager']);

        $targetUserId = $loggedInUserId;
        $attendanceId = (int)($this->request->getPost('attendance_id') ?? 0);
        $postedEmpId = (int)($this->request->getPost('employee_id') ?? 0);
        $postedDate = trim((string)($this->request->getPost('date') ?? ''));
        $reqTime = trim((string)($this->request->getPost('requested_check_out_time') ?? ''));
        $reason = trim((string)($this->request->getPost('reason') ?? ''));

        if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $reqTime)) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select a valid punch-out time.'])->setStatusCode(400);
        }
        if (strlen($reqTime) === 5) $reqTime .= ':00';

        $db = \Config\Database::connect();
        if ($attendanceId > 0) {
            $att = $db->table('attendance')->where('id', $attendanceId)->where('user_id', $loggedInUserId)->get()->getRowArray();
            if (!$att) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Attendance record not found.'])->setStatusCode(404);
            }
            $userId = $loggedInUserId;
        } elseif ($isAdminRole && $postedEmpId > 0 && preg_match('/^\d{4}-\d{2}-\d{2}$/', $postedDate)) {
            $att = $db->table('attendance')
                ->where('user_id', $postedEmpId)
                ->where('date', $postedDate)
                ->orderBy('id', 'DESC')
                ->get()
                ->getRowArray();
            if ($att) {
                $attendanceId = (int)$att['id'];
            } else {
                $empBranch = $db->table('users')->select('branch_id')->where('id', $postedEmpId)->get()->getRowArray();
                $db->table('attendance')->insert([
                    'user_id' => $postedEmpId,
                    'branch_id' => $empBranch['branch_id'] ?? null,
                    'date' => $postedDate,
                    'check_in_time' => null,
                    'check_out_time' => null,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                $attendanceId = (int)$db->insertID();
                $att = ['id' => $attendanceId, 'date' => $postedDate];
            }
            $userId = $postedEmpId;
        } else {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select employee, date, and valid punch-out time.'])->setStatusCode(400);
        }
        $postedStatus = trim((string)($this->request->getPost('status') ?? 'Pending'));
        $status = ($isAdminRole && in_array($postedStatus, ['Pending', 'Approved'], true)) ? $postedStatus : 'Pending';
        $postedCheckIn = trim((string)($this->request->getPost('check_in_time') ?? ''));
        $checkInTime = null;
        if ($postedCheckIn !== '' && preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $postedCheckIn)) {
            $checkInTime = strlen($postedCheckIn) === 5 ? $postedCheckIn . ':00' : $postedCheckIn;
        }

        $uRow = $db->table('users')->select('branch_id')->where('id', $userId)->get()->getRowArray();

        $db->table('missing_punch_out_requests')->insert([
            'attendance_id' => $attendanceId,
            'user_id' => $userId,
            'branch_id' => $uRow['branch_id'] ?? null,
            'date' => $att['date'],
            'requested_check_out_time' => $reqTime,
            'reason' => $reason,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        if ($isAdminRole && ($status === 'Approved' || $checkInTime !== null)) {
            $attUpdate = ['updated_at' => date('Y-m-d H:i:s')];
            if ($status === 'Approved') {
                $attUpdate['check_out_time'] = $reqTime;
            }
            if ($checkInTime !== null) {
                $attUpdate['check_in_time'] = $checkInTime;
            }
            $db->table('attendance')->where('id', $attendanceId)->update($attUpdate);
        }

        try {
            $empRow = $db->table('user_info')->select('firstname, lastname')->where('user_id', $userId)->get()->getRowArray();
            $empName = trim(($empRow['firstname'] ?? '') . ' ' . ($empRow['lastname'] ?? '')) ?: ('Employee #' . $userId);
            $admins = $db->table('users')->select('id')->where('is_deleted', 0)->whereIn('role', ['admin', 'global_hr', 'hr'])->get()->getResultArray();
            $notifData = json_encode([
                'title' => 'Missing Punch Out Request',
                'message' => $empName . ' requested punch-out for ' . date('d M Y', strtotime($att['date'])) . ' at ' . date('h:i A', strtotime($reqTime)) . '.',
                'url' => '/missing-punch-out-requests',
            ]);
            foreach ($admins as $adm) {
                $db->table('notifications')->insert([
                    'sender_id' => $userId,
                    'recipient_id' => (int)$adm['id'],
                    'data' => $notifData,
                    'is_read' => 0,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        } catch (\Throwable $e) {}

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Punch-out request submitted.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function actionMissingPunchOutRequest()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }
        $this->ensureMissingPunchOutRequestsTable();

        $user = $this->authService->user();
        $role = strtolower($user->role ?? 'employee');
        if (!in_array($role, ['admin', 'global_hr', 'hr', 'branch_admin', 'department_manager'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Forbidden'])->setStatusCode(403);
        }

        $reqId = (int)($this->request->getPost('request_id') ?? 0);
        $action = strtolower(trim((string)($this->request->getPost('action') ?? '')));
        if ($reqId <= 0 || !in_array($action, ['approve', 'reject'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid request.'])->setStatusCode(400);
        }

        $db = \Config\Database::connect();
        $req = $db->table('missing_punch_out_requests')->where('id', $reqId)->get()->getRowArray();
        if (!$req) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Request not found.'])->setStatusCode(404);
        }

        if ($action === 'approve') {
            $customTime = trim((string)($this->request->getPost('check_out_time') ?? ''));
            if (preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $customTime)) {
                if (strlen($customTime) === 5) $customTime .= ':00';
            } else {
                $customTime = $req['requested_check_out_time'];
            }
            $db->table('attendance')->where('id', $req['attendance_id'])->update([
                'check_out_time' => $customTime,
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
            $db->table('missing_punch_out_requests')->where('id', $reqId)->update([
                'requested_check_out_time' => $customTime,
                'status' => 'Approved',
                'approved_by' => (int)($user->sub ?? 0),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } else {
            $db->table('missing_punch_out_requests')->where('id', $reqId)->update([
                'status' => 'Rejected',
                'approved_by' => (int)($user->sub ?? 0),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }

        try {
            $adminId = (int)($user->sub ?? 0);
            $msg = $action === 'approve'
                ? 'Your missing punch-out request for ' . date('d M Y', strtotime($req['date'])) . ' was accepted and punch-out is done (' . date('h:i A', strtotime($customTime)) . ').'
                : 'Your missing punch-out request for ' . date('d M Y', strtotime($req['date'])) . ' was rejected.';
            $db->table('notifications')->insert([
                'sender_id' => $adminId,
                'recipient_id' => (int)$req['user_id'],
                'data' => json_encode([
                    'title' => $action === 'approve' ? 'Punch-Out Request Approved' : 'Punch-Out Request Rejected',
                    'message' => $msg,
                    'url' => '/missing-punch-out-requests',
                ]),
                'is_read' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {}

        return $this->response->setJSON([
            'status' => 'success',
            'message' => $action === 'approve' ? 'Punch-out approved and updated.' : 'Request rejected.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    public function missingPunchOutRequestCount()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['count' => 0]);
        }
        $count = 0;
        try {
            $db = \Config\Database::connect();
            $count = (int)($db->query("SELECT COUNT(*) AS cnt FROM missing_punch_out_requests WHERE LOWER(status) = 'pending'")->getRowArray()['cnt'] ?? 0);
        } catch (\Throwable $e) {
            $count = 0;
        }
        return $this->response->setJSON(['count' => $count]);
    }

    public function employeeLeaveBalancePage()
    {
        if (!$this->authService->check()) return redirect()->to('/login');
        [$branches, $departments, $employees] = $this->getAttendanceFilterLists();
        $db = \Config\Database::connect();
        $leaveTypes = [];
        try {
            $leaveTypes = $db->table('leave_type')->select('id, leave_type')->orderBy('leave_type', 'ASC')->get()->getResultArray();
        } catch (\Throwable $e) {}

        return view('leaves/employee_leave_balance', [
            'branches' => $branches,
            'departments' => $departments,
            'employees' => $employees,
            'leaveTypes' => $leaveTypes,
            'currentYear' => (int)date('Y'),
        ]);
    }

    public function employeeLeaveBalanceData()
    {
        if (!$this->authService->check()) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Unauthorized'])->setStatusCode(401);
        }

        $employeeId = (int)($this->request->getGet('employee_id') ?? 0);
        $leaveTypeId = (int)($this->request->getGet('leave_type_id') ?? 0);
        $year = (int)($this->request->getGet('year') ?? date('Y'));
        if ($employeeId <= 0) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Please select an employee.'])->setStatusCode(400);
        }

        $db = \Config\Database::connect();
        $groupInfo = null;
        if ($db->tableExists('leave_group_employees') && $db->tableExists('leave_group_items')) {
            try {
                \App\Models\LeaveGroupModel::ensureTablesExist();
                $groupInfo = (new \App\Models\EmployeeLeaveBalanceModel())->getEmployeeGroupLeaveTypes($employeeId, $year);
            } catch (\Throwable $e) {
                $groupInfo = null;
            }
        }

        $rows = [];
        $totAssign = 0;
        $totRemain = 0;
        $totUsed = 0;
        $totUnpaid = 0;
        $totCarry = 0;

        if ($groupInfo && !empty($groupInfo['has_group'])) {
            $idx = 0;
            foreach ($groupInfo['items'] as $item) {
                $ltId = (int) $item['leave_type_id'];
                if ($leaveTypeId > 0 && $ltId !== $leaveTypeId) {
                    continue;
                }
                $assign = (float) ($item['allocated_days'] ?? 0);
                $carry  = (float) ($item['carry_forward_days'] ?? 0);
                $used   = (float) ($item['used_days'] ?? 0);
                $avail  = $assign + $carry;
                $remain = max(0.0, $avail - $used);
                $unpaid = max(0.0, $used - $avail);

                $totAssign += $assign;
                $totRemain += $remain;
                $totUsed   += $used;
                $totUnpaid += $unpaid;
                $totCarry  += $carry;

                $rows[] = [
                    'sr' => ++$idx,
                    'leave_type' => $item['leave_type'],
                    'assign_leaves' => $assign,
                    'remaining_paid' => $remain,
                    'used_paid' => min($avail, $used),
                    'unpaid' => $unpaid,
                    'payout' => '0.00',
                    'carry_forward' => number_format($carry, 2, '.', ''),
                ];
            }
        } else {
            $ltBuilder = $db->table('leave_type');
            if ($leaveTypeId > 0) {
                $ltBuilder->where('id', $leaveTypeId);
            }
            $leaveTypes = $ltBuilder->orderBy('leave_type', 'ASC')->get()->getResultArray();

            foreach ($leaveTypes as $idx => $lt) {
                $ltId = (int)$lt['id'];
                $assign = (float)($lt['number_of_leaves'] ?? 0);
                $used = 0.0;
                try {
                    $q = $db->query("
                        SELECT COALESCE(SUM(no_of_day), 0) AS used_days
                        FROM leaves
                        WHERE user_id = ? AND leave_id = ? AND LOWER(status) = 'approved'
                          AND YEAR(start_date) = ?
                    ", [$employeeId, $ltId, $year])->getRowArray();
                    $used = (float)($q['used_days'] ?? 0);
                } catch (\Throwable $e) {}

                $remain = max(0.0, $assign - $used);
                $unpaid = max(0.0, $used - $assign);

                $totAssign += $assign;
                $totRemain += $remain;
                $totUsed += $used;
                $totUnpaid += $unpaid;

                $rows[] = [
                    'sr' => $idx + 1,
                    'leave_type' => $lt['leave_type'],
                    'assign_leaves' => $assign,
                    'remaining_paid' => $remain,
                    'used_paid' => min($assign, $used),
                    'unpaid' => $unpaid,
                    'payout' => '0.00',
                    'carry_forward' => '0.00',
                ];
            }
        }

        return $this->response->setJSON([
            'status' => 'success',
            'group_name' => $groupInfo['group']['name'] ?? null,
            'rows' => $rows,
            'summary' => [
                'assign' => $totAssign,
                'remaining' => $totRemain,
                'used' => $totUsed,
                'unpaid' => $totUnpaid,
                'payout' => 0,
                'carry_forward' => $totCarry,
            ],
        ]);
    }

    public function idCardTemplatesPage()
    {
        return $this->renderIdCards(false);
    }

    public function allocateIdCardPage()
    {
        return $this->renderIdCards(true);
    }

    private function renderIdCards(bool $allocate)
    {
        $user = $this->authService->check();
        if (!$user) {
            return redirect()->to('/login');
        }
        if (!in_array($user->role, ['admin', 'global_hr', 'hr', 'branch_admin'], true)) {
            return $this->response->setStatusCode(403)->setBody('Access denied.');
        }

        $employees = db_connect()->table('users u')
            ->select('u.id, u.username, ui.firstname, ui.lastname, ui.employee_id, ui.contact_number AS phone, ui.profile_image,
                b.id AS branch_id, b.name AS branch_name, d.id AS department_id, d.department_name, des.designation_name')
            ->join('user_info ui', 'ui.user_id = u.id')
            ->join('department d', new \CodeIgniter\Database\RawSql('d.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)'), 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin');

        $branchId = $this->authService->getBranchId();
        if ($user->role === 'branch_admin' && !$branchId) {
            return $this->response->setStatusCode(403)->setBody('No branch is assigned to this account.');
        }
        if ($branchId) {
            $employees->where('u.branch_id', $branchId);
        }

        return view('id_card/templates', [
            'employees' => $employees->orderBy('ui.firstname')->orderBy('ui.lastname')->orderBy('u.username')->get()->getResultArray(),
            'allocate' => $allocate,
        ]);
    }

    public function employeeQrProfile($id = null)
    {
        $empId = (int)$id;
        $db = \Config\Database::connect();
        $emp = null;
        try {
            $emp = $db->query("
                SELECT u.id, u.username, u.email, ui.firstname, ui.lastname, ui.contact_number AS phone, ui.profile_image,
                       ui.joining_date, d.department_name, des.designation_name, b.name AS branch_name
                FROM users u
                LEFT JOIN user_info ui ON ui.user_id = u.id
                LEFT JOIN department d ON d.id = ui.department_id
                LEFT JOIN designation des ON des.id = ui.designation_id
                LEFT JOIN branches b ON b.id = u.branch_id
                WHERE u.id = ?
                LIMIT 1
            ", [$empId])->getRowArray();
        } catch (\Throwable $e) {}

        return view('id_card/qr_profile', ['emp' => $emp]);
    }
}
