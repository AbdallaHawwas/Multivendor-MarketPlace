<?php

namespace App\Http\Controllers\Api\V1;

use App\DTOs\ListingSearchCriteria;
use App\Http\Controllers\Controller;
use App\Http\Requests\Vendors\StoreVendorRequest;
use App\Http\Resources\ListingResource;
use App\Http\Resources\VendorResource;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Enums\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    public function __construct(
        private readonly VendorRepositoryInterface $vendors,
        private readonly UserRepositoryInterface $users,
        private readonly ListingRepositoryInterface $listings,
    ) {}

    public function store(StoreVendorRequest $request): JsonResponse
    {
        $user = $request->user();

        if ($this->vendors->findByUserId($user->id)) {
            return response()->json(['message' => 'Vendor profile already exists.'], 422);
        }

        $vendor = $this->vendors->create([
            ...$request->validated(),
            'user_id' => $user->id,
        ]);

        $this->users->update($user, ['role' => UserRole::Vendor]);

        return response()->json(['data' => new VendorResource($vendor)], 201);
    }

    public function show(string $slug, Request $request): JsonResponse
    {
        $vendor = $this->vendors->findBySlug($slug);

        if (! $vendor) {
            return response()->json(['message' => 'Vendor not found.'], 404);
        }

        $listings = $this->listings->search(new ListingSearchCriteria(
            vendorId: $vendor->id,
            page: $request->integer('page', 1),
            perPage: $request->integer('per_page', 20),
        ));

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

    public function listings(string $slug, Request $request): JsonResponse
    {
        return $this->show($slug, $request);
    }
}
