<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFullStatutoryColsToPayroll extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('payroll')) {
            return;
        }

        $defs = [
            'formula_mode'                 => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'korvia_statutory'],
            'esic_mode'                    => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'basic_21000'],
            'other_allowance'              => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'esic_employer'                => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'total_employee_deductions'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'total_employer_contributions' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'company_ctc'                  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0.00],
            'annual_company_ctc'           => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
        ];

        $toAdd = [];
        foreach ($defs as $col => $def) {
            if (!$this->db->fieldExists($col, 'payroll')) {
                $toAdd[$col] = $def;
            }
        }
        if (!empty($toAdd)) {
            $this->forge->addColumn('payroll', $toAdd);
        }
    }

    public function down()
    {
        if (!$this->db->tableExists('payroll')) {
            return;
        }
        foreach ([
            'formula_mode',
            'esic_mode',
            'other_allowance',
            'esic_employer',
            'total_employee_deductions',
            'total_employer_contributions',
            'company_ctc',
            'annual_company_ctc',
        ] as $col) {
            if ($this->db->fieldExists($col, 'payroll')) {
                $this->forge->dropColumn('payroll', $col);
            }
        }
    }
}
