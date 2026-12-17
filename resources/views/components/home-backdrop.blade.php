{{--
    Latar belakang pratinjau Beranda yang diredupkan di balik overlay (Pratinjau Buku & Menu Samping).
--}}
@props([
    'greeting' => 'Halo, Budi!',
    'subtitle' => 'Ayo belajar hal seru hari ini!',
    'opacityClass' => 'opacity-35',
    'heroHeightClass' => 'h-44',
    'highlightFirstCard' => false,
])

<div aria-hidden="true" {{ $attributes->class(['px-page-margin pt-gutter-xl pb-gutter-md select-none pointer-events-none flex flex-col gap-gutter-xl', $opacityClass]) }}>
    <div class="flex items-center justify-between gap-gutter-md">
        <div class="flex flex-col gap-gutter-xs">
            <p class="font-display text-display-lg-mobile text-light-on-surface">{{ $greeting }}</p>
            <p class="font-body text-body-sm text-light-on-surface-variant">{{ $subtitle }}</p>
        </div>
        <x-ui.avatar alt="" size="md" class="border-2 border-light-primary" />
    </div>
    <div class="rounded-xl bg-light-primary p-gutter-lg {{ $heroHeightClass }}"></div>
    <div class="grid grid-cols-2 gap-gutter-md">
        <div class="rounded-lg bg-light-surface-container-lowest border-2 {{ $highlightFirstCard ? 'border-light-primary' : 'border-light-outline-variant' }} h-44"></div>
        <div class="rounded-lg bg-light-surface-container-lowest border-2 border-light-outline-variant h-44"></div>
    </div>
</div>
