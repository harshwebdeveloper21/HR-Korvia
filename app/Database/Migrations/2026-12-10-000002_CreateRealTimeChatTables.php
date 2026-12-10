<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRealTimeChatTables extends Migration
{
    public function up()
    {
        // 1. Ensure branches has manager_id and department has manager_id
        if ($this->db->tableExists('branches') && !$this->db->fieldExists('manager_id', 'branches')) {
            $this->db->query('ALTER TABLE `branches` ADD COLUMN `manager_id` INT(11) UNSIGNED NULL AFTER `phone`, ADD KEY `idx_branches_manager_id` (`manager_id`)');
            // Backfill branches.manager_id from existing active branch_admin users
            $this->db->query("
                UPDATE `branches` b
                LEFT JOIN (
                    SELECT branch_id, MIN(id) AS uid
                    FROM `users`
                    WHERE role = 'branch_admin' AND is_deleted = 0 AND branch_id IS NOT NULL
                    GROUP BY branch_id
                ) u ON u.branch_id = b.id
                SET b.manager_id = u.uid
                WHERE b.manager_id IS NULL AND u.uid IS NOT NULL
            ");
        }

        if ($this->db->tableExists('department') && !$this->db->fieldExists('manager_id', 'department')) {
            $this->db->query('ALTER TABLE `department` ADD COLUMN `manager_id` INT(11) UNSIGNED NULL AFTER `department_name`, ADD KEY `idx_department_manager_id` (`manager_id`)');
        }

        // 2. conversations table
        if (!$this->db->tableExists('conversations')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['direct', 'department_group', 'branch_group', 'department_to_department', 'branch_to_branch', 'managers_group'],
                    'default'    => 'direct',
                ],
                'name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'pair_key' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                    'null'       => true,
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
                'target_branch_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'target_department_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'created_by' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'is_announcement_only' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'pinned_message_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'last_message_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'last_message_at' => [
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
            $this->forge->addUniqueKey('pair_key', 'uniq_conv_pair_key');
            $this->forge->addKey(['type', 'branch_id'], false, false, 'idx_conv_type_branch');
            $this->forge->addKey('department_id', false, false, 'idx_conv_dept');
            $this->forge->addKey('last_message_at', false, false, 'idx_conv_last_msg');
            $this->forge->createTable('conversations', true, ['ENGINE' => 'InnoDB']);
        }

        // 3. conversation_members table
        if (!$this->db->tableExists('conversation_members')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'conversation_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'role' => [
                    'type'       => 'ENUM',
                    'constraint' => ['member', 'admin'],
                    'default'    => 'member',
                ],
                'joined_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'last_read_message_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'is_muted' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'is_pinned' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'cleared_before_message_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'left_at' => [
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
            $this->forge->addUniqueKey(['conversation_id', 'employee_id'], 'uniq_conv_member');
            $this->forge->addKey('conversation_id', false, false, 'idx_cm_conv');
            $this->forge->addKey(['employee_id', 'left_at'], false, false, 'idx_cm_emp_active');
            $this->forge->createTable('conversation_members', true, ['ENGINE' => 'InnoDB']);
        }

        // 4. messages table
        if (!$this->db->tableExists('messages')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'conversation_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'sender_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'message_type' => [
                    'type'       => 'ENUM',
                    'constraint' => ['text', 'image', 'file', 'system'],
                    'default'    => 'text',
                ],
                'body' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'file_path' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 500,
                    'null'       => true,
                ],
                'file_name' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
                'file_size' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'file_mime' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 120,
                    'null'       => true,
                ],
                'reply_to_message_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                ],
                'is_edited' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'edited_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'is_deleted' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'deleted_for_user_ids' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'delivered_to_user_ids' => [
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
            $this->forge->addKey('conversation_id', false, false, 'idx_messages_conv');
            $this->forge->addKey('sender_id', false, false, 'idx_messages_sender');
            $this->forge->addKey('created_at', false, false, 'idx_messages_created');
            $this->forge->addKey(['conversation_id', 'id'], false, false, 'idx_messages_conv_id');
            $this->forge->createTable('messages', true, ['ENGINE' => 'InnoDB']);
        }

        // 5. message_reads table
        if (!$this->db->tableExists('message_reads')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'message_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                ],
                'employee_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                ],
                'read_at' => [
                    'type' => 'DATETIME',
                    'null' => false,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['message_id', 'employee_id'], 'uniq_msg_read');
            $this->forge->addKey('employee_id', false, false, 'idx_msg_read_emp');
            $this->forge->createTable('message_reads', true, ['ENGINE' => 'InnoDB']);
        }

        // 6. chat_settings table
        if (!$this->db->tableExists('chat_settings')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'chat_enabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'allow_cross_branch_direct' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                ],
                'max_file_size_mb' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'default'    => 10,
                ],
                'allowed_file_types' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 500,
                    'default'    => 'jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx',
                ],
                'auto_delete_days' => [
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
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('chat_settings', true, ['ENGINE' => 'InnoDB']);

            $this->db->table('chat_settings')->insert([
                'chat_enabled'              => 1,
                'allow_cross_branch_direct' => 0,
                'max_file_size_mb'          => 10,
                'allowed_file_types'        => 'jpg,jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx',
                'auto_delete_days'          => null,
                'created_at'                => date('Y-m-d H:i:s'),
                'updated_at'                => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down()
    {
        $this->forge->dropTable('message_reads', true);
        $this->forge->dropTable('messages', true);
        $this->forge->dropTable('conversation_members', true);
        $this->forge->dropTable('conversations', true);
        $this->forge->dropTable('chat_settings', true);
    }
}
