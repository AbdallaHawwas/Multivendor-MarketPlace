<?php

namespace App\Services;

use App\Repositories\Contracts\ConversationRepositoryInterface;
use App\Repositories\Contracts\FavoriteRepositoryInterface;
use App\Repositories\Contracts\ListingRepositoryInterface;

class UserDashboardService
{
    public function __construct(
        private readonly ListingRepositoryInterface $listings,
        private readonly ConversationRepositoryInterface $conversations,
        private readonly FavoriteRepositoryInterface $favorites,
    ) {}

    public function statsForUser(int $userId): array
    {
        return [
            'listings_count' => $this->listings->countByUser($userId),
            'messages_count' => $this->conversations->countForUser($userId),
            'favorites_count' => $this->favorites->countForUser($userId),
        ];
    }
}
