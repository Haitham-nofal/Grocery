<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateNotificationSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'out_of_stock_alerts' => $this->boolean('out_of_stock_alerts'),
            'email_notifications' => $this->boolean('email_notifications'),
            'sms_notifications' => $this->boolean('sms_notifications'),
            'push_notifications' => $this->boolean('push_notifications'),
        ]);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'out_of_stock_alerts' => ['required', 'boolean'],
            'email_notifications' => ['required', 'boolean'],
            'sms_notifications' => ['required', 'boolean'],
            'push_notifications' => ['required', 'boolean'],
        ];
    }
}
