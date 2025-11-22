@extends('layouts.LayoutUser')

@section('title', 'Our Story • ' . config('app.name'))

@push('styles')
    <link rel="stylesheet" href="https://use.typekit.net/gyc4zul.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('user/about.css') }}">
    <link rel="stylesheet" href="{{ asset('user/style.css') }}">
@endpush

@section('content')
    <section class="intro">
        <p>Each lamp we design blends timeless craftsmanship with modern aesthetics, creating pieces that don’t just light
            up your room, but your mood as well.</p>
        <div class="divider"></div>
        <h1>OUR STORY</h1>
    </section>

    <!-- SECTION 1 -->
    <section class="content-block">
        <div class="text">
            <h2>A JOURNEY OF LIGHT AND MEANING</h2>
            <p>
                Founded in 2025, Lightique began with a simple yet meaningful vision: to bring warmth and elegance into
                every corner
                of the home through the art of light. We believe that lighting is more than just illumination; it is an
                experience...
            </p>
        </div>
        <div class="image">
            <img src="{{ asset('storage/images/HEADD.webp') }}" alt="A sense of place">
        </div>
    </section>

    <!-- SECTION 2 -->
    <section class="content-block reverse">
        <div class="image">
            <img src="{{ asset('storage/images/HEADBLK.webp') }}" alt="Colour quality and form">
        </div>
        <div class="text">
            <h2>OUR PHILOSOPHY</h2>
            <p>
                Every Lightique lamp is a blend of artistry and intention... designed to complement any interior with
                understated elegance.
            </p>
        </div>
    </section>
@endsection
