{{--
    Layout halaman fokus tanpa navigasi standar
    (Reader, Kuis, Penjelasan Visual, Masuk, Selesai Membaca).
    Section yang tersedia:
      - title       : judul tab browser
      - body-class  : class <body> (default latar terang)
      - shell-class : class tambahan untuk wadah mobile
      - content     : seluruh isi halaman (header, main, dock/footer)
    Stack:
      - overlays    : widget overlay interaktif (mis. <x-visual-modal :inline="true" />)
--}}
@extends('layouts.base')

@section('body')
    <div class="ceria-shell max-w-md mx-auto min-h-screen flex flex-col bg-light-background @yield('shell-class')">
        @yield('content')
    </div>

    @stack('overlays')
@endsection
