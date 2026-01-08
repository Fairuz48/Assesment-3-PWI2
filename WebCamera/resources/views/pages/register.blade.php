@extends('layouts.app')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/auth.css') }}">
@endpush

@section('content')

<div class="auth-wrapper">
    <div class="auth-card">

        <div class="auth-header">
            <h1>Register</h1>
            <p class="auth-subtitle">Buat akun SnapZ baru</p>
        </div>

        <form class="auth-form" method="POST" action="{{ route('register.post') }}">
            @csrf

            <input type="text" name="name" placeholder="Nama Lengkap" class="auth-input" required>
            <input type="email" name="email" placeholder="Email" class="auth-input" required>
            <input type="password" name="password" placeholder="Password" class="auth-input" required>
            <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" class="auth-input" required>

            <button type="submit" class="auth-btn">Register</button>
        </form>

        @if ($errors->any())
            <div class="auth-error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login</a>
        </div>

    </div>
</div>

@endsection