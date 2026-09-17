<?php

use App\Models\LoginChallenge;
use App\Models\Role;
use App\Models\User;
use App\Notifications\LoginOtpNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    Role::firstOrCreate(['name' => 'customer']);
});

// --- Send OTP Tests -----------------------------------------------------------

it('sends an OTP to a verified user by email', function () {
    Notification::fake();

    $user = User::factory()->create([
        'email' => 'ahmed@example.com',
        'email_verified_at' => now(),
    ]);

    $response = $this->postJson('/api/auth/login/send-otp', [
        'login' => 'ahmed@example.com',
        'device_name' => 'Pixel 7',
    ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.channel', 'email')
        ->assertJsonStructure(['data' => ['challenge_id', 'channel', 'destination', 'expires_at']]);

    $this->assertDatabaseHas('login_challenges', [
        'user_id' => $user->id,
        'channel' => 'email',
    ]);

    Notification::assertSentTo($user, LoginOtpNotification::class);
});

it('sends an OTP to a verified user by phone', function () {
    $user = User::factory()->create([
        'phone' => '01012345678',
        'email' => null,
        'phone_verified_at' => now(),
        'email_verified_at' => null,
    ]);

    $response = $this->postJson('/api/auth/login/send-otp', [
        'login' => '01012345678',
        'device_name' => 'iPhone 15',
    ]);

    $response->assertOk()
        ->assertJsonPath('data.channel', 'phone');

    $this->assertDatabaseHas('login_challenges', [
        'user_id' => $user->id,
        'channel' => 'phone',
    ]);
});

it('returns a fake success response when the user does not exist (prevents enumeration)', function () {
    Notification::fake();

    $response = $this->postJson('/api/auth/login/send-otp', [
        'login' => 'nonexistent@example.com',
        'device_name' => 'Test Device',
    ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonStructure(['data' => ['challenge_id', 'channel', 'destination', 'expires_at']]);

    $this->assertDatabaseEmpty('login_challenges');
    Notification::assertNothingSent();
});

it('returns a fake success response when the user is unverified', function () {
    Notification::fake();

    User::factory()->create([
        'email' => 'unverified@example.com',
        'email_verified_at' => null,
    ]);

    $response = $this->postJson('/api/auth/login/send-otp', [
        'login' => 'unverified@example.com',
        'device_name' => 'Test Device',
    ]);

    $response->assertOk();
    $this->assertDatabaseEmpty('login_challenges');
    Notification::assertNothingSent();
});

it('requires login and device_name fields to send OTP', function () {
    $this->postJson('/api/auth/login/send-otp', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['login', 'device_name']);
});

// --- Verify OTP Tests ---------------------------------------------------------

it('verifies a valid OTP and returns a token', function () {
    $user = User::factory()->create([
        'email' => 'ahmed@example.com',
        'email_verified_at' => now(),
    ]);

    $otp = '5678';

    $challenge = LoginChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => 'ahmed@example.com',
        'otp_hash' => Hash::make($otp),
        'device_name' => 'Pixel 7',
        'ip_address' => '127.0.0.1',
        'expires_at' => now()->addMinutes(10),
    ]);

    $response = $this->postJson('/api/auth/login/verify-otp', [
        'challenge_id' => $challenge->id,
        'otp' => $otp,
    ]);

    $response->assertOk()
        ->assertJsonPath('success', true)
        ->assertJsonPath('message', 'Welcome back! You have been logged in successfully.')
        ->assertJsonStructure(['data' => ['user', 'token', 'token_type']]);

    $this->assertDatabaseHas('login_challenges', [
        'id' => $challenge->id,
    ]);

    expect($challenge->fresh()->used_at)->not->toBeNull();
});

it('rejects an incorrect OTP and increments attempts', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $challenge = LoginChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('9999'),
        'device_name' => 'Pixel 7',
        'ip_address' => '127.0.0.1',
        'expires_at' => now()->addMinutes(10),
    ]);

    $this->postJson('/api/auth/login/verify-otp', [
        'challenge_id' => $challenge->id,
        'otp' => '1111',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['otp']);

    $this->assertDatabaseHas('login_challenges', [
        'id' => $challenge->id,
        'attempts' => 1,
    ]);
});

it('rejects an expired OTP challenge', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $challenge = LoginChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'device_name' => 'Pixel 7',
        'ip_address' => '127.0.0.1',
        'expires_at' => now()->subMinutes(1),
    ]);

    $this->postJson('/api/auth/login/verify-otp', [
        'challenge_id' => $challenge->id,
        'otp' => '1234',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['otp']);
});

it('rejects an already used OTP challenge', function () {
    $user = User::factory()->create(['email_verified_at' => now()]);

    $challenge = LoginChallenge::create([
        'user_id' => $user->id,
        'channel' => 'email',
        'destination' => $user->email,
        'otp_hash' => Hash::make('1234'),
        'device_name' => 'Pixel 7',
        'ip_address' => '127.0.0.1',
        'expires_at' => now()->addMinutes(10),
        'used_at' => now(),
    ]);

    $this->postJson('/api/auth/login/verify-otp', [
        'challenge_id' => $challenge->id,
        'otp' => '1234',
    ])->assertUnprocessable();
});

it('rejects an empty OTP', function () {
    $this->postJson('/api/auth/login/verify-otp', [
        'challenge_id' => fake()->uuid(),
        'otp' => '',
    ])->assertUnprocessable()
        ->assertJsonValidationErrors(['otp']);
});

it('requires challenge_id and otp to verify', function () {
    $this->postJson('/api/auth/login/verify-otp', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['challenge_id', 'otp']);
});
