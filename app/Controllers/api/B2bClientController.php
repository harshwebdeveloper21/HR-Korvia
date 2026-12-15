<?php

namespace App\Controllers\Api;

use App\Models\B2bClientModel;
use App\Models\B2bCompanyModel;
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
        if ($role === 'admin') {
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
        if ($role === 'admin') {
            return true;
        }
        return b2b_can('b2b.companies', $user) || b2b_can('b2b.manage', $user);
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

        return view('b2b/clients', [
            'canManageClients' => $this->canManageClients($user),
            'role'             => strtolower((string) ($user->role ?? 'employee')),
            'isAdmin'          => strtolower((string) ($user->role ?? '')) === 'admin',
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

        $search   = trim((string) ($this->request->getGet('search') ?? ''));
        $category = trim((string) ($this->request->getGet('category') ?? ''));
        $city     = trim((string) ($this->request->getGet('city') ?? ''));
        $status   = trim((string) ($this->request->getGet('status') ?? ''));

        $builder = $this->clientModel->builder();
        $builder->where('deleted_at IS NULL');

        if ($search !== '') {
            $builder->groupStart()
                ->like('client_code', $search)
                ->orLike('client_name', $search)
                ->orLike('company_name', $search)
                ->orLike('contact_person_name', $search)
                ->orLike('mobile_number', $search)
                ->orLike('email_address', $search)
                ->orLike('product_name', $search)
                ->orLike('product_category', $search)
                ->orLike('city', $search)
                ->groupEnd();
        }
        if ($category !== '') {
            $builder->where('product_category', $category);
        }
        if ($city !== '') {
            $builder->where('city', $city);
        }
        if ($status !== '') {
            $builder->where('status', $status);
        }

        $clients = $builder->orderBy('id', 'DESC')->get()->getResultArray();

        // Stats & distinct filter options across all non-deleted clients
        $allRows = $this->clientModel->where('deleted_at IS NULL')->findAll();
        $activeCount = 0;
        $inactiveCount = 0;
        $categoriesMap = [];
        $citiesMap = [];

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
        }

        $categories = array_keys($categoriesMap);
        sort($categories, SORT_NATURAL | SORT_FLAG_CASE);
        $cities = array_keys($citiesMap);
        sort($cities, SORT_NATURAL | SORT_FLAG_CASE);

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
                'categories' => $categories,
                'cities'     => $cities,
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

        $client = $this->clientModel->where('deleted_at IS NULL')->find((int) $id);
        if (!$client) {
            return $this->failNotFound('Client not found.');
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

        $data = $this->sanitizeClientData($payload);
        $data['client_code'] = $this->clientModel->generateNextCode();
        $data['created_by']  = (int) ($user->sub ?? $user->id ?? 0) ?: null;

        $insertId = $this->clientModel->insert($data);
        if (!$insertId) {
            return $this->failServerError('Failed to create client record.');
        }

        $created = $this->clientModel->find($insertId);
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

        $existing = $this->clientModel->where('deleted_at IS NULL')->find((int) $id);
        if (!$existing) {
            return $this->failNotFound('Client not found.');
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
        if (!$this->clientModel->update((int) $id, $data)) {
            return $this->failServerError('Failed to update client record.');
        }

        $updated = $this->clientModel->find((int) $id);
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

        $existing = $this->clientModel->where('deleted_at IS NULL')->find((int) $id);
        if (!$existing) {
            return $this->failNotFound('Client not found.');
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
