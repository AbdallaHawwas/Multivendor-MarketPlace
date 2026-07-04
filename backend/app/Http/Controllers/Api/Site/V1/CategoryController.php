<?php

namespace App\Http\Controllers\Api\Site\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Site\CategoryResource;
use App\Http\Resources\Site\ListingResource;
use App\Services\Site\SiteCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly SiteCatalogService $catalog,
    ) {}

    public function index(): JsonResponse
    {
        $tree = $this->catalog->getCategoryTree();

        return response()->json([
            'data' => CategoryResource::collection($tree),
        ]);
    }

    public function show(string $slug, Request $request): JsonResponse
    {
        $category = $this->catalog->findCategoryByPath($slug);

        if (! $category) {
            return response()->json(['message' => 'Category not found.'], 404);
        }

        $parentSlug = explode('/', $slug)[0];
        $listings = $this->catalog->searchListings([
            'category' => $parentSlug,
            'page' => $request->integer('page', 1),
            'per_page' => $request->integer('per_page', 12),
        ]);

        return response()->json([
            'data' => new CategoryResource($category),
            'listings' => [
                'data' => $listings['data'],
                'meta' => $listings['meta'],
            ],
        ]);
    }
}
