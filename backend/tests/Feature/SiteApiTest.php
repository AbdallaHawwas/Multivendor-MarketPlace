<?php

namespace Tests\Feature;

use Database\Seeders\SiteDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiteApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(SiteDemoSeeder::class);
    }

    public function test_site_listings_index_returns_demo_listings(): void
    {
        $response = $this->getJson('/api/site/v1/listings');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [['id', 'slug', 'title', 'price', 'currency', 'images']],
                'meta' => ['current_page', 'last_page', 'per_page', 'total'],
            ])
            ->assertJsonPath('meta.total', 16);
    }

    public function test_site_featured_listings_filter(): void
    {
        $response = $this->getJson('/api/site/v1/listings?featured=1&per_page=8');

        $response->assertOk()
            ->assertJsonCount(8, 'data')
            ->assertJsonPath('meta.total', 8);
    }

    public function test_site_listing_detail_by_slug(): void
    {
        $response = $this->getJson('/api/site/v1/listings/handmade-leather-bag');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'handmade-leather-bag')
            ->assertJsonPath('data.currency', 'SAR')
            ->assertJsonPath('data.vendor.slug', 'sarah-boutique');
    }

    public function test_site_categories_tree_matches_demo_structure(): void
    {
        $response = $this->getJson('/api/site/v1/categories');

        $response->assertOk()
            ->assertJsonCount(6, 'data')
            ->assertJsonPath('data.0.slug', 'fashion')
            ->assertJsonStructure([
                'data' => [['id', 'slug', 'name', 'name_ar', 'children', 'listings_count']],
            ]);
    }

    public function test_site_category_page_with_nested_slug(): void
    {
        $response = $this->getJson('/api/site/v1/categories/fashion/women');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'women')
            ->assertJsonStructure(['data', 'listings' => ['data', 'meta']]);
    }

    public function test_site_vendor_profile(): void
    {
        $response = $this->getJson('/api/site/v1/vendors/sarah-boutique');

        $response->assertOk()
            ->assertJsonPath('data.slug', 'sarah-boutique')
            ->assertJsonPath('data.verified', true)
            ->assertJsonStructure(['data', 'listings' => ['data', 'meta']]);
    }

    public function test_site_user_profile(): void
    {
        $userId = \App\Models\User::where('email', 'ahmed@site-demo.test')->value('id');

        $response = $this->getJson("/api/site/v1/users/{$userId}");

        $response->assertOk()
            ->assertJsonPath('data.name', 'Ahmed Al-Rashid')
            ->assertJsonStructure(['data', 'listings' => ['data', 'meta']]);
    }

    public function test_site_search_with_related_fallback(): void
    {
        $response = $this->getJson('/api/site/v1/listings/search?q=leather+bag');

        $response->assertOk()
            ->assertJsonPath('data.0.slug', 'handmade-leather-bag');
    }

    public function test_site_sitemap_endpoints(): void
    {
        $categories = $this->getJson('/api/site/v1/sitemap/categories');
        $categories->assertOk()->assertJsonCount(6, 'data');

        $listings = $this->getJson('/api/site/v1/sitemap/listings?page=1');
        $listings->assertOk()
            ->assertJsonPath('meta.total', 16)
            ->assertJsonStructure(['data' => [['slug', 'updated_at']], 'meta']);
    }
}
