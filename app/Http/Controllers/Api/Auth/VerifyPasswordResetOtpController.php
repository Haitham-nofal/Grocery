<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyPasswordResetOtpRequest;
use App\Services\Auth\PasswordResetService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class VerifyPasswordResetOtpController extends Controller
{
    use ApiResponse;

    /**
     * Handle verifying the password reset OTP code.
     */
    public function __invoke(VerifyPasswordResetOtpRequest $request, PasswordResetService $passwordResetService): JsonResponse
    {
        $result = $passwordResetService->verifyOtp(
            $request->validated('challenge_id'),
            $request->validated('otp'),
        );

        return $this->success(
            data: $result,
            message: 'Verification code verified successfully.',
        );
    }
}
