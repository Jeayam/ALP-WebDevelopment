<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'identifier' => ['required', 'string', 'min:2', 'max:80'],
            'password' => ['required', 'string', 'min:4', 'max:100'],
        ];
    }

    /**
     * Custom Indonesian validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'identifier.required' => 'Nama panggilan anak atau nomor HP orang tua wajib diisi.',
            'identifier.min' => 'Nama panggilan minimal 2 karakter.',
            'password.required' => 'Kata sandi atau PIN baru wajib diisi.',
            'password.min' => 'Kata sandi atau PIN minimal 4 karakter.',
        ];
    }
}
