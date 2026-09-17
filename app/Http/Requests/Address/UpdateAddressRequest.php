<?php

namespace App\Http\Requests\Address;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateAddressRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'label' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'address' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'city' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'provenance' => [
                'sometimes',
                'string',
                'max:255',
            ],

            'postal_code' => [
                'sometimes',
                'string',
                'max:20',
            ],

            'is_default' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'label.string' => 'The label must be a string.',
            'label.max' => 'The label may not be greater than 255 characters.',

            'address.string' => 'The address must be a string.',
            'address.max' => 'The address may not be greater than 255 characters.',

            'city.string' => 'The city must be a string.',
            'city.max' => 'The city may not be greater than 255 characters.',

            'provenance.string' => 'The provenance must be a string.',
            'provenance.max' => 'The provenance may not be greater than 255 characters.',

            'postal_code.string' => 'The postal code must be a string.',
            'postal_code.max' => 'The postal code may not be greater than 20 characters.',

            'is_default.boolean' => 'The is default field must be true or false.',
        ];
    }
}
