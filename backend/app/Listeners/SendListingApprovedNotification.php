<?php

namespace App\Listeners;

use App\Events\ListingApproved;
use App\Services\NotificationService;

class SendListingApprovedNotification
{
    public function __construct(
        private readonly NotificationService $notifications,
    ) {}

    public function handle(ListingApproved $event): void
    {
        $listing = $event->listing;

        $this->notifications->notify(
            $listing->user,
            'listing_approved',
            'Listing approved',
            "Your listing \"{$listing->title}\" is now live.",
            ['listing_id' => $listing->id],
        );
    }
}
