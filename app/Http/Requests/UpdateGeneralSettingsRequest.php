<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateGeneralSettingsRequest extends FormRequest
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
            'store_name' => ['nullable', 'string', 'min:2', 'max:100', 'regex:/^[\p{L}0-9\s\-\.&\']+$/u'],
            'store_tagline' => ['nullable', 'string', 'min:4', 'max:255'],
            'store_email' => ['nullable', 'string', 'email:rfc,dns'],
            'store_phone' => ['nullable', 'string', 'max:20', 'regex:/^(\+?\d{1,4}[\s\-]?)?\d{7,15}$/'],
            'store_address' => ['nullable', 'string', 'max:500'],
            'currency' => ['nullable', 'string', 'max:10', 'regex:/^[A-Z]{3}$/'],
            'timezone' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z_\/]+$/'],
            'operating_hours' => ['nullable', 'string', 'max:100'],
            'standard_delivery_fee' => ['nullable', 'numeric', 'min:0'],
            'priority_delivery_fee' => ['nullable', 'numeric', 'min:0'],
            'free_delivery_threshold' => ['nullable', 'numeric', 'min:0'],
            'priority_max_minutes' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
