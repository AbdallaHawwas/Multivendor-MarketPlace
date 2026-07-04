<?php

namespace App\Services\Site;

use App\Enums\ListingStatus;
use App\Http\Resources\Site\CategoryResource;
use App\Http\Resources\Site\ListingResource;
use App\Http\Resources\Site\UserResource;
use App\Http\Resources\Site\VendorResource;
use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use App\Models\Vendor;
use App\Repositories\Contracts\ListingRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Collection;

class SiteCatalogService
{
    public function __construct(
        private readonly ListingRepositoryInterface $listings,
    ) {}

    /**
     * @param  array<string, mixed>  $filters
     * @return array{data: AnonymousResourceCollection, meta: array<string, mixed>, related: bool}
     */
    public function searchListings(array $filters): array
    {
        $perPage = (int) ($filters['per_page'] ?? 12);
        $page = (int) ($filters['page'] ?? 1);

        $exact = $this->buildSearchQuery($filters)->paginate($perPage, ['*'], 'page', $page);

        if ($exact->total() > 0 || blank($filters['q'] ?? null)) {
            return $this->paginatedListings($exact);
        }

        $keywords = $this->extractKeywords((string) $filters['q']);
        if ($keywords === []) {
            return $this->paginatedListings($exact);
        }

        $relatedFilters = $filters;
        unset($relatedFilters['q']);
        $related = $this->buildSearchQuery($relatedFilters, $keywords)->paginate($perPage, ['*'], 'page', $page);

        return $this->paginatedListings($related, related: $related->total() > 0);
    }

    public function findListingBySlug(string $slug): ?Listing
    {
        return Listing::with(['images', 'category', 'city', 'district', 'vendor', 'user'])
            ->where('slug', $slug)
            ->where('status', ListingStatus::Active)
            ->first();
    }

    public function recordView(Listing $listing): void
    {
        $this->listings->incrementViews($listing);
    }

    /** @return Collection<int, Category> */
    public function getCategoryTree(): Collection
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return $categories->map(function (Category $category) {
            $category->listings_count = $this->countListingsForCategory($category->id);
            $category->children->each(function (Category $child) {
                $child->listings_count = $this->countListingsForCategory($child->id);
            });

            return $category;
        });
    }

    public function findCategoryByPath(string $slugPath): ?Category
    {
        $parts = array_values(array_filter(explode('/', $slugPath)));

        if ($parts === []) {
            return null;
        }

        $parent = Category::with('children')
            ->whereNull('parent_id')
            ->where('slug', $parts[0])
            ->where('is_active', true)
            ->first();

        if (! $parent) {
            return null;
        }

        if (count($parts) === 1) {
            $parent->listings_count = $this->countListingsForCategory($parent->id);

            return $parent;
        }

        $child = $parent->children->firstWhere('slug', $parts[1]);

        if (! $child) {
            $parent->listings_count = $this->countListingsForCategory($parent->id);

            return $parent;
        }

        $child->setRelation('children', collect());
        $child->listings_count = $this->countListingsForCategory($child->id);

        return $child;
    }

    public function findVendorBySlug(string $slug): ?Vendor
    {
        return Vendor::where('slug', $slug)->where('is_active', true)->first();
    }

    public function findUserById(int $id): ?User
    {
        return User::find($id);
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function getVendorListings(Vendor $vendor, array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 12);
        $page = (int) ($filters['page'] ?? 1);

        return Listing::with(['images', 'category', 'city', 'district', 'vendor', 'user'])
            ->where('vendor_id', $vendor->id)
            ->where('status', ListingStatus::Active)
            ->orderByDesc('published_at')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function getUserListings(User $user, array $filters = []): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 12);
        $page = (int) ($filters['page'] ?? 1);

        return Listing::with(['images', 'category', 'city', 'district', 'vendor', 'user'])
            ->where('user_id', $user->id)
            ->whereNull('vendor_id')
            ->where('status', ListingStatus::Active)
            ->orderByDesc('published_at')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function sitemapCategories(): Collection
    {
        return Category::where('is_active', true)
            ->whereNull('parent_id')
            ->select('slug', 'updated_at')
            ->orderBy('sort_order')
            ->get()
            ->map(fn (Category $category) => [
                'slug' => $category->slug,
                'updated_at' => $category->updated_at?->toAtomString(),
            ]);
    }

    public function sitemapListings(int $page = 1, int $perPage = 100): LengthAwarePaginator
    {
        return Listing::where('status', ListingStatus::Active)
            ->select('slug', 'updated_at', 'created_at')
            ->latest('updated_at')
            ->paginate($perPage, ['*'], 'page', $page);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @param  string[]  $keywords
     */
    private function buildSearchQuery(array $filters, array $keywords = []): Builder
    {
        $query = Listing::query()
            ->with(['images', 'category', 'city', 'district', 'vendor', 'user'])
            ->where('status', ListingStatus::Active);

        if ($keywords !== []) {
            $query->where(function (Builder $q) use ($keywords) {
                foreach ($keywords as $keyword) {
                    $q->orWhere('title', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%")
                        ->orWhereHas('city', fn (Builder $city) => $city->where('name_en', 'like', "%{$keyword}%"))
                        ->orWhereHas('category', fn (Builder $cat) => $cat
                            ->where('name_en', 'like', "%{$keyword}%")
                            ->orWhere('name_ar', 'like', "%{$keyword}%"));
                }
            });

            $relevanceParts = [];
            $bindings = [];
            foreach ($keywords as $keyword) {
                $relevanceParts[] = '(CASE WHEN title LIKE ? OR description LIKE ? THEN 1 ELSE 0 END)';
                $bindings[] = "%{$keyword}%";
                $bindings[] = "%{$keyword}%";
            }

            $query->orderByRaw('('.implode(' + ', $relevanceParts).') DESC', $bindings);
        } elseif (! blank($filters['q'] ?? null)) {
            $term = $filters['q'];
            $query->where(function (Builder $q) use ($term) {
                $q->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhereHas('city', fn (Builder $city) => $city->where('name_en', 'like', "%{$term}%"));
            });
        }

        if (! empty($filters['featured'])) {
            $query->where('is_featured', true);
        }

        if (! blank($filters['category'] ?? null)) {
            $parentSlug = explode('/', (string) $filters['category'])[0];
            $query->whereHas('category', fn (Builder $q) => $q
                ->where('slug', $parentSlug)
                ->orWhereHas('parent', fn (Builder $parent) => $parent->where('slug', $parentSlug)));
        }

        if (! blank($filters['city'] ?? null)) {
            $city = $filters['city'];
            $query->whereHas('city', fn (Builder $q) => $q->where('name_en', 'like', "%{$city}%"));
        }

        if (isset($filters['price_min'])) {
            $query->where('price', '>=', $filters['price_min']);
        }

        if (isset($filters['price_max'])) {
            $query->where('price', '<=', $filters['price_max']);
        }

        if (! blank($filters['condition'] ?? null)) {
            $query->where('condition', $filters['condition']);
        }

        match ($filters['sort'] ?? 'newest') {
            'priceAsc' => $query->orderBy('price'),
            'priceDesc' => $query->orderByDesc('price'),
            default => $query->orderByDesc('created_at'),
        };

        return $query;
    }

    /** @return string[] */
    private function extractKeywords(string $query): array
    {
        $words = preg_split('/\s+/u', mb_strtolower(trim($query))) ?: [];

        return array_values(array_unique(array_filter(
            $words,
            fn (string $word): bool => mb_strlen($word) >= 2,
        )));
    }

    private function countListingsForCategory(int $categoryId): int
    {
        $category = Category::with('children')->find($categoryId);

        if (! $category) {
            return 0;
        }

        $ids = [$category->id, ...$category->children->pluck('id')];

        return Listing::where('status', ListingStatus::Active)
            ->whereIn('category_id', $ids)
            ->count();
    }

    /**
     * @return array{data: AnonymousResourceCollection, meta: array<string, mixed>, related: bool}
     */
    private function paginatedListings(LengthAwarePaginator $results, bool $related = false): array
    {
        return [
            'data' => ListingResource::collection($results),
            'meta' => [
                'current_page' => $results->currentPage(),
                'last_page' => $results->lastPage(),
                'per_page' => $results->perPage(),
                'total' => $results->total(),
                'related' => $related,
            ],
            'related' => $related,
        ];
    }
}
