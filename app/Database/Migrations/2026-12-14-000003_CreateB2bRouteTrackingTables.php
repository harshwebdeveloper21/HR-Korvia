<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateB2bRouteTrackingTables extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('b2b_employees') && !$this->db->fieldExists('user_id', 'b2b_employees')) {
            $this->forge->addColumn('b2b_employees', [
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'branch_id',
                ],
            ]);
            try {
                $this->db->query('ALTER TABLE `b2b_employees` ADD INDEX `idx_b2b_employees_user_id` (`user_id`)');
            } catch (\Throwable $e) {
                // Ignore if index already exists
            }
        }

        if (!$this->db->tableExists('b2b_attendance')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'branch_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'date' => [
                    'type' => 'DATE',
                ],
                'check_in_time' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'check_in_lat' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,7',
                    'null'       => true,
                ],
                'check_in_lng' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,7',
                    'null'       => true,
                ],
                'check_in_address' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'check_out_time' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'check_out_lat' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,7',
                    'null'       => true,
                ],
                'check_out_lng' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,7',
                    'null'       => true,
                ],
                'check_out_address' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'consent_given' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'consent_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'location_permission' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'granted',
                ],
                'total_distance_km' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,2',
                    'default'    => 0.00,
                ],
                'travel_minutes' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'stop_minutes' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'stop_count' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['checked_in', 'checked_out'],
                    'default'    => 'checked_in',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['employee_id', 'date']);
            $this->forge->addKey(['branch_id', 'date']);
            $this->forge->addKey('status');
            $this->forge->createTable('b2b_attendance', true);
        }

        if (!$this->db->tableExists('b2b_location_logs')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'attendance_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'latitude' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,7',
                ],
                'longitude' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '10,7',
                ],
                'accuracy' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '8,2',
                    'default'    => 0.00,
                ],
                'speed' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '8,2',
                    'null'       => true,
                ],
                'battery' => [
                    'type'       => 'TINYINT',
                    'constraint' => 3,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'recorded_at' => [
                    'type' => 'DATETIME',
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey(['employee_id', 'recorded_at']);
            $this->forge->addKey(['attendance_id', 'recorded_at']);
            $this->forge->createTable('b2b_location_logs', true);
        }

        if ($this->db->tableExists('role_permissions')) {
            $now = date('Y-m-d H:i:s');
            $defaults = [
                ['role' => 'admin', 'is_allowed' => 1],
                ['role' => 'hr', 'is_allowed' => 1],
                ['role' => 'branch_admin', 'is_allowed' => 1],
                ['role' => 'department_manager', 'is_allowed' => 0],
            ];
            $builder = $this->db->table('role_permissions');
            foreach ($defaults as $row) {
                $exists = $builder
                    ->where('role', $row['role'])
                    ->where('permission_key', 'b2b.routes')
                    ->get()
                    ->getRowArray();
                if (!$exists) {
                    $builder->insert([
                        'role'           => $row['role'],
                        'permission_key' => 'b2b.routes',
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
        $this->forge->dropTable('b2b_location_logs', true);
        $this->forge->dropTable('b2b_attendance', true);
    }
}
