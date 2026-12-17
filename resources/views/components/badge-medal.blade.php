{{--
    Kartu medali lencana pencapaian visual pada halaman Lencana & Bintang.
--}}
@props([
    'icon' => 'rocket_launch',
    'title' => 'Penjelajah Angkasa',
    'description' => 'Tamat membaca buku Tata Surya',
    'unlocked' => true,
    'rewardText' => '+20 Bintang',
])

<x-ui.card
    :variant="$unlocked ? 'tint' : 'surface'"
    padding="md"
    {{ $attributes->class(['flex flex-col items-center text-center gap-gutter-xs', 'opacity-65' => ! $unlocked]) }}
>
    <div class="w-14 h-14 rounded-full inline-flex items-center justify-center border-2 {{ $unlocked ? 'bg-sunny-gold border-light-primary text-light-on-surface' : 'bg-light-surface-container border-light-outline-variant text-light-outline' }}">
        <x-ui.icon :name="$unlocked ? $icon : 'lock'" :fill="$unlocked" class="text-headline-lg" />
    </div>

    <h3 class="font-headline text-title-md text-light-on-surface text-balance">{{ $title }}</h3>
    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $description }}</p>

    <x-ui.badge :variant="$unlocked ? 'primary' : 'surface'" size="sm" class="mt-auto">
        {{ $unlocked ? $rewardText : 'Terkunci' }}
    </x-ui.badge>
</x-ui.card>
