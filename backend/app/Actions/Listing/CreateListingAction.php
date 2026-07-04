<?php

namespace App\Actions\Listing;

use App\DTOs\ListingData;
use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Services\ListingService;

class CreateListingAction
{
    public function __construct(
        private readonly ListingService $listingService,
    ) {}

    public function execute(ListingData $data): Listing
    {
        $listing = $this->listingService->createFromDto($data);
        $listing->update(['status' => ListingStatus::Pending]);

        return $listing;
    }
}
