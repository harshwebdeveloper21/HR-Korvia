<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Services\ChatSyncService;

class SyncChatGroups extends BaseCommand
{
    protected $group       = 'Chat';
    protected $name        = 'chat:sync';
    protected $description = 'Create and synchronize branch, department, and managers group chats for all existing active staff.';

    public function run(array $params)
    {
        $withSystem = in_array('--messages', $params, true);
        $sync = new ChatSyncService();
        $result = $sync->syncAll($withSystem);

        CLI::write('Chat group sync completed successfully:', 'green');
        CLI::write('  Branch groups synced:     ' . ($result['branch_groups'] ?? 0));
        CLI::write('  Department groups synced: ' . ($result['department_groups'] ?? 0));
        CLI::write('  Branch Managers group ID: ' . ($result['managers_group_id'] ?? 'none'));
        CLI::write('  Inactive memberships cut: ' . ($result['inactive_pruned'] ?? 0));
    }
}
