<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\ChatMessageModel;
use App\Models\ChatSettingModel;

class CleanupOldChatMessages extends BaseCommand
{
    protected $group       = 'Chat';
    protected $name        = 'chat:cleanup';
    protected $description = 'Delete chat messages older than configured auto_delete_days setting.';

    public function run(array $params)
    {
        $settings = (new ChatSettingModel())->getSettings();
        $days = $settings['auto_delete_days'] ?? null;

        if (empty($days) || $days <= 0) {
            CLI::write('Auto-delete is disabled (auto_delete_days is not set). Nothing deleted.', 'yellow');
            return;
        }

        $deleted = (new ChatMessageModel())->purgeOlderThanDays((int) $days);
        CLI::write("Purged {$deleted} chat message(s) older than {$days} day(s).", 'green');
    }
}
