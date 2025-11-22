@php
    $map = [
        'success' => (array) session('success'),
        'warning' => (array) session('warning'),
        'error' => (array) session('error'),
        'info' => (array) session('info'),
        'status' => (array) session('status'), // beberapa package auth
    ];
    foreach ($map as $k => $v) {
        $map[$k] = array_filter($v, fn($i) => filled($i));
    }
@endphp

@if (collect($map)->flatten()->isNotEmpty())
    {{-- wrapper tidak perlu style khusus, tiap item fixed sendiri --}}
    @foreach ($map as $type => $messages)
        @foreach ($messages as $msg)
            <x-alert :type="$type === 'status' ? 'success' : $type" :message="$msg" />
        @endforeach
    @endforeach
@endif
