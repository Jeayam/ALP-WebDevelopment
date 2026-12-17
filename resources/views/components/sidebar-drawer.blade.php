{{--
    Widget Slide-Over Sidebar Drawer (Menu Akun & Pengaturan Tampilan).
    Bisa dipakai sebagai overlay interaktif di atas halaman (inline=true, dibuka via data-overlay-open="sidebar-drawer")
    maupun dirender terbuka langsung pada route /menu (open=true, inline=false).
--}}
@props([
    'id' => 'sidebar-drawer',
    'open' => false,
    'inline' => true,
    'closeHref' => route('home'),
    'childName' => 'Bima Pratama',
    'grade' => 'Kelas 3 SD',
    'stars' => '60',
    'activeMenu' => 'profil',
])

<div
    id="{{ $id }}"
    data-overlay="{{ $id }}"
    data-overlay-type="drawer"
    data-open="{{ $open ? 'true' : 'false' }}"
    aria-hidden="{{ $open ? 'false' : 'true' }}"
    class="ceria-overlay fixed inset-0 max-w-md mx-auto z-40 flex justify-end bg-light-on-surface/40 backdrop-blur-[1px]"
>
    <aside
        data-overlay-panel
        aria-label="Menu profil dan pengaturan"
        class="ceria-drawer-panel w-[312px] min-h-screen bg-light-surface-container-lowest border-l-2 border-light-outline-variant rounded-l-xl p-gutter-lg flex flex-col justify-between gap-gutter-lg z-30 overflow-y-auto"
    >
        <div class="flex flex-col gap-gutter-lg">
            {{-- Drawer Top Close & Identity --}}
            <div class="flex items-center justify-between gap-gutter-sm">
                <span class="font-label text-label-sm text-light-on-surface-variant">Menu Akun</span>
                @if ($inline)
                    <x-ui.icon-button
                        icon="close"
                        label="Tutup menu"
                        size="drawer"
                        variant="low-thin"
                        data-overlay-close
                    />
                @else
                    <x-ui.icon-button
                        icon="close"
                        label="Tutup menu"
                        size="drawer"
                        variant="low-thin"
                        :href="$closeHref"
                    />
                @endif
            </div>

            {{-- Profile Summary Card --}}
            <div class="rounded-xl bg-light-primary text-light-on-primary p-gutter-md flex items-center gap-gutter-md">
                <x-ui.avatar data-profile-avatar alt="Foto profil {{ $childName }}" size="lg" class="border-2 border-sunny-gold shrink-0" />
                <div class="flex flex-col gap-gutter-xs min-w-0">
                    <h2 data-profile-fullname class="font-headline text-title-md text-light-on-primary truncate">{{ $childName }}</h2>
                    <div class="flex items-center gap-gutter-xs">
                        <x-ui.badge variant="primary-container" size="sm">
                            <span data-profile-grade>{{ $grade }}</span>
                        </x-ui.badge>
                        <x-star-counter :count="$stars" variant="solid" />
                    </div>
                </div>
            </div>

            {{-- Navigation Links (Riwayat Bacaan dipindahkan ke tab Bukuku di navigasi bawah) --}}
            <nav aria-label="Navigasi samping" class="flex flex-col gap-gutter-xs">
                <x-menu-link label="Profil Saya" icon="person" :icon-fill="$activeMenu === 'profil'" :active="$activeMenu === 'profil'" :href="route('profile')" />
                <x-menu-link label="Lencana & Bintang" icon="workspace_premium" :icon-fill="$activeMenu === 'lencana'" badge="3 Lencana" :active="$activeMenu === 'lencana'" :href="route('badges')" />
                <x-menu-link label="Panduan Belajar" icon="help_outline" :icon-fill="$activeMenu === 'panduan'" :active="$activeMenu === 'panduan'" :href="route('guide')" />
            </nav>

            {{-- Inline Display Settings: Ukuran Huruf & Mode Terang/Gelap --}}
            <div class="pt-gutter-md border-t border-light-outline-variant flex flex-col gap-gutter-md">
                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Ukuran Huruf</span>
                    <x-ui.segmented-control
                        data-font-size-switcher
                        variant="track-sm"
                        active="sedang"
                        :options="[
                            ['value' => 'kecil', 'label' => 'Kecil'],
                            ['value' => 'sedang', 'label' => 'Sedang'],
                            ['value' => 'besar', 'label' => 'Besar'],
                        ]"
                    />
                </div>

                <div class="flex flex-col gap-gutter-xs">
                    <span class="font-label text-label-sm text-light-on-surface-variant">Mode Tampilan</span>
                    <x-ui.segmented-control
                        data-theme-switcher
                        variant="track-sm"
                        active="light"
                        :options="[
                            ['value' => 'light', 'label' => 'Terang', 'icon' => 'light_mode'],
                            ['value' => 'dark', 'label' => 'Gelap', 'icon' => 'dark_mode'],
                        ]"
                    />
                </div>
            </div>
        </div>

        {{-- Distinct Bottom Info Orang Tua Button --}}
        <div class="pt-gutter-md border-t-2 border-light-outline-variant flex flex-col gap-gutter-sm">
            <a href="{{ route('parents') }}" class="ceria-press w-full py-gutter-md px-gutter-lg rounded-xl bg-light-secondary-container text-light-on-secondary-container border-2 border-light-secondary flex items-center justify-between">
                <span class="inline-flex items-center gap-gutter-sm">
                    <x-ui.icon name="family_restroom" class="text-headline-md" />
                    <span class="font-label text-label-lg">Info Orang Tua</span>
                </span>
                <x-ui.icon name="arrow_forward" class="text-body-md" />
            </a>
        </div>
    </aside>
</div>
