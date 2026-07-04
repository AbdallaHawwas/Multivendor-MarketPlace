<?php

namespace App\DTOs;

readonly class PaymentResultData
{
    public function __construct(
        public bool $success,
        public ?int $paymentId = null,
        public ?string $gatewayReference = null,
        public ?string $redirectUrl = null,
        public ?string $message = null,
        public array $metadata = [],
    ) {}
}
