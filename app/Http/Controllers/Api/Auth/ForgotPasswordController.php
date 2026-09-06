<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Services\Auth\PasswordResetService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ForgotPasswordController extends Controller
{
    use ApiResponse;

    /**
     * Handle sending the password reset OTP code.
     */
    public function __invoke(ForgotPasswordRequest $request, PasswordResetService $passwordResetService): JsonResponse
    {
        $result = $passwordResetService->sendOtp(
            $request->validated(),
            $request->ip() ?? '0.0.0.0',
        );

        return $this->success(
            data: $result,
            message: 'A verification code has been sent.',
            status: Response::HTTP_ACCEPTED,
        );
    }
}
