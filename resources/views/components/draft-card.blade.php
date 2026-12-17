{{--
    Kartu draf materi pelajaran di halaman Validator Materi Guru.
    Mendukung objek model Material beserta aksi verifikasi yang dilindungi Policy (@can) + @csrf + @method('PATCH').
--}}
@props([
    'material' => null,
    'status' => 'pending',
    'statusLabel' => null,
    'title' => 'IPA Kelas 3: Siklus Air & Cuaca',
    'image' => config('ceria.images.water-cycle'),
    'imageAlt' => 'Pratinjau diagram siklus air',
    'pagesMeta' => 'Teks: 6 Halaman',
    'diagramsMeta' => 'Diagram: 3 Tahap',
    'publishedMeta' => 'Terbit untuk Siswa',
    'ctaLabel' => 'Cek Kesesuaian Teks & Diagram',
    'ctaHref' => route('reader'),
])

@php
    $resolvedStatus = $material ? $material->status : $status;
    $resolvedTitle = $material ? $material->title : $title;
    $resolvedImage = $material ? (string) config('ceria.images.' . $material->image_key, config('ceria.images.water-cycle')) : $image;
    $resolvedImageAlt = $material ? $material->image_alt : $imageAlt;
    $resolvedPagesMeta = $material ? $material->pages_meta : $pagesMeta;
    $resolvedDiagramsMeta = $material ? $material->diagrams_meta : $diagramsMeta;
    $resolvedPublishedMeta = $material ? $material->published_meta : $publishedMeta;

    $isVerified = $resolvedStatus === 'verified';
    $badgeText = $statusLabel ?? ($isVerified ? 'Terverifikasi Kurikulum' : 'Menunggu Review');
@endphp

<x-ui.card data-status="{{ $resolvedStatus }}" padding="md" {{ $attributes->class('draft-card flex flex-col gap-gutter-md') }}>
    <div class="flex items-start justify-between gap-gutter-sm">
        <div class="flex flex-col gap-gutter-xs">
            <x-ui.badge :variant="$isVerified ? 'secondary' : 'tint-outline'" class="self-start">{{ $badgeText }}</x-ui.badge>
            <h2 class="font-headline text-title-md text-light-on-surface">{{ $resolvedTitle }}</h2>
        </div>
        <img src="{{ $resolvedImage }}" alt="{{ $resolvedImageAlt }}" class="w-16 h-12 rounded-md object-cover shrink-0">
    </div>

    <div class="flex items-center gap-gutter-md text-light-on-surface-variant flex-wrap">
        @if ($isVerified)
            <span class="inline-flex items-center gap-gutter-xs">
                <x-ui.icon name="verified" class="text-light-secondary text-body-sm" />
                <span class="font-body text-body-sm">
                    {{ $resolvedPublishedMeta }}
                    @if ($material?->verifier)
                        • {{ $material->verifier->name }}
                    @endif
                </span>
            </span>
        @else
            <span class="inline-flex items-center gap-gutter-xs">
                <x-ui.icon name="article" class="text-body-sm" />
                <span class="font-body text-body-sm">{{ $resolvedPagesMeta }}</span>
            </span>
            <span class="inline-flex items-center gap-gutter-xs">
                <x-ui.icon name="schema" class="text-body-sm" />
                <span class="font-body text-body-sm">{{ $resolvedDiagramsMeta }}</span>
            </span>
        @endif
    </div>

    <div class="flex flex-col gap-gutter-xs">
        <x-ui.button :variant="$isVerified ? 'tonal' : 'primary'" size="md" :href="$ctaHref" block>
            {{ $ctaLabel }}
        </x-ui.button>

        @if ($material !== null)
            @can('verify', $material)
                <form method="POST" action="{{ route('teacher.materials.verify', $material) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="{{ $isVerified ? 'pending' : 'verified' }}">

                    @if ($isVerified)
                        <x-ui.button type="submit" variant="ghost" size="sm" label-size="sm" icon="undo" block>
                            Kembalikan ke Menunggu Review
                        </x-ui.button>
                    @else
                        <x-ui.button type="submit" variant="gold" size="md" icon="verified" block>
                            Setujui &amp; Terbitkan Materi
                        </x-ui.button>
                    @endif
                </form>
            @endcan
        @endif
    </div>
</x-ui.card>
