<?php

namespace Database\Seeders;

use App\Models\Material;
use App\Models\User;
use Illuminate\Database\Seeder;

class MaterialSeeder extends Seeder
{
    /**
     * Seed default curriculum draft materials for teacher validation.
     */
    public function run(): void
    {
        $teacher = User::query()->where('email', 'ibu.sari@ceriabelajar.id')->first();

        $materials = [
            [
                'title' => 'IPA Kelas 3: Siklus Air & Cuaca',
                'status' => 'pending',
                'image_key' => 'water-cycle',
                'image_alt' => 'Pratinjau diagram siklus air',
                'pages_meta' => 'Teks: 6 Halaman',
                'diagrams_meta' => 'Diagram: 3 Tahap',
                'published_meta' => 'Terbit untuk Siswa',
                'verified_by' => null,
                'verified_at' => null,
            ],
            [
                'title' => 'Matematika Kelas 2: Pecahan Kue',
                'status' => 'pending',
                'image_key' => 'cake-fraction',
                'image_alt' => 'Pratinjau diagram pecahan kue',
                'pages_meta' => 'Teks: 4 Halaman',
                'diagrams_meta' => 'Diagram: 2 Interaktif',
                'published_meta' => 'Terbit untuk Siswa',
                'verified_by' => null,
                'verified_at' => null,
            ],
            [
                'title' => 'IPA Kelas 3: Tata Surya & Planet',
                'status' => 'verified',
                'image_key' => 'planets',
                'image_alt' => 'Pratinjau diagram tata surya',
                'pages_meta' => 'Teks: 6 Halaman',
                'diagrams_meta' => 'Diagram: 3 Tahap',
                'published_meta' => 'Terbit untuk Siswa',
                'verified_by' => $teacher?->id,
                'verified_at' => $teacher !== null ? now() : null,
            ],
        ];

        foreach ($materials as $item) {
            Material::query()->firstOrCreate(
                ['title' => $item['title']],
                $item,
            );
        }
    }
}
