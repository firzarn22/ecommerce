@extends('layouts.LayoutAdmin')

@section('title', 'Orders • ' . config('app.name'))

@section('content')
    <header class="topbar" style="display:flex;justify-content:space-between;align-items:center;">
        <div>
            <h1>Orders</h1>
            <p class="subtitle">Manage customer orders</p>
        </div>
    </header>

    <x-flash />

    {{-- Filter --}}
    <form method="GET" class="filter-panel">
        <div class="filter-group">
            <div class="filter-item">
                <label class="filter-label" for="q">Search</label>
                <input class="filter-input" id="q" type="text" name="q" value="{{ $q }}"
                    placeholder="Order code, customer name/email">
            </div>
            <div class="filter-item">
                <label class="filter-label" for="payment_status">Payment</label>
                <select class="filter-select" id="payment_status" name="payment_status">
                    <option value="">All</option>
                    @foreach (['pending', 'paid', 'failed', 'refunded'] as $ps)
                        <option value="{{ $ps }}" @selected($paymentStatus === $ps)>{{ ucfirst($ps) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label class="filter-label" for="status">Order Status</label>
                <select class="filter-select" id="status" name="status">
                    <option value="">All</option>
                    @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                        <option value="{{ $st }}" @selected($orderStatus === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-item">
                <label class="filter-label">Date From</label>
                <input class="filter-input" type="date" name="date_from" value="{{ $dateFrom }}">
            </div>
            <div class="filter-item">
                <label class="filter-label">Date To</label>
                <input class="filter-input" type="date" name="date_to" value="{{ $dateTo }}">
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn-primary"><i class="fa-solid fa-filter"></i> Apply</button>
                <a href="{{ route('admin.orders.index') }}" class="btn-outline"><i class="fa-solid fa-rotate-left"></i>
                    Reset</a>
            </div>
        </div>
    </form>

    <section class="page">
        <div class="panel">
            <table class="table" id="orders-table">
                <thead>
                    <tr>
                        <th>Order</th>
                        <th>User</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        {{-- <th>Received</th> --}}
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $o)
                        <tr data-id="{{ $o->id }}">
                            <td>{{ $o->order_code }}</td>
                            <td>
                                <div style="font-weight:600">{{ $o->user->name ?? 'Guest' }}</div>
                                <div class="muted small">{{ $o->user->email ?? '-' }}</div>
                            </td>
                            <td>
                                <div style="font-weight:600">{{ $o->items()->count() }} product(s)</div>
                                <div class="muted small">{{ $o->items()->sum('quantity')  }} pcs</div>
                            </td>
                            <td>Rp {{ number_format($o->grand_total, 0, ',', '.') }}</td>

                            {{-- Payment status --}}
                            <td>
                                <select class="status-select" data-field="payment_status">
                                    @foreach (['unpaid', 'paid', 'failed', 'refunded'] as $ps)
                                        <option value="{{ $ps }}" @selected($o->payment_status === $ps)>
                                            {{ ucfirst($ps) }}</option>
                                    @endforeach
                                </select>
                            </td>

                            {{-- Order status / shipping --}}
                            <td>
                                <select class="status-select" data-field="status">
                                    @foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $st)
                                        <option value="{{ $st }}" @selected($o->status === $st)>
                                            {{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </td>

                            <td>{{ $o->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <a class="btn-outline small" href="{{ route('admin.orders.show', $o->id) }}">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center">No orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="pagination">{{ $orders->links() }}</div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        (function() {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            function toast(msg, type = 'success') {
                // pakai SweetAlert2 kalau sudah include; fallback simple.
                if (window.Swal) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 1800,
                        icon: type,
                        title: msg,
                        timerProgressBar: true
                    });
                } else {
                    alert(msg);
                }
            }

            document.querySelectorAll('#orders-table .status-select').forEach(function(sel) {
                sel.addEventListener('change', async function() {
                    const tr = sel.closest('tr');
                    const orderId = tr.getAttribute('data-id');
                    const field = sel.getAttribute('data-field');
                    const value = sel.value;

                    try {
                        const res = await fetch(`{{ url('admin/orders') }}/${orderId}/status`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': token,
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify({
                                [field]: value
                            })
                        });

                        const data = await res.json();

                        if (!res.ok || !data.ok) {
                            throw new Error(data.message || 'Failed to update.');
                        }

                        toast('Order updated.');
                    } catch (e) {
                        console.error(e);
                        toast(e.message || 'Failed to update.', 'error');
                    }
                });
            });
        })();
    </script>
@endpush
