<?php

namespace App\Controllers;

use App\Models\BranchModel;
use App\Models\DepartmentModel;
use App\Models\IncentivePolicyModel;
use App\Models\IncentivePolicySlabModel;
use App\Services\AuthService;

class IncentivePolicyController extends BaseController
{
    protected IncentivePolicyModel $policyModel;
    protected IncentivePolicySlabModel $slabModel;
    protected AuthService $authService;

    public const ROLE_LABELS = [
        'store_manager'   => 'Store Manager',
        'team_leader'     => 'Team Leader (Department)',
        'sales_executive' => 'Sales Executive',
        'cashier_service' => 'Service Executive & Cashier',
        'b2b_executive'   => 'B2B Business Development Executive',
        'custom'          => 'Custom / Other Role',
    ];

    public const BASIS_LABELS = [
        'store_net_sales'      => 'Store Monthly Net Sales (Excl. GST)',
        'department_net_sales' => 'Department Monthly Net Sales (Excl. GST)',
        'individual_net_sales' => 'Individual Monthly Net Sales (Excl. GST)',
        'b2b_net_sales'        => 'B2B Eligible Net Sales (Excl. GST)',
    ];

    public function __construct()
    {
        $this->policyModel = new IncentivePolicyModel();
        $this->slabModel   = new IncentivePolicySlabModel();
        $this->authService = new AuthService(service('request'));
    }

    /**
     * Restrict access to Admin / HR with salary view permission.
     */
    protected function authorizePage()
    {
        $user = $this->authService->check();
        $role = strtolower((string) ($user->role ?? session()->get('role') ?? ''));
        if (!$user || !in_array($role, ['admin', 'hr'], true) || !can_view_salary(null, $user)) {
            return $this->response->setStatusCode(403)->setBody('Access denied. Only Admin and HR can manage incentive policies.');
        }
        return null;
    }

    protected function authorizeApi(): ?array
    {
        $user = $this->authService->check();
        $role = strtolower((string) ($user->role ?? session()->get('role') ?? ''));
        if (!$user) {
            return [null, $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Unauthorized'])];
        }
        if (!in_array($role, ['admin', 'hr'], true) || !can_view_salary(null, $user)) {
            return [null, $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Forbidden'])];
        }
        return [$user, null];
    }

    /**
     * GET /incentive-policies
     */
    public function index()
    {
        if ($denied = $this->authorizePage()) {
            return $denied;
        }

        $filters = [
            'branch_id' => $this->request->getGet('branch_id'),
            'role_key'  => $this->request->getGet('role_key'),
            'is_active' => $this->request->getGet('is_active') ?? '',
        ];

        $policies    = $this->policyModel->getPoliciesWithRelations($filters);
        $branches    = (new BranchModel())->where('status', 'active')->orderBy('name', 'ASC')->findAll();
        $departments = (new DepartmentModel())->orderBy('department_name', 'ASC')->findAll();

        $totalPolicies  = count($policies);
        $activePolicies = count(array_filter($policies, static fn ($p) => (int) ($p['is_active'] ?? 0) === 1));

        return view('payroll/incentive_policies', [
            'policies'       => $policies,
            'branches'       => $branches,
            'departments'    => $departments,
            'filters'        => $filters,
            'roleLabels'     => self::ROLE_LABELS,
            'basisLabels'    => self::BASIS_LABELS,
            'totalPolicies'  => $totalPolicies,
            'activePolicies' => $activePolicies,
        ]);
    }

    /**
     * GET /api/incentive-policies/(:num)
     */
    public function get($id = null)
    {
        [, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }

        $policy = $this->policyModel->find((int) $id);
        if (!$policy) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Policy not found.']);
        }

        $slabs = $this->slabModel->getByPolicy((int) $id);

        return $this->response->setJSON([
            'status' => 'success',
            'data'   => [
                'policy' => $policy,
                'slabs'  => $slabs,
            ],
        ]);
    }

    /**
     * POST /api/incentive-policies/save
     */
    public function save()
    {
        [$user, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }

        $payload = $this->request->getJSON(true);
        if (!is_array($payload)) {
            $payload = $this->request->getPost();
        }

        $id                  = (int) ($payload['id'] ?? 0);
        $policyName          = trim((string) ($payload['policy_name'] ?? ''));
        $roleKey             = trim((string) ($payload['role_key'] ?? ''));
        $targetBasis         = trim((string) ($payload['target_basis'] ?? ''));
        $monthlyTargetRaw    = $payload['monthly_target_amount'] ?? '';
        $monthlyTargetAmount = is_numeric($monthlyTargetRaw) ? (float) $monthlyTargetRaw : 0.0;
        $payoutMode          = trim((string) ($payload['payout_mode'] ?? 'fixed_amount'));
        $maxCapRaw           = $payload['max_cap_percent'] ?? '';
        $maxCapPercent       = ($maxCapRaw === '' || $maxCapRaw === null) ? null : (float) $maxCapRaw;
        $minAchRaw           = $payload['min_achievement_pct'] ?? '';
        $minAchievementPct   = ($minAchRaw === '' || $minAchRaw === null) ? 0.0 : (float) $minAchRaw;
        $minMarginRaw        = $payload['min_gross_margin_pct'] ?? '';
        $minGrossMarginPct   = ($minMarginRaw === '' || $minMarginRaw === null) ? 0.0 : (float) $minMarginRaw;
        $minReviewsRaw       = $payload['min_google_reviews'] ?? '';
        $minGoogleReviews    = ($minReviewsRaw === '' || $minReviewsRaw === null) ? 0 : (int) $minReviewsRaw;
        $branchId            = !empty($payload['branch_id']) ? (int) $payload['branch_id'] : null;
        $departmentId        = !empty($payload['department_id']) ? (int) $payload['department_id'] : null;
        $excludeGst          = isset($payload['exclude_gst']) ? (int) ((bool) $payload['exclude_gst']) : 1;
        $isActive            = isset($payload['is_active']) ? (int) ((bool) $payload['is_active']) : 1;
        $notes               = trim((string) ($payload['notes'] ?? ''));
        $slabsInput          = $payload['slabs'] ?? [];

        $errors = [];

        if ($policyName === '') {
            $errors['policy_name'] = 'Policy Name is required.';
        } elseif (mb_strlen($policyName) < 3) {
            $errors['policy_name'] = 'Policy Name must be at least 3 characters.';
        }

        if (!array_key_exists($roleKey, self::ROLE_LABELS)) {
            $errors['role_key'] = 'Please select a valid Role / Position.';
        }

        if (!array_key_exists($targetBasis, self::BASIS_LABELS)) {
            $errors['target_basis'] = 'Please select a valid Target Basis.';
        }

        if ($monthlyTargetRaw === '' || !is_numeric($monthlyTargetRaw) || $monthlyTargetAmount <= 0) {
            $errors['monthly_target_amount'] = 'Monthly Target must be greater than 0.';
        }

        if ($maxCapPercent !== null && ($maxCapPercent < 0 || $maxCapPercent > 100)) {
            $errors['max_cap_percent'] = 'Max Cap % must be between 0 and 100.';
        }

        if ($minAchievementPct < 0 || $minAchievementPct > 1000) {
            $errors['min_achievement_pct'] = 'Min Achievement % must be 0 or greater.';
        }

        if ($minGrossMarginPct < 0 || $minGrossMarginPct > 100) {
            $errors['min_gross_margin_pct'] = 'Min Gross Margin % must be between 0 and 100.';
        }

        if ($minGoogleReviews < 0) {
            $errors['min_google_reviews'] = 'Min Google Reviews cannot be negative.';
        }

        $cleanSlabs = [];
        if (!is_array($slabsInput) || count($slabsInput) === 0) {
            $errors['slabs'] = 'Please add at least one achievement slab row.';
        } else {
            foreach ($slabsInput as $idx => $s) {
                $rowNum = $idx + 1;
                $minPct = is_numeric($s['min_achievement_pct'] ?? '') ? (float) $s['min_achievement_pct'] : null;
                $maxRaw = $s['max_achievement_pct'] ?? '';
                $maxPct = ($maxRaw === '' || $maxRaw === null) ? null : (is_numeric($maxRaw) ? (float) $maxRaw : -1);
                $type   = (($s['payout_type'] ?? 'fixed') === 'percent') ? 'percent' : 'fixed';
                $valRaw = $s['payout_value'] ?? '';
                $val    = is_numeric($valRaw) ? (float) $valRaw : -1;
                $label  = trim((string) ($s['slab_label'] ?? ''));

                if ($minPct === null || $minPct < 0) {
                    $errors['slabs'] = "Slab Row #{$rowNum}: Min % must be 0 or greater.";
                    break;
                }
                if ($maxPct !== null && $maxPct < $minPct) {
                    $errors['slabs'] = "Slab Row #{$rowNum}: Max % must be greater than or equal to Min %.";
                    break;
                }
                if ($val < 0) {
                    $errors['slabs'] = "Slab Row #{$rowNum}: Amount / % cannot be negative.";
                    break;
                }
                if ($type === 'percent' && $val > 100) {
                    $errors['slabs'] = "Slab Row #{$rowNum}: Percentage payout cannot exceed 100%.";
                    break;
                }
                if ($label === '') {
                    $label = $maxPct === null ? ($minPct . '% & Above') : ($minPct . '% - ' . $maxPct . '%');
                }

                $cleanSlabs[] = [
                    'slab_label'          => $label,
                    'min_achievement_pct' => $minPct,
                    'max_achievement_pct' => $maxPct,
                    'payout_type'         => $type,
                    'payout_value'        => $val,
                    'sort_order'          => $rowNum,
                ];
            }
        }

        if (!empty($errors)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => reset($errors),
                'errors'  => $errors,
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $record = [
            'policy_name'           => $policyName,
            'branch_id'             => $branchId,
            'department_id'         => $departmentId,
            'role_key'              => $roleKey,
            'target_basis'          => $targetBasis,
            'monthly_target_amount' => $monthlyTargetAmount,
            'payout_mode'           => in_array($payoutMode, ['fixed_amount', 'percent_of_sales', 'mixed'], true) ? $payoutMode : 'fixed_amount',
            'max_cap_percent'       => $maxCapPercent,
            'min_achievement_pct'   => $minAchievementPct,
            'min_gross_margin_pct'  => $minGrossMarginPct,
            'min_google_reviews'    => $minGoogleReviews,
            'exclude_gst'           => $excludeGst,
            'notes'                 => $notes,
            'is_active'             => $isActive,
            'updated_by'            => (int) ($user->sub ?? 0),
        ];

        if ($id > 0) {
            $existing = $this->policyModel->find($id);
            if (!$existing) {
                $db->transRollback();
                return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Policy not found.']);
            }
            $this->policyModel->update($id, $record);
            $policyId = $id;
            $this->slabModel->where('policy_id', $policyId)->delete();
        } else {
            $record['policy_code'] = strtoupper('POL_' . preg_replace('/[^A-Z0-9]+/i', '_', $roleKey) . '_' . substr(bin2hex(random_bytes(3)), 0, 6));
            $record['created_by']  = (int) ($user->sub ?? 0);
            $policyId = (int) $this->policyModel->insert($record, true);
        }

        foreach ($cleanSlabs as $slab) {
            $slab['policy_id'] = $policyId;
            $this->slabModel->insert($slab);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setStatusCode(500)->setJSON(['status' => 'error', 'message' => 'Failed to save incentive policy.']);
        }

        return $this->response->setJSON([
            'status'    => 'success',
            'message'   => $id > 0 ? 'Incentive policy updated successfully.' : 'Incentive policy created successfully.',
            'policy_id' => $policyId,
        ]);
    }

    /**
     * POST /api/incentive-policies/toggle/(:num)
     */
    public function toggleStatus($id = null)
    {
        [$user, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }

        $policy = $this->policyModel->find((int) $id);
        if (!$policy) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Policy not found.']);
        }

        $next = (int) ($policy['is_active'] ?? 0) === 1 ? 0 : 1;
        $this->policyModel->update((int) $id, [
            'is_active'  => $next,
            'updated_by' => (int) ($user->sub ?? 0),
        ]);

        return $this->response->setJSON([
            'status'    => 'success',
            'is_active' => $next,
            'message'   => $next ? 'Policy activated.' : 'Policy deactivated.',
        ]);
    }

    /**
     * DELETE /api/incentive-policies/delete/(:num)
     */
    public function delete($id = null)
    {
        [, $err] = $this->authorizeApi();
        if ($err) {
            return $err;
        }

        $policy = $this->policyModel->find((int) $id);
        if (!$policy) {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Policy not found.']);
        }

        $this->policyModel->delete((int) $id);

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Incentive policy deleted.',
        ]);
    }
}
