<?php

namespace App\Controllers\Api;

use App\Models\HolidayGroupModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class HolidayGroupController extends ResourceController
{
    private AuthService $authService;
    private HolidayGroupModel $groupModel;

    public function __construct()
    {
        $this->authService = new AuthService(service('request'));
        $this->groupModel  = new HolidayGroupModel();
    }

    private function getAuthorizedUser()
    {
        $user = $this->authService->check();
        if (!$user) {
            return null;
        }
        $role = strtolower((string) ($user->role ?? ''));
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true)) {
            return false;
        }
        return $user;
    }

    private function ensureTablesExist(): void
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('holiday_groups')) {
            $db->query("CREATE TABLE IF NOT EXISTS `holiday_groups` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `group_name` VARCHAR(150) NOT NULL,
                `description` TEXT NULL,
                `is_default` TINYINT(1) NOT NULL DEFAULT 0,
                `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
                `created_by` INT(11) UNSIGNED NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                PRIMARY KEY (`id`),
                UNIQUE KEY `uniq_holiday_group_name` (`group_name`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        if (!$db->tableExists('holiday_group_items')) {
            $db->query("CREATE TABLE IF NOT EXISTS `holiday_group_items` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `holiday_group_id` INT(11) UNSIGNED NOT NULL,
                `holiday_id` INT(11) UNSIGNED NOT NULL,
                `created_at` DATETIME NULL,
                PRIMARY KEY (`id`),
                KEY `idx_hgi_group` (`holiday_group_id`),
                KEY `idx_hgi_holiday` (`holiday_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        if (!$db->tableExists('holiday_group_assignments')) {
            $db->query("CREATE TABLE IF NOT EXISTS `holiday_group_assignments` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `holiday_group_id` INT(11) UNSIGNED NOT NULL,
                `target_type` ENUM('branch','employee') NOT NULL DEFAULT 'branch',
                `target_id` INT(11) UNSIGNED NOT NULL,
                `created_at` DATETIME NULL,
                PRIMARY KEY (`id`),
                KEY `idx_hga_group` (`holiday_group_id`),
                KEY `idx_hga_target` (`target_type`, `target_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    /**
     * GET /holiday-groups
     */
    public function index()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return redirect()->to('/login');
        }
        if ($user === false) {
            return redirect()->to('/dashboard')->with('error', 'Access denied.');
        }

        $this->ensureTablesExist();
        return view('holidays/holiday_groups');
    }

    /**
     * GET /api/holiday-groups/list
     */
    public function list()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $db = \Config\Database::connect();

        $groups = $this->groupModel->orderBy('is_default', 'DESC')->orderBy('id', 'ASC')->findAll();

        $holidayCounts = [];
        foreach ($db->table('holiday_group_items')->select('holiday_group_id, COUNT(*) AS cnt')->groupBy('holiday_group_id')->get()->getResultArray() as $r) {
            $holidayCounts[(int) $r['holiday_group_id']] = (int) $r['cnt'];
        }

        $branchCounts = [];
        $empCounts    = [];
        foreach ($db->table('holiday_group_assignments')->select('holiday_group_id, target_type, COUNT(*) AS cnt')->groupBy(['holiday_group_id', 'target_type'])->get()->getResultArray() as $r) {
            $gid = (int) $r['holiday_group_id'];
            if ($r['target_type'] === 'branch') {
                $branchCounts[$gid] = (int) $r['cnt'];
            } else {
                $empCounts[$gid] = (int) $r['cnt'];
            }
        }

        $data = array_map(static function (array $g) use ($holidayCounts, $branchCounts, $empCounts): array {
            $gid = (int) $g['id'];
            return [
                'id'             => $gid,
                'group_name'     => $g['group_name'],
                'description'    => $g['description'] ?? '',
                'is_default'     => (int) ($g['is_default'] ?? 0),
                'status'         => $g['status'] ?? 'active',
                'holiday_count'  => $holidayCounts[$gid] ?? 0,
                'branch_count'   => $branchCounts[$gid] ?? 0,
                'employee_count' => $empCounts[$gid] ?? 0,
            ];
        }, $groups);

        return $this->respond(['status' => true, 'data' => $data]);
    }

    /**
     * POST /api/holiday-groups/save
     */
    public function save()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $id          = (int) ($input['id'] ?? 0);
        $name        = trim((string) ($input['group_name'] ?? ''));
        $description = trim((string) ($input['description'] ?? ''));
        $isDefault   = !empty($input['is_default']) ? 1 : 0;
        $status      = (($input['status'] ?? 'active') === 'inactive') ? 'inactive' : 'active';

        if ($name === '') {
            return $this->failValidationErrors(['group_name' => 'Holiday group name is required.']);
        }

        $dupQuery = $this->groupModel->where('group_name', $name);
        if ($id > 0) {
            $dupQuery->where('id !=', $id);
        }
        if ($dupQuery->first()) {
            return $this->failValidationErrors(['group_name' => 'A holiday group with this name already exists.']);
        }

        if ($isDefault === 1) {
            $this->groupModel->where('id >', 0)->set(['is_default' => 0])->update();
        }

        $payload = [
            'group_name'  => $name,
            'description' => $description !== '' ? $description : null,
            'is_default'  => $isDefault,
            'status'      => $status,
        ];

        if ($id > 0) {
            if (!$this->groupModel->find($id)) {
                return $this->failNotFound('Holiday group record is missing.');
            }
            $this->groupModel->update($id, $payload);
            return $this->respond(['status' => true, 'id' => $id, 'message' => 'Holiday group updated successfully.']);
        }

        $payload['created_by'] = (int) ($user->sub ?? 0);
        $newId = $this->groupModel->insert($payload);
        return $this->respondCreated(['status' => true, 'id' => $newId, 'message' => 'Holiday group created successfully.']);
    }

    /**
     * POST /api/holiday-groups/toggle/(:num)
     */
    public function toggle($id = null)
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $group = $this->groupModel->find((int) $id);
        if (!$group) {
            return $this->failNotFound('Holiday group record is missing.');
        }

        $next = ($group['status'] ?? 'active') === 'active' ? 'inactive' : 'active';
        $this->groupModel->update((int) $id, ['status' => $next]);

        return $this->respond(['status' => true, 'new_status' => $next, 'message' => 'Status updated.']);
    }

    /**
     * DELETE /api/holiday-groups/delete/(:num)
     */
    public function delete($id = null)
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $gid = (int) $id;
        $group = $this->groupModel->find($gid);
        if (!$group) {
            return $this->failNotFound('Holiday group record is missing.');
        }

        $db = \Config\Database::connect();
        $db->table('holiday_group_items')->where('holiday_group_id', $gid)->delete();
        $db->table('holiday_group_assignments')->where('holiday_group_id', $gid)->delete();
        $this->groupModel->delete($gid);

        return $this->respond(['status' => true, 'message' => 'Holiday group deleted successfully.']);
    }

    /**
     * GET /api/holiday-groups/details/(:num)
     */
    public function details($id = null)
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $gid = (int) $id;
        $group = $this->groupModel->find($gid);
        if (!$group) {
            return $this->failNotFound('Holiday group record is missing.');
        }

        $db = \Config\Database::connect();

        $assignedHolidayIds = array_map(
            fn($r) => (int) $r['holiday_id'],
            $db->table('holiday_group_items')->select('holiday_id')->where('holiday_group_id', $gid)->get()->getResultArray()
        );

        $holidays = $db->table('holiday_calendar')
            ->orderBy('holiday_date', 'ASC')
            ->get()
            ->getResultArray();

        $curYr   = (int) date('Y');
        $dbYears = array_values(array_unique(array_filter(array_map(
            static fn($h) => (int) substr((string) ($h['holiday_date'] ?? ''), 0, 4),
            $holidays
        ))));
        $years = array_values(array_unique(array_merge(range($curYr - 2, $curYr + 5), $dbYears)));
        sort($years);

        $assignedBranchIds   = [];
        $assignedEmployeeIds = [];
        foreach ($db->table('holiday_group_assignments')->where('holiday_group_id', $gid)->get()->getResultArray() as $r) {
            if ($r['target_type'] === 'branch') {
                $assignedBranchIds[] = (int) $r['target_id'];
            } else {
                $assignedEmployeeIds[] = (int) $r['target_id'];
            }
        }

        $branches = $db->table('branches')
            ->select('id, name, code')
            ->where('status', 'active')
            ->where('deleted_at IS NULL')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        $empBuilder = $db->table('users u')
            ->select('u.id, u.branch_id, ui.firstname, ui.lastname, ui.employee_id AS emp_code, b.name AS branch_name')
            ->join('user_info ui', 'ui.user_id = u.id', 'inner')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.role !=', 'admin')
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)");

        $role = strtolower((string) ($user->role ?? ''));
        if ($role === 'branch_admin') {
            $bId = (int) ($this->authService->getBranchId() ?? 0);
            if ($bId > 0) {
                $empBuilder->where('u.branch_id', $bId);
            }
        }
        $employees = $empBuilder->orderBy('ui.firstname', 'ASC')->get()->getResultArray();

        return $this->respond([
            'status' => true,
            'data'   => [
                'group'                 => $group,
                'holidays'              => $holidays,
                'years'                 => $years,
                'assigned_holiday_ids'  => $assignedHolidayIds,
                'branches'              => $branches,
                'assigned_branch_ids'   => $assignedBranchIds,
                'employees'             => $employees,
                'assigned_employee_ids' => $assignedEmployeeIds,
            ],
        ]);
    }

    /**
     * POST /api/holiday-groups/assign-holidays/(:num)
     */
    public function assignHolidays($id = null)
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $gid = (int) $id;
        if (!$this->groupModel->find($gid)) {
            return $this->failNotFound('Holiday group record is missing.');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $holidayIds = array_values(array_unique(array_filter(array_map('intval', $input['holiday_ids'] ?? []))));

        $db = \Config\Database::connect();
        $db->table('holiday_group_items')->where('holiday_group_id', $gid)->delete();

        $now = date('Y-m-d H:i:s');
        if (!empty($holidayIds)) {
            $batch = array_map(static fn(int $hid): array => [
                'holiday_group_id' => $gid,
                'holiday_id'       => $hid,
                'created_at'       => $now,
            ], $holidayIds);
            $db->table('holiday_group_items')->insertBatch($batch);
        }

        return $this->respond([
            'status'  => true,
            'count'   => count($holidayIds),
            'message' => 'Holidays assigned to group successfully.',
        ]);
    }

    /**
     * POST /api/holiday-groups/assign-targets/(:num)
     */
    public function assignTargets($id = null)
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $gid = (int) $id;
        if (!$this->groupModel->find($gid)) {
            return $this->failNotFound('Holiday group record is missing.');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $branchIds   = array_values(array_unique(array_filter(array_map('intval', $input['branch_ids'] ?? []))));
        $employeeIds = array_values(array_unique(array_filter(array_map('intval', $input['employee_ids'] ?? []))));

        $db = \Config\Database::connect();
        $db->table('holiday_group_assignments')->where('holiday_group_id', $gid)->delete();

        $now   = date('Y-m-d H:i:s');
        $batch = [];
        foreach ($branchIds as $bid) {
            $batch[] = [
                'holiday_group_id' => $gid,
                'target_type'      => 'branch',
                'target_id'        => $bid,
                'created_at'       => $now,
            ];
        }
        foreach ($employeeIds as $eid) {
            $batch[] = [
                'holiday_group_id' => $gid,
                'target_type'      => 'employee',
                'target_id'        => $eid,
                'created_at'       => $now,
            ];
        }
        if (!empty($batch)) {
            $db->table('holiday_group_assignments')->insertBatch($batch);
        }

        return $this->respond([
            'status'  => true,
            'message' => 'Branches & employees assigned to holiday group successfully.',
        ]);
    }

    /**
     * POST /api/holiday-groups/quick-add-holiday
     */
    public function quickAddHoliday()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $this->ensureTablesExist();
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $title = trim((string) ($input['title'] ?? ''));
        $date  = trim((string) ($input['holiday_date'] ?? ''));
        $desc  = trim((string) ($input['description'] ?? ''));
        $gid   = (int) ($input['holiday_group_id'] ?? 0);

        if ($title === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            return $this->failValidationErrors(['title' => 'Holiday title and valid date (YYYY-MM-DD) are required.']);
        }

        $db = \Config\Database::connect();
        $existing = $db->table('holiday_calendar')->where('holiday_date', $date)->get()->getRowArray();
        $now = date('Y-m-d H:i:s');

        if ($existing) {
            $holidayId = (int) $existing['id'];
            $holiday = $existing;
        } else {
            $db->table('holiday_calendar')->insert([
                'title'        => $title,
                'holiday_date' => $date,
                'description'  => $desc !== '' ? $desc : null,
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
            $holidayId = (int) $db->insertID();
            $holiday = [
                'id'           => $holidayId,
                'title'        => $title,
                'holiday_date' => $date,
                'description'  => $desc !== '' ? $desc : null,
            ];
        }

        if ($gid > 0 && $this->groupModel->find($gid)) {
            $existsPivot = $db->table('holiday_group_items')
                ->where('holiday_group_id', $gid)
                ->where('holiday_id', $holidayId)
                ->countAllResults();
            if ($existsPivot === 0) {
                $db->table('holiday_group_items')->insert([
                    'holiday_group_id' => $gid,
                    'holiday_id'       => $holidayId,
                    'created_at'       => $now,
                ]);
            }
        }

        return $this->respondCreated([
            'status'  => true,
            'holiday' => $holiday,
            'message' => $existing ? 'Existing holiday on that date selected.' : 'Holiday created and selected.',
        ]);
    }

    /**
     * POST /api/holiday-groups/seed-year
     */
    public function seedYear()
    {
        $user = $this->getAuthorizedUser();
        if ($user === null) {
            return $this->failUnauthorized('Unauthorized');
        }
        if ($user === false) {
            return $this->failForbidden('Forbidden');
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $year  = (int) ($input['year'] ?? date('Y'));
        if ($year < 2024 || $year > 2030) {
            $year = (int) date('Y');
        }

        $db   = \Config\Database::connect();
        $list = \App\Controllers\api\HolidaysController::getStandardHolidaysByYear($year);
        $now  = date('Y-m-d H:i:s');
        $added = 0;

        foreach ($list as $h) {
            $exists = $db->table('holiday_calendar')->where('holiday_date', $h['date'])->countAllResults();
            if ($exists === 0) {
                $db->table('holiday_calendar')->insert([
                    'title'        => $h['title'],
                    'holiday_date' => $h['date'],
                    'description'  => $h['description'] ?? null,
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
                $added++;
            }
        }

        $holidays = $db->table('holiday_calendar')->orderBy('holiday_date', 'ASC')->get()->getResultArray();
        $curYr    = (int) date('Y');
        $dbYears  = array_values(array_unique(array_filter(array_map(
            static fn($h) => (int) substr((string) ($h['holiday_date'] ?? ''), 0, 4),
            $holidays
        ))));
        $years = array_values(array_unique(array_merge(range($curYr - 2, $curYr + 5), $dbYears)));
        sort($years);

        return $this->respond([
            'status'   => true,
            'added'    => $added,
            'holidays' => $holidays,
            'years'    => $years,
            'message'  => "{$added} standard holiday(s) added for {$year}.",
        ]);
    }
}
