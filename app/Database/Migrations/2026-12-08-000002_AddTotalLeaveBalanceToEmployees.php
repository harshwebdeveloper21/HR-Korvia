<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTotalLeaveBalanceToEmployees extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('employees') && !$this->db->fieldExists('total_leave_balance', 'employees')) {
            $this->forge->addColumn('employees', [
                'total_leave_balance' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '6,2',
                    'default'    => 180.00,
                    'null'       => false,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('employees') && $this->db->fieldExists('total_leave_balance', 'employees')) {
            $this->forge->dropColumn('employees', 'total_leave_balance');
        }
    }
}
