<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResendRegisterOtpRequest;
use App\Services\Auth\RegisterOtpService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ResendRegisterOtpController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(ResendRegisterOtpRequest $request, RegisterOtpService $registerOtpService): JsonResponse
    {
        $result = $registerOtpService->resend(
            $request->validated('challenge_id'),
            $request->ip() ?? '0.0.0.0',
        );

        return $this->success(
            data: [
                'verification_required' => true,
                'challenge_id' => $result['challenge_id'],
                'channel' => $result['channel'],
                'destination' => $result['destination'],
                'expires_at' => $result['expires_at'],
            ],
            message: 'A new verification code has been sent to your '.$result['channel'].'.',
            status: Response::HTTP_OK,
        );
    }
}
