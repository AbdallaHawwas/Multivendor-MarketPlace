<?php

namespace App\Repositories\Eloquent;

use App\DTOs\ListingSearchCriteria;
use App\Enums\ListingStatus;
use App\Models\Listing;
use App\Repositories\Contracts\ListingRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class ListingRepository implements ListingRepositoryInterface
{
    public function query(): Builder
    {
        return Listing::query();
    }

    public function findById(int $id): ?Listing
    {
        return Listing::with(['images', 'category', 'city', 'district', 'user', 'attributeValues.categoryAttribute'])
            ->find($id);
    }

    public function findBySlug(string $slug): ?Listing
    {
        return Listing::with(['images', 'category', 'city', 'district', 'user', 'attributeValues.categoryAttribute'])
            ->where('slug', $slug)
            ->first();
    }

    public function create(array $data): Listing
    {
        return Listing::create($data);
    }

    public function update(Listing $listing, array $data): Listing
    {
        $listing->update($data);

        return $listing->fresh();
    }

    public function search(ListingSearchCriteria $criteria): LengthAwarePaginator
    {
        $query = $this->buildSearchQuery($criteria);

        return $query->paginate($criteria->perPage, ['*'], 'page', $criteria->page);
    }

    private function buildSearchQuery(ListingSearchCriteria $criteria): Builder
    {
        $query = Listing::query()
            ->with(['images', 'category', 'city'])
            ->where('status', ListingStatus::Active);

        if ($criteria->keywords) {
            $query->where(function ($q) use ($criteria) {
                foreach ($criteria->keywords as $keyword) {
                    $q->orWhere('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                }
            });

            $relevanceParts = [];
            $bindings = [];
            foreach ($criteria->keywords as $keyword) {
                $relevanceParts[] = '(CASE WHEN title LIKE ? OR description LIKE ? THEN 1 ELSE 0 END)';
                $bindings[] = "%{$keyword}%";
                $bindings[] = "%{$keyword}%";
            }

            $query->orderByRaw('('.implode(' + ', $relevanceParts).') DESC', $bindings);
        } elseif ($criteria->query) {
            $query->where(function ($q) use ($criteria) {
                $q->where('title', 'like', "%{$criteria->query}%")
                    ->orWhere('description', 'like', "%{$criteria->query}%");
            });
        }

        if ($criteria->categoryId) {
            $query->where('category_id', $criteria->categoryId);
        }

        if ($criteria->cityId) {
            $query->where('city_id', $criteria->cityId);
        }

        if ($criteria->districtId) {
            $query->where('district_id', $criteria->districtId);
        }

        if ($criteria->minPrice !== null) {
            $query->where('price', '>=', $criteria->minPrice);
        }

        if ($criteria->maxPrice !== null) {
            $query->where('price', '<=', $criteria->maxPrice);
        }

        if ($criteria->condition) {
            $query->where('condition', $criteria->condition);
        }

        if ($criteria->userId) {
            $query->where('user_id', $criteria->userId);
        }

        if ($criteria->vendorId) {
            $query->where('vendor_id', $criteria->vendorId);
        }

        if ($criteria->isFeatured !== null) {
            $query->where('is_featured', $criteria->isFeatured);
        }

        match ($criteria->sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'oldest' => $query->orderBy('published_at'),
            default => $query->orderByDesc('bumped_at')->orderByDesc('published_at'),
        };

        return $query;
    }

    public function getActiveByUser(int $userId): Collection
    {
        return Listing::where('user_id', $userId)
            ->where('status', ListingStatus::Active)
            ->with('images')
            ->latest()
            ->get();
    }

    public function getByUser(int $userId): Collection
    {
        return Listing::where('user_id', $userId)
            ->with(['images', 'category', 'city'])
            ->latest()
            ->get();
    }

    public function countByUser(int $userId): int
    {
        return Listing::where('user_id', $userId)->count();
    }

    public function countByVendor(int $vendorId): int
    {
        return Listing::where('vendor_id', $vendorId)->count();
    }

    public function getExpired(): Collection
    {
        return Listing::where('status', ListingStatus::Active)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->get();
    }

    public function getPending(): Collection
    {
        return Listing::where('status', ListingStatus::Pending)
            ->with(['user', 'category', 'city', 'images'])
            ->latest()
            ->get();
    }

    public function countByStatus(ListingStatus $status): int
    {
        return Listing::where('status', $status)->count();
    }

    public function countPublishedSince(Carbon $since): int
    {
        return Listing::whereNotNull('published_at')
            ->where('published_at', '>=', $since)
            ->count();
    }

    public function incrementViews(Listing $listing): void
    {
        $listing->increment('views_count');
    }
}
