<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\Auth\RegisterService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class RegisterController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming registration request.
     */
    public function __invoke(RegisterRequest $request, RegisterService $registerService): JsonResponse
    {
        $result = $registerService->handle(
            $request->validated(),
            $request->ip() ?? '0.0.0.0',
        );

        return $this->success(
            data: [
                'user' => new UserResource($result['user']),
                'verification_required' => true,
                'challenge_id' => $result['challenge_id'],
                'channel' => $result['channel'],
                'destination' => $result['destination'],
                'expires_at' => $result['expires_at'],
            ],
            message: 'User registered successfully. Please verify the code sent to your '.$result['channel'].'.',
            status: Response::HTTP_CREATED,
        );
    }
}
