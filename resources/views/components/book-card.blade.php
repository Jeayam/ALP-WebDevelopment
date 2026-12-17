{{--
    Kartu buku cerita visual di grid 2 kolom Beranda, dilengkapi tombol Like (❤️) di pojok sampul.
--}}
@props([
    'slug' => null,
    'liked' => false,
    'title' => 'Planet di Angkasa',
    'duration' => '10 Menit',
    'parts' => '6 Bagian Cerita',
    'starsReward' => '+20 Bintang',
    'badge' => 'Ada Animasi',
    'previewBadge' => null,
    'badgeVariant' => 'secondary',
    'tag' => 'ipa',
    'image' => config('ceria.images.planets'),
    'imageAlt' => 'Ilustrasi planet tata surya dan roket',
    'description' => 'Yuk ikut menjelajahi cerita bergambar seru ini! Ada ilustrasi interaktif dan penjelasan visual bertahap yang mudah dipahami.',
    'highlight1' => 'Ilustrasi berwarna dengan tahapan cerita jelas',
    'highlight2' => 'Kuis seru berhadiah bintang di akhir bab',
    'href' => route('books.preview'),
    'readHref' => route('reader'),
    'overlayTarget' => 'book-preview-modal',
])

@php
    $bookSlug = $slug ?? \Illuminate\Support\Str::slug($title);
@endphp

<article
    data-tag="{{ $tag }}"
    data-book-slug="{{ $bookSlug }}"
    data-liked="{{ $liked ? 'true' : 'false' }}"
    {{ $attributes->class('book-card ceria-card-lift relative h-full bg-light-surface-container-lowest border-2 border-light-outline-variant rounded-lg hover:border-light-primary') }}
>
    {{-- Tombol Like (Favorit) --}}
    <button
        type="button"
        data-like-book="{{ $bookSlug }}"
        aria-pressed="{{ $liked ? 'true' : 'false' }}"
        aria-label="Sukai buku {{ $title }}"
        class="like-btn absolute top-3.5 right-3.5 z-10 w-8 h-8 rounded-full bg-light-surface-container-lowest/90 backdrop-blur-sm border border-light-outline-variant inline-flex items-center justify-center shadow-sm {{ $liked ? 'is-liked text-light-error' : 'text-light-on-surface-variant' }}"
    >
        <x-ui.icon name="favorite" :fill="$liked" class="like-icon text-body-md" />
    </button>

    <a
        href="{{ $href }}"
        @if ($overlayTarget)
            data-overlay-open="{{ $overlayTarget }}"
            data-preview-slug="{{ $bookSlug }}"
            data-preview-title="{{ $title }}"
            data-preview-duration="{{ $duration }}"
            data-preview-parts="{{ $parts }}"
            data-preview-stars="{{ $starsReward }}"
            data-preview-badge="{{ $previewBadge ?? ($badge === 'Ada Animasi' ? 'Ada Animasi Seru!' : $badge) }}"
            data-preview-image="{{ $image }}"
            data-preview-image-alt="{{ $imageAlt }}"
            data-preview-description="{{ $description }}"
            data-preview-highlight-1="{{ $highlight1 }}"
            data-preview-highlight-2="{{ $highlight2 }}"
            data-preview-cta-href="{{ $readHref }}"
        @endif
        class="h-full p-gutter-sm flex flex-col gap-gutter-sm"
    >
        <div class="relative w-full aspect-[4/3] rounded-md overflow-hidden bg-light-surface-container-low">
            <img src="{{ $image }}" alt="{{ $imageAlt }}" class="book-card-img w-full h-full object-cover">
        </div>
        <div class="flex flex-col gap-gutter-xs flex-1 px-gutter-xs">
            <x-ui.badge :variant="$badgeVariant" size="sm" class="self-start">{{ $badge }}</x-ui.badge>
            <h3 class="font-title text-title-md text-light-on-surface text-balance">{{ $title }}</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-auto">{{ $duration }}</p>
        </div>
    </a>
</article>
