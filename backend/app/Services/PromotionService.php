<?php

namespace App\Services;

use App\DTOs\PromotionData;
use App\Enums\PromotionType;
use App\Models\Listing;
use App\Models\PromotedListing;

class PromotionService
{
    public function applyPromotion(Listing $listing, PromotionData $data, ?int $paymentId = null): PromotedListing
    {
        $startsAt = now();
        $endsAt = now()->addDays($data->durationDays);

        $promotion = PromotedListing::create([
            'listing_id' => $listing->id,
            'user_id' => $data->userId,
            'type' => $data->type,
            'starts_at' => $startsAt,
            'ends_at' => $endsAt,
            'payment_id' => $paymentId,
        ]);

        $updates = match (PromotionType::from($data->type)) {
            PromotionType::Featured => ['is_featured' => true],
            PromotionType::Highlight => ['is_highlighted' => true],
            PromotionType::Bump => ['bumped_at' => now()],
        };

        $listing->update($updates);

        return $promotion;
    }
}
