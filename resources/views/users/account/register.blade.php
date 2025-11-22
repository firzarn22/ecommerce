@extends('layouts.LayoutAuth')
@section('title', 'Register • ' . config('app.name'))

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('user/masuk.css') }}">
@endpush

@section('content')
    <div class="auth-wrapper">
        <div class="auth-container">
            <div class="form-box">
                <h2>Create Account</h2>
                <p>Join us and explore something new.</p>

                {{-- 🔹 Form Register --}}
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
                <form method="POST" action="{{ route('account.register.process') }}">
                    @csrf

                    <input type="text" name="name" placeholder="Full name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <input type="email" name="email" placeholder="Email address" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <input type="password" name="password" placeholder="Password" required>
                    @error('password')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror

                    <button type="submit">Register</button>
                </form>

                <p class="switch-text">
                    Already have an account? <a href="{{ route('account.login') }}">Login</a>
                </p>
            </div>
        </div>
    </div>
@endsection
