<?php

namespace App\Services\Auth;

use App\Models\LoginChallenge;
use App\Models\User;
use App\Notifications\LoginOtpNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginOtpService
{
    public function __construct(
        private AuthenticatedSessionService $authenticatedSessionService,
        private SmsService $smsService,
    ) {}

  
    public function send(string $login, string $deviceName, ?string $ipAddress): array
    {
        $user = User::query()
            ->where(function ($query) use ($login): void {
                $query->where('email', $login)
                    ->orWhere('phone', $login);
            })->first();

        // Always return success to avoid user enumeration attacks.
        if ($user === null || ! $user->isVerified()) {
            return $this->fakeResponse($login);
        }

        $channel = ! empty($user->phone) && $login === $user->phone ? 'phone' : 'email';
        $destination = $channel === 'phone' ? (string) $user->phone : (string) $user->email;

        $otp = '1234';

        $challenge = DB::transaction(function () use ($user, $channel, $destination, $deviceName, $ipAddress, $otp): LoginChallenge {
            $user->loginChallenges()->whereNull('used_at')->delete();

            return $user->loginChallenges()->create([
                'channel' => $channel,
                'destination' => $destination,
                'otp_hash' => Hash::make($otp),
                'device_name' => $deviceName,
                'ip_address' => $ipAddress,
                'expires_at' => now()->addMinutes(LoginChallenge::OtpLifetimeMinutes),
            ]);
        });

        if ($channel === 'email') {
            $user->notify(new LoginOtpNotification($otp));
        } elseif ($channel === 'phone') {
            $this->smsService->sendOtp($destination, $otp);
        }

        return [
            'challenge_id' => $challenge->getKey(),
            'channel' => $channel,
            'destination' => $this->maskDestination($destination, $channel),
            'expires_at' => $challenge->expires_at->toIso8601String(),
        ];
    }


    public function verify(string $challengeId, string $otp): array
    {
        $challenge = LoginChallenge::query()
            ->with('user')
            ->find($challengeId);

        if ($challenge === null) {
            throw ValidationException::withMessages([
                'challenge_id' => ['This login session is invalid. Please request a new login code.'],
            ]);
        }

        if (! $challenge->isAvailable()) {
            throw ValidationException::withMessages([
                'otp' => ['This login code has expired or has already been used. Please request a new one.'],
            ]);
        }

        if (! Hash::check($otp, $challenge->otp_hash)) {
            $challenge->incrementQuietly('attempts');
            $this->throwInvalidOtp();
        }

        return DB::transaction(function () use ($challenge): array {
            $challenge->forceFill([
                'verified_at' => now(),
                'used_at' => now(),
            ])->save();

            $token = $this->authenticatedSessionService->create(
                $challenge->user,
                $challenge->device_name,
                $challenge->ip_address ?? '0.0.0.0',
            );

            return [
                'user' => $challenge->user,
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
            ];
        });
    }


    private function fakeResponse(string $login): array
    {
        $channel = str_contains($login, '@') ? 'email' : 'phone';

        return [
            'challenge_id' => (string) Str::uuid(),
            'channel' => $channel,
            'destination' => $this->maskDestination($login, $channel),
            'expires_at' => now()->addMinutes(LoginChallenge::OtpLifetimeMinutes)->toIso8601String(),
        ];
    }

    private function maskDestination(string $destination, string $channel): string
    {
        if ($channel === 'email') {
            $parts = explode('@', $destination);
            if (count($parts) === 2) {
                $name = $parts[0];
                $maskedName = strlen($name) > 2
                    ? substr($name, 0, 1).str_repeat('*', max(strlen($name) - 2, 3)).substr($name, -1)
                    : $name.'***';

                return $maskedName.'@'.$parts[1];
            }
        }

        return strlen($destination) > 4
            ? substr($destination, 0, 3).str_repeat('*', max(strlen($destination) - 5, 3)).substr($destination, -2)
            : $destination;
    }

    private function throwInvalidOtp(): never
    {
        throw ValidationException::withMessages([
            'otp' => ['The code you entered is incorrect. Please double-check and try again.'],
        ]);
    }
}
