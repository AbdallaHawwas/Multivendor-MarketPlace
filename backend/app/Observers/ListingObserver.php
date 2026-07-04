<?php

namespace App\Observers;

use App\Models\Listing;
use App\Services\ListingService;

class ListingObserver
{
    public function __construct(
        private readonly ListingService $listingService,
    ) {}

    public function updated(Listing $listing): void
    {
        if ($listing->wasChanged(['status', 'title', 'description', 'price'])) {
            $this->listingService->syncToSearch($listing);
        }
    }

    public function deleted(Listing $listing): void
    {
        app(\App\Repositories\Contracts\SearchRepositoryInterface::class)
            ->removeListing($listing->id);
    }
}
