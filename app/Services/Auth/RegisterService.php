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
        private AuthenticatedSessionService $authenticatedSessionService,
    ) {}

    /**
     * @param  array{name: string, email?: ?string, phone?: ?string, password: string, device_name?: ?string}  $data
     * @return array{user: User, token: string, token_type: string}
     */
    public function handle(array $data, string $ipAddress): array
    {
        return DB::transaction(function () use ($data, $ipAddress): array {
            $role = Role::firstOrCreate(['name' => 'customer']);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'password' => Hash::make($data['password']),
                'role_id' => $role->id,
                'mfa_enabled' => false,
            ]);
            event(new UserRegistered($user));//to create default Setting for user

            $deviceName = ! empty($data['device_name']) ? $data['device_name'] : 'Mobile App';

            $token = $this->authenticatedSessionService->create(
                $user,
                $deviceName,
                $ipAddress,
            );

            return [
                'user' => $user,
                'token' => $token->plainTextToken,
                'token_type' => 'Bearer',
            ];
        });
    }
}
