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
            ],

            'mode' => [
                'required',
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
