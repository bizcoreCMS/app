<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PublicWebsiteSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            MembershipPlanSeeder::class,
            MembershipAddOnSeeder::class,
            PublicPageSeeder::class,
        ]);
    }
}
