@extends('layouts.focus')

@section('title', 'Selesai Bab (Mobile)')
@section('shell-class', 'px-page-margin py-gutter-xl justify-between gap-gutter-lg')

@section('content')
    <header class="flex items-center justify-end">
        <x-ui.icon-button icon="close" label="Tutup halaman selesai" :href="route('home')" />
    </header>

    <main class="flex flex-col items-center text-center gap-gutter-lg">
        <x-ui.avatar :src="config('ceria.images.mascot')" alt="Maskot monyet merayakan keberhasilan" size="2xl" class="border-4 border-sunny-gold" />

        <div class="flex flex-col gap-gutter-xs">
            <x-ui.badge variant="gold" class="self-center">Hebat Sekali, {{ $profile['nickname'] }}!</x-ui.badge>
            <h1 class="font-display text-display-lg-mobile text-light-primary text-balance">
                Bab 3: Siklus Air Selesai!
            </h1>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
                Kamu sudah membaca seluruh cerita visual dan menjawab kuis dengan sangat baik.
            </p>
        </div>

        {{-- Reward & Daily Streak Cards --}}
        <div class="w-full grid grid-cols-2 gap-gutter-md">
            <x-stat-card
                icon="star"
                :icon-fill="true"
                :value="'+' . $rewardStars . ' Bintang'"
                label="Hadiah Kuis"
                variant="tint"
            />

            <x-stat-card
                icon="local_fire_department"
                :icon-fill="true"
                :value="$profile['streak_days'] . ' Hari!'"
                label="Target Harian"
                variant="secondary"
            />
        </div>
    </main>

    <footer class="flex flex-col gap-gutter-sm">
        <x-ui.button variant="primary" size="lg" icon="menu_book" :href="route('home')" block>
            Kembali ke Daftar Buku
        </x-ui.button>
    </footer>
@endsection
