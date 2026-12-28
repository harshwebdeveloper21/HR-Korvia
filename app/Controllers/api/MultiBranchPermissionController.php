<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class MultiBranchPermissionController extends ResourceController
{
    private AuthService $authService;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
    }

    private function ensureTable(): \CodeIgniter\Database\BaseConnection
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('employee_branch_permissions')) {
            $db->query("CREATE TABLE IF NOT EXISTS `employee_branch_permissions` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `user_id` INT(11) UNSIGNED NOT NULL,
                `branch_id` INT(11) UNSIGNED NOT NULL,
                `can_checkin` TINYINT(1) NOT NULL DEFAULT 1,
                `can_checkout` TINYINT(1) NOT NULL DEFAULT 1,
                `is_active` TINYINT(1) NOT NULL DEFAULT 1,
                `created_by` INT(11) UNSIGNED DEFAULT NULL,
                `created_at` DATETIME DEFAULT NULL,
                `updated_at` DATETIME DEFAULT NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_user_branch` (`user_id`, `branch_id`),
                KEY `idx_user_id` (`user_id`),
                KEY `idx_branch_id` (`branch_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci");
        }
        return $db;
    }

    private function resolvePageUser(): ?object
    {
        $user = $this->authService->check();
        if (!$user) {
            $uid  = (int) (session()->get('user_id') ?? 0);
            $role = (string) (session()->get('role') ?? '');
            if ($uid > 0 && $role !== '') {
                $user = (object) ['sub' => $uid, 'id' => $uid, 'role' => $role];
            }
        }
        return $user;
    }

    private function authorizePage()
    {
        $user = $this->resolvePageUser();
        if (!$user) {
            return [null, redirect()->to('/login')->with('error', 'Please login to continue.')];
        }
        $role = strtolower(trim((string) ($user->role ?? '')));
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true)) {
            return [null, redirect()->to('/dashboard')->with('error', 'Access denied.')];
        }
        return [$user, null];
    }

    private function authorizeApi(): array
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized')];
        }
        $role = strtolower(trim((string) ($user->role ?? '')));
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true)) {
            return [null, $this->failForbidden('Forbidden: Access denied.')];
        }
        return [$user, null];
    }

    /**
     * GET /multi-branch-permissions
     */
    public function index()
    {
        [$user, $redirect] = $this->authorizePage();
        if ($redirect) {
            return $redirect;
        }

        $db   = $this->ensureTable();
        $role = strtolower(trim((string) ($user->role ?? '')));

        $empBuilder = $db->table('users u')
            ->select('u.id, u.username, u.branch_id, ui.firstname, ui.lastname, ui.employee_id AS emp_code, b.name AS branch_name, d.department_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(ui.department_id, u.department_id)', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(COALESCE(ui.status, 'active')) NOT IN ('inactive', 'resigned', 'fired', 'removed'))")
            ->orderBy('ui.firstname', 'ASC')
            ->orderBy('u.username', 'ASC');

        if ($role === 'branch_admin') {
            $myBranchId = (int) ($this->authService->getBranchId() ?? 0);
            if ($myBranchId > 0) {
                $empBuilder->where('u.branch_id', $myBranchId);
            }
        }

        $employees = $empBuilder->get()->getResultArray();

        $branches = $db->table('branches')
            ->select('id, name, code, city, latitude, longitude, radius, status')
            ->where('deleted_at IS NULL')
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        $summary = $this->buildSummaryList($db, $role === 'branch_admin' ? (int) ($this->authService->getBranchId() ?? 0) : null);

        return view('settings/multi_branch_permissions', [
            'employees' => $employees,
            'branches'  => $branches,
            'summary'   => $summary,
        ]);
    }

    private function buildSummaryList(\CodeIgniter\Database\BaseConnection $db, ?int $scopeBranchId = null): array
    {
        $b = $db->table('employee_branch_permissions ebp')
            ->select('ebp.user_id, ebp.branch_id, ebp.can_checkin AS allow_check_in, ebp.can_checkout AS allow_check_out,
                      u.username, u.branch_id AS main_branch_id,
                      ui.firstname, ui.lastname, ui.employee_id AS emp_code,
                      mb.name AS main_branch_name,
                      ab.name AS allowed_branch_name, ab.code AS allowed_branch_code, ab.radius AS allowed_radius')
            ->join('users u', 'u.id = ebp.user_id', 'inner')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches mb', 'mb.id = u.branch_id', 'left')
            ->join('branches ab', 'ab.id = ebp.branch_id', 'inner')
            ->where('u.is_deleted', 0)
            ->where('ab.deleted_at IS NULL')
            ->where('ebp.is_active', 1)
            ->orderBy('ui.firstname', 'ASC')
            ->orderBy('ab.name', 'ASC');

        if ($scopeBranchId !== null && $scopeBranchId > 0) {
            $b->where('u.branch_id', $scopeBranchId);
        }

        $rows    = $b->get()->getResultArray();
        $grouped = [];
        foreach ($rows as $r) {
            $uid = (int) $r['user_id'];
            if (!isset($grouped[$uid])) {
                $fullName = trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''));
                if ($fullName === '') {
                    $fullName = (string) ($r['username'] ?? 'Employee');
                }
                $grouped[$uid] = [
                    'user_id'          => $uid,
                    'employee_name'    => $fullName,
                    'emp_code'         => (string) ($r['emp_code'] ?? ''),
                    'main_branch_id'   => (int) ($r['main_branch_id'] ?? 0),
                    'main_branch_name' => (string) ($r['main_branch_name'] ?? 'Unassigned'),
                    'branches'         => [],
                ];
            }
            $grouped[$uid]['branches'][] = [
                'branch_id'       => (int) $r['branch_id'],
                'branch_name'     => (string) $r['allowed_branch_name'],
                'branch_code'     => (string) ($r['allowed_branch_code'] ?? ''),
                'allow_check_in'  => (int) $r['allow_check_in'],
                'allow_check_out' => (int) $r['allow_check_out'],
            ];
        }
        return array_values($grouped);
    }

    /**
     * GET /api/multi-branch-permissions/list
     */
    public function listAll()
    {
        [$user, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }
        $db   = $this->ensureTable();
        $role = strtolower(trim((string) ($user->role ?? '')));
        $scopeBranchId = $role === 'branch_admin' ? (int) ($this->authService->getBranchId() ?? 0) : null;

        return $this->respond([
            'status' => true,
            'data'   => $this->buildSummaryList($db, $scopeBranchId),
        ]);
    }

    /**
     * GET /api/multi-branch-permissions/user/(:num)
     */
    public function getForUser($userId = null)
    {
        [, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }

        $uid = (int) $userId;
        if ($uid <= 0) {
            return $this->failValidationErrors('Valid employee ID is required.');
        }

        $db  = $this->ensureTable();
        $emp = $db->table('users u')
            ->select('u.id, u.branch_id, b.name AS branch_name')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->where('u.id', $uid)
            ->get()
            ->getRowArray();

        $perms = $db->table('employee_branch_permissions')
            ->select('branch_id, can_checkin AS allow_check_in, can_checkout AS allow_check_out')
            ->where('user_id', $uid)
            ->where('is_active', 1)
            ->get()
            ->getResultArray();

        return $this->respond([
            'status'           => true,
            'user_id'          => $uid,
            'main_branch_id'   => (int) ($emp['branch_id'] ?? 0),
            'main_branch_name' => (string) ($emp['branch_name'] ?? ''),
            'permissions'      => $perms,
        ]);
    }

    /**
     * POST /api/multi-branch-permissions/save
     */
    public function save()
    {
        [$user, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }

        $input = $this->request->getJSON(true);
        if (!is_array($input)) {
            $input = $this->request->getPost();
        }

        $targetUserId  = (int) ($input['user_id'] ?? 0);
        $targetUserIds = $input['user_ids'] ?? [];
        $sourceBranch  = (int) ($input['source_branch_id'] ?? 0);
        $permsInput    = $input['permissions'] ?? [];

        $db   = $this->ensureTable();
        $role = strtolower(trim((string) ($user->role ?? '')));

        $userIds = [];
        if (is_array($targetUserIds) && !empty($targetUserIds)) {
            foreach ($targetUserIds as $uid) {
                $uid = (int) $uid;
                if ($uid > 0) {
                    $userIds[$uid] = $uid;
                }
            }
        } elseif ($targetUserId > 0) {
            $userIds[$targetUserId] = $targetUserId;
        } elseif ($sourceBranch > 0) {
            // Fallback: all active employees in source_branch_id
            $branchEmps = $db->table('users u')
                ->select('u.id')
                ->join('user_info ui', 'ui.user_id = u.id', 'left')
                ->where('u.is_deleted', 0)
                ->where('u.role !=', 'admin')
                ->where('u.branch_id', $sourceBranch)
                ->where("(LOWER(COALESCE(ui.status, 'active')) NOT IN ('inactive', 'resigned', 'fired', 'removed'))")
                ->get()
                ->getResultArray();
            foreach ($branchEmps as $be) {
                $uid = (int) $be['id'];
                if ($uid > 0) {
                    $userIds[$uid] = $uid;
                }
            }
        }

        $userIds = array_values($userIds);
        if (empty($userIds)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => false,
                'message' => 'Please select a Branch or at least one Employee first.',
            ]);
        }

        if ($role === 'branch_admin') {
            $myBranchId = (int) ($this->authService->getBranchId() ?? 0);
            if ($myBranchId > 0) {
                $outsideCount = $db->table('users')
                    ->whereIn('id', $userIds)
                    ->where('branch_id !=', $myBranchId)
                    ->countAllResults();
                if ($outsideCount > 0) {
                    return $this->failForbidden('You can only configure employees in your branch.');
                }
            }
        }

        $now       = date('Y-m-d H:i:s');
        $actorId   = (int) ($user->sub ?? $user->id ?? 0) ?: null;
        $permTempl = [];

        if (is_array($permsInput)) {
            foreach ($permsInput as $p) {
                $bid = (int) ($p['branch_id'] ?? 0);
                if ($bid <= 0) {
                    continue;
                }
                $in  = !empty($p['allow_check_in']) ? 1 : 0;
                $out = !empty($p['allow_check_out']) ? 1 : 0;
                if ($in === 0 && $out === 0) {
                    continue;
                }
                $permTempl[$bid] = ['branch_id' => $bid, 'can_checkin' => $in, 'can_checkout' => $out];
            }
        }

        $toInsert = [];
        foreach ($userIds as $uid) {
            foreach ($permTempl as $pt) {
                $toInsert[] = [
                    'user_id'      => $uid,
                    'branch_id'    => $pt['branch_id'],
                    'can_checkin'  => $pt['can_checkin'],
                    'can_checkout' => $pt['can_checkout'],
                    'is_active'    => 1,
                    'created_by'   => $actorId,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ];
            }
        }

        $db->transBegin();
        try {
            $db->table('employee_branch_permissions')->whereIn('user_id', $userIds)->delete();
            if (!empty($toInsert)) {
                $db->table('employee_branch_permissions')->insertBatch($toInsert);
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => false,
                'message' => 'Failed to save multi-branch permissions.',
            ]);
        }

        $scopeBranchId = $role === 'branch_admin' ? (int) ($this->authService->getBranchId() ?? 0) : null;
        $empCount      = count($userIds);

        return $this->respond([
            'status'  => true,
            'message' => !empty($permTempl)
                ? "Multi-branch check-in/check-out permissions saved for {$empCount} employee" . ($empCount > 1 ? 's' : '') . '.'
                : "Additional branch permissions cleared for {$empCount} employee" . ($empCount > 1 ? 's' : '') . '.',
            'summary' => $this->buildSummaryList($db, $scopeBranchId),
        ]);
    }

    /**
     * DELETE /api/multi-branch-permissions/user/(:num)
     */
    public function deleteForUser($userId = null)
    {
        [$user, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }

        $uid = (int) $userId;
        if ($uid <= 0) {
            return $this->failValidationErrors('Invalid employee ID.');
        }

        $db   = $this->ensureTable();
        $role = strtolower(trim((string) ($user->role ?? '')));

        $db->table('employee_branch_permissions')->where('user_id', $uid)->delete();
        $scopeBranchId = $role === 'branch_admin' ? (int) ($this->authService->getBranchId() ?? 0) : null;

        return $this->respond([
            'status'  => true,
            'message' => 'Multi-branch permissions removed for this employee.',
            'summary' => $this->buildSummaryList($db, $scopeBranchId),
        ]);
    }
}
