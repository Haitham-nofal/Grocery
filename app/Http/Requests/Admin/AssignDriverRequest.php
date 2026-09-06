<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class AssignDriverRequest extends FormRequest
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
            'order_id' => ['required', 'integer'],
            'driver_id' => ['required', 'integer'],
            'delivery_speed' => ['nullable', 'string', 'in:standard,priority'],
            'eta_minutes' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
