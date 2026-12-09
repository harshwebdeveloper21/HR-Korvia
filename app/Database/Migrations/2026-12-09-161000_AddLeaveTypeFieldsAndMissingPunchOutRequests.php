<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddLeaveTypeFieldsAndMissingPunchOutRequests extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('leave_type')) {
            $fields = [];
            if (!$this->db->fieldExists('short_name', 'leave_type')) {
                $fields['short_name'] = ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true];
            }
            if (!$this->db->fieldExists('attachment_required', 'leave_type')) {
                $fields['attachment_required'] = ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'No'];
            }
            if (!$this->db->fieldExists('apply_on_holiday', 'leave_type')) {
                $fields['apply_on_holiday'] = ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'No'];
            }
            if (!$this->db->fieldExists('applicable_to', 'leave_type')) {
                $fields['applicable_to'] = ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'All'];
            }
            if (!$this->db->fieldExists('description', 'leave_type')) {
                $fields['description'] = ['type' => 'TEXT', 'null' => true];
            }
            if (!$this->db->fieldExists('is_active', 'leave_type')) {
                $fields['is_active'] = ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1];
            }
            if (!empty($fields)) {
                $this->forge->addColumn('leave_type', $fields);
            }
        }

        if (!$this->db->tableExists('missing_punch_out_requests')) {
            $this->forge->addField([
                'id'                       => ['type' => 'INT', 'auto_increment' => true],
                'attendance_id'            => ['type' => 'INT'],
                'user_id'                  => ['type' => 'INT'],
                'branch_id'                => ['type' => 'INT', 'null' => true],
                'date'                     => ['type' => 'DATE'],
                'requested_check_out_time' => ['type' => 'TIME'],
                'reason'                   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'status'                   => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'Pending'],
                'approved_by'              => ['type' => 'INT', 'null' => true],
                'created_at'               => ['type' => 'DATETIME', 'null' => true],
                'updated_at'               => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('missing_punch_out_requests', true);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('leave_type')) {
            foreach (['short_name', 'attachment_required', 'apply_on_holiday', 'applicable_to', 'description', 'is_active'] as $col) {
                if ($this->db->fieldExists($col, 'leave_type')) {
                    $this->forge->dropColumn('leave_type', $col);
                }
            }
        }
        $this->forge->dropTable('missing_punch_out_requests', true);
    }
}
