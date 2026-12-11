<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAttendanceRequestsTable extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('attendance_requests')) {
            return;
        }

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
            'request_type' => [
                'type'       => 'VARCHAR',
                'constraint' => 40,
                'default'    => 'missed_punch',
            ],
            'attendance_date' => [
                'type' => 'DATE',
            ],
            'requested_check_in' => [
                'type' => 'TIME',
            ],
            'requested_check_out' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'reason' => [
                'type' => 'TEXT',
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Pending', 'Approved', 'Rejected'],
                'default'    => 'Pending',
            ],
            'admin_remark' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'reviewed_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'reviewed_at' => [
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
        $this->forge->addKey('user_id');
        $this->forge->addKey('branch_id');
        $this->forge->addKey('attendance_date');
        $this->forge->addKey('status');
        $this->forge->createTable('attendance_requests', true);
    }

    public function down()
    {
        $this->forge->dropTable('attendance_requests', true);
    }
}
