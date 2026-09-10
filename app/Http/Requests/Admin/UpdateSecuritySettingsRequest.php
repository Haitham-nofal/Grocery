<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSecuritySettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'mfa_required' => ['nullable', 'boolean'],
            'otp_expiry_minutes' => ['required', 'integer', 'min:1', 'max:15'],
            'otp_digits' => ['required', 'integer', 'in:4,6'],
            'session_timeout_minutes' => ['required', 'integer', 'min:5', 'max:1440'],
            'min_password_length' => ['required', 'integer', 'min:8', 'max:32'],
        ];
    }
}
