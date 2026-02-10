<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Az email cim megadasa kotelezo.',
            'email.email' => 'Ervenytelen email formatum.',
            'password.required' => 'A jelszo megadasa kotelezo.',
            'password.min' => 'A jelszónak legalabb 8 karakter hosszunak kell lennie.',
        ];
    }
}
