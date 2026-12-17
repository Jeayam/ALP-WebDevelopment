{{--
    Avatar / maskot bulat. Warna bingkai lewat class, mis. class="border-2 border-light-primary".
    Contoh: <x-ui.avatar size="xl" class="border-2 border-sunny-gold" />
--}}
@props([
    'src' => config('ceria.images.avatar-budi'),
    'alt' => 'Foto profil Budi',
    'size' => 'md',
])

@php
    $sizes = [
        'sm' => 'w-10 h-10',
        'md' => 'w-12 h-12',
        'lg' => 'w-14 h-14',
        'xl' => 'w-20 h-20',
        '2xl' => 'w-28 h-28',
    ];
@endphp

<img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes->class(['rounded-full object-cover', $sizes[$size] ?? $sizes['md']]) }}>
