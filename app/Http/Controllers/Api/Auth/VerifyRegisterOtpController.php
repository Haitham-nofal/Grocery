<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyRegisterOtpRequest;
use App\Services\Auth\RegisterOtpService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class VerifyRegisterOtpController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(VerifyRegisterOtpRequest $request, RegisterOtpService $registerOtpService): JsonResponse
    {
        $registerOtpService->verify(
            $request->validated('challenge_id'),
            $request->validated('otp'),
        );

        return response()->json([
            'success' => true,
            'message' => 'Account verified successfully. Please log in.',
        ], Response::HTTP_OK);
    }
}
