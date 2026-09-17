<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ResendRegisterOtpRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (empty($this->all())) {
            $raw = $this->getContent();
            if (! empty($raw)) {
                $normalized = str_replace(['“', '”', '‘', '’'], ['"', '"', "'", "'"], $raw);
                $decoded = json_decode($normalized, true);
                if (is_array($decoded)) {
                    $this->merge($decoded);
                }
            }
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'challenge_id' => ['required', 'uuid'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'challenge_id.required' => 'A verification challenge is required.',
            'challenge_id.uuid' => 'The verification challenge is invalid.',
        ];
    }
}
