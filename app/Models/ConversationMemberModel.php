<?php

namespace App\Models;

use CodeIgniter\Model;

class ConversationMemberModel extends Model
{
    protected $table            = 'conversation_members';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'conversation_id',
        'employee_id',
        'role',
        'joined_at',
        'last_read_message_id',
        'is_muted',
        'is_pinned',
        'cleared_before_message_id',
        'left_at',
        'created_at',
        'updated_at',
    ];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function getActiveMembership(int $conversationId, int $employeeId): ?array
    {
        return $this->where('conversation_id', $conversationId)
            ->where('employee_id', $employeeId)
            ->where('left_at IS NULL', null, false)
            ->first();
    }

    public function getActiveMemberIds(int $conversationId): array
    {
        $rows = $this->db->table('conversation_members cm')
            ->select('cm.employee_id')
            ->join('users u', 'u.id = cm.employee_id', 'inner')
            ->where('cm.conversation_id', $conversationId)
            ->where('cm.left_at IS NULL', null, false)
            ->where('u.is_deleted', 0)
            ->get()
            ->getResultArray();

        return array_map(static fn ($r) => (int) $r['employee_id'], $rows);
    }

    public function getActiveMembersWithProfiles(int $conversationId): array
    {
        helper('company');
        $rows = $this->db->table('conversation_members cm')
            ->select("cm.employee_id, cm.role AS group_role, cm.joined_at, cm.is_muted,
                u.role AS system_role, u.chat_status, u.last_activity,
                ui.employee_id AS emp_code, ui.profile_image,
                COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username) AS full_name,
                COALESCE(b.name, '') AS branch_name,
                COALESCE(d.department_name, '') AS department_name", false)
            ->join('users u', 'u.id = cm.employee_id', 'inner')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->join('branches b', 'b.id = u.branch_id', 'left')
            ->join('department d', 'd.id = COALESCE(NULLIF(u.department_id, 0), ui.department_id)', 'left')
            ->where('cm.conversation_id', $conversationId)
            ->where('cm.left_at IS NULL', null, false)
            ->where('u.is_deleted', 0)
            ->orderBy("CASE WHEN cm.role = 'admin' THEN 0 ELSE 1 END", 'ASC', false)
            ->orderBy('full_name', 'ASC')
            ->get()
            ->getResultArray();

        $cutoff = time() - 120;
        foreach ($rows as &$r) {
            $r['employee_id'] = (int) $r['employee_id'];
            $r['emp_code']    = !empty($r['emp_code']) ? $r['emp_code'] : ('K-' . sprintf('%04d', $r['employee_id']));
            $r['avatar_url']  = getUserProfileImage($r['profile_image'] ?? null);
            $lastTs           = parseChatStorageTimestamp($r['last_activity'] ?? null);
            $r['is_online']   = ($r['chat_status'] === 'online') && ($lastTs >= $cutoff);
            $r['joined_at']   = formatChatApiTimestamp($r['joined_at'] ?? null);
            $r['last_activity'] = formatChatApiTimestamp($r['last_activity'] ?? null);
        }
        unset($r);

        return $rows;
    }

    public function upsertActiveMember(int $conversationId, int $employeeId, string $role = 'member'): string
    {
        $existing = $this->where('conversation_id', $conversationId)
            ->where('employee_id', $employeeId)
            ->first();

        $now = date('Y-m-d H:i:s');
        if ($existing) {
            $wasInactive = !empty($existing['left_at']);
            $roleChanged = ($existing['role'] !== $role);
            if ($wasInactive || $roleChanged) {
                $this->update($existing['id'], [
                    'role'      => $role,
                    'left_at'   => null,
                    'joined_at' => $wasInactive ? $now : $existing['joined_at'],
                ]);
            }
            return $wasInactive ? 'rejoined' : ($roleChanged ? 'role_updated' : 'unchanged');
        }

        $this->insert([
            'conversation_id' => $conversationId,
            'employee_id'     => $employeeId,
            'role'            => $role,
            'joined_at'       => $now,
        ]);
        return 'joined';
    }
}
