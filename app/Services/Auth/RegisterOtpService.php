<?php

namespace App\Services\Auth;

use App\Models\RegistrationChallenge;
use App\Models\User;
use App\Notifications\RegistrationOtpNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class RegisterOtpService
{
    private const DefaultOtp = '1234';

    private const MaxVerifyAttempts = 5;

    private const MaxResendAttempts = 3;

    private const DecaySeconds = 60;

    public function __construct(
        private readonly SmsService $smsService,
    ) {}

    /**
     * Create and send a registration OTP challenge for the given user.
     *
     * @return array{verification_required: bool, challenge_id: string, channel: string, destination: string, expires_at: string}
     */
    public function create(User $user, ?string $deviceName, ?string $ipAddress, ?string $preferredChannel = null): array
    {
        $channel = $this->resolveChannel($user, $preferredChannel);
        $destination = $this->resolveDestination($user, $channel);
        $otp = self::DefaultOtp;

        $challenge = DB::transaction(function () use ($channel, $destination, $deviceName, $ipAddress, $otp, $user): RegistrationChallenge {
            $user->registrationChallenges()->whereNull('verified_at')->delete();

            return $user->registrationChallenges()->create([
                'channel' => $channel,
                'destination' => $destination,
                'otp_hash' => Hash::make($otp),
                'device_name' => $deviceName,
                'ip_address' => $ipAddress,
                'expires_at' => now()->addMinutes(RegistrationChallenge::OtpLifetimeMinutes),
            ]);
        });

        $this->sendOtp($channel, $destination, $otp, $user);

        return [
            'verification_required' => true,
            'challenge_id' => $challenge->getKey(),
            'channel' => $channel,
            'destination' => $this->maskDestination($destination, $channel),
            'expires_at' => $challenge->expires_at->toIso8601String(),
        ];
    }

    /**
     * Verify the registration OTP challenge and mark user account as verified.
     */
    public function verify(string $challengeId, string $otp): User
    {
        $throttleKey = "register-verify:{$challengeId}";

        $this->ensureNotRateLimited($throttleKey, self::MaxVerifyAttempts, 'otp', 'Too many verification attempts.');

        return DB::transaction(function () use ($challengeId, $otp, $throttleKey): User {
            $challenge = RegistrationChallenge::query()
                ->with('user')
                ->lockForUpdate()
                ->find($challengeId);

            if ($challenge === null || ! $challenge->isAvailable()) {
                $this->throwInvalidOtp();
            }

            if (! Hash::check($otp, $challenge->otp_hash)) {
                $challenge->increment('attempts');
                RateLimiter::hit($throttleKey, self::DecaySeconds);

                $this->throwInvalidOtp();
            }

            RateLimiter::clear($throttleKey);

            $challenge->forceFill([
                'verified_at' => now(),
                'used_at' => now(),
            ])->save();

            $user = $challenge->user;

            $this->markAsVerified($user);

            return $user;
        });
    }

    /**
     * Resend the registration OTP challenge.
     *
     * @return array{verification_required: bool, challenge_id: string, channel: string, destination: string, expires_at: string}
     */
    public function resend(string $challengeId, ?string $ipAddress = null): array
    {
        $throttleKey = "register-resend:{$challengeId}";

        $this->ensureNotRateLimited($throttleKey, self::MaxResendAttempts, 'challenge_id', 'Too many resend attempts.');

        $challenge = RegistrationChallenge::query()
            ->with('user')
            ->find($challengeId);

        if ($challenge === null || ! $challenge->isAvailable()) {
            throw ValidationException::withMessages([
                'challenge_id' => ['The verification challenge is invalid or has expired.'],
            ]);
        }

        RateLimiter::hit($throttleKey, self::DecaySeconds);

        return $this->create(
            user: $challenge->user,
            deviceName: $challenge->device_name,
            ipAddress: $ipAddress ?? $challenge->ip_address,
            preferredChannel: $challenge->channel,
        );
    }

    private function ensureNotRateLimited(string $key, int $maxAttempts, string $errorKey, string $message): void
    {
        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                $errorKey => ["{$message} Please try again in {$seconds} seconds."],
            ]);
        }
    }

    private function resolveChannel(User $user, ?string $preferredChannel): string
    {
        if ($preferredChannel !== null) {
            return $preferredChannel;
        }

        return ! empty($user->email) ? 'email' : 'phone';
    }

    private function resolveDestination(User $user, string $channel): string
    {
        return $channel === 'phone' ? (string) $user->phone : (string) $user->email;
    }

    private function sendOtp(string $channel, string $destination, string $otp, User $user): void
    {
        if ($channel === 'email') {
            $user->notify(new RegistrationOtpNotification($otp, 'email'));
        } elseif ($channel === 'phone') {
            $this->smsService->sendOtp($destination, $otp);
        }
    }

    private function markAsVerified(User $user): void
    {
        if ($user->phone !== null) {
            $user->phone_verified_at = now();
        }

        if ($user->email !== null) {
            $user->email_verified_at = now();
        }

        $user->save();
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
            'otp' => ['The verification code is invalid or has expired.'],
        ]);
    }
}
