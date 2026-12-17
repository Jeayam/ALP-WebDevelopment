<?php

namespace App\Services;

class ReaderService
{
    /**
     * Build the full reader view payload for a requested page number.
     *
     * @return array{
     *     pages: array<int, array<string, string>>,
     *     visualPresets: array<string, list<array{title: string, desc: string, img: string}>>,
     *     totalPages: int,
     *     initialPage: int,
     *     current: array<string, string>
     * }
     */
    public function getReaderPayload(?int $requestedPage = null): array
    {
        $pages = $this->getStoryPages();
        $totalPages = count($pages);
        $initialPage = max(1, min($totalPages, $requestedPage ?? 1));

        return [
            'pages' => $pages,
            'visualPresets' => $this->getVisualPresets(),
            'totalPages' => $totalPages,
            'initialPage' => $initialPage,
            'current' => $pages[$initialPage],
        ];
    }

    /**
     * Story pages for Chapter 3: Water Cycle & Rain.
     *
     * @return array<int, array{
     *     stage: string,
     *     badge: string,
     *     image: string,
     *     imageAlt: string,
     *     title: string,
     *     intro: string,
     *     highlight: string,
     *     outro: string
     * }>
     */
    public function getStoryPages(): array
    {
        /** @var array<string, string> $images */
        $images = config('ceria.images');

        return [
            1 => [
                'stage' => '1',
                'badge' => 'Visual 1 • Sinar Matahari',
                'image' => $images['water-cycle'],
                'imageAlt' => 'Matahari bersinar cerah di atas lautan biru',
                'title' => 'Matahari Menghangatkan Lautan',
                'intro' => 'Lihatlah ke langit saat pagi dan siang hari! Matahari bersinar terang memancarkan cahaya hangat ke seluruh permukaan Bumi.',
                'highlight' => 'Sinar matahari yang hangat menyentuh air di laut, sungai, dan danau sepanjang hari.',
                'outro' => 'Air di permukaan laut pun pelan-pelan menjadi semakin hangat karena cahaya matahari tersebut.',
            ],
            2 => [
                'stage' => '2',
                'badge' => 'Visual 2 • Proses Menguap',
                'image' => $images['plant'],
                'imageAlt' => 'Titik air berubah menjadi uap ringan menuju langit',
                'title' => 'Kenapa Air Laut Bisa Naik ke Langit?',
                'intro' => 'Saat air terus disinari matahari yang hangat, air pelan-pelan berubah wujud menjadi sangat ringan.',
                'highlight' => 'Air yang terkena panas matahari berubah menjadi uap air yang ringan, lalu terbang naik tinggi ke langit!',
                'outro' => 'Peristiwa berubahnya air menjadi uap yang naik ke udara ini disebut penguapan.',
            ],
            3 => [
                'stage' => '2',
                'badge' => 'Visual 3 • Udara Dingin di Atas',
                'image' => $images['planets'],
                'imageAlt' => 'Uap air naik tinggi menuju lapisan langit yang sejuk',
                'title' => 'Perjalanan Tinggi Menuju Langit Sejuk',
                'intro' => 'Uap air yang tidak terlihat mata terus melayang makin tinggi meninggalkan permukaan laut.',
                'highlight' => 'Semakin tinggi naik ke angkasa, suhu udara di langit menjadi semakin dingin dan sejuk!',
                'outro' => 'Udara dingin di atas membuat uap air tadi kembali berubah menjadi titik-titik air super kecil.',
            ],
            4 => [
                'stage' => '3',
                'badge' => 'Visual 4 • Terbentuknya Awan',
                'image' => $images['water-cycle'],
                'imageAlt' => 'Jutaan titik air berkumpul membentuk awan putih',
                'title' => 'Berkumpul Menjadi Awan Putih Lembut',
                'intro' => 'Titik-titik air kecil di langit tidak sendirian. Jutaan titik air saling mendekat dan berkumpul bersama.',
                'highlight' => 'Kumpulan jutaan titik air kecil yang melayang di langit itulah yang kita lihat sebagai awan putih!',
                'outro' => 'Angin sepoi-sepoi kemudian mendorong awan putih berarak melintasi gunung dan daratan.',
            ],
            5 => [
                'stage' => '3',
                'badge' => 'Visual 5 • Awan Mendung & Hujan',
                'image' => $images['nusantara'],
                'imageAlt' => 'Awan mendung menurunkan titik hujan ke daratan',
                'title' => 'Saat Awan Penuh, Turunlah Hujan!',
                'intro' => 'Uap air baru terus berdatangan masuk ke dalam awan. Lama-kelamaan awan menjadi tebal, gelap, dan berat.',
                'highlight' => 'Ketika awan sudah terlalu berat menampung titik air, air pun jatuh turun ke Bumi sebagai hujan!',
                'outro' => 'Titik-titik hujan menyirami pohon, taman, sawah, dan membuat udara terasa segar kembali.',
            ],
            6 => [
                'stage' => '3',
                'badge' => 'Visual 6 • Siklus Berputar Lagi',
                'image' => $images['cake-fraction'],
                'imageAlt' => 'Air hujan mengalir kembali ke sungai dan laut',
                'title' => 'Air Mengalir Kembali & Siap Kuis!',
                'intro' => 'Air hujan yang jatuh ke tanah sebagian diserap akar tumbuhan dan sebagian lagi mengalir ke selokan serta sungai.',
                'highlight' => 'Air sungai mengalir kembali menuju laut, lalu siap mengulang petualangan siklus air dari awal!',
                'outro' => 'Hebat! Kamu sudah menamatkan ke-6 halaman visual bab ini. Yuk tekan tombol Mulai Kuis di bawah!',
            ],
        ];
    }

    /**
     * Preset 3-step visual sequences keyed by topic keyword.
     *
     * @return array<string, list<array{title: string, desc: string, img: string}>>
     */
    public function getVisualPresets(): array
    {
        /** @var array<string, string> $images */
        $images = config('ceria.images');

        return [
            'matahari' => [
                ['title' => 'Matahari Bersinar Terang', 'desc' => 'Cahaya matahari memancarkan energi hangat dari langit.', 'img' => $images['planets']],
                ['title' => 'Menyentuh Permukaan Laut', 'desc' => 'Sinar hangatnya mengenai air laut, sungai, dan danau.', 'img' => $images['water-cycle']],
                ['title' => 'Air Menjadi Hangat', 'desc' => 'Suhu air di permukaan naik dan bersiap berubah wujud.', 'img' => $images['plant']],
            ],
            'uap' => [
                ['title' => 'Air Memanas Perlahan', 'desc' => 'Panas matahari membuat air laut bergerak aktif.', 'img' => $images['water-cycle']],
                ['title' => 'Berubah Jadi Uap Ringan', 'desc' => 'Air berubah menjadi gas uap yang sangat ringan.', 'img' => $images['plant']],
                ['title' => 'Melayang Naik ke Langit', 'desc' => 'Uap air terbang tinggi menuju angkasa yang sejuk.', 'img' => $images['planets']],
            ],
            'awan' => [
                ['title' => 'Udara Atas yang Dingin', 'desc' => 'Di ketinggian langit, uap air bertemu udara dingin.', 'img' => $images['planets']],
                ['title' => 'Jadi Titik Air Kecil', 'desc' => 'Uap mengembun menjadi jutaan butir air mungil.', 'img' => $images['plant']],
                ['title' => 'Berkumpul Jadi Awan', 'desc' => 'Butiran air bersatu membentuk awan putih lembut.', 'img' => $images['water-cycle']],
            ],
            'hujan' => [
                ['title' => 'Awan Makin Tebal & Berat', 'desc' => 'Titik air di dalam awan makin penuh dan mendung.', 'img' => $images['water-cycle']],
                ['title' => 'Turun Titik-Titik Hujan', 'desc' => 'Air jatuh membasahi pohon, tanah, dan pegunungan.', 'img' => $images['nusantara']],
                ['title' => 'Mengalir Kembali ke Laut', 'desc' => 'Air sungai membawa hujan kembali ke lautan luas.', 'img' => $images['cake-fraction']],
            ],
        ];
    }
}
