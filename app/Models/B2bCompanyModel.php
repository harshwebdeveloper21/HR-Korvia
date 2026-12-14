<?php

namespace App\Models;

use CodeIgniter\Model;

class B2bCompanyModel extends Model
{
    protected $table          = 'b2b_companies';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useTimestamps  = true;
    protected $useSoftDeletes = true;
    protected $deletedField   = 'deleted_at';

    protected $allowedFields = [
        'company_code',
        'company_name',
        'contact_person',
        'email',
        'phone',
        'industry',
        'gst_number',
        'city',
        'state',
        'address',
        'website',
        'notes',
        'status',
        'created_by',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * Ensure B2B tables and default role permissions exist even before manual migration runs.
     */
    public static function ensureTablesExist(): void
    {
        static $checked = false;
        if ($checked) {
            return;
        }
        $checked = true;

        try {
            $db    = \Config\Database::connect();
            $forge = \Config\Database::forge();

            if (!$db->tableExists('b2b_companies')) {
                $forge->addField([
                    'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                    'company_code'   => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
                    'company_name'   => ['type' => 'VARCHAR', 'constraint' => 255],
                    'contact_person' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                    'email'          => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                    'phone'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
                    'industry'       => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                    'gst_number'     => ['type' => 'VARCHAR', 'constraint' => 60, 'null' => true],
                    'city'           => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                    'state'          => ['type' => 'VARCHAR', 'constraint' => 120, 'null' => true],
                    'address'        => ['type' => 'TEXT', 'null' => true],
                    'website'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                    'notes'          => ['type' => 'TEXT', 'null' => true],
                    'status'         => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
                    'created_by'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'created_at'     => ['type' => 'DATETIME', 'null' => true],
                    'updated_at'     => ['type' => 'DATETIME', 'null' => true],
                    'deleted_at'     => ['type' => 'DATETIME', 'null' => true],
                ]);
                $forge->addKey('id', true);
                $forge->addKey('company_code');
                $forge->addKey('status');
                $forge->createTable('b2b_companies', true);
            }

            if (!$db->tableExists('b2b_employees')) {
                $forge->addField([
                    'id'               => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                    'employee_code'    => ['type' => 'VARCHAR', 'constraint' => 50],
                    'b2b_company_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'branch_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'first_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
                    'last_name'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
                    'email'            => ['type' => 'VARCHAR', 'constraint' => 255],
                    'mobile'           => ['type' => 'VARCHAR', 'constraint' => 50],
                    'designation_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'department_id'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'joining_date'     => ['type' => 'DATE', 'null' => true],
                    'salary'           => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                    'basic_salary'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                    'hra'              => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                    'other_allowances' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
                    'salary_notes'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                    'work_location'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                    'gender'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
                    'address'          => ['type' => 'TEXT', 'null' => true],
                    'status'           => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
                    'status_reason'    => ['type' => 'TEXT', 'null' => true],
                    'user_id'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'created_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'updated_by'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'created_at'       => ['type' => 'DATETIME', 'null' => true],
                    'updated_at'       => ['type' => 'DATETIME', 'null' => true],
                    'deleted_at'       => ['type' => 'DATETIME', 'null' => true],
                ]);
                $forge->addKey('id', true);
                $forge->addKey('employee_code');
                $forge->addKey('b2b_company_id');
                $forge->addKey('branch_id');
                $forge->addKey('user_id');
                $forge->addKey('department_id');
                $forge->addKey('designation_id');
                $forge->addKey('status');
                $forge->createTable('b2b_employees', true);
            } else {
                if (!$db->fieldExists('branch_id', 'b2b_employees')) {
                    $forge->addColumn('b2b_employees', [
                        'branch_id' => [
                            'type'       => 'INT',
                            'constraint' => 11,
                            'unsigned'   => true,
                            'null'       => true,
                            'after'      => 'b2b_company_id',
                        ],
                    ]);
                    try {
                        $db->query('ALTER TABLE `b2b_employees` ADD INDEX `idx_b2b_employees_branch_id` (`branch_id`)');
                    } catch (\Throwable $idxErr) {
                        // Index may already exist
                    }
                    $forge->modifyColumn('b2b_employees', [
                        'b2b_company_id' => [
                            'type'       => 'INT',
                            'constraint' => 11,
                            'unsigned'   => true,
                            'null'       => true,
                            'default'    => null,
                        ],
                    ]);
                }
                if (!$db->fieldExists('user_id', 'b2b_employees')) {
                    $forge->addColumn('b2b_employees', [
                        'user_id' => [
                            'type'       => 'INT',
                            'constraint' => 11,
                            'unsigned'   => true,
                            'null'       => true,
                            'after'      => 'branch_id',
                        ],
                    ]);
                    try {
                        $db->query('ALTER TABLE `b2b_employees` ADD INDEX `idx_b2b_employees_user_id` (`user_id`)');
                    } catch (\Throwable $idxErr) {
                        // Index may already exist
                    }
                }
            }

            if (!$db->tableExists('b2b_attendance')) {
                $forge->addField([
                    'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                    'employee_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                    'branch_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                    'date'                => ['type' => 'DATE'],
                    'check_in_time'       => ['type' => 'DATETIME', 'null' => true],
                    'check_in_lat'        => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
                    'check_in_lng'        => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
                    'check_in_address'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                    'check_out_time'      => ['type' => 'DATETIME', 'null' => true],
                    'check_out_lat'       => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
                    'check_out_lng'       => ['type' => 'DECIMAL', 'constraint' => '10,7', 'null' => true],
                    'check_out_address'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                    'consent_given'       => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                    'consent_at'          => ['type' => 'DATETIME', 'null' => true],
                    'location_permission' => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'granted'],
                    'total_distance_km'   => ['type' => 'DECIMAL', 'constraint' => '10,2', 'default' => 0.00],
                    'travel_minutes'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                    'stop_minutes'        => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                    'stop_count'          => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                    'status'              => ['type' => 'ENUM', 'constraint' => ['checked_in', 'checked_out'], 'default' => 'checked_in'],
                    'created_at'          => ['type' => 'DATETIME', 'null' => true],
                    'updated_at'          => ['type' => 'DATETIME', 'null' => true],
                ]);
                $forge->addKey('id', true);
                $forge->addKey(['employee_id', 'date']);
                $forge->addKey(['branch_id', 'date']);
                $forge->addKey('status');
                $forge->createTable('b2b_attendance', true);
            }

            if (!$db->tableExists('b2b_location_logs')) {
                $forge->addField([
                    'id'            => ['type' => 'BIGINT', 'constraint' => 20, 'unsigned' => true, 'auto_increment' => true],
                    'attendance_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                    'employee_id'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                    'latitude'      => ['type' => 'DECIMAL', 'constraint' => '10,7'],
                    'longitude'     => ['type' => 'DECIMAL', 'constraint' => '10,7'],
                    'accuracy'      => ['type' => 'DECIMAL', 'constraint' => '8,2', 'default' => 0.00],
                    'speed'         => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
                    'battery'       => ['type' => 'TINYINT', 'constraint' => 3, 'unsigned' => true, 'null' => true],
                    'recorded_at'   => ['type' => 'DATETIME'],
                    'created_at'    => ['type' => 'DATETIME', 'null' => true],
                ]);
                $forge->addKey('id', true);
                $forge->addKey(['employee_id', 'recorded_at']);
                $forge->addKey(['attendance_id', 'recorded_at']);
                $forge->createTable('b2b_location_logs', true);
            }

            if ($db->tableExists('role_permissions')) {
                $now = date('Y-m-d H:i:s');
                $defaults = [
                    ['role' => 'admin', 'permission_key' => 'b2b.view', 'is_allowed' => 1],
                    ['role' => 'admin', 'permission_key' => 'b2b.manage', 'is_allowed' => 1],
                    ['role' => 'admin', 'permission_key' => 'b2b.companies', 'is_allowed' => 1],
                    ['role' => 'admin', 'permission_key' => 'b2b.routes', 'is_allowed' => 1],
                    ['role' => 'hr', 'permission_key' => 'b2b.view', 'is_allowed' => 1],
                    ['role' => 'hr', 'permission_key' => 'b2b.manage', 'is_allowed' => 1],
                    ['role' => 'hr', 'permission_key' => 'b2b.companies', 'is_allowed' => 1],
                    ['role' => 'hr', 'permission_key' => 'b2b.routes', 'is_allowed' => 1],
                    ['role' => 'branch_admin', 'permission_key' => 'b2b.view', 'is_allowed' => 0],
                    ['role' => 'branch_admin', 'permission_key' => 'b2b.manage', 'is_allowed' => 0],
                    ['role' => 'branch_admin', 'permission_key' => 'b2b.companies', 'is_allowed' => 0],
                    ['role' => 'branch_admin', 'permission_key' => 'b2b.routes', 'is_allowed' => 1],
                    ['role' => 'department_manager', 'permission_key' => 'b2b.view', 'is_allowed' => 0],
                    ['role' => 'department_manager', 'permission_key' => 'b2b.manage', 'is_allowed' => 0],
                    ['role' => 'department_manager', 'permission_key' => 'b2b.companies', 'is_allowed' => 0],
                    ['role' => 'department_manager', 'permission_key' => 'b2b.routes', 'is_allowed' => 0],
                ];
                $builder = $db->table('role_permissions');
                foreach ($defaults as $row) {
                    $exists = $builder
                        ->where('role', $row['role'])
                        ->where('permission_key', $row['permission_key'])
                        ->get()
                        ->getRowArray();
                    if (!$exists) {
                        $builder->insert([
                            'role'           => $row['role'],
                            'permission_key' => $row['permission_key'],
                            'is_allowed'     => $row['is_allowed'],
                            'created_at'     => $now,
                            'updated_at'     => $now,
                        ]);
                    }
                }
            }
        } catch (\Throwable $e) {
            log_message('warning', 'B2B schema ensure failed: ' . $e->getMessage());
        }
    }

    /**
     * Get all active B2B companies ordered alphabetically for dropdowns.
     */
    public function getActiveCompanies(): array
    {
        self::ensureTablesExist();
        return $this->where('status', 'active')
            ->orderBy('company_name', 'ASC')
            ->findAll();
    }

    /**
     * Get all B2B companies with total, active, and inactive employee counts.
     */
    public function getCompaniesWithCounts(string $search = '', string $status = ''): array
    {
        self::ensureTablesExist();
        $builder = $this->db->table('b2b_companies c')
            ->select("c.*,
                (SELECT COUNT(*) FROM b2b_employees e WHERE e.b2b_company_id = c.id AND e.deleted_at IS NULL) AS total_employees,
                (SELECT COUNT(*) FROM b2b_employees e WHERE e.b2b_company_id = c.id AND e.status = 'active' AND e.deleted_at IS NULL) AS active_employees,
                (SELECT COUNT(*) FROM b2b_employees e WHERE e.b2b_company_id = c.id AND e.status = 'inactive' AND e.deleted_at IS NULL) AS inactive_employees")
            ->where('c.deleted_at IS NULL');

        if ($search !== '') {
            $builder->groupStart()
                ->like('c.company_name', $search)
                ->orLike('c.company_code', $search)
                ->orLike('c.contact_person', $search)
                ->orLike('c.email', $search)
                ->orLike('c.city', $search)
                ->orLike('c.industry', $search)
                ->groupEnd();
        }

        if ($status !== '' && in_array(strtolower($status), ['active', 'inactive'], true)) {
            $builder->where('c.status', strtolower($status));
        }

        return $builder->orderBy('c.created_at', 'DESC')->get()->getResultArray();
    }

    /**
     * Check if a B2B company currently has non-deleted B2B employees assigned.
     */
    public function hasEmployees(int $companyId): bool
    {
        self::ensureTablesExist();
        return $this->db->table('b2b_employees')
            ->where('b2b_company_id', $companyId)
            ->where('deleted_at IS NULL')
            ->countAllResults() > 0;
    }

    /**
     * Generate the next unique company code like B2BC-001.
     */
    public function generateNextCompanyCode(): string
    {
        self::ensureTablesExist();
        $rows = $this->db->table('b2b_companies')
            ->select('company_code')
            ->get()
            ->getResultArray();
        $maxNum = 0;
        foreach ($rows as $r) {
            if (preg_match('/^B2BC-(\d+)$/i', (string) ($r['company_code'] ?? ''), $m)) {
                $num = (int) $m[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }
        return 'B2BC-' . str_pad((string) ($maxNum + 1), 3, '0', STR_PAD_LEFT);
    }
}
