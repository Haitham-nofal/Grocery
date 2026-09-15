<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCheckoutRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fulfillment_type' => ['required', 'string', 'in:Pick-Up,delivery'],
            'schedule_delivery' => ['required', 'string', 'in:deliver_now,deliver_later'],
            'delivery_speed' => ['required', 'string', 'in:standard,priority'],
            'coupon_id' => ['nullable', 'integer', 'exists:coupons,id'],
            'address_id' => ['required', 'integer', 'exists:addresses,id'],
        ];
    }
}
