<?php

namespace App\Controllers\Api;

use App\Models\ChatMessageModel;
use App\Models\ChatModel;
use App\Models\ChatSettingModel;
use App\Models\ConversationMemberModel;
use App\Models\ConversationModel;
use App\Models\MessageReadModel;
use App\Models\UserInfoModel;
use App\Models\UserModel;
use App\Services\AuthService;
use App\Services\ChatRealtimeService;
use App\Services\ChatSyncService;
use App\Services\PermissionService;
use CodeIgniter\RESTful\ResourceController;

class ChatController extends ResourceController
{
    private AuthService $authService;
    private ConversationModel $convModel;
    private ConversationMemberModel $memberModel;
    private ChatMessageModel $msgModel;
    private MessageReadModel $readModel;
    private ChatSettingModel $settingModel;

    public function __construct()
    {
        $this->authService  = new AuthService(service('request'));
        $this->convModel    = new ConversationModel();
        $this->memberModel  = new ConversationMemberModel();
        $this->msgModel     = new ChatMessageModel();
        $this->readModel    = new MessageReadModel();
        $this->settingModel = new ChatSettingModel();
    }

    /**
     * Resolve authenticated & active user + chat settings.
     */
    private function getChatContext(bool $allowWhenDisabled = false): array
    {
        $authUser = $this->authService->check();
        if (!$authUser) {
            return ['ok' => false, 'code' => 401, 'message' => 'Unauthorized access.'];
        }

        if (!PermissionService::can($authUser, 'chat', 'view')) {
            return ['ok' => false, 'code' => 403, 'message' => 'You do not have permission to access Chat.'];
        }

        $userId = (int) ($authUser->sub ?? $authUser->id ?? 0);
        $db = \Config\Database::connect();
        $userRow = $db->table('users')->where('id', $userId)->get()->getRowArray();
        $infoRow = $db->table('user_info')->where('user_id', $userId)->get()->getRowArray();

        if (!ChatSyncService::isUserActive($userRow, $infoRow)) {
            return ['ok' => false, 'code' => 403, 'message' => 'Chat access is disabled for inactive accounts.'];
        }

        $role = strtolower((string) ($userRow['role'] ?? 'employee'));
        $settings = $this->settingModel->getSettings();

        if (!$settings['chat_enabled'] && !$allowWhenDisabled && $role !== 'admin') {
            return ['ok' => false, 'code' => 403, 'message' => 'Company chat is currently disabled by administrator.'];
        }

        // Keep online presence fresh
        $db->table('users')->where('id', $userId)->update([
            'chat_status'   => 'online',
            'last_activity' => date('Y-m-d H:i:s'),
        ]);

        // Ensure group chats exist on first access
        ConversationModel::ensureTablesExist();
        if ($this->convModel->whereIn('type', ['branch_group', 'department_group'])->countAllResults() === 0) {
            (new ChatSyncService())->syncAll(false);
        }

        // Periodic lightweight auto-delete enforcement if configured
        if (!empty($settings['auto_delete_days']) && random_int(1, 20) === 1) {
            $this->msgModel->purgeOlderThanDays((int) $settings['auto_delete_days']);
        }

        $branchId = !empty($userRow['branch_id']) ? (int) $userRow['branch_id'] : null;
        $deptId   = !empty($userRow['department_id']) ? (int) $userRow['department_id'] : (!empty($infoRow['department_id']) ? (int) $infoRow['department_id'] : null);
        $filterBranchId = $this->authService->getBranchId();
        $fullName = trim((string) (($infoRow['firstname'] ?? '') . ' ' . ($infoRow['lastname'] ?? ''))) ?: ($userRow['username'] ?? 'User');

        return [
            'ok'               => true,
            'auth_user'        => $authUser,
            'user_id'          => $userId,
            'role'             => $role,
            'full_name'        => $fullName,
            'emp_code'         => $infoRow['employee_id'] ?? ('K-' . sprintf('%04d', $userId)),
            'avatar_url'       => function_exists('getUserProfileImage') ? getUserProfileImage($infoRow['profile_image'] ?? null) : '',
            'branch_id'        => $branchId,
            'department_id'    => $deptId,
            'filter_branch_id' => $filterBranchId,
            'settings'         => $settings,
        ];
    }

    /**
     * Check conversation existence, active membership, and type-level role permissions.
     */
    private function requireMembership(int $convId, array $ctx): array
    {
        $conv = $this->convModel->find($convId);
        if (!$conv) {
            return ['ok' => false, 'code' => 404, 'message' => 'Conversation not found.'];
        }

        $role = $ctx['role'];
        $type = $conv['type'];

        if ($type === 'department_to_department' && !in_array($role, ['department_manager', 'branch_admin', 'hr', 'admin'], true)) {
            return ['ok' => false, 'code' => 403, 'message' => 'Access denied for department manager conversations.'];
        }
        if (in_array($type, ['branch_to_branch', 'managers_group'], true) && !in_array($role, ['branch_admin', 'hr', 'admin'], true)) {
            return ['ok' => false, 'code' => 403, 'message' => 'Access denied for branch manager conversations.'];
        }

        $membership = $this->memberModel->getActiveMembership($convId, $ctx['user_id']);
        if (!$membership) {
            return ['ok' => false, 'code' => 403, 'message' => 'You are not a member of this conversation.'];
        }

        return ['ok' => true, 'conversation' => $conv, 'membership' => $membership];
    }

    /**
     * Web Page: GET /chat
     */
    public function view()
    {
        $ctx = $this->getChatContext(true);
        if (!$ctx['ok']) {
            if ($ctx['code'] === 401) {
                return redirect()->to('/login')->with('error', 'Please login to open Chat.');
            }
            return redirect()->to('/dashboard')->with('error', $ctx['message']);
        }

        helper('company');
        $db = \Config\Database::connect();
        $deptBuilder = $db->table('department d')
            ->select('d.id, d.department_name, d.branch_id, b.name AS branch_name')
            ->join('branches b', 'b.id = d.branch_id', 'left')
            ->orderBy('d.department_name', 'ASC');
        if (!in_array($ctx['role'], ['admin', 'hr'], true) && $ctx['branch_id']) {
            $deptBuilder->where('d.branch_id', $ctx['branch_id']);
        } elseif (!empty($ctx['filter_branch_id'])) {
            $deptBuilder->where('d.branch_id', $ctx['filter_branch_id']);
        }
        $departments = $deptBuilder->get()->getResultArray();

        $branches = $db->table('branches')
            ->select('id, name')
            ->where('deleted_at IS NULL', null, false)
            ->where('status', 'active')
            ->orderBy('name', 'ASC')
            ->get()
            ->getResultArray();

        $wsToken = $this->authService->getChatWsToken($ctx['auth_user']);
        $wsPort  = (int) (env('CHAT_WS_PORT') ?: getenv('CHAT_WS_PORT') ?: 3001);
        $wsCustomUrl = trim((string) (env('CHAT_WS_PUBLIC_URL') ?: getenv('CHAT_WS_PUBLIC_URL') ?: ''));

        return view('chat/chat', [
            'role'          => $ctx['role'],
            'currentUser'   => [
                'id'            => $ctx['user_id'],
                'name'          => $ctx['full_name'],
                'role'          => $ctx['role'],
                'emp_code'      => $ctx['emp_code'],
                'avatar_url'    => $ctx['avatar_url'],
                'branch_id'     => $ctx['branch_id'],
                'department_id' => $ctx['department_id'],
            ],
            'chatSettings'  => $ctx['settings'],
            'departments'   => $departments,
            'branches'      => $branches,
            'wsToken'       => $wsToken,
            'wsPort'        => $wsPort,
            'wsCustomUrl'   => $wsCustomUrl,
            'initialConvId' => (int) ($this->request->getGet('conversation') ?? 0),
        ]);
    }

    /**
     * API: GET /api/chat/conversations?tab=all|department|branch|direct&search=
     */
    public function conversations()
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $tab = (string) ($this->request->getGet('tab') ?? 'all');
        $search = (string) ($this->request->getGet('search') ?? '');

        $list = $this->convModel->getConversationsForUser(
            $ctx['user_id'],
            $ctx['role'],
            $ctx['filter_branch_id'],
            $tab,
            $search
        );

        $totalUnread = $this->convModel->getTotalUnreadCountForUser(
            $ctx['user_id'],
            $ctx['role'],
            $ctx['filter_branch_id']
        );

        return $this->respond([
            'status'       => 'success',
            'data'         => $list,
            'total_unread' => $totalUnread,
            'settings'     => $ctx['settings'],
        ]);
    }

    /**
     * API: POST /api/chat/conversations/direct
     */
    public function startDirect()
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $peerId = (int) ($input['employee_id'] ?? 0);

        if ($peerId <= 0 || $peerId === $ctx['user_id']) {
            return $this->respond(['status' => 'error', 'message' => 'Valid recipient employee_id is required.'], 422);
        }

        $db = \Config\Database::connect();
        $peerRow = $db->table('users')->where('id', $peerId)->get()->getRowArray();
        $peerInfo = $db->table('user_info')->where('user_id', $peerId)->get()->getRowArray();

        if (!ChatSyncService::isUserActive($peerRow, $peerInfo)) {
            return $this->respond(['status' => 'error', 'message' => 'Recipient employee is not active.'], 403);
        }

        $isAdminOrHr = in_array($ctx['role'], ['admin', 'hr'], true);
        $peerRole = strtolower((string) ($peerRow['role'] ?? 'employee'));
        $allowCrossBranch = !empty($ctx['settings']['allow_cross_branch_direct']);

        // Regular staff / dept manager / branch admin can chat within same branch (or with global Admin/HR)
        if (!$isAdminOrHr && !$allowCrossBranch && !in_array($peerRole, ['admin', 'hr'], true)) {
            if ((int) ($peerRow['branch_id'] ?? 0) !== (int) ($ctx['branch_id'] ?? -1)) {
                return $this->respond(['status' => 'error', 'message' => 'Cross-branch direct chats are currently restricted to your branch.'], 403);
            }
        }

        $a = min($ctx['user_id'], $peerId);
        $b = max($ctx['user_id'], $peerId);
        $pairKey = "direct:{$a}:{$b}";

        $existing = $this->convModel->where('pair_key', $pairKey)->first();
        if ($existing) {
            $convId = (int) $existing['id'];
            $this->memberModel->upsertActiveMember($convId, $ctx['user_id'], 'member');
            $this->memberModel->upsertActiveMember($convId, $peerId, 'member');
        } else {
            $convId = (int) $this->convModel->insert([
                'type'       => 'direct',
                'name'       => null,
                'pair_key'   => $pairKey,
                'created_by' => $ctx['user_id'],
            ]);
            $this->memberModel->upsertActiveMember($convId, $ctx['user_id'], 'member');
            $this->memberModel->upsertActiveMember($convId, $peerId, 'member');
        }

        $list = $this->convModel->getConversationsForUser($ctx['user_id'], $ctx['role'], null, 'all', '');
        $item = null;
        foreach ($list as $c) {
            if ((int) $c['id'] === $convId) {
                $item = $c;
                break;
            }
        }

        return $this->respond([
            'status'  => 'success',
            'message' => $existing ? 'Existing conversation loaded.' : 'Direct conversation started.',
            'data'    => $item ?? ['id' => $convId],
        ]);
    }

    /**
     * API: POST /api/chat/conversations/manager
     * Modes: department_to_department | branch_to_branch | managers_group
     */
    public function startManagerChat()
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $mode  = trim((string) ($input['mode'] ?? ''));
        $role  = $ctx['role'];
        $db    = \Config\Database::connect();

        if ($mode === 'managers_group') {
            if (!in_array($role, ['branch_admin', 'hr', 'admin'], true)) {
                return $this->respond(['status' => 'error', 'message' => 'Only Branch Managers, HR, or Admin can open Branch Managers group.'], 403);
            }
            $convId = (new ChatSyncService())->syncManagersGroup();
            $this->memberModel->upsertActiveMember((int) $convId, $ctx['user_id'], in_array($role, ['admin', 'hr'], true) ? 'admin' : 'member');
            return $this->respond(['status' => 'success', 'data' => ['id' => $convId]]);
        }

        if ($mode === 'department_to_department') {
            if (!in_array($role, ['department_manager', 'branch_admin', 'hr', 'admin'], true)) {
                return $this->respond(['status' => 'error', 'message' => 'Only Department Managers, Branch Managers, HR, or Admin can start Department-to-Department chats.'], 403);
            }
            $targetDeptId = (int) ($input['target_department_id'] ?? 0);
            $sourceDeptId = (int) ($input['source_department_id'] ?? 0);

            if ($role === 'department_manager') {
                // Use manager's own department
                $owned = $db->table('department')->where('manager_id', $ctx['user_id'])->get()->getRowArray();
                $sourceDeptId = $owned ? (int) $owned['id'] : (int) ($ctx['department_id'] ?? 0);
            }

            if ($sourceDeptId <= 0 || $targetDeptId <= 0 || $sourceDeptId === $targetDeptId) {
                return $this->respond(['status' => 'error', 'message' => 'Please choose two distinct departments.'], 422);
            }

            $deptA = $db->table('department d')->select('d.*, b.name AS branch_name')->join('branches b', 'b.id = d.branch_id', 'left')->where('d.id', $sourceDeptId)->get()->getRowArray();
            $deptB = $db->table('department d')->select('d.*, b.name AS branch_name')->join('branches b', 'b.id = d.branch_id', 'left')->where('d.id', $targetDeptId)->get()->getRowArray();
            if (!$deptA || !$deptB) {
                return $this->respond(['status' => 'error', 'message' => 'Department not found.'], 404);
            }

            $d1 = min($sourceDeptId, $targetDeptId);
            $d2 = max($sourceDeptId, $targetDeptId);
            $pairKey = "d2d:{$d1}:{$d2}";

            $labelA = (!empty($deptA['branch_name']) ? $deptA['branch_name'] . ' ' : '') . $deptA['department_name'];
            $labelB = (!empty($deptB['branch_name']) ? $deptB['branch_name'] . ' ' : '') . $deptB['department_name'];
            $convName = "{$labelA} ↔ {$labelB}";

            $existing = $this->convModel->where('pair_key', $pairKey)->first();
            if (!$existing) {
                $convId = (int) $this->convModel->insert([
                    'type'                 => 'department_to_department',
                    'name'                 => $convName,
                    'pair_key'             => $pairKey,
                    'branch_id'            => !empty($deptA['branch_id']) ? (int) $deptA['branch_id'] : null,
                    'department_id'        => $sourceDeptId,
                    'target_branch_id'     => !empty($deptB['branch_id']) ? (int) $deptB['branch_id'] : null,
                    'target_department_id' => $targetDeptId,
                    'created_by'           => $ctx['user_id'],
                ]);
                (new ChatSyncService())->createSystemMessage($convId, $ctx['user_id'], $ctx['full_name'] . ' opened ' . $convName);
            } else {
                $convId = (int) $existing['id'];
            }

            $this->memberModel->upsertActiveMember($convId, $ctx['user_id'], 'admin');
            foreach ([$sourceDeptId, $targetDeptId] as $dId) {
                $mgrs = $this->findDepartmentManagers($dId);
                foreach ($mgrs as $mid) {
                    $this->memberModel->upsertActiveMember($convId, $mid, 'admin');
                }
            }

            return $this->respond(['status' => 'success', 'data' => ['id' => $convId, 'name' => $convName]]);
        }

        if ($mode === 'branch_to_branch') {
            if (!in_array($role, ['branch_admin', 'hr', 'admin'], true)) {
                return $this->respond(['status' => 'error', 'message' => 'Only Branch Managers, HR, or Admin can start Branch-to-Branch chats.'], 403);
            }
            $targetBranchId = (int) ($input['target_branch_id'] ?? 0);
            $sourceBranchId = ($role === 'branch_admin') ? (int) ($ctx['branch_id'] ?? 0) : (int) ($input['source_branch_id'] ?? 0);

            if ($sourceBranchId <= 0 || $targetBranchId <= 0 || $sourceBranchId === $targetBranchId) {
                return $this->respond(['status' => 'error', 'message' => 'Please choose two distinct branches.'], 422);
            }

            $brA = $db->table('branches')->where('id', $sourceBranchId)->where('deleted_at IS NULL', null, false)->get()->getRowArray();
            $brB = $db->table('branches')->where('id', $targetBranchId)->where('deleted_at IS NULL', null, false)->get()->getRowArray();
            if (!$brA || !$brB) {
                return $this->respond(['status' => 'error', 'message' => 'Branch not found.'], 404);
            }

            $b1 = min($sourceBranchId, $targetBranchId);
            $b2 = max($sourceBranchId, $targetBranchId);
            $pairKey = "b2b:{$b1}:{$b2}";
            $convName = $brA['name'] . ' ↔ ' . $brB['name'];

            $existing = $this->convModel->where('pair_key', $pairKey)->first();
            if (!$existing) {
                $convId = (int) $this->convModel->insert([
                    'type'             => 'branch_to_branch',
                    'name'             => $convName,
                    'pair_key'         => $pairKey,
                    'branch_id'        => $sourceBranchId,
                    'target_branch_id' => $targetBranchId,
                    'created_by'       => $ctx['user_id'],
                ]);
                (new ChatSyncService())->createSystemMessage($convId, $ctx['user_id'], $ctx['full_name'] . ' opened ' . $convName);
            } else {
                $convId = (int) $existing['id'];
            }

            $this->memberModel->upsertActiveMember($convId, $ctx['user_id'], 'admin');
            foreach ([$sourceBranchId, $targetBranchId] as $bId) {
                $mgrs = $this->findBranchManagers($bId);
                foreach ($mgrs as $mid) {
                    $this->memberModel->upsertActiveMember($convId, $mid, 'admin');
                }
            }

            return $this->respond(['status' => 'success', 'data' => ['id' => $convId, 'name' => $convName]]);
        }

        return $this->respond(['status' => 'error', 'message' => 'Invalid manager chat mode.'], 422);
    }

    /**
     * API: GET /api/chat/conversations/{id}/messages?before_id=&limit=30&q=
     */
    public function messages($conversationId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $convId = (int) $conversationId;
        $guard = $this->requireMembership($convId, $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        $conv = $guard['conversation'];
        $membership = $guard['membership'];

        $beforeId = (int) ($this->request->getGet('before_id') ?? 0);
        $limit    = (int) ($this->request->getGet('limit') ?? 30);
        $search   = (string) ($this->request->getGet('q') ?? '');

        $res = $this->msgModel->getMessagesPaginated(
            $convId,
            $ctx['user_id'],
            $ctx['role'],
            $membership['role'],
            $conv['type'],
            $beforeId,
            $limit,
            $search,
            (int) ($membership['cleared_before_message_id'] ?? 0)
        );

        // Mark loaded messages as delivered to viewer cleanly
        if (!empty($res['messages'])) {
            $msgIds = array_column($res['messages'], 'id');
            $this->msgModel->markDeliveredForUsers($msgIds, $ctx['user_id']);
        }

        $pinnedMsg = null;
        if (!empty($conv['pinned_message_id'])) {
            $pinnedMsg = $this->msgModel->getSingleFormatted(
                (int) $conv['pinned_message_id'],
                $ctx['user_id'],
                $ctx['role'],
                $membership['role'],
                $conv['type']
            );
        }

        $listMeta = $this->convModel->getConversationsForUser($ctx['user_id'], $ctx['role'], null, 'all', '');
        $convMeta = null;
        foreach ($listMeta as $item) {
            if ((int) $item['id'] === $convId) {
                $convMeta = $item;
                break;
            }
        }

        return $this->respond([
            'status' => 'success',
            'data'   => [
                'conversation'   => $convMeta ?? $conv,
                'messages'       => $res['messages'],
                'has_more'       => $res['has_more'],
                'pinned_message' => $pinnedMsg,
                'member_ids'     => $this->memberModel->getActiveMemberIds($convId),
            ],
        ]);
    }

    /**
     * API: POST /api/chat/conversations/{id}/messages
     */
    public function sendConversationMessage($conversationId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $convId = (int) $conversationId;
        $guard = $this->requireMembership($convId, $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        $conv = $guard['conversation'];
        $membership = $guard['membership'];
        $isGroupAdmin = ($membership['role'] === 'admin' || in_array($ctx['role'], ['admin', 'hr'], true));

        if ((int) ($conv['is_announcement_only'] ?? 0) === 1 && !$isGroupAdmin) {
            return $this->respond(['status' => 'error', 'message' => 'Only group managers/admins can send messages in this announcement-only group.'], 403);
        }

        $json = null;
        $ctype = (string) $this->request->getHeaderLine('Content-Type');
        if (stripos($ctype, 'application/json') !== false) {
            $json = $this->request->getJSON(true);
        }

        $rawBody = (string) ($json['body'] ?? $this->request->getPost('body') ?? '');
        $body = $this->sanitizeBody($rawBody);
        $replyToId = (int) ($json['reply_to_message_id'] ?? $this->request->getPost('reply_to_message_id') ?? 0);
        if ($replyToId > 0) {
            $parentMsg = $this->msgModel->where('id', $replyToId)->where('conversation_id', $convId)->first();
            if (!$parentMsg) {
                $replyToId = 0;
            }
        }

        $file = $this->request->getFile('file');
        $filePathRel = null;
        $fileName    = null;
        $fileSize    = null;
        $fileMime    = null;
        $msgType     = 'text';

        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            if (!$file->isValid() || $file->hasMoved()) {
                return $this->respond(['status' => 'error', 'message' => 'Invalid file upload: ' . $file->getErrorString()], 422);
            }

            $maxMb = (int) ($ctx['settings']['max_file_size_mb'] ?? 10);
            $maxBytes = $maxMb * 1024 * 1024;
            $size = (int) $file->getSize();
            if ($size <= 0 || $size > $maxBytes) {
                return $this->respond(['status' => 'error', 'message' => "File size must be at most {$maxMb} MB."], 422);
            }

            $ext = strtolower((string) $file->getClientExtension());
            $allowedExts = $this->settingModel->getAllowedExtensions($ctx['settings']);
            $blockedExts = ['php', 'phtml', 'phar', 'html', 'htm', 'js', 'mjs', 'exe', 'bat', 'cmd', 'sh', 'vbs', 'svg'];
            if (in_array($ext, $blockedExts, true) || !in_array($ext, $allowedExts, true)) {
                return $this->respond([
                    'status'  => 'error',
                    'message' => 'Unsupported file type .' . $ext . '. Allowed: ' . implode(', ', $allowedExts),
                ], 422);
            }

            $finfo = new \finfo(FILEINFO_MIME_TYPE);
            $detectedMime = (string) $finfo->file($file->getTempName());
            $forbiddenMimes = ['text/x-php', 'application/x-php', 'text/html', 'application/javascript', 'text/javascript'];
            if (in_array($detectedMime, $forbiddenMimes, true)) {
                return $this->respond(['status' => 'error', 'message' => 'Uploaded file MIME type is not permitted.'], 422);
            }

            $subDir = 'uploads/chat/' . date('Ym') . '/';
            $destAbs = WRITEPATH . $subDir;
            if (!is_dir($destAbs)) {
                mkdir($destAbs, 0755, true);
            }

            $newName = $file->getRandomName();
            $file->move($destAbs, $newName);

            $filePathRel = $subDir . $newName;
            $fileName    = $this->sanitizeFilename((string) $file->getClientName());
            $fileSize    = $size;
            $fileMime    = $detectedMime ?: 'application/octet-stream';
            $msgType     = str_starts_with($fileMime, 'image/') ? 'image' : 'file';
        }

        if ($body === '' && $filePathRel === null) {
            return $this->respond(['status' => 'error', 'message' => 'Message text or attachment is required.'], 422);
        }

        $now = date('Y-m-d H:i:s');
        $msgId = (int) $this->msgModel->insert([
            'conversation_id'     => $convId,
            'sender_id'           => $ctx['user_id'],
            'message_type'        => $msgType,
            'body'                => $body,
            'file_path'           => $filePathRel,
            'file_name'           => $fileName,
            'file_size'           => $fileSize,
            'file_mime'           => $fileMime,
            'reply_to_message_id' => $replyToId > 0 ? $replyToId : null,
            'created_at'          => $now,
        ]);

        $this->convModel->update($convId, [
            'last_message_id' => $msgId,
            'last_message_at' => $now,
        ]);

        // Sender has read their own message
        $this->memberModel->update((int) $membership['id'], [
            'last_read_message_id' => max((int) ($membership['last_read_message_id'] ?? 0), $msgId),
        ]);

        $formatted = $this->msgModel->getSingleFormatted(
            $msgId,
            $ctx['user_id'],
            $ctx['role'],
            $membership['role'],
            $conv['type']
        );

        $memberIds = $this->memberModel->getActiveMemberIds($convId);
        $rt = new ChatRealtimeService();
        $rt->broadcast('message.new', $convId, $memberIds, [
            'message'           => $formatted,
            'conversation_type' => $conv['type'],
            'conversation_name' => $conv['name'] ?: $ctx['full_name'],
            'sender_id'         => $ctx['user_id'],
        ]);

        helper('company');
        $preview = $body !== '' ? $body : ($msgType === 'image' ? 'Sent a photo' : ('Sent ' . ($fileName ?: 'a file')));
        $rt->pushMessageNotifications(
            $convId,
            $ctx['user_id'],
            $ctx['full_name'],
            (string) ($conv['name'] ?? ''),
            $conv['type'],
            $preview,
            (int) $msgId,
            formatChatDisplayTime($now)
        );

        return $this->respond([
            'status'  => 'success',
            'message' => 'Message sent.',
            'data'    => $formatted,
        ]);
    }

    /**
     * API: PUT /api/chat/messages/{id}
     */
    public function editMessage($messageId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $msgId = (int) $messageId;
        $msg = $this->msgModel->find($msgId);
        if (!$msg) {
            return $this->respond(['status' => 'error', 'message' => 'Message not found.'], 404);
        }

        $guard = $this->requireMembership((int) $msg['conversation_id'], $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        if ((int) $msg['sender_id'] !== $ctx['user_id']) {
            return $this->respond(['status' => 'error', 'message' => 'You can only edit your own messages.'], 403);
        }
        if ((int) $msg['is_deleted'] === 1 || $msg['message_type'] !== 'text') {
            return $this->respond(['status' => 'error', 'message' => 'Only active text messages can be edited.'], 422);
        }
        helper('company');
        if ((time() - parseChatStorageTimestamp((string) $msg['created_at'])) > ChatMessageModel::EDIT_WINDOW_SECONDS) {
            return $this->respond(['status' => 'error', 'message' => 'Edit window expired (15 minutes limit).'], 422);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $body = $this->sanitizeBody((string) ($input['body'] ?? ''));
        if ($body === '') {
            return $this->respond(['status' => 'error', 'message' => 'Message text cannot be empty.'], 422);
        }

        $this->msgModel->update($msgId, [
            'body'      => $body,
            'is_edited' => 1,
            'edited_at' => date('Y-m-d H:i:s'),
        ]);

        $conv = $guard['conversation'];
        $membership = $guard['membership'];
        $formatted = $this->msgModel->getSingleFormatted($msgId, $ctx['user_id'], $ctx['role'], $membership['role'], $conv['type']);

        $memberIds = $this->memberModel->getActiveMemberIds((int) $conv['id']);
        (new ChatRealtimeService())->broadcast('message.updated', (int) $conv['id'], $memberIds, ['message' => $formatted]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Message updated.',
            'data'    => $formatted,
        ]);
    }

    /**
     * API: DELETE /api/chat/messages/{id}?scope=me|everyone
     */
    public function deleteMessage($messageId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $msgId = (int) $messageId;
        $msg = $this->msgModel->find($msgId);
        if (!$msg) {
            return $this->respond(['status' => 'error', 'message' => 'Message not found.'], 404);
        }

        $guard = $this->requireMembership((int) $msg['conversation_id'], $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        $conv = $guard['conversation'];
        $membership = $guard['membership'];
        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();
        $scope = strtolower(trim((string) ($this->request->getGet('scope') ?? $input['scope'] ?? 'everyone')));

        if ($scope === 'me') {
            $arr = !empty($msg['deleted_for_user_ids']) ? (json_decode((string) $msg['deleted_for_user_ids'], true) ?: []) : [];
            $arr = array_map('intval', $arr);
            if (!in_array($ctx['user_id'], $arr, true)) {
                $arr[] = $ctx['user_id'];
                $this->msgModel->update($msgId, [
                    'deleted_for_user_ids' => json_encode(array_values($arr)),
                ]);
            }
            (new ChatRealtimeService())->broadcast('message.deleted_for_me', (int) $conv['id'], [$ctx['user_id']], ['message_id' => $msgId]);
            return $this->respond(['status' => 'success', 'message' => 'Message removed for you.']);
        }

        // Delete for everyone
        if ($msg['message_type'] === 'system') {
            return $this->respond(['status' => 'error', 'message' => 'System messages cannot be deleted for everyone.'], 422);
        }

        helper('company');
        $isSender = ((int) $msg['sender_id'] === $ctx['user_id']);
        $within15 = ((time() - parseChatStorageTimestamp((string) $msg['created_at'])) <= ChatMessageModel::EDIT_WINDOW_SECONDS);
        $isGroupAdmin = ($conv['type'] !== 'direct' && ($membership['role'] === 'admin' || in_array($ctx['role'], ['admin', 'hr'], true)));

        if (!(($isSender && $within15) || $isGroupAdmin)) {
            return $this->respond(['status' => 'error', 'message' => 'You can only delete your own messages within 15 minutes (or anytime as group admin).'], 403);
        }

        if (!empty($msg['file_path'])) {
            $abs = WRITEPATH . ltrim((string) $msg['file_path'], '/\\');
            if (is_file($abs)) {
                @unlink($abs);
            }
        }

        $this->msgModel->update($msgId, [
            'is_deleted' => 1,
            'body'       => 'This message was deleted',
            'file_path'  => null,
            'file_name'  => null,
            'file_size'  => null,
            'file_mime'  => null,
        ]);

        if ((int) ($conv['pinned_message_id'] ?? 0) === $msgId) {
            $this->convModel->update((int) $conv['id'], ['pinned_message_id' => null]);
        }

        $formatted = $this->msgModel->getSingleFormatted($msgId, $ctx['user_id'], $ctx['role'], $membership['role'], $conv['type']);
        $memberIds = $this->memberModel->getActiveMemberIds((int) $conv['id']);
        (new ChatRealtimeService())->broadcast('message.deleted', (int) $conv['id'], $memberIds, [
            'message_id' => $msgId,
            'message'    => $formatted,
        ]);

        return $this->respond(['status' => 'success', 'message' => 'Message deleted for everyone.', 'data' => $formatted]);
    }

    /**
     * API: POST /api/chat/conversations/{id}/read
     */
    public function markRead($conversationId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $convId = (int) $conversationId;
        $guard = $this->requireMembership($convId, $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $upToId = (int) ($input['last_message_id'] ?? 0);

        $readInfo = $this->readModel->markConversationRead($convId, $ctx['user_id'], $upToId);
        if (!empty($readInfo['newly_read_ids'])) {
            $memberIds = $this->memberModel->getActiveMemberIds($convId);
            (new ChatRealtimeService())->broadcast('conversation.read', $convId, $memberIds, [
                'reader_id'            => $ctx['user_id'],
                'reader_name'          => $ctx['full_name'],
                'last_read_message_id' => $readInfo['last_read_message_id'],
                'message_ids'          => $readInfo['newly_read_ids'],
            ]);
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $readInfo,
        ]);
    }

    /**
     * API: GET /api/chat/messages/{id}/reads
     */
    public function messageReads($messageId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $msgId = (int) $messageId;
        $msg = $this->msgModel->find($msgId);
        if (!$msg) {
            return $this->respond(['status' => 'error', 'message' => 'Message not found.'], 404);
        }

        $guard = $this->requireMembership((int) $msg['conversation_id'], $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $this->readModel->getReadByUsers($msgId),
        ]);
    }

    /**
     * API: GET /api/chat/contacts?department_id=&search=&branch_id=
     */
    public function contacts()
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        helper('company');
        $db = \Config\Database::connect();
        $deptId   = (int) ($this->request->getGet('department_id') ?? 0);
        $branchId = (int) ($this->request->getGet('branch_id') ?? 0);
        $search   = trim((string) ($this->request->getGet('search') ?? ''));

        $isAdminOrHr = in_array($ctx['role'], ['admin', 'hr'], true);
        $allowCross = !empty($ctx['settings']['allow_cross_branch_direct']);

        $builder = $db->table('users u')
            ->select("u.id, u.username, u.role, u.branch_id, u.chat_status, u.last_activity,
                COALESCE(NULLIF(u.department_id, 0), ui.department_id) AS dept_id,
                ui.employee_id AS emp_code, ui.profile_image, ui.status AS emp_status, ui.last_working_day,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username) AS full_name,
                COALESCE(b.name, '') AS branch_name,
                COALESCE(d.department_name, '') AS department_name,
                COALESCE(des.designation_name, '') AS designation_name", false)
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)', 'left')
            ->join('designation des', 'des.id = ui.designation_id', 'left')
            ->where('u.is_deleted', 0)
            ->where('u.id !=', $ctx['user_id'])
            ->where('u.role !=', 'candidate')
            ->where("(ui.status IS NULL OR LOWER(ui.status) NOT IN ('inactive', 'resigned', 'fired', 'removed'))", null, false)
            ->where('(ui.last_working_day IS NULL OR ui.last_working_day >= CURDATE())', null, false);

        if (!$isAdminOrHr && !$allowCross) {
            if ($ctx['branch_id']) {
                $builder->groupStart()
                    ->where('u.branch_id', $ctx['branch_id'])
                    ->orWhereIn('u.role', ['admin', 'hr'])
                ->groupEnd();
            } else {
                $builder->whereIn('u.role', ['admin', 'hr']);
            }
        } elseif ($branchId > 0) {
            $builder->where('u.branch_id', $branchId);
        } elseif ($isAdminOrHr && !empty($ctx['filter_branch_id'])) {
            $builder->where('u.branch_id', $ctx['filter_branch_id']);
        }

        if ($deptId > 0) {
            $builder->where('COALESCE(NULLIF(u.department_id, 0), ui.department_id)', $deptId, false);
        }

        if ($search !== '') {
            $builder->groupStart()
                ->like("COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username)", $search)
                ->orLike('ui.employee_id', $search)
                ->orLike('d.department_name', $search)
                ->orLike('b.name', $search)
            ->groupEnd();
        }

        $rows = $builder->orderBy('full_name', 'ASC')->get()->getResultArray();
        $cutoff = time() - 120;

        $contacts = array_map(static function ($r) use ($cutoff) {
            $uid = (int) $r['id'];
            $lastTs = parseChatStorageTimestamp($r['last_activity'] ?? null);
            return [
                'id'               => $uid,
                'name'             => $r['full_name'],
                'emp_code'         => !empty($r['emp_code']) ? $r['emp_code'] : ('K-' . sprintf('%04d', $uid)),
                'role'             => $r['role'],
                'branch_id'        => !empty($r['branch_id']) ? (int) $r['branch_id'] : null,
                'branch_name'      => $r['branch_name'],
                'department_id'    => !empty($r['dept_id']) ? (int) $r['dept_id'] : null,
                'department_name'  => $r['department_name'],
                'designation_name' => $r['designation_name'],
                'avatar_url'       => getUserProfileImage($r['profile_image'] ?? null),
                'is_online'        => ($r['chat_status'] === 'online') && ($lastTs >= $cutoff),
                'last_seen'        => formatChatApiTimestamp($r['last_activity'] ?? null),
            ];
        }, $rows);

        return $this->respond([
            'status'   => 'success',
            'contacts' => $contacts,
        ]);
    }

    /**
     * API: POST /api/chat/conversations/{id}/settings
     */
    public function updateConversationSettings($conversationId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $convId = (int) $conversationId;
        $guard = $this->requireMembership($convId, $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        $conv = $guard['conversation'];
        $membership = $guard['membership'];
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $isGroupAdmin = ($membership['role'] === 'admin' || in_array($ctx['role'], ['admin', 'hr'], true));

        $memberUpdates = [];
        if (array_key_exists('is_muted', $input)) {
            $memberUpdates['is_muted'] = !empty($input['is_muted']) ? 1 : 0;
        }
        if (array_key_exists('is_pinned', $input)) {
            $memberUpdates['is_pinned'] = !empty($input['is_pinned']) ? 1 : 0;
        }
        if (!empty($memberUpdates)) {
            $this->memberModel->update((int) $membership['id'], $memberUpdates);
        }

        $convUpdates = [];
        $systemMsgs = [];
        $sync = new ChatSyncService();

        if (array_key_exists('is_announcement_only', $input)) {
            if ($conv['type'] === 'direct' || !$isGroupAdmin) {
                return $this->respond(['status' => 'error', 'message' => 'Only group managers/admins can toggle announcement-only mode.'], 403);
            }
            $annVal = !empty($input['is_announcement_only']) ? 1 : 0;
            $convUpdates['is_announcement_only'] = $annVal;
            $label = $annVal === 1
                ? ($ctx['full_name'] . ' changed group to announcement only (only managers can send)')
                : ($ctx['full_name'] . ' allowed all group members to send messages');
            $sysId = $sync->createSystemMessage($convId, $ctx['user_id'], $label);
            if ($sysId) {
                $systemMsgs[] = $this->msgModel->getSingleFormatted($sysId, $ctx['user_id'], $ctx['role'], $membership['role'], $conv['type']);
            }
        }

        if (array_key_exists('pinned_message_id', $input)) {
            if ($conv['type'] !== 'direct' && !$isGroupAdmin) {
                return $this->respond(['status' => 'error', 'message' => 'Only group managers/admins can pin messages in groups.'], 403);
            }
            $pinMsgId = (int) $input['pinned_message_id'];
            if ($pinMsgId > 0) {
                $targetMsg = $this->msgModel->where('id', $pinMsgId)->where('conversation_id', $convId)->where('is_deleted', 0)->first();
                if (!$targetMsg) {
                    return $this->respond(['status' => 'error', 'message' => 'Pinned message not found in this conversation.'], 404);
                }
                $convUpdates['pinned_message_id'] = $pinMsgId;
                $sysId = $sync->createSystemMessage($convId, $ctx['user_id'], $ctx['full_name'] . ' pinned a message');
                if ($sysId) {
                    $systemMsgs[] = $this->msgModel->getSingleFormatted($sysId, $ctx['user_id'], $ctx['role'], $membership['role'], $conv['type']);
                }
            } else {
                $convUpdates['pinned_message_id'] = null;
            }
        }

        if (!empty($convUpdates)) {
            $this->convModel->update($convId, $convUpdates);
            $memberIds = $this->memberModel->getActiveMemberIds($convId);
            $rt = new ChatRealtimeService();
            foreach ($systemMsgs as $sm) {
                $rt->broadcast('message.new', $convId, $memberIds, ['message' => $sm]);
            }
            $rt->broadcast('conversation.updated', $convId, $memberIds, $convUpdates);
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Conversation settings updated.',
        ]);
    }

    /**
     * API: GET /api/chat/conversations/{id}/members
     */
    public function members($conversationId = null)
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $convId = (int) $conversationId;
        $guard = $this->requireMembership($convId, $ctx);
        if (!$guard['ok']) {
            return $this->respond(['status' => 'error', 'message' => $guard['message']], $guard['code']);
        }

        return $this->respond([
            'status' => 'success',
            'data'   => $this->memberModel->getActiveMembersWithProfiles($convId),
        ]);
    }

    /**
     * API: GET /api/chat/sync?since_msg_id=&active_conversation_id=
     */
    public function sync()
    {
        $ctx = $this->getChatContext();
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'message' => $ctx['message']], $ctx['code']);
        }

        $sinceId = (int) ($this->request->getGet('since_msg_id') ?? 0);
        $activeConvId = (int) ($this->request->getGet('active_conversation_id') ?? 0);

        $this->msgModel->markPendingIncomingDeliveredForUser($ctx['user_id']);
        $convIds = $this->convModel->getUserConversationIds($ctx['user_id']);

        $newActiveMessages = [];
        $updatedMessages = [];
        if ($activeConvId > 0 && in_array($activeConvId, $convIds, true)) {
            $guard = $this->requireMembership($activeConvId, $ctx);
            if ($guard['ok']) {
                $db = \Config\Database::connect();
                $newRows = $db->table('messages')
                    ->select('id')
                    ->where('conversation_id', $activeConvId)
                    ->where('id >', $sinceId)
                    ->orderBy('id', 'ASC')
                    ->limit(50)
                    ->get()
                    ->getResultArray();
                if (!empty($newRows)) {
                    $newMsgIds = array_map(static fn ($r) => (int) $r['id'], $newRows);
                    $this->msgModel->markDeliveredForUsers($newMsgIds, $ctx['user_id']);
                    foreach ($newMsgIds as $nId) {
                        $newActiveMessages[] = $this->msgModel->getSingleFormatted(
                            $nId,
                            $ctx['user_id'],
                            $ctx['role'],
                            $guard['membership']['role'],
                            $guard['conversation']['type']
                        );
                    }
                }
                if ($sinceId > 0) {
                    $updatedMessages = $this->msgModel->getSyncUpdatesForConversation(
                        $activeConvId,
                        $ctx['user_id'],
                        $ctx['role'],
                        $guard['membership']['role'],
                        $guard['conversation']['type'],
                        $sinceId,
                        (int) ($guard['membership']['cleared_before_message_id'] ?? 0)
                    );
                }
            }
        }

        $totalUnread = $this->convModel->getTotalUnreadCountForUser($ctx['user_id'], $ctx['role'], $ctx['filter_branch_id']);
        $latestUnread = $this->convModel->getLatestUnreadMessageForUser($ctx['user_id'], $ctx['role'], $ctx['filter_branch_id']);

        return $this->respond([
            'status'           => 'success',
            'messages'         => array_values(array_filter($newActiveMessages)),
            'updated_messages' => $updatedMessages,
            'total_unread'     => $totalUnread,
            'latest_unread'    => $latestUnread,
        ]);
    }

    /**
     * API: GET /api/chat/unread-count
     */
    public function unreadCount()
    {
        $ctx = $this->getChatContext(true);
        if (!$ctx['ok']) {
            return $this->respond(['status' => 'error', 'unread_count' => 0], $ctx['code']);
        }

        if (!$ctx['settings']['chat_enabled'] && $ctx['role'] !== 'admin') {
            return $this->respond([
                'status'       => 'success',
                'chat_enabled' => false,
                'unread_count' => 0,
            ]);
        }

        $this->msgModel->markPendingIncomingDeliveredForUser($ctx['user_id']);

        $totalUnread = $this->convModel->getTotalUnreadCountForUser(
            $ctx['user_id'],
            $ctx['role'],
            $ctx['filter_branch_id']
        );
        $latestUnread = $this->convModel->getLatestUnreadMessageForUser(
            $ctx['user_id'],
            $ctx['role'],
            $ctx['filter_branch_id']
        );

        return $this->respond([
            'status'        => 'success',
            'chat_enabled'  => true,
            'unread_count'  => $totalUnread,
            'latest_unread' => $latestUnread,
        ]);
    }

    /**
     * API: POST /api/chat/presence
     */
    public function presence()
    {
        $authUser = $this->authService->check();
        if (!$authUser) {
            return $this->respond(['status' => 'error', 'message' => 'Unauthorized'], 401);
        }
        $input = $this->request->getJSON(true) ?? $this->request->getPost();
        $status = (($input['status'] ?? 'online') === 'offline') ? 'offline' : 'online';
        $db = \Config\Database::connect();
        $db->table('users')->where('id', (int) $authUser->sub)->update([
            'chat_status'   => $status,
            'last_activity' => date('Y-m-d H:i:s'),
        ]);
        return $this->respond(['status' => 'success']);
    }

    /**
     * Authenticated Attachment Delivery: GET /api/chat/attachments/{messageId}
     */
    public function downloadAttachment($messageId = null)
    {
        $ctx = $this->getChatContext(true);
        if (!$ctx['ok']) {
            return $this->response->setStatusCode($ctx['code'])->setBody($ctx['message']);
        }

        $msg = $this->msgModel->find((int) $messageId);
        if (!$msg || (int) $msg['is_deleted'] === 1 || empty($msg['file_path'])) {
            return $this->response->setStatusCode(404)->setBody('Attachment not found.');
        }

        $guard = $this->requireMembership((int) $msg['conversation_id'], $ctx);
        if (!$guard['ok']) {
            return $this->response->setStatusCode(403)->setBody('Access denied.');
        }

        $absPath = WRITEPATH . ltrim((string) $msg['file_path'], '/\\');
        if (!is_file($absPath)) {
            return $this->response->setStatusCode(404)->setBody('File missing on storage.');
        }

        $mime = (string) ($msg['file_mime'] ?: 'application/octet-stream');
        $forceDownload = ((string) $this->request->getGet('download') === '1');
        $disposition = (!$forceDownload && str_starts_with($mime, 'image/')) ? 'inline' : 'attachment';
        $safeName = str_replace('"', '', (string) ($msg['file_name'] ?: basename($absPath)));

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', $disposition . '; filename="' . $safeName . '"')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setHeader('Cache-Control', 'private, max-age=86400')
            ->setBody((string) file_get_contents($absPath));
    }

    // ---- Helper Queries ----

    private function findDepartmentManagers(int $departmentId): array
    {
        $db = \Config\Database::connect();
        $ids = [];
        $dept = $db->table('department')->select('manager_id')->where('id', $departmentId)->get()->getRowArray();
        if (!empty($dept['manager_id'])) {
            $ids[] = (int) $dept['manager_id'];
        }
        $rows = $db->table('users')
            ->select('id')
            ->where('role', 'department_manager')
            ->where('department_id', $departmentId)
            ->where('is_deleted', 0)
            ->get()
            ->getResultArray();
        foreach ($rows as $r) {
            $ids[] = (int) $r['id'];
        }
        return array_values(array_unique(array_filter($ids)));
    }

    private function findBranchManagers(int $branchId): array
    {
        $db = \Config\Database::connect();
        $ids = [];
        $br = $db->table('branches')->select('manager_id')->where('id', $branchId)->get()->getRowArray();
        if (!empty($br['manager_id'])) {
            $ids[] = (int) $br['manager_id'];
        }
        $rows = $db->table('users')
            ->select('id')
            ->where('role', 'branch_admin')
            ->where('branch_id', $branchId)
            ->where('is_deleted', 0)
            ->get()
            ->getResultArray();
        foreach ($rows as $r) {
            $ids[] = (int) $r['id'];
        }
        return array_values(array_unique(array_filter($ids)));
    }

    private function sanitizeBody(string $body): string
    {
        $body = str_replace("\0", '', $body);
        $body = preg_replace('/[\x01-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $body);
        return trim((string) $body);
    }

    private function sanitizeFilename(string $name): string
    {
        $name = preg_replace('/[^\w\.\-\(\) ]+/u', '_', $name);
        return mb_strimwidth(trim((string) $name), 0, 180, '') ?: 'attachment';
    }

    // ---- Legacy compatibility methods (kept intact so old routes don't break) ----

    public function updateStatus()
    {
        return $this->presence();
    }
}
