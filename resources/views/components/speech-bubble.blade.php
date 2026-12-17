{{--
    Gelembung ucapan maskot untuk menampilkan kalimat yang dipilih di Penjelasan Visual.
--}}
@props([
    'prefix' => 'Kalimat yang Dipilih:',
    'sentence' => '“Air yang terkena panas matahari berubah menjadi uap air yang ringan, lalu terbang naik ke langit!”',
    'mascotSrc' => config('ceria.images.mascot'),
    'mascotAlt' => 'Maskot monyet ramah berkacamata',
])

<section aria-label="Kalimat yang dipilih" {{ $attributes->class('flex items-start gap-gutter-md') }}>
    <x-ui.avatar :src="$mascotSrc" :alt="$mascotAlt" size="lg" class="border-2 border-light-primary shrink-0" />
    <div class="flex-1 rounded-lg bg-sunny-tint border-2 border-sunny-gold p-gutter-md">
        <p class="font-body text-body-sm text-light-on-surface text-pretty">
            @if ($prefix)
                <strong class="font-bold">{{ $prefix }}</strong>
            @endif
            {{ $slot->isNotEmpty() ? $slot : $sentence }}
        </p>
    </div>
</section>
