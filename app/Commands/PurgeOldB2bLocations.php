<?php

namespace App\Commands;

use App\Models\B2bLocationLogModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class PurgeOldB2bLocations extends BaseCommand
{
    protected $group       = 'B2B';
    protected $name        = 'b2b:purge-locations';
    protected $description = 'Automatically delete B2B employee GPS location logs older than 90 days.';

    public function run(array $params)
    {
        $deleted = B2bLocationLogModel::purgeExpiredLogs(true);
        CLI::write("Purged {$deleted} B2B location log record(s) older than " . B2bLocationLogModel::RETENTION_DAYS . ' days.', 'green');
    }
}
