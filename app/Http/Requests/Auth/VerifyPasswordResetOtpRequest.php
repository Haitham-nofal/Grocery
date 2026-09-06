<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VerifyPasswordResetOtpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'challenge_id' => ['required', 'uuid'],
            'otp' => ['required', 'digits:4'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'challenge_id.required' => 'The challenge ID is required.',
            'challenge_id.uuid' => 'The challenge ID must be a valid UUID.',
            'otp.required' => 'A verification code is required.',
            'otp.digits' => 'The verification code must be 4 digits.',
        ];
    }
}
