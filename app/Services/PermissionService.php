<?php

namespace App\Services;

use Config\Permissions;

class PermissionService
{
    public static function getModules(): array
    {
        if (!class_exists(Permissions::class) && is_file(APPPATH . 'Config/Permissions.php')) {
            require_once APPPATH . 'Config/Permissions.php';
        }
        $config = config(Permissions::class);
        if (!$config && class_exists(Permissions::class)) {
            $config = new Permissions();
        }
        if ($config && !empty($config->modules)) {
            return $config->modules;
        }
        return [
            'dashboard'         => ['label' => 'Dashboard', 'icon' => 'mdi-view-dashboard-outline', 'actions' => ['view']],
            'employees'         => ['label' => 'Employees', 'icon' => 'mdi-account-group-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'b2b_employees'     => ['label' => 'B2B Employees', 'icon' => 'mdi-domain', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'branches'          => ['label' => 'Branches', 'icon' => 'mdi-source-branch', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'departments'       => ['label' => 'Departments', 'icon' => 'mdi-office-building-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'staff_transfer'    => ['label' => 'Staff Transfer', 'icon' => 'mdi-swap-horizontal', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'attendance'        => ['label' => 'Attendance', 'icon' => 'mdi-calendar-check-outline', 'actions' => ['view', 'insert', 'edit', 'delete', 'approve']],
            'leaves'            => ['label' => 'Leaves', 'icon' => 'mdi-calendar-remove-outline', 'actions' => ['view', 'insert', 'edit', 'delete', 'approve']],
            'payroll'           => ['label' => 'Payroll', 'icon' => 'mdi-cash-multiple', 'actions' => ['view', 'insert', 'edit', 'delete', 'approve']],
            'recruitment'       => ['label' => 'Recruitment & Onboarding', 'icon' => 'mdi-account-search-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'performance'       => ['label' => 'Performance', 'icon' => 'mdi-chart-line', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'training'          => ['label' => 'Training', 'icon' => 'mdi-school-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'task'              => ['label' => 'Task', 'icon' => 'mdi-checkbox-marked-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'expense'           => ['label' => 'Expense', 'icon' => 'mdi-receipt-text-outline', 'actions' => ['view', 'insert', 'edit', 'delete', 'approve']],
            'announcements'     => ['label' => 'Announcements', 'icon' => 'mdi-bullhorn-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'complaints'        => ['label' => 'Complaints & Feedback', 'icon' => 'mdi-message-alert-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'eom'               => ['label' => 'EOM (Employee of the Month)', 'icon' => 'mdi-star-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'experience_letter' => ['label' => 'Experience Letter', 'icon' => 'mdi-file-certificate-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
            'resignation'       => ['label' => 'Resignation & Exit', 'icon' => 'mdi-exit-run', 'actions' => ['view', 'insert', 'edit', 'delete', 'approve']],
            'chat'              => ['label' => 'Chat', 'icon' => 'mdi-chat-outline', 'actions' => ['view', 'insert']],
            'reports'           => ['label' => 'Reports', 'icon' => 'mdi-file-chart-outline', 'actions' => ['view']],
            'settings'          => ['label' => 'Settings', 'icon' => 'mdi-cog-outline', 'actions' => ['view', 'edit']],
            'masters'           => ['label' => 'Masters', 'icon' => 'mdi-database-cog-outline', 'actions' => ['view', 'insert', 'edit', 'delete']],
        ];
    }

    public static function isAdmin($user): bool
    {
        if (!$user) {
            return false;
        }
        $role = is_array($user) ? ($user['role'] ?? '') : ($user->role ?? '');
        return strtolower(trim((string)$role)) === 'admin';
    }

    public static function canManagePermissions($user): bool
    {
        if (!$user) {
            return false;
        }
        $role = is_array($user) ? ($user['role'] ?? '') : ($user->role ?? '');
        return in_array(strtolower(trim((string)$role)), ['admin', 'global_hr'], true);
    }

    /**
     * Read permissions from DB on each request (never from session or JWT).
     */
    public static function getUserPermissions(int $userId): array
    {
        if (!class_exists(Permissions::class) && is_file(APPPATH . 'Config/Permissions.php')) {
            require_once APPPATH . 'Config/Permissions.php';
        }
        $config = config(Permissions::class);
        if (!$config && class_exists(Permissions::class)) {
            $config = new Permissions();
        }
        $modules = $config ? ($config->modules ?? []) : [];
        $db = \Config\Database::connect();

        $map = [];
        foreach ($modules as $key => $meta) {
            $map[$key] = [
                'can_view'    => 0,
                'can_insert'  => 0,
                'can_edit'    => 0,
                'can_delete'  => 0,
                'can_approve' => 0,
            ];
        }

        if ($userId <= 0) {
            return $map;
        }

        try {
            $rows = $db->query(
                'SELECT module_key, can_view, can_insert, can_edit, can_delete, can_approve FROM user_module_permissions WHERE user_id = ?',
                [$userId]
            )->getResultArray();
            foreach ($rows as $r) {
                $k = $r['module_key'] ?? '';
                if (isset($map[$k])) {
                    $map[$k] = [
                        'can_view'    => (int)($r['can_view'] ?? 0),
                        'can_insert'  => (int)($r['can_insert'] ?? 0),
                        'can_edit'    => (int)($r['can_edit'] ?? 0),
                        'can_delete'  => (int)($r['can_delete'] ?? 0),
                        'can_approve' => (int)($r['can_approve'] ?? 0),
                    ];
                }
            }
        } catch (\Throwable $e) {
        }

        return $map;
    }

    public static function can($user, string $module, string $action = 'view'): bool
    {
        if (!$user) {
            return false;
        }
        if (self::isAdmin($user)) {
            return true;
        }

        $userId = is_array($user) ? (int)($user['sub'] ?? $user['id'] ?? 0) : (int)($user->sub ?? $user->id ?? 0);
        if ($userId <= 0) {
            return false;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('user_module_permissions')) {
            return false;
        }

        $col = 'can_' . strtolower(trim($action));
        if (!in_array($col, ['can_view', 'can_insert', 'can_edit', 'can_delete', 'can_approve'], true)) {
            return false;
        }

        $row = $db->table('user_module_permissions')
            ->select($col)
            ->where('user_id', $userId)
            ->where('module_key', $module)
            ->get()
            ->getRowArray();

        return !empty($row[$col]);
    }

    /**
     * Save permissions for a target user. Only Admin can save, and never for themselves.
     */
    public static function saveUserPermissions(int $targetUserId, array $postedPermissions, $actor): bool
    {
        if (!self::canManagePermissions($actor) || $targetUserId <= 0) {
            return false;
        }
        $actorId = is_array($actor) ? (int)($actor['sub'] ?? $actor['id'] ?? 0) : (int)($actor->sub ?? $actor->id ?? 0);
        if ($actorId === $targetUserId) {
            return false;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('user_module_permissions')) {
            $db->query("CREATE TABLE IF NOT EXISTS user_module_permissions (id INT(11) UNSIGNED NOT NULL AUTO_INCREMENT, user_id INT(11) UNSIGNED NOT NULL, module_key VARCHAR(64) NOT NULL, can_view TINYINT(1) NOT NULL DEFAULT 0, can_insert TINYINT(1) NOT NULL DEFAULT 0, can_edit TINYINT(1) NOT NULL DEFAULT 0, can_delete TINYINT(1) NOT NULL DEFAULT 0, can_approve TINYINT(1) NOT NULL DEFAULT 0, created_at DATETIME NULL, updated_at DATETIME NULL, PRIMARY KEY (id), UNIQUE KEY uk_user_module (user_id, module_key)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }

        $modules = self::getModules();
        $now = date('Y-m-d H:i:s');

        foreach ($modules as $key => $meta) {
            $in = $postedPermissions[$key] ?? [];

            $insert  = !empty($in['insert']) ? 1 : 0;
            $edit    = !empty($in['edit']) ? 1 : 0;
            $delete  = !empty($in['delete']) ? 1 : 0;
            $approve = !empty($in['approve']) ? 1 : 0;
            $view    = (!empty($in['view']) || $insert || $edit || $delete || $approve) ? 1 : 0;

            $existing = $db->table('user_module_permissions')
                ->select('id')
                ->where('user_id', $targetUserId)
                ->where('module_key', $key)
                ->get()
                ->getRowArray();

            $data = [
                'can_view'    => $view,
                'can_insert'  => $insert,
                'can_edit'    => $edit,
                'can_delete'  => $delete,
                'can_approve' => $approve,
                'updated_at'  => $now,
            ];

            if ($existing) {
                $db->table('user_module_permissions')->where('id', (int)$existing['id'])->update($data);
            } else {
                $data['user_id']    = $targetUserId;
                $data['module_key'] = $key;
                $data['created_at'] = $now;
                $db->table('user_module_permissions')->insert($data);
            }
        }

        return true;
    }
}
