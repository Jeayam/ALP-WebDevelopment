{{--
    Dock navigasi halaman cerita di bagian bawah Pembaca Cerita (Reader).
    Mendukung navigasi antar-halaman (Sebelumnya / Lanjut) dan berubah menjadi tombol Mulai Kuis di halaman terakhir.
--}}
@props([
    'currentPage' => 1,
    'totalPages' => 6,
    'quizHref' => route('quiz'),
])

<x-floating-dock as="footer" justify="between" aria-label="Navigasi halaman cerita">
    <button
        type="button"
        id="readerPrevBtn"
        @if ($currentPage <= 1) disabled @endif
        class="h-11 px-gutter-md rounded-full bg-light-surface-container-low text-light-on-surface border border-light-outline-variant inline-flex items-center justify-center gap-gutter-xs shrink-0 disabled:opacity-40 disabled:pointer-events-none"
    >
        <x-ui.icon name="arrow_back" class="text-body-md" />
        <span class="font-label text-label-sm">Kembali</span>
    </button>

    <button
        type="button"
        id="readerVisualQuickBtn"
        data-overlay-open="visual-modal"
        class="h-11 px-gutter-md rounded-full bg-sunny-tint border border-sunny-gold text-light-on-surface inline-flex items-center justify-center gap-gutter-xs"
        aria-label="Lihat penjelasan visual"
    >
        <x-ui.icon name="auto_awesome" fill class="text-body-sm" />
        <span id="readerDockCounter" class="font-mono text-mono-sm tabular-nums">{{ $currentPage }}/{{ $totalPages }}</span>
    </button>

    <button
        type="button"
        id="readerNextBtn"
        data-quiz-href="{{ $quizHref }}"
        class="h-11 px-gutter-lg rounded-full bg-light-primary text-light-on-primary inline-flex items-center justify-center gap-gutter-xs shrink-0"
    >
        <span id="readerNextLabel" class="font-label text-label-lg">{{ $currentPage >= $totalPages ? 'Mulai Kuis!' : 'Lanjut' }}</span>
        <x-ui.icon id="readerNextIcon" :name="$currentPage >= $totalPages ? 'stadia_controller' : 'arrow_forward'" class="text-body-md" />
    </button>
</x-floating-dock>
