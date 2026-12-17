{{--
    Tombol pill. Menjadi <a> bila ada href.
    Contoh: <x-ui.button variant="gold" icon="menu_book" block>Coba Baca Sekarang</x-ui.button>
--}}
@props([
    'variant' => 'primary',
    'size' => 'md',
    'labelSize' => 'lg',
    'icon' => null,
    'iconRight' => null,
    'iconFill' => false,
    'iconClass' => 'text-body-md',
    'href' => null,
    'type' => 'button',
    'block' => false,
])

@php
    $variants = [
        'primary' => 'bg-light-primary text-light-on-primary',
        'gold' => 'bg-sunny-gold text-light-on-surface',
        'secondary' => 'bg-light-surface-container-lowest text-light-primary',
        'secondary-solid' => 'bg-light-secondary text-light-on-secondary',
        'tonal' => 'bg-light-secondary-container text-light-on-secondary-container',
        'tonal-outline' => 'bg-light-secondary-container text-light-on-secondary-container border border-light-secondary',
        'tint-outline' => 'bg-sunny-tint border border-sunny-gold text-light-on-surface',
        'ghost' => 'text-light-primary',
    ];

    $sizes = [
        'xs' => 'px-gutter-md py-gutter-xs',
        'sm' => 'px-gutter-md py-gutter-sm',
        'md' => 'px-gutter-lg py-gutter-sm',
        'lg' => 'px-gutter-lg py-gutter-md',
    ];

    $classes = [
        'inline-flex items-center justify-center rounded-full',
        $block ? 'w-full gap-gutter-sm' : 'gap-gutter-xs',
        $sizes[$size] ?? $sizes['md'],
        $variants[$variant] ?? $variants['primary'],
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
@else
    <button type="{{ $type }}" {{ $attributes->class($classes) }}>
@endif
    @if ($icon)
        <x-ui.icon :name="$icon" :fill="$iconFill" :class="$iconClass" />
    @endif
    <span class="font-label {{ $labelSize === 'sm' ? 'text-label-sm' : 'text-label-lg' }}">{{ $slot }}</span>
    @if ($iconRight)
        <x-ui.icon :name="$iconRight" :class="$iconClass" />
    @endif
@if ($href)
    </a>
@else
    </button>
@endif
