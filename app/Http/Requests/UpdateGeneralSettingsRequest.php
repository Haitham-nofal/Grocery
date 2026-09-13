<?php

namespace App\Http\Requests\Admin;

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
            'store_name' => 'nullable|string|min:2',
            'store_tagline' => 'nullable|string|min:4',
            'store_email' => 'nullable|email',
            'store_phone' => 'nullable|string',
            'store_address' => 'nullable|string',
            'currency' => 'nullable|string',
            'timezone' => 'nullable|string',
            'operating_hours' => 'nullable|string',
            'standard_delivery_fee' => 'nullable|numeric|min:0',
            'priority_delivery_fee' => 'nullable|numeric|min:0',
            'free_delivery_threshold' => 'nullable|numeric|min:0',
            'priority_max_minutes' => 'nullable|integer|min:0',
        ];
    }
}
