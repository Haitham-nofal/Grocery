<?php

namespace App\Services\Auth\SocialProviders;

use App\Contracts\Auth\SocialAuthProviderContract;
use App\DTOs\Auth\SocialUserDto;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class GoogleAuthProvider implements SocialAuthProviderContract
{
    public function verifyToken(string $token): SocialUserDto
    {
        $response = Http::get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $token,
        ]);

        if (! $response->successful()) {
            throw ValidationException::withMessages([
                'token' => ['The provided Google token is invalid or expired.'],
            ]);
        }

        $data = $response->json();

        if (empty($data['sub'])) {
            throw ValidationException::withMessages([
                'token' => ['The Google token response is missing a valid user identifier.'],
            ]);
        }

        $isEmailVerified = filter_var($data['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        return new SocialUserDto(
            id: (string) $data['sub'],
            email: $data['email'] ?? null,
            name: $data['name'] ?? null,
            avatar: $data['picture'] ?? null,
            emailVerified: $isEmailVerified,
        );
    }
}
