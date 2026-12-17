@extends('layouts.app')

@section('title', 'Validator Materi Guru (Mobile)')
@section('main-class', 'pt-gutter-lg gap-gutter-lg')

@section('header')
    <x-page-header>
        <div class="flex flex-col">
            <h1 class="font-headline text-headline-md text-light-on-surface">Validator Materi Guru</h1>
            <span class="font-body text-body-sm text-light-on-surface-variant">
                Kurikulum SD • {{ auth()->user()->name ?? 'Ibu Sari' }}
            </span>
        </div>

        <div class="flex items-center gap-gutter-xs shrink-0">
            <x-ui.badge variant="surface-primary">Mode Guru</x-ui.badge>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    aria-label="Keluar dari akun guru"
                    class="w-9 h-9 rounded-full bg-light-surface-container-low border border-light-outline-variant text-light-error inline-flex items-center justify-center"
                >
                    <x-ui.icon name="logout" class="text-body-md" />
                </button>
            </form>
        </div>
    </x-page-header>
@endsection

@section('content')
    @if (session('status'))
        <div role="status" class="rounded-xl bg-light-secondary-container border-2 border-light-secondary p-gutter-md flex items-center gap-gutter-sm text-light-on-secondary-container is-just-selected">
            <x-ui.icon name="check_circle" fill class="text-headline-md shrink-0" />
            <span class="font-label text-label-sm">{{ session('status') }}</span>
        </div>
    @endif

    {{-- Filter Chips --}}
    <section aria-label="Filter status validasi">
        <x-filter-pills
            target=".draft-card"
            filter-attr="status"
            :active="$activeStatus"
            label-size="sm"
            :items="[
                ['value' => 'all', 'label' => 'Semua (' . $counts['all'] . ')'],
                ['value' => 'pending', 'label' => 'Menunggu Review (' . $counts['pending'] . ')'],
                ['value' => 'verified', 'label' => 'Terverifikasi (' . $counts['verified'] . ')'],
            ]"
        />
    </section>

    {{-- Draft Materials List --}}
    <section aria-label="Daftar draf materi pelajaran" class="flex flex-col gap-gutter-md">
        @foreach ($materials as $material)
            <x-draft-card :material="$material" :cta-href="route('reader')" />
        @endforeach
    </section>
@endsection
