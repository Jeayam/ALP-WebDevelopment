{{--
    Badge / pill label kecil.
    Contoh: <x-ui.badge variant="secondary" icon="animation">Ada Animasi</x-ui.badge>
--}}
@props([
    'variant' => 'gold',
    'size' => 'md',
    'icon' => null,
    'iconFill' => false,
    'iconClass' => 'text-body-sm',
])

@php
    $variants = [
        'gold' => 'bg-sunny-gold text-light-on-surface',
        'tint' => 'bg-sunny-tint text-light-on-surface',
        'tint-outline' => 'bg-sunny-tint border border-sunny-gold text-light-on-surface',
        'secondary' => 'bg-light-secondary-container text-light-on-secondary-container',
        'secondary-solid' => 'bg-light-secondary text-light-on-secondary',
        'tertiary' => 'bg-light-tertiary text-light-on-tertiary',
        'surface' => 'bg-light-surface-variant text-light-on-surface-variant',
        'surface-primary' => 'bg-light-surface-variant text-light-primary',
        'primary' => 'bg-light-primary text-light-on-primary',
        'primary-container' => 'bg-light-primary-container text-light-on-primary',
        'primary-soft' => 'bg-light-primary/10 text-light-primary border border-light-primary/20',
    ];

    $sizes = [
        'md' => 'px-gutter-md py-gutter-xs',
        'sm' => 'px-gutter-sm py-gutter-xs',
    ];
@endphp

<span {{ $attributes->class(['inline-flex items-center gap-gutter-xs rounded-full', $sizes[$size] ?? $sizes['md'], $variants[$variant] ?? $variants['gold']]) }}>
    @if ($icon)
        <x-ui.icon :name="$icon" :fill="$iconFill" :class="$iconClass" />
    @endif
    <span class="font-label text-label-sm">{{ $slot }}</span>
</span>
