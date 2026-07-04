<?php

namespace App\Repositories\Contracts;

use App\DTOs\ListingSearchCriteria;
use App\Enums\ListingStatus;
use App\Models\Listing;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface ListingRepositoryInterface
{
    public function query(): Builder;

    public function findById(int $id): ?Listing;

    public function findBySlug(string $slug): ?Listing;

    public function create(array $data): Listing;

    public function update(Listing $listing, array $data): Listing;

    public function search(ListingSearchCriteria $criteria): LengthAwarePaginator;

    public function getActiveByUser(int $userId): Collection;

    public function getByUser(int $userId): Collection;

    public function countByUser(int $userId): int;

    public function countByVendor(int $vendorId): int;

    public function getExpired(): Collection;

    public function getPending(): Collection;

    public function countByStatus(ListingStatus $status): int;

    public function countPublishedSince(\Illuminate\Support\Carbon $since): int;

    public function incrementViews(Listing $listing): void;
}
