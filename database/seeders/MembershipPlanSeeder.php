<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            ['free-trial', 'Free Trial (30 days)', 0, null, 10, 5, 0, false, 'Limited', false],
            ['starter', 'Starter', 999, 9999, 50, 20, 1, false, 'Limited', true],
            ['standard', 'Standard', 1999, 19999, 100, 50, 3, false, '24 hour', true],
            ['pro', 'Pro', 2999, 29999, 150, 100, 5, true, '24 hour', true],
            ['executive', 'Executive', 4999, 49999, 250, 250, 10, true, '24 hour', true],
            ['corporate-pro', 'Corporate PRO', 9999, 99999, 500, 500, 25, true, '24 hour', true],
        ];

        foreach ($plans as $sortOrder => [$code, $name, $monthly, $yearly, $assistant, $storage, $seats, $whiteLabel, $support, $paidApps]) {
            MembershipPlan::query()->firstOrCreate(
                ['code' => $code],
                [
                    'name' => $name,
                    'monthly_price_cents' => $monthly,
                    'yearly_price_cents' => $yearly,
                    'assistant_allowance_mb' => $assistant,
                    'storage_gb' => $storage,
                    'team_seats' => $seats,
                    'white_label' => $whiteLabel,
                    'support_level' => $support,
                    'paid_app_downloads' => $paidApps,
                    'sort_order' => $sortOrder,
                    'is_available' => true,
                ],
            );
        }
    }
}
