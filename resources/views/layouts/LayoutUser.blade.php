<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    {{-- Fonts & Icons (global untuk halaman user) --}}
    <link rel="stylesheet" href="https://use.typekit.net/gyc4zul.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />

    {{-- CSS tambahan per-halaman --}}
    @stack('styles')
</head>

<body>

    {{-- Header / Navbar --}}
    @include('components.NavbarUser')

    {{-- Flash toasts (success, warning, error, info) --}}
    <x-flash />

    {{-- Konten halaman --}}
    <main class="site-main">
        @yield('content')
    </main>

    {{-- Script tambahan per-halaman --}}
    @stack('scripts')
</body>

</html>
