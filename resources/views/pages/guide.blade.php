@extends('layouts.app')

@section('title', 'Panduan Belajar (Mobile)')

@section('header')
    <x-page-header>
        <div class="flex items-center gap-gutter-sm">
            <x-ui.icon-button icon="arrow_back" label="Kembali ke beranda" :href="route('home')" />
            <h1 class="font-headline text-headline-md text-light-on-surface">Panduan Belajar</h1>
        </div>

        <x-ui.icon-button
            icon="menu"
            label="Buka menu samping"
            :href="route('menu')"
            data-overlay-open="sidebar-drawer"
        />
    </x-page-header>
@endsection

@section('content')
    {{-- Hero Sambutan Ramah Anak & Orang Tua --}}
    <section aria-label="Sambutan panduan belajar" class="rounded-xl bg-light-primary text-light-on-primary p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
            <x-ui.avatar :src="config('ceria.images.mascot')" alt="Maskot CeriaBelajar" size="lg" class="border-2 border-sunny-gold shrink-0" />
            <div class="flex flex-col gap-gutter-xs">
                <x-ui.badge variant="gold" class="self-start">Mudah &amp; Menyenangkan</x-ui.badge>
                <h2 class="font-headline text-headline-md text-light-on-primary text-balance">
                    Cara Seru Belajar Lewat Gambar!
                </h2>
            </div>
        </div>

        <p class="font-body text-body-sm text-light-on-primary-container text-pretty">
            Di CeriaBelajar, adik-adik tidak perlu pusing menghafal tulisan panjang. Setiap pelajaran dijelaskan lewat gambar bertahap yang mudah dibayangkan bersama Ayah dan Ibu di rumah.
        </p>
    </section>

    {{-- Tab Switcher: Panduan Adik SD vs Panduan Orang Tua --}}
    <section aria-label="Pilih pembaca panduan" class="flex flex-col gap-gutter-md">
        <x-ui.segmented-control
            id="guideTabs"
            variant="track-lg"
            active="anak"
            :options="[
                ['value' => 'anak', 'label' => 'Untuk Adik SD'],
                ['value' => 'ortu', 'label' => 'Untuk Ayah & Ibu'],
            ]"
        />

        {{-- Panel 1: Panduan Anak SD --}}
        <div id="guidePanelAnak" class="flex flex-col gap-gutter-md">
            @foreach ($guideSections['anak'] as $step)
                <x-guide-step-card
                    :number="$step['number'] ?? null"
                    :icon="$step['icon'] ?? null"
                    :icon-fill="$step['iconFill'] ?? false"
                    :circle-tone="$step['circleTone']"
                    :variant="$step['variant']"
                    :title="$step['title']"
                    :description="$step['description']"
                />
            @endforeach
        </div>

        {{-- Panel 2: Panduan Orang Tua --}}
        <div id="guidePanelOrtu" hidden class="flex flex-col gap-gutter-md">
            @foreach ($guideSections['ortu'] as $step)
                <x-guide-step-card
                    :number="$step['number'] ?? null"
                    :icon="$step['icon'] ?? null"
                    :icon-fill="$step['iconFill'] ?? false"
                    :circle-tone="$step['circleTone']"
                    :variant="$step['variant']"
                    :title="$step['title']"
                    :description="$step['description']"
                />
            @endforeach

            <x-ui.button variant="tonal-outline" size="lg" icon="family_restroom" :href="route('parents')" block>
                Buka Halaman Info Orang Tua
            </x-ui.button>
        </div>
    </section>

    {{-- CTA Mulai Membaca --}}
    <section aria-label="Mulai belajar sekarang">
        <x-ui.button variant="primary" size="lg" icon="menu_book" icon-right="arrow_forward" :href="route('home')" block>
            Yuk, Mulai Membaca Sekarang!
        </x-ui.button>
    </section>
@endsection

@section('dock')
    <x-bottom-nav active="belajar" />
@endsection

@push('overlays')
    <x-sidebar-drawer
        :open="false"
        :inline="true"
        active-menu="panduan"
        :child-name="$profile['full_name']"
        :grade="$profile['grade']"
        :stars="(string) $profile['stars']"
    />
@endpush

@push('scripts')
    <script>
        (function () {
            const guideTabs = document.getElementById('guideTabs');
            const panelAnak = document.getElementById('guidePanelAnak');
            const panelOrtu = document.getElementById('guidePanelOrtu');

            guideTabs?.addEventListener('segment-change', (event) => {
                const isOrtu = event.detail.value === 'ortu';
                if (panelAnak && panelOrtu) {
                    panelAnak.hidden = isOrtu;
                    panelOrtu.hidden = !isOrtu;
                }
            });
        })();
    </script>
@endpush
