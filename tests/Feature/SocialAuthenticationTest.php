<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(LazilyRefreshDatabase::class);

it('returns 422 when social token is missing', function () {
    $this->postJson('/api/auth/google')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['token' => 'The authentication token is required.']);
});

it('returns 422 when provider is unsupported', function () {
    $this->postJson('/api/auth/social/unsupported_provider', [
        'token' => 'some-token',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['provider']);
});

it('returns 422 when google token is invalid', function () {
    Http::fake([
        'https://oauth2.googleapis.com/tokeninfo*' => Http::response([
            'error' => 'invalid_token',
            'error_description' => 'Invalid Value',
        ], 400),
    ]);

    $this->postJson('/api/auth/google', [
        'token' => 'invalid-google-token',
        'device_name' => 'iPhone 15',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['token' => 'The provided Google token is invalid or expired.']);
});

it('creates a new user and logs in when google token is valid', function () {
    Http::fake([
        'https://oauth2.googleapis.com/tokeninfo*' => Http::response([
            'sub' => 'google-user-id-123456',
            'email' => 'newuser@gmail.com',
            'name' => 'New Google User',
            'email_verified' => 'true',
        ], 200),
    ]);

    $response = $this->postJson('/api/auth/google', [
        'token' => 'valid-google-id-token',
        'device_name' => 'iPhone 15',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Social authentication successful.')
        ->assertJsonPath('data.user.email', 'newuser@gmail.com')
        ->assertJsonPath('data.user.name', 'New Google User')
        ->assertJsonPath('data.user.role', 'customer')
        ->assertJsonPath('data.token_type', 'Bearer')
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => [
                    'id',
                    'name',
                    'email',
                    'phone',
                    'role',
                    'created_at',
                ],
                'token',
                'token_type',
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'newuser@gmail.com',
        'name' => 'New Google User',
    ]);

    $this->assertDatabaseHas('social_accounts', [
        'provider' => 'google',
        'provider_id' => 'google-user-id-123456',
    ]);

    $this->assertDatabaseHas('user_sessions', [
        'device_name' => 'iPhone 15',
        'is_current' => true,
    ]);
});

it('links google account to existing user with matching email', function () {
    $role = Role::firstOrCreate(['name' => 'customer']);
    $user = User::factory()->create([
        'email' => 'existing@gmail.com',
        'name' => 'Existing User',
    ]);
    $user->assignRole('customer');

    Http::fake([
        'https://oauth2.googleapis.com/tokeninfo*' => Http::response([
            'sub' => 'google-user-id-999999',
            'email' => 'existing@gmail.com',
            'name' => 'Existing User',
            'email_verified' => 'true',
        ], 200),
    ]);

    $response = $this->postJson('/api/auth/social/google', [
        'token' => 'valid-google-id-token',
        'device_name' => 'MacBook Pro',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.id', $user->id);

    $this->assertDatabaseHas('social_accounts', [
        'user_id' => $user->id,
        'provider' => 'google',
        'provider_id' => 'google-user-id-999999',
    ]);
});

it('logs in existing user with previously linked social account', function () {
    $role = Role::firstOrCreate(['name' => 'customer']);
    $user = User::factory()->create([
        'email' => 'linked@gmail.com',
        'name' => 'Linked User',
    ]);
    $user->assignRole('customer');

    $user->socialAccounts()->create([
        'provider' => 'google',
        'provider_id' => 'google-user-id-777777',
    ]);

    Http::fake([
        'https://oauth2.googleapis.com/tokeninfo*' => Http::response([
            'sub' => 'google-user-id-777777',
            'email' => 'linked@gmail.com',
            'name' => 'Linked User',
            'email_verified' => 'true',
        ], 200),
    ]);

    $response = $this->postJson('/api/auth/google', [
        'token' => 'valid-google-id-token',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.id', $user->id);
});
