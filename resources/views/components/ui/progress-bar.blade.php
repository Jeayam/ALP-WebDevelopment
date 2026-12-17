{{-- Progress bar. Contoh: <x-ui.progress-bar :value="4" :max="6" /> --}}
@props([
    'value' => 4,
    'max' => 6,
])

@php($percent = $max > 0 ? round(min($value, $max) / $max * 100, 2) : 0)

<div {{ $attributes->class('w-full h-3 rounded-full bg-light-surface-container overflow-hidden') }} role="progressbar" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="{{ $max }}">
    <div class="h-full bg-light-primary rounded-full" style="width: {{ $percent }}%"></div>
</div>
