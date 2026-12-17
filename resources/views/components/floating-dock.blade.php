{{--
    Wadah dock melayang di bagian bawah layar (dipakai oleh bottom-nav, reader-dock, quiz submit dock).
    Mendukung perilaku responsif arah scroll (data-smart-bottom).
--}}
@props([
    'as' => 'footer',
    'justify' => 'between',
    'smartScroll' => false,
])

@php
    $justifies = [
        'between' => 'justify-between gap-gutter-sm',
        'around' => 'justify-around',
    ];
@endphp

<{{ $as }}
    @if ($smartScroll) data-smart-bottom @endif
    {{ $attributes->class([
        'ceria-bottom-dock fixed bottom-4 left-1/2 -translate-x-1/2 w-[calc(100%-32px)] max-w-[358px] z-30 bg-light-surface-container-lowest/95 backdrop-blur-md border-2 border-light-outline-variant rounded-full px-gutter-md py-gutter-sm flex items-center shadow-lg',
        $justifies[$justify] ?? $justifies['between'],
    ]) }}
>
    {{ $slot }}
</{{ $as }}>
