<?php

namespace App\Services;

use App\DTOs\PaymentResultData;
use App\Models\Payment;
use App\Models\User;
use App\Strategies\Payments\PaymentGatewayInterface;
use Illuminate\Database\Eloquent\Model;

class PaymentService
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
    ) {}

    public function initiate(User $user, Model $payable, float $amount, string $currency = 'SAR'): PaymentResultData
    {
        $payment = Payment::create([
            'user_id' => $user->id,
            'payable_type' => $payable->getMorphClass(),
            'payable_id' => $payable->id,
            'amount' => $amount,
            'currency' => $currency,
            'gateway' => $this->gateway->name(),
            'status' => 'pending',
        ]);

        $result = $this->gateway->charge($payment);

        if ($result->success) {
            $payment->update([
                'status' => 'completed',
                'gateway_reference' => $result->gatewayReference,
                'paid_at' => now(),
                'metadata' => $result->metadata,
            ]);
        }

        return new PaymentResultData(
            success: $result->success,
            paymentId: $payment->id,
            gatewayReference: $result->gatewayReference,
            redirectUrl: $result->redirectUrl,
            message: $result->message,
            metadata: $result->metadata,
        );
    }
}
