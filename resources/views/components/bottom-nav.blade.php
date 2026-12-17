{{--
    Bottom Pill Navigation Dock untuk halaman utama anak (Belajar, Bukuku, Profil).
--}}
@props([
    'active' => 'belajar',
    'items' => null,
])

@php
    $items = $items ?? [
        ['key' => 'belajar', 'label' => 'Belajar', 'icon' => 'menu_book', 'href' => route('home')],
        ['key' => 'bukuku', 'label' => 'Bukuku', 'icon' => 'bookmarks', 'href' => route('my-books')],
        ['key' => 'profil', 'label' => 'Profil', 'icon' => 'person', 'href' => route('profile')],
    ];
@endphp

<x-floating-dock as="nav" justify="around" :smart-scroll="true" aria-label="Navigasi bawah">
    @foreach ($items as $item)
        @php($isActive = ($item['key'] ?? '') === $active)
        <a
            href="{{ $item['href'] ?? '#' }}"
            @if ($isActive) aria-current="page" @endif
            class="inline-flex items-center gap-gutter-xs py-gutter-sm rounded-full {{ $isActive ? 'px-gutter-lg bg-light-primary text-light-on-primary' : 'px-gutter-md text-light-on-surface-variant' }}"
        >
            <x-ui.icon :name="$item['icon']" :fill="$isActive" class="text-body-md" />
            <span class="font-label text-label-sm">{{ $item['label'] }}</span>
        </a>
    @endforeach
</x-floating-dock>
