{{--
    Kartu pilihan jawaban bergambar (A / B / C / D) pada halaman Kuis.
--}}
@props([
    'code' => 'A',
    'label' => 'Air hujan turun',
    'image' => config('ceria.images.nusantara'),
    'imageAlt' => 'Pilihan A air hujan turun',
    'selected' => false,
])

<button
    type="button"
    data-option="{{ $code }}"
    aria-pressed="{{ $selected ? 'true' : 'false' }}"
    {{ $attributes->class([
        'quiz-option h-full border-2 rounded-xl p-gutter-sm flex flex-col gap-gutter-sm text-left',
        $selected ? 'bg-light-surface-variant border-light-primary' : 'bg-light-surface-container-lowest border-light-outline-variant',
    ]) }}
>
    <div class="relative w-full aspect-[4/3] rounded-lg overflow-hidden bg-light-surface-container-low">
        <img src="{{ $image }}" alt="{{ $imageAlt }}" class="w-full h-full object-cover">
        <span class="opt-badge absolute top-2 left-2 w-7 h-7 rounded-full inline-flex items-center justify-center font-label text-label-sm {{ $selected ? 'bg-light-primary text-light-on-primary' : 'bg-light-surface-container-lowest text-light-on-surface border border-light-outline-variant' }}">{{ $code }}</span>
    </div>
    <span class="opt-label font-title text-title-md px-gutter-xs {{ $selected ? 'text-light-primary' : 'text-light-on-surface' }}">{{ $label }}</span>
</button>
