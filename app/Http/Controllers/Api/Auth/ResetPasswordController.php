<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Services\Auth\PasswordResetService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ResetPasswordController extends Controller
{
    use ApiResponse;

    /**
     * Handle resetting the password.
     */
    public function __invoke(ResetPasswordRequest $request, PasswordResetService $passwordResetService): JsonResponse
    {
        $passwordResetService->resetPassword($request->validated());

        return $this->success(
            message: 'Password has been reset successfully.',
        );
    }
}
