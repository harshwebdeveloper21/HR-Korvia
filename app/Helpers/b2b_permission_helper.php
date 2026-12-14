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
            'b2b.companies' => 'Add, Edit & Delete B2B Companies',
            'b2b.routes'    => 'View B2B Employee Route Tracking & Live Map',
            'b2b.duty'      => 'B2B Duty Check-In & Route Tracking (My Duty Tracking)',
        ];
    }
}

if (!function_exists('b2b_role_default_allowed')) {
    /**
     * Default role access before role_permissions / user_permissions overrides.
     */
    function b2b_role_default_allowed(string $role, string $permissionKey): bool
    {
        $role = strtolower(trim($role));
        if ($role === 'admin' || $role === 'hr') {
            return true;
        }
        if ($role === 'branch_admin' && $permissionKey === 'b2b.routes') {
            return true;
        }
        if ($role === 'department_manager' && $permissionKey === 'b2b.duty') {
            return true;
        }
        return false;
    }
}

if (!function_exists('b2b_can')) {
    /**
     * Check whether the acting user is permitted for a B2B permission key.
     *
     * Rules (mirrors salary_permission_helper):
     * - Super Admin ('admin') always has full access.
     * - User-wise override in `user_permissions` ('allow' / 'deny') overrides role default.
     * - Falls back to `role_permissions` for $permissionKey (HR defaults true if row absent).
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

        if ($role === 'admin') {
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

        // 2. Role-wise permission fallback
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

        // Default role fallback (Admin & HR allowed; Department Manager allowed for b2b.duty; Branch Admin allowed for b2b.routes; Staff Employee restricted)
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
            || b2b_can('b2b.companies', $actingUser)
            || b2b_can('b2b.routes', $actingUser)
            || b2b_can('b2b.duty', $actingUser);
    }
}
