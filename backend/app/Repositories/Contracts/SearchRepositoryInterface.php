<?php

namespace App\Repositories\Contracts;

use App\DTOs\ListingSearchCriteria;
use Illuminate\Support\Collection;

interface SearchRepositoryInterface
{
    public function indexListing(array $document): void;

    public function removeListing(int $listingId): void;

    public function search(ListingSearchCriteria $criteria): Collection;
}
