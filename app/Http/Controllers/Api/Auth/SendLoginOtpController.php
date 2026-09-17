<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\SendLoginOtpRequest;
use App\Services\Auth\LoginOtpService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SendLoginOtpController extends Controller
{
    use ApiResponse;

    /**
     * Handle the incoming request.
     */
    public function __invoke(SendLoginOtpRequest $request, LoginOtpService $loginOtpService): JsonResponse
    {
        $result = $loginOtpService->send(
            login: $request->validated('login'),
            deviceName: $request->validated('device_name'),
            ipAddress: $request->ip(),
        );

        $channelLabel = $result['channel'] === 'phone' ? 'phone number' : 'email address';

        return $this->success(
            data: $result,
            message: "A 4-digit login code has been sent to your {$channelLabel}. It expires in 10 minutes.",
            status: Response::HTTP_OK,
        );
    }
}
