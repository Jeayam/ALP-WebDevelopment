@extends('layouts.app')

@section('title', 'Beranda (Mobile)')
@section('main-class', 'gap-gutter-xl')

@section('header')
    <header
        data-smart-top
        class="ceria-top-bar sticky top-0 z-30 bg-light-background/95 backdrop-blur-md px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between gap-gutter-md border-b border-transparent"
    >
        <div class="flex flex-col gap-gutter-xs min-w-0">
            <h1 class="font-display text-display-lg-mobile text-light-on-surface truncate">
                Halo, <span data-profile-nickname>{{ $profile['nickname'] }}</span>!
            </h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Ayo belajar hal seru hari ini!
            </p>
        </div>

        <div class="flex items-center gap-gutter-xs shrink-0">
            <a href="{{ route('badges') }}" aria-label="Lihat lencana dan bintang" class="rounded-full">
                <x-star-counter :count="(string) $profile['stars']" />
            </a>
            <a href="{{ route('profile') }}" aria-label="Buka profil {{ $profile['nickname'] }}" class="rounded-full shrink-0">
                <x-ui.avatar data-profile-avatar :src="$profile['avatar']" size="md" class="border-2 border-light-primary" />
            </a>
            <x-ui.icon-button
                icon="menu"
                label="Buka menu samping"
                :href="route('menu')"
                data-overlay-open="sidebar-drawer"
            />
        </div>
    </header>
@endsection

@section('content')
    {{-- Search Pill (form GET ke Beranda) --}}
    <x-search-bar :value="$searchQuery" />

    {{-- Adventure Hero Card (Lanjut Petualangan) --}}
    <section aria-label="Lanjutkan belajar">
        <x-continue-card />
    </section>

    {{-- Quick Circular Categories --}}
    <section aria-label="Pilih topik seru" class="flex flex-col gap-gutter-md">
        <x-ui.section-heading title="Topik Seru" meta="Lihat Semua" :meta-href="route('my-books')" />

        <x-filter-pills id="topicChips" target=".book-card" filter-attr="tag" :active="$activeTopic" class="gap-gutter-md" />
    </section>

    {{-- 2-Column Illustrated Storybook Grid --}}
    <section aria-label="Buku cerita visual" class="flex flex-col gap-gutter-md">
        <x-ui.section-heading title="Buku Cerita Visual" :meta="count($books) . ' Cerita'" meta-tone="muted" />

        @if ($books === [])
            <x-ui.card padding="lg" class="flex flex-col items-center text-center gap-gutter-sm">
                <x-ui.icon name="search_off" class="text-display-lg-mobile text-light-outline" />
                <p class="font-body text-body-sm text-light-on-surface-variant">
                    Cerita "{{ $searchQuery }}" belum ditemukan. Coba kata kunci lain, ya!
                </p>
                <x-ui.button variant="primary" size="sm" :href="route('home')">Lihat Semua Cerita</x-ui.button>
            </x-ui.card>
        @else
            <div class="grid grid-cols-2 gap-gutter-md items-stretch" id="bookGrid">
                @foreach ($books as $book)
                    <x-book-card
                        :slug="$book['slug']"
                        :liked="$book['liked']"
                        :title="$book['title']"
                        :duration="$book['duration']"
                        :parts="$book['parts']"
                        :stars-reward="$book['starsReward']"
                        :badge="$book['badge']"
                        :badge-variant="$book['badgeVariant']"
                        :tag="$book['tag']"
                        :image="$book['image']"
                        :image-alt="$book['imageAlt']"
                        :description="$book['description']"
                        :highlight1="$book['highlight1']"
                        :highlight2="$book['highlight2']"
                    />
                @endforeach
            </div>
        @endif
    </section>
@endsection

@section('dock')
    <x-bottom-nav active="belajar" />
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
    <x-book-preview-modal :open="false" :inline="true" />
@endpush
