<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SendLoginOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (empty($this->all())) {
            $raw = $this->getContent();
            if (! empty($raw)) {
                $normalized = str_replace(['\u201c', '\u201d', '\u2018', '\u2019'], ['"', '"', "'", "'"], $raw);
                $decoded = json_decode($normalized, true);
                if (is_array($decoded)) {
                    $this->merge($decoded);
                }
            }
        }
    }

    /**
     * @return array<string, list<ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'login' => ['required', 'string'],
            'device_name' => ['required', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'login.required' => 'Please enter your email address or phone number.',
            'device_name.required' => 'A device name is required to continue.',
            'device_name.max' => 'Device name is too long.',
        ];
    }
}
