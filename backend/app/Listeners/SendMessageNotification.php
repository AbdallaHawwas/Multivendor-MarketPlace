<?php

namespace App\Listeners;

use App\Events\MessageSent;
use App\Services\NotificationService;

class SendMessageNotification
{
    public function __construct(
        private readonly NotificationService $notifications,
    ) {}

    public function handle(MessageSent $event): void
    {
        $message = $event->message->load(['conversation.buyer', 'conversation.seller', 'sender']);
        $conversation = $message->conversation;
        $recipient = $message->sender_id === $conversation->buyer_id
            ? $conversation->seller
            : $conversation->buyer;

        $this->notifications->notify(
            $recipient,
            'new_message',
            'New message',
            \Illuminate\Support\Str::limit($message->body, 100),
            [
                'conversation_id' => $conversation->id,
                'message_id' => $message->id,
            ],
        );
    }
}
