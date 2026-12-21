<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KorviaIncentivePoliciesSeeder extends Seeder
{
    public function run()
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $branches = $db->table('branches')->select('id, name')->get()->getResultArray();
        $findBranchId = function (string $needle) use ($branches): ?int {
            $needle = strtolower($needle);
            foreach ($branches as $b) {
                if (strpos(strtolower((string) ($b['name'] ?? '')), $needle) !== false) {
                    return (int) $b['id'];
                }
            }
            return null;
        };

        $varachhaId = $findBranchId('varachha');
        $vesuId     = $findBranchId('vesu');

        $departments = $db->table('department')->select('id, department_name, branch_id')->get()->getResultArray();
        $findDeptId = function (string $needle, ?int $branchId = null) use ($departments): ?int {
            $needle = strtolower($needle);
            foreach ($departments as $d) {
                $nameMatch = strpos(strtolower((string) ($d['department_name'] ?? '')), $needle) !== false;
                if ($nameMatch && ($branchId === null || (int) $d['branch_id'] === $branchId)) {
                    return (int) $d['id'];
                }
            }
            foreach ($departments as $d) {
                if (strpos(strtolower((string) ($d['department_name'] ?? '')), $needle) !== false) {
                    return (int) $d['id'];
                }
            }
            return null;
        };

        $policies = [
            // 1. Store Manager - Varachha
            [
                'policy_code'           => 'KORVIA_SM_VARACHHA',
                'policy_name'           => 'Store Manager - Varachha',
                'branch_id'             => $varachhaId,
                'department_id'         => null,
                'role_key'              => 'store_manager',
                'target_basis'          => 'store_net_sales',
                'monthly_target_amount' => 10000000.00,
                'payout_mode'           => 'fixed_amount',
                'max_cap_percent'       => 0.50,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 50,
                'notes'                 => 'Lower of fixed slab incentive or 0.50% of actual monthly Net Sales (excl. GST).',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'fixed', 0],
                    ['80% - 89%', 80, 89.99, 'fixed', 16000],
                    ['90% - 99%', 90, 99.99, 'fixed', 27000],
                    ['100% - 109%', 100, 109.99, 'fixed', 40000],
                    ['110% - 119%', 110, 119.99, 'fixed', 55000],
                    ['120% - 149%', 120, 149.99, 'fixed', 60000],
                    ['150% - 179%', 150, 179.99, 'fixed', 75000],
                    ['180% - 209%', 180, 209.99, 'fixed', 90000],
                    ['210% - 239%', 210, 239.99, 'fixed', 105000],
                    ['240% - 269%', 240, 269.99, 'fixed', 120000],
                    ['270% - 299%', 270, 299.99, 'fixed', 135000],
                    ['300% & Above', 300, null, 'fixed', 150000],
                ],
            ],
            // 2. Store Manager - Vesu
            [
                'policy_code'           => 'KORVIA_SM_VESU',
                'policy_name'           => 'Store Manager - Vesu',
                'branch_id'             => $vesuId,
                'department_id'         => null,
                'role_key'              => 'store_manager',
                'target_basis'          => 'store_net_sales',
                'monthly_target_amount' => 20000000.00,
                'payout_mode'           => 'fixed_amount',
                'max_cap_percent'       => null,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 50,
                'notes'                 => 'Vesu Store Manager fixed slab incentive on Net Sales (excl. GST).',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'fixed', 0],
                    ['80% - 89%', 80, 89.99, 'fixed', 32000],
                    ['90% - 99%', 90, 99.99, 'fixed', 54000],
                    ['100% - 109%', 100, 109.99, 'fixed', 80000],
                    ['110% - 119%', 110, 119.99, 'fixed', 110000],
                    ['120% - 149%', 120, 149.99, 'fixed', 120000],
                    ['150% - 199%', 150, 199.99, 'fixed', 150000],
                    ['200% - 249%', 200, 249.99, 'fixed', 200000],
                    ['250% - 299%', 250, 299.99, 'fixed', 250000],
                    ['300% & Above', 300, null, 'fixed', 300000],
                ],
            ],
            // 3. Team Leader (Digital / Home Appliances) - Varachha
            [
                'policy_code'           => 'KORVIA_TL_VARACHHA',
                'policy_name'           => 'Team Leader (Digital / Home Appliances) - Varachha',
                'branch_id'             => $varachhaId,
                'department_id'         => null,
                'role_key'              => 'team_leader',
                'target_basis'          => 'department_net_sales',
                'monthly_target_amount' => 5000000.00,
                'payout_mode'           => 'fixed_amount',
                'max_cap_percent'       => null,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 50,
                'notes'                 => 'Department targets & incentives calculated independently (50 reviews/month/dept).',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'fixed', 0],
                    ['80% - 89%', 80, 89.99, 'fixed', 10000],
                    ['90% - 99%', 90, 99.99, 'fixed', 15750],
                    ['100% - 109%', 100, 109.99, 'fixed', 22500],
                    ['110% - 119%', 110, 119.99, 'fixed', 30000],
                    ['120% - 139%', 120, 139.99, 'fixed', 36000],
                    ['140% - 159%', 140, 159.99, 'fixed', 42000],
                    ['160% - 179%', 160, 179.99, 'fixed', 48000],
                    ['180% - 199%', 180, 199.99, 'fixed', 54000],
                    ['200% & Above', 200, null, 'fixed', 60000],
                ],
            ],
            // 4. Team Leader (Digital / Home Appliances) - Vesu
            [
                'policy_code'           => 'KORVIA_TL_VESU',
                'policy_name'           => 'Team Leader (Digital / Home Appliances) - Vesu',
                'branch_id'             => $vesuId,
                'department_id'         => null,
                'role_key'              => 'team_leader',
                'target_basis'          => 'department_net_sales',
                'monthly_target_amount' => 8000000.00,
                'payout_mode'           => 'fixed_amount',
                'max_cap_percent'       => 0.60,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 50,
                'notes'                 => 'Maximum incentive rate capped at 0.60% of actual eligible Net Sales.',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'fixed', 0],
                    ['80% - 89%', 80, 89.99, 'fixed', 16000],
                    ['90% - 99%', 90, 99.99, 'fixed', 25200],
                    ['100% - 109%', 100, 109.99, 'fixed', 36000],
                    ['110% - 119%', 110, 119.99, 'fixed', 44000],
                    ['120% - 139%', 120, 139.99, 'fixed', 57600],
                    ['140% - 159%', 140, 159.99, 'fixed', 67200],
                    ['160% - 179%', 160, 179.99, 'fixed', 76800],
                    ['180% - 199%', 180, 199.99, 'fixed', 86400],
                    ['200% & Above', 200, null, 'fixed', 96000],
                ],
            ],
            // 5. Sales Executive - Varachha (Mobile / Home Appliances - ₹14L)
            [
                'policy_code'           => 'KORVIA_SE_VARACHHA_14L',
                'policy_name'           => 'Sales Executive - Varachha (Mobile / Home Appliances)',
                'branch_id'             => $varachhaId,
                'department_id'         => $findDeptId('mobile', $varachhaId),
                'role_key'              => 'sales_executive',
                'target_basis'          => 'individual_net_sales',
                'monthly_target_amount' => 1400000.00,
                'payout_mode'           => 'percent_of_sales',
                'max_cap_percent'       => 1.00,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 30,
                'notes'                 => 'Individual Net Sales % slab (0.50% / 0.75% / 1.00%). 30 store Google reviews/month.',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'percent', 0.00],
                    ['80% - 89%', 80, 89.99, 'percent', 0.50],
                    ['90% - 99%', 90, 99.99, 'percent', 0.75],
                    ['100% & Above', 100, null, 'percent', 1.00],
                ],
            ],
            // 6. Sales Executive - Varachha (Laptop / TV & Audio - ₹10L)
            [
                'policy_code'           => 'KORVIA_SE_VARACHHA_10L',
                'policy_name'           => 'Sales Executive - Varachha (Laptop / TV & Audio)',
                'branch_id'             => $varachhaId,
                'department_id'         => $findDeptId('laptop', $varachhaId),
                'role_key'              => 'sales_executive',
                'target_basis'          => 'individual_net_sales',
                'monthly_target_amount' => 1000000.00,
                'payout_mode'           => 'percent_of_sales',
                'max_cap_percent'       => 1.00,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 30,
                'notes'                 => 'Individual Net Sales % slab (0.50% / 0.75% / 1.00%).',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'percent', 0.00],
                    ['80% - 89%', 80, 89.99, 'percent', 0.50],
                    ['90% - 99%', 90, 99.99, 'percent', 0.75],
                    ['100% & Above', 100, null, 'percent', 1.00],
                ],
            ],
            // 7. Sales Executive - Vesu (Mobile / Home Appliances - ₹20L)
            [
                'policy_code'           => 'KORVIA_SE_VESU_20L',
                'policy_name'           => 'Sales Executive - Vesu (Mobile / Home Appliances)',
                'branch_id'             => $vesuId,
                'department_id'         => $findDeptId('mobile', $vesuId),
                'role_key'              => 'sales_executive',
                'target_basis'          => 'individual_net_sales',
                'monthly_target_amount' => 2000000.00,
                'payout_mode'           => 'percent_of_sales',
                'max_cap_percent'       => 1.00,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 50,
                'notes'                 => 'Vesu Sales Executive % slab. 50 store Google reviews/month.',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'percent', 0.00],
                    ['80% - 89%', 80, 89.99, 'percent', 0.50],
                    ['90% - 99%', 90, 99.99, 'percent', 0.75],
                    ['100% & Above', 100, null, 'percent', 1.00],
                ],
            ],
            // 8. Service Executive & Cashier - Varachha
            [
                'policy_code'           => 'KORVIA_SERVICE_CASHIER_VARACHHA',
                'policy_name'           => 'Service Executive & Cashier - Varachha',
                'branch_id'             => $varachhaId,
                'department_id'         => null,
                'role_key'              => 'cashier_service',
                'target_basis'          => 'store_net_sales',
                'monthly_target_amount' => 10000000.00,
                'payout_mode'           => 'fixed_amount',
                'max_cap_percent'       => null,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 12.00,
                'min_google_reviews'    => 30,
                'notes'                 => 'Applied separately per eligible Service Executive & Cashier based on Varachha Store Net Sales.',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'fixed', 0],
                    ['80% - 89% (80L)', 80, 89.99, 'fixed', 4000],
                    ['90% - 99% (90L)', 90, 99.99, 'fixed', 5400],
                    ['100% - 109% (1Cr)', 100, 109.99, 'fixed', 7000],
                    ['110% - 119% (1.10Cr)', 110, 119.99, 'fixed', 8800],
                    ['120% - 149% (1.20Cr)', 120, 149.99, 'fixed', 10800],
                    ['150% - 199% (1.50Cr)', 150, 199.99, 'fixed', 15000],
                    ['200% & Above (2Cr+)', 200, null, 'fixed', 20000],
                ],
            ],
            // 9. B2B Business Development Executive
            [
                'policy_code'           => 'KORVIA_B2B_BDE',
                'policy_name'           => 'B2B Business Development Executive',
                'branch_id'             => null,
                'department_id'         => null,
                'role_key'              => 'b2b_executive',
                'target_basis'          => 'b2b_net_sales',
                'monthly_target_amount' => 500000.00,
                'payout_mode'           => 'percent_of_sales',
                'max_cap_percent'       => 2.00,
                'min_achievement_pct'   => 80.00,
                'min_gross_margin_pct'  => 0.00,
                'min_google_reviews'    => 0,
                'notes'                 => 'Individual B2B Net Sales (1.00% / 1.50% / 2.00% max). Customer payment collection required.',
                'slabs'                 => [
                    ['Below 80%', 0, 79.99, 'percent', 0.00],
                    ['80% - 89%', 80, 89.99, 'percent', 1.00],
                    ['90% - 99%', 90, 99.99, 'percent', 1.50],
                    ['100% & Above', 100, null, 'percent', 2.00],
                ],
            ],
        ];

        $policyTbl = $db->table('incentive_policies');
        $slabTbl   = $db->table('incentive_policy_slabs');

        foreach ($policies as $item) {
            $exists = $policyTbl->where('policy_code', $item['policy_code'])->get()->getRowArray();
            if ($exists) {
                continue;
            }
            $slabs = $item['slabs'];
            unset($item['slabs']);
            $item['exclude_gst'] = 1;
            $item['is_active']   = 1;
            $item['created_at']  = $now;
            $item['updated_at']  = $now;

            $policyTbl->insert($item);
            $policyId = (int) $db->insertID();

            foreach ($slabs as $idx => $s) {
                $slabTbl->insert([
                    'policy_id'           => $policyId,
                    'slab_label'          => $s[0],
                    'min_achievement_pct' => $s[1],
                    'max_achievement_pct' => $s[2],
                    'payout_type'         => $s[3],
                    'payout_value'        => $s[4],
                    'sort_order'          => $idx + 1,
                    'created_at'          => $now,
                    'updated_at'          => $now,
                ]);
            }
        }
    }
}
