<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateB2bModuleTables extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('b2b_companies')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'company_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'company_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'contact_person' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'phone' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'null'       => true,
                ],
                'industry' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'null'       => true,
                ],
                'gst_number' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 60,
                    'null'       => true,
                ],
                'city' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'null'       => true,
                ],
                'state' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'null'       => true,
                ],
                'address' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'website' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'notes' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['active', 'inactive'],
                    'default'    => 'active',
                ],
                'created_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('company_code');
            $this->forge->addKey('status');
            $this->forge->createTable('b2b_companies', true);
        }

        if (!$this->db->tableExists('b2b_employees')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'employee_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'b2b_company_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'first_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                ],
                'last_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                ],
                'mobile' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                ],
                'designation_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'department_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'joining_date' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'salary' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'basic_salary' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'hra' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'other_allowances' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'salary_notes' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'work_location' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'gender' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
                'address' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['active', 'inactive'],
                    'default'    => 'active',
                ],
                'status_reason' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'updated_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'deleted_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('employee_code');
            $this->forge->addKey('b2b_company_id');
            $this->forge->addKey('department_id');
            $this->forge->addKey('designation_id');
            $this->forge->addKey('status');
            $this->forge->createTable('b2b_employees', true);
        }

        // Seed default role permissions for B2B keys using existing role_permissions table
        if ($this->db->tableExists('role_permissions')) {
            $now = date('Y-m-d H:i:s');
            $defaults = [
                ['role' => 'admin', 'permission_key' => 'b2b.view', 'is_allowed' => 1],
                ['role' => 'admin', 'permission_key' => 'b2b.manage', 'is_allowed' => 1],
                ['role' => 'admin', 'permission_key' => 'b2b.companies', 'is_allowed' => 1],
                ['role' => 'hr', 'permission_key' => 'b2b.view', 'is_allowed' => 1],
                ['role' => 'hr', 'permission_key' => 'b2b.manage', 'is_allowed' => 1],
                ['role' => 'hr', 'permission_key' => 'b2b.companies', 'is_allowed' => 1],
                ['role' => 'branch_admin', 'permission_key' => 'b2b.view', 'is_allowed' => 0],
                ['role' => 'branch_admin', 'permission_key' => 'b2b.manage', 'is_allowed' => 0],
                ['role' => 'branch_admin', 'permission_key' => 'b2b.companies', 'is_allowed' => 0],
                ['role' => 'department_manager', 'permission_key' => 'b2b.view', 'is_allowed' => 0],
                ['role' => 'department_manager', 'permission_key' => 'b2b.manage', 'is_allowed' => 0],
                ['role' => 'department_manager', 'permission_key' => 'b2b.companies', 'is_allowed' => 0],
            ];
            $builder = $this->db->table('role_permissions');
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
    }

    public function down()
    {
        $this->forge->dropTable('b2b_employees', true);
        $this->forge->dropTable('b2b_companies', true);
    }
}
