<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'bima@ceriabelajar.id'],
            [
                'name' => 'Bima Pratama',
                'password' => '1234',
                'role' => 'student',
                'nickname' => 'Budi',
                'grade' => 'Kelas 3 SD',
                'birthday' => '2017-05-14',
                'school' => 'SD Nusantara Ceria',
                'dream' => 'Astronot & Membaca Komik Sains',
                'avatar' => config('ceria.images.avatar-budi'),
                'favorite_topics' => ['Alam & IPA', 'Tata Surya', 'Pecahan Kue'],
                'stars' => 60,
                'streak_days' => 3,
            ],
        );

        User::query()->updateOrCreate(
            ['email' => 'ibu.sari@ceriabelajar.id'],
            [
                'name' => 'Ibu Sari',
                'password' => 'guru1234',
                'role' => 'teacher',
                'nickname' => 'Ibu Sari',
                'grade' => 'Kurikulum SD',
                'school' => 'SD Nusantara Ceria',
                'avatar' => config('ceria.images.mascot'),
                'stars' => 0,
                'streak_days' => 1,
            ],
        );

        $this->call(MaterialSeeder::class);
    }
}
