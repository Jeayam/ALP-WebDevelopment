{{-- Ikon Material Symbols. Contoh: <x-ui.icon name="star" fill class="text-body-md" /> --}}
@props([
    'name' => 'star',
    'fill' => false,
])

<span {{ $attributes->merge(['aria-hidden' => 'true'])->class(['material-symbols-outlined', 'icon-fill' => $fill]) }}>{{ $name }}</span>
