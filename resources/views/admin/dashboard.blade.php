@extends('layouts.LayoutAdmin')

@section('title', 'Dashboard • ' . config('app.name'))

@push('styles')
@endpush

@section('content')
    <section id="dashboard" class="page">
        {{-- KPI Cards --}}
        <div class="cards">
            <div class="card yellow">
                <h3>Products (Live)</h3>
                <p>{{ number_format($metrics['productsActive']) }} active</p>
            </div>
            <div class="card pink">
                <h3>Orders</h3>
                <p>{{ number_format($metrics['ordersTotal']) }} total • {{ number_format($metrics['ordersPending']) }}
                    pending</p>
            </div>
            <div class="card blue">
                <h3>Users</h3>
                <p>{{ number_format($metrics['usersTotal']) }} registered</p>
            </div>
            <div class="card green">
                <h3>Revenue</h3>
                <p>Rp {{ number_format($metrics['revenuePaid'], 0, ',', '.') }}</p>
                <div class="muted small">Today: Rp {{ number_format($metrics['todayRevenue'], 0, ',', '.') }}</div>
            </div>
        </div>

        {{-- Recent Orders Table --}}
        <div class="panel">
            <div class="panel-header" style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <h2>Recent Orders</h2>
                <a href="{{ route('admin.orders.index') }}" class="btn-outline small">View all</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>User</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $o)
                        <tr>
                            <td>{{ $o->order_code }}</td>
                            <td>{{ $o->user->name ?? 'Guest' }}</td>
                            <td>Rp {{ number_format($o->grand_total, 0, ',', '.') }}</td>
                            <td>
                                <span
                                    class="badge {{ $o->payment_status === 'paid' ? 'badge-success' : ($o->payment_status === 'failed' ? 'badge-danger' : 'badge-warning') }}">
                                    {{ ucfirst($o->payment_status) }}
                                </span>
                            </td>
                            <td>
                                <span
                                    class="badge
                @switch($o->status)
                  @case('pending') badge-warning @break
                  @case('processing') badge-info @break
                  @case('shipped') badge-primary @break
                  @case('delivered') badge-success @break
                  @case('cancelled') badge-danger @break
                @endswitch
              ">{{ ucfirst($o->status) }}</span>
                            </td>
                            <td>{{ $o->created_at->timezone(config('app.timezone', 'Asia/Jakarta'))->format('d M Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No recent orders.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        // Inisialisasi initial profile huruf depan email (jaga-jaga kalau belum ada di layout)
        (function() {
            const el = document.getElementById('profile-initial');
            if (!el) return;
            const email = @json(auth()->user()->email ?? 'admin@example.com');
            el.textContent = (email || 'A').charAt(0).toUpperCase();
        })();
    </script>
@endpush
