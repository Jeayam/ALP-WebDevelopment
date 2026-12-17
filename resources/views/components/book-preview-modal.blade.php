{{--
    Widget Modal Pratinjau Buku (Hovercard dengan bingkai keriting SVG & tombol Like).
--}}
@props([
    'id' => 'book-preview-modal',
    'open' => false,
    'inline' => true,
    'closeHref' => route('home'),
    'slug' => 'planet-di-angkasa',
    'liked' => true,
    'badge' => 'Ada Animasi Seru!',
    'title' => 'Planet di Angkasa',
    'image' => config('ceria.images.planets'),
    'imageAlt' => 'Sampul buku Planet di Angkasa',
    'starsReward' => '+20 Bintang',
    'duration' => '10 Menit',
    'parts' => '6 Bagian Cerita',
    'description' => 'Yuk ikut roket kecil menjelajahi 8 planet di tata surya! Kamu bisa melihat matahari yang bersinar dan cincin Saturnus yang berputar.',
    'highlights' => [
        ['icon' => 'rocket_launch', 'color' => 'text-light-secondary', 'text' => 'Urutan 8 planet mengelilingi Matahari'],
        ['icon' => 'touch_app', 'color' => 'text-light-primary', 'text' => 'Diagram gerak planet yang bisa digeser'],
    ],
    'ctaLabel' => 'Mulai Membaca!',
    'ctaHref' => route('reader'),
])

<div
    id="{{ $id }}"
    data-overlay="{{ $id }}"
    data-overlay-type="modal"
    data-open="{{ $open ? 'true' : 'false' }}"
    aria-hidden="{{ $open ? 'false' : 'true' }}"
    class="ceria-overlay fixed inset-0 max-w-md mx-auto z-40 flex items-center justify-center px-page-margin py-gutter-xl bg-light-on-surface/45 backdrop-blur-[1px]"
>
    <div data-overlay-panel class="ceria-modal-panel w-full flex justify-center">
        <x-scalloped-frame labelled-by="{{ $id }}-title">
            {{-- Top Row: Tag + Like + Close Button --}}
            <div class="flex items-center justify-between gap-gutter-xs">
                <x-ui.badge variant="secondary" icon="animation" icon-class="text-label-sm">
                    <span data-preview-field="badge">{{ $badge }}</span>
                </x-ui.badge>

                <div class="flex items-center gap-gutter-xs shrink-0">
                    <button
                        type="button"
                        data-preview-like
                        data-like-book="{{ $slug }}"
                        aria-pressed="{{ $liked ? 'true' : 'false' }}"
                        aria-label="Sukai buku ini"
                        class="like-btn w-9 h-9 rounded-full bg-light-surface-container-low border-2 border-light-outline-variant inline-flex items-center justify-center {{ $liked ? 'is-liked text-light-error' : 'text-light-on-surface-variant' }}"
                    >
                        <x-ui.icon name="favorite" :fill="$liked" class="like-icon text-body-md" />
                    </button>

                    @if ($inline)
                        <x-ui.icon-button icon="close" label="Tutup pratinjau buku" size="sm" variant="low" data-overlay-close />
                    @else
                        <x-ui.icon-button icon="close" label="Tutup pratinjau buku" size="sm" variant="low" :href="$closeHref" />
                    @endif
                </div>
            </div>

            {{-- Playful Framed Book Cover --}}
            <div class="relative w-full aspect-[16/9] rounded-xl overflow-hidden border-2 border-sunny-gold bg-light-surface-container-low">
                <img data-preview-field="image" src="{{ $image }}" alt="{{ $imageAlt }}" class="w-full h-full object-cover">
                <div class="absolute bottom-2 right-2 inline-flex items-center gap-gutter-xs px-gutter-sm py-gutter-xs rounded-full bg-sunny-gold text-light-on-surface">
                    <x-ui.icon name="star" fill class="text-label-sm" />
                    <span data-preview-field="stars" class="font-label text-label-sm">{{ $starsReward }}</span>
                </div>
            </div>

            {{-- Title & Metadata Chips --}}
            <div class="flex flex-col gap-gutter-xs">
                <h2 id="{{ $id }}-title" data-preview-field="title" class="font-headline text-headline-lg text-light-primary text-balance">
                    {{ $title }}
                </h2>

                <div class="flex items-center gap-gutter-sm flex-wrap">
                    <x-ui.badge variant="surface" size="sm" icon="schedule" icon-class="text-label-sm">
                        <span data-preview-field="duration">{{ $duration }}</span>
                    </x-ui.badge>
                    <x-ui.badge variant="tint" size="sm" icon="auto_stories" icon-class="text-label-sm">
                        <span data-preview-field="parts">{{ $parts }}</span>
                    </x-ui.badge>
                </div>
            </div>

            {{-- Fun Description --}}
            <p data-preview-field="description" class="font-body text-body-sm text-light-on-surface text-pretty">
                {{ $description }}
            </p>

            {{-- What You Will Read Box --}}
            <div class="rounded-xl bg-light-surface-container-low border border-light-outline-variant p-gutter-md flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-primary">Yang Akan Kamu Lihat:</span>
                <ul class="flex flex-col gap-gutter-xs">
                    @foreach ($highlights as $index => $item)
                        <li class="flex items-center gap-gutter-xs">
                            <x-ui.icon :name="$item['icon']" class="{{ $item['color'] }} text-body-sm" />
                            <span data-preview-field="highlight-{{ $index + 1 }}" class="font-body text-body-sm text-light-on-surface">{{ $item['text'] }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Primary CTA Button --}}
            <x-ui.button data-preview-field="cta" variant="primary" size="lg" icon="menu_book" icon-right="arrow_forward" :href="$ctaHref" block>
                {{ $ctaLabel }}
            </x-ui.button>
        </x-scalloped-frame>
    </div>
</div>
