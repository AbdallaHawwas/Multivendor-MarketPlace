<?php

namespace Database\Seeders;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Seeder;

class SubscriptionPlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'bronze',
                'name_en' => 'Bronze',
                'name_ar' => 'برونز',
                'price' => 99,
                'max_listings' => 10,
                'featured_credits' => 1,
                'bump_credits' => 2,
            ],
            [
                'slug' => 'silver',
                'name_en' => 'Silver',
                'name_ar' => 'فضي',
                'price' => 199,
                'max_listings' => 25,
                'featured_credits' => 3,
                'bump_credits' => 5,
            ],
            [
                'slug' => 'gold',
                'name_en' => 'Gold',
                'name_ar' => 'ذهبي',
                'price' => 399,
                'max_listings' => 100,
                'featured_credits' => 10,
                'bump_credits' => 15,
            ],
        ];

        foreach ($plans as $index => $plan) {
            SubscriptionPlan::updateOrCreate(
                ['slug' => $plan['slug']],
                [
                    'name_en' => $plan['name_en'],
                    'name_ar' => $plan['name_ar'],
                    'description' => "{$plan['name_en']} vendor plan",
                    'price' => $plan['price'],
                    'currency' => 'SAR',
                    'duration_days' => 30,
                    'max_listings' => $plan['max_listings'],
                    'featured_credits' => $plan['featured_credits'],
                    'bump_credits' => $plan['bump_credits'],
                    'features' => ['analytics' => true, 'priority_support' => $plan['slug'] === 'gold'],
                    'is_active' => true,
                    'sort_order' => $index,
                ],
            );
        }
    }
}
