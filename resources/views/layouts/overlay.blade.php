{{--
    Layout overlay: halaman standalone untuk meninjau dialog/drawer di atas Beranda yang diredupkan
    (/buku/pratinjau & /menu).
--}}
@extends('layouts.base')

@section('body')
    <div class="ceria-shell max-w-md mx-auto min-h-screen relative bg-light-background overflow-hidden">
        @yield('backdrop')
        @yield('content')
    </div>
@endsection
