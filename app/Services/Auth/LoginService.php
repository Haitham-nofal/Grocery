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

    /**
     * @param  array{email?: string, phone?: string, password: string, device_name: string}  $credentials
     */
    public function handle(array $credentials, string $ipAddress): MfaChallenge|NewAccessToken
    {
        $login = $credentials['email'] ?? $credentials['phone'];

        $user = User::query()
            ->where(function ($query) use ($login): void {
                $query->where('email', $login)
                    ->orWhere('phone', $login);
            })->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        if (! $user->isVerified()) {
            throw ValidationException::withMessages([
                'email' => ['Your account is not verified. Please verify your account before logging in.'],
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
