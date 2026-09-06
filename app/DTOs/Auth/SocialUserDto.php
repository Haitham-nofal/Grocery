<?php

namespace App\DTOs\Auth;

class SocialUserDto
{
    public function __construct(
        public readonly string $id,
        public readonly ?string $email = null,
        public readonly ?string $name = null,
        public readonly ?string $avatar = null,
        public readonly bool $emailVerified = true,
    ) {}
}
