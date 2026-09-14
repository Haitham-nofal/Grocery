<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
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
     * @return array<string, list<ValidationRule|string>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
           
              'email' => [
                'required_without:phone',
                'nullable',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->withoutTrashed(),
            ],
 'phone' => [
                'required_without:email',
                'nullable',
                'string',
                'max:20',
                Rule::unique('users', 'phone')->withoutTrashed(),
            ],
            'password' => ['required', 'string', 'confirmed', Password::min(8)->numbers()],
            'terms' => ['accepted'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'A user name is required.',
            'email.required_without' => 'An email address or phone number is required.',
            'email.email' => 'Enter a valid email address.',
            'email.unique' => 'This email address is already in use.',
            'phone.required_without' => 'An email address or phone number is required.',
            'phone.unique' => 'This phone number is already in use.',
            'password.required' => 'A password is required.',
            'password.confirmed' => 'The password confirmation does not match.',
            'terms.accepted' => 'You must accept the policies and terms.',
        ];
    }
}
