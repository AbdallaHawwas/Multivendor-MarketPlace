<?php

namespace App\Actions\Listing;

use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\SearchRepositoryInterface;

class ExpireListingAction
{
    public function __construct(
        private readonly ListingRepositoryInterface $listings,
        private readonly SearchRepositoryInterface $search,
    ) {}

    public function execute(Listing $listing): Listing
    {
        $listing = $this->listings->update($listing, [
            'status' => ListingStatus::Expired,
        ]);

        $this->search->removeListing($listing->id);

        return $listing;
    }
}
