<?php

namespace App\Models;

use CodeIgniter\Model;

class B2bClientModel extends Model
{
    protected $table          = 'b2b_clients';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    protected $allowedFields = [
        'client_code',
        'client_name',
        'company_name',
        'contact_person_name',
        'mobile_number',
        'email_address',
        'client_address',
        'city',
        'state',
        'country',
        'product_name',
        'product_category',
        'product_description',
        'additional_notes',
        'status',
        'created_by',
        'department_id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Ensure b2b_clients table exists even before manual migration runs.
     */
    public static function ensureTableExists(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $db = \Config\Database::connect();
            if ($db->tableExists('b2b_clients')) {
                if (!$db->fieldExists('department_id', 'b2b_clients')) {
                    $forge = \Config\Database::forge();
                    $forge->addColumn('b2b_clients', [
                        'department_id' => [
                            'type'       => 'INT',
                            'constraint' => 11,
                            'unsigned'   => true,
                            'null'       => true,
                            'after'      => 'created_by',
                        ],
                    ]);
                }
                return;
            }

            $forge = \Config\Database::forge();
            $forge->addField([
                'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'client_code'         => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
                'client_name'         => ['type' => 'VARCHAR', 'constraint' => 255],
                'company_name'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'contact_person_name' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'mobile_number'       => ['type' => 'VARCHAR', 'constraint' => 50],
                'email_address'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'client_address'      => ['type' => 'TEXT', 'null' => true],
                'city'                => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'state'               => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                'country'             => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true, 'default' => 'India'],
                'product_name'        => ['type' => 'VARCHAR', 'constraint' => 255],
                'product_category'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                'product_description' => ['type' => 'TEXT', 'null' => true],
                'additional_notes'    => ['type' => 'TEXT', 'null' => true],
                'status'              => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
                'created_by'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'department_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'          => ['type' => 'DATETIME', 'null' => true],
                'updated_at'          => ['type' => 'DATETIME', 'null' => true],
                'deleted_at'          => ['type' => 'DATETIME', 'null' => true],
            ]);
            $forge->addKey('id', true);
            $forge->addKey('client_code');
            $forge->addKey('client_name');
            $forge->addKey('company_name');
            $forge->addKey('product_category');
            $forge->addKey('city');
            $forge->addKey('status');
            $forge->addKey('department_id');
            $forge->createTable('b2b_clients', true);
        } catch (\Throwable $e) {
            log_message('error', 'Failed to ensure b2b_clients table: ' . $e->getMessage());
        }
    }

    /**
     * Generate the next unique client code (e.g. CL-0001).
     */
    public function generateNextCode(): string
    {
        $row = $this->withDeleted()->orderBy('id', 'DESC')->first();
        $nextNum = $row ? ((int) $row['id'] + 1) : 1;
        return 'CL-' . str_pad((string) $nextNum, 4, '0', STR_PAD_LEFT);
    }
}
