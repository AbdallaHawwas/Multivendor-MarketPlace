<?php

namespace App\Http\Controllers\Api\Site\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Site\SearchListingRequest;
use App\Http\Resources\Site\ListingResource;
use App\Services\Site\SiteCatalogService;
use Illuminate\Http\JsonResponse;

class ListingController extends Controller
{
    public function __construct(
        private readonly SiteCatalogService $catalog,
    ) {}

    public function index(SearchListingRequest $request): JsonResponse
    {
        return $this->searchResponse($request);
    }

    public function search(SearchListingRequest $request): JsonResponse
    {
        return $this->searchResponse($request);
    }

    public function show(string $slug): JsonResponse
    {
        $listing = $this->catalog->findListingBySlug($slug);

        if (! $listing) {
            return response()->json(['message' => 'Listing not found.'], 404);
        }

        $this->catalog->recordView($listing);

        return response()->json(['data' => new ListingResource($listing)]);
    }

    private function searchResponse(SearchListingRequest $request): JsonResponse
    {
        $result = $this->catalog->searchListings($request->validated());

        return response()->json([
            'data' => $result['data'],
            'meta' => $result['meta'],
        ]);
    }
}
