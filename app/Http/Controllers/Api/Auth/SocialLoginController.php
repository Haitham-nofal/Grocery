<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SocialLoginRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\SocialAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class SocialLoginController extends Controller
{
    use ApiResponse;

    /**
     * Handle social login/signup for the specified provider.
     */
    public function __invoke(SocialLoginRequest $request, SocialAuthService $socialAuthService, string $provider = 'google'): JsonResponse
    {
        $result = $socialAuthService->handle(
            $provider,
            $request->validated(),
            $request->ip() ?? '0.0.0.0',
        );

        return $this->success(
            data: [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
                'token_type' => $result['token_type'],
            ],
            message: 'Social authentication successful.',
        );
    }
}
