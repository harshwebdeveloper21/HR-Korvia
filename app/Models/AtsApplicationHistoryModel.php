<?php

namespace App\Models;

use CodeIgniter\Model;

class AtsApplicationHistoryModel extends Model
{
    protected $table         = 'ats_application_history';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'invitation_id',
        'application_id',
        'action',
        'old_status',
        'new_status',
        'remarks',
        'performed_by',
        'created_at',
    ];
}
