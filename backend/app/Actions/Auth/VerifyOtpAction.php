<?php

namespace App\Actions\Auth;

use App\Enums\UserRole;
use App\Models\Otp;
use App\Models\User;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class VerifyOtpAction
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
    ) {}

    public function execute(string $phone, string $code, ?string $name = null): User
    {
        $otp = Otp::where('phone', $phone)
            ->whereNull('verified_at')
            ->latest()
            ->first();

        if (! $otp || $otp->isExpired()) {
            throw ValidationException::withMessages(['code' => ['OTP expired or invalid.']]);
        }

        if ($otp->attempts >= 5) {
            throw ValidationException::withMessages(['code' => ['Too many attempts.']]);
        }

        if ($otp->code !== $code) {
            $otp->increment('attempts');
            throw ValidationException::withMessages(['code' => ['Invalid OTP code.']]);
        }

        $otp->update(['verified_at' => now()]);

        $user = $this->users->findByPhone($phone);

        if (! $user) {
            $user = $this->users->create([
                'phone' => $phone,
                'phone_verified_at' => now(),
                'name' => $name ?? 'User',
                'email' => "{$phone}@phone.local",
                'password' => Hash::make(str()->random(32)),
                'role' => UserRole::User,
            ]);
        } else {
            $this->users->update($user, ['phone_verified_at' => now()]);
        }

        return $user;
    }
}
