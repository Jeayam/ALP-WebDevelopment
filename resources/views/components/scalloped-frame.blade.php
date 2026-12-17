{{--
    Bingkai SVG keriting bergelombang (scalloped frame) beserta bintang dekorasi sudut
    untuk dialog Pratinjau Buku.
--}}
@props([
    'labelledBy' => 'bookPreviewTitle',
])

<div role="dialog" aria-modal="true" aria-labelledby="{{ $labelledBy }}" {{ $attributes->class('relative w-full max-w-[350px] p-gutter-xl') }}>
    <svg aria-hidden="true" viewBox="0 0 350 560" preserveAspectRatio="none" class="absolute inset-0 w-full h-full pointer-events-none">
        <path
            d="M 28 16
               Q 44 2, 60 16 Q 76 30, 92 16 Q 108 2, 124 16 Q 140 30, 156 16 Q 172 2, 188 16 Q 204 30, 220 16 Q 236 2, 252 16 Q 268 30, 284 16 Q 300 2, 316 16
               Q 336 20, 334 40
               Q 348 56, 334 72 Q 320 88, 334 104 Q 348 120, 334 136 Q 320 152, 334 168 Q 348 184, 334 200 Q 320 216, 334 232 Q 348 248, 334 264 Q 320 280, 334 296 Q 348 312, 334 328 Q 320 344, 334 360 Q 348 376, 334 392 Q 320 408, 334 424 Q 348 440, 334 456 Q 320 472, 334 488 Q 348 504, 334 520
               Q 334 542, 316 544
               Q 300 558, 284 544 Q 268 530, 252 544 Q 236 558, 220 544 Q 204 530, 188 544 Q 172 558, 156 544 Q 140 530, 124 544 Q 108 558, 92 544 Q 76 530, 60 544 Q 44 558, 28 544
               Q 14 542, 16 520
               Q 2 504, 16 488 Q 30 472, 16 456 Q 2 440, 16 424 Q 30 408, 16 392 Q 2 376, 16 360 Q 30 344, 16 328 Q 2 312, 16 296 Q 30 280, 16 264 Q 2 248, 16 232 Q 30 216, 16 200 Q 2 184, 16 168 Q 30 152, 16 136 Q 2 120, 16 104 Q 30 88, 16 72 Q 2 56, 16 40
               Q 14 20, 28 16 Z"
            class="fill-light-surface-container-lowest stroke-light-primary"
            stroke-width="6"
            stroke-linejoin="round"
        ></path>
        <path
            d="M 32 24
               Q 46 12, 60 24 Q 74 36, 88 24 Q 102 12, 116 24 Q 130 36, 144 24 Q 158 12, 172 24 Q 186 36, 200 24 Q 214 12, 228 24 Q 242 36, 256 24 Q 270 12, 284 24 Q 298 36, 312 24
               Q 328 28, 326 44
               Q 338 58, 326 72 Q 314 86, 326 100 Q 338 114, 326 128 Q 314 142, 326 156 Q 338 170, 326 184 Q 314 198, 326 212 Q 338 226, 326 240 Q 314 254, 326 268 Q 338 282, 326 296 Q 314 310, 326 324 Q 338 338, 326 352 Q 314 366, 326 380 Q 338 394, 326 408 Q 314 422, 326 436 Q 338 450, 326 464 Q 314 478, 326 492 Q 338 506, 326 520
               Q 326 534, 312 536
               Q 298 548, 284 536 Q 270 524, 256 536 Q 242 548, 228 536 Q 214 524, 200 536 Q 186 548, 172 536 Q 158 524, 144 536 Q 130 548, 116 536 Q 102 524, 88 536 Q 74 548, 60 536 Q 46 524, 32 536
               Q 22 534, 24 520
               Q 12 506, 24 492 Q 36 478, 24 464 Q 12 450, 24 436 Q 36 422, 24 408 Q 12 394, 24 380 Q 36 366, 24 352 Q 12 338, 24 324 Q 36 310, 24 296 Q 12 282, 24 268 Q 36 254, 24 240 Q 12 226, 24 212 Q 36 198, 24 184 Q 12 170, 24 156 Q 36 142, 24 128 Q 12 114, 24 100 Q 36 86, 24 72 Q 12 58, 24 44
               Q 22 28, 32 24 Z"
            fill="none"
            class="stroke-sunny-gold"
            stroke-width="3"
            stroke-dasharray="6 4"
            stroke-linejoin="round"
        ></path>
    </svg>

    <span aria-hidden="true" class="absolute -top-2 -left-1 w-9 h-9 rounded-full bg-sunny-gold text-light-on-surface border-2 border-light-primary inline-flex items-center justify-center z-20 -rotate-12">
        <x-ui.icon name="auto_awesome" fill class="text-body-md" />
    </span>

    <div class="relative z-10 flex flex-col gap-gutter-md px-gutter-sm py-gutter-sm">
        {{ $slot }}
    </div>
</div>
