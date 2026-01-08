@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')

<div class="auth-wrapper">
    <div class="auth-card">

        <!-- Header -->
        <div class="auth-header">
            <h1>Login</h1>
            <p class="auth-subtitle">Masuk ke akun SnapZ</p>
        </div>

        <!-- Error message -->
        @if ($errors->any())
            <div class="auth-error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
            <div class="auth-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form login -->
        <form method="POST" action="{{ route('login.post') }}" class="auth-form">
            @csrf

            <input type="email" name="email" placeholder="Email" class="auth-input" required autofocus>
            <input type="password" name="password" placeholder="Password" class="auth-input" required>

            <div class="forgot-link">
                <a href="{{ route('forgot.password') }}">Forgot your password?</a>
            </div>

            <button type="submit" class="auth-btn">Login</button>
        </form>

        <!-- Footer -->
        <div class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Register</a>
        </div>

    </div>
</div>

@endsection