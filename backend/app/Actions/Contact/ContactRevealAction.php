<?php

namespace App\Actions\Contact;

use App\Models\ContactReveal;
use App\Models\Listing;
use App\Models\User;

class ContactRevealAction
{
    public function execute(User $user, Listing $listing, ?string $ipAddress = null): array
    {
        ContactReveal::create([
            'user_id' => $user->id,
            'listing_id' => $listing->id,
            'ip_address' => $ipAddress,
        ]);

        return [
            'phone' => $listing->contact_phone ?? $listing->user->phone,
            'whatsapp' => $listing->contact_whatsapp,
        ];
    }
}
