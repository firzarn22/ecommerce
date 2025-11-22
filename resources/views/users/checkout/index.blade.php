@extends('layouts.LayoutUser')

@section('title', 'Checkout • ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="https://use.typekit.net/gyc4zul.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
    <link rel="stylesheet" href="{{ asset('user/co.css') }}">
@endpush

@section('content')
    <div class="checkout-container">
        <div class="checkout-form">
            <h2>Checkout Details</h2>

            {{-- Flash messages --}}
            @if ($errors->any())
                <div style="background:#ffe8e8;padding:10px 20px;border-radius:8px;margin-bottom:10px;color:#c00;">
                    <strong>Validation failed:</strong>
                    <ul style="margin:5px 0 0 20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form id="checkoutForm" method="POST" action="{{ route('checkout.process') }}" enctype="multipart/form-data">
                @csrf

                <div class="form-section">
                    <h3>Shipping Information</h3>
                    <div class="shipping-grid">
                        <div class="form-group">
                            <label for="fullname">Full Name</label>
                            <input type="text" id="fullname" name="fullname"
                                value="{{ old('fullname', auth()->user()->name ?? '') }}" required>
                            @error('fullname')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
                            @error('phone')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address" value="{{ old('address') }}" required>
                            @error('address')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city" value="{{ old('city') }}" required>
                            @error('city')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="postal">Postal Code</label>
                            <input type="text" id="postal" name="postal" value="{{ old('postal') }}" required>
                            @error('postal')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">Email (for receipt)</label>
                            <input type="email" id="email" name="email"
                                value="{{ old('email', auth()->user()->email ?? '') }}" required>
                            @error('email')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3>Shipping Method</h3>
                    <select id="shipping_method" name="shipping_method" required>
                        <option value="">-- Select Shipping Method --</option>
                        <option value="standard" data-cost="20000" @selected(old('shipping_method') == 'standard')>
                            Standard (3-5 days) - Rp20.000
                        </option>
                        <option value="express" data-cost="40000" @selected(old('shipping_method') == 'express')>
                            Express (1-2 days) - Rp40.000
                        </option>
                    </select>
                    @error('shipping_method')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-section">
                    <h3>Payment Method</h3>
                    <select id="payment_method" name="payment_method" required>
                        <option value="">-- Select Payment Method --</option>
                        <option value="transfer" @selected(old('payment_method') == 'transfer')>Bank Transfer</option>
                        <option value="cod" @selected(old('payment_method') == 'cod')>Cash on Delivery (COD)</option>
                        <option value="credit" @selected(old('payment_method') == 'credit')>Credit / Debit Card</option>
                        <option value="ewallet" @selected(old('payment_method') == 'ewallet')>E-Wallet (OVO, GoPay, DANA)</option>
                    </select>
                    @error('payment_method')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-section" id="uploadSection">
                    <h3>Upload Proof of Payment</h3>
                    <div class="file-upload">
                        <label for="paymentProof">Click to upload proof (jpg, png, webp, pdf)</label>
                        <input type="file" id="paymentProof" name="payment_proof" accept=".jpg,.jpeg,.png,.webp,.pdf">
                        <div id="fileName" class="file-name"></div>
                    </div>
                    @error('payment_proof')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div style="margin-top:18px;">
                    <button type="submit" class="place-order-btn">Place Order</button>
                </div>
            </form>
        </div>

        <aside class="order-summary">
            <h2>Order Summary</h2>

            {{-- 🛍️ List of items --}}
            <div class="order-items-list">
                @foreach ($cart as $item)
                    <div class="order-item-line">
                        <span>{{ $item['qty'] }}× {{ $item['name'] }}</span>
                        <span>Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>

            <hr style="margin: 10px 0; border-color: #ddd;">

            {{-- 💰 Totals --}}
            <div class="summary-item">
                <span>Items Total</span>
                <span id="itemsTotal">Rp {{ number_format($itemsTotal, 0, ',', '.') }}</span>
            </div>
            <div class="summary-item">
                <span>Shipping</span>
                <span id="shippingCost">Rp {{ number_format($shipping, 0, ',', '.') }}</span>
            </div>
            <div class="summary-total">
                <span>Total</span>
                <span id="grandTotal">Rp {{ number_format($grand, 0, ',', '.') }}</span>
            </div>

            <div style="margin-top:16px;">
                <a class="btn-outline" href="{{ route('cart.index') }}">Back to Cart</a>
            </div>
        </aside>


    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const shippingSelect = document.getElementById('shipping_method');
            const shippingCostEl = document.getElementById('shippingCost');
            const itemsTotalEl = document.getElementById('itemsTotal');
            const grandTotalEl = document.getElementById('grandTotal');

            // ambil total item dari blade (parse dari teks "Rp ...")
            const parseRp = str => parseInt(str.replace(/[^\d]/g, '')) || 0;
            const formatRp = num => 'Rp ' + num.toLocaleString('id-ID');

            let itemsTotal = parseRp(itemsTotalEl.textContent);
            let shippingCost = parseRp(shippingCostEl.textContent);

            // fungsi untuk update total
            function updateTotals() {
                const grand = itemsTotal + shippingCost;
                shippingCostEl.textContent = formatRp(shippingCost);
                grandTotalEl.textContent = formatRp(grand);
            }

            // jalankan saat user pilih metode pengiriman
            shippingSelect.addEventListener('change', function() {
                const selected = shippingSelect.options[shippingSelect.selectedIndex];
                shippingCost = parseInt(selected.dataset.cost || 0);
                updateTotals();
            });

            // tampilkan nama file jika upload bukti pembayaran
            const paymentProof = document.getElementById('paymentProof');
            const fileNameDisplay = document.getElementById('fileName');
            paymentProof?.addEventListener('change', () => {
                fileNameDisplay.textContent = paymentProof.files.length ? paymentProof.files[0].name : "";
            });

            // nonaktifkan tombol saat submit
            const form = document.getElementById('checkoutForm');
            form?.addEventListener('submit', function() {
                this.querySelector('button[type="submit"]').disabled = true;
                this.querySelector('button[type="submit"]').textContent = 'Processing...';
            });

            updateTotals();
        });
    </script>
@endpush
