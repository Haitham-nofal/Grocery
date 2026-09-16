<?php

namespace App\Services\Auth;

use App\Models\RegistrationChallenge;
use App\Models\User;
use App\Notifications\RegistrationOtpNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RegisterOtpService
{
    public function __construct(
        private AuthenticatedSessionService $authenticatedSessionService,
        private SmsService $smsService,
    ) {}

    /**
     * @return array{verification_required: bool, challenge_id: string, channel: string, destination: string, expires_at: string}
     */
    public function create(User $user, ?string $deviceName, ?string $ipAddress, ?string $preferredChannel = null): array
    {
        $channel = $preferredChannel;

        if ($channel === null) {
            $channel = ! empty($user->phone) && empty($user->email) ? 'phone' : 'email';
        }

        $destination = $channel === 'phone' ? (string) $user->phone : (string) $user->email;

        $otp = '1234';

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

        if ($channel === 'email') {
            $user->notify(new RegistrationOtpNotification($otp, 'email'));
        } elseif ($channel === 'phone') {
            $this->smsService->sendOtp($destination, $otp);
        }

        return [
            'verification_required' => true,
            'challenge_id' => $challenge->getKey(),
            'channel' => $channel,
            'destination' => $this->maskDestination($destination, $channel),
            'expires_at' => $challenge->expires_at->toIso8601String(),
        ];
    }

    /**
     * @return array{user: User, token: string, token_type: string}
     */
    public function verify(string $challengeId, string $otp): array
    {
        return DB::transaction(function () use ($challengeId, $otp): array {
            $challenge = RegistrationChallenge::query()
                ->with('user')
                ->lockForUpdate()
                ->find($challengeId);

            if ($challenge === null || ! $challenge->isAvailable()) {
                $this->throwInvalidOtp();
            }

            if (! Hash::check($otp, $challenge->otp_hash)) {
                $challenge->increment('attempts');

                $this->throwInvalidOtp();
            }

            $challenge->forceFill([
                'verified_at' => now(),
                'used_at' => now(),
            ])->save();

            $user = $challenge->user;

            if ($challenge->channel === 'phone') {
                $user->phone_verified_at = now();
            } else {
                $user->email_verified_at = now();
            }

            $user->save();

            $deviceName = ! empty($challenge->device_name) ? $challenge->device_name : 'Mobile App';

            $token = $this->authenticatedSessionService->create(
                $user,
                $deviceName,
                $challenge->ip_address ?? '0.0.0.0',
            );

            return [
                'user' => $user,
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
            ];
        });
    }

    /**
     * @return array{verification_required: bool, challenge_id: string, channel: string, destination: string, expires_at: string}
     */
    public function resend(string $challengeId, ?string $ipAddress = null): array
    {
        $challenge = RegistrationChallenge::query()
            ->with('user')
            ->find($challengeId);

        if ($challenge === null || ! $challenge->isAvailable()) {
            throw ValidationException::withMessages([
                'challenge_id' => ['The verification challenge is invalid or has expired.'],
            ]);
        }

        return $this->create(
            $challenge->user,
            $challenge->device_name,
            $ipAddress ?? $challenge->ip_address,
            $challenge->channel,
        );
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

    private function throwInvalidOtp(): never
    {
        throw ValidationException::withMessages([
            'otp' => ['The verification code is invalid or has expired.'],
        ]);
    }
}
