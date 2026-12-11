<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveGroupModel extends Model
{
    protected $table         = 'leave_groups';
    protected $primaryKey    = 'id';
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [
        'name',
        'description',
        'status',
        'created_by',
    ];

    /**
     * Ensure Leave Group tables exist (safe idempotent fallback).
     */
    public static function ensureTablesExist(): void
    {
        $db = \Config\Database::connect();
        $allExist = (
            $db->tableExists('leave_groups')
            && $db->tableExists('leave_group_items')
            && $db->tableExists('leave_group_employees')
            && $db->tableExists('employee_leave_balances')
        );

        if (!$allExist) {
            require_once APPPATH . 'Database/Migrations/2026-12-11-000003_CreateLeaveGroupsTables.php';
            $migration = new \App\Database\Migrations\CreateLeaveGroupsTables();
            $migration->up();
        }

        // Upgrade legacy single-group unique index (`employee_id`) to composite (`leave_group_id`, `employee_id`)
        try {
            $indexes = $db->query("SHOW INDEX FROM `leave_group_employees` WHERE Key_name = 'employee_id'")->getResultArray();
            if (!empty($indexes) && count($indexes) === 1 && (int) ($indexes[0]['Non_unique'] ?? 1) === 0) {
                $db->query("ALTER TABLE `leave_group_employees` DROP INDEX `employee_id`, ADD INDEX `idx_lge_employee_id` (`employee_id`), ADD UNIQUE KEY `uniq_lge_group_emp` (`leave_group_id`, `employee_id`)");
            }
        } catch (\Throwable $e) {
            log_message('warning', 'leave_group_employees index upgrade check: ' . $e->getMessage());
        }
    }
}
