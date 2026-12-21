<?php

namespace App\Controllers\Api;

use App\Libraries\WhatsappSessionService;
use App\Libraries\WhatsAppService;
use App\Models\BranchModel;
use App\Models\WhatsappLogModel;
use App\Models\WhatsappSettingModel;
use App\Services\AuthService;
use CodeIgniter\RESTful\ResourceController;

class WhatsappSettingsController extends ResourceController
{
    private AuthService $authService;
    private WhatsappSettingModel $settingModel;
    private WhatsappSessionService $bridge;

    public function __construct()
    {
        $this->authService  = new AuthService(service('request'));
        $this->settingModel = new WhatsappSettingModel();
        $this->bridge       = new WhatsappSessionService();
    }

    private function authorizeAdminOrHrPage()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, redirect()->to('/login')->with('error', 'Please login to continue.')];
        }
        $role = strtolower((string) ($user->role ?? 'employee'));
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true)) {
            return [null, redirect()->to('/dashboard')->with('error', 'Only Admin, HR, or Branch Admin can manage WhatsApp settings.')];
        }
        return [$user, null];
    }

    private function authorizeAdminOrHrApi()
    {
        $user = $this->authService->check();
        if (!$user) {
            return [null, $this->failUnauthorized('Unauthorized')];
        }
        $role = strtolower((string) ($user->role ?? 'employee'));
        if (!in_array($role, ['admin', 'hr', 'branch_admin'], true)) {
            return [null, $this->failForbidden('Forbidden: Access denied.')];
        }
        return [$user, null];
    }

    private function resolveBranchId(?object $user, int $requestedBranchId = 0): int
    {
        $role = strtolower((string) ($user->role ?? 'employee'));
        if ($role === 'branch_admin') {
            return (int) ($this->authService->getBranchId() ?? 0);
        }
        return max(0, $requestedBranchId);
    }

    private function getInputPayload(): array
    {
        $ct = strtolower((string) $this->request->getHeaderLine('Content-Type'));
        if (str_contains($ct, 'application/json')) {
            $json = $this->request->getJSON(true);
            if (is_array($json)) {
                return $json;
            }
        }
        return $this->request->getPost() ?: [];
    }

    /**
     * GET /settings/whatsapp
     */
    public function index()
    {
        [$user, $redirect] = $this->authorizeAdminOrHrPage();
        if ($redirect) {
            return $redirect;
        }

        $role           = strtolower((string) ($user->role ?? 'employee'));
        $branchLocked   = ($role === 'branch_admin');
        $selectedBranch = $branchLocked
            ? (int) ($this->authService->getBranchId() ?? 0)
            : (int) ($this->request->getGet('branch_id') ?? 0);

        $branchModel = new BranchModel();
        $brQuery     = $branchModel->where('deleted_at IS NULL')->where('status', 'active');
        if ($branchLocked && $selectedBranch > 0) {
            $brQuery->where('id', $selectedBranch);
        }
        $branches = $brQuery->orderBy('name', 'ASC')->findAll();

        return view('settings/whatsapp_settings', [
            'branches'       => $branches,
            'selectedBranch' => $selectedBranch,
            'branchLocked'   => $branchLocked,
            'envEnabled'     => in_array(strtolower(trim((string) (env('WHATSAPP_ENABLED') ?? 'false'))), ['1', 'true', 'yes', 'on'], true),
            'hasSecret'      => $this->bridge->hasSecret(),
            'sessionUrl'     => env('WHATSAPP_SESSION_URL') ?: 'http://127.0.0.1:3004',
            'defaultTpl'     => WhatsappSettingModel::DEFAULT_ONBOARDING_TEMPLATE,
        ]);
    }

    /**
     * GET api/whatsapp-settings/status?branch_id=0
     */
    public function status()
    {
        [$user, $err] = $this->authorizeAdminOrHrApi();
        if ($err) {
            return $err;
        }

        $branchId = $this->resolveBranchId($user, (int) ($this->request->getGet('branch_id') ?? 0));
        $row      = $this->settingModel->getForBranch($branchId);
        $health   = $this->bridge->health();
        $session  = !empty($health['online'])
            ? $this->bridge->getSessionStatus($row['session_id'])
            : ['is_connected' => false, 'status' => 'bridge_offline'];

        $connected = !empty($session['is_connected']);
        $phone     = !empty($session['phone']) ? preg_replace('/\D+/', '', (string) $session['phone']) : ($row['connected_phone'] ?? null);
        if ($connected && $phone && $phone !== ($row['connected_phone'] ?? '') && !empty($row['id'])) {
            $this->settingModel->update((int) $row['id'], ['connected_phone' => $phone]);
        }

        $qr = $session['qr'] ?? null;
        if (is_string($qr) && $qr !== '' && strpos($qr, 'data:image') !== 0) {
            $qr = 'data:image/png;base64,' . $qr;
        }

        return $this->respond([
            'status' => true,
            'data'   => [
                'branch_id'           => $branchId,
                'session_id'          => $row['session_id'],
                'is_enabled'          => (int) ($row['is_enabled'] ?? 0) === 1,
                'onboarding_template' => $row['onboarding_template'] ?? WhatsappSettingModel::DEFAULT_ONBOARDING_TEMPLATE,
                'bridge_online'       => !empty($health['online']),
                'secret_configured'   => true,
                'connected'           => $connected,
                'state'               => $connected ? 'connected' : ($session['status'] ?? 'disconnected'),
                'connected_phone'     => $connected ? $phone : null,
                'connected_name'      => $session['name'] ?? null,
                'qr'                  => $qr,
                'message'             => $session['message'] ?? ($health['error'] ?? null),
            ],
        ]);
    }

    /**
     * POST api/whatsapp-settings/connect
     */
    public function connect()
    {
        [$user, $err] = $this->authorizeAdminOrHrApi();
        if ($err) {
            return $err;
        }

        $input    = $this->getInputPayload();
        $branchId = $this->resolveBranchId($user, (int) ($input['branch_id'] ?? 0));
        $row      = $this->settingModel->getForBranch($branchId);

        $health = $this->bridge->health();
        if (empty($health['online'])) {
            return $this->respond([
                'status'  => false,
                'message' => 'Personal WhatsApp Bridge is offline. Run "npm start" inside whatsapp-session-server.',
            ], 503);
        }

        $init = $this->bridge->initSession($row['session_id']);
        if (empty($init['success'])) {
            return $this->respond([
                'status'  => false,
                'message' => $init['message'] ?? 'Could not initialize QR session.',
            ], 500);
        }

        $qr = $init['qr'] ?? null;
        if (is_string($qr) && $qr !== '' && strpos($qr, 'data:image') !== 0) {
            $qr = 'data:image/png;base64,' . $qr;
        }

        return $this->respond([
            'status' => true,
            'data'   => [
                'session_id' => $row['session_id'],
                'state'      => $init['status'] ?? 'initializing',
                'connected'  => ($init['status'] ?? '') === 'connected',
                'phone'      => $init['phone'] ?? null,
                'qr'         => $qr,
            ],
        ]);
    }

    /**
     * POST api/whatsapp-settings/save
     */
    public function save()
    {
        [$user, $err] = $this->authorizeAdminOrHrApi();
        if ($err) {
            return $err;
        }

        $input     = $this->getInputPayload();
        $branchId  = $this->resolveBranchId($user, (int) ($input['branch_id'] ?? 0));
        $row       = $this->settingModel->getForBranch($branchId);
        $isEnabled = !empty($input['is_enabled']) ? 1 : 0;
        $tpl       = trim((string) ($input['onboarding_template'] ?? ''));

        if ($tpl === '') {
            $tpl = WhatsappSettingModel::DEFAULT_ONBOARDING_TEMPLATE;
        }

        $this->settingModel->update((int) $row['id'], [
            'is_enabled'          => $isEnabled,
            'onboarding_template' => $tpl,
        ]);

        return $this->respond([
            'status'  => true,
            'message' => 'WhatsApp settings saved successfully.',
        ]);
    }

    /**
     * POST api/whatsapp-settings/disconnect
     */
    public function disconnect()
    {
        [$user, $err] = $this->authorizeAdminOrHrApi();
        if ($err) {
            return $err;
        }

        $input    = $this->getInputPayload();
        $branchId = $this->resolveBranchId($user, (int) ($input['branch_id'] ?? 0));
        $row      = $this->settingModel->getForBranch($branchId);

        $res = $this->bridge->deleteSession($row['session_id']);
        $this->settingModel->update((int) $row['id'], ['connected_phone' => null]);

        return $this->respond([
            'status'  => !empty($res['success']),
            'message' => $res['message'] ?? 'Session disconnected.',
        ]);
    }

    /**
     * POST api/whatsapp-settings/test
     */
    public function testSend()
    {
        [$user, $err] = $this->authorizeAdminOrHrApi();
        if ($err) {
            return $err;
        }

        $input    = $this->getInputPayload();
        $branchId = $this->resolveBranchId($user, (int) ($input['branch_id'] ?? 0));
        $mobile   = trim((string) ($input['mobile'] ?? ''));
        $msg      = trim((string) ($input['message'] ?? ''));

        $res = (new WhatsAppService())->sendTestMessage($branchId, $mobile, $msg);
        return $this->respond($res, !empty($res['status']) ? 200 : 400);
    }

    /**
     * GET api/whatsapp-settings/logs
     */
    public function logs()
    {
        [$user, $err] = $this->authorizeAdminOrHrApi();
        if ($err) {
            return $err;
        }

        $db = \Config\Database::connect();
        if (!$db->tableExists('whatsapp_logs')) {
            return $this->respond(['status' => true, 'data' => []]);
        }

        $rows = (new WhatsappLogModel())
            ->orderBy('id', 'DESC')
            ->limit(500)
            ->findAll();

        return $this->respond(['status' => true, 'data' => $rows]);
    }
}
