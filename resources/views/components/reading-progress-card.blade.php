{{--
    Kartu posisi bacaan terakhir anak pada halaman Info Orang Tua.
--}}
@props([
    'badge' => 'Posisi Bacaan Terakhir',
    'childName' => 'Bima',
    'chapterTitle' => 'Bab 3: Siklus Air',
    'currentPage' => 4,
    'totalPages' => 6,
    'ctaLabel' => 'Intip Materi Ini',
    'ctaHref' => route('reader'),
])

<x-ui.card padding="lg" {{ $attributes->class('flex flex-col gap-gutter-md') }}>
    <div class="flex items-center justify-between gap-gutter-sm">
        <x-ui.badge variant="surface">{{ $badge }}</x-ui.badge>
        <span class="font-mono text-mono-sm text-light-primary tabular-nums">{{ $currentPage }}/{{ $totalPages }}</span>
    </div>

    <p class="font-body text-body-md text-light-on-surface">
        <strong class="font-bold">{{ $childName }} sedang membaca {{ $chapterTitle }}</strong> — Halaman {{ $currentPage }} dari {{ $totalPages }}
    </p>

    <x-ui.progress-bar :value="$currentPage" :max="$totalPages" />

    <x-ui.button variant="primary" size="lg" icon="visibility" :href="$ctaHref" block>{{ $ctaLabel }}</x-ui.button>
</x-ui.card>
