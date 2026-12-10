<?php

namespace App\Controllers\Api;

use App\Models\ChatMessageModel;
use App\Models\ChatSettingModel;
use App\Services\AuthService;
use App\Services\ChatSyncService;
use CodeIgniter\RESTful\ResourceController;

class ChatSettingsController extends ResourceController
{
    private AuthService $authService;
    private ChatSettingModel $settingModel;

    public function __construct()
    {
        $this->authService  = new AuthService(service('request'));
        $this->settingModel = new ChatSettingModel();
    }

    private function requireAdminOrHr(): ?object
    {
        $user = $this->authService->check();
        if (!$user || !in_array(strtolower((string) ($user->role ?? '')), ['admin', 'hr'], true)) {
            return null;
        }
        return $user;
    }

    /**
     * Web Page: GET /chat-settings
     */
    public function view()
    {
        $user = $this->requireAdminOrHr();
        if (!$user) {
            return redirect()->to('/dashboard')->with('error', 'Admin or HR access required.');
        }

        return view('settings/chat_settings', [
            'role'     => $user->role,
            'settings' => $this->settingModel->getSettings(),
        ]);
    }

    /**
     * API: GET /api/chat/settings
     */
    public function get()
    {
        $user = $this->requireAdminOrHr();
        if (!$user) {
            return $this->respond(['status' => 'error', 'message' => 'Admin or HR access required.'], 403);
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $this->settingModel->getSettings(),
        ]);
    }

    /**
     * API: POST /api/chat/settings
     */
    public function updateSettings()
    {
        $user = $this->requireAdminOrHr();
        if (!$user) {
            return $this->respond(['status' => 'error', 'message' => 'Admin or HR access required.'], 403);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $saved = $this->settingModel->saveSettings($input, (int) ($user->sub ?? $user->id ?? 1));

        $purged = 0;
        if (!empty($input['run_cleanup_now']) && !empty($saved['auto_delete_days'])) {
            $purged = (new ChatMessageModel())->purgeOlderThanDays((int) $saved['auto_delete_days']);
        }

        $synced = null;
        if (!empty($input['run_sync_now'])) {
            $synced = (new ChatSyncService())->syncAll(false);
        }

        return $this->respond([
            'status'         => 'success',
            'message'        => 'Chat settings updated successfully.',
            'data'           => $saved,
            'purged_count'   => $purged,
            'sync_result'    => $synced,
        ]);
    }
}
