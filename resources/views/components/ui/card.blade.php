{{--
    Kartu permukaan standar.
    Contoh: <x-ui.card variant="tint" padding="lg" class="flex flex-col gap-gutter-md">...</x-ui.card>
--}}
@props([
    'variant' => 'surface',
    'padding' => 'md',
    'as' => 'article',
])

@php
    $variants = [
        'surface' => 'bg-light-surface-container-lowest border-2 border-light-outline-variant',
        'surface-primary' => 'bg-light-surface-container-lowest border-2 border-light-primary',
        'tint' => 'bg-sunny-tint border-2 border-sunny-gold',
        'secondary' => 'bg-light-secondary-container border-2 border-light-secondary',
        'primary' => 'bg-light-primary text-light-on-primary',
    ];

    $paddings = [
        'md' => 'p-gutter-md',
        'lg' => 'p-gutter-lg',
    ];
@endphp

<{{ $as }} {{ $attributes->class(['rounded-xl', $variants[$variant] ?? $variants['surface'], $paddings[$padding] ?? $paddings['md']]) }}>
    {{ $slot }}
</{{ $as }}>
