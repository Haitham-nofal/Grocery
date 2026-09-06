<?php

namespace App\Contracts\Auth;

use App\DTOs\Auth\SocialUserDto;

interface SocialAuthProviderContract
{
    /**
     * Verify the social token and return normalized user data.
     */
    public function verifyToken(string $token): SocialUserDto;
}
