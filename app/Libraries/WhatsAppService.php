<?php

namespace App\Libraries;

use App\Models\WhatsappLogModel;
use App\Models\WhatsappSettingModel;

/**
 * Employee onboarding & test WhatsApp dispatcher powered by Personal WhatsApp QR Bridge
 * (whatsapp-session-server / Baileys).
 */
class WhatsAppService
{
    private bool $envEnabled;
    private WhatsappSessionService $bridge;
    private WhatsappSettingModel $settingModel;
    private WhatsappLogModel $logModel;

    /**
     * In-process duplicate guard for same request lifecycle.
     *
     * @var array<string, bool>
     */
    private static array $dispatchedInRequest = [];

    public function __construct(
        ?WhatsappSessionService $bridge = null,
        ?WhatsappSettingModel $settingModel = null,
        ?WhatsappLogModel $logModel = null
    ) {
        $enabledRaw         = strtolower(trim((string) (env('WHATSAPP_ENABLED') ?? 'true')));
        $this->envEnabled   = !in_array($enabledRaw, ['0', 'false', 'no', 'off'], true);
        $this->bridge       = $bridge ?? new WhatsappSessionService();
        $this->settingModel = $settingModel ?? new WhatsappSettingModel();
        $this->logModel     = $logModel ?? new WhatsappLogModel();
    }

    /**
     * Normalize mobile number into international WhatsApp digit format (without '+').
     * Converts 10-digit Indian numbers to 91XXXXXXXXXX.
     */
    public function normalizePhoneNumber(?string $rawPhone): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $rawPhone);
        if ($digits === null || $digits === '') {
            return null;
        }

        if (strpos($digits, '00') === 0 && strlen($digits) > 12) {
            $digits = substr($digits, 2);
        }

        if (strlen($digits) === 11 && $digits[0] === '0') {
            $digits = substr($digits, 1);
        }

        // 10-digit Indian mobile number -> prepend 91
        if (strlen($digits) === 10) {
            if (!preg_match('/^[6-9]\d{9}$/', $digits)) {
                return null;
            }
            return '91' . $digits;
        }

        // International E.164 digits (11 to 15 digits)
        if (preg_match('/^[1-9]\d{10,14}$/', $digits)) {
            return $digits;
        }

        return null;
    }

    private function cleanVal(?string $val, string $fallback = '-'): string
    {
        $v = trim(preg_replace('/[\r\n\t]+/', ' ', (string) $val));
        return $v !== '' ? $v : $fallback;
    }

    /**
     * Format onboarding welcome text. Password is NEVER included.
     */
    public function renderOnboardingMessage(string $template, array $payload): string
    {
        $tpl = trim($template) !== '' ? $template : WhatsappSettingModel::DEFAULT_ONBOARDING_TEMPLATE;
        $empId = (int) ($payload['employee_id'] ?? 0);
        $code  = trim((string) ($payload['employee_code'] ?? '')) ?: ($empId > 0 ? ('K-' . str_pad((string) $empId, 4, '0', STR_PAD_LEFT)) : 'Assigned');

        $map = [
            '{Employee_Name}' => $this->cleanVal($payload['employee_name'] ?? 'Employee', 'Employee'),
            '{Employee_ID}'   => $this->cleanVal($code, 'Assigned'),
            '{Company_Name}'  => $this->cleanVal($payload['company_name'] ?? 'Our Company', 'Our Company'),
            '{Branch}'        => $this->cleanVal($payload['branch'] ?? '-', '-'),
            '{Department}'    => $this->cleanVal($payload['department'] ?? '-', '-'),
            '{Joining_Date}'  => $this->cleanVal($payload['joining_date'] ?? date('Y-m-d'), date('Y-m-d')),
            '{Login_Link}'    => $this->cleanVal($payload['login_link'] ?? base_url('/login'), base_url('/login')),
        ];

        return strtr($tpl, $map);
    }

    /**
     * Send employee onboarding welcome message via connected Personal WhatsApp QR session.
     * Never throws; logs every attempt and returns non-blocking warning on skip/failure.
     */
    public function sendOnboardingWelcome(array $payload, bool $allowResend = false): array
    {
        $employeeId   = (int) ($payload['employee_id'] ?? 0);
        $employeeCode = trim((string) ($payload['employee_code'] ?? ''));
        $branchId     = (int) ($payload['branch_id'] ?? 0);
        $rawMobile    = trim((string) ($payload['mobile'] ?? ''));
        $normalized   = $this->normalizePhoneNumber($rawMobile);
        $tplKey       = 'onboarding_personal_qr';

        if (!$this->envEnabled) {
            $msg = 'Personal WhatsApp sending is disabled in .env.';
            $this->logModel->logAttempt([
                'employee_id'   => $employeeId ?: null,
                'employee_code' => $employeeCode,
                'mobile_number' => $normalized ?: ($rawMobile !== '' ? $rawMobile : null),
                'template_name' => $tplKey,
                'channel'       => 'personal_qr',
                'status'        => 'skipped',
                'error_message' => $msg,
            ]);
            return [
                'status'  => false,
                'skipped' => true,
                'warning' => 'WhatsApp skipped: Personal WhatsApp is disabled in .env.',
            ];
        }

        $setting = $this->settingModel->resolveEffectiveSetting($branchId);
        if ((int) ($setting['is_enabled'] ?? 0) !== 1) {
            $msg = 'Personal WhatsApp sending is turned OFF in Settings -> WhatsApp.';
            $this->logModel->logAttempt([
                'employee_id'   => $employeeId ?: null,
                'employee_code' => $employeeCode,
                'mobile_number' => $normalized ?: ($rawMobile !== '' ? $rawMobile : null),
                'template_name' => $tplKey,
                'channel'       => 'personal_qr',
                'status'        => 'skipped',
                'error_message' => $msg,
            ]);
            return [
                'status'  => false,
                'skipped' => true,
                'warning' => $msg,
            ];
        }

        if ($normalized === null) {
            $msg = $rawMobile === ''
                ? 'Employee mobile number is missing.'
                : "Invalid employee mobile number ({$rawMobile}).";
            log_message('warning', 'WhatsApp skipped for employee ' . ($employeeCode ?: $employeeId) . ': ' . $msg);
            $this->logModel->logAttempt([
                'employee_id'   => $employeeId ?: null,
                'employee_code' => $employeeCode,
                'mobile_number' => $rawMobile !== '' ? $rawMobile : null,
                'template_name' => $tplKey,
                'channel'       => 'personal_qr',
                'status'        => 'skipped',
                'error_message' => $msg,
            ]);
            return [
                'status'  => false,
                'skipped' => true,
                'warning' => 'WhatsApp skipped: ' . $msg,
            ];
        }

        // Duplicate prevention
        $dedupKey = $employeeId . '|' . $normalized . '|' . $tplKey;
        if (isset(self::$dispatchedInRequest[$dedupKey]) || (!$allowResend && $this->logModel->wasAlreadySent($employeeId, $tplKey, $normalized))) {
            return [
                'status'    => true,
                'duplicate' => true,
                'warning'   => null,
            ];
        }
        self::$dispatchedInRequest[$dedupKey] = true;

        $sessionId = trim((string) ($setting['session_id'] ?? '')) ?: WhatsappSettingModel::sessionIdForBranch((int) ($setting['branch_id'] ?? 0));
        $message   = $this->renderOnboardingMessage((string) ($setting['onboarding_template'] ?? ''), $payload);

        $sendRes = $this->bridge->sendMessage($sessionId, $normalized, $message);
        if (!empty($sendRes['success'])) {
            $this->logModel->logAttempt([
                'employee_id'   => $employeeId ?: null,
                'employee_code' => $employeeCode,
                'mobile_number' => $normalized,
                'template_name' => $tplKey,
                'channel'       => 'personal_qr',
                'status'        => 'sent',
                'message_id'    => $sendRes['message_id'] ?? null,
                'api_response'  => $sendRes['raw_response'] ?? null,
            ]);
            return [
                'status'     => true,
                'message_id' => $sendRes['message_id'] ?? null,
                'warning'    => null,
            ];
        }

        $errMsg = trim((string) ($sendRes['message'] ?? 'Personal WhatsApp bridge send failed.'));
        log_message('error', "Personal WhatsApp onboarding failed for {$normalized} (session {$sessionId}): {$errMsg}");
        $this->logModel->logAttempt([
            'employee_id'   => $employeeId ?: null,
            'employee_code' => $employeeCode,
            'mobile_number' => $normalized,
            'template_name' => $tplKey,
            'channel'       => 'personal_qr',
            'status'        => 'failed',
            'api_response'  => $sendRes['raw_response'] ?? null,
            'error_message' => $errMsg,
        ]);

        return [
            'status'  => false,
            'warning' => 'WhatsApp failed: ' . mb_substr($errMsg, 0, 120),
        ];
    }

    /**
     * Send a direct WhatsApp message via Personal QR Bridge and log it.
     */
    public function sendDirectMessage(int $branchId, string $rawMobile, string $message, array $logMeta = []): array
    {
        if (!$this->envEnabled) {
            return ['status' => false, 'message' => 'Personal WhatsApp is disabled in .env.'];
        }

        $normalized = $this->normalizePhoneNumber($rawMobile);
        if ($normalized === null) {
            return ['status' => false, 'message' => 'Please enter a valid 10-digit Indian or international mobile number.'];
        }

        $setting   = $this->settingModel->resolveEffectiveSetting($branchId);
        $sessionId = trim((string) ($setting['session_id'] ?? '')) ?: WhatsappSettingModel::sessionIdForBranch($branchId);
        $msg       = trim($message);
        if ($msg === '') {
            $msg = "Test message from Korvia HR Portal Personal WhatsApp Bridge.\nTime: " . date('d M Y, h:i A');
        }

        $tplName = trim((string) ($logMeta['template_name'] ?? 'direct_message')) ?: 'direct_message';
        $res     = $this->bridge->sendMessage($sessionId, $normalized, $msg);

        $this->logModel->logAttempt([
            'employee_id'   => $logMeta['employee_id'] ?? null,
            'employee_code' => $logMeta['employee_code'] ?? 'MANUAL',
            'mobile_number' => $normalized,
            'template_name' => $tplName,
            'channel'       => 'personal_qr',
            'status'        => !empty($res['success']) ? 'sent' : 'failed',
            'message_id'    => $res['message_id'] ?? null,
            'api_response'  => $res['raw_response'] ?? null,
            'error_message' => empty($res['success']) ? ($res['message'] ?? 'Send failed') : null,
        ]);

        if (!empty($res['success'])) {
            return [
                'status'     => true,
                'message'    => "WhatsApp message sent to {$normalized}!",
                'mobile'     => $normalized,
                'message_id' => $res['message_id'] ?? null,
            ];
        }

        return [
            'status'  => false,
            'message' => $res['message'] ?? 'Failed to send WhatsApp message.',
        ];
    }

    /**
     * Send a direct test WhatsApp message from Settings UI and log it.
     */
    public function sendTestMessage(int $branchId, string $rawMobile, ?string $customMessage = null): array
    {
        return $this->sendDirectMessage($branchId, $rawMobile, (string) $customMessage, [
            'employee_code' => 'TEST',
            'template_name' => 'settings_test_message',
        ]);
    }
}
