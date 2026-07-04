<?php

namespace Tests\Feature;

use App\Enums\ListingCondition;
use App\Enums\ListingStatus;
use App\Models\Category;
use App\Models\City;
use App\Models\Country;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListingApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_listings_index_returns_paginated_response(): void
    {
        $user = User::factory()->create();
        $country = Country::create([
            'name_ar' => 'مصر',
            'name_en' => 'Egypt',
            'code' => 'EGY',
        ]);
        $city = City::create([
            'country_id' => $country->id,
            'name_ar' => 'القاهرة',
            'name_en' => 'Cairo',
            'slug' => 'cairo',
        ]);
        $category = Category::create([
            'name_ar' => 'إلكترونيات',
            'name_en' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);

        Listing::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'city_id' => $city->id,
            'title' => 'Test Phone',
            'slug' => 'test-phone',
            'description' => 'A test listing',
            'price' => 1000,
            'currency' => 'EGP',
            'condition' => ListingCondition::Used,
            'status' => ListingStatus::Active,
            'published_at' => now(),
        ]);

        $response = $this->getJson('/api/v1/listings');

        $response->assertOk()
            ->assertJsonStructure(['data', 'meta' => ['current_page', 'total']]);
    }
}
