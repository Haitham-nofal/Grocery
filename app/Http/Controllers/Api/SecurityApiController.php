<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePersonalSettingsRequest;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SecurityApiController extends Controller
{
    /**
     * Handle the incoming request.
     */
 
    use ApiResponse;

    public function updateSetting(
        UpdatePersonalSettingsRequest $request
    ): JsonResponse {
        $user = Auth::user();

        $data = $request->validated();

        // Update Password
        if (isset($data['password'])) {
            $user->update([
                'password' => Hash::make($data['password']),
            ]);
        }
        
        // Toggle Two-Factor Authentication
        if (array_key_exists('mfa_enabled', $data)) {
            $user->update([
                'mfa_enabled' => $data['mfa_enabled'],
                ]);
                }
                // Update phone
                if (isset($data['phone'])) {
                    $user->update([
                        'phone' => $data['phone'],
                    ]);
                }

        return $this->success(
            [
                'password_updated' => isset($data['password']),
                'mfa_enabled' => (bool) $user->fresh()->mfa_enabled,
                'phone' => (bool) $user->fresh()->phone,
            ],
            'Personal settings updated successfully'
        );
    }
        public function destroy(): JsonResponse
    {
        $user = Auth::user();
 
        
        $user->delete();
        

      return $this->success(null, "Account deleted successfully", 200);
      
  
    }
}
