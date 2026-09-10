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

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'order_confirmation' => ['nullable', 'boolean'],
            'order_shipped' => ['nullable', 'boolean'],
            'delivery_updates' => ['nullable', 'boolean'],
            'out_of_stock_alerts' => ['nullable', 'boolean'],
            'sla_warning_alerts' => ['nullable', 'boolean'],
            'email_notifications' => ['nullable', 'boolean'],
            'sms_notifications' => ['nullable', 'boolean'],
            'push_notifications' => ['nullable', 'boolean'],
        ];
    }
}
