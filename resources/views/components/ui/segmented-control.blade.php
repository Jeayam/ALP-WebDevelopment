{{--
    Kontrol segmen (hanya satu opsi aktif). Perilaku klik ditangani public/js/ceria.js.
    Contoh:
      <x-ui.segmented-control variant="track-sm" :options="[['value' => 'kecil', 'label' => 'Kecil'], ...]" active="sedang" />
    Varian: track-lg (tab Masuk/Daftar), track-sm (pengaturan sidebar), pills (tahap cerita).
--}}
@props([
    'options' => [
        ['value' => 'kecil', 'label' => 'Kecil'],
        ['value' => 'sedang', 'label' => 'Sedang'],
        ['value' => 'besar', 'label' => 'Besar'],
    ],
    'active' => 'sedang',
    'variant' => 'track-sm',
])

@php
    $variants = [
        'track-lg' => [
            'wrapper' => 'gap-gutter-sm p-gutter-xs rounded-full bg-light-surface-container border border-light-outline-variant',
            'item' => 'py-gutter-sm rounded-full text-center',
            'label' => 'text-label-lg',
            'active' => 'bg-light-primary text-light-on-primary',
            'inactive' => 'text-light-on-surface-variant',
        ],
        'track-sm' => [
            'wrapper' => 'rounded-full bg-light-surface-container p-1 gap-gutter-xs',
            'item' => 'py-gutter-xs rounded-full inline-flex items-center justify-center gap-gutter-xs text-center',
            'label' => 'text-label-sm',
            'active' => 'bg-light-primary text-light-on-primary',
            'inactive' => 'text-light-on-surface-variant',
        ],
        'pills' => [
            'wrapper' => 'gap-gutter-sm',
            'item' => 'py-gutter-sm px-gutter-xs rounded-full text-center',
            'label' => 'text-label-sm',
            'active' => 'bg-light-primary text-light-on-primary',
            'inactive' => 'bg-light-surface-container-low text-light-on-surface border border-light-outline-variant',
        ],
    ];

    $columns = [2 => 'grid-cols-2', 3 => 'grid-cols-3', 4 => 'grid-cols-4'];
    $style = $variants[$variant] ?? $variants['track-sm'];
@endphp

<div
    data-segmented
    data-active-class="{{ $style['active'] }}"
    data-inactive-class="{{ $style['inactive'] }}"
    {{ $attributes->class(['grid', $columns[count($options)] ?? 'grid-cols-3', $style['wrapper']]) }}
>
    @foreach ($options as $option)
        @php($isActive = $option['value'] === $active)
        <button
            type="button"
            data-segment="{{ $option['value'] }}"
            aria-pressed="{{ $isActive ? 'true' : 'false' }}"
            class="{{ $style['item'] }} {{ $isActive ? $style['active'] : $style['inactive'] }}"
        >
            @isset($option['icon'])
                <x-ui.icon :name="$option['icon']" class="text-label-sm" />
            @endisset
            <span class="font-label {{ $style['label'] }}">{{ $option['label'] }}</span>
        </button>
    @endforeach
</div>
