{{--
    Kartu langkah panduan belajar (ikon/angka bulat + judul + deskripsi).
    Dipakai di halaman Panduan Belajar untuk anak dan orang tua.
--}}
@props([
    'number' => null,
    'icon' => null,
    'iconFill' => false,
    'circleTone' => 'gold',
    'variant' => 'surface',
    'title' => 'Pilih Buku & Ketuk Hati (❤️)',
    'description' => 'Pilih cerita bergambar yang kamu suka di Beranda.',
])

@php
    $circleTones = [
        'gold' => 'bg-sunny-gold text-light-on-surface',
        'secondary' => 'bg-light-secondary-container text-light-on-secondary-container',
        'surface-primary' => 'bg-light-surface-variant text-light-primary',
        'primary' => 'bg-light-primary text-light-on-primary',
    ];
@endphp

<x-ui.card :variant="$variant" padding="md" {{ $attributes->class('flex items-start gap-gutter-md') }}>
    <span class="w-11 h-11 rounded-full inline-flex items-center justify-center shrink-0 font-headline text-title-md {{ $circleTones[$circleTone] ?? $circleTones['gold'] }}">
        @if ($icon)
            <x-ui.icon :name="$icon" :fill="$iconFill" class="text-headline-md" />
        @else
            {{ $number }}
        @endif
    </span>
    <div class="flex flex-col gap-gutter-xs">
        <h3 class="font-headline text-title-md text-light-on-surface">{{ $title }}</h3>
        <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">{{ $description }}</p>
    </div>
</x-ui.card>
