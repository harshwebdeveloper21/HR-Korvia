<?php

namespace App\Models;

use CodeIgniter\Model;

class WhatsappLogModel extends Model
{
    protected $table         = 'whatsapp_logs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'employee_id',
        'employee_code',
        'mobile_number',
        'template_name',
        'channel',
        'status',
        'message_id',
        'api_response',
        'error_message',
        'created_at',
    ];

    /**
     * Check if a WhatsApp template was already delivered to avoid duplicate sends.
     */
    public function wasAlreadySent(?int $employeeId, string $templateName, ?string $mobileNumber = null): bool
    {
        if (!$this->db->tableExists($this->table)) {
            return false;
        }

        if ($employeeId !== null && $employeeId > 0) {
            $exists = $this->db->table($this->table)
                ->select('id')
                ->where('employee_id', $employeeId)
                ->where('template_name', $templateName)
                ->where('status', 'sent')
                ->get()
                ->getRowArray();

            if ($exists) {
                return true;
            }
        }

        if ($mobileNumber !== null && $mobileNumber !== '') {
            $recentCutoff = date('Y-m-d H:i:s', strtotime('-2 minutes'));
            $recent = $this->db->table($this->table)
                ->select('id')
                ->where('mobile_number', $mobileNumber)
                ->where('template_name', $templateName)
                ->where('status', 'sent')
                ->where('created_at >=', $recentCutoff)
                ->get()
                ->getRowArray();

            if ($recent) {
                return true;
            }
        }

        return false;
    }

    /**
     * Record a WhatsApp dispatch attempt safely (never throws to callers).
     */
    public function logAttempt(array $payload): void
    {
        try {
            if (!$this->db->tableExists($this->table)) {
                return;
            }

            $this->insert([
                'employee_id'   => !empty($payload['employee_id']) ? (int) $payload['employee_id'] : null,
                'employee_code' => isset($payload['employee_code']) ? substr((string) $payload['employee_code'], 0, 60) : null,
                'mobile_number' => isset($payload['mobile_number']) ? substr((string) $payload['mobile_number'], 0, 32) : null,
                'template_name' => substr((string) ($payload['template_name'] ?? 'onboarding_personal_qr'), 0, 120),
                'channel'       => substr((string) ($payload['channel'] ?? 'personal_qr'), 0, 32),
                'status'        => in_array(($payload['status'] ?? ''), ['sent', 'failed', 'skipped'], true) ? $payload['status'] : 'failed',
                'message_id'    => isset($payload['message_id']) ? substr((string) $payload['message_id'], 0, 150) : null,
                'api_response'  => $payload['api_response'] ?? null,
                'error_message' => isset($payload['error_message']) ? substr((string) $payload['error_message'], 0, 500) : null,
                'created_at'    => $payload['created_at'] ?? date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('warning', 'WhatsApp logAttempt skipped: ' . $e->getMessage());
        }
    }
}
