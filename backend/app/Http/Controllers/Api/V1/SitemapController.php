<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\ListingStatus;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SitemapController extends Controller
{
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
        $categories = Category::where('is_active', true)
            ->select('slug', 'updated_at')
            ->get()
            ->map(fn ($category) => [
                'slug' => $category->slug,
                'updated_at' => $category->updated_at?->toAtomString(),
            ]);

        return response()->json(['data' => $categories]);
    }

    public function listings(Request $request): JsonResponse
    {
        $perPage = 5000;
        $page = max(1, $request->integer('page', 1));

        $query = Listing::where('status', ListingStatus::Active)
            ->select('slug', 'updated_at')
            ->latest('updated_at');

        $total = $query->count();
        $listings = $query
            ->forPage($page, $perPage)
            ->get()
            ->map(fn ($listing) => [
                'slug' => $listing->slug,
                'updated_at' => $listing->updated_at?->toAtomString(),
            ]);

        return response()->json([
            'data' => $listings,
            'meta' => [
                'current_page' => $page,
                'last_page' => (int) ceil($total / $perPage),
                'per_page' => $perPage,
                'total' => $total,
            ],
        ]);
    }
}
