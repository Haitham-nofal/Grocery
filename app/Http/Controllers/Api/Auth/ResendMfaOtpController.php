<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResendMfaOtpRequest;
use App\Services\Auth\MfaChallengeService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResendMfaOtpController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(ResendMfaOtpRequest $request, MfaChallengeService $mfaChallengeService): JsonResponse
    {
        $challenge = $mfaChallengeService->resend(
            $request->validated('challenge_id'),
            $request->ip() ?? '0.0.0.0',
        );

        return response()->json([
            'message' => 'A new verification code has been sent to your email address.',
            'challenge_id' => $challenge->getKey(),
            'expires_at' => $challenge->expires_at->toIso8601String(),
        ], Response::HTTP_ACCEPTED);
    }
}
