<?php

namespace App\Actions\Search;

use App\DTOs\ListingSearchCriteria;
use App\Models\SavedSearch;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Services\NotificationService;

class RunSavedSearchAlertAction
{
    public function __construct(
        private readonly ListingRepositoryInterface $listings,
        private readonly NotificationService $notifications,
    ) {}

    public function execute(SavedSearch $savedSearch): int
    {
        if (! $savedSearch->alert_enabled) {
            return 0;
        }

        $criteria = $savedSearch->criteria;
        $searchCriteria = new ListingSearchCriteria(
            query: $criteria['query'] ?? null,
            categoryId: $criteria['category_id'] ?? null,
            cityId: $criteria['city_id'] ?? null,
            minPrice: $criteria['min_price'] ?? null,
            maxPrice: $criteria['max_price'] ?? null,
            page: 1,
            perPage: 10,
        );

        $results = $this->listings->search($searchCriteria);

        if ($results->isEmpty()) {
            return 0;
        }

        $this->notifications->notify(
            $savedSearch->user,
            'saved_search_alert',
            'New listings match your search',
            "{$results->total()} new listings found for: ".($savedSearch->name ?? 'Saved search'),
            ['saved_search_id' => $savedSearch->id, 'count' => $results->total()],
        );

        $savedSearch->update(['last_alerted_at' => now()]);

        return $results->total();
    }
}
