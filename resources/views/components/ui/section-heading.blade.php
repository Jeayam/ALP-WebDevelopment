{{--
    Judul section + info/aksi di kanan.
    Contoh: <x-ui.section-heading title="Topik Seru" meta="Lihat Semua" />
    Isi slot (opsional) menggantikan meta, mis. sebuah badge.
--}}
@props([
    'title' => 'Topik Seru',
    'meta' => null,
    'metaHref' => null,
    'metaTone' => 'primary',
])

<div {{ $attributes->class('flex items-center justify-between') }}>
    <h2 class="font-headline text-headline-md text-light-on-surface">{{ $title }}</h2>

    @if ($slot->isNotEmpty())
        {{ $slot }}
    @elseif ($meta)
        <{{ $metaHref ? 'a' : 'span' }} @if ($metaHref) href="{{ $metaHref }}" @endif class="font-label text-label-sm {{ $metaTone === 'primary' ? 'text-light-primary' : 'text-light-on-surface-variant' }}">{{ $meta }}</{{ $metaHref ? 'a' : 'span' }}>
    @endif
</div>
