<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
            'order_id' => ['required', 'integer', 'exists:order,id'],
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'delivery_speed' => ['nullable', 'string', Rule::in(['standard', 'priority'])],
            'eta_minutes' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
