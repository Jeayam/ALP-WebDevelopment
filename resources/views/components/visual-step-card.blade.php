{{--
    Kartu langkah urutan cerita visual (Langkah 1, 2, 3) di Penjelasan Visual.
--}}
@props([
    'stepLabel' => 'Langkah 1',
    'badgeVariant' => 'primary',
    'title' => 'Matahari Bersinar',
    'description' => 'Panas matahari menghangatkan air laut dan sungai.',
    'image' => config('ceria.images.water-cycle'),
    'imageAlt' => 'Langkah 1 matahari menghangatkan air laut',
])

<x-ui.card padding="md" {{ $attributes->class('flex items-center gap-gutter-md') }}>
    <img data-step-img src="{{ $image }}" alt="{{ $imageAlt }}" class="w-24 h-24 rounded-lg object-cover shrink-0">
    <div class="flex flex-col gap-gutter-xs flex-1">
        <x-ui.badge :variant="$badgeVariant" class="self-start">{{ $stepLabel }}</x-ui.badge>
        <h2 data-step-title class="font-title text-title-md text-light-on-surface">{{ $title }}</h2>
        <p data-step-desc class="font-body text-body-sm text-light-on-surface-variant">{{ $description }}</p>
    </div>
</x-ui.card>
