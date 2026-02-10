<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'A nev megadasa kotelezo.',
            'name.min' => 'A nevnek legalabb 3 karakter hosszunak kell lennie.',
            'email.required' => 'Az email cim megadasa kotelezo.',
            'email.email' => 'Ervenytelen email formatum.',
            'email.unique' => 'Ez az email cim mar foglalt.',
            'password.required' => 'A jelszo megadasa kotelezo.',
            'password.min' => 'A jelszónak legalabb 8 karakter hosszunak kell lennie.',
            'password.confirmed' => 'A jelszavak nem egyeznek.',
        ];
    }
}
