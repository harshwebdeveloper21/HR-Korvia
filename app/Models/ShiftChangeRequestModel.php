<?php

namespace App\Models;

use CodeIgniter\Model;

class ShiftChangeRequestModel extends Model
{
    protected $table            = 'shift_change_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'branch_id',
        'department_id',
        'current_shift_id',
        'requested_shift_id',
        'change_type',
        'effective_from',
        'effective_to',
        'reason',
        'status',
        'is_direct_admin_change',
        'action_by',
        'action_remark',
        'action_at',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Defensive creation fallback when migrations have not yet been executed on a server.
     */
    public static function ensureTableExists(): void
    {
        ShiftModel::ensureTablesExist();
        $db = \Config\Database::connect();
        if ($db->tableExists('shift_change_requests')) {
            return;
        }

        $db->query("CREATE TABLE IF NOT EXISTS `shift_change_requests` (
            `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
            `user_id` INT(11) UNSIGNED NOT NULL,
            `branch_id` INT(11) UNSIGNED NULL,
            `department_id` INT(11) UNSIGNED NULL,
            `current_shift_id` INT(11) UNSIGNED NULL,
            `requested_shift_id` INT(11) UNSIGNED NOT NULL,
            `change_type` ENUM('permanent','temporary') NOT NULL DEFAULT 'permanent',
            `effective_from` DATE NOT NULL,
            `effective_to` DATE NULL,
            `reason` TEXT NULL,
            `status` ENUM('Pending','Approved','Rejected','Cancelled') NOT NULL DEFAULT 'Pending',
            `is_direct_admin_change` TINYINT(1) NOT NULL DEFAULT 0,
            `action_by` INT(11) UNSIGNED NULL,
            `action_remark` VARCHAR(255) NULL,
            `action_at` DATETIME NULL,
            `created_at` DATETIME NULL,
            `updated_at` DATETIME NULL,
            PRIMARY KEY (`id`),
            KEY `idx_scr_status_branch` (`status`, `branch_id`),
            KEY `idx_scr_user_status` (`user_id`, `status`),
            KEY `idx_scr_dept` (`department_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    /**
     * Return pending shift change request count scoped to the signed-in caller.
     */
    public function getScopedPendingCount(string $role, int $userId, ?int $branchId = null, ?int $departmentId = null): int
    {
        self::ensureTableExists();
        $role = strtolower(trim($role));

        $builder = $this->db->table('shift_change_requests scr')
            ->where('LOWER(scr.status)', 'pending');

        if ($role === 'employee') {
            $builder->where('scr.user_id', $userId);
        } elseif ($role === 'department_manager') {
            $builder->groupStart()
                ->where('scr.user_id', $userId);
            if ($departmentId !== null && $departmentId > 0) {
                $builder->orGroupStart()
                    ->where('scr.department_id', $departmentId);
                if ($branchId !== null && $branchId > 0) {
                    $builder->where('scr.branch_id', $branchId);
                }
                $builder->groupEnd();
            }
            $builder->groupEnd();
        } elseif ($role === 'branch_admin') {
            if ($branchId !== null && $branchId > 0) {
                $builder->where('scr.branch_id', $branchId);
            } else {
                $builder->where('scr.user_id', $userId);
            }
        } elseif (in_array($role, ['admin', 'hr'], true)) {
            if ($branchId !== null && $branchId > 0) {
                $builder->where('scr.branch_id', $branchId);
            }
        } else {
            $builder->where('scr.user_id', $userId);
        }

        return (int) $builder->countAllResults();
    }

    /**
     * Fetch enriched shift change requests visible to the caller with optional filters.
     */
    public function getRequestsForScope(array $filters = []): array
    {
        self::ensureTableExists();

        $role         = strtolower((string) ($filters['role'] ?? 'employee'));
        $userId       = (int) ($filters['user_id'] ?? 0);
        $branchId     = !empty($filters['branch_id']) ? (int) $filters['branch_id'] : null;
        $departmentId = !empty($filters['department_id']) ? (int) $filters['department_id'] : null;
        $statusFilter = trim((string) ($filters['status'] ?? ''));
        $onlyMine     = !empty($filters['only_mine']);

        $builder = $this->db->table('shift_change_requests scr')
            ->select("scr.*,
                u.username AS emp_username,
                ui.employee_id AS emp_code,
                ui.firstname, ui.lastname, ui.profile_image,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username, CONCAT('Employee #', scr.user_id)) AS employee_name,
                b.name AS branch_name,
                d.department_name,
                cs.shift_name AS current_shift_name,
                cs.start_time AS current_start_time,
                cs.end_time AS current_end_time,
                rs.shift_name AS requested_shift_name,
                rs.start_time AS requested_start_time,
                rs.end_time AS requested_end_time,
                rs.is_night_shift AS requested_is_night_shift,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(aui.firstname,''), ' ', COALESCE(aui.lastname,''))), ''), au.username) AS action_by_name", false)
            ->join('users u', 'u.id = scr.user_id', 'left')
            ->join('user_info ui', 'ui.user_id = scr.user_id', 'left')
            ->join('branches b', 'b.id = scr.branch_id', 'left')
            ->join('department d', 'd.id = scr.department_id', 'left')
            ->join('shifts cs', 'cs.id = scr.current_shift_id', 'left')
            ->join('shifts rs', 'rs.id = scr.requested_shift_id', 'left')
            ->join('users au', 'au.id = scr.action_by', 'left')
            ->join('user_info aui', 'aui.user_id = scr.action_by', 'left');

        if ($onlyMine || $role === 'employee') {
            $builder->where('scr.user_id', $userId);
        } elseif ($role === 'department_manager') {
            $builder->groupStart()
                ->where('scr.user_id', $userId);
            if ($departmentId !== null && $departmentId > 0) {
                $builder->orGroupStart()
                    ->where('scr.department_id', $departmentId);
                if ($branchId !== null && $branchId > 0) {
                    $builder->where('scr.branch_id', $branchId);
                }
                $builder->groupEnd();
            }
            $builder->groupEnd();
        } elseif ($role === 'branch_admin') {
            if ($branchId !== null && $branchId > 0) {
                $builder->where('scr.branch_id', $branchId);
            } else {
                $builder->where('scr.user_id', $userId);
            }
        } elseif (in_array($role, ['admin', 'hr'], true)) {
            if ($branchId !== null && $branchId > 0) {
                $builder->where('scr.branch_id', $branchId);
            }
            if ($departmentId !== null && $departmentId > 0) {
                $builder->where('scr.department_id', $departmentId);
            }
        } else {
            $builder->where('scr.user_id', $userId);
        }

        if ($statusFilter !== '' && strtolower($statusFilter) !== 'all') {
            $builder->where('LOWER(scr.status)', strtolower($statusFilter));
        }

        $rows = $builder
            ->orderBy("CASE WHEN scr.status = 'Pending' THEN 0 ELSE 1 END", 'ASC', false)
            ->orderBy('scr.created_at', 'DESC')
            ->orderBy('scr.id', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $r['id']                 = (int) $r['id'];
            $r['user_id']            = (int) $r['user_id'];
            $r['emp_code']           = !empty($r['emp_code']) ? $r['emp_code'] : ('K-' . sprintf('%04d', $r['user_id']));
            $r['current_shift_time'] = (!empty($r['current_start_time']) && !empty($r['current_end_time']))
                ? (ShiftModel::formatTime12($r['current_start_time']) . ' - ' . ShiftModel::formatTime12($r['current_end_time']))
                : '-';
            $r['requested_shift_time'] = (!empty($r['requested_start_time']) && !empty($r['requested_end_time']))
                ? (ShiftModel::formatTime12($r['requested_start_time']) . ' - ' . ShiftModel::formatTime12($r['requested_end_time']))
                : '-';
        }
        unset($r);

        return $rows;
    }

    /**
     * Check whether the employee already has a Pending shift change request.
     */
    public function hasPendingRequest(int $userId): bool
    {
        self::ensureTableExists();
        return $this->where('user_id', $userId)
            ->where('status', 'Pending')
            ->countAllResults() > 0;
    }
}
