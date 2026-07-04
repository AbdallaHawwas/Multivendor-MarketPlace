<?php

namespace App\Http\Controllers\Api\Site\V1;

use App\Http\Controllers\Controller;
use App\Services\Site\SiteCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
    public function __construct(
        private readonly SiteCatalogService $catalog,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => [
                'categories' => '/sitemap/categories',
                'listings' => '/sitemap/listings',
            ],
        ]);
    }

    public function categories(): JsonResponse
    {
        return response()->json([
            'data' => $this->catalog->sitemapCategories(),
        ]);
    }

    public function listings(Request $request): JsonResponse
    {
        $page = max(1, $request->integer('page', 1));
        $results = $this->catalog->sitemapListings($page);

        return response()->json([
            'data' => $results->map(fn ($listing) => [
                'slug' => $listing->slug,
                'updated_at' => ($listing->updated_at ?? $listing->created_at)?->toAtomString(),
            ]),
            'meta' => [
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
                'per_page' => $results->perPage(),
                'total' => $results->total(),
            ],
        ]);
    }
}
