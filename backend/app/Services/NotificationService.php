<?php

namespace App\Services;

use App\Models\AppNotification;
use App\Models\User;
use App\Strategies\Notifications\NotificationChannelInterface;
use Illuminate\Support\Collection;

class NotificationService
{
    /** @param  Collection<int, NotificationChannelInterface>  $channels */
    public function __construct(
        private readonly Collection $channels,
    ) {}

    public function notify(User $user, string $type, string $title, string $body, array $data = []): void
    {
        foreach ($this->channels as $channel) {
            $channel->send($user, $type, $title, $body, $data);
        }
    }

    public function markAsRead(AppNotification $notification): void
    {
        $notification->markAsRead();
    }

    public function getUnreadForUser(int $userId): Collection
    {
        return AppNotification::where('user_id', $userId)
            ->whereNull('read_at')
            ->latest()
            ->get();
    }
}
