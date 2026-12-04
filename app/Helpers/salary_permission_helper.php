<?php

if (!function_exists('salary_resolve_acting_user')) {
    /**
     * Resolve the currently authenticated user (JWT/AuthService or session fallback).
     */
    function salary_resolve_acting_user(?object $actingUser = null): ?object
    {
        if ($actingUser !== null) {
            return $actingUser;
        }

        static $cachedUser = null;
        static $resolved   = false;
        if ($resolved) {
            return $cachedUser;
        }
        $resolved = true;

        try {
            $request = service('request');
            if ($request) {
                $authService = new \App\Services\AuthService($request);
                $u           = $authService->check();
                if ($u) {
                    $cachedUser = $u;
                    return $cachedUser;
                }
            }
        } catch (\Throwable $e) {
            // Fallback to session below
        }

        $session = session();
        $uid     = $session ? (int) ($session->get('user_id') ?? 0) : 0;
        $role    = $session ? (string) ($session->get('role') ?? '') : '';
        if ($uid > 0 && $role !== '') {
            $cachedUser = (object) ['sub' => $uid, 'role' => $role];
            return $cachedUser;
        }

        return null;
    }
}

if (!function_exists('can_view_salary')) {
    /**
     * Check whether the acting user is permitted to view salary amounts.
     *
     * Rules:
     * - Super Admin ('admin') always has access.
     * - Any user viewing their OWN salary/payslip ($targetUserId === acting user's ID) has access.
     * - User-wise override in `user_permissions` ('allow' / 'deny') overrides the role default.
     * - Otherwise falls back to `role_permissions` for 'salary.view' (default: false / hidden).
     */
    function can_view_salary(?int $targetUserId = null, ?object $actingUser = null): bool
    {
        $user = salary_resolve_acting_user($actingUser);
        if (!$user) {
            return false;
        }

        $userId = (int) ($user->sub ?? $user->id ?? 0);
        $role   = strtolower(trim((string) ($user->role ?? '')));

        if ($role === 'admin') {
            return true;
        }

        if ($targetUserId !== null && $targetUserId > 0 && $userId > 0 && $userId === $targetUserId) {
            return true;
        }

        if ($userId <= 0 || $role === '') {
            return false;
        }

        static $permCache = [];
        $cacheKey = $userId . '|' . $role;
        if (array_key_exists($cacheKey, $permCache)) {
            return $permCache[$cacheKey];
        }

        $db = \Config\Database::connect();

        // 1. Check user-wise override first
        if ($db->tableExists('user_permissions')) {
            $userPerm = $db->table('user_permissions')
                ->select('access_mode')
                ->where('user_id', $userId)
                ->where('permission_key', 'salary.view')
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

        // 2. Fall back to role-wise permission (default hidden = false)
        if ($db->tableExists('role_permissions')) {
            $rolePerm = $db->table('role_permissions')
                ->select('is_allowed')
                ->where('role', $role)
                ->where('permission_key', 'salary.view')
                ->get()
                ->getRowArray();

            if ($rolePerm) {
                return $permCache[$cacheKey] = ((int) $rolePerm['is_allowed'] === 1);
            }
        }

        return $permCache[$cacheKey] = false;
    }
}

if (!function_exists('format_salary')) {
    /**
     * Format a salary amount if permitted, otherwise return '******'.
     */
    function format_salary($amount, ?int $targetUserId = null, string $prefix = '₹', int $decimals = 2, ?object $actingUser = null): string
    {
        if (!can_view_salary($targetUserId, $actingUser)) {
            return '******';
        }
        return $prefix . number_format((float) ($amount ?? 0), $decimals);
    }
}

if (!function_exists('mask_salary_value')) {
    /**
     * Return '******' when unauthorized, or the original value when authorized.
     */
    function mask_salary_value($value, ?int $targetUserId = null, ?object $actingUser = null)
    {
        if (!can_view_salary($targetUserId, $actingUser)) {
            return '******';
        }
        return $value;
    }
}

if (!function_exists('mask_salary_fields')) {
    /**
     * Replace all specified salary keys in an associative array with '******' when unauthorized.
     */
    function mask_salary_fields(array $row, array $fields, ?int $targetUserId = null, ?object $actingUser = null): array
    {
        if (can_view_salary($targetUserId, $actingUser)) {
            return $row;
        }
        foreach ($fields as $field) {
            if (array_key_exists($field, $row)) {
                $row[$field] = '******';
            }
        }
        return $row;
    }
}
