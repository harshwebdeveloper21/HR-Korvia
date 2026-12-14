<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWhatsappLogsTable extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('whatsapp_logs')) {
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
                    'null'       => true,
                ],
                'employee_code' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 60,
                    'null'       => true,
                ],
                'mobile_number' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 32,
                    'null'       => true,
                ],
                'template_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                ],
                'status' => [
                    'type'       => 'ENUM',
                    'constraint' => ['sent', 'failed', 'skipped'],
                    'default'    => 'failed',
                ],
                'message_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                ],
                'api_response' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'error_message' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 500,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey(['employee_id', 'template_name', 'status'], false, false, 'idx_wa_emp_tpl_status');
            $this->forge->addKey(['mobile_number', 'template_name'], false, false, 'idx_wa_mobile_tpl');
            $this->forge->addKey('created_at', false, false, 'idx_wa_created_at');
            $this->forge->createTable('whatsapp_logs', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('whatsapp_logs', true);
    }
}
