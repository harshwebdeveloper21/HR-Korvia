<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddBranchIdToB2bEmployees extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('b2b_employees')) {
            return;
        }

        if (!$this->db->fieldExists('branch_id', 'b2b_employees')) {
            $this->forge->addColumn('b2b_employees', [
                'branch_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'b2b_company_id',
                ],
            ]);
            $this->db->query('ALTER TABLE `b2b_employees` ADD INDEX `idx_b2b_employees_branch_id` (`branch_id`)');
        }

        $this->forge->modifyColumn('b2b_employees', [
            'b2b_company_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'default'    => null,
            ],
        ]);
    }

    public function down()
    {
        if ($this->db->tableExists('b2b_employees') && $this->db->fieldExists('branch_id', 'b2b_employees')) {
            $this->forge->dropColumn('b2b_employees', 'branch_id');
        }
    }
}
