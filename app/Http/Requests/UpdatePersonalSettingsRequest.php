<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePersonalSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'password' => [
                'sometimes',
                'required_with:password_confirmation',
                'string',
                'min:8',
                'confirmed',
            ],

            'password_confirmation' => [
                'sometimes',
                'required_with:password',
                'string',
            ],

            'mfa_enabled' => [
                'sometimes',
                'boolean',
            ],
            'phone' => [
                'sometimes',
                'string',
            ],
        ];
    }
}