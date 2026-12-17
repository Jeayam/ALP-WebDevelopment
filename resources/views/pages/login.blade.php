@extends('layouts.focus')

@section('title', 'Masuk / Daftar (Mobile)')
@section('shell-class', 'px-page-margin py-gutter-xl justify-between gap-gutter-xl')

@section('content')
    <header class="flex items-center justify-between">
        <x-ui.icon-button icon="arrow_back" label="Kembali ke halaman depan" :href="route('landing')" />
        <span class="font-headline text-headline-md text-light-primary">CeriaBelajar</span>
        <div class="w-11" aria-hidden="true"></div>
    </header>

    <main class="flex flex-col gap-gutter-lg">
        {{-- Mascot Welcome --}}
        <div class="flex flex-col items-center text-center gap-gutter-sm">
            <x-ui.avatar :src="config('ceria.images.mascot')" alt="Maskot monyet ramah" size="xl" class="border-2 border-light-primary" />
            <h1 class="font-display text-display-lg-mobile text-light-on-surface">
                Selamat Datang!
            </h1>
            <p class="font-body text-body-sm text-light-on-surface-variant">
                Masuk agar bintang dan progres bacamu tersimpan rapi.
            </p>
        </div>

        {{-- Mode Switcher (Masuk / Daftar) --}}
        <x-ui.segmented-control
            id="authTabs"
            variant="track-lg"
            active="{{ old('auth_mode', 'login') }}"
            :options="[
                ['value' => 'login', 'label' => 'Masuk'],
                ['value' => 'register', 'label' => 'Daftar Baru'],
            ]"
        />

        {{-- Error Validation Alert --}}
        @if ($errors->any())
            <div role="alert" class="rounded-xl bg-light-error-container border-2 border-light-error p-gutter-md flex items-start gap-gutter-sm text-light-on-error-container">
                <x-ui.icon name="error" fill class="text-headline-md shrink-0" />
                <div class="flex flex-col gap-gutter-xs">
                    @foreach ($errors->all() as $errorMessage)
                        <p class="font-body text-body-sm">{{ $errorMessage }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Login / Register Form Card --}}
        <form
            id="authForm"
            action="{{ old('auth_mode') === 'register' ? route('register.store') : route('login.store') }}"
            data-login-action="{{ route('login.store') }}"
            data-register-action="{{ route('register.store') }}"
            method="POST"
            class="bg-light-surface-container-lowest border-2 border-light-outline-variant rounded-xl p-gutter-lg flex flex-col gap-gutter-md"
        >
            @csrf
            <input type="hidden" name="auth_mode" id="authModeInput" value="{{ old('auth_mode', 'login') }}">

            <div class="flex flex-col gap-gutter-xs">
                <label for="userInput" class="font-label text-label-sm text-light-on-surface">Nama Panggilan / Email / Nomor HP</label>
                <input
                    id="userInput"
                    name="identifier"
                    type="text"
                    value="{{ old('identifier') }}"
                    required
                    autocomplete="username"
                    placeholder="Contoh: Budi atau ibu.sari@ceriabelajar.id"
                    class="w-full rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0"
                >
            </div>

            <div class="flex flex-col gap-gutter-xs">
                <label for="passInput" class="font-label text-label-sm text-light-on-surface">Kata Sandi / PIN</label>
                <div class="flex items-center rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md">
                    <input
                        id="passInput"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="Masukkan sandi (min. 4 karakter)"
                        class="w-full bg-transparent border-0 py-gutter-sm px-0 font-body text-body-md text-light-on-surface focus:ring-0"
                    >
                    <button type="button" id="togglePass" aria-label="Tampilkan sandi" class="text-light-on-surface-variant">
                        <x-ui.icon name="visibility" class="text-body-md" />
                    </button>
                </div>
            </div>

            <x-ui.button id="submitBtn" type="submit" variant="primary" size="lg" icon-right="arrow_forward" block class="mt-gutter-xs">
                {{ old('auth_mode') === 'register' ? 'Buat Akun Anak' : 'Masuk Sekarang' }}
            </x-ui.button>
        </form>

        {{-- Akun Demo Cepat (Siswa & Validator Guru) --}}
        <x-ui.card variant="surface" padding="md" class="flex flex-col gap-gutter-xs">
            <span class="font-label text-label-sm text-light-on-surface-variant">Akun Demo Cepat (Klik untuk isi otomatis):</span>
            <div class="flex flex-wrap gap-gutter-xs">
                <button
                    type="button"
                    data-demo-user="Budi"
                    data-demo-pass="1234"
                    class="px-gutter-md py-gutter-xs rounded-full bg-sunny-tint border border-sunny-gold font-label text-label-sm text-light-on-surface"
                >
                    Siswa: Budi (PIN 1234)
                </button>
                <button
                    type="button"
                    data-demo-user="ibu.sari@ceriabelajar.id"
                    data-demo-pass="guru1234"
                    class="px-gutter-md py-gutter-xs rounded-full bg-light-surface-variant font-label text-label-sm text-light-primary"
                >
                    Guru: Ibu Sari (guru1234)
                </button>
            </div>
        </x-ui.card>
    </main>

    <footer class="flex flex-col items-center gap-gutter-sm">
        <x-ui.button variant="tint-outline" size="md" label-size="sm" :href="route('home')">
            Coba Baca Tanpa Login →
        </x-ui.button>
    </footer>
@endsection

@push('scripts')
    <script>
        (function () {
            const authTabs = document.getElementById('authTabs');
            const authForm = document.getElementById('authForm');
            const authModeInput = document.getElementById('authModeInput');
            const submitLabel = document.querySelector('#submitBtn .font-label');
            const userInput = document.getElementById('userInput');
            const passInput = document.getElementById('passInput');

            authTabs?.addEventListener('segment-change', (event) => {
                const isRegister = event.detail.value === 'register';
                if (submitLabel) {
                    submitLabel.textContent = isRegister ? 'Buat Akun Anak' : 'Masuk Sekarang';
                }
                if (authModeInput) {
                    authModeInput.value = isRegister ? 'register' : 'login';
                }
                if (authForm) {
                    authForm.action = isRegister
                        ? authForm.dataset.registerAction
                        : authForm.dataset.loginAction;
                }
            });

            document.getElementById('togglePass')?.addEventListener('click', () => {
                if (passInput) {
                    passInput.type = passInput.type === 'password' ? 'text' : 'password';
                }
            });

            document.querySelectorAll('[data-demo-user]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    if (userInput) {
                        userInput.value = btn.dataset.demoUser || '';
                    }
                    if (passInput) {
                        passInput.value = btn.dataset.demoPass || '';
                    }
                });
            });
        })();
    </script>
@endpush
