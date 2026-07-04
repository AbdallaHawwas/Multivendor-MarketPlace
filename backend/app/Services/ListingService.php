<?php

namespace App\Services;

use App\DTOs\ListingData;
use App\DTOs\ListingSearchCriteria;
use App\DTOs\ListingSearchResult;
use App\Models\Listing;
use App\Repositories\Contracts\ListingRepositoryInterface;
use App\Repositories\Contracts\SearchRepositoryInterface;
use Illuminate\Support\Str;

class ListingService
{
    public function __construct(
        private readonly ListingRepositoryInterface $listings,
        private readonly SearchRepositoryInterface $search,
    ) {}

    public function find(int $id): ?Listing
    {
        return $this->listings->findById($id);
    }

    public function findBySlug(string $slug): ?Listing
    {
        return $this->listings->findBySlug($slug);
    }

    public function search(ListingSearchCriteria $criteria): ListingSearchResult
    {
        $exact = $this->listings->search($criteria);

        if ($exact->total() > 0 || blank($criteria->query)) {
            return new ListingSearchResult($exact);
        }

        $keywords = $this->extractKeywords($criteria->query);
        if ($keywords === []) {
            return new ListingSearchResult($exact);
        }

        $relatedCriteria = new ListingSearchCriteria(
            query: null,
            categoryId: $criteria->categoryId,
            cityId: $criteria->cityId,
            districtId: $criteria->districtId,
            minPrice: $criteria->minPrice,
            maxPrice: $criteria->maxPrice,
            condition: $criteria->condition,
            userId: $criteria->userId,
            vendorId: $criteria->vendorId,
            isFeatured: $criteria->isFeatured,
            sort: $criteria->sort,
            page: $criteria->page,
            perPage: $criteria->perPage,
            filters: $criteria->filters,
            keywords: $keywords,
        );

        $related = $this->listings->search($relatedCriteria);

        return new ListingSearchResult($related, related: $related->total() > 0);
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

    public function createFromDto(ListingData $data): Listing
    {
        $listing = $this->listings->create([
            'user_id' => $data->userId,
            'vendor_id' => $data->vendorId,
            'category_id' => $data->categoryId,
            'city_id' => $data->cityId,
            'district_id' => $data->districtId,
            'title' => $data->title,
            'slug' => $this->generateUniqueSlug($data->title),
            'description' => $data->description,
            'price' => $data->price,
            'currency' => $data->currency,
            'is_negotiable' => $data->isNegotiable,
            'condition' => $data->condition,
            'contact_phone' => $data->contactPhone,
            'contact_whatsapp' => $data->contactWhatsapp,
            'latitude' => $data->latitude,
            'longitude' => $data->longitude,
        ]);

        foreach ($data->attributes as $attribute) {
            $listing->attributeValues()->create($attribute);
        }

        foreach ($data->images as $index => $path) {
            $listing->images()->create([
                'path' => $path,
                'is_primary' => $index === 0,
                'sort_order' => $index,
            ]);
        }

        $this->syncToSearch($listing);

        return $listing->load(['images', 'attributeValues']);
    }

    public function recordView(Listing $listing): void
    {
        $this->listings->incrementViews($listing);
    }

    public function syncToSearch(Listing $listing): void
    {
        $listing->load(['category', 'city']);

        $this->search->indexListing([
            'id' => $listing->id,
            'title' => $listing->title,
            'description' => $listing->description,
            'price' => (float) $listing->price,
            'category_id' => $listing->category_id,
            'city_id' => $listing->city_id,
            'status' => $listing->status->value,
            'published_at' => $listing->published_at?->timestamp,
        ]);
    }

    private function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $counter = 1;

        while ($this->listings->findBySlug($slug)) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
