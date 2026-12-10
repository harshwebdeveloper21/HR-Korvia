<?php

namespace App\Models;

use CodeIgniter\Model;

class AtsInvitationModel extends Model
{
    protected $table         = 'ats_invitations';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'token',
        'candidate_name',
        'candidate_email',
        'contact_number',
        'branch_id',
        'department_id',
        'designation_id',
        'joining_date',
        'employment_type',
        'reporting_manager_id',
        'salary_ctc',
        'salary_group_id',
        'additional_notes',
        'editable_fields',
        'status',
        'expires_at',
        'created_by',
    ];
}
