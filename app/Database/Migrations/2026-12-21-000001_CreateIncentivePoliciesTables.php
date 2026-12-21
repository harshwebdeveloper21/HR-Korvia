<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateIncentivePoliciesTables extends Migration
{
    public function up()
    {
        // 1. Dynamic Incentive Policies Master
        $this->forge->addField([
            'id'                    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'policy_code'           => ['type' => 'VARCHAR', 'constraint' => 80],
            'policy_name'           => ['type' => 'VARCHAR', 'constraint' => 160],
            'branch_id'             => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'department_id'         => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'role_key'              => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'store_manager'],
            'target_basis'          => ['type' => 'ENUM', 'constraint' => ['store_net_sales', 'department_net_sales', 'individual_net_sales', 'b2b_net_sales'], 'default' => 'store_net_sales'],
            'monthly_target_amount' => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'payout_mode'           => ['type' => 'ENUM', 'constraint' => ['fixed_amount', 'percent_of_sales', 'mixed'], 'default' => 'fixed_amount'],
            'max_cap_percent'       => ['type' => 'DECIMAL', 'constraint' => '6,2', 'null' => true],
            'min_achievement_pct'   => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 80.00],
            'min_gross_margin_pct'  => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 12.00],
            'min_google_reviews'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'exclude_gst'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'notes'                 => ['type' => 'TEXT', 'null' => true],
            'is_active'             => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_by'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'updated_by'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'            => ['type' => 'DATETIME', 'null' => true],
            'updated_at'            => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('policy_code');
        $this->forge->addKey(['branch_id', 'role_key', 'department_id'], false, false, 'idx_policy_scope');
        $this->forge->createTable('incentive_policies', true);

        // 2. Dynamic Achievement Slabs per Policy
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'policy_id'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'slab_label'          => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'min_achievement_pct' => ['type' => 'DECIMAL', 'constraint' => '7,2', 'default' => 0.00],
            'max_achievement_pct' => ['type' => 'DECIMAL', 'constraint' => '7,2', 'null' => true],
            'payout_type'         => ['type' => 'ENUM', 'constraint' => ['fixed', 'percent'], 'default' => 'fixed'],
            'payout_value'        => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'sort_order'          => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'created_at'          => ['type' => 'DATETIME', 'null' => true],
            'updated_at'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('policy_id');
        $this->forge->addForeignKey('policy_id', 'incentive_policies', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('incentive_policy_slabs', true);

        // 3. Monthly Store & Department Metrics (for Store/Dept Net Sales, Margin %, Google Reviews)
        $this->forge->addField([
            'id'                   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'branch_id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'department_id'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'month'                => ['type' => 'TINYINT', 'constraint' => 2, 'unsigned' => true],
            'year'                 => ['type' => 'SMALLINT', 'constraint' => 4, 'unsigned' => true],
            'net_sales_amount'     => ['type' => 'DECIMAL', 'constraint' => '14,2', 'default' => 0.00],
            'gross_margin_pct'     => ['type' => 'DECIMAL', 'constraint' => '6,2', 'default' => 0.00],
            'google_reviews_count' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'default' => 0],
            'sop_verified'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'remarks'              => ['type' => 'TEXT', 'null' => true],
            'updated_by'           => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => true],
            'created_at'           => ['type' => 'DATETIME', 'null' => true],
            'updated_at'           => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey(['branch_id', 'month', 'year', 'department_id'], false, false, 'idx_store_metrics_period');
        $this->forge->createTable('store_monthly_metrics', true);
    }

    public function down()
    {
        $this->forge->dropTable('store_monthly_metrics', true);
        $this->forge->dropTable('incentive_policy_slabs', true);
        $this->forge->dropTable('incentive_policies', true);
    }
}
