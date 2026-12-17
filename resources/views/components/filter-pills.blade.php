{{--
    Deretan pill filter horizontal yang terhubung dengan public/js/ceria.js.
    Dipakai di Beranda (filter topik buku) dan Halaman Guru (filter status validasi draf).
--}}
@props([
    'items' => [
        ['value' => 'all', 'label' => 'Semua', 'icon' => 'apps'],
        ['value' => 'ipa', 'label' => 'Alam & IPA', 'icon' => 'eco', 'iconColor' => 'text-light-secondary'],
        ['value' => 'matematika', 'label' => 'Berhitung', 'icon' => 'calculate', 'iconColor' => 'text-light-tertiary'],
        ['value' => 'ips', 'label' => 'Cerita Kita', 'icon' => 'explore', 'iconColor' => 'text-light-primary'],
    ],
    'active' => 'all',
    'target' => '.book-card',
    'filterAttr' => 'tag',
    'labelSize' => 'lg',
])

<div
    data-segmented
    data-filter-target="{{ $target }}"
    data-filter-attr="{{ $filterAttr }}"
    data-active-class="bg-light-primary text-light-on-primary border-light-primary"
    data-inactive-class="bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant"
    {{ $attributes->class('flex items-center gap-gutter-sm overflow-x-auto pb-gutter-xs') }}
>
    @foreach ($items as $item)
        @php($isActive = $item['value'] === $active)
        <button
            type="button"
            data-segment="{{ $item['value'] }}"
            aria-pressed="{{ $isActive ? 'true' : 'false' }}"
            class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded-full border-2 shrink-0 {{ $isActive ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface-container-lowest text-light-on-surface border-light-outline-variant' }}"
        >
            @isset($item['icon'])
                <x-ui.icon :name="$item['icon']" class="text-body-md {{ $isActive ? '' : ($item['iconColor'] ?? '') }}" />
            @endisset
            <span class="font-label {{ $labelSize === 'sm' ? 'text-label-sm' : 'text-label-lg' }}">{{ $item['label'] }}</span>
        </button>
    @endforeach
</div>
