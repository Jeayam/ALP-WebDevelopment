{{--
    Kartu Hero "Lanjut Petualangan" di Beranda.
--}}
@props([
    'badge' => 'Lanjut Petualangan!',
    'title' => 'Bab 3: Rahasia Awan & Hujan',
    'image' => config('ceria.images.water-cycle'),
    'imageAlt' => 'Ilustrasi siklus air dengan matahari dan awan',
    'currentStep' => 3,
    'totalSteps' => 6,
    'ctaLabel' => 'Lanjut Baca!',
    'ctaHref' => route('reader', ['page' => 3]),
])

<article {{ $attributes->class('rounded-xl bg-light-primary text-light-on-primary p-gutter-lg flex flex-col gap-gutter-md overflow-hidden') }}>
    <div class="relative w-full h-36 rounded-lg overflow-hidden bg-light-primary-container">
        <img src="{{ $image }}" alt="{{ $imageAlt }}" class="w-full h-full object-cover">
        <x-ui.badge variant="gold" class="absolute top-3 left-3">{{ $badge }}</x-ui.badge>
    </div>

    <div class="flex flex-col gap-gutter-sm">
        <h2 class="font-headline text-headline-lg text-light-on-primary text-balance">{{ $title }}</h2>

        <div class="flex items-center justify-between gap-gutter-md">
            <div class="flex items-center gap-gutter-sm">
                <x-ui.step-dots :current="$currentStep" :total="$totalSteps" variant="dot" />
                <span class="font-label text-label-sm text-light-on-primary-container tabular-nums">{{ $currentStep }}/{{ $totalSteps }} Halaman</span>
            </div>

            <x-ui.button variant="gold" icon-right="play_arrow" :href="$ctaHref" class="shrink-0">{{ $ctaLabel }}</x-ui.button>
        </div>
    </div>
</article>
