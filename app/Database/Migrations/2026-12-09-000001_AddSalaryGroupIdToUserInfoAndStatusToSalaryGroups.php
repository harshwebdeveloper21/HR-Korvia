<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSalaryGroupIdToUserInfoAndStatusToSalaryGroups extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('user_info') && !$this->db->fieldExists('salary_group_id', 'user_info')) {
            $this->forge->addColumn('user_info', [
                'salary_group_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                ],
            ]);
        }

        if ($this->db->tableExists('salary_groups') && !$this->db->fieldExists('status', 'salary_groups')) {
            $this->forge->addColumn('salary_groups', [
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'active',
                    'null'       => false,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('user_info') && $this->db->fieldExists('salary_group_id', 'user_info')) {
            $this->forge->dropColumn('user_info', 'salary_group_id');
        }
        if ($this->db->tableExists('salary_groups') && $this->db->fieldExists('status', 'salary_groups')) {
            $this->forge->dropColumn('salary_groups', 'status');
        }
    }
}
