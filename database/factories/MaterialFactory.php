<?php

namespace Database\Factories;

use App\Models\Material;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'IPA Kelas 3: '.fake()->words(3, true),
            'status' => 'pending',
            'image_key' => 'water-cycle',
            'image_alt' => 'Pratinjau materi pelajaran',
            'pages_meta' => 'Teks: 6 Halaman',
            'diagrams_meta' => 'Diagram: 3 Tahap',
            'published_meta' => 'Terbit untuk Siswa',
        ];
    }
}
