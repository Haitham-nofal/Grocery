<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyRegisterOtpRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\RegisterOtpService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VerifyRegisterOtpController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(VerifyRegisterOtpRequest $request, RegisterOtpService $registerOtpService): JsonResponse
    {
        $result = $registerOtpService->verify(
            $request->validated('challenge_id'),
            $request->validated('otp'),
        );

        return $this->success(
            data: [
                'user' => new UserResource($result['user']),
                'token' => $result['token'],
                'token_type' => $result['token_type'],
            ],
            message: 'Account verified successfully.',
            status: Response::HTTP_OK,
        );
    }
}
