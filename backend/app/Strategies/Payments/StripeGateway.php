<?php

namespace App\Strategies\Payments;

use App\DTOs\PaymentResultData;
use App\Models\Payment;

class StripeGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'stripe';
    }

    public function charge(Payment $payment): PaymentResultData
    {
        $reference = 'stripe_'.uniqid();

        return new PaymentResultData(
            success: true,
            gatewayReference: $reference,
            redirectUrl: config('services.stripe.checkout_url'),
            message: 'Payment initiated via Stripe',
            metadata: ['gateway' => 'stripe', 'payment_id' => $payment->id],
        );
    }
}
