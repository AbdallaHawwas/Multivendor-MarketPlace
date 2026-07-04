<?php

namespace App\Actions\Listing;

use App\Events\ListingApproved;
use App\Models\Listing;
use App\Services\ModerationService;

class ApproveListingAction
{
    public function __construct(
        private readonly ModerationService $moderation,
    ) {}

    public function execute(Listing $listing): Listing
    {
        $listing = $this->moderation->approve($listing);

        event(new ListingApproved($listing));

        return $listing;
    }
}
