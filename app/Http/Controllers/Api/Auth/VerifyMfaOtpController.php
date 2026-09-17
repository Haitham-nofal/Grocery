<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\VerifyMfaOtpRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\MfaChallengeService;
use Illuminate\Http\JsonResponse;

class VerifyMfaOtpController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(VerifyMfaOtpRequest $request, MfaChallengeService $mfaChallengeService): JsonResponse
    {
        $credentials = $mfaChallengeService->verify(
            $request->validated('challenge_id'),
            $request->validated('otp'),
        );

        return response()->json([
            'message' => 'Authentication successful.',
            'token' => $credentials->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($credentials->accessToken->tokenable),
        ]);
    }
}
