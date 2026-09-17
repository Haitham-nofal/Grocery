<?php

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

it('returns 422 when registration fields are missing', function () {
    $this->postJson('/api/auth/register')
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'name' => 'A user name is required.',
            'email' => 'An email address is required.',
            'phone' => 'A phone number is required.',
            'password' => 'A password is required.',
            'terms' => 'You must accept the policies and terms.',
        ]);
});

it('returns 422 when email or phone is already taken', function () {
    $role = Role::firstOrCreate(['name' => 'customer']);
    $user = User::factory()->create([
        'email' => 'ibrahem@example.com',
        'phone' => '01012345678',
    ]);
    $user->assignRole('customer');

    $this->postJson('/api/auth/register', [
        'name' => 'Ibrahem New',
        'email' => 'ibrahem@example.com',
        'phone' => '01012345678',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'email' => 'This email address is already in use.',
            'phone' => 'This phone number is already in use.',
        ]);
});

it('returns 422 when password confirmation does not match', function () {
    $this->postJson('/api/auth/register', [
        'name' => 'Ibrahem',
        'email' => 'ibrahem@example.com',
        'phone' => '01012345678',
        'password' => 'Secret1234!',
        'password_confirmation' => 'mismatch123!',
        'terms' => true,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['password' => 'The password confirmation does not match.']);
});

it('registers a user successfully with email and phone and returns standardized response', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Ibrahem Ahmed',
        'email' => 'ibrahem@example.com',
        'phone' => '01012345678',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
        'device_name' => 'Pixel 7',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.user.name', 'Ibrahem Ahmed')
        ->assertJsonPath('data.user.email', 'ibrahem@example.com')
        ->assertJsonPath('data.user.phone', '01012345678')
        ->assertJsonPath('data.user.role', 'customer')
        ->assertJsonPath('data.verification_required', true)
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
                'verification_required',
                'challenge_id',
                'channel',
                'destination',
                'expires_at',
            ],
        ]);

    $this->assertDatabaseHas('users', [
        'name' => 'Ibrahem Ahmed',
        'email' => 'ibrahem@example.com',
        'phone' => '01012345678',
    ]);
});

it('rejects registration with phone number only when email is missing', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Phone User',
        'phone' => '01198765432',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email' => 'An email address is required.']);
});

it('rejects registration with email only when phone number is missing', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Email User',
        'email' => 'emailonly@example.com',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['phone' => 'A phone number is required.']);
});
