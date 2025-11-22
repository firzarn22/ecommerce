@extends('layouts.LayoutUser')

@section('title', 'Categories • ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="https://use.typekit.net/gyc4zul.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
@endpush

@section('content')

    <section class="categories-section">
        <h2 class="categories-title">Choose Your Lighting Style</h2>
        <p class="categories-subtitle">Come, let's pick it</p>

        <div class="categories-container">
            @foreach ($categories as $c)
                <a href="{{ route('shop.category', $c->slug) }}" class="category-card">
                    <img src="{{ $c->image_path ? asset('storage/' . $c->image_path) : asset('images/placeholder.jpg') }}"
                        alt="{{ $c->name }}">
                    <div class="overlay">
                        <h3>{{ $c->name }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
