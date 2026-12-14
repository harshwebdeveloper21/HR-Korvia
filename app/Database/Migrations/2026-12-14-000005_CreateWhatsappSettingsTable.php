<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWhatsappSettingsTable extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('whatsapp_settings')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'branch_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 0,
                ],
                'is_enabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'session_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                ],
                'connected_phone' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 32,
                    'null'       => true,
                ],
                'onboarding_template' => [
                    'type' => 'TEXT',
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
            $this->forge->addUniqueKey('branch_id', 'uniq_wa_settings_branch');
            $this->forge->createTable('whatsapp_settings', true);
        }

        if ($this->db->tableExists('whatsapp_logs') && !$this->db->fieldExists('channel', 'whatsapp_logs')) {
            $this->forge->addColumn('whatsapp_logs', [
                'channel' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 32,
                    'default'    => 'personal_qr',
                    'after'      => 'template_name',
                ],
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('whatsapp_settings', true);
    }
}
