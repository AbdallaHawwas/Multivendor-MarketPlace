<?php

namespace App\Services;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Listing;
use App\Models\Message;
use App\Models\User;
use App\Repositories\Contracts\ConversationRepositoryInterface;

class MessagingService
{
    public function __construct(
        private readonly ConversationRepositoryInterface $conversations,
    ) {}

    public function startConversation(Listing $listing, User $buyer): Conversation
    {
        return $this->conversations->findOrCreate(
            $listing->id,
            $buyer->id,
            $listing->user_id,
        );
    }

    public function sendMessage(Conversation $conversation, User $sender, string $body): Message
    {
        $message = $this->conversations->createMessage($conversation, [
            'sender_id' => $sender->id,
            'body' => $body,
        ]);

        event(new MessageSent($message));

        return $message->load('sender');
    }

    public function getUserConversations(int $userId)
    {
        return $this->conversations->getForUser($userId);
    }
}
