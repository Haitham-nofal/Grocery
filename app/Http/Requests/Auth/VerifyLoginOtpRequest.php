<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class VerifyLoginOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (empty($this->all())) {
            $raw = $this->getContent();
            if (! empty($raw)) {
                $normalized = str_replace(['\u201c', '\u201d', '\u2018', '\u2019'], ['"', '"', "'", "'"], $raw);
                $decoded = json_decode($normalized, true);
                if (is_array($decoded)) {
                    $this->merge($decoded);
                }
            }
        }
    }

    /**
     * @return array<string, list<ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'challenge_id' => ['required', 'uuid'],
            'otp' => ['required', 'filled', 'string', 'digits:4'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'challenge_id.required' => 'Your login session is missing. Please request a new login code.',
            'challenge_id.uuid' => 'Your login session is invalid. Please request a new login code.',
            'otp.required' => 'Please enter the login code you received.',
            'otp.filled' => 'The login code cannot be empty.',
            'otp.digits' => 'The login code must be exactly 4 digits.',
        ];
    }
}
