<?php

namespace App\DTOs;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

readonly class ListingSearchResult
{
    public function __construct(
        public LengthAwarePaginator $results,
        public bool $related = false,
    ) {}
}
