{{--
    Tombol ikon bulat (kembali / tutup). Menjadi <a> bila ada href.
    Contoh: <x-ui.icon-button icon="close" label="Tutup" :href="route('home')" />
--}}
@props([
    'icon' => 'arrow_back',
    'label' => 'Kembali',
    'href' => null,
    'size' => 'md',
    'variant' => 'lowest',
])

@php
    $sizes = [
        'md' => ['w-11 h-11', ''],
        'drawer' => ['w-10 h-10', 'text-body-md'],
        'sm' => ['w-9 h-9', 'text-body-md'],
    ];

    $variants = [
        'lowest' => 'bg-light-surface-container-lowest border-2 border-light-outline-variant',
        'low' => 'bg-light-surface-container-low border-2 border-light-outline-variant',
        'low-thin' => 'bg-light-surface-container-low border border-light-outline-variant',
        'plain' => 'bg-light-surface-container-low',
    ];

    [$sizeClass, $iconClass] = $sizes[$size] ?? $sizes['md'];

    $classes = ['inline-flex items-center justify-center rounded-full text-light-on-surface shrink-0', $sizeClass, $variants[$variant] ?? $variants['lowest']];
@endphp

@if ($href)
    <a href="{{ $href }}" aria-label="{{ $label }}" {{ $attributes->class($classes) }}>
        <x-ui.icon :name="$icon" :class="$iconClass" />
    </a>
@else
    <button type="button" aria-label="{{ $label }}" {{ $attributes->class($classes) }}>
        <x-ui.icon :name="$icon" :class="$iconClass" />
    </button>
@endif
