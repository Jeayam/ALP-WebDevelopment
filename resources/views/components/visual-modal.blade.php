{{--
    Widget Modal / Bottom-Sheet Layar Penuh Penjelasan Visual (tanpa tombol suara, fokus visualisasi).
    Bisa dipakai sebagai overlay interaktif di halaman Reader (inline=true, dibuka via data-overlay-open="visual-modal")
    maupun sebagai halaman mandiri di /baca/penjelasan-visual (open=true, inline=false).
--}}
@props([
    'id' => 'visual-modal',
    'open' => true,
    'inline' => false,
    'title' => 'Ayo Lihat Gambarnya!',
    'closeHref' => route('reader'),
    'confirmLabel' => 'Yeay, Aku Paham!',
    'confirmHref' => route('reader'),
    'sentence' => '“Air yang terkena panas matahari berubah menjadi uap air yang ringan, lalu terbang naik ke langit!”',
    'steps' => null,
])

@php
    $steps = $steps ?? [
        [
            'stepLabel' => 'Langkah 1',
            'badgeVariant' => 'primary',
            'title' => 'Matahari Bersinar',
            'description' => 'Panas matahari menghangatkan air laut dan sungai.',
            'image' => config('ceria.images.water-cycle'),
            'imageAlt' => 'Langkah 1 matahari menghangatkan air laut',
        ],
        [
            'stepLabel' => 'Langkah 2',
            'badgeVariant' => 'secondary-solid',
            'title' => 'Air Jadi Uap',
            'description' => 'Air berubah menjadi uap ringan yang tak terlihat.',
            'image' => config('ceria.images.plant'),
            'imageAlt' => 'Langkah 2 air berubah menjadi uap ringan',
        ],
        [
            'stepLabel' => 'Langkah 3',
            'badgeVariant' => 'tertiary',
            'title' => 'Terbang ke Langit',
            'description' => 'Uap air naik tinggi lalu berkumpul menjadi awan.',
            'image' => config('ceria.images.nusantara'),
            'imageAlt' => 'Langkah 3 uap naik berkumpul menjadi awan',
        ],
    ];
@endphp

@if ($inline)
    <div
        id="{{ $id }}"
        data-overlay="{{ $id }}"
        data-overlay-type="sheet"
        data-open="{{ $open ? 'true' : 'false' }}"
        aria-hidden="{{ $open ? 'false' : 'true' }}"
        class="ceria-overlay fixed inset-0 max-w-md mx-auto z-40 flex flex-col bg-light-on-surface/40 backdrop-blur-[1px]"
    >
        <div
            data-overlay-panel
            role="dialog"
            aria-modal="true"
            aria-labelledby="{{ $id }}-heading"
            class="ceria-sheet-panel w-full min-h-screen max-h-screen overflow-y-auto flex flex-col bg-light-background"
        >
@endif

            <x-page-header surface="lowest" :smart-scroll="false">
                <h2 id="{{ $id }}-heading" class="font-headline text-headline-lg text-light-primary">{{ $title }}</h2>
                @if ($inline)
                    <x-ui.icon-button icon="close" label="Tutup penjelasan visual" variant="low" data-overlay-close />
                @else
                    <x-ui.icon-button icon="close" label="Tutup penjelasan visual" variant="low" :href="$closeHref" />
                @endif
            </x-page-header>

            <div class="flex-1 px-page-margin py-gutter-lg flex flex-col gap-gutter-lg">
                <x-speech-bubble>
                    <span data-visual-sentence>{{ $sentence }}</span>
                </x-speech-bubble>

                @if ($slot->isNotEmpty())
                    {{ $slot }}
                @else
                    <section aria-label="Urutan 3 langkah visual" class="flex flex-col gap-gutter-md">
                        @foreach ($steps as $index => $step)
                            <x-visual-step-card
                                data-visual-step="{{ $index }}"
                                class="ceria-stagger-{{ $index + 1 }}"
                                :step-label="$step['stepLabel']"
                                :badge-variant="$step['badgeVariant']"
                                :title="$step['title']"
                                :description="$step['description']"
                                :image="$step['image']"
                                :image-alt="$step['imageAlt']"
                            />
                        @endforeach
                    </section>
                @endif
            </div>

            <footer class="px-page-margin py-gutter-lg border-t border-light-outline-variant bg-light-surface-container-lowest flex items-center">
                @if ($inline)
                    <x-ui.button variant="primary" size="lg" icon="check_circle" data-overlay-close block>{{ $confirmLabel }}</x-ui.button>
                @else
                    <x-ui.button variant="primary" size="lg" icon="check_circle" :href="$confirmHref" block>{{ $confirmLabel }}</x-ui.button>
                @endif
            </footer>

@if ($inline)
        </div>
    </div>
@endif
