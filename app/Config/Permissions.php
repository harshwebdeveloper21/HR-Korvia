<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Permissions extends BaseConfig
{
    /**
     * Central module registry built from HR-Korvia sidebar & submenus.
     * Actions: view, insert, edit, delete, approve
     */
    public array $modules = [
        'dashboard' => [
            'label'   => 'Dashboard',
            'icon'    => 'mdi-view-dashboard-outline',
            'actions' => ['view'],
        ],
        'employees' => [
            'label'   => 'Employees',
            'icon'    => 'mdi-account-group-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'organization_tree' => [
            'label'   => 'Organization Tree',
            'icon'    => 'mdi-sitemap',
            'actions' => ['view'],
        ],
        'b2b_employees' => [
            'label'   => 'B2B Employees',
            'icon'    => 'mdi-domain',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'branches' => [
            'label'   => 'Branches',
            'icon'    => 'mdi-source-branch',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'departments' => [
            'label'   => 'Departments',
            'icon'    => 'mdi-office-building-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'staff_transfer' => [
            'label'   => 'Staff Transfer',
            'icon'    => 'mdi-swap-horizontal',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'attendance' => [
            'label'   => 'Attendance',
            'icon'    => 'mdi-calendar-check-outline',
            'actions' => ['view', 'insert', 'edit', 'delete', 'approve'],
        ],
        'leaves' => [
            'label'   => 'Leaves',
            'icon'    => 'mdi-calendar-remove-outline',
            'actions' => ['view', 'insert', 'edit', 'delete', 'approve'],
        ],
        'payroll' => [
            'label'   => 'Payroll',
            'icon'    => 'mdi-cash-multiple',
            'actions' => ['view', 'insert', 'edit', 'delete', 'approve'],
        ],
        'recruitment' => [
            'label'   => 'Recruitment & Onboarding',
            'icon'    => 'mdi-account-search-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'performance' => [
            'label'   => 'Performance',
            'icon'    => 'mdi-chart-line',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'training' => [
            'label'   => 'Training',
            'icon'    => 'mdi-school-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'task' => [
            'label'   => 'Task',
            'icon'    => 'mdi-checkbox-marked-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'expense' => [
            'label'   => 'Expense',
            'icon'    => 'mdi-receipt-text-outline',
            'actions' => ['view', 'insert', 'edit', 'delete', 'approve'],
        ],
        'announcements' => [
            'label'   => 'Announcements',
            'icon'    => 'mdi-bullhorn-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'complaints' => [
            'label'   => 'Complaints & Feedback',
            'icon'    => 'mdi-message-alert-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'eom' => [
            'label'   => 'EOM (Employee of the Month)',
            'icon'    => 'mdi-star-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'experience_letter' => [
            'label'   => 'Experience Letter',
            'icon'    => 'mdi-file-certificate-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
        'resignation' => [
            'label'   => 'Resignation & Exit',
            'icon'    => 'mdi-exit-run',
            'actions' => ['view', 'insert', 'edit', 'delete', 'approve'],
        ],
        'chat' => [
            'label'   => 'Chat',
            'icon'    => 'mdi-chat-outline',
            'actions' => ['view', 'insert'],
        ],
        'reports' => [
            'label'   => 'Reports',
            'icon'    => 'mdi-file-chart-outline',
            'actions' => ['view'],
        ],
        'settings' => [
            'label'   => 'Settings',
            'icon'    => 'mdi-cog-outline',
            'actions' => ['view', 'edit'],
        ],
        'masters' => [
            'label'   => 'Masters',
            'icon'    => 'mdi-database-cog-outline',
            'actions' => ['view', 'insert', 'edit', 'delete'],
        ],
    ];

    /**
     * Default permissions by role so new users get their role's defaults
     * and existing users are migrated without losing current access.
     */
    public function roleDefaults(string $role): array
    {
        $role = strtolower(trim($role));
        $defaults = [];

        foreach ($this->modules as $key => $meta) {
            $actions = $meta['actions'];
            $row = [
                'can_view'    => 0,
                'can_insert'  => 0,
                'can_edit'    => 0,
                'can_delete'  => 0,
                'can_approve' => 0,
            ];

            if ($role === 'admin' || $role === 'global_hr') {
                foreach ($actions as $a) {
                    $row['can_' . $a] = 1;
                }
            } elseif ($role === 'hr') {
                $allowed = ['dashboard', 'employees', 'branches', 'departments', 'attendance', 'leaves', 'recruitment', 'performance', 'training', 'task', 'expense', 'announcements', 'complaints', 'eom', 'experience_letter', 'resignation', 'chat', 'reports'];
                if (in_array($key, $allowed, true)) {
                    foreach ($actions as $a) {
                        $row['can_' . $a] = 1;
                    }
                }
            } elseif ($role === 'branch_admin') {
                $allowed = ['dashboard', 'employees', 'attendance', 'leaves', 'recruitment', 'performance', 'training', 'task', 'expense', 'announcements', 'complaints', 'eom', 'resignation', 'chat', 'reports'];
                if (in_array($key, $allowed, true)) {
                    foreach ($actions as $a) {
                        $row['can_' . $a] = 1;
                    }
                }
            } elseif ($role === 'department_manager') {
                $allowed = ['dashboard', 'attendance', 'leaves', 'performance', 'training', 'task', 'chat'];
                if (in_array($key, $allowed, true)) {
                    $row['can_view']    = in_array('view', $actions, true) ? 1 : 0;
                    $row['can_insert']  = in_array('insert', $actions, true) ? 1 : 0;
                    $row['can_edit']    = in_array('edit', $actions, true) ? 1 : 0;
                    $row['can_approve'] = in_array('approve', $actions, true) ? 1 : 0;
                }
            } else {
                // employee: 16 default self-service modules (View, Insert, Edit enabled; Delete & Approve disabled; Chat & Settings disabled)
                $empDefaults = ['dashboard', 'employees', 'attendance', 'leaves', 'performance', 'training', 'task', 'expense', 'announcements', 'complaints', 'resignation'];
                if (in_array($key, $empDefaults, true)) {
                    $row['can_view']   = in_array('view', $actions, true) ? 1 : 0;
                    $row['can_insert'] = in_array('insert', $actions, true) ? 1 : 0;
                    $row['can_edit']   = in_array('edit', $actions, true) ? 1 : 0;
                }
            }

            $defaults[$key] = $row;
        }

        return $defaults;
    }
}
