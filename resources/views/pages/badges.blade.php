@extends('layouts.app')

@section('title', 'Lencana & Bintang (Mobile)')

@section('header')
    <x-page-header>
        <div class="flex items-center gap-gutter-sm">
            <x-ui.icon-button icon="arrow_back" label="Kembali ke profil" :href="route('profile')" />
            <h1 class="font-headline text-headline-md text-light-on-surface">Lencana &amp; Bintang</h1>
        </div>

        <div class="flex items-center gap-gutter-xs">
            <x-star-counter :count="(string) $profile['stars']" />
            <x-ui.icon-button
                icon="menu"
                label="Buka menu samping"
                :href="route('menu')"
                data-overlay-open="sidebar-drawer"
            />
        </div>
    </x-page-header>
@endsection

@section('content')
    @php($unlockedCount = count(array_filter($medals, fn (array $medal): bool => $medal['unlocked'])))

    {{-- Hero Total Stars & Level Progress --}}
    <section aria-label="Total bintang dan level" class="rounded-xl bg-light-primary text-light-on-primary p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between gap-gutter-md">
            <div class="flex flex-col gap-gutter-xs">
                <x-ui.badge variant="gold" icon="workspace_premium" :icon-fill="true" class="self-start">
                    Level 2 • Penjelajah Visual
                </x-ui.badge>
                <h2 class="font-display text-display-lg-mobile text-light-on-primary tabular-nums">
                    {{ $profile['stars'] }} Bintang
                </h2>
                <p class="font-body text-body-sm text-light-on-primary-container">
                    @if ($profile['stars'] < 80)
                        {{ 80 - $profile['stars'] }} bintang lagi untuk membuka lencana <strong class="text-light-on-primary">Ilmuwan Cilik</strong>!
                    @else
                        Hebat! Lencana <strong class="text-light-on-primary">Ilmuwan Cilik</strong> sudah terbuka!
                    @endif
                </p>
            </div>

            <div class="w-16 h-16 rounded-full bg-sunny-gold text-light-on-surface border-4 border-sunny-tint inline-flex items-center justify-center shrink-0">
                <x-ui.icon name="star" fill class="text-display-lg-mobile" />
            </div>
        </div>

        <div class="flex flex-col gap-gutter-xs">
            <div class="w-full h-3 rounded-full bg-light-primary-container overflow-hidden">
                <div class="h-full bg-sunny-gold rounded-full" style="width: {{ min(100, round($profile['stars'] / 80 * 100)) }}%"></div>
            </div>
            <div class="flex items-center justify-between font-label text-label-sm text-light-on-primary-container">
                <span>2 Buku Tamat • 1 Sedang Dibaca</span>
                <span class="font-mono tabular-nums">{{ min($profile['stars'], 80) }}/80 ★</span>
            </div>
        </div>
    </section>

    {{-- Badge Medals Grid --}}
    <section aria-label="Koleksi lencana" class="flex flex-col gap-gutter-md">
        <x-ui.section-heading
            :title="'Koleksi Lencana ' . $profile['nickname']"
            :meta="$unlockedCount . '/' . count($medals) . ' Terbuka'"
            meta-tone="muted"
        />

        <div class="grid grid-cols-2 gap-gutter-md items-stretch">
            @foreach ($medals as $medal)
                <x-badge-medal
                    :icon="$medal['icon']"
                    :title="$medal['title']"
                    :description="$medal['description']"
                    :unlocked="$medal['unlocked']"
                    :reward-text="$medal['rewardText']"
                />
            @endforeach
        </div>
    </section>

    {{-- Book Progress & Stars Breakdown --}}
    <section aria-label="Progres bintang per buku" class="flex flex-col gap-gutter-md">
        <x-ui.section-heading title="Progres Buku & Bintang" :meta="count($progressBooks) . ' Buku'" meta-tone="muted" />

        <div class="flex flex-col gap-gutter-md">
            @foreach ($progressBooks as $book)
                <x-book-progress-item
                    :slug="$book['slug']"
                    :liked="$book['liked']"
                    :title="$book['title']"
                    :topic="$book['topic']"
                    :image="$book['image']"
                    :image-alt="$book['imageAlt']"
                    :status="$book['status']"
                    :current-page="$book['currentPage']"
                    :total-pages="$book['totalPages']"
                    :stars-earned="$book['starsEarned']"
                    :stars-total="$book['starsTotal']"
                    :last-read="$book['lastRead']"
                    :cta-href="route('reader', ['page' => $book['targetPage']])"
                />
            @endforeach
        </div>
    </section>
@endsection

@section('dock')
    <x-bottom-nav active="profil" />
@endsection

@push('overlays')
    <x-sidebar-drawer
        :open="false"
        :inline="true"
        active-menu="lencana"
        :child-name="$profile['full_name']"
        :grade="$profile['grade']"
        :stars="(string) $profile['stars']"
    />
@endpush
