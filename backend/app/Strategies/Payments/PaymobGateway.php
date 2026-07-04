<?php

namespace App\Strategies\Payments;

use App\DTOs\PaymentResultData;
use App\Models\Payment;

class PaymobGateway implements PaymentGatewayInterface
{
    public function name(): string
    {
        return 'paymob';
    }

    public function charge(Payment $payment): PaymentResultData
    {
        $reference = 'paymob_'.uniqid();

        return new PaymentResultData(
            success: true,
            gatewayReference: $reference,
            redirectUrl: config('services.paymob.checkout_url'),
            message: 'Payment initiated via Paymob',
            metadata: ['gateway' => 'paymob', 'payment_id' => $payment->id],
        );
    }
}
