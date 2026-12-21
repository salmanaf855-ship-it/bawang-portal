<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#fff8fa">
    <meta name="description" content="Bawang Gemuk - Mitra perdagangan bawang merah, penyediaan benih, dan kemitraan petani.">
    <meta name="robots" content="index, follow">
    <title>@yield('title', 'Bawang Gemuk — Mitra Bawang Merah')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
    @include('partials.header')
    @yield('content')
    @include('partials.footer')
    @stack('scripts')
</body>
</html>