<?php

namespace App\Repositories\Eloquent;

use App\Models\Conversation;
use App\Models\Message;
use App\Repositories\Contracts\ConversationRepositoryInterface;
use Illuminate\Support\Collection;

class ConversationRepository implements ConversationRepositoryInterface
{
    public function findById(int $id): ?Conversation
    {
        return Conversation::with(['listing', 'buyer', 'seller', 'messages.sender'])->find($id);
    }

    public function findOrCreate(int $listingId, int $buyerId, int $sellerId): Conversation
    {
        return Conversation::firstOrCreate(
            ['listing_id' => $listingId, 'buyer_id' => $buyerId],
            ['seller_id' => $sellerId],
        );
    }

    public function getForUser(int $userId): Collection
    {
        return Conversation::with(['listing.images', 'buyer', 'seller'])
            ->where(function ($q) use ($userId) {
                $q->where('buyer_id', $userId)->orWhere('seller_id', $userId);
            })
            ->orderByDesc('last_message_at')
            ->get();
    }

    public function createMessage(Conversation $conversation, array $data): Message
    {
        $message = $conversation->messages()->create($data);
        $conversation->update(['last_message_at' => now()]);

        return $message;
    }

    public function countForUser(int $userId): int
    {
        return Conversation::where(function ($q) use ($userId) {
            $q->where('buyer_id', $userId)->orWhere('seller_id', $userId);
        })->count();
    }
}
