<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\SalaryGroupModel;
use CodeIgniter\API\ResponseTrait;

class SalaryGroupController extends BaseController
{
    use ResponseTrait;

    protected SalaryGroupModel $groupModel;

    public function __construct()
    {
        $this->groupModel = new SalaryGroupModel();
    }

    /**
     * GET /salary-groups/manage — Salary Groups CRUD page.
     */
    public function manage()
    {
        return view('payroll/salary_groups');
    }

    /**
     * GET /salary-groups — Active salary groups only (for dropdowns).
     */
    public function index()
    {
        $groups = $this->groupModel->getActiveGroups();
        $data = array_map(static function (array $g): array {
            return [
                'id'              => (int) $g['id'],
                'name'            => $g['group_name'],
                'group_code'      => $g['group_code'],
                'pf_applicable'   => (bool) ($g['pf_enabled'] ?? false),
                'esic_applicable' => (bool) ($g['esic_enabled'] ?? false),
                'pt_applicable'   => (bool) ($g['pt_enabled'] ?? false),
                'pt_amount'       => (float) ($g['pt_amount'] ?? 0),
                'status'          => $g['status'] ?? ((int) ($g['is_active'] ?? 1) === 1 ? 'active' : 'inactive'),
            ];
        }, $groups);

        return $this->respond(['status' => true, 'data' => $data]);
    }

    /**
     * GET /salary-groups/all — All salary groups (active + inactive).
     */
    public function all()
    {
        $groups = $this->groupModel->orderBy('id', 'ASC')->findAll();
        return $this->respond(['status' => true, 'data' => $groups]);
    }

    /**
     * POST /salary-groups — Create a new salary group.
     */
    public function store()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $name  = trim((string) ($input['name'] ?? $input['group_name'] ?? ''));

        if ($name === '') {
            return $this->failValidationErrors(['name' => 'Salary group name is required.']);
        }

        if ($this->groupModel->where('group_name', $name)->first()) {
            return $this->failValidationErrors(['name' => 'Salary group name must be unique.']);
        }

        $pfApplicable = !empty($input['pf_applicable']) ? 1 : 0;
        $ptApplicable = !empty($input['pt_applicable']) ? 1 : 0;
        $status       = ($input['status'] ?? 'active') === 'inactive' ? 'inactive' : 'active';
        $ptAmount     = $ptApplicable ? (float) ($input['pt_amount'] ?? 200.00) : 0.00;
        $code         = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '_', $name)) . '_' . time();

        $id = $this->groupModel->insert([
            'group_code'   => $code,
            'group_name'   => $name,
            'pf_enabled'   => $pfApplicable,
            'esic_enabled' => 0,
            'pt_enabled'   => $ptApplicable,
            'pt_amount'    => $ptAmount,
            'status'       => $status,
            'is_active'    => $status === 'active' ? 1 : 0,
        ]);

        return $this->respondCreated(['status' => true, 'id' => $id, 'message' => 'Salary group created.']);
    }

    /**
     * PUT /salary-groups/(:num) — Update a salary group.
     */
    public function update($id = null)
    {
        $group = $this->groupModel->find((int) $id);
        if (!$group) {
            return $this->failNotFound('Salary group not found.');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $name  = trim((string) ($input['name'] ?? $input['group_name'] ?? $group['group_name']));

        if ($name === '') {
            return $this->failValidationErrors(['name' => 'Salary group name is required.']);
        }

        $dup = $this->groupModel->where('group_name', $name)->where('id !=', (int) $id)->first();
        if ($dup) {
            return $this->failValidationErrors(['name' => 'Salary group name must be unique.']);
        }

        $pfApplicable = isset($input['pf_applicable']) ? (!empty($input['pf_applicable']) ? 1 : 0) : (int) $group['pf_enabled'];
        $ptApplicable = isset($input['pt_applicable']) ? (!empty($input['pt_applicable']) ? 1 : 0) : (int) $group['pt_enabled'];
        $status       = isset($input['status'])
            ? (($input['status'] === 'inactive') ? 'inactive' : 'active')
            : ($group['status'] ?? 'active');

        $this->groupModel->update((int) $id, [
            'group_name' => $name,
            'pf_enabled' => $pfApplicable,
            'pt_enabled' => $ptApplicable,
            'pt_amount'  => $ptApplicable ? (float) ($input['pt_amount'] ?? ($group['pt_amount'] ?: 200.00)) : 0.00,
            'status'     => $status,
            'is_active'  => $status === 'active' ? 1 : 0,
        ]);

        return $this->respond(['status' => true, 'message' => 'Salary group updated.']);
    }

    /**
     * DELETE /salary-groups/(:num) — Deactivate if assigned to employees; otherwise delete.
     */
    public function delete($id = null)
    {
        $group = $this->groupModel->find((int) $id);
        if (!$group) {
            return $this->failNotFound('Salary group not found.');
        }

        $db = \Config\Database::connect();
        $assignedCount = 0;
        if ($db->tableExists('employee_salary_structures') && $db->fieldExists('salary_group_id', 'employee_salary_structures')) {
            $assignedCount += $db->table('employee_salary_structures')->where('salary_group_id', (int) $id)->countAllResults();
        }
        if ($db->tableExists('user_info') && $db->fieldExists('salary_group_id', 'user_info')) {
            $assignedCount += $db->table('user_info')->where('salary_group_id', (int) $id)->countAllResults();
        }

        if ($assignedCount > 0) {
            $this->groupModel->update((int) $id, ['status' => 'inactive', 'is_active' => 0]);
            return $this->respond([
                'status'  => true,
                'message' => 'Salary group is assigned to employees and was deactivated instead of deleted.',
            ]);
        }

        $this->groupModel->delete((int) $id);
        return $this->respondDeleted(['status' => true, 'message' => 'Salary group deleted.']);
    }
}
