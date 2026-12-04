<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(User::class, 'email'),
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'password_confirmation' => [
                'required',
                'string',
            ],
            'no_hp' => [
                'nullable',
                'string',
                'max:20',
                'regex:/\A\+?[0-9][0-9 ()-]*\z/',
            ],
            'role' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your full name.',
            'name.string' => 'Please enter a valid full name.',
            'name.max' => 'Your full name must not exceed 255 characters.',
            'email.required' => 'Please enter your email address.',
            'email.string' => 'Please enter a valid email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.max' => 'Your email address must not exceed 255 characters.',
            'email.unique' => 'An account with this email address already exists.',
            'password.required' => 'Please enter a password.',
            'password.string' => 'Please enter a valid password.',
            'password.min' => 'Your password must contain at least 8 characters.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.string' => 'Please enter a valid password confirmation.',
            'role.prohibited' => 'An account role cannot be selected during registration.',
            'no_hp.string' => 'Please enter a valid phone number.',
            'no_hp.max' => 'Your phone number must not exceed 20 characters.',
            'no_hp.regex' => 'Use digits, spaces, parentheses, or hyphens, with an optional leading +.',
        ];
    }
}
