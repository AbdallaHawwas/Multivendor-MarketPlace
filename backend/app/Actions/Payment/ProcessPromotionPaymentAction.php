<?php

namespace App\Actions\Payment;

use App\DTOs\PaymentResultData;
use App\DTOs\PromotionData;
use App\Models\Listing;
use App\Models\User;
use App\Services\PaymentService;
use App\Services\PromotionService;

class ProcessPromotionPaymentAction
{
    public function __construct(
        private readonly PaymentService $payments,
        private readonly PromotionService $promotions,
    ) {}

    public function execute(User $user, Listing $listing, PromotionData $data): PaymentResultData
    {
        $result = $this->payments->initiate($user, $listing, $data->amount, $data->currency);

        if ($result->success) {
            $this->promotions->applyPromotion($listing, $data, $result->paymentId);
        }

        return $result;
    }
}
