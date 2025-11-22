@extends('layouts.LayoutUser')

@section('title', 'Cart • ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
    <link rel="stylesheet" href="{{ asset('user/cart.css') }}">
@endpush

@section('content')
    <div class="cart-container">
        <div class="cart-items" id="cartItems">
            @forelse($items as $key => $it)
                <div class="cart-item" data-id="{{ $it['id'] }}" data-price="{{ $it['price'] }}">
                    <div class="item-info">
                        <img src="{{ $it['image'] ? asset($it['image']) : asset('storage/images/placeholder.jpg') }}"
                            alt="{{ $it['name'] }}">
                        <div class="item-details">
                            <h4>{{ $it['name'] }}</h4>
                        </div>
                    </div>
                    <span class="item-price">Rp {{ number_format($it['price'], 0, ',', '.') }}</span>

                    <div class="quantity-controls">
                        <button class="minus">-</button>
                        <span class="qty">{{ $it['qty'] }}</span>
                        <button class="plus">+</button>
                    </div>

                    <button class="remove-btn">Remove</button>
                </div>
            @empty
                <p class="text-center">Your cart is empty.</p>
            @endforelse
        </div>

        <div class="cart-summary" id="orderSummary" data-shipping="{{ $shipping }}">
            <h3>Order Summary</h3>
            <div class="summary-line">
                <span>Items Total</span>
                <span id="itemsTotal">Rp {{ number_format($itemsTotal, 0, ',', '.') }}</span>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span id="grandTotal">Rp {{ number_format($grand, 0, ',', '.') }}</span>
            </div>

            <button class="checkout-btn" onclick="window.location.href='{{ route('checkout.index') }}'">Proceed to
                Checkout</button>
            <!-- Tombol trigger modal -->
            <button type="button" id="openClearModal" class="checkout-btn" style="margin-top:8px;">
                Clear Cart
            </button>

            <!-- Modal konfirmasi -->
            <div id="clearModal" class="modal hidden">
                <div class="modal-content">
                    <h3>Clear Your Cart?</h3>
                    <p>This action will remove all items from your cart. Are you sure?</p>
                    <div class="modal-actions">
                        <button id="cancelClear" class="checkout-btn">Cancel</button>
                        <form id="clearCartForm" action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-danger">Yes, Clear</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.content : '';

            // DOM refs
            const cartItemsEl = document.getElementById('cartItems');
            const itemsTotalEl = document.getElementById('itemsTotal');
            const grandTotalEl = document.getElementById('grandTotal');
            const orderSummary = document.getElementById('orderSummary');

            // ambil shipping dari data-attribute (angka), fallback 0
            const shipping = parseInt(orderSummary?.dataset?.shipping || 0, 10);

            function formatRp(n) {
                return 'Rp ' + Number(n).toLocaleString('id-ID');
            }

            function recalcTotals() {
                let total = 0;
                document.querySelectorAll('.cart-item').forEach(it => {
                    const price = parseInt(it.dataset.price || 0, 10);
                    const qty = parseInt(it.querySelector('.qty').textContent || 0, 10);
                    total += price * qty;
                });

                // update Items total UI
                if (itemsTotalEl) itemsTotalEl.textContent = formatRp(total);

                // update Grand total (items + shipping)
                const grand = total + (isNaN(shipping) ? 0 : shipping);
                if (grandTotalEl) grandTotalEl.textContent = formatRp(grand);
            }

            async function postJSON(url, payload) {
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(payload)
                });
                try {
                    return await res.json();
                } catch (e) {
                    return {
                        ok: res.ok
                    };
                }
            }

            // event delegation for plus/minus/remove
            cartItemsEl?.addEventListener('click', async (e) => {
                const item = e.target.closest('.cart-item');
                if (!item) return;
                const id = item.dataset.id;

                // plus
                if (e.target.classList.contains('plus')) {
                    const qtyEl = item.querySelector('.qty');
                    let qty = parseInt(qtyEl.textContent, 10) || 0;
                    qty++;
                    const resp = await postJSON("{{ route('cart.update') }}", {
                        product_id: id,
                        qty
                    });
                    if (resp.ok) qtyEl.textContent = qty;
                    recalcTotals();
                }

                // minus
                if (e.target.classList.contains('minus')) {
                    const qtyEl = item.querySelector('.qty');
                    let qty = parseInt(qtyEl.textContent, 10) || 0;
                    qty = Math.max(0, qty - 1);
                    const resp = await postJSON("{{ route('cart.update') }}", {
                        product_id: id,
                        qty
                    });
                    if (resp.ok) {
                        if (qty === 0) item.remove();
                        else qtyEl.textContent = qty;
                    }
                    recalcTotals();
                }

                // remove
                if (e.target.classList.contains('remove-btn')) {
                    if (!confirm('Remove this item?')) return;
                    const resp = await postJSON("{{ route('cart.remove') }}", {
                        product_id: id
                    });
                    if (resp.ok) item.remove();
                    recalcTotals();
                }
            });

            // handle clear cart (AJAX) - if you use form, prevent default
            const clearForm = document.getElementById('clearCartForm');
            if (clearForm) {
                clearForm.addEventListener('submit', async function(e) {
                    e.preventDefault();
                    if (!confirm('Clear cart?')) return;
                    const res = await postJSON(this.action, {});
                    if (res.ok) {
                        document.getElementById('cartItems').innerHTML =
                            '<p class="text-center">Your cart is empty.</p>';
                        recalcTotals();
                        // optional: show toast here
                    } else {
                        alert(res.message || 'Failed to clear cart.');
                    }
                });
            }

            // initial recalc
            recalcTotals();
        })();
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const modal = document.getElementById('clearModal');
            const openBtn = document.getElementById('openClearModal');
            const cancelBtn = document.getElementById('cancelClear');

            openBtn?.addEventListener('click', () => {
                modal.classList.add('show');
            });

            cancelBtn?.addEventListener('click', () => {
                modal.classList.remove('show');
            });

            // klik di luar modal
            modal?.addEventListener('click', e => {
                if (e.target === modal) modal.classList.remove('show');
            });
        });
    </script>
@endpush
