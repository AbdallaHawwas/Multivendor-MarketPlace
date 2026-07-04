<?php

namespace App\Repositories\Eloquent;

use App\DTOs\ListingSearchCriteria;
use App\Repositories\Contracts\SearchRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MeilisearchRepository implements SearchRepositoryInterface
{
    public function indexListing(array $document): void
    {
        if (! $this->isEnabled()) {
            return;
        }

        Http::withToken(config('services.meilisearch.key'))
            ->post($this->url('/indexes/listings/documents'), [$document]);
    }

    public function removeListing(int $listingId): void
    {
        if (! $this->isEnabled()) {
            return;
        }

        Http::withToken(config('services.meilisearch.key'))
            ->delete($this->url("/indexes/listings/documents/{$listingId}"));
    }

    public function search(ListingSearchCriteria $criteria): Collection
    {
        if (! $this->isEnabled()) {
            return collect();
        }

        $filters = [];
        if ($criteria->categoryId) {
            $filters[] = "category_id = {$criteria->categoryId}";
        }
        if ($criteria->cityId) {
            $filters[] = "city_id = {$criteria->cityId}";
        }
        if ($criteria->minPrice !== null) {
            $filters[] = "price >= {$criteria->minPrice}";
        }
        if ($criteria->maxPrice !== null) {
            $filters[] = "price <= {$criteria->maxPrice}";
        }

        $response = Http::withToken(config('services.meilisearch.key'))
            ->post($this->url('/indexes/listings/search'), [
                'q' => $criteria->query ?? '',
                'filter' => $filters ? implode(' AND ', $filters) : null,
                'sort' => [$this->mapSort($criteria->sort)],
                'limit' => $criteria->perPage,
                'offset' => ($criteria->page - 1) * $criteria->perPage,
            ]);

        if ($response->failed()) {
            Log::warning('Meilisearch search failed', ['body' => $response->body()]);

            return collect();
        }

        return collect($response->json('hits', []));
    }

    private function isEnabled(): bool
    {
        return (bool) config('services.meilisearch.host');
    }

    private function url(string $path): string
    {
        return rtrim(config('services.meilisearch.host'), '/').$path;
    }

    private function mapSort(string $sort): string
    {
        return match ($sort) {
            'price_asc' => 'price:asc',
            'price_desc' => 'price:desc',
            'oldest' => 'published_at:asc',
            default => 'published_at:desc',
        };
    }
}
