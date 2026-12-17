{{--
    Kartu Pemantik Obrolan Santai pada halaman Info Orang Tua.
--}}
@props([
    'title' => 'Pemantik Obrolan Santai',
    'prompts' => [
        '“Coba tanya Bima: Menurutmu, ke mana perginya air laut saat terkena panas matahari?”',
        '“Kalau awan di langit sudah penuh titik air, kira-kira apa yang terjadi setelahnya?”',
    ],
])

<x-ui.card variant="tint" padding="lg" {{ $attributes->class('flex flex-col gap-gutter-md') }}>
    <div class="flex items-center gap-gutter-sm">
        <x-ui.icon name="chat_bubble" class="text-light-primary text-headline-md" />
        <h2 class="font-headline text-title-md text-light-on-surface">{{ $title }}</h2>
    </div>

    <div class="bg-light-surface-container-lowest rounded-lg p-gutter-md flex flex-col gap-gutter-sm">
        @foreach ($prompts as $index => $prompt)
            <p class="font-body text-body-sm {{ $index === 0 ? 'text-light-on-surface' : 'text-light-on-surface-variant' }}">
                {{ $prompt }}
            </p>
        @endforeach
    </div>
</x-ui.card>
