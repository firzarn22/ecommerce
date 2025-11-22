@extends('layouts.LayoutUser')

@section('title', 'Order ' . $order->order_code)

@push('styles')
    <style>
        .order-box {
            background: #fff;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, .05);
        }

        .order-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media(max-width:768px) {
            .order-grid {
                grid-template-columns: 1fr;
            }
        }

        .order-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }

        .order-table th,
        .order-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #eee;
        }

        .order-table th {
            background: #fafafa;
        }

        .proof-img {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, .08);
            cursor: pointer;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
@endpush

@section('content')
    <div class="container" style="max-width:900px;margin:auto;padding:20px;">

        <h2 style="margin-bottom:10px;">Order Detail</h2>
        <p class="muted">{{ $order->order_code }} • {{ $order->created_at->format('d M Y H:i') }}</p>

        {{-- ORDER SUMMARY --}}
        <div class="order-box">
            <h3>Order Summary</h3>

            <div class="order-grid">
                <div>
                    <p><strong>Order Status:</strong> {{ ucfirst($order->status) }}</p>
                    <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>

                    <p style="margin-top:12px;">
                        <strong>Shipping Address</strong><br>
                        {{ $order->shipping_name }} ({{ $order->shipping_phone }})<br>
                        {{ $order->shipping_address }}<br>
                        {{ $order->shipping_city }} {{ $order->shipping_postal }}
                    </p>
                </div>

                <div>
                    <p><strong>Items Total:</strong> Rp {{ number_format($order->items_total, 0, ',', '.') }}</p>
                    <p><strong>Shipping:</strong> Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</p>
                    <h4 style="margin-top:12px;">Grand Total:
                        <b>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</b>
                    </h4>
                </div>
            </div>
        </div>

        {{-- PAYMENT / PROOF --}}
        <div class="order-box">
            <h3>Payment</h3>

            @php
                $payment = $order->payment ?? null;
                $proof = $payment->proof_path ?? ($payment->file_path ?? ($payment->attachment ?? null));
            @endphp

            @if ($payment)
                <p><strong>Method:</strong> {{ ucfirst($payment->method ?? '-') }}</p>
                <p><strong>Amount:</strong> Rp {{ number_format($payment->amount ?? $order->grand_total, 0, ',', '.') }}
                </p>

                <p><strong>Status:</strong> {{ ucfirst($payment->status ?? '-') }}</p>

                <div style="margin-top:15px;">
                    <strong>Proof of Payment</strong><br>

                    @if ($proof)
                        @php
                            $url = Str::startsWith($proof, ['http://', 'https://'])
                                ? $proof
                                : asset('storage/' . ltrim($proof, '/'));
                            $ext = strtolower(pathinfo($proof, PATHINFO_EXTENSION));
                        @endphp

                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                            <img id="proofImg" src="{{ $url }}" class="proof-img">

                            <div style="margin-top:8px;">
                                <a href="{{ $url }}" target="_blank" class="btn-outline small">Open full</a>
                                <a href="{{ $url }}" download class="btn-outline small">Download</a>
                            </div>
                        @elseif($ext === 'pdf')
                            <p>PDF uploaded:</p>
                            <a href="{{ $url }}" target="_blank">Open PDF</a>
                            <a href="{{ $url }}" download class="btn-outline small"
                                style="margin-left:8px;">Download</a>
                        @else
                            <p>Attachment available: <a href="{{ $url }}" target="_blank">Open</a></p>
                        @endif
                    @else
                        <p class="muted">No payment proof uploaded.</p>
                    @endif
                </div>
            @else
                <p class="muted">No payment record available.</p>
            @endif
        </div>

        {{-- ORDER ITEMS --}}
        <div class="order-box">
            <h3>Items</h3>

            <table class="order-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th width="120">Price</th>
                        <th width="60">Qty</th>
                        <th width="140">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $it)
                        <tr>
                            <td>{{ $it->product_name }}</td>
                            <td>Rp {{ number_format($it->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $it->quantity }}</td>
                            <td>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="{{ route('account.profile') }}" class="btn-outline">← Back to My Orders</a>

    </div>

    {{-- Modal image preview --}}
    <div id="imgModal"
        style="
    display:none; position:fixed; inset:0; background:rgba(0,0,0,.7);
    align-items:center; justify-content:center; z-index:999999;">
        <img id="imgModalImg" src="" style="max-width:90%; max-height:90%; border-radius:6px;">
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const img = document.getElementById('proofImg');
            const modal = document.getElementById('imgModal');
            const modalImg = document.getElementById('imgModalImg');

            if (img) {
                img.addEventListener('click', () => {
                    modalImg.src = img.src;
                    modal.style.display = 'flex';
                });
                modal.addEventListener('click', () => modal.style.display = 'none');
            }
        });
    </script>
@endpush
