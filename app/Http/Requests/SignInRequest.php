<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Override;

class SignInRequest extends FormRequest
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
        return [
            'email' => ['required', 'email', 'exists:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }


    public function attributes(): array
    {
        return [
            'password' => 'contraseña'
        ];
    }

    public function messages(): array
    {
        return [
            'email.exists' => 'El correo electrónico no está registrado en nuestra base de datos.',
            'password.min' => 'La contraseña debe tener al menos :min caracteres.',
        ];
    }
}
