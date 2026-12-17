{{--
    Kotak paragraf cerita yang bisa diketuk/diblok untuk memunculkan visualisasi (halaman Reader).
--}}
@props([
    'key' => 'intro',
    'textId' => 'readerIntro',
    'text' => '',
    'picked' => false,
])

<div data-sentence-box="{{ $key }}" {{ $attributes->class(['reader-sentence-box rounded-lg p-gutter-sm border-2 border-transparent', 'is-picked' => $picked]) }}>
    <p id="{{ $textId }}" class="font-body text-body-md text-light-on-surface text-pretty">
        {{ $text }}
    </p>
    <button
        type="button"
        data-visualize-box="{{ $key }}"
        class="sentence-visual-cta mt-gutter-sm inline-flex items-center gap-gutter-xs px-gutter-lg py-gutter-sm rounded-full bg-light-primary text-light-on-primary"
    >
        <x-ui.icon name="auto_awesome" class="text-body-md" />
        <span class="font-label text-label-lg">Lihat Gambar Ajaib!</span>
    </button>
</div>
