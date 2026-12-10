<?php

namespace App\Models;

use CodeIgniter\Model;

class AtsApplicationModel extends Model
{
    protected $table         = 'ats_applications';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'invitation_id',
        'personal_info',
        'address_info',
        'identity_info',
        'employment_info',
        'bank_info',
        'emergency_info',
        'education_info',
        'previous_employment',
        'other_info',
        'declaration_info',
        'is_draft',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'internal_remarks',
        'rejection_reason',
        'created_employee_id',
    ];
}
