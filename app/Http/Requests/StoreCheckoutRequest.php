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
//   ['user_id', 'address_id', 'coupon_id', 'subtotal', 'tax', 'delivery_fee', 'total', 'status', 'fulfillment_type', 'schedule_delivery', 'delivery_speed'];
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'fulfillment_type'=>['required','in:Pick-Up,delivery']
            , 'schedule_delivery'=>['required','in:deliver_now, deliver_later']
            , 'delivery_speed'=>['required','in:standerd,priority'],
            'coupon_id'=>['nullable','exists:coupons,id'],
            'address_id'=>['required','exists:addresses,id']
        ];
    }
}
