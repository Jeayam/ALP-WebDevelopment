{{--
    Kolom pencarian cerita berbentuk pill. Dikirim sebagai form GET ke Beranda (divalidasi BookFilterRequest).
--}}
@props([
    'placeholder' => 'Cari cerita atau topik...',
    'name' => 'q',
    'value' => '',
    'action' => route('home'),
])

<form method="GET" action="{{ $action }}" role="search" aria-label="Pencarian cerita">
    <label class="flex items-center gap-gutter-sm px-gutter-lg py-gutter-md rounded-full bg-light-surface-container-lowest border-2 border-light-outline-variant focus-within:border-light-primary transition-colors">
        <x-ui.icon name="search" class="text-light-on-surface-variant" />
        <input
            type="search"
            name="{{ $name }}"
            value="{{ $value }}"
            maxlength="80"
            placeholder="{{ $placeholder }}"
            class="w-full bg-transparent border-0 focus:ring-0 p-0 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant"
        >
    </label>
</form>
