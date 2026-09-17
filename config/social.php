<?php

use App\Services\Auth\SocialProviders\GoogleAuthProvider;

return [
    /*
    |--------------------------------------------------------------------------
    | Supported Social Authentication Providers
    |--------------------------------------------------------------------------
    |
    | Map provider identifiers to their corresponding driver implementation.
    | Each driver must implement App\Contracts\Auth\SocialAuthProviderContract.
    |
    */
    'providers' => [
        'google' => GoogleAuthProvider::class,
    ],
];
