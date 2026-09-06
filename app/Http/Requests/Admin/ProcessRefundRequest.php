<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ProcessRefundRequest extends FormRequest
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
            'ticket_id' => ['required', 'integer'],
            'order_id' => ['required', 'integer'],
            'amount' => ['required', 'numeric', 'min:0.5'],
            'reason' => ['required', 'string', 'max:255'],
            'refund_type' => ['required', 'in:wallet_credit,original_payment,replacement_item'],
        ];
    }
}
