<?php

namespace App\Strategies\Notifications;

use App\Models\User;
use Illuminate\Support\Facades\Mail;

class EmailChannel implements NotificationChannelInterface
{
    public function send(User $user, string $type, string $title, string $body, array $data = []): void
    {
        if (! $user->email) {
            return;
        }

        Mail::raw($body, function ($message) use ($user, $title) {
            $message->to($user->email)->subject($title);
        });
    }
}
