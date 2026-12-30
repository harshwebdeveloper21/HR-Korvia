<?php

namespace App\Services;

use Config\Permissions;

class PermissionService
{
    public static function isAdmin($user): bool
    {
        if (!$user) {
            return false;
        }
        $role = is_array($user) ? ($user['role'] ?? '') : ($user->role ?? '');
        return strtolower(trim((string)$role)) === 'admin';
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

        if ($userId <= 0 || !$db->tableExists('user_permissions')) {
            return $map;
        }

        $rows = $db->table('user_permissions')->where('user_id', $userId)->get()->getResultArray();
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
        if (!$db->tableExists('user_permissions')) {
            return false;
        }

        $col = 'can_' . strtolower(trim($action));
        if (!in_array($col, ['can_view', 'can_insert', 'can_edit', 'can_delete', 'can_approve'], true)) {
            return false;
        }

        $row = $db->table('user_permissions')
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
        if (!self::isAdmin($actor) || $targetUserId <= 0) {
            return false;
        }
        $actorId = is_array($actor) ? (int)($actor['sub'] ?? $actor['id'] ?? 0) : (int)($actor->sub ?? $actor->id ?? 0);
        if ($actorId === $targetUserId) {
            return false;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('user_permissions')) {
            return false;
        }

        if (!class_exists(Permissions::class) && is_file(APPPATH . 'Config/Permissions.php')) {
            require_once APPPATH . 'Config/Permissions.php';
        }
        $config = config(Permissions::class);
        $now = date('Y-m-d H:i:s');

        foreach ($config->modules as $key => $meta) {
            $in = $postedPermissions[$key] ?? [];

            $insert  = !empty($in['insert']) ? 1 : 0;
            $edit    = !empty($in['edit']) ? 1 : 0;
            $delete  = !empty($in['delete']) ? 1 : 0;
            $approve = !empty($in['approve']) ? 1 : 0;
            $view    = (!empty($in['view']) || $insert || $edit || $delete || $approve) ? 1 : 0;

            $existing = $db->table('user_permissions')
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
                $db->table('user_permissions')->where('id', (int)$existing['id'])->update($data);
            } else {
                $data['user_id']    = $targetUserId;
                $data['module_key'] = $key;
                $data['created_at'] = $now;
                $db->table('user_permissions')->insert($data);
            }
        }

        return true;
    }
}
