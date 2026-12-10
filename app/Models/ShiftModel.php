<?php

namespace App\Models;

use CodeIgniter\Model;

class ShiftModel extends Model
{
    protected $table            = 'shifts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'branch_id',
        'shift_name',
        'start_time',
        'end_time',
        'lunch_start_time',
        'lunch_end_time',
        'grace_minutes',
        'working_days',
        'is_night_shift',
        'status',
        'created_by',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public const ALL_DAYS = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

    /**
     * Defensive table creation fallback for environments where spark migrate was not run yet.
     */
    public static function ensureTablesExist(): void
    {
        $db = \Config\Database::connect();
        if (!$db->tableExists('shifts')) {
            $db->query("CREATE TABLE IF NOT EXISTS `shifts` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `branch_id` INT(11) UNSIGNED NOT NULL,
                `shift_name` VARCHAR(150) NOT NULL,
                `start_time` TIME NOT NULL,
                `end_time` TIME NOT NULL,
                `lunch_start_time` TIME NULL,
                `lunch_end_time` TIME NULL,
                `grace_minutes` INT(11) UNSIGNED NOT NULL DEFAULT 0,
                `working_days` TEXT NULL,
                `is_night_shift` TINYINT(1) NOT NULL DEFAULT 0,
                `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
                `created_by` INT(11) UNSIGNED NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                `deleted_at` DATETIME NULL,
                PRIMARY KEY (`id`),
                KEY `idx_shifts_branch_status` (`branch_id`, `status`),
                KEY `idx_shifts_deleted` (`deleted_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
        if (!$db->tableExists('employee_shifts')) {
            $db->query("CREATE TABLE IF NOT EXISTS `employee_shifts` (
                `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                `employee_id` INT(11) UNSIGNED NOT NULL,
                `shift_id` INT(11) UNSIGNED NOT NULL,
                `effective_from` DATE NOT NULL,
                `effective_to` DATE NULL,
                `assigned_by` INT(11) UNSIGNED NULL,
                `created_at` DATETIME NULL,
                `updated_at` DATETIME NULL,
                PRIMARY KEY (`id`),
                KEY `idx_emp_shifts_emp_active` (`employee_id`, `effective_to`),
                KEY `idx_emp_shifts_shift` (`shift_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    }

    public static function timeToMinutes(?string $time): ?int
    {
        if ($time === null || trim($time) === '') {
            return null;
        }
        $parts = explode(':', trim($time));
        if (count($parts) < 2) {
            return null;
        }
        $h = (int) $parts[0];
        $m = (int) $parts[1];
        if ($h < 0 || $h > 23 || $m < 0 || $m > 59) {
            return null;
        }
        return ($h * 60) + $m;
    }

    public static function normalizeTime(?string $time): ?string
    {
        if ($time === null || trim($time) === '') {
            return null;
        }
        $parts = explode(':', trim($time));
        if (count($parts) < 2) {
            return null;
        }
        $h = max(0, min(23, (int) $parts[0]));
        $m = max(0, min(59, (int) $parts[1]));
        $s = isset($parts[2]) ? max(0, min(59, (int) $parts[2])) : 0;
        return sprintf('%02d:%02d:%02d', $h, $m, $s);
    }

    public static function formatMinutes(int $minutes): string
    {
        $minutes = max(0, $minutes);
        $h = intdiv($minutes, 60);
        $m = $minutes % 60;
        return sprintf('%dh %02dm', $h, $m);
    }

    public static function formatTime12(?string $time): string
    {
        if (empty($time)) {
            return '-';
        }
        $ts = strtotime('1970-01-01 ' . $time);
        return $ts ? date('h:i A', $ts) : $time;
    }

    public static function decodeWorkingDays($raw): array
    {
        if (is_array($raw)) {
            $days = $raw;
        } elseif (is_string($raw) && trim($raw) !== '') {
            $decoded = json_decode($raw, true);
            $days = is_array($decoded) ? $decoded : array_map('trim', explode(',', $raw));
        } else {
            return [];
        }

        $clean = [];
        foreach ($days as $day) {
            $d = ucfirst(strtolower(substr(trim((string) $day), 0, 3)));
            if (in_array($d, self::ALL_DAYS, true) && !in_array($d, $clean, true)) {
                $clean[] = $d;
            }
        }
        return $clean;
    }

    /**
     * Validate shift & lunch windows and compute night-shift, total, lunch, and net working hours.
     */
    public static function calculateShiftMetrics(
        ?string $startTime,
        ?string $endTime,
        ?string $lunchStart = null,
        ?string $lunchEnd = null
    ): array {
        $errors = [];
        $startMin = self::timeToMinutes($startTime);
        $endMin   = self::timeToMinutes($endTime);

        if ($startMin === null) {
            $errors['start_time'] = 'Please enter a valid shift start time.';
        }
        if ($endMin === null) {
            $errors['end_time'] = 'Please enter a valid shift end time.';
        }
        if ($startMin !== null && $endMin !== null && $startMin === $endMin) {
            $errors['end_time'] = 'Shift end time cannot be the same as shift start time.';
        }

        if (!empty($errors)) {
            return [
                'valid'           => false,
                'errors'          => $errors,
                'is_night_shift'  => false,
                'total_minutes'   => 0,
                'lunch_minutes'   => 0,
                'net_minutes'     => 0,
                'total_formatted' => '0h 00m',
                'lunch_formatted' => '0h 00m',
                'net_formatted'   => '0h 00m',
            ];
        }

        $isNight = $endMin < $startMin;
        $totalMinutes = $isNight ? (1440 - $startMin + $endMin) : ($endMin - $startMin);

        $hasLunchStart = ($lunchStart !== null && trim($lunchStart) !== '');
        $hasLunchEnd   = ($lunchEnd !== null && trim($lunchEnd) !== '');
        $lunchMinutes  = 0;

        if ($hasLunchStart xor $hasLunchEnd) {
            if (!$hasLunchStart) {
                $errors['lunch_start_time'] = 'Lunch start time is required when lunch end time is set.';
            } else {
                $errors['lunch_end_time'] = 'Lunch end time is required when lunch start time is set.';
            }
        } elseif ($hasLunchStart && $hasLunchEnd) {
            $lStartMin = self::timeToMinutes($lunchStart);
            $lEndMin   = self::timeToMinutes($lunchEnd);

            if ($lStartMin === null) {
                $errors['lunch_start_time'] = 'Please enter a valid lunch start time.';
            }
            if ($lEndMin === null) {
                $errors['lunch_end_time'] = 'Please enter a valid lunch end time.';
            }

            if ($lStartMin !== null && $lEndMin !== null) {
                $toOffset = static function (int $minute) use ($startMin, $isNight): int {
                    if ($minute >= $startMin) {
                        return $minute - $startMin;
                    }
                    return $isNight ? (1440 - $startMin + $minute) : ($minute - $startMin);
                };

                $lStartOffset = $toOffset($lStartMin);
                $lEndOffset   = $toOffset($lEndMin);

                if ($lStartOffset < 0 || $lStartOffset >= $totalMinutes) {
                    $errors['lunch_start_time'] = 'Lunch start time must fall within the shift window.';
                }
                if ($lEndOffset <= 0 || $lEndOffset > $totalMinutes) {
                    $errors['lunch_end_time'] = 'Lunch end time must fall within the shift window.';
                } elseif (empty($errors['lunch_start_time']) && $lEndOffset <= $lStartOffset) {
                    $errors['lunch_end_time'] = 'Lunch end time must be after lunch start time.';
                }

                if (empty($errors)) {
                    $lunchMinutes = $lEndOffset - $lStartOffset;
                }
            }
        }

        $netMinutes = max(0, $totalMinutes - $lunchMinutes);

        return [
            'valid'           => empty($errors),
            'errors'          => $errors,
            'is_night_shift'  => $isNight,
            'total_minutes'   => $totalMinutes,
            'lunch_minutes'   => $lunchMinutes,
            'net_minutes'     => $netMinutes,
            'total_formatted' => self::formatMinutes($totalMinutes),
            'lunch_formatted' => self::formatMinutes($lunchMinutes),
            'net_formatted'   => self::formatMinutes($netMinutes),
        ];
    }

    /**
     * Check if a non-deleted shift name already exists within a branch.
     */
    public function findDuplicateName(int $branchId, string $shiftName, ?int $excludeId = null): ?array
    {
        self::ensureTablesExist();
        $builder = $this->builder();
        $builder->where('branch_id', $branchId)
            ->where('LOWER(TRIM(shift_name))', strtolower(trim($shiftName)))
            ->where('deleted_at IS NULL');

        if ($excludeId !== null && $excludeId > 0) {
            $builder->where('id !=', $excludeId);
        }

        return $builder->get()->getRowArray() ?: null;
    }

    /**
     * Format a raw shift row with readable labels and computed durations.
     */
    public static function hydrateShiftRow(array $row): array
    {
        $metrics = self::calculateShiftMetrics(
            $row['start_time'] ?? null,
            $row['end_time'] ?? null,
            $row['lunch_start_time'] ?? null,
            $row['lunch_end_time'] ?? null
        );

        $workingDays = self::decodeWorkingDays($row['working_days'] ?? []);
        $hasLunch    = !empty($row['lunch_start_time']) && !empty($row['lunch_end_time']);
        $lunchTimeFormatted = $hasLunch
            ? (self::formatTime12($row['lunch_start_time']) . ' - ' . self::formatTime12($row['lunch_end_time']))
            : 'No Lunch';

        $row['is_night_shift']        = (int) ($row['is_night_shift'] ?? ($metrics['is_night_shift'] ? 1 : 0));
        $row['grace_minutes']         = (int) ($row['grace_minutes'] ?? 0);
        $row['working_days_array']    = $workingDays;
        $row['working_days_label']    = !empty($workingDays) ? implode(', ', $workingDays) : '-';
        $row['shift_time_formatted']  = self::formatTime12($row['start_time'] ?? null) . ' - ' . self::formatTime12($row['end_time'] ?? null);
        $row['lunch_time_formatted']  = $lunchTimeFormatted;
        $row['total_minutes']         = $metrics['total_minutes'];
        $row['lunch_minutes']         = $metrics['lunch_minutes'];
        $row['net_minutes']           = $metrics['net_minutes'];
        $row['total_hours_label']     = $metrics['total_formatted'];
        $row['lunch_duration_label']  = $hasLunch ? $metrics['lunch_formatted'] : '-';
        $row['net_hours_label']       = $metrics['net_formatted'];
        $row['assigned_count']        = (int) ($row['assigned_count'] ?? 0);

        return $row;
    }

    /**
     * Fetch shifts joined with branch name and currently assigned active employee count.
     */
    public function getShiftsWithDetails(?int $branchId = null, ?string $status = null): array
    {
        self::ensureTablesExist();
        $db = $this->db;

        $builder = $db->table('shifts s')
            ->select("s.*, b.name AS branch_name,
                COUNT(DISTINCT CASE
                    WHEN es.id IS NOT NULL
                     AND es.effective_to IS NULL
                     AND u.id IS NOT NULL
                     AND u.is_deleted = 0
                     AND (LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)
                    THEN es.employee_id
                END) AS assigned_count", false)
            ->join('branches b', 'b.id = s.branch_id', 'left')
            ->join('employee_shifts es', 'es.shift_id = s.id AND es.effective_to IS NULL', 'left')
            ->join('users u', 'u.id = es.employee_id', 'left')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('s.deleted_at IS NULL');

        if ($branchId !== null && $branchId > 0) {
            $builder->where('s.branch_id', $branchId);
        }
        if ($status !== null && in_array(strtolower($status), ['active', 'inactive'], true)) {
            $builder->where('s.status', strtolower($status));
        }

        $rows = $builder->groupBy('s.id')
            ->orderBy('b.name', 'ASC')
            ->orderBy('s.shift_name', 'ASC')
            ->get()
            ->getResultArray();

        return array_map([self::class, 'hydrateShiftRow'], $rows);
    }

    /**
     * Count active employees currently assigned to a shift.
     */
    public function countActiveAssignedEmployees(int $shiftId): int
    {
        self::ensureTablesExist();
        $row = $this->db->table('employee_shifts es')
            ->select('COUNT(DISTINCT es.employee_id) AS cnt', false)
            ->join('users u', 'u.id = es.employee_id', 'inner')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('es.shift_id', $shiftId)
            ->where('es.effective_to IS NULL')
            ->where('u.is_deleted', 0)
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->get()
            ->getRowArray();

        return (int) ($row['cnt'] ?? 0);
    }

    /**
     * Fetch a single shift plus its currently assigned employees.
     */
    public function getShiftDetails(int $shiftId): ?array
    {
        self::ensureTablesExist();
        $row = $this->db->table('shifts s')
            ->select('s.*, b.name AS branch_name')
            ->join('branches b', 'b.id = s.branch_id', 'left')
            ->where('s.id', $shiftId)
            ->where('s.deleted_at IS NULL')
            ->get()
            ->getRowArray();

        if (!$row) {
            return null;
        }

        $employees = $this->db->table('employee_shifts es')
            ->select("u.id AS user_id, ui.employee_id AS emp_code, COALESCE(ui.firstname, u.username) AS firstname, ui.lastname,
                COALESCE(d.department_name, '-') AS department_name, es.effective_from")
            ->join('users u', 'u.id = es.employee_id', 'inner')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('department d', 'd.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)', 'left')
            ->where('es.shift_id', $shiftId)
            ->where('es.effective_to IS NULL')
            ->where('u.is_deleted', 0)
            ->where("(LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed') OR ui.status IS NULL)")
            ->orderBy('firstname', 'ASC')
            ->get()
            ->getResultArray();

        foreach ($employees as &$emp) {
            $emp['full_name'] = trim(($emp['firstname'] ?? '') . ' ' . ($emp['lastname'] ?? ''));
            $emp['emp_code']  = !empty($emp['emp_code']) ? $emp['emp_code'] : ('K-' . sprintf('%04d', (int) $emp['user_id']));
        }
        unset($emp);

        $row['assigned_count']     = count($employees);
        $row                       = self::hydrateShiftRow($row);
        $row['assigned_employees'] = $employees;

        return $row;
    }
}
