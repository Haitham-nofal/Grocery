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
}
