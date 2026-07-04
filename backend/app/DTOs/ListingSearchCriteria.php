<?php

namespace App\DTOs;

readonly class ListingSearchCriteria
{
    public function __construct(
        public ?string $query = null,
        public ?int $categoryId = null,
        public ?int $cityId = null,
        public ?int $districtId = null,
        public ?float $minPrice = null,
        public ?float $maxPrice = null,
        public ?string $condition = null,
        public ?int $userId = null,
        public ?int $vendorId = null,
        public ?bool $isFeatured = null,
        public string $sort = 'newest',
        public int $page = 1,
        public int $perPage = 20,
        public array $filters = [],
        /** @var string[]|null */
        public ?array $keywords = null,
    ) {}

    public function toArray(): array
    {
        return array_filter([
            'query' => $this->query,
            'category_id' => $this->categoryId,
            'city_id' => $this->cityId,
            'district_id' => $this->districtId,
            'min_price' => $this->minPrice,
            'max_price' => $this->maxPrice,
            'condition' => $this->condition,
            'user_id' => $this->userId,
            'vendor_id' => $this->vendorId,
            'is_featured' => $this->isFeatured,
            'sort' => $this->sort,
            'page' => $this->page,
            'per_page' => $this->perPage,
            'filters' => $this->filters,
        ], fn ($value) => $value !== null);
    }
}
