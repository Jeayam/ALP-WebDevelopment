{{--
    Badge penghitung bintang anak.
    Varian: outline (Beranda & Kuis header), solid (Sidebar & Pratinjau Buku).
--}}
@props([
    'count' => '24',
    'variant' => 'outline',
    'mono' => true,
])

@php
    $variants = [
        'outline' => 'px-gutter-md py-gutter-xs bg-sunny-tint border-2 border-sunny-gold text-light-on-surface',
        'solid' => 'px-gutter-sm py-gutter-xs bg-sunny-gold text-light-on-surface',
    ];
@endphp

<div {{ $attributes->class(['inline-flex items-center gap-gutter-xs rounded-full shrink-0', $variants[$variant] ?? $variants['outline']]) }}>
    <x-ui.icon name="star" fill class="{{ $variant === 'solid' ? 'text-label-sm' : 'text-body-md' }}" />
    <span class="{{ $mono ? 'font-mono text-mono-sm tabular-nums' : 'font-label text-label-sm' }}">{{ $count }}</span>
</div>
