<?php

use App\Models\Role;
use App\Models\User;
use App\Notifications\PasswordResetOtpNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(LazilyRefreshDatabase::class);

function makePasswordResetUser(array $attributes = []): User
{
    Role::firstOrCreate(['name' => 'customer']);

    $user = User::factory()->create(array_merge([
        'email' => 'resetuser@example.com',
        'phone' => '01012345678',
        'password' => Hash::make('old-password-123'),
    ], $attributes));

    $user->assignRole('customer');

    return $user;
}

it('returns 422 when forgot password has no email or phone', function () {
    $this->postJson('/api/auth/password/forgot')
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('returns 422 when user does not exist for forgot password', function () {
    $this->postJson('/api/auth/password/forgot', ['email' => 'nonexistent@example.com'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email' => 'No account was found with the provided information.']);
});

it('sends password reset OTP by email successfully', function () {
    Notification::fake();
    $user = makePasswordResetUser();

    $response = $this->postJson('/api/auth/password/forgot', [
        'email' => $user->email,
    ]);

    $response
        ->assertAccepted()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.channel', 'email')
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'challenge_id',
                'channel',
                'destination',
                'expires_at',
            ],
        ]);

    $this->assertDatabaseHas('password_reset_challenges', [
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
    ]);

    Notification::assertSentTo($user, PasswordResetOtpNotification::class);
});

it('sends password reset OTP by phone successfully', function () {
    $user = makePasswordResetUser();

    $response = $this->postJson('/api/auth/password/forgot', [
        'phone' => $user->phone,
    ]);

    $response
        ->assertAccepted()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.channel', 'phone');

    $this->assertDatabaseHas('password_reset_challenges', [
        'user_id' => $user->id,
        'channel' => 'phone',
        'destination' => $user->phone,
    ]);
});

it('resends password reset OTP successfully', function () {
    Notification::fake();
    $user = makePasswordResetUser();
    $challenge = $user->passwordResetChallenges()->create([
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/password/resend-otp', [
        'challenge_id' => $challenge->id,
    ]);

    $response
        ->assertAccepted()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['challenge_id', 'expires_at']]);

    Notification::assertSentTo($user, PasswordResetOtpNotification::class);
});

it('returns 422 for invalid OTP code', function () {
    $user = makePasswordResetUser();
    $challenge = $user->passwordResetChallenges()->create([
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'expires_at' => now()->addMinutes(10),
    ]);

    $this->postJson('/api/auth/password/verify-otp', [
        'challenge_id' => $challenge->id,
        'otp' => '9999',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['otp' => 'The verification code is invalid or has expired.']);
});

it('verifies OTP code and returns reset token', function () {
    $user = makePasswordResetUser();
    $challenge = $user->passwordResetChallenges()->create([
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/password/verify-otp', [
        'challenge_id' => $challenge->id,
        'otp' => '1234',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure([
            'data' => [
                'challenge_id',
                'reset_token',
            ],
        ]);

    expect($challenge->fresh()->verified_at)->not->toBeNull();
    expect($challenge->fresh()->reset_token)->not->toBeNull();
});

it('completes password reset and allows login with new password', function () {
    $user = makePasswordResetUser();
    $challenge = $user->passwordResetChallenges()->create([
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'verified_at' => now(),
        'reset_token' => 'test-valid-reset-token-1234567890',
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/password/reset', [
        'challenge_id' => $challenge->id,
        'reset_token' => 'test-valid-reset-token-1234567890',
        'password' => 'NewPassword123!',
        'password_confirmation' => 'NewPassword123!',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Password has been reset successfully.');

    expect($challenge->fresh()->used_at)->not->toBeNull();

    // Verify user can login with the new password
    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'NewPassword123!',
        'device_name' => 'Android Phone',
    ])
        ->assertOk()
        ->assertJsonPath('message', 'Authentication successful.');
});
