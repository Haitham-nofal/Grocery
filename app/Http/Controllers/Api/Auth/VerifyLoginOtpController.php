<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyLoginOtpRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\LoginOtpService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VerifyLoginOtpController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(VerifyLoginOtpRequest $request, LoginOtpService $loginOtpService): JsonResponse
    {
        $result = $loginOtpService->verify(
            challengeId: $request->validated('challenge_id'),
            otp: $request->validated('otp'),
        );

        return $this->success(
            data: [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
                'token_type' => $result['token_type'],
            ],
            message: 'Welcome back! You have been logged in successfully.',
            status: Response::HTTP_OK,
        );
    }
}
