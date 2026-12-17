@extends('layouts.app')

@section('title', 'Bukuku & Riwayat Bacaan (Mobile)')

@section('header')
    <x-page-header>
        <div class="flex flex-col">
            <h1 class="font-headline text-headline-lg text-light-on-surface">Bukuku</h1>
            <span class="font-body text-body-sm text-light-on-surface-variant">Koleksi disukai &amp; riwayat bacaan</span>
        </div>

        <div class="flex items-center gap-gutter-xs shrink-0">
            <a href="{{ route('badges') }}" aria-label="Lihat lencana dan bintang" class="rounded-full">
                <x-star-counter :count="(string) $profile['stars']" />
            </a>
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
    {{-- Filter Koleksi Bukuku (termasuk kategori Disukai) --}}
    <section aria-label="Filter koleksi bukuku">
        <x-filter-pills
            id="myBooksFilter"
            target=".history-book-card"
            filter-attr="status"
            label-size="sm"
            :items="[
                ['value' => 'all', 'label' => 'Semua', 'icon' => 'bookmarks'],
                ['value' => 'liked', 'label' => 'Disukai', 'icon' => 'favorite', 'iconColor' => 'text-light-error'],
                ['value' => 'reading', 'label' => 'Sedang Dibaca', 'icon' => 'auto_stories', 'iconColor' => 'text-light-primary'],
                ['value' => 'completed', 'label' => 'Riwayat Tamat', 'icon' => 'check_circle', 'iconColor' => 'text-light-secondary'],
            ]"
        />
    </section>

    {{-- Daftar Buku (Sedang Dibaca, Disukai, & Riwayat Bacaan) --}}
    <section aria-label="Daftar riwayat bacaan" class="flex flex-col gap-gutter-md">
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

        {{-- Pesan kosong bila tidak ada kartu pada filter aktif --}}
        <div id="myBooksEmptyState" hidden class="rounded-xl bg-light-surface-container-lowest border-2 border-dashed border-light-outline-variant p-gutter-xl flex flex-col items-center text-center gap-gutter-sm">
            <x-ui.icon name="favorite" class="text-display-lg-mobile text-light-outline" />
            <h2 class="font-headline text-title-md text-light-on-surface">Belum Ada Buku di Kategori Ini</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Ketuk tombol hati (❤️) pada buku favoritmu di Beranda agar muncul di kategori Disukai!
            </p>
            <x-ui.button variant="primary" size="sm" icon="menu_book" :href="route('home')">Jelajahi Buku</x-ui.button>
        </div>
    </section>
@endsection

@section('dock')
    <x-bottom-nav active="bukuku" />
@endsection

@push('overlays')
    <x-sidebar-drawer
        :open="false"
        :inline="true"
        active-menu=""
        :child-name="$profile['full_name']"
        :grade="$profile['grade']"
        :stars="(string) $profile['stars']"
    />
@endpush
