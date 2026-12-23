<?php

namespace Database\Seeders;

use App\Models\MembershipAddOn;
use Illuminate\Database\Seeder;

class MembershipAddOnSeeder extends Seeder
{
    public function run(): void
    {
        $addOns = [
            ['seats-5', 'seats', '+5 team seats', 5, 'seats', 1499, 14990, 'standard'],
            ['seats-10', 'seats', '+10 team seats', 10, 'seats', 2499, 24990, 'standard'],
            ['seats-15', 'seats', '+15 team seats', 15, 'seats', 3499, 34990, 'standard'],
            ['seats-25', 'seats', '+25 team seats', 25, 'seats', 4999, 49990, 'standard'],
            ['assistant-10mb', 'assistant', '+10 MB Assistant', 10, 'MB', 199, 1990, null],
            ['assistant-25mb', 'assistant', '+25 MB Assistant', 25, 'MB', 399, 3990, null],
            ['assistant-50mb', 'assistant', '+50 MB Assistant', 50, 'MB', 699, 6990, null],
            ['assistant-100mb', 'assistant', '+100 MB Assistant', 100, 'MB', 1299, 12990, null],
            ['assistant-250mb', 'assistant', '+250 MB Assistant', 250, 'MB', 2999, 29990, null],
            ['storage-10gb', 'storage', '+10 GB storage', 10, 'GB', 199, 1990, null],
            ['storage-25gb', 'storage', '+25 GB storage', 25, 'GB', 399, 3990, null],
            ['storage-50gb', 'storage', '+50 GB storage', 50, 'GB', 699, 6990, null],
            ['storage-100gb', 'storage', '+100 GB storage', 100, 'GB', 1299, 12990, null],
            ['storage-250gb', 'storage', '+250 GB storage', 250, 'GB', 2999, 29990, null],
        ];

        foreach ($addOns as $sortOrder => [$code, $category, $name, $quantity, $unit, $monthly, $yearly, $minimumPlan]) {
            MembershipAddOn::query()->firstOrCreate(
                ['code' => $code],
                [
                    'category' => $category,
                    'name' => $name,
                    'quantity' => $quantity,
                    'unit' => $unit,
                    'monthly_price_cents' => $monthly,
                    'yearly_price_cents' => $yearly,
                    'minimum_plan_code' => $minimumPlan,
                    'is_approved' => false,
                    'sort_order' => $sortOrder,
                ],
            );
        }
    }
}
