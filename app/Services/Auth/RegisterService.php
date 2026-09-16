<?php

namespace App\Services\Auth;

use App\Events\UserRegistered;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class RegisterService
{
    public function __construct(
        private RegisterOtpService $registerOtpService,
    ) {}

    /**
     * @param  array{name: string, email?: ?string, phone?: ?string, password: string, device_name?: ?string}  $data
     * @return array{user: User, verification_required: bool, challenge_id: string, channel: string, destination: string, expires_at: string}
     */
    public function handle(array $data, string $ipAddress): array
    {
        return DB::transaction(function () use ($data, $ipAddress): array {
            Role::firstOrCreate(['name' => 'customer']);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'mfa_enabled' => false,
                'email_verified_at' => null,
                'phone_verified_at' => null,
            ]);
            event(new UserRegistered($user));//to create default Setting for user

            $user->assignRole('customer');
            event(new UserRegistered($user));

            $deviceName = ! empty($data['device_name']) ? $data['device_name'] : 'Mobile App';

            $challenge = $this->registerOtpService->create(
                $user,
                $deviceName,
                $ipAddress,
            );

            return [
                'user' => $user,
                'verification_required' => true,
                'challenge_id' => $challenge['challenge_id'],
                'channel' => $challenge['channel'],
                'destination' => $challenge['destination'],
                'expires_at' => $challenge['expires_at'],
            ];
        });
    }
}
