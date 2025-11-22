@extends('layouts.LayoutUser')
@section('title', 'Home • ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="https://use.typekit.net/gyc4zul.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
@endpush

@section('content')
    <div class="catalog-page">
        <section class="split-hero">
            <div class="hero-left">
                <h1>Our Collections</h1>
                <p>Discover handcrafted lighting and timeless designs made with passion and precision.</p>
            </div>
            <div class="hero-right">
                {{-- gunakan asset storage jika ada, kalau tidak fallback ke public image --}}
                <img src="{{ asset('storage/images/HEAD.webp') }}" alt="Hero Image"
                    onerror="this.onerror=null;this.src='{{ asset('images/HEAD.webp') }}'">
            </div>
        </section>

    {{-- CATEGORIES --}}
        <section class="catalog">
            @if ($categories->isNotEmpty())
                @foreach ($categories as $c)
                    <div class="card">
                        <img src="{{ $c->image_path ? asset('storage/' . $c->image_path) : asset('storage/images/y.webp') }}"
                            alt="{{ $c->name }}">
                        <div class="info">{{ $c->name }}</div>
                    </div>
                @endforeach
            @else
                <p style="text-align: center;width:100%;padding:20px 0;color:#666;">
                    No Products.
                </p>
            @endif
        </section>


        {{-- GALLERY --}}
        <section class="gallery-section">
            <h1>Our lights, your homes</h1>
            <p>Be inspired by our favourite customer styling highlights. Tag and share your lights <span>@Lightique</span>
            </p>
            <div class="gallery">
                @if ($products->isNotEmpty())
                    @foreach ($products->take(6) as $p)
                        <img src="{{ $p->image_path ? asset('storage/' . $p->image_path) : asset('storage/images/ins1.jpg') }}"
                            alt="{{ $p->name }}">
                    @endforeach
                @else
                    <p class="no-products" style="font-size: 16px;">No Products.</p>
                @endif
            </div>
        </section>

        {{-- FEATURES --}}
        <section class="features-section">
            <div class="feature"><img src="{{ asset('storage/images/truck.png') }}" alt="Free shipping">
                <p>Free shipping</p>
            </div>
            <div class="feature"><img src="{{ asset('storage/images/24h truck.png') }}" alt="Next day delivery available">
                <p>Next day delivery available</p>
            </div>
            <div class="feature"><img src="{{ asset('storage/images/calender.png') }}" alt="28 day returns policy">
                <p>28 day returns policy</p>
            </div>
            <div class="feature"><img src="{{ asset('storage/images/symbols.png') }}" alt="recyclable packaging">
                <p>100% recyclable packaging</p>
            </div>
        </section>
    </div>
@endsection
