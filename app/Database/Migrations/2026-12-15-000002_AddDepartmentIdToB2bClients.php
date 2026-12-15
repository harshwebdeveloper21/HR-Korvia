<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDepartmentIdToB2bClients extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('b2b_clients')) {
            return;
        }

        if (!$this->db->fieldExists('department_id', 'b2b_clients')) {
            $this->forge->addColumn('b2b_clients', [
                'department_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'created_by',
                ],
            ]);
            try {
                $this->db->query('ALTER TABLE `b2b_clients` ADD INDEX `idx_b2b_clients_department_id` (`department_id`)');
            } catch (\Throwable $e) {
                // Ignore if index already exists
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('b2b_clients') && $this->db->fieldExists('department_id', 'b2b_clients')) {
            $this->forge->dropColumn('b2b_clients', 'department_id');
        }
    }
}
