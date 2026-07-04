<?php

namespace App\Strategies\Notifications;

use App\Models\User;

interface NotificationChannelInterface
{
    public function send(User $user, string $type, string $title, string $body, array $data = []): void;
}
