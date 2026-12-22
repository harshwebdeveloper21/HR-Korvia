<?php

namespace App\Controllers\api;

use App\Controllers\BaseController;
use App\Services\AuthService;

class GlobalSearchController extends BaseController
{
    /**
     * Keywords treated as module/page intent when doing combined searches
     * like "payroll amit" or "amit payroll".
     */
    private const INTENT_KEYWORDS = [
        'payroll', 'payrolls', 'salary', 'salaries', 'payslip', 'payslips', 'slip',
        'ctc', 'attendance', 'attendence', 'present', 'absent', 'punch', 'late',
        'leave', 'leaves', 'compoff', 'profile', 'view', 'edit', 'update',
        'dashboard', 'timesheet', 'task', 'tasks', 'expense', 'expenses',
        'performance', 'training', 'report', 'reports', 'employee', 'employees',
        'emp', 'staff', 'account', 'bank', 'incentive', 'incentives',
    ];

    /**
     * GET /api/global-search?q=...
     *
     * Returns matching employees only (max 10). Pages are filtered client-side
     * against the central permission-filtered page catalog.
     * Never exposes salary amounts or passwords.
     */
    public function search()
    {
        $authService = new AuthService($this->request);
        $user        = $authService->check();

        if (!$user) {
            return $this->response->setStatusCode(401)->setJSON([
                'status'  => 'error',
                'message' => 'Unauthorized',
            ]);
        }

        $rawQuery = trim((string) ($this->request->getGet('q') ?? ''));
        if (mb_strlen($rawQuery) < 2) {
            return $this->response->setJSON([
                'status'         => 'success',
                'query'          => $rawQuery,
                'employee_query' => '',
                'employees'      => [],
            ]);
        }

        // Extract employee search text by removing module intent words when combined
        // e.g. "payroll amit" -> "amit", "amit leave" -> "amit"
        $employeeQuery = $this->extractEmployeeQuery($rawQuery);
        if (mb_strlen($employeeQuery) < 2) {
            return $this->response->setJSON([
                'status'         => 'success',
                'query'          => $rawQuery,
                'employee_query' => '',
                'employees'      => [],
            ]);
        }

        $userId = (int) ($user->sub ?? $user->id ?? 0);
        $role   = strtolower(trim((string) ($user->role ?? session()->get('role') ?? 'employee')));

        $isAdmin       = ($role === 'admin');
        $isHr          = ($role === 'hr');
        $isAdminOrHr   = ($isAdmin || $isHr);
        $isBranchAdmin = ($role === 'branch_admin');
        $isDeptManager = ($role === 'department_manager');

        if (!function_exists('can_view_salary') && is_file(APPPATH . 'Helpers/salary_permission_helper.php')) {
            helper('salary_permission');
        }
        if (!function_exists('getUserProfileImage') && is_file(APPPATH . 'Helpers/company_helper.php')) {
            helper('company');
        }

        $canViewSalaryGlobal = $isAdmin || (function_exists('can_view_salary') && can_view_salary(null, $user));

        $db = \Config\Database::connect();

        // Resolve acting user's branch & department from DB (never trust JWT/query overrides for scoped roles)
        $actingRow = $db->table('users u')
            ->select('u.id, u.role, u.branch_id, COALESCE(ui.department_id, u.department_id) AS department_id')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.id', $userId)
            ->get()
            ->getRowArray();

        $actingBranchId = isset($actingRow['branch_id']) && $actingRow['branch_id'] !== null ? (int) $actingRow['branch_id'] : null;
        $actingDeptId   = isset($actingRow['department_id']) && $actingRow['department_id'] !== null ? (int) $actingRow['department_id'] : null;

        $builder = $db->table('users u')
            ->select("
                u.id,
                u.username,
                u.email AS user_email,
                u.role,
                u.branch_id,
                ui.firstname,
                ui.lastname,
                ui.email AS info_email,
                ui.contact_number,
                ui.employee_id AS employee_code,
                ui.profile_image,
                ui.status AS emp_status,
                b.name AS branch_name,
                d.department_name
            ")
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(ui.department_id, u.department_id)', 'left')
            ->where('u.is_deleted', 0)
            ->whereIn('u.role', ['hr', 'branch_admin', 'department_manager', 'employee']);

        // Server-side branch / department / self scoping
        if ($isAdminOrHr) {
            $activeBranch = (string) (session()->get('admin_active_branch') ?? '');
            if ($activeBranch !== '' && ctype_digit($activeBranch)) {
                $builder->where('u.branch_id', (int) $activeBranch);
            }
        } elseif ($isBranchAdmin) {
            if ($actingBranchId !== null && $actingBranchId > 0) {
                $builder->where('u.branch_id', $actingBranchId);
            } else {
                // Unassigned branch_admin can only see self
                $builder->where('u.id', $userId);
            }
        } elseif ($isDeptManager) {
            if ($actingBranchId !== null && $actingBranchId > 0) {
                $builder->where('u.branch_id', $actingBranchId);
            }
            if ($actingDeptId !== null && $actingDeptId > 0) {
                $builder->where('COALESCE(ui.department_id, u.department_id)', $actingDeptId);
            } else {
                $builder->where('u.id', $userId);
            }
        } else {
            // Regular employees (and any other role) may only search themselves
            $builder->where('u.id', $userId);
        }

        // Parameterized LIKE search across name, full name, username, code, email, mobile
        $escapedLike = $db->escapeLikeString($employeeQuery);
        $fullNamePattern = $db->escape('%' . $escapedLike . '%');
        $builder->groupStart()
            ->like('ui.firstname', $employeeQuery, 'both', true)
            ->orLike('ui.lastname', $employeeQuery, 'both', true)
            ->orLike('u.username', $employeeQuery, 'both', true)
            ->orLike('ui.employee_id', $employeeQuery, 'both', true)
            ->orLike('u.email', $employeeQuery, 'both', true)
            ->orLike('ui.email', $employeeQuery, 'both', true)
            ->orLike('ui.contact_number', $employeeQuery, 'both', true)
            ->orWhere("CONCAT(TRIM(COALESCE(ui.firstname, '')), ' ', TRIM(COALESCE(ui.lastname, ''))) LIKE {$fullNamePattern} ESCAPE '!'", null, false)
            ->groupEnd();

        // Multi-word matching boost (e.g. "amit shah" matches firstname+lastname cleanly)
        $rows = $builder
            ->orderBy('ui.firstname', 'ASC')
            ->orderBy('u.username', 'ASC')
            ->limit(10)
            ->get()
            ->getResultArray();

        $employees = [];
        foreach ($rows as $r) {
            $eid  = (int) ($r['id'] ?? 0);
            $name = preg_replace('/\s+/', ' ', trim(((string) ($r['firstname'] ?? '')) . ' ' . ((string) ($r['lastname'] ?? '')))) ?? '';
            if ($name === '') {
                $name = (string) ($r['username'] ?? ('Employee #' . $eid));
            }
            $code = trim((string) ($r['employee_code'] ?? ''));
            if ($code === '') {
                $code = 'EMP-' . $eid;
            }
            $email  = trim((string) ($r['info_email'] ?: $r['user_email'] ?: ''));
            $mobile = trim((string) ($r['contact_number'] ?? ''));
            $dept   = trim((string) ($r['department_name'] ?? ''));
            $branch = trim((string) ($r['branch_name'] ?? ''));
            $status = strtolower(trim((string) ($r['emp_status'] ?? 'active')));
            if ($status === '') {
                $status = 'active';
            }

            $parts    = preg_split('/\s+/', $name);
            $initials = '';
            foreach (array_slice($parts ?: [], 0, 2) as $p) {
                if ($p !== '') {
                    $initials .= mb_strtoupper(mb_substr($p, 0, 1));
                }
            }
            if ($initials === '') {
                $initials = 'E';
            }

            $hasPhoto = !empty($r['profile_image']) && $r['profile_image'] !== '1789966027_54c5a38ccda20f7c2bac.jpg';
            $avatar   = ($hasPhoto && function_exists('getUserProfileImage'))
                ? getUserProfileImage($r['profile_image'])
                : '';

            $isSelf           = ($eid === $userId);
            $canViewSalaryRow = $canViewSalaryGlobal || $isSelf;

            $employees[] = [
                'id'         => $eid,
                'name'       => $name,
                'code'       => $code,
                'email'      => $email,
                'mobile'     => $mobile,
                'department' => $dept !== '' ? $dept : '-',
                'branch'     => $branch !== '' ? $branch : '-',
                'avatar'     => $avatar,
                'initials'   => $initials,
                'status'     => $status,
                'actions'    => [
                    'can_view_profile' => ($isAdminOrHr || $isBranchAdmin || $isDeptManager || $isSelf),
                    'can_edit'         => ($isAdminOrHr || $isBranchAdmin),
                    'can_payroll'      => ($isAdminOrHr && $canViewSalaryRow),
                    'can_ctc'          => ($isAdminOrHr && $canViewSalaryGlobal),
                    'can_attendance'   => ($isAdminOrHr || $isBranchAdmin || $isDeptManager || $isSelf),
                    'can_leave'        => ($isAdminOrHr || $isBranchAdmin || $isDeptManager || $isSelf),
                    'can_dashboard'    => ($isAdminOrHr || $isBranchAdmin || $isDeptManager || $isSelf),
                ],
            ];
        }

        return $this->response->setJSON([
            'status'         => 'success',
            'query'          => $rawQuery,
            'employee_query' => $employeeQuery,
            'employees'      => $employees,
        ]);
    }

    /**
     * Strip known page/module intent tokens from a combined search query
     * so "payroll amit" or "amit leave" extracts "amit".
     */
    private function extractEmployeeQuery(string $rawQuery): string
    {
        $tokens = preg_split('/\s+/', trim($rawQuery)) ?: [];
        if (count($tokens) <= 1) {
            return trim($rawQuery);
        }

        $remaining = [];
        foreach ($tokens as $tok) {
            $norm = strtolower(preg_replace('/[^a-z0-9]/i', '', $tok) ?? '');
            if ($norm !== '' && in_array($norm, self::INTENT_KEYWORDS, true)) {
                continue;
            }
            $remaining[] = $tok;
        }

        return trim(implode(' ', $remaining));
    }
}
