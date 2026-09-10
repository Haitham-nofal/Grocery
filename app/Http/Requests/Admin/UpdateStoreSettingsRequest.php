<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateStoreSettingsRequest extends FormRequest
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
            'store_name' => ['required', 'string', 'max:100'],
            'store_email' => ['required', 'email'],
            'store_phone' => ['required', 'string'],
            'store_address' => ['required', 'string'],
            'currency' => ['required', 'string', 'max:10'],
            'tax_percentage' => ['required', 'numeric', 'min:0', 'max:100'],
            'standard_delivery_fee' => ['required', 'numeric', 'min:0'],
            'priority_delivery_fee' => ['required', 'numeric', 'min:0'],
            'priority_max_minutes' => ['required', 'integer', 'min:10', 'max:120'],
        ];
    }
}
