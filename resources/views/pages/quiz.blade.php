@extends('layouts.focus')

@section('title', 'Kuis Seru (Mobile)')
@section('shell-class', 'pb-28')

@section('content')
    <form method="POST" action="{{ route('quiz.submit') }}" id="quizForm" class="contents">
        @csrf
        <input type="hidden" name="selected_option" id="selectedOptionInput" value="{{ old('selected_option', $quiz['defaultSelected']) }}">

        {{-- Top Quiz Header --}}
        <x-page-header>
            <x-ui.icon-button icon="close" label="Keluar dari kuis" :href="route('home')" />

            <div class="flex flex-col items-center gap-gutter-xs">
                <div class="flex items-center gap-gutter-xs" aria-hidden="true">
                    @for ($star = 1; $star <= $quiz['totalQuestions']; $star++)
                        <x-ui.icon name="star" :fill="$star <= $quiz['questionNumber']" class="text-headline-md {{ $star <= $quiz['questionNumber'] ? 'text-sunny-gold' : 'text-light-outline-variant' }}" />
                    @endfor
                </div>
                <span class="font-label text-label-sm text-light-on-surface tabular-nums">Soal {{ $quiz['questionNumber'] }} dari {{ $quiz['totalQuestions'] }}</span>
            </div>

            <x-star-counter count="+1" :mono="false" />
        </x-page-header>

        <main class="px-page-margin pt-gutter-lg flex flex-col gap-gutter-lg">
            @error('selected_option')
                <div role="alert" class="rounded-xl bg-light-error-container border-2 border-light-error p-gutter-md font-body text-body-sm text-light-on-error-container">
                    {{ $message }}
                </div>
            @enderror

            {{-- Question Card --}}
            <section aria-label="Pertanyaan kuis" class="rounded-xl bg-light-primary text-light-on-primary p-gutter-lg flex flex-col gap-gutter-md">
                <x-ui.badge variant="gold" icon="visibility" class="self-start">Tebak Gambar Visual</x-ui.badge>

                <h1 class="font-headline text-headline-lg text-light-on-primary text-balance">
                    {{ $quiz['prompt'] }}
                </h1>
            </section>

            {{-- 2x2 Visual Answer Options --}}
            <section aria-label="Pilihan jawaban" class="grid grid-cols-2 gap-gutter-md items-stretch">
                @foreach ($quiz['options'] as $option)
                    <x-quiz-option
                        :code="$option['code']"
                        :label="$option['label']"
                        :image="$option['image']"
                        :image-alt="$option['imageAlt']"
                        :selected="old('selected_option', $quiz['defaultSelected']) === $option['code']"
                    />
                @endforeach
            </section>
        </main>

        {{-- Bottom Feedback & Submit Dock --}}
        <x-floating-dock as="footer" justify="between">
            <span id="feedbackText" class="font-label text-label-sm text-light-on-surface pl-gutter-sm">
                Gambar {{ old('selected_option', $quiz['defaultSelected']) }} dipilih!
            </span>
            <x-ui.button type="submit" variant="primary" size="md" icon-right="arrow_forward" class="shrink-0">
                Kirim Jawaban!
            </x-ui.button>
        </x-floating-dock>
    </form>
@endsection

@push('scripts')
    <script>
        (function () {
            const options = document.querySelectorAll('.quiz-option');
            const feedbackText = document.getElementById('feedbackText');
            const selectedInput = document.getElementById('selectedOptionInput');

            options.forEach((opt) => {
                opt.addEventListener('click', () => {
                    options.forEach((other) => {
                        other.classList.remove('bg-light-surface-variant', 'border-light-primary', 'is-just-selected');
                        other.classList.add('bg-light-surface-container-lowest', 'border-light-outline-variant');
                        other.setAttribute('aria-pressed', 'false');

                        const badge = other.querySelector('.opt-badge');
                        badge?.classList.remove('bg-light-primary', 'text-light-on-primary');
                        badge?.classList.add('bg-light-surface-container-lowest', 'text-light-on-surface', 'border', 'border-light-outline-variant');

                        const label = other.querySelector('.opt-label');
                        label?.classList.remove('text-light-primary');
                        label?.classList.add('text-light-on-surface');
                    });

                    opt.classList.remove('bg-light-surface-container-lowest', 'border-light-outline-variant');
                    opt.classList.add('bg-light-surface-variant', 'border-light-primary', 'is-just-selected');
                    opt.setAttribute('aria-pressed', 'true');

                    const badge = opt.querySelector('.opt-badge');
                    badge?.classList.remove('bg-light-surface-container-lowest', 'text-light-on-surface', 'border', 'border-light-outline-variant');
                    badge?.classList.add('bg-light-primary', 'text-light-on-primary');

                    const label = opt.querySelector('.opt-label');
                    label?.classList.remove('text-light-on-surface');
                    label?.classList.add('text-light-primary');

                    if (selectedInput) {
                        selectedInput.value = opt.dataset.option;
                    }
                    if (feedbackText) {
                        feedbackText.textContent = `Gambar ${opt.dataset.option} dipilih!`;
                    }
                });
            });
        })();
    </script>
@endpush
