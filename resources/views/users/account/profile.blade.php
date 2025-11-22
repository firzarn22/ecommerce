@extends('layouts.LayoutUser')
@section('title', 'My Profile • ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('user/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
@endpush

@section('content')
    <div class="profile-wrapper">
        <div class="profile-header">
            <h1>{{ $user->name }}</h1>
            <p class="muted">{{ $user->email }}</p>
        </div>

        <div class="tab-menu">
            <button class="active" onclick="openTab('info', event)">Informasi Diri</button>
            <button onclick="openTab('activity', event)">Aktivitas Saya ({{ $orders->total() }})</button>
        </div>

        <div id="info" class="tab-content active">
            <div class="info-section">
                <p><strong>Nama Lengkap:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email }}</p>
            </div>
        </div>

        <div id="activity" class="tab-content">
            @foreach ($orders as $o)
                <div class="order-card">
                    <div>Order: {{ $o->order_code }}</div>
                    <div>Total: Rp {{ number_format($o->grand_total, 0, ',', '.') }}</div>
                    <div>Payment: {{ ucfirst($o->payment_status) }}</div>
                    <div>Status: {{ ucfirst($o->status) }}</div>
                    <a href="{{ route('account.profile.orders.show', $o->id) }}" class="btn-outline small">Detail</a>
                </div>
            @endforeach
            <div class="pagination">{{ $orders->links() }}</div>
        </div>
        <form id="logout-form" action="{{ route('account.logout') }}" method="POST">
            @csrf
            <button class="logout-btn" type="submit" id="logout-btn">Logout</button>
        </form>
    </div>

    <script>
        function openTab(tabName, ev) {
            document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));
            document.querySelectorAll(".tab-menu button").forEach(b => b.classList.remove("active"));
            document.getElementById(tabName).classList.add("active");
            ev.currentTarget.classList.add("active");
        }
    </script>
@endsection
