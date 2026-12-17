{{--
    Top bar halaman standar yang sticky & responsif terhadap arah scroll
    (otomatis muncul saat scroll ke atas, dan bersembunyi lembut saat scroll jauh ke bawah).
--}}
@props([
    'surface' => 'surface',
    'bordered' => true,
    'smartScroll' => true,
])

@php
    $surfaces = [
        'surface' => 'bg-light-surface/95 backdrop-blur-md',
        'lowest' => 'bg-light-surface-container-lowest/95 backdrop-blur-md',
        'transparent' => 'bg-transparent',
    ];
@endphp

<header
    @if ($smartScroll) data-smart-top @endif
    {{ $attributes->class([
        'ceria-top-bar sticky top-0 z-30 px-page-margin pt-gutter-lg pb-gutter-md flex items-center justify-between gap-gutter-sm',
        'border-b border-light-outline-variant' => $bordered,
        $surfaces[$surface] ?? $surfaces['surface'],
    ]) }}
>
    @if (isset($left) || isset($center) || isset($right))
        <div>{{ $left ?? '' }}</div>
        @isset($center)
            <div>{{ $center }}</div>
        @endisset
        <div>{{ $right ?? '' }}</div>
    @else
        {{ $slot }}
    @endif
</header>
