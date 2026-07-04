<?php

namespace App\Services;

use App\DTOs\ListingSearchCriteria;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\SearchRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class SearchService
{
    public function __construct(
        private readonly SearchRepositoryInterface $search,
        private readonly ListingRepositoryInterface $listings,
    ) {}

    public function search(ListingSearchCriteria $criteria): LengthAwarePaginator|Collection
    {
        if (config('services.meilisearch.host')) {
            $hits = $this->search->search($criteria);
            if ($hits->isNotEmpty()) {
                return $hits;
            }
        }

        return $this->listings->search($criteria);
    }
}
