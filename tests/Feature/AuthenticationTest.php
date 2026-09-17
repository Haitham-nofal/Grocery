<?php

use App\Models\MfaChallenge;
use App\Models\Role;
use App\Models\User;
use App\Notifications\MfaOtpNotification;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(LazilyRefreshDatabase::class);

function makeAuthenticationUser(array $attributes = []): User
{
    $role = Role::query()->where('name', 'customer')->first();

    if ($role === null) {
        $role = new Role;
        $role->name = 'customer';
        $role->save();
    }

    $user = User::factory()->create(array_merge([
        'phone' => '010'.random_int(10000000, 99999999),
        'mfa_enabled' => false,
        'password' => Hash::make('correct-password'),
    ], $attributes));

    $user->assignRole('customer');

    return $user;
}

function makeMfaChallenge(User $user, array $attributes = []): MfaChallenge
{
    return MfaChallenge::query()->create(array_merge([
        'user_id' => $user->id,
        'otp_hash' => Hash::make('1234'),
        'device_name' => 'Chrome on Windows',
        'ip_address' => '127.0.0.1',
        'expires_at' => now()->addMinutes(3),
    ], $attributes));
}

it('returns 422 when login credentials are missing', function () {
    $this->postJson('/api/auth/login')
        ->assertUnprocessable()
        ->assertJsonValidationErrors([
            'email' => 'An email address or phone number is required.',
            'password' => 'A password is required.',
            'device_name' => 'A device name is required.',
        ]);
});

it('returns 422 for invalid login credentials without creating a session', function () {
    $user = makeAuthenticationUser();

    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'incorrect-password',
        'device_name' => 'Chrome on Windows',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['email' => 'Invalid email address or password. Please check your details and try again.']);

    $this->assertDatabaseCount('personal_access_tokens', 0);
    $this->assertDatabaseCount('user_sessions', 0);
});

it('returns 422 with phone error key when login with phone fails', function () {
    $this->postJson('/api/auth/login', [
        'phone' => '010123459121',
        'password' => 'WrongPassword123!',
        'device_name' => 'Postman Test',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['phone' => 'Invalid phone number or password. Please check your details and try again.']);
});

it('returns a token and records the current device when MFA is disabled', function () {
    $user = makeAuthenticationUser();
    $user->userSessions()->create([
        'device_name' => 'Safari on macOS',
        'ip_address' => '127.0.0.1',
        'is_current' => true,
        'last_active' => now(),
    ]);

    $this->postJson('/api/auth/login', [
        'email' => $user->email,
        'password' => 'correct-password',
        'device_name' => 'Chrome on Windows',
    ])
        ->assertOk()
        ->assertJsonPath('message', 'Authentication successful.')
        ->assertJsonPath('mfa_required', false)
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonStructure(['token']);

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'name' => 'Chrome on Windows',
    ]);
    $this->assertDatabaseHas('user_sessions', [
        'user_id' => $user->id,
        'device_name' => 'Safari on macOS',
        'is_current' => false,
    ]);
    $this->assertDatabaseHas('user_sessions', [
        'user_id' => $user->id,
        'device_name' => 'Chrome on Windows',
        'ip_address' => '127.0.0.1',
        'is_current' => true,
    ]);
});

it('logs in with phone number when MFA is disabled', function () {
    $user = makeAuthenticationUser();

    $this->postJson('/api/auth/login', [
        'email' => $user->phone,
        'password' => 'correct-password',
        'device_name' => 'Chrome on Windows',
    ])
        ->assertOk()
        ->assertJsonPath('message', 'Authentication successful.')
        ->assertJsonPath('mfa_required', false)
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonStructure(['token']);
});

it('returns an MFA challenge for users with MFA enabled', function () {
    $this->travelTo('2026-09-03 12:00:00', function (): void {
        Notification::fake();
        $user = makeAuthenticationUser(['mfa_enabled' => true]);

        $this->postJson('/api/auth/login', [
            'email' => $user->email,
            'password' => 'correct-password',
            'device_name' => 'Chrome on Windows',
        ])
            ->assertAccepted()
            ->assertJsonPath('mfa_required', true)
            ->assertJsonPath('message', 'A verification code has been sent to your email address.')
            ->assertJsonStructure(['challenge_id', 'expires_at']);

        $challenge = MfaChallenge::query()->whereBelongsTo($user)->sole();

        $this->assertDatabaseHas('mfa_challenges', [
            'user_id' => $user->id,
            'device_name' => 'Chrome on Windows',
            'ip_address' => '127.0.0.1',
            'attempts' => 0,
        ]);
        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseCount('user_sessions', 0);
        expect($challenge->expires_at->toDateTimeString())->toBe('2026-09-03 12:03:00');
        Notification::assertSentTo($user, MfaOtpNotification::class, function (MfaOtpNotification $notification) use ($challenge): bool {
            return preg_match('/^\\d{4}$/', $notification->otp) === 1
                && Hash::check($notification->otp, $challenge->otp_hash);
        });
    });
});

it('returns 422 when the verification code is not four digits', function () {
    $user = makeAuthenticationUser(['mfa_enabled' => true]);
    $challenge = makeMfaChallenge($user);

    $this->postJson('/api/auth/mfa/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '123',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['otp' => 'The verification code must be 4 digits.']);
});

it('returns 422 for an expired verification code without creating a session', function () {
    $this->travelTo('2026-09-03 12:00:00', function (): void {
        $user = makeAuthenticationUser(['mfa_enabled' => true]);
        $challenge = makeMfaChallenge($user, ['expires_at' => now()->subSecond()]);

        $this->postJson('/api/auth/mfa/verify', [
            'challenge_id' => $challenge->id,
            'otp' => '1234',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['otp' => 'The verification code is invalid or has expired.']);

        $this->assertDatabaseCount('personal_access_tokens', 0);
        $this->assertDatabaseCount('user_sessions', 0);
    });
});

it('returns 422 for an incorrect verification code and increments its attempts', function () {
    $user = makeAuthenticationUser(['mfa_enabled' => true]);
    $challenge = makeMfaChallenge($user);

    $this->postJson('/api/auth/mfa/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '9999',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['otp' => 'The verification code is invalid or has expired.']);

    $this->assertDatabaseHas('mfa_challenges', [
        'id' => $challenge->id,
        'attempts' => 1,
    ]);
    $this->assertDatabaseCount('personal_access_tokens', 0);
    $this->assertDatabaseCount('user_sessions', 0);
});

it('creates a session after a valid verification code is submitted', function () {
    $user = makeAuthenticationUser(['mfa_enabled' => true]);
    $challenge = makeMfaChallenge($user);

    $this->postJson('/api/auth/mfa/verify', [
        'challenge_id' => $challenge->id,
        'otp' => '1234',
    ])
        ->assertOk()
        ->assertJsonPath('message', 'Authentication successful.')
        ->assertJsonPath('token_type', 'Bearer')
        ->assertJsonStructure(['token']);

    $this->assertDatabaseHas('personal_access_tokens', [
        'tokenable_id' => $user->id,
        'name' => 'Chrome on Windows',
    ]);
    $this->assertDatabaseHas('user_sessions', [
        'user_id' => $user->id,
        'device_name' => 'Chrome on Windows',
        'is_current' => true,
    ]);

    expect($challenge->fresh()->used_at)->not->toBeNull();
});

it('returns 422 when a verification code has already been used', function () {
    $user = makeAuthenticationUser(['mfa_enabled' => true]);
    $challenge = makeMfaChallenge($user);
    $payload = [
        'challenge_id' => $challenge->id,
        'otp' => '1234',
    ];

    $this->postJson('/api/auth/mfa/verify', $payload)->assertOk();

    $this->postJson('/api/auth/mfa/verify', $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['otp' => 'The verification code is invalid or has expired.']);

    $this->assertDatabaseCount('personal_access_tokens', 1);
    $this->assertDatabaseCount('user_sessions', 1);
});

it('sends a replacement verification code through the fallback endpoint', function () {
    Notification::fake();
    $user = makeAuthenticationUser(['mfa_enabled' => true]);
    $challenge = makeMfaChallenge($user);

    $response = $this->postJson('/api/auth/mfa/fallback', [
        'challenge_id' => $challenge->id,
    ]);

    $response
        ->assertAccepted()
        ->assertJsonPath('message', 'A new verification code has been sent to your email address.')
        ->assertJsonStructure(['challenge_id', 'expires_at']);

    $this->assertDatabaseMissing('mfa_challenges', ['id' => $challenge->id]);
    $this->assertDatabaseHas('mfa_challenges', [
        'user_id' => $user->id,
        'device_name' => 'Chrome on Windows',
    ]);
    Notification::assertSentTo($user, MfaOtpNotification::class);
});

it('returns 429 after too many login attempts', function () {
    $credentials = [
        'email' => 'limited@example.test',
        'password' => 'incorrect-password',
        'device_name' => 'Chrome on Windows',
    ];

    foreach (range(1, 5) as $_) {
        $this->postJson('/api/auth/login', $credentials)->assertUnprocessable();
    }

    $this->postJson('/api/auth/login', $credentials)->assertTooManyRequests();
});
