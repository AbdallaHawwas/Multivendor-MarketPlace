<?php

namespace App\Http\Controllers\Api\Site\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Site\ListingResource;
use App\Http\Resources\Site\VendorResource;
use App\Services\Site\SiteCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function __construct(
        private readonly SiteCatalogService $catalog,
    ) {}

    public function show(string $slug, Request $request): JsonResponse
    {
        $vendor = $this->catalog->findVendorBySlug($slug);

        if (! $vendor) {
            return response()->json(['message' => 'Vendor not found.'], 404);
        }

        $listings = $this->catalog->getVendorListings($vendor, $request->all());

        return response()->json([
            'data' => new VendorResource($vendor),
            'listings' => [
                'data' => ListingResource::collection($listings),
                'meta' => [
                    'current_page' => $listings->currentPage(),
                    'last_page' => $listings->lastPage(),
                    'per_page' => $listings->perPage(),
                    'total' => $listings->total(),
                ],
            ],
        ]);
    }
}
