<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthService
{
    /**
     * Authenticate a user by email, phone, nickname, or full name.
     *
     * @param  array{identifier: string, password: string}  $credentials
     *
     * @throws ValidationException
     */
    public function authenticate(array $credentials, Session $session): User
    {
        $identifier = trim($credentials['identifier']);
        $lowered = Str::lower($identifier);

        $user = User::query()
            ->whereRaw('LOWER(email) = ?', [$lowered])
            ->orWhereRaw('LOWER(COALESCE(nickname, "")) = ?', [$lowered])
            ->orWhereRaw('LOWER(name) = ?', [$lowered])
            ->orWhere('phone', $identifier)
            ->first();

        if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => 'Nama panggilan / email atau kata sandi belum sesuai.',
            ]);
        }

        Auth::login($user);
        $session->regenerate();

        return $user;
    }

    /**
     * Register and log in a new student account.
     *
     * @param  array{identifier: string, password: string}  $payload
     */
    public function registerStudent(array $payload, Session $session): User
    {
        $identifier = trim($payload['identifier']);
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;
        $nickname = $isEmail ? Str::before($identifier, '@') : Str::words($identifier, 2, '');

        $email = $isEmail
            ? Str::lower($identifier)
            : Str::slug($nickname ?: 'siswa').'.'.Str::lower(Str::random(5)).'@siswa.ceriabelajar.id';

        if (User::query()->where('email', $email)->exists()) {
            throw ValidationException::withMessages([
                'identifier' => 'Email tersebut sudah terdaftar. Silakan pilih tab Masuk.',
            ]);
        }

        $user = User::query()->create([
            'name' => $isEmail ? Str::headline($nickname) : $identifier,
            'email' => $email,
            'password' => $payload['password'],
            'role' => 'student',
            'nickname' => Str::words($nickname, 1, ''),
            'grade' => 'Kelas 3 SD',
            'school' => 'SD Nusantara Ceria',
            'dream' => 'Astronot & Membaca Komik Sains',
            'avatar' => config('ceria.images.avatar-budi'),
            'favorite_topics' => ['Alam & IPA', 'Tata Surya', 'Pecahan Kue'],
            'stars' => 20,
            'streak_days' => 1,
        ]);

        Auth::login($user);
        $session->regenerate();

        return $user;
    }

    /**
     * Log out the active user and invalidate their session safely.
     */
    public function logout(Session $session): void
    {
        Auth::logout();
        $session->invalidate();
        $session->regenerateToken();
    }
}
