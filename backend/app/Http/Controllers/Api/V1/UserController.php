<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Users\UpdateProfileRequest;
use App\Http\Resources\ListingResource;
use App\Http\Resources\UserResource;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly ListingRepositoryInterface $listings,
    ) {}

    public function show(int $id, Request $request): JsonResponse
    {
        $user = $this->users->findById($id);

        if (! $user) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $listings = $this->listings->getActiveByUser($user->id);

        return response()->json([
            'data' => new UserResource($user),
            'listings' => [
                'data' => ListingResource::collection($listings),
                'meta' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'per_page' => $listings->count(),
                    'total' => $listings->count(),
                ],
            ],
        ]);
    }

    public function update(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->users->update($request->user(), $request->validated());

        return response()->json(['data' => new UserResource($user)]);
    }

    public function listings(Request $request): JsonResponse
    {
        $listings = $this->listings->getActiveByUser($request->user()->id);

        return response()->json(['data' => ListingResource::collection($listings)]);
    }
}
