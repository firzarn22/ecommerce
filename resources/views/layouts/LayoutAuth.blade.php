<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>

    {{-- Font dan style global untuk halaman auth --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    {{-- CSS tambahan jika ada --}}
    @stack('styles')
</head>

<body>
    <x-flash />
    {{-- Wrapper umum halaman auth --}}
    <div class="auth-wrapper">
        {{-- Isi konten halaman --}}
        @yield('content')
    </div>

    {{-- Script tambahan halaman --}}
    @stack('scripts')
</body>

</html>
