<?php

namespace App\Controllers\Api;

use App\Models\B2bClientModel;
use App\Models\B2bCompanyModel;
use App\Models\DepartmentModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class B2bClientController extends ResourceController
{
    private AuthService $authService;
    private B2bClientModel $clientModel;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
        $this->clientModel = new B2bClientModel();
        B2bCompanyModel::ensureTablesExist();
        B2bClientModel::ensureTableExists();
        helper(['b2b_permission_helper']);
    }

    private function canViewClients(?object $user): bool
    {
        if (!$user) {
            return false;
        }
        $role = strtolower((string) ($user->role ?? ''));
        if (in_array($role, ['admin', 'hr'], true)) {
            return true;
        }
        return b2b_can('b2b.view', $user)
            || b2b_can('b2b.companies', $user)
            || b2b_can('b2b.manage', $user);
    }

    private function canManageClients(?object $user): bool
    {
        if (!$user) {
            return false;
        }
        $role = strtolower((string) ($user->role ?? ''));
        if (in_array($role, ['admin', 'hr'], true)) {
            return true;
        }
        return b2b_can('b2b.companies', $user) || b2b_can('b2b.manage', $user);
    }

    private function resolveUserDepartmentId(int $uid, ?object $user = null): int
    {
        $linked = b2b_get_linked_employee($user);
        if (!empty($linked['department_id'])) {
            return (int) $linked['department_id'];
        }
        if ($uid <= 0) {
            return 0;
        }
        $db    = \Config\Database::connect();
        $uiRow = $db->table('user_info')->select('department_id')->where('user_id', $uid)->get()->getRowArray();
        if (!empty($uiRow['department_id'])) {
            return (int) $uiRow['department_id'];
        }
        $uRow = $db->table('users')->select('department_id')->where('id', $uid)->get()->getRowArray();
        return (int) ($uRow['department_id'] ?? 0);
    }

    private function resolveClientScope(?object $user): array
    {
        $role   = strtolower(trim((string) ($user->role ?? 'employee')));
        $uid    = (int) ($user->sub ?? $user->id ?? 0);
        $deptId = $this->resolveUserDepartmentId($uid, $user);

        if (in_array($role, ['admin', 'hr'], true)) {
            return ['mode' => 'all', 'user_id' => $uid, 'department_id' => $deptId, 'is_admin_hr' => true];
        }
        if ($role === 'department_manager' && $deptId > 0) {
            return ['mode' => 'department', 'user_id' => $uid, 'department_id' => $deptId, 'is_admin_hr' => false];
        }

        return ['mode' => 'own', 'user_id' => $uid, 'department_id' => $deptId, 'is_admin_hr' => false];
    }

    private function buildScopedClientQuery(array $scope)
    {
        $db = \Config\Database::connect();
        $builder = $db->table('b2b_clients c')
            ->select("c.*,
                COALESCE(c.department_id, be.department_id, ui.department_id, u.department_id) AS effective_department_id,
                COALESCE(d.department_name, '') AS department_name,
                COALESCE(
                    NULLIF(TRIM(CONCAT(COALESCE(be.first_name,''), ' ', COALESCE(be.last_name,''))), ''),
                    NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''),
                    u.username,
                    ''
                ) AS owner_name")
            ->join('users u', 'u.id = c.created_by', 'left')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('b2b_employees be', 'be.user_id = u.id AND be.deleted_at IS NULL', 'left')
            ->join('department d', 'd.id = COALESCE(c.department_id, be.department_id, ui.department_id, u.department_id)', 'left')
            ->where('c.deleted_at IS NULL');

        if ($scope['mode'] === 'own') {
            $builder->where('c.created_by', (int) $scope['user_id']);
        } elseif ($scope['mode'] === 'department') {
            $deptId = (int) $scope['department_id'];
            $uid    = (int) $scope['user_id'];
            $builder->groupStart()
                ->where('COALESCE(c.department_id, be.department_id, ui.department_id, u.department_id)', $deptId)
                ->orWhere('c.created_by', $uid)
                ->groupEnd();
        }

        return $builder;
    }

    private function canAccessClientRow(int $clientId, array $scope): ?array
    {
        $row = $this->buildScopedClientQuery($scope)
            ->where('c.id', $clientId)
            ->get()
            ->getRowArray();

        return $row ?: null;
    }

    private function getInputPayload(): array
    {
        $json = $this->request->getJSON(true);
        if (is_array($json) && !empty($json)) {
            return $json;
        }
        $post = $this->request->getPost();
        if (!empty($post)) {
            return $post;
        }
        $raw = $this->request->getRawInput();
        return is_array($raw) ? $raw : [];
    }

    /**
     * GET /b2b/clients
     */
    public function index()
    {
        $user = $this->authService->check();
        if (!$user) {
            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        if (!$this->canViewClients($user)) {
            return redirect()->to('/dashboard')->with('error', 'You do not have permission to access B2B Client Management.');
        }

        $scope       = $this->resolveClientScope($user);
        $departments = (new DepartmentModel())->orderBy('department_name', 'ASC')->findAll();

        return view('b2b/clients', [
            'canManageClients' => $this->canManageClients($user),
            'role'             => strtolower((string) ($user->role ?? 'employee')),
            'isAdmin'          => strtolower((string) ($user->role ?? '')) === 'admin',
            'isAdminOrHr'      => !empty($scope['is_admin_hr']),
            'isOwnScope'       => ($scope['mode'] === 'own'),
            'departments'      => $departments,
        ]);
    }

    /**
     * GET /api/b2b/clients
     */
    public function list()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized: Token missing or invalid.');
        }
        if (!$this->canViewClients($user)) {
            return $this->failForbidden('Forbidden: You do not have permission to view B2B clients.');
        }

        $scope        = $this->resolveClientScope($user);
        $search       = trim((string) ($this->request->getGet('search') ?? ''));
        $category     = trim((string) ($this->request->getGet('category') ?? ''));
        $city         = trim((string) ($this->request->getGet('city') ?? ''));
        $status       = trim((string) ($this->request->getGet('status') ?? ''));
        $departmentId = (int) ($this->request->getGet('department_id') ?? 0);

        $builder = $this->buildScopedClientQuery($scope);

        if ($search !== '') {
            $builder->groupStart()
                ->like('c.client_code', $search)
                ->orLike('c.client_name', $search)
                ->orLike('c.company_name', $search)
                ->orLike('c.contact_person_name', $search)
                ->orLike('c.mobile_number', $search)
                ->orLike('c.email_address', $search)
                ->orLike('c.product_name', $search)
                ->orLike('c.product_category', $search)
                ->orLike('c.city', $search)
                ->orLike('d.department_name', $search)
                ->orLike('u.username', $search)
                ->groupEnd();
        }
        if ($category !== '') {
            $builder->where('c.product_category', $category);
        }
        if ($city !== '') {
            $builder->where('c.city', $city);
        }
        if ($status !== '') {
            $builder->where('c.status', $status);
        }
        if ($departmentId > 0 && !empty($scope['is_admin_hr'])) {
            $builder->where('COALESCE(c.department_id, be.department_id, ui.department_id, u.department_id)', $departmentId);
        }

        $clients = $builder->orderBy('c.id', 'DESC')->get()->getResultArray();

        // Stats & distinct filter options across all clients within the user's scope
        $allRows       = $this->buildScopedClientQuery($scope)->get()->getResultArray();
        $activeCount   = 0;
        $inactiveCount = 0;
        $categoriesMap = [];
        $citiesMap     = [];
        $deptCounts    = [];

        foreach ($allRows as $row) {
            if (($row['status'] ?? 'active') === 'active') {
                $activeCount++;
            } else {
                $inactiveCount++;
            }
            $cat = trim((string) ($row['product_category'] ?? ''));
            if ($cat !== '') {
                $categoriesMap[$cat] = true;
            }
            $ct = trim((string) ($row['city'] ?? ''));
            if ($ct !== '') {
                $citiesMap[$ct] = true;
            }
            $dId   = (int) ($row['effective_department_id'] ?? 0);
            $dName = trim((string) ($row['department_name'] ?? ''));
            if ($dId > 0 && $dName !== '') {
                if (!isset($deptCounts[$dId])) {
                    $deptCounts[$dId] = ['id' => $dId, 'name' => $dName, 'count' => 0];
                }
                $deptCounts[$dId]['count']++;
            }
        }

        $categories = array_keys($categoriesMap);
        sort($categories, SORT_NATURAL | SORT_FLAG_CASE);
        $cities = array_keys($citiesMap);
        sort($cities, SORT_NATURAL | SORT_FLAG_CASE);

        $departmentsList = array_values($deptCounts);
        usort($departmentsList, static fn ($a, $b) => strcasecmp($a['name'], $b['name']));

        return $this->respond([
            'status' => 'success',
            'data'   => $clients,
            'stats'  => [
                'total'      => count($allRows),
                'active'     => $activeCount,
                'inactive'   => $inactiveCount,
                'categories' => count($categories),
            ],
            'filters' => [
                'categories'  => $categories,
                'cities'      => $cities,
                'departments' => !empty($scope['is_admin_hr']) ? $departmentsList : [],
            ],
        ]);
    }

    /**
     * GET /api/b2b/clients/(:num)
     */
    public function show($id = null)
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized: Token missing or invalid.');
        }
        if (!$this->canViewClients($user)) {
            return $this->failForbidden('Forbidden: You do not have permission to view B2B clients.');
        }

        $scope = $this->resolveClientScope($user);
        $raw   = $this->clientModel->where('deleted_at IS NULL')->find((int) $id);
        if (!$raw) {
            return $this->failNotFound('Client not found.');
        }

        $client = $this->canAccessClientRow((int) $id, $scope);
        if (!$client) {
            return $this->failForbidden('Forbidden: You can only view your own B2B clients.');
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $client,
        ]);
    }

    /**
     * POST /api/b2b/clients
     */
    public function store()
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized: Token missing or invalid.');
        }
        if (!$this->canManageClients($user)) {
            return $this->failForbidden('Forbidden: You do not have permission to add B2B clients.');
        }

        $payload = $this->getInputPayload();
        $errors  = $this->validateClientPayload($payload);
        if (!empty($errors)) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Validation failed. Please check the highlighted fields.',
                'errors'  => $errors,
            ], 422);
        }

        $scope = $this->resolveClientScope($user);
        $data  = $this->sanitizeClientData($payload);
        $data['client_code'] = $this->clientModel->generateNextCode();
        $data['created_by']  = (int) ($user->sub ?? $user->id ?? 0) ?: null;

        $reqDeptId = !empty($payload['department_id']) ? (int) $payload['department_id'] : 0;
        $deptId    = (!empty($scope['is_admin_hr']) && $reqDeptId > 0) ? $reqDeptId : (int) ($scope['department_id'] ?? 0);
        $data['department_id'] = $deptId > 0 ? $deptId : null;

        $insertId = $this->clientModel->insert($data);
        if (!$insertId) {
            return $this->failServerError('Failed to create client record.');
        }

        $created = $this->canAccessClientRow((int) $insertId, $scope) ?? $this->clientModel->find($insertId);
        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Client added successfully.',
            'data'    => $created,
        ]);
    }

    /**
     * POST|PUT /api/b2b/clients/(:num)
     */
    public function update($id = null)
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized: Token missing or invalid.');
        }
        if (!$this->canManageClients($user)) {
            return $this->failForbidden('Forbidden: You do not have permission to update B2B clients.');
        }

        $scope    = $this->resolveClientScope($user);
        $existing = $this->clientModel->where('deleted_at IS NULL')->find((int) $id);
        if (!$existing) {
            return $this->failNotFound('Client not found.');
        }
        if (!$this->canAccessClientRow((int) $id, $scope)) {
            return $this->failForbidden('Forbidden: You can only update your own B2B clients.');
        }

        $payload = $this->getInputPayload();
        $errors  = $this->validateClientPayload($payload);
        if (!empty($errors)) {
            return $this->respond([
                'status'  => 'error',
                'message' => 'Validation failed. Please check the highlighted fields.',
                'errors'  => $errors,
            ], 422);
        }

        $data = $this->sanitizeClientData($payload);
        if (!empty($scope['is_admin_hr']) && array_key_exists('department_id', $payload)) {
            $data['department_id'] = !empty($payload['department_id']) ? (int) $payload['department_id'] : null;
        }
        if (!$this->clientModel->update((int) $id, $data)) {
            return $this->failServerError('Failed to update client record.');
        }

        $updated = $this->canAccessClientRow((int) $id, $scope) ?? $this->clientModel->find((int) $id);
        return $this->respond([
            'status'  => 'success',
            'message' => 'Client updated successfully.',
            'data'    => $updated,
        ]);
    }

    /**
     * DELETE /api/b2b/clients/(:num)
     */
    public function delete($id = null)
    {
        $user = $this->authService->check();
        if (!$user) {
            return $this->failUnauthorized('Unauthorized: Token missing or invalid.');
        }
        if (!$this->canManageClients($user)) {
            return $this->failForbidden('Forbidden: You do not have permission to delete B2B clients.');
        }

        $scope    = $this->resolveClientScope($user);
        $existing = $this->clientModel->where('deleted_at IS NULL')->find((int) $id);
        if (!$existing) {
            return $this->failNotFound('Client not found.');
        }
        if (!$this->canAccessClientRow((int) $id, $scope)) {
            return $this->failForbidden('Forbidden: You can only delete your own B2B clients.');
        }

        if (!$this->clientModel->delete((int) $id)) {
            return $this->failServerError('Failed to delete client record.');
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Client deleted successfully.',
        ]);
    }

    private function validateClientPayload(array $payload): array
    {
        $errors = [];

        $clientName = trim((string) ($payload['client_name'] ?? ''));
        $companyName = trim((string) ($payload['company_name'] ?? ''));
        $mobile = trim((string) ($payload['mobile_number'] ?? ''));
        $email = trim((string) ($payload['email_address'] ?? ''));
        $productName = trim((string) ($payload['product_name'] ?? ''));
        $status = strtolower(trim((string) ($payload['status'] ?? 'active')));

        if ($clientName === '' || mb_strlen($clientName) < 2) {
            $errors['client_name'] = 'Client Name is required (minimum 2 characters).';
        }
        if ($companyName === '' || mb_strlen($companyName) < 2) {
            $errors['company_name'] = 'Company Name is required (minimum 2 characters).';
        }
        if ($mobile === '') {
            $errors['mobile_number'] = 'Mobile Number is required.';
        } elseif (!preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile)) {
            $errors['mobile_number'] = 'Enter a valid mobile number (7 to 20 digits).';
        }
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email_address'] = 'Enter a valid email address.';
        }
        if ($productName === '') {
            $errors['product_name'] = 'Product Name is required.';
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $errors['status'] = 'Status must be active or inactive.';
        }

        return $errors;
    }

    private function sanitizeClientData(array $payload): array
    {
        $status = strtolower(trim((string) ($payload['status'] ?? 'active')));
        if (!in_array($status, ['active', 'inactive'], true)) {
            $status = 'active';
        }

        return [
            'client_name'         => trim((string) ($payload['client_name'] ?? '')),
            'company_name'        => trim((string) ($payload['company_name'] ?? '')),
            'contact_person_name' => trim((string) ($payload['contact_person_name'] ?? '')),
            'mobile_number'       => trim((string) ($payload['mobile_number'] ?? '')),
            'email_address'       => trim((string) ($payload['email_address'] ?? '')),
            'client_address'      => trim((string) ($payload['client_address'] ?? '')),
            'city'                => trim((string) ($payload['city'] ?? '')),
            'state'               => trim((string) ($payload['state'] ?? '')),
            'country'             => trim((string) ($payload['country'] ?? 'India')) ?: 'India',
            'product_name'        => trim((string) ($payload['product_name'] ?? '')),
            'product_category'    => trim((string) ($payload['product_category'] ?? '')),
            'product_description' => trim((string) ($payload['product_description'] ?? '')),
            'additional_notes'    => trim((string) ($payload['additional_notes'] ?? '')),
            'status'              => $status,
        ];
    }
}
