<?php

namespace App\Strategies\Notifications;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class PushChannel implements NotificationChannelInterface
{
    public function send(User $user, string $type, string $title, string $body, array $data = []): void
    {
        Log::info('Push notification', [
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'data' => $data,
        ]);
    }
}
