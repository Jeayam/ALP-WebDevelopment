{{--
    Indikator langkah (titik / segmen).
    Contoh: <x-ui.step-dots :current="3" :total="5" variant="dot" />
    Varian: dot (di atas latar primary), bar (header reader).
--}}
@props([
    'current' => 3,
    'total' => 5,
    'variant' => 'dot',
])

@php
    $variants = [
        'dot' => [
            'item' => 'w-3 h-3 rounded-full',
            'done' => 'bg-sunny-gold',
            'todo' => 'bg-light-primary-container border border-light-on-primary',
        ],
        'bar' => [
            'item' => 'w-4 h-2 rounded-full',
            'done' => 'bg-light-primary',
            'todo' => 'bg-light-outline-variant',
        ],
    ];

    $style = $variants[$variant] ?? $variants['dot'];
@endphp

<div {{ $attributes->class('flex items-center gap-gutter-xs') }} aria-hidden="true">
    @for ($step = 1; $step <= $total; $step++)
        <span class="{{ $style['item'] }} {{ $step <= $current ? $style['done'] : $style['todo'] }}"></span>
    @endfor
</div>
