<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\NewAccessToken;

class AuthenticatedSessionService
{
    public function create(User $user, string $deviceName, string $ipAddress): NewAccessToken
    {
        return DB::transaction(function () use ($deviceName, $ipAddress, $user): NewAccessToken {
            $user->userSessions()
                ->where('is_current', true)
                ->update(['is_current' => false]);

            $accessToken = $user->createToken($deviceName);

            $user->userSessions()->create([
                'device_name' => $deviceName,
                'ip_address' => $ipAddress,
                'is_current' => true,
                'last_active' => now(),
            ]);

            return $accessToken;
        });
    }
}
