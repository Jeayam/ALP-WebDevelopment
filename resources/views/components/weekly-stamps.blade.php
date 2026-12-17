{{--
    Kartu Stempel Kebiasaan Mingguan (7 hari) pada halaman Info Orang Tua.
--}}
@props([
    'title' => 'Kebiasaan Minggu Ini',
    'summaryBadge' => '4 Buku Tamat Bulan Ini',
    'days' => [
        ['label' => 'Sen', 'done' => true],
        ['label' => 'Sel', 'done' => true],
        ['label' => 'Rab', 'done' => false],
        ['label' => 'Kam', 'done' => true],
        ['label' => 'Jum', 'done' => true],
        ['label' => 'Sab', 'done' => false],
        ['label' => 'Min', 'done' => false],
    ],
])

<x-ui.card padding="lg" {{ $attributes->class('flex flex-col gap-gutter-md') }}>
    <div class="flex flex-col items-start gap-gutter-xs">
        <h2 class="font-headline text-title-md text-light-on-surface">{{ $title }}</h2>
        <x-ui.badge variant="tint-outline">{{ $summaryBadge }}</x-ui.badge>
    </div>

    <div class="grid grid-cols-7 gap-gutter-xs text-center">
        @foreach ($days as $day)
            <div class="flex flex-col items-center gap-gutter-xs">
                @if ($day['done'])
                    <span class="w-9 h-9 rounded-full bg-sunny-gold text-light-on-surface inline-flex items-center justify-center">
                        <x-ui.icon name="star" fill class="text-body-md" />
                    </span>
                    <span class="font-label text-label-sm text-light-on-surface">{{ $day['label'] }}</span>
                @else
                    <span class="w-9 h-9 rounded-full bg-light-surface-container text-light-outline inline-flex items-center justify-center border border-light-outline-variant">
                        <x-ui.icon name="star" class="text-body-md" />
                    </span>
                    <span class="font-label text-label-sm text-light-on-surface-variant">{{ $day['label'] }}</span>
                @endif
            </div>
        @endforeach
    </div>
</x-ui.card>
