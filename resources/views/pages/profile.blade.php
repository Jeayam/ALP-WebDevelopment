@extends('layouts.app')

@section('title', 'Profil Akun (Mobile)')

@section('header')
    <x-page-header>
        <h1 class="font-headline text-headline-lg text-light-on-surface">Profil Akun</h1>
        <div class="flex items-center gap-gutter-xs">
            <x-ui.button variant="tonal-outline" size="xs" label-size="sm" icon="family_restroom" icon-class="text-body-sm" :href="route('parents')">
                Info Orang Tua
            </x-ui.button>
            <x-ui.icon-button
                icon="menu"
                label="Buka menu samping"
                :href="route('menu')"
                data-overlay-open="sidebar-drawer"
            />
        </div>
    </x-page-header>
@endsection

@section('content')
    {{-- Child Profile Hero Card dengan Tombol Edit Profil --}}
    <section aria-label="Identitas anak" class="rounded-xl bg-light-primary text-light-on-primary p-gutter-lg flex flex-col gap-gutter-md">
        <div class="flex items-center gap-gutter-md">
            <x-ui.avatar data-profile-avatar :src="$profile['avatar']" alt="Avatar {{ $profile['full_name'] }}" size="xl" class="border-2 border-sunny-gold shrink-0" />
            <div class="flex flex-col gap-gutter-xs flex-1 min-w-0">
                <div class="flex items-center justify-between gap-gutter-xs">
                    <h2 data-profile-fullname class="font-headline text-headline-md text-light-on-primary truncate">{{ $profile['full_name'] }}</h2>
                    <a
                        href="{{ route('profile.edit') }}"
                        aria-label="Edit profil anak"
                        class="w-9 h-9 rounded-full bg-sunny-gold text-light-on-surface inline-flex items-center justify-center shrink-0"
                    >
                        <x-ui.icon name="edit" class="text-body-md" />
                    </a>
                </div>
                <div class="flex items-center gap-gutter-xs flex-wrap">
                    <x-ui.badge variant="primary-container">
                        <span data-profile-grade>{{ $profile['grade'] }}</span>
                    </x-ui.badge>
                    <x-ui.badge variant="gold">
                        Panggilan: <span data-profile-nickname>{{ $profile['nickname'] }}</span>
                    </x-ui.badge>
                </div>
            </div>
        </div>

        {{-- Detail Biodata Singkat (Tanggal Lahir, Sekolah, Cita-Cita) --}}
        <div class="rounded-lg bg-light-primary-container/80 p-gutter-md grid grid-cols-1 gap-gutter-xs text-light-on-primary">
            <div class="flex items-center gap-gutter-xs font-body text-body-sm">
                <x-ui.icon name="cake" class="text-sunny-gold text-body-md shrink-0" />
                <span>Lahir: <strong data-profile-birthday>{{ $profile['birthday_formatted'] }}</strong></span>
            </div>
            <div class="flex items-center gap-gutter-xs font-body text-body-sm">
                <x-ui.icon name="school" class="text-sunny-gold text-body-md shrink-0" />
                <span data-profile-school>{{ $profile['school'] }}</span>
            </div>
            <div class="flex items-center gap-gutter-xs font-body text-body-sm">
                <x-ui.icon name="auto_awesome" class="text-sunny-gold text-body-md shrink-0" />
                <span data-profile-dream>{{ $profile['dream'] }}</span>
            </div>
        </div>
    </section>

    {{-- Stats Row --}}
    <section aria-label="Pencapaian belajar" class="grid grid-cols-2 gap-gutter-md">
        <a href="{{ route('badges') }}" class="rounded-xl">
            <x-stat-card
                icon="star"
                :icon-fill="true"
                :value="$profile['stars'] . ' Bintang'"
                label="Lihat Lencana →"
                variant="tint"
            />
        </a>

        <x-stat-card
            icon="local_fire_department"
            :icon-fill="false"
            :value="$profile['streak_days'] . ' Hari'"
            label="Baca Beruntun"
            variant="surface"
        />
    </section>

    {{-- Favorite Topics --}}
    <section aria-label="Topik favorit" class="flex flex-col gap-gutter-md">
        <div class="flex items-center justify-between">
            <h2 class="font-headline text-headline-md text-light-on-surface">Topik Kesukaan</h2>
            <a href="{{ route('profile.edit') }}" class="font-label text-label-sm text-light-primary">Ubah</a>
        </div>
        <div data-profile-topics class="flex flex-wrap gap-gutter-sm">
            @foreach ($topicOptions as $topicOption)
                @if (in_array($topicOption['key'], $profile['favorite_topics'], true))
                    <x-ui.badge :variant="$topicOption['variant']" :icon="$topicOption['icon']">
                        {{ $topicOption['key'] }}
                    </x-ui.badge>
                @endif
            @endforeach
        </div>
    </section>

    {{-- Account Actions --}}
    <section aria-label="Pengaturan akun" class="flex flex-col gap-gutter-sm">
        <x-menu-link label="Edit Profil & Biodata Anak" icon="edit" :bordered="true" :href="route('profile.edit')" />
        <x-menu-link label="Lencana & Progres Bintang" icon="workspace_premium" :bordered="true" :href="route('badges')" />
        <x-menu-link label="Panduan Belajar Anak & Ortu" icon="help_outline" :bordered="true" :href="route('guide')" />
        <x-menu-link label="Pengaturan Ukuran Huruf & Tema" icon="tune" :bordered="true" :href="route('menu')" data-overlay-open="sidebar-drawer" />
        <x-menu-link label="Mode Validator Guru" icon="verified" :bordered="true" :href="route('teacher')" />

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="w-full flex items-center justify-between rounded-xl py-gutter-md px-gutter-lg bg-light-surface-container-lowest border-2 border-light-outline-variant text-light-error"
                >
                    <span class="font-label text-label-lg">Keluar Akun ({{ auth()->user()->name }})</span>
                    <x-ui.icon name="logout" />
                </button>
            </form>
        @else
            <x-menu-link label="Masuk / Simpan Progres Akun" icon="login" :bordered="true" :href="route('login')" />
        @endauth
    </section>
@endsection

@section('dock')
    <x-bottom-nav active="profil" />
@endsection

@push('overlays')
    <x-sidebar-drawer
        :open="false"
        :inline="true"
        active-menu="profil"
        :child-name="$profile['full_name']"
        :grade="$profile['grade']"
        :stars="(string) $profile['stars']"
    />
@endpush
