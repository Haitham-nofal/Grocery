<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreCategoryRequest extends FormRequest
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
            'name_en' => ['required', 'string', 'max:255', 'regex:/^[a-zA-Z\s\-\.\']+$/'],
            'name_ar' => ['required', 'string', 'max:255', 'regex:/^[\p{Arabic}\s\-\.]+$/u'],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
        ];
    }
}
