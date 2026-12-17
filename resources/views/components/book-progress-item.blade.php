{{--
    Kartu progres bacaan buku beserta tombol Like (❤️) dan bintang yang didapatkan.
    Dipakai di halaman Bukuku (/bukuku) serta Lencana & Bintang (/lencana).
--}}
@props([
    'slug' => null,
    'liked' => false,
    'title' => 'Planet di Angkasa',
    'topic' => 'Alam & IPA',
    'image' => config('ceria.images.planets'),
    'imageAlt' => 'Sampul buku Planet di Angkasa',
    'status' => 'completed',
    'currentPage' => 6,
    'totalPages' => 6,
    'starsEarned' => 20,
    'starsTotal' => 20,
    'lastRead' => 'Selesai dibaca kemarin',
    'ctaLabel' => null,
    'ctaHref' => route('reader'),
])

@php
    $bookSlug = $slug ?? \Illuminate\Support\Str::slug($title);
    $isCompleted = $status === 'completed';
    $isReading = $status === 'reading';
    $statusLabel = $isCompleted ? 'Tamat' : ($isReading ? 'Sedang Dibaca' : 'Belum Mulai');
    $statusVariant = $isCompleted ? 'secondary' : ($isReading ? 'tint-outline' : 'surface');
    $buttonLabel = $ctaLabel ?? ($isCompleted ? 'Baca Ulang' : ($isReading ? 'Lanjut Hal. ' . $currentPage : 'Mulai Baca'));
    $buttonVariant = $isReading ? 'primary' : ($isCompleted ? 'tonal' : 'gold');
@endphp

<x-ui.card
    data-status="{{ $status }}"
    data-book-slug="{{ $bookSlug }}"
    data-liked="{{ $liked ? 'true' : 'false' }}"
    padding="md"
    {{ $attributes->class('history-book-card ceria-card-lift flex flex-col gap-gutter-md') }}
>
    <div class="flex items-start gap-gutter-md">
        <img src="{{ $image }}" alt="{{ $imageAlt }}" class="w-20 h-20 rounded-lg object-cover border border-light-outline-variant shrink-0">

        <div class="flex flex-col gap-gutter-xs flex-1 min-w-0">
            <div class="flex items-center justify-between gap-gutter-xs">
                <x-ui.badge :variant="$statusVariant" size="sm" :icon="$isCompleted ? 'check_circle' : 'auto_stories'" icon-class="text-label-sm">
                    {{ $statusLabel }}
                </x-ui.badge>

                <div class="flex items-center gap-gutter-xs shrink-0">
                    <span class="inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full {{ $starsEarned > 0 ? 'bg-sunny-tint border border-sunny-gold text-light-on-surface' : 'bg-light-surface-container text-light-on-surface-variant' }}">
                        <x-ui.icon name="star" :fill="$starsEarned > 0" class="text-label-sm {{ $starsEarned > 0 ? 'text-sunny-gold' : '' }}" />
                        <span class="font-mono text-mono-sm tabular-nums">{{ $starsEarned }}/{{ $starsTotal }}</span>
                    </span>

                    <button
                        type="button"
                        data-like-book="{{ $bookSlug }}"
                        aria-pressed="{{ $liked ? 'true' : 'false' }}"
                        aria-label="Sukai buku {{ $title }}"
                        class="like-btn w-8 h-8 rounded-full bg-light-surface-container-low border border-light-outline-variant inline-flex items-center justify-center {{ $liked ? 'is-liked text-light-error' : 'text-light-on-surface-variant' }}"
                    >
                        <x-ui.icon name="favorite" :fill="$liked" class="like-icon text-body-md" />
                    </button>
                </div>
            </div>

            <h3 class="font-headline text-title-md text-light-on-surface text-balance">{{ $title }}</h3>
            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $topic }} • {{ $lastRead }}</p>
        </div>
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <div class="flex items-center justify-between">
            <span class="font-label text-label-sm text-light-on-surface-variant">Progres Halaman</span>
            <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $currentPage }}/{{ $totalPages }} Halaman</span>
        </div>
        <x-ui.progress-bar :value="$currentPage" :max="$totalPages" />
    </div>

    <div class="flex items-center justify-between gap-gutter-sm pt-gutter-xs">
        <span class="font-label text-label-sm {{ $starsEarned > 0 ? 'text-light-secondary' : 'text-light-on-surface-variant' }}">
            @if ($isCompleted)
                +{{ $starsEarned }} Bintang didapatkan!
            @elseif ($starsEarned > 0)
                +{{ $starsEarned }} Bintang terkumpul
            @else
                Hadiah {{ $starsTotal }} Bintang menanti
            @endif
        </span>

        <x-ui.button
            :variant="$buttonVariant"
            size="sm"
            label-size="sm"
            :icon-right="$isCompleted ? 'replay' : 'arrow_forward'"
            :href="$ctaHref"
        >
            {{ $buttonLabel }}
        </x-ui.button>
    </div>
</x-ui.card>
