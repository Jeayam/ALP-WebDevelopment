<?php

namespace App\Services;

use Illuminate\Support\Str;

class BookCatalogService
{
    /**
     * Return storybook cards for the Home page, optionally filtered by keyword or topic.
     *
     * @return list<array<string, mixed>>
     */
    public function getHomeBooks(?string $query = null, ?string $topic = null): array
    {
        $books = [
            [
                'slug' => 'planet-di-angkasa',
                'liked' => true,
                'title' => 'Planet di Angkasa',
                'duration' => '10 Menit',
                'parts' => '6 Bagian Cerita',
                'starsReward' => '+20 Bintang',
                'badge' => 'Ada Animasi',
                'badgeVariant' => 'secondary',
                'tag' => 'ipa',
                'image' => (string) config('ceria.images.planets'),
                'imageAlt' => 'Ilustrasi planet tata surya dan roket',
                'description' => 'Yuk ikut roket kecil menjelajahi 8 planet di tata surya! Kamu bisa melihat matahari yang bersinar dan cincin Saturnus yang berputar.',
                'highlight1' => 'Urutan 8 planet mengelilingi Matahari',
                'highlight2' => 'Diagram gerak planet yang bisa digeser',
            ],
            [
                'slug' => 'pecahan-dari-kue',
                'liked' => false,
                'title' => 'Pecahan dari Kue',
                'duration' => '8 Menit',
                'parts' => '5 Bagian Cerita',
                'starsReward' => '+15 Bintang',
                'badge' => 'Ada Animasi',
                'badgeVariant' => 'tint',
                'tag' => 'matematika',
                'image' => (string) config('ceria.images.cake-fraction'),
                'imageAlt' => 'Ilustrasi kue ulang tahun terpotong pecahan',
                'description' => 'Belajar membagi kue ulang tahun sama rata bersama teman-teman! Konsep setengah dan seperempat jadi mudah dibayangkan.',
                'highlight1' => 'Simulasi memotong kue jadi 1/2 dan 1/4',
                'highlight2' => 'Latihan seru berbagi potongan kue adil',
            ],
            [
                'slug' => 'peta-nusantara',
                'liked' => true,
                'title' => 'Peta Nusantara',
                'duration' => '12 Menit',
                'parts' => '7 Bagian Cerita',
                'starsReward' => '+25 Bintang',
                'badge' => 'Cerita Gambar',
                'badgeVariant' => 'surface',
                'tag' => 'ips',
                'image' => (string) config('ceria.images.nusantara'),
                'imageAlt' => 'Ilustrasi peta pulau Nusantara dan perahu',
                'description' => 'Berlayar mengelilingi pulau-pulau besar di Indonesia dan mengenal rumah adat serta hewan unik di tiap daerah!',
                'highlight1' => 'Peta bergambar pulau besar di Indonesia',
                'highlight2' => 'Mengenal budaya dan satwa khas Nusantara',
            ],
            [
                'slug' => 'tumbuhan-hijau',
                'liked' => false,
                'title' => 'Tumbuhan Hijau',
                'duration' => '7 Menit',
                'parts' => '4 Bagian Cerita',
                'starsReward' => '+15 Bintang',
                'badge' => 'Ada Animasi',
                'badgeVariant' => 'secondary',
                'tag' => 'ipa',
                'image' => (string) config('ceria.images.plant'),
                'imageAlt' => 'Ilustrasi tunas tumbuhan hijau dan sinar matahari',
                'description' => 'Bagaimana biji kecil bisa tumbuh tinggi dan memasak makanannya sendiri dengan bantuan sinar matahari?',
                'highlight1' => 'Tahapan biji tumbuh menjadi tunas hijau',
                'highlight2' => 'Cara daun memasak makanan dengan cahaya',
            ],
        ];

        $needle = Str::lower(trim((string) $query));
        $topicFilter = $topic && $topic !== 'all' ? $topic : null;

        return array_values(array_filter(
            $books,
            static function (array $book) use ($needle, $topicFilter): bool {
                if ($topicFilter !== null && $book['tag'] !== $topicFilter) {
                    return false;
                }

                if ($needle !== '') {
                    $haystack = Str::lower($book['title'].' '.$book['description'].' '.$book['tag']);

                    return Str::contains($haystack, $needle);
                }

                return true;
            },
        ));
    }

    /**
     * Return reading progress items for Bukuku & Badges pages.
     *
     * @return list<array<string, mixed>>
     */
    public function getBookProgressList(bool $includeFifthBook = true): array
    {
        $items = [
            [
                'slug' => 'bab-3-rahasia-awan-hujan',
                'liked' => true,
                'title' => 'Bab 3: Rahasia Awan & Hujan',
                'topic' => 'Alam & IPA',
                'image' => (string) config('ceria.images.water-cycle'),
                'imageAlt' => 'Ilustrasi siklus air',
                'status' => 'reading',
                'currentPage' => 3,
                'totalPages' => 6,
                'starsEarned' => 15,
                'starsTotal' => 20,
                'lastRead' => 'Terakhir dibaca hari ini',
                'targetPage' => 3,
            ],
            [
                'slug' => 'planet-di-angkasa',
                'liked' => true,
                'title' => 'Planet di Angkasa',
                'topic' => 'Alam & IPA',
                'image' => (string) config('ceria.images.planets'),
                'imageAlt' => 'Ilustrasi planet tata surya',
                'status' => 'completed',
                'currentPage' => 6,
                'totalPages' => 6,
                'starsEarned' => 20,
                'starsTotal' => 20,
                'lastRead' => 'Selesai dibaca kemarin',
                'targetPage' => 1,
            ],
            [
                'slug' => 'peta-nusantara',
                'liked' => true,
                'title' => 'Peta Nusantara',
                'topic' => 'Cerita Kita',
                'image' => (string) config('ceria.images.nusantara'),
                'imageAlt' => 'Ilustrasi peta Nusantara',
                'status' => 'completed',
                'currentPage' => 6,
                'totalPages' => 6,
                'starsEarned' => 25,
                'starsTotal' => 25,
                'lastRead' => 'Selesai 3 hari lalu',
                'targetPage' => 1,
            ],
            [
                'slug' => 'pecahan-dari-kue',
                'liked' => false,
                'title' => 'Pecahan dari Kue',
                'topic' => 'Berhitung',
                'image' => (string) config('ceria.images.cake-fraction'),
                'imageAlt' => 'Ilustrasi pecahan kue',
                'status' => 'unread',
                'currentPage' => 0,
                'totalPages' => 5,
                'starsEarned' => 0,
                'starsTotal' => 15,
                'lastRead' => 'Belum mulai dibaca',
                'targetPage' => 1,
            ],
        ];

        if ($includeFifthBook) {
            $items[] = [
                'slug' => 'tumbuhan-hijau',
                'liked' => false,
                'title' => 'Tumbuhan Hijau',
                'topic' => 'Alam & IPA',
                'image' => (string) config('ceria.images.plant'),
                'imageAlt' => 'Ilustrasi tumbuhan hijau',
                'status' => 'unread',
                'currentPage' => 0,
                'totalPages' => 4,
                'starsEarned' => 0,
                'starsTotal' => 15,
                'lastRead' => 'Belum mulai dibaca',
                'targetPage' => 1,
            ];
        }

        return $items;
    }

    /**
     * Return badge medals collection for the Badges page.
     *
     * @return list<array{icon: string, title: string, description: string, unlocked: bool, rewardText: string}>
     */
    public function getBadges(int $currentStars = 60): array
    {
        return [
            [
                'icon' => 'rocket_launch',
                'title' => 'Penjelajah Angkasa',
                'description' => 'Tamat membaca Planet di Angkasa',
                'unlocked' => true,
                'rewardText' => '+20 Bintang',
            ],
            [
                'icon' => 'explore',
                'title' => 'Sahabat Nusantara',
                'description' => 'Tamat membaca Peta Nusantara',
                'unlocked' => true,
                'rewardText' => '+25 Bintang',
            ],
            [
                'icon' => 'water_drop',
                'title' => 'Detektif Awan',
                'description' => 'Selesaikan 3 halaman Siklus Air',
                'unlocked' => true,
                'rewardText' => '+15 Bintang',
            ],
            [
                'icon' => 'emoji_events',
                'title' => 'Ilmuwan Cilik',
                'description' => 'Kumpulkan total 80 Bintang belajar',
                'unlocked' => $currentStars >= 80,
                'rewardText' => '+30 Bintang',
            ],
        ];
    }

    /**
     * Return structured guide cards for children and parents.
     *
     * @return array{anak: list<array<string, mixed>>, ortu: list<array<string, mixed>>}
     */
    public function getGuideSections(): array
    {
        return [
            'anak' => [
                [
                    'number' => '1',
                    'circleTone' => 'gold',
                    'variant' => 'surface',
                    'title' => 'Pilih Buku & Ketuk Hati (❤️)',
                    'description' => 'Pilih cerita bergambar yang kamu suka di Beranda. Ketuk tanda hati ❤️ di pojok buku supaya bukunya tersimpan di menu Bukuku!',
                ],
                [
                    'number' => '2',
                    'circleTone' => 'secondary',
                    'variant' => 'surface',
                    'title' => 'Ketuk Kalimat untuk Gambar Ajaib!',
                    'description' => 'Ada kalimat yang bikin kamu penasaran? Ketuk kalimatnya sampai berwarna kuning (atau blok tulisannya), lalu pencet Lihat Gambar Ajaib! untuk melihat 3 urutan gambarnya.',
                ],
                [
                    'number' => '3',
                    'circleTone' => 'surface-primary',
                    'variant' => 'surface',
                    'title' => 'Baca Sampai Halaman Terakhir & Kuis',
                    'description' => 'Tekan tombol Lanjut untuk membuka halaman demi halaman. Saat tiba di halaman paling akhir, tombol Mulai Kuis! akan muncul untuk menebak gambar berhadiah bintang!',
                ],
                [
                    'icon' => 'tune',
                    'circleTone' => 'primary',
                    'variant' => 'tint',
                    'title' => 'Besarkan Huruf & Mode Malam',
                    'description' => 'Kalau tulisannya terasa kecil atau matamu silau di malam hari, tekan tombol garis tiga ☰ di kanan atas lalu pilih ukuran huruf Besar atau tampilan Gelap.',
                ],
            ],
            'ortu' => [
                [
                    'icon' => 'visibility',
                    'circleTone' => 'primary',
                    'variant' => 'surface',
                    'title' => 'Mengapa Belajar Visual Itu Penting?',
                    'description' => 'Anak usia SD jauh lebih mudah menangkap pelajaran IPA, Matematika, dan IPS ketika ia bisa melihat urutan kejadiannya lewat gambar daripada sekadar menghafal definisi buku teks.',
                ],
                [
                    'icon' => 'schedule',
                    'circleTone' => 'gold',
                    'variant' => 'surface',
                    'title' => 'Cukup 10 Menit Sehari Tanpa Paksaan',
                    'description' => 'Satu bab pendek dirancang selesai dalam 7–12 menit. Membaca sedikit tetapi rutin setiap hari akan membangun kebiasaan suka membaca tanpa membuat anak cepat lelah.',
                ],
                [
                    'icon' => 'chat_bubble',
                    'circleTone' => 'secondary',
                    'variant' => 'surface',
                    'title' => 'Gunakan Fitur "Info Orang Tua"',
                    'description' => 'Ayah & Ibu dapat membuka menu Info Orang Tua untuk melihat halaman terakhir yang dibaca anak serta contoh pertanyaan santai untuk mengobrol hangat setelah belajar.',
                ],
                [
                    'icon' => 'workspace_premium',
                    'iconFill' => true,
                    'circleTone' => 'gold',
                    'variant' => 'tint',
                    'title' => 'Rayakan Setiap Bintang & Lencana',
                    'description' => 'Pujian sederhana saat anak mendapatkan bintang atau lencana baru di halaman Profil akan menumbuhkan rasa percaya diri dan semangat belajarnya.',
                ],
            ],
        ];
    }
}
