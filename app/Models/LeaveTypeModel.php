<?php

namespace App\Models;

use CodeIgniter\Model;

class LeaveTypeModel extends Model
{
    protected $table = 'leave_type';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'leave_type', 'short_name', 'number_of_leaves', 'allow_half_day', 'requires_approval',
        'attachment_required', 'apply_on_holiday', 'applicable_to', 'description', 'is_active', 'created_by',
    ];
    protected $useTimestamps = true;
}
