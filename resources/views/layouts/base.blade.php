<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CeriaBelajar — @yield('title', 'Belajar Seru')</title>

    {{-- Terapkan tema gelap/terang & skala huruf sebelum render agar tidak berkedip (anti-FOUC) --}}
    <script>
        (function () {
            try {
                const theme = localStorage.getItem('ceria-theme');
                if (theme === 'dark') {
                    document.documentElement.classList.add('dark');
                }
                const scale = localStorage.getItem('ceria-font-scale');
                if (scale) {
                    document.documentElement.dataset.fontScale = scale;
                }
            } catch (e) {}
        })();
    </script>

    {{-- Fonts: Bricolage Grotesque (judul), Andika (isi), Courier Prime (angka), Material Symbols (ikon) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Andika:wght@400;700&family=Bricolage+Grotesque:wght@600;700&family=Courier+Prime:wght@700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

    {{-- Tailwind (tema CeriaBelajar ada di resources/css/app.css) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS kustom terpusat --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>
<body class="@yield('body-class', 'bg-light-background text-light-on-background') font-body min-h-screen">
    @yield('body')

    <script src="{{ asset('js/ceria.js') }}"></script>
    @stack('scripts')
</body>
</html>
