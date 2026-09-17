<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserCreationService
{
    /**
     * Create a user with the customer role.
     *
     * @param  array{name: string, email?: ?string, phone?: ?string, password?: ?string, email_verified?: bool}  $data
     */
    public function createCustomer(array $data): User
    {
        $password = ! empty($data['password'])
            ? $data['password']
            : Str::random(32);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($password),
            'email_verified_at' => (! empty($data['email_verified'])) ? now() : null,
            'mfa_enabled' => false,
        ]);

        $user->assignRole('customer');

        return $user;
    }
}
