<?php

if (!function_exists('b2b_permission_keys')) {
    /**
     * Supported B2B permission keys and descriptions.
     */
    function b2b_permission_keys(): array
    {
        return [
            'b2b.view'      => 'View B2B Dashboard & Employee Profiles',
            'b2b.manage'    => 'Add, Edit, Assign, Activate/Deactivate & Delete B2B Employees',
            'b2b.companies' => 'Manage B2B Client Management (Add, Edit & Delete Clients)',
        ];
    }
}

if (!function_exists('b2b_get_linked_employee')) {
    /**
     * Resolve the logged-in portal user's active b2b_employees row (matched by user_id or email).
     */
    function b2b_get_linked_employee(?object $actingUser = null): ?array
    {
        if (!function_exists('salary_resolve_acting_user')) {
            helper('salary_permission_helper');
        }

        $user = salary_resolve_acting_user($actingUser);
        if (!$user) {
            return null;
        }

        $userId = (int) ($user->sub ?? $user->id ?? 0);
        if ($userId <= 0) {
            return null;
        }

        static $empCache = [];
        if (array_key_exists($userId, $empCache)) {
            return $empCache[$userId];
        }

        try {
            $model = new \App\Models\B2bEmployeeModel();
            return $empCache[$userId] = $model->findByAuthUser($user);
        } catch (\Throwable $e) {
            return $empCache[$userId] = null;
        }
    }
}

if (!function_exists('b2b_role_default_allowed')) {
    /**
     * Default role access before role_permissions / user_permissions overrides.
     */
    function b2b_role_default_allowed(string $role, string $permissionKey): bool
    {
        $role = strtolower(trim($role));
        if ($role === 'admin' || $role === 'global_hr' || $role === 'hr') {
            return true;
        }
        if ($role === 'department_manager' && in_array($permissionKey, ['b2b.view', 'b2b.companies'], true)) {
            return true;
        }
        return false;
    }
}

if (!function_exists('b2b_can')) {
    /**
     * Check whether the acting user is permitted for a B2B permission key.
     *
     * Rules:
     * - Super Admin ('admin') always has full access.
     * - User-wise override in `user_permissions` ('allow' / 'deny') overrides defaults.
     * - Linked B2B Staff directly get Client Management ('b2b.companies') & own View ('b2b.view').
     * - Falls back to `role_permissions` and role defaults.
     */
    function b2b_can(string $permissionKey = 'b2b.view', ?object $actingUser = null): bool
    {
        if (!function_exists('salary_resolve_acting_user')) {
            helper('salary_permission_helper');
        }

        $user = salary_resolve_acting_user($actingUser);
        if (!$user) {
            return false;
        }

        $userId = (int) ($user->sub ?? $user->id ?? 0);
        $role   = strtolower(trim((string) ($user->role ?? '')));

        if ($role === 'admin' || $role === 'global_hr') {
            return true;
        }

        if ($userId <= 0 || $role === '') {
            return false;
        }

        static $permCache = [];
        $cacheKey = $userId . '|' . $role . '|' . $permissionKey;
        if (array_key_exists($cacheKey, $permCache)) {
            return $permCache[$cacheKey];
        }

        $db = \Config\Database::connect();
        \App\Models\B2bCompanyModel::ensureTablesExist();

        // 1. User-wise override takes precedence
        if ($db->tableExists('user_permissions')) {
            $userPerm = $db->table('user_permissions')
                ->select('access_mode')
                ->where('user_id', $userId)
                ->where('permission_key', $permissionKey)
                ->get()
                ->getRowArray();

            if ($userPerm) {
                if ($userPerm['access_mode'] === 'allow') {
                    return $permCache[$cacheKey] = true;
                }
                if ($userPerm['access_mode'] === 'deny') {
                    return $permCache[$cacheKey] = false;
                }
            }
        }

        // 2. Linked B2B Staff get direct access to own Client Management & view-only own profile
        if (in_array($permissionKey, ['b2b.view', 'b2b.companies'], true) && b2b_get_linked_employee($user) !== null) {
            return $permCache[$cacheKey] = true;
        }

        // 3. Role-wise permission fallback
        if ($db->tableExists('role_permissions')) {
            $rolePerm = $db->table('role_permissions')
                ->select('is_allowed')
                ->where('role', $role)
                ->where('permission_key', $permissionKey)
                ->get()
                ->getRowArray();

            if ($rolePerm) {
                return $permCache[$cacheKey] = ((int) $rolePerm['is_allowed'] === 1);
            }
        }

        return $permCache[$cacheKey] = b2b_role_default_allowed($role, $permissionKey);
    }
}

if (!function_exists('b2b_has_any_access')) {
    /**
     * Check whether the acting user can access any B2B section in sidebar/routes.
     */
    function b2b_has_any_access(?object $actingUser = null): bool
    {
        return b2b_can('b2b.view', $actingUser)
            || b2b_can('b2b.manage', $actingUser)
            || b2b_can('b2b.companies', $actingUser);
    }
}
