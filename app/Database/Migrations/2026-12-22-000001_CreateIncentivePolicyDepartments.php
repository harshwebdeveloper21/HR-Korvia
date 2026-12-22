<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIncentivePolicyDepartments extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('incentive_policy_departments')) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'policy_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'department_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'department_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 120,
                'default'    => '',
            ],
            'staff_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'default'    => 1,
            ],
            'individual_target' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => '0.00',
            ],
            'department_target' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'default'    => '0.00',
            ],
            'sort_order' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 1,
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
        $this->forge->addKey('policy_id');
        $this->forge->createTable('incentive_policy_departments', true);
    }

    public function down()
    {
        $this->forge->dropTable('incentive_policy_departments', true);
    }
}
