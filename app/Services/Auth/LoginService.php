<?php

namespace App\Services\Auth;

use App\Models\MfaChallenge;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\NewAccessToken;

class LoginService
{
    public function __construct(
        private AuthenticatedSessionService $authenticatedSessionService,
        private MfaChallengeService $mfaChallengeService,
    ) {}

    public function handle(array $credentials, string $ipAddress): MfaChallenge|NewAccessToken
    {
        $login = $credentials['email'] ?? $credentials['phone'];

        $user = User::query()
            ->where(function ($query) use ($login): void {
                $query->where('email', $login)
                    ->orWhere('phone', $login);
            })->first();

        $loginField = ! empty($credentials['phone']) && empty($credentials['email']) ? 'phone' : 'email';
        $identifierLabel = $loginField === 'phone' ? 'phone number' : 'email address';

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                $loginField => ["Invalid {$identifierLabel} or password. Please check your details and try again."],
            ]);
        }

        if (! $user->isVerified()) {
            throw ValidationException::withMessages([
                $loginField => ['Your account is not verified yet. Please verify your account before logging in.'],
            ]);
        }

        if ($user->mfa_enabled) {
            return $this->mfaChallengeService->create(
                $user,
                $credentials['device_name'],
                $ipAddress,
            );
        }

        return $this->authenticatedSessionService->create(
            $user,
            $credentials['device_name'],
            $ipAddress,
        );
    }
}
