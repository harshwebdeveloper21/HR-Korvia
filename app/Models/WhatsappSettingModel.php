<?php

namespace App\Models;

use CodeIgniter\Model;

class WhatsappSettingModel extends Model
{
    public const DEFAULT_ONBOARDING_TEMPLATE =
        "Welcome to {Company_Name}, {Employee_Name}!\n\n"
        . "Your onboarding is complete. Here are your employee details:\n"
        . "• Employee ID: {Employee_ID}\n"
        . "• Branch: {Branch}\n"
        . "• Department: {Department}\n"
        . "• Joining Date: {Joining_Date}\n\n"
        . "Please check your email for your login credentials, then sign in here:\n"
        . "{Login_Link}";

    protected $table         = 'whatsapp_settings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'branch_id',
        'is_enabled',
        'session_id',
        'connected_phone',
        'onboarding_template',
        'created_at',
        'updated_at',
    ];

    public static function sessionIdForBranch(int $branchId): string
    {
        return 'hr_branch_' . max(0, $branchId);
    }

    /**
     * Get or initialize settings row for a branch (branch_id = 0 is Global / All Branches default).
     */
    public function getForBranch(int $branchId = 0): array
    {
        $branchId = max(0, $branchId);
        if (!$this->db->tableExists($this->table)) {
            return [
                'id'                  => 0,
                'branch_id'           => $branchId,
                'is_enabled'          => 0,
                'session_id'          => self::sessionIdForBranch($branchId),
                'connected_phone'     => null,
                'onboarding_template' => self::DEFAULT_ONBOARDING_TEMPLATE,
            ];
        }

        $row = $this->where('branch_id', $branchId)->first();
        if ($row) {
            if (trim((string) ($row['onboarding_template'] ?? '')) === '') {
                $row['onboarding_template'] = self::DEFAULT_ONBOARDING_TEMPLATE;
            }
            if (trim((string) ($row['session_id'] ?? '')) === '') {
                $row['session_id'] = self::sessionIdForBranch($branchId);
            }
            return $row;
        }

        $insert = [
            'branch_id'           => $branchId,
            'is_enabled'          => 0,
            'session_id'          => self::sessionIdForBranch($branchId),
            'connected_phone'     => null,
            'onboarding_template' => self::DEFAULT_ONBOARDING_TEMPLATE,
        ];
        $id = $this->insert($insert, true);
        $insert['id'] = (int) $id;
        return $insert;
    }

    /**
     * Resolve effective WhatsApp settings for sending:
     * uses employee's branch setting if enabled, else falls back to Global (branch_id = 0).
     */
    public function resolveEffectiveSetting(int $branchId = 0): array
    {
        if ($branchId > 0 && $this->db->tableExists($this->table)) {
            $branchRow = $this->where('branch_id', $branchId)->first();
            if ($branchRow && (int) ($branchRow['is_enabled'] ?? 0) === 1) {
                if (trim((string) ($branchRow['onboarding_template'] ?? '')) === '') {
                    $branchRow['onboarding_template'] = self::DEFAULT_ONBOARDING_TEMPLATE;
                }
                return $branchRow;
            }
        }
        return $this->getForBranch(0);
    }
}
