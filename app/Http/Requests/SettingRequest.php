<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'language' => [
                'required',
                'string',
                'max:10',
                'regex:/^[a-z]{2}(-[A-Z]{2})?$/',
            ],

            'mode' => [
                'required',
                'string',
                Rule::in(['light', 'dark']),
            ],

            'order_updated' => [
                'required',
                'boolean',
            ],

            'promotional_email' => [
                'required',
                'boolean',
            ],

            'nutrition_insights' => [
                'required',
                'boolean',
            ],

            'price_alerts' => [
                'required',
                'boolean',
            ],
        ];
    }
}
