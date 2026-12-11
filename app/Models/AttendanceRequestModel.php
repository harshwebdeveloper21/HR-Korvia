<?php

namespace App\Models;

use CodeIgniter\Model;

class AttendanceRequestModel extends Model
{
    protected $table            = 'attendance_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    protected $allowedFields = [
        'user_id',
        'branch_id',
        'request_type',
        'attendance_date',
        'requested_check_in',
        'requested_check_out',
        'reason',
        'status',
        'admin_remark',
        'reviewed_by',
        'reviewed_at',
    ];

    /**
     * Defensive table sync fallback for environments where migration has not been run yet.
     */
    public static function ensureTableExists(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('attendance_requests')) {
                return;
            }
            $db->query("
                CREATE TABLE IF NOT EXISTS `attendance_requests` (
                    `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
                    `user_id` INT(11) UNSIGNED NOT NULL,
                    `branch_id` INT(11) UNSIGNED NULL,
                    `request_type` VARCHAR(40) NOT NULL DEFAULT 'missed_punch',
                    `attendance_date` DATE NOT NULL,
                    `requested_check_in` TIME NOT NULL,
                    `requested_check_out` TIME NULL,
                    `reason` TEXT NOT NULL,
                    `status` ENUM('Pending','Approved','Rejected') NOT NULL DEFAULT 'Pending',
                    `admin_remark` TEXT NULL,
                    `reviewed_by` INT(11) UNSIGNED NULL,
                    `reviewed_at` DATETIME NULL,
                    `created_at` DATETIME NULL,
                    `updated_at` DATETIME NULL,
                    PRIMARY KEY (`id`),
                    KEY `idx_ar_user_id` (`user_id`),
                    KEY `idx_ar_branch_id` (`branch_id`),
                    KEY `idx_ar_date` (`attendance_date`),
                    KEY `idx_ar_status` (`status`)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
            ");
        } catch (\Throwable $e) {
            log_message('error', 'AttendanceRequestModel::ensureTableExists error: ' . $e->getMessage());
        }
    }
}
