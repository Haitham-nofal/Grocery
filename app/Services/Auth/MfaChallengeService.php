<?php

namespace App\Services\Auth;

use App\Models\MfaChallenge;
use App\Models\User;
use App\Notifications\MfaOtpNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\NewAccessToken;

class MfaChallengeService
{
    public function __construct(private AuthenticatedSessionService $authenticatedSessionService) {}

    public function create(User $user, string $deviceName, string $ipAddress): MfaChallenge
    {
        $otp = (string) random_int(1000, 9999);

        $challenge = DB::transaction(function () use ($deviceName, $ipAddress, $otp, $user): MfaChallenge {
            $user->mfaChallenges()->whereNull('used_at')->delete();

            return $user->mfaChallenges()->create([
                'otp_hash' => Hash::make($otp),
                'device_name' => $deviceName,
                'ip_address' => $ipAddress,
                'expires_at' => now()->addMinutes(MfaChallenge::OtpLifetimeMinutes),
            ]);
        });

        $user->notify(new MfaOtpNotification($otp));

        return $challenge;
    }

    public function verify(string $challengeId, string $otp): NewAccessToken
    {
        $accessToken = DB::transaction(function () use ($challengeId, $otp): ?NewAccessToken {
            $challenge = MfaChallenge::query()
                ->with('user')
                ->lockForUpdate()
                ->find($challengeId);

            if ($challenge === null || ! $challenge->isAvailable()) {
                return null;
            }

            if (! Hash::check($otp, $challenge->otp_hash)) {
                $challenge->increment('attempts');

                return null;
            }

            $challenge->forceFill(['used_at' => now()])->save();

            return $this->authenticatedSessionService->create(
                $challenge->user,
                $challenge->device_name,
                $challenge->ip_address,
            );
        });

        if ($accessToken === null) {
            $this->throwInvalidOtp();
        }

        return $accessToken;
    }

    public function resend(string $challengeId, string $ipAddress): MfaChallenge
    {
        $challenge = MfaChallenge::query()
            ->with('user')
            ->find($challengeId);

        if ($challenge === null || ! $challenge->isAvailable()) {
            $this->throwInvalidChallenge();
        }

        return $this->create(
            $challenge->user,
            $challenge->device_name,
            $ipAddress,
        );
    }

    private function throwInvalidOtp(): never
    {
        throw ValidationException::withMessages([
            'otp' => ['The verification code is invalid or has expired.'],
        ]);
    }

    private function throwInvalidChallenge(): never
    {
        throw ValidationException::withMessages([
            'challenge_id' => ['The verification challenge is invalid or has expired.'],
        ]);
    }
}
