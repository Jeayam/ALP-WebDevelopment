<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Carbon;

class ProfileService
{
    private const SESSION_KEY = 'ceria_guest_profile';

    /**
     * Available avatar options for child accounts.
     *
     * @return list<array{key: string, label: string, src: string}>
     */
    public function avatarOptions(): array
    {
        return [
            ['key' => 'avatar-budi', 'label' => 'Petualang', 'src' => (string) config('ceria.images.avatar-budi')],
            ['key' => 'mascot', 'label' => 'Monyet Ceria', 'src' => (string) config('ceria.images.mascot')],
            ['key' => 'planets', 'label' => 'Astronot', 'src' => (string) config('ceria.images.planets')],
            ['key' => 'plant', 'label' => 'Sahabat Alam', 'src' => (string) config('ceria.images.plant')],
        ];
    }

    /**
     * Elementary school grade options.
     *
     * @return list<string>
     */
    public function gradeOptions(): array
    {
        return ['Kelas 1 SD', 'Kelas 2 SD', 'Kelas 3 SD', 'Kelas 4 SD', 'Kelas 5 SD', 'Kelas 6 SD'];
    }

    /**
     * Favorite topic options with icons and badge variants.
     *
     * @return list<array{key: string, icon: string, variant: string}>
     */
    public function topicOptions(): array
    {
        return [
            ['key' => 'Alam & IPA', 'icon' => 'eco', 'variant' => 'secondary'],
            ['key' => 'Tata Surya', 'icon' => 'rocket_launch', 'variant' => 'surface'],
            ['key' => 'Pecahan Kue', 'icon' => 'calculate', 'variant' => 'tint'],
            ['key' => 'Cerita Nusantara', 'icon' => 'explore', 'variant' => 'secondary'],
        ];
    }

    /**
     * Resolve active profile data from authenticated User or guest session.
     *
     * @return array{
     *     nickname: string,
     *     full_name: string,
     *     birthday: string,
     *     birthday_formatted: string,
     *     age_years: int,
     *     grade: string,
     *     school: string,
     *     dream: string,
     *     avatar: string,
     *     favorite_topics: list<string>,
     *     stars: int,
     *     streak_days: int,
     *     role: string,
     *     is_authenticated: bool
     * }
     */
    public function getProfileData(?User $user, Session $session): array
    {
        $defaults = [
            'nickname' => 'Budi',
            'full_name' => 'Bima Pratama',
            'birthday' => '2017-05-14',
            'grade' => 'Kelas 3 SD',
            'school' => 'SD Nusantara Ceria',
            'dream' => 'Astronot & Membaca Komik Sains',
            'avatar' => (string) config('ceria.images.avatar-budi'),
            'favorite_topics' => ['Alam & IPA', 'Tata Surya', 'Pecahan Kue'],
            'stars' => 60,
            'streak_days' => 3,
            'role' => 'guest',
        ];

        if ($user !== null) {
            $birthday = $user->birthday instanceof Carbon
                ? $user->birthday->format('Y-m-d')
                : $defaults['birthday'];

            $raw = [
                'nickname' => $user->nickname ?: $user->name,
                'full_name' => $user->name,
                'birthday' => $birthday,
                'grade' => $user->grade ?: $defaults['grade'],
                'school' => $user->school ?: $defaults['school'],
                'dream' => $user->dream ?: $defaults['dream'],
                'avatar' => $user->avatar ?: $defaults['avatar'],
                'favorite_topics' => is_array($user->favorite_topics) && $user->favorite_topics !== []
                    ? array_values($user->favorite_topics)
                    : $defaults['favorite_topics'],
                'stars' => $user->stars > 0 ? $user->stars : $defaults['stars'],
                'streak_days' => $user->streak_days > 0 ? $user->streak_days : $defaults['streak_days'],
                'role' => $user->role,
            ];
        } else {
            /** @var array<string, mixed> $stored */
            $stored = $session->get(self::SESSION_KEY, []);
            $raw = array_merge($defaults, $stored);
        }

        return array_merge($raw, [
            'birthday_formatted' => $this->formatIndonesianDate((string) $raw['birthday']),
            'age_years' => $this->calculateAge((string) $raw['birthday']),
            'is_authenticated' => $user !== null,
        ]);
    }

    /**
     * Persist updated profile fields to User model or guest session.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    public function updateProfile(?User $user, array $validated, Session $session): array
    {
        $topics = isset($validated['favorite_topics']) && is_array($validated['favorite_topics'])
            ? array_values($validated['favorite_topics'])
            : [];

        $payload = [
            'nickname' => (string) $validated['nickname'],
            'full_name' => (string) $validated['full_name'],
            'birthday' => (string) ($validated['birthday'] ?? '2017-05-14'),
            'grade' => (string) $validated['grade'],
            'school' => (string) ($validated['school'] ?? 'SD Nusantara Ceria'),
            'dream' => (string) ($validated['dream'] ?? 'Astronot & Membaca Komik Sains'),
            'avatar' => (string) ($validated['avatar'] ?? config('ceria.images.avatar-budi')),
            'favorite_topics' => $topics,
        ];

        if ($user !== null) {
            $user->update([
                'name' => $payload['full_name'],
                'nickname' => $payload['nickname'],
                'birthday' => $payload['birthday'],
                'grade' => $payload['grade'],
                'school' => $payload['school'],
                'dream' => $payload['dream'],
                'avatar' => $payload['avatar'],
                'favorite_topics' => $payload['favorite_topics'],
            ]);
        } else {
            $session->put(self::SESSION_KEY, $payload);
        }

        return $this->getProfileData($user?->fresh(), $session);
    }

    /**
     * Format ISO date string into Indonesian readable date.
     */
    private function formatIndonesianDate(string $isoDate): string
    {
        $months = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        try {
            $date = Carbon::parse($isoDate);

            return $date->day.' '.($months[$date->month] ?? $date->format('F')).' '.$date->year;
        } catch (\Throwable) {
            return '14 Mei 2017';
        }
    }

    /**
     * Calculate clamped child age in years.
     */
    private function calculateAge(string $isoDate): int
    {
        try {
            $years = (int) Carbon::parse($isoDate)->diffInYears(Carbon::now());

            return max(4, min(18, $years));
        } catch (\Throwable) {
            return 9;
        }
    }
}
