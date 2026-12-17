{{--
    Kartu pencapaian / statistik (dipakai di Profil & Selesai Membaca).
    Varian: tint (bintang emas), surface (putih), secondary (hijau toska).
--}}
@props([
    'icon' => 'star',
    'iconFill' => true,
    'value' => '24 Bintang',
    'label' => 'Total Bintang',
    'variant' => 'tint',
])

@php
    $styles = [
        'tint' => [
            'icon' => 'text-light-on-surface',
            'value' => 'text-light-on-surface',
            'label' => 'text-light-on-surface-variant',
        ],
        'surface' => [
            'icon' => 'text-light-secondary',
            'value' => 'text-light-on-surface',
            'label' => 'text-light-on-surface-variant',
        ],
        'secondary' => [
            'icon' => 'text-light-on-secondary-container',
            'value' => 'text-light-on-secondary-container',
            'label' => 'text-light-on-secondary-container',
        ],
    ];

    $tone = $styles[$variant] ?? $styles['tint'];
@endphp

<x-ui.card :variant="$variant" padding="md" {{ $attributes->class('flex flex-col gap-gutter-xs items-center text-center') }}>
    <x-ui.icon :name="$icon" :fill="$iconFill" class="text-headline-lg {{ $tone['icon'] }}" />
    <span class="font-headline text-headline-md tabular-nums {{ $tone['value'] }}">{{ $value }}</span>
    <span class="font-body text-body-sm {{ $tone['label'] }}">{{ $label }}</span>
</x-ui.card>
