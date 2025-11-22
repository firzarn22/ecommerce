@extends('layouts.LayoutAuth')
@section('title', 'Login • ' . config('app.name'))

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('user/masuk.css') }}">
@endpush

@section('content')
    <div class="auth-wrapper">
        <div class="auth-container">
            <div class="form-box">
                <h2>Welcome Back</h2>
                <p>Log in to continue your journey.</p>

                <form method="POST" action="{{ route('account.login.process') }}">
                    @csrf
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email address" required
                        autofocus>
                    <input type="password" name="password" placeholder="Password" required>

                    <button type="submit">Sign In</button>
                </form>


                <p class="switch-text">
                    Don’t have an account? <a href="{{ route('account.register') }}">Register</a>
                </p>
            </div>
        </div>
    </div>
@endsection
