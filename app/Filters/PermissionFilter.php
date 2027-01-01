<?php

namespace App\Filters;

use App\Services\AuthService;
use App\Services\PermissionService;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    /**
     * Map URL path prefixes to module keys in PermissionService.
     * Employee self-service routes (e.g. /resignation, /resignation/my-handover, /dashboard)
     * are intentionally excluded so employees always keep access to their own data.
     */
    private const ROUTE_MODULE_MAP = [
        'empview'                    => 'employees',
        'employee'                   => 'employees',
        'add-employee'               => 'employees',
        'organization-tree'          => 'organization_tree',
        'gadget-management'          => 'employees',
        'gadget-assign'              => 'employees',
        'b2b'                        => 'b2b_employees',
        'branchview'                 => 'branches',
        'branch'                     => 'branches',
        'branches'                   => 'branches',
        'departmentview'             => 'departments',
        'department-managers'        => 'departments',
        'department'                 => 'departments',
        'staff-transfer'             => 'staff_transfer',
        'api/staff-transfer'         => 'staff_transfer',
        'attendanceview'             => 'attendance',
        'timesheet'                  => 'attendance',
        'attendance-requests'        => 'attendance',
        'missing-punch-out'          => 'attendance',
        'additional-attendance'      => 'attendance',
        'shift-change-requests'      => 'attendance',
        'leaveview'                  => 'leaves',
        'payrollview'                => 'payroll',
        'payroll'                    => 'payroll',
        'financial-dashboard'        => 'payroll',
        'manageIncentive'            => 'payroll',
        'incentive-policies'         => 'payroll',
        'salaryStructure'            => 'payroll',
        'direct-payroll'             => 'payroll',
        'recruitment'                => 'recruitment',
        'ats'                        => 'recruitment',
        'candidates'                 => 'recruitment',
        'performance'                => 'performance',
        'training'                   => 'training',
        'task'                       => 'task',
        'tasks'                      => 'task',
        'expense'                    => 'expense',
        'expenses'                   => 'expense',
        'announcements'              => 'announcements',
        'announcement'               => 'announcements',
        'complaints'                 => 'complaints',
        'complaint'                  => 'complaints',
        'all-empof-month'            => 'eom',
        'addemp-month-performance'   => 'eom',
        'emp-month-view'             => 'eom',
        'exprience-templates-view'   => 'experience_letter',
        'generate-letter'            => 'experience_letter',
        'increment-letter-template'  => 'experience_letter',
        'resignation/manager'        => 'resignation',
        'resignation/clearance'      => 'resignation',
        'resignation/hr'             => 'resignation',
        'chat'                       => 'chat',
        'api/chat'                   => 'chat',
        'salaryReport'               => 'reports',
        'attendanceReport'           => 'reports',
        'performReport'              => 'reports',
        'report/'                    => 'reports',
        'id-card-templates'          => 'settings',
        'settings/'                  => 'settings',
        'shifts'                     => 'settings',
        'holiday'                    => 'settings',
        'notification-settings'      => 'settings',
        'chat-settings'              => 'settings',
        'offer-templates-view'       => 'settings',
        'digital-signature'          => 'settings',
        'multi-branch-permissions'   => 'settings',
        'theme-settings'             => 'settings',
        'locationview'               => 'settings',
        'addressview'                => 'settings',
        'SMTPemail'                  => 'settings',
        'view-rules'                 => 'settings',
        'countryview'                => 'masters',
        'stateView'                  => 'masters',
        'cityview'                   => 'masters',
        'designationview'            => 'masters',
        'leavetypeview'              => 'masters',
    ];

    public function before(RequestInterface $request, $arguments = null)
    {
        $authService = new AuthService($request);
        $user = $authService->check();
        if (!$user || PermissionService::isAdmin($user)) {
            return null;
        }

        $path = trim($request->getUri()->getPath(), '/');
        if ($path === '') {
            return null;
        }

        $matchedModule = null;
        foreach (self::ROUTE_MODULE_MAP as $prefix => $module) {
            if ($path === $prefix || str_starts_with($path, rtrim($prefix, '/') . '/')) {
                $matchedModule = $module;
                break;
            }
        }

        if ($matchedModule === null) {
            return null;
        }

        $method = strtoupper($request->getMethod());
        $action = 'view';
        if ($method === 'DELETE') {
            $action = 'delete';
        } elseif ($method === 'POST' || $method === 'PUT' || $method === 'PATCH') {
            if (str_contains($path, 'delete')) {
                $action = 'delete';
            } elseif (str_contains($path, 'update') || str_contains($path, 'edit')) {
                $action = 'edit';
            } else {
                $action = 'insert';
            }
        }

        if (!PermissionService::can($user, $matchedModule, $action)) {
            $response = service('response');
            if ($request->isAJAX() || str_starts_with($path, 'api/')) {
                return $response->setStatusCode(403)->setJSON([
                    'status'  => 'error',
                    'message' => 'Forbidden: You do not have permission to access this module.',
                ]);
            }

            return $response->setStatusCode(403)->setBody(
                '<!DOCTYPE html><html><head><title>403 Forbidden</title></head>'
                . '<body style="font-family:sans-serif;text-align:center;padding:60px;">'
                . '<h1>403 - Access Denied</h1>'
                . '<p>You do not have permission to access this module.</p>'
                . '<a href="/dashboard">Back to Dashboard</a>'
                . '</body></html>'
            );
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
