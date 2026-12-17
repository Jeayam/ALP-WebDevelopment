@extends('layouts.focus')

@section('title', 'Pembaca Cerita (Mobile)')
@section('shell-class', 'pb-28')

@section('content')
    {{-- Minimal Mobile Top Bar dengan Navigator Halaman Dinamis (1/6 s.d. 6/6) --}}
    <x-page-header>
        <x-ui.icon-button icon="arrow_back" label="Kembali ke beranda" :href="route('home')" />

        <div class="flex flex-col items-center gap-gutter-xs">
            <span id="readerPageIndicator" class="font-label text-label-sm text-light-on-surface tabular-nums">
                Halaman {{ $initialPage }} dari {{ $totalPages }}
            </span>
            <div id="readerStepBars" class="flex items-center gap-gutter-xs" aria-hidden="true">
                @for ($step = 1; $step <= $totalPages; $step++)
                    <span
                        data-step-bar="{{ $step }}"
                        class="h-2 rounded-full transition-all duration-200 {{ $step <= $initialPage ? 'w-5 bg-light-primary' : 'w-3.5 bg-light-outline-variant' }}"
                    ></span>
                @endfor
            </div>
        </div>

        <div class="w-11" aria-hidden="true"></div>
    </x-page-header>

    <main id="readerPageContent" class="px-page-margin pt-gutter-lg flex flex-col gap-gutter-lg">
        {{-- Illustrated Interactive Diagram Card --}}
        <section aria-label="Gambar bergerak">
            <x-ui.card padding="md" class="w-full flex flex-col gap-gutter-md">
                <div class="flex items-center justify-between gap-gutter-xs">
                    <x-ui.badge variant="secondary" icon="animation">
                        <span id="readerStageBadge">{{ $current['badge'] }}</span>
                    </x-ui.badge>
                    <x-ui.button
                        variant="primary"
                        size="xs"
                        label-size="sm"
                        icon="zoom_in"
                        icon-class="text-body-sm"
                        data-overlay-open="visual-modal"
                    >Detail Visual</x-ui.button>
                </div>

                <div class="w-full aspect-[16/9] rounded-lg overflow-hidden bg-light-surface-container-low relative">
                    <img
                        id="readerImage"
                        src="{{ $current['image'] }}"
                        alt="{{ $current['imageAlt'] }}"
                        class="w-full h-full object-cover transition-transform duration-300"
                    >
                </div>

                {{-- 3 Stage Visual Indicators --}}
                <div class="grid grid-cols-3 gap-gutter-sm" id="stageRow" aria-label="Tahapan siklus air">
                    @foreach (['1' => '1. Panas', '2' => '2. Menguap', '3' => '3. Awan & Hujan'] as $stageKey => $stageLabel)
                        @php($activeStage = $current['stage'] === (string) $stageKey)
                        <button
                            type="button"
                            data-stage-jump="{{ $stageKey === 1 ? 1 : ($stageKey === 2 ? 2 : 5) }}"
                            data-stage-pill="{{ $stageKey }}"
                            class="py-gutter-sm px-gutter-xs rounded-full text-center font-label text-label-sm {{ $activeStage ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-low text-light-on-surface border border-light-outline-variant' }}"
                        >
                            {{ $stageLabel }}
                        </button>
                    @endforeach
                </div>
            </x-ui.card>
        </section>

        {{-- Interactive Story Text Section (Tap Kalimat atau Blok/Drag Teks untuk Visualisasi) --}}
        <section id="readerStoryArea" aria-label="Cerita belajar" class="flex flex-col gap-gutter-md relative">
            <div class="flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full bg-light-surface-variant text-light-on-surface-variant self-start">
                <x-ui.icon name="touch_app" class="text-body-sm text-light-primary" />
                <span class="font-label text-label-sm">Ketuk kalimat atau blok teks untuk visualisasi!</span>
            </div>

            <h1 id="readerTitle" class="font-headline text-headline-lg text-light-on-surface text-balance">
                {{ $current['title'] }}
            </h1>

            <x-reader-sentence-box key="intro" text-id="readerIntro" :text="$current['intro']" />
            <x-reader-sentence-box key="highlight" text-id="readerHighlight" :text="$current['highlight']" :picked="true" />
            <x-reader-sentence-box key="outro" text-id="readerOutro" :text="$current['outro']" />

            {{-- Banner siap kuis (hanya muncul di halaman paling terakhir 6/6) --}}
            <div
                id="readerQuizReadyBanner"
                @if ($initialPage < $totalPages) hidden @endif
                class="rounded-xl bg-light-secondary-container border-2 border-light-secondary p-gutter-md flex items-center gap-gutter-sm text-light-on-secondary-container"
            >
                <x-ui.icon name="celebration" fill class="text-headline-lg shrink-0" />
                <p class="font-label text-label-sm">
                    Halaman terakhir selesai! Tekan <strong>Mulai Kuis!</strong> di kanan bawah untuk meraih +20 Bintang.
                </p>
            </div>
        </section>
    </main>

    {{-- Floating Popover saat user memblok / drag teks bebas --}}
    <button
        type="button"
        id="selectionVisualBubble"
        hidden
        class="fixed z-50 px-gutter-lg py-gutter-sm rounded-full bg-sunny-gold text-light-on-surface border-2 border-light-primary shadow-xl inline-flex items-center gap-gutter-xs"
    >
        <x-ui.icon name="auto_awesome" fill class="text-body-md" />
        <span class="font-label text-label-sm">Visualkan Teks Ini!</span>
    </button>

    {{-- Bottom Page Navigation Dock --}}
    <x-reader-dock :current-page="$initialPage" :total-pages="$totalPages" :quiz-href="route('quiz')" />
@endsection

@push('overlays')
    <x-visual-modal :open="false" :inline="true" :sentence="'“' . $current['highlight'] . '”'" />
@endpush

@push('scripts')
    <script>
        (function () {
            const pages = @json($pages);
            const visualPresets = @json($visualPresets);
            const totalPages = {{ $totalPages }};
            let currentPage = {{ $initialPage }};

            const contentEl = document.getElementById('readerPageContent');
            const storyArea = document.getElementById('readerStoryArea');
            const pageIndicator = document.getElementById('readerPageIndicator');
            const dockCounter = document.getElementById('readerDockCounter');
            const stageBadge = document.getElementById('readerStageBadge');
            const imageEl = document.getElementById('readerImage');
            const titleEl = document.getElementById('readerTitle');
            const introEl = document.getElementById('readerIntro');
            const highlightEl = document.getElementById('readerHighlight');
            const outroEl = document.getElementById('readerOutro');
            const quizBanner = document.getElementById('readerQuizReadyBanner');

            const visualModal = document.getElementById('visual-modal');
            const visualSentence = document.querySelector('[data-visual-sentence]');
            const selectionBubble = document.getElementById('selectionVisualBubble');
            const sentenceBoxes = document.querySelectorAll('[data-sentence-box]');

            const prevBtn = document.getElementById('readerPrevBtn');
            const nextBtn = document.getElementById('readerNextBtn');
            const nextLabel = document.getElementById('readerNextLabel');
            const nextIcon = document.getElementById('readerNextIcon');
            const stepBars = document.querySelectorAll('[data-step-bar]');
            const stagePills = document.querySelectorAll('[data-stage-pill]');

            let pendingSelectedText = '';

            /* Pilih preset ilustrasi 3 langkah sesuai kata kunci teks yang dipilih */
            const pickPresetKey = (text) => {
                const lower = (text || '').toLowerCase();
                if (lower.includes('hujan') || lower.includes('mendung') || lower.includes('sungai') || lower.includes('berat')) {
                    return 'hujan';
                }
                if (lower.includes('awan') || lower.includes('dingin') || lower.includes('sejuk') || lower.includes('kumpul')) {
                    return 'awan';
                }
                if (lower.includes('uap') || lower.includes('menguap') || lower.includes('naik') || lower.includes('ringan')) {
                    return 'uap';
                }
                return 'matahari';
            };

            const updateVisualModalForText = (rawText) => {
                const cleaned = (rawText || '').trim().replace(/^“|”$/g, '');
                if (!cleaned) {
                    return;
                }

                if (visualSentence) {
                    visualSentence.textContent = `“${cleaned}”`;
                }

                const preset = visualPresets[pickPresetKey(cleaned)];
                if (preset && visualModal) {
                    preset.forEach((step, idx) => {
                        const card = visualModal.querySelector(`[data-visual-step="${idx}"]`);
                        if (!card) {
                            return;
                        }
                        const img = card.querySelector('[data-step-img]');
                        const title = card.querySelector('[data-step-title]');
                        const desc = card.querySelector('[data-step-desc]');
                        if (img) {
                            img.src = step.img;
                            img.alt = step.title;
                        }
                        if (title) {
                            title.textContent = step.title;
                        }
                        if (desc) {
                            desc.textContent = step.desc;
                        }
                    });
                }
            };

            const openVisualModalWithText = (text) => {
                updateVisualModalForText(text);
                if (visualModal) {
                    visualModal.dataset.open = 'true';
                    visualModal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }
            };

            /* Mode 1: Ketuk kalimat mana saja untuk memindahkan highlight kuning */
            const pickSentenceBox = (boxKey) => {
                sentenceBoxes.forEach((box) => {
                    const isTarget = box.dataset.sentenceBox === boxKey;
                    box.classList.toggle('is-picked', isTarget);
                    if (isTarget) {
                        const pText = box.querySelector('p')?.textContent || '';
                        updateVisualModalForText(pText);
                    }
                });
            };

            sentenceBoxes.forEach((box) => {
                box.addEventListener('click', (event) => {
                    if (event.target.closest('[data-visualize-box]')) {
                        return;
                    }
                    const sel = window.getSelection?.()?.toString().trim();
                    if (sel && sel.length >= 4) {
                        return;
                    }
                    pickSentenceBox(box.dataset.sentenceBox);
                });
            });

            document.querySelectorAll('[data-visualize-box]').forEach((btn) => {
                btn.addEventListener('click', (event) => {
                    event.stopPropagation();
                    const box = btn.closest('[data-sentence-box]');
                    const text = box?.querySelector('p')?.textContent || '';
                    openVisualModalWithText(text);
                });
            });

            /* Mode 2: Drag / Block / Select teks bebas -> muncul tombol melayang "Visualkan Teks Ini!" */
            const updateSelectionBubble = () => {
                if (!selectionBubble || !storyArea) {
                    return;
                }
                const selection = window.getSelection ? window.getSelection() : null;
                if (!selection || selection.isCollapsed || selection.rangeCount === 0) {
                    selectionBubble.hidden = true;
                    return;
                }

                const text = selection.toString().trim();
                const anchorNode = selection.anchorNode;
                if (text.length < 4 || !anchorNode || !storyArea.contains(anchorNode)) {
                    selectionBubble.hidden = true;
                    return;
                }

                pendingSelectedText = text;
                const rect = selection.getRangeAt(0).getBoundingClientRect();
                const topPos = Math.max(72, rect.top - 50);
                const leftPos = Math.min(window.innerWidth - 190, Math.max(16, rect.left + rect.width / 2 - 88));

                selectionBubble.style.top = `${topPos}px`;
                selectionBubble.style.left = `${leftPos}px`;
                selectionBubble.hidden = false;
            };

            document.addEventListener('selectionchange', () => {
                setTimeout(updateSelectionBubble, 30);
            });

            selectionBubble?.addEventListener('pointerdown', (event) => {
                event.preventDefault();
            });

            selectionBubble?.addEventListener('click', () => {
                const chosen = pendingSelectedText;
                selectionBubble.hidden = true;
                window.getSelection?.()?.removeAllRanges();
                if (chosen) {
                    openVisualModalWithText(chosen);
                }
            });

            /* Navigasi multi-halaman 1/6 s.d. 6/6 -> Mulai Kuis! */
            const applyNextButtonStyle = (isLastPage) => {
                if (!nextBtn || !nextLabel || !nextIcon) {
                    return;
                }
                if (isLastPage) {
                    nextLabel.textContent = 'Mulai Kuis!';
                    nextIcon.textContent = 'stadia_controller';
                    nextBtn.classList.remove('bg-light-primary', 'text-light-on-primary');
                    nextBtn.classList.add('bg-sunny-gold', 'text-light-on-surface', 'border-2', 'border-light-primary', 'is-just-selected');
                } else {
                    nextLabel.textContent = 'Lanjut';
                    nextIcon.textContent = 'arrow_forward';
                    nextBtn.classList.remove('bg-sunny-gold', 'text-light-on-surface', 'border-2', 'border-light-primary', 'is-just-selected');
                    nextBtn.classList.add('bg-light-primary', 'text-light-on-primary');
                }
            };

            const renderPage = (targetPage, direction = 'next') => {
                const data = pages[targetPage];
                if (!data) {
                    return;
                }

                currentPage = targetPage;
                if (selectionBubble) {
                    selectionBubble.hidden = true;
                }

                if (contentEl) {
                    contentEl.classList.remove('reader-slide-next', 'reader-slide-prev');
                    void contentEl.offsetWidth;
                    contentEl.classList.add(direction === 'prev' ? 'reader-slide-prev' : 'reader-slide-next');
                }

                if (pageIndicator) {
                    pageIndicator.textContent = `Halaman ${currentPage} dari ${totalPages}`;
                }
                if (dockCounter) {
                    dockCounter.textContent = `${currentPage}/${totalPages}`;
                }

                stepBars.forEach((bar) => {
                    const stepNum = Number(bar.dataset.stepBar);
                    bar.classList.toggle('w-5', stepNum <= currentPage);
                    bar.classList.toggle('bg-light-primary', stepNum <= currentPage);
                    bar.classList.toggle('w-3.5', stepNum > currentPage);
                    bar.classList.toggle('bg-light-outline-variant', stepNum > currentPage);
                });

                stagePills.forEach((pill) => {
                    const isMatch = pill.dataset.stagePill === String(data.stage);
                    pill.classList.toggle('bg-light-primary', isMatch);
                    pill.classList.toggle('text-light-on-primary', isMatch);
                    pill.classList.toggle('bg-light-surface-container-low', !isMatch);
                    pill.classList.toggle('text-light-on-surface', !isMatch);
                    pill.classList.toggle('border', !isMatch);
                    pill.classList.toggle('border-light-outline-variant', !isMatch);
                });

                if (stageBadge) {
                    stageBadge.textContent = data.badge;
                }
                if (imageEl) {
                    imageEl.src = data.image;
                    imageEl.alt = data.imageAlt;
                }
                if (titleEl) {
                    titleEl.textContent = data.title;
                }
                if (introEl) {
                    introEl.textContent = data.intro;
                }
                if (highlightEl) {
                    highlightEl.textContent = data.highlight;
                }
                if (outroEl) {
                    outroEl.textContent = data.outro;
                }

                pickSentenceBox('highlight');

                const isLastPage = currentPage >= totalPages;
                if (prevBtn) {
                    prevBtn.disabled = currentPage <= 1;
                }
                if (quizBanner) {
                    quizBanner.hidden = !isLastPage;
                }

                applyNextButtonStyle(isLastPage);

                const url = new URL(window.location.href);
                url.searchParams.set('page', String(currentPage));
                window.history.replaceState({}, '', url);
                window.scrollTo({ top: 0, behavior: 'smooth' });
            };

            updateVisualModalForText(highlightEl?.textContent || '');
            applyNextButtonStyle(currentPage >= totalPages);

            prevBtn?.addEventListener('click', () => {
                if (currentPage > 1) {
                    renderPage(currentPage - 1, 'prev');
                }
            });

            nextBtn?.addEventListener('click', () => {
                if (currentPage < totalPages) {
                    renderPage(currentPage + 1, 'next');
                } else if (nextBtn.dataset.quizHref) {
                    window.location.href = nextBtn.dataset.quizHref;
                }
            });

            stagePills.forEach((pill) => {
                pill.addEventListener('click', () => {
                    const jumpPage = Number(pill.dataset.stageJump || 1);
                    if (jumpPage !== currentPage) {
                        renderPage(jumpPage, jumpPage > currentPage ? 'next' : 'prev');
                    }
                });
            });
        })();
    </script>
@endpush
