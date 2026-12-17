@extends('layouts.app')

@section('title', 'Edit Profil (Mobile)')

@section('header')
    <x-page-header>
        <div class="flex items-center gap-gutter-sm">
            <x-ui.icon-button icon="arrow_back" label="Kembali ke profil" :href="route('profile')" />
            <h1 class="font-headline text-headline-md text-light-on-surface">Edit Profil Anak</h1>
        </div>

        <x-ui.icon-button
            icon="menu"
            label="Buka menu samping"
            :href="route('menu')"
            data-overlay-open="sidebar-drawer"
        />
    </x-page-header>
@endsection

@section('content')
    {{-- Notifikasi Berhasil Simpan Server-Side --}}
    @if (session('status'))
        <div
            id="profileSavedToast"
            role="status"
            class="rounded-xl bg-light-secondary-container border-2 border-light-secondary p-gutter-md flex items-center justify-between gap-gutter-sm text-light-on-secondary-container is-just-selected"
        >
            <div class="flex items-center gap-gutter-sm">
                <x-ui.icon name="check_circle" fill class="text-headline-md shrink-0" />
                <span class="font-label text-label-lg">{{ session('status') }}</span>
            </div>
            <a href="{{ route('profile') }}" class="font-label text-label-sm underline shrink-0">Lihat Profil</a>
        </div>
    @endif

    {{-- Validasi Error Server-Side --}}
    @if ($errors->any())
        <div role="alert" class="rounded-xl bg-light-error-container border-2 border-light-error p-gutter-md flex flex-col gap-gutter-xs text-light-on-error-container">
            @foreach ($errors->all() as $errorMessage)
                <p class="font-body text-body-sm">{{ $errorMessage }}</p>
            @endforeach
        </div>
    @endif

    <form
        id="editProfileForm"
        method="POST"
        action="{{ route('profile.update') }}"
        class="flex flex-col gap-gutter-lg"
    >
        @csrf
        @method('PUT')

        <input type="hidden" name="avatar" id="inputAvatarUrl" value="{{ old('avatar', $profile['avatar']) }}">

        {{-- Pemilih Avatar Lucu --}}
        <x-ui.card padding="lg" class="flex flex-col items-center gap-gutter-md">
            <div class="relative">
                <img
                    id="editAvatarPreview"
                    src="{{ old('avatar', $profile['avatar']) }}"
                    alt="Preview foto profil"
                    class="w-24 h-24 rounded-full object-cover border-4 border-sunny-gold shadow-sm"
                >
                <span class="absolute -bottom-1 -right-1 w-8 h-8 rounded-full bg-light-primary text-light-on-primary inline-flex items-center justify-center border-2 border-light-surface-container-lowest">
                    <x-ui.icon name="photo_camera" class="text-body-sm" />
                </span>
            </div>

            <div class="flex flex-col items-center gap-gutter-xs w-full">
                <span class="font-label text-label-sm text-light-on-surface-variant">Pilih Avatar Kesukaanmu:</span>
                <div class="grid grid-cols-4 gap-gutter-sm w-full pt-gutter-xs">
                    @foreach ($avatars as $av)
                        @php($isSelectedAvatar = old('avatar', $profile['avatar']) === $av['src'])
                        <button
                            type="button"
                            data-pick-avatar="{{ $av['src'] }}"
                            aria-pressed="{{ $isSelectedAvatar ? 'true' : 'false' }}"
                            class="avatar-choice flex flex-col items-center gap-gutter-xs p-gutter-xs rounded-xl border-2 {{ $isSelectedAvatar ? 'border-light-primary bg-light-surface-variant' : 'border-light-outline-variant bg-light-surface-container-low' }}"
                        >
                            <img src="{{ $av['src'] }}" alt="{{ $av['label'] }}" class="w-11 h-11 rounded-full object-cover">
                            <span class="font-label text-label-sm text-light-on-surface truncate max-w-full">{{ $av['label'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </x-ui.card>

        {{-- Form Biodata Anak --}}
        <x-ui.card padding="lg" class="flex flex-col gap-gutter-md">
            <h2 class="font-headline text-title-md text-light-on-surface">Biodata Teman Belajar</h2>

            {{-- Nama Panggilan --}}
            <div class="flex flex-col gap-gutter-xs">
                <label for="inputNickname" class="font-label text-label-sm text-light-on-surface">
                    Nama Panggilan <span class="text-light-on-surface-variant font-body">(muncul di sapaan Beranda)</span>
                </label>
                <input
                    id="inputNickname"
                    name="nickname"
                    type="text"
                    value="{{ old('nickname', $profile['nickname']) }}"
                    required
                    maxlength="25"
                    placeholder="Contoh: Budi"
                    class="w-full rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0"
                >
            </div>

            {{-- Nama Panjang / Lengkap --}}
            <div class="flex flex-col gap-gutter-xs">
                <label for="inputFullName" class="font-label text-label-sm text-light-on-surface">Nama Panjang / Lengkap</label>
                <input
                    id="inputFullName"
                    name="full_name"
                    type="text"
                    value="{{ old('full_name', $profile['full_name']) }}"
                    required
                    maxlength="50"
                    placeholder="Contoh: Bima Pratama"
                    class="w-full rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0"
                >
            </div>

            {{-- Tanggal Lahir (Birthday) --}}
            <div class="flex flex-col gap-gutter-xs">
                <div class="flex items-center justify-between">
                    <label for="inputBirthday" class="font-label text-label-sm text-light-on-surface">Tanggal Lahir</label>
                    <span id="ageBadge" class="font-label text-label-sm text-light-primary">{{ $profile['age_years'] }} Tahun</span>
                </div>
                <input
                    id="inputBirthday"
                    name="birthday"
                    type="date"
                    value="{{ old('birthday', $profile['birthday']) }}"
                    class="w-full rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0"
                >
            </div>

            {{-- Kelas SD --}}
            <div class="flex flex-col gap-gutter-xs">
                <label for="inputGrade" class="font-label text-label-sm text-light-on-surface">Kelas Saat Ini</label>
                <select
                    id="inputGrade"
                    name="grade"
                    class="w-full rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0"
                >
                    @foreach ($grades as $gradeOption)
                        <option value="{{ $gradeOption }}" @selected(old('grade', $profile['grade']) === $gradeOption)>{{ $gradeOption }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Nama Sekolah --}}
            <div class="flex flex-col gap-gutter-xs">
                <label for="inputSchool" class="font-label text-label-sm text-light-on-surface">Nama Sekolah</label>
                <input
                    id="inputSchool"
                    name="school"
                    type="text"
                    value="{{ old('school', $profile['school']) }}"
                    maxlength="60"
                    placeholder="Contoh: SD Nusantara Ceria"
                    class="w-full rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0"
                >
            </div>

            {{-- Cita-Cita / Hobi --}}
            <div class="flex flex-col gap-gutter-xs">
                <label for="inputDream" class="font-label text-label-sm text-light-on-surface">Cita-Cita &amp; Hobi</label>
                <input
                    id="inputDream"
                    name="dream"
                    type="text"
                    value="{{ old('dream', $profile['dream']) }}"
                    maxlength="60"
                    placeholder="Contoh: Astronot & Suka Menggambar"
                    class="w-full rounded-lg border-2 border-light-outline-variant bg-light-surface-container-low px-gutter-md py-gutter-sm font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-0"
                >
            </div>

            {{-- Pilihan Topik Kesukaan --}}
            <div class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-sm text-light-on-surface">Topik Pelajaran Favorit</span>
                @php($pickedTopics = old('favorite_topics', $profile['favorite_topics']))
                <div class="flex flex-wrap gap-gutter-sm pt-gutter-xs" id="favoriteTopicPicker">
                    @foreach ($topicOptions as $topic)
                        @php($isPicked = in_array($topic['key'], $pickedTopics, true))
                        <label
                            class="topic-choice cursor-pointer inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-xs rounded-full border-2 {{ $isPicked ? 'bg-light-secondary-container border-light-secondary text-light-on-secondary-container' : 'bg-light-surface-container-low border-light-outline-variant text-light-on-surface-variant' }}"
                        >
                            <input
                                type="checkbox"
                                name="favorite_topics[]"
                                value="{{ $topic['key'] }}"
                                @checked($isPicked)
                                class="sr-only topic-checkbox"
                            >
                            <x-ui.icon :name="$topic['icon']" class="text-body-sm" />
                            <span class="font-label text-label-sm">{{ $topic['key'] }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </x-ui.card>

        {{-- Action Buttons --}}
        <div class="flex flex-col gap-gutter-sm">
            <x-ui.button type="submit" variant="primary" size="lg" icon="save" block>
                Simpan Perubahan Profil
            </x-ui.button>

            <x-ui.button variant="ghost" size="md" :href="route('profile')" block>
                Batal &amp; Kembali ke Profil
            </x-ui.button>
        </div>
    </form>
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

@push('scripts')
    <script>
        (function () {
            const STORAGE_KEY = 'ceria-profile';
            const avatarInput = document.getElementById('inputAvatarUrl');
            const avatarPreview = document.getElementById('editAvatarPreview');
            const avatarBtns = document.querySelectorAll('[data-pick-avatar]');
            const birthdayInput = document.getElementById('inputBirthday');
            const ageBadge = document.getElementById('ageBadge');
            const topicCheckboxes = document.querySelectorAll('.topic-checkbox');

            @if (session('synced_profile'))
                try {
                    const serverSaved = @json(session('synced_profile'));
                    localStorage.setItem(STORAGE_KEY, JSON.stringify({
                        nickname: serverSaved.nickname,
                        fullName: serverSaved.full_name,
                        birthday: serverSaved.birthday,
                        grade: serverSaved.grade,
                        school: serverSaved.school,
                        dream: serverSaved.dream,
                        avatar: serverSaved.avatar,
                        topics: serverSaved.favorite_topics,
                    }));
                } catch (e) {}
            @endif

            birthdayInput?.addEventListener('change', () => {
                if (!birthdayInput.value || !ageBadge) {
                    return;
                }
                const birthYear = new Date(birthdayInput.value).getFullYear();
                const currentYear = new Date().getFullYear();
                const age = Math.max(4, Math.min(18, currentYear - birthYear));
                if (!Number.isNaN(age)) {
                    ageBadge.textContent = `${age} Tahun`;
                }
            });

            avatarBtns.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const src = btn.dataset.pickAvatar || '';
                    if (avatarInput) {
                        avatarInput.value = src;
                    }
                    if (avatarPreview && src) {
                        avatarPreview.src = src;
                    }
                    avatarBtns.forEach((other) => {
                        const isMatch = other === btn;
                        other.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
                        other.classList.toggle('border-light-primary', isMatch);
                        other.classList.toggle('bg-light-surface-variant', isMatch);
                        other.classList.toggle('border-light-outline-variant', !isMatch);
                        other.classList.toggle('bg-light-surface-container-low', !isMatch);
                    });
                });
            });

            topicCheckboxes.forEach((checkbox) => {
                checkbox.addEventListener('change', () => {
                    const pill = checkbox.closest('.topic-choice');
                    if (!pill) {
                        return;
                    }
                    const active = checkbox.checked;
                    pill.classList.toggle('bg-light-secondary-container', active);
                    pill.classList.toggle('border-light-secondary', active);
                    pill.classList.toggle('text-light-on-secondary-container', active);
                    pill.classList.toggle('bg-light-surface-container-low', !active);
                    pill.classList.toggle('border-light-outline-variant', !active);
                    pill.classList.toggle('text-light-on-surface-variant', !active);
                    pill.classList.add('is-just-selected');
                });
            });
        })();
    </script>
@endpush
