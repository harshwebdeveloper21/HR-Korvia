<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShiftChangeRequestsTable extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('shift_change_requests')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'user_id' => [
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
                'department_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'current_shift_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'requested_shift_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'change_type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['permanent', 'temporary'],
                    'default'    => 'permanent',
                ],
                'effective_from' => [
                    'type' => 'DATE',
                ],
                'effective_to' => [
                    'type' => 'DATE',
                    'null' => true,
                ],
                'reason' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['Pending', 'Approved', 'Rejected', 'Cancelled'],
                    'default'    => 'Pending',
                ],
                'is_direct_admin_change' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'action_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'action_remark' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'action_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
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
            $this->forge->addKey(['status', 'branch_id']);
            $this->forge->addKey(['user_id', 'status']);
            $this->forge->addKey('department_id');
            $this->forge->createTable('shift_change_requests', true, ['ENGINE' => 'InnoDB']);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('shift_change_requests')) {
            $this->forge->dropTable('shift_change_requests', true);
        }
    }
}
