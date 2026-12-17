{{--
    Layout halaman umum (Beranda, Profil, Info Orang Tua, Guru, Landing).
    Section yang tersedia:
      - title       : judul tab browser
      - header      : header/top bar halaman
      - main-class  : class tambahan untuk <main> (default: pt-gutter-lg gap-gutter-xl)
      - content     : isi halaman
      - dock        : bottom navigation dock (opsional, mis. <x-bottom-nav />)
    Stack:
      - overlays    : widget overlay interaktif (<x-sidebar-drawer />, <x-book-preview-modal />, dll.)
--}}
@extends('layouts.base')

@section('body')
    <div class="ceria-shell max-w-md mx-auto min-h-screen flex flex-col bg-light-background @hasSection('dock') pb-24 @else pb-gutter-xl @endif">
        @yield('header')

        <main class="px-page-margin flex flex-col @yield('main-class', 'pt-gutter-lg gap-gutter-xl')">
            @yield('content')
        </main>

        @yield('dock')
    </div>

    @stack('overlays')
@endsection
