<?php

namespace App\Models;

use CodeIgniter\Model;

class HolidayGroupModel extends Model
{
    protected $table            = 'holiday_groups';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';
    protected $allowedFields    = [
        'group_name',
        'description',
        'is_default',
        'status',
        'created_by',
    ];
}
