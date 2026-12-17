<?php

namespace App\Http\Requests\Profile;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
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
            'nickname' => ['required', 'string', 'min:2', 'max:25'],
            'full_name' => ['required', 'string', 'min:2', 'max:50'],
            'birthday' => ['nullable', 'date', 'before_or_equal:today'],
            'grade' => [
                'required',
                'string',
                Rule::in(['Kelas 1 SD', 'Kelas 2 SD', 'Kelas 3 SD', 'Kelas 4 SD', 'Kelas 5 SD', 'Kelas 6 SD']),
            ],
            'school' => ['nullable', 'string', 'max:60'],
            'dream' => ['nullable', 'string', 'max:60'],
            'avatar' => ['nullable', 'string', 'max:500'],
            'favorite_topics' => ['nullable', 'array', 'max:6'],
            'favorite_topics.*' => ['string', 'max:40'],
        ];
    }

    /**
     * Custom Indonesian validation error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nickname.required' => 'Nama panggilan anak wajib diisi.',
            'nickname.min' => 'Nama panggilan minimal 2 karakter.',
            'nickname.max' => 'Nama panggilan maksimal 25 karakter.',
            'full_name.required' => 'Nama lengkap anak wajib diisi.',
            'full_name.max' => 'Nama lengkap maksimal 50 karakter.',
            'birthday.date' => 'Format tanggal lahir belum sesuai.',
            'birthday.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'grade.required' => 'Silakan pilih kelas SD saat ini.',
            'grade.in' => 'Pilihan kelas SD tidak valid.',
        ];
    }
}
