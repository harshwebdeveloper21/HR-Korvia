<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAtsTables extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('ats_invitations')) {
            $this->forge->addField([
                'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'token'                => ['type' => 'VARCHAR', 'constraint' => 128],
                'candidate_name'       => ['type' => 'VARCHAR', 'constraint' => 150],
                'candidate_email'      => ['type' => 'VARCHAR', 'constraint' => 150],
                'contact_number'       => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
                'branch_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'department_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'designation_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'joining_date'         => ['type' => 'DATE', 'null' => true],
                'employment_type'      => ['type' => 'VARCHAR', 'constraint' => 50, 'default' => 'Full-Time'],
                'reporting_manager_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'salary_ctc'           => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
                'salary_group_id'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'additional_notes'     => ['type' => 'TEXT', 'null' => true],
                'editable_fields'      => ['type' => 'TEXT', 'null' => true],
                'status'               => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'invitation_sent'],
                'expires_at'           => ['type' => 'DATETIME', 'null' => true],
                'created_by'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'           => ['type' => 'DATETIME', 'null' => true],
                'updated_at'           => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('token');
            $this->forge->addKey('status');
            $this->forge->createTable('ats_invitations');
        }

        if (!$this->db->tableExists('ats_applications')) {
            $this->forge->addField([
                'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'invitation_id'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'personal_info'       => ['type' => 'LONGTEXT', 'null' => true],
                'address_info'        => ['type' => 'LONGTEXT', 'null' => true],
                'identity_info'       => ['type' => 'LONGTEXT', 'null' => true],
                'employment_info'     => ['type' => 'LONGTEXT', 'null' => true],
                'bank_info'           => ['type' => 'LONGTEXT', 'null' => true],
                'emergency_info'      => ['type' => 'LONGTEXT', 'null' => true],
                'education_info'      => ['type' => 'LONGTEXT', 'null' => true],
                'previous_employment' => ['type' => 'LONGTEXT', 'null' => true],
                'other_info'          => ['type' => 'LONGTEXT', 'null' => true],
                'declaration_info'    => ['type' => 'LONGTEXT', 'null' => true],
                'is_draft'            => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
                'submitted_at'        => ['type' => 'DATETIME', 'null' => true],
                'reviewed_by'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'reviewed_at'         => ['type' => 'DATETIME', 'null' => true],
                'internal_remarks'    => ['type' => 'TEXT', 'null' => true],
                'rejection_reason'    => ['type' => 'TEXT', 'null' => true],
                'created_employee_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'          => ['type' => 'DATETIME', 'null' => true],
                'updated_at'          => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('invitation_id');
            $this->forge->createTable('ats_applications');
        }

        if (!$this->db->tableExists('ats_application_documents')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'application_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'document_type'  => ['type' => 'VARCHAR', 'constraint' => 80],
                'original_name'  => ['type' => 'VARCHAR', 'constraint' => 255],
                'file_path'      => ['type' => 'VARCHAR', 'constraint' => 255],
                'mime_type'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
                'file_size'      => ['type' => 'INT', 'constraint' => 11, 'default' => 0],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('application_id');
            $this->forge->createTable('ats_application_documents');
        }

        if (!$this->db->tableExists('ats_application_history')) {
            $this->forge->addField([
                'id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
                'invitation_id'  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
                'application_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'action'         => ['type' => 'VARCHAR', 'constraint' => 80],
                'old_status'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'new_status'     => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
                'remarks'        => ['type' => 'TEXT', 'null' => true],
                'performed_by'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
                'created_at'     => ['type' => 'DATETIME', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('invitation_id');
            $this->forge->createTable('ats_application_history');
        }
    }

    public function down()
    {
        $this->forge->dropTable('ats_application_history', true);
        $this->forge->dropTable('ats_application_documents', true);
        $this->forge->dropTable('ats_applications', true);
        $this->forge->dropTable('ats_invitations', true);
    }
}
