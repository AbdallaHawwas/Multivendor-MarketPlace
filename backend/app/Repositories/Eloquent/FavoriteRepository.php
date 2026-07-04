<?php

namespace App\Repositories\Eloquent;

use App\Models\Favorite;
use App\Repositories\Contracts\FavoriteRepositoryInterface;
use Illuminate\Support\Collection;

class FavoriteRepository implements FavoriteRepositoryInterface
{
    public function getForUser(int $userId): Collection
    {
        return Favorite::with(['listing.images', 'listing.category', 'listing.city'])
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function countForUser(int $userId): int
    {
        return Favorite::where('user_id', $userId)->count();
    }

    public function findForUser(int $userId, int $listingId): ?Favorite
    {
        return Favorite::where('user_id', $userId)
            ->where('listing_id', $listingId)
            ->first();
    }

    public function add(int $userId, int $listingId): Favorite
    {
        return Favorite::firstOrCreate([
            'user_id' => $userId,
            'listing_id' => $listingId,
        ]);
    }

    public function remove(Favorite $favorite): void
    {
        $favorite->delete();
    }
}
