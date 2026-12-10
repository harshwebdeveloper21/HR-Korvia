<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table            = 'messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'conversation_id',
        'sender_id',
        'message_type',
        'body',
        'file_path',
        'file_name',
        'file_size',
        'file_mime',
        'reply_to_message_id',
        'is_edited',
        'edited_at',
        'is_deleted',
        'deleted_for_user_ids',
        'delivered_to_user_ids',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public const EDIT_WINDOW_SECONDS = 900; // 15 minutes

    public function getMessagesPaginated(
        int $conversationId,
        int $viewerId,
        string $viewerRole,
        string $viewerConvRole,
        string $convType,
        int $beforeId = 0,
        int $limit = 30,
        string $search = '',
        int $clearedBeforeId = 0
    ): array {
        $limit = max(1, min(100, $limit));

        $builder = $this->db->table('messages m')
            ->select("m.*,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sui.firstname,''), ' ', COALESCE(sui.lastname,''))), ''), su.username, 'User') AS sender_name,
                su.role AS sender_system_role,
                sui.profile_image AS sender_profile_image,
                sui.employee_id AS sender_emp_code,
                rm.id AS r_id, rm.sender_id AS r_sender_id, rm.message_type AS r_type,
                rm.body AS r_body, rm.file_name AS r_file_name, rm.is_deleted AS r_is_deleted,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(rui.firstname,''), ' ', COALESCE(rui.lastname,''))), ''), ru.username, 'User') AS r_sender_name", false)
            ->join('users su', 'su.id = m.sender_id', 'left')
            ->join('user_info sui', 'sui.user_id = su.id', 'left')
            ->join('messages rm', 'rm.id = m.reply_to_message_id', 'left')
            ->join('users ru', 'ru.id = rm.sender_id', 'left')
            ->join('user_info rui', 'rui.user_id = ru.id', 'left')
            ->where('m.conversation_id', $conversationId)
            ->where('m.id >', $clearedBeforeId)
            ->where("(m.deleted_for_user_ids IS NULL OR NOT JSON_CONTAINS(m.deleted_for_user_ids, '" . (int) $viewerId . "'))", null, false);

        if ($beforeId > 0) {
            $builder->where('m.id <', $beforeId);
        }
        $search = trim($search);
        if ($search !== '') {
            $builder->where('m.is_deleted', 0)
                ->groupStart()
                    ->like('m.body', $search)
                    ->orLike('m.file_name', $search)
                ->groupEnd();
        }

        $rows = $builder
            ->orderBy('m.id', 'DESC')
            ->limit($limit + 1)
            ->get()
            ->getResultArray();

        $hasMore = count($rows) > $limit;
        if ($hasMore) {
            array_pop($rows);
        }

        $rows = array_reverse($rows);
        $formatted = $this->hydrateMessages($rows, $conversationId, $viewerId, $viewerRole, $viewerConvRole, $convType);

        return [
            'messages' => $formatted,
            'has_more' => $hasMore,
        ];
    }

    public function getSingleFormatted(
        int $messageId,
        int $viewerId,
        string $viewerRole,
        string $viewerConvRole,
        string $convType
    ): ?array {
        $row = $this->db->table('messages m')
            ->select("m.*,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sui.firstname,''), ' ', COALESCE(sui.lastname,''))), ''), su.username, 'User') AS sender_name,
                su.role AS sender_system_role,
                sui.profile_image AS sender_profile_image,
                sui.employee_id AS sender_emp_code,
                rm.id AS r_id, rm.sender_id AS r_sender_id, rm.message_type AS r_type,
                rm.body AS r_body, rm.file_name AS r_file_name, rm.is_deleted AS r_is_deleted,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(rui.firstname,''), ' ', COALESCE(rui.lastname,''))), ''), ru.username, 'User') AS r_sender_name", false)
            ->join('users su', 'su.id = m.sender_id', 'left')
            ->join('user_info sui', 'sui.user_id = su.id', 'left')
            ->join('messages rm', 'rm.id = m.reply_to_message_id', 'left')
            ->join('users ru', 'ru.id = rm.sender_id', 'left')
            ->join('user_info rui', 'rui.user_id = ru.id', 'left')
            ->where('m.id', $messageId)
            ->get()
            ->getRowArray();

        if (!$row) {
            return null;
        }

        $items = $this->hydrateMessages([$row], (int) $row['conversation_id'], $viewerId, $viewerRole, $viewerConvRole, $convType);
        return $items[0] ?? null;
    }

    private function hydrateMessages(
        array $rows,
        int $conversationId,
        int $viewerId,
        string $viewerRole,
        string $viewerConvRole,
        string $convType
    ): array {
        if (empty($rows)) {
            return [];
        }
        helper('company');

        $msgIds = array_map(static fn ($r) => (int) $r['id'], $rows);
        $activeMembersCount = max(1, $this->db->table('conversation_members')
            ->where('conversation_id', $conversationId)
            ->where('left_at IS NULL', null, false)
            ->countAllResults() - 1);

        $readsMap = [];
        $readRows = $this->db->table('message_reads mr')
            ->select('mr.message_id, COUNT(DISTINCT mr.employee_id) AS cnt', false)
            ->join('messages m2', 'm2.id = mr.message_id', 'inner')
            ->whereIn('mr.message_id', $msgIds)
            ->where('mr.employee_id != m2.sender_id', null, false)
            ->groupBy('mr.message_id')
            ->get()
            ->getResultArray();
        foreach ($readRows as $rr) {
            $readsMap[(int) $rr['message_id']] = (int) $rr['cnt'];
        }

        // For direct chats, also check peer's last_read_message_id as fallback read indicator
        $directPeerLastReadId = 0;
        if ($convType === 'direct') {
            $peerReadRow = $this->db->table('conversation_members')
                ->selectMax('last_read_message_id')
                ->where('conversation_id', $conversationId)
                ->where('employee_id !=', $viewerId)
                ->where('left_at IS NULL', null, false)
                ->get()
                ->getRowArray();
            $directPeerLastReadId = (int) ($peerReadRow['last_read_message_id'] ?? 0);
        }

        $now = time();
        $isGlobalAdmin = in_array($viewerRole, ['admin', 'hr'], true);
        $isGroupAdmin = ($viewerConvRole === 'admin' || $isGlobalAdmin);

        $out = [];
        foreach ($rows as $row) {
            $mid = (int) $row['id'];
            $senderId = (int) $row['sender_id'];
            $isOwn = ($senderId === $viewerId);
            $isDeleted = (int) ($row['is_deleted'] ?? 0) === 1;
            $createdTs = parseChatStorageTimestamp($row['created_at'] ?? null) ?: $now;
            $within15Min = (($now - $createdTs) <= self::EDIT_WINDOW_SECONDS);

            $readCount = $readsMap[$mid] ?? 0;
            if ($convType === 'direct' && $isOwn && $readCount === 0 && $directPeerLastReadId >= $mid) {
                $readCount = 1;
            }
            $deliveredArr = !empty($row['delivered_to_user_ids']) ? (json_decode((string) $row['delivered_to_user_ids'], true) ?: []) : [];
            $deliveredOthers = array_filter(array_map('intval', $deliveredArr), static fn ($uid) => $uid !== $senderId);

            $tickStatus = 'sent';
            if ($readCount > 0) {
                $tickStatus = ($convType === 'direct' || $readCount >= $activeMembersCount) ? 'read' : 'delivered';
            } elseif (!empty($deliveredOthers)) {
                $tickStatus = 'delivered';
            }

            $reply = null;
            if (!empty($row['r_id'])) {
                $rDeleted = (int) ($row['r_is_deleted'] ?? 0) === 1;
                $replyText = $rDeleted ? 'Message was deleted' : ($row['r_body'] ?: (($row['r_type'] === 'image') ? 'Photo' : ($row['r_file_name'] ?: 'Attachment')));
                $reply = [
                    'id'          => (int) $row['r_id'],
                    'sender_name' => $row['r_sender_name'] ?? 'User',
                    'type'        => $row['r_type'] ?? 'text',
                    'body'        => mb_strimwidth((string) $replyText, 0, 120, '...'),
                    'is_deleted'  => $rDeleted,
                ];
            }

            $fileUrl = !empty($row['file_path']) ? base_url('api/chat/attachments/' . $mid) : null;

            $out[] = [
                'id'                  => $mid,
                'conversation_id'     => (int) $row['conversation_id'],
                'sender_id'           => $senderId,
                'sender_name'         => $row['sender_name'] ?? 'User',
                'sender_emp_code'     => $row['sender_emp_code'] ?? null,
                'sender_avatar'       => getUserProfileImage($row['sender_profile_image'] ?? null),
                'is_own'              => $isOwn,
                'message_type'        => $row['message_type'],
                'body'                => $isDeleted ? 'This message was deleted' : ($row['body'] ?? ''),
                'file_url'            => $isDeleted ? null : $fileUrl,
                'file_name'           => $isDeleted ? null : ($row['file_name'] ?? null),
                'file_size'           => $isDeleted ? null : (!empty($row['file_size']) ? (int) $row['file_size'] : null),
                'file_mime'           => $isDeleted ? null : ($row['file_mime'] ?? null),
                'reply_to'            => $reply,
                'is_edited'           => (int) ($row['is_edited'] ?? 0) === 1,
                'edited_at'           => !empty($row['edited_at']) ? formatChatApiTimestamp($row['edited_at']) : null,
                'is_deleted'          => $isDeleted,
                'tick_status'         => $tickStatus,
                'read_count'          => $readCount,
                'can_edit'            => !$isDeleted && $isOwn && $row['message_type'] === 'text' && $within15Min,
                'can_delete_everyone' => !$isDeleted && $row['message_type'] !== 'system' && (($isOwn && $within15Min) || ($convType !== 'direct' && $isGroupAdmin)),
                'created_at'          => formatChatApiTimestamp($row['created_at'] ?? null),
            ];
        }

        return $out;
    }

    public function markDeliveredForUsers(array $messageIds, int $receiverId): void
    {
        if (empty($messageIds) || $receiverId <= 0) {
            return;
        }
        $rows = $this->db->table('messages')
            ->select('id, sender_id, delivered_to_user_ids')
            ->whereIn('id', $messageIds)
            ->get()
            ->getResultArray();

        foreach ($rows as $r) {
            if ((int) $r['sender_id'] === $receiverId) {
                continue;
            }
            $arr = !empty($r['delivered_to_user_ids']) ? (json_decode((string) $r['delivered_to_user_ids'], true) ?: []) : [];
            $arr = array_map('intval', $arr);
            if (!in_array($receiverId, $arr, true)) {
                $arr[] = $receiverId;
                $this->db->table('messages')->where('id', (int) $r['id'])->update([
                    'delivered_to_user_ids' => json_encode(array_values($arr)),
                ]);
            }
        }
    }

    /**
     * Mark all unread incoming messages across active conversations as delivered to this online/polling user.
     */
    public function markPendingIncomingDeliveredForUser(int $userId): void
    {
        if ($userId <= 0) {
            return;
        }
        $rows = $this->db->table('conversation_members cm')
            ->select('m.id', false)
            ->join('messages m', 'm.conversation_id = cm.conversation_id AND m.id > COALESCE(cm.last_read_message_id, 0) AND m.sender_id != ' . (int) $userId . " AND m.is_deleted = 0 AND m.message_type != 'system'", 'inner')
            ->where('cm.employee_id', $userId)
            ->where('cm.left_at IS NULL', null, false)
            ->orderBy('m.id', 'DESC')
            ->limit(50)
            ->get()
            ->getResultArray();

        if (!empty($rows)) {
            $this->markDeliveredForUsers(array_map(static fn ($r) => (int) $r['id'], $rows), $userId);
        }
    }

    /**
     * Fetch updated tick states and edits/deletes for recent messages in an active conversation (used by Sync Mode).
     */
    public function getSyncUpdatesForConversation(
        int $conversationId,
        int $viewerId,
        string $viewerRole,
        string $viewerConvRole,
        string $convType,
        int $upToId,
        int $clearedBeforeId = 0,
        int $limit = 40
    ): array {
        if ($conversationId <= 0 || $upToId <= 0) {
            return [];
        }
        $rows = $this->db->table('messages m')
            ->select("m.*,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(sui.firstname,''), ' ', COALESCE(sui.lastname,''))), ''), su.username, 'User') AS sender_name,
                su.role AS sender_system_role,
                sui.profile_image AS sender_profile_image,
                sui.employee_id AS sender_emp_code", false)
            ->join('users su', 'su.id = m.sender_id', 'left')
            ->join('user_info sui', 'sui.user_id = su.id', 'left')
            ->where('m.conversation_id', $conversationId)
            ->where('m.id <=', $upToId)
            ->where('m.id >', $clearedBeforeId)
            ->where("(m.deleted_for_user_ids IS NULL OR NOT JSON_CONTAINS(m.deleted_for_user_ids, '" . (int) $viewerId . "'))", null, false)
            ->orderBy('m.id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();

        if (empty($rows)) {
            return [];
        }

        $hydrated = $this->hydrateMessages(array_reverse($rows), $conversationId, $viewerId, $viewerRole, $viewerConvRole, $convType);
        $updates = [];
        foreach ($hydrated as $msg) {
            $updates[] = [
                'id'                  => $msg['id'],
                'tick_status'         => $msg['tick_status'],
                'read_count'          => $msg['read_count'],
                'body'                => $msg['body'],
                'file_url'            => $msg['file_url'],
                'is_edited'           => $msg['is_edited'],
                'edited_at'           => $msg['edited_at'],
                'is_deleted'          => $msg['is_deleted'],
                'can_edit'            => $msg['can_edit'],
                'can_delete_everyone' => $msg['can_delete_everyone'],
            ];
        }
        return $updates;
    }

    public function purgeOlderThanDays(int $days): int
    {
        if ($days <= 0) {
            return 0;
        }
        $cutoff = date('Y-m-d H:i:s', strtotime('-' . $days . ' days'));
        $expired = $this->db->table('messages')
            ->select('id, file_path')
            ->where('created_at <', $cutoff)
            ->get()
            ->getResultArray();

        if (empty($expired)) {
            return 0;
        }

        $ids = [];
        foreach ($expired as $row) {
            $ids[] = (int) $row['id'];
            if (!empty($row['file_path'])) {
                $abs = WRITEPATH . ltrim((string) $row['file_path'], '/\\');
                if (is_file($abs)) {
                    @unlink($abs);
                }
            }
        }

        $this->db->table('message_reads')->whereIn('message_id', $ids)->delete();
        $this->db->table('messages')->whereIn('id', $ids)->delete();

        // Sync conversation last_message_id pointers after purge
        $this->db->query("
            UPDATE conversations c
            LEFT JOIN (
                SELECT conversation_id, MAX(id) AS max_id
                FROM messages
                GROUP BY conversation_id
            ) m ON m.conversation_id = c.id
            LEFT JOIN messages lm ON lm.id = m.max_id
            SET c.last_message_id = m.max_id,
                c.last_message_at = lm.created_at
            WHERE c.last_message_id IS NOT NULL AND c.last_message_id NOT IN (SELECT id FROM messages)
        ");

        return count($ids);
    }
}
