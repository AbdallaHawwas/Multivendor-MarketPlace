<?php

namespace App\DTOs;

readonly class ListingData
{
    /**
     * @param  array<int, array{category_attribute_id: int, value: string}>  $attributes
     * @param  array<int, string>  $images
     */
    public function __construct(
        public int $userId,
        public int $categoryId,
        public int $cityId,
        public string $title,
        public string $description,
        public float $price,
        public string $condition,
        public ?int $vendorId = null,
        public ?int $districtId = null,
        public string $currency = 'SAR',
        public bool $isNegotiable = false,
        public ?string $contactPhone = null,
        public ?string $contactWhatsapp = null,
        public ?float $latitude = null,
        public ?float $longitude = null,
        public array $attributes = [],
        public array $images = [],
    ) {}
}
