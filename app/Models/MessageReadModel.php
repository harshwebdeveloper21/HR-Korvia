<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageReadModel extends Model
{
    protected $table            = 'message_reads';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['message_id', 'employee_id', 'read_at'];
    protected $useTimestamps    = false;

    public function markConversationRead(int $conversationId, int $employeeId, int $upToMessageId = 0): array
    {
        $maxRow = $this->db->table('messages')
            ->selectMax('id')
            ->where('conversation_id', $conversationId)
            ->get()
            ->getRowArray();
        $latestId = (int) ($maxRow['id'] ?? 0);
        if ($upToMessageId <= 0 || $upToMessageId > $latestId) {
            $upToMessageId = $latestId;
        }

        $memberModel = new ConversationMemberModel();
        $member = $memberModel->getActiveMembership($conversationId, $employeeId);
        if (!$member) {
            return ['last_read_message_id' => 0, 'newly_read_ids' => []];
        }

        $prevRead = (int) ($member['last_read_message_id'] ?? 0);
        $targetRead = max($prevRead, $upToMessageId);

        if ($targetRead > $prevRead) {
            $memberModel->update($member['id'], ['last_read_message_id' => $targetRead]);
        }

        // Insert read receipt rows for unread messages not sent by viewer
        $unreadMsgs = $this->db->table('messages m')
            ->select('m.id')
            ->where('m.conversation_id', $conversationId)
            ->where('m.id <=', $targetRead)
            ->where('m.id >', max(0, $prevRead - 30))
            ->where('m.sender_id !=', $employeeId)
            ->where('m.message_type !=', 'system')
            ->get()
            ->getResultArray();

        $newlyRead = [];
        $now = date('Y-m-d H:i:s');
        if (!empty($unreadMsgs)) {
            $ids = array_map(static fn ($r) => (int) $r['id'], $unreadMsgs);
            $existing = $this->db->table('message_reads')
                ->select('message_id')
                ->where('employee_id', $employeeId)
                ->whereIn('message_id', $ids)
                ->get()
                ->getResultArray();
            $existingSet = array_flip(array_map(static fn ($r) => (int) $r['message_id'], $existing));

            $batch = [];
            foreach ($ids as $mid) {
                if (!isset($existingSet[$mid])) {
                    $batch[] = [
                        'message_id'  => $mid,
                        'employee_id' => $employeeId,
                        'read_at'     => $now,
                    ];
                    $newlyRead[] = $mid;
                }
            }
            if (!empty($batch)) {
                $this->db->table('message_reads')->insertBatch($batch);
            }
        }

        return [
            'last_read_message_id' => $targetRead,
            'newly_read_ids'       => $newlyRead,
        ];
    }

    public function getReadByUsers(int $messageId): array
    {
        helper('company');
        $rows = $this->db->table('message_reads mr')
            ->select("mr.employee_id, mr.read_at, ui.employee_id AS emp_code, ui.profile_image,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username) AS full_name", false)
            ->join('users u', 'u.id = mr.employee_id', 'inner')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('mr.message_id', $messageId)
            ->orderBy('mr.read_at', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($rows as &$r) {
            $r['employee_id'] = (int) $r['employee_id'];
            $r['avatar_url']  = getUserProfileImage($r['profile_image'] ?? null);
            $r['read_at']     = formatChatApiTimestamp($r['read_at'] ?? null);
        }
        unset($r);
        return $rows;
    }
}
