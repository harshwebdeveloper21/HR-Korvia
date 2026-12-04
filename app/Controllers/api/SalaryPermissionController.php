<?php

namespace App\Controllers\Api;

use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class SalaryPermissionController extends ResourceController
{
    private AuthService $authService;

    private const ROLE_LABELS = [
        'admin'              => 'Super Admin',
        'hr'                 => 'HR',
        'branch_admin'       => 'Branch Admin / Manager',
        'department_manager' => 'Department Manager',
        'employee'           => 'Employee / Staff',
    ];

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
    }

    private function requireSuperAdminPage()
    {
        $role = strtolower((string) (session()->get('role') ?? ''));
        if ($role !== 'admin') {
            return redirect()->to('/dashboard')->with('error', 'Only Super Admin can manage salary permissions.');
        }
        return null;
    }

    private function requireSuperAdminApi()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized')];
        }
        if (strtolower((string) ($user->role ?? '')) !== 'admin') {
            return [null, $this->failForbidden('Forbidden: Only Super Admin can manage salary permissions.')];
        }
        return [$user, null];
    }

    public function index()
    {
        if ($redirect = $this->requireSuperAdminPage()) {
            return $redirect;
        }

        $db = \Config\Database::connect();

        $roleRows = $db->table('role_permissions')
            ->where('permission_key', 'salary.view')
            ->get()
            ->getResultArray();
        $roleMap = [];
        foreach ($roleRows as $r) {
            $roleMap[$r['role']] = (int) $r['is_allowed'];
        }

        $roles = [];
        foreach (self::ROLE_LABELS as $roleKey => $label) {
            $roles[] = [
                'role'       => $roleKey,
                'label'      => $label,
                'is_allowed' => $roleKey === 'admin' ? 1 : ($roleMap[$roleKey] ?? 0),
                'locked'     => $roleKey === 'admin',
            ];
        }

        $users = $db->table('users u')
            ->select('u.id, u.username, u.email, u.role, ui.firstname, ui.lastname, ui.employee_id as emp_code, b.name as branch_name, up.access_mode')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('user_permissions up', "up.user_id = u.id AND up.permission_key = 'salary.view'", 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where('u.role !=', 'candidate')
            ->orderBy('ui.employee_id', 'ASC')
            ->orderBy('u.username', 'ASC')
            ->get()
            ->getResultArray();

        return view('settings/salary_permissions', [
            'roles'      => $roles,
            'users'      => $users,
            'roleLabels' => self::ROLE_LABELS,
            'roleMap'    => $roleMap,
        ]);
    }

    public function updateRole()
    {
        [$admin, $error] = $this->requireSuperAdminApi();
        if ($error) {
            return $error;
        }

        $role      = strtolower(trim((string) ($this->request->getPost('role') ?? '')));
        $isAllowed = (int) ($this->request->getPost('is_allowed') ?? 0) === 1 ? 1 : 0;

        if ($role === 'admin') {
            return $this->failValidationErrors(['role' => 'Super Admin always has salary.view access.']);
        }
        if (!array_key_exists($role, self::ROLE_LABELS)) {
            return $this->failValidationErrors(['role' => 'Invalid role selected.']);
        }

        $db      = \Config\Database::connect();
        $builder = $db->table('role_permissions');
        $now     = date('Y-m-d H:i:s');
        $existing = $builder->where('role', $role)->where('permission_key', 'salary.view')->get()->getRowArray();

        if ($existing) {
            $builder->where('id', $existing['id'])->update([
                'is_allowed' => $isAllowed,
                'updated_by' => (int) ($admin->sub ?? 0),
                'updated_at' => $now,
            ]);
        } else {
            $builder->insert([
                'role'           => $role,
                'permission_key' => 'salary.view',
                'is_allowed'     => $isAllowed,
                'updated_by'     => (int) ($admin->sub ?? 0),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }

        return $this->respond([
            'status'  => true,
            'message' => 'Role permission updated.',
        ]);
    }

    public function updateUser()
    {
        [$admin, $error] = $this->requireSuperAdminApi();
        if ($error) {
            return $error;
        }

        $userId     = (int) ($this->request->getPost('user_id') ?? 0);
        $accessMode = strtolower(trim((string) ($this->request->getPost('access_mode') ?? 'default')));

        if ($userId <= 0 || !in_array($accessMode, ['allow', 'deny', 'default'], true)) {
            return $this->failValidationErrors(['access_mode' => 'Invalid user or access mode.']);
        }

        $db      = \Config\Database::connect();
        $target  = $db->table('users')->where('id', $userId)->get()->getRowArray();
        if (!$target || strtolower((string) $target['role']) === 'admin') {
            return $this->failValidationErrors(['user_id' => 'Cannot override Super Admin permission.']);
        }

        $builder  = $db->table('user_permissions');
        $now      = date('Y-m-d H:i:s');
        $existing = $builder->where('user_id', $userId)->where('permission_key', 'salary.view')->get()->getRowArray();

        if ($accessMode === 'default') {
            if ($existing) {
                $builder->where('id', $existing['id'])->delete();
            }
        } elseif ($existing) {
            $builder->where('id', $existing['id'])->update([
                'access_mode' => $accessMode,
                'updated_by'  => (int) ($admin->sub ?? 0),
                'updated_at'  => $now,
            ]);
        } else {
            $builder->insert([
                'user_id'        => $userId,
                'permission_key' => 'salary.view',
                'access_mode'    => $accessMode,
                'updated_by'     => (int) ($admin->sub ?? 0),
                'created_at'     => $now,
                'updated_at'     => $now,
            ]);
        }

        return $this->respond([
            'status'  => true,
            'message' => 'User salary permission updated.',
        ]);
    }
}
