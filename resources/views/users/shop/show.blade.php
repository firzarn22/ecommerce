@extends('layouts.LayoutUser')
@section('title', $cat['name'] . ' • ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
@endpush

@section('content')
    <section class="banner">
        <h1>{{ $cat['name'] }}</h1>
    </section>

    <section class="product-grid">
        @forelse ($products as $p)
            <div class="product-card">
                <div class="image-wrapper">
                    <img src="{{ $p->image_path ? asset('storage/' . $p->image_path) : asset('images/placeholder-product.jpg') }}"
                        alt="{{ $p->name }}">
                    @auth
                        <form action="{{ route('cart.add') }}" method="POST" class="inline-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $p->id }}">
                            <input type="hidden" name="qty" value="1" min="1"
                                style="width:60px;margin-right:6px">
                            <button type="submit" class="add-to-cart">Add to Cart</button>
                        </form>
                    @else
                        <a href="{{ route('account.login') }}" class="add-to-cart" title="Login to add to cart">Add to Cart</a>
                    @endauth
                </div>
                <h3>{{ $p->name }}</h3>
                <p>Rp {{ number_format($p->price, 0, ',', '.') }}</p>
            </div>
        @empty
            <p class="text-center">No products in this category.</p>
        @endforelse
    </section>
@endsection
