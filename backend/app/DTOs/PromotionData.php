<?php

namespace App\DTOs;

readonly class PromotionData
{
    public function __construct(
        public int $listingId,
        public int $userId,
        public string $type,
        public int $durationDays,
        public float $amount,
        public string $currency = 'SAR',
        public string $gateway = 'stripe',
    ) {}
}
