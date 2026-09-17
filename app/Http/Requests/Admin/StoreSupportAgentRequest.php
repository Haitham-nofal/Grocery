<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreSupportAgentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:6'],
            'department' => ['required', 'string', 'max:50'],
            'max_concurrent_chats' => ['nullable', 'integer', 'min:1', 'max:20'],
            'status' => ['nullable', 'string', 'in:available,busy,away,offline'],
            'shift_start' => ['nullable', 'string'],
            'shift_end' => ['nullable', 'string'],
            'internal_extension' => ['nullable', 'string', 'max:50'],
        ];
    }
}
