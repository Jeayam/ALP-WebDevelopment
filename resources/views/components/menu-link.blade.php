{{--
    Baris tautan menu / aksi akun (dipakai di Sidebar & Profil).
--}}
@props([
    'label' => 'Profil Saya',
    'href' => null,
    'icon' => null,
    'iconFill' => false,
    'trailingIcon' => 'chevron_right',
    'badge' => null,
    'active' => false,
    'bordered' => false,
    'danger' => false,
])

@php
    $classes = [
        'w-full flex items-center justify-between rounded-xl',
        $bordered ? 'py-gutter-md px-gutter-lg bg-light-surface-container-lowest border-2 border-light-outline-variant' : 'px-gutter-md py-gutter-md',
        $active ? 'bg-light-surface-variant text-light-primary' : ($danger ? 'text-light-error' : 'text-light-on-surface hover:bg-light-surface-container-low'),
    ];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
@else
    <button type="button" {{ $attributes->class($classes) }}>
@endif
    <span class="inline-flex items-center gap-gutter-md">
        @if ($icon)
            <x-ui.icon :name="$icon" :fill="$iconFill" class="text-headline-md {{ $active ? '' : 'text-light-on-surface-variant' }}" />
        @endif
        <span class="font-label text-label-lg">{{ $label }}</span>
    </span>

    @if ($badge)
        <x-ui.badge variant="tint" size="sm">{{ $badge }}</x-ui.badge>
    @elseif ($trailingIcon)
        <x-ui.icon :name="$trailingIcon" class="{{ $bordered ? '' : 'text-body-md' }} {{ $danger || $active ? '' : 'text-light-on-surface-variant' }}" />
    @endif
@if ($href)
    </a>
@else
    </button>
@endif
