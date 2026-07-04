<?php

namespace App\Repositories\Contracts;

use App\Models\Favorite;
use Illuminate\Support\Collection;

interface FavoriteRepositoryInterface
{
    public function getForUser(int $userId): Collection;

    public function countForUser(int $userId): int;

    public function findForUser(int $userId, int $listingId): ?Favorite;

    public function add(int $userId, int $listingId): Favorite;

    public function remove(Favorite $favorite): void;
}
