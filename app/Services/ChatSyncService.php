<?php

namespace App\Services;

use App\Models\ConversationMemberModel;
use App\Models\ConversationModel;
use App\Models\ChatMessageModel;

class ChatSyncService
{
    protected $db;
    protected ConversationModel $convModel;
    protected ConversationMemberModel $memberModel;
    protected ChatMessageModel $msgModel;

    public function __construct()
    {
        $this->db          = \Config\Database::connect();
        $this->convModel   = new ConversationModel();
        $this->memberModel = new ConversationMemberModel();
        $this->msgModel    = new ChatMessageModel();
    }

    public static function isUserActive(?array $userRow, ?array $userInfoRow): bool
    {
        if (!$userRow || (int) ($userRow['is_deleted'] ?? 0) === 1) {
            return false;
        }
        $role = strtolower((string) ($userRow['role'] ?? ''));
        if ($role === 'candidate' || $role === '') {
            return false;
        }
        $status = strtolower(trim((string) ($userInfoRow['status'] ?? '')));
        if (in_array($status, ['inactive', 'resigned', 'fired', 'removed'], true)) {
            return false;
        }
        $lwd = trim((string) ($userInfoRow['last_working_day'] ?? ''));
        if ($lwd !== '' && $lwd !== '0000-00-00' && $lwd < date('Y-m-d')) {
            return false;
        }
        return true;
    }

    public function getDisplayNameForUser(int $userId): string
    {
        $row = $this->db->table('users u')
            ->select("COALESCE(NULLIF(TRIM(CONCAT(COALESCE(ui.firstname,''), ' ', COALESCE(ui.lastname,''))), ''), u.username, 'User') AS full_name", false)
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.id', $userId)
            ->get()
            ->getRowArray();

        return $row ? trim((string) $row['full_name']) : 'User';
    }

    public function createSystemMessage(int $conversationId, int $actorUserId, string $body): ?int
    {
        $now = date('Y-m-d H:i:s');
        $msgId = $this->msgModel->insert([
            'conversation_id' => $conversationId,
            'sender_id'       => $actorUserId > 0 ? $actorUserId : 1,
            'message_type'    => 'system',
            'body'            => $body,
            'created_at'      => $now,
        ]);

        if ($msgId) {
            $this->convModel->update($conversationId, [
                'last_message_id' => (int) $msgId,
                'last_message_at' => $now,
            ]);
            return (int) $msgId;
        }
        return null;
    }

    /**
     * Full synchronization of all Branch groups, Department groups, Branch Managers group, and active employees.
     */
    public function syncAll(bool $postSystemMessages = false): array
    {
        ConversationModel::ensureTablesExist();

        $branches = $this->db->table('branches')
            ->where('deleted_at IS NULL', null, false)
            ->where('status', 'active')
            ->get()
            ->getResultArray();

        $branchConvs = 0;
        foreach ($branches as $br) {
            if ($this->syncBranchGroup((int) $br['id'], $postSystemMessages)) {
                $branchConvs++;
            }
        }

        $depts = $this->db->table('department')->get()->getResultArray();
        $deptConvs = 0;
        foreach ($depts as $dept) {
            if ($this->syncDepartmentGroup((int) $dept['id'], $postSystemMessages)) {
                $deptConvs++;
            }
        }

        $managersConvId = $this->syncManagersGroup();

        // Ensure deactivated/deleted employees lose access immediately
        $allUsers = $this->db->table('users u')
            ->select('u.*, ui.status AS emp_status, ui.last_working_day, ui.department_id AS ui_dept_id')
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->get()
            ->getResultArray();

        $removedInactive = 0;
        foreach ($allUsers as $uRow) {
            $infoRow = [
                'status'           => $uRow['emp_status'] ?? null,
                'last_working_day' => $uRow['last_working_day'] ?? null,
                'department_id'    => $uRow['ui_dept_id'] ?? null,
            ];
            if (!self::isUserActive($uRow, $infoRow)) {
                $removedInactive += $this->deactivateUserMemberships((int) $uRow['id']);
            }
        }

        return [
            'branch_groups'     => $branchConvs,
            'department_groups' => $deptConvs,
            'managers_group_id' => $managersConvId,
            'inactive_pruned'   => $removedInactive,
        ];
    }

    public function syncBranchGroup(int $branchId, bool $postSystemMessages = true): ?int
    {
        ConversationModel::ensureTablesExist();
        $branch = $this->db->table('branches')
            ->where('id', $branchId)
            ->where('deleted_at IS NULL', null, false)
            ->get()
            ->getRowArray();

        if (!$branch || ($branch['status'] ?? 'active') !== 'active') {
            return null;
        }

        $pairKey = 'branch:' . $branchId;
        $convName = trim((string) $branch['name']) . ' – Branch';
        $conv = $this->convModel->where('pair_key', $pairKey)->first();

        if (!$conv) {
            $convId = (int) $this->convModel->insert([
                'type'       => 'branch_group',
                'name'       => $convName,
                'pair_key'   => $pairKey,
                'branch_id'  => $branchId,
                'created_by' => !empty($branch['manager_id']) ? (int) $branch['manager_id'] : 1,
            ]);
            if ($postSystemMessages && $convId) {
                $this->createSystemMessage($convId, 1, 'Branch group created for ' . $branch['name']);
            }
        } else {
            $convId = (int) $conv['id'];
            if ($conv['name'] !== $convName) {
                $this->convModel->update($convId, ['name' => $convName]);
            }
        }

        // Eligible users: active staff of this branch + global admins/HR
        $users = $this->getAllActiveUsersWithInfo();
        $expected = []; // [userId => role]
        $branchManagerId = !empty($branch['manager_id']) ? (int) $branch['manager_id'] : 0;

        foreach ($users as $u) {
            $uid = (int) $u['id'];
            $sysRole = strtolower((string) $u['role']);
            $uBranchId = (int) ($u['branch_id'] ?? 0);

            if ($sysRole === 'admin' || ($sysRole === 'hr' && ($uBranchId === 0 || $uBranchId === $branchId))) {
                $expected[$uid] = 'admin';
            } elseif ($uBranchId === $branchId) {
                $isMgr = ($sysRole === 'branch_admin' || ($branchManagerId > 0 && $uid === $branchManagerId));
                $expected[$uid] = $isMgr ? 'admin' : 'member';
            }
        }

        $this->reconcileGroupMembers($convId, $expected, 'branch', $postSystemMessages);
        return $convId;
    }

    public function syncDepartmentGroup(int $departmentId, bool $postSystemMessages = true): ?int
    {
        ConversationModel::ensureTablesExist();
        $dept = $this->db->table('department d')
            ->select('d.*, b.name AS branch_name')
            ->join('branches b', 'b.id = d.branch_id', 'left')
            ->where('d.id', $departmentId)
            ->get()
            ->getRowArray();

        if (!$dept) {
            return null;
        }

        $branchId = !empty($dept['branch_id']) ? (int) $dept['branch_id'] : null;
        $convName = !empty($dept['branch_name'])
            ? (trim((string) $dept['branch_name']) . ' – ' . trim((string) $dept['department_name']))
            : trim((string) $dept['department_name']);

        $pairKey = 'dept:' . $departmentId;
        $conv = $this->convModel->where('pair_key', $pairKey)->first();

        if (!$conv) {
            $convId = (int) $this->convModel->insert([
                'type'          => 'department_group',
                'name'          => $convName,
                'pair_key'      => $pairKey,
                'branch_id'     => $branchId,
                'department_id' => $departmentId,
                'created_by'    => !empty($dept['manager_id']) ? (int) $dept['manager_id'] : 1,
            ]);
            if ($postSystemMessages && $convId) {
                $this->createSystemMessage($convId, 1, 'Department group created for ' . $convName);
            }
        } else {
            $convId = (int) $conv['id'];
            if ($conv['name'] !== $convName || (int) ($conv['branch_id'] ?? 0) !== (int) ($branchId ?? 0)) {
                $this->convModel->update($convId, [
                    'name'      => $convName,
                    'branch_id' => $branchId,
                ]);
            }
        }

        $deptManagerId = !empty($dept['manager_id']) ? (int) $dept['manager_id'] : 0;
        $users = $this->getAllActiveUsersWithInfo();
        $expected = [];

        foreach ($users as $u) {
            $uid = (int) $u['id'];
            $sysRole = strtolower((string) $u['role']);
            $uBranchId = (int) ($u['branch_id'] ?? 0);
            $uDeptId = (int) ($u['effective_dept_id'] ?? 0);

            if ($sysRole === 'admin' || ($sysRole === 'hr' && ($uBranchId === 0 || ($branchId && $uBranchId === $branchId)))) {
                $expected[$uid] = 'admin';
            } elseif ($uDeptId === $departmentId || $uid === $deptManagerId) {
                if ($branchId && $uBranchId > 0 && $uBranchId !== $branchId && $uid !== $deptManagerId) {
                    continue;
                }
                $isMgr = ($uid === $deptManagerId || ($sysRole === 'department_manager' && $uDeptId === $departmentId));
                $expected[$uid] = $isMgr ? 'admin' : 'member';
            }
        }

        $this->reconcileGroupMembers($convId, $expected, 'department', $postSystemMessages);
        return $convId;
    }

    public function syncManagersGroup(): ?int
    {
        ConversationModel::ensureTablesExist();
        $pairKey = 'managers_group';
        $conv = $this->convModel->where('pair_key', $pairKey)->first();

        if (!$conv) {
            $convId = (int) $this->convModel->insert([
                'type'       => 'managers_group',
                'name'       => 'Branch Managers',
                'pair_key'   => $pairKey,
                'created_by' => 1,
            ]);
            if ($convId) {
                $this->createSystemMessage($convId, 1, 'Branch Managers group created');
            }
        } else {
            $convId = (int) $conv['id'];
        }

        $users = $this->getAllActiveUsersWithInfo();
        $expected = [];
        foreach ($users as $u) {
            $sysRole = strtolower((string) $u['role']);
            if (in_array($sysRole, ['admin', 'hr', 'branch_admin'], true)) {
                $expected[(int) $u['id']] = in_array($sysRole, ['admin', 'hr'], true) ? 'admin' : 'member';
            }
        }

        $this->reconcileGroupMembers($convId, $expected, 'managers group', false);
        return $convId;
    }

    /**
     * Synchronize one employee across branch/department/manager groups whenever they are added, moved, promoted, or deactivated.
     */
    public function syncEmployee(int $userId, bool $postSystemMessages = true): void
    {
        ConversationModel::ensureTablesExist();
        if ($userId <= 0) {
            return;
        }

        $userRow = $this->db->table('users')->where('id', $userId)->get()->getRowArray();
        $infoRow = $this->db->table('user_info')->where('user_id', $userId)->get()->getRowArray();

        if (!self::isUserActive($userRow, $infoRow)) {
            $this->deactivateUserMemberships($userId);
            return;
        }

        $branchId = !empty($userRow['branch_id']) ? (int) $userRow['branch_id'] : null;
        $deptId   = !empty($userRow['department_id']) ? (int) $userRow['department_id'] : (!empty($infoRow['department_id']) ? (int) $infoRow['department_id'] : null);

        if ($branchId) {
            $this->syncBranchGroup($branchId, $postSystemMessages);
        }
        if ($deptId) {
            $this->syncDepartmentGroup($deptId, $postSystemMessages);
        }

        // Remove from any old branch_group or department_group that no longer matches
        $role = strtolower((string) ($userRow['role'] ?? 'employee'));
        if (!in_array($role, ['admin', 'hr'], true)) {
            $memberships = $this->db->table('conversation_members cm')
                ->select('cm.id, c.id AS conv_id, c.type, c.branch_id, c.department_id')
                ->join('conversations c', 'c.id = cm.conversation_id', 'inner')
                ->where('cm.employee_id', $userId)
                ->where('cm.left_at IS NULL', null, false)
                ->whereIn('c.type', ['branch_group', 'department_group'])
                ->get()
                ->getResultArray();

            $now = date('Y-m-d H:i:s');
            $name = $this->getDisplayNameForUser($userId);

            foreach ($memberships as $m) {
                if ($m['type'] === 'branch_group' && (int) $m['branch_id'] !== (int) ($branchId ?? 0)) {
                    $this->memberModel->update((int) $m['id'], ['left_at' => $now]);
                    if ($postSystemMessages) {
                        $this->createSystemMessage((int) $m['conv_id'], $userId, $name . ' left the branch group');
                    }
                } elseif ($m['type'] === 'department_group' && (int) $m['department_id'] !== (int) ($deptId ?? 0)) {
                    $deptRow = $this->db->table('department')->select('manager_id')->where('id', (int) $m['department_id'])->get()->getRowArray();
                    if ((int) ($deptRow['manager_id'] ?? 0) !== $userId) {
                        $this->memberModel->update((int) $m['id'], ['left_at' => $now]);
                        if ($postSystemMessages) {
                            $this->createSystemMessage((int) $m['conv_id'], $userId, $name . ' left the department');
                        }
                    }
                }
            }
        }

        $this->syncManagersGroup();
    }

    public function deactivateUserMemberships(int $userId): int
    {
        $now = date('Y-m-d H:i:s');
        $activeGroups = $this->db->table('conversation_members cm')
            ->select('cm.id')
            ->join('conversations c', 'c.id = cm.conversation_id', 'inner')
            ->where('cm.employee_id', $userId)
            ->where('cm.left_at IS NULL', null, false)
            ->where('c.type !=', 'direct')
            ->get()
            ->getResultArray();

        if (empty($activeGroups)) {
            return 0;
        }
        $ids = array_map(static fn ($r) => (int) $r['id'], $activeGroups);
        $this->db->table('conversation_members')
            ->whereIn('id', $ids)
            ->update(['left_at' => $now]);

        // Also mark offline in users table
        $this->db->table('users')->where('id', $userId)->update(['chat_status' => 'offline']);
        return count($ids);
    }

    private function reconcileGroupMembers(int $convId, array $expected, string $label, bool $postSystemMessages): void
    {
        $existingRows = $this->memberModel->where('conversation_id', $convId)->findAll();
        $existingByUid = [];
        foreach ($existingRows as $er) {
            $existingByUid[(int) $er['employee_id']] = $er;
        }

        $now = date('Y-m-d H:i:s');

        // Remove unexpected active members
        foreach ($existingByUid as $uid => $er) {
            if (!isset($expected[$uid]) && empty($er['left_at'])) {
                $this->memberModel->update((int) $er['id'], ['left_at' => $now]);
                if ($postSystemMessages) {
                    $name = $this->getDisplayNameForUser($uid);
                    $this->createSystemMessage($convId, $uid, $name . ' left the ' . $label);
                }
            }
        }

        // Add or update expected members
        foreach ($expected as $uid => $targetRole) {
            $res = $this->memberModel->upsertActiveMember($convId, $uid, $targetRole);
            if ($postSystemMessages && ($res === 'joined' || $res === 'rejoined')) {
                // Skip noisy system message for default top-level global admin/hr accounts
                $u = $this->db->table('users')->select('role')->where('id', $uid)->get()->getRowArray();
                if ($u && !in_array(strtolower((string) $u['role']), ['admin', 'hr'], true)) {
                    $name = $this->getDisplayNameForUser($uid);
                    $this->createSystemMessage($convId, $uid, $name . ' joined the ' . $label);
                }
            }
        }
    }

    private function getAllActiveUsersWithInfo(): array
    {
        $rows = $this->db->table('users u')
            ->select("u.id, u.role, u.branch_id, COALESCE(NULLIF(u.department_id, 0), ui.department_id) AS effective_dept_id,
                u.is_deleted, ui.status AS emp_status, ui.last_working_day", false)
            ->join('user_info ui', 'ui.user_id = u.id', 'left')
            ->where('u.is_deleted', 0)
            ->get()
            ->getResultArray();

        $active = [];
        foreach ($rows as $r) {
            $info = [
                'status'           => $r['emp_status'] ?? null,
                'last_working_day' => $r['last_working_day'] ?? null,
            ];
            if (self::isUserActive($r, $info)) {
                $active[] = $r;
            }
        }
        return $active;
    }
}
