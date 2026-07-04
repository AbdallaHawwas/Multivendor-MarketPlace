<?php

namespace App\Http\Controllers\Api\Site\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Site\ListingResource;
use App\Http\Resources\Site\UserResource;
use App\Services\Site\SiteCatalogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly SiteCatalogService $catalog,
    ) {}

    public function show(int $id, Request $request): JsonResponse
    {
        $user = $this->catalog->findUserById($id);

        if (! $user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $listings = $this->catalog->getUserListings($user, $request->all());
        $user->listings_count = $listings->total();

        return response()->json([
            'data' => new UserResource($user),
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
