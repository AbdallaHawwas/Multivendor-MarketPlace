<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\ListingSearchCriteria;
use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\ListingResource;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Services\CategoryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function __construct(
        private readonly CategoryService $categoryService,
        private readonly ListingRepositoryInterface $listings,
    ) {}

    public function index(): JsonResponse
    {
        $tree = $this->categoryService->getTree();

        return response()->json(['data' => $tree->map(fn ($item) => $item->toArray())->values()]);
    }

    public function show(string $slug, Request $request): JsonResponse
    {
        $category = $this->categoryService->findBySlug($slug);

        if (! $category) {
            return response()->json(['message' => 'Category not found.'], 404);
        }

        $category->load(['children', 'attributes']);

        $listings = $this->listings->search(new ListingSearchCriteria(
            categoryId: $category->id,
            page: $request->integer('page', 1),
            perPage: $request->integer('per_page', 20),
        ));

        return response()->json([
            'data' => new CategoryResource($category),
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
