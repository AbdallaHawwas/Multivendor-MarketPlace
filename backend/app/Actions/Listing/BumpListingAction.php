<?php

namespace App\Actions\Listing;

use App\DTOs\PromotionData;
use App\Enums\PromotionType;
use App\Models\Listing;
use App\Services\PromotionService;

class BumpListingAction
{
    public function __construct(
        private readonly PromotionService $promotions,
    ) {}

    public function execute(Listing $listing, int $userId): void
    {
        $this->promotions->applyPromotion(
            $listing,
            new PromotionData(
                listingId: $listing->id,
                userId: $userId,
                type: PromotionType::Bump->value,
                durationDays: 1,
                amount: 0,
            ),
        );
    }
}
