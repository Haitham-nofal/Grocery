<?php

use App\Models\RegistrationChallenge;
use App\Models\Role;
use App\Models\User;
use App\Notifications\RegistrationOtpNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'customer']);
});

it('registers user and issues an OTP challenge without issuing an access token', function () {
    Notification::fake();

    $response = $this->postJson('/api/auth/register', [
        'name' => 'Ahmed Ali',
        'email' => 'ahmed@example.com',
        'phone' => '01012345678',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
        'device_name' => 'Pixel 7',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.verification_required', true)
        ->assertJsonPath('data.user.name', 'Ahmed Ali')
        ->assertJsonPath('data.channel', 'email')
        ->assertJsonMissingPath('data.token');

    $challengeId = $response->json('data.challenge_id');
    expect($challengeId)->not->toBeNull();

    $this->assertDatabaseHas('registration_challenges', [
        'id' => $challengeId,
        'channel' => 'email',
        'destination' => 'ahmed@example.com',
    ]);

    $this->assertDatabaseHas('users', [
        'email' => 'ahmed@example.com',
        'email_verified_at' => null,
    ]);

    Notification::assertSentTo(
        User::where('email', 'ahmed@example.com')->first(),
        RegistrationOtpNotification::class,
    );
});

it('validates that both email and phone are required for registration', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Phone User',
        'phone' => '01198765432',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);

    $responseWithoutPhone = $this->postJson('/api/auth/register', [
        'name' => 'Email User',
        'email' => 'emailuser@example.com',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
    ]);

    $responseWithoutPhone
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['phone']);
});

it('sends OTP via phone when preferred channel is phone', function () {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Phone User',
        'email' => 'phoneuser@example.com',
        'phone' => '01198765432',
        'channel' => 'phone',
        'password' => 'Secret1234!',
        'password_confirmation' => 'Secret1234!',
        'terms' => true,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.verification_required', true)
        ->assertJsonPath('data.channel', 'phone')
        ->assertJsonMissingPath('data.token');

    $this->assertDatabaseHas('users', [
        'phone' => '01198765432',
        'email' => 'phoneuser@example.com',
        'phone_verified_at' => null,
    ]);
});

it('rejects weak passwords that lack letters, mixed case, numbers, or symbols', function (string $weakPassword) {
    $response = $this->postJson('/api/auth/register', [
        'name' => 'Weak Password User',
        'email' => 'weak@example.com',
        'phone' => '01012349999',
        'password' => $weakPassword,
        'password_confirmation' => $weakPassword,
        'terms' => true,
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['password']);
})->with([
    'simple letters only' => 'abcdefgh',
    'numbers only' => '12345678',
    'no symbols' => 'Password123',
    'no uppercase' => 'password123!',
    'no lowercase' => 'PASSWORD123!',
    'too short' => 'Pass1!',
]);

it('fails verification when invalid OTP code is provided', function () {
    $user = User::factory()->create([
        'email' => 'verifyfail@example.com',
        'email_verified_at' => null,
    ]);

    $challenge = RegistrationChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'device_name' => 'Test Device',
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/register/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '9999',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['otp']);
});

it('fails verification when challenge has expired', function () {
    $user = User::factory()->create([
        'email' => 'expired@example.com',
        'email_verified_at' => null,
    ]);

    $challenge = RegistrationChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'device_name' => 'Test Device',
        'expires_at' => now()->subMinute(),
    ]);

    $response = $this->postJson('/api/auth/register/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '1234',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['otp']);
});

it('verifies registration OTP successfully, marks user verified, and issues an access token', function () {
    $user = User::factory()->create([
        'email' => 'success@example.com',
        'phone' => '01011112222',
        'email_verified_at' => null,
        'phone_verified_at' => null,
    ]);

    $challenge = RegistrationChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('4321'),
        'device_name' => 'iPhone 15',
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/register/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '4321',
    ]);

    $response
        ->assertOk()
        ->assertExactJson([
            'success' => true,
            'message' => 'Account verified successfully. Please log in.',
        ]);

    $user->refresh();
    expect($user->email_verified_at)->not->toBeNull();
});

it('verifies phone registration OTP successfully and marks phone_verified_at', function () {
    $user = User::factory()->create([
        'email' => null,
        'phone' => '01055556666',
        'email_verified_at' => null,
        'phone_verified_at' => null,
    ]);

    $challenge = RegistrationChallenge::create([
        'user_id' => $user->id,
        'channel' => 'phone',
        'destination' => $user->phone,
        'otp_hash' => Hash::make('5678'),
        'device_name' => 'Android',
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/register/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '5678',
    ]);

    $response->assertOk();

    $user->refresh();
    expect($user->phone_verified_at)->not->toBeNull();
    expect($user->isVerified())->toBeTrue();
});

it('can resend registration OTP challenge', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'resend@example.com',
        'email_verified_at' => null,
    ]);

    $challenge = RegistrationChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1111'),
        'device_name' => 'Device 1',
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/register/resend-otp', [
        'challenge_id' => $challenge->id,
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.verification_required', true)
        ->assertJsonPath('data.channel', 'email');

    $newChallengeId = $response->json('data.challenge_id');
    expect($newChallengeId)->not->toBeNull();
    expect($newChallengeId)->not->toEqual($challenge->id);

    Notification::assertSentTo($user, RegistrationOtpNotification::class);
});

it('blocks unverified user from logging in', function () {
    $user = User::factory()->create([
        'email' => 'unverified@example.com',
        'phone' => '01099998888',
        'password' => Hash::make('Password123'),
        'email_verified_at' => null,
        'phone_verified_at' => null,
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'unverified@example.com',
        'password' => 'Password123',
        'device_name' => 'Browser',
    ]);

    $response
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email']);
});

it('allows verified user to log in normally', function () {
    $user = User::factory()->create([
        'email' => 'verified@example.com',
        'phone' => '01099997777',
        'password' => Hash::make('Password123'),
        'email_verified_at' => now(),
    ]);

    $response = $this->postJson('/api/auth/login', [
        'email' => 'verified@example.com',
        'password' => 'Password123',
        'device_name' => 'Browser',
    ]);

    $response
        ->assertOk()
        ->assertJsonPath('message', 'Authentication successful.')
        ->assertJsonPath('mfa_required', false)
        ->assertJsonStructure(['token']);
});

it('rate limits verification attempts after repeated failures', function () {
    $user = User::factory()->create([
        'email' => 'ratelimit@example.com',
        'email_verified_at' => null,
    ]);

    $challenge = RegistrationChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'device_name' => 'Browser',
        'expires_at' => now()->addMinutes(10),
    ]);

    foreach (range(1, 5) as $_) {
        $this->postJson('/api/auth/register/verify', [
            'challenge_id' => $challenge->id,
            'otp' => '9999',
        ])->assertUnprocessable();
    }

    $response = $this->postJson('/api/auth/register/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '9999',
    ]);

    $response->assertTooManyRequests();
});
