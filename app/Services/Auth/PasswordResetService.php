<?php

namespace App\Services\Auth;

use App\Models\PasswordResetChallenge;
use App\Models\User;
use App\Notifications\PasswordResetOtpNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PasswordResetService
{
    /**
     * @param  array{email?: ?string, phone?: ?string}  $data
     * @return array{challenge_id: string, channel: string, destination: string, expires_at: string}
     */
    public function sendOtp(array $data, string $ipAddress): array
    {
        $identifier = $data['email'] ?? $data['phone'] ?? null;

        $user = User::query()
            ->where(function ($query) use ($identifier): void {
                $query->where('email', $identifier)
                    ->orWhere('phone', $identifier);
            })
            ->first();

        if ($user === null) {
            throw ValidationException::withMessages([
                'email' => ['No account was found with the provided information.'],
            ]);
        }

        $channel = ! empty($data['email']) ? 'email' : 'phone';
        $destination = $channel === 'email' ? ($user->email ?? $data['email']) : ($user->phone ?? $data['phone']);

        $otp = (string) random_int(1000, 9999);

        $challenge = DB::transaction(function () use ($channel, $destination, $otp, $user): PasswordResetChallenge {
            $user->passwordResetChallenges()->whereNull('used_at')->delete();

            return $user->passwordResetChallenges()->create([
                'channel' => $channel,
                'destination' => $destination,
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(PasswordResetChallenge::OtpLifetimeMinutes),
            ]);
        });

        if ($channel === 'email' && $user->email) {
            $user->notify(new PasswordResetOtpNotification($otp));
        }

        return [
            'challenge_id' => $challenge->getKey(),
            'channel' => $channel,
            'destination' => $this->maskDestination($destination, $channel),
            'expires_at' => $challenge->expires_at->toIso8601String(),
        ];
    }

    /**
     * @return array{challenge_id: string, channel: string, destination: string, expires_at: string}
     */
    public function resendOtp(string $challengeId, string $ipAddress): array
    {
        $challenge = PasswordResetChallenge::query()
            ->with('user')
            ->find($challengeId);

        if ($challenge === null || ! $challenge->isAvailable()) {
            throw ValidationException::withMessages([
                'challenge_id' => ['The verification challenge is invalid or has expired.'],
            ]);
        }

        $otp = (string) random_int(1000, 9999);

        $newChallenge = DB::transaction(function () use ($challenge, $otp): PasswordResetChallenge {
            $user = $challenge->user;
            $user->passwordResetChallenges()->whereNull('used_at')->delete();

            return $user->passwordResetChallenges()->create([
                'channel' => $challenge->channel,
                'destination' => $challenge->destination,
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(PasswordResetChallenge::OtpLifetimeMinutes),
            ]);
        });

        if ($challenge->channel === 'email' && $challenge->user->email) {
            $challenge->user->notify(new PasswordResetOtpNotification($otp));
        }

        return [
            'challenge_id' => $newChallenge->getKey(),
            'channel' => $newChallenge->channel,
            'destination' => $this->maskDestination($newChallenge->destination, $newChallenge->channel),
            'expires_at' => $newChallenge->expires_at->toIso8601String(),
        ];
    }

    /**
     * @return array{challenge_id: string, reset_token: string}
     */
    public function verifyOtp(string $challengeId, string $otp): array
    {
        return DB::transaction(function () use ($challengeId, $otp): array {
            $challenge = PasswordResetChallenge::query()
                ->lockForUpdate()
                ->find($challengeId);

            if ($challenge === null || ! $challenge->isAvailable()) {
                throw ValidationException::withMessages([
                    'otp' => ['The verification code is invalid or has expired.'],
                ]);
            }

            if (! Hash::check($otp, $challenge->otp_hash)) {
                $challenge->increment('attempts');

                throw ValidationException::withMessages([
                    'otp' => ['The verification code is invalid or has expired.'],
                ]);
            }

            $resetToken = Str::random(64);

            $challenge->forceFill([
                'verified_at' => now(),
                'reset_token' => $resetToken,
            ])->save();

            return [
                'challenge_id' => $challenge->getKey(),
                'reset_token' => $resetToken,
            ];
        });
    }

    /**
     * @param  array{challenge_id: string, reset_token: string, password: string}  $data
     */
    public function resetPassword(array $data): void
    {
        DB::transaction(function () use ($data): void {
            $challenge = PasswordResetChallenge::query()
                ->with('user')
                ->lockForUpdate()
                ->find($data['challenge_id']);

            if ($challenge === null || ! $challenge->isVerifiedAndReady() || $challenge->reset_token !== $data['reset_token']) {
                throw ValidationException::withMessages([
                    'reset_token' => ['The reset token is invalid or has expired.'],
                ]);
            }

            $user = $challenge->user;
            $user->forceFill([
                'password' => Hash::make($data['password']),
            ])->save();

            $challenge->forceFill([
                'used_at' => now(),
            ])->save();
        });
    }

    private function maskDestination(string $destination, string $channel): string
    {
        if ($channel === 'email') {
            $parts = explode('@', $destination);
            if (count($parts) === 2) {
                $name = $parts[0];
                $maskedName = strlen($name) > 2 ? substr($name, 0, 1).str_repeat('*', max(strlen($name) - 2, 3)).substr($name, -1) : $name.'***';

                return $maskedName.'@'.$parts[1];
            }
        }

        return strlen($destination) > 4
            ? substr($destination, 0, 3).str_repeat('*', max(strlen($destination) - 5, 3)).substr($destination, -2)
            : $destination;
    }
}
