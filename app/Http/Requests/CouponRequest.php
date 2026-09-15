<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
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
        $couponId = $this->route('coupon')?->id;

        return [
            'code' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9\-\_]+$/',
                Rule::unique('coupons', 'code')->ignore($couponId),
            ],

            'discount_type' => [
                'required',
                'string',
                Rule::in([
                    'percentage',
                    'fixed',
                    'free_delivery',
                ]),
            ],

            'discount_value' => [
                'required',
                'numeric',
                'min:0',
                'required_unless:discount_type,free_delivery',
            ],

            'expires_at' => [
                'required',
                'date',
                'after:now',
            ],
        ];
    }
}
