@extends('layouts.LayoutAdmin')
@section('title', 'Order ' . $order->order_code)

@section('content')
    <header class="topbar">
        <h1>Order {{ $order->order_code }}</h1>
    </header>

    <section class="page">
        <div class="panel">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div>
                    <h3>Customer</h3>
                    <div>{{ $order->user->name ?? 'Guest' }}</div>
                    <div class="muted small">{{ $order->user->email ?? '-' }}</div>
                    <div style="margin-top:8px;">
                        <strong>Shipping address</strong><br>
                        {{ $order->shipping_name }} • {{ $order->shipping_phone }}<br>
                        {{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal }}
                    </div>
                </div>

                <div>
                    <h3>Summary</h3>
                    <div>Items: Rp {{ number_format($order->items_total, 0, ',', '.') }}</div>
                    <div>Shipping: Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</div>
                    <div><b>Grand: Rp {{ number_format($order->grand_total, 0, ',', '.') }}</b></div>
                    <div style="margin-top:8px;">
                        <strong>Order status:</strong> {{ ucfirst($order->status) }}<br>
                        <strong>Payment status:</strong> {{ ucfirst($order->payment_status) }}<br>
                        <strong>Order created:</strong> {{ $order->created_at->format('d M Y H:i') }}
                    </div>
                </div>
            </div>

            <hr style="margin:16px 0;">

            {{-- ================= Payment / proof panel (VIEW + update payment status) ================= --}}
            <div style="margin-bottom:18px;">
                <h3>Payment</h3>

                @php
                    $payment = $order->payment ?? null;
                    $proof = $payment->proof_path ?? ($payment->file_path ?? ($payment->attachment ?? null));
                @endphp

                @if ($payment)
                    <div class="payment-grid">
                        <div class="payment-meta">
                            <div><strong>Provider:</strong> {{ $payment->provider ?? '-' }}</div>
                            <div><strong>Method:</strong> {{ $payment->method ?? '-' }}</div>
                            <div><strong>Amount:</strong> Rp
                                {{ number_format($payment->amount ?? $order->grand_total, 0, ',', '.') }}</div>
                            <div><strong>Status:</strong>
                                <span id="current-payment-badge"
                                    class="badge badge-{{ $payment->status }}">{{ ucfirst($payment->status) }}</span>
                            </div>
                            <div class="muted small">Recorded:
                                {{ $payment->created_at ? $payment->created_at->format('d M Y H:i') : '-' }}</div>
                        </div>

                        <div class="payment-proof" style="margin-top: 10px">
                            <strong>Proof of payment</strong>

                            @if ($proof)
                                @php
                                    $isUrl = is_string($proof) && Str::startsWith($proof, ['http://', 'https://']);
                                    $url = $isUrl ? $proof : asset('storage/' . ltrim($proof, '/'));
                                    $ext = strtolower(pathinfo($proof, PATHINFO_EXTENSION));
                                @endphp

                                <div class="proof-wrapper">
                                    @if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif']))
                                        <img id="payment-proof-img" src="{{ $url }}" alt="Proof"
                                            class="proof-img" />
                                        <div style="margin-top:8px;">
                                            <a href="{{ $url }}" target="_blank" class="btn-outline small">Open
                                                full</a>
                                            <a href="{{ $url }}" download class="btn-outline small">Download</a>
                                        </div>
                                    @elseif ($ext === 'pdf')
                                        <div class="pdf-box">
                                            <i class="fa-regular fa-file-pdf"
                                                style="font-size:20px;color:#c33;margin-right:8px"></i>
                                            <a href="{{ $url }}" target="_blank">Open PDF proof</a>
                                            <a href="{{ $url }}" download class="btn-outline small"
                                                style="margin-left:8px">Download</a>
                                        </div>
                                    @else
                                        <div class="muted small" style="margin-top:8px">Attachment available: <a
                                                href="{{ $url }}" target="_blank">Open</a></div>
                                    @endif
                                </div>
                            @else
                                <div class="muted small" style="margin-top:8px">No proof uploaded.</div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="muted small">No payment record found for this order.</div>
                @endif
            </div>


            <hr>

            <h3>Items</h3>
            <table class="table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Qty</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $it)
                        <tr>
                            <td>{{ $it->product_name ?? ($it->product->name ?? '-') }}</td>
                            <td>Rp {{ number_format($it->unit_price, 0, ',', '.') }}</td>
                            <td>{{ $it->quantity }}</td>
                            <td>Rp {{ number_format($it->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Image modal (lightbox) --}}
    <div id="imgModal" class="img-modal"
        style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.6);align-items:center;justify-content:center;z-index:99999">
        <div style="max-width:90%;max-height:90%;overflow:auto">
            <img id="imgModalImg" src="" style="max-width:100%;max-height:90vh;border-radius:6px" alt="proof">
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const img = document.getElementById('payment-proof-img');
            const modal = document.getElementById('imgModal');
            const modalImg = document.getElementById('imgModalImg');
            if (img && modal && modalImg) {
                img.addEventListener('click', () => {
                    modalImg.src = img.src;
                    modal.style.display = 'flex';
                });
                modal.addEventListener('click', () => modal.style.display = 'none');
            }
        });
    </script>
@endpush
