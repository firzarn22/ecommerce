<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title','Admin • ' . config('app.name'))</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('admin1/style.css') }}">
  @stack('styles')
</head>
<body>

  {{-- Sidebar kiri --}}
  @include('components.SidebarAdmin')

  <x-flash />

  <main class="main-content">
    {{-- Topbar --}}
    @include('components.NavbarAdmin')

    {{-- konten halaman --}}
    @yield('content')

    {{-- Footer --}}
    @include('components.FooterAdmin')
  </main>

  <script src="{{ asset('assets/js/admin.js') }}" defer></script>
  @stack('scripts')
</body>
</html>
