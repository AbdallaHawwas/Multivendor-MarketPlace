<?php

namespace App\Actions\Payment;

use App\DTOs\PaymentResultData;
use App\Models\SubscriptionPlan;
use App\Models\User;
use App\Models\Vendor;
use App\Repositories\Contracts\VendorRepositoryInterface;
use App\Services\PaymentService;

class ProcessSubscriptionPaymentAction
{
    public function __construct(
        private readonly PaymentService $payments,
        private readonly VendorRepositoryInterface $vendors,
    ) {}

    public function execute(User $user, Vendor $vendor, SubscriptionPlan $plan): PaymentResultData
    {
        $result = $this->payments->initiate($user, $plan, (float) $plan->price, $plan->currency);

        if ($result->success) {
            $this->vendors->update($vendor, [
                'subscription_plan_id' => $plan->id,
                'subscription_expires_at' => now()->addDays($plan->duration_days),
            ]);
        }

        return $result;
    }
}
