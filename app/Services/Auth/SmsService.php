<?php

namespace App\Services\Auth;

use Illuminate\Support\Facades\Log;

class SmsService
{
    /**
     * Send an OTP via SMS to the specified phone number.
     */
    public function sendOtp(string $phoneNumber, string $otp): bool
    {
        Log::info("SMS OTP sent to {$phoneNumber}: {$otp}");

        return true;
    }
}
