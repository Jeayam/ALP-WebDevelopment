@extends('layouts.app')

@section('title', 'Info Orang Tua (Mobile)')

@section('header')
    <x-page-header>
        <x-ui.icon-button icon="arrow_back" label="Kembali ke layar anak" :href="route('profile')" />
        <x-ui.badge variant="primary-soft" icon="family_restroom">Info Orang Tua</x-ui.badge>
    </x-page-header>
@endsection

@section('content')
    <div class="flex flex-col gap-gutter-xs">
        <h1 class="font-headline text-headline-lg text-light-on-surface">
            Pendampingan {{ $profile['nickname'] ?? 'Bima' }}
        </h1>
        <p class="font-body text-body-sm text-light-on-surface-variant">
            Ringkasan singkat bacaan anak untuk menemani belajar santai di rumah.
        </p>
    </div>

    {{-- 1. Kartu Posisi Bacaan Terakhir --}}
    <section aria-label="Posisi bacaan terakhir">
        <x-reading-progress-card :child-name="$profile['nickname'] ?? 'Bima'" />
    </section>

    {{-- 2. Stempel Kebiasaan Mingguan --}}
    <section aria-label="Stempel kebiasaan mingguan">
        <x-weekly-stamps />
    </section>

    {{-- 3. Pemantik Obrolan Santai --}}
    <section aria-label="Pemantik obrolan santai">
        <x-talk-prompts />
    </section>
@endsection
