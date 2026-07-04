<?php

namespace App\Actions\Auth;

use App\Models\Otp;
use Illuminate\Support\Facades\Log;

class SendOtpAction
{
    public function execute(string $phone, string $purpose = 'login'): Otp
    {
        Otp::where('phone', $phone)
            ->whereNull('verified_at')
            ->where('expires_at', '>', now())
            ->delete();

        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otp = Otp::create([
            'phone' => $phone,
            'code' => $code,
            'purpose' => $purpose,
            'expires_at' => now()->addMinutes(10),
        ]);

        Log::info('OTP sent', ['phone' => $phone, 'code' => $code]);

        return $otp;
    }
}
