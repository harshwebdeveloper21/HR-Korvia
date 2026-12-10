<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversationModel extends Model
{
    protected $table            = 'conversations';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'type',
        'name',
        'pair_key',
        'branch_id',
        'department_id',
        'target_branch_id',
        'target_department_id',
        'created_by',
        'is_announcement_only',
        'pinned_message_id',
        'last_message_id',
        'last_message_at',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    private static bool $tablesVerified = false;

    public static function ensureTablesExist(): void
    {
        if (self::$tablesVerified) {
            return;
        }
        $db = \Config\Database::connect();
        if (!$db->tableExists('conversations') || !$db->tableExists('chat_settings') || !$db->tableExists('messages')) {
            require_once APPPATH . 'Database/Migrations/2026-12-10-000002_CreateRealTimeChatTables.php';
            $mig = new \App\Database\Migrations\CreateRealTimeChatTables();
            $mig->up();
        }
        self::$tablesVerified = true;
    }

    public function getUserConversationIds(int $userId): array
    {
        self::ensureTablesExist();
        if ($userId <= 0) {
            return [];
        }
        $rows = $this->db->table('conversation_members')
            ->select('conversation_id')
            ->where('employee_id', $userId)
            ->where('left_at IS NULL', null, false)
            ->get()
            ->getResultArray();
        return array_map(static fn ($r) => (int) $r['conversation_id'], $rows);
    }

    public function getTotalUnreadCountForUser(int $userId, string $role = 'employee', ?int $branchFilterId = null): int
    {
        self::ensureTablesExist();
        if ($userId <= 0) {
            return 0;
        }

        $builder = $this->db->table('conversation_members cm')
            ->select('COUNT(m.id) AS cnt', false)
            ->join('conversations c', 'c.id = cm.conversation_id', 'inner')
            ->join('messages m', 'm.conversation_id = c.id AND m.id > COALESCE(cm.last_read_message_id, 0) AND m.id > COALESCE(cm.cleared_before_message_id, 0) AND m.sender_id != ' . (int) $userId . ' AND m.is_deleted = 0', 'inner')
            ->where('cm.employee_id', $userId)
            ->where('cm.left_at IS NULL', null, false)
            ->where("(m.deleted_for_user_ids IS NULL OR NOT JSON_CONTAINS(m.deleted_for_user_ids, '" . (int) $userId . "'))", null, false);

        $this->applyTypeRoleFilter($builder, $role);

        if ($branchFilterId !== null && $branchFilterId > 0 && in_array($role, ['admin', 'hr'], true)) {
            $builder->groupStart()
                ->where('c.branch_id', $branchFilterId)
                ->orWhere('c.target_branch_id', $branchFilterId)
                ->orWhere('c.type', 'direct')
                ->orWhere('c.type', 'managers_group')
            ->groupEnd();
        }

        $row = $builder->get()->getRowArray();
        return (int) ($row['cnt'] ?? 0);
    }

    /**
     * Fetch the newest unread unmuted message across user's conversations for browser notifications.
     */
    public function getLatestUnreadMessageForUser(int $userId, string $role = 'employee', ?int $branchFilterId = null): ?array
    {
        self::ensureTablesExist();
        if ($userId <= 0) {
            return null;
        }
        helper('company');

        $builder = $this->db->table('conversation_members cm')
            ->select("m.id, m.conversation_id, m.sender_id, m.message_type, m.body, m.file_name, m.created_at,
                c.type AS conversation_type, c.name AS conversation_name,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sui.firstname,''), ' ', COALESCE(sui.lastname,''))), ''), su.username, 'User') AS sender_name", false)
            ->join('conversations c', 'c.id = cm.conversation_id', 'inner')
            ->join('messages m', 'm.conversation_id = c.id AND m.id > COALESCE(cm.last_read_message_id, 0) AND m.id > COALESCE(cm.cleared_before_message_id, 0) AND m.sender_id != ' . (int) $userId . " AND m.is_deleted = 0 AND m.message_type != 'system'", 'inner')
            ->join('users su', 'su.id = m.sender_id', 'left')
            ->join('user_info sui', 'sui.user_id = su.id', 'left')
            ->where('cm.employee_id', $userId)
            ->where('cm.left_at IS NULL', null, false)
            ->where('cm.is_muted', 0)
            ->where("(m.deleted_for_user_ids IS NULL OR NOT JSON_CONTAINS(m.deleted_for_user_ids, '" . (int) $userId . "'))", null, false);

        $this->applyTypeRoleFilter($builder, $role);

        if ($branchFilterId !== null && $branchFilterId > 0 && in_array($role, ['admin', 'hr'], true)) {
            $builder->groupStart()
                ->where('c.branch_id', $branchFilterId)
                ->orWhere('c.target_branch_id', $branchFilterId)
                ->orWhere('c.type', 'direct')
                ->orWhere('c.type', 'managers_group')
            ->groupEnd();
        }

        $row = $builder->orderBy('m.id', 'DESC')->limit(1)->get()->getRowArray();
        if (!$row) {
            return null;
        }

        $mType = (string) ($row['message_type'] ?? 'text');
        if ($mType === 'image') {
            $caption = trim((string) ($row['body'] ?? ''));
            $preview = $caption !== '' ? ('Photo: ' . mb_strimwidth($caption, 0, 80, '...')) : 'Sent a photo';
        } elseif ($mType === 'file') {
            $preview = 'Sent ' . mb_strimwidth((string) ($row['file_name'] ?: 'a file'), 0, 80, '...');
        } else {
            $preview = mb_strimwidth(trim((string) ($row['body'] ?? '')), 0, 120, '...') ?: 'New message';
        }

        $senderName = trim((string) ($row['sender_name'] ?? 'User')) ?: 'User';
        $convType = (string) ($row['conversation_type'] ?? 'direct');
        $convName = ($convType === 'direct')
            ? $senderName
            : (trim((string) ($row['conversation_name'] ?? '')) ?: 'Group Chat');

        return [
            'id'                => (int) $row['id'],
            'conversation_id'   => (int) $row['conversation_id'],
            'conversation_name' => $convName,
            'conversation_type' => $convType,
            'sender_id'         => (int) $row['sender_id'],
            'sender_name'       => $senderName,
            'preview'           => $preview,
            'created_at'        => formatChatApiTimestamp($row['created_at'] ?? null),
            'time'              => formatChatDisplayTime($row['created_at'] ?? null),
        ];
    }

    public function getConversationsForUser(
        int $userId,
        string $role,
        ?int $branchFilterId = null,
        string $tab = 'all',
        string $search = ''
    ): array {
        self::ensureTablesExist();
        helper('company');

        $builder = $this->db->table('conversation_members cm')
            ->select("c.*, cm.role AS my_role, cm.is_muted, cm.is_pinned, cm.last_read_message_id, cm.cleared_before_message_id,
                m.id AS last_msg_id, m.sender_id AS last_msg_sender_id, m.message_type AS last_msg_type,
                m.body AS last_msg_body, m.file_name AS last_msg_file_name, m.is_deleted AS last_msg_deleted,
                m.deleted_for_user_ids AS last_msg_deleted_for, m.created_at AS last_msg_created_at,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sui.firstname,''), ' ', COALESCE(sui.lastname,''))), ''), su.username, 'System') AS last_sender_name,
                b.name AS branch_name, d.department_name AS department_name", false)
            ->join('conversations c', 'c.id = cm.conversation_id', 'inner')
            ->join('messages m', 'm.id = c.last_message_id', 'left')
            ->join('users su', 'su.id = m.sender_id', 'left')
            ->join('user_info sui', 'sui.user_id = su.id', 'left')
            ->join('branches b', 'b.id = c.branch_id', 'left')
            ->join('department d', 'd.id = c.department_id', 'left')
            ->where('cm.employee_id', $userId)
            ->where('cm.left_at IS NULL', null, false);

        $this->applyTypeRoleFilter($builder, $role);

        $tab = strtolower(trim($tab));
        if ($tab === 'department') {
            $builder->whereIn('c.type', ['department_group', 'department_to_department']);
        } elseif ($tab === 'branch') {
            $builder->whereIn('c.type', ['branch_group', 'branch_to_branch', 'managers_group']);
        } elseif ($tab === 'direct') {
            $builder->where('c.type', 'direct');
        }

        $rows = $builder
            ->orderBy('cm.is_pinned', 'DESC')
            ->orderBy('COALESCE(c.last_message_at, c.created_at)', 'DESC', false)
            ->get()
            ->getResultArray();

        if (empty($rows)) {
            return [];
        }

        $convIds = array_map(static fn ($r) => (int) $r['id'], $rows);

        // Fetch unread counts per conversation in one query
        $unreadMap = [];
        $unreadRows = $this->db->table('conversation_members cm2')
            ->select('cm2.conversation_id, COUNT(msg.id) AS cnt', false)
            ->join('messages msg', 'msg.conversation_id = cm2.conversation_id AND msg.id > COALESCE(cm2.last_read_message_id, 0) AND msg.id > COALESCE(cm2.cleared_before_message_id, 0) AND msg.sender_id != ' . (int) $userId . ' AND msg.is_deleted = 0', 'inner')
            ->where('cm2.employee_id', $userId)
            ->whereIn('cm2.conversation_id', $convIds)
            ->where("(msg.deleted_for_user_ids IS NULL OR NOT JSON_CONTAINS(msg.deleted_for_user_ids, '" . (int) $userId . "'))", null, false)
            ->groupBy('cm2.conversation_id')
            ->get()
            ->getResultArray();
        foreach ($unreadRows as $ur) {
            $unreadMap[(int) $ur['conversation_id']] = (int) $ur['cnt'];
        }

        // Fetch active member counts per group
        $memberCountMap = [];
        $mcRows = $this->db->table('conversation_members')
            ->select('conversation_id, COUNT(*) AS cnt', false)
            ->whereIn('conversation_id', $convIds)
            ->where('left_at IS NULL', null, false)
            ->groupBy('conversation_id')
            ->get()
            ->getResultArray();
        foreach ($mcRows as $mc) {
            $memberCountMap[(int) $mc['conversation_id']] = (int) $mc['cnt'];
        }

        // Fetch peers for direct chats
        $directIds = array_values(array_map(
            static fn ($r) => (int) $r['id'],
            array_filter($rows, static fn ($r) => $r['type'] === 'direct')
        ));
        $directPeers = [];
        if (!empty($directIds)) {
            $peerRows = $this->db->table('conversation_members cm')
                ->select("cm.conversation_id, u.id AS peer_id, u.role AS peer_role, u.branch_id AS peer_branch_id,
                    u.chat_status, u.last_activity, ui.employee_id AS peer_emp_code, ui.profile_image,
                    ui.status AS emp_status,
                    COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username) AS peer_name,
                    COALESCE(b.name, '') AS peer_branch_name,
                    COALESCE(d.department_name, '') AS peer_dept_name", false)
                ->join('users u', 'u.id = cm.employee_id', 'inner')
                ->join('user_info ui', 'ui.user_id = u.id', 'left')
                ->join('branches b', 'b.id = u.branch_id', 'left')
                ->join('department d', 'd.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)', 'left')
                ->whereIn('cm.conversation_id', $directIds)
                ->where('cm.employee_id !=', $userId)
                ->get()
                ->getResultArray();

            foreach ($peerRows as $pr) {
                $directPeers[(int) $pr['conversation_id']] = $pr;
            }
        }

        $searchLower = mb_strtolower(trim($search));
        $result = [];
        $onlineCutoff = time() - 120;

        foreach ($rows as $row) {
            $cid = (int) $row['id'];
            $type = $row['type'];
            $peer = $directPeers[$cid] ?? null;

            // Global All Branches filter for Admin / HR
            if ($branchFilterId !== null && $branchFilterId > 0 && in_array($role, ['admin', 'hr'], true)) {
                if ($type === 'direct') {
                    $peerBranchId = (int) ($peer['peer_branch_id'] ?? 0);
                    if ($peerBranchId !== $branchFilterId) {
                        continue;
                    }
                } elseif ($type !== 'managers_group') {
                    $b1 = (int) ($row['branch_id'] ?? 0);
                    $b2 = (int) ($row['target_branch_id'] ?? 0);
                    if ($b1 !== $branchFilterId && $b2 !== $branchFilterId) {
                        continue;
                    }
                }
            }

            $displayName = $row['name'] ?: 'Conversation';
            $avatarUrl = '';
            $isOnline = false;
            $lastSeen = null;
            $subtitle = '';
            $peerId = null;

            if ($type === 'direct' && $peer) {
                $peerId = (int) $peer['peer_id'];
                $displayName = $peer['peer_name'];
                $avatarUrl = getUserProfileImage($peer['profile_image'] ?? null);
                $lastActTs = parseChatStorageTimestamp($peer['last_activity'] ?? null);
                $isOnline = ($peer['chat_status'] === 'online') && ($lastActTs >= $onlineCutoff);
                $lastSeen = formatChatApiTimestamp($peer['last_activity'] ?? null);
                $subtitleParts = array_filter([$peer['peer_emp_code'] ?: null, $peer['peer_dept_name'] ?: null, $peer['peer_branch_name'] ?: null]);
                $subtitle = implode(' • ', $subtitleParts);
            } elseif ($type === 'department_group') {
                $subtitle = ($memberCountMap[$cid] ?? 0) . ' members • Dept Group';
            } elseif ($type === 'branch_group') {
                $subtitle = ($memberCountMap[$cid] ?? 0) . ' members • Branch Group';
            } elseif ($type === 'department_to_department') {
                $subtitle = ($memberCountMap[$cid] ?? 0) . ' managers • Dept ↔ Dept';
            } elseif ($type === 'branch_to_branch') {
                $subtitle = ($memberCountMap[$cid] ?? 0) . ' managers • Branch ↔ Branch';
            } elseif ($type === 'managers_group') {
                $subtitle = ($memberCountMap[$cid] ?? 0) . ' managers • Branch Managers';
            }

            if ($searchLower !== '') {
                $hay = mb_strtolower($displayName . ' ' . $subtitle . ' ' . ($row['last_msg_body'] ?? ''));
                if (mb_strpos($hay, $searchLower) === false) {
                    continue;
                }
            }

            $lastPreview = $this->formatLastPreview($row, $userId);
            $lastTime = $row['last_msg_created_at'] ?: $row['last_message_at'] ?: $row['created_at'];

            $result[] = [
                'id'                   => $cid,
                'type'                 => $type,
                'name'                 => $displayName,
                'subtitle'             => $subtitle,
                'avatar_url'           => $avatarUrl,
                'peer_id'              => $peerId,
                'peer_role'            => $peer['peer_role'] ?? null,
                'branch_id'            => !empty($row['branch_id']) ? (int) $row['branch_id'] : null,
                'department_id'        => !empty($row['department_id']) ? (int) $row['department_id'] : null,
                'branch_name'          => $row['branch_name'] ?? null,
                'department_name'      => $row['department_name'] ?? null,
                'member_count'         => $memberCountMap[$cid] ?? 1,
                'my_role'              => $row['my_role'],
                'is_announcement_only' => (int) ($row['is_announcement_only'] ?? 0) === 1,
                'is_muted'             => (int) ($row['is_muted'] ?? 0) === 1,
                'is_pinned'            => (int) ($row['is_pinned'] ?? 0) === 1,
                'pinned_message_id'    => !empty($row['pinned_message_id']) ? (int) $row['pinned_message_id'] : null,
                'is_online'            => $isOnline,
                'last_seen'            => $lastSeen,
                'unread_count'         => $unreadMap[$cid] ?? 0,
                'last_message_id'      => !empty($row['last_msg_id']) ? (int) $row['last_msg_id'] : null,
                'last_message_preview' => $lastPreview,
                'last_message_time'    => formatChatApiTimestamp($lastTime),
                'last_message_at'      => formatChatApiTimestamp($lastTime),
            ];
        }

        return $result;
    }

    private function applyTypeRoleFilter($builder, string $role): void
    {
        if (!in_array($role, ['admin', 'hr', 'branch_admin', 'department_manager'], true)) {
            $builder->whereIn('c.type', ['direct', 'department_group', 'branch_group']);
        } elseif ($role === 'department_manager') {
            $builder->whereIn('c.type', ['direct', 'department_group', 'branch_group', 'department_to_department']);
        } elseif ($role === 'branch_admin') {
            $builder->whereIn('c.type', ['direct', 'department_group', 'branch_group', 'department_to_department', 'branch_to_branch', 'managers_group']);
        }
    }

    private function formatLastPreview(array $row, int $viewerId): string
    {
        if (empty($row['last_msg_id'])) {
            return 'No messages yet';
        }
        $clearedBefore = (int) ($row['cleared_before_message_id'] ?? 0);
        if ((int) $row['last_msg_id'] <= $clearedBefore) {
            return 'No messages yet';
        }
        if ((int) ($row['last_msg_deleted'] ?? 0) === 1) {
            return 'Message was deleted';
        }
        if (!empty($row['last_msg_deleted_for'])) {
            $delIds = json_decode((string) $row['last_msg_deleted_for'], true) ?: [];
            if (in_array($viewerId, array_map('intval', $delIds), true)) {
                return 'Message hidden';
            }
        }
        $mType = $row['last_msg_type'] ?? 'text';
        $prefix = '';
        if ($row['type'] !== 'direct' && $mType !== 'system') {
            $prefix = ((int) ($row['last_msg_sender_id'] ?? 0) === $viewerId)
                ? 'You: '
                : (trim((string) ($row['last_sender_name'] ?? '')) . ': ');
        }
        if ($mType === 'image') {
            $caption = trim((string) ($row['last_msg_body'] ?? ''));
            return $prefix . ($caption !== '' ? ('Photo: ' . mb_strimwidth($caption, 0, 45, '...')) : 'Photo');
        }
        if ($mType === 'file') {
            return $prefix . 'File: ' . mb_strimwidth((string) ($row['last_msg_file_name'] ?: 'Attachment'), 0, 45, '...');
        }
        return $prefix . mb_strimwidth((string) ($row['last_msg_body'] ?? ''), 0, 55, '...');
    }
}
