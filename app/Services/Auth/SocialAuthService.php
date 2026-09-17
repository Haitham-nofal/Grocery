<?php

namespace App\Services\Auth;

use App\Contracts\Auth\SocialAuthProviderContract;
use App\Models\Role;
use App\Models\SocialAccount;
use App\Models\User;
use App\Services\Auth\SocialProviders\GoogleAuthProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SocialAuthService
{
    /**
     * @var array<string, class-string<SocialAuthProviderContract>>
     */
    private array $providers = [
        'google' => GoogleAuthProvider::class,
    ];

    public function __construct(
        private AuthenticatedSessionService $authenticatedSessionService,
    ) {}

    /**
     * @param  array{token: string, device_name?: ?string}  $data
     * @return array{user: User, token: string, token_type: string}
     */
    public function handle(string $providerName, array $data, string $ipAddress): array
    {
        $provider = $this->resolveProvider($providerName);
        $socialUser = $provider->verifyToken($data['token']);

        return DB::transaction(function () use ($data, $ipAddress, $providerName, $socialUser): array {
            $socialAccount = SocialAccount::query()
                ->with('user')
                ->where('provider', $providerName)
                ->where('provider_id', $socialUser->id)
                ->first();

            if ($socialAccount !== null) {
                $user = $socialAccount->user;
            } else {
                $user = null;

                if (! empty($socialUser->email)) {
                    $user = User::query()->where('email', $socialUser->email)->first();
                }

                if ($user === null) {
                    $role = Role::firstOrCreate(['name' => 'customer']);

                    $user = User::create([
                        'name' => $socialUser->name ?: 'Social User',
                        'email' => $socialUser->email,
                        'phone' => null,
                        'password' => Hash::make(Str::random(32)),
                        'email_verified_at' => $socialUser->emailVerified ? now() : null,
                        'mfa_enabled' => false,
                    ]);
                    $user->assignRole('customer');
                }

                $user->socialAccounts()->create([
                    'provider' => $providerName,
                    'provider_id' => $socialUser->id,
                ]);
            }

            $deviceName = ! empty($data['device_name']) ? $data['device_name'] : 'Mobile App';

            $token = $this->authenticatedSessionService->create(
                $user,
                $deviceName,
                $ipAddress,
            );

            return [
                'user' => $user,
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
            ];
        });
    }

    private function resolveProvider(string $providerName): SocialAuthProviderContract
    {
        $providerClass = $this->providers[strtolower($providerName)] ?? null;

        if ($providerClass === null) {
            throw ValidationException::withMessages([
                'provider' => ["The social provider '{$providerName}' is not supported."],
            ]);
        }

        return app($providerClass);
    }
}
