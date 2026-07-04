<?php

namespace Database\Seeders;

use App\Enums\ListingCondition;
use App\Enums\ListingStatus;
use App\Enums\UserRole;
use App\Enums\UserType;
use App\Models\Category;
use App\Models\City;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoListingSeeder extends Seeder
{
    public function run(): void
    {
        $city = City::where('slug', 'cairo')->first();
        $category = Category::where('slug', 'electronics')->first()
            ?? Category::whereNull('parent_id')->first();

        if (! $city || ! $category) {
            return;
        }

        $seller = User::firstOrCreate(
            ['email' => 'seller@classifieds.test'],
            [
                'name' => 'Demo Seller',
                'password' => bcrypt('password'),
                'phone' => '+201000000001',
                'phone_verified_at' => now(),
                'role' => UserRole::User,
                'type' => UserType::Individual,
                'city_id' => $city->id,
                'is_verified' => true,
            ],
        );

        $listings = [
            ['title' => 'iPhone 15 Pro Max 256GB', 'price' => 45000, 'condition' => ListingCondition::Used],
            ['title' => 'Samsung Galaxy S24 Ultra', 'price' => 38000, 'condition' => ListingCondition::Used],
            ['title' => 'MacBook Pro M3 14"', 'price' => 72000, 'condition' => ListingCondition::New],
            ['title' => 'Sony PlayStation 5', 'price' => 22000, 'condition' => ListingCondition::Used],
            ['title' => 'Dell XPS 15 Laptop', 'price' => 35000, 'condition' => ListingCondition::Used],
            ['title' => 'Apple Watch Series 9', 'price' => 12000, 'condition' => ListingCondition::New],
        ];

        foreach ($listings as $index => $data) {
            $slug = Str::slug($data['title']);

            Listing::firstOrCreate(
                ['slug' => $slug],
                [
                    'user_id' => $seller->id,
                    'category_id' => $category->id,
                    'city_id' => $city->id,
                    'title' => $data['title'],
                    'description' => "Demo listing for {$data['title']}. Contact seller for details.",
                    'price' => $data['price'],
                    'currency' => 'EGP',
                    'is_negotiable' => true,
                    'condition' => $data['condition'],
                    'status' => ListingStatus::Active,
                    'contact_phone' => '+201000000001',
                    'contact_whatsapp' => '+201000000001',
                    'views_count' => rand(10, 500),
                    'is_featured' => $index < 2,
                    'published_at' => now()->subDays(rand(1, 14)),
                    'expires_at' => now()->addDays(30),
                ],
            );
        }
    }
}
