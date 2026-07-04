<?php

namespace App\Strategies\Payments;

use App\DTOs\PaymentResultData;
use App\Models\Payment;

interface PaymentGatewayInterface
{
    public function name(): string;

    public function charge(Payment $payment): PaymentResultData;
}
