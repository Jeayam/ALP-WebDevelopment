@extends('layouts.app')

@section('title', 'Landing Page (Mobile)')

@section('header')
    <x-page-header>
        <div class="flex items-center gap-gutter-sm">
            <x-ui.avatar :src="config('ceria.images.mascot')" alt="Logo CeriaBelajar" size="sm" class="border-2 border-light-primary" />
            <span class="font-headline text-headline-md text-light-primary">CeriaBelajar</span>
        </div>
        <a href="{{ route('login') }}" class="inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface-container-lowest border-2 border-light-outline-variant text-light-on-surface">
            <span class="font-label text-label-sm">Masuk</span>
        </a>
    </x-page-header>
@endsection

@section('content')
    {{-- Hero Section --}}
    <section aria-label="Pengenalan aplikasi" class="rounded-xl bg-light-primary text-light-on-primary p-gutter-lg flex flex-col gap-gutter-md">
        <x-ui.badge variant="gold" class="self-start">Buku Pelajaran Visual SD</x-ui.badge>

        <h1 class="font-display text-display-lg-mobile text-light-on-primary text-balance">
            Baca Materi Sekolah Jadi Seru &amp; Mudah Dipahami!
        </h1>

        <p class="font-body text-body-md text-light-on-primary-container text-pretty">
            Setiap bab dilengkapi gambar bergerak, ilustrasi bertahap, dan penjelasan visual agar anak paham konsep tanpa bosan.
        </p>

        <div class="flex flex-col gap-gutter-sm pt-gutter-xs">
            <x-ui.button variant="gold" size="lg" icon="menu_book" :href="route('home')" block>
                Coba Baca Sekarang (Tanpa Login)
            </x-ui.button>

            <x-ui.button variant="secondary" size="lg" :href="route('login')" block>
                Masuk / Daftar Akun
            </x-ui.button>
        </div>
    </section>

    {{-- Cuplikan Interaktif Mini (Tanpa Daftar) --}}
    <section aria-label="Cuplikan simulasi interaktif" class="flex flex-col gap-gutter-md">
        <x-ui.section-heading title="Coba Simulasi Mini!">
            <x-ui.badge variant="secondary" size="sm">Gratis</x-ui.badge>
        </x-ui.section-heading>

        <x-ui.card padding="md" class="flex flex-col gap-gutter-md">
            <div class="w-full aspect-[16/9] rounded-lg overflow-hidden bg-light-surface-container-low relative">
                <img src="{{ config('ceria.images.water-cycle') }}" alt="Simulasi mini siklus air" class="w-full h-full object-cover">
                <x-ui.badge id="simBadge" variant="primary" class="absolute bottom-3 left-3">Tahap 1: Air Memanas</x-ui.badge>
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <p id="simDesc" class="font-body text-body-sm text-light-on-surface">
                    Geser pengatur di bawah untuk melihat bagaimana sinar matahari mengubah air laut menjadi awan!
                </p>
                <div class="flex items-center gap-gutter-md pt-gutter-xs">
                    <span class="font-label text-label-sm text-light-on-surface-variant shrink-0">Geser:</span>
                    <input id="simSlider" type="range" min="1" max="3" value="1" aria-label="Simulasi tahap siklus air" class="w-full accent-light-primary">
                </div>
            </div>
        </x-ui.card>
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            const simSlider = document.getElementById('simSlider');
            const simBadge = document.getElementById('simBadge')?.querySelector('span');
            const simDesc = document.getElementById('simDesc');
            if (!simSlider || !simBadge || !simDesc) {
                return;
            }

            const stages = {
                1: {
                    badge: 'Tahap 1: Air Memanas',
                    desc: 'Geser pengatur di bawah untuk melihat bagaimana sinar matahari mengubah air laut menjadi awan!',
                },
                2: {
                    badge: 'Tahap 2: Air Menguap',
                    desc: 'Air berubah menjadi uap air yang sangat ringan lalu terbang naik tinggi ke langit!',
                },
                3: {
                    badge: 'Tahap 3: Jadi Awan & Hujan',
                    desc: 'Uap air mendingin, berkumpul menjadi awan, lalu turun sebagai titik-titik hujan!',
                },
            };

            simSlider.addEventListener('input', () => {
                const stage = stages[simSlider.value];
                if (stage) {
                    simBadge.textContent = stage.badge;
                    simDesc.textContent = stage.desc;
                }
            });
        })();
    </script>
@endpush
