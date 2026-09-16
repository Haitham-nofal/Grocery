<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\UserResource;
use App\Models\MfaChallenge;
use App\Services\Auth\LoginService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class LoginController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(LoginRequest $request, LoginService $loginService): JsonResponse
    {
        $result = $loginService->handle(
            $request->validated(),
            $request->ip() ?? '0.0.0.0',
        );

        if ($result instanceof MfaChallenge) {
            return response()->json([
                'message' => 'A verification code has been sent to your email address.',
                'mfa_required' => true,
                'challenge_id' => $result->getKey(),
                'expires_at' => $result->expires_at->toIso8601String(),
            ], Response::HTTP_ACCEPTED);
        }

        return response()->json([
            'message' => 'Authentication successful.',
            'mfa_required' => false,
            'token' => $result->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($result->accessToken->tokenable),
        ]);
    }
}
