<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResendPasswordResetOtpRequest;
use App\Services\Auth\PasswordResetService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResendPasswordResetOtpController extends Controller
{
    use ApiResponse;

    /**
     * Handle resending the password reset OTP code.
     */
    public function __invoke(ResendPasswordResetOtpRequest $request, PasswordResetService $passwordResetService): JsonResponse
    {
        $result = $passwordResetService->resendOtp(
            $request->validated('challenge_id'),
            $request->ip() ?? '0.0.0.0',
        );

        return $this->success(
            data: $result,
            message: 'A new verification code has been sent.',
            status: Response::HTTP_ACCEPTED,
        );
    }
}
