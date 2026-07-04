<?php

namespace App\Repositories\Contracts;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Support\Collection;

interface ConversationRepositoryInterface
{
    public function findById(int $id): ?Conversation;

    public function findOrCreate(int $listingId, int $buyerId, int $sellerId): Conversation;

    public function getForUser(int $userId): Collection;

    public function createMessage(Conversation $conversation, array $data): Message;

    public function countForUser(int $userId): int;
}
