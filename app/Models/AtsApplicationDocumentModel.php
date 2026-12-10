<?php

namespace App\Models;

use CodeIgniter\Model;

class AtsApplicationDocumentModel extends Model
{
    protected $table         = 'ats_application_documents';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'application_id',
        'document_type',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
        'created_at',
    ];
}
